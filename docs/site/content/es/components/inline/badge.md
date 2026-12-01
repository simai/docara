---
description: "Añade al texto una insignia de estado, versión o categoría y elige su aspecto, color y tamaño."
---

# Insignia

Una insignia es una etiqueta breve para mostrar un estado, una versión o una categoría dentro del texto. Úsala para destacar una o dos palabras.

## Ejemplo

:::example {label="Insignia"}
```markdown
El componente está listo :badge[Nuevo]{variant=tonal scheme=primary size=1}
```
:::

## Sintaxis

```markdown
:badge[Texto de la etiqueta]{scheme=success}
```

- Escribe la etiqueta entre corchetes y los parámetros entre llaves. Todos los parámetros son opcionales.
- La insignia aparece dentro de una línea de texto, ya sea en un párrafo, una lista, una celda o un título.
- Un párrafo compuesto solo por insignias forma una fila. Las etiquetas pasan a la línea siguiente cuando no caben y mantienen un espacio uniforme entre ellas.

La insignia usa el componente `sf-badge` de SIMAI Framework.

## Variantes

### Estilo

`variant` controla el énfasis visual de la insignia.

:::example {label="Estilos de insignia"}
```markdown
:badge[Con relleno]{variant=main size=1}
:badge[Fondo suave]{variant=tonal size=1}
:badge[Con borde]{variant=outline size=1}
```
:::

### Color

`scheme` elige un color de la paleta de SIMAI Framework: primario, secundario,
neutro o de estado.

:::example {label="Colores de insignia"}
```markdown
:badge[Primario]{scheme=primary size=1}
:badge[Secundario]{scheme=secondary size=1}
:badge[Terciario]{scheme=tertiary size=1}
:badge[Neutro]{scheme=neutral size=1}
:badge[Información]{scheme=info size=1}
:badge[Éxito]{scheme=success size=1}
:badge[Advertencia]{scheme=warning size=1}
:badge[Error]{scheme=danger size=1}
:badge[Sobre la superficie]{variant=main scheme=on-surface size=1}
```
:::

### Tamaño

`size` selecciona un nivel de la escala de SIMAI Framework. El tamaño predeterminado de la insignia
es pequeño para que encaje en la línea de texto.

:::example {label="Tamaños de insignia"}
```markdown
:badge[1/3]{size=1/3}
:badge[1/2]{size=1/2}
:badge[1]{size=1}
```
:::

### Nombre y valor

`value` añade un segundo texto a la insignia y forma una pareja «nombre │
valor», por ejemplo, un paquete y su versión. Una línea vertical fina de la altura del texto los separa. La pareja permanece en una misma línea. Si el nombre es largo, se trunca con puntos suspensivos y el valor permanece completo. Si se omite `value`, aparece una insignia normal.

:::example {label="Insignia con nombre y valor"}
```markdown
:badge[@simai-studio/view]{value=1.19.1 variant=outline scheme=neutral size=1}
:badge[docara]{value=3.20.0 variant=outline scheme=primary size=1}
:badge[Estado de la compilación]{value=Listo scheme=success size=1}
```
:::

Si un valor contiene espacios, usa comillas: `value="1.19.1 beta"`. Un valor vacío produce un error de compilación. La insignia es estática y pulsarla no copia nada.

## Accesibilidad

- Los lectores de pantalla leen la insignia con el resto de la línea. Usa una etiqueta que se entienda incluso sin color.
- El color refuerza la etiqueta. Por ejemplo, muestra la palabra «Error» sobre un fondo rojo.
- Para navegar a otra página usa un [botón de enlace](../button/). Las insignias no son interactivas.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `variant` | `main`, `tonal`, `outline` | `tonal` | Estilo: `main` con relleno del color principal, `tonal` con fondo suave y `outline` con borde. Se admite el nombre anterior `type` con una advertencia. |
| `scheme` | `primary`, `secondary`, `tertiary`, `neutral`, `info`, `success`, `warning`, `danger`, `on-surface` | `primary` | Color de la paleta de SIMAI Framework: primario, secundario, neutro o de estado. |
| `size` | `1/3`, `1/2`, `1` | `1/3` | Nivel de tamaño de la insignia. |
| `value` | Cadena | — | Valor que sigue al nombre, separado por una línea fina, como en «nombre │ valor». Úsalo, por ejemplo, para la versión de un paquete. Un valor vacío produce un error. |

<!-- docara:component-parameters:end -->

## Véase también

- [Botón de enlace](../button/)
- [Icono](../icon/)
- [Entrada de teclado](../kbd/)
