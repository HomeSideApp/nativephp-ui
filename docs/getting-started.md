# Getting started

Target: a Laravel app with `nativephp/mobile` ^4.9 and `nativephp/mobile-ui` ^0.11 installed
(this release is validated against 4.9.0 / 0.11.0 on Android).

## 1. Require the package

Local checkout (this repository):

```bash
composer config repositories.homeside-ui '{"type":"path","url":"../nativephp-ui"}'
composer require homeside/nativephp-ui:@dev
```

When the package lives in its own Git repository (e.g. `HomeSideApp/nativephp-ui`):

```bash
composer config repositories.homeside-ui '{"type":"vcs","url":"git@github.com:HomeSideApp/nativephp-ui.git"}'
composer require homeside/nativephp-ui:dev-main
```

> If the consuming app lives *inside* the package tree (like `examples/gallery`), use `vcs` with a
> local clone instead of `path`: a path repository symlinks `vendor/homeside/nativephp-ui` to the
> package root and NativePHP's build `rsync --copy-links` recurses into it.

## 2. Register the plugin

```bash
php artisan native:plugin:register homeside/nativephp-ui
php artisan native:plugin:list        # must list nativephp/mobile-ui AND homeside/nativephp-ui
php artisan native:plugin:validate    # only the expected "no bridge_functions" warning
```

If `native:plugin:register` says `NativeServiceProvider not found`, publish it first
(`php artisan vendor:publish --tag=nativephp-plugins-provider`) and never re-publish it with
`--force`: that wipes the other registered plugins.

## 3. Assets (fonts + licences)

```bash
php artisan homeside-ui:install-assets      # copies resources/fonts into the app, skips existing files
```

`mobile-ui`'s `copy_assets` hook packages `resources/fonts/*.ttf` into the Android APK
(`assets/fonts/`). `--force` overwrites existing files; by default nothing existing is touched.

## 4. Theme tokens

Nothing in the package writes `config/native-ui.php`. To get the HomeSide palette, merge the
exported tokens into that file yourself (existing keys win):

```php
use HomeSide\NativeUi\Support\Theme\NativeUiTheme;
use HomeSide\NativeUi\Support\Theme\ThemeMerger;

$proposal = ThemeMerger::merge(config('native-ui'), NativeUiTheme::config());
// review $proposal['merged'], $proposal['added'], $proposal['conflicts'] and write by hand
```

`php artisan homeside-ui:doctor` prints versions, plugin registration, registered components,
font presence and a theme diff summary without writing anything.

## 5. Use components

```blade
<native:hs-text text="Compra semanal" variant="title" />
<native:hs-badge label="Activo" tone="accent" dot />
<native:hs-field label="Producto" value="{{ $name }}" @value-changed="onName" />
```

Component docs: `docs/components/<tag>.md`. Events are intents (`pressed`, `value-changed`,
`toggle-requested`, `dismissed`, …) — the screen keeps the domain state.

## 6. Rebuild when native code changes

Level A components only need PHP/Blade. **Level B elements** (`hs-icon`, `hs-overlay-panel`) ship
Kotlin renderers: after changing or adding one, run the native build (`php artisan native:run
android`, or your app's build script). `native:plugin:validate` catches manifest mistakes before
the build.

## Troubleshooting

- **Icon renders the fallback glyph** — the name is not in the closed catalog
  (`design/icon-map.json`); unknown names resolve to `alert-circle`.
- **A native element uses the wrong palette after forcing a theme** — the mobile-ui elements read
  the native token store; push it in a live request (`\Native\Mobile\UI\Theme::merge([])`).
- **`vendor:publish --tag=nativephp-plugins-provider --force`** wipes registered plugins; re-register
  `nativephp/mobile-ui` and `homeside/nativephp-ui`.
- **iOS**: Level A components are portable EDGE; Level B elements (`hs-icon`, `hs-overlay-panel`)
  have no Swift renderer and render nothing there. Use `native:select` / `native:icon` as the
  documented fallbacks. iOS was never built or run in this release.
