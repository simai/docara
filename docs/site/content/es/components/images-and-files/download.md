---
description: "Presenta un archivo para descargar con su nombre, formato, tamaño y suma de comprobación visibles antes de la descarga."
---

# Descarga

El bloque presenta el archivo como una acción de descarga. Antes de pulsarla, el lector puede ver el nombre, el formato, el tamaño y, si se indica, la suma de comprobación.

## Ejemplo

:::example {label="Descarga"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 KB"}
[Descargar el símbolo de Docara](../../../assets/docara-mark.svg)
:::
```
:::

## Sintaxis

```markdown
:::download {title="archive.zip" format="ZIP" file_size="4,8 MB"}
[Descargar el archivo comprimido](../../../files/archive.zip)
:::
```

- Incluye exactamente un enlace Markdown al archivo. Si falta, la compilación se detiene.
- El texto del enlace se convierte en la etiqueta del botón. Indica la acción y el archivo.
- Todos los parámetros son opcionales. Sin ellos, solo aparece el botón de descarga.

## Variantes

### Información del archivo

`title`, `format`, `file_size` y `checksum` aparecen junto al botón.
Indica únicamente valores que hayas comprobado.

:::example {label="Con suma de comprobación"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 KB" checksum="SHA-256: 061e…fa90"}
[Descargar y verificar](../../../assets/docara-mark.svg)
:::
```
:::

### Acción

`action=download` ofrece guardar el archivo. `action=open` lo abre en el
navegador, una opción útil para archivos PDF e imágenes.

:::example {label="Abrir en el navegador"}
```markdown
:::download {title="docara-mark.svg" format="SVG" action=open}
[Abrir el símbolo de Docara](../../../assets/docara-mark.svg)
:::
```
:::

## Accesibilidad

- El botón es un enlace. Recibe el foco con Tab y se activa con Entrar.
- El texto del enlace le da su nombre accesible. Usa una descripción como «Descargar el archivo de documentación».
- El formato y el tamaño aparecen como texto junto al botón para que se sepa qué se va a descargar.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `title` | Cadena | — | Nombre del archivo visible para el lector. Se acepta el nombre anterior `name` con una advertencia. |
| `format` | Cadena | — | Formato del archivo, por ejemplo `PDF` o `ZIP`. |
| `file_size` | Cadena | — | Tamaño del archivo, por ejemplo `2 MB`. Se acepta el nombre anterior `size` con una advertencia. |
| `checksum` | Cadena | — | Suma de comprobación que permite verificar el archivo. |
| `action` | `download`, `open` | `download` | `download` descarga el archivo y `open` lo abre en el navegador. |

<!-- docara:component-parameters:end -->

## Véase también

- [Botón de enlace](../../inline/button/) para navegar sin mostrar la información de un archivo.
- [Figura](../figure/)
- [Enlaces e imágenes](/es/authoring/markdown/#enlaces-e-imágenes)
