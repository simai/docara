---
description: "Bloques features, showcase, promo, columns y cta para páginas de destino. Ejemplos interactivos de ventajas, resultados, llamadas a la acción y columnas."
tags: [página de destino, landing, features, showcase, promo, columns, cta]
---

# Bloques de una página de destino

Estos bloques sirven para crear páginas de producto. La [página de inicio](/es/) de este sitio los combina con una sección de bienvenida y preguntas desplegables. Escribe los bloques en Markdown entre `:::nombre` y `:::`. El contenido determina el aspecto. SIMAI Framework define el ancho, el espaciado y el tema.

| Bloque | Uso |
| --- | --- |
| [`features`](#features-tarjetas-de-ventajas) | De dos a seis tarjetas con un icono o una imagen, un título y un texto breve |
| [`showcase`](#showcase-mostrar-el-resultado) | Un título, una explicación, una acción y una imagen grande del resultado |
| [`promo`](#promo-llamada-final) | Bloque de cierre de la página con una sola acción |
| [`columns`](../columns/) | De dos a cuatro columnas contiguas con proporciones definidas |
| [`cta`](#cta-boton-de-accion) | Un enlace destacado en forma de botón |

## Ejemplo

:::example {label="Tarjetas de ventajas"}
```markdown
:::features
- :icon[description]{size=2 container=square variant=tonal scheme=primary} **Markdown.** Escribe las páginas como texto normal.
- :icon[tune]{size=2 container=square variant=tonal scheme=primary} **JSON.** Los esquemas validan la configuración.
- :icon[public]{size=2 container=square variant=tonal scheme=primary} **HTML.** Abre el sitio generado sin servidor.
:::
```
:::

## Sintaxis

- Un bloque empieza con `:::nombre` al principio de la línea y termina con una línea `:::`.
- No anides estos bloques unos dentro de otros ni dentro de otros bloques de Docara. Dentro de `columns` puedes escribir Markdown normal.
- Los enlaces y las imágenes deben usar `https://` o rutas internas del sitio.
- Si se incumple una de estas reglas, la compilación se detiene con un código de error, por ejemplo `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` o `MARKDOWN_CTA_LINK_REQUIRED`. Consulta las causas y soluciones en la referencia de [errores de las páginas](/es/reference/errors/content/#features-logos-cta-showcase-promo-columns-surface).

Consulta [Sección de bienvenida](../hero/) y [Bloque desplegable](../../blocks/details/) para conocer los componentes de introducción y de preguntas. En [Cómo se creó la página de inicio](/es/landing/) se explica cómo se combinan.

### Features. Tarjetas de ventajas

Este bloque convierte una lista de viñetas en una cuadrícula de tarjetas. La lista admite entre dos y seis elementos de un párrafo cada uno. Cada elemento puede empezar con un icono
`:icon[...]` o una imagen, que aparece encima del texto de la tarjeta. El texto en negrita al
principio del elemento se convierte en el título de la tarjeta.

:::example {label="Tarjetas con iconos"}
```markdown
:::features
- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **Rapidez.** La compilación genera los archivos HTML, CSS y JavaScript.
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **Búsqueda.** El índice funciona en el navegador del lector sin servidor.
- :icon[translate]{size=2 container=square variant=tonal scheme=primary} **Idiomas.** Cada idioma tiene su propia carpeta con Markdown.
:::
```
:::

Si colocas el icono en otra posición, se mostrará dentro del texto. También puedes usar una imagen: `- ![](../../../assets/feature-layout.webp) **JSON.** Texto.` La imagen de la tarjeta es decorativa, así que puedes dejar vacío su texto alternativo.

:::example {label="Tarjetas con imágenes"}
```markdown
:::features
- ![](../../../assets/feature-content.webp) **Markdown.** El contenido se conserva como texto de origen legible.
- ![](../../../assets/feature-layout.webp) **JSON.** La configuración se hereda y se valida con esquemas.
- ![](../../../assets/feature-build.webp) **PHP.** La compilación funciona sin Node.js.
:::
```
:::

### Showcase. Mostrar el resultado

Este bloque destaca un resultado. Incluye un título de segundo nivel, uno o dos párrafos, un enlace de acción opcional y una imagen en la última línea. La imagen es informativa y requiere texto alternativo (alt). En pantallas anchas, el texto queda junto a la imagen. En pantallas estrechas queda encima.

:::example {label="Presentación del resultado"}
```markdown
:::showcase
## Revisa el resultado antes de publicar

Docara crea la interfaz de la documentación a partir de Markdown, JSON y componentes
validados.

[Abrir la guía de inicio rápido](/es/start/quick-start/)

![Página de documentación en los temas claro y oscuro](../../../assets/showcase.webp)
:::
```
:::

### Promo. Llamada final

El bloque cierra la página con un título de segundo nivel, uno o dos párrafos y un único enlace de acción. Puedes añadir una imagen en la última línea. Un fondo suave distingue el bloque. En la página de inicio de este sitio aparece al final y enlaza con la guía de inicio rápido.

:::example {label="Llamada final"}
```markdown
:::promo
## Compila tu primer sitio

La guía de inicio rápido te lleva de un directorio vacío a una página que puedes abrir en el navegador.

[Ir a la guía de inicio rápido](/es/start/quick-start/)
:::
```
:::

:::example {label="Llamada a la acción con imagen"}
```markdown
:::promo
## Una sola fuente para el sitio y la documentación

Markdown y JSON se convierten en un sitio estático validado.

[Cómo funciona](/es/start/component-model/)

![](../../../assets/promo.webp)
:::
```
:::

### Columns. Columnas

Puedes colocar entre dos y cuatro partes de la página lado a lado con proporciones definidas. Consulta [Columnas y ancho](../columns/).

### CTA. Botón de acción

Este bloque destaca un enlace como botón. Incluye un único enlace con texto.

:::example {label="Botón de acción"}
```markdown
:::cta
[Abrir el catálogo de componentes](/es/components/)
:::
```
:::

Si hay varias acciones, usa [enlaces con aspecto de botón](/es/components/inline/button/) dentro de un párrafo o añade enlaces a un bloque showcase.

## Accesibilidad

- Las tarjetas de `features` y las columnas de `columns` conservan el orden de origen. En un teléfono se apilan en el mismo orden en que las escribes.
- La imagen de `showcase` es informativa y necesita texto alternativo. Las imágenes de `features` y `promo` son decorativas y pueden tener el texto alternativo vacío `![](…)`.
- Los enlaces de acción de `showcase`, `promo` y `cta` son enlaces normales. Se recorren con Tab y se activan con Intro. Usa un texto que indique la acción, como «Ir a la guía de inicio rápido».
- Los títulos de los bloques (`##` en `showcase` y `promo`, y `###` en `columns`) forman parte de la estructura de la página. Respeta la jerarquía de niveles.

## Parámetros

<!-- docara:component-parameters:start -->

### `:::cta`

No admite parámetros.

### `:::features`

No admite parámetros.

### `:::promo`

No admite parámetros.

### `:::showcase`

No admite parámetros.

<!-- docara:component-parameters:end -->

## Véase también

- [Sección de bienvenida](../hero/)
- [Cuadrícula](../grid/) y [tarjeta](../card/) para crear tus propias cuadrículas de tarjetas
- [Botón de enlace](../../inline/button/)
- [Cómo se creó la página de inicio](/es/landing/)
