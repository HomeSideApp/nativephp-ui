# hs-date-field

Calendar date picker: trigger field + quick **Hoy** button + overlay calendar (`native:popover`),
matching the HomeSide datepicker prototype. Level A (EDGE), class `HomeSide\NativeUi\Components\Forms\DateField`.

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | `''` | label above the field |
| `value` | string | `''` | `YYYY-MM-DD`; displayed as `16 dic 2026` |
| `placeholder` | string | `Seleccionar fecha` | shown when value is empty |
| `min` | string | `''` | `YYYY-MM-DD`; earlier days become disabled |
| `max` | string | `''` | `YYYY-MM-DD`; later days become disabled |
| `expanded` | bool | `false` | controlled by the consumer; opens the calendar |
| `view-year` | int | current year | month being displayed in the calendar |
| `view-month` | int | current month | 1..12 |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `toggle-requested` | none | trigger press |
| `dismissed` | none | outside tap, **Listo** (grid mode), or after Hoy/Ayer |
| `value-changed` | string `YYYY-MM-DD` | day press, quick **Hoy**, footer **Hoy/Ayer** |

## Calendar

Header shows `‹ Mes Año ›`; tapping the month-year label toggles the **month/year picker** (two scrollable lists,
currently selected in primary). Picking a month or year keeps the picker open (view state is local presentation
state, `view-year`/`view-month` are only the initial view); the footer button becomes **Ver días** and returns to
the grid of that month/year without closing. Prev/next arrows wrap the year.
Monday-first 7-column grid computed in PHP for `view-year`/`view-month`; selected day = primary fill,
today = secondary fill + primary text, disabled = 40 % opacity; weekday row `L M X J V S D`; footer with
Hoy / Ayer (secondary) and Listo (primary). The calendar is a `native:popover` (`placement="bottom"`)
so it overlays the form instead of pushing layout.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-023/datepicker-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
