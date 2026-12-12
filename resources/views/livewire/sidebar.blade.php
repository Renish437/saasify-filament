@php
    use Filament\Enums\DatabaseNotificationsPosition;
    use Filament\Enums\GlobalSearchPosition;
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $navigation = filament()->getNavigation();
    $isRtl = __('filament-panels::layout.direction') === 'rtl';
    $plugin = \Renish437\Saasify\SaasifyPlugin::current();
    $preferences = $plugin?->getThemePreferences() ?? \Renish437\Saasify\Support\ThemeOptions::DEFAULTS;
    $layout = $preferences['layout'] ?? 'sidebar';
    $togglePref = $preferences['sidebar_toggle'] ?? 'brand';
    $togglePosition = $layout === 'topbar' ? 'topbar' : $togglePref;
    $showBrandToggle = $togglePosition === 'brand';
    $showBelowBrandToggle = $togglePosition === 'below_brand';
    $showFooterToggle = $togglePosition === 'footer';
    $searchPositionPref = $preferences['search_position'] ?? 'sidebar';
    $effectiveSearchPosition = $layout === 'topbar' ? 'topbar' : $searchPositionPref;

    $collapsedGroups = collect($navigation)
        ->filter(fn ($group) => $group->isCollapsed())
        ->map(function ($group) {
            $label = $group->getLabel();

            return $label instanceof \Illuminate\Contracts\Support\Htmlable ? $label->toHtml() : $label;
        })
        ->values()
        ->all();
@endphp

<div class="saasify-sidebar-component">
    {{-- Mobile backdrop --}}
    <div
        x-data="{}"
        x-cloak
        x-show="$store.sidebar.isOpen"
        x-on:click="$store.sidebar.close()"
        x-transition.opacity
        class="saasify-sidebar-overlay"
    ></div>

    <aside
        id="fi-main-sidebar"
        class="fi-sidebar fi-main-sidebar saasify-sidebar"
        x-data="{}"
        x-init="$store.sidebar.collapsedGroups ??= @js($collapsedGroups)"
        x-cloak
        x-bind:class="{ 'fi-sidebar-open': $store.sidebar.isOpen }"
        x-on:keydown.escape.window="if (window.innerWidth < 1024) $store.sidebar.close()"
    >
        {{ FilamentView::renderHook(PanelsRenderHook::SIDEBAR_START) }}

        <div class="saasify-sidebar-brand">
            {{ FilamentView::renderHook(PanelsRenderHook::SIDEBAR_LOGO_BEFORE) }}

            <a {{ \Filament\Support\generate_href_html(filament()->getHomeUrl() ?? filament()->getUrl()) }} class="saasify-brand-link">
                <span class="saasify-brand-symbol" aria-hidden="true">
                    <x-filament::icon icon="heroicon-o-square-3-stack-3d" />
                </span>
                <span x-show="$store.sidebar.isOpen" class="saasify-brand-name">
                    <x-filament-panels::logo />
                </span>
            </a>

            @if ($showBrandToggle)
                <button
                    type="button"
                    class="saasify-sidebar-toggle"
                    x-on:click="$store.sidebar.isOpen ? $store.sidebar.close() : $store.sidebar.open()"
                    x-bind:aria-expanded="$store.sidebar.isOpen.toString()"
                    x-bind:aria-label="$store.sidebar.isOpen
                        ? @js(__('filament-panels::layout.actions.sidebar.collapse.label'))
                        : @js(__('filament-panels::layout.actions.sidebar.expand.label'))"
                >
                    <span x-show="$store.sidebar.isOpen" class="saasify-toggle-icon">
                        <x-filament::icon :icon="$isRtl ? 'heroicon-o-chevron-double-right' : 'heroicon-o-chevron-double-left'" />
                    </span>

                    <span x-cloak x-show="! $store.sidebar.isOpen" class="saasify-toggle-icon">
                        <x-filament::icon :icon="$isRtl ? 'heroicon-o-chevron-double-left' : 'heroicon-o-chevron-double-right'" />
                    </span>
                </button>
            @endif

            {{ FilamentView::renderHook(PanelsRenderHook::SIDEBAR_LOGO_AFTER) }}
        </div>

        @if ($showBelowBrandToggle)
            <div class="saasify-sidebar-rail saasify-sidebar-rail-top">
                <x-saasify::sidebar.toggle-button :label="true" />
            </div>
        @endif

        @if (filament()->hasTenancy() && filament()->getTenant() && filament()->hasTenantMenu())
            <div class="saasify-sidebar-workspace"><x-filament-panels::tenant-menu /></div>
        @else
            <div class="saasify-sidebar-caption" x-show="$store.sidebar.isOpen">{{ __('saasify::ui.navigation') }}</div>
        @endif

        @if (in_array($effectiveSearchPosition, ['sidebar', 'both'], true) && filament()->isGlobalSearchEnabled())
            <div class="saasify-sidebar-search" x-show="$store.sidebar.isOpen">
                @livewire(\Filament\Livewire\GlobalSearch::class)
            </div>
        @endif

        <nav class="fi-sidebar-nav" aria-label="{{ __('filament-panels::layout.navigation.label') }}">
            {{ FilamentView::renderHook(PanelsRenderHook::SIDEBAR_NAV_START) }}

            <ul class="fi-sidebar-nav-groups">
                @foreach ($navigation as $group)
                    <x-saasify::sidebar.group
                        :active="$group->isActive()"
                        :collapsible="$group->isCollapsible()"
                        :icon="$group->getIcon()"
                        :items="$group->getItems()"
                        :label="$group->getLabel()"
                        :attributes="\Filament\Support\prepare_inherited_attributes($group->getExtraSidebarAttributeBag())"
                    />
                @endforeach
            </ul>

            {{ FilamentView::renderHook(PanelsRenderHook::SIDEBAR_NAV_END) }}
        </nav>

        <div class="saasify-sidebar-footer-stack">
            @if ($showFooterToggle)
                <div class="saasify-sidebar-rail">
                    <x-saasify::sidebar.toggle-button :label="true" />
                </div>
            @endif

            @if (filament()->auth()->check())
                <div class="saasify-sidebar-account">
                    @if (filament()->hasDatabaseNotifications() && filament()->getDatabaseNotificationsPosition() === DatabaseNotificationsPosition::Sidebar)
                        @livewire(filament()->getDatabaseNotificationsLivewireComponent(), ['lazy' => filament()->hasLazyLoadedDatabaseNotifications()])
                    @endif

                    @if (filament()->hasUserMenu())
                        <x-saasify::profile-menu />
                    @endif
                </div>
            @endif

            {{ FilamentView::renderHook(PanelsRenderHook::SIDEBAR_FOOTER) }}
        </div>
    </aside>

    <x-filament-actions::modals />
</div>
