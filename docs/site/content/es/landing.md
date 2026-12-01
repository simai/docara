---
noindex: true
---

# Cómo se construyó la página de inicio

La página de inicio de Docara presenta el producto y da acceso a la documentación. Combina Markdown estándar, componentes tipados de Docara y utilidades de SIMAI Framework.

:::cta
[Abrir la página de inicio](/es/)
:::

## Bloques utilizados

:::features
- :icon[web]{size=2 container=square variant=tonal scheme=primary} **Cabecera y acciones.** El bloque inicial, centrado, explica a quién se dirige Docara y enlaza con la guía de inicio rápido. Un efecto de fondo detrás del texto evita tener que sustituir una captura de pantalla al cambiar de idioma.
- :icon[code]{size=2 container=square variant=tonal scheme=primary} **Código y características.** Un breve bloque de comandos muestra cómo crear el primer sitio. Las tarjetas con iconos Material Symbols explican qué distingue a Docara y qué incluye de serie.
- :icon[help]{size=2 container=square variant=tonal scheme=primary} **Preguntas y promoción.** Las preguntas desplegables resuelven dudas y el bloque final propone una sola acción.
:::

La página de inicio no utiliza imágenes con texto. El icono de cada tarjeta de características es un componente
`:icon[...]` situado al principio del elemento de lista. Por ejemplo:
`- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **Título.** Texto.`
El icono aparece encima del título de la tarjeta, como una imagen.

El Markdown de la página de inicio está en `content/es/index.md`. Consulta [Cabecera de presentación](/es/components/layout/hero/) y [Bloque desplegable](/es/components/blocks/details/) para el primer bloque y las preguntas, y [Efectos de fondo](/es/components/layout/effects/) para la animación. Los bloques `features`, `showcase`,
`promo`, `columns` y `cta` se ilustran con ejemplos interactivos en
[Bloques de páginas de presentación](/es/components/layout/landing-blocks/). Encontrarás el resto en la [referencia de componentes](/es/components/).
