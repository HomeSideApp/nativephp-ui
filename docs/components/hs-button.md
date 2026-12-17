# hs-button

Primary action button. `outline` and the `icon` variant are EDGE composites (android-only icon); the rest uses `native:button`.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\Button`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-button ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' | required |
| `icon` | string | '' | hs-icon name; unknown → fallback |
| `variant` | primary|secondary|ghost|destructive|destructive-outline|outline|outline | primary | unknown → primary |
| `size` | sm|md | md | unknown → md |
| `disabled` | bool | false | no pressable, 50 % opacity |
| `busy` | bool | false | blocks press |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `pressed` | none | once per press; never when disabled/busy |

## States

Variants (incl. outline), sizes, disabled, busy, icon, invalid icon fallback.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Colour roles

The composite path (icon or outline variant) sets an explicit text and icon tone per variant:
`primary` → `on-primary`, `secondary` → `on-secondary`, `destructive` → `on-destructive`,
`outline` → `on-surface`, `ghost` → `primary`. This keeps contrast correct in light mode
(fixed in UI-016: the composite path previously left text without a theme tone).

## Limitations

`icon` and `outline` variants depend on hs-icon (Android only). Natural width (not stretched).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
