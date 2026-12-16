# hs-error-state

Blocking error message with optional retry.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Feedback\ErrorState`. Introduced in 0.1.0 (UI-005).

## Minimal example

```blade
<native:hs-error-state ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `title` | string | Algo salió mal |  |
| `message` | string | '' |  |
| `retry-label` | string | '' | renders a secondary button when set |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `retry-requested` | none | only when retry-label is set |

## States

With retry, without retry.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone.

## Limitations

Icon uses hs-icon (Android). Default title is Spanish; consumers should pass translated text.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-005/feedback-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
