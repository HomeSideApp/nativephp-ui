# hs-search-bar

Search input with clear affordance.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Forms\SearchBar`. Introduced in 0.1.0 (UI-005).

## Minimal example

```blade
<native:hs-search-bar ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `value` | string | '' |  |
| `placeholder` | string | Buscar |  |
| `loading` | bool | false | shows an activity indicator |
| `enabled` | bool | true | when false the input is disabled and emits nothing |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `value-changed` | string | native change |
| `submitted` | string | native submit |
| `cleared` | none | clear pressable when value is not empty |

## States

empty, with value + clear, disabled, loading.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone.

## Limitations

Uses `native:outlined-text-input`; clear affordance is a pressable with hs-icon (Android).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-005/forms-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
