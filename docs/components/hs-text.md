# hs-text

Typography scale entry point.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\Text`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-text ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `text` | string | '' | rendered verbatim |
| `variant` | display|headline|title|body|label|caption|code | body | unknown → body |
| `tone` | on-surface|on-surface-variant|on-background|primary|destructive-text | on-surface | unknown → on-surface |
| `max-lines` | int | 0 | 0 = unbounded |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `none` | — | — |

## States

All variants + unknown fallback + maxLines clipping.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

Compact sizes only; expanded 48 is not exposed yet.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
