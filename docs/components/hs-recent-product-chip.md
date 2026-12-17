# hs-recent-product-chip

Compact neutral product chip for recents and category catalogues (fixed 76 height, centered content; shows image, catalog icon or the uppercase initial).
Level A (EDGE), class `HomeSide\NativeUi\Components\Shopping\RecentProductChip`. Introduced in 0.2.0 (UI-002).

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `product-id` | string | `''` | emitted back on `add-requested`; empty id never emits |
| `title` | string | `''` | product name |
| `image-source` | string | `''` | optional product image (falls back to the icon) |
| `icon` | string | `shopping-basket` | catalog icon name, resolved through the allowlist; empty string means no icon and the card shows the product initial |
| `category-color` | string | `''` | kept for compatibility; the chip is neutral (`bg-theme-secondary`) per the final design |
| `disabled` | bool | `false` | renders a static, dimmed chip and emits nothing |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `add-requested` | string productId | chip press (never emitted when disabled) |
