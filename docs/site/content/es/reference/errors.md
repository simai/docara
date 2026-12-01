---
description: "Códigos de error de Docara, sus causas y soluciones. Aprende a leer los diagnósticos, corregir errores habituales de configuración y encontrar cada código en su sección."
tags: [error, errores, código-de-error, diagnóstico]
---

# Códigos de error

Cuando una compilación o un comando se detiene, Docara muestra un código entre corchetes y una explicación breve en inglés:

```text
[FRONT_MATTER_KEY_UNKNOWN] Supported keys: title, description, ... Source [content/ru/start.md], line [3], column [1].
```

El código se mantiene entre versiones e idiomas, por lo que puedes usarlo para buscar la causa. El texto que sigue al código identifica el archivo, la línea o el campo que debes corregir. Los comandos con `--json` devuelven el mismo identificador en el campo `code` de la lista de diagnósticos.

Corrige los archivos fuente (Markdown, `docara.json`, `section.json`, `<page>.page.json`, `lang.json` o `redirects.json`) y vuelve a compilar. La compilación siguiente sustituirá cualquier modificación manual de `build_local` o `build_production`.

## Cómo se compone un diagnóstico

Cada error tiene un código estable, un nivel, una ruta segura al archivo, un JSON Pointer al campo, la línea y columna de los datos leídos, el propietario, la procedencia del valor y una propuesta de corrección. La salida de texto, `--json` y el adaptador MCP opcional son tres representaciones del mismo `OperationResult`.

```bash
docara doctor --json
docara atlas --json
docara inspect smart ui.dropdown --json
docara inspect page /ru/start/component-model/ --json
docara schema smart --json
```

El registro de compilación relaciona la dirección de la página con sus archivos y configuraciones de origen, las versiones del motor y de SIMAI Framework, los hashes de las descripciones de componentes, plantillas y recursos, el hash del documento analizado y el origen de sus valores. Omite las rutas absolutas privadas. Las tablas de configuración indican la ubicación exacta de cada campo con el formato `resources/schemas/<file>#<pointer>`.

Si el diagnóstico señala un archivo, corrige primero la ruta, el campo o la línea que menciona. Repite `doctor` o `validate` y después la vista previa y la compilación. Cambia la fuente del valor en el archivo original; el registro solo documenta su procedencia.

## Códigos por sección

| Sección | Qué cubre |
| --- | --- |
| [Errores de páginas y Markdown](/es/reference/errors/content/) | Metadatos de página (front matter), bloques Markdown, componentes y sus parámetros e índice de la página. |
| [Errores de configuración del sitio](/es/reference/errors/site/) | Redirecciones, idiomas y traducciones, búsqueda, efectos de fondo, página 404, dirección del sitio, tema, marca y portal. |
| [Errores de compilación](/es/reference/errors/build/) | Raíz del proyecto y rutas, niveles de configuración, recompilación de una página, archivos generados y sustitución del directorio de salida. |
| [Errores de las herramientas de desarrollo](/es/reference/errors/developer/) | Comandos `scaffold`, `preview`, `qa` y `documentation`, y MCP local. |
| [Errores de la distribución de SIMAI Framework](/es/reference/errors/framework/) | Archivo de bloqueo `simai-framework.lock.json`, ajustes predefinidos, advertencias de carga y comprobación de los archivos de SIMAI Framework. |
| [Errores de presentación y extensiones](/es/reference/errors/extend/) | Menú y regiones del diseño, composición de la estructura compartida, vinculaciones de datos, componentes del proyecto, diseños, secciones y recetas de composición. |
| [Errores de actualización](/es/reference/errors/upgrade/) | El comando `upgrade` y la reversión de sus cambios. |
| [Indicadores de verificación de la compilación](/es/reference/errors/verify-static/) | Indicadores de `verify-static` que comienzan por `@`. |
| [Errores de calidad de la documentación](/es/reference/errors/quality/) | Hallazgos de `docara qa report` sobre cobertura, vigencia, facilidad de localización, legibilidad, accesibilidad y enlaces. |
| [Errores internos](/es/reference/errors/internal/) | Comprobaciones de Docara, instrucciones en caso de fallo e indicadores de comprobaciones superadas. |

## Códigos generales

Estos códigos se pueden encontrar en cualquier proyecto. Se refieren a la validación de los archivos de configuración y de la estructura de directorios.

| Código | Causa y cómo resolverlo |
| --- | --- |
| `JSON_INVALID` | El JSON del archivo de configuración contiene un error de sintaxis como una coma de más o de menos, comillas simples o un comentario. **Cómo resolverlo:** Abre el archivo indicado y corrige la sintaxis. Un editor con validación de JSON señalará el lugar exacto. |
| `JSON_OBJECT_REQUIRED` | El archivo contiene una lista, una cadena o un número en lugar de un objeto `{...}`. **Cómo resolverlo:** Encierra la configuración entre llaves. |
| `SCHEMA_VALIDATION_FAILED` | El campo es desconocido, tiene un tipo incorrecto o su valor no está entre los permitidos. El mensaje incluye su JSON Pointer, por ejemplo, `/settings/theme`. **Cómo resolverlo:** Consulta la referencia de [sitio](/es/reference/docara-json/), [sección](/es/reference/section-and-page/) o [página](/es/reference/section-and-page/) y elimina los campos que no figuren en ella. |
| `FILE_NOT_FOUND` | Falta un archivo obligatorio: `docara.json` o uno que este referencia, como `simai-framework.lock.json`. **Cómo resolverlo:** Ejecuta el comando desde el directorio del sitio o restaura el archivo. La ruta de `framework_lock` es relativa al directorio del sitio. |
| `SYMLINK_FORBIDDEN`, `ROOT_SYMLINK_FORBIDDEN` | La ruta al contenido o al directorio del sitio atraviesa un enlace simbólico. **Cómo resolverlo:** Sustituye el enlace por un archivo o directorio real. Docara no sigue estos enlaces para evitar leer archivos externos al proyecto. |
| `PATH_ESCAPE_FORBIDDEN` | Una ruta de la configuración sale del directorio del sitio, por ejemplo, con `../`. **Cómo resolverlo:** Indica una ruta dentro del proyecto. |
| `CONTENT_ROOT_INVALID`, `CONTENT_ROOT_NOT_FOUND` | `content_root` está vacío, es inseguro o apunta a un directorio inexistente. **Cómo resolverlo:** Indica la ruta relativa de un directorio Markdown que exista, por ejemplo, `content`. |
| `PAGE_EXTENSION_INVALID` | La página tiene una extensión distinta de `.md` o `.markdown`. **Cómo resolverlo:** Cambia el nombre del archivo. |
| `PAGE_OUTSIDE_CONTENT_ROOT` | La página está fuera de `content_root`. **Cómo resolverlo:** Muévela al directorio de contenido o corrige `content_root`. |
| `PORTABLE_OUTPUT_COLLISION`, `PAGE_SOURCE_ROUTE_AMBIGUOUS` | Dos páginas generan la misma dirección, por ejemplo, `guide.md` y `guide/index.md`. **Cómo resolverlo:** Conserva una de ellas o cambia el nombre de la otra. |
| `FILE_INVALID` | Una ruta de configuración apunta a un directorio u otro elemento que no es un archivo normal. **Cómo resolverlo:** Indica la ruta del archivo. |
| `PAGE_SOURCE_EXTENSION_INVALID` | El directorio de contenido contiene una página cuya extensión no es `.md`. **Cómo resolverlo:** Cambia la extensión a `.md`. |
| `PAGE_SOURCE_PATH_INVALID`, `PAGE_SOURCE_OUTSIDE_LOCALE_ROOT` | La ruta de página contiene `..` o sale del directorio del idioma. **Cómo resolverlo:** Coloca la página dentro del directorio del idioma. |
| `PAGE_SOURCE_LOCALE_ROOT_MISSING` | No existe el directorio de contenido de un idioma declarado en `locales`. **Cómo resolverlo:** Crea el directorio o corrige el `content_root` del idioma. |
| `PAGE_SOURCE_SYMLINK_FORBIDDEN` | El directorio de contenido contiene un enlace simbólico. **Cómo resolverlo:** Sustitúyelo por un archivo o directorio real. |
| `PAGE_SLUG_INVALID` | El `slug` de la página contiene caracteres no permitidos o `..`. **Cómo resolverlo:** Utiliza letras latinas minúsculas, dígitos, `-` y `/`. |
| `PAGE_SLUG_RESERVED` | El `slug` ocupa una dirección reservada de Docara, por ejemplo, `_docara`. **Cómo resolverlo:** Elige otra dirección. |
| `PAGE_DRAFT_NOT_PUBLISHED` | Se ha solicitado la compilación individual (`--page`) de un borrador con `draft: true`. **Cómo resolverlo:** Quita `draft` o compila otra página. |
| `PAGE_ROUTE_UNKNOWN` | La dirección que recibió el comando no corresponde a ninguna página. **Cómo resolverlo:** Verifica que empiece y termine por `/`, por ejemplo, `/es/start/`. |
| `SECTION_DESCRIPTOR_LEGACY_NAME` | Se ha encontrado el nombre antiguo `_section.json`. **Cómo resolverlo:** Cambia su nombre a `section.json`. El directorio debe contener solo el archivo con el nombre actual. |
| `COMPOSITION_RECIPE_RUNTIME_REQUIRED` | No se encuentra `node` o el código de composición de páginas de SIMAI Framework. La compilación requiere Node.js 20 o posterior; el sitio generado no lo necesita. **Cómo resolverlo:** Instala Node.js 20 o posterior o indica la ruta en `DOCARA_NODE_BINARY`. |
| `PORTABLE_PAGE_TRANSFORM_FAILED` | Un comando de `page_transforms` ha fallado. El mensaje incluye la salida y su código de terminación. **Cómo resolverlo:** Corrige el comando o sus entradas. El directorio del sitio compilado se añade como último argumento. |
| `PORTABLE_INCREMENTAL_BASE_MISSING` | Se ha ejecutado `--page` sin una compilación completa previa. **Cómo resolverlo:** Primero compila todo el sitio sin `--page`. |
| `AUTHORING_JSON_INVALID`, `AUTHORING_SCHEMA_INVALID`, `AUTHORING_FILE_UNSAFE`, `AUTHORING_RULE_CONFLICT`, `AUTHORING_PROFILE_UNKNOWN` | `docara.authoring.json` contiene JSON no válido, es un enlace, asigna dos perfiles distintos a la misma página o menciona un perfil desconocido. **Cómo resolverlo:** Consulta [Perfiles de página](/es/authoring/page-profiles/#errores-del-archivo). |
| `AUTHORING_TEMPLATE_UNKNOWN`, `AUTHORING_TEMPLATE_INVALID`, `AUTHORING_RULE_INVALID`, `AUTHORING_TEMPLATE_OMIT_INVALID`, `PAGE_TEMPLATE_GENERATED_REGION_INVALID` | Error en las plantillas de página: plantilla desconocida, identificador o título de sección duplicado, regla sin perfil ni plantilla, `template_omit` incorrecto o marcadores de contenido generado sin pareja. **Cómo resolverlo:** Consulta [Plantillas de página](/es/authoring/page-templates/#errores-del-archivo). |
| `PAGE_PROFILE_ONE_H1_MISSING`, `PAGE_PROFILE_INTRODUCTION_MISSING`, `PAGE_PROFILE_MULTIPLE_SECTIONS_MISSING`, `PAGE_PROFILE_MAIN_MATERIAL_MISSING`, `PAGE_PROFILE_ORDERED_STEPS_MISSING`, `PAGE_PROFILE_STRUCTURED_REFERENCE_MISSING`, `PAGE_PROFILE_ACTION_MISSING` | Advertencia de `docara validate page`: a la página le falta una parte exigida por su perfil. La compilación continúa. **Cómo resolverlo:** Añade el contenido que falta o cambia de perfil. Consulta [Perfiles de página](/es/authoring/page-profiles/#perfiles-y-comprobaciones). |
| `PAGE_PROFILE_INFERRED` | Sugerencia de `docara validate page`: como la página carece de perfil, Docara ha deducido uno de su ruta y contenido. La compilación continúa. **Cómo resolverlo:** Si es correcto, indica `profile:` en el front matter. Consulta [Perfiles de página](/es/authoring/page-profiles/#si-no-se-especifica-un-perfil). |
| `PAGE_EDITORIAL_REVIEW_REQUIRED` | Recordatorio de `docara validate page`: una persona debe revisar las preguntas sobre el contenido del perfil. **Cómo resolverlo:** Repasa las preguntas del informe. Este aviso no es un error. |
| `PAGE_TEMPLATE_SECTION_MISSING`, `PAGE_TEMPLATE_SECTION_UNKNOWN`, `PAGE_TEMPLATE_SECTION_ORDER` | Observación de `docara validate page`: los encabezados `##` no coinciden con la plantilla porque falta una sección obligatoria, sobra una sección o el orden es incorrecto. La compilación continúa. **Cómo resolverlo:** Ajusta las secciones a la plantilla o incluye la sección omitida intencionadamente en `template_omit`. Consulta [Plantillas de página](/es/authoring/page-templates/#qué-comprueba-docara-validate-page). |
| `PAGE_TEMPLATE_EXAMPLE_MISSING`, `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | Observación de `docara validate page`: falta un ejemplo interactivo exigido por la plantilla en la sección o bajo su encabezado `###`. **Cómo resolverlo:** Añade un bloque `:::example`. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | Observación de `docara validate page`: la sección generada contiene texto fuera de los marcadores `<!-- docara:generated -->`. **Cómo resolverlo:** Traslada el cambio al código fuente o al programa que genera la sección y vuelve a ejecutarlo. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | Sugerencia de `docara validate page`: la plantilla no incluye encabezados en el idioma de la página y se ha omitido su validación. **Cómo resolverlo:** Añade los encabezados de ese idioma al campo `heading` de las secciones de la plantilla. |
| `QA_DRY_RUN_REQUIRED` | Se ha ejecutado `docara qa` sin el tipo `report` o `review-packet` y sin `--dry-run` junto con una `--page` exacta. **Cómo resolverlo:** Para evaluar el contenido, usa `docara qa report`. Para la comprobación en navegador, usa `docara qa <tipo> <id> --dry-run --page=<ruta>`. |

## Si el código no aparece en la referencia

Esta referencia comienza por los códigos que suelen encontrar los autores y los responsables del sitio. Algunos códigos de comprobaciones internas de la compilación, los componentes Smart o el archivo de bloqueo de SIMAI Framework aún se explican únicamente en el mensaje de error. El repositorio de Docara mantiene su lista en `docs/diagnostic-code-coverage.json` y la actualiza junto con el código.

Si el código no está documentado, lee la explicación que lo acompaña. Suele identificar el archivo y el campo. Si necesitas más detalles, consulta [Solución de problemas](/es/troubleshooting/) o pregunta en el [repositorio de Docara](https://github.com/simai/docara/issues) e incluye el mensaje completo.
