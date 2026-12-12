<?php

namespace Renish437\Saasify;

use Closure;
use Filament\Actions\Action;
use Filament\Contracts\Plugin;
use Filament\Enums\GlobalSearchPosition;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Enums\Width;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Renish437\Saasify\Livewire\Sidebar;
use Renish437\Saasify\Livewire\Topbar;
use Renish437\Saasify\Pages\ComponentGallery;
use Renish437\Saasify\Pages\DataTransferSettings;
use Renish437\Saasify\Pages\ThemeSettings;
use Renish437\Saasify\Support\PreferenceStore;
use Renish437\Saasify\Support\ThemeOptions;
use Caresome\FilamentAuthDesigner\AuthDesignerConfigRepository;
use Caresome\FilamentAuthDesigner\Data\AuthPageConfig;
use Caresome\FilamentAuthDesigner\Enums\MediaPosition;
use Caresome\FilamentAuthDesigner\Pages\Auth\Login as AuthDesignerLogin;
use Caresome\FilamentAuthDesigner\Pages\Auth\Register as AuthDesignerRegister;
use Caresome\FilamentAuthDesigner\Pages\Auth\RequestPasswordReset as AuthDesignerRequestPasswordReset;
use Caresome\FilamentAuthDesigner\Pages\Auth\ResetPassword as AuthDesignerResetPassword;
use Caresome\FilamentAuthDesigner\Pages\Auth\EmailVerification as AuthDesignerEmailVerification;
use Caresome\FilamentAuthDesigner\Pages\Auth\EditProfile as AuthDesignerEditProfile;

class SaasifyPlugin implements Plugin
{
    /** @var array<string, string|Closure> */
    protected array $options = ThemeOptions::DEFAULTS;

    protected bool|Closure $customizerAuthorization = false;

    /** @var list<string> */
    protected array $customizableOptions = ThemeOptions::CUSTOMIZABLE;

    protected ?Closure $loadPreferences = null;

    protected ?Closure $savePreferences = null;

    protected ?Closure $galleryAuthorization = null;

    protected bool $hasAuthAside = true;

    protected bool $hasShell = true;

    protected bool|Closure|null $dataTransferAuthorization = null;

    /** @var array<string, string>|null */
    protected ?array $resolvedPreferences = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'saasify';
    }

    public function density(string|Closure $density): static { return $this->option('density', $density); }
    public function palette(string|Closure $palette): static { return $this->option('palette', $palette); }
    public function accent(string|Closure $accent): static { return $this->option('accent', $accent); }
    public function radius(string|Closure $radius): static { return $this->option('radius', $radius); }
    public function surface(string|Closure $surface): static { return $this->option('surface', $surface); }
    public function sidebarStyle(string|Closure $sidebar): static { return $this->option('sidebar', $sidebar); }
    public function workspace(string|Closure $workspace): static { return $this->option('workspace', $workspace); }
    public function contrast(string|Closure $contrast): static { return $this->option('contrast', $contrast); }
    public function layout(string|Closure $layout): static { return $this->option('layout', $layout); }
    public function searchPosition(string|Closure $position): static { return $this->option('search_position', $position); }
    public function contentWidth(string|Closure $width): static { return $this->option('content_width', $width); }
    public function filtersLayout(string|Closure $layout): static { return $this->option('filters_layout', $layout); }
    public function filtersColumns(string|int|Closure $columns): static { return $this->option('filters_columns', (string) $columns); }
    public function filtersWidth(string|Closure $width): static { return $this->option('filters_width', $width); }
    public function filtersResetAction(string|Closure $position): static { return $this->option('filters_reset', $position); }
    public function sidebarToggle(string|Closure $position): static { return $this->option('sidebar_toggle', $position); }
    public function childIcons(string|Closure $icons): static { return $this->option('child_icons', $icons); }
    public function inputStyle(string|Closure $style): static { return $this->option('input_style', $style); }
    public function buttonStyle(string|Closure $style): static { return $this->option('button_style', $style); }
    public function headerStyle(string|Closure $style): static { return $this->option('header_style', $style); }
    public function tableStripes(string|Closure $stripes): static { return $this->option('table_stripes', $stripes); }

    public function getDensity(): string
    {
        return $this->getThemePreferences()['density'];
    }

    /** Resolve the theme plugin for the panel currently being rendered. */
    public static function current(): ?static
    {
        $panel = Filament::getCurrentPanel();

        if (! $panel?->hasPlugin('saasify')) {
            return null;
        }

        $plugin = $panel->getPlugin('saasify');

        return $plugin instanceof static ? $plugin : null;
    }

    /**
     * Resolve preferences safely for global Filament configuration closures
     * (tables, forms, etc.) where the plugin may not be registered yet.
     *
     * @return array<string, string>
     */
    public static function currentPreferences(): array
    {
        return static::current()?->getThemePreferences() ?? static::make()->getDefaultPreferences();
    }

    public static function filtersLayoutEnum(string $layout): FiltersLayout
    {
        return match ($layout) {
            'above' => FiltersLayout::AboveContent,
            'above_collapsible' => FiltersLayout::AboveContentCollapsible,
            'below' => FiltersLayout::BelowContent,
            'before' => FiltersLayout::BeforeContent,
            'before_collapsible' => FiltersLayout::BeforeContentCollapsible,
            'after' => FiltersLayout::AfterContent,
            'after_collapsible' => FiltersLayout::AfterContentCollapsible,
            'modal' => FiltersLayout::Modal,
            default => FiltersLayout::Dropdown,
        };
    }

    public static function filtersFormWidth(string $width): Width
    {
        return match ($width) {
            'sm' => Width::TwoExtraLarge,
            'xl' => Width::FourExtraLarge,
            default => Width::ThreeExtraLarge,
        };
    }

    protected function option(string $name, string|Closure $value): static
    {
        if (! $value instanceof Closure) {
            ThemeOptions::assertValid($name, $value);
        }

        $this->options[$name] = $value;

        return $this;
    }

    public function customizer(bool|Closure $authorize = true): static
    {
        $this->customizerAuthorization = $authorize;

        return $this;
    }

    /** @param list<string> $options */
    public function customizerOptions(array $options): static
    {
        if ($options === [] || array_diff($options, array_keys(ThemeOptions::CHOICES)) !== []) {
            throw new \InvalidArgumentException('Customizer options must be supported theme option names.');
        }

        $this->customizableOptions = array_values(array_unique($options));

        return $this;
    }

    /** @param Closure(): array<string, mixed> $load @param Closure(array<string, string>): void $save */
    public function preferences(Closure $load, Closure $save): static
    {
        $this->loadPreferences = $load;
        $this->savePreferences = $save;

        return $this;
    }

    public function canCustomize(): bool
    {
        try {
            return Filament::auth()->check() && (bool) ($this->customizerAuthorization instanceof Closure
                ? ($this->customizerAuthorization)()
                : $this->customizerAuthorization);
        } catch (\Throwable) {
            // The panel may not be registered yet (e.g. guest requests while
            // plugins register); treat as non-customizer.
            return false;
        }
    }

    /** @return list<string> */
    public function getCustomizableOptions(): array
    {
        return $this->customizableOptions;
    }

    /** @return array<string, string> */
    public function getDefaultPreferences(): array
    {
        $defaults = [];

        foreach (ThemeOptions::DEFAULTS as $name => $fallback) {
            $value = $this->options[$name] ?? $fallback;
            $defaults[$name] = ThemeOptions::assertValid($name, $value instanceof Closure ? $value() : $value);
        }

        return $defaults;
    }

    /** @return array<string, string> */
    public function getThemePreferences(): array
    {
        if ($this->resolvedPreferences !== null) {
            return $this->resolvedPreferences;
        }

        $defaults = $this->getDefaultPreferences();

        if (! $this->canCustomize()) {
            // Guests (auth pages) and non-customizers still see the panel's
            // saved look, mirrored in the snapshot row on every save.
            $snapshot = [];
            if ($this->loadPreferences === null) {
                try {
                    $snapshot = app(PreferenceStore::class)->readSnapshot();
                } catch (\Throwable) {
                    $snapshot = [];
                }
            }

            try {
                return array_replace($defaults, array_intersect_key(is_array($snapshot) ? ThemeOptions::sanitize($snapshot) : [], array_flip($this->customizableOptions)));
            } catch (\Throwable) {
                return $defaults;
            }
        }

        $stored = $this->loadPreferences !== null ? ($this->loadPreferences)() : app(PreferenceStore::class)->read();
        $stored = is_array($stored) ? ThemeOptions::sanitize($stored) : [];

        return $this->resolvedPreferences = array_replace($defaults, array_intersect_key($stored, array_flip($this->customizableOptions)));
    }

    /** @param array<string, mixed> $values */
    public function persistPreferences(array $values): void
    {
        abort_unless($this->canCustomize(), 403);

        $sanitized = [];
        foreach ($values as $name => $value) {
            if (is_int($value) || is_float($value)) {
                $value = (string) $value;
            }

            if (! is_string($name) || ! in_array($name, $this->customizableOptions, true)) {
                continue;
            }

            $choices = ThemeOptions::CHOICES[$name] ?? [];
            $isValid = is_string($value) && (
                in_array('__string__', $choices, true)
                    ? true
                    : in_array($value, $choices, true)
            );

            if (! $isValid) {
                throw ValidationException::withMessages(['data.'.$name => __('saasify::ui.customizer.invalid')]);
            }

            $sanitized[$name] = (string) $value;
        }

        if ($this->savePreferences !== null) {
            ($this->savePreferences)($sanitized);
            // Still mirror to the guest-readable snapshot so auth pages match.
            try {
                app(PreferenceStore::class)->writeSnapshot(null, $sanitized);
            } catch (\Throwable) {
                // snapshot is a best-effort mirror; never block saving
            }
        } else {
            app(PreferenceStore::class)->write($sanitized);
            try {
                app(PreferenceStore::class)->writeSnapshot(null, $sanitized);
            } catch (\Throwable) {
                // snapshot is a best-effort mirror; never block saving
            }
        }

        $this->resolvedPreferences = null;
    }

    public function authAside(bool $condition = true): static
    {
        $this->hasAuthAside = $condition;

        return $this;
    }

    public function shell(bool $condition = true): static
    {
        $this->hasShell = $condition;

        return $this;
    }

    public function gallery(Closure $authorize): static
    {
        $this->galleryAuthorization = $authorize;

        return $this;
    }

    public function canAccessGallery(): bool
    {
        return Filament::auth()->check() && $this->galleryAuthorization !== null && (bool) ($this->galleryAuthorization)();
    }

    /**
     * Authorize the centralized import/export settings page. Defaults to the
     * customizer authorization so existing panels need no configuration.
     */
    public function dataTransfer(bool|Closure $authorize = true): static
    {
        $this->dataTransferAuthorization = $authorize;

        return $this;
    }

    public function canTransferData(): bool
    {
        if (! Filament::auth()->check()) {
            return false;
        }

        if ($this->dataTransferAuthorization !== null) {
            return (bool) ($this->dataTransferAuthorization instanceof Closure
                ? ($this->dataTransferAuthorization)()
                : $this->dataTransferAuthorization);
        }

        return $this->canCustomize();
    }

    public function register(Panel $panel): void
    {
        $panel->pages([DataTransferSettings::class]);

        if ($this->galleryAuthorization !== null) {
            $panel->pages([ComponentGallery::class]);
        }

        if ($this->customizerAuthorization !== false) {
            $panel->pages([ThemeSettings::class])->userMenuItems([
                Action::make('saasify-theme')->label(fn (): string => __('saasify::ui.customizer.menu'))
                    ->icon('heroicon-o-paint-brush')
                    ->url(fn (): string => ThemeSettings::getUrl())
                    ->visible(fn (): bool => $this->canCustomize()),
            ]);
        }

        $defaults = $this->getDefaultPreferences();

        $authCustomized = false;
        try {
            $prefs = $this->getThemePreferences();
            $authCustomized =
                (($prefs['auth_layout'] ?? 'default') !== 'default') ||
                (($prefs['auth_login_layout'] ?? 'default') !== 'default') ||
                (($prefs['auth_register_layout'] ?? 'default') !== 'default') ||
                (($prefs['auth_reset_layout'] ?? 'default') !== 'default') ||
                (($prefs['auth_verify_layout'] ?? 'default') !== 'default') ||
                (($prefs['auth_profile_layout'] ?? 'default') !== 'default') ||
                (trim((string) ($prefs['auth_media'] ?? '')) !== '') ||
                (($prefs['auth_theme_toggle'] ?? 'hidden') !== 'hidden') ||
                (($prefs['auth_direction'] ?? 'left') !== 'left') ||
                (($prefs['auth_media_position'] ?? 'left') !== 'left') ||
                (trim((string) ($prefs['auth_media_size'] ?? '')) !== '') ||
                (trim((string) ($prefs['auth_media_blur'] ?? '')) !== '') ||
                (trim((string) ($prefs['auth_media_alt'] ?? '')) !== '');
        } catch (\Throwable) {
            $authCustomized = false;
        }

        if ($authCustomized && class_exists(AuthDesignerLogin::class)) {
            $this->hasAuthAside = false;
            $panel->login(AuthDesignerLogin::class);
            // Register / password-reset / email-verification follow the same
            // customizer look instead of Filament's plain centered layout.
            if ($panel->hasRegistration() && class_exists(AuthDesignerRegister::class)) {
                $panel->registration(AuthDesignerRegister::class);
            }
            if ($panel->hasPasswordReset() && class_exists(AuthDesignerRequestPasswordReset::class)) {
                $panel->passwordReset(AuthDesignerRequestPasswordReset::class, AuthDesignerResetPassword::class);
            }
            if ($panel->hasEmailVerification() && class_exists(AuthDesignerEmailVerification::class)) {
                $panel->emailVerification(AuthDesignerEmailVerification::class);
            }
            if ($panel->hasProfile() && class_exists(AuthDesignerEditProfile::class)) {
                $panel->profile(AuthDesignerEditProfile::class);
            }
        } else {
            // default: keep Saasify auth-aside hero with Filament's default login page
            $panel->login();
        }

        $searchPref = $defaults['search_position'];
        $searchPosition = match ($searchPref) {
            'topbar', 'both' => GlobalSearchPosition::Topbar,
            'hidden' => null,
            default => GlobalSearchPosition::Sidebar,
        };

        if ($searchPref === 'hidden') {
            $panel->globalSearch(false);
        } else {
            $panel->globalSearch(position: $searchPosition);
        }

        $panel->maxContentWidth(match ($defaults['content_width']) {
            'compact' => Width::FiveExtraLarge,
            'default' => Width::SixExtraLarge,
            'full' => Width::Full,
            default => Width::SevenExtraLarge,
        });

        // Filters layout is expressed via theme preferences/CSS; Panel has no filtersLayout API in this Filament version.

        $panel->defaultAvatarProvider(\Renish437\Saasify\AvatarProviders\SaasifyAvatarProvider::class);

        if ($this->hasShell) {
            $panel->sidebarWidth('17.5rem')->collapsedSidebarWidth('5rem')
                ->sidebarCollapsibleOnDesktop()
                ->sidebarLivewireComponent(Sidebar::class)
                ->topbarLivewireComponent(Topbar::class);

            if ($defaults['layout'] === 'topbar') {
                $panel->topNavigation();
            }
        }

        $this->hook($panel, PanelsRenderHook::STYLES_AFTER, 'saasify::hooks.styles');
        $this->hook($panel, PanelsRenderHook::BODY_START, 'saasify::hooks.root');
        $this->hook($panel, PanelsRenderHook::SIMPLE_LAYOUT_START, 'saasify::hooks.root');
        $this->hook($panel, PanelsRenderHook::TOPBAR_LOGO_AFTER, 'saasify::hooks.context');

        if ($this->hasAuthAside) {
            $this->hook($panel, PanelsRenderHook::SIMPLE_LAYOUT_START, 'saasify::hooks.auth-aside');
        }
    }

    protected function hook(Panel $panel, string $hook, string $view): void
    {
        $panelId = $panel->getId();

        $panel->renderHook($hook, fn (): View|string => Filament::getCurrentPanel()?->getId() === $panelId
            ? view($view, ['theme' => $this])
            : '');
    }

    /**
     * Re-apply the preferences after the panel has been configured so the
     * customizer also wins over panel-level settings such as the global search
     * position or the maximum content width.
     */
    public function boot(Panel $panel): void
    {
        try {
            $preferences = $this->getThemePreferences();
        } catch (\Throwable) {
            return;
        }

        $authCustomized =
            (($preferences['auth_layout'] ?? 'default') !== 'default') ||
            (($preferences['auth_login_layout'] ?? 'default') !== 'default') ||
            (($preferences['auth_register_layout'] ?? 'default') !== 'default') ||
            (($preferences['auth_reset_layout'] ?? 'default') !== 'default') ||
            (($preferences['auth_verify_layout'] ?? 'default') !== 'default') ||
            (($preferences['auth_profile_layout'] ?? 'default') !== 'default') ||
            (trim((string) ($preferences['auth_media'] ?? '')) !== '') ||
            (($preferences['auth_theme_toggle'] ?? 'hidden') !== 'hidden') ||
            (($preferences['auth_direction'] ?? 'left') !== 'left');

        // Always sync: the designer config carries the panel's saved colors
        // (snapshot for guests) and the chosen layouts to every auth page.
        $this->syncAuthDesigner($panel, $preferences);

        $layout = $preferences['layout'] ?? 'sidebar';
        $searchPosition = $preferences['search_position'] ?? 'sidebar';
        $effectiveSearchPosition = $layout === 'topbar' ? 'topbar' : $searchPosition;

        if ($effectiveSearchPosition === 'hidden') {
            $panel->globalSearch(false);
        } else {
            $panel->globalSearch(position: match ($effectiveSearchPosition) {
                'topbar', 'both' => GlobalSearchPosition::Topbar,
                default => GlobalSearchPosition::Sidebar,
            });
        }

        $panel->maxContentWidth(match ($preferences['content_width']) {
            'compact' => Width::FiveExtraLarge,
            'default' => Width::SixExtraLarge,
            'full' => Width::Full,
            default => Width::SevenExtraLarge,
        });

        if ($this->hasShell && ($layout === 'topbar') && (! $panel->hasTopNavigation())) {
            $panel->topNavigation();
        }
    }

    /** @param array<string, string> $preferences */
    protected function syncAuthDesigner(Panel $panel, array $preferences): void
    {
        if (! class_exists(AuthDesignerConfigRepository::class)) {
            return;
        }

        try {
            $repository = app(AuthDesignerConfigRepository::class);
            $panelId = $panel->getId();

            $baseLayout = $preferences['auth_layout'] ?? 'default';
            $media = trim((string) ($preferences['auth_media'] ?? ''));
            $mediaUrl = $media !== ''
                ? (\Illuminate\Support\Str::startsWith($media, ['http://', 'https://', '//', 'data:']) ? $media : asset(ltrim($media, '/')))
                : null;
            $direction = ($preferences['auth_direction'] ?? 'left') === 'right' ? 'right' : 'left';
            $toggle = $preferences['auth_theme_toggle'] ?? 'hidden';

            // auth-designer package options: media position (left/right/top/bottom/cover),
            // media size, blur (cover only) and alt text.
            $positionPref = trim((string) ($preferences['auth_media_position'] ?? ''));
            if ($positionPref === '') {
                $positionPref = ($direction === 'right') ? 'right' : 'left';
            }
            if (! in_array($positionPref, ['left', 'right', 'top', 'bottom', 'cover'], true)) {
                $positionPref = 'left';
            }
            $mediaSize = trim((string) ($preferences['auth_media_size'] ?? ''));
            $blurRaw = trim((string) ($preferences['auth_media_blur'] ?? ''));
            $blur = is_numeric($blurRaw) ? max(0, min(20, (int) $blurRaw)) : 0;
            $alt = trim((string) ($preferences['auth_media_alt'] ?? ''));

            $apply = function (AuthPageConfig $config, string $layout) use ($mediaUrl, $positionPref, $mediaSize, $blur, $alt, $toggle): void {
                $effective = $layout === 'default' ? 'panel' : $layout;

                if ($effective === 'simple') {
                    $config->media(null);
                } elseif ($effective === 'overlay') {
                    if ($mediaUrl) {
                        $config->media($mediaUrl, $alt)->mediaPosition(MediaPosition::Cover);
                        if ($positionPref === 'cover') {
                            $config->blur($blur);
                        }
                    } else {
                        $config->media(null);
                    }
                } else { // panel
                    if ($mediaUrl) {
                        $position = match ($positionPref) {
                            'right' => MediaPosition::Right,
                            'top' => MediaPosition::Top,
                            'bottom' => MediaPosition::Bottom,
                            'cover' => MediaPosition::Cover,
                            default => MediaPosition::Left,
                        };
                        $config->media($mediaUrl, $alt)->mediaPosition($position);
                        if ($positionPref !== 'cover') {
                            $config->mediaSize($mediaSize !== '' ? $mediaSize : null);
                        }
                    } else {
                        // keep Saasify's default hero feel with a split layout (no custom media asset)
                        $config->media(null);
                    }
                }

                if ($toggle !== 'hidden') {
                    $position = match ($toggle) {
                        'top_left' => ['1rem', 'auto', 'auto', '1rem'],
                        'bottom_left' => ['auto', 'auto', '1rem', '1rem'],
                        'bottom_right' => ['auto', '1rem', '1rem', 'auto'],
                        default => ['1rem', '1rem', 'auto', 'auto'], // top_right
                    };
                    $config->themeToggle(...$position);
                }
            };

            $defaults = new AuthPageConfig;
            $apply($defaults, $baseLayout);
            $repository->setDefaults($defaults, $panelId);

            foreach ([
                'login' => 'auth_login_layout',
                'registration' => 'auth_register_layout',
                'password-reset' => 'auth_reset_layout',
                'email-verification' => 'auth_verify_layout',
                'profile' => 'auth_profile_layout',
            ] as $page => $key) {
                $layout = $preferences[$key] ?? 'default';
                $pageConfig = new AuthPageConfig;
                // Pages without their own layout inherit the base layout,
                // media position/size/blur and toggle so users see a
                // consistent auth design.
                $apply($pageConfig, $layout !== 'default' ? $layout : $baseLayout);
                $repository->setPageConfig($page, $pageConfig, $panelId);
            }

            // global theme switcher fallback for pages without explicit toggle
            if ($toggle !== 'hidden') {
                $position = match ($toggle) {
                    'top_left' => ['1rem', 'auto', 'auto', '1rem'],
                    'bottom_left' => ['auto', 'auto', '1rem', '1rem'],
                    'bottom_right' => ['auto', '1rem', '1rem', 'auto'],
                    default => ['1rem', '1rem', 'auto', 'auto'],
                };
                $repository->setThemeSwitcher(true, [
                    'top' => $position[0], 'right' => $position[1], 'bottom' => $position[2], 'left' => $position[3],
                ], $panelId);
            } else {
                $repository->setThemeSwitcher(false, ['top' => '1.5rem', 'right' => '1.5rem', 'bottom' => 'auto', 'left' => 'auto'], $panelId);
            }
        } catch (\Throwable) {
            // keep auth working if designer config fails
        }
    }
}
