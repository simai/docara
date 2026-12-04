---
description: La sección de bienvenida de una página de destino ocupa todo el ancho de la ventana e incluye un título, una descripción, acciones y una imagen o un efecto de fondo.
---

# Sección de bienvenida

La sección de bienvenida presenta la página o el producto en pocas palabras y propone un siguiente paso. Se coloca al principio de una página de destino, una sola vez. El bloque ocupa todo el ancho de la ventana y define su propio fondo, así que puedes usarlo directamente sin una [franja con estilo](../surface/).

## Ejemplo

:::example {label="Sección de bienvenida"}
```markdown
:::hero
# Documentación fácil de crear y de leer

Docara convierte Markdown y opciones JSON validadas en un sitio estático rápido.

[Abrir la guía de inicio rápido](../../../start/)

![Página de documentación y sus componentes](../../../assets/hero-split.webp)
:::
```
:::

## Sintaxis

```markdown
:::hero
# Un título corto

Una o dos frases que expliquen qué ofrece la página.

[Acción principal](/es/start/)

![Descripción de la imagen](/assets/hero.webp)
:::
```

- Empieza con un único título `#` seguido de uno o dos párrafos.
- A continuación, añade hasta dos enlaces de acción y una imagen, en ese orden.
- El bloque no admite otros bloques de Docara ni componentes Smart. La compilación rechaza una franja que envuelva la sección, pues la sección ya controla su ancho y su fondo.

Si omites la imagen y el efecto de fondo, la sección muestra un fondo suave con acentos semitransparentes. Se adapta automáticamente al tema claro u oscuro.

## Variantes

### Disposición

`layout=split` coloca el texto y la imagen en dos columnas en pantallas anchas,
`centered` centra el contenido y `compact` muestra una introducción breve sin
imagen.

:::example {label="Variantes centrada y compacta"}
```markdown
:::hero {layout=centered}
# Empieza con un directorio vacío

Un comando crea una estructura de sitio que puedes verificar.

[Abrir la guía de inicio rápido](../../../start/)
:::

:::hero {layout=compact}
# Introducción breve

La variante compacta sirve para una página interior sin imagen.
:::
```
:::

### Lado de la imagen

`side=left` coloca la imagen o el efecto a la izquierda del texto en pantallas anchas. Por
defecto aparecen a la derecha. Esta opción solo funciona con `layout=split`. En el marcado, el texto siempre va primero. Así lo leen los lectores de pantalla y en un teléfono la imagen aparece debajo.

### Altura

`padding` fija el espacio superior e inferior. Por defecto, `compact` usa `lg` y las
demás variantes usan `xl`.

| Valor | Espacio superior e inferior |
| --- | --- |
| `lg` | Nivel 3 de SIMAI Framework. 16 px en pantallas estrechas y 24 px a partir de 960 px |
| `xl` | Nivel 4 de SIMAI Framework. 24 px en pantallas estrechas y 32 px a partir de 960 px |
| `2xl` | Aumenta con el ancho de la ventana, desde 48 px en pantallas de hasta 400 px hasta 112 px a partir de 1470 px |

`2xl` da más altura a la sección de bienvenida sin añadir CSS. El botón de pausa
del efecto cabe en el espacio inferior de `2xl`, por lo que el bloque mantiene su altura al añadir un efecto.

:::example {label="Sección de bienvenida alta"}
```markdown
:::hero {layout=centered padding=2xl}
# Documentación fácil de leer

El espacio de la sección de bienvenida aumenta con el ancho de la ventana.

[Abrir la guía de inicio rápido](../../../start/)
:::
```
:::

### Imagen

`media` indica para qué se usa la imagen:

| Valor | Significado |
| --- | --- |
| `auto` | La imagen es opcional. Si se incluye, se coloca junto al texto |
| `side` | Una imagen informativa junto al texto, con una descripción. Solo para `layout=split` |
| `background` | Una imagen de fondo decorativa, con texto alternativo vacío `![](…)` |
| `none` | Sin imagen |

La imagen de fondo se toma de la imagen Markdown que cierra el bloque. El archivo debe estar en `assets/` dentro del proyecto. La compilación rechaza las direcciones externas y las rutas que salgan del proyecto. Para ajustar la posición del fondo, la superposición y su intensidad, usa
`background_fit`, `background_x`, `background_y`, `overlay` y
`overlay_strength`. Estas opciones solo se aplican con `media=background`.

:::example {label="Imagen junto al texto"}
```markdown
:::hero {layout=split media=side}
# Documentación que se compila con un solo comando

Texto a la izquierda e imagen informativa a la derecha. La imagen lleva una descripción porque
aporta información.

[Inicio rápido](/es/start/quick-start/)

![Página de documentación con menú lateral e índice](/assets/hero-side.webp)
:::
```
:::

:::example {label="Imagen de fondo"}
```markdown
:::hero {media=background background_x=right overlay=dark overlay_strength=strong}
# Documentación sin complicaciones

El texto se lee bien sobre la capa superpuesta.

![](/assets/hero-backdrop.webp)
:::
```
:::

### Efecto de fondo

La sección de bienvenida puede mostrar una animación del catálogo de efectos de SIMAI en lugar de una imagen de fondo. Configura el catálogo una sola vez en `docara.json` y elige el efecto con `effect`. Los efectos son incompatibles con `media=background`.

```markdown
:::hero {layout=centered padding=2xl effect=constellation-net}
# Documentación fácil de leer

El efecto se dibuja detrás del texto sin dificultar la lectura.
:::
```

Con `layout=split` y sin imagen, el efecto ocupa la segunda mitad de la sección como si fuera una imagen. El texto conserva el fondo normal del bloque y en pantallas estrechas el efecto pasa debajo del texto. Esto solo ocurre si indicas `layout=split` de forma explícita. Una sección sin `layout` y con `media=none` sigue mostrando el efecto bajo todo el bloque.

```markdown
:::hero {layout=split padding=2xl effect=chladni}
# Documentación a partir de archivos

El sitio se compila automáticamente a partir de Markdown y opciones de configuración verificables.

[Empezar](/es/start/)
:::
```

Consulta [Efectos de fondo](../effects/) para configurar el catálogo, elegir un efecto y ajustar la política Content-Security-Policy de tu alojamiento.

## Estados

### Pausa y movimiento reducido

Mientras se reproduce el efecto, aparece un botón de pausa en el espacio inferior. Si el sistema tiene activado el movimiento reducido, el efecto muestra un fotograma estático.

## Accesibilidad

- El título de la sección de bienvenida es el título principal `<h1>`. Usa uno por página.
- Los enlaces de acción son enlaces normales. Puedes acceder a ellos con Tab y activarlos con Intro. Describe la acción, por ejemplo «Abrir la guía de inicio rápido».
- Las imágenes informativas (`side`) necesitan texto alternativo. Si falta, la compilación se detiene. Las imágenes de fondo son decorativas y llevan el texto alternativo vacío.
- La superposición (`overlay`) mantiene el contraste del texto sobre el fondo. Comprueba que se lea bien tanto en el tema claro como en el oscuro.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `layout` | `split`, `centered`, `compact`, `stage` | `split` | Disposición. `split` coloca el texto junto a la imagen, `centered` centra el contenido y `compact` crea un bloque bajo. El nombre anterior `variant` se admite con una advertencia. |
| `padding` | `lg`, `xl`, `2xl` | — | Relleno superior e inferior. |
| `media` | `auto`, `side`, `background`, `none` | `auto` | Posición de la imagen. `auto` sigue la disposición, `side` la coloca junto al texto, `background` la usa como fondo y `none` omite la imagen. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | Cómo llena el bloque la imagen de fondo. |
| `background_x` | `left`, `center`, `right` | `center` | Posición horizontal de la imagen de fondo. |
| `background_y` | `top`, `center`, `bottom` | `center` | Posición vertical de la imagen de fondo. |
| `overlay` | `light`, `dark` | `dark` | Capa oscura o clara sobre el fondo que facilita la lectura. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | Intensidad de la capa oscura o clara. |
| `effect` | Cadena | — | Nombre del efecto de fondo de SIMAI Framework. |
| `effect_theme` | `auto`, `dark`, `light` | `auto` | Tema del efecto. Puede seguir el tema de la página o usar siempre la versión oscura o clara. |
| `effect_settings` | Cadena | — | Opciones del efecto en formato JSON. |
| `effect_data` | Cadena | — | Ruta desde la carpeta del sitio hasta el archivo JSON con los datos del efecto. |
| `side` | `left`, `right` | `right` | Lado en que aparece la imagen o la escena del efecto con `layout=split` en una pantalla ancha. El texto siempre va primero en el marcado. En un teléfono, la imagen queda debajo del texto. |

<!-- docara:component-parameters:end -->

## Véase también

- [Efectos de fondo](../effects/)
- [Bloques de las páginas de presentación](../landing-blocks/)
- [Franja con estilo](../surface/)
- [Alerta](../../blocks/alert/) para mostrar un aviso dentro de un artículo
