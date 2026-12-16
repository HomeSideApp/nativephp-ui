# hs-button

Primary action button. Without `icon` it uses `native:button`; with `icon` it composes `hs-icon` (Android-only).

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\Button`. Introduced in 0.1.0 (UI-005).

## Minimal example

```blade
<native:hs-button ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' | required; empty label never emits |
| `icon` | string | '' | hs-icon catalog name; unknown → `alert-circle` |
| `variant` | primary|secondary|ghost|destructive | primary | unknown → primary |
| `size` | sm|md | md | unknown → md |
| `disabled` | bool | false | no pressable, 50 % opacity |
| `busy` | bool | false | blocks press, renders disabled/loading |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `pressed` | none | once per press; never when disabled or busy |

## States

Variants, sizes, disabled, busy, with icon, invalid icon fallback.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone.

## Limitations

`icon` variant depends on hs-icon (no iOS renderer). Icon tint follows the variant.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-005/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
