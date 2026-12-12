<?php

namespace Renish437\Saasify\Pages;

use Filament\Facades\Filament;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Illuminate\Support\Arr;
use Renish437\Saasify\SaasifyPlugin;
use Renish437\Saasify\Support\ThemeOptions;

/** @property-read Schema $form */
class ThemeSettings extends Page
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'workspace';

    protected string $view = 'saasify::pages.theme-settings';

    protected Width | string | null $maxContentWidth = Width::Full;

    /** @var array<string, mixed> */
    public array $data = [];

    /** Options best presented as segmented buttons instead of a dropdown. */
    protected const TOGGLE_OPTIONS = [
        'accent', 'accent_gradient', 'density', 'contrast', 'brightness', 'table_stripes', 'table_width', 'button_style', 'input_style',
        'input_size', 'input_width', 'input_radius', 'input_border', 'input_focus', 'input_shadow', 'input_align', 'input_text', 'input_sharpness', 'search_align', 'field_spacing', 'label_style',
        'label_position', 'label_size', 'helper_text', 'required_style', 'choice_size', 'choice_color', 'toggle_size', 'button_gradient', 'button_size', 'button_elevation', 'header_height', 'sidebar_width', 'search_width', 'search_topbar_position',
        'filters_columns', 'filters_width', 'filters_reset',
        'sidebar_toggle', 'child_icons', 'child_connector', 'active_style',
        'topbar_style', 'topbar_sticky', 'topbar_title', 'group_icons',
        'breadcrumbs', 'section_style', 'wizard_style', 'stat_style', 'modal_backdrop',
        'toast_width', 'toast_style', 'toast_icon', 'toast_icon_size', 'toast_close',
        'toast_radius', 'toast_shadow', 'toast_border', 'toast_title', 'toast_body',
        'toast_motion', 'toast_speed', 'toast_progress', 'toast_progress_type',
        'auth_layout', 'auth_login_layout', 'auth_register_layout', 'auth_reset_layout', 'auth_verify_layout', 'auth_profile_layout',
        'auth_theme_toggle', 'auth_media_position', 'auth_media_size', 'auth_media_blur', 'auth_media_alt',
    ];

    /** Preview panes, one per settings group, so every control has a matching sample. */
    protected const PREVIEW_MODES = ['shell', 'nav', 'search', 'color', 'tables', 'forms', 'surfaces', 'notices', 'auth'];

    /** Which preview pane should focus when a given option changes. */
    protected const PREVIEW_BY_OPTION = [
        'layout' => 'shell', 'sidebar' => 'shell', 'workspace' => 'shell', 'content_width' => 'shell', 'header_style' => 'shell', 'header_height' => 'shell', 'sidebar_width' => 'shell',
        'active_style' => 'nav', 'sidebar_toggle' => 'nav', 'group_icons' => 'nav', 'child_icons' => 'nav', 'child_connector' => 'nav',
        'search_position' => 'search', 'search_width' => 'search', 'search_topbar_position' => 'search', 'breadcrumbs' => 'search',
        'topbar_style' => 'search', 'topbar_sticky' => 'search', 'topbar_title' => 'search',
        'palette' => 'color', 'accent' => 'color', 'accent_gradient' => 'color', 'radius' => 'color', 'surface' => 'color',
        'contrast' => 'color', 'brightness' => 'color',
        'filters_layout' => 'tables', 'filters_columns' => 'tables', 'filters_width' => 'tables', 'filters_reset' => 'tables',
        'table_stripes' => 'tables', 'table_width' => 'tables', 'density' => 'tables',
        'input_style' => 'forms', 'input_size' => 'forms', 'input_width' => 'forms', 'input_radius' => 'forms', 'input_border' => 'forms',
        'input_focus' => 'forms', 'input_shadow' => 'forms', 'input_align' => 'forms', 'input_text' => 'forms', 'input_sharpness' => 'forms', 'search_align' => 'search', 'label_position' => 'forms', 'label_size' => 'forms', 'helper_text' => 'forms',
        'required_style' => 'forms', 'choice_size' => 'forms', 'choice_color' => 'forms', 'toggle_size' => 'forms', 'button_gradient' => 'forms', 'button_size' => 'forms', 'button_elevation' => 'forms',
        'section_style' => 'surfaces', 'wizard_style' => 'surfaces', 'modal_backdrop' => 'surfaces', 'stat_style' => 'surfaces',
        'toast_position' => 'notices', 'toast_width' => 'notices', 'toast_style' => 'notices',
        'toast_icon' => 'notices', 'toast_close' => 'notices', 'toast_duration' => 'notices',
        'toast_progress' => 'notices', 'toast_progress_type' => 'notices',
        'toast_preset' => 'notices', 'toast_radius' => 'notices', 'toast_shadow' => 'notices',
        'auth_layout' => 'auth', 'auth_login_layout' => 'auth', 'auth_register_layout' => 'auth', 'auth_reset_layout' => 'auth', 'auth_verify_layout' => 'auth',
        'auth_profile_layout' => 'auth',
        'auth_media' => 'auth', 'auth_theme_toggle' => 'auth',
        'auth_media_position' => 'auth', 'auth_media_size' => 'auth', 'auth_media_blur' => 'auth', 'auth_media_alt' => 'auth',

        'toast_border' => 'notices', 'toast_icon_size' => 'notices', 'toast_title' => 'notices',
        'toast_body' => 'notices', 'toast_motion' => 'notices', 'toast_speed' => 'notices',
        'toast_duration' => 'notices', 'toast_progress' => 'notices', 'toast_progress_type' => 'notices',
    ];

    public string $previewMode = 'shell';

    /** Fields that need more horizontal room (long option lists / full-width controls). */
    protected const WIDE_OPTIONS = [
        'filters_layout', 'accent', 'layout', 'search_position', 'search_width', 'search_topbar_position', 'content_width', 'sidebar', 'header_height', 'sidebar_width',
        'input_width', 'input_radius', 'input_align', 'label_position', 'field_spacing', 'toast_position', 'toast_preset', 'toast_style', 'toast_duration', 'toast_progress_type',
    ];

    /** One-click notification looks that write several toast options at once. */
    protected const TOAST_PRESETS = [
        'default' => [
            'toast_style' => 'minimal', 'toast_width' => 'md', 'toast_radius' => 'md',
            'toast_shadow' => 'soft', 'toast_border' => 'subtle', 'toast_icon' => 'soft', 'toast_icon_size' => 'md',
            'toast_title' => 'show', 'toast_body' => 'show', 'toast_motion' => 'slide', 'toast_speed' => 'normal',
            'toast_close' => 'show', 'toast_duration' => '5s', 'toast_progress' => 'show', 'toast_progress_type' => 'line',
        ],
        'minimal' => [
            'toast_style' => 'minimal', 'toast_width' => 'md', 'toast_radius' => 'sm',
            'toast_shadow' => 'none', 'toast_border' => 'subtle', 'toast_icon' => 'plain', 'toast_icon_size' => 'sm',
            'toast_title' => 'show', 'toast_body' => 'show', 'toast_motion' => 'fade', 'toast_speed' => 'fast',
            'toast_close' => 'show', 'toast_duration' => '5s', 'toast_progress' => 'hide', 'toast_progress_type' => 'line',
        ],
        'modern' => [
            'toast_style' => 'accent', 'toast_width' => 'md', 'toast_radius' => 'lg',
            'toast_shadow' => 'strong', 'toast_border' => 'none', 'toast_icon' => 'accent', 'toast_icon_size' => 'md',
            'toast_title' => 'show', 'toast_body' => 'show', 'toast_motion' => 'slide', 'toast_speed' => 'fast',
            'toast_close' => 'show', 'toast_duration' => '5s', 'toast_progress' => 'show', 'toast_progress_type' => 'bar',
        ],
        'elegant' => [
            'toast_style' => 'glass', 'toast_width' => 'md', 'toast_radius' => 'pill',
            'toast_shadow' => 'soft', 'toast_border' => 'subtle', 'toast_icon' => 'soft', 'toast_icon_size' => 'md',
            'toast_title' => 'show', 'toast_body' => 'show', 'toast_motion' => 'fade', 'toast_speed' => 'slow',
            'toast_close' => 'show', 'toast_duration' => '8s', 'toast_progress' => 'show', 'toast_progress_type' => 'pill',
        ],
        'compact' => [
            'toast_style' => 'minimal', 'toast_width' => 'sm', 'toast_radius' => 'md',
            'toast_shadow' => 'soft', 'toast_border' => 'subtle', 'toast_icon' => 'plain', 'toast_icon_size' => 'sm',
            'toast_title' => 'show', 'toast_body' => 'hide', 'toast_motion' => 'scale', 'toast_speed' => 'fast',
            'toast_close' => 'show', 'toast_duration' => '3s', 'toast_progress' => 'hide', 'toast_progress_type' => 'line',
        ],
    ];

    public static function canAccess(): bool
    {
        $panel = Filament::getCurrentPanel();
        $plugin = $panel?->hasPlugin('saasify') ? $panel->getPlugin('saasify') : null;

        return $plugin instanceof SaasifyPlugin && $plugin->canCustomize();
    }

    public function getTitle(): string
    {
        return __('saasify::ui.customizer.title');
    }

    public function getSubheading(): string
    {
        return __('saasify::ui.customizer.description');
    }

    public function mount(): void
    {
        $plugin = $this->plugin();
        $this->form->fill(Arr::only($plugin->getThemePreferences(), $plugin->getCustomizableOptions()));

        // Saving reloads the panel, so the confirmation is queued and shown on the
        // fresh page — otherwise the toast would be wiped out by the reload.
        match (session()->pull('saasify.theme_notice')) {
            'saved' => $this->sendToast(Notification::make()->title(__('saasify::ui.customizer.saved'))->success()),
            'reset' => $this->sendToast(Notification::make()->title(__('saasify::ui.customizer.reset_done'))->success()),
            default => null,
        };
    }

    /** Show the toast and, when the panel lists database notifications, store it for the bell. */
    protected function sendToast(Notification $notification): void
    {
        $notification->send();

        $user = Filament::auth()->user();

        if ($user === null || ! Filament::getCurrentPanel()?->hasDatabaseNotifications()) {
            return;
        }

        try {
            // Filament's database notification is queueable, so on a non-sync queue
            // it would never reach the table without a running worker. Belt and
            // braces: write it now and tell the bell to refresh.
            $user->notifyNow($notification->toDatabase());
            \Filament\Notifications\Events\DatabaseNotificationsSent::dispatch($user);
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    protected function plugin(): SaasifyPlugin
    {
        abort_unless(static::canAccess(), 403);
        $plugin = Filament::getCurrentPanel()?->getPlugin('saasify');
        abort_unless($plugin instanceof SaasifyPlugin, 403);

        return $plugin;
    }

    public function form(Schema $schema): Schema
    {
        $plugin = $this->plugin();
        $enabled = $plugin->getCustomizableOptions();

        $tabs = [];

        foreach ($this->layoutGroups() as $key => $groups) {
            $sections = [];

            foreach ($groups as $heading => $names) {
                $fields = $this->fieldsFor($names, $enabled);

                if ($fields === []) {
                    continue;
                }

                if (is_string($heading) && str_starts_with($heading, 'saasify::')) {
                    $translated = __($heading);
                    $heading = $translated === $heading ? 'Auth design' : $translated;
                }

                $columns = ($key === 'controls') ? 1 : 2;

                $section = Section::make($heading)
                    ->columns($columns)
                    ->compact()
                    ->collapsible()
                    ->schema($fields);

                if ($sections === []) {
                    $section->description(__('saasify::ui.customizer.hints.'.$key));
                }

                $sections[] = $section;
            }

            if ($sections === []) {
                continue;
            }

            $tabs[] = Tab::make(__('saasify::ui.customizer.tabs.'.$key))
                ->icon(match ($key) {
                    'layout' => 'heroicon-o-rectangle-group',
                    'navigation' => 'heroicon-o-bars-3-bottom-left',
                    'search' => 'heroicon-o-magnifying-glass',
                    'color' => 'heroicon-o-swatch',
                    'shape' => 'heroicon-o-sparkles',
                    'tables' => 'heroicon-o-table-cells',
                    'forms' => 'heroicon-o-document-text',
                    'density' => 'heroicon-o-view-columns',
                    'notices' => 'heroicon-o-bell',
                    'auth' => 'heroicon-o-lock-closed',
                    default => 'heroicon-o-adjustments-horizontal',
                })
                ->schema($sections);
        }

        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('appearance')
                    ->contained(false)
                    ->persistTabInQueryString('appearance-tab')
                    ->tabs($tabs),
            ]);
    }

    /** @return array<string, array<string, list<string>>> */
    protected function layoutGroups(): array
    {
        return [
            'layout' => [
                __('saasify::ui.customizer.groups.layout_structure') => ['layout', 'sidebar', 'workspace', 'content_width', 'header_style', 'header_height', 'sidebar_width'],
            ],
            'navigation' => [
                __('saasify::ui.customizer.groups.navigation') => ['active_style', 'sidebar_toggle', 'group_icons', 'child_icons', 'child_connector'],
            ],
            'search' => [
                __('saasify::ui.customizer.groups.search_header') => ['search_position', 'search_width', 'search_topbar_position', 'search_align', 'breadcrumbs'],
                __('saasify::ui.customizer.groups.topbar') => ['topbar_style', 'topbar_sticky', 'topbar_title'],
            ],
            'color' => [
                __('saasify::ui.customizer.groups.color') => ['palette', 'accent', 'accent_gradient'],
            ],
            'shape' => [
                __('saasify::ui.customizer.groups.shape') => ['radius', 'surface', 'contrast', 'brightness'],
                __('saasify::ui.customizer.groups.surfaces') => ['section_style', 'wizard_style', 'modal_backdrop', 'stat_style'],
            ],
            'tables' => [
                __('saasify::ui.customizer.groups.tables_filters') => ['filters_layout', 'filters_columns', 'filters_width', 'filters_reset', 'table_stripes', 'table_width'],
            ],
            'forms' => [
                __('saasify::ui.customizer.groups.forms_inputs') => ['input_style', 'input_size', 'input_width', 'input_radius', 'input_border', 'input_focus', 'input_shadow', 'input_align', 'input_text', 'input_sharpness', 'field_spacing'],
                __('saasify::ui.customizer.groups.forms_labels') => ['label_position', 'label_style', 'label_size', 'helper_text', 'required_style'],
                __('saasify::ui.customizer.groups.forms_choices') => ['choice_size', 'choice_color', 'toggle_size'],
                __('saasify::ui.customizer.groups.forms_buttons') => ['button_style', 'button_gradient', 'button_size', 'button_elevation'],
            ],
            'density' => [
                __('saasify::ui.customizer.groups.controls_density') => ['density'],
            ],
            'notices' => [
                __('saasify::ui.customizer.groups.notices_preset') => ['toast_preset'],
                __('saasify::ui.customizer.groups.notices_placement') => ['toast_position', 'toast_width'],
                __('saasify::ui.customizer.groups.notices_look') => [
                    'toast_style', 'toast_radius', 'toast_shadow', 'toast_border',
                    'toast_icon', 'toast_icon_size', 'toast_title', 'toast_body', 'toast_close',
                ],
                __('saasify::ui.customizer.groups.notices_motion') => ['toast_motion', 'toast_speed', 'toast_duration', 'toast_progress', 'toast_progress_type'],
            ],
            'auth' => [
                __('saasify::ui.customizer.groups.auth_design') => ['auth_layout', 'auth_login_layout', 'auth_register_layout', 'auth_reset_layout', 'auth_verify_layout', 'auth_profile_layout', 'auth_media', 'auth_theme_toggle', 'auth_media_position', 'auth_media_size', 'auth_media_blur', 'auth_media_alt'],
            ],
        ];
    }

    /**
     * @param  list<string>  $names
     * @param  list<string>  $enabled
     * @return array<int, mixed>
     */
    protected function fieldsFor(array $names, array $enabled): array
    {
        $fields = [];

        foreach ($names as $name) {
            if (! in_array($name, $enabled, true) || ! isset(ThemeOptions::CHOICES[$name])) {
                continue;
            }

            $rawChoices = ThemeOptions::CHOICES[$name];
            $choices = [];

            foreach ($rawChoices as $value) {
                if ($value === '__string__') {
                    continue;
                }
                $key = 'saasify::ui.customizer.choices.'.$name.'.'.$value;
                $label = __($key);
                $choices[$value] = $label === $key ? ucfirst(str_replace('_', ' ', $value)) : $label;
            }

            $hintKey = 'saasify::ui.customizer.hints.fields.'.$name;
            $hint = __($hintKey);
            $labelKey = 'saasify::ui.customizer.labels.'.$name;
            $label = __($labelKey);
            $label = $label === $labelKey ? ucfirst(str_replace('_', ' ', $name)) : $label;

            if (in_array('__string__', $rawChoices, true)) {
                $field = TextInput::make($name)
                    ->label($label)
                    ->placeholder(__('saasify::ui.customizer.placeholders.auth_media') === 'saasify::ui.customizer.placeholders.auth_media' ? 'images/auth.jpg or https://...' : __('saasify::ui.customizer.placeholders.auth_media'))
                    ->live(debounce: 500)
                    ->columnSpanFull();
            } elseif (in_array($name, self::TOGGLE_OPTIONS, true)) {
                $field = ToggleButtons::make($name)
                    ->label($label)
                    ->options($choices)
                    ->inline()
                    ->grouped()
                    ->in(array_keys($choices))
                    ->live();

                if ($name === 'accent') {
                    $field->colors([
                        'panel' => 'gray', 'blue' => Color::Blue, 'indigo' => Color::Indigo,
                        'violet' => Color::Violet, 'teal' => Color::Teal, 'emerald' => Color::Emerald,
                        'amber' => Color::Amber, 'rose' => Color::Rose,
                    ]);
                }
            } else {
                $field = Select::make($name)
                    ->label($label)
                    ->options($choices)
                    ->in(array_keys($choices))
                    ->selectablePlaceholder(false)
                    ->native(false)
                    ->live();
            }

            if (in_array($name, self::WIDE_OPTIONS, true)) {
                $field->columnSpanFull();
            }

            if ($hint !== $hintKey) {
                $field->helperText($hint);
            }

            $fields[] = $field;
        }

        return $fields;
    }

    /** Follow the control being edited so the preview always shows a matching sample. */
    public function updated(string $name, mixed $value = null): void
    {
        $option = str_contains($name, '.') ? substr($name, (int) strrpos($name, '.') + 1) : $name;

        if ($option === 'toast_preset') {
            $this->applyToastPreset(is_string($value) ? $value : null);
        } elseif (str_starts_with($option, 'toast_')) {
            // Hand-tuning a toast option means the look is no longer a stock preset.
            $this->data['toast_preset'] = 'custom';
            $this->form->fill($this->data);
        }

        if (isset(self::PREVIEW_BY_OPTION[$option])) {
            $this->previewMode = self::PREVIEW_BY_OPTION[$option];
        }
    }

    protected function applyToastPreset(?string $preset): void
    {
        if ($preset === null || ! isset(self::TOAST_PRESETS[$preset])) {
            return;
        }

        $enabled = $this->plugin()->getCustomizableOptions();

        foreach (self::TOAST_PRESETS[$preset] as $option => $value) {
            if (in_array($option, $enabled, true)) {
                $this->data[$option] = $value;
            }
        }

        $this->data['toast_preset'] = $preset;
        $this->form->fill($this->data);
    }

    /** Fire a real toast using the unsaved draft so styling can be tested end to end. */
    public function testNotification(string $status = 'success'): void
    {
        $status = in_array($status, ['success', 'info', 'warning', 'danger'], true) ? $status : 'success';

        $this->dispatch('saasify-theme-updated', panel: Filament::getId(), preferences: $this->previewPreferences());

        $duration = $this->data['toast_duration'] ?? ($this->previewPreferences()['toast_duration'] ?? '5s');
        $notification = Notification::make()
            ->title(__('saasify::ui.customizer.sample.toast_'.$status.'_title'))
            ->body(__('saasify::ui.customizer.sample.toast_'.$status.'_body'))
            ->status($status);

        if ($duration === 'persistent') {
            $notification->persistent();
        } else {
            $notification->duration(((int) $duration) * 1000);
        }

        $this->sendToast($notification);
    }

    public function setPreviewMode(string $mode): void
    {
        if (in_array($mode, self::PREVIEW_MODES, true)) {
            $this->previewMode = $mode;
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('dataTransfer')
                ->label(__('saasify::ui.data_transfer.title'))
                ->icon('heroicon-o-arrows-right-left')
                ->color('gray')
                ->url(fn (): string => DataTransferSettings::getUrl())
                ->visible(fn (): bool => (SaasifyPlugin::current()?->canTransferData() ?? false)),
            Action::make('exportSettings')
                ->label('Export settings')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(function () {
                    $plugin = $this->plugin();
                    $prefs = Arr::only($plugin->getThemePreferences(), $plugin->getCustomizableOptions());
                    $json = json_encode($prefs, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                    return response()->streamDownload(function () use ($json) {
                        echo $json;
                    }, 'saasify-theme-settings.json', ['Content-Type' => 'application/json']);
                }),
            Action::make('importSettings')
                ->label('Import settings')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('gray')
                ->form([
                    FileUpload::make('file')
                        ->label('JSON file')
                        ->acceptedFileTypes(['application/json', 'text/json', '.json'])
                        ->storeFiles(false)
                        ->required()
                        ->helperText('Upload an exported saasify-theme-settings.json file.'),
                    Textarea::make('json')
                        ->label('Or paste JSON')
                        ->rows(6)
                        ->helperText('Alternative: paste exported JSON here.'),
                ])
                ->action(function (array $data) {
                    $plugin = $this->plugin();
                    $raw = null;
                    if (! empty($data['file'])) {
                        $file = $data['file'];
                        if (is_object($file) && method_exists($file, 'getRealPath')) {
                            $raw = @file_get_contents($file->getRealPath());
                        } elseif (is_string($file) && is_file($file)) {
                            $raw = @file_get_contents($file);
                        }
                    }
                    if ($raw === null || $raw === '') {
                        $raw = $data['json'] ?? null;
                    }
                    if (! is_string($raw) || trim($raw) === '') {
                        Notification::make()->title('No JSON provided')->danger()->send();
                        return;
                    }
                    $decoded = json_decode($raw, true);
                    if (! is_array($decoded)) {
                        Notification::make()->title('Invalid JSON')->danger()->send();
                        return;
                    }
                    $values = [];
                    foreach ($plugin->getCustomizableOptions() as $name) {
                        if (! array_key_exists($name, $decoded)) {
                            continue;
                        }
                        $v = $decoded[$name];
                        if (is_int($v) || is_float($v)) {
                            $v = (string) $v;
                        }
                        $choices = ThemeOptions::CHOICES[$name] ?? [];
                        if (is_string($v) && (in_array('__string__', $choices, true) || in_array($v, $choices, true))) {
                            $values[$name] = $v;
                        }
                    }
                    if ($values === []) {
                        Notification::make()->title('No valid settings found in JSON')->warning()->send();
                        return;
                    }
                    $plugin->persistPreferences($values);
                    session()->put('saasify.theme_notice', 'saved');
                    $this->form->fill(Arr::only($plugin->getThemePreferences(), $plugin->getCustomizableOptions()));
                    $this->apply($plugin);
                }),
        ];
    }

    public function save(): void
    {
        $plugin = $this->plugin();
        $state = $this->form->getState();

        $values = [];
        foreach ($plugin->getCustomizableOptions() as $name) {
            if (! array_key_exists($name, $state)) {
                continue;
            }

            $value = $state[$name];
            if (is_int($value) || is_float($value)) {
                $value = (string) $value;
            }

            $choices = ThemeOptions::CHOICES[$name] ?? [];
            if (is_string($value) && (in_array('__string__', $choices, true) || in_array($value, $choices, true))) {
                $values[$name] = $value;
            }
        }

        $plugin->persistPreferences($values);
        session()->put('saasify.theme_notice', 'saved');
        $this->form->fill(Arr::only($plugin->getThemePreferences(), $plugin->getCustomizableOptions()));
        $this->apply($plugin);
    }

    public function resetPreferences(): void
    {
        $plugin = $this->plugin();
        $plugin->persistPreferences([]);
        session()->put('saasify.theme_notice', 'reset');
        $this->form->fill(Arr::only($plugin->getThemePreferences(), $plugin->getCustomizableOptions()));
        $this->apply($plugin);
    }

    protected function apply(SaasifyPlugin $plugin): void
    {
        $this->dispatch('saasify-theme-updated', panel: Filament::getId(), preferences: $plugin->getThemePreferences());
        $this->js('window.location.reload()');
    }

    /** @return array<string, string> */
    public function previewPreferences(): array
    {
        $plugin = $this->plugin();
        $enabled = array_flip($plugin->getCustomizableOptions());

        $live = [];
        foreach (ThemeOptions::sanitize($this->data) as $name => $value) {
            if (isset($enabled[$name])) {
                $live[$name] = $value;
            }
        }

        return array_replace($plugin->getThemePreferences(), $live);
    }
}
