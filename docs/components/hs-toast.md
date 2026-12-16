# hs-toast

Transient status card matching the "Alertas y notificaciones" design.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Feedback\Toast`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-toast ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `tone` | success|deleted|warning|error|info | info | unknown → info |
| `title` | string | '' | required |
| `description` | string | '' | secondary line |
| `action-label` | string | '' | inline action pill (Deshacer / Reintentar) |
| `dismissible` | bool | true | renders the close affordance |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `action-requested` | none | only with action-label |
| `dismissed` | none | only when dismissible |

## States

4 tones + info, action, dismissible, unknown tone fallback.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

No translucent alpha on theme tokens (`bg-theme-*/20` is not parsed by TailwindParser): warning/error borders use the full token colour instead of the /40 alpha of the HTML. Expiry/timers are the consumer's job (ADR-002).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/alerts-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
