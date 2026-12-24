# hs-sheet

Patrón de Sheet/Modal del kit: sheet inferior (`native:bottom-sheet`) con cabecera, cuerpo y footer
separado, respetando el diseño de Stitch ("Paquete de Componentes (Móvil)", sección 22 Sheet).

## Composición

```blade
<native:bottom-sheet :visible="$sheetOpen" @dismiss="closeSheet" detents="fit">
    <native:column class="w-full gap-3 p-4">
        <native:hs-sheet-header
            :title="__('app.lists.edit_title')"
            :description="__('app.lists.edit_description')"
            @dismissed="closeSheet"
        />
        {{-- cuerpo: campos, listas, pickers --}}
        <native:hs-bottom-actions
            :secondary-label="__('app.common.cancel')"
            :primary-label="__('app.lists.save')"
            bordered
            @secondary-requested="closeSheet"
            @primary-requested="save"
        />
    </native:column>
</native:bottom-sheet>
```

## Reglas

- Los **diálogos** (editar lista, confirmación de eliminación) van centrados con `hs-dialog`
  (tarjeta centrada sobre scrim oscurecido, ver `hs-dialog.md`). El mockup del kit muestra la
  tarjeta centrada, no una hoja inferior.
- Las **hojas inferiores** de contenido se presentan con `native:bottom-sheet` y `detents="fit"`
  (el sheet toma la altura de su contenido). Nunca `detents="large"` por defecto: `large` abre a
  pantalla completa y rompe el diseño.
- Contenido que no entra en pantalla: `detents="fit,large"` o una fracción (`0.6`) solo cuando el
  cuerpo es un formulario largo o una lista scrolleable.
- Prohibido `native:modal` (pinta una superficie opaca a pantalla completa). `hs-confirm-dialog`
  usa `hs-dialog`.
- Cabecera con `hs-sheet-header` (`title`, `description`, `canDismiss`, evento `dismissed`).
- Footer con `hs-bottom-actions bordered` (borde superior + acciones primaria/secundaria).
- El consumidor controla `visible` y cierra por `@dismiss` / `@dismissed`; el componente no guarda
  estado de apertura.

## Plataforma
- Android: Level A (composición EDGE + `native:bottom-sheet` de mobile-ui).
- iOS: pendiente de validación (Level A).
- Restricciones: sin WebView, sin JS/npm/CDN en runtime, estado controlado por el consumidor.
