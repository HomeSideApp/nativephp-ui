# hs-dialog

Contenedor Level B: presenta sus hijos en una **tarjeta centrada sobre un scrim oscurecido**
(diseño del kit: Modal de "Editar lista" y confirmación de eliminación).

Element `HomeSide\NativeUi\Elements\Dialog`, Blade `HomeSide\NativeUi\Blade\Dialog`,
Kotlin renderer `cloud.homeside.plugins.ui.DialogRenderer` (Android only).

## Props

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `visible` | bool | `false` | muestra el diálogo cuando es true |
| `dismissible` | bool | `true` | permite cerrar tocando afuera o con atrás |
| `corner-radius` | int (dp) | `16` | radio de la tarjeta (0–32) |
| `scrim-opacity` | int (0–100) | `50` | opacidad del velo negro detrás |
| `@dismiss` | event | — | se emite al tocar afuera o atrás |

## Uso

```blade
<native:hs-dialog :visible="$open" @dismiss="close">
    <native:column class="w-full gap-3 p-4">
        <native:hs-sheet-header title="Editar lista" description="…" @dismissed="close" />
        {{-- cuerpo --}}
        <native:hs-bottom-actions primary-label="Guardar" secondary-label="Cancelar" bordered
            @primary-requested="save" @secondary-requested="close" />
    </native:column>
</native:hs-dialog>
```

La tarjeta ocupa el ancho de la pantalla menos 20dp de margen por lado y se centra verticalmente;
el scrim muestra la pantalla de fondo oscurecida. Es un contenedor: acepta cualquier elemento
EDGE como hijo (`self_closing: false`).

## Reglas

- Diálogos centrados (editar lista, confirmar eliminación): `hs-dialog`.
- Hojas inferiores de contenido: `native:bottom-sheet` con `detents="fit"` (ver `hs-sheet.md`).
- Prohibido `native:modal`: pinta una superficie opaca a pantalla completa.

## Limitaciones

- Android only: sin renderer Swift todavía.
- La altura de la tarjeta la fija su contenido; contenido muy largo debe scrollear adentro
  (`scroll-view`).

## Plataforma
- Android: Level B (Compose `Dialog` + `Surface` centrada, validado en emulador API 35).
- iOS: no implementado.
