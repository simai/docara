---
description: "Esquemas JSON de los archivos de configuración y archivos auxiliares de Docara. Consulta qué esquema corresponde a cada archivo y qué comprueba la compilación además del esquema."
---

# Esquemas JSON

Los esquemas JSON describen los archivos de configuración y los archivos auxiliares de Docara. Docara utiliza JSON Schema Draft 2020-12 y rechaza los campos desconocidos, los valores de tipo incorrecto y las rutas inseguras.

| Identificador del esquema | Archivo | Finalidad |
| --- | --- | --- |
| `docara.site.v1` | `docara.json` | Configuración del sitio |
| `docara.section.v1` | `section.json` | Configuración heredable de la sección |
| `docara.page.v1` | `<page>.page.json` | Configuración de una página |
| `docara.redirects.v1` | Archivo indicado en `redirects_file` | Redirecciones internas |
| `docara.redirect_receipt.v2` | `build_<environment>.docara/redirects.json` | Resultado de la publicación de las redirecciones, con el idioma, el sentido de escritura y los textos de cada destino. El verificador también admite los registros v1 de versiones anteriores. |
| `docara.component_call.v1` | Invocación normalizada de un componente | Estructura del identificador y de los parámetros. Las reglas de admisión del componente determinan qué puede invocarse. |
| `docara.framework_lock.v1` | `simai-framework.lock.json` | Versiones fijadas del entorno de ejecución, de las descripciones de componentes y de los recursos |
| `https://schemas.simai.io/docara/component-catalog-entry/v1` | Entrada en los archivos fuente del paquete | Una entrada del catálogo de componentes |
| `https://schemas.simai.io/docara/typed-component-definition/v1` | `resources/component-catalog/typed/*.json` | Descripción de un componente tipado |
| `docara.effective_component_catalog.v1` | `_docara/component-catalog.json` | Catálogo de componentes de una compilación concreta |
| `docara.search_index.v1` | `_docara/search-index.json` | Índice de búsqueda local |
| `docara.lang.v1` | `content/<locale>/lang.json` | Solo los textos compartidos de la interfaz de un idioma |
| `docara.translation_lock.v1` | `translations.lock.json` | Hashes de las traducciones aceptadas, nivel de revisión y excepciones |
| `docara.translation_status.v1` | `build_<environment>.docara/translation-status.json` | Informe determinista de páginas y claves por idioma |
| `docara.documentation_source.v1` | JSON de los archivos fuente del proyecto o proveedor integrado | Contrato público del producto que describe la documentación |
| `docara.documentation_lock.v1` | `documentation.lock.json` | Relaciones aceptadas entre las páginas, los ejemplos y las huellas de la API de origen |
| `docara.documentation_status.v1` | `build_<environment>.docara/documentation-status.json` | Informe generado que indica si la documentación está al día con el código fuente |
| `docara.authoring.v1` | `docara.authoring.json` | [Perfiles de página](/es/authoring/page-profiles/) para `docara validate page` |

Hay otro archivo del proyecto que carece de esquema de Docara. El archivo `page-weight.json` fija los límites de peso de las páginas para el script `verify-page-weight.php`. Consulta [Verifica la compilación](/es/build/verify/). El formato de `redirects.json` se describe en [Redirecciones](/es/authoring/redirects/) y el de `lang.json` en [Textos de interfaz en lang.json](/es/reference/lang-json/).

## Ejemplos de validación

Sitio mínimo válido:

<!-- docara-example valid schema=site.schema.json -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json"
}
```

Sitio no válido con un campo desconocido:

<!-- docara-example invalid schema=site.schema.json error=SCHEMA_VALIDATION_FAILED -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "unknown_setting": true
}
```

El ejemplo no válido ilustra el error esperado. Evita copiarlo en tu proyecto.

## Campos y niveles

En [Sitio, sección y página](/es/settings/levels-and-inheritance/) encontrarás los campos que puedes definir en cada nivel, cómo se heredan y qué valores incluye Docara. Consulta las tablas completas de campos, tipos y reglas de validación en [docara.json](/es/reference/docara-json/) y [section.json y page.json](/es/reference/section-and-page/).

Cada grupo de opciones de presentación debe contener al menos un campo. Tanto `{}` como `[]` se rechazan. Para restablecer un grupo, indica `{"$reset": true}`. Puedes añadir claves nuevas en el mismo grupo. Los valores de la plantilla inicial, como la búsqueda activada, proceden del archivo `docara.json` distribuido con ella.

## Catálogo de componentes de la compilación

El catálogo legible por máquinas reúne Markdown convencional, componentes tipados de Docara y componentes Smart admitidos por la versión fijada de SIMAI Framework. Las entradas de necesidades pendientes identifican funciones que todavía no están disponibles y carecen de sintaxis de invocación.

La raíz del catálogo contiene los datos inmutables de la versión de SIMAI Framework y del proveedor, las entradas ordenadas, `content_sha256` y una lista breve de lo que el catálogo deja fuera de sus garantías. Los parámetros exactos, los estados, los límites y los ejemplos se conservan en las entradas originales y en los ejemplos de referencia. Puedes consultarlos en la [referencia de componentes](/es/components/).

La compilación genera `_docara/component-catalog.json`. El autor no debe editarlo. Ni este catálogo, ni Markdown, ni el JSON de presentación permiten ampliar el conjunto de componentes Smart.

## Plan de página resultante

Antes de escribir el HTML, Docara resuelve el plan de cada página y registra cómo se obtuvo el resultado.

El archivo `build_<environment>.docara/resolved-page-plans.json` pertenece al registro de compilación, que se guarda junto al directorio de salida. Contiene una lista de páginas con los siguientes datos:

| Campo | Significado |
| --- | --- |
| `resolved_page_plan.configuration` | Resultado tras aplicar la herencia |
| `trace` | Archivos de entrada, función, esquema y SHA-256 |
| `provenance` | Archivo que estableció cada valor |
| `canonical_hash` | Hash del plan canónico |
| `component_runtime` | Invocaciones de componentes y plan de recursos |
| `output`, `url` | Rutas físicas y públicas |
| `declarative.plan.schema` | Versión del plan completo `docara.resolved_render_plan.v2` |
| `declarative.plan.layout.view_tree` | Estructura de diseño segura y admitida |
| `declarative.plan.regions.*[].slots` | Espacios con nombre de la sección |
| `declarative.plan.regions.*[].blocks` | Invocaciones de bloques con identificador estable, espacio y componente Smart |
| `declarative.plan.diagnostics` | Resultado de la composición y de la validación del árbol de vistas (View Tree) |

El plan es un archivo generado para diagnóstico e integración. Para hacer cambios, edita el Markdown o el JSON y vuelve a compilar el sitio.

El objeto `configuration` contiene los valores finales de `/reading/breadcrumbs`, `/reading/toc`, `/reading/toc_depth` y `/reading/previous_next`; `provenance` identifica su origen. Las rutas de navegación, el índice y los enlaces a páginas contiguas se calculan de forma determinista a partir del contenido y de la topología canónica durante la compilación. El plan no los guarda como opciones editables.

## Comprobaciones adicionales al esquema

El esquema comprueba la estructura del archivo. La compilación también comprueba:

- que las rutas existan y permanezcan dentro de sus directorios;
- los enlaces simbólicos y los directorios reservados de la salida;
- el tipo, el tamaño y el hash de los archivos de marca;
- el contenido del archivo de bloqueo de SIMAI Framework y la inmutabilidad de las referencias a versiones;
- las descripciones de componentes, los parámetros, las dependencias y la distribución de los recursos;
- que cada página pertenezca a un idioma declarado, que las etiquetas cumplan BCP 47, que los directorios de idiomas no se solapen y que no haya ciclos entre los idiomas de respaldo; comprueba también `locales.missing_page_policy` y el valor independiente de `documentation_version`;
- que existan los destinos de las redirecciones, que no haya colisiones, cadenas ni ciclos y que las direcciones permanezcan dentro de `base_url`;
- que dos páginas no escriban en el mismo archivo.

Incluso si el JSON cumple el esquema, la compilación puede fallar por un archivo externo incorrecto o por el incumplimiento de una regla de compilación.
