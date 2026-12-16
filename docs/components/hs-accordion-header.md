# hs-accordion-header

Controlled collapsible section header (settings groups).

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Foundation\AccordionHeader`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-accordion-header ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `title` | string | '' | required |
| `icon` | string | '' | optional hs-icon |
| `count` | string | '' | optional trailing count |
| `expanded` | bool | false | drives chevron + background |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `toggle-requested` | none | always on press |

## States

expanded / collapsed, with icon and count.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Layout

The header is compact (`px-3 py-3`, no own radius or background collapsed; `bg-theme-secondary` expanded) so the consumer can group several headers inside one bordered card with `gap-0` and a `border-t` panel, matching the kit design.

## Limitations

EDGE rejects slots: the panel is rendered by the consumer (`@if ($expanded)`) right after the header.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/foundation-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
