<?php

return array (
  'workspace' => 'Workspace',
  'navigation' => 'Navigation',
  'toggle_navigation' => 'Toggle navigation',
  'account_preferences' => 'Account & appearance',
  'signed_in' => 'Signed in as',
  'appearance' => 'Appearance',
  'collapse_navigation' => 'Collapse navigation',
  'collapse' => 'Collapse',
  'workspace_notices' => 'Workspace notices',
  'customizer' => 
  array (
    'title' => 'Appearance & layout',
    'menu' => 'Customize workspace',
    'description' => 'Change the shell, navigation, tables, and controls — the preview updates as you go.',
    'controls' => 'Workspace preferences',
    'personal' => 'Saved per user for this panel. Changes apply instantly after save.',
    'preview' => 'Live preview',
    'preview_modes' => 
    array (
      'shell' => 'Shell & layout',
      'nav' => 'Sidebar',
      'search' => 'Search & topbar',
      'color' => 'Color & shape',
      'tables' => 'Tables',
      'forms' => 'Forms & buttons',
      'surfaces' => 'Sections & modals',
      'notices' => 'Notifications',
    ),
    'show_preview' => 'Show preview',
    'hide_preview' => 'Hide preview',
    'example' => 'Updates as you customize',
    'tabs' => 
    array (
      'layout' => 'Layout',
      'navigation' => 'Navigation',
      'search' => 'Search & header',
      'color' => 'Color & accent',
      'shape' => 'Shape & surfaces',
      'tables' => 'Tables & filters',
      'forms' => 'Forms & inputs',
      'density' => 'Density',
      'notices' => 'Notifications',
      'auth' => 'Auth design',
    ),
    'hints' => 
    array (
      'layout' => 'Shell, workspace canvas, header and sidebar height, content width, and page header.',
      'navigation' => 'Sidebar style, active item highlight, group icons, and sub-item connectors.',
      'search' => 'Global search placement, topbar style, and breadcrumbs.',
      'color' => 'Neutral palette, accent color, and gradients.',
      'shape' => 'Corner radius, surface style, contrast, brightness, sections, modals, and stats.',
      'tables' => 'Table filters, row stripes, and table container width.',
              'forms' => 'Input style, radius, borders, labels, checkboxes, toggles, and buttons.',
      'density' => 'Overall density of controls across the workspace.',
      'notices' => 'Where toast notifications appear, how wide they are, and how their surface, icon, and close button look.',
      'auth' => 'Authentication page layout, media, and theme toggle.',
      'fields' => 
      array (
        'filters_layout' => 'Overrides the layout a resource or table defines for its filters.',
        'filters_columns' => 'Overrides the filter form column count on tables.',
        'filters_width' => 'Applies to dropdown and modal filter forms.',
        'filters_reset' => 'Where the reset-filters action appears when available.',
        'search_position' => 'Place global search in the topbar, the sidebar, both, or hide it entirely.',
        'search_width' => 'Controls the width of the global search field so it stays consistent across layouts.',
        'search_topbar_position' => 'Where the global search field sits inside the topbar when shown there (inline with content, at the start, or near the end by tools).',
        'input_size' => 'Controls the height and padding of form inputs and selects.',
        'input_radius' => 'Corner rounding of inputs and selects, independent of the global radius.',
        'input_border' => 'Strength of the outline around inputs and selects.',
        'input_focus' => 'How strongly an input is highlighted while it is focused or being typed in.',
        'input_shadow' => 'Soft drop shadow beneath inputs and selects.',
        'input_align' => 'Horizontal alignment of typed text and placeholders inside inputs and textareas.',
        'input_text' => 'Font size and letter spacing of text inside inputs and textareas.',
        'input_sharpness' => 'How crisp inputs look: flat removes every soft shadow, soft keeps a faint one.',
        'search_align' => 'Alignment of the global search placeholder and typed text in the sidebar and topbar.',
        'label_position' => 'Where field labels appear. Inline and hidden labels apply on larger screens; hidden labels rely on placeholders, so hide helper text with care.',
        'label_size' => 'Size of field labels across forms.',
        'helper_text' => 'Show or hide the small guidance text below fields. Turning this off also hides app-level hints on the customizer itself.',
        'required_style' => 'How the required-field asterisk is shown: standard, hidden, or colored with the accent.',
        'choice_size' => 'Size of checkboxes and radio buttons.',
        'choice_color' => 'Color of checked checkboxes and radios: the accent color or neutral gray.',
        'toggle_size' => 'Size of on/off toggle switches.',
        'button_size' => 'Size of buttons across the panel (compact, default, or large).',
        'button_elevation' => 'How transparent and outline buttons sit: flat on the page, slightly raised with a crisp edge shadow, or more lifted. Raised is the default.',
        'header_height' => 'Height of the top header bar and the matching sidebar brand row.',
        'sidebar_width' => 'Width of the expanded sidebar. The collapsed rail keeps its compact width.',
        'input_width' => 'Sets a consistent maximum width for form fields to avoid random, overly-wide inputs.',
        'field_spacing' => 'Vertical spacing between form fields and sections.',
        'label_style' => 'Visual emphasis of field labels across forms.',
        'content_width' => 'Overrides the panel’s maximum content width.',
        'sidebar_toggle' => 'Choose where the sidebar collapse/expand control appears: the top bar, beside the logo, on its own row below the logo, or pinned to the bottom of the sidebar.',
        'active_style' => 'How the current page is highlighted in the sidebar navigation.',
        'child_connector' => 'Tree connector drawn for sub-items and nested navigation, including how they join to their parent.',
        'child_icons' => 'Icons shown for items inside a navigation group and for nested sub-items.',
        'table_width' => 'Controls how wide table containers are within the content area.',
        'button_gradient' => 'Apply a gradient effect to primary/action buttons.',
        'accent_gradient' => 'Apply a gradient effect to accent-colored elements (brand icon, active states, buttons).',
        'topbar_style' => 'Surface treatment of the top bar: translucent with blur, opaque, or fully transparent over the page.',
        'topbar_sticky' => 'Keep the top bar pinned to the top of the viewport while the page scrolls.',
        'topbar_title' => 'Show the current page context and workspace name inside the top bar.',
        'group_icons' => 'Show or hide the icon rendered next to navigation group headings such as Catalog or Team.',
        'breadcrumbs' => 'Show, hide, or simplify breadcrumb navigation in page headers.',
        'section_style' => 'Visual treatment for sections in forms, infolists, and settings.',
        'wizard_style' => 'Visual treatment for wizard cards and steps.',
        'stat_style' => 'Appearance of dashboard stats overview cards.',
        'modal_backdrop' => 'Backdrop treatment behind modals, slide-overs, and dialogs.',
        'toast_position' => 'Corner or edge of the viewport where toast notifications stack.',
        'toast_width' => 'Maximum width of each toast on desktop.',
        'toast_style' => 'Surface treatment of toast cards: neutral with a colored icon, filled with the status color, a left accent border, a status outline, or frosted glass.',
        'toast_icon' => 'How the status icon is presented inside a toast.',
        'toast_close' => 'Show or hide the dismiss button on toast notifications.',
        'toast_preset' => 'Start from a ready-made notification look, then fine-tune any option below.',
        'toast_radius' => 'Corner rounding of toast cards.',
        'toast_shadow' => 'How far toast cards float above the page.',
        'toast_border' => 'Weight of the outline around each toast.',
        'toast_icon_size' => 'Size of the status icon inside a toast.',
        'toast_title' => 'Show or hide the toast heading.',
        'toast_body' => 'Show or hide the description line under the heading.',
        'toast_motion' => 'How toasts animate in when they appear.',
        'toast_speed' => 'Enter animation length; reduced-motion users get a static toast.',
        'toast_duration' => 'How long a toast stays on screen before dismissing. Persistent toasts stay until closed.',
        'toast_progress' => 'Show a countdown bar that tracks the remaining time.',
        'toast_progress_type' => 'Visual style of the countdown bar.',
      ),
    ),
    'save' => 'Save preferences',
    'reset' => 'Reset to defaults',
    'saved' => 'Workspace appearance saved',
    'reset_done' => 'Default appearance restored',
    'test_toast' => 'Test a toast',
    'test_success' => 'Success',
    'test_info' => 'Info',
    'test_warning' => 'Warning',
    'test_error' => 'Error',
    'invalid' => 'Choose a supported appearance option.',
    'labels' => 
    array (
      'density' => 'Density',
      'palette' => 'Neutral palette',
      'accent' => 'Accent color',
      'radius' => 'Corner radius',
      'surface' => 'Surface style',
      'sidebar' => 'Navigation style',
      'active_style' => 'Active item style',
      'workspace' => 'Workspace canvas',
      'contrast' => 'Contrast',
      'brightness' => 'Brightness',
      'layout' => 'App layout',
      'search_position' => 'Global search position',
      'search_width' => 'Search field width',
      'search_topbar_position' => 'Topbar search placement',
      'content_width' => 'Content width',
      'filters_layout' => 'Filters position',
      'filters_columns' => 'Filter columns',
      'filters_width' => 'Filter panel width',
      'filters_reset' => 'Reset action',
      'input_style' => 'Input style',
      'input_size' => 'Input size',
      'input_width' => 'Field width',
      'input_radius' => 'Input corners',
      'input_border' => 'Input border',
      'input_focus' => 'Focus highlight',
      'input_shadow' => 'Input shadow',
      'input_align' => 'Text alignment',
      'input_text' => 'Input text size',
      'input_sharpness' => 'Input sharpness',
      'search_align' => 'Search text alignment',
      'label_position' => 'Label position',
      'label_size' => 'Label size',
      'helper_text' => 'Helper text',
      'required_style' => 'Required mark',
      'choice_size' => 'Checkbox & radio size',
      'choice_color' => 'Checkbox & radio color',
      'toggle_size' => 'Toggle size',
      'button_size' => 'Button size',
      'button_elevation' => 'Transparent button elevation',
      'field_spacing' => 'Field spacing',
      'label_style' => 'Label style',
      'button_style' => 'Buttons',
      'button_gradient' => 'Gradient buttons',
      'accent_gradient' => 'Accent gradient',
      'header_style' => 'Page header',
      'header_height' => 'Header height',
      'sidebar_width' => 'Sidebar width',
      'table_stripes' => 'Table rows',
      'table_width' => 'Table container width',
      'sidebar_toggle' => 'Collapse button position',
      'child_icons' => 'Sub-item icons',
      'child_connector' => 'Sub-item connector',
      'topbar_style' => 'Topbar style',
      'topbar_sticky' => 'Sticky topbar',
      'topbar_title' => 'Topbar page title',
      'group_icons' => 'Group icons',
      'breadcrumbs' => 'Breadcrumbs',
      'section_style' => 'Section style',
      'wizard_style' => 'Wizard card',
      'stat_style' => 'Stats cards',
      'modal_backdrop' => 'Modal backdrop',
      'toast_position' => 'Toast position',
      'toast_width' => 'Toast width',
      'toast_style' => 'Toast style',
      'toast_icon' => 'Toast icon',
      'toast_close' => 'Toast close button',
      'toast_preset' => 'Notification preset',
      'toast_radius' => 'Corner radius',
      'toast_shadow' => 'Shadow intensity',
      'toast_border' => 'Border',
      'toast_icon_size' => 'Icon size',
      'toast_title' => 'Title',
      'toast_body' => 'Description',
      'toast_motion' => 'Animation',
      'toast_speed' => 'Animation speed',
      'toast_duration' => 'Display duration',
      'toast_progress' => 'Progress bar',
      'toast_progress_type' => 'Progress bar style',
      'auth_layout' => 'Auth page layout',
      'auth_login_layout' => 'Login page layout',
      'auth_register_layout' => 'Registration page layout',
      'auth_reset_layout' => 'Password reset layout',
      'auth_verify_layout' => 'Email verification layout',
      'auth_profile_layout' => 'Profile page layout',
      'auth_media' => 'Auth media image',
      'auth_direction' => 'Auth media side',
      'auth_theme_toggle' => 'Theme toggle position',
      'auth_media_position' => 'Auth media position',
      'auth_media_size' => 'Auth media size',
      'auth_media_blur' => 'Auth media blur (cover only)',
      'auth_media_alt' => 'Auth media alt text',
    ),
    'choices' => 
    array (
      'density' => 
      array (
        'comfortable' => 'Comfortable',
        'compact' => 'Compact',
        'spacious' => 'Spacious',
      ),
      'palette' => 
      array (
        'none' => 'None',
        'slate' => 'Slate',
        'zinc' => 'Zinc',
        'stone' => 'Stone',
        'neutral' => 'Neutral',
      ),
      'accent' => 
      array (
        'panel' => 'App default',
        'blue' => 'Blue',
        'indigo' => 'Indigo',
        'violet' => 'Violet',
        'teal' => 'Teal',
        'emerald' => 'Emerald',
        'amber' => 'Amber',
        'rose' => 'Rose',
      ),
      'radius' => 
      array (
        'sharp' => 'Sharp',
        'compact' => 'Compact',
        'rounded' => 'Rounded',
        'soft' => 'Soft',
        'pill' => 'Pill',
      ),
      'surface' => 
      array (
        'elevated' => 'Elevated',
        'outlined' => 'Outlined',
        'flat' => 'Flat',
        'glass' => 'Glass',
      ),
      'sidebar' => 
      array (
        'soft' => 'Soft canvas',
        'solid' => 'Solid',
        'floating' => 'Floating',
        'minimal' => 'Minimal',
      ),
      'workspace' => 
      array (
        'inset' => 'Inset',
        'flush' => 'Open',
        'framed' => 'Framed',
      ),
      'contrast' => 
      array (
        'standard' => 'Standard',
        'strong' => 'Strong',
      ),
      'brightness' => 
      array (
        'dim' => 'Dim',
        'default' => 'Default',
        'bright' => 'Bright',
      ),
      'layout' => 
      array (
        'sidebar' => 'Sidebar',
        'topbar' => 'Top navigation',
        'double' => 'Sidebar + topbar',
      ),
      'search_position' => 
      array (
        'sidebar' => 'Sidebar',
        'topbar' => 'Topbar',
        'both' => 'Sidebar + topbar',
        'hidden' => 'Hidden',
      ),
      'search_width' => 
      array (
        'sm' => 'Compact',
        'md' => 'Default',
        'lg' => 'Wide',
        'xl' => 'Extra wide',
        'full' => 'Full width',
      ),
      'search_topbar_position' => 
      array (
        'inline' => 'Inline',
        'start' => 'Start',
        'end' => 'End',
      ),
      'content_width' => 
      array (
        'compact' => 'Compact',
        'default' => 'Default',
        'wide' => 'Wide',
        'full' => 'Full width',
      ),
      'filters_layout' => 
      array (
        'above' => 'Above table',
        'above_collapsible' => 'Collapsible above',
        'dropdown' => 'Dropdown',
        'modal' => 'Modal',
        'below' => 'Below table',
        'before' => 'Left panel',
        'before_collapsible' => 'Collapsible left',
        'after' => 'Right panel',
        'after_collapsible' => 'Collapsible right',
      ),
      'filters_columns' => 
      array (
        1 => '1',
        2 => '2',
        3 => '3',
        4 => '4',
      ),
      'filters_width' => 
      array (
        'sm' => 'Compact',
        'lg' => 'Comfortable',
        'xl' => 'Wide',
      ),
      'filters_reset' => 
      array (
        'header' => 'In header',
        'footer' => 'In footer',
      ),
      'input_style' => 
      array (
        'outline' => 'Outlined',
        'filled' => 'Filled',
        'underline' => 'Underline',
      ),
      'input_size' => 
      array (
        'sm' => 'Compact',
        'md' => 'Default',
        'lg' => 'Large',
      ),
      'input_width' => 
      array (
        'sm' => 'Narrow',
        'md' => 'Medium',
        'lg' => 'Wide',
        'xl' => 'Extra wide',
        'full' => 'Full width',
      ),
      'input_radius' => 
      array (
        'sharp' => 'Square',
        'md' => 'Default',
        'lg' => 'Rounded',
        'pill' => 'Pill-shaped',
      ),
      'input_border' => 
      array (
        'subtle' => 'Subtle',
        'strong' => 'Strong',
        'none' => 'None',
      ),
      'input_focus' => 
      array (
        'ring' => 'Ring',
        'strong' => 'Strong ring',
      ),
      'input_shadow' => 
      array (
        'none' => 'None',
        'soft' => 'Soft',
      ),
      'input_align' => 
      array (
        'start' => 'Start (left)',
        'center' => 'Center',
        'right' => 'Right',
      ),
      'input_text' => 
      array (
        'sm' => 'Compact',
        'md' => 'Default',
        'lg' => 'Large',
      ),
      'input_sharpness' => 
      array (
        'flat' => 'Flat (no blur)',
        'soft' => 'Soft shadow',
      ),
      'search_align' => 
      array (
        'start' => 'Start (left)',
        'center' => 'Center',
      ),
      'label_position' => 
      array (
        'above' => 'Above field',
        'inline' => 'Beside field (inline)',
        'hidden' => 'Hidden',
      ),
      'label_size' => 
      array (
        'sm' => 'Small',
        'md' => 'Default',
        'lg' => 'Large',
      ),
      'helper_text' => 
      array (
        'show' => 'Show',
        'hide' => 'Hide',
      ),
      'required_style' => 
      array (
        'show' => 'Standard',
        'hidden' => 'Hidden',
        'accent' => 'Accent color',
      ),
      'choice_size' => 
      array (
        'sm' => 'Small',
        'md' => 'Default',
        'lg' => 'Large',
      ),
      'choice_color' => 
      array (
        'accent' => 'Accent color',
        'gray' => 'Gray',
      ),
      'toggle_size' => 
      array (
        'sm' => 'Small',
        'md' => 'Default',
        'lg' => 'Large',
      ),
      'button_size' => 
      array (
        'sm' => 'Compact',
        'md' => 'Default',
        'lg' => 'Large',
      ),
      'field_spacing' => 
      array (
        'compact' => 'Compact',
        'comfortable' => 'Comfortable',
        'spacious' => 'Spacious',
      ),
      'label_style' => 
      array (
        'normal' => 'Normal',
        'medium' => 'Medium',
        'strong' => 'Strong',
      ),
      'button_style' => 
      array (
        'solid' => 'Solid',
        'soft' => 'Soft',
        'outline' => 'Outlined',
      ),
      'button_gradient' => 
      array (
        'off' => 'Off',
        'on' => 'On',
      ),
      'button_elevation' => 
      array (
        'flat' => 'Flat',
        'raised' => 'Slightly raised',
        'lifted' => 'Lifted',
      ),
      'accent_gradient' => 
      array (
        'off' => 'Off',
        'on' => 'On',
      ),
      'accent_gradient' => 
      array (
        'off' => 'Off',
        'on' => 'On',
      ),
      'header_style' => 
      array (
        'comfortable' => 'Comfortable',
        'compact' => 'Compact',
        'hero' => 'Hero',
      ),
      'header_height' => 
      array (
        'sm' => 'Compact',
        'md' => 'Default',
        'lg' => 'Tall',
        'xl' => 'Extra tall',
      ),
      'sidebar_width' => 
      array (
        'sm' => 'Compact',
        'md' => 'Default',
        'lg' => 'Wide',
        'xl' => 'Extra wide',
      ),
      'table_stripes' => 
      array (
        'off' => 'Clean',
        'on' => 'Striped',
      ),
      'table_width' => 
      array (
        'contained' => 'Contained',
        'wide' => 'Wide',
        'full' => 'Full width',
      ),
      'topbar_style' => 
      array (
        'default' => 'Soft',
        'glass' => 'Glass',
        'solid' => 'Solid',
        'flat' => 'Flat',
      ),
      'topbar_sticky' => 
      array (
        'on' => 'Sticky',
        'off' => 'Scrolls away',
      ),
      'topbar_title' => 
      array (
        'on' => 'Visible',
        'off' => 'Hidden',
      ),
      'group_icons' => 
      array (
        'show' => 'Visible',
        'hide' => 'Hidden',
      ),
      'sidebar_toggle' => 
      array (
        'topbar' => 'Topbar',
        'brand' => 'Beside logo',
        'below_brand' => 'Below logo',
        'footer' => 'Sidebar footer',
      ),
      'active_style' => 
      array (
        'filled' => 'Filled',
        'soft' => 'Soft',
        'outline' => 'Outline',
        'bar' => 'Accent bar',
      ),
      'child_connector' => 
      array (
        'dot' => 'Dot join',
        'line' => 'Line',
        'elbow' => 'Elbow',
        'none' => 'None',
      ),
      'child_icons' => 
      array (
        'always' => 'Always',
        'active' => 'Active only',
        'never' => 'Hidden',
      ),
      'breadcrumbs' => 
      array (
        'show' => 'Show',
        'hide' => 'Hide',
        'simple' => 'Simple',
      ),
      'section_style' => 
      array (
        'default' => 'Default',
        'soft' => 'Soft',
        'borderless' => 'Borderless',
      ),
      'wizard_style' => 
      array (
        'default' => 'Default',
        'soft' => 'Soft',
        'borderless' => 'Borderless',
      ),
      'stat_style' => 
      array (
        'default' => 'Default',
        'outline' => 'Outline',
        'soft' => 'Soft',
      ),
      'modal_backdrop' => 
      array (
        'blur' => 'Blur',
        'dim' => 'Dim',
        'clear' => 'Clear',
      ),
      'toast_position' => 
      array (
        'top_end' => 'Top right',
        'top_center' => 'Top center',
        'top_start' => 'Top left',
        'bottom_end' => 'Bottom right',
        'bottom_center' => 'Bottom center',
        'bottom_start' => 'Bottom left',
      ),
      'toast_width' => 
      array (
        'sm' => 'Compact',
        'md' => 'Default',
        'lg' => 'Wide',
      ),
      'toast_style' => 
      array (
        'minimal' => 'Minimal / clean',
        'filled' => 'Filled / solid',
        'accent' => 'Left accent border',
        'outline' => 'Outlined / border',
        'glass' => 'Glass / frosted',
      ),
      'toast_icon' => 
      array (
        'soft' => 'Soft badge',
        'accent' => 'Accent badge',
        'plain' => 'Plain icon',
      ),
      'toast_close' => 
      array (
        'show' => 'Show',
        'hide' => 'Hide',
      ),
      'toast_preset' => 
      array (
        'custom' => 'Custom',
        'default' => 'Default',
        'minimal' => 'Minimal',
        'modern' => 'Modern',
        'elegant' => 'Elegant',
        'compact' => 'Compact',
      ),
      'toast_radius' => 
      array (
        'sm' => 'Compact',
        'md' => 'Default',
        'lg' => 'Large',
        'pill' => 'Pill',
      ),
      'toast_shadow' => 
      array (
        'none' => 'None',
        'soft' => 'Soft',
        'strong' => 'Strong',
      ),
      'toast_border' => 
      array (
        'none' => 'None',
        'subtle' => 'Subtle',
        'strong' => 'Strong',
      ),
      'toast_icon_size' => 
      array (
        'sm' => 'Small',
        'md' => 'Default',
        'lg' => 'Large',
      ),
      'toast_title' => 
      array (
        'show' => 'Show',
        'hide' => 'Hide',
      ),
      'toast_body' => 
      array (
        'show' => 'Show',
        'hide' => 'Hide',
      ),
      'toast_motion' => 
      array (
        'slide' => 'Slide',
        'fade' => 'Fade',
        'scale' => 'Scale',
        'none' => 'None',
      ),
      'toast_speed' => 
      array (
        'fast' => 'Fast',
        'normal' => 'Standard',
        'slow' => 'Slow',
      ),
      'toast_duration' => 
      array (
        '3s' => '3 seconds',
        '5s' => '5 seconds',
        '8s' => '8 seconds',
        '12s' => '12 seconds',
        'persistent' => 'Persistent',
      ),
      'toast_progress' => 
      array (
        'show' => 'Show',
        'hide' => 'Hide',
      ),
      'toast_progress_type' => 
      array (
        'line' => 'Line',
        'bar' => 'Bar',
        'pill' => 'Pill',
      ),
      'auth_layout' => 
      array (
        'default' => 'Follow per-page setting',
        'panel' => 'Split panel',
        'overlay' => 'Full media overlay',
        'simple' => 'Simple',
      ),
      'auth_login_layout' => 
      array (
        'default' => 'Use global layout',
        'panel' => 'Split panel',
        'overlay' => 'Full media overlay',
        'simple' => 'Simple',
      ),
      'auth_register_layout' => 
      array (
        'default' => 'Use global layout',
        'panel' => 'Split panel',
        'overlay' => 'Full media overlay',
        'simple' => 'Simple',
      ),
      'auth_reset_layout' => 
      array (
        'default' => 'Use global layout',
        'panel' => 'Split panel',
        'overlay' => 'Full media overlay',
        'simple' => 'Simple',
      ),
      'auth_verify_layout' => 
      array (
        'default' => 'Use global layout',
        'panel' => 'Split panel',
        'overlay' => 'Full media overlay',
        'simple' => 'Simple',
      ),
      'auth_profile_layout' => 
      array (
        'default' => 'Use global layout',
        'panel' => 'Split panel',
        'overlay' => 'Full media overlay',
        'simple' => 'Simple',
      ),
      'auth_direction' => 
      array (
        'left' => 'Media on left',
        'right' => 'Media on right',
      ),
      'auth_media_position' => 
      array (
        'left' => 'Left',
        'right' => 'Right',
        'top' => 'Top',
        'bottom' => 'Bottom',
        'cover' => 'Cover',
      ),
      'auth_theme_toggle' => 
      array (
        'hidden' => 'Hidden',
        'top_left' => 'Top left',
        'top_right' => 'Top right',
        'bottom_left' => 'Bottom left',
        'bottom_right' => 'Bottom right',
      ),
    ),
    'sample' => 
    array (
      'overview' => 'Overview',
      'orders' => 'Orders',
      'people' => 'People',
      'live' => 'Live',
      'revenue' => 'Revenue',
      'activity' => 'Recent activity',
      'customer' => 'Customer',
      'status' => 'Status',
      'amount' => 'Amount',
      'paid' => 'Paid',
      'pending' => 'Pending',
      'updated' => 'Updated just now',
      'view' => 'View all',
      'search' => 'Search anything…',
      'filters' => 'Filters',
      'filter_status' => 'Status',
      'filter_range' => 'Date range',
      'apply' => 'Apply',
      'reset' => 'Reset',
      'nav_catalog' => 'Catalog',
      'nav_commerce' => 'Commerce',
      'navigation' => 'Navigation',
      'breadcrumb_home' => 'Dashboard',
      'note_active' => 'Active item follows the chosen highlight style.',
      'note_connector' => 'Child items show the selected tree connector.',
      'note_toggle' => 'The collapse control sits where you place it.',
      'note_groups' => 'Group headings and sub-item icons follow the toggles above.',
      'note_no_topbar' => 'The sidebar layout hides the topbar on desktop, so topbar search stays hidden.',
      'page_desc' => 'Manage lessons, pricing, and publishing.',
      'role' => 'Administrator',
      'search_hidden' => 'Global search is hidden for this panel.',
      'radius' => 'Radius sample',
      'total' => 'Total',
      'showing' => 'Showing 1–3 of 24',
      'empty_heading' => 'No courses yet',
      'empty_body' => 'Create your first course to see rows here.',
      'course_title' => 'Course title',
      'course_title_placeholder' => 'e.g. Design systems in practice',
      'notes' => 'Description',
      'notes_placeholder' => 'Write a short description…',
      'save' => 'Save changes',
      'cancel' => 'Cancel',
      'helper' => 'Used on public labels and receipts.',
      'published_choice' => 'Published',
      'draft_choice' => 'Draft',
      'notify_choice' => 'Email students when published',
      'section_title' => 'Course details',
      'section_desc' => 'Basics, pricing, and publishing.',
      'slug' => 'design-systems-in-practice',
      'modal_title' => 'Create course',
      'courses' => 'Courses',
      'categories' => 'Categories',
      'modules' => 'Modules',
      'workspace' => 'Saasify',
      'new_course' => 'New course',
      'toast_saved_title' => 'Course published',
      'toast_saved_body' => 'Design systems in practice is now live for students.',
      'toast_warning_title' => 'Payment needs attention',
      'toast_warning_body' => 'The latest invoice could not be charged to this card.',
      'toast_info_title' => 'New enrollment',
      'toast_info_body' => 'Olivia Park just enrolled in Design systems in practice.',
      'toast_error_title' => 'Import failed',
      'toast_error_body' => 'The CSV could not be processed — check the column headers.',
      'toast_success_title' => 'Course published',
      'toast_success_body' => 'Design systems in practice is now live for students.',
      'toast_danger_title' => 'Import failed',
      'toast_danger_body' => 'The CSV could not be processed — check the column headers.',
      'note_toast_position' => 'Toasts stack from the corner or edge you choose.',
      'note_toast_style' => 'Surface, icon badge, and close button follow your picks.',
      'note_toast_test' => 'Test buttons fire a real notification with your unsaved changes.',
    ),
    'placeholders' => 
    array (
      'auth_media' => 'images/auth.jpg or https://example.com/auth.jpg',
    ),
    'groups' => 
    array (
      'auth_design' => 'Auth page design',
      'layout_structure' => 'Shell & layout',
      'navigation' => 'Sidebar & navigation',
      'search_header' => 'Search & header',
      'search_content' => 'Search & content',
      'topbar' => 'Topbar',
      'color' => 'Color & accent',
      'shape' => 'Shape & elevation',
      'surfaces' => 'Sections, modals & stats',
      'tables_filters' => 'Tables & filters',
      'forms_inputs' => 'Forms & inputs',
      'forms_labels' => 'Labels, help & required',
      'forms_choices' => 'Checkboxes, radios & toggles',
      'forms_buttons' => 'Buttons',
      'controls_density' => 'Controls & density',
      'notices_preset' => 'Notification preset',
      'notices_placement' => 'Toast placement & size',
      'notices_look' => 'Toast appearance',
      'notices_motion' => 'Motion',
    ),
  ),
  'auth' => 
  array (
    'eyebrow' => 'SaaS workspace',
    'heading' => 'Build, manage, and scale from one clear workspace.',
    'description' => 'A focused admin experience with modern layouts, thoughtful defaults, and flexible customization for every team.',
    'caption' => 'Designed for clarity, speed, and everyday operations.',
    'toggle_theme' => 'Toggle light or dark theme',
    'media_alt' => 'Authentication media',
  ),
  'data_transfer' => 
  array (
    'group' => 'Settings',
    'title' => 'Import & Export',
    'description' => 'Manage CSV/XLSX imports and exports for every resource from one place.',
    'general' => 'Global settings',
    'general_help' => 'These switches control import and export for the whole admin panel.',
    'resources' => 'Resources',
    'resources_help' => 'Resources are discovered automatically. Configure availability, columns and duplicate handling per resource.',
    'resource' => 'Resource',
    'import' => 'Import',
    'export' => 'Export',
    'export_selected' => 'Export selected',
    'import_enabled' => 'Enable import',
    'import_enabled_help' => 'Allow importing records across all resources that permit it.',
    'export_enabled' => 'Enable export',
    'export_enabled_help' => 'Allow exporting records across all resources that permit it.',
    'show_actions' => 'Show actions in tables',
    'show_actions_help' => 'Automatically add import and export actions to resource table toolbars.',
    'default_format' => 'Default export format',
    'format' => 'Format',
    'allow_csv_import' => 'Allow CSV imports',
    'allow_xlsx_import' => 'Allow XLSX / Excel imports',
    'allow_csv_export' => 'Allow CSV exports',
    'allow_xlsx_export' => 'Allow XLSX exports',
    'duplicate_strategy' => 'Duplicate handling',
    'unique_columns' => 'Unique identifiers',
    'unique_columns_help' => 'Columns used to detect existing records. Leave empty to use the table unique index.',
    'unique_auto' => 'Automatic',
    'import_columns' => 'Import columns',
    'import_columns_help' => 'Leave empty to import every detected column.',
    'export_columns' => 'Export columns',
    'export_columns_help' => 'Leave empty to export every detected column.',
    'availability' => 'Availability',
    'all_columns' => 'All columns',
    'columns_unavailable' => 'Column details could not be loaded for this resource right now. You can still save availability, format and duplicate settings.',
    'column_selection' => 'Column selection',
    'columns_auto_note' => 'Columns and unique identifiers are detected automatically from the database schema for this resource. Per-column selection is currently managed automatically to keep configuration reliable.',
    'configure' => 'Configure',
    'use_default' => 'All allowed formats',
    'save' => 'Save settings',
    'saved' => 'Import/export settings saved',
    'refresh' => 'Refresh resources',
    'refreshed' => 'Resource list refreshed',
    'empty' => 'No resources synced yet',
    'empty_help' => 'Click "Refresh resources" to discover resources on this panel and manage their import and export options.',
    'download_example' => 'Download example CSV',
    'download_example_xlsx' => 'Download example XLSX',
    'upload_placeholder' => 'Upload a CSV or XLSX file',
    'upload_placeholder_csv' => 'Upload a CSV file',
    'upload_placeholder_xlsx' => 'Upload an XLSX file',
    'import_format' => 'File type',
    'format_csv' => 'CSV',
    'format_xlsx' => 'Excel (XLSX)',
    'import_format_help' => 'Choose the format of the file you are uploading.',
    'export_completed' => ':count rows exported.',
    'export_failed' => ':count rows failed to export.',
    'import_completed' => ':count rows imported.',
    'import_failed' => ':count rows failed to import.',
  ),
);
