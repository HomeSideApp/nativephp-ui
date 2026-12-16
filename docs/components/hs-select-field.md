# hs-select-field

Trigger field with an attached **floating** option panel (full width, no gap, squared joint) built on the package's `hs_overlay_panel` Level B element, matching the HomeSide select prototype.
Level A (EDGE), class `HomeSide\NativeUi\Components\Forms\SelectField`. Introduced in 0.1.0 (UI-005); reworked to the prototype in UI-020.

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | `''` | label above the field (dark semibold) |
| `options` | array of {id,label} | `[]` | malformed entries dropped |
| `value` | string | `''` | selected option id (shown in the trigger + highlight + check) |
| `placeholder` | string | `Seleccionar` | shown when no option is selected |
| `error` | string | `''` | destructive text below the field |
| `expanded` | bool | `false` | controlled by the consumer; opens the popover menu |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `toggle-requested` | none | trigger press |
| `value-changed` | string id | option press (not for the already selected option) |
| `dismissed` | none | outside tap on the popover |

## Layout

Trigger = rounded field (`border-theme-outline-variant bg-theme-background`) with the selected label or
placeholder and a chevron; the menu is a `native:popover` (`placement="bottom"`) anchored to the field, so
it overlays content instead of pushing layout. The trigger and the popover live in a `gap-0` wrapper so the menu sits right below the field (the popover adds its own 8dp gap). The popover surface comes from mobile-ui (24dp radius,
surface colour, shadow, outline-variant border); option rows use `py-2 px-3`, selected = `bg-theme-secondary`
+ primary text + check icon.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-027/select-floating-android-light.png` |
| iOS | not implemented | composes `hs_overlay_panel`, which has no Swift renderer; use `native:select` or an inline list on iOS |
