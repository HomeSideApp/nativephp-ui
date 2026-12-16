# hs-color-picker

Category colour swatches (application data, validated hex).

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Forms\ColorPicker`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-color-picker ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' |  |
| `colors` | array of {hex,label} | [] | invalid hex entries are dropped |
| `value` | string | '' | selected #RRGGBB |
| `columns` | int | 6 | swatches per row (1..8) |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `value-changed` | string hex | uppercase; never for the selected colour |

## States

selected/unselected, invalid entries dropped, invalid value selects nothing.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

The check mark over a swatch is white; it does not adapt to very light swatch colours.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/forms-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
