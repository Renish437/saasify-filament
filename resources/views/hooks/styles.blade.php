@php
    $themeHref = \Filament\Support\Facades\FilamentAsset::getStyleHref('theme', 'renish437/saasify-filament');
    $customHref = \Filament\Support\Facades\FilamentAsset::getStyleHref('customization', 'renish437/saasify-filament');
    $adminThemeHref = \Filament\Support\Facades\FilamentAsset::getStyleHref('admin-theme', 'renish437/saasify-filament');
    $themeFile = public_path('css/renish437/saasify-filament/theme.css');
    $customFile = public_path('css/renish437/saasify-filament/customization.css');
    $adminThemeFile = public_path('css/renish437/saasify-filament/admin-theme.css');
    $themeBust = is_file($themeFile) ? filemtime($themeFile) : null;
    $customBust = is_file($customFile) ? filemtime($customFile) : null;
    $adminThemeBust = is_file($adminThemeFile) ? filemtime($adminThemeFile) : null;
    $themeHref .= $themeBust ? ((str_contains($themeHref, '?') ? '&' : '?') . 'cb=' . $themeBust) : '';
    $customHref .= $customBust ? ((str_contains($customHref, '?') ? '&' : '?') . 'cb=' . $customBust) : '';
    $adminThemeHref .= $adminThemeBust ? ((str_contains($adminThemeHref, '?') ? '&' : '?') . 'cb=' . $adminThemeBust) : '';
@endphp
<link rel="stylesheet" href="{{ $themeHref }}" data-navigate-track />
<link rel="stylesheet" href="{{ $customHref }}" data-navigate-track />
<link rel="stylesheet" href="{{ $adminThemeHref }}" data-navigate-track />
@php
    try {
        $authDesignerHref = \Filament\Support\Facades\FilamentAsset::getStyleHref('auth-designer', 'caresome/filament-auth-designer');
        $authDesignerFile = public_path('css/caresome/filament-auth-designer/auth-designer.css');
        $authDesignerBust = is_file($authDesignerFile) ? filemtime($authDesignerFile) : null;
        $authDesignerHref .= $authDesignerBust ? ((str_contains($authDesignerHref, '?') ? '&' : '?') . 'cb=' . $authDesignerBust) : '';
    } catch (\Throwable) {
        $authDesignerHref = null;
    }
    $saasifyAuthPage = str_contains(request()->path(), 'login')
        || str_contains(request()->path(), 'register')
        || str_contains(request()->path(), 'password-reset')
        || str_contains(request()->path(), 'email-verification');
@endphp
@if ($authDesignerHref && $saasifyAuthPage)
    <link rel="stylesheet" href="{{ $authDesignerHref }}" data-navigate-track />
@endif
