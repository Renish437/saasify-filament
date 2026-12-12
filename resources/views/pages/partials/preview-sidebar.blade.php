@php
    /** Shared sidebar mock mirroring the real Saasify sidebar markup. */
    $tall = $tall ?? false;
@endphp

<aside class="saasify-preview-shell-rail @if ($tall) is-tall @endif" aria-hidden="true">
    <div class="saasify-preview-shell-brand">
        <span class="saasify-preview-shell-logo">S</span>
        <span class="saasify-preview-shell-wordmark">{{ __('saasify::ui.customizer.sample.workspace') }}</span>
        @if ($togglePosition === 'brand')
            <span class="saasify-preview-shell-icon"><x-filament::icon icon="heroicon-o-chevron-double-left" /></span>
        @endif
    </div>

    @if ($togglePosition === 'below_brand')
        <div class="saasify-preview-shell-below">
            <x-filament::icon icon="heroicon-o-chevron-double-left" />
            <span>{{ __('saasify::ui.collapse') }}</span>
        </div>
    @endif

    <div class="saasify-preview-shell-caption">{{ __('saasify::ui.customizer.sample.navigation') }}</div>

    @if ($hasSidebarSearch)
        <div class="saasify-preview-shell-search">
            <x-filament::icon icon="heroicon-m-magnifying-glass" />
            <span>{{ __('saasify::ui.customizer.sample.search') }}</span>
        </div>
    @endif

    <nav class="saasify-preview-shell-nav">
        <div class="saasify-preview-shell-group">
            @if ($groupIcons)<x-filament::icon icon="heroicon-o-squares-2x2" />@endif
            <span>{{ __('saasify::ui.customizer.sample.nav_catalog') }}</span>
        </div>
        <span class="saasify-preview-shell-item is-active">
            <x-filament::icon icon="heroicon-o-academic-cap" />
            <span>{{ __('saasify::ui.customizer.sample.courses') }}</span>
        </span>
        <span class="saasify-preview-shell-item is-child">
            @if ($showChildIcons)<x-filament::icon icon="heroicon-o-book-open" />@endif
            <span>{{ __('saasify::ui.customizer.sample.modules') }}</span>
        </span>
        <span class="saasify-preview-shell-item is-child">
            @if ($showChildIcons)<x-filament::icon icon="heroicon-o-tag" />@endif
            <span>{{ __('saasify::ui.customizer.sample.categories') }}</span>
        </span>

        <div class="saasify-preview-shell-group is-plain">
            @if ($groupIcons)<x-filament::icon icon="heroicon-o-shopping-bag" />@endif
            <span>{{ __('saasify::ui.customizer.sample.nav_commerce') }}</span>
        </div>
        <span class="saasify-preview-shell-item">
            <x-filament::icon icon="heroicon-o-shopping-cart" />
            <span>{{ __('saasify::ui.customizer.sample.orders') }}</span>
        </span>
    </nav>

    <div class="saasify-preview-shell-account">
        @if ($togglePosition === 'footer')
            <span class="saasify-preview-shell-rail-toggle">
                <x-filament::icon icon="heroicon-o-chevron-double-left" />
                <span>{{ __('saasify::ui.collapse') }}</span>
            </span>
        @endif

        <span class="saasify-preview-shell-profile">
            <span class="saasify-preview-shell-avatar"></span>
            <span class="saasify-preview-shell-profile-text">
                <strong>Olivia Park</strong>
                <small>{{ __('saasify::ui.customizer.sample.role') }}</small>
            </span>
        </span>
    </div>
</aside>
