# hs-badge

Compact textual status badge (never colour-only).

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\Badge`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-badge ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' | visible text |
| `tone` | neutral|accent|success|warning|info|destructive | neutral | unknown → neutral |
| `icon` | string | '' | optional hs-icon name |
| `dot` | bool | false | leading status dot coloured from the tone |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `none` | — | — |

## States

All tones + unknown fallback + icon + dot.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

Dot/icon are decorative; meaning is always in the label.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
