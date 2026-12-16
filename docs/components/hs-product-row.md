# hs-product-row

Horizontal variant of hs-product-tile with the same props and events.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Shopping\ProductRow`. Introduced in 0.1.0 (UI-016).

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `item-id` | string | '' | same as hs-product-tile |
| `title` | string | '' |  |
| `quantity-label` | string | '' |  |
| `icon` | string | shopping-basket |  |
| `image-source` | string | '' |  |
| `category-color` | string | '' | #RRGGBB |
| `checked` | bool | false |  |
| `pending` | bool | false |  |
| `failed` | bool | false |  |
| `disabled` | bool | false |  |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `toggle-requested` | string itemId | press |
| `edit-requested` | string itemId | long press |

## States

Same states as the tile, horizontal layout with a trailing indicator.

## Limitations

Extends `ProductTile`; same tint and state rules.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-016/shopping-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
