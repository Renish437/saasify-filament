@php
    use Filament\Enums\DatabaseNotificationsPosition;
    use Filament\Enums\GlobalSearchPosition;
    use Filament\Livewire\GlobalSearch;
    use Filament\Support\Facades\FilamentView;
    use Filament\Support\Icons\Heroicon;
    use Filament\View\PanelsRenderHook;
    use Renish437\Saasify\SaasifyPlugin;
    use Renish437\Saasify\Pages\ThemeSettings;
    use Renish437\Saasify\Support\ThemeOptions;

    $panel = filament()->getCurrentPanel();
    $plugin = ($panel?->hasPlugin('saasify')) ? $panel->getPlugin('saasify') : null;
    $canCustomize = $plugin instanceof SaasifyPlugin && $plugin->canCustomize();
    $preferences = $plugin instanceof SaasifyPlugin ? $plugin->getThemePreferences() : ThemeOptions::DEFAULTS;
    $layout = $preferences['layout'] ?? 'sidebar';
    $searchPositionPref = $preferences['search_position'] ?? 'sidebar';
    $effectiveSearchPosition = $layout === 'topbar' ? 'topbar' : $searchPositionPref;
    $searchTopbarPosition = $preferences['search_topbar_position'] ?? 'inline';
    $togglePref = $preferences['sidebar_toggle'] ?? 'brand';
    $toggleInTopbar = ($layout === 'topbar') || ($togglePref === 'topbar');
    $hasTopbarSearch = in_array($effectiveSearchPosition, ['topbar', 'both'], true) && filament()->isGlobalSearchEnabled();
    $hasNotifications = filament()->hasDatabaseNotifications()
        && filament()->getDatabaseNotificationsPosition() === DatabaseNotificationsPosition::Topbar;
    $isRtl = __('filament-panels::layout.direction') === 'rtl';
    $hasTopNav = ($layout === 'topbar') || ($panel?->hasTopNavigation() ?? false);
    $navigation = $hasTopNav ? filament()->getNavigation() : [];
@endphp

<div
    x-data="filamentSidebarBackground"
    x-bind:inert="$store.sidebar.isOpenMobile && ! hasOpenModal"
    class="saasify-header-shell"
>
    <div class="saasify-topbar-ctn">
        <nav
            aria-label="{{ __('filament-panels::layout.topbar.label') }}"
            class="saasify-topbar"
        >
            {{ FilamentView::renderHook(PanelsRenderHook::TOPBAR_START) }}

            <button
                type="button"
                class="saasify-topbar-menu saasify-topbar-menu-mobile"
                aria-controls="fi-main-sidebar"
                x-bind:aria-expanded="$store.sidebar.isOpen"
                x-on:click="$store.sidebar.open($event.currentTarget)"
            >
                <span class="fi-sr-only">{{ __('filament-panels::layout.actions.sidebar.expand.label') }}</span>
                <x-filament::icon :icon="Heroicon::OutlinedBars3" />
            </button>

            @if ($toggleInTopbar)
                <button
                    type="button"
                    class="saasify-topbar-menu saasify-topbar-menu-desktop"
                    aria-controls="fi-main-sidebar"
                    x-bind:aria-expanded="$store.sidebar.isOpen"
                    x-bind:aria-label="$store.sidebar.isOpen
                        ? @js(__('filament-panels::layout.actions.sidebar.collapse.label'))
                        : @js(__('filament-panels::layout.actions.sidebar.expand.label'))"
                    x-on:click="$store.sidebar.isOpen ? $store.sidebar.close() : $store.sidebar.open()"
                >
                    <span x-show="$store.sidebar.isOpen">
                        <x-filament::icon :icon="$isRtl ? Heroicon::OutlinedChevronDoubleRight : Heroicon::OutlinedChevronDoubleLeft" />
                    </span>
                    <span x-cloak x-show="! $store.sidebar.isOpen">
                        <x-filament::icon :icon="$isRtl ? Heroicon::OutlinedChevronDoubleLeft : Heroicon::OutlinedChevronDoubleRight" />
                    </span>
                </button>
            @endif

            @if ($hasTopbarSearch && $searchTopbarPosition === 'start')
                <div class="saasify-topbar-search-slot saasify-topbar-search-slot-start">
                    @livewire(GlobalSearch::class)
                </div>
            @endif

            <div class="saasify-topbar-location">
                <strong>{{ $this->contextLabel() }}</strong>

                @if (filament()->hasTenancy() && filament()->getTenant())
                    <span class="saasify-topbar-workspace">{{ filament()->getTenantName(filament()->getTenant()) }}</span>
                @else
                    <span class="saasify-topbar-workspace">{{ filament()->getBrandName() }}</span>
                @endif
            </div>

            @if ($hasTopNav && $navigation !== [])
                <div class="saasify-topbar-nav" style="display:flex;align-items:center;gap:6px;margin-inline:12px;flex-wrap:wrap;">
                    @foreach ($navigation as $group)
                        @php
                            $groupLabel = $group->getLabel();
                            $groupItems = $group->getItems();
                        @endphp
                        @if ($groupItems === [] || (count($groupItems) === 1 && ! $group->isCollapsible()))
                            @php $item = $groupItems[0] ?? null; @endphp
                            @if ($item)
                                <a href="{{ $item->getUrl() }}" class="saasify-topbar-nav-link" style="padding:6px 10px;border-radius:8px;font-size:13px;color:var(--saasify-ink);text-decoration:none;">{{ $item->getLabel() }}</a>
                            @endif
                        @else
                            <div class="saasify-topbar-nav-group" x-data="{ open: false }" style="position:relative;">
                                <button type="button" class="saasify-topbar-nav-link" style="padding:6px 10px;border-radius:8px;font-size:13px;color:var(--saasify-ink);display:inline-flex;align-items:center;gap:4px;background:transparent;border:0;cursor:pointer;" @click="open = !open" @click.outside="open = false">
                                    {{ $groupLabel }}
                                    <svg style="width:14px;height:14px;opacity:.6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                                </button>
                                <div x-show="open" x-cloak style="position:absolute;top:100%;left:0;z-index:50;min-width:220px;margin-top:6px;padding:6px;background:var(--saasify-panel-surface);border:1px solid var(--saasify-border);border-radius:10px;box-shadow:var(--saasify-shadow);">
                                    @foreach ($groupItems as $item)
                                        <a href="{{ $item->getUrl() }}" class="saasify-topbar-nav-item" style="display:block;padding:8px 10px;border-radius:8px;font-size:13px;color:var(--saasify-ink);text-decoration:none;">{{ $item->getLabel() }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

            @if ($hasTopbarSearch && $searchTopbarPosition === 'inline')
                <div class="saasify-topbar-search-slot">
                    @livewire(GlobalSearch::class)
                </div>
            @endif

            <div class="saasify-topbar-spacer"></div>

            @if ($hasTopbarSearch && $searchTopbarPosition === 'end')
                <div class="saasify-topbar-search-slot saasify-topbar-search-slot-end">
                    @livewire(GlobalSearch::class)
                </div>
            @endif

            <div class="saasify-topbar-tools">
                @if (filament()->hasDarkMode() && (! filament()->hasDarkModeForced()) && filament()->hasThemeSwitcher())
                    <x-filament-panels::theme-switcher />
                @endif

                @if ($canCustomize)
                    <x-filament::icon-button
                        tag="a"
                        :href="ThemeSettings::getUrl()"
                        :icon="Heroicon::OutlinedAdjustmentsHorizontal"
                        :label="__('saasify::ui.customizer.menu')"
                        :tooltip="__('saasify::ui.customizer.menu')"
                        color="gray"
                    />
                @endif

                @if ($hasNotifications)
                    <div class="saasify-topbar-notifications">
                        @livewire(filament()->getDatabaseNotificationsLivewireComponent(), [
                            'lazy' => filament()->hasLazyLoadedDatabaseNotifications(),
                        ])
                    </div>
                @endif

                @if (filament()->auth()->check() && filament()->hasUserMenu())
                    <div class="saasify-mobile-profile">
                        <x-saasify::profile-menu compact />
                    </div>
                @endif
            </div>

            {{ FilamentView::renderHook(PanelsRenderHook::TOPBAR_END) }}
        </nav>
    </div>
</div>
