# hs-confirm-dialog

Diálogo de confirmación centrado (`hs-dialog`): icono + título + mensaje + footer separado con Cancelar y confirmar (destructivo o primario), según el mockup del kit.

Level A (EDGE composition), class `HomeSide\NativeUi\Components\Feedback\ConfirmDialog`. Introduced in 0.1.0 (UI-005; kit v2 in UI-015).

## Minimal example

```blade
<native:hs-confirm-dialog ... />
```

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `visible` | bool | false | controlled by the consumer |
| `title` | string | '' | required |
| `message` | string | '' |  |
| `confirm-label` | string | Confirmar |  |
| `cancel-label` | string | Cancelar |  |
| `destructive` | bool | true | destructive icon and confirm fill |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `confirmed` | none | confirm press |
| `dismissed` | none | cancel press or backdrop dismiss |

## States

visible/hidden, destructive and neutral, confirm and cancel.

## Accessibility and contrast

Text uses theme roles measured AA in both modes (`docs/theming.md`). Status is always carried by
text, not colour alone. No WebView is involved in any state; the package tree tests assert it.

## Limitations

Dismiss comes from `hs-dialog` (tap on scrim or back); Android only like the rest of the Level B containers.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64` (emulator, no physical device); `docs/captures/ui-015/feedback-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
