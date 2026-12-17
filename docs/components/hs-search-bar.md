# hs-search-bar

Search input with clear affordance and leading search icon.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Forms\SearchBar`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-search-bar ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `value` | string | '' |  |
| `placeholder` | string | Buscar |  |
| `loading` | bool | false | activity indicator |
| `compact` | bool | `false` | compact 44dp chrome with `bare-text-input` (quick-add / lists design) |
| `icon` | string | `search` | native leading icon name (e.g. `plus` for quick-add) |
| `enabled` | bool | true | disabled input, emits nothing |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `value-changed` | string | native change |
| `submitted` | string | native submit |
| `cleared` | none | clear pressable when value set |

## States

empty, with value + clear, disabled, loading.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

Leading icon uses native `leading-icon="search"` (Material/SF name), not hs-icon.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/forms-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
