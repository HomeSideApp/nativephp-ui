# hs-dropdown-menu

Overlay menu panel for `hs-dropdown` (options with selected check + optional action row).
Level A (EDGE), class `HomeSide\NativeUi\Components\Navigation\DropdownMenu`. Introduced in 0.1.0 (UI-016).

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `options` | array of {id,label,icon?} | `[]` | malformed entries dropped |
| `value` | string | `''` | selected option id (check + highlight) |
| `action-label` | string | `''` | optional trailing action row |
| `expanded` | bool | `false` | renders nothing when false |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `select-requested` | string id | option press |
| `action-requested` | none | action row press (only with action-label) |

## Usage

Render the menu in the screen's own absolute overlay layer so it floats above content:

```blade
<native:stack class="w-full h-full">
    <native:column class="w-full h-full">…screen content with <native:hs-dropdown …/>…</native:column>
    @if ($open)
        <native:column class="absolute top-[112] left-4 w-[260]">
            <native:hs-dropdown-menu :options="$options" :value="$value" action-label="Crear nuevo hogar" :expanded="true"
                @select-requested="select" @action-requested="create" />
        </native:column>
    @endif
</native:stack>
```

## Limitations

EDGE rejects slots and a tall absolute child inside a small `stack` expands that stack, so the
menu cannot be self-contained inside `hs-dropdown`; the screen owns `expanded` (closing on
outside tap is the consumer's responsibility).

## Platform availability

| Platform | State | Evidence |
| --- | --- | --- |
| Android | validated (emulator API 35) | AVD `homeside`, Android 15 / API 35, `sdk_gphone64_x86_64`; `docs/captures/ui-016/shopping-dropdown-android-light.png` |
| iOS | pending | EDGE composition is portable, never built or run |
