@php
    $prefs = $this->previewPreferences();
    $previewAttributes = new \Illuminate\View\ComponentAttributeBag;
    foreach ($prefs as $name => $value) {
        $previewAttributes = $previewAttributes->merge(['data-'.$name => $value]);
    }

    $layout = $prefs['layout'] ?? 'sidebar';
    $hasSidebar = $layout !== 'topbar';
    $hasTopbar = $layout !== 'sidebar';
    $searchPositionPref = $prefs['search_position'] ?? 'sidebar';
    $effectiveSearchPosition = $layout === 'topbar' ? 'topbar' : $searchPositionPref;
    $hasTopbarSearch = in_array($effectiveSearchPosition, ['topbar', 'both'], true);
    $hasSidebarSearch = $hasSidebar && in_array($effectiveSearchPosition, ['sidebar', 'both'], true);
    $topbarSearchPosition = $prefs['search_topbar_position'] ?? 'inline';
    $breadcrumbs = $prefs['breadcrumbs'] ?? 'show';
    $filters = $prefs['filters_layout'] ?? 'above';
    $filtersAbove = in_array($filters, ['above', 'above_collapsible'], true);
    $filtersBelow = $filters === 'below';
    $filtersSide = in_array($filters, ['before', 'before_collapsible', 'after', 'after_collapsible'], true);
    $filtersButton = in_array($filters, ['dropdown', 'modal'], true);
    $togglePref = $prefs['sidebar_toggle'] ?? 'brand';
    $togglePosition = $layout === 'topbar' ? 'topbar' : $togglePref;
    $groupIcons = ($prefs['group_icons'] ?? 'show') === 'show';
    $childIcons = $prefs['child_icons'] ?? 'always';
    $showChildIcons = $childIcons === 'always' || ($childIcons === 'active');
    $modalBackdrop = $prefs['modal_backdrop'] ?? 'blur';
    $toastPosition = $prefs['toast_position'] ?? 'top_end';
    $toastVertical = str_starts_with($toastPosition, 'bottom') ? 'bottom' : 'top';
    $toastHorizontal = str_ends_with($toastPosition, 'start') ? 'start' : (str_ends_with($toastPosition, 'center') ? 'center' : 'end');
    $previewMode = $this->previewMode;

    $choiceLabel = function (string $option, ?string $value): string {
        if ($value === null || $value === '') {
            return '—';
        }

        $key = 'saasify::ui.customizer.choices.'.$option.'.'.$value;
        $label = __($key);

        return $label === $key ? \Illuminate\Support\Str::headline($value) : $label;
    };

    $optionLabel = function (string $option): string {
        $key = 'saasify::ui.customizer.labels.'.$option;
        $label = __($key);

        return $label === $key ? \Illuminate\Support\Str::headline($option) : $label;
    };

    $previewModes = [
        'shell' => __('saasify::ui.customizer.preview_modes.shell'),
        'nav' => __('saasify::ui.customizer.preview_modes.nav'),
        'search' => __('saasify::ui.customizer.preview_modes.search'),
        'color' => __('saasify::ui.customizer.preview_modes.color'),
        'tables' => __('saasify::ui.customizer.preview_modes.tables'),
        'forms' => __('saasify::ui.customizer.preview_modes.forms'),
        'surfaces' => __('saasify::ui.customizer.preview_modes.surfaces'),
        'notices' => __('saasify::ui.customizer.preview_modes.notices'),
        'auth' => __('saasify::ui.customizer.preview_modes.auth'),
    ];

    $previewValues = [
        'shell' => ['layout', 'sidebar', 'workspace', 'content_width', 'header_style', 'header_height', 'sidebar_width'],        'nav' => ['active_style', 'sidebar_toggle', 'group_icons', 'child_icons', 'child_connector'],
        'search' => ['search_position', 'search_topbar_position', 'search_width', 'search_align', 'breadcrumbs', 'topbar_style', 'topbar_title'],
        'color' => ['palette', 'accent', 'accent_gradient', 'radius', 'surface', 'contrast', 'brightness'],
        'tables' => ['filters_layout', 'filters_columns', 'filters_width', 'filters_reset', 'table_stripes', 'table_width', 'density'],
        'forms' => ['input_style', 'input_size', 'input_width', 'input_radius', 'input_border', 'input_focus', 'input_shadow', 'input_align', 'input_text', 'input_sharpness', 'field_spacing', 'label_position', 'label_style', 'label_size', 'helper_text', 'required_style', 'choice_size', 'choice_color', 'toggle_size', 'button_style', 'button_gradient', 'button_size', 'button_elevation'],
        'surfaces' => ['section_style', 'stat_style', 'modal_backdrop'],
        'notices' => [
            'toast_preset', 'toast_position', 'toast_width', 'toast_style',
            'toast_duration', 'toast_progress', 'toast_progress_type',
            'toast_radius', 'toast_shadow', 'toast_border', 'toast_motion', 'toast_speed',
        ],
        'auth' => ['auth_layout', 'auth_login_layout', 'auth_register_layout', 'auth_reset_layout', 'auth_verify_layout', 'auth_profile_layout', 'auth_theme_toggle', 'auth_media', 'auth_media_position', 'auth_media_size', 'auth_media_blur', 'auth_media_alt'],
    ];
@endphp

<x-filament-panels::page>
    <div
        class="saasify-customizer-layout saasify-appearance-page"
        x-data="{ showPreview: false }"
    >
        <form wire:submit="save" class="saasify-customizer-form saasify-customizer-form-full">
            <div class="saasify-customizer-hero">
                <div class="saasify-customizer-head">
                    <span class="saasify-eyebrow">{{ __('saasify::ui.appearance') }}</span>
                    <span class="saasify-muted">{{ __('saasify::ui.customizer.personal') }}</span>
                </div>
                <div class="saasify-customizer-actions">
                    <x-filament::button type="button" color="gray" x-on:click="showPreview = !showPreview" icon="heroicon-o-eye">
                        <span x-text="showPreview ? @js(__('saasify::ui.customizer.hide_preview')) : @js(__('saasify::ui.customizer.show_preview'))"></span>
                    </x-filament::button>
                    <x-filament::button type="submit" wire:loading.attr="disabled" wire:target="save,resetPreferences" icon="heroicon-o-check">
                        {{ __('saasify::ui.customizer.save') }}
                    </x-filament::button>
                    <x-filament::button type="button" color="gray" wire:click="resetPreferences" wire:loading.attr="disabled" wire:target="save,resetPreferences" icon="heroicon-o-arrow-path">
                        {{ __('saasify::ui.customizer.reset') }}
                    </x-filament::button>
                </div>
            </div>

            <section x-show="showPreview" x-cloak class="saasify-preferences-preview saasify-preferences-preview-inline" {{ $previewAttributes }} aria-label="{{ __('saasify::ui.customizer.preview') }}">
                <div class="saasify-preview-caption">
                    <span>{{ __('saasify::ui.customizer.preview') }}</span>
                    <span class="saasify-preview-caption-note">
                        <x-filament::icon icon="heroicon-m-bolt" />
                        <span>{{ $previewModes[$previewMode] ?? $previewModes['shell'] }}</span>
                    </span>
                </div>

                <div class="saasify-preview-modes" role="tablist" aria-label="{{ __('saasify::ui.customizer.preview') }}">
                    @foreach ($previewModes as $mode => $label)
                        <button
                            type="button"
                            role="tab"
                            aria-selected="{{ $previewMode === $mode ? 'true' : 'false' }}"
                            class="saasify-preview-mode @if ($previewMode === $mode) is-active @endif"
                            wire:click="setPreviewMode('{{ $mode }}')"
                        >{{ $label }}</button>
                    @endforeach
                </div>

                <div class="saasify-preview-context">
                    {{-- Shell & layout: same composition as the real panel shell --}}
                    @if ($previewMode === 'shell')
                        <div class="saasify-preview-pane">
                            <div class="saasify-preview-shell @if (! $hasSidebar) is-topbar-only @endif">
                                @if ($hasSidebar)
                                    @include('saasify::pages.partials.preview-sidebar', [
                                        'togglePosition' => $togglePosition,
                                        'hasSidebarSearch' => $hasSidebarSearch,
                                        'groupIcons' => $groupIcons,
                                        'showChildIcons' => $showChildIcons,
                                    ])
                                @endif

                                <div class="saasify-preview-shell-main">
                                    @if ($hasTopbar)
                                        <div class="saasify-preview-shell-topbar">
                                            @if ($togglePosition === 'topbar')
                                                <span class="saasify-preview-shell-icon">
                                                    <x-filament::icon icon="heroicon-o-chevron-double-left" />
                                                </span>
                                            @endif

                                            @if ($layout === 'topbar')
                                                <span class="saasify-preview-shell-logo">S</span>
                                            @endif

                                            <span class="saasify-preview-shell-location">
                                                <strong>{{ __('saasify::ui.customizer.sample.courses') }}</strong>
                                                <span>{{ __('saasify::ui.customizer.sample.workspace') }}</span>
                                            </span>

                                            @if ($layout === 'topbar')
                                                <span class="saasify-preview-shell-links">
                                                    <span>{{ __('saasify::ui.customizer.sample.overview') }}</span>
                                                    <span>{{ __('saasify::ui.customizer.sample.orders') }}</span>
                                                    <span>{{ __('saasify::ui.customizer.sample.people') }}</span>
                                                </span>
                                            @endif

                                            @if ($hasTopbarSearch && $topbarSearchPosition === 'start')
                                                <span class="saasify-preview-search saasify-preview-search-slot saasify-preview-search-slot-start"><x-filament::icon icon="heroicon-m-magnifying-glass" /><span>{{ __('saasify::ui.customizer.sample.search') }}</span></span>
                                            @endif

                                            @if ($hasTopbarSearch && $topbarSearchPosition === 'inline')
                                                <span class="saasify-preview-search saasify-preview-search-slot saasify-preview-search-slot-inline"><x-filament::icon icon="heroicon-m-magnifying-glass" /><span>{{ __('saasify::ui.customizer.sample.search') }}</span></span>
                                            @endif

                                            <span class="saasify-preview-shell-spacer"></span>

                                            @if ($hasTopbarSearch && $topbarSearchPosition === 'end')
                                                <span class="saasify-preview-search saasify-preview-search-slot saasify-preview-search-slot-end"><x-filament::icon icon="heroicon-m-magnifying-glass" /><span>{{ __('saasify::ui.customizer.sample.search') }}</span></span>
                                            @endif

                                            <span class="saasify-preview-shell-tools">
                                                <span class="saasify-preview-shell-tool"><x-filament::icon icon="heroicon-o-sun" /></span>
                                                <span class="saasify-preview-shell-tool"><x-filament::icon icon="heroicon-o-bell" /></span>
                                                <span class="saasify-preview-shell-avatar"></span>
                                            </span>
                                        </div>
                                    @endif

                                    <div class="saasify-preview-shell-canvas">
                                        <div class="saasify-preview-shell-workspace">
                                            @if ($breadcrumbs !== 'hide')
                                                <div class="saasify-preview-breadcrumbs">
                                                    <span>{{ __('saasify::ui.customizer.sample.breadcrumb_home') }}</span>
                                                    <span class="sep">/</span>
                                                    <span>{{ __('saasify::ui.customizer.sample.nav_catalog') }}</span>
                                                    <span class="sep">/</span>
                                                    <span class="is-current">{{ __('saasify::ui.customizer.sample.courses') }}</span>
                                                </div>
                                            @endif

                                            <div class="saasify-preview-shell-pagehead">
                                                <div>
                                                    <strong>{{ __('saasify::ui.customizer.sample.courses') }}</strong>
                                                    <small>{{ __('saasify::ui.customizer.sample.page_desc') }}</small>
                                                </div>
                                                <x-filament::button size="xs" icon="heroicon-m-plus">{{ __('saasify::ui.customizer.sample.new_course') }}</x-filament::button>
                                            </div>

                                            <div class="saasify-preview-stats">
                                                <div><span>{{ __('saasify::ui.customizer.sample.revenue') }}</span><strong>$24,680</strong><small>+12.8%</small><svg viewBox="0 -16 200 64" aria-hidden="true"><path d="M0 35 Q20 10 40 22 T80 20 T120 12 T160 8 T200 2" /></svg></div>
                                                <div><span>{{ __('saasify::ui.customizer.sample.orders') }}</span><strong>1,284</strong><small>+8.2%</small><svg viewBox="0 -16 200 64" aria-hidden="true"><path d="M0 36 Q20 20 40 28 T80 15 T120 20 T160 10 T200 4" /></svg></div>
                                            </div>

                                            <div class="saasify-preview-card saasify-preview-card-mini">
                                                <table>
                                                    <thead><tr><th>{{ __('saasify::ui.customizer.sample.customer') }}</th><th>{{ __('saasify::ui.customizer.sample.status') }}</th></tr></thead>
                                                    <tbody>
                                                        <tr><td>Olivia Park</td><td><x-filament::badge color="success">{{ __('saasify::ui.customizer.sample.paid') }}</x-filament::badge></td></tr>
                                                        <tr><td>James Foster</td><td><x-filament::badge color="warning">{{ __('saasify::ui.customizer.sample.pending') }}</x-filament::badge></td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Sidebar & navigation --}}
                    @if ($previewMode === 'nav')
                        <div class="saasify-preview-pane">
                            <div class="saasify-preview-nav-pane">
                                @include('saasify::pages.partials.preview-sidebar', [
                                    'togglePosition' => $togglePosition,
                                    'hasSidebarSearch' => $hasSidebarSearch,
                                    'groupIcons' => $groupIcons,
                                    'showChildIcons' => $showChildIcons,
                                    'tall' => true,
                                ])

                                <div class="saasify-preview-notes">
                                    <span class="saasify-preview-note"><x-filament::icon icon="heroicon-m-cursor-arrow-rays" /><span>{{ __('saasify::ui.customizer.sample.note_active') }}</span></span>
                                    <span class="saasify-preview-note"><x-filament::icon icon="heroicon-m-bars-3-bottom-left" /><span>{{ __('saasify::ui.customizer.sample.note_connector') }}</span></span>
                                    <span class="saasify-preview-note"><x-filament::icon icon="heroicon-m-arrows-right-left" /><span>{{ __('saasify::ui.customizer.sample.note_toggle') }}</span></span>
                                    <span class="saasify-preview-note"><x-filament::icon icon="heroicon-m-squares-2x2" /><span>{{ __('saasify::ui.customizer.sample.note_groups') }}</span></span>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Search & header --}}
                    @if ($previewMode === 'search')
                        <div class="saasify-preview-pane">
                            <div class="saasify-preview-search-showcase">
                                @if ($breadcrumbs !== 'hide')
                                    <div class="saasify-preview-breadcrumbs">
                                        <span>{{ __('saasify::ui.customizer.sample.breadcrumb_home') }}</span>
                                        <span class="sep">/</span>
                                        <span>{{ __('saasify::ui.customizer.sample.nav_catalog') }}</span>
                                        <span class="sep">/</span>
                                        <span class="is-current">{{ __('saasify::ui.customizer.sample.courses') }}</span>
                                    </div>
                                @endif
                                <div class="saasify-preview-topbar saasify-preview-topbar-tall">
                                    <span class="saasify-preview-topbar-btn"><x-filament::icon icon="heroicon-o-chevron-double-left" /></span>
                                    @if ($hasTopbarSearch)
                                        <span class="saasify-preview-search saasify-preview-search-slot saasify-preview-search-slot-start"><x-filament::icon icon="heroicon-m-magnifying-glass" /><span>{{ __('saasify::ui.customizer.sample.search') }}</span></span>
                                    @endif
                                    <span class="saasify-preview-topbar-title">{{ __('saasify::ui.customizer.sample.courses') }}</span>
                                    @if ($hasTopbarSearch)
                                        <span class="saasify-preview-search saasify-preview-search-slot saasify-preview-search-slot-inline"><x-filament::icon icon="heroicon-m-magnifying-glass" /><span>{{ __('saasify::ui.customizer.sample.search') }}</span></span>
                                    @endif
                                    <span class="saasify-preview-spacer"></span>
                                    @if ($hasTopbarSearch)
                                        <span class="saasify-preview-search saasify-preview-search-slot saasify-preview-search-slot-end"><x-filament::icon icon="heroicon-m-magnifying-glass" /><span>{{ __('saasify::ui.customizer.sample.search') }}</span></span>
                                    @endif
                                    <span class="saasify-preview-topbar-avatar"></span>
                                </div>
                                @if (! $hasTopbar)
                                    <div class="saasify-preview-notes">
                                        <span class="saasify-preview-note"><x-filament::icon icon="heroicon-m-information-circle" /><span>{{ __('saasify::ui.customizer.sample.note_no_topbar') }}</span></span>
                                    </div>
                                @endif
                                @if ($hasSidebarSearch)
                                    <div class="saasify-preview-sidebar-search-sample">
                                        <span class="saasify-preview-group">{{ __('saasify::ui.customizer.sample.navigation') }}</span>
                                        <span class="saasify-preview-search"><x-filament::icon icon="heroicon-m-magnifying-glass" /><span>{{ __('saasify::ui.customizer.sample.search') }}</span></span>
                                    </div>
                                @endif
                                @if (! $hasTopbarSearch && ! $hasSidebarSearch)
                                    <div class="saasify-preview-notes">
                                        <span class="saasify-preview-note"><x-filament::icon icon="heroicon-m-eye-slash" /><span>{{ __('saasify::ui.customizer.sample.search_hidden') }}</span></span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Color, accent & shape --}}
                    @if ($previewMode === 'color')
                        <div class="saasify-preview-pane">
                            <div class="saasify-preview-brand-showcase">
                                <div class="saasify-preview-palette-row">
                                    @foreach (['none', 'slate', 'zinc', 'stone', 'neutral'] as $tone)
                                        <span class="saasify-preview-palette @if (($prefs['palette'] ?? 'none') === $tone) is-active @endif" data-tone="{{ $tone }}">{{ $choiceLabel('palette', $tone) }}</span>
                                    @endforeach
                                </div>
                                <div class="saasify-preview-brand-actions">
                                    <x-filament::button size="sm" icon="heroicon-m-plus">{{ __('saasify::ui.customizer.sample.new_course') }}</x-filament::button>
                                    <x-filament::button size="sm" color="gray">{{ __('saasify::ui.customizer.sample.view') }}</x-filament::button>
                                    <x-filament::badge color="primary">Saasify</x-filament::badge>
                                </div>
                                <div class="saasify-preview-radius-row">
                                    <span class="saasify-preview-radius-box">{{ __('saasify::ui.customizer.sample.radius') }}</span>
                                    <span class="saasify-preview-radius-input">{{ __('saasify::ui.customizer.sample.search') }}</span>
                                    <x-filament::badge color="gray">{{ $choiceLabel('radius', $prefs['radius'] ?? 'rounded') }}</x-filament::badge>
                                </div>
                                <div class="saasify-preview-card">
                                    <div class="saasify-preview-card-heading">{{ __('saasify::ui.customizer.sample.activity') }}</div>
                                    <div class="saasify-preview-surface-sample">
                                        <span class="saasify-preview-swatch">{{ __('saasify::ui.customizer.sample.workspace') }}: Saasify</span>
                                        <span class="saasify-preview-swatch saasify-preview-swatch-muted">{{ __('saasify::ui.customizer.sample.updated') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Tables & filters --}}
                    @if ($previewMode === 'tables')
                        <div class="saasify-preview-pane">
                            <div class="saasify-preview-controls-showcase">
                                <div class="saasify-preview-heading-actions saasify-preview-controls-bar">
                                    @if ($filtersButton)
                                        <span class="saasify-preview-filter-btn"><x-filament::icon icon="heroicon-o-funnel" /> {{ __('saasify::ui.customizer.sample.filters') }}</span>
                                    @endif
                                    <span class="saasify-preview-input-sample"><x-filament::icon icon="heroicon-m-magnifying-glass" /><span>{{ __('saasify::ui.customizer.sample.search') }}</span></span>
                                    <x-filament::button size="xs" icon="heroicon-m-plus">{{ __('saasify::ui.customizer.sample.new_course') }}</x-filament::button>
                                </div>
                                <div class="saasify-preview-table-wrap @if ($filtersSide) saasify-preview-table-side @endif">
                                    @if ($filtersAbove)
                                        <div class="saasify-preview-filters">
                                            <span class="saasify-preview-filter"><x-filament::icon icon="heroicon-o-funnel" /> {{ __('saasify::ui.customizer.sample.filter_status') }}</span>
                                            <span class="saasify-preview-filter"><x-filament::icon icon="heroicon-o-calendar-days" /> {{ __('saasify::ui.customizer.sample.filter_range') }}</span>
                                            <span class="saasify-preview-filter-actions">{{ __('saasify::ui.customizer.sample.apply') }}</span>
                                        </div>
                                    @endif
                                    <div class="saasify-preview-card">
                                        <div class="saasify-preview-card-heading">{{ __('saasify::ui.customizer.sample.activity') }}</div>
                                        <table>
                                            <caption class="fi-sr-only">{{ __('saasify::ui.customizer.sample.activity') }}</caption>
                                            <thead><tr><th>{{ __('saasify::ui.customizer.sample.customer') }}</th><th>{{ __('saasify::ui.customizer.sample.status') }}</th><th>{{ __('saasify::ui.customizer.sample.amount') }}</th></tr></thead>
                                            <tbody>
                                                <tr><td>Olivia Park</td><td><x-filament::badge color="success">{{ __('saasify::ui.customizer.sample.paid') }}</x-filament::badge></td><td>$210.00</td></tr>
                                                <tr><td>James Foster</td><td><x-filament::badge color="warning">{{ __('saasify::ui.customizer.sample.pending') }}</x-filament::badge></td><td>$396.00</td></tr>
                                                <tr><td>Mia Thompson</td><td><x-filament::badge color="success">{{ __('saasify::ui.customizer.sample.paid') }}</x-filament::badge></td><td>$216.00</td></tr>
                                            </tbody>
                                            <tfoot><tr><td>{{ __('saasify::ui.customizer.sample.total') }}</td><td></td><td>$822.00</td></tr></tfoot>
                                        </table>
                                        <div class="saasify-preview-pagination">
                                            <span>{{ __('saasify::ui.customizer.sample.showing') }}</span>
                                            <span class="saasify-preview-page is-active">1</span>
                                            <span class="saasify-preview-page">2</span>
                                            <span class="saasify-preview-page">3</span>
                                        </div>
                                    </div>
                                    @if ($filtersBelow)
                                        <div class="saasify-preview-filters saasify-preview-filters-below">
                                            <span class="saasify-preview-filter"><x-filament::icon icon="heroicon-o-funnel" /> {{ __('saasify::ui.customizer.sample.filter_status') }}</span>
                                            <span class="saasify-preview-filter-actions">{{ __('saasify::ui.customizer.sample.reset') }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="saasify-preview-empty-sample">
                                    <span class="saasify-preview-empty-icon"><x-filament::icon icon="heroicon-o-inbox" /></span>
                                    <strong>{{ __('saasify::ui.customizer.sample.empty_heading') }}</strong>
                                    <small>{{ __('saasify::ui.customizer.sample.empty_body') }}</small>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Forms & buttons --}}
                    @if ($previewMode === 'forms')
                        <div class="saasify-preview-pane">
                            <div class="saasify-preview-form-sample">
                                <div class="saasify-preview-field">
                                    <span class="saasify-preview-label">{{ __('saasify::ui.customizer.sample.course_title') }}<span class="saasify-preview-required-mark">*</span></span>
                                    <span class="saasify-preview-input">{{ __('saasify::ui.customizer.sample.course_title_placeholder') }}</span>
                                    <span class="saasify-preview-helper">{{ __('saasify::ui.customizer.sample.helper') }}</span>
                                </div>
                                <div class="saasify-preview-field">
                                    <span class="saasify-preview-label">{{ __('saasify::ui.customizer.sample.status') }}</span>
                                    <span class="saasify-preview-input saasify-preview-select">{{ __('saasify::ui.customizer.sample.paid') }} <x-filament::icon icon="heroicon-m-chevron-down" /></span>
                                </div>
                                <div class="saasify-preview-field">
                                    <span class="saasify-preview-label">{{ __('saasify::ui.customizer.sample.notes') }}</span>
                                    <span class="saasify-preview-input saasify-preview-textarea">{{ __('saasify::ui.customizer.sample.notes_placeholder') }}</span>
                                </div>
                                <div class="saasify-preview-choices">
                                    <label class="saasify-preview-choice"><input type="checkbox" class="saasify-preview-checkbox" checked />{{ __('saasify::ui.customizer.sample.notify_choice') }}</label>
                                    <label class="saasify-preview-choice"><input type="radio" class="saasify-preview-radio" name="saasify-preview-status" checked />{{ __('saasify::ui.customizer.sample.published_choice') }}</label>
                                    <label class="saasify-preview-choice"><input type="radio" class="saasify-preview-radio" name="saasify-preview-status" />{{ __('saasify::ui.customizer.sample.draft_choice') }}</label>
                                    <span class="saasify-preview-toggle-row"><span class="saasify-preview-toggle is-on"><span class="saasify-preview-toggle-knob"></span></span>{{ __('saasify::ui.customizer.sample.published_choice') }}</span>
                                </div>
                                <div class="saasify-preview-form-actions">
                                    <x-filament::button size="sm">{{ __('saasify::ui.customizer.sample.save') }}</x-filament::button>
                                    <x-filament::button size="sm" color="gray">{{ __('saasify::ui.customizer.sample.cancel') }}</x-filament::button>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Sections, modals & stats --}}
                    @if ($previewMode === 'surfaces')
                        <div class="saasify-preview-pane">
                            <div class="saasify-preview-surfaces">
                                <div class="saasify-preview-section-card">
                                    <div class="saasify-preview-section-head">
                                        <span class="saasify-preview-section-icon"><x-filament::icon icon="heroicon-o-academic-cap" /></span>
                                        <div>
                                            <strong>{{ __('saasify::ui.customizer.sample.section_title') }}</strong>
                                            <small>{{ __('saasify::ui.customizer.sample.section_desc') }}</small>
                                        </div>
                                    </div>
                                    <div class="saasify-preview-section-body">
                                        <span class="saasify-preview-input">{{ __('saasify::ui.customizer.sample.course_title_placeholder') }}</span>
                                        <span class="saasify-preview-input">{{ __('saasify::ui.customizer.sample.slug') }}</span>
                                    </div>
                                </div>
                                <div class="saasify-preview-stats">
                                    <div><span>{{ __('saasify::ui.customizer.sample.revenue') }}</span><strong>$24,680</strong><small>+12.8%</small><svg viewBox="0 -16 200 64" aria-hidden="true"><path d="M0 35 Q20 10 40 22 T80 20 T120 12 T160 8 T200 2" /></svg></div>
                                    <div><span>{{ __('saasify::ui.customizer.sample.orders') }}</span><strong>1,284</strong><small>+8.2%</small><svg viewBox="0 -16 200 64" aria-hidden="true"><path d="M0 36 Q20 20 40 28 T80 15 T120 20 T160 10 T200 4" /></svg></div>
                                </div>
                                <div class="saasify-preview-modal-sample">
                                    <div class="saasify-preview-modal-backdrop"></div>
                                    <div class="saasify-preview-modal">
                                        <div class="saasify-preview-modal-head">{{ __('saasify::ui.customizer.sample.modal_title') }}</div>
                                        <div class="saasify-preview-modal-body">
                                            <span class="saasify-preview-input">{{ __('saasify::ui.customizer.sample.course_title_placeholder') }}</span>
                                        </div>
                                        <div class="saasify-preview-modal-foot">
                                            <span class="saasify-preview-filter-actions">{{ __('saasify::ui.customizer.sample.cancel') }}</span>
                                            <x-filament::button size="xs">{{ __('saasify::ui.customizer.sample.save') }}</x-filament::button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Notifications & toasts --}}
                    @if ($previewMode === 'notices')
                        <div class="saasify-preview-pane">
                            <div class="saasify-preview-notices is-{{ $toastVertical }} is-{{ $toastHorizontal }}">
                                <div class="saasify-preview-toast is-success">
                                    <span class="saasify-preview-toast-icon">
                                        <x-filament::icon icon="heroicon-m-check-circle" />
                                    </span>
                                    <div class="saasify-preview-toast-body">
                                        <strong>{{ __('saasify::ui.customizer.sample.toast_saved_title') }}</strong>
                                        <small>{{ __('saasify::ui.customizer.sample.toast_saved_body') }}</small>
                                    </div>
                                    <span class="saasify-preview-toast-close">
                                        <x-filament::icon icon="heroicon-m-x-mark" />
                                    </span>
                                    <span class="saasify-preview-toast-progress" aria-hidden="true"></span>
                                </div>
                                <div class="saasify-preview-toast is-info">
                                    <span class="saasify-preview-toast-icon">
                                        <x-filament::icon icon="heroicon-m-information-circle" />
                                    </span>
                                    <div class="saasify-preview-toast-body">
                                        <strong>{{ __('saasify::ui.customizer.sample.toast_info_title') }}</strong>
                                        <small>{{ __('saasify::ui.customizer.sample.toast_info_body') }}</small>
                                    </div>
                                    <span class="saasify-preview-toast-close">
                                        <x-filament::icon icon="heroicon-m-x-mark" />
                                    </span>
                                    <span class="saasify-preview-toast-progress" aria-hidden="true"></span>
                                </div>
                                <div class="saasify-preview-toast is-warning">
                                    <span class="saasify-preview-toast-icon">
                                        <x-filament::icon icon="heroicon-m-exclamation-triangle" />
                                    </span>
                                    <div class="saasify-preview-toast-body">
                                        <strong>{{ __('saasify::ui.customizer.sample.toast_warning_title') }}</strong>
                                        <small>{{ __('saasify::ui.customizer.sample.toast_warning_body') }}</small>
                                    </div>
                                    <span class="saasify-preview-toast-close">
                                        <x-filament::icon icon="heroicon-m-x-mark" />
                                    </span>
                                    <span class="saasify-preview-toast-progress" aria-hidden="true"></span>
                                </div>
                                <div class="saasify-preview-toast is-danger">
                                    <span class="saasify-preview-toast-icon">
                                        <x-filament::icon icon="heroicon-m-x-circle" />
                                    </span>
                                    <div class="saasify-preview-toast-body">
                                        <strong>{{ __('saasify::ui.customizer.sample.toast_error_title') }}</strong>
                                        <small>{{ __('saasify::ui.customizer.sample.toast_error_body') }}</small>
                                    </div>
                                    <span class="saasify-preview-toast-close">
                                        <x-filament::icon icon="heroicon-m-x-mark" />
                                    </span>
                                    <span class="saasify-preview-toast-progress" aria-hidden="true"></span>
                                </div>
                            </div>
                            <div class="saasify-preview-toast-test">
                                <span class="saasify-preview-toast-test-label">{{ __('saasify::ui.customizer.test_toast') }}</span>
                                <div class="saasify-preview-toast-test-actions">
                                    <x-filament::button type="button" size="xs" color="success" wire:click="testNotification('success')">
                                        {{ __('saasify::ui.customizer.test_success') }}
                                    </x-filament::button>
                                    <x-filament::button type="button" size="xs" color="info" wire:click="testNotification('info')">
                                        {{ __('saasify::ui.customizer.test_info') }}
                                    </x-filament::button>
                                    <x-filament::button type="button" size="xs" color="warning" wire:click="testNotification('warning')">
                                        {{ __('saasify::ui.customizer.test_warning') }}
                                    </x-filament::button>
                                    <x-filament::button type="button" size="xs" color="danger" wire:click="testNotification('danger')">
                                        {{ __('saasify::ui.customizer.test_error') }}
                                    </x-filament::button>
                                </div>
                            </div>
                            <div class="saasify-preview-notes">
                                <span class="saasify-preview-note"><x-filament::icon icon="heroicon-m-map-pin" /><span>{{ __('saasify::ui.customizer.sample.note_toast_position') }}</span></span>
                                <span class="saasify-preview-note"><x-filament::icon icon="heroicon-m-sparkles" /><span>{{ __('saasify::ui.customizer.sample.note_toast_style') }}</span></span>
                                <span class="saasify-preview-note"><x-filament::icon icon="heroicon-m-bolt" /><span>{{ __('saasify::ui.customizer.sample.note_toast_test') }}</span></span>
                            </div>
                        </div>
                    @endif

                    {{-- Auth design --}}
                    @if ($previewMode === 'auth')
                        <div class="saasify-preview-pane">
                            <div class="saasify-preview-auth" data-auth-layout="{{ $prefs['auth_login_layout'] ?? 'default' }}" data-auth-base="{{ $prefs['auth_layout'] ?? 'default' }}" data-auth-direction="{{ $prefs['auth_media_position'] ?? ($prefs['auth_direction'] ?? 'left') }}">
                                <div class="saasify-preview-auth-media">
                                    @php
                                        $authMediaUrl = trim((string) ($prefs['auth_media'] ?? ''));
                                    @endphp
                                    @if ($authMediaUrl !== '')
                                        <img class="saasify-preview-auth-image" src="{{ $authMediaUrl }}" alt="{{ __('saasify::ui.auth.media_alt') }}" />
                                    @else
                                        <img class="saasify-preview-auth-image" src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='140' height='90'><rect width='140' height='90' fill='%23a78bfa'/><text x='50%25' y='52%25' fill='white' font-size='11' text-anchor='middle'>Default media</text></svg>" alt="{{ __('saasify::ui.auth.media_alt') }}" />
                                    @endif
                                    <span class="saasify-preview-auth-brand">{{ __('saasify::ui.auth.eyebrow') }}</span>
                                    <strong>{{ __('saasify::ui.auth.heading') }}</strong>
                                    <small>{{ __('saasify::ui.auth.description') }}</small>
                                </div>
                                <div class="saasify-preview-auth-form">
                                    <span class="saasify-preview-auth-title">{{ __('saasify::ui.customizer.sample.toast_saved_title') }}</span>
                                    <span class="saasify-preview-input">{{ __('saasify::ui.customizer.sample.course_title_placeholder') }}</span>
                                    <span class="saasify-preview-input">{{ __('saasify::ui.customizer.sample.slug') }}</span>
                                    <x-filament::button size="sm" class="saasify-preview-auth-submit">{{ __('saasify::ui.customizer.save') }}</x-filament::button>
                                    <span class="saasify-preview-auth-note">{{ __('saasify::ui.auth.caption') }}</span>
                                </div>
                                @if (($prefs['auth_theme_toggle'] ?? 'hidden') !== 'hidden')
                                    <span class="saasify-preview-auth-toggle saasify-preview-auth-toggle-{{ $prefs['auth_theme_toggle'] }}"><x-filament::icon icon="heroicon-o-sun" /></span>
                                @endif
                            </div>
                            <div class="saasify-preview-notes">
                                <span class="saasify-preview-note"><x-filament::icon icon="heroicon-o-lock-closed" /><span>{{ $choiceLabel('auth_layout', $prefs['auth_layout'] ?? null) }} · {{ $choiceLabel('auth_media_position', $prefs['auth_media_position'] ?? null) }}</span></span>
                            </div>
                        </div>
                    @endif

                    <div class="saasify-preview-values">
                        @foreach ($previewValues[$previewMode] ?? [] as $option)
                            <span class="saasify-preview-value">
                                <em>{{ $optionLabel($option) }}</em>
                                <b>{{ $choiceLabel($option, $prefs[$option] ?? null) }}</b>
                            </span>
                        @endforeach
                    </div>
                </div>
            </section>

            {{ $this->form }}
        </form>
    </div>
</x-filament-panels::page>
