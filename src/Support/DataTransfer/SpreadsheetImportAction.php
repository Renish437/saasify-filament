<?php

namespace Renish437\Saasify\Support\DataTransfer;

use DateTimeInterface;
use Filament\Actions\ImportAction;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use League\Csv\Writer;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use OpenSpout\Reader\XLSX\Options as XlsxOptions;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use SplTempFileObject;
use Throwable;

/**
 * Filament's import action only reads CSV files. This variant transparently
 * converts an uploaded XLSX workbook (first worksheet) into a CSV stream, so
 * the rest of the pipeline - column mapping, validation and chunked imports -
 * works unchanged for spreadsheets.
 */
class SpreadsheetImportAction extends ImportAction
{
    public const XLSX_MIME_TYPE = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

    public function getModalAction(string $name): ?\Filament\Actions\Action
    {
        $action = parent::getModalAction($name);

        if ($name === 'downloadExample' && $action instanceof \Filament\Actions\Action) {
            $action->label(__('saasify::ui.data_transfer.download_example'));
        }

        if ($name === 'downloadExampleXlsx' && $action instanceof \Filament\Actions\Action) {
            $action->label(__('saasify::ui.data_transfer.download_example_xlsx'));
        }

        return $action;
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Move example downloads below the file-type switch; clear the top description.
        $this->modalDescription(null);

        if (! $this->acceptsSpreadsheets()) {
            return;
        }

        $this->registerModalActions([
            \Filament\Actions\Action::make('downloadExampleXlsx')
                ->label(__('saasify::ui.data_transfer.download_example_xlsx'))
                ->link()
                ->action(function (): \Symfony\Component\HttpFoundation\StreamedResponse {
                    $columns = $this->getImporter()::getColumns();

                    $tmp = tempnam(sys_get_temp_dir(), 'saasify-example-');
                    $writer = new XlsxWriter();
                    $writer->openToFile($tmp);

                    $writer->addRow(Row::fromValues(array_map(
                        fn (\Filament\Actions\Imports\ImportColumn $column): string => $column->getExampleHeader(),
                        $columns,
                    )));

                    $columnExamples = array_map(
                        fn (\Filament\Actions\Imports\ImportColumn $column): array => $column->getExamples(),
                        $columns,
                    );

                    $exampleRowsCount = array_reduce(
                        $columnExamples,
                        fn (int $count, array $exampleData): int => max($count, count($exampleData)),
                        initial: 0,
                    );

                    $exampleRows = [];

                    foreach ($columnExamples as $exampleData) {
                        for ($i = 0; $i < $exampleRowsCount; $i++) {
                            $exampleRows[$i][] = $exampleData[$i] ?? '';
                        }
                    }

                    foreach ($exampleRows as $exampleRow) {
                        $writer->addRow(Row::fromValues($exampleRow));
                    }

                    $writer->close();

                    return response()->streamDownload(function () use ($tmp): void {
                        readfile($tmp);
                        @unlink($tmp);
                    }, __('filament-actions::import.example_csv.file_name', ['importer' => (string) str($this->getImporter())->classBasename()->kebab()]).'.xlsx', [
                        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ]);
                }),
        ]);

    }

    /** @var array<int, string> */
    protected array $acceptedExtensions = ['csv', 'txt', 'xlsx'];

    /** @param array<int, string> $extensions */
    public function acceptedExtensions(array $extensions): static
    {
        $extensions = array_map(
            static fn (string $extension): string => Str::lower(ltrim(trim($extension), '.')),
            $extensions,
        );

        $this->acceptedExtensions = array_values(array_unique(array_filter($extensions)));

        return $this;
    }

    /** @return array<int, string> */
    public function getAcceptedExtensions(): array
    {
        return $this->acceptedExtensions;
    }

    public function acceptsSpreadsheets(): bool
    {
        return in_array('xlsx', $this->acceptedExtensions, true);
    }

    public function getSchema(Schema $schema): ?Schema
    {
        $resolved = parent::getSchema($schema);

        if (! $resolved instanceof Schema || ! $this->acceptsSpreadsheets()) {
            return $resolved;
        }

        // Inject a switch so the user explicitly picks CSV or XLSX; the upload
        // then only accepts the chosen type.
        $components = $resolved->getComponents(withHidden: true, withOriginalKeys: true);
        $newComponents = [];

        foreach ($components as $component) {
            $isImportFile = $component instanceof FileUpload && $component->getName() === 'file';
            if ($isImportFile) {
                $newComponents[] = \Filament\Forms\Components\ToggleButtons::make('saasify_import_format')
                    ->label(__('saasify::ui.data_transfer.import_format'))
                    ->options([
                        'csv' => __('saasify::ui.data_transfer.format_csv'),
                        'xlsx' => __('saasify::ui.data_transfer.format_xlsx'),
                    ])
                    ->default('csv')
                    ->inline()
                    ->live()
                    ->reactive()
                    ->required()
                    ->grouped()
                    ->colors(['csv' => 'gray', 'xlsx' => 'success'])
                    ->icons(['csv' => 'heroicon-o-document-text', 'xlsx' => 'heroicon-o-table-cells'])
                                        ->helperText(__('saasify::ui.data_transfer.import_format_help'));

                $newComponents[] = \Filament\Schemas\Components\Text::make(null)
                    ->content(function (\Filament\Schemas\Components\Utilities\Get $get): string {
                        return $get('saasify_import_format') === 'xlsx'
                            ? __('saasify::ui.data_transfer.upload_placeholder_xlsx')
                            : __('saasify::ui.data_transfer.upload_placeholder_csv');
                    });

                // Accept both CSV and XLSX so the uploader always matches the
                // selected format without relying on a FilePond re-init.
                $component->acceptedFileTypes([
                    'text/csv', 'text/x-csv', 'application/csv', 'application/x-csv',
                    'text/comma-separated-values', 'text/x-comma-separated-values',
                    'text/plain', 'application/vnd.ms-excel',
                    static::XLSX_MIME_TYPE,
                ]);

                $component->placeholder(__('saasify::ui.data_transfer.upload_placeholder'));
            }

            $newComponents[] = $component;

            if ($isImportFile) {
                $newComponents[] = \Filament\Schemas\Components\Actions::make([
                    $this->getModalAction('downloadExample'),
                    $this->getModalAction('downloadExampleXlsx'),
                ])->alignment(\Filament\Support\Enums\Alignment::End);
            }
        }

        $resolved->components($newComponents);

        return $resolved;
    }

    /** @return array<int, mixed> */
    public function getFileValidationRules(): array
    {
        $extensions = 'extensions:'.(implode(',', $this->acceptedExtensions) ?: 'csv,txt');

        return array_map(
            static fn (mixed $rule): mixed => $rule === 'extensions:csv,txt' ? $extensions : $rule,
            parent::getFileValidationRules(),
        );
    }

    /**
     * @return resource|null
     */
    public function getUploadedFileStream(TemporaryUploadedFile $file)
    {
        if (! $this->isSpreadsheet($file)) {
            return parent::getUploadedFileStream($file);
        }

        if (! $this->acceptsSpreadsheets()) {
            return null;
        }

        $stream = fopen('php://temp', 'r+');

        if ($stream === false) {
            return null;
        }

        fwrite($stream, $this->spreadsheetToCsv($file));

        rewind($stream);

        return $stream;
    }

    protected function isSpreadsheet(TemporaryUploadedFile $file): bool
    {
        $name = Str::lower((string) $file->getClientOriginalName());

        if (Str::endsWith($name, ['.xlsx', '.xlsm'])) {
            return true;
        }

        try {
            return $file->getMimeType() === static::XLSX_MIME_TYPE;
        } catch (Throwable) {
            return false;
        }
    }

    protected function spreadsheetToCsv(TemporaryUploadedFile $file): string
    {
        $path = (string) $file->getRealPath();
        $temporaryPath = null;

        if ($path === '' || ! is_file($path) || ! is_readable($path)) {
            $temporaryPath = (string) tempnam(sys_get_temp_dir(), 'saasify-import-');
            $source = $file->readStream();

            if (is_resource($source)) {
                file_put_contents($temporaryPath, $source);
                fclose($source);
            }

            $path = $temporaryPath;
        }

        $reader = new XlsxReader(new XlsxOptions());
        $reader->open($path);

        $writer = Writer::createFromFileObject(new SplTempFileObject());
        $width = null;

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $row) {
                    $cells = array_map($this->stringifyCell(...), $row->toArray());

                    if ($width === null) {
                        if ($row->isEmpty()) {
                            continue;
                        }

                        $width = count($cells);
                        $writer->insertOne($cells);

                        continue;
                    }

                    $cells = array_slice(array_pad($cells, $width, null), 0, $width);

                    if (array_filter($cells, static fn (?string $value): bool => $value !== null && $value !== '') === []) {
                        continue;
                    }

                    $writer->insertOne($cells);
                }

                // Only the first worksheet is imported.
                break;
            }
        } finally {
            $reader->close();

            if ($temporaryPath !== null) {
                @unlink($temporaryPath);
            }
        }

        return $writer->toString();
    }

    protected function stringifyCell(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format($value->format('His') === '000000' ? 'Y-m-d' : 'Y-m-d H:i:s');
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_float($value) && floor($value) === $value && abs($value) < PHP_INT_MAX) {
            return (string) (int) $value;
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        $encoded = json_encode($value);

        return $encoded === false ? null : $encoded;
    }
}
