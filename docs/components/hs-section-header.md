# hs-section-header

Section title with optional subtitle and action.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\SectionHeader`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-section-header ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `title` | string | '' |  |
| `subtitle` | string | '' | omitted when empty |
| `action-label` | string | '' | ghost button when set |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `action-requested` | none | only with action-label |

## States

with/without subtitle, with/without action.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

—

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
