# hs-avatar

Avatar circular con imagen o iniciales (diseño Stitch, Paquete de Componentes Móvil sección 9).

## Props
src, initials, name, size (`sm`=32dp, `md`=40dp, `lg`=48dp; default `md`), counter, label

## Uso

```blade
<native:hs-avatar name="Lucía Martín" size="lg" />
<native:hs-avatar :src="$contact->photoUrl" :name="$contact->name" />
<native:hs-avatar name="Lucía Martín" counter="+2" />
```

Sin `src` muestra iniciales (de `initials` o derivadas de `name`: primeras letras de hasta dos
palabras, mayúsculas, UTF-8). `sm`/`md` usan `bg-theme-secondary` con borde; `lg` usa
`bg-theme-primary` y `text-theme-on-primary` sin borde. El a11y label sale de `label`, o `name`, o
las iniciales.

## Plataforma
- Android: Level A (composición EDGE).
- iOS: pendiente de validación (Level A).
- Restricciones: sin WebView, sin JS/npm/CDN en runtime.
