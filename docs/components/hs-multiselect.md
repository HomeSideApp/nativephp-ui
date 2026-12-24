# hs-multiselect

Selector múltiple con buscador: trigger con chips de seleccionados y lista de opciones filtrable
dentro de `hs-overlay-panel` (diseño Stitch "Multiselect / Combobox" del Paquete de Componentes Móvil).

## Props
label, options ([{id,label}]), values (lista de ids), placeholder, searchPlaceholder, emptyLabel,
clearLabel, error, expanded, search (controlado por el consumidor)

## Eventos
toggle-requested, value-changed (lista de ids), search-changed (string), cleared, dismissed

## Uso

```blade
<native:hs-multiselect
    :label="__('app.economy.methods')"
    :options="$methodOptions"
    :values="$selectedMethods"
    :expanded="$methodsOpen"
    :search="$methodsSearch"
    @toggle-requested="toggleMethods"
    @search-changed="setMethodsSearch"
    @value-changed="setMethods"
    @cleared="clearMethods"
    @dismissed="closeMethods"
/>
```

El filtrado es case-insensitive y sin acentos; con `search` vacío se muestran todas las opciones.
`choose` agrega al final o quita conservando el orden; `clear` emite `cleared` y el consumidor
vacía `values`.

## Plataforma
- Android: Level A (composición EDGE + `hs-overlay-panel`).
- iOS: pendiente de validación (Level A).
- Restricciones: sin WebView, sin JS/npm/CDN en runtime, estado controlado por el consumidor.
