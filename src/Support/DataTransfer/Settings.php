<?php

namespace Renish437\Saasify\Support\DataTransfer;

use Filament\Actions\Exports\Enums\ExportFormat;
use Renish437\Saasify\Models\DataTransferResource;
use Renish437\Saasify\Models\DataTransferSetting;

/**
 * Reads and writes the centralized import/export configuration.
 */
final class Settings
{
    public const GLOBAL_DEFAULTS = [
        'import_enabled' => true,
        'export_enabled' => true,
        'show_actions' => true,
        'default_format' => 'csv',
        'allow_csv_import' => true,
        'allow_xlsx_import' => true,
        'allow_csv_export' => true,
        'allow_xlsx_export' => true,
    ];

    public const DUPLICATE_STRATEGIES = [
        'update' => 'Update existing records',
        'skip' => 'Skip existing records',
        'create' => 'Always create new records',
    ];

    /** @var array<string, array<string, mixed>>|null */
    protected static ?array $global = null;

    public static function key(): string
    {
        return 'panel:'.ResourceInspector::panelId();
    }

    /** @return array<string, mixed> */
    public static function all(): array
    {
        if (self::$global !== null) {
            return self::$global;
        }

        $stored = [];

        try {
            $stored = (array) (DataTransferSetting::query()->find(static::key())?->settings ?? []);
        } catch (\Throwable) {
            $stored = [];
        }

        return self::$global = array_merge(self::GLOBAL_DEFAULTS, array_intersect_key($stored, self::GLOBAL_DEFAULTS));
    }

    /** @param array<string, mixed> $values */
    public static function save(array $values): void
    {
        $values = array_merge(
            static::all(),
            array_intersect_key($values, self::GLOBAL_DEFAULTS),
        );

        $values['default_format'] = in_array($values['default_format'], ['csv', 'xlsx', 'all', ''], true) ? $values['default_format'] : 'csv';
        $values['import_enabled'] = (bool) $values['import_enabled'];
        $values['export_enabled'] = (bool) $values['export_enabled'];
        $values['show_actions'] = (bool) $values['show_actions'];
        $values['allow_csv_import'] = (bool) $values['allow_csv_import'];
        $values['allow_xlsx_import'] = (bool) $values['allow_xlsx_import'];
        $values['allow_csv_export'] = (bool) $values['allow_csv_export'];
        $values['allow_xlsx_export'] = (bool) $values['allow_xlsx_export'];

        DataTransferSetting::query()->updateOrCreate(
            ['key' => static::key()],
            ['settings' => $values],
        );

        self::$global = $values;
    }

    public static function get(string $key): mixed
    {
        return static::all()[$key] ?? self::GLOBAL_DEFAULTS[$key] ?? null;
    }

    public static function importEnabledGlobally(): bool
    {
        return (bool) static::get('import_enabled');
    }

    public static function exportEnabledGlobally(): bool
    {
        return (bool) static::get('export_enabled');
    }

    public static function showActions(): bool
    {
        return (bool) static::get('show_actions');
    }

    /**
     * The export formats currently allowed, honouring the global toggles.
     *
     * @return array<ExportFormat>
     */
    public static function allowedFormats(): array
    {
        $formats = [];

        if (static::get('allow_csv_export')) {
            $formats[] = ExportFormat::Csv;
        }

        if (static::get('allow_xlsx_export')) {
            $formats[] = ExportFormat::Xlsx;
        }

        return $formats === [] ? [ExportFormat::Csv] : $formats;
    }

    /**
     * The file extensions accepted by the import action.
     *
     * @return array<int, string>
     */
    public static function importExtensions(): array
    {
        $extensions = [];

        if (static::get('allow_csv_import')) {
            $extensions[] = 'csv';
            $extensions[] = 'txt';
        }

        if (static::get('allow_xlsx_import')) {
            $extensions[] = 'xlsx';
        }

        return $extensions === [] ? ['csv', 'txt'] : $extensions;
    }

    public static function defaultFormat(): ExportFormat
    {
        $format = ExportFormat::tryFrom((string) static::get('default_format')) ?? ExportFormat::Csv;

        return in_array($format, static::allowedFormats(), true) ? $format : static::allowedFormats()[0];
    }

    /** @param array<string, mixed>|null $definition */
    public static function row(?array $definition, bool $withDefaults = true): ?DataTransferResource
    {
        if (! $definition || ! is_string($definition['resource'] ?? null)) {
            return null;
        }

        try {
            $query = DataTransferResource::query()
                ->where('panel', (string) ($definition['panel'] ?? ResourceInspector::panelId()))
                ->where('resource', $definition['resource']);

            $row = $query->first();

            if ($row === null && $withDefaults) {
                $row = DataTransferResource::query()->create([
                    'panel' => $definition['panel'] ?? ResourceInspector::panelId(),
                    'resource' => $definition['resource'],
                    'model' => $definition['model'],
                    'import_enabled' => true,
                    'export_enabled' => true,
                    'export_format' => null,
                    'duplicate_strategy' => 'update',
                    'unique_columns' => static::defaultUniqueColumns($definition),
                    'import_columns' => null,
                    'export_columns' => null,
                ]);
            }

            return $row;
        } catch (\Throwable) {
            return null;
        }
    }

    /** @param array<string, mixed>|null $definition */
    public static function importEnabled(?array $definition): bool
    {
        if (! static::importEnabledGlobally()) {
            return false;
        }

        if (! static::get('allow_csv_import') && ! static::get('allow_xlsx_import')) {
            return false;
        }

        $row = static::row($definition, false);

        return $row?->import_enabled ?? true;
    }

    /** @param array<string, mixed>|null $definition */
    public static function exportEnabled(?array $definition): bool
    {
        if (! static::exportEnabledGlobally() || ! static::get('show_actions')) {
            return false;
        }

        if (static::allowedFormats() === []) {
            return false;
        }

        $row = static::row($definition, false);

        return $row?->export_enabled ?? true;
    }

    /** @param array<string, mixed>|null $definition */
    public static function duplicateStrategy(?array $definition): string
    {
        $strategy = static::row($definition, false)?->duplicate_strategy;

        return array_key_exists((string) $strategy, self::DUPLICATE_STRATEGIES) ? (string) $strategy : 'update';
    }

    /**
     * Columns used to detect an existing record during import.
     *
     * @param  array<string, mixed>|null  $definition
     * @return array<int, string>
     */
    public static function uniqueColumns(?array $definition): array
    {
        $row = static::row($definition, false);
        $configured = array_values(array_filter((array) ($row?->unique_columns ?? [])));
        $available = array_keys((array) ($definition['columns'] ?? []));

        $configured = array_values(array_intersect($configured, $available));

        if ($configured !== []) {
            return $configured;
        }

        return static::defaultUniqueColumns($definition);
    }

    /**
     * @param  array<string, mixed>|null  $definition
     * @return array<int, string>
     */
    protected static function defaultUniqueColumns(?array $definition): array
    {
        $unique = (array) ($definition['unique'] ?? []);

        foreach ($unique as $index) {
            $index = array_values(array_filter((array) $index));

            if ($index !== []) {
                return $index;
            }
        }

        return [];
    }

    /**
     * @param  array<string, mixed>|null  $definition
     * @return array<int, string>|null  null = all detected columns
     */
    public static function importColumns(?array $definition): ?array
    {
        $selected = array_values(array_filter((array) (static::row($definition, false)?->import_columns ?? [])));

        if ($selected === []) {
            return null;
        }

        return array_values(array_intersect($selected, array_keys((array) ($definition['columns'] ?? []))));
    }

    /**
     * @param  array<string, mixed>|null  $definition
     * @return array<int, string>|null  null = all detected columns
     */
    public static function exportColumns(?array $definition): ?array
    {
        $selected = array_values(array_filter((array) (static::row($definition, false)?->export_columns ?? [])));

        if ($selected === []) {
            return null;
        }

        return array_values(array_intersect($selected, array_keys((array) ($definition['columns'] ?? []))));
    }

    /**
     * @param  array<string, mixed>|null  $definition
     * @return array<ExportFormat>
     */
    public static function formatsFor(?array $definition): array
    {
        $formats = static::allowedFormats();
        $preferred = static::row($definition, false)?->export_format;

        if (! $preferred) {
            return $formats;
        }

        $format = ExportFormat::tryFrom($preferred);

        if ($format && in_array($format, $formats, true)) {
            return [$format, ...array_values(array_filter($formats, fn (ExportFormat $item): bool => $item !== $format))];
        }

        return $formats;
    }

    /** Ensure every discovered resource has a configuration row. */
    public static function syncRows(): void
    {
        try {
            $panel = ResourceInspector::panelId();
            $resources = ResourceInspector::resourceList();
        } catch (\Throwable) {
            return;
        }

        foreach ($resources as $resource => $definition) {
            try {
                DataTransferResource::query()->updateOrCreate(
                    [
                        'panel' => $panel,
                        'resource' => $resource,
                    ],
                    [
                        'model' => $definition['model'] ?? null,
                    ],
                );
            } catch (\Throwable) {
                // Skip resources that cannot be synced.
            }
        }

        static::flush();
    }

    public static function flush(): void
    {
        self::$global = null;
        ResourceInspector::flush();
    }
}
