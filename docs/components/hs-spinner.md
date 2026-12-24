# hs-spinner

Indicador de actividad con etiqueta (diseño Stitch, Paquete de Componentes Móvil sección 23).

## Props
size (`sm` | `md`; default `md`), label (default "Cargando"), tone (`default` | `primary`)

## Uso

```blade
<native:hs-spinner />
<native:hs-spinner size="sm" tone="primary" label="Sincronizando" />
```

Usa `native:activity-indicator` y muestra `label` al lado (oculto si `label` está vacío).

## Plataforma
- Android: Level A (composición EDGE).
- iOS: pendiente de validación (Level A).
- Restricciones: sin WebView, sin JS/npm/CDN en runtime.
