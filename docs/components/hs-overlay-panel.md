# hs_overlay_panel

Level B container that floats its children **attached** to its own anchor box: zero gap, width =
anchor width, configurable corner radii. Created to solve what `native:popover` cannot (it always
adds an 8dp gap and a fixed 24dp radius from the vendor surface) while keeping the panel out of
the layout flow.

Element `HomeSide\NativeUi\Elements\OverlayPanel`, Blade `HomeSide\NativeUi\Blade\OverlayPanel`,
Kotlin renderer `cloud.homeside.plugins.ui.OverlayPanelRenderer` (Android only).

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `visible` | bool | `false` | renders the popup when true |
| `corner-top` | int (dp) | `0` | top corner radius (0 = square joint) |
| `corner-bottom` | int (dp) | `12` | bottom corner radius |
| `@dismiss` | event | — | fires when the person taps outside (Compose `Popup` dismiss → `on_dismiss`) |

## How it works

The renderer draws an empty full-width `Box` (height 0) as anchor, records its width with
`onSizeChanged`, and when visible opens a Compose `Popup` with a custom `PopupPositionProvider`
that places the surface at `(anchorBounds.left, anchorBounds.bottom)` clamped into the window —
no gap. The surface uses the active mobile-ui theme (`NativeUITheme.light/dark`: surface colour,
outline-variant border, 6dp shadow) and its children are rendered with the core `RenderNode`, so
any EDGE element (pressables, text, icons) works inside.

## Limitations

- Android only: no Swift renderer exists, so on iOS the panel renders nothing. Consumers that need
  a dropdown on iOS should use `native:select` from mobile-ui (Material exposed dropdown) or a
  plain inline list; iOS was never built or run.
- No automatic max height / scrolling: with many children the popup clamps to the window bottom
  (tall lists should wrap their children in a `scroll-view`).
- The panel is a container: `self_closing: false` in `nativephp.json`, `$isSelfClosing = false` in
  the Blade component.

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64`; `docs/captures/ui-027/select-floating-android-light.png` |
| iOS | not implemented | no Swift renderer |
