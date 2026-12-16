# hs-dropdown

Trigger with a controlled overlay menu (household switcher).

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
| `select-requested` | string id | option press |
| `action-requested` | none | action row press |

## States

collapsed, expanded with selected check, action row, malformed options dropped.

## Limitations

Rendered on `native:stack` with an absolutely positioned menu (`absolute top-[52] left-0 w-[260]`); it overlays content instead of pushing layout. The menu does not close on outside tap by itself: the consumer owns `expanded` (dim/backdrop or a screen-level tap can close it).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-016/shopping-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
