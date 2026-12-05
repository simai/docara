---
description: "Textos de interfaz en content/<locale>/lang.json para la búsqueda, el índice, la copia de código, la navegación y la accesibilidad. Claves y valores de referencia."
tags: [lang-json, textos, traducción, interfaz, i18n]
---

# Textos de interfaz en lang.json

Cada idioma tiene un archivo `content/<locale>/lang.json` para los textos que se repiten en la interfaz. Incluye las etiquetas de búsqueda, el índice, el botón de copia, la navegación y los textos para lectores de pantalla. El contenido de las páginas y las descripciones de componentes se escriben en Markdown.

## Crea el archivo `lang.json`

Por ejemplo, en `content/es/lang.json`:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "search": {
    "placeholder": "Buscar en la documentación"
  },
  "code": {
    "copy": "Copiar",
    "copied": "Copiado"
  }
}
```

El esquema `resources/schemas/lang.schema.json` admite los siguientes grupos de textos compartidos en la raíz: `accessibility`, `atlas`, `blocks`, `code`, `common`, `copy`, `effects`, `error`, `examples`, `language`, `navigation`, `reader`, `redirect`, `reference`, `search`, `shell`, `toc` y `transitions`. El grupo `examples` solo contiene etiquetas de la interfaz de ejemplos, como el botón de vista adaptable. Los grupos `blocks` y `atlas` contienen etiquetas de los bloques y de la lista de Design Atlas que Docara genera al compilar. El grupo `reference` contiene textos de la [referencia del componente](/es/components/code-and-data/component-reference/). Los grupos `pages`, `components` y `catalog` están prohibidos. El contenido de las páginas y las descripciones de componentes pertenecen a Markdown.

## Declara el idioma

Indica el directorio de contenido, el prefijo de la URL, el sentido de escritura y los idiomas de respaldo explícitos (`fallbacks`) en `docara.json`:

```json
{
  "label": "Español",
  "direction": "ltr",
  "content_root": "content/es",
  "public_prefix": "es",
  "fallbacks": ["en"]
}
```

Este objeto corresponde a la entrada `locales.es` dentro de `docara.json`. Si falta una etiqueta compartida en el `lang.json` español, Docara puede tomarla de `content/en/lang.json` porque se ha declarado ese idioma como respaldo. Este mecanismo nunca sustituye una página Markdown por otra.

## Comprueba el sitio

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Al compilar, Docara valida el esquema de `lang.json`, las etiquetas BCP 47, las cadenas de idiomas de respaldo y la presencia de los textos que la interfaz utiliza. Estos son algunos errores frecuentes:

- `LOCALE_FALLBACK_NOT_CONFIGURED`: el idioma de respaldo no figura en `locales`.
- `LOCALE_FALLBACK_CYCLE`: la cadena de idiomas de respaldo contiene un ciclo.
- `MESSAGE_NOT_FOUND`: falta una etiqueta compartida tanto en el idioma de la página como en sus idiomas de respaldo.

Docara no utiliza un paquete de idioma aparte, un campo `language_pack` ni un directorio `languages/`.

## Todos los textos de interfaz

Estas tablas reúnen los textos de interfaz que reconoce Docara. En `lang.json`, las claves se escriben como objetos anidados: `search.placeholder` corresponde a `{"search": {"placeholder": "..."}}`. Docara sustituye los marcadores entre llaves, como `{count}`, por sus valores. Consérvalos al traducir.

El comando `php scripts/capture-lang-reference.php` extrae del código de Docara las claves y los valores de referencia. La columna en español muestra ejemplos de traducción; en el grupo de textos fijos solo sirve para explicar su significado.

<!-- docara:lang-reference:start -->

### Textos obligatorios

Define estos textos en el `lang.json` de cada idioma o en uno de sus idiomas de respaldo declarados en `fallbacks`. Si falta un texto, la compilación se detiene con `MESSAGE_NOT_FOUND`. Estos textos carecen de valor integrado. Al crear un proyecto, `docara init` escribe los textos iniciales en inglés o en ruso.

| Clave y uso | Inglés | Ejemplo en español |
| --- | --- | --- |
| `shell.skip_to_content` — Enlace al inicio de la página para saltar al contenido con el teclado | Skip to content | Saltar al contenido |
| `navigation.open` — Botón que abre el menú en el móvil | Open navigation | Abrir la navegación |
| `navigation.mobile_title` — Título del menú móvil | Navigation | Navegación |
| `navigation.primary` — Nombre del menú superior para los lectores de pantalla | Primary | Principal |
| `navigation.sections` — Etiqueta del menú de secciones de la izquierda | Documentation | Documentación |
| `navigation.title` — Título de la lista de secciones | Sections | Secciones |
| `navigation.close` — Botón que cierra el menú móvil | Close navigation | Cerrar la navegación |
| `navigation.breadcrumbs` — Nombre de la ruta de navegación para los lectores de pantalla | Breadcrumbs | Ruta de navegación |
| `navigation.breadcrumbs_expand` — Botón que muestra los niveles ocultos de la ruta de navegación | Show hidden breadcrumb levels | Mostrar los niveles ocultos de la ruta de navegación |
| `navigation.outline` — Título del índice de la página | Contents | Índice |
| `navigation.outline_close` — Botón que cierra el índice en el móvil | Close page outline | Cerrar el índice de la página |
| `navigation.previous_next` — Etiqueta del grupo de enlaces a la página anterior y siguiente | Page navigation | Navegación entre páginas |
| `navigation.previous` — Enlace a la página anterior | Previous | Anterior |
| `navigation.next` — Enlace a la página siguiente | Next | Siguiente |
| `navigation.expand` — Inicio de la etiqueta del botón que despliega una sección del menú | «Expand: » | «Expandir: » |
| `navigation.collapse` — Inicio de la etiqueta del botón que contrae una sección del menú | «Collapse: » | «Contraer: » |
| `navigation.contains_current` — Texto que se añade al nombre de la sección que contiene la página actual | , contains the current page | , contiene la página actual |
| `language.label` — Etiqueta del selector de idioma | Language | Idioma |
| `search.open` — Botón que abre el buscador | Open documentation search | Abrir la búsqueda en la documentación |
| `search.label` — Etiqueta del botón de búsqueda | Search | Buscar |
| `search.title` — Título de la ventana de búsqueda | Search documentation | Buscar en la documentación |
| `search.close` — Botón que cierra la ventana de búsqueda | Close search | Cerrar la búsqueda |
| `search.query` — Etiqueta del campo de consulta | Query | Consulta |
| `search.placeholder` — Sugerencia que aparece cuando el campo de búsqueda está vacío | For example, inheritance | Por ejemplo, herencia |
| `search.idle` — Mensaje que se muestra antes de introducir una consulta | Enter at least 2 characters | Introduce al menos 2 caracteres |
| `search.loading` — Mensaje que se muestra mientras se carga el índice | Loading search… | Cargando la búsqueda… |
| `search.found` — Número de resultados. `{count}` indica la cantidad | Found: {count} | Resultados: {count} |
| `search.empty` — Mensaje cuando la búsqueda no devuelve resultados | No results found | No se encontraron resultados |
| `search.error` — Mensaje cuando el buscador no se ha podido cargar | Search is temporarily unavailable. Reload the page and try again. | La búsqueda no está disponible temporalmente. Recarga la página e inténtalo de nuevo. |
| `search.navigate` — Atajo de teclado para recorrer los resultados | navigate | navegar |
| `search.open_result` — Atajo de teclado para abrir el resultado seleccionado | open | abrir |
| `search.dismiss` — Atajo de teclado para cerrar el buscador | close | cerrar |
| `reader.open` — Botón que abre el panel de ajustes de lectura | Open reading settings | Abrir las preferencias de lectura |
| `reader.close` — Botón que cierra el panel de ajustes | Close reading settings | Cerrar las preferencias de lectura |
| `reader.theme_title` — Nombre del ajuste de tema | Theme | Tema |
| `reader.theme_description` — Descripción del ajuste de tema | Choose a light or dark appearance. | Elige un tema claro u oscuro. |
| `reader.theme_system` — Opción que sigue el tema del sistema | Use system setting | Usar el del sistema |
| `reader.theme_light` — Opción de tema claro | Light | Claro |
| `reader.theme_dark` — Opción de tema oscuro | Dark | Oscuro |
| `reader.saved` — Confirmación de guardado. `{setting}` identifica el ajuste y `{value}` su valor | Saved: {setting} — {value}. | Preferencia guardada: {setting} — {value}. |
| `reader.applied_not_saved` — Mensaje cuando el navegador impide guardar un ajuste | The setting was applied. The browser did not allow the choice to be saved. | Se ha aplicado la preferencia, pero el navegador no ha permitido guardarla. |
| `reader.restored` — Confirmación de que se han restablecido los ajustes | The site settings have been restored. | Se han restablecido las preferencias del sitio. |
| `redirect.title` — Título de la página de redirección | Page moved | Página trasladada |
| `redirect.message` — Mensaje en la página de redirección | The page address has changed. | La dirección de esta página ha cambiado. |
| `redirect.link` — Enlace a la dirección nueva en la página de redirección | Open the current page | Ir a la página actual |

### Textos opcionales

Si falta un texto en `lang.json`, Docara emplea el valor integrado en ruso para el idioma ruso y en inglés para los demás idiomas.

| Clave y uso | Inglés | Ejemplo en español |
| --- | --- | --- |
| `code.copy` — Botón para copiar el código | Copy | Copiar |
| `code.copied` — Confirmación de que se ha copiado el código | Copied | Copiado |
| `code.plain` — Etiqueta de un bloque de código sin lenguaje especificado | Code | Código |
| `code.wrap` — Botón que ajusta las líneas largas de código al ancho disponible | Wrap source lines | Ajustar líneas largas |
| `code.unwrap` — Botón que restaura las líneas de código originales | Keep original source lines | Desactivar el ajuste de líneas |
| `code.added` — Palabra que el lector de pantalla anuncia antes de una línea añadida | added | Añadido |
| `code.removed` — Palabra que el lector de pantalla anuncia antes de una línea eliminada | removed | Eliminado |
| `navigation.repository` — Etiqueta del icono del repositorio en la cabecera | Source repository | Repositorio de código fuente |
| `effects.pause` — Botón que pausa la animación de fondo de la cabecera hero | Pause background animation | Pausar la animación de fondo |
| `effects.play` — Botón que reanuda la animación de fondo de la cabecera hero | Play background animation | Reproducir la animación de fondo |
| `effects.skip` — Enlace de teclado para saltar la escena hero con `layout=stage` | Skip the scene | Saltar la escena |
| `examples.example` — Etiqueta del ejemplo interactivo | Example | Ejemplo |
| `examples.viewer` — Botón para probar el ejemplo con distintos anchos | Check responsive preview | Probar el diseño adaptable |
| `examples.viewer_exit` — Botón para salir de la vista de prueba | Exit responsive preview | Salir de la vista previa |
| `examples.viewer_dialog` — Nombre de la ventana de prueba del ancho | Responsive example preview | Vista adaptable del ejemplo |
| `examples.desktop_scroll` — Etiqueta sobre el ejemplo de escritorio con desplazamiento horizontal | 1280 · 100 % · scroll | 1280 · 100 % · desplazamiento |
| `examples.desktop_scroll_label` — Nombre del área de desplazamiento del ejemplo de escritorio | Example 1280 px wide, scrolls sideways | Ejemplo de 1280 píxeles de ancho con desplazamiento horizontal |
| `examples.tablet_scroll` — Etiqueta sobre el ejemplo de tableta con desplazamiento horizontal | 768 · 100 % · scroll | 768 · 100 % · desplazamiento |
| `examples.tablet_scroll_label` — Nombre del área de desplazamiento del ejemplo de tableta | Example 768 px wide, scrolls sideways | Ejemplo de 768 píxeles de ancho con desplazamiento horizontal |
| `examples.viewport_group` — Etiqueta del selector de ancho | Preview width | Anchura del ejemplo |
| `examples.viewport_desktop` — Opción de ancho de escritorio | Desktop | Escritorio |
| `examples.viewport_tablet` — Opción de ancho de tableta | Tablet | Tableta |
| `examples.viewport_mobile` — Opción de ancho de móvil | Mobile | Teléfono |
| `examples.log_title` — Etiqueta del registro situado bajo el ejemplo | Example log | Registro del ejemplo |
| `examples.log_events` — Pestaña de eventos del registro | Events | Eventos |
| `examples.log_console` — Pestaña de consola del registro | Console | Consola |
| `examples.log_clear` — Botón para vaciar el registro | Clear the log | Vaciar el registro |
| `examples.log_collapse` — Botón para contraer el registro | Collapse the log | Contraer el registro |
| `examples.log_expand` — Botón para desplegar el registro | Expand the log | Expandir el registro |
| `examples.log_events_empty` — Mensaje de la pestaña de eventos vacía | The example's events appear here | Aquí aparecerán los eventos del ejemplo |
| `examples.log_console_empty` — Mensaje de la pestaña de consola vacía | The console is empty | La consola está vacía |
| `reader.font_size_title` — Nombre del ajuste de tamaño de letra | Font size | Tamaño de letra |
| `reader.font_size_description` — Descripción del ajuste de tamaño de letra | Changes the size of the whole documentation interface. | Cambia el tamaño de toda la interfaz de documentación. |
| `reader.font_size_small` — Opción de letra pequeña | Small | Pequeño |
| `reader.font_size_normal` — Opción de tamaño normal | Normal | Normal |
| `reader.font_size_large` — Opción de letra grande | Large | Grande |
| `reader.content_width_title` — Nombre del ajuste de ancho de página | Page width | Anchura de página |
| `reader.content_width_description` — Descripción del ajuste de ancho | Wide uses the full window and does not limit line length. | El formato ancho ocupa toda la ventana sin limitar la longitud de las líneas. |
| `reader.content_width_normal` — Opción de ancho normal | Normal | Normal |
| `reader.content_width_wide` — Opción de página ancha | Wide | Ancha |
| `reader.density_title` — Nombre del ajuste de densidad de la interfaz | Density | Densidad |
| `reader.density_description` — Descripción del ajuste de densidad | Compact makes every element one size smaller, so more fits on the screen. | En el modo compacto, los elementos se reducen un nivel para que quepa más contenido en pantalla. |
| `reader.density_normal` — Opción de densidad normal | Normal | Normal |
| `reader.density_compact` — Opción de interfaz compacta | Compact | Compacta |
| `reader.color_title` — Nombre del ajuste de color del sitio | Colour | Color |
| `reader.color_description` — Descripción del ajuste de color | The main colour of the site design. | Color principal del sitio. |
| `reader.color_site` — Opción que aplica el color propio del sitio | Site colour | Color del sitio |
| `reader.outline_hide` — Botón para ocultar el índice de la página | Hide page contents | Ocultar el índice de la página |
| `reader.outline_show` — Botón para volver a mostrar el índice | Show page contents | Mostrar el índice de la página |
| `reader.focus_mode` — Botón para activar el modo de lectura | Reading mode | Modo de lectura |
| `reader.focus_mode_exit` — Botón para salir del modo de lectura | Exit reading mode (Esc) | Salir del modo de lectura (Esc) |
| `reader.reset_all` — Botón para restablecer todos los ajustes de lectura | Reset settings | Restablecer las preferencias |
| `reader.panel_title` — Título del panel de ajustes | Settings | Preferencias |
| `navigation.backlinks_heading` — Título del bloque de enlaces entrantes `:::backlinks` | Referenced by | Páginas que enlazan aquí |
| `navigation.backlinks_empty` — Mensaje del bloque de enlaces entrantes cuando está vacío | No backlinks yet. | Todavía no hay enlaces entrantes. |

### Textos que Docara genera al compilar

También puedes definir estos textos en `lang.json`, en grupos como `error`, `language`, `blocks`, `atlas` y `examples`. Si se omiten, Docara usa los textos integrados en ruso para el idioma ruso y en inglés para los demás idiomas.

| Clave y uso | Inglés | Ejemplo en español |
| --- | --- | --- |
| `error.not_found.title` — Título de la página 404 | Page not found | Página no encontrada |
| `error.not_found.message` — Mensaje de la página 404 | There is no page at this address. It may have moved, or the address has a typo. | No hay ninguna página en esta dirección. Es posible que se haya trasladado o que la dirección tenga un error. |
| `error.not_found.home` — Enlace a la página de inicio desde la página 404 | Go to the home page | Ir al inicio |
| `error.not_found.search` — Botón de búsqueda de la página 404 | Search the documentation | Buscar en la documentación |
| `language.fallback_notice` — Aviso de traducción pendiente. `{source}` enlaza con el original | This page is being translated; the original is shown ({source}). | Esta página se está traduciendo. Se muestra el original ({source}). |
| `examples.preview_title` — Etiqueta del marco que muestra el resultado del ejemplo | Example result | Resultado del ejemplo |
| `blocks.diagram` — Etiqueta del diagrama sin `title` propio | Diagram | Diagrama |
| `blocks.math` — Nombre accesible de la fórmula cuando no tiene `label` propio | Mathematical formula | Fórmula matemática |
| `blocks.html` — Nombre del marco de un ejemplo HTML | HTML example | Ejemplo de HTML |
| `atlas.empty` — Mensaje de la lista vacía de Design Atlas | The accepted Atlas has no entries for this filter. | El Atlas aceptado no contiene entradas que coincidan con este filtro. |
| `atlas.owner` — Etiqueta del propietario en Design Atlas | Owner | Responsable |
| `atlas.namespace` — Etiqueta del espacio de nombres en Design Atlas | namespace | Espacio de nombres |
| `atlas.origin` — Etiqueta del origen en Design Atlas | origin | Origen |
| `atlas.provider` — Etiqueta del proveedor en Design Atlas | provider | Proveedor |
| `atlas.authoring` — Etiqueta del método de incorporación en Design Atlas | authoring | Modo de autoría |
| `atlas.capabilities` — Etiqueta de las capacidades en Design Atlas | Capabilities | Funciones |
| `atlas.container` — Etiqueta de las reglas de anidamiento del contenedor en Design Atlas | Container | Contenedor |
| `set.version` — Nombre y versión del conjunto de componentes en el pie de página (`shell.set-passport`) | {title} {version} | {title} {version} |
| `set.build` — Nombre del conjunto e identificador corto de compilación mientras el conjunto carezca de versión | {title}, build {revision} | {title}, compilación {revision} |
| `set.framework_from` — Versión de SIMAI Framework requerida cuando se especifica un límite inferior | For SIMAI Framework {version} and later | Para SIMAI Framework {version} y versiones posteriores |
| `set.framework` — Versiones de SIMAI Framework requeridas para cualquier otro intervalo | For SIMAI Framework {range} | Para SIMAI Framework {range} |
| `set.licence` — Licencia del conjunto en el pie de página | Licence: {licence} | Licencia: {licence} |
| `set.source` — Enlace al código fuente del conjunto en el pie de página | Source code | Código fuente |
| `set.history` — Enlace al historial de versiones en el pie de página | Version history | Historial de versiones |
| `reference.tag` — Nombre de la columna del tag del componente en `:::component_reference` | Tag | Etiqueta |
| `reference.summary` — Etiqueta de la finalidad del componente en `:::component_reference` | Purpose | Finalidad |
| `reference.contract` — Etiqueta del contrato, con el identificador y la versión del manifiesto en `:::component_reference` | Contract | Contrato |
| `reference.contract_version` — Identificador del contrato y versión del manifiesto en `:::component_reference` | {id}, version {version} | {id}, versión {version} |
| `reference.lifecycle` — Etiqueta del ciclo de vida del componente en `:::component_reference` | Lifecycle | Ciclo de vida |
| `reference.lifecycle_experimental` — Descripción del estado `experimental` en `:::component_reference` | experimental: the API may change between releases | Experimental: la API puede cambiar entre versiones |
| `reference.lifecycle_stable` — Descripción del estado `stable` en `:::component_reference` | stable | Estable |
| `reference.section_attributes` — Título de la sección de atributos en `:::component_reference` | Attributes | Atributos |
| `reference.section_events` — Título de la sección de eventos en `:::component_reference` | Events | Eventos |
| `reference.section_methods` — Título de la sección de métodos en `:::component_reference` | Methods | Métodos |
| `reference.section_css` — Título de la sección de variables CSS en `:::component_reference` | CSS variables | Variables CSS |
| `reference.section_accessibility` — Título de la sección de accesibilidad en `:::component_reference` | Accessibility | Accesibilidad |
| `reference.attribute` — Columna de atributos en `:::component_reference` | Attribute | Atributo |
| `reference.values` — Columna de valores del atributo en `:::component_reference` | Values | Valores |
| `reference.default` — Columna del valor predeterminado en `:::component_reference` | Default | Valor predeterminado |
| `reference.description` — Columna de descripción en `:::component_reference` | Description | Descripción |
| `reference.required` — Indicación de atributo obligatorio en `:::component_reference` | required | Obligatorio |
| `reference.empty` — Cadena vacía como valor en `:::component_reference` | empty | Vacío |
| `reference.event` — Columna del evento en `:::component_reference` | Event | Evento |
| `reference.detail` — Columna de datos del evento en `:::component_reference` | Data in detail | Datos en detail |
| `reference.former_events` — Texto que introduce los nombres anteriores de los eventos en `:::component_reference` | Former names, still sent after the current event with the same detail: | Nombres anteriores que aún se emiten después del evento actual con el mismo valor de detail: |
| `reference.method` — Columna del método en `:::component_reference` | Method | Método |
| `reference.returns` — Columna del valor devuelto por el método en `:::component_reference` | Returns | Valor de retorno |
| `reference.variable` — Columna de la variable CSS en `:::component_reference` | Variable | Variable |
| `reference.type` — Columna del tipo de variable CSS en `:::component_reference` | Type | Tipo |
| `reference.role` — Etiqueta del rol en `:::component_reference` | Role | Rol |
| `reference.accessible_name` — Etiqueta del nombre accesible en `:::component_reference` | Accessible name | Nombre accesible |
| `reference.name_required` — Nombre accesible obligatorio (`required`) en `:::component_reference` | required | Obligatorio |
| `reference.name_optional` — Nombre accesible opcional (`optional`) en `:::component_reference` | optional | Opcional |
| `reference.keyboard` — Etiqueta de las teclas en `:::component_reference` | Keyboard | Teclado |
| `reference.focus` — Etiqueta del comportamiento del foco en `:::component_reference` | Focus | Foco |
| `reference.none` — Mensaje cuando el manifiesto omite un apartado de la referencia en `:::component_reference` | Not declared in the manifest. | No se declara en el manifiesto. |

### Textos integrados que no se pueden modificar

Docara escribe estos textos en inglés o ruso durante la compilación. Las traducciones que aparecen en la última columna explican lo que significan. No se pueden configurar mediante `lang.json`: la clave `schema` identifica el esquema del propio archivo, y el crédito de Docara está sujeto a la validación de marca.

| Clave y uso | Inglés | Ejemplo en español |
| --- | --- | --- |
| `examples.result_label` — Etiqueta del resultado en un ejemplo generado por `docara scaffold` | Result | Resultado |
| `schema.field` — Encabezado de la columna de campos en la referencia de configuración | Field | Campo |
| `schema.description` — Encabezado de la columna de descripción | What it does | Función |
| `schema.default` — Etiqueta del valor predeterminado bajo la descripción del campo | Default | Valor predeterminado |
| `schema.required` — Indicación de campo obligatorio | required | obligatorio |
| `schema.details` — Etiqueta de los datos técnicos desplegables del campo | Technical details | Datos técnicos |
| `schema.type` — Etiqueta del tipo de campo | Type | Tipo |
| `schema.scope` — Etiqueta del nivel de configuración | Level | Nivel |
| `schema.validation` — Etiqueta de la regla de validación | Validation | Validación |
| `schema.provenance` — Etiqueta de la ubicación en el esquema | Schema | Esquema |
| `schema.description_missing` — Mensaje cuando falta la descripción de un campo | No description yet. | Todavía no hay descripción. |
| `schema.inherited` — Valor heredado | inherited | heredado |
| `schema.default_inherited` — Valor heredado o, en su defecto, valor integrado (`{value}`) | inherited; otherwise {value} | heredado; en su defecto, {value} |
| `schema.path` — Etiqueta de la ruta exacta del campo | Path | Ruta |
| `schema.key_region` — Nombre de la región dentro de la ruta del campo | region | región |
| `schema.key_locale` — Código de idioma en la ruta del campo | locale | idioma |
| `schema.key_any` — Clave arbitraria en la ruta del campo | key | clave |
| `branding.credit` — Crédito de Docara. `{docara}` representa el enlace | Made with {docara} | Creado con {docara} |

### Claves sin uso

Las plantillas de `docara init` escriben `reader.appearance`, `reader.appearance_description` y `reader.help`, pero la interfaz de Docara 3.x no muestra estos textos.

<!-- docara:lang-reference:end -->

## Véase también

- [Sitios multilingües](/es/authoring/multilingual-site/): idiomas e idiomas de respaldo.
- [Códigos de error de lang.json](/es/reference/errors/site/#textos-de-interfaz-lang-json).
- [Efectos de fondo](/es/components/layout/effects/): etiquetas del botón de pausa.
