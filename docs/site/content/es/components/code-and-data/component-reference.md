---
description: Genera la referencia de un componente a partir de sus manifiestos: atributos, eventos, métodos, variables CSS y accesibilidad. Un diccionario traduce las descripciones.
---

# Referencia del componente

La referencia muestra la etiqueta, los atributos, los eventos, los métodos, las variables CSS y los datos de accesibilidad del componente. Docara los lee de los manifiestos al compilar para que coincidan con la versión publicada. Coloca el bloque en la página del componente bajo «Parámetros» o «Referencia».

## Ejemplo

:::example {label="Referencia del componente"}
```markdown
:::component_reference {component=demo-counter}
:::
```
:::

## Sintaxis

```markdown
:::component_reference {component=sf-view-table}
:::
```

- Deja vacío el bloque: Docara añade el contenido durante la compilación.
- `component` es la etiqueta del componente. Docara busca los manifiestos en `components/`: `components/<directorio>/smart.manifest.json` y, si existe, `components/<directorio>/component.json`. El nombre del directorio se obtiene quitando el prefijo `sf-` de la etiqueta: `sf-view-table` corresponde a `components/view-table/` y `demo-counter` a `components/demo-counter/`. Esta es también la estructura de `smart/` en una distribución de SIMAI Framework o de un conjunto, por lo que puedes copiarla directamente.
- El manifiesto debe describir la misma etiqueta (`custom_element`). Si no coincide, la compilación se detiene.

```text
docara.json
components/
  view-table/
    smart.manifest.json
    component.json
content/
  ru/
    lang.json
    component-reference.json
```

## Contenido de la referencia

| Parte | Origen |
| --- | --- |
| `overview` | Etiqueta, `summary`, `id`, `version` y `lifecycle` del manifiesto |
| `attributes` | `inputs.properties`: tipo o valores admitidos, valor predeterminado y `description`. Los obligatorios se toman de `inputs.required`. |
| `events` | `events`: datos `detail` de `payload` y `summary`. Los nombres anteriores marcados con `alias_of` aparecen debajo de la tabla. |
| `methods` | `methods`: argumentos, `returns` y `summary` |
| `css` | `css-variables` de `component.json`: nombre y tipo |
| `accessibility` | `accessibility`: rol, nombre accesible, teclas y foco |

Se omiten las descripciones que solo repiten el nombre, como «Public runtime method reset.». Cuando falta una sección en el manifiesto, se conserva el título y se indica que no está declarada.

## Variantes

### Mostrar parte de la referencia

`sections` selecciona las partes y su orden. Si se incluyen varias, cada una salvo
`overview` recibe un título de tercer nivel. Una parte individual se muestra sin
título para que lo escribas en la página.

:::example {label="Solo eventos"}
```markdown
:::component_reference {component=demo-counter sections=events}
:::
```
:::

## Traducción

Las descripciones de los manifiestos están en inglés. Para traducirlas, coloca el diccionario `component-reference.json` en el directorio de contenido del idioma, junto a `lang.json`:

```json
{
    "schema": "docara.component_reference.v1",
    "strings": {
        "The current value.": "Valor actual.",
        "css:--demo-counter-gap": "Espacio entre el campo y los botones."
    }
}
```

- Cada clave es una cadena exacta del manifiesto y su valor es la traducción. Puedes usar comillas invertidas para mostrar código.
- En `component.json` las variables CSS carecen de descripción para el lector. Usa la clave `css:<nombre de la variable>` para añadirla. Sin diccionario, esa celda de la tabla queda vacía.
- Si el idioma no tiene diccionario, se muestra el texto original del manifiesto.
- El diccionario se comprueba en cada compilación. Si falta la traducción de una cadena usada por el bloque, la compilación se detiene con `COMPONENT_REFERENCE_TRANSLATION_MISSING` e indica las primeras cadenas ausentes. Si queda una entrada que ningún bloque usa, la compilación completa se detiene con `COMPONENT_REFERENCE_TRANSLATION_STALE`. Elimínala o actualízala para que coincida con el manifiesto. La compilación de una página individual no comprueba las entradas obsoletas.

Las etiquetas de la referencia, como «Atributos», «Valor predeterminado» o «Descripción», proceden de las cadenas `reference.*` en [`lang.json`](/es/reference/lang-json/). Puedes sustituirlas.

## Accesibilidad

- Los atributos, eventos, métodos y variables CSS se muestran en tablas con encabezados de columna.
- La etiqueta, el contrato y la accesibilidad usan listas de definiciones para que los lectores de pantalla lean cada nombre junto a su valor.
- Los títulos de las partes se incluyen en el índice de la página.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `component` (obligatorio) | Cadena | — | Etiqueta del componente que se documenta, por ejemplo `sf-view-table`. Docara lee los manifiestos de `components/<directorio>/`. |
| `sections` | Cadena | `overview,attributes,events,methods,css,accessibility` | Partes que se muestran, en orden y separadas por comas: `overview`, `attributes`, `events`, `methods`, `css` y `accessibility`. Si se omite, se muestran todas. |

<!-- docara:component-parameters:end -->

## Véase también

- [Errores de páginas y Markdown](/es/reference/errors/content/)
- [Cadenas de interfaz de lang.json](/es/reference/lang-json/)
