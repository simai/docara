---
description: "Glosario de Docara. Consulta el significado de lock, manifest, preset, componente Smart, registro de compilación y otros términos de la documentación y los mensajes de error."
tags: [vocabulario, términos, glosario, lock, manifest, preset]
---

# Glosario

Algunos términos de Docara se conservan en inglés para que puedas reconocerlos en los archivos, los campos de configuración y los mensajes de error. Aquí encontrarás su significado y enlaces a las páginas que los explican con más detalle. Los demás documentos de consulta están en [Referencia](/es/reference/).

## Proyecto y configuración

- **Plantilla inicial (template).** Conjunto de archivos, `minimal` o `showcase`, a partir del cual `docara init` crea el proyecto. Consulta [Plantillas y entorno](/es/start/templates/).

- **Metadatos de página (front matter).** Bloque entre líneas `---` al inicio de un archivo Markdown. Incluye el título, la descripción, las etiquetas y otros campos. Consulta [Markdown](/es/authoring/markdown/#metadatos-de-la-página).

- **Archivo auxiliar de página (sidecar, `<page>.page.json`).** Archivo JSON opcional situado junto al Markdown. Sus ajustes se aplican solo a esa página. Consulta [Sitio, sección y página](/es/settings/levels-and-inheritance/).

- **Tipo de página (preset).** `docs` crea una página de documentación con menú e índice. `landing` crea una página de presentación sin ellos. Consulta [Regiones del diseño](/es/settings/layout-and-regions/#dos-tipos-de-página).

- **Restablecimiento (`$reset`).** Clave que elimina la configuración heredada en un grupo. Consulta los [ejemplos de herencia y restablecimiento](/es/settings/levels-and-inheritance/#ejemplos-de-herencia-y-restablecimiento).

- **Esquema (schema).** JSON Schema que define la estructura de un archivo de configuración. El campo `schema` identifica el esquema del archivo. Consulta [Esquemas JSON](/es/reference/schemas/).

- **Ruta (route) y slug.** La ruta es la dirección de la página en el sitio. Por defecto, se deduce de la ruta del archivo Markdown. El campo `slug` del archivo auxiliar permite cambiarla. Consulta [Menú y secciones](/es/authoring/navigation/).

- **base_url y site_url.** Respectivamente, la ruta de publicación en el servidor y la dirección pública completa del sitio. Consulta [Dirección del sitio y motores de búsqueda](/es/settings/site-address/).

- **Idioma o configuración regional (locale).** Se identifica mediante una etiqueta BCP 47, como `ru`, `en` o `fr-CA`. El **idioma de respaldo (fallback)** proporciona los textos de interfaz que falten. Consulta [Sitios multilingües](/es/authoring/multilingual-site/).

- **Propiedad de los archivos (ownership).** El inventario `.docara/engine/ownership.json` indica qué archivos pertenecen al paquete de Docara (**package-owned**) y cuáles al proyecto (**project-owned**). Las actualizaciones de Docara solo modifican los del paquete. Consulta [Actualizar Docara](/es/build/update/).

- **Redirección (redirect).** Página en la dirección anterior que conduce al lector a la nueva. Consulta [Redirecciones](/es/authoring/redirects/).

## Componentes e interfaz

- **SIMAI Framework.** Biblioteca de interfaz cuyos componentes utiliza Docara para construir el sitio. El paquete de Docara incluye una versión exacta.

- **Archivo de bloqueo de SIMAI Framework (`simai-framework.lock.json`).** Fija la versión exacta de SIMAI Framework, las descripciones de los componentes y los hashes de los archivos que utiliza el sitio. Consulta [Archivo de bloqueo de SIMAI Framework](/es/reference/framework-lock/).

- **Manifiesto (manifest).** Descripción legible por máquinas de un componente Smart: parámetros, estados, plantillas, recursos y versión. La compilación la utiliza para validar las invocaciones del componente. Consulta [Componentes Smart](/es/development/smart-components/).

- **Componente Smart.** Elemento de interfaz independiente con un manifiesto, como `ui.button` o `docara.navigation`. Consulta [Componentes Smart ui.*](/es/components/simai-framework/smart-ui/).

- **Componente tipado de Docara (typed).** Bloque con sintaxis fija y validación de parámetros, como `:::card` o `:::steps`. Un **componente en línea (inline)** se utiliza dentro de una línea de texto, como `:badge[...]`. Consulta [Modelo de componentes](/es/start/component-model/).

- **Propiedades y espacios (props, slots).** Las propiedades son valores con nombre que se pasan al invocar el componente, como `type=info`. Los espacios alojan contenido anidado, como el texto de un botón. Ambos se validan contra la descripción del componente.

- **Espacio de nombres y proveedor (namespace, provider).** El primero es el prefijo del nombre del componente, como `ui.`, `docara.` o el nombre del proyecto. El segundo es el responsable de todos los componentes que comparten ese prefijo. Consulta [Componentes Smart](/es/development/smart-components/).

- **Renderizador (renderer).** Parte de la compilación que convierte Markdown o una invocación de componente en HTML.

- **Markdown nativo (native Markdown).** Sintaxis habitual de Markdown sin componentes: encabezados, listas, enlaces, tablas, código y notas al pie.

- **Estado del componente (lifecycle).** Los componentes disponibles tienen el estado `supported`. Los que aún no se han admitido pueden figurar como `admission_pending`, `framework_gap` o `deferred`. Consulta el [catálogo de componentes](/es/components/).

- **Admisión de un componente (admission).** Verificación de la descripción, los parámetros, las plantillas y los ejemplos del componente respecto de la versión fijada de SIMAI Framework. Si la supera, se puede usar en Docara. Mientras sigue pendiente tiene el estado `admission_pending`.

- **Diseño (layout).** Especifica las regiones de la página y su contenido. Las cinco **regiones** son `header`, `sidebar`, `main`, `outline` y `footer`. Una **sección** ocupa una región y un **bloque** ocupa una sección. Consulta [Regiones del diseño](/es/settings/layout-and-regions/).

- **View Tree.** Árbol verificable de un diseño o una sección. Emplea etiquetas y atributos permitidos y utilidades de SIMAI Framework en lugar de HTML arbitrario. Consulta [Composición de la interfaz](/es/development/composition/).

- **Vista (view).** Variante registrada de presentación de un componente o sección mediante una plantilla o un árbol de marcado. Por ejemplo, `docara.navigation` ofrece las vistas `header`, `tree` y `compact`. Consulta [Composición de la interfaz](/es/development/composition/).

- **Estructura compartida del sitio (shell).** Elementos que rodean el contenido de la página: cabecera, menú, índice, buscador y pie. El proyecto puede sustituirlos mediante vinculaciones. Consulta [Composición de la interfaz](/es/development/composition/#partes-de-la-interfaz-común).

- **Vinculación de datos (binding).** Fuente de datos para un componente Smart de la estructura del sitio, como el árbol del menú que recibe `docara.navigation`.

- **Atlas.** Inventario de los diseños, secciones, bloques, vistas y vinculaciones disponibles en el proyecto. Puedes consultarlo con `docara atlas`. Véase [Composición de la interfaz](/es/development/composition/).

- **Hero y Surface.** Hero es la zona de apertura de una página de presentación. Surface es una franja con estilo propio que envuelve parte de la página. Una **capa superpuesta (overlay)** oscurece la imagen de fondo para facilitar la lectura. Consulta [Hero](/es/components/layout/hero/) y [Surface](/es/components/layout/surface/).

## Compilación y verificación

- **Entorno de compilación (environment).** Nombre que se indica después de `build`, por ejemplo, `local` o `production`. La salida se guarda en `build_<entorno>`. Producción es el sitio público en servicio. El entorno de preproducción o staging es la copia en la que se verifica antes del despliegue. Consulta [Compilar el sitio](/es/build/php-only/).

- **Recurso (asset).** Archivo que la página necesita además del HTML: estilos, scripts, fuentes o imágenes. La compilación copia en la salida los recursos utilizados y registra sus hashes.

- **Entorno de ejecución (runtime).** CSS y JavaScript de SIMAI Framework y de los componentes que se ejecutan en el navegador del lector. El archivo de bloqueo fija su versión exacta.

- **Revisión (revision).** Versión exacta del código fuente, identificada por un hash de commit de Git. El archivo de bloqueo fija las revisiones de SIMAI Framework.

- **Artefacto (artifact).** Resultado de un paso de distribución o compilación, como los archivos de un componente que distribuye SIMAI Framework, un plan o un documento de página.

- **Dirección canónica (canonical).** Dirección principal de la página para los motores de búsqueda. Docara la incluye en cada página. Con `site_url` genera la dirección completa. Consulta [Dirección del sitio y motores de búsqueda](/es/settings/site-address/).

- **Registro de compilación (receipt).** Archivo auxiliar en el directorio `build_<entorno>.docara/`, junto a la salida. Identifica qué se compiló y a partir de qué entradas. Lo consultan `verify-static`, `build --page` e `inspect`.

- **Plan de página resuelto (resolved page plan).** Configuración final de la página después de aplicar la herencia, junto con las fuentes de cada valor. Consulta [Esquemas JSON](/es/reference/schemas/#plan-de-página-resultante).

- **Procedencia del valor (provenance).** Registro del archivo que definió cada valor de configuración. Consulta [De dónde viene cada valor](/es/settings/levels-and-inheritance/#de-dónde-procede-el-valor).

- **Composition Recipe y Composition Document.** La primera es la descripción de la página que Docara entrega al generador de SIMAI Framework. El segundo es el árbol de la página que el generador devuelve. Consulta [Arquitectura](/es/development/architecture/).

- **verify-static.** Comando que comprueba el directorio generado: páginas, enlaces y fragmentos, recursos, búsqueda y registros de compilación. Consulta [Verificar la compilación](/es/build/verify/).

- **Fail closed.** Si las entradas no son válidas, la compilación se detiene sin intentar adivinar la intención del autor. Consulta [Seguridad](/es/reference/security-and-errors/).

- **Hash (SHA-256).** Huella del contenido de un archivo. Permite detectar si se ha modificado.

## Desarrollo

- **Simulación y aplicación por hash (dry-run, hash-bound apply).** Primero se muestra el plan de cambios con su identificador. Solo se aplica ese plan concreto. Si han cambiado las entradas, se rechaza la aplicación. Consulta [SDK para desarrolladores y agentes de IA](/es/development/developer-sdk/).

- **Vista previa (preview).** Compilación de una página, región o componente en `.docara-preview/` para revisarlo. `verify-static` rechaza ese resultado para evitar que se publique en el sitio. Consulta [Composición de la interfaz](/es/development/composition/#vista-previa).

- **Ejemplo de referencia (fixture).** Invocación de un componente que las pruebas utilizan para comparar el resultado obtenido con el esperado.

- **SDK y MCP.** Comandos para desarrolladores y agentes de IA (`inspect`, `schema`, `scaffold`, `validate`, `preview`, `test`, `qa`) y adaptador opcional que expone esos mismos comandos mediante el protocolo MCP. Consulta [SDK para desarrolladores y agentes de IA](/es/development/developer-sdk/).
