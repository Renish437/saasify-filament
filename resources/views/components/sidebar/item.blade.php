@props([
    'active' => false,
    'activeChildItems' => false,
    'activeIcon' => null,
    'badge' => null,
    'badgeColor' => null,
    'badgeTooltip' => null,
    'childItems' => [],
    'first' => false,
    'grouped' => false,
    'icon' => null,
    'label' => null,
    'last' => false,
    'shouldOpenUrlInNewTab' => false,
    'sidebarCollapsible' => true,
    'subGrouped' => false,
    'subNavigation' => false,
    'url',
])

@php
    use Filament\Support\Enums\IconSize;
    use Filament\Support\View\ComponentAttributeBag as FilamentAttributeBag;
    use Illuminate\Contracts\Support\Htmlable;
    use Renish437\Saasify\SaasifyPlugin;

    $sidebarCollapsible = $sidebarCollapsible && filament()->isSidebarCollapsibleOnDesktop();
    $childIcons = SaasifyPlugin::currentPreferences()['child_icons'] ?? 'always';

    // "Sub-items" are nested children as well as items listed under a labelled
    // navigation group, so the preference has a visible effect in both cases.
    $isSubItem = $subGrouped || $grouped;
    $tooltip = $label ?? $slot;
    $labelText = ($tooltip instanceof Htmlable) ? trim(html_entity_decode(strip_tags($tooltip->toHtml()), ENT_QUOTES | ENT_HTML5, 'UTF-8')) : $tooltip;

    // Child (nested) navigation entries keep their own icon instead of being
    // replaced by the group border marker, unless the workspace hides them.
    $showIcon = filled($icon) && match ($childIcons) {
        'never' => ! $isSubItem,
        'active' => (! $isSubItem) || $active,
        default => true,
    };

    // When there is no icon to show, fall back to the tree marker so grouped and
    // nested entries keep their indentation cues (styled by `child_connector`).
    $showGroupedBorder = (! $showIcon) && ($grouped || $subGrouped);
@endphp

<li
    {{
        $attributes->class([
            'fi-sidebar-item',
            'saasify-nav-item',
            'fi-active' => $active,
            'fi-sidebar-item-has-active-child-items' => $activeChildItems,
            'fi-sidebar-item-has-url' => filled($url),
            'saasify-nav-item-child' => $subGrouped,
        ])
    }}
>
    <a
        {{ \Filament\Support\generate_href_html($url, $shouldOpenUrlInNewTab) }}
        @if ($active)
            aria-current="page"
        @endif
        x-on:click="$store.sidebar.isMobile && $store.sidebar.close()"
        @if ($sidebarCollapsible && (! $subNavigation))
            x-bind:aria-label="$store.sidebar.isOpen ? null : @js($labelText)"
            x-data="filamentSidebarTooltip"
            x-tooltip="
                getTooltip({
                    content: @js(($tooltip instanceof Htmlable) ? $tooltip->toHtml() : $tooltip),
                    allowHTML: @js($tooltip instanceof Htmlable),
                })
            "
        @endif
        class="fi-sidebar-item-btn saasify-nav-item-btn"
    >
        @if ($showIcon)
            {{
                \Filament\Support\generate_icon_html(
                    ($active && $activeIcon) ? $activeIcon : $icon,
                    attributes: (new FilamentAttributeBag([
                        'x-show' => ($subGrouped && $sidebarCollapsible && ($childIcons === 'never')) ? '! $store.sidebar.isOpen' : false,
                    ]))->class(['fi-sidebar-item-icon', 'saasify-nav-item-icon', 'saasify-nav-item-child-icon' => $subGrouped]),
                    size: IconSize::Large,
                )
            }}
        @endif

        @if ($showGroupedBorder)
            <div
                @if (filled($icon) && $subGrouped && $sidebarCollapsible && (! $subNavigation))
                    x-show="$store.sidebar.isOpen"
                @endif
                class="fi-sidebar-item-grouped-border"
            >
                @if (! $first)
                    <div class="fi-sidebar-item-grouped-border-part-not-first"></div>
                @endif

                @if (! $last)
                    <div class="fi-sidebar-item-grouped-border-part-not-last"></div>
                @endif

                <div class="fi-sidebar-item-grouped-border-part"></div>
            </div>
        @endif

        <span
            @if ($sidebarCollapsible && (! $subNavigation))
                x-show="$store.sidebar.isOpen"
                x-transition:enter="fi-transition-enter"
                x-transition:enter-start="fi-transition-enter-start"
                x-transition:enter-end="fi-transition-enter-end"
            @endif
            class="fi-sidebar-item-label saasify-nav-item-label"
        >
            {{ $label ?? $slot }}
        </span>

        @if (filled($badge))
            <span
                @if ($sidebarCollapsible && (! $subNavigation))
                    x-show="$store.sidebar.isOpen"
                    x-transition:enter="fi-transition-enter"
                    x-transition:enter-start="fi-transition-enter-start"
                    x-transition:enter-end="fi-transition-enter-end"
                @endif
                class="fi-sidebar-item-badge-ctn"
            >
                <x-filament::badge
                    :color="$badgeColor"
                    :tooltip="$badgeTooltip"
                >
                    {{ $badge }}
                </x-filament::badge>
            </span>
        @endif
    </a>

    @if ($childItems && (blank($url) || $active || $activeChildItems))
        <ul class="fi-sidebar-sub-group-items saasify-nav-sub-items">
            @foreach ($childItems as $childItem)
                @php
                    $isChildItemChildItemsActive = $childItem->hasActiveChildItems();
                    $isChildActive = (! $isChildItemChildItemsActive) && $childItem->isActive();
                    $childItemActiveIcon = $childItem->getActiveIcon();
                    $childItemBadge = $childItem->getBadge();
                    $childItemBadgeColor = $childItem->getBadgeColor($childItemBadge);
                    $childItemBadgeTooltip = $childItem->getBadgeTooltip($childItemBadge);
                    $childItemIcon = $childItem->getIcon();
                    $shouldChildItemOpenUrlInNewTab = $childItem->shouldOpenUrlInNewTab();
                    $childItemUrl = $childItem->getUrl();
                    $childItemExtraAttributes = $childItem->getExtraAttributeBag();
                @endphp

                <x-saasify::sidebar.item
                    :active="$isChildActive"
                    :active-child-items="$isChildItemChildItemsActive"
                    :active-icon="$childItemActiveIcon"
                    :badge="$childItemBadge"
                    :badge-color="$childItemBadgeColor"
                    :badge-tooltip="$childItemBadgeTooltip"
                    :first="$loop->first"
                    grouped
                    :icon="$childItemIcon"
                    :label="$childItem->getLabel()"
                    :last="$loop->last"
                    :should-open-url-in-new-tab="$shouldChildItemOpenUrlInNewTab"
                    sub-grouped
                    :sub-navigation="$subNavigation"
                    :url="$childItemUrl"
                    :attributes="\Filament\Support\prepare_inherited_attributes($childItemExtraAttributes)"
                />
            @endforeach
        </ul>
    @endif
</li>
