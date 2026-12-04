---
description: Una franja con estilo alrededor de contenido Markdown. Puede ocupar el ancho del texto o de toda la zona disponible y admite color de fondo, una imagen decorativa y una capa superpuesta.
---

# Franja con estilo

La franja usa un fondo común para agrupar varios párrafos, una cuadrícula de tarjetas o un componente del proyecto. Puede ocupar el ancho del texto o extenderse por toda la zona disponible. El texto interior mantiene la alineación del resto de la página.

La [sección de bienvenida](../hero/), `showcase` y `promo` ya tienen su propio estilo y no admiten una franja envolvente.

## Ejemplo

:::example {label="Franja de ancho completo"}
```markdown
:::surface {width=full tone=muted padding=lg}
## La misma alineación que el texto

El texto de la franja se alinea con el texto adyacente de la página.
:::
```
:::

## Sintaxis

```markdown
:::surface {width=full tone=muted}
## Título

Markdown normal con párrafos, listas o una cuadrícula de tarjetas.
:::
```

- Dentro se admiten Markdown y bloques que permiten anidación, como cuadrículas, tarjetas, pasos y componentes del proyecto declarados como insertables.
- La compilación rechaza las franjas anidadas y las franjas que envuelven una sección de bienvenida, `showcase` o `promo`.
- Puedes anidar una tarjeta en una cuadrícula dentro de una franja.

## Variantes

### Ancho

`width=content` ajusta la franja al ancho del texto. `width=full` ocupa todo el ancho
de su zona. En una página de destino llega hasta los bordes de la ventana. En documentación llega hasta los bordes de la columna principal y deja libres el menú lateral y el índice.

`content_width` controla el ancho del contenido interior. `container` mantiene el texto
alineado con el resto de la página y `full` permite usar todo el ancho de la franja.

### Tono y espaciado

`tone` selecciona un fondo normal, atenuado, de acento o de contraste.
`padding` establece el relleno. Con `content_width=container` solo modifica
el espacio superior e inferior. Los lados conservan el margen del texto principal.

:::example {label="Franja de acento del ancho del texto"}
```markdown
:::surface {width=content tone=accent padding=md}
## Acento

Franja con fondo de acento ajustada al ancho del texto.
:::
```
:::

### Fondo decorativo

`background_image` usa como fondo una imagen de la carpeta `assets/` del proyecto.
La posición y el ajuste de la imagen se controlan con `background_fit`, `background_x` y
`background_y`. Para aclarar u oscurecer el fondo y mejorar la lectura, usa `overlay` y
`overlay_strength`.

:::example {label="Imagen de fondo con capa oscura"}
```markdown
:::surface {width=full background_image=/assets/surface-backdrop.webp background_x=right overlay=dark overlay_strength=strong padding=xl tone=contrast}
## La documentación como producto

El texto permanece encima de la capa decorativa.
:::
```
:::

### Componente del proyecto dentro de una franja

Puedes incluir un componente del proyecto en una franja si su descripción lo declara insertable (`content.embeddable`). Los componentes del proyecto no se muestran dentro de ejemplos interactivos. A continuación puedes ver una franja en funcionamiento y su marcado.

:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"es","title":"Configurador local","base_price":2500,"team_price":4500,"business_price":8000,"currency":"€"}
:::
:::::

``````markdown
:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"es","title":"Configurador local","base_price":2500,"team_price":4500,"business_price":8000,"currency":"€"}
:::
:::::
``````

## Estados

### Comprobaciones durante la compilación

| Error de autoría | Resultado |
| --- | --- |
| Franja dentro de otra franja o alrededor de la sección de bienvenida, `showcase` o `promo` | Se rechaza la anidación |
| Fondo con una dirección externa, `data:`, una ruta fuera del proyecto o un enlace simbólico | Se rechaza la ruta |
| `background_x`, `background_y` o `background_fit` sin `background_image` | `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` |
| `overlay_strength` sin `overlay` | `MARKDOWN_SURFACE_OVERLAY_REQUIRED` |
| Parámetro, clase CSS o estilo desconocidos | Error de parámetros |

## Accesibilidad

- La imagen de fondo es decorativa. Se genera con texto alternativo vacío y permanece oculta para los lectores de pantalla.
- La capa superpuesta no recibe foco ni intercepta los clics. El texto y los enlaces siguen funcionando en el orden de origen.
- Ajusta la capa superpuesta para que el texto se lea sobre el fondo tanto en el tema claro como en el oscuro.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `width` | `content`, `full` | `content` | `content` ocupa el ancho del texto y `full` todo el ancho de la ventana. |
| `content_width` | `container`, `full` | `container` | Ancho del contenido de la franja, limitado al contenedor o a todo el ancho disponible. |
| `background_image` | Cadena | — | Imagen de fondo de la franja. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | Cómo llena la franja la imagen de fondo. |
| `background_x` | `left`, `center`, `right` | `center` | Posición horizontal del fondo. |
| `background_y` | `top`, `center`, `bottom` | `center` | Posición vertical del fondo. |
| `overlay` | `none`, `light`, `dark` | `none` | Capa oscura o clara sobre el fondo. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | Intensidad de la capa oscura o clara. |
| `padding` | `none`, `sm`, `md`, `lg`, `xl` | `md` | Relleno de la franja. |
| `tone` | `default`, `muted`, `accent`, `contrast` | `default` | Tono del fondo, normal, atenuado, de acento o de contraste. |

<!-- docara:component-parameters:end -->

## Véase también

- [Sección de bienvenida](../hero/)
- [Cuadrícula](../grid/) y [tarjeta](../card/)
- [Bloques de las páginas de presentación](../landing-blocks/)
- [Pasos](../../blocks/steps/) para mostrar una secuencia dentro de una franja
