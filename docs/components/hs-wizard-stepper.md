# hs-wizard-stepper

Multi-step progress pills.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Navigation\WizardStepper`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-wizard-stepper ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `steps` | array of {id,label} | [] | malformed entries dropped |
| `current-step` | int | 0 | 0-based index |
| `allow-jump` | bool | false | past/future steps become pressable |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `step-requested` | string id | only when allow-jump and not the current step |

## States

current, upcoming, jumpable, non-jumpable.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

No completed check glyph; current vs upcoming is colour + the label itself.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/navigation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
