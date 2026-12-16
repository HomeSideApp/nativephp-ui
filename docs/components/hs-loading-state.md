# hs-loading-state

Spinner or skeleton with a textual label.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Feedback\LoadingState`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-loading-state ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | Loading… | visible label |
| `variant` | spinner|skeleton | spinner | unknown → spinner |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `none` | — | — |

## States

spinner, skeleton.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

—

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/feedback-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
