---
description: Coloca una imagen junto a un texto breve y deja que se apilen en una columna en pantallas pequeñas.
---

# Texto con imagen

Este bloque sitúa una explicación breve junto a una imagen. En pantallas anchas usa dos columnas y en teléfonos apila ambas partes en orden de lectura.

## Ejemplo

:::example {label="Texto con imagen"}
```markdown
:::media
## Texto a la izquierda

La imagen complementa la explicación y se coloca debajo en pantallas estrechas.

![Diagrama del código fuente, los componentes y la página generada](../../../assets/media-flow.webp)
:::
```
:::

## Sintaxis

```markdown
:::media
## Título descriptivo

Una explicación breve de la relación entre el texto y la imagen.

![Descripción de la imagen](../../../assets/scheme.webp)
:::
```

- Incluye texto y una imagen en un párrafo independiente. Si falta uno de los dos, la compilación se detiene con `MARKDOWN_MEDIA_CONTENT_REQUIRED`.
- Si incluyes varias imágenes, la primera ocupa la columna de imagen y las demás quedan en el texto. Para presentar varias imágenes, usa [figuras](../figure/).

## Variantes

### Lado de la imagen

`side` indica el lado de la imagen en pantallas grandes. El orden en
el Markdown original no cambia.

:::example {label="Imagen a la izquierda"}
```markdown
:::media {side=left}
## Imagen a la izquierda

La variante invertida conserva el mismo orden en el Markdown.

![Componentes de la página alrededor del símbolo de Docara](../../../assets/media-components.webp)
:::
```
:::

### Proporciones

`ratio` fija la relación de aspecto de la imagen para evitar desplazamientos
durante la carga.

:::example {label="Imagen cuadrada"}
```markdown
:::media {ratio=1/1}
## Cuadrado

Útil para símbolos y retratos.

![Componentes de la página alrededor del símbolo de Docara](../../../assets/media-components.webp)
:::
```
:::

## Accesibilidad

- El orden de lectura se mantiene en ambos diseños: primero el texto y después la imagen.
- Describe lo que comunica la imagen, por ejemplo, «Una página de Docara en pantalla ancha y estrecha».
- La imagen se carga cuando el lector se acerca a ella, sin retrasar la apertura de la página.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `side` | `left`, `right` | `right` | Lado en el que aparece la imagen. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | Relación de aspecto de la imagen. |

<!-- docara:component-parameters:end -->

## Véase también

- [Figura](../figure/)
- [Bloques de las páginas de presentación](../../layout/landing-blocks/)
- [Sección de bienvenida](../../layout/hero/)
