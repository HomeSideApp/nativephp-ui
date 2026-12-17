# hs-product-tile

Shopping product tile with soft category tint (light + dark), state indicator and stable domain id.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Shopping\ProductTile`. Introduced in 0.1.0 (UI-016).

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `item-id` | string | '' | emitted back; empty id never emits |
| `title` | string | '' |  |
| `quantity-label` | string | '' | e.g. 6 ud |
| `icon` | string | shopping-basket | hs-icon name |
| `image-source` | string | '' | optional app-provided image (w-10 h-10 cover) |
| `category-color` | string | '' | #RRGGBB application data; invalid/missing → semantic fallback tint |
| `checked` | bool | false | 2dp primary border + check indicator |
| `pending` | bool | false | clock indicator |
| `failed` | bool | false | 2dp destructive border + alert indicator |
| `disabled` | bool | false | static, 50 % opacity, no events |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `toggle-requested` | string itemId | press |
| `edit-requested` | string itemId | long press |

## States

checked, pending, failed, disabled, invalid colour fallback, image or icon fallback.

## Limitations

Tint is computed per mode with CategoryColor (light + dark companions). Long press and press are distinct intents; if a device fires both, the consumer receives both events and must debounce (documented, unchanged from ADR-002).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-016/shopping-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |

## Fallback

With no `image-source` and an empty `icon`, the tile shows the uppercase initial of `title` (custom products).
