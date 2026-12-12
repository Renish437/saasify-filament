<?php

namespace Renish437\Saasify\Support\DataTransfer;

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Discovers every Filament resource registered on the panel and inspects its
 * Eloquent model/table so import and export columns need no manual wiring.
 */
final class ResourceInspector
{
    /** Columns that must never be exported or imported. */
    protected const SENSITIVE = [
        'password', 'password_confirmation', 'remember_token', 'api_token',
        'token', 'secret', 'two_factor_secret', 'two_factor_recovery_codes',
        'stripe_secret', 'private_key',
    ];

    /** Automatically generated columns that are excluded by default. */
    protected const GENERATED = ['created_at', 'updated_at', 'deleted_at'];

    /** Preferred human-readable attributes when resolving a related record. */
    protected const DISPLAY_ATTRIBUTES = ['name', 'title', 'code', 'email', 'slug', 'label', 'key'];

    /** @var array<string, array<string, array<string, mixed>>|null> */
    protected static array $cache = [];

    public static function panel(): ?Panel
    {
        try {
            return Filament::getCurrentPanel() ?? Filament::getPanel('admin');
        } catch (\Throwable) {
            return null;
        }
    }

    public static function panelId(): string
    {
        return static::panel()?->getId() ?? 'admin';
    }

    /**
     * Lightweight resource list (no schema introspection), keyed by resource class.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function resourceList(?Panel $panel = null): array
    {
        $panel ??= static::panel();

        if (! $panel) {
            return [];
        }

        $definitions = [];

        try {
            $resourceClasses = $panel->getResources();
        } catch (\Throwable) {
            $resourceClasses = [];
        }

        foreach ($resourceClasses as $resourceClass) {
            if (! is_string($resourceClass) || ! class_exists($resourceClass) || ! method_exists($resourceClass, 'getModel')) {
                continue;
            }

            try {
                $model = $resourceClass::getModel();
            } catch (\Throwable) {
                continue;
            }

            if (! is_string($model) || $model === '') {
                continue;
            }

            $label = class_basename($resourceClass);

            try {
                $label = (string) $resourceClass::getPluralModelLabel();
            } catch (\Throwable) {
                // keep fallback
            }

            $definitions[$resourceClass] = [
                'resource' => $resourceClass,
                'panel' => $panel->getId(),
                'model' => $model,
                'label' => $label,
            ];
        }

        ksort($definitions);

        return $definitions;
    }

    /**
     * Every discovered resource with full schema definitions, keyed by resource class.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function resources(?Panel $panel = null): array
    {
        $panel ??= static::panel();

        if (! $panel) {
            return [];
        }

        $cacheKey = 'panel:'.$panel->getId();

        if (array_key_exists($cacheKey, self::$cache)) {
            return self::$cache[$cacheKey] ?? [];
        }

        $definitions = [];

        foreach (static::resourceList($panel) as $resourceClass => $basic) {
            try {
                $definition = static::forResource($resourceClass, $panel);
            } catch (\Throwable) {
                $definition = null;
            }

            if ($definition !== null) {
                $definitions[$resourceClass] = $definition;
            }
        }

        ksort($definitions);

        return self::$cache[$cacheKey] = $definitions;
    }

    /** @return array<string, mixed>|null */
    public static function forResource(string $resourceClass, ?Panel $panel = null): ?array
    {
        if (! class_exists($resourceClass) || ! method_exists($resourceClass, 'getModel')) {
            return null;
        }

        $model = $resourceClass::getModel();

        if (! is_string($model) || ! class_exists($model)) {
            return null;
        }

        $definition = static::fromModel($model);

        if ($definition === null) {
            return null;
        }

        $definition['resource'] = $resourceClass;
        $definition['panel'] = ($panel ?? static::panel())?->getId() ?? 'admin';

        try {
            $definition['label'] = (string) $resourceClass::getPluralModelLabel();
        } catch (\Throwable) {
            // Fall back to the table-derived label.
        }

        try {
            $definition['navigation_group'] = (string) ($resourceClass::getNavigationGroup() ?? '');
        } catch (\Throwable) {
            $definition['navigation_group'] = '';
        }

        return $definition;
    }

    /** @return array<string, mixed>|null */
    public static function forModel(?string $model): ?array
    {
        if (! is_string($model) || $model === '') {
            return null;
        }

        foreach (static::resourceList() as $resourceClass => $basic) {
            if (($basic['model'] ?? null) === $model) {
                return static::forResource($resourceClass);
            }
        }

        return static::fromModel($model);
    }

    /** @return array<string, mixed>|null */
    public static function fromModel(string $model): ?array
    {
        if (! class_exists($model) || ! is_subclass_of($model, Model::class)) {
            return null;
        }

        /** @var Model $instance */
        $instance = new $model();
        $table = $instance->getTable();

        try {
            $schema = Schema::connection($instance->getConnectionName());
        } catch (\Throwable) {
            return null;
        }

        try {
            if (! $schema->hasTable($table)) {
                return null;
            }

            $rawColumns = $schema->getColumns($table);
            $rawIndexes = $schema->getIndexes($table);
            $rawForeignKeys = $schema->getForeignKeys($table);
        } catch (\Throwable) {
            return null;
        }

        $casts = $instance->getCasts();
        $keyName = $instance->getKeyName();
        $columns = [];

        $foreignKeys = [];

        foreach ($rawForeignKeys as $foreignKey) {
            foreach ((array) ($foreignKey['columns'] ?? []) as $foreignColumn) {
                $foreignKeys[$foreignColumn] = $foreignKey;
            }
        }

        foreach ($rawColumns as $rawColumn) {
            $name = (string) ($rawColumn['name'] ?? '');

            if ($name === '' || $name === $keyName || ($rawColumn['auto_increment'] ?? false)) {
                continue;
            }

            if (in_array($name, self::GENERATED, true) || static::isSensitive($name)) {
                continue;
            }

            if (filled($rawColumn['generation'] ?? null)) {
                continue;
            }

            $typeName = strtolower((string) ($rawColumn['type_name'] ?? $rawColumn['type'] ?? ''));
            $cast = $casts[$name] ?? null;
            $castName = is_string($cast) ? strtolower($cast) : null;
            $enumClass = is_string($cast) && enum_exists($cast) ? $cast : null;

            $isJson = in_array($typeName, ['json', 'jsonb'], true)
                || in_array($castName, ['array', 'json', 'object', 'collection', 'encrypted:array', 'encrypted:json'], true);

            $isBoolean = $typeName === 'boolean' || in_array($castName, ['bool', 'boolean'], true);

            $isDate = in_array($castName, ['date', 'datetime', 'custom_datetime', 'immutable_date', 'immutable_datetime', 'timestamp'], true)
                || in_array($typeName, ['date', 'datetime', 'datetimetz', 'timestamp', 'timestamptz'], true);

            $foreignKey = $foreignKeys[$name] ?? null;
            $foreign = null;

            if ($foreignKey !== null) {
                $foreignTable = (string) ($foreignKey['foreign_table'] ?? '');
                $foreignModel = static::modelForTable($foreignTable);
                $foreign = [
                    'table' => $foreignTable,
                    'model' => $foreignModel,
                    'display' => $foreignModel ? static::displayAttributeFor($foreignModel) : null,
                ];
            }

            $baseLabel = $foreignKey !== null
                ? Str::headline(Str::beforeLast($name, '_id')).' ID'
                : Str::headline($name);

            $columns[$name] = [
                'name' => $name,
                'label' => $baseLabel,
                'type' => $typeName,
                'cast' => is_string($cast) ? $cast : null,
                'enum' => $enumClass,
                'nullable' => (bool) ($rawColumn['nullable'] ?? true),
                'default' => $rawColumn['default'] ?? null,
                'foreign' => $foreign,
                'boolean' => $isBoolean,
                'date' => $isDate,
                'json' => $isJson,
                'integer' => in_array($typeName, ['integer', 'bigint', 'smallint', 'tinyint', 'mediumint', 'unsignedbiginteger', 'unsignedinteger', 'unsignedsmallinteger', 'unsignedtinyinteger'], true),
                'numeric' => in_array($typeName, ['integer', 'bigint', 'smallint', 'tinyint', 'mediumint', 'decimal', 'numeric', 'float', 'double', 'real'], true),
            ];
        }

        $unique = [];

        foreach ($rawIndexes as $index) {
            if (! ($index['unique'] ?? false) || ($index['primary'] ?? false)) {
                continue;
            }

            $indexColumns = array_values(array_filter(
                (array) ($index['columns'] ?? []),
                static fn ($column): bool => isset($columns[$column]),
            ));

            if ($indexColumns !== []) {
                $unique[] = $indexColumns;
            }
        }

        return [
            'resource' => null,
            'model' => $model,
            'table' => $table,
            'panel' => static::panelId(),
            'label' => Str::headline(class_basename($model)),
            'navigation_group' => '',
            'primary_key' => $keyName,
            'columns' => $columns,
            'unique' => $unique,
            'display_attribute' => static::displayAttributeFor($model),
        ];
    }

    public static function modelForTable(string $table): ?string
    {
        if ($table === '') {
            return null;
        }

        foreach (static::resourceList() as $definition) {
            $model = $definition['model'] ?? null;

            if (! is_string($model) || ! class_exists($model)) {
                continue;
            }

            try {
                if ((new $model())->getTable() === $table) {
                    return $model;
                }
            } catch (\Throwable) {
                continue;
            }
        }

        $candidate = 'App\\Models\\'.Str::studly(Str::singular($table));

        return class_exists($candidate) && is_subclass_of($candidate, Model::class) ? $candidate : null;
    }

    /**
     * Fast column name/options lookup for configuration UIs (no deep schema introspection).
     *
     * @return array<string, string>
     */
    public static function columnOptionsForResource(string $resourceClass): array
    {
        if (! class_exists($resourceClass) || ! method_exists($resourceClass, 'getModel')) {
            return [];
        }

        try {
            $model = $resourceClass::getModel();
        } catch (\Throwable) {
            return [];
        }

        if (! is_string($model) || ! class_exists($model) || ! is_subclass_of($model, Model::class)) {
            return [];
        }

        try {
            /** @var Model $instance */
            $instance = new $model();
            $table = $instance->getTable();
            $connection = $instance->getConnectionName();
            $keyName = $instance->getKeyName();

            $names = Schema::connection($connection)->getColumnListing($table);
        } catch (\Throwable) {
            return [];
        }

        $options = [];

        foreach ($names as $name) {
            $name = (string) $name;

            if ($name === '' || $name === $keyName) {
                continue;
            }

            if (in_array($name, self::GENERATED, true) || static::isSensitive($name)) {
                continue;
            }

            $label = str_ends_with($name, '_id')
                ? Str::headline(Str::beforeLast($name, '_id')).' ID'
                : Str::headline($name);

            $options[$name] = $label.' ('.$name.')';
        }

        return $options;
    }

    public static function displayAttributeFor(string $model): ?string
    {
        try {
            /** @var Model $instance */
            $instance = new $model();
            $schema = Schema::connection($instance->getConnectionName());
            $available = $schema->getColumnListing($instance->getTable());
        } catch (\Throwable) {
            return null;
        }

        foreach (self::DISPLAY_ATTRIBUTES as $attribute) {
            if (in_array($attribute, $available, true)) {
                return $attribute;
            }
        }

        return null;
    }

    protected static function isSensitive(string $name): bool
    {
        $name = strtolower($name);

        if (in_array($name, self::SENSITIVE, true)) {
            return true;
        }

        foreach (['password', 'token', 'secret', 'api_key', 'api_secret', 'private_key', 'remember'] as $needle) {
            if (str_contains($name, $needle)) {
                return true;
            }
        }

        return false;
    }

    /** Flush the discovery cache (used after settings changes). */
    public static function flush(): void
    {
        self::$cache = [];
    }

    /** A lightweight list used by settings UIs. */
    public static function options(): array
    {
        $options = [];

        foreach (static::resources() as $definition) {
            $options[(string) $definition['resource']] = (string) $definition['label'];
        }

        return $options;
    }
}
