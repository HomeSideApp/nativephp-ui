# hs-segmented-tabs

Two-or-more way switcher with optional icons.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Navigation\SegmentedTabs`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-segmented-tabs ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `options` | array of {id,label,icon?} | [] | malformed entries dropped; icon is a hs-icon name |
| `value` | string | '' | selected id |
| `enabled` | bool | true | when false nothing is pressable |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `value-changed` | string id | never for the selected option |

## States

selected (surface + border), unselected, disabled, icons.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

Option icons use hs-icon (Android).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/navigation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
