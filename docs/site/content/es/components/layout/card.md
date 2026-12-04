---
description: Cómo crear una tarjeta con un título y texto para explicaciones breves, opciones o pequeños grupos de enlaces.
---

# Tarjeta

Una tarjeta agrupa un título y el texto relacionado en una superficie propia. Úsala para explicaciones breves, opciones o pequeños grupos de enlaces. Para colocar varias tarjetas juntas, usa una [cuadrícula](../grid/).

## Ejemplo

:::example {label="Tarjeta"}
```markdown
:::card
### Proyecto portátil

Puedes guardar Markdown y JSON junto al código y revisar los cambios con Git.
:::
```
:::

## Sintaxis

```markdown
:::card
### Título descriptivo

Contenido breve sobre un mismo tema.
:::
```

- Empieza la tarjeta con un título que identifique el contenido.
- Dentro puedes escribir Markdown normal. Las tarjetas no admiten bloques de Docara (`:::`) anidados.

## Variantes

### Estilo

`variant=plain` elimina el borde, el fondo y el relleno para integrar la tarjeta en
otra superficie, como una franja o una cuadrícula con fondo común.

:::example {label="Aspecto de la tarjeta"}
```markdown
:::card
### Con estilo

Superficie, borde y relleno.
:::

:::card {variant=plain}
### Sin estilo

Solo el contenido, sin superficie propia.
:::
```
:::

### Tarjeta con enlace

Si el título consta de un solo enlace, puedes pulsar en cualquier punto de la tarjeta para abrirlo. El título conserva el color del texto y aparece sin subrayar. Al pasar el puntero, se resalta el borde y se subraya el título. Puedes colocar un icono en una línea sobre el título.

:::example
```markdown
:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [Búsqueda sin servidor](/es/settings/search/)

El índice se genera al compilar el sitio y funciona en el navegador del lector.
:::
```
:::

## Accesibilidad

- La tarjeta es una región semántica (`section`) con título propio. Los lectores de pantalla permiten recorrerla como una sección de la página.
- Elige el nivel del título según su posición en la página. Usa `###` para una tarjeta dentro de una sección de nivel `##`.
- En una tarjeta con enlace, el único enlace es el título. El lector de pantalla anuncia ese título sin leer todo el texto de la tarjeta.
- Evita usar una tarjeta solo para enmarcar un texto largo. Un artículo extenso se lee mejor sin ese borde.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `variant` | `default`, `plain` | `default` | Aspecto. `default` muestra la tarjeta con borde y fondo. `plain` los elimina. |

<!-- docara:component-parameters:end -->

## Véase también

- [Cuadrícula](../grid/) para colocar varias tarjetas en una fila
- [Franja con estilo](../surface/) para dar un fondo común a varios bloques
- [Bloques de una página de destino](../landing-blocks/) para mostrar ventajas en tarjetas
