---
description: Tarjetas, cuadrículas, secciones de bienvenida y otros bloques para componer páginas de documentación y de destino.
---

# Diseño

Tarjetas, cuadrículas, secciones de bienvenida y otros bloques para componer páginas de documentación y de destino.

| Componente | Uso |
| --- | --- |
| [Tarjeta](/es/components/layout/card/) | Bloque breve e independiente con un título |
| [Cuadrícula](/es/components/layout/grid/) | Varias tarjetas en una fila que se apilan en un teléfono |
| [Columnas y ancho](/es/components/layout/columns/) | Partes de la página en columnas de distintas proporciones y bloques más estrechos que la columna de la página |
| [Franja con estilo](/es/components/layout/surface/) | Franja con estilo que ocupa todo el ancho de una parte de la página |
| [Sección de bienvenida](/es/components/layout/hero/) | Inicio de una página de destino con título, descripción, acciones e imagen |
| [Efectos de fondo](/es/components/layout/effects/) | Animación de fondo que sustituye a la imagen de la sección de bienvenida |
| [Bloques de las páginas de presentación](/es/components/layout/landing-blocks/) | Tarjetas de ventajas, presentación del resultado, columnas y llamada a la acción |

## Cómo elegir

La página de destino empieza con una sección de bienvenida que contiene un título, una descripción, acciones y una imagen o un efecto de fondo. Debajo aparecen tarjetas en una cuadrícula, columnas y bloques de presentación. Una franja puede destacar parte del contenido con un fondo de ancho completo. En el teléfono, los bloques se reorganizan en una sola columna sin necesidad de marcado adicional.

## Espacio después de un bloque

Docara deja un pequeño espacio después de cada bloque y otro mayor antes de cada título de sección. `space` establece explícitamente el espacio después del bloque mediante la escala de espaciado de SIMAI Framework, de `0` a `8`, con `1` como valor predeterminado. Todos los bloques lo admiten, incluidas las secciones de bienvenida, las cuadrículas, las columnas, las franjas y las alertas.

Si indicas `space`, ese será el espacio exacto hasta el siguiente bloque o título. El título siguiente no añadirá su propio margen superior. Si omites el parámetro, se conserva el espaciado habitual. Así puedes controlar la separación desde el bloque anterior.

```markdown
:::hero {layout=split padding=2xl space=6}
# Documentación a partir de archivos

El sitio se compila automáticamente.
:::

## Por qué usarlo

::::grid {columns=3 space=6}
:::card
#### Rapidez

Compila con un solo comando.
:::
::::
```

En una página de destino puedes usar el mismo espaciado para todas las secciones, por ejemplo `space=6`.
