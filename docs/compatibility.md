# Compatibility matrix

Baseline fixed by UI-001 (ADR-005). Nothing is widened silently: a new column is a matrix
change with its own evidence.

## Baseline

| Item | Verified value | How it was verified |
| --- | --- | --- |
| PHP | `^8.5` (host 8.5.4) | `php -v`, `homeside-mobile/composer.json` |
| Laravel | `^13.0` (consumer lock `v13.43.0`) | `homeside-mobile/composer.lock` |
| `nativephp/mobile` | `^4.9` (lock 4.9.0) | `composer.lock`, `vendor/nativephp/mobile` |
| `nativephp/mobile-ui` | `^0.11` (lock 0.11.0) | `composer.lock`, `vendor/nativephp/mobile-ui` |
| Android min SDK | `android.min_version` in `nativephp.json` (manifest floor; scaffold default 21) | `PluginValidateCommand.php:187` |
| Android emulator | AVD `homeside`, `ANDROID_API=35`, `/dev/kvm` | `homeside-mobile/compose.yaml` |
| Android build | Docker `homeside-mobile-dev:latest` (JDK 17, SDK `/opt/android-sdk`) | `homeside-mobile/compose.yaml`, `scripts/android-build.sh` |
| Physical device | **not tested** in this phase | — |
| iOS | **not built, not tested** — contracts stay portable, no Swift renderer claimed | — |

iOS is out of scope for this phase. The manifest still carries `ios.min_version` because
`native:plugin:validate` rejects a manifest without it (`PluginValidateCommand.php:193`); that
is a version floor, not a support claim.

## How to read the states

- Android: `pending` / `validated` / `failed`. `validated` requires a real build plus a run on
  the emulator with captured evidence (screenshot, logcat, uiautomator where applicable).
- iOS: `pending` (EDGE composition — portable, untested) / `not implemented` (Level B element
  with a Kotlin-only renderer) / `experimental` / `validated`. Never `validated` without a real
  Apple build.
- "EDGE alternative" is the composition a consumer may use on a platform where the element is
  unavailable. It is never claimed as tested on iOS.

## Components

| Tag | Level | SDK tested | Android | iOS | EDGE alternative | Portability issue |
| --- | --- | --- | --- | --- | --- | --- |
| `hs-icon` | B (Kotlin renderer, closed Lucide catalog) | 4.9.0 / 0.11.0 | validated (emulator API 35) | not implemented | none complete: `native:icon` covers 28/84 Lucide names only | IOS-002 |
| `hs_overlay_panel` | B (Kotlin renderer, zero-gap attached Popup) | 4.9.0 / 0.11.0 | validated (emulator API 35) | not implemented | `native:popover` (8dp gap, 24dp radius) | IOS-002 |
| `hs-text` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:text` | — |
| `hs-button` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:button` | — |
| `hs-badge` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:badge` / `native:chip` | — |
| `hs-card` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:column` + `native:pressable` | — |
| `hs-icon-button` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:pressable` + `hs-icon` | IOS-002 (icon only) |
| `hs-section-header` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:row` + `native:text` | — |
| `hs-empty-state` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:column` + `hs-icon` | IOS-002 (icon only) |
| `hs-loading-state` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:activity-indicator` | — |
| `hs-error-state` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:column` + `native:button` | — |
| `hs-separator` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:divider` | — |
| `hs-progress` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:progress-bar` | — |
| `hs-search-bar` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:outlined-text-input` | — |
| `hs-segmented-tabs` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:tab-row` + `native:tab` | — |
| `hs-field` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:outlined-text-input` | — |
| `hs-select-field` | A + B (`hs_overlay_panel`) | 4.9.0 / 0.11.0 | validated (emulator API 35) | not implemented | `native:select` (Material, string options only) | IOS-002 |
| `hs-toggle` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:toggle` | — |
| `hs-checkbox-row` | A | 4.9.0 / 0.11.0 | pending | pending | `native:checkbox` | — |
| `hs-tag-chip` | A | 4.9.0 / 0.11.0 | pending | pending | `native:chip` | — |
| `hs-stepper` | A | 4.9.0 / 0.11.0 | pending | pending | `native:row` + `hs-icon-button` | IOS-002 (icon only) |
| `hs-wizard-stepper` | A | 4.9.0 / 0.11.0 | pending | pending | `native:row` + `hs-text` | — |
| `hs-bottom-actions` | A | 4.9.0 / 0.11.0 | pending | pending | `native:row` + `hs-button` | — |
| `hs-sheet-header` | A | 4.9.0 / 0.11.0 | pending | pending | `native:row` + `hs-icon-button` | IOS-002 (icon only) |
| `hs-confirm-dialog` | A | 4.9.0 / 0.11.0 | pending | pending | `native:modal` | — |
| `hs-image-preview` | A | 4.9.0 / 0.11.0 | pending | pending | `native:image` | — |
| `hs-attachment-row` | A | 4.9.0 / 0.11.0 | pending | pending | `native:row` + `hs-icon` | IOS-002 (icon only) |
| `hs-icon-picker` | A | 4.9.0 / 0.11.0 | pending | pending | `native:lazy-grid` + `hs-icon` | IOS-002 (icon only) |
| `hs-status-banner` | A | 4.9.0 / 0.11.0 | pending | pending | `native:row` + `hs-icon` | IOS-002 (icon only) |
| `hs-circular-progress` | A if a primitive covers it, else B | — | pending | pending | `native:progress-bar` | — |
| `hs-timer-display` | A/B per profile | — | pending | pending | `native:text` + `hs-progress` | — |
| `hs-bar-chart` | A/B per need | — | pending | pending | accessible data list + `hs-text` | — |
| `hs-product-tile` | A | 4.9.0 / 0.11.0 | pending | pending | `native:pressable` + `native:column` | — |
| `hs-product-row` | A | 4.9.0 / 0.11.0 | pending | pending | same as tile | — |
| `hs-category-header` | A | 4.9.0 / 0.11.0 | pending | pending | `native:pressable` + `native:row` | — |
| `hs-shopping-list-card` | A | 4.9.0 / 0.11.0 | pending | pending | `native:pressable` + `native:column` | — |
| `hs-recent-product-chip` | A | 4.9.0 / 0.11.0 | pending | pending | `native:chip` | — |
| `hs-recipe-card` | A | 4.9.0 / 0.11.0 | pending | pending | `native:pressable` + `native:image` | — |
| `hs-ingredient-row` | A | 4.9.0 / 0.11.0 | pending | pending | `native:checkbox` | — |
| `hs-recipe-step-card` | A | 4.9.0 / 0.11.0 | pending | pending | `native:column` + `hs-button` | — |
| `hs-expense-row` | A | 4.9.0 / 0.11.0 | pending | pending | `native:pressable` + `native:row` | — |
| `hs-balance-card` | A | 4.9.0 / 0.11.0 | pending | pending | `native:column` | — |
| `hs-split-person-row` | A | 4.9.0 / 0.11.0 | pending | pending | `native:row` + `hs-toggle` | — |
| `hs-household-card` | A | 4.9.0 / 0.11.0 | pending | pending | `native:pressable` + `native:image` | — |
| `hs-member-row` | A | 4.9.0 / 0.11.0 | pending | pending | `native:row` | — |
| `hs-setting-row` | A | 4.9.0 / 0.11.0 | pending | pending | `native:pressable` + `native:row` | — |
| `hs-invitation-row` | A | 4.9.0 / 0.11.0 | pending | pending | `native:row` + `hs-button` | — |

| `hs-toast` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:row` + `hs-icon` | — |
| `hs-confirm-dialog` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:modal` | — |
| `hs-checkbox-row` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:checkbox` | — |
| `hs-stepper` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:row` + `hs-icon-button` | — |
| `hs-color-picker` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:row` + `bg-[#hex]` | — |
| `hs-date-field` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:date-picker` | — |
| `hs-wizard-stepper` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:row` | — |
| `hs-accordion-header` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:pressable` + consumer panel | — |

| `hs-dropdown` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:pressable` | — |
| `hs-dropdown-menu` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | screen-level `absolute` overlay | — |
| `hs-recipe-card` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:image` + `native:column` | — |
| `hs-product-tile` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:pressable` + category tint | — |
| `hs-category-header` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:pressable` + `native:row` | — |
| `hs-shopping-list-card` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | `native:pressable` + pill bar | — |
| `hs-product-row` | A | 4.9.0 / 0.11.0 | validated (emulator API 35) | pending | same as tile | — |

Rows are updated by the task that delivers each component; a component may only be announced
once its row says `validated` for Android and the component doc carries the evidence.

## Evidence log

### hs-icon (UI-004)

- Commit `9ff383c`; SDK 4.9.0 / mobile-ui 0.11.0; emulator `homeside-mobile-emulator-1`, AVD
  `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (no physical device).
- Manifest: `hs_icon` → `cloud.homeside.plugins.ui.HsIconRenderer`, no `ios_renderer`,
  `element_events: []`; `native:plugin:validate` OK (only the expected "no bridge_functions"
  warning).
- Tests: package `phpunit` 31/31 (974 assertions), gallery `php artisan test` 11/11
  (90 assertions); Pint clean.
- Build `native:run android --no-tty` exit 0; `uiautomator` shows the 84-name catalog,
  fallback section and `content-desc="Fallback icon"`, no WebView; no FATAL in logcat.
- Capture: `docs/captures/ui-004/icons-android-light.png`.

### P0 foundation / forms / feedback / navigation (UI-005)

- Emulator `homeside-mobile-emulator-1`, AVD `homeside`, Android 15 / API 35,
  `sdk_gphone64_x86_64` (no physical device); build `native:run android --no-tty` exit 0.
- Package `phpunit`: 31/31 (974 assertions); gallery `php artisan test`: 23/23 (267 assertions);
  Pint clean; `homeside-ui:doctor` healthy (theme 65 kept / 0 missing / 0 differ).
- Device: `/gallery/foundation` (23 texts), `/gallery/forms` (16), `/gallery/feedback` (8),
  `/gallery/navigation` (11); uiautomator shows no `WebView` node in any screen; no FATAL in
  logcat. Captures: `docs/captures/ui-005/{foundation,forms,feedback,navigation}-android-light.png`.
- Component docs: `docs/components/hs-*.md` (15 files).
- Known limitations recorded per component: `hs-progress` has no `tone`; `hs-select-field`
  renders a controlled option list because `native:select` accepts only string options;
  `hs-field` shows errors as supporting text; `hs-button` with `icon` depends on `hs-icon`
  (Android only).

### Alerts/notifications + UI kit v2 (UI-015)

- Commit `cb6ba88` (+ fixes `cbf21b9`, `8a36bb9`); SDK 4.9.0 / mobile-ui 0.11.0; emulator
  `homeside-mobile-emulator-1`, Android 15 / API 35, `sdk_gphone64_x86_64` (no physical device).
- Icon catalog extended to 91 names (added `alert-triangle, bell, calendar, filter, minus,
  plus-circle, shopping-cart`); `HsIconCatalog.kt` regenerated.
- 8 new Level A components (`hs-toast, hs-confirm-dialog, hs-checkbox-row, hs-stepper,
  hs-color-picker, hs-date-field, hs-wizard-stepper, hs-accordion-header`) and kit alignment of
  existing ones (`hs-button` outline, `hs-badge` dot, `hs-card` icon/selected, `hs-icon-button`
  variant/shape, `hs-field` prefix/suffix/multiline, `hs-segmented-tabs` icons + surface style,
  `hs-search-bar` leading icon, `hs-empty-state` dashed card).
- Tests: package `phpunit` 31/31 (1012 assertions); gallery `php artisan test` 48/48
  (489 assertions); Pint clean; `native:run android --no-tty` exit 0.
- Device: `/gallery/alerts` renders the 4 toast tones, tap `Creado` spawns another toast
  (`Producto añadido` x2), dismiss content-desc x4, no WebView; `/gallery/foundation` shows
  outline button, FAB, badge dots, selected card with icon, accordion expands/collapses
  (panel hidden after toggle); `/gallery/forms` shows suffix `€`, multiline, checkbox row,
  stepper, colour swatches, date field (`Dec 16, 2026`); `/gallery/feedback` opens the confirm
  dialog (`¿Eliminar elemento?`, `Cancelar`, `Eliminar`); `/gallery/navigation` shows tab icons
  and the 5-pill wizard. No WebView node in any tree; no FATAL in logcat.
- Captures: `docs/captures/ui-015/{alerts,forms,foundation,confirm-dialog,navigation}-android-light.png`.
- Known deviations: no alpha modifiers on theme tokens (`bg-theme-*/20`, `ring-*`, `tabular-nums`
  are not parsed by `TailwindParser`), so warning/error toast borders use the full token colour;
  `hs-date-field` uses the system `native:date-picker` instead of the HTML calendar popover;
  accordion panels are consumer-rendered because EDGE rejects component slots.

### Shopping (UI-006)

- Commit on `develop`; emulator `homeside-mobile-emulator-1`, Android 15 / API 35 (no physical device).
- New components `hs-category-header`, `hs-shopping-list-card`; gallery `/gallery/shopping` rebuilt
  with lists, collapsible categories, product tiles (grid, stable keys by item id) and product
  rows (flat list), plus `hs-product-tile` long press.
- `/gallery/performance` (100 / 500 / 1000 synthetic products in `native:lazy-grid` and
  `native:list`); gallery tests cover 1000 items in both modes, stable-key reorder, insert/delete,
  single-intent long press; package phpunit 35/35, gallery 68/68.
- Device: collapsing a category removes its grid tiles (flat list keeps them); long press on a
  tile reports `edit-requested=huevos` as the final event (no toggle); `Performance · 1000` list
  renders. Captures: `docs/captures/ui-030/`.
- Benchmarks measured numbers (p50/p95, PSS, frame time) remain for UI-013.
