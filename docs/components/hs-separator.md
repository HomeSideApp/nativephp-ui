# hs-separator

Thin divider.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\Separator`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-separator ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `tone` | default|strong | default | strong uses outline |
| `inset` | bool | false | horizontal padding |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `none` | — | — |

## States

default, strong, inset.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

—

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
