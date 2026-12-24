# hs-skeleton

Formas placeholder para contenido en carga (diseño Stitch, Paquete de Componentes Móvil sección 23).

## Props
variant (`circle` | `line` | `block`; default `line`), widthClass, lines (default 1), height (dp, default 56 para `block`)

## Uso

```blade
<native:hs-skeleton variant="circle" />
<native:hs-skeleton variant="line" :lines="2" />
<native:hs-skeleton variant="block" :height="56" />
```

Las barras `line` miden `h-3`: con varias líneas la primera ocupa `w-3/4` y la última `w-1/2`.
El subconjunto Tailwind de EDGE no soporta `animate-pulse`, así que las formas son estáticas
(`bg-theme-secondary`); para indicar carga activa usar `hs-spinner`.

## Plataforma
- Android: Level A (composición EDGE).
- iOS: pendiente de validación (Level A).
- Restricciones: sin WebView, sin JS/npm/CDN en runtime.
