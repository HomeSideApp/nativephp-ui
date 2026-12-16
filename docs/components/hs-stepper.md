# hs-stepper

Clamped numeric stepper (quantities, servings).

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Forms\Stepper`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-stepper ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `value` | int | 0 | controlled |
| `min` | int | 0 | lower bound |
| `max` | int | 99 | upper bound |
| `step` | int | 1 | abs() used |
| `disabled` | bool | false | static at 50 % opacity |
| `label` | string | '' | optional leading label |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `value-changed` | int | only when the clamped value changes |

## States

min/max clamped, disabled, at-bound (button disappears).

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

—

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/forms-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
