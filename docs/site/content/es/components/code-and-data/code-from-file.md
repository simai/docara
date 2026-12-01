---
description: Incluye un fragmento de un archivo del proyecto por números de línea, región o delimitadores. El código publicado se mantiene sincronizado con el original.
---

# Código desde un archivo

Inserta un fragmento de un archivo del proyecto sin copiarlo en el Markdown. Docara lo lee al compilar, así que el ejemplo refleja el código disponible al publicar.

## Ejemplo

:::example {label="Código desde un archivo"}
```markdown
:::code {src="../../../../snippets/install.php" lines="1-8"}
:::
```
:::

## Sintaxis

```markdown
:::code {src="../../../../snippets/install.php" lines="1-8"}
:::
```

- El bloque queda vacío. Docara lee el código del archivo `src`. La ruta es relativa al directorio de la página y debe permanecer dentro del proyecto.
- Docara deduce el lenguaje y la etiqueta del nombre del archivo. Puedes especificarlos con `lang` y `title`.
- Elige un único método para seleccionar el fragmento: `lines`, `region` o la pareja `start_after` y `end_before`. Si combinas dos métodos, la compilación se detiene con `MARKDOWN_CODE_OPTIONS_CONFLICT`.
- `highlight`, `numbers`, `focus` y `layout` funcionan como en un [bloque de código normal](../code/).

## Variantes

### Líneas del archivo

`lines` indica una línea (`4`) o un intervalo (`4-12`). La numeración empieza en 1. Si el final
del intervalo supera la longitud del archivo, se muestran las líneas hasta el final del archivo.

### Región del archivo

Delimita la región dentro del propio archivo con comentarios en su lenguaje:
`// #region build` y `// #endregion build`. También puedes usar `# region build`
y `<!-- #region build -->`. Las líneas que delimitan la región se omiten del fragmento.

:::example {label="Región build con números de línea del archivo"}
```markdown
:::code {src="../../../../snippets/site-builder.php" region=build dedent=true numbers highlight=3}
:::
```
:::

Con `numbers` se muestran los números de línea originales del archivo. `highlight` cuenta desde la primera línea del fragmento. `dedent=true` elimina la sangría común.

### Entre líneas delimitadoras

Si el archivo no contiene regiones, selecciona un fragmento con el texto de las líneas que lo rodean. Las líneas que contienen `start_after` y `end_before` se excluyen del resultado.

:::example {label="Entre líneas delimitadoras"}
```markdown
:::code {src="../../../../snippets/site-builder.php" start_after="#region read" end_before="#endregion read"}
:::
```
:::

## Estados

### Validación durante la compilación

Docara comprueba el archivo antes de compilar. La compilación se detiene en los siguientes casos:

- La ruta es absoluta o sale del directorio raíz del proyecto.
- El archivo no existe, es un directorio o es un enlace simbólico.
- El archivo supera 1 MiB o no usa UTF-8.
- El intervalo `lines` está mal escrito, termina antes de empezar o empieza después de la última línea.
- El archivo no contiene la región `region` o los delimitadores `start_after` y `end_before`.

Consulta los códigos y sus soluciones en [Código desde un archivo](/es/reference/errors/content/#código-desde-un-archivo), en la referencia de errores.

## Accesibilidad

- El fragmento conserva el aspecto y los controles de un bloque de código normal: copia, ajuste de líneas e indicadores de cambios.
- La etiqueta predeterminada es el nombre del archivo. Si muestras un fragmento, puedes indicarlo en la etiqueta, por ejemplo, `title="install.php, instalación"`.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `src` (obligatorio) | Cadena | — | Ruta al archivo del proyecto que contiene el código. |
| `lang` | Cadena | `text` | Lenguaje para el resaltado de sintaxis. |
| `lines` | Cadena | — | Intervalo de líneas del archivo, por ejemplo `10-24`. |
| `title` | Cadena | — | Etiqueta sobre el código. Si se omite, se usa el nombre del archivo. |
| `highlight` | Cadena | — | Líneas que se resaltan: números e intervalos separados por comas. |
| `numbers` | Cadena | `false` | Muestra los números de línea. Usa `true` o el número de la primera línea. |
| `focus` | Cadena | — | Líneas que se destacan atenuando las demás. |
| `layout` | `default`, `terminal` | `default` | `terminal` da al bloque el aspecto de una terminal. |
| `region` | Cadena | — | Nombre de la región delimitada por los comentarios `#region` y `#endregion`. |
| `start_after` | Cadena | — | Texto de la línea anterior al comienzo del fragmento. |
| `end_before` | Cadena | — | Texto de la línea posterior al final del fragmento. |
| `dedent` | `true`, `false` | `false` | Elimina la sangría común de las líneas del fragmento. |

<!-- docara:component-parameters:end -->

## Véase también

- [Código](../code/)
- [Ejemplo interactivo](../../blocks/example/): un ejemplo compartido del proyecto.
- [Archivos del proyecto](/es/start/project-files/)
