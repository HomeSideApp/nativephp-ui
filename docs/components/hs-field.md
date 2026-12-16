# hs-field

Labelled text input.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Forms\Field`. Introduced in 0.1.0 (UI-005).

## Minimal example

```blade
<native:hs-field ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' |  |
| `value` | string | '' | controlled by the consumer |
| `placeholder` | string | '' |  |
| `error` | string | '' | passed as supporting text |
| `disabled` | bool | false | blocks events |
| `keyboard` | text|email|numeric|phone | text | unknown → text |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `value-changed` | string | native change |
| `submitted` | string | native submit |

## States

default, error (supporting text), disabled, keyboard types.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone.

## Limitations

The error is rendered as supporting text; no coloured error border (the native input has no verified error prop).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-005/forms-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
