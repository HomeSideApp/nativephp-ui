# hs-section-header

Section title with optional subtitle and action.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\SectionHeader`. Introduced in 0.1.0 (UI-005).

## Minimal example

```blade
<native:hs-section-header ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `title` | string | '' |  |
| `subtitle` | string | '' | omitted when empty |
| `action-label` | string | '' | renders a ghost button when set |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `action-requested` | none | only when action-label is set |

## States

With/without subtitle, with/without action.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone.

## Limitations

—

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-005/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
