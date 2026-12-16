# hs-card

Generic surface card. Level A (EDGE composition), class
`HomeSide\NativeUi\Components\Foundation\Card`, view
`homeside-ui::components.foundation.card`.

Introduced in 0.1.0 (UI-002).

## Minimal example

```blade
<native:hs-card
    title="Productos"
    subtitle="Pendiente de sincronizar"
    variant="outlined"
    @pressed="onCardPressed"
/>
```

## Props

| Prop (Blade) | Property (PHP) | Type | Default | Notes |
| --- | --- | --- | --- | --- |
| `title` | `$title` | string | `''` | required; visible title |
| `subtitle` | `$subtitle` | string | `''` | omitted from the tree when empty |
| `variant` | `$variant` | `filled` \| `outlined` | `filled` | unknown values fall back to `filled` |
| `disabled` | `$disabled` | bool | `false` | renders static text (no pressable) with 50 % opacity |
| `pressable` | `$pressable` | bool | `true` | when false the card renders static text too |

`disabled` and `pressable` are logical props: EDGE's `native:pressable` has no `disabled`
prop (verified in `nativephp/mobile` 4.9.0 `Edge/Elements/Pressable.php`), so the component
removes the pressable entirely instead of faking a disabled state.

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `pressed` | none | only when not disabled and pressable; bound as `@pressed="method"` on the tag |

`Card::requestPress()` guards the emit as well, so a direct call cannot emit while disabled.
Do not bind both `@pressed` and an ancestor `#[On('pressed')]` for the same intent: `emit()`
bubbles to both and would double-write.

## States

normal, outlined, title-only, disabled (static). Selected/focused/pressed visuals are
delegated to `native:pressable` and the device.

## Accessibility

- The disabled card is not pressable at all (no pressable in the wire tree) and is rendered at
  50 % opacity.
- Text uses theme roles `text-theme-on-surface` / `text-theme-on-surface-variant`
  (measured AA in both modes, see `docs/theming.md`).

## Limitations

- EDGE rejects component slots (`ComponentSlotNotSupportedException`), so the card takes
  `title`/`subtitle` only; arbitrary children are not supported.
- No hover state by design; hover is never required on mobile.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64`; screenshot `docs/captures/ui-002/gallery-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |

## Verified on device (UI-002)

- Gallery renders the four card states; tapping `Filled card` shows
  `Last event: hs-card: pressed (1)` (exactly one emit).
- Tapping `Disabled card` leaves the counter at 1 (no pressable).
- Wire tree has 3 pressables for 4 cards (asserted in
  `examples/gallery/tests/Feature/GalleryScreenTest.php`).
