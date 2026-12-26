# hs-icon

Closed-catalog vector icon. **Level B native element**: PHP `Element` + `NativeBladeComponent`
with an Android Kotlin renderer (Compose `Canvas` + `PathParser`). No iOS renderer exists.

Introduced in 0.1.0 (UI-004).

## Minimal example

```blade
<native:hs-icon name="home" size="24" tint="primary" />
<native:hs-icon name="trash-2" size="20" tint="#B42318" label="Eliminar" :decorative="false" />
```

## Props

| Prop (Blade) | Type | Default | Validation |
| --- | --- | --- | --- |
| `name` | string | `alert-circle` | allowlist of the 105 catalog names; unknown/empty → `alert-circle` |
| `size` | int (dp) | `24` | clamped to 12..64; non-numeric → 24 |
| `tint` | string | `on-surface` | `#RRGGBB` or theme role name; anything else → `on-surface` |
| `decorative` | bool | `true` | when true the icon is silent to screen readers |
| `label` | string | `''` | used as `contentDescription` only when `decorative=false` |

`tint` as a **role name** is resolved in PHP (`Support\Icon\IconTint::pair`) to an explicit
light + dark `#RRGGBB` pair read from the consumer theme (`config('native-ui.theme.light|dark.*')`,
kept in sync by `Theme::merge`, falling back to `design/tokens.json`); the wire carries `tint`
(light) and `dark_tint`, and the renderer picks by `isSystemInDarkTheme()`. Earlier revisions
resolved roles inside Kotlin from `LocalNativeUITheme`, which in a plugin renderer resolved to
mobile-ui's *fallback* palette (`primary #0F766E`, `on-secondary #FFFFFF`): icons painted in the
wrong colour (white icons on light buttons). Fixed in UI-017; the native palette is no longer
used for icon tints.

## Events

None. Icons never emit; put an icon inside `hs-icon-button` or `hs-button` for interaction.

## Geometry and licensing

- `design/icon-map.json`: 105 names from **lucide-static 1.92.0** (ISC) (84 from the first references + 7 added by the kit v2 / alerts designs: `alert-triangle, bell, calendar, filter, minus, plus-circle, shopping-cart` + `phone` + 13 added by the inventory/storage designs: `archive, arrow-right-left, boxes, file-text, history, layers, map-pin, package, printer, qr-code, scan-line, tag, undo-2`), viewBox `0 0 24 24`,
  stroke-width 2, round caps and joins, fill none. All shapes were converted to path `d` data.
- `resources/icons/LICENSE-lucide.txt` ships the ISC licence.
- `scripts/build-icon-catalog.php` deterministically generates
  `resources/android/HsIconCatalog.kt` from the JSON; the Android build never parses JSON at
  runtime and never receives raw SVG/XML or a remote URL.
- The renderer caches parsed `Path` geometry per icon in an `LruCache` (48 entries), so
  recomposition does not re-parse.
- Size is applied with `Modifier.requiredSize(sizeDp)` (UI-016), so parent constraints can
  never shrink the requested icon size; measured on the emulator: 16→35 px, 20→44 px,
  24→53 px, 32→75 px.

## Accessibility

- `decorative=true` (default) or blank label → `clearAndSetSemantics {}` (silent).
- `decorative=false` with a label → `contentDescription = label` (verified on device:
  `content-desc="Fallback icon"`).

## States tested on device

sizes 16/20/24/32, tint role (`primary`, `on-surface`, `on-surface-variant`) and hex
(`#B42318`), invalid name and empty name → `alert-circle` fallback, `decorative=false` + label.

## Limitations

- iOS: **not implemented** (no `ios_renderer` is declared; the manifest is Android-only). A
  consumer that needs an icon on iOS must use `native:icon` (Material/SF names, covers 28 of
  the 84 names) or plain text; iOS was never built or run.
- 105 names only; a new icon requires adding geometry to `design/icon-map.json` and re-running
  the generator (rebuild gate).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64`; `docs/captures/ui-004/icons-android-light.png` |
| iOS | not implemented | no renderer, not built |

## Verified on device (UI-004)

- `/gallery/icons` renders the fallback section, the four sizes and the catalog (84 names at the time of UI-004).
- `uiautomator dump`: 18 text nodes, `content-desc="Fallback icon"`, no `WebView` node.
- `adb logcat`: no `FATAL`/`AndroidRuntime` crash for the app.
- EDGE tree test: wire props validated (`name` → `alert-circle` for `not-a-real-icon`, size 16
  and 32, tint `#B42318`, `decorative=false`).
