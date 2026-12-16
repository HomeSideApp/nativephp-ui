# Upstream request: let `native:select` host custom option rows / styling (mobile-ui 0.11.0)

Status: **proposal**, not filed yet (repository is local only; filing needs a network decision).

## Why

`hs-select-field` needs the HomeSide select look: field trigger with the label above it, attached
floating panel with a square joint (`corner-top = 0`), rounded bottom corners, selected option
highlighted with a check, and options carrying `{id, label}` pairs. `native:select` exists and
already floats natively, but it cannot be restyled without touching vendor:

- `mobile-ui/resources/android/SelectRenderer.kt:76-105` hardcodes a Material `OutlinedTextField`
  (floating label, Material shape, Material trailing icon) with colours read only from
  `NativeUITheme`.
- `SelectRenderer.kt:108-121` hardcodes `ExposedDropdownMenu` + plain `DropdownMenuItem`s: no
  selected highlight, no check, Material container/elevation/radius.
- `mobile-ui/src/Elements/Select.php:86-90` casts options with `array_map('strval', …)`, so only
  `list<string>` is accepted — no `{id, label}` pairs.
- The helpers the renderer uses (`nuiA11y`, `KeyboardFocusPolicy.dismissForInteractiveTap`) are
  `internal` (`TextInputShared.kt:753`), so a plugin cannot reuse them.

## Minimal reproduction of the gap

```blade
<native:select
    label="Categoría"
    :options="['Lácteos', 'Frutas']"
    value="Lácteos"
    @change="onCategory"
/>
```

Renders the Material outlined field + Material menu (see `docs/captures/ui-028/native-select-open.png`),
not the prototype in `docs/captures/ui-023/select-android-light.png`.

## What would unblock it (any one)

1. `select` accepts children (`self_closing` false) used as the option rows / menu body, keeping
   the anchored popup machinery and `on_change` callback; or
2. style props on the element (`shape`, `menu-radius`, `menu-gap`, selected-item colour), or
3. a documented public "anchored menu" primitive (anchor + open popup, gap/radius parameters) that
   plugins can compose with their own trigger — our `hs_overlay_panel` would then be replaced by
   the stock primitive.

## Interim solution (this package)

`hs-select-field` composes the package's Level B `hs_overlay_panel` (Compose `Popup` with a custom
`PopupPositionProvider`, zero gap, anchor width, configurable radii) plus an EDGE trigger/options;
documented in `docs/components/hs-overlay-panel.md`. `native:select` stays documented as the iOS
fallback (Material look, string options).
