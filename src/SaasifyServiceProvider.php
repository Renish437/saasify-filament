<?php

namespace Renish437\Saasify;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Renish437\Saasify\Support\DataTransfer\ClassFactory;
use Renish437\Saasify\Support\TableDataActions;

class SaasifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        ClassFactory::register();
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'saasify');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'saasify');

        $migrations = [
            __DIR__.'/../database/migrations/2026_11_14_000000_create_saasify_theme_preferences_table.php' => database_path('migrations/2026_11_14_000000_create_saasify_theme_preferences_table.php'),
            __DIR__.'/../database/migrations/2026_11_15_000000_create_saasify_data_transfer_settings_table.php' => database_path('migrations/2026_11_15_000000_create_saasify_data_transfer_settings_table.php'),
            __DIR__.'/../database/migrations/2026_11_16_000001_create_exports_table.php' => database_path('migrations/2026_11_16_000001_create_exports_table.php'),
            __DIR__.'/../database/migrations/2026_11_16_000002_create_imports_table.php' => database_path('migrations/2026_11_16_000002_create_imports_table.php'),
            __DIR__.'/../database/migrations/2026_11_16_000003_create_failed_import_rows_table.php' => database_path('migrations/2026_11_16_000003_create_failed_import_rows_table.php'),
            __DIR__.'/../database/migrations/2026_12_12_172615_create_notifications_table.php' => database_path('migrations/2026_12_12_172615_create_notifications_table.php'),
        ];

        $this->publishesMigrations($migrations, 'saasify-theme-migrations');
        $this->publishesMigrations($migrations, 'saasify-migrations');

        FilamentAsset::register([
            Css::make('theme', __DIR__.'/../resources/css/theme.css')->loadedOnRequest(),
            Css::make('customization', __DIR__.'/../resources/css/customization.css')->loadedOnRequest(),
            Css::make('admin-theme', __DIR__.'/../resources/css/filament/admin/theme.css')->loadedOnRequest(),
        ], package: 'renish437/saasify-filament');

        $this->configureTables();
        $this->enforceTablePreferences();
        $this->configureNotifications();
        $this->configureActionIcons();
        $this->configureFileUploads();
        $this->registerFileUploadCleanup();
    }

    protected function configureActionIcons(): void
    {
        $guard = static fn (): bool => (bool) Filament::getCurrentPanel()?->hasPlugin('saasify');

        if (class_exists(CreateAction::class)) {
            CreateAction::configureUsing(function (CreateAction $action) use ($guard): void {
                if ($guard() && blank($action->getIcon())) {
                    $action->icon('heroicon-o-plus-circle');
                }
            });
        }

        if (class_exists(EditAction::class)) {
            EditAction::configureUsing(function (EditAction $action) use ($guard): void {
                if ($guard() && blank($action->getIcon())) {
                    $action->icon('heroicon-o-pencil-square');
                }
            });
        }

        if (class_exists(ViewAction::class)) {
            ViewAction::configureUsing(function (ViewAction $action) use ($guard): void {
                if ($guard() && blank($action->getIcon())) {
                    $action->icon('heroicon-o-eye');
                }
            });
        }

        if (class_exists(DeleteAction::class)) {
            DeleteAction::configureUsing(function (DeleteAction $action) use ($guard): void {
                if ($guard() && blank($action->getIcon())) {
                    $action->icon('heroicon-o-trash');
                }
            });
        }

        // Create/save/delete form actions on resource pages (e.g. Create, Save changes, Delete).
        if (class_exists(Action::class)) {
            Action::configureUsing(function (Action $action) use ($guard): void {
                if (! $guard() || filled($action->getIcon())) {
                    return;
                }

                $name = (string) $action->getName();

                if (in_array($name, ['create', 'createAnother', 'create_another'], true)) {
                    $action->icon('heroicon-o-plus-circle');

                    return;
                }

                if (in_array($name, ['save', 'saveChanges', 'save_changes', 'submit'], true)) {
                    $action->icon('heroicon-o-check-circle');

                    return;
                }

                if (in_array($name, ['applyFilters', 'apply_filters'], true)) {
                    $action->icon('heroicon-o-funnel');

                    return;
                }

                if (in_array($name, ['resetFilters', 'reset_filters'], true)) {
                    $action->icon('heroicon-o-arrow-path');

                    return;
                }

                if ($name === 'delete') {
                    $action->icon('heroicon-o-trash');
                }
            });
        }
    }

    protected function configureFileUploads(): void
    {
        if (! class_exists(FileUpload::class)) {
            return;
        }

        FileUpload::configureUsing(function (FileUpload $component): void {
            if (! Filament::getCurrentPanel()?->hasPlugin('saasify')) {
                return;
            }

            try {
                // Keep existing explicit behavior, but ensure uploads can be removed
                // and old stored files are cleaned up when replaced where supported.
                $component->deletable();
                $component->openable();

                if (method_exists($component, 'deleteUploadedFileUsing')) {
                    $component->deleteUploadedFileUsing(function (?string $file, ...$args): void {
                        $this->deleteStoredUpload($file);
                    });
                }
            } catch (\Throwable) {
                return;
            }
        });
    }

    protected function registerFileUploadCleanup(): void
    {
        // When a record is updated, remove files that were replaced or cleared from FileUpload-backed attributes.
        try {
            Model::updating(function (Model $model): void {
                if (! Filament::getCurrentPanel()?->hasPlugin('saasify')) {
                    // Still useful in package context; only act for app models during panel requests.
                }

                foreach (array_keys($model->getDirty()) as $attribute) {
                    $original = $model->getOriginal($attribute);
                    $current = $model->getAttribute($attribute);

                    foreach ($this->extractUploadPaths($original) as $path) {
                        if (! in_array($path, $this->extractUploadPaths($current), true)) {
                            $this->deleteStoredUpload($path);
                        }
                    }
                }
            });

            Model::deleting(function (Model $model): void {
                foreach ($model->getAttributes() as $value) {
                    foreach ($this->extractUploadPaths($value) as $path) {
                        $this->deleteStoredUpload($path);
                    }
                }
            });
        } catch (\Throwable) {
            return;
        }
    }

    /**
     * @return array<int, string>
     */
    protected function extractUploadPaths(mixed $value): array
    {
        if (is_string($value)) {
            $value = trim($value);

            if ($value === '') {
                return [];
            }

            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $value = $decoded;
            } else {
                return $this->looksLikeStoredPath($value) ? [$value] : [];
            }
        }

        if (! is_array($value)) {
            return [];
        }

        $paths = [];

        foreach (Arr::flatten($value) as $item) {
            if (is_string($item) && $this->looksLikeStoredPath($item)) {
                $paths[] = $item;
            }
        }

        return array_values(array_unique($paths));
    }

    protected function looksLikeStoredPath(string $path): bool
    {
        $path = trim($path);

        if ($path === '' || str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:') || str_starts_with($path, 'blob:') || str_starts_with($path, '/')) {
            return false;
        }

        // Avoid deleting plain scalar values; uploads usually contain a path/filename.
        return str_contains($path, '/') || (bool) preg_match('/\.[a-z0-9]{2,5}$/i', $path);
    }

    protected function deleteStoredUpload(?string $file): void
    {
        if (! is_string($file)) {
            return;
        }

        $file = trim($file);

        if (! $this->looksLikeStoredPath($file)) {
            return;
        }

        $disks = array_values(array_unique(array_filter([
            config('filament.default_filesystem_disk'),
            config('filesystems.default'),
            'public',
            'local',
        ])));

        foreach ($disks as $disk) {
            try {
                $storage = Storage::disk($disk);
                if ($storage->exists($file)) {
                    $storage->delete($file);

                    return;
                }
            } catch (\Throwable) {
                continue;
            }
        }

        // Fallback for direct public/storage paths.
        try {
            $publicPath = public_path('storage/' . ltrim($file, '/'));
            if (is_file($publicPath)) {
                @unlink($publicPath);
            }
        } catch (\Throwable) {
            // ignore
        }
    }

    protected function configureNotifications(): void
    {
        if (! class_exists(Notification::class)) {
            return;
        }

        Notification::configureUsing(function (Notification $notification): void {
            if (! Filament::getCurrentPanel()?->hasPlugin('saasify')) {
                return;
            }

            try {
                $duration = SaasifyPlugin::currentPreferences()['toast_duration'] ?? null;
            } catch (\Throwable) {
                return;
            }

            if ($duration === null) {
                return;
            }

            if ($duration === 'persistent') {
                $notification->persistent();

                return;
            }

            $notification->duration(max(1, (int) $duration) * 1000);
        });
    }

    protected function configureTables(): void
    {
        if (! class_exists(Table::class)) {
            return;
        }

        Table::configureUsing(function (Table $table): Table {
            $table = $this->applyFilterPreferences($table);
            $this->applyDataActions($table);

            return $table;
        });
    }

    /**
     * While a queued import is still running the table polls itself, so the
     * imported rows show up without the user reloading the page.
     */
    protected function applyImportAutoRefresh(Table $table): void
    {
        try {
            if (! TableDataActions::hasRecentImportActivity()) {
                return;
            }

            $table->poll('3s');
        } catch (\Throwable) {
            return;
        }
    }

    protected function enforceTablePreferences(): void
    {
        if (! class_exists(Livewire::class) || ! interface_exists(HasTable::class)) {
            return;
        }

        Livewire::listen('render', function (mixed $component): void {
            if (! $component instanceof HasTable) {
                return;
            }

            if (! Filament::getCurrentPanel()?->hasPlugin('saasify')) {
                return;
            }

            try {
                $table = $component->getTable();
            } catch (\Throwable) {
                return;
            }

            if ($table instanceof Table) {
                $this->applyFilterPreferences($table);
                // Refreshing is evaluated at render time so an import started by
                // the current request is already visible to the check.
                $this->applyImportAutoRefresh($table);
                // Do not push actions here: actions must be registered at configuration/mount time
                // for modals to work correctly.
            }
        });
    }

    protected function applyDataActions(Table $table): void
    {
        try {
            if (! TableDataActions::isEnabled()) {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        try {
            $actions = TableDataActions::actionsForTable($table);

            $existingHeader = array_map(
                static fn ($action) => method_exists($action, 'getName') ? (string) $action->getName() : '',
                $table->getHeaderActions()
            );

            foreach ($actions['header'] as $action) {
                $name = method_exists($action, 'getName') ? (string) $action->getName() : '';

                if ($name !== '' && in_array($name, $existingHeader, true)) {
                    continue;
                }

                $table->pushHeaderActions([$action]);
                $existingHeader[] = $name;
            }

            $existingToolbar = array_map(
                static fn ($action) => method_exists($action, 'getName') ? (string) $action->getName() : '',
                $table->getToolbarActions()
            );

            foreach ($actions['bulk'] as $action) {
                $name = method_exists($action, 'getName') ? (string) $action->getName() : '';

                if ($name !== '' && in_array($name, $existingToolbar, true)) {
                    continue;
                }

                $table->pushToolbarActions([$action]);
                $existingToolbar[] = $name;
            }
        } catch (\Throwable) {
            return;
        }
    }

    protected function applyFilterPreferences(Table $table): Table
    {
        $plugin = SaasifyPlugin::current();

        if (! $plugin instanceof SaasifyPlugin) {
            return $table;
        }

        try {
            $preferences = $plugin->getThemePreferences();
        } catch (\Throwable) {
            return $table;
        }

        return $table
            ->filtersLayout(SaasifyPlugin::filtersLayoutEnum($preferences['filters_layout']))
            ->filtersFormColumns(max(1, (int) $preferences['filters_columns']))
            ->filtersFormWidth(SaasifyPlugin::filtersFormWidth($preferences['filters_width']))
            ->filtersResetActionPosition($preferences['filters_reset'] === 'footer'
                ? FiltersResetActionPosition::Footer
                : FiltersResetActionPosition::Header);
    }
}
