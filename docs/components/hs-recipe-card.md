# hs-recipe-card

Media card: image (or placeholder), difficulty badge, description and a meta row of icon + label pairs.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Recipes\RecipeCard`. Introduced in 0.1.0 (UI-016).

## Props
recipeId, title, imageSource, imageAlt, badgeLabel, badgeTone, body, statusLabel, statusIcon, meta ([{icon, label}])

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `recipe-id` | string | '' | emitted back; empty id never emits |
| `title` | string | '' | required |
| `image-source` | string | '' | absolute path/URL supplied by the app; empty → placeholder with icon |
| `image-alt` | string | '' | accessibility text for the image |
| `badge-label` | string | '' | difficulty/status pill |
| `badge-tone` | neutral|accent|success|warning|info|destructive | accent | unknown → accent |
| `body` | string | '' | description |
| `meta` | array of {icon,label} | [] | entries without label are dropped; icon is a hs-icon name |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `open-requested` | string recipeId | card press |

## States

with image, without image (placeholder), badge, long meta row, malformed meta dropped.

## Limitations

Images come from the consumer (file path/URL); the package never downloads. No long-press menu in the design so `menu-requested` from the plan is not implemented.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-016/shopping-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
