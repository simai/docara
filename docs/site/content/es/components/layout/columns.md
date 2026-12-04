---
description: Cómo distribuir texto y bloques en columnas de distintas proporciones y ajustar un bloque a un ancho menor que la columna de la página.
---

# Columnas y ancho

Las columnas permiten colocar contenido lado a lado, como texto y código, preguntas y ayuda, o un resumen y sus detalles. El bloque de ancho `:::container` permite estrechar una parte de la columna, por ejemplo, para centrar una llamada a la acción.

Ambos bloques responden a su propio ancho. Así, la misma configuración funciona entre el menú y el índice de una página de documentación, en una página de destino de ancho completo o dentro de otro bloque.

## Ejemplo

:::example {label="Columnas 1:2"}
```markdown
:::columns {ratio=1/2 gap=4 align=start}
### Versión 1.10

Cambios de esta versión.

---

- Nueva columna «Estado»
- El registro se abre junto a la lista
- Mejor rendimiento en listas largas
:::
```
:::

## Sintaxis

```markdown
:::columns {ratio=2/1}
Primera columna con cualquier contenido Markdown.

---

Segunda columna.
:::
```

- Separa las columnas con una línea `---` y deja una línea en blanco antes y después.
- El bloque admite de dos a cuatro columnas. Dentro puedes usar Markdown, tarjetas, alertas, pasos y bloques desplegables. El bloque exterior necesita un signo de dos puntos más, por ejemplo, `::::columns` alrededor de `:::details`.
- Cuando falta espacio, las columnas se apilan en el mismo orden.

## Variantes

### Proporciones

`ratio` define las proporciones de izquierda a derecha. Con `2/1`, la columna izquierda ocupa el doble de ancho que la derecha.
Con `1/1/1` hay tres columnas iguales. Indica una proporción por columna. Si omites el parámetro, todas las columnas
tienen el mismo ancho.

:::example {label="Texto y anotación en proporción 3:1"}
```markdown
:::columns {ratio=3/1 align=center}
Ancho predeterminado del panel de registro.

---

**52 caracteres**
:::
```
:::

### Bloques dentro de columnas

Una columna puede contener [bloques desplegables](/es/components/blocks/details/), una [tarjeta](/es/components/layout/card/), una [alerta](/es/components/blocks/alert/), una [ilustración](/es/components/images-and-files/figure/) o [pasos](/es/components/blocks/steps/). En ese caso, añade un signo de dos puntos al delimitador del bloque exterior.

:::example {label="Preguntas y ayuda lado a lado"}
```markdown
::::columns {ratio=2/1}
### Preguntas frecuentes

:::details {layout=lines}
### ¿Hace falta Node.js en el servidor?

No. Solo se necesita para compilar. El sitio generado es estático.
:::

:::details {layout=lines}
### ¿Puedo crear una página de destino?

Sí. El ajuste predefinido `landing` oculta el menú de documentación.
:::

---

:::card
### En breve

Docara 3, licencia Apache 2.0.
:::
::::
```
:::

### Cuándo apilar las columnas

`fold` define el ancho a partir del cual se apilan las columnas. Con `sm`, se apilan por debajo de
32rem. Con `md`, por debajo de 44rem. Con `lg`, por debajo de 60rem. Con `none` nunca se apilan. Sin este parámetro, dos columnas se apilan en `md` y tres o cuatro en `lg`.

:::example {label="Tres columnas que nunca se apilan"}
```markdown
:::columns {ratio=1/1/1 fold=none gap=1}
**Markdown**

---

**JSON**

---

**HTML**
:::
```
:::

### Separación y alineación

`gap` fija la separación entre columnas en la escala de espaciado de SIMAI Framework, de `0`
a `8`. El valor predeterminado es `2`. `align` fija la alineación vertical. `start` alinea arriba, `center` centra, `end` alinea abajo y `stretch` extiende las columnas a toda la altura de la fila.

## Ancho del bloque

`:::container` reduce el ancho de un bloque dentro de la columna. `width` indica la fracción del ancho disponible.
Los valores son `1/4`, `1/3`, `1/2`, `2/3`, `3/4` o `full`. `align` indica dónde se coloca el bloque.
Elige `start`, `center` o `end`. Las fracciones `1/3`, `1/2` y `2/3` se centran.
Por debajo de 44rem, el bloque ocupa todo el ancho de la columna.

:::example {label="Media columna centrada"}
```markdown
:::container {width=1/2 align=center}
**Empieza con un solo comando.** Docara se encarga del resto.
:::
```
:::

:::example {label="Dos tercios al inicio"}
```markdown
:::container {width=2/3}
Un pie de sección o una nota que no necesita ocupar todo el ancho.
:::
```
:::

Podrás indicar el ancho en caracteres (`width=44`, `width=64`) cuando SIMAI Framework incorpore su escala de anchos de texto.

## Accesibilidad

- Estos bloques solo determinan la disposición. Tanto los lectores como los lectores de pantalla recorren las columnas en el orden de origen, de izquierda a derecha.
- Conserva el orden lógico del contenido. En una pantalla estrecha, las partes se apilan en ese mismo orden.
- Un título dentro de una columna sigue siendo un título de la página. Respeta la jerarquía de niveles.

## Parámetros

<!-- docara:component-parameters:start -->

### `:::columns`

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `ratio` | `1/1`, `2/1`, `1/2`, `3/1`, `1/3`, `3/2`, `2/3`, `1/1/1`, `2/1/1`, `1/2/1`, `1/1/2`, `1/1/1/1` | — | Proporciones de las columnas en pantallas anchas, de izquierda a derecha. Con `2/1`, la columna izquierda tiene el doble de ancho que la derecha. Indica una proporción por columna. Si omites el parámetro, las columnas tienen el mismo ancho. En un teléfono se apilan. |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | Separación entre columnas en la escala de espaciado de SIMAI Framework, de `0` a `8`. |
| `fold` | `sm`, `md`, `lg`, `none` | — | Umbral de ancho del bloque para apilar las columnas. `sm` corresponde a menos de 32rem, `md` a menos de 44rem y `lg` a menos de 60rem. Con `none` nunca se apilan. Por defecto, dos columnas se apilan en `md`, y tres o cuatro en `lg`. |
| `align` | `start`, `center`, `end`, `stretch` | — | Alineación vertical de las columnas. `start` alinea arriba, `center` centra, `end` alinea abajo y `stretch` las extiende a toda la altura de la fila. |

### `:::container`

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `width` (obligatorio) | `1/4`, `1/3`, `1/2`, `2/3`, `3/4`, `full` | — | Ancho del bloque como fracción de la columna de la página. Se admiten `1/4`, `1/3`, `1/2`, `2/3`, `3/4` y `full` para el ancho completo. Por debajo de 44rem, el bloque ocupa todo el ancho. |
| `align` | `start`, `center`, `end` | `start` | Posición del bloque. `start` lo coloca al inicio de la línea, `center` lo centra (para `1/3`, `1/2` y `2/3`) y `end` lo sitúa al final. |

<!-- docara:component-parameters:end -->

## Véase también

- [Cuadrícula](../grid/) para colocar tarjetas iguales en una fila
- [Diseño](../../layout/) y espacio bajo un bloque con `space`
- [Bloques de las páginas de presentación](../landing-blocks/)
