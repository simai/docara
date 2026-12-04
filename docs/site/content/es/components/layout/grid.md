---
description: Cómo distribuir bloques en una cuadrícula adaptable de varias columnas que se reduce a una columna en el teléfono.
---

# Cuadrícula

La cuadrícula distribuye bloques independientes, por lo general [tarjetas](../card/), en columnas. Responde a su propio ancho. Por debajo de 44rem muestra una columna, hasta 60rem muestra dos, y por encima de ese ancho muestra el número configurado. De esta forma, las tarjetas no quedan apretadas entre el menú y el índice de la documentación.

## Ejemplo

:::example {label="Cuadrícula"}
```markdown
::::grid {columns=3 gap=2}
:::card
#### Markdown

Un formato de origen fácil de leer.
:::
:::card
#### JSON

Configuración que se puede verificar.
:::
:::card
#### HTML

Un sitio estático listo para servir.
:::
::::
```
:::

## Sintaxis

```markdown
::::grid {columns=3}
:::card
#### Primer bloque

Contenido.
:::
:::card
#### Segundo bloque

Contenido.
:::
::::
```

- La cuadrícula envuelve a los demás bloques, así que su delimitador necesita un signo de dos puntos más que el de los bloques anidados, por ejemplo `::::grid` alrededor de `:::card`.
- Dentro puedes usar bloques de Docara, normalmente tarjetas. Si hay más bloques que columnas, los restantes pasan a la siguiente fila.

## Variantes

### Columnas

`columns` indica cuántas columnas se muestran en una pantalla ancha, de una a cuatro.

:::example {label="Dos columnas"}
```markdown
::::grid {columns=2 gap=2}
:::card
#### Contenido

Primer bloque independiente.
:::
:::card
#### Composición

Segundo bloque independiente.
:::
::::
```
:::

### Separación

`gap` fija la separación entre bloques en la escala de espaciado de SIMAI Framework, de `0` a
`8`. Usa el mismo valor para todo el grupo y mantendrás un espaciado uniforme.

:::example {label="Separación de nivel 4"}
```markdown
::::grid {columns=2 gap=4}
:::card
#### Más espacio

Aumenta la separación entre tarjetas.
:::
:::card
#### Espacio libre

Útil para bloques grandes.
:::
::::
```
:::

### Tantas columnas como quepan

`min` indica el ancho mínimo de cada celda en rem. Se admiten `20`, `24` o `32`. Cada fila contiene
tantas celdas como caben y reparte el espacio libre entre ellas.
Usa `min` en lugar de `columns`.

:::example {label="Celdas de al menos 20rem"}
```markdown
::::grid {min=20 gap=2}
:::card
#### Tabla

Filas y columnas con ordenación.
:::
:::card
#### Tablero

Columnas por estado.
:::
:::card
#### Lista

Registros uno debajo de otro.
:::
::::
```
:::

## Accesibilidad

- La cuadrícula solo determina la disposición. El contenido se lee en el orden de origen, de izquierda a derecha y de arriba abajo, también con un lector de pantalla.
- Respeta el orden lógico de los bloques. En un teléfono se apilan en ese mismo orden.
- Los bloques anidados aportan los títulos y la estructura semántica.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `columns` | `1`, `2`, `3`, `4` | `3` | Número de columnas cuando hay suficiente ancho. La cuadrícula responde a su propio ancho. Por debajo de 44rem muestra una columna y hasta 60rem muestra dos. |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | Separación entre celdas en la escala de espaciado de SIMAI Framework, de `0` a `8`. |
| `min` | `20`, `24`, `32` | — | Ancho mínimo de cada celda en rem. Cada fila muestra tantas celdas como quepan. Este parámetro es incompatible con `columns`. |

<!-- docara:component-parameters:end -->

## Véase también

- [Tarjeta](../card/)
- [Columnas y ancho](../columns/) para colocar elementos lado a lado en proporciones determinadas
- [Bloques de una página de destino](../landing-blocks/) para presentar ventajas en cuadrículas
- [Cómo funcionan los componentes](/es/start/component-model/) para anidar bloques
