<?php

namespace Renish437\Saasify\Support\DataTransfer\Importers;

use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Renish437\Saasify\Support\DataTransfer\ResourceInspector;
use Renish437\Saasify\Support\DataTransfer\Settings;

/**
 * Schema-driven importer shared by every generated per-model importer class.
 */
class GenericImporter extends Importer
{
    protected static bool $shouldPreventFormulaInjection = true;

    /** @return array<ImportColumn> */
    public static function getColumns(): array
    {
        $definition = ResourceInspector::forModel(static::getModel());

        if ($definition === null) {
            return [];
        }

        $allowed = Settings::importColumns($definition);
        $columns = [];

        foreach ($definition['columns'] as $name => $column) {
            if ($allowed !== null && ! in_array($name, $allowed, true)) {
                continue;
            }

            $importColumn = ImportColumn::make($name)
                ->label($column['label'])
                ->guess(static::guesses($name, $column));

            $required = ! $column['nullable'] && $column['default'] === null;

            if ($required) {
                $importColumn->requiredMappingForNewRecordsOnly();
            }

            if ($column['foreign'] !== null) {
                $target = $column['foreign']['model'];
                $display = $column['foreign']['display'];
                $lookup = array_values(array_unique(array_filter([$display, 'id'])));

                if ($target !== null) {
                    $importColumn->castStateUsing(
                        static fn ($state) => static::resolveRelatedId($target, $state, $lookup),
                    );
                }

                $importColumn->rules(['nullable']);
            } elseif ($column['boolean']) {
                $importColumn
                    ->boolean()
                    ->castStateUsing(static fn ($state) => static::toBoolean($state))
                    ->rules(['nullable', 'boolean']);
            } elseif ($column['json']) {
                $importColumn
                    ->castStateUsing(static fn ($state) => static::decodeJson($state))
                    ->rules(['nullable']);
            } elseif ($column['date']) {
                $importColumn
                    ->castStateUsing(static fn ($state) => static::blankToNull($state))
                    ->rules(['nullable', 'date']);
            } elseif ($column['integer']) {
                $importColumn
                    ->numeric()
                    ->castStateUsing(static fn ($state) => static::toIntegerOrNull($state))
                    ->rules(['nullable', 'integer']);
            } elseif ($column['numeric']) {
                $importColumn
                    ->numeric()
                    ->castStateUsing(static fn ($state) => static::blankToNull($state))
                    ->rules(['nullable', 'numeric']);
            } elseif ($column['enum']) {
                $values = array_map(
                    static fn ($case) => $case instanceof \BackedEnum ? $case->value : $case->name,
                    $column['enum']::cases(),
                );

                $importColumn
                    ->castStateUsing(static fn ($state) => static::blankToNull($state))
                    ->rules(['nullable', Rule::in($values)]);
            } else {
                $importColumn
                    ->castStateUsing(static fn ($state) => static::blankToNull($state))
                    ->rules(['nullable', 'string', 'max:65535']);
            }

            $columns[] = $importColumn;
        }

        return $columns;
    }

    public function resolveRecord(): ?Model
    {
        $modelClass = static::getModel();
        $definition = ResourceInspector::forModel($modelClass);

        /** @var Model $record */
        $record = new $modelClass();

        if ($definition === null) {
            return $record;
        }

        $strategy = Settings::duplicateStrategy($definition);

        if ($strategy === 'create') {
            return $record;
        }

        $uniqueColumns = Settings::uniqueColumns($definition);

        if ($uniqueColumns === []) {
            return $record;
        }

        $conditions = [];

        foreach ($uniqueColumns as $column) {
            $value = $this->data[$column] ?? null;

            if ($value === null || $value === '') {
                // Without the full unique key a duplicate cannot be detected.
                return $record;
            }

            $conditions[$column] = $value;
        }

        $existing = $modelClass::query()->where($conditions)->first();

        if ($existing === null) {
            return $record;
        }

        return $strategy === 'skip' ? null : $existing;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = __('saasify::ui.data_transfer.import_completed', [
            'count' => Number::format($import->successful_rows),
        ]);

        if (($failedRowsCount = $import->getFailedRowsCount()) !== 0) {
            $body .= ' '.__('saasify::ui.data_transfer.import_failed', ['count' => Number::format($failedRowsCount)]);
        }

        return $body;
    }

    /**
     * @param  array<string, mixed>  $column
     * @return array<int, string>
     */
    protected static function guesses(string $name, array $column): array
    {
        $label = (string) $column['label'];

        $guesses = array_values(array_unique(array_filter([
            $name,
            $label,
            Str::lower($label),
            Str::headline($name),
            Str::lower($name),
            str_replace('_', ' ', $name),
            Str::camel($name),
        ])));

        if ($column['foreign'] !== null) {
            $related = Str::beforeLast($name, '_id');

            foreach ([Str::headline($related), $related, $related.' id', Str::headline($related).' ID', Str::singular($related)] as $guess) {
                $guesses[] = $guess;
            }

            if ($column['foreign']['display'] !== null) {
                $guesses[] = Str::headline($column['foreign']['display']);
            }
        }

        return array_values(array_unique($guesses));
    }

    protected static function resolveRelatedId(?string $modelClass, mixed $state, array $columns): ?int
    {
        $state = is_string($state) ? trim($state) : $state;

        if ($state === null || $state === '') {
            return null;
        }

        if (! is_string($modelClass) || ! class_exists($modelClass)) {
            return is_numeric($state) ? (int) $state : null;
        }

        if (is_numeric($state) && $modelClass::query()->whereKey((int) $state)->exists()) {
            return (int) $state;
        }

        if (is_string($state)) {
            foreach ($columns as $column) {
                $match = $modelClass::query()->where($column, $state)->value(app($modelClass)->getKeyName());

                if ($match !== null) {
                    return (int) $match;
                }
            }
        }

        return is_numeric($state) ? (int) $state : null;
    }

    protected static function blankToNull(mixed $state): mixed
    {
        if (is_string($state)) {
            $state = trim($state);

            return $state === '' ? null : $state;
        }

        return $state;
    }

    protected static function toIntegerOrNull(mixed $state): ?int
    {
        $state = static::blankToNull($state);

        return is_numeric($state) ? (int) $state : null;
    }

    protected static function toBoolean(mixed $state): ?bool
    {
        $state = static::blankToNull($state);

        if ($state === null) {
            return null;
        }

        if (is_bool($state)) {
            return $state;
        }

        return filter_var($state, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    }

    protected static function decodeJson(mixed $state): mixed
    {
        if (is_array($state)) {
            return $state;
        }

        $state = static::blankToNull($state);

        if ($state === null) {
            return null;
        }

        if (is_string($state)) {
            $decoded = json_decode($state, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }

            // Support comma separated values in sample templates.
            return array_values(array_filter(array_map('trim', explode(',', $state)), fn ($value) => $value !== ''));
        }

        return $state;
    }
}
