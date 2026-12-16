## homeside/nativephp-ui

Native design system and reusable EDGE components for NativePHP Mobile. **Android is the only
validated platform** (`nativephp/mobile` 4.9, `nativephp/mobile-ui` 0.11); iOS is pending /
not implemented per component — see `docs/compatibility.md`.

- 26 Level A EDGE composite components registered as `<native:hs-*>` tags.
- 2 Level B elements with Kotlin renderers: `hs-icon` (closed 91-name Lucide catalog, fallback
  `alert-circle`) and `hs-overlay-panel` (zero-gap attached floating panel used by the select).
- No WebView, no remote assets, no JS: never compose controls with `native:webview` and never
  fork `nativephp/mobile-ui`.

### Install in the host app

```bash
composer require homeside/nativephp-ui
php artisan native:plugin:register homeside/nativephp-ui
php artisan homeside-ui:install-assets      # fonts + licences into resources/fonts (idempotent)
php artisan homeside-ui:doctor              # read-only diagnosis
php artisan native:plugin:validate
```

`native:plugin:list` must show `nativephp/mobile-ui` and `homeside/nativephp-ui`.
Registering writes to `app/Providers/NativeServiceProvider::plugins()`; never run
`vendor:publish --tag=nativephp-plugins-provider --force` afterwards (it wipes plugins).

### Components (tags)

Foundation: `hs-text`, `hs-button` (primary|secondary|ghost|destructive|outline, optional `icon`),
`hs-badge` (tone + `dot`/`icon`), `hs-card` (`icon`, `selected`, `badge-label/tone/dot`, `body`,
`footer-start/end`), `hs-icon-button` (`variant`, `shape="circle"` for FAB), `hs-section-header`,
`hs-separator`, `hs-progress` (pill, `current`/`total`), `hs-accordion-header` (controlled; the
panel is rendered by the consumer with `@if ($expanded)`).
Feedback: `hs-empty-state`, `hs-loading-state`, `hs-error-state`, `hs-toast` (tones
success|deleted|warning|error|info + `action-label`), `hs-confirm-dialog` (visible/dismissed).
Forms: `hs-search-bar` (label above), `hs-field` (label above, prefix/suffix/multiline,
min-lines/max-lines), `hs-select-field` (trigger + floating attached panel; `expanded`,
`@toggle-requested`, `@value-changed(id)`, `@dismissed`), `hs-toggle`, `hs-checkbox-row`,
`hs-stepper` (clamped), `hs-color-picker` (validated hex swatches, primary ring), `hs-date-field`
(calendar popover with month/year picker: `expanded`, `view-year`, `view-month`,
`@toggle-requested`, `@dismissed`, `@value-changed(YYYY-MM-DD)`).
Navigation: `hs-segmented-tabs` (options may carry `icon`), `hs-wizard-stepper`
(`current-step` index, `allow-jump`), `hs-dropdown` (trigger) + `hs-dropdown-menu` (overlay).
Domain kits: `hs-recipe-card`, `hs-product-tile`, `hs-product-row` (category tint from
`category-color`, states checked/pending/failed/disabled, `@toggle-requested(id)`,
`@edit-requested(id)`).

### Contract rules when writing screens

- Components are **controlled**: the screen owns domain state (items, sync, permissions, timers),
  the component receives props and emits intent events — `pressed`, `value-changed`,
  `toggle-requested`, `edit-requested`, `open-requested`, `action-requested`, `dismissed`, …
- Blade props are kebab-case (`:item-id`, `:quantity-label`), PHP properties camelCase.
- Use stable keys by domain id (`key="product-{{ $item['id'] }}"`), never array positions.
- Do not bind both `@event` on the tag and an ancestor `#[On('event')]` for the same intent:
  `emit()` bubbles to both and would double-write.
- Labels/texts are passed already translated by the app; money uses integer minor units or
  preformatted text, never floats.
- EDGE has no component slots. Panels (accordion, menu rows) are composed by the consumer or
  passed as documented props.

### Theming

- `design/tokens.json` is the source of truth. The package never writes the host's
  `config/native-ui.php`: merge with `ThemeMerger::merge(config('native-ui'),
  NativeUiTheme::config())` (existing keys win) and review the diff.
- Role classes: `bg-theme-*`, `text-theme-*`, `border-theme-*`. Warning light is `#E5E3DF`, dark
  `#164641`; use `text-theme-destructive-text` for destructive text in dark.
- Parsed extras: `border`, `border-2`, `border-t-0`, `border-dashed`, `rounded-t-lg`,
  `rounded-b-lg`, `w-[57%]`, `opacity-50`, `shadow-sm/md/lg`, `dark:bg-[#hex]`, `bg-[#hex]`.
  NOT parsed: `bg-theme-*/20` alpha modifiers, `ring-*`, `tabular-nums`, `divide-y`,
  `overflow-hidden`.
- Fonts: `homeside-ui:install-assets` then mobile-ui's copy_assets hook packages them; use
  `<native:text font="nunitosans-bold">` etc.
- Native mobile-ui elements (inputs, toggle, checkbox, progress, popover) read the native token
  store; if the app forces a theme mode at runtime, push it in a live request with
  `\Native\Mobile\UI\Theme::merge([])`.

### Platform and rebuild notes

- Changing or adding a Level B element needs a native rebuild (`php artisan native:run android`),
  not just a PHP restart. Level A edits only need the view cache cleared.
- iOS: Level A composes portably but is untested there; `hs-icon` and `hs-overlay-panel` have no
  Swift renderer — use `native:icon` / `native:select` (string options, Material look) as the
  documented fallbacks on iOS.
- Gallery and evidence: `examples/gallery` (`/gallery`, `/gallery/tokens`, `/gallery/icons`,
  `/gallery/foundation`, `/gallery/forms`, `/gallery/feedback`, `/gallery/navigation`,
  `/gallery/alerts`, `/gallery/shopping`); per-tag docs in `docs/components/<tag>.md`.
