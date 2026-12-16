# hs-dropdown

Trigger for the household/option switcher. The overlay panel is `hs-dropdown-menu` (see `docs/components/hs-dropdown-menu.md`).

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Navigation\Dropdown`. Introduced in 0.1.0 (UI-016).

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `label` | string | '' | trigger text |
| `icon` | string | users | trigger hs-icon |
| `options` | array of {id,label,icon?} | [] | malformed entries dropped |
| `value` | string | '' | selected option id (check mark) |
| `action-label` | string | '' | optional trailing action row |
| `expanded` | bool | false | controlled by the consumer; menu renders only when true |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `toggle-requested` | none | trigger press |

## States

collapsed, expanded with selected check, action row, malformed options dropped.

## Limitations

The trigger is just a pressable; pair it with `hs-dropdown-menu` rendered in a screen-level absolute overlay layer (a tall absolute child inside a small `stack` grows the stack in Compose, which pushed layout and overlapped the trigger in UI-016). The consumer owns `expanded` and closes on outside/back.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-016/shopping-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
