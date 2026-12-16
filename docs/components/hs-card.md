# hs-card

Generic surface card.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\Card`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-card ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `title` | string | '' | required |
| `subtitle` | string | '' | omitted when empty |
| `variant` | filled|outlined | filled | unknown → filled |
| `disabled` | bool | false | static text, 50 % opacity |
| `pressable` | bool | true | false renders static text |
| `icon` | string | '' | optional leading hs-icon |
| `selected` | bool | false | 2dp primary border |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `pressed` | none | only when enabled and pressable |

## States

filled, outlined, selected, with icon, title only, disabled.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

EDGE rejects slots: no arbitrary children. Disabled removes the pressable (native:pressable has no disabled prop).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
