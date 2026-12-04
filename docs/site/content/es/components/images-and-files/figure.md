---
description: Inserta una figura con texto alternativo, pie de imagen y proporciones fijas.
---

# Figura

Una figura muestra una imagen con un pie y una relación de aspecto fija. Úsala para imágenes que expliquen el texto y necesiten un pie o un marco uniforme.

## Ejemplo

:::example {label="Figura"}
```markdown
:::figure {ratio=16/9 fit=cover}
![Panel del proyecto con un gráfico y una tarjeta](../../../assets/figure-scene.webp)

La figura panorámica llena una región de 16:9.
:::
```
:::

## Sintaxis

```markdown
:::figure {ratio=4/3}
![Descripción de la imagen](../../../assets/scheme.webp)

Pie de la imagen.
:::
```

- Coloca primero una imagen en Markdown. Si no hay imagen, la compilación se detiene.
- La línea posterior se convierte en el pie. Es opcional.
- Usa una imagen por bloque.

## Variantes

### Proporciones

`ratio` fija la relación de aspecto del marco sin deformar el archivo. De forma predeterminada
la imagen conserva sus proporciones originales.

:::example {label="Cuadrado y panorama"}
```markdown
:::figure {ratio=1/1 fit=contain}
![Símbolo de Docara](../../../assets/docara-mark.svg)

Marco cuadrado.
:::

:::figure {ratio=21/9 fit=cover}
![Panel del proyecto con un gráfico y una tarjeta](../../../assets/figure-scene.webp)

Panorama de 21:9.
:::
```
:::

### Ajuste de la imagen

`fit=cover` llena el marco y recorta los bordes. Es apropiado para fotografías y escenas.
`fit=contain` muestra la imagen completa. Es apropiado para símbolos y diagramas.

:::example {label="Recortar o mostrar la imagen completa"}
```markdown
:::figure {ratio=16/9 fit=cover}
![Teléfono con una página de documentación](../../../assets/figure-tall.webp)

`cover` recorta la parte superior e inferior de la captura vertical.
:::

:::figure {ratio=16/9 fit=contain}
![Teléfono con una página de documentación](../../../assets/figure-tall.webp)

`contain` muestra la misma captura completa.
:::
```
:::

## Accesibilidad

- El texto entre corchetes es la descripción de la imagen (`alt`) para lectores de pantalla. Explica lo que representa, por ejemplo, «Proceso de compilación: Markdown → HTML».
- Una descripción vacía (`![](…)`) marca la imagen como decorativa y los lectores de pantalla la omiten. Úsala solo cuando la imagen no aporte información al texto.
- El pie de imagen es visible para todos y complementa el texto alternativo.
- La imagen se carga al acercarse al área visible, sin retrasar la apertura de la página.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `auto` | Relación de aspecto del marco de la imagen. |
| `fit` | `cover`, `contain` | `cover` | `cover` llena el marco recortando los bordes; `contain` muestra toda la imagen. |

<!-- docara:component-parameters:end -->

## Véase también

- [Texto con imagen](../media/) para colocar una imagen junto al texto.
- [Enlaces e imágenes](/es/authoring/markdown/#enlaces-e-imágenes) para insertar una imagen normal en el texto.
- [Sección de bienvenida](../../layout/hero/)
