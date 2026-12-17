# hs-field

Labelled text input. The label is rendered above the native input in dark semibold text (reference look); the native field only carries value/placeholder.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Forms\Field`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-field ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' |  |
| `value` | string | '' | controlled |
| `placeholder` | string | '' |  |
| `error` | string | '' | supporting text |
| `disabled` | bool | false | blocks events |
| `keyboard` | text|email|numeric|decimal|phone | text | unknown → text |
| `prefix` | string | '' | leading text (e.g. currency) |
| `suffix` | string | '' | trailing text (e.g. €) |
| `multiline` | bool | false | textarea-like input |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `value-changed` | string | native change |
| `submitted` | string | native submit |

## States

default, error, disabled, keyboard, suffix, multiline.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

Error is supporting text (no coloured border).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/forms-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
