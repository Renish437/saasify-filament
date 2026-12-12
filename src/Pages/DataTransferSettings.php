<?php

namespace Renish437\Saasify\Pages;

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Renish437\Saasify\SaasifyPlugin;
use Renish437\Saasify\Models\DataTransferResource;
use Renish437\Saasify\Support\DataTransfer\ClassFactory;
use Renish437\Saasify\Support\DataTransfer\ResourceInspector;
use Renish437\Saasify\Support\DataTransfer\Settings;

/** @property-read Schema $form */
class DataTransferSettings extends Page implements HasTable
{
    use InteractsWithTable;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'workspace/data-transfer';

    protected static ?int $navigationSort = 99;

    protected string $view = 'saasify::pages.data-transfer-settings';

    /** @var array<string, mixed> */
    public array $data = [];

    public static function canAccess(): bool
    {
        $panel = Filament::getCurrentPanel();
        $plugin = $panel?->hasPlugin('saasify') ? $panel->getPlugin('saasify') : null;

        return $plugin instanceof SaasifyPlugin && $plugin->canTransferData();
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-arrows-right-left';
    }

    public static function getNavigationGroup(): ?string
    {
        return __('saasify::ui.data_transfer.group');
    }

    public static function getNavigationLabel(): string
    {
        return __('saasify::ui.data_transfer.title');
    }

    public function getTitle(): string
    {
        return __('saasify::ui.data_transfer.title');
    }

    public function getSubheading(): string
    {
        return __('saasify::ui.data_transfer.description');
    }

    public function mount(): void
    {
        $this->form->fill(Settings::all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make(__('saasify::ui.data_transfer.general'))
                    ->description(__('saasify::ui.data_transfer.general_help'))
                    ->columns(2)
                    ->schema([
                        Toggle::make('import_enabled')
                            ->label(__('saasify::ui.data_transfer.import_enabled'))
                            ->helperText(__('saasify::ui.data_transfer.import_enabled_help')),
                        Toggle::make('export_enabled')
                            ->label(__('saasify::ui.data_transfer.export_enabled'))
                            ->helperText(__('saasify::ui.data_transfer.export_enabled_help')),
                        Toggle::make('show_actions')
                            ->label(__('saasify::ui.data_transfer.show_actions'))
                            ->helperText(__('saasify::ui.data_transfer.show_actions_help')),
                        Select::make('default_format')
                            ->label(__('saasify::ui.data_transfer.default_format'))
                            ->options([
                                'all' => __('saasify::ui.data_transfer.use_default'),
                                'csv' => 'CSV',
                                'xlsx' => 'XLSX',
                            ])
                            ->selectablePlaceholder(false)
                            ->native(false),
                        Toggle::make('allow_csv_import')
                            ->label(__('saasify::ui.data_transfer.allow_csv_import')),
                        Toggle::make('allow_xlsx_import')
                            ->label(__('saasify::ui.data_transfer.allow_xlsx_import')),
                        Toggle::make('allow_csv_export')
                            ->label(__('saasify::ui.data_transfer.allow_csv_export')),
                        Toggle::make('allow_xlsx_export')
                            ->label(__('saasify::ui.data_transfer.allow_xlsx_export')),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(DataTransferResource::query()
                ->where('panel', ResourceInspector::panelId()))
            ->defaultSort('resource')
            ->columns([
                TextColumn::make('resource')
                    ->label(__('saasify::ui.data_transfer.resource'))
                    ->formatStateUsing(fn (string $state): string => class_basename($state))
                    ->description(fn (DataTransferResource $record): string => class_basename($record->model))
                    ->searchable()
                    ->sortable(),
                ToggleColumn::make('import_enabled')
                    ->label(__('saasify::ui.data_transfer.import')),
                ToggleColumn::make('export_enabled')
                    ->label(__('saasify::ui.data_transfer.export')),
                SelectColumn::make('duplicate_strategy')
                    ->label(__('saasify::ui.data_transfer.duplicate_strategy'))
                    ->options(Settings::DUPLICATE_STRATEGIES)
                    ->selectablePlaceholder(false),
                TextColumn::make('export_format')
                    ->label(__('saasify::ui.data_transfer.format'))
                    ->badge()
                    ->formatStateUsing(fn (DataTransferResource $record): string => collect(Settings::formatsFor([
                        'resource' => $record->resource,
                        'model' => $record->model,
                        'columns' => [],
                    ]))
                        ->map(fn ($format): string => strtoupper($format->value))
                        ->implode(' + ')),
                TextColumn::make('unique_columns')
                    ->label(__('saasify::ui.data_transfer.unique_columns'))
                    ->formatStateUsing(fn ($state): string => is_array($state) && $state !== []
                        ? implode(', ', $state)
                        : __('saasify::ui.data_transfer.unique_auto'))
                    ->color('gray')
                    ->toggleable(),
                TextColumn::make('import_columns')
                    ->label(__('saasify::ui.data_transfer.import_columns'))
                    ->formatStateUsing(fn ($state): string => is_array($state) && $state !== []
                        ? (string) count($state)
                        : __('saasify::ui.data_transfer.all_columns'))
                    ->color('gray')
                    ->toggleable(),
                TextColumn::make('export_columns')
                    ->label(__('saasify::ui.data_transfer.export_columns'))
                    ->formatStateUsing(fn ($state): string => is_array($state) && $state !== []
                        ? (string) count($state)
                        : __('saasify::ui.data_transfer.all_columns'))
                    ->color('gray')
                    ->toggleable(),
            ])
            ->recordActions([
                Action::make('configure')
                    ->label(__('saasify::ui.data_transfer.configure'))
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->color('gray')
                    ->fillForm(fn (DataTransferResource $record): array => [
                        'import_enabled' => $record->import_enabled,
                        'export_enabled' => $record->export_enabled,
                        'export_format' => $record->export_format,
                        'duplicate_strategy' => $record->duplicate_strategy,
                        'unique_columns' => $record->unique_columns ?? [],
                        'import_columns' => $record->import_columns ?? [],
                        'export_columns' => $record->export_columns ?? [],
                    ])
                    ->form(fn (DataTransferResource $record): array => $this->columnsForm($record))
                    ->action(function (DataTransferResource $record, array $data): void {
                        $record->update([
                            'import_enabled' => (bool) ($data['import_enabled'] ?? $record->import_enabled),
                            'export_enabled' => (bool) ($data['export_enabled'] ?? $record->export_enabled),
                            'export_format' => ($data['export_format'] ?? $record->export_format) ?: null,
                            'duplicate_strategy' => $data['duplicate_strategy'] ?? $record->duplicate_strategy ?? 'update',
                            'unique_columns' => array_key_exists('unique_columns', $data)
                                ? (array_values((array) ($data['unique_columns'] ?? [])) ?: null)
                                : $record->unique_columns,
                            'import_columns' => array_key_exists('import_columns', $data)
                                ? (array_values((array) ($data['import_columns'] ?? [])) ?: null)
                                : $record->import_columns,
                            'export_columns' => array_key_exists('export_columns', $data)
                                ? (array_values((array) ($data['export_columns'] ?? [])) ?: null)
                                : $record->export_columns,
                        ]);

                        Settings::flush();

                        Notification::make()
                            ->title(__('saasify::ui.data_transfer.saved'))
                            ->success()
                            ->send();
                    }),
            ])
            ->emptyStateHeading(__('saasify::ui.data_transfer.empty'))
            ->emptyStateDescription(__('saasify::ui.data_transfer.empty_help'))
            ->paginated([10, 25, 50]);
    }

    /** @return array<int, \Filament\Schemas\Components\Component|\Filament\Forms\Components\Field> */
    protected function columnsForm(DataTransferResource $record): array
    {
        try {
            $options = ResourceInspector::columnOptionsForResource($record->resource);
        } catch (\Throwable) {
            $options = [];
        }

        $columnsUnavailable = $options === [];

        return [
            Section::make(__('saasify::ui.data_transfer.availability'))
                ->columns(2)
                ->schema([
                    Toggle::make('import_enabled')
                        ->label(__('saasify::ui.data_transfer.import')),
                    Toggle::make('export_enabled')
                        ->label(__('saasify::ui.data_transfer.export')),
                    Select::make('duplicate_strategy')
                        ->label(__('saasify::ui.data_transfer.duplicate_strategy'))
                        ->options(Settings::DUPLICATE_STRATEGIES)
                        ->selectablePlaceholder(false)
                        ->native(false),
                    Select::make('export_format')
                        ->label(__('saasify::ui.data_transfer.format'))
                        ->options([
                            'csv' => 'CSV',
                            'xlsx' => 'XLSX',
                        ])
                        ->placeholder(__('saasify::ui.data_transfer.use_default'))
                        ->selectablePlaceholder(true)
                        ->native(false),
                ]),
            Section::make(__('saasify::ui.data_transfer.unique_columns'))
                ->description($columnsUnavailable
                    ? __('saasify::ui.data_transfer.columns_unavailable')
                    : __('saasify::ui.data_transfer.unique_columns_help'))
                ->schema([
                    CheckboxList::make('unique_columns')
                        ->hiddenLabel()
                        ->options($options)
                        ->columns(3)
                        ->searchable()
                        ->bulkToggleable()
                        ->disabled($columnsUnavailable),
                ]),
            Section::make(__('saasify::ui.data_transfer.import_columns'))
                ->description($columnsUnavailable
                    ? __('saasify::ui.data_transfer.columns_unavailable')
                    : __('saasify::ui.data_transfer.import_columns_help'))
                ->collapsible()
                ->schema([
                    CheckboxList::make('import_columns')
                        ->hiddenLabel()
                        ->options($options)
                        ->columns(3)
                        ->searchable()
                        ->bulkToggleable()
                        ->disabled($columnsUnavailable),
                ]),
            Section::make(__('saasify::ui.data_transfer.export_columns'))
                ->description($columnsUnavailable
                    ? __('saasify::ui.data_transfer.columns_unavailable')
                    : __('saasify::ui.data_transfer.export_columns_help'))
                ->collapsible()
                ->schema([
                    CheckboxList::make('export_columns')
                        ->hiddenLabel()
                        ->options($options)
                        ->columns(3)
                        ->searchable()
                        ->bulkToggleable()
                        ->disabled($columnsUnavailable),
                ]),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        Settings::save([
            'import_enabled' => $state['import_enabled'] ?? false,
            'export_enabled' => $state['export_enabled'] ?? false,
            'show_actions' => $state['show_actions'] ?? false,
            'default_format' => $state['default_format'] ?? 'csv',
            'allow_csv_import' => $state['allow_csv_import'] ?? false,
            'allow_xlsx_import' => $state['allow_xlsx_import'] ?? false,
            'allow_csv_export' => $state['allow_csv_export'] ?? false,
            'allow_xlsx_export' => $state['allow_xlsx_export'] ?? false,
        ]);

        Settings::flush();

        Notification::make()
            ->title(__('saasify::ui.data_transfer.saved'))
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('appearance')
                ->label(__('saasify::ui.customizer.title'))
                ->icon('heroicon-o-paint-brush')
                ->color('gray')
                ->url(fn (): string => ThemeSettings::getUrl())
                ->visible(fn (): bool => SaasifyPlugin::current()?->canCustomize() ?? false),
            Action::make('refresh')
                ->label(__('saasify::ui.data_transfer.refresh'))
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(function (): void {
                    Settings::flush();
                    ClassFactory::clear();
                    ResourceInspector::flush();
                    Settings::syncRows();

                    Notification::make()
                        ->title(__('saasify::ui.data_transfer.refreshed'))
                        ->success()
                        ->send();
                }),
        ];
    }
}
