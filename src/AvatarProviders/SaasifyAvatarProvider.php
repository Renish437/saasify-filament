<?php

namespace Renish437\Saasify\AvatarProviders;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Renish437\Saasify\SaasifyPlugin;
use Renish437\Saasify\Support\ThemeOptions;

class SaasifyAvatarProvider implements AvatarProvider
{
    public static function accentHex(?string $accent): string
    {
        return match ($accent) {
            'blue' => '#3b82f6',
            'indigo' => '#6366f1',
            'violet' => '#8b5cf6',
            'teal' => '#14b8a6',
            'emerald' => '#10b981',
            'amber' => '#f59e0b',
            'rose' => '#f43f5e',
            default => '#6366f1',
        };
    }

    public function get(Model | Authenticatable $record): string
    {
        $name = str(Filament::getNameForDefaultAvatar($record))
            ->trim()
            ->explode(' ')
            ->map(function (string $segment): string {
                $letters = preg_replace('/^[^\p{L}\p{N}]+/u', '', $segment);

                return filled($letters) ? mb_substr($letters, 0, 1) : '';
            })
            ->join(' ');

        $accent = 'panel';
        $gradient = ThemeOptions::DEFAULTS['accent_gradient'] === 'on';

        $panel = Filament::getCurrentPanel();
        $plugin = $panel?->hasPlugin('saasify') ? $panel->getPlugin('saasify') : null;

        if ($plugin instanceof SaasifyPlugin) {
            $preferences = $plugin->getThemePreferences();
            $accent = $preferences['accent'] ?? 'panel';
            $gradient = ($preferences['accent_gradient'] ?? ThemeOptions::DEFAULTS['accent_gradient']) === 'on';
        }

        $background = self::accentHex($accent === 'panel' ? null : $accent);
        $gradientStart = null;
        $gradientEnd = null;

        // 'panel' falls back to Filament primary if possible
        if ($accent === 'panel') {
            try {
                $primary = FilamentColor::getColor('primary');
                $background = Color::convertToHex($primary[950] ?? Color::Indigo[950]);
                $gradientStart = Color::convertToHex($primary[500] ?? $primary[600] ?? Color::Indigo[500]);
                $gradientEnd = Color::convertToHex($primary[600] ?? Color::Indigo[600]);
            } catch (\Throwable $e) {
                $background = '#6366f1';
            }
        }

        if ($gradient) {
            $gradientStart ??= $background;
            $gradientEnd ??= self::mix($background, '#111111', 0.28);

            return self::gradientAvatar($name, $gradientStart, $gradientEnd);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&format=svg&color=FFFFFF&background=' . urlencode(ltrim($background, '#'));
    }

    /**
     * Blend two hex colours together. `$ratio` is the amount of the second colour mixed in.
     */
    public static function mix(string $from, string $to, float $ratio): string
    {
        $parse = static function (string $hex): array {
            $hex = ltrim($hex, '#');

            if (strlen($hex) === 3) {
                $hex = preg_replace('/(.)/', '$1$1', $hex);
            }

            return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
        };

        [$r1, $g1, $b1] = $parse($from);
        [$r2, $g2, $b2] = $parse($to);

        return sprintf(
            '#%02x%02x%02x',
            (int) round($r1 + ($r2 - $r1) * $ratio),
            (int) round($g1 + ($g2 - $g1) * $ratio),
            (int) round($b1 + ($b2 - $b1) * $ratio),
        );
    }

    /**
     * Initials avatar rendered as an inline SVG, so gradient mode gets a real gradient
     * (ui-avatars.com only supports flat background colours).
     */
    public static function gradientAvatar(string $name, string $start, string $end): string
    {
        $initials = htmlspecialchars($name, ENT_QUOTES | ENT_XML1, 'UTF-8');

        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96">
            <defs>
                <linearGradient id="saasify-avatar-gradient" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="{$start}"/>
                    <stop offset="1" stop-color="{$end}"/>
                </linearGradient>
            </defs>
            <rect width="96" height="96" fill="url(#saasify-avatar-gradient)"/>
            <text x="48" y="48" fill="#ffffff" font-family="Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif" font-size="38" font-weight="600" letter-spacing="1" text-anchor="middle" dominant-baseline="central">{$initials}</text>
        </svg>
        SVG;

        return 'data:image/svg+xml;charset=utf-8,' . rawurlencode($svg);
    }
}
