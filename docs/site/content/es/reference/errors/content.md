---
description: "Códigos de error en las páginas de Markdown — en el front matter, bloques, componentes y sus parámetros, imágenes, enlaces y índice — con causa y forma de solucionarlo."
---

# Errores de páginas y Markdown

Estos errores corresponden a la misma página. En la explicación que sigue al código suele incluirse la ruta al archivo y el número de línea. La forma en que se escriben los bloques se muestra en las páginas [Markdown](/es/authoring/markdown/) y [componentes](/es/components/).

## Encabezado de la página (front matter)

El front matter es el bloque situado entre dos líneas `---` al inicio de la página. Docara admite las claves `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile`, `template`, `template_omit`, `composition_recipe` y `sources`, una por línea.

| Código | Causa y solución |
| --- | --- |
| `FRONT_MATTER_UNTERMINATED` | El bloque comienza con la línea `---`, pero no está cerrado. **Cómo resolverlo:** Añade la línea de cierre `---`. |
| `FRONT_MATTER_SYNTAX_INVALID` | La línea no parece tener el formato `clave: valor`, por ejemplo, con letras mayúsculas en la clave o un valor en múltiples líneas. **Cómo resolverlo:** Escribe una sola pareja `clave: valor` por línea. |
| `FRONT_MATTER_KEY_UNKNOWN` | La clave no está en la lista de claves admitidas. **Cómo resolverlo:** Elimina la clave o mueve la configuración a `<page>.page.json`. |
| `FRONT_MATTER_KEY_DUPLICATE` | La clave se especificó dos veces. **Cómo resolverlo:** Deja solo una. |
| `FRONT_MATTER_VALUE_EMPTY` | Falta el valor de una clave o la cadena entre comillas está vacía. **Cómo resolverlo:** Indica un valor o elimina la clave. |
| `FRONT_MATTER_STRING_INVALID` | El texto entre comillas dobles no es una cadena JSON válida, o el texto sin comillas contiene `[`, `]`, `{`, `}`. **Cómo resolverlo:** Coloca este texto entre comillas dobles: `title: "Campo [beta]"`. |
| `FRONT_MATTER_DRAFT_INVALID` | `draft` tiene un valor distinto de `true` o `false`. **Cómo resolverlo:** Indica `draft: true` o `draft: false`. |
| `FRONT_MATTER_NOINDEX_INVALID` | `noindex` tiene un valor distinto de `true` o `false`. **Cómo resolverlo:** Indica `noindex: true` o `noindex: false`. |
| `FRONT_MATTER_TAGS_INVALID` | `tags` no está escrito como una lista entre corchetes. **Cómo resolverlo:** Escribe `tags: [ui, status]`. |
| `FRONT_MATTER_TAG_INVALID` | La etiqueta contiene letras mayúsculas, espacios en blanco u otros símbolos. **Cómo resolverlo:** Utiliza letras minúsculas de cualquier alfabeto, dígitos, `.`, `_` y `-`, por ejemplo `tags: [despliegue, i18n]`. |
| `FRONT_MATTER_TAG_DUPLICATE` | La etiqueta se repite. **Cómo resolverlo:** Elimina la repetición. |
| `FRONT_MATTER_TRANSLATION_KEY_INVALID` | `translation_key` no es un identificador en minúsculas. **Cómo resolverlo:** Utiliza letras latinas minúsculas, dígitos, `.`, `_` y `-`, por ejemplo `start.install`. |
| `FRONT_MATTER_PROFILE_INVALID` | Perfil de página desconocido. **Cómo resolverlo:** Indica uno de los perfiles: `landing`, `article`, `tutorial`, `how_to`, `reference`, `explanation`. |
| `FRONT_MATTER_TEMPLATE_INVALID` | `template` no es un id de plantilla. **Cómo resolverlo:** Indica el id de plantilla desde `docara.authoring.json`: letras latinas minúsculas, dígitos, `_` y `-`. |
| `FRONT_MATTER_TEMPLATE_OMIT_INVALID` | `template_omit` no está escrito como una lista entre corchetes o contiene un ID incorrecto. **Cómo resolverlo:** Escribe `template_omit: [classes]`, enumerando los IDs de las secciones de plantilla. |
| `FRONT_MATTER_SOURCES_INVALID` | `sources` no está escrito como una lista entre corchetes o contiene más de 200 rutas. **Cómo resolverlo:** Escribe `sources: [ui-source:src/smart/settings/index.js]`. |
| `FRONT_MATTER_SOURCE_PATH_INVALID` | Una ruta de `sources` es absoluta, contiene `.`, `..`, `\` o un segmento vacío, tiene un patrón `*`/`?` fuera del último segmento o está repetida. **Cómo resolverlo:** Escribe la ruta desde su raíz, como `ui-source:src/smart/settings/*.scss`, o `docs/config.json` desde la carpeta del sitio. |
| `FRONT_MATTER_COMPOSITION_RECIPE_INVALID` | El valor de `composition_recipe` no es una ruta relativa segura a un archivo `.json`. **Cómo resolverlo:** Indica una ruta desde la raíz del proyecto sin `..` ni `//`. |

## Reglas generales de bloques

Los bloques de Markdown comienzan con la línea `:::nombre` y terminan con la línea `:::`.

| Código | Causa y solución |
| --- | --- |
| `MARKDOWN_BLOCK_UNCLOSED` | El bloque no tiene una línea de cierre `:::`. **Cómo resolverlo:** Añade `:::` después del contenido del bloque. El número de línea de inicio está indicado en el mensaje. |
| `MARKDOWN_BLOCK_EMPTY` | El bloque está abierto y inmediatamente cerrado. **Cómo resolverlo:** Añade contenido o elimina el bloque. |
| `MARKDOWN_BLOCK_NESTING_UNSUPPORTED` | Dentro de un bloque está otro bloque Docara o Smart. **Cómo resolverlo:** Mueve el bloque interno al exterior. Dentro se puede usar Markdown normal. Excepciones: `grid` con `card` y `columns`. |
| `MARKDOWN_BLOCK_INDENTATION_UNSUPPORTED` | El bloque comienza con sangría, por ejemplo, dentro de una lista o cita. **Cómo resolverlo:** Escribe la línea `:::nombre` sin sangría en el nivel superior de la página. |
| `MARKDOWN_BLOCK_LIMIT_EXCEEDED`, `FRAMEWORK_DIRECTIVE_LIMIT_EXCEEDED` | La página contiene más de 64 líneas de apertura de bloques y componentes. **Cómo resolverlo:** Divide el contenido en varias páginas. |
| `MARKDOWN_BLOCK_INPUT_INVALID`, `MARKDOWN_INLINE_INPUT_INVALID` | El archivo no está en codificación UTF-8. **Cómo resolverlo:** Guarda la página en UTF-8. |
| `MARKDOWN_COMPONENT_ATTRIBUTES_INVALID` | Los atributos dentro de `{...}` después del nombre del bloque están mal escritos. **Cómo resolverlo:** Escribe `{nombre=valor}`; si el valor contiene espacios, colóquelo entre comillas dobles. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_DUPLICATE` | El atributo se especifica dos veces, incluidos los nombres antiguos y nuevos, por ejemplo `type` y `variant` en un badge. **Cómo resolverlo:** Deja solo uno, con el nuevo nombre. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_UNKNOWN` | El bloque no admite este atributo. **Cómo resolverlo:** Revisa la lista de atributos en la página del bloque en [catálogo de componentes](/es/components/). |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | El valor del atributo no está en la lista permitida. **Cómo resolverlo:** Elige un valor según la descripción del bloque. |
| `MARKDOWN_PARAMETER_DEPRECATED` | Advertencia, no error: la página utiliza el nombre antiguo de un parámetro o un valor antiguo, por ejemplo `view` en lugar de `layout` o `ratio=16x9` en lugar de `ratio=16/9`. La página se muestra igual, la compilación no se detiene y muestra una línea de resumen. **Cómo resolverlo:** Ejecuta `docara validate page <ruta>`: mostrará la línea y el nuevo nombre. Sustituye el nombre o el valor. La lista completa está en el apartado [«Nombres obsoletos de parámetros»](/es/start/component-model/#nombres-de-parámetros-obsoletos). |
| `PRESERVED_NOT_SHOWN` | Advertencia, no error: en la página hay un bloque `:::preserved`. Su texto permanece en el Markdown original, pero en la página compilada, su título y descripción no aparecen. La compilación no se detiene y muestra una sola línea de resumen. **Cómo resolverlo:** Si el texto se almacena intencionalmente en el bloque, no es necesario hacer nada. Para mostrar el texto en el sitio, mueva el contenido del bloque o elimina las líneas `:::preserved` y la cierre `:::`. Ejecutar `docara validate page <ruta>` mostrará cada línea de bloque. Si dentro del bloque hay otros bloques, abrándolos con una línea más larga, por ejemplo `::::preserved`, y cierra con `::::`. |
| `MARKDOWN_RAW_HTML_FORBIDDEN` | El Markdown incluye etiquetas HTML que Docara no incorpora directamente a la página. **Cómo resolverlo:** Reescribe el fragmento en Markdown o muestra el código en un bloque [html](/es/components/code-and-data/html/) o [example](/es/components/blocks/example/), que lo presenta en un marco aislado. |
| `MARKDOWN_BLOCK_PLACEHOLDER_CARDINALITY_INVALID`, `MARKDOWN_INLINE_PLACEHOLDER_CARDINALITY_INVALID`, `FRAMEWORK_PLACEHOLDER_CARDINALITY_INVALID` | El texto de la página coincidió accidentalmente con una etiqueta de uso interno, que Docara asigna al bloque. **Cómo resolverlo:** Cambia el texto cercano al bloque. Si el error vuelve a ocurrir, comuníquelo en el repositorio de Docara. |

## Enlaces e imágenes

| Código | Causa y solución |
| --- | --- |
| `MARKDOWN_LINK_URL_UNSAFE`, `MARKDOWN_IMAGE_URL_UNSAFE` | El enlace o la imagen utiliza un esquema peligroso, por ejemplo `javascript:` o `data:`. **Cómo resolverlo:** Utiliza `https://`, `mailto:` o una ruta dentro del sitio web. |
| `MARKDOWN_LOCAL_IMAGE_UNSAFE` | La imagen de `/assets/...` no existe, está fuera del directorio `assets/` del sitio, se accede a ella a través de un enlace o tiene un formato incompatible. **Cómo resolverlo:** Coloca el archivo en `assets/`, junto a `docara.json`. Se admiten AVIF, GIF, JPEG, PNG, SVG y WebP. |
| `MARKDOWN_LOCAL_IMAGE_CASE_MISMATCH` | La ruta no coincide con las mayúsculas y minúsculas del archivo, por ejemplo, `Logo.png` frente a `logo.png`. **Cómo resolverlo:** Corrige la ruta. En un servidor Linux la imagen no se abrirá con la capitalización incorrecta. |
| `MARKDOWN_LOCAL_IMAGE_CONTEXT_INVALID`, `MARKDOWN_LOCAL_IMAGE_RECEIPT_INVALID` | Un archivo fuera del directorio de contenido del idioma usa una imagen de `/assets/`. **Cómo resolverlo:** Usa esas imágenes solo en páginas de `content/<idioma>/`. |

## Bloques de página

| Código | Causa y solución |
| --- | --- |
| `MARKDOWN_ALERT_CONTENT_REQUIRED` | El bloque alert no tiene texto. **Cómo resolverlo:** Añade una explicación. |
| `MARKDOWN_BANNER_CONTENT_REQUIRED` | Bloque obsoleto `:::banner` vacío. **Cómo resolverlo:** Sustitúyelo por [alert](/es/components/blocks/alert/) sin título y añade el texto. |
| `MARKDOWN_DETAILS_HEADING_REQUIRED` | El bloque [Details](/es/components/blocks/details/) no comienza con un encabezado de nivel 2 a 4. **Cómo resolverlo:** Coloca un encabezado en la primera línea. Será la etiqueta del bloque desplegable. |
| `MARKDOWN_DETAILS_CONTENT_REQUIRED` | En los detalles no hay texto después del título. **Cómo resolverlo:** Añade el contenido. |
| `MARKDOWN_STEPS_ORDERED_LIST_REQUIRED` | El bloque [Steps](/es/components/blocks/steps/) requiere exactamente una lista numerada. **Cómo resolverlo:** Deja una sola lista con elementos `1.`, `2.`, `3.`. |
| `MARKDOWN_TABS_ITEMS_REQUIRED` | En [tabs](/es/components/blocks/tabs/) hay menos de dos pestañas. Una pestaña es un encabezado de nivel 3 con texto debajo. **Cómo resolverlo:** Añade al menos dos encabezados `###` con contenido. |
| `MARKDOWN_TABS_ITEM_INVALID` | A una pestaña le falta el título o el contenido. **Cómo resolverlo:** Asigna un título a cada encabezado `###` y escribe contenido debajo. |
| `MARKDOWN_TABS_DEFAULT_NOT_FOUND` | El parámetro `default` de [tabs](/es/components/blocks/tabs/) identifica una pestaña inexistente. El mensaje enumera las disponibles. **Cómo resolverlo:** Indica su título o su identificador, formado al pasar el título a minúsculas y sustituir la puntuación por guiones. |
| `MARKDOWN_TREE_LIST_REQUIRED` | El bloque [Tree](/es/components/blocks/tree/) requiere una sola lista de viñetas anidada. **Cómo resolverlo:** Deja una lista marcada con `-` y elementos anidados. |
| `MARKDOWN_FIGURE_IMAGE_REQUIRED` | El bloque [Figure](/es/components/images-and-files/figure/) no contiene exactamente una imagen o contiene texto de más. **Cómo resolverlo:** Deja una sola imagen y, si lo deseas, un párrafo como pie. |
| `MARKDOWN_MEDIA_CONTENT_REQUIRED` | En [media](/es/components/images-and-files/media/) no hay imagen ni texto. **Cómo resolverlo:** Añade una imagen y texto junto a ella. |
| `MARKDOWN_GRID_CARD_REQUIRED` | Hay contenido distinto de bloques `card` dentro de [grid](/es/components/layout/grid/). **Cómo resolverlo:** Coloca el contenido en bloques [card](/es/components/layout/card/). |
| `MARKDOWN_GRID_COLUMNS_MIN_CONFLICT` | El bloque [grid](/es/components/layout/grid/) define tanto `columns` como `min`. **Cómo resolverlo:** Utiliza uno solo. Con `columns` fijas el número de columnas. Con `min` se muestran tantas tarjetas por fila como quepan. |
| `MARKDOWN_DOWNLOAD_LINK_REQUIRED` | El bloque [Download](/es/components/images-and-files/download/) requiere exactamente un enlace. **Cómo resolverlo:** Deja un solo enlace al archivo. |
| `MARKDOWN_QUOTE_ATTRIBUTION_REQUIRED` | La cita no tiene autor ni fuente. **Cómo resolverlo:** Indica el autor o la fuente. |
| `MARKDOWN_MATH_SOURCE_REQUIRED` | [Math](/es/components/code-and-data/math/) vacío. **Cómo resolverlo:** Añade una fórmula en el registro de TeX. |
| `MARKDOWN_DIAGRAM_SOURCE_REQUIRED` | [Diagrama](/es/components/code-and-data/diagram/) vacío. **Cómo resolverlo:** Añade una descripción del diagrama. |
| `MARKDOWN_DIAGRAM_LABEL_EMPTY` | El parámetro `label` del [diagrama](/es/components/code-and-data/diagram/) está vacío. Los lectores de pantalla lo usan como alternativa textual. **Cómo resolverlo:** Describe el diagrama en `label` o elimina el parámetro para que se lea el valor de `title`. |
| `MARKDOWN_DIAGRAM_SOURCE_FENCED` | Dentro del [diagrama](/es/components/code-and-data/diagram/), el código está delimitado como ```` ```mermaid ````. El bloque ya indica el tipo de diagrama. Los delimitadores llegarían como texto al navegador y Mermaid mostraría un error. **Cómo resolverlo:** Retira las líneas con ```` ``` ```` y deja solo el código del diagrama. |
| `MARKDOWN_HTML_FENCE_REQUIRED` | El bloque [Html](/es/components/code-and-data/html/) requiere exactamente un bloque de código HTML. **Cómo resolverlo:** Deja un solo bloque de código con el lenguaje `html`. |
| `MARKDOWN_BACKLINKS_LIMIT_INVALID` | El valor de `limit` en [backlinks](/es/components/blocks/backlinks/) está fuera del intervalo 1–50. **Cómo resolverlo:** Indica un número de 1 a 50. |
| `MARKDOWN_SCHEMA_REFERENCE_FIELDS_INVALID` | `fields` en `schema_reference` indica un campo que no existe en el esquema o que está escrito con espacios. **Cómo resolverlo:** Enumera los campos de nivel superior separados por comas sin espacios: `fields=reading,search`. |
| `MARKDOWN_INLINE_COMPONENT_LABEL_REQUIRED` | Un componente incorporado en el texto, por ejemplo `:badge[...]` o `:kbd[...]`, está vacío. **Cómo resolverlo:** Escribe el texto entre corchetes: `:kbd[Esc]`. |
| `MARKDOWN_ATLAS_FILTER_INVALID` | El filtro de Atlas contiene símbolos no permitidos. **Cómo resolverlo:** Enumera los identificadores separados por comas: letras latinas minúsculas, dígitos, `.`, `_`, `-`. |

## Código del archivo

| Código | Causa y solución |
| --- | --- |
| `MARKDOWN_CODE_SOURCE_REQUIRED` | El bloque [código desde un archivo](/es/components/code-and-data/code-from-file/) no tiene `src`. **Cómo resolverlo:** Indica la ruta al archivo en `src`. |
| `MARKDOWN_CODE_SOURCE_UNSAFE` | La ruta en `src` es absoluta, sale del proyecto o apunta a un enlace simbólico, o falta el archivo. **Cómo resolverlo:** Usa la ruta de un archivo existente relativa a la página. |
| `MARKDOWN_CODE_SOURCE_INVALID` | El archivo supera 1 MiB o no está en UTF-8. **Cómo resolverlo:** Utiliza un archivo más pequeño o selecciona el fragmento que necesitas con `lines`. |
| `MARKDOWN_CODE_LINES_INVALID` | `lines` debe escribirse como `N` o `N-M`. **Cómo resolverlo:** Escribe `lines=5` o `lines=5-12`. |
| `MARKDOWN_CODE_LANGUAGE_INVALID` | El idioma de resaltado contiene símbolos no permitidos. **Cómo resolverlo:** Indica el idioma en letras minúsculas, por ejemplo `php` o `json`. |
| `MARKDOWN_CODE_RANGE_INVALID` | En `highlight` o `focus` de un [bloque de código](/es/components/code-and-data/code/) hay números de línea fuera de rango, intervalos invertidos o valores no numéricos, o `start_after` y `end_before` han dejado el bloque sin líneas. **Cómo resolverlo:** Separa los números con comas y empieza a contar desde la primera línea del bloque, por ejemplo, `highlight="1,4-6"`. |
| `MARKDOWN_CODE_REGION_UNKNOWN` | En el archivo no hay una sección con `region`, la sección no está cerrada con `#endregion`, o ninguna línea contiene el texto `start_after` o `end_before`. **Cómo resolverlo:** Marca la sección en el archivo con comentarios `// #region nombre` y `// #endregion nombre` o corrige el nombre y el texto de las etiquetas. |
| `MARKDOWN_CODE_OPTIONS_CONFLICT` | El fragmento del archivo se selecciona de forma simultánea mediante `lines` junto con `region` o con `start_after` y `end_before`. **Cómo resolverlo:** Deja solo un método. |

## Referencia del componente

| Código | Causa y solución |
| --- | --- |
| `MARKDOWN_COMPONENT_REFERENCE_COMPONENT_INVALID` | El campo `component` de la [referencia del componente](/es/components/code-and-data/component-reference/) está vacío o no tiene el formato de una etiqueta: debe contener letras latinas minúsculas, dígitos y al menos un guion. **Cómo resolverlo:** Indica una etiqueta válida, por ejemplo, `component=sf-view-table`. |
| `MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID` | `sections` indica una parte desconocida, repite una parte o está escrita con espacios. **Cómo resolverlo:** Enumera las secciones mediante comas sin espacios, seleccionando entre `overview`, `attributes`, `events`, `methods`, `css`, `accessibility`. |
| `COMPONENT_REFERENCE_MANIFEST_MISSING` | No existe `components/<directorio>/smart.manifest.json` para la etiqueta indicada en `component`. El directorio corresponde al nombre de la etiqueta sin el prefijo `sf-`. **Cómo resolverlo:** Copia el manifiesto a ese directorio o corrige la etiqueta. |
| `COMPONENT_REFERENCE_MANIFEST_INVALID` | `smart.manifest.json` o `component.json` — no es un objeto JSON, supera los 4 MB, es un enlace simbólico, describe un tag (`custom_element`) diferente o los campos `inputs`, `events`, `methods`, `accessibility`, `css-variables` no son objetos. **Cómo resolverlo:** Obtén el manifiesto desde la versión del componente sin modificaciones y verifica que `custom_element` coincida con `component`. |
| `COMPONENT_REFERENCE_DICTIONARY_INVALID` | El diccionario `component-reference.json` del idioma contiene JSON no válido, carece de `"schema": "docara.component_reference.v1"` o de `strings`, incluye claves desconocidas o contiene una traducción vacía. **Cómo resolverlo:** Conserva `schema`, `strings` y, si lo necesitas, `$comment`. Indica una traducción no vacía para cada entrada. |
| `COMPONENT_REFERENCE_TRANSLATION_MISSING` | Falta en el diccionario del idioma la traducción de una cadena del manifiesto que muestra el bloque. Suele ocurrir después de actualizar el manifiesto. El mensaje indica el diccionario y las primeras cadenas afectadas. **Cómo resolverlo:** Añádelas con su traducción a `strings`, respetando el original. Para las variables CSS, la clave tiene el formato `css:<nombre>`. |
| `COMPONENT_REFERENCE_TRANSLATION_STALE` | El diccionario contiene una cadena que no muestra ningún bloque `:::component_reference` del sitio. Puede haber cambiado el manifiesto o se ha retirado el componente de las páginas. Solo se comprueba en una compilación completa. **Cómo resolverlo:** Retira la cadena o sustituye la clave por el nuevo texto del manifiesto. |

## Inserción y previo de visualización

| Código | Causa y solución |
| --- | --- |
| `MARKDOWN_EMBED_LINK_REQUIRED` | El bloque [Embed](/es/components/images-and-files/embed/) requiere exactamente un enlace. **Cómo resolverlo:** Deja un solo enlace al contenido que quieres incrustar. |
| `MARKDOWN_EMBED_LABEL_REQUIRED` | En el enlace de embed no hay texto. **Cómo resolverlo:** Escribe el texto del enlace: lo verán antes de la carga. |
| `MARKDOWN_EMBED_URL_UNSAFE` | El enlace en embed utiliza un esquema peligroso. **Cómo resolverlo:** Utiliza la dirección `https://`. |
| `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` | La dirección no coincide con el proveedor o modo de consentimiento seleccionado. **Cómo resolverlo:** Utiliza la dirección del servicio especificado en `provider`. La lista de direcciones se encuentra en la página [embed](/es/components/images-and-files/embed/). |
| `MARKDOWN_EMBED_ID_INVALID` | El `id` del embed contiene símbolos no permitidos. **Cómo resolverlo:** Utiliza solo letras latinas minúsculas, dígitos y guiones. |
| `MARKDOWN_INTERNAL_PREVIEW_LINK_REQUIRED` | La vista previa de una página del sitio requiere exactamente un enlace. **Cómo resolverlo:** Deja un solo enlace. |
| `MARKDOWN_INTERNAL_PREVIEW_TITLE_REQUIRED` | En la vista preliminar no hay encabezado de marco. **Cómo resolverlo:** Añade un encabezado: el programa de acceso a pantallas lo leerá. |
| `MARKDOWN_INTERNAL_PREVIEW_URL_UNSAFE` | El enlace apunta a otro sitio o está registrado sin comenzar desde la raíz. **Cómo resolverlo:** Indica la ruta de este mismo sitio, comenzando con `/`. |

## Ejemplos de código

| Código | Causa y solución |
| --- | --- |
| `MARKDOWN_EXAMPLE_FENCED_SOURCE_REQUIRED` | En [ejemplo](/es/components/blocks/example/) no hay un bloque de código. **Cómo resolverlo:** Añade un bloque de código en formato Markdown o HTML, CSS y JavaScript. |
| `MARKDOWN_EXAMPLE_SOURCE_ONLY` | En el ejemplo hay texto fuera de los bloques de código. **Cómo resolverlo:** Mueve la explicación fuera del bloque de código. |
| `MARKDOWN_EXAMPLE_HTML_REQUIRED` | Hay CSS o JavaScript, pero no hay HTML. **Cómo resolverlo:** Añade un bloque de código `html`. |
| `MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID` | Ejemplo en Markdown mezclado con HTML, CSS o JavaScript. **Cómo resolverlo:** Crea dos ejemplos separados. |
| `MARKDOWN_EXAMPLE_SOURCE_DUPLICATE` | Dos bloques de código de un mismo idioma. **Cómo resolverlo:** Combina ambos en uno. |
| `MARKDOWN_EXAMPLE_LABEL_INVALID` | La firma del ejemplo está vacía. **Cómo resolverlo:** Escribe una firma o elimina el atributo. |
| `MARKDOWN_EXAMPLE_PREVIEW_INVALID` | `preview` no es igual a `auto`, `inline` ni `sandbox`. **Cómo resolverlo:** Indica uno de los tres valores. |
| `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` | Se especificó `preview=inline`, pero el ejemplo ejecuta un script o estilos o cambia su tema (`theme_switch=true`) o está diseñado para la pantalla de escritorio (`viewport=desktop`), lo cual requiere un marco aislado. **Cómo resolverlo:** Elimina `preview=inline` o indica `preview=sandbox`. |
| `MARKDOWN_EXAMPLE_ID_INVALID` | `id` del ejemplo del catálogo `examples/` está mal especificado. **Cómo resolverlo:** Indica la ruta en letras minúsculas mediante `/` dentro de `examples/`. |
| `MARKDOWN_EXAMPLE_ID_BODY_CONFLICT` | En el ejemplo hay `id` y código dentro del bloque. **Cómo resolverlo:** Deja solo uno. |
| `MARKDOWN_EXAMPLE_SRC_UNSAFE` | La dirección de la página en `src` apunta a otro sitio web o está mal escrita. **Cómo resolverlo:** Indica la ruta desde la raíz de este sitio, por ejemplo `/ru/demo/`. |
| `MARKDOWN_EXAMPLE_SRC_CONFLICT` | Un ejemplo de página completa combina `src` con alguna de las opciones `id`, `preview`, `log`, `log_console`, `log_open`, `theme_switch` o `viewport`. **Cómo resolverlo:** Deja únicamente `src`. |
| `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` | El ejemplo tiene `scroll=true` pero no `height`: el marco no tiene una altura en la que desplazar la página del ejemplo. **Cómo resolverlo:** Indique `height` en píxeles, por ejemplo `height=480`, o quite `scroll=true`. |
| `MARKDOWN_EXAMPLE_LOG_REQUIRED` | El ejemplo utiliza `log_open` o `log_console=false` sin haber activado el registro. **Cómo resolverlo:** Indica los eventos en `log`, activa `log_console=true` o elimina el parámetro. |
| `MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID` | En el ejemplo de una página completa no hay pestañas, la pestaña está vacía o se repite, o hay texto antes del primer `###`. **Cómo resolverlo:** Empieza el bloque con `### Nombre de archivo` y coloca un bloque `:::code` bajo cada encabezado. |
| `MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED` | El ejemplo por `id` se utiliza fuera de la compilación del proyecto. **Cómo resolverlo:** Compila la página mediante el comando `docara build` en el directorio del sitio. |
| `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` | Dos ejemplos en la página recibieron el mismo identificador. **Cómo resolverlo:** Asigna a los ejemplos `id` o firmas diferentes. |
| `MARKDOWN_EXAMPLE_INLINE_ID_CHECK_FAILED` | No se pudo analizar la página para verificar los ejemplos. **Cómo resolverlo:** Corrige el error de marcado junto al ejemplo, que indica la compilación. |

## Bloques de páginas de presentación

### Hero

| Código | Causa y solución |
| --- | --- |
| `MARKDOWN_HERO_H1_REQUIRED` | [Hero](/es/components/layout/hero/) no comienza con un encabezado de primer nivel. **Cómo resolverlo:** Coloca `# Título` como primera línea. |
| `MARKDOWN_HERO_DESCRIPTION_REQUIRED` | Faltan los párrafos de descripción o hay más de dos. **Cómo resolverlo:** Escribe uno o dos párrafos después del encabezado. |
| `MARKDOWN_HERO_STRUCTURE_INVALID` | En hero hay algo además del título, párrafos, enlaces o botones y imágenes. **Cómo resolverlo:** Elimina listas, tablas y otros bloques. |
| `MARKDOWN_HERO_LINK_REQUIRED` | La botón no tiene texto. **Cómo resolverlo:** Escribe el texto del enlace. |
| `MARKDOWN_HERO_LINK_UNSAFE`, `MARKDOWN_HERO_IMAGE_UNSAFE` | La referencia o la imagen utiliza un esquema peligroso. **Cómo resolverlo:** Usa `https://` o la ruta del sitio web. |
| `MARKDOWN_HERO_MEDIA_IMAGE_COUNT_INVALID` | Más de una imagen. **Cómo resolverlo:** Deja solo una. |
| `MARKDOWN_HERO_MEDIA_IMAGE_REQUIRED` | `media=side` o `media=background` sin imagen. **Cómo resolverlo:** Añade una imagen. |
| `MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN` | `media=none`, pero hay una imagen en el hero. **Cómo resolverlo:** Elimina la imagen o indica `media=side`. |
| `MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE` | `media=side` sin `layout=split`. **Cómo resolverlo:** Añade `layout=split`. |
| `MARKDOWN_HERO_SIDE_ALT_REQUIRED` | Falta el texto alternativo de la imagen lateral. **Cómo resolverlo:** Describe la imagen en `![descripción](...)`. |
| `MARKDOWN_HERO_BACKGROUND_ALT_FORBIDDEN` | La imagen de fondo tiene texto alternativo. Es decorativa y los lectores de pantalla deben omitirla. **Cómo resolverlo:** Deja vacío el texto alternativo, así: `![](...)`. |
| `MARKDOWN_HERO_BACKGROUND_MODE_REQUIRED` | Los ajustes de fondo no incluyen `media=background`. **Cómo resolverlo:** Añade `media=background` o elimina los ajustes de fondo. |
| `MARKDOWN_HERO_SIDE_IMAGE_UNSAFE`, `MARKDOWN_HERO_BACKGROUND_UNSAFE` | La imagen no se encontró en `assets/` del sitio o tiene un formato no compatible. **Cómo resolverlo:** Coloca el archivo en `assets/` y indica la ruta `/assets/...`. |
| `MARKDOWN_HERO_SIDE_IMAGE_CASE_MISMATCH`, `MARKDOWN_HERO_BACKGROUND_CASE_MISMATCH` | Las mayúsculas y minúsculas de la ruta no coinciden con las del archivo. **Cómo resolverlo:** Corrige la ruta. |
| `MARKDOWN_HERO_SIDE_IMAGE_CONTEXT_INVALID`, `MARKDOWN_HERO_BACKGROUND_CONTEXT_INVALID` | La imagen desde `/assets/` se está usando en un archivo fuera de `content/<idioma>/`. **Cómo resolverlo:** Utiliza hero en las páginas del catálogo del idioma. |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` — no es el nombre de un efecto en el catálogo ni una dirección `https://.../effect.json`. **Cómo resolverlo:** Indica el nombre del efecto, por ejemplo `aurora-curtain`. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect_theme`, `effect_settings` o `effect_data` especificados sin `effect`. **Cómo resolverlo:** Añade `effect` o elimina estos atributos. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` no es un objeto JSON. **Cómo resolverlo:** Escribe las configuraciones como `{"speed": 0.5}`. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | El archivo de `effect_data` no se encuentra en el directorio del sitio. **Cómo resolverlo:** Revisa la ruta: se cuenta desde el directorio con `docara.json`. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | El archivo desde `effect_data` no se puede leer como JSON o supera 1 MiB. **Cómo resolverlo:** Corrige el formato JSON o reduce el tamaño del archivo. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` — ruta absoluta, ruta con `..`, enlace, archivo que no sea `.json`, o nombre del efecto desde la URL no coincide con `id`. **Cómo resolverlo:** Coloca el archivo `.json` en el directorio del sitio y indica la ruta desde allí. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | Efecto y imagen de fondo al mismo tiempo. **Cómo resolverlo:** Deja solo uno. |

Los códigos de efectos de fondo que dependen de `docara.json` se describen en la sección [Efectos de fondo](/es/reference/errors/site/#efectos-de-fondo).

### Features, logos, CTA, showcase, promo, columns, surface

| Código | Causa y solución |
| --- | --- |
| `MARKDOWN_FEATURES_UNORDERED_LIST_REQUIRED` | El bloque features requiere una única lista de viñetas sin anidamiento. **Cómo resolverlo:** Deja una sola lista con `-`, sin subelementos. |
| `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` | Menos de dos o más de seis puntos. **Cómo resolverlo:** Deja entre dos y seis. |
| `MARKDOWN_FEATURES_ITEM_CONTENT_INVALID` | Un elemento contiene más de un párrafo o un elemento no admitido. **Cómo resolverlo:** Deja un solo párrafo de texto en cada elemento. |
| `MARKDOWN_FEATURES_ITEM_TEXT_REQUIRED` | Punto sin texto visible. **Cómo resolverlo:** Añade texto. |
| `MARKDOWN_FEATURES_IMAGE_UNSAFE` | La imagen en el punto utiliza un esquema peligroso. **Cómo resolverlo:** Usa `https://` o la ruta del sitio. |
| `MARKDOWN_LOGOS_UNORDERED_LIST_REQUIRED` | En [logos](/es/components/images-and-files/logos/) no hay una lista plana. **Cómo resolverlo:** Deja una sola lista `-`. |
| `MARKDOWN_LOGOS_ITEM_COUNT_INVALID` | Hay menos de dos logotipos o más de doce. **Cómo resolverlo:** Deja entre dos y doce. |
| `MARKDOWN_LOGOS_ITEM_CONTENT_INVALID` | Un elemento no consta de un único párrafo. **Cómo resolverlo:** Deja en él una sola imagen o un enlace que contenga la imagen. |
| `MARKDOWN_CTA_LINK_REQUIRED` | El bloque cta requiere exactamente un enlace con texto. **Cómo resolverlo:** Deja un único enlace que sirva de botón. |
| `MARKDOWN_CTA_LINK_UNSAFE` | La referencia utiliza un esquema peligroso. **Cómo resolverlo:** Utiliza `https://` o la ruta del sitio. |
| `MARKDOWN_SHOWCASE_HEADING_REQUIRED`, `MARKDOWN_PROMO_HEADING_REQUIRED` | El bloque no comienza con el encabezado del nivel adecuado. **Cómo resolverlo:** Coloca el encabezado como primera línea. |
| `MARKDOWN_SHOWCASE_STRUCTURE_INVALID`, `MARKDOWN_PROMO_STRUCTURE_INVALID` | En el bloque hay algo además de párrafos, enlaces y una imagen al final. **Cómo resolverlo:** Elimina lo innecesario; coloque la imagen al final. |
| `MARKDOWN_SHOWCASE_DESCRIPTION_REQUIRED`, `MARKDOWN_PROMO_DESCRIPTION_REQUIRED` | No hay un párrafo de descripción. **Cómo resolverlo:** Añade un párrafo después del encabezado. |
| `MARKDOWN_SHOWCASE_IMAGE_REQUIRED`, `MARKDOWN_PROMO_IMAGE_REQUIRED` | No hay imagen. **Cómo resolverlo:** Añade la imagen al final del bloque. |
| `MARKDOWN_SHOWCASE_IMAGE_ALT_REQUIRED` | La imagen no tiene un texto alternativo. **Cómo resolverlo:** Describe la imagen. |
| `MARKDOWN_SHOWCASE_IMAGE_UNSAFE`, `MARKDOWN_PROMO_IMAGE_UNSAFE`, `MARKDOWN_SHOWCASE_LINK_UNSAFE`, `MARKDOWN_PROMO_LINK_UNSAFE` | Imagen o enlace utiliza un esquema peligroso. **Cómo resolverlo:** Usa `https://` o la ruta del sitio. |
| `MARKDOWN_SHOWCASE_LINK_REQUIRED`, `MARKDOWN_PROMO_LINK_REQUIRED` | La referencia no tiene texto. **Cómo resolverlo:** Escribe el texto de la referencia. |
| `MARKDOWN_COLUMNS_REGION_COUNT_INVALID` | El bloque columns contiene menos de dos o más de cuatro columnas. **Cómo resolverlo:** Utiliza entre dos y cuatro columnas. |
| `MARKDOWN_COLUMNS_SEPARATOR_INVALID` | Las columnas no están separadas por una línea `---` con espacios en blanco antes y después. **Cómo resolverlo:** Coloca una línea `---` entre las columnas, rodeada por espacios en blanco vacíos antes y después. |
| `MARKDOWN_COLUMNS_REGION_EMPTY` | Una de las columnas está vacía. **Cómo resolverlo:** Añade texto a ella o reduce el número de columnas. |
| `MARKDOWN_COLUMNS_RATIO_MISMATCH` | En `ratio`, el número de proporciones no coincide con el de columnas. Por ejemplo, se ha usado `ratio=2/1/1` para dos columnas. **Cómo resolverlo:** Escribe una proporción por columna, como `ratio=2/1`, o quita el parámetro. |
| `MARKDOWN_CONTAINER_WIDTH_REQUIRED` | El bloque [container](/es/components/layout/columns/#ancho-del-bloque) no tiene `width`. **Cómo resolverlo:** Indica una fracción de la columna, por ejemplo `width=1/2`, o `width=full`. |
| `MARKDOWN_CONTAINER_ALIGN_INVALID` | El bloque `container` con ancho `1/4` o `3/4` no puede colocarse al centro: no divide las doce columnas en partes iguales. **Cómo resolverlo:** Usa `1/3`, `1/2` o `2/3`, o coloca el bloque al principio o al final de la línea (`align=start`, `align=end`). |
| `MARKDOWN_CONTAINER_CONTENT_REQUIRED` | En el bloque `container` no hay contenido visible. **Cómo resolverlo:** Escribe texto o un bloque dentro, o elimina el bloque vacío. |
| `MARKDOWN_SURFACE_CONTENT_REQUIRED` | [Superficie](/es/components/layout/surface/) vacía. **Cómo resolverlo:** Añade contenido. |
| `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` | Se ha definido la posición del fondo sin `background_image`. **Cómo resolverlo:** Añade `background_image` o elimina los ajustes de posición. |
| `MARKDOWN_SURFACE_OVERLAY_REQUIRED` | `overlay_strength` especificado cuando `overlay=none`. **Cómo resolverlo:** Indica `overlay=light` o `overlay=dark`. |
| `MARKDOWN_SURFACE_BACKGROUND_UNSAFE`, `MARKDOWN_SURFACE_BACKGROUND_CASE_MISMATCH`, `MARKDOWN_SURFACE_BACKGROUND_CONTEXT_INVALID` | La imagen de fondo no se encontró en `assets/`, el camino difiere en mayúsculas y minúsculas o la página se encuentra fuera de `content/<idioma>/`. **Cómo resolverlo:** Coloca el archivo en `assets/` y indica la ruta exacta `/assets/...`. |

## Componentes en línea: icono, insignia, botón y tecla

Los componentes en línea se escriben dentro de un párrafo: `:icon[nombre]{...}`, `:badge[texto]{...}`, `:button[texto]{...}` o `:kbd[tecla]`. Consulta sus parámetros en [Icono](/es/components/inline/icon/), [Insignia](/es/components/inline/badge/), [Botón de enlace](/es/components/inline/button/) y [Tecla](/es/components/inline/kbd/).

| Código | Causa y solución |
| --- | --- |
| `CONTENT_COMPONENT_ICON_UNKNOWN` | El símbolo con este nombre no está en el conjunto Material Symbols que viene con Docara. En general, se trata de un error de ortografía: `:icon[setings]` en lugar de `:icon[settings]`. **Cómo resolverlo:** Busca el nombre en [la lista de todos los símbolos](/es/components/inline/icon/#todos-los-nombres-de-iconos) y corrigalo. |
| `CONTENT_COMPONENT_SLOT_INVALID` | El nombre del icono contiene letras mayúsculas, espacios u otros símbolos, por ejemplo `:icon[Search]`. **Cómo resolverlo:** Escribe el nombre usando letras latinas minúsculas, dígitos y `_`, por ejemplo `check_circle`. |
| `CONTENT_COMPONENT_PROP_UNKNOWN` | El componente no tiene ese parámetro, por ejemplo `:kbd[Esc]{size=1}`. **Cómo resolverlo:** Elimina el parámetro o corrige su nombre según la página del componente. |
| `CONTENT_COMPONENT_PROP_INVALID` | El valor del parámetro no está en la lista permitida, por ejemplo `:icon[search]{weight=bold}`, o el enlace de la botón no tiene un `href` seguro. **Cómo resolverlo:** Usa el valor de la página del componente. |
| `CONTENT_COMPONENT_PROP_COMBINATION_INVALID` | Los parámetros individuales son correctos, pero no funcionan juntos, por ejemplo `:icon[search]{variant=main}` sin contenedor. **Cómo resolverlo:** Añade `container=square` o `container=circle` o elimina `variant`. |
| `CONTENT_COMPONENT_ICON_CATALOG_INVALID` | Los archivos de iconos del instalado Docara están dañados o no coinciden entre sí. **Cómo resolverlo:** Reinstala Docara a través de Composer. Si el error vuelve a ocurrir, comuníquelo en el repositorio de Docara. |

## Componentes y sus parámetros

Los componentes del SIMAI Framework se invocan mediante un bloque con parámetros en formato JSON. La lista de parámetros de cada componente se encuentra en su página dentro del [catálogo de componentes](/es/components/).

| Código | Causa y solución |
| --- | --- |
| `FRAMEWORK_COMPONENT_UNSUPPORTED` | El componente no está en el catálogo de esta versión de Docara. **Cómo resolverlo:** Obtén el componente del catálogo. No reemplácelo por un elemento HTML similar. |
| `FRAMEWORK_COMPONENT_ID_INVALID` | El nombre del componente está escrito incorrectamente. **Cómo resolverlo:** Copia el nombre desde la página del componente. |
| `FRAMEWORK_DIRECTIVE_UNCLOSED` | El bloque del componente no está cerrado. **Cómo resolverlo:** Añade una línea de cierre. |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | Los parámetros del componente no son JSON válido. **Cómo resolverlo:** Revisa las comillas y las comas. |
| `FRAMEWORK_DIRECTIVE_PROPS_INVALID` | Los parámetros no están definidos como un objeto `{...}`. **Cómo resolverlo:** Encierra los parámetros entre llaves `{}`. |
| `FRAMEWORK_DIRECTIVE_NESTING_UNSUPPORTED` | El componente está anidado en otro componente o bloque. **Cómo resolverlo:** Mueve el componente al nivel superior de la página. |
| `FRAMEWORK_DIRECTIVE_INDENTATION_UNSUPPORTED` | El bloque del componente comienza con sangría. **Cómo resolverlo:** Elimina la sangría. |
| `FRAMEWORK_DIRECTIVE_MARKDOWN_INVALID` | La página no está en codificación UTF-8. **Cómo resolverlo:** Guarda el archivo en UTF-8. |
| `FRAMEWORK_PROP_UNKNOWN` | El componente no tiene este parámetro. En el mensaje se indica `componente:parametro`. **Cómo resolverlo:** Elimina el parámetro o corrige su nombre. |
| `FRAMEWORK_PROP_REQUIRED` | El parámetro obligatorio no ha sido especificado. **Cómo resolverlo:** Añade el parámetro. |
| `FRAMEWORK_PROP_MANAGED` | Docara establece este parámetro, por ejemplo, un identificador. **Cómo resolverlo:** Retíralo de la invocación. |
| `FRAMEWORK_PROP_TYPE_INVALID` | Valor de tipo incorrecto, por ejemplo, una cadena en lugar de un número. **Cómo resolverlo:** Corrige el tipo. En el mensaje se indica el tipo esperado. |
| `FRAMEWORK_PROP_ENUM_INVALID` | El valor no está en la lista permitida. **Cómo resolverlo:** Obtén el valor desde la página del componente. |
| `FRAMEWORK_PROP_MINIMUM_INVALID`, `FRAMEWORK_PROP_MAXIMUM_INVALID` | El número es menor que el mínimo o mayor que el máximo. **Cómo resolverlo:** Indica un número dentro del rango permitido. |
| `FRAMEWORK_PROP_MIN_LENGTH_INVALID`, `FRAMEWORK_PROP_MAX_LENGTH_INVALID` | La cadena es más corta o más larga de lo permitido. **Cómo resolverlo:** Reduce o extienda el texto. |
| `FRAMEWORK_PROP_PATTERN_INVALID` | La cadena no coincide con el formato del parámetro. **Cómo resolverlo:** Revisa el formato en la página del componente. |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | El valor del parámetro está prohibido en `simai-framework.lock.json` del sitio: el sitio estático no lo soporta, por ejemplo `"closable": true` o `"type": "success"` en `ui.alert`. En el mensaje se indica `componente:parametro`. **Cómo resolverlo:** Elige otro valor; la lista de valores prohibidos se encuentra en la página [Componentes Smart ui.*](/es/components/simai-framework/smart-ui/). |
| `SMART_PROPS_INVALID` | Los parámetros del componente Smart no pasaron la verificación. El mensaje incluye la ruta al campo. **Cómo resolverlo:** Revisa los parámetros con la descripción del componente Smart. |
| `TYPED_COMPONENT_UNSUPPORTED` | Este tipo de bloque no existe en Docara. **Cómo resolverlo:** Revisa el nombre del bloque en [categoría de componentes](/es/components/). |

## Estructura de la página

Antes de generar la salida, Docara divide la página en bloques y comprueba que cada bloque esté cerrado y se encuentre en un lugar permitido.

| Código | Causa y solución |
| --- | --- |
| `DOCUMENT_TYPED_DIRECTIVE_UNCLOSED`, `DOCUMENT_COMPONENT_BLOCK_UNCLOSED`, `DOCUMENT_SMART_UNCLOSED` | El bloque no tiene una línea de cierre. **Cómo resolverlo:** Añade una línea con `:::` — tantos dos puntos como en la línea de apertura. |
| `DOCUMENT_TYPED_DIRECTIVE_NESTED_FORBIDDEN`, `DOCUMENT_COMPONENT_BLOCK_NESTED_FORBIDDEN`, `DOCUMENT_SMART_NESTED_FORBIDDEN` | Dentro de un bloque que no admite bloques anidados se encuentra otro bloque. **Cómo resolverlo:** Mueve el bloque interno al exterior. Otros bloques solo aceptan [superficie](/es/components/layout/surface/), [red](/es/components/layout/grid/) y [tarjeta](/es/components/layout/card/); el detalle específico se indica en la página del bloque. |
| `DOCUMENT_COMPONENT_ALIAS_UNKNOWN` | Después de `:::` aparece un nombre que no corresponde a ningún bloque de Docara ni componente del proyecto. **Cómo resolverlo:** Comprueba el nombre en el [catálogo de componentes](/es/components/). |
| `DOCUMENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `DOCUMENT_COMPONENT_SLOT_REQUIRED` | Bloque vacío, aunque debe tener contenido visible. **Cómo resolverlo:** Añade texto dentro del bloque o elimina el bloque. |
| `DOCUMENT_COMPONENT_BLOCK_CHILD_INVALID`, `DOCUMENT_IR_EXAMPLE_COMPONENT_BOUNDARY_INVALID` | El bloque de código comienza dentro de un bloque y termina fuera, o al revés. **Cómo resolverlo:** Cierra el bloque de código antes de la línea `:::`. Si el bloque de código contiene `:::`, envuélvalo con una delimitación más larga: cuatro comillas invertidas o `~~~`. |
| `DOCUMENT_IR_CODE_BLOCK_UNCLOSED` | El bloque de código no tiene cierre. **Cómo resolverlo:** Añade una línea con las mismas comillas que al principio. |
| `DOCUMENT_IR_CODE_BLOCK_OPENING_INVALID` | La apertura del bloque de código tiene menos de tres caracteres o mezcla `` ` `` con `~`. **Cómo resolverlo:** Empieza con tres acentos graves o tres virgulillas y, a continuación, el identificador del lenguaje. |
| `DOCUMENT_IR_EXAMPLE_UNCLOSED` | En el [ejemplo](/es/components/blocks/example/) no hay una línea de cierre `:::`. **Cómo resolverlo:** Añade esa línea después del último bloque de código de ejemplo. |
| `DOCUMENT_HTML_COMMENT_UNCLOSED` | Comentario `<!--` no cerrado. **Cómo resolverlo:** Añade `-->`. |
| `DOCUMENT_DIRECTIVE_LIMIT_EXCEEDED` | En la página hay más de 128 bloques. **Cómo resolverlo:** Divide la página en varias secciones. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MIN` | Fila o cuadrícula vacía. **Cómo resolverlo:** Añade contenido o elimina el bloque. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MAX` | En el bloque hay más elementos anidados de los que puede aceptar, por ejemplo, más de 64 tarjetas en una fila. **Cómo resolverlo:** Divide el contenido en varios bloques. |
| `DOCUMENT_CONTAINER_CHILD_FORBIDDEN`, `DOCUMENT_CONTAINER_SMART_CHILD_FORBIDDEN` | El bloque contiene un elemento que no admite, por ejemplo, una franja dentro de otra o un componente del proyecto que no permite su inserción. **Cómo resolverlo:** Mueve el elemento fuera del bloque. Consulta en la página del bloque qué contenido admite. |
| `DOCUMENT_CONTAINER_DEPTH_EXCEEDED` | Los bloques están anidados demasiado profundamente. **Cómo resolverlo:** Reduce la profundidad: «banda → red → tarjeta» es la cadena más profunda permitida. |
| `DOCUMENT_SMART_PROPS_JSON_INVALID` | Los parámetros del componente del proyecto — no es JSON válido. **Cómo resolverlo:** Revisa las comillas y las comas. |
| `DOCUMENT_SMART_PROPS_INVALID` | Los parámetros del componente no están definidos como un objeto `{…}`. **Cómo resolverlo:** Encierra los parámetros entre llaves `{}`. |
| `DOCUMENT_IR_INPUT_INVALID` | No se pudo leer la página como texto UTF-8. **Cómo resolverlo:** Guarda el archivo en UTF-8. |

## Componentes del proyecto

Los componentes del proyecto se encuentran en el directorio `smart/` y se invocan mediante el bloque `:::project.nombre` con parámetros en formato JSON. Para crearlos, consulta el apartado [«Componentes Smart»](/es/development/smart-components/).

| Código | Causa y solución |
| --- | --- |
| `PROJECT_SMART_ROOT_UNSAFE` | En `docara.json` se ha declarado el espacio de nombres `smart`, pero no existe la carpeta `smart/` o es un enlace. **Cómo resolverlo:** Crea una carpeta normal `smart/` en la raíz del proyecto. |
| `PROJECT_SMART_TREE_UNSAFE` | El directorio `smart/` contiene un enlace simbólico o una entrada que no es un archivo. **Cómo resolverlo:** Usa archivos reales en lugar de enlaces. |
| `PROJECT_SMART_CONFIGURATION_INVALID` | La sección `smart` en `docara.json` está mal escrita. **Cómo resolverlo:** Escribe `{"smart": {"namespace": "project"}}`. |
| `PORTABLE_SMART_PROPS_INVALID`, `PORTABLE_SMART_PROP_POLICY_FORBIDDEN` | El parámetro del componente no pasó la validación o no se puede especificar desde Markdown. En el mensaje se indica el nombre del componente y del parámetro. **Cómo resolverlo:** Revisa los parámetros con `docara inspect smart <nombre> --json`. |
| `PORTABLE_SMART_VIEW_UNKNOWN`, `PORTABLE_SMART_PRESET_UNKNOWN` | El componente no tiene la vista (`view`) o el ajuste predefinido (`preset`) indicado. **Cómo resolverlo:** Consulta los nombres en `docara inspect smart <nombre> --json` o elimina el parámetro. |
| `PORTABLE_SMART_REQUIRED_SLOT_MISSING` | El slot obligatorio no está rellenado, por ejemplo, las opciones del menú desplegable. **Cómo resolverlo:** Añade elementos secundarios a este slot. |
| `PORTABLE_SMART_CHILD_SLOT_FORBIDDEN`, `PORTABLE_SMART_CHILD_COUNT_INVALID`, `PORTABLE_SMART_CHILD_INVALID`, `PORTABLE_SMART_CHILDREN_INVALID`, `PORTABLE_SMART_CHILDREN_COLLISION`, `PORTABLE_SMART_SLOTS_INVALID` | Los elementos secundarios del componente están definidos incorrectamente: en un slot erróneo, más allá del límite permitido, de tipo inadecuado o duplicados — en la llamada y en la representación. **Cómo resolverlo:** Revisa los slots y elementos secundarios con `docara inspect smart <nombre> --json`. |
| `PORTABLE_SMART_PARENT_FORBIDDEN` | El componente está dentro de otro componente que no lo acepta. **Cómo resolverlo:** Mueve el componente al exterior o elige un padre permitido. |
| `PORTABLE_SMART_COMPOSITION_DEPTH_EXCEEDED` | Los componentes están anidados demasiado profundamente. **Cómo resolverlo:** Reduce la profundidad de anidación. |
| `PORTABLE_SMART_ARTIFACT_INVALID`, `PORTABLE_SMART_ARTIFACT_UNSAFE`, `PORTABLE_SMART_CONTRACT_INVALID`, `PORTABLE_SMART_PROVIDER_MISMATCH`, `PORTABLE_SMART_LEGACY_ADAPTER_INVALID` | Los archivos de `smart/<nombre>/` están dañados, no coinciden con `manifest.json` o están fuera de su ubicación. **Cómo resolverlo:** Ejecuta `docara validate smart <nombre>` y corrige el archivo que indique. Para un componente nuevo, empieza por `docara scaffold smart <nombre> --dry-run`. |

## Ejemplos generales de la carpeta examples

Un ejemplo compartido se guarda en `examples/<ruta>/` y se incluye con `:::example {id="<ruta>"}`. Consulta [Ejemplo interactivo](/es/components/blocks/example/#ejemplo-compartido-del-proyecto).

| Código | Causa y solución |
| --- | --- |
| `PROJECT_EXAMPLES_ROOT_MISSING` | En la raíz del proyecto no hay una carpeta `examples/`. **Cómo resolverlo:** Crea esa carpeta junto a `docara.json`. |
| `PROJECT_EXAMPLE_NOT_FOUND` | No existe el directorio de ejemplo con este `id`. **Cómo resolverlo:** Revisa la ruta: `id="utilities/animation-duration"` busca `examples/utilities/animation-duration/`. |
| `PROJECT_EXAMPLE_CASE_COLLISION` | Las mayúsculas y minúsculas de `id` no coinciden con el nombre del directorio o hay dos archivos que solo se distinguen por su capitalización. **Cómo resolverlo:** Utiliza minúsculas en la ruta y cambia el nombre de los duplicados. |
| `PROJECT_EXAMPLE_PATH_ESCAPE`, `PROJECT_EXAMPLE_PATH_INVALID` | La ruta del ejemplo sale del `examples/` o no se puede leer el directorio. **Cómo resolverlo:** Coloca el ejemplo dentro de `examples/` como carpeta común, sin enlaces. |
| `PROJECT_EXAMPLE_FILE_FORBIDDEN` | Además de los archivos base, solo se permiten la carpeta `assets/` y las variantes de idioma de los archivos HTML, CSS y JS. Usa en el nombre un código declarado en `locales` de `docara.json` y mueve los demás archivos a `assets/`. |
| `PROJECT_EXAMPLE_BASE_SOURCE_MISSING` | Hay una variante como `index.es.html`, pero falta el archivo base. Añade `index.html` para los idiomas sin variante HTML. |
| `PROJECT_EXAMPLE_SOURCE_INVALID` | El archivo `index.html`, `index.css` o `index.js` supera 1 MiB, no está en UTF-8 o es un enlace simbólico o físico. **Cómo resolverlo:** Guárdalo en UTF-8 y reduce su tamaño. |
| `PROJECT_EXAMPLE_ASSET_ROOT_INVALID` | La entrada `assets` del directorio de ejemplo no es un directorio normal. **Cómo resolverlo:** Sustitúyela por un directorio normal. |
| `PROJECT_EXAMPLE_ASSET_INVALID` | Un archivo de `assets/` es un enlace, supera los 10 MiB o contiene texto en una codificación distinta de UTF-8. **Cómo resolverlo:** Utiliza un archivo normal y reduce su tamaño. |
| `PROJECT_EXAMPLE_ASSET_TYPE_FORBIDDEN` | El tipo de archivo en `assets/` no es compatible. **Cómo resolverlo:** Utiliza AVIF, CSS, GIF, ICO, JPEG, JS, JSON, MP3, MP4, OTF, PDF, PNG, SVG, TTF, TXT, WAV, WebM, webmanifest, WebP, WOFF o WOFF2. |
| `PROJECT_EXAMPLE_ASSET_TOTAL_LIMIT` | Los archivos `assets/` de un ejemplo juntos superan los 50 MiB. **Cómo resolverlo:** Reduce o elimina los archivos grandes. |

## Verificación de la página

Los comandos `docara validate page <ruta>` y `docara inspect page` muestran estos diagnósticos antes de la compilación.

| Código | Causa y solución |
| --- | --- |
| `PAGE_LINK_TARGET_MISSING` | El enlace dirige a una página de este sitio que no existe. **Cómo resolverlo:** Corrige la dirección del enlace. |
| `PAGE_ASSET_MISSING` | La imagen apunta a un archivo que no existe. **Cómo resolverlo:** Coloca el archivo en `assets/` o corrige la ruta. |

## Índice y búsqueda en la página

| Código | Causa y solución |
| --- | --- |
| `DOCUMENT_OUTLINE_DEPTH_INVALID` | `reading.toc_depth` fuera del rango 2–6. **Cómo resolverlo:** Indica un número entre 2 y 6. |
| `DOCUMENT_OUTLINE_HEADING_TEXT_REQUIRED` | Encabezado sin texto, por ejemplo, una imagen sin alt. **Cómo resolverlo:** Añade texto o el atributo alt a la imagen. |
| `DOCUMENT_OUTLINE_INVALID_UTF8`, `SEARCH_TEXT_INVALID_UTF8` | La página contiene bytes no en UTF-8. **Cómo resolverlo:** Guarda el archivo en UTF-8. |
