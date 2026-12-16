# hs-category-header

Collapsible shopping category header (title, item count, expanded state, optional category dot).
Level A (EDGE), class `HomeSide\NativeUi\Components\Shopping\CategoryHeader`. Introduced in 0.2.0 (UI-006).

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `category-id` | string | `''` | emitted back; empty id never emits |
| `title` | string | `''` | category label from the app |
| `count` | int | `0` | number of items shown next to the title |
| `expanded` | bool | `true` | consumer-owned; drives the chevron (down/right) |
| `tint` | string | `''` | optional `#RRGGBB` category dot; invalid hex is omitted |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `toggle-requested` | string categoryId | header press |

## States

expanded, collapsed, with/without tint, invalid tint (no dot). `count <= 0` hides the counter (no zero shown).

## Usage

```blade
<native:hs-category-header
    key="category-{{ $category['id'] }}"
    :category-id="$category['id']"
    :title="$category['title']"
    :count="$count"
    :expanded="$category['expanded']"
    :tint="$category['tint']"
    @toggle-requested="toggleCategory"
/>
@if ($category['expanded'])
    {-- product tiles for this category --}
@endif
```

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-030/shopping-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
