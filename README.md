# Saasify for Filament

A polished workspace for Filament 5, with refined light and dark surfaces, full-height navigation,
an inset content area and personal appearance controls. Free and open source under the MIT license.

[![Tests](https://github.com/Renish437/saasify-filament/actions/workflows/tests.yml/badge.svg)](https://github.com/Renish437/saasify-filament/actions/workflows/tests.yml)
[![Packagist](https://img.shields.io/packagist/v/renish437/saasify-filament)](https://packagist.org/packages/renish437/saasify-filament)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](https://github.com/Renish437/saasify-filament/blob/main/LICENSE)

![Saasify light and dark marketing preview](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-light.jpg)

The hero is an illustrated marketing preview. The authentication, studio and customizer screens below
are real captures of the working plugin. Saasify is an independent community theme by
[Renish Siwakoti](https://github.com/Renish437), shown in a local copy of the
[official Filament demo](https://github.com/filamentphp/demo) with seeded demonstration data.

## Contents

- [What you get](#what-you-get)
- [Requirements](#requirements-and-integration)
- [Install](#install)
- [Plugin options](#plugin-options)
- [Personal customizer](#make-the-workspace-yours)
- [Authentication pages](#a-polished-first-impression)
- [Component studio](#saasify-studio)
- [Data transfer](#data-transfer-import-and-export)
- [Blade components](#blade-components)
- [Upgrades and asset publishing](#upgrades-and-asset-publishing)
- [Troubleshooting](#troubleshooting)
- [Development checks](#development-checks)
- [Documentation and support](#documentation-and-support)

## What you get

| Area | What Saasify does |
| --- | --- |
| Panel shell | Full-height sidebar or top navigation, inset workspace, tenant switcher, global search, notifications and profile actions keep Filament behaviour. |
| Light and dark mode | Matching surfaces for tables, forms, records, dialogs, notices and chart containers. |
| Personal appearance | Signed-in users can preview and save their own palette, accent, corners, density and layout. See [Make the workspace yours](#make-the-workspace-yours). |
| Authentication pages | Split sign-in, registration, password recovery, email verification and profile layouts. Your app still owns auth rules. |
| Component studio | Read-only reference with searchable tables, forms, dialogs, banners and empty states. Disabled by default. |
| Data transfer | Central import and export settings page for panel tables. Gate it with an authorization closure. |
| Table preferences | Filter layout, filter columns, filter width and filter reset position can follow theme preferences. |
| Action icons | Create, edit, view, delete, save, apply-filter and reset-filter actions get default Heroicons when they have no icon. Existing icons stay unchanged. |
| File uploads | Upload fields stay deletable and openable in a Saasify panel. Replaced or deleted files are cleaned up from the configured disks. |
| Notifications | Toast duration can follow preferences, including a persistent mode. |
| Accessibility | Visible focus states, mobile control sizing, reduced-motion and forced-colors styles. |

Saasify styles native Filament and Livewire components. It does not replace Filament resources, policies, models, validation, tenancy or your chart library.

## Designed across the application

- **A coherent shell.** Navigation, tenant switching, global search, notifications and profile actions.
- **Light and dark appearance.** Consistent tables, forms, records, dialogs, notices and chart containers.
- **Personal customization.** Live preview and database-backed preferences for signed-in users, enabled and controlled by the panel provider.
- **Your application's identity.** Native logos, fonts, primary colors, guards, tenancy, MFA and permissions.
- **A working component studio.** Explore native controls, validation, records, dialogs and banner rails.
- **A small integration.** Filament, Livewire and ordinary CSS, with no additional JavaScript framework, tracking or license service.

## Install

```shell
composer require renish437/saasify-filament
php artisan filament:assets
```

Register the plugin in each panel you want to theme:

```php
use Renish437\Saasify\SaasifyPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // Your existing panel configuration...
        ->plugin(SaasifyPlugin::make());
}
```

Laravel discovers the service provider automatically. A standard Filament panel needs no Node build.
For an existing Vite theme, follow the [custom-theme setup](https://github.com/Renish437/saasify-filament/blob/main/docs/installation.md#existing-vite-themes).
Run `filament:assets` after package upgrades and during deployment.

### Quick start checklist

1. Install the package and publish assets: `composer require renish437/saasify-filament` then `php artisan filament:assets`.
2. Register `SaasifyPlugin::make()` in each panel you want to theme. You can theme one panel and leave other panels unchanged.
3. Open the panel and hard-refresh the browser once, so the browser loads the new CSS.
4. Optional: enable personal appearance. Publish the preferences migration, run `php artisan migrate`, then add `->customizer()`.
5. Optional: enable the component studio with `->gallery(...)`. It is off by default.
6. Optional: restrict the customizer, studio or data transfer page with closures, as shown below.

There is no Node or Vite build in this package. CSS is plain CSS registered with Filament (`theme`, `customization`, `admin-theme`). Your application copies it with `filament:assets`. If you already use a Vite theme, see the [custom-theme setup](https://github.com/Renish437/saasify-filament/blob/main/docs/installation.md#existing-vite-themes) in the hosted docs.

### Publishing from the service provider

`SaasifyServiceProvider` registers publish tags. Use them when you need saved appearance settings or record import and export.

| Tag | Command | What it publishes | When you need it |
| --- | --- | --- | --- |
| `saasify-migrations` | `php artisan vendor:publish --tag=saasify-migrations` | All 6 migration files below into `database/migrations/` | Recommended for most installs. Use for `->customizer()` preferences and `->dataTransfer()` import/export. |
| `saasify-theme-migrations` | `php artisan vendor:publish --tag=saasify-theme-migrations` | Same 6 migration files | Older alias. The provider registers the same files under both tags. Use one tag only, never both. |

After publishing, run the migrations:

```shell
php artisan vendor:publish --tag=saasify-migrations
php artisan migrate
```

Files published (in order):

| Migration file | Creates |
| --- | --- |
| `2026_11_14_000000_create_saasify_theme_preferences_table.php` | `saasify_theme_preferences` — saved appearance settings per panel, guard and user. |
| `2026_11_15_000000_create_saasify_data_transfer_settings_table.php` | `saasify_data_transfer_settings` and `saasify_data_transfer_resources` — data transfer settings and which resources allow import/export. |
| `2026_11_16_000001_create_exports_table.php` | `exports` — export job history. |
| `2026_11_16_000002_create_imports_table.php` | `imports` — import job history. |
| `2026_11_16_000003_create_failed_import_rows_table.php` | `failed_import_rows` — rows that failed during import. |
| `2026_12_12_172615_create_notifications_table.php` | `notifications` — database notifications (same schema as Laravel's `notifications:table`). Filament queries this table on every panel page. Guarded: skips creation if the table already exists, so apps with their own notifications migration stay safe. |

Notes:

- CSS is **not** published with `vendor:publish`. Filament registers it and `php artisan filament:assets` copies it. See [Upgrades and asset publishing](#upgrades-and-asset-publishing).
- Views and translations load from the package with namespace `saasify`. The provider has no `config` or `views` publish tag.
- If you do not use saved preferences or data transfer, you do not need to publish or run these migrations. The theme shell, styling and studio work without tables.

## Plugin options

All option methods accept a string value or a closure that returns a value at request time. Invalid string values fail fast.

| Method | Purpose |
| --- | --- |
| `palette(...)` | Neutral colour base, for example `slate`, `zinc`, `stone`, `neutral` or `none`. |
| `accent(...)` | Accent colour, for example `blue`, `indigo`, `violet`, `teal`, `emerald`, `amber`, `rose` or `panel` (your panel primary colour). |
| `radius(...)` | Corner size: `sharp`, `compact`, `rounded`, `soft` or `pill`. |
| `surface(...)` | Card treatment, for example `outlined`, `flat` or `glass`. |
| `sidebarStyle(...)` | Sidebar surface: `soft`, `solid`, `floating` or `minimal`. |
| `workspace(...)` | Workspace frame, for example `flush` or `framed`. |
| `density(...)` | Row and control spacing: `spacious`, `comfortable` or `compact`. |
| `contrast(...)` | Border and muted-text contrast: `standard` or `strong`. |
| `layout(...)` | `sidebar` or `topbar` navigation. |
| `searchPosition(...)` | Global search in `sidebar`, `topbar`, `both` or `hidden`. |
| `contentWidth(...)` | Main content width: `compact`, `default`, `wide` or `full`. |
| `filtersLayout(...)`, `filtersColumns(...)`, `filtersWidth(...)`, `filtersResetAction(...)` | Default table filter placement, columns, width and reset-action position. |
| `sidebarToggle(...)`, `childIcons(...)` | Sidebar toggle position and child-item icons. |
| `inputStyle(...)`, `buttonStyle(...)`, `headerStyle(...)`, `tableStripes(...)` | Form, button, page-header and table-row styles. |
| `customizer(...)` | Enable the personal appearance page. Pass `true` (default), `false`, or an authorization closure. |
| `customizerOptions([...])` | Limit which options a user can change, for example `['palette', 'radius', 'density', 'contrast']`. |
| `preferences($load, $save)` | Load and save preferences from your own settings store instead of the package table. |
| `authAside(false)` | Turn off the split authentication aside when your panel has its own auth layout. |
| `shell(false)` | Keep your panel's original shell and use Saasify colours and components only. |
| `gallery($authorize)` | Enable the component studio for users who pass the closure. |
| `dataTransfer(...)` | Enable or gate the data transfer settings page. By default it follows the customizer authorization. |

Example with application settings closures:

```php
SaasifyPlugin::make()
    ->palette(fn (): string => settings('panel.palette', 'slate'))
    ->accent('panel')
    ->radius('rounded')
    ->density('comfortable')
    ->layout('sidebar')
    ->searchPosition('topbar');
```

## Make the workspace yours

The optional customizer lets signed-in users preview and save their own neutral palette, accent,
corners, density, card treatment, navigation surface, workspace layout and contrast. Changes apply
immediately after saving and survive a reload. Reset restores the panel provider's current defaults.

| Personal appearance — light | Personal appearance — dark |
| --- | --- |
| ![Saasify personal customizer in light mode](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/appearance-customizer-light.jpg) | ![Saasify personal customizer in dark mode](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-dark.jpg) |

### Customizer settings tabs

Open **Appearance & layout** (`/admin/workspace`) from the profile menu. The page has these settings tabs. Click a tab to change only that group, then press **Save preferences**. Press **Reset to defaults** to restore the panel defaults.

| Tab | Settings inside |
| --- | --- |
| Layout | App layout, navigation style, workspace canvas, content width, page header, header height, sidebar width |
| Navigation | Sidebar and child-item style |
| Search & header | Search position, search width and header options |
| Color & accent | Neutral palette, accent color and accent gradient |
| Shape & surfaces | Corners, surface treatment, contrast and brightness |
| Tables & filters | Filters position, filter columns, filter panel width, reset action, table rows and table container width |
| Forms & inputs | Input style, size, width, radius and focus options |
| Density | Spacing for rows and controls |
| Notifications | Toast position, width, motion and duration |
| Authentication | Auth page layouts and media options |

More tab screenshots:

| Color & accent tab | Tables & filters tab |
| --- | --- |
| ![Saasify customizer Color and accent tab](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/appearance-color-accent.jpg) | ![Saasify customizer Tables and filters tab](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/appearance-tables-filters.jpg) |

### Live preview (Show preview)

Press **Show preview** on the customizer page. A **Live preview** panel opens above the tabs with its own mini app (sidebar, topbar, stat cards and a small table). Its sub-tabs are: Shell & layout, Sidebar, Search & topbar, Color & shape, Tables, Forms & buttons, Sections & modals and Notifications. The preview updates as you change settings, before you save. Press **Hide preview** to close it.

| Live preview open |
| --- |
| ![Saasify customizer live preview](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/appearance-live-preview.jpg) |


Publish the optional preferences migration before enabling the page:

```shell
php artisan vendor:publish --tag=saasify-migrations
php artisan migrate
```

```php
SaasifyPlugin::make()->customizer();
```

This adds **Customize theme** to the profile menu for every signed-in user. Preferences are isolated by
panel, guard and user. The theme and studio need no migration when personal customization is disabled.

Developers choose the defaults, audience and available controls in the panel provider:

```php
SaasifyPlugin::make()
    ->palette('slate')
    ->accent('panel')
    ->radius('rounded')
    ->surface('elevated')
    ->sidebarStyle('soft')
    ->workspace('inset')
    ->density('comfortable')
    ->contrast('standard')
    ->customizer()
    ->customizerOptions(['palette', 'radius', 'density', 'contrast']);
```

Options also accept request-time closures for application settings. Restrict access with
`customizer(authorize: fn (): bool => auth()->user()?->can('customizeTheme') ?? false)` after defining the
ability in your application. You can connect an existing database settings store through `preferences(load: ..., save: ...)`.
See the [customization guide](https://github.com/Renish437/saasify-filament/blob/main/docs/customization.md)
and [mobile preview](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/appearance-customizer-light.jpg).

## Data transfer (import and export)

Saasify registers a central settings page for table import and export. Turn it on with `dataTransfer()`, or gate it like this:

```php
SaasifyPlugin::make()->dataTransfer(
    fn (): bool => auth()->user()?->can('manageDataTransfer') ?? false,
);
```

When the closure is omitted, access follows the customizer authorization. Publish the package migrations first if your panel uses saved preferences or transfer settings:

```shell
php artisan vendor:publish --tag=saasify-migrations
php artisan migrate
```

While a queued import is running, the affected table refreshes itself so imported rows appear without a manual reload.

### Settings import and export (appearance)

On the **Appearance & layout** page, the top-right buttons handle your saved appearance settings only. They do not import or export business records.

| Button | What it does |
| --- | --- |
| **Import & Export** | Opens the data transfer settings page for this panel. |
| **Export settings** | Downloads your saved appearance settings as a file. |
| **Import settings** | Uploads a settings file and applies those appearance settings. |
| **Show preview** | Opens or closes the live preview described above. |
| **Save preferences** | Saves the current appearance settings for your user. |
| **Reset to defaults** | Restores the panel provider defaults. |

### Import and export on resources (records)

You do not add import or export code to each resource. Saasify injects the buttons for you:

1. Enable data transfer once: `SaasifyPlugin::make()->dataTransfer()` (passing no closure means: same access rule as the customizer). Gate it with a closure if only some users should use it.
2. Publish and run the migrations: `php artisan vendor:publish --tag=saasify-migrations` then `php artisan migrate`.
3. Open any resource list page (for example Courses). The header shows **Import** and **Export** buttons for that resource, and a bulk **Export selected** action. The buttons appear only for resources the settings page has enabled; disable a resource there and its buttons hide.
4. Import: press **Import**, choose CSV or Excel (XLSX), upload the file, then press **Import**. Example CSV and XLSX files can be downloaded in the modal. Related records are matched by id or by display column (for example a category name).
5. Export: press **Export**, tick the columns you want, then press **Export**. The file downloads when the export finishes.
6. Refresh behaviour: after a queued import finishes, the table refreshes itself. If you still see old rows, hard-refresh the browser (Ctrl+F5) and run `php artisan filament:assets` once after upgrades.

Verified on the Learnly LMS Courses page: **Import courses** modal (CSV / Excel toggle, upload box, example downloads) and **Export Courses** modal (column checkboxes) both open.

| Import modal | Export columns modal |
| --- | --- |
| ![Saasify import courses modal](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/courses-import-modal.jpg) | ![Saasify export courses columns modal](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/courses-export-columns.jpg) |


## Blade components

The package includes `page-intro`, `frame` and `empty-state` Blade components for page headers, framed sections and empty states. See [components and notices](https://github.com/Renish437/saasify-filament/blob/main/docs/components.md) for usage.

## A polished first impression

The split authentication layout accompanies native Filament sign-in, registration, recovery,
verification and MFA pages. Authentication, validation and access rules remain in your application.

| Sign in — light | Sign in — dark |
| --- | --- |
| ![Native Filament sign-in with Saasify in light mode](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/auth-login-light.jpg) | ![Native Filament sign-in with Saasify in dark mode](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/auth-login-dark.jpg) |

| Registration | Account recovery |
| --- | --- |
| ![Native registration with Saasify](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/profile-light.jpg) | ![Native password recovery with Saasify](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/auth-login-dark.jpg) |

Use `authAside(false)` for a panel with an existing custom authentication layout.

## Saasify Studio

The studio is an interactive reference for the components that make up a complete application:
searchable tables, filters, native form tabs and validation, record details, dialogs, empty states,
appearance controls and application notices. All studio data is fictitious.

| Data workspace | Native forms |
| --- | --- |
| ![Saasify Studio data workspace](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/courses-list-light.jpg) | ![Saasify Studio forms in dark mode](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/course-create-wizard-light.jpg) |

| Notice components | Focused dialogs |
| --- | --- |
| ![Saasify Studio semantic banners](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/enrollments-list-light.jpg) | ![Saasify Studio native dialog](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/orders-list-light.jpg) |

The studio is disabled by default. Enable it for an intended audience with an authorization closure:

```php
SaasifyPlugin::make()->gallery(
    fn (): bool => auth()->user()?->can('viewComponentStudio') ?? false,
);
```

Define the ability in your application. Entry and interactive actions require authentication and a
successful authorization check. The studio does not query or save your application's business records.

## Native components, consistently styled

Use your existing Filament resources, forms, tables, infolists, actions and notifications. Saasify styles
their surfaces and states while preserving Filament's behavior. This includes rich editors, uploads,
repeaters, builders, wizards, relation managers, modal forms and slide-overs.

| Wizard | Product editing |
| --- | --- |
| ![Native order wizard with Saasify](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/course-create-wizard-light.jpg) | ![Product editing with Saasify](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/courses-list-light.jpg) |

Dedicated notice rails and five semantic banner tones support application messages. The package also
includes `page-intro`, `frame` and `empty-state` Blade components. See
[components and notices](https://github.com/Renish437/saasify-filament/blob/main/docs/components.md).

## Requirements and integration

| Dependency | Supported versions |
| --- | --- |
| PHP | 8.4 or later (see `composer.json`) |
| Laravel | 12 or 13 |
| Filament | 5.10.2 or later within 5.x |
| Auth designer | `caresome/filament-auth-designer` ^3.1, installed as a package dependency |
| Browser | Current Chrome, Edge, Firefox or Safari with modern CSS support |

The [compatibility matrix](https://github.com/Renish437/saasify-filament/actions/workflows/tests.yml) tests
Laravel 12 and 13, minimum and current Filament versions, and SQLite and PostgreSQL.

Keep your panel's original shell with `shell(false)`. Branding, colors, fonts, guards, tenancy and
permissions stay configured through Filament. Saasify includes visible focus treatments, mobile control
sizing, semantic notices, reduced-motion and forced-colors styles. Check your completed application
with its content, colors and additional plugins; see [tested scope](https://github.com/Renish437/saasify-filament/blob/main/docs/compatibility.md).

## Upgrades and asset publishing

After every package upgrade, and during each deployment:

```shell
composer update renish437/saasify-filament
php artisan filament:assets
```

`filament:assets` copies the CSS from this package into your application. Without this step the panel keeps serving the old published CSS. Hard-refresh the browser after publishing.

Saasify is in the `0.x` series. Minor releases may change public APIs; patch releases are intended for compatible fixes. Review the [changelog](https://github.com/Renish437/saasify-filament/blob/main/CHANGELOG.md) before upgrading.

## Troubleshooting

| Problem | Fix |
| --- | --- |
| Colours or layout did not change | Run `php artisan filament:assets`, then hard-refresh. Check that `SaasifyPlugin::make()` is registered on that panel. |
| Theme looks old after an upgrade | Run `php artisan filament:assets` again. The panel serves the published copy, not the file in `vendor/`. |
| Black line on the left side of buttons | `resources/css/customization.css` removes the stray start border and ring shadow on `.fi-btn` and `.fi-ac-btn-action` inside `.saasify-root`. Publish assets with `filament:assets` so your app gets the fix, then hard-refresh. |
| Customizer menu is missing | Add `->customizer()`, publish and run the preferences migration, and allow the user with the customizer closure if you passed one. |
| Import/Export buttons missing on a resource | Enable `->dataTransfer()`, run the migrations, and enable that resource on the data transfer settings page. Buttons inject automatically; do not add them per resource. |
| Error: `no such table: exports` (or `imports`) on Export/Import click | The migration files are published but not run yet. Run `php artisan vendor:publish --tag=saasify-migrations` then `php artisan migrate`. Publishing alone does not create tables. Newer builds hide the buttons until the tables exist. |
| Error: `no such table: notifications` on panel pages | Publish and run the migrations (`--tag=saasify-migrations`, then `migrate`). The notifications migration is guarded and will not overwrite an existing table. If you already have your own notifications migration, publish without running it is also fine — the guard makes it a no-op. |
| Imported rows not visible | Wait for the queued import to finish; the table refreshes itself. Check the imports list, then hard-refresh (Ctrl+F5). |
| Studio page is missing | Add `->gallery(...)` with a closure that returns `true` for the signed-in user. The studio is off by default. |
| You use a Vite theme already | Follow the [custom-theme setup](https://github.com/Renish437/saasify-filament/blob/main/docs/installation.md#existing-vite-themes), and still run `filament:assets` for this package. |
| Auth pages look wrong | Use `authAside(false)` if your panel has a custom auth layout. Keep sign-in, registration and password rules in your application. |

## Development checks

Contributors run these from the package root:

```shell
composer install
composer test
composer analyse
php vendor/bin/pint --test
composer validate --strict
```

Tests default to in-memory SQLite. For PostgreSQL, set `SAASIFY_DB_CONNECTION=pgsql` and the `SAASIFY_DB_*` variables from [CONTRIBUTING.md](https://github.com/Renish437/saasify-filament/blob/main/CONTRIBUTING.md). Use a disposable test database only. See [CONTRIBUTING.md](https://github.com/Renish437/saasify-filament/blob/main/CONTRIBUTING.md) before you open a pull request.

## Screenshots (Learnly LMS with this theme)

Real captures from a local Learnly LMS panel, saved in `docs/images/`:

| File | Screen |
| --- | --- |
| `dashboard-light.jpg` / `dashboard-dark.jpg` | Admin dashboard with stats and charts |
| `auth-login-light.jpg` / `auth-login-dark.jpg` | Sign-in page |
| `appearance-customizer-light.jpg` | Appearance & layout customizer (`/admin/workspace`) |
| `appearance-color-accent.jpg` | Customizer tab: Color & accent |
| `appearance-tables-filters.jpg` | Customizer tab: Tables & filters |
| `appearance-forms-inputs.jpg` | Customizer tab: Forms & inputs |
| `appearance-navigation.jpg` | Customizer tab: Navigation |
| `appearance-live-preview.jpg` | Customizer live preview (Show preview) |
| `courses-import-modal.jpg` | Courses import modal (CSV / Excel) |
| `courses-export-columns.jpg` | Courses export modal (column picker) |
| `courses-list-light.jpg` | Courses table with filters, import and export |
| `course-create-wizard-light.jpg` | Create-course wizard |
| `enrollments-list-light.jpg` | Enrollments table |
| `orders-list-light.jpg` | Orders table |
| `categories-list-light.jpg` | Categories table |
| `profile-light.jpg` | Admin profile page |

## Documentation and support

| Guide | Contents |
| --- | --- |
| [Installation](https://github.com/Renish437/saasify-filament/blob/main/docs/installation.md) | Setup, Vite themes, deployment, upgrades and troubleshooting. |
| [Customization](https://github.com/Renish437/saasify-filament/blob/main/docs/customization.md) | Panel defaults, personal controls, database storage, access and integration callbacks. |
| [Components](https://github.com/Renish437/saasify-filament/blob/main/docs/components.md) | Notice rails, Blade helpers and the component studio. |
| [Gallery](https://github.com/Renish437/saasify-filament/blob/main/docs/screenshots.md) | Authentication, customization and application screens. |
| [Compatibility](https://github.com/Renish437/saasify-filament/blob/main/docs/compatibility.md) | Supported versions, test scope and integration limits. |

Open a [GitHub issue](https://github.com/Renish437/saasify-filament/issues) with your versions, browser and a small
reproduction. Use [private security reporting](https://github.com/Renish437/saasify-filament/blob/main/SECURITY.md)
for vulnerabilities. Development instructions are in
[CONTRIBUTING.md](https://github.com/Renish437/saasify-filament/blob/main/CONTRIBUTING.md).

Saasify is in the `0.x` series. Minor releases may change public APIs; patch releases are intended for
compatible fixes. Review the [changelog](https://github.com/Renish437/saasify-filament/blob/main/CHANGELOG.md) before upgrading.

<details>
<summary>Original demo, illustrated comparisons and launch artwork</summary>

The illustrated previews explore an enhanced visual direction, including an ApexCharts-style chart
composition. The theme uses the application's chart components and does not install or replace a chart library.

![Light mode illustrated comparison](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-light.jpg)

![Dark mode illustrated comparison](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-dark.jpg)

| Original Filament demo | Saasify applied, initial release |
| --- | --- |
| ![Original Filament demo, light](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-light.jpg) | ![Initial Saasify demo, light](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-light.jpg) |
| ![Original Filament demo, dark](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-dark.jpg) | ![Initial Saasify demo, dark](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-dark.jpg) |

![Orders marketing preview](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/orders-list-light.jpg)

![Directory thumbnail](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-dark.jpg)

[Main image: 2560×1440 JPEG](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-light.jpg)
· [Thumbnail: 1280×720 JPEG](https://raw.githubusercontent.com/Renish437/saasify-filament/main/docs/images/dashboard-dark.jpg)

</details>

Created and maintained by [Renish Siwakoti](https://github.com/Renish437) and
[Renish Siwakoti](https://github.com/Renish437). Released under the
[MIT license](https://github.com/Renish437/saasify-filament/blob/main/LICENSE).
