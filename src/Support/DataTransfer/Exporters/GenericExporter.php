<?php

namespace Renish437\Saasify\Support\DataTransfer\Exporters;

use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;
use Renish437\Saasify\Support\DataTransfer\ResourceInspector;
use Renish437\Saasify\Support\DataTransfer\Settings;

/**
 * Schema-driven exporter shared by every generated per-model exporter class.
 * Columns are detected from the database schema and the centralized settings.
 */
class GenericExporter extends Exporter
{
    /** @return array<ExportColumn> */
    public static function getColumns(): array
    {
        $definition = ResourceInspector::forModel(static::getModel());

        if ($definition === null) {
            return [];
        }

        $allowed = Settings::exportColumns($definition);
        $columns = [];

        foreach ($definition['columns'] as $name => $column) {
            if ($allowed !== null && ! in_array($name, $allowed, true)) {
                continue;
            }

            $exportColumn = ExportColumn::make($name)->label($column['label']);

            if ($column['json']) {
                $exportColumn->formatStateUsing(static fn ($state) => is_array($state) || is_object($state)
                    ? (string) json_encode($state, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                    : $state);
            } elseif ($column['date']) {
                $exportColumn->formatStateUsing(static fn ($state) => $state instanceof \DateTimeInterface
                    ? $state->format('Y-m-d H:i:s')
                    : $state);
            } elseif ($column['boolean']) {
                $exportColumn->formatStateUsing(static fn ($state) => is_bool($state) ? ($state ? 1 : 0) : $state);
            } elseif ($column['enum']) {
                $exportColumn->formatStateUsing(static fn ($state) => $state instanceof \BackedEnum ? $state->value : $state);
            }

            $columns[] = $exportColumn;
        }

        return $columns;
    }

    public function __invoke(Model $record): array
    {
        $this->record = $record;

        $columns = $this->getCachedColumns();
        $data = [];

        foreach (array_keys($this->columnMap) as $key) {
            $data[] = array_key_exists($key, $columns)
                ? $columns[$key]->getFormattedState()
                : data_get($record, $key);
        }

        return $data;
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = __('saasify::ui.data_transfer.export_completed', [
            'count' => Number::format($export->successful_rows),
        ]);

        if (($failedRowsCount = $export->getFailedRowsCount()) !== 0) {
            $body .= ' '.__('saasify::ui.data_transfer.export_failed', ['count' => Number::format($failedRowsCount)]);
        }

        return $body;
    }
}
