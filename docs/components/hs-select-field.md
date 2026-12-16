# hs-select-field

Single choice from `[{id, label}]` options as a controlled option list.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Forms\SelectField`. Introduced in 0.1.0 (UI-005).

## Minimal example

```blade
<native:hs-select-field ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' |  |
| `options` | array of {id,label} | [] | malformed entries are dropped |
| `value` | string | '' | selected option id |
| `error` | string | '' | shown under the list |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `value-changed` | string id | never for the already selected option |

## States

selected, unselected, error, malformed options dropped.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone.

## Limitations

mobile-ui `native:select` only accepts a list of strings (`Select.php options()`), so id != label cannot be represented; this component renders a radio-style list instead.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-005/forms-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
