---
description: "Destaca un enlace importante con el aspecto de un botón. Elige el estilo, el color, el tamaño y el icono para enlazar a una página o un archivo."
---

# Botón de enlace

Este componente destaca un enlace importante a un paso, una página o un archivo. Es un enlace normal con aspecto de botón y funciona incluso sin scripts.

## Ejemplo

:::example {label="Botón de enlace"}
```markdown
:button[Ver componentes]{href=../../ variant=outline scheme=on-surface icon=arrow_forward}
```
:::

## Sintaxis

```markdown
:button[Abrir la guía]{href=/es/start/}
```

- Escribe el texto del botón entre corchetes y los parámetros entre llaves. `href` es obligatorio: si falta la dirección, la compilación se detiene.
- La dirección puede ser una ruta del sitio, un ancla o una URL `https://`. La compilación rechaza direcciones inseguras.

El componente usa el botón `sf-button` de SIMAI Framework.

## Variantes

### Estilo

`variant` controla el énfasis, desde la acción principal con relleno hasta un botón con aspecto
de enlace.

:::example {label="Estilos de botón"}
```markdown
:button[Con relleno]{href=../../../ variant=default}
:button[Fondo suave]{href=../../../ variant=tonal}
:button[Con borde]{href=../../ variant=outline}
:button[Como enlace]{href=../../../ variant=link}
```
:::

### Color

`scheme` selecciona el color primario, el secundario o el del texto de la página.

:::example {label="Colores de botón"}
```markdown
:button[Primario]{href=../../../ scheme=primary}
:button[Secundario]{href=../../../ scheme=secondary}
:button[Color del texto]{href=../../../ variant=outline scheme=on-surface}
```
:::

### Tamaño e icono

`size` selecciona el tamaño y `icon` añade un icono de Material Symbols por su
nombre.

:::example {label="Tamaños e icono"}
```markdown
:button[Compacto]{href=../../../ size=1/2}
:button[Normal]{href=../../../ size=1 icon=arrow_forward}
:button[Grande]{href=../../../ size=2}
```
:::

## Accesibilidad

- El botón es un enlace `<a>`. Usa Tab para enfocarlo y Entrar para abrirlo.
- El texto visible es el nombre accesible del enlace. Indica lo que ocurrirá, por ejemplo, «Descargar archivo». El icono es decorativo y el lector de pantalla lo omite.
- Destaca una sola acción principal con relleno. Para las demás, usa un borde o el aspecto de un enlace.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `href` (obligatorio) | Cadena | — | Destino del botón: ruta del sitio, ancla o dirección `https://`. |
| `variant` | `default`, `tonal`, `outline`, `link` | `default` | Estilo: `default` con relleno, `tonal` con fondo suave, `outline` con borde y `link` como enlace. Se admite el nombre anterior `type` con una advertencia. |
| `scheme` | `primary`, `secondary`, `on-surface` | `primary` | Color del botón: primario, secundario o el del texto de la página. |
| `size` | `1/2`, `1`, `2` | `1` | Nivel de tamaño del botón. |
| `icon` | Cadena | — | Nombre del icono de Material Symbols que aparece tras el texto del botón. |

<!-- docara:component-parameters:end -->

## Véase también

- [Insignia](../badge/) para mostrar una etiqueta estática.
- [Componentes ui.* de SIMAI Framework](../../simai-framework/smart-ui/): el botón `ui.button`.
- [Enlaces e imágenes](/es/authoring/markdown/#enlaces-e-imágenes)
