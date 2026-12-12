@php
    $preferences = $theme->getThemePreferences();
    $route = request()->route()?->getName() ?? '';

    $page = 'login';
    if (str_contains($route, 'register')) $page = 'register';
    elseif (str_contains($route, 'password') || str_contains($route, 'reset')) $page = 'reset';
    elseif (str_contains($route, 'email') || str_contains($route, 'verify')) $page = 'verify';
    elseif (str_contains($route, 'login')) $page = 'login';

    $pageLayout = $preferences['auth_' . $page . '_layout'] ?? 'default';
    $baseLayout = $preferences['auth_layout'] ?? 'default';
    $effectiveLayout = $pageLayout !== 'default' ? $pageLayout : ($baseLayout !== 'default' ? $baseLayout : 'default');

    $media = trim((string) ($preferences['auth_media'] ?? ''));
    $mediaUrl = $media !== '' ? (\Illuminate\Support\Str::startsWith($media, ['http://', 'https://', '//', 'data:']) ? $media : asset(ltrim($media, '/'))) : '';
    $direction = in_array($preferences['auth_direction'] ?? 'left', ['left', 'right'], true) ? $preferences['auth_direction'] : 'left';
    $toggle = $preferences['auth_theme_toggle'] ?? 'hidden';
    $toggle = in_array($toggle, ['hidden', 'top_left', 'top_right', 'bottom_left', 'bottom_right'], true) ? $toggle : 'hidden';

    $isCustomized = $effectiveLayout !== 'default' || $mediaUrl !== '' || $direction !== 'left' || $toggle !== 'hidden';
@endphp

@if (! $isCustomized)
    {{-- Default Saasify auth design (keep original position/copy) --}}
    <aside class="saasify-auth-aside">
        <div class="saasify-auth-brand">
            <x-filament-panels::logo />
        </div>

        <div class="saasify-auth-story">
            <span class="saasify-eyebrow">{{ __('saasify::ui.auth.eyebrow') }}</span>
            <h2>{{ __('saasify::ui.auth.heading') }}</h2>
            <p>{{ __('saasify::ui.auth.description') }}</p>
            <p class="saasify-auth-caption">{{ __('saasify::ui.auth.caption') }}</p>
        </div>

        <div class="saasify-auth-art" aria-hidden="true">
            <div class="saasify-auth-art-rail"><span></span><span></span><span></span><span></span></div>
            <div class="saasify-auth-art-content">
                <i></i>
                <div><b></b><b></b><b></b></div>
                <svg class="saasify-auth-art-chart" viewBox="0 0 280 90" fill="none">
                    <path class="saasify-auth-art-grid" d="M0 20H280M0 45H280M0 70H280" />
                    <path class="saasify-auth-art-area" d="M0 77C22 77 26 50 48 55S75 63 94 43S124 58 142 30S170 40 191 20S218 35 239 14S263 12 280 3V90H0Z" />
                    <path class="saasify-auth-art-line" d="M0 77C22 77 26 50 48 55S75 63 94 43S124 58 142 30S170 40 191 20S218 35 239 14S263 12 280 3" />
                </svg>
                <em></em><em></em>
            </div>
        </div>
    </aside>
@else
    @php
        $layout = $effectiveLayout === 'default' ? 'panel' : $effectiveLayout;
    @endphp

    @if ($layout === 'overlay')
        <div class="saasify-auth-overlay-root" data-saasify-auth-layout="overlay" @if($mediaUrl) style="--saasify-auth-media: url('{{ e($mediaUrl) }}')" @endif>
            @if($mediaUrl)<div class="saasify-auth-overlay-media" aria-hidden="true"></div>@endif
            <div class="saasify-auth-overlay-shade" aria-hidden="true"></div>
        </div>
    @elseif ($layout === 'simple')
        <aside class="saasify-auth-aside saasify-auth-aside-simple" data-saasify-auth-layout="simple">
            <div class="saasify-auth-brand"><x-filament-panels::logo /></div>
            <div class="saasify-auth-story">
                <span class="saasify-eyebrow">{{ __('saasify::ui.auth.eyebrow') }}</span>
                <h2>{{ __('saasify::ui.auth.heading') }}</h2>
                <p>{{ __('saasify::ui.auth.description') }}</p>
            </div>
        </aside>
    @else
        <aside class="saasify-auth-aside saasify-auth-aside-panel @if($mediaUrl) saasify-auth-has-media @endif" data-saasify-auth-layout="panel" data-saasify-auth-direction="{{ $direction }}" @if($mediaUrl) style="--saasify-auth-media: url('{{ e($mediaUrl) }}')" @endif>
            <div class="saasify-auth-media-pane" aria-hidden="true">
                @if ($mediaUrl)
                    <div class="saasify-auth-media-bg"></div>
                @else
                    <div class="saasify-auth-art saasify-auth-art-bg" aria-hidden="true">
                        <div class="saasify-auth-art-rail"><span></span><span></span><span></span><span></span></div>
                        <div class="saasify-auth-art-content">
                            <i></i>
                            <div><b></b><b></b><b></b></div>
                            <svg class="saasify-auth-art-chart" viewBox="0 0 280 90" fill="none">
                                <path class="saasify-auth-art-grid" d="M0 20H280M0 45H280M0 70H280" />
                                <path class="saasify-auth-art-area" d="M0 77C22 77 26 50 48 55S75 63 94 43S124 58 142 30S170 40 191 20S218 35 239 14S263 12 280 3V90H0Z" />
                                <path class="saasify-auth-art-line" d="M0 77C22 77 26 50 48 55S75 63 94 43S124 58 142 30S170 40 191 20S218 35 239 14S263 12 280 3" />
                            </svg>
                            <em></em><em></em>
                        </div>
                    </div>
                @endif
                <div class="saasify-auth-media-overlay"></div>
            </div>
            <div class="saasify-auth-story">
                <div class="saasify-auth-brand"><x-filament-panels::logo /></div>
                <span class="saasify-eyebrow">{{ __('saasify::ui.auth.eyebrow') }}</span>
                <h2>{{ __('saasify::ui.auth.heading') }}</h2>
                <p>{{ __('saasify::ui.auth.description') }}</p>
                <p class="saasify-auth-caption">{{ __('saasify::ui.auth.caption') }}</p>
            </div>
        </aside>

        <style>
            .saasify-auth-aside-panel{position:relative;overflow:hidden;}
            .saasify-auth-aside-panel .saasify-auth-media-pane{position:absolute;inset:0;z-index:0;pointer-events:none;}
            .saasify-auth-aside-panel .saasify-auth-media-bg{position:absolute;inset:0;background-image:var(--saasify-auth-media);background-size:cover;background-position:center;}
            .saasify-auth-aside-panel .saasify-auth-art-bg{position:absolute;inset:auto 0 0 0;opacity:.55;}
            .saasify-auth-aside-panel .saasify-auth-media-overlay{position:absolute;inset:0;background:linear-gradient(180deg,rgba(15,23,42,.10),rgba(15,23,42,.55));}
            .saasify-auth-aside-panel:not(.saasify-auth-has-media) .saasify-auth-media-overlay{background:linear-gradient(180deg,rgba(255,255,255,0),rgba(15,23,42,.08));}
            .saasify-auth-aside-panel .saasify-auth-story{position:relative;z-index:1;}
            .saasify-auth-aside-panel.saasify-auth-has-media .saasify-auth-story h2,
            .saasify-auth-aside-panel.saasify-auth-has-media .saasify-auth-story p,
            .saasify-auth-aside-panel.saasify-auth-has-media .saasify-auth-story .saasify-eyebrow{color:#fff;}
            .saasify-auth-aside-panel.saasify-auth-has-media .saasify-auth-story .saasify-auth-caption{color:rgba(255,255,255,.78);}
            .fi-simple-layout:has(.saasify-auth-aside-panel[data-saasify-auth-direction="right"]) .saasify-auth-aside-panel{order:2;}
            .fi-simple-layout:has(.saasify-auth-aside-panel[data-saasify-auth-direction="right"]) .fi-simple-main-ctn,.fi-simple-layout:has(.saasify-auth-aside-panel[data-saasify-auth-direction="right"]) .fi-simple-main{order:1;}
        </style>
    @endif

    @if ($toggle !== 'hidden')
        <div class="saasify-auth-theme-toggle saasify-auth-theme-toggle-{{ $toggle }}">
            <button type="button" class="fi-icon-btn" x-data x-on:click.prevent="
                window.dispatchEvent(new CustomEvent('theme-changed', {
                    detail: document.documentElement.classList.contains('dark') ? 'light' : 'dark',
                }));
            " aria-label="{{ __('saasify::ui.auth.toggle_theme') }}">
                <x-filament::icon icon="heroicon-o-sun" class="fi-icon-btn-icon dark:hidden" />
                <x-filament::icon icon="heroicon-o-moon" class="fi-icon-btn-icon hidden dark:block" />
            </button>
        </div>
        <style>
            .saasify-auth-theme-toggle{position:fixed;z-index:60;}
            .saasify-auth-theme-toggle-top_left{top:1rem;left:1rem;}
            .saasify-auth-theme-toggle-top_right{top:1rem;right:1rem;}
            .saasify-auth-theme-toggle-bottom_left{bottom:1rem;left:1rem;}
            .saasify-auth-theme-toggle-bottom_right{bottom:1rem;right:1rem;}
        </style>
    @endif

    @if ($layout === 'overlay')
        <style>
            .saasify-auth-overlay-root{position:fixed;inset:0;z-index:-1;pointer-events:none;}
            .saasify-auth-overlay-media{position:absolute;inset:0;background-image:var(--saasify-auth-media);background-size:cover;background-position:center;}
            .saasify-auth-overlay-shade{position:absolute;inset:0;background:rgba(15,23,42,.45);backdrop-filter:blur(2px);}
            body:has(.saasify-auth-overlay-root) .fi-simple-main, body:has(.saasify-auth-overlay-root) .fi-simple-page{position:relative;z-index:1;}
        </style>
    @endif
@endif
