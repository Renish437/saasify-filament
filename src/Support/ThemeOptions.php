<?php

namespace Renish437\Saasify\Support;

use InvalidArgumentException;

final class ThemeOptions
{
    public const DEFAULTS = [
        'density' => 'comfortable',
        'palette' => 'none',
        'accent' => 'panel',
        'accent_gradient' => 'on',
        'radius' => 'rounded',
        'surface' => 'elevated',
        'sidebar' => 'soft',
        'active_style' => 'filled',
        'workspace' => 'flush',
        'contrast' => 'standard',
        'brightness' => 'bright',
        'layout' => 'double',
        'search_position' => 'sidebar',
        'search_width' => 'md',
        'search_topbar_position' => 'inline',
        'content_width' => 'full',
        'filters_layout' => 'above',
        'filters_columns' => '3',
        'filters_width' => 'lg',
        'filters_reset' => 'header',
        'input_style' => 'outline',
        'input_size' => 'md',
        'input_width' => 'full',
        'input_radius' => 'md',
        'input_border' => 'subtle',
        'input_focus' => 'strong',
        'input_shadow' => 'none',
        'input_align' => 'start',
        'input_text' => 'md',
        'input_sharpness' => 'flat',
        'search_align' => 'start',
        'field_spacing' => 'comfortable',
        'label_position' => 'above',
        'label_size' => 'md',
        'helper_text' => 'show',
        'required_style' => 'show',
        'choice_size' => 'md',
        'choice_color' => 'accent',
        'toggle_size' => 'md',
        'label_style' => 'medium',
        'button_style' => 'solid',
        'button_size' => 'md',
        'button_gradient' => 'on',
        'button_elevation' => 'raised',
        'header_style' => 'comfortable',
        'header_height' => 'md',
        'sidebar_width' => 'sm',
        'table_stripes' => 'off',
        'table_width' => 'contained',
        'sidebar_toggle' => 'brand',
        'child_icons' => 'always',
        'child_connector' => 'dot',
        'topbar_style' => 'default',
        'topbar_sticky' => 'on',
        'topbar_title' => 'on',
        'group_icons' => 'show',
        'breadcrumbs' => 'show',
        'section_style' => 'default',
        'wizard_style' => 'borderless',
        'stat_style' => 'default',
        'modal_backdrop' => 'blur',
        'toast_position' => 'top_end',
        'toast_width' => 'md',
        'toast_style' => 'minimal',
        'toast_icon' => 'soft',
        'toast_close' => 'show',
        'toast_preset' => 'custom',
        'toast_radius' => 'md',
        'toast_shadow' => 'soft',
        'toast_border' => 'subtle',
        'toast_icon_size' => 'md',
        'toast_title' => 'show',
        'toast_body' => 'show',
        'toast_motion' => 'slide',
        'toast_speed' => 'normal',
        'toast_duration' => '5s',
        'toast_progress' => 'show',
        'toast_progress_type' => 'line',
        'auth_layout' => 'simple',
        'auth_login_layout' => 'default',
        'auth_register_layout' => 'default',
        'auth_reset_layout' => 'default',
        'auth_verify_layout' => 'default',
        'auth_profile_layout' => 'default',
        'auth_media' => '',
        'auth_direction' => 'left',
        'auth_theme_toggle' => 'hidden',
        'auth_media_position' => 'left',
        'auth_media_size' => '',
        'auth_media_blur' => '',
        'auth_media_alt' => '',
    ];

    public const CHOICES = [
        'density' => ['comfortable', 'compact', 'spacious'],
        'palette' => ['none', 'slate', 'zinc', 'stone', 'neutral'],
        'accent' => ['panel', 'blue', 'indigo', 'violet', 'teal', 'emerald', 'amber', 'rose'],
        'accent_gradient' => ['off', 'on'],
        'radius' => ['sharp', 'compact', 'rounded', 'soft', 'pill'],
        'surface' => ['elevated', 'outlined', 'flat', 'glass'],
        'sidebar' => ['soft', 'solid', 'floating', 'minimal'],
        'active_style' => ['filled', 'soft', 'outline', 'bar'],
        'workspace' => ['inset', 'flush', 'framed'],
        'contrast' => ['standard', 'strong'],
        'brightness' => ['dim', 'default', 'bright'],
        'layout' => ['sidebar', 'topbar', 'double'],
        'search_position' => ['sidebar', 'topbar', 'both', 'hidden'],
        'search_width' => ['sm', 'md', 'lg', 'xl', 'full'],
        'search_topbar_position' => ['inline', 'start', 'end'],
        'content_width' => ['compact', 'default', 'wide', 'full'],
        'filters_layout' => [
            'above', 'above_collapsible', 'dropdown', 'modal', 'below',
            'before', 'before_collapsible', 'after', 'after_collapsible',
        ],
        'filters_columns' => ['1', '2', '3', '4'],
        'filters_width' => ['sm', 'lg', 'xl'],
        'filters_reset' => ['header', 'footer'],
        'input_style' => ['outline', 'filled', 'underline'],
        'input_size' => ['sm', 'md', 'lg'],
        'input_width' => ['sm', 'md', 'lg', 'xl', 'full'],
        'input_radius' => ['sharp', 'md', 'lg', 'pill'],
        'input_border' => ['subtle', 'strong', 'none'],
        'input_focus' => ['ring', 'strong'],
        'input_shadow' => ['none', 'soft'],
        'input_align' => ['start', 'center', 'right'],
        'input_text' => ['sm', 'md', 'lg'],
        'input_sharpness' => ['flat', 'soft'],
        'search_align' => ['start', 'center'],
        'field_spacing' => ['compact', 'comfortable', 'spacious'],
        'label_position' => ['above', 'inline', 'hidden'],
        'label_size' => ['sm', 'md', 'lg'],
        'helper_text' => ['show', 'hide'],
        'required_style' => ['show', 'hidden', 'accent'],
        'choice_size' => ['sm', 'md', 'lg'],
        'choice_color' => ['accent', 'gray'],
        'toggle_size' => ['sm', 'md', 'lg'],
        'label_style' => ['normal', 'medium', 'strong'],
        'button_style' => ['solid', 'soft', 'outline'],
        'button_size' => ['sm', 'md', 'lg'],
        'button_gradient' => ['off', 'on'],
        'button_elevation' => ['flat', 'raised', 'lifted'],
        'header_style' => ['comfortable', 'compact', 'hero'],
        'header_height' => ['sm', 'md', 'lg', 'xl'],
        'sidebar_width' => ['sm', 'md', 'lg', 'xl'],
        'table_stripes' => ['off', 'on'],
        'table_width' => ['contained', 'wide', 'full'],
        'sidebar_toggle' => ['topbar', 'brand', 'below_brand', 'footer'],
        'child_icons' => ['always', 'active', 'never'],
        'child_connector' => ['dot', 'line', 'elbow', 'none'],
        'topbar_style' => ['default', 'glass', 'solid', 'flat'],
        'topbar_sticky' => ['on', 'off'],
        'topbar_title' => ['on', 'off'],
        'group_icons' => ['show', 'hide'],
        'breadcrumbs' => ['show', 'hide', 'simple'],
        'section_style' => ['default', 'soft', 'borderless'],
        'wizard_style' => ['default', 'soft', 'borderless'],
        'stat_style' => ['default', 'outline', 'soft'],
        'modal_backdrop' => ['blur', 'dim', 'clear'],
        'toast_position' => ['top_end', 'top_center', 'top_start', 'bottom_end', 'bottom_center', 'bottom_start'],
        'toast_width' => ['sm', 'md', 'lg'],
        'toast_style' => ['minimal', 'filled', 'accent', 'outline', 'glass'],
        'toast_icon' => ['soft', 'accent', 'plain'],
        'toast_icon_size' => ['sm', 'md', 'lg'],
        'toast_close' => ['show', 'hide'],
        'toast_preset' => ['custom', 'default', 'minimal', 'modern', 'elegant', 'compact'],
        'toast_radius' => ['sm', 'md', 'lg', 'pill'],
        'toast_shadow' => ['none', 'soft', 'strong'],
        'toast_border' => ['none', 'subtle', 'strong'],
        'toast_title' => ['show', 'hide'],
        'toast_body' => ['show', 'hide'],
        'toast_motion' => ['slide', 'fade', 'scale', 'none'],
        'toast_speed' => ['fast', 'normal', 'slow'],
        'toast_duration' => ['3s', '5s', '8s', '12s', 'persistent'],
        'toast_progress' => ['show', 'hide'],
        'toast_progress_type' => ['line', 'bar', 'pill'],
        'auth_layout' => ['default', 'panel', 'overlay', 'simple'],
        'auth_login_layout' => ['default', 'panel', 'overlay', 'simple'],
        'auth_register_layout' => ['default', 'panel', 'overlay', 'simple'],
        'auth_reset_layout' => ['default', 'panel', 'overlay', 'simple'],
        'auth_verify_layout' => ['default', 'panel', 'overlay', 'simple'],
        'auth_profile_layout' => ['default', 'panel', 'overlay', 'simple'],
        'auth_media' => ['__string__'],
        'auth_direction' => ['left', 'right'],
        'auth_theme_toggle' => ['hidden', 'top_left', 'top_right', 'bottom_left', 'bottom_right'],
        'auth_media_position' => ['left', 'right', 'top', 'bottom', 'cover'],
        'auth_media_size' => ['__string__'],
        'auth_media_blur' => ['__string__'],
        'auth_media_alt' => ['__string__'],
    ];

    /** Options exposed in the end-user appearance customizer by default. */
    public const CUSTOMIZABLE = [
        'density', 'palette', 'accent', 'accent_gradient', 'radius', 'surface', 'sidebar', 'active_style', 'workspace', 'contrast', 'brightness',
        'layout', 'search_position', 'search_width', 'search_topbar_position', 'content_width', 'filters_layout', 'filters_columns', 'filters_width',
        'filters_reset', 'input_style', 'input_size', 'input_width', 'input_radius', 'input_border', 'input_focus', 'input_shadow', 'input_align', 'input_text', 'input_sharpness', 'search_align', 'field_spacing', 'label_position', 'label_size', 'helper_text', 'required_style', 'choice_size', 'choice_color', 'toggle_size', 'label_style', 'button_style', 'button_size', 'button_gradient', 'button_elevation', 'header_style', 'header_height', 'sidebar_width', 'table_stripes', 'table_width', 'sidebar_toggle',
        'child_icons', 'child_connector',
        'topbar_style', 'topbar_sticky', 'topbar_title', 'group_icons',
        'breadcrumbs', 'section_style', 'wizard_style', 'stat_style', 'modal_backdrop',
        'toast_position', 'toast_width', 'toast_style', 'toast_icon', 'toast_close',
        'toast_preset', 'toast_radius', 'toast_shadow', 'toast_border', 'toast_icon_size',
        'toast_title', 'toast_body', 'toast_motion', 'toast_speed',
        'toast_duration', 'toast_progress', 'toast_progress_type',
        'auth_layout', 'auth_login_layout', 'auth_register_layout', 'auth_reset_layout', 'auth_verify_layout', 'auth_profile_layout',
        'auth_media', 'auth_direction', 'auth_theme_toggle',
        'auth_media_position', 'auth_media_size', 'auth_media_blur', 'auth_media_alt',
    ];

    /** Earlier builds' values mapped onto the current choices, so saved looks survive upgrades. */
    protected const LEGACY = [
        'toast_style' => ['default' => 'minimal', 'soft' => 'minimal', 'solid' => 'filled'],
    ];

    public static function assertValid(string $name, mixed $value): string
    {
        $choices = self::CHOICES[$name] ?? [];

        if (in_array('__string__', $choices, true)) {
            if (! is_string($value)) {
                throw new InvalidArgumentException('Invalid Saasify theme '.$name.' option.');
            }

            return $value;
        }

        if (! is_string($value) || ! in_array($value, $choices, true)) {
            throw new InvalidArgumentException('Invalid Saasify theme '.$name.' option.');
        }

        return $value;
    }

    /** @param array<string, mixed> $values @return array<string, string> */
    public static function sanitize(array $values): array
    {
        $sanitized = [];

        foreach ($values as $name => $value) {
            if (! is_string($name) || ! is_string($value)) {
                continue;
            }

            $value = self::LEGACY[$name][$value] ?? $value;
            $choices = self::CHOICES[$name] ?? [];

            if (in_array('__string__', $choices, true)) {
                $sanitized[$name] = $value;
                continue;
            }

            if (in_array($value, $choices, true)) {
                $sanitized[$name] = $value;
            }
        }

        return $sanitized;
    }
}
