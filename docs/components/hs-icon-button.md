# hs-icon-button

Icon-only button; `label` is mandatory for accessibility.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\IconButton`. Introduced in 0.1.0 (UI-005).

## Minimal example

```blade
<native:hs-icon-button ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `icon` | string | alert-circle | hs-icon catalog name |
| `label` | string | '' | required a11y label; empty label renders inert |
| `size` | sm|md | md | icon 20/24 dp |
| `disabled` | bool | false | no pressable, 50 % opacity |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `pressed` | none | never when disabled or label empty |

## States

md/sm, disabled, unlabelled (inert).

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone.

## Limitations

Depends on hs-icon (Android only). The bare `native:pressable` has no disabled prop, so the disabled state removes the pressable.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-005/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
