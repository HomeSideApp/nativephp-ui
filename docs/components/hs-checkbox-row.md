# hs-checkbox-row

Boolean row with a stable domain id.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Forms\CheckboxRow`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-checkbox-row ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `item-id` | string | '' | domain id emitted back |
| `label` | string | '' |  |
| `checked` | bool | false | controlled |
| `disabled` | bool | false | blocks events |
| `subtitle` | string | '' | supporting text |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `toggle-requested` | string id | never when disabled/unchanged/empty id |

## States

checked, unchecked, disabled, with subtitle.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

—

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/forms-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
