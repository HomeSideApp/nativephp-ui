# hs-progress

Determinate pill progress bar with safe maths (8dp rounded track in the secondary token, rounded primary fill, percent width via `w-[N%]`).

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\Progress`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-progress ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `current` | int | 0 | clamped 0..total |
| `total` | int | 0 | <= 0 yields 0 |
| `label` | string | '' | optional caption |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `none` | — | — |

## States

0/0, 5/10, 20/10 clamped.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

No `tone` prop: uses theme primary.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
