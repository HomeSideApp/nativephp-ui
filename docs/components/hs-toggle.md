# hs-toggle

Boolean switch with label.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Forms\Toggle`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-toggle ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' |  |
| `value` | bool | false | controlled |
| `disabled` | bool | false | blocks events |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `value-changed` | bool | never when disabled or unchanged |

## States

off, on, disabled.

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
