# hs-badge

Compact textual status badge (never colour-only).

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\Badge`. Introduced in 0.1.0 (UI-005).

## Minimal example

```blade
<native:hs-badge ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' | visible text is the source of meaning |
| `tone` | neutral|accent|success|warning|info|destructive | neutral | unknown → neutral |
| `icon` | string | '' | optional hs-icon name |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `none` | — | — |

## States

All six tones + unknown tone fallback + optional icon.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone.

## Limitations

Icon uses hs-icon (Android).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-005/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
