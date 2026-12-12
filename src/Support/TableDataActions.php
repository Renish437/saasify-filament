<?php

namespace Renish437\Saasify\Support;

use Filament\Actions\Action;
use Filament\Actions\ExportAction;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Actions\Imports\Models\Import;
use Filament\Facades\Filament;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Renish437\Saasify\SaasifyPlugin;
use Renish437\Saasify\Support\DataTransfer\ClassFactory;
use Renish437\Saasify\Support\DataTransfer\ResourceInspector;
use Renish437\Saasify\Support\DataTransfer\Settings;
use Renish437\Saasify\Support\DataTransfer\SpreadsheetImportAction;

/**
 * Builds the import/export actions injected into every resource table by the
 * centralized data transfer manager.
 */
class TableDataActions
{
    public static function isEnabled(): bool
    {
        try {
            $panel = Filament::getCurrentPanel();

            if ($panel) {
                if (! $panel->hasPlugin('saasify')) {
                    return false;
                }

                return $panel->getPlugin('saasify') instanceof SaasifyPlugin;
            }

            // During early boot/configure there may be no current panel; enable if any panel has the plugin.
            foreach (Filament::getPanels() as $registeredPanel) {
                if ($registeredPanel->hasPlugin('saasify') && $registeredPanel->getPlugin('saasify') instanceof SaasifyPlugin) {
                    return true;
                }
            }
        } catch (\Throwable) {
            return false;
        }

        return false;
    }

    /**
     * Resolve the table model without touching the table's own (not yet set)
     * query. Tables are configured before their query is assigned, so
     * `$table->getModel()` returns null at that point and would also poison
     * Filament's model cache.
     */
    public static function modelForTable(Table $table): ?string
    {
        try {
            $livewire = $table->getLivewire();
        } catch (\Throwable) {
            return null;
        }

        if ($livewire instanceof \Filament\Resources\Pages\ListRecords) {
            try {
                /** @var class-string|null $resource */
                $resource = $livewire::getResource();

                if (is_string($resource) && class_exists($resource) && method_exists($resource, 'getModel')) {
                    $model = $resource::getModel();

                    if (is_string($model) && $model !== '' && class_exists($model)) {
                        return $model;
                    }
                }
            } catch (\Throwable) {
                // Not a standard resource page.
            }
        }

        return null;
    }

    /**
     * Actions for a table, based on automatic resource discovery and settings.
     *
     * @return array{header: array<int, Action>, bulk: array<int, Action>}
     */
    public static function actionsForTable(Table $table): array
    {
        $empty = ['header' => [], 'bulk' => []];

        if (! static::isEnabled()) {
            return $empty;
        }

        $model = static::modelForTable($table);

        if ($model === null) {
            return $empty;
        }

        $definition = ResourceInspector::forModel($model);

        if ($definition === null) {
            return $empty;
        }

        $header = [];
        $bulk = [];

        // When the migration tables are missing (package installed but
        // `vendor:publish` + `migrate` not run yet), hide the buttons instead
        // of crashing on click with "no such table: exports/imports".
        if (! static::tablesReady()) {
            return $empty;
        }

        try {
            $import = static::importAction($definition);
            $export = static::exportAction($definition);

            if ($import) {
                $header[] = $import;
            }

            if ($export) {
                $header[] = $export;

                // Bulk actions are kept in the header actions: table toolbar
                // actions defined by the resource overwrite anything pushed
                // during table configuration. Filament renders header bulk
                // actions inside the toolbar once records are selected.
                $header[] = ExportBulkAction::make('export-selected')
                    ->label(__('saasify::ui.data_transfer.export_selected'))
                    ->exporter(ClassFactory::exporter($model))
                    ->icon('heroicon-o-arrow-down-tray')
                    ->formats(Settings::formatsFor($definition));
            }
        } catch (\Throwable) {
            return $empty;
        }

        return ['header' => $header, 'bulk' => $bulk];
    }

    /**
     * Filament's Export/Import actions write to the `exports` / `imports`
     * tables on click, so the buttons only make sense after those migrations
     * have run. The package settings tables are read defensively already;
     * the core Filament writes are not.
     */
    protected static function tablesReady(): bool
    {
        try {
            return Schema::hasTable('exports') && Schema::hasTable('imports');
        } catch (\Throwable) {
            return false;
        }
    }

    /** @param array<string, mixed>|null $definition */
    public static function importAction(?array $definition): ?Action
    {
        if ($definition === null || ! Settings::importEnabled($definition)) {
            return null;
        }

        if (! static::can($definition, 'create')) {
            return null;
        }

        try {
            $importer = ClassFactory::importer((string) $definition['model']);

            return SpreadsheetImportAction::make()
                ->importer($importer)
                ->acceptedExtensions(Settings::importExtensions())
                ->icon('heroicon-o-arrow-up-tray')
                ->chunkSize(100);
        } catch (\Throwable) {
            return null;
        }
    }

    /** @param array<string, mixed>|null $definition */
    public static function exportAction(?array $definition): ?Action
    {
        if ($definition === null || ! Settings::exportEnabled($definition)) {
            return null;
        }

        if (! static::can($definition, 'viewAny')) {
            return null;
        }

        try {
            $exporter = ClassFactory::exporter((string) $definition['model']);

            return ExportAction::make()
                ->exporter($exporter)
                ->icon('heroicon-o-arrow-down-tray')
                ->formats(Settings::formatsFor($definition));
        } catch (\Throwable) {
            return null;
        }
    }

    /** @param array<string, mixed> $definition */
    protected static function can(array $definition, string $ability): bool
    {
        $resource = $definition['resource'] ?? null;

        // Administrators can always import/export, even for resources whose
        // create/viewAny policies are restricted for regular users.
        try {
            $user = \Filament\Facades\Filament::auth()->user();
            if (is_object($user) && method_exists($user, 'isAdmin') && $user->isAdmin()) {
                return true;
            }
        } catch (\Throwable) {
            // Fall through to the policy check below.
        }

        if (! is_string($resource) || ! class_exists($resource)) {
            return true;
        }

        try {
            return match ($ability) {
                'create' => method_exists($resource, 'canCreate') ? (bool) $resource::canCreate() : true,
                default => method_exists($resource, 'canViewAny') ? (bool) $resource::canViewAny() : true,
            };
        } catch (\Throwable) {
            return true;
        }
    }

    /**
     * Whether the current user has an import that is still running (or finished
     * a moment ago). Tables poll while this is true so freshly imported rows
     * appear without a page reload.
     */
    public static function hasRecentImportActivity(int $minutes = 30, int $graceSeconds = 10): bool
    {
        try {
            if (! static::isEnabled()) {
                return false;
            }

            if (! class_exists(Import::class)) {
                return false;
            }

            $user = Filament::auth()->user();

            if ($user === null) {
                return false;
            }

            $grace = now()->subSeconds($graceSeconds);

            return Import::query()
                ->where('user_id', $user->getAuthIdentifier())
                ->where('created_at', '>=', now()->subMinutes($minutes))
                ->where(function ($query) use ($grace): void {
                    $query->whereNull('completed_at')->orWhere('completed_at', '>=', $grace);
                })
                ->exists();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * @deprecated The manager injects actions automatically; explicit class
     *             names are no longer required and are ignored.
     *
     * @param  class-string|null  $exporter
     * @param  class-string|null  $importer
     * @return array<int, Action>
     */
    public static function headerActions(?string $exporter = null, ?string $importer = null): array
    {
        return [];
    }

    /**
     * @deprecated The manager injects actions automatically.
     *
     * @param  class-string|null  $exporter
     * @return array<int, Action>
     */
    public static function bulkActions(?string $exporter = null): array
    {
        return [];
    }

    /**
     * @deprecated Use the generic importer, which resolves relations by id or display column.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<int, string>  $attributes
     */
    public static function resolveRelatedId(string $modelClass, mixed $state, array $attributes = []): ?int
    {
        if ($state === null) {
            return null;
        }

        $state = trim((string) $state);

        if ($state === '') {
            return null;
        }

        $query = $modelClass::query()->where('id', $state);

        foreach ($attributes as $attribute) {
            $query->orWhere($attribute, $state);
        }

        return $query->value('id');
    }
}
