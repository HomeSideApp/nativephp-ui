# hs-shopping-list-card

Shopping list summary card with scope pill, progress pill and states.
Level A (EDGE), class `HomeSide\NativeUi\Components\Shopping\ShoppingListCard`. Introduced in 0.2.0 (UI-006).

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `list-id` | string | `''` | emitted back; empty id never emits |
| `title` | string | `''` | list name |
| `completed` | int | `0` | checked items |
| `total` | int | `0` | total items; `0` renders the empty state |
| `show-progress` | bool | `true` | `false` hides the whole progress block (for callers with no counts) |
| `scope-label` | string | `''` | e.g. Hogar / Personal (secondary pill) |
| `tint` | string | `''` | optional `#RRGGBB` dot; invalid hex is omitted |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `open-requested` | string listId | card press |
| `menu-requested` | string listId | long press or trailing menu button (`ref="menu-{{listId}}"`) |

## States

- empty (`total <= 0`): "Lista vacía" + 0 %.
- `show-progress=false`: no progress row nor bar (only title, scope and menu).
- complete (`completed >= total`): check icon + "Completada".
- in progress: "`completed` / `total` comprados" + percent.
- Progress uses the pill bar (secondary track, primary fill, percent width `w-[N%]`).

Long press is a distinct intent: on the emulator a long press reported only `menu-requested`
during the UI-006 check, no `open-requested` followed.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-030/shopping-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
