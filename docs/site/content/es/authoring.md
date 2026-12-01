# Redacción de páginas

Los archivos del proyecto son la fuente de referencia en Docara. Markdown contiene el texto y la estructura de las páginas. Los archivos JSON guardan la configuración del sitio, de cada sección y de cada página. A partir de ellos, la compilación genera el HTML, el índice de búsqueda y los registros de verificación.

:::card
## Una regla sencilla

Empieza con Markdown estándar. Añade JSON cuando necesites configurar la presentación o la navegación. Si Markdown no basta, elige un componente y copia la invocación exacta que aparece en su página.

:::

## Pasos para escribir documentación

1. [Escribe una página en Markdown](/es/authoring/markdown/): encabezados,
   listas, enlaces, tablas, código y metadatos.
2. [Organiza las páginas en el menú](/es/authoring/navigation/): secciones, orden,
   páginas ocultas y menú superior.
3. Para publicar en varios idiomas, crea
   [un sitio multilingüe](/es/authoring/multilingual-site/).
4. Cuando cambies la dirección de una página,
   [declara una redirección](/es/authoring/redirects/).
5. Si lo deseas, activa la comprobación de los
   [perfiles de página](/es/authoring/page-profiles/) y de la
   [vigencia de la documentación](/es/authoring/documentation-tracking/).
6. Si Markdown no es suficiente, [busca un componente](/es/components/).
7. Comprueba que las páginas sean [accesibles para todos los lectores](/es/authoring/accessibility/).
8. Ajusta la apariencia en [Configuración del sitio](/es/settings/) y
   [compila y verifica el resultado](/es/build/verify/).

## Edita los archivos de origen

El directorio `build_*`, los registros de `build_*.docara/` (`resolved-page-plans.json`,
`redirects.json` y otros) y `_docara/component-catalog.json` se regeneran
en cada compilación. Si el resultado es incorrecto, corrige el Markdown o el JSON de origen y vuelve a compilar.

## Documentación y páginas de presentación

Las páginas de documentación (`docs`) y las de presentación (`landing`) utilizan el mismo formato de contenido, la misma versión de SIMAI Framework y las mismas reglas de seguridad. Cambia la presentación: la documentación incluye menú e índice, mientras que la página de presentación concentra la atención en su contenido. Consulta [Regiones del diseño](/es/settings/layout-and-regions/).
