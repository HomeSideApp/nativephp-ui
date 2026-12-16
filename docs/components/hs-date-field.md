# hs-date-field

Native date picker field.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Forms\DateField`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-date-field ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' |  |
| `value` | string | '' | YYYY-MM-DD or empty |
| `placeholder` | string | '' |  |
| `min` | string | '' |  |
| `max` | string | '' |  |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `value-changed` | string | when the native picker changes |

## States

empty, selected, min/max bounds.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

Uses native:date-picker (system picker), not the HTML calendar popover; interaction happens in the native dialog.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/forms-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
