---
description: Escribe fórmulas TeX en línea o en un bloque independiente y añade una descripción para los lectores de pantalla.
---

# Fórmula matemática

El bloque representa una fórmula escrita en TeX. Úsalo para expresiones breves o fórmulas independientes. Divide las derivaciones largas en varios bloques con explicaciones entre ellos.

## Ejemplo

:::example {label="Fórmula"}
```markdown
:::math {label="Teorema de Pitágoras"}
a^2 + b^2 = c^2
:::
```
:::

## Sintaxis

```markdown
:::math {label="Área del círculo"}
S = \pi r^2
:::
```

- Incluye únicamente la fórmula TeX, sin los delimitadores `$`.
- Un bloque vacío detiene la compilación con `MARKDOWN_MATH_SOURCE_REQUIRED`.

Docara conserva el TeX original en el HTML sin interpretarlo al compilar. El navegador lo representa con KaTeX, incluido en Docara. Solo se carga en páginas con fórmulas y funciona sin conexión.

## Variantes

### Presentación

`display=block` muestra la fórmula en una línea independiente y `display=inline` la presenta
dentro del texto de forma compacta.

:::example {label="Fórmulas en línea y en bloque"}
```markdown
:::math {display=inline label="Teorema de Pitágoras"}
a^2 + b^2 = c^2
:::

:::math {display=block label="Integral de cero a infinito"}
\int_0^\infty e^{-x}\,dx = 1
:::
```
:::

## Estados

### Sin JavaScript

Si los scripts están desactivados, se muestra el código TeX original con una fuente monoespaciada.

## Accesibilidad

- La fórmula tiene el rol `math` y un nombre procedente de `label`, que anuncia el lector de pantalla.
- Indica el significado de la expresión, por ejemplo «Teorema de Pitágoras», en lugar de enumerar sus símbolos.
- Sin `label`, el nombre es genérico: equivale a «Fórmula matemática» en ruso y a «Mathematical formula» en otros idiomas. Da a cada fórmula un nombre específico.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `display` | `inline`, `block` | `block` | `block` coloca la fórmula en su propia línea y `inline` dentro del texto. |
| `label` | Cadena | `Mathematical formula` | Descripción de la fórmula para lectores de pantalla. |

<!-- docara:component-parameters:end -->

## Véase también

- [Diagrama](../diagram/)
- [Código](../code/)
