# Architecture

Summary of the decisions recorded in `docs/adr/`.

## Two implementation levels in one package

- **Level A — EDGE composition.** `NativeComponent` subclasses with Blade views, registered from
  `HomeSideUiServiceProvider::boot()` through `ComponentRegistry::components()`. They compile to
  native views through EDGE; no Kotlin. Most of the catalog is Level A and stays portable to iOS.
- **Level B — native elements.** Element + Blade container + a Kotlin Compose renderer declared in
  `nativephp.json` (`android_renderer` only; no `ios_renderer` is declared until a Swift renderer
  exists). Used only where composition is not enough: `hs_icon` (closed Lucide catalog drawn with
  Canvas/PathParser) and `hs_overlay_panel` (zero-gap attached Compose `Popup`).

`hs-select-field` composes Level A rows inside `hs_overlay_panel`; `hs-date-field` renders its
calendar grid in PHP as Level A inside its popover.

## State and data flow

- Screens own domain state; components receive serialisable props and emit intent events
  (`pressed`, `value-changed`, `toggle-requested`, `dismissed`, `open-requested`, …). No
  closures, no Eloquent, no HTTP, no auth facades in `src/` (static rule test).
- Collections use stable domain keys. Local presentation state (calendar view month/year, popover
  open flag when the component is a leaf like the calendar) stays inside the component; the
  consumer still owns the value.
- `hs-overlay-panel` keeps Compose's echo-prevention pattern (`dismissed` remembered until
  `visible` changes) so a tap outside fires `@dismiss` once.

## Theme pipeline

`design/tokens.json` → `NativeUiTheme::config()` (mirrored by `config/homeside-ui.php` and tested)
→ consumer `config/native-ui.php` (merged non-destructively with `ThemeMerger`; existing keys win)
→ `mobile-ui` theme (`Theme::load/merge/pushToNative`) → PHP-resolved classes
(`bg-theme-*`, `text-theme-*`, `border-theme-*`) and the native token store read by mobile-ui
elements (inputs, toggle, checkbox, progress, popover). Icon tints are resolved in PHP to explicit
light/dark hex pairs (`IconTint::pair`) so they never depend on the native store. See
`docs/theming.md`.

## Assets

Fonts and licences ship under `resources/fonts`; `homeside-ui:install-assets` copies them into the
consumer's `resources/fonts` (idempotent, skips existing files), where mobile-ui's `copy_assets`
hook packages them into the APK. Icons are compiled into a Kotlin object generated from
`design/icon-map.json` (`scripts/build-icon-catalog.php`) — nothing is fetched at runtime and no
WebView is used anywhere.
