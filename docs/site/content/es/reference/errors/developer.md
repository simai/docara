---
description: "Errores de los comandos para desarrolladores y agentes de IA: generación de archivos, vistas previas, controles de calidad, seguimiento de la documentación y MCP. Causas y soluciones."
tags: [error, scaffold, preview, qa, documentation, mcp, sdk]
---

# Errores de las herramientas de desarrollo

Estos errores proceden de los comandos que crean y validan partes del proyecto (`scaffold`, `preview`, `qa` y `documentation`) y de las mismas operaciones mediante MCP local. Consulta [SDK para desarrolladores y agentes de IA](/es/development/developer-sdk/).

La mayoría de los comandos funcionan en dos pasos. Primero, `--dry-run` genera un plan y devuelve su hash `plan_id`. A continuación, `--apply=<plan_id>` aplica ese plan concreto. Si el proyecto ha cambiado entre ambos pasos, el plan se rechaza.

## Proyecto

| Código | Causa y solución |
| --- | --- |
| `SDK_PROJECT_ROOT_INVALID` | El directorio del proyecto es un enlace simbólico o no existe. **Cómo resolverlo:** Ejecuta el comando desde el directorio real del proyecto. |
| `SDK_PROJECT_CONFIG_MISSING` | No hay un archivo normal `docara.json` en el directorio. **Cómo resolverlo:** Cambia al directorio del sitio o crea el proyecto con `docara init`. |
| `SDK_PROJECT_CONFIG_INVALID` | El archivo `docara.json` contiene JSON no válido. **Cómo resolverlo:** Corrige su sintaxis. |
| `SDK_PROJECT_NAMESPACE_INVALID` | El campo `smart.namespace` de `docara.json` contiene caracteres no permitidos. **Cómo resolverlo:** Empieza por una letra latina minúscula y utiliza solo letras latinas minúsculas, dígitos, `_` y `-`, por ejemplo, `project`. |
| `SDK_PROJECT_OWNED_ROOT_UNSAFE` | El directorio de escritura `smart/` o `design/` es un enlace simbólico. **Cómo resolverlo:** Sustitúyelo por un directorio normal. |
| `SDK_WRITE_PATH_UNSAFE`, `SDK_WRITE_COLLISION` | El comando no puede escribir el archivo de forma segura. La ruta sale del proyecto, atraviesa un enlace o ya existe el archivo. **Cómo resolverlo:** Retira el enlace o el archivo que indica el mensaje y repite `--dry-run`. |
| `SDK_DISCOVERY_KIND_UNKNOWN`, `SDK_SCHEMA_KIND_UNKNOWN` | El comando `list`, `inspect` o `schema` ha recibido un tipo desconocido. **Cómo resolverlo:** Consulta los tipos en `docara list` o en la ayuda del comando con `--help`. |
| `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` | La página indicada en `docara test layout` utiliza otro diseño. **Cómo resolverlo:** Indica en `--page` una página que utilice el diseño que quieres probar. |
| `SDK_ARGUMENT_REQUIRED` | Falta un argumento obligatorio. El mensaje indica su nombre después de los dos puntos. **Cómo resolverlo:** Añádelo, por ejemplo, `id` en `validate smart <id>`. |
| `SDK_DISCOVERY_SUBJECT_UNKNOWN` | El comando `inspect` no ha encontrado ningún objeto con ese `id`. **Cómo resolverlo:** Consulta el `id` en `docara list <tipo>`. |
| `SDK_VALIDATION_KIND_UNKNOWN`, `SDK_TEST_KIND_UNKNOWN` | Se ha pasado un tipo desconocido a `validate` o a `test`. **Cómo resolverlo:** Para `validate`, utiliza `project`, `page`, `source`, `smart`, `layout`, `view`, `section` o `block`. Para `test`, utiliza `smart` o `layout`. |
| `SDK_TEST_PAGE_REQUIRED` | Se ha ejecutado `docara test` sin indicar la página. **Cómo resolverlo:** Añade `--page=/es/ruta/`. |
| `SDK_OPERATION_UNKNOWN` | Se ha solicitado una operación desconocida mediante MCP o el SDK. **Cómo resolverlo:** Utiliza una de las operaciones que muestra `docara capabilities --json`. |
| `SDK_INPUT_INVALID` | Un argumento tiene un formato incorrecto. **Cómo resolverlo:** Consulta `docara <comando> --help`. |
| `SDK_OPERATION_FAILED` | La operación se ha detenido por una causa sin código propio. **Cómo resolverlo:** Lee el mensaje y, si no basta, consulta [Errores internos](/es/reference/errors/internal/). |

## Generación de archivos con scaffold

| Código | Causa y solución |
| --- | --- |
| `SCAFFOLD_KIND_INVALID` | Tipo de plantilla inicial desconocido. **Cómo resolverlo:** Utiliza `smart`, `design` o `page`. |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | El nombre del componente no empieza por el espacio de nombres del proyecto. **Cómo resolverlo:** Usa `project.nombre` si `docara.json` contiene `"namespace": "project"`. |
| `SCAFFOLD_TARGET_EXISTS` | El archivo o directorio que se quiere generar ya existe. **Cómo resolverlo:** Elige otro nombre o retira la versión anterior. |
| `SCAFFOLD_PAGE_ARGUMENT_REQUIRED` | Falta el idioma o el título de la página. **Cómo resolverlo:** Añade `--locale=es --title="…"`. |
| `SCAFFOLD_PAGE_ROUTE_INVALID` | El formato de la ruta de página es incorrecto. **Cómo resolverlo:** Indica una ruta relativa al idioma, con letras latinas minúsculas, dígitos y guiones, como `guides/new-page`. |
| `SCAFFOLD_PAGE_PROFILE_INVALID` | El tipo indicado en `--type` es desconocido, o la plantilla de `--template` carece de perfil y se ha omitido `--type`. **Cómo resolverlo:** Utiliza `landing`, `article`, `tutorial`, `how_to`, `reference` o `explanation`, o añade `profile` a la plantilla. |
| `SCAFFOLD_PAGE_SOURCE_ARGUMENT_INVALID` | Solo se ha indicado uno de los campos `--source` y `--entity`. **Cómo resolverlo:** Indica ambos u omite los dos. |
| `SCAFFOLD_PAGE_VALIDATION_FAILED` | Se ha creado la página, pero la compilación no la encuentra, por ejemplo, porque está oculta por la configuración de navegación. **Cómo resolverlo:** Revisa el `section.json` de la sección y ejecuta `docara validate page <ruta>`. |
| `SCAFFOLD_DRY_RUN_REQUIRED` | Se intenta aplicar un plan sin haberlo previsualizado. **Cómo resolverlo:** Ejecuta primero el comando con `--dry-run` y después con `--apply=<plan_id>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | El hash indicado en `--apply` no es correcto. **Cómo resolverlo:** Copia el valor completo de `plan_id` que devuelve `--dry-run`. |
| `SCAFFOLD_PLAN_INVALID`, `SCAFFOLD_PLAN_HASH_MISMATCH` | El archivo del plan en `.docara/sdk-plans/` está dañado o se ha editado a mano. **Cómo resolverlo:** Genera un nuevo plan con `--dry-run`. |
| `SCAFFOLD_PLAN_STALE`, `SCAFFOLD_CONTENT_HASH_MISMATCH` | Han cambiado `docara.json` o los archivos de destino desde que se ejecutó `--dry-run`. **Cómo resolverlo:** Repite `--dry-run` y aplica el nuevo plan. |
| `SCAFFOLD_PLAN_COLLISION` | Ya se ha guardado un plan con ese hash. **Cómo resolverlo:** Aplícalo con `--apply=<plan_id>` o retira el archivo del plan de `.docara/sdk-plans/`. |
| `SCAFFOLD_SOURCE_TEMPLATE_INVALID` | La plantilla de ejemplo de la fuente de documentación está dañada. **Cómo resolverlo:** Actualiza la fuente y repite `--dry-run`. |

## Vista previa de un fragmento con preview

El comando `docara preview` muestra un único componente, región o diseño de una página ya compilada.

| Código | Causa y solución |
| --- | --- |
| `PREVIEW_PAGE_INVALID`, `PREVIEW_PAGE_UNKNOWN` | La ruta indicada en `--page` no es pública o la página no existe. **Cómo resolverlo:** Indica una dirección con `/` al principio y al final, por ejemplo, `/es/project-demos/`. |
| `PREVIEW_PAGE_MISSING`, `PREVIEW_PAGE_OUTPUT_INVALID`, `PREVIEW_RECEIPT_INVALID` | La página aún no está compilada o la compilación está obsoleta. **Cómo resolverlo:** Ejecuta una compilación completa y vuelve a intentarlo. |
| `PREVIEW_SELECTOR_INVALID`, `PREVIEW_SELECTOR_FORBIDDEN` | Se ha indicado `--selector` con `page` o `layout`, o falta el selector o tiene un formato incorrecto para otro tipo. **Cómo resolverlo:** Omite `--selector` con `page` y `layout`. Para los demás tipos, indica el nombre en minúsculas, por ejemplo, `--selector=ui.dropdown`. |
| `PREVIEW_TARGET_NOT_FOUND` | No se encuentra el componente o la región en la página. **Cómo resolverlo:** Comprueba el nombre o elige una página que lo contenga. |
| `PREVIEW_WATCH_OPTIONS_INVALID` | El valor de `--interval` o `--max-cycles` está fuera de rango. **Cómo resolverlo:** Indica un intervalo de 50 a 5000 milisegundos y un número de ciclos mayor o igual a 0. |
| `PREVIEW_DEPENDENCY_PATH_INVALID` | Un archivo que supervisa `--watch` está fuera del proyecto o se ha convertido en un enlace. **Cómo resolverlo:** Retira el enlace y reinicia la vista previa. |
| `PREVIEW_OUTPUT_COLLISION`, `PREVIEW_PUBLIC_ROOT_INVALID`, `PREVIEW_PUBLIC_ROOT_PURPOSE_INVALID`, `PREVIEW_PUBLIC_FILE_INVALID`, `PREVIEW_HTML_INVALID`, `PREVIEW_ASSET_PROVENANCE_INVALID` | El directorio de la vista previa está ocupado, dañado o contiene una compilación destinada a otro uso. **Cómo resolverlo:** Retira el directorio de vista previa que indica el mensaje y repite el comando. |

## Verificación visual con qa

El comando `docara qa` captura un componente, una región o un diseño en temas claro y oscuro y en pantallas anchas y estrechas. A continuación, compara las capturas con la referencia.

| Código | Causa y solución |
| --- | --- |
| `QA_KIND_INVALID` | Tipo de comprobación desconocido. **Cómo resolverlo:** Indica `smart`, `region` o `layout`. |
| `QA_LAYOUT_CONTEXT_MISMATCH` | La página indicada en `--page` utiliza otro diseño. **Cómo resolverlo:** Selecciona una página que utilice el diseño que se quiere comprobar. |
| `QA_TARGET_LOCATOR_MISSING`, `QA_TARGET_BINDING_INVALID` | No se encuentra el elemento en la página o el plan corresponde a otro elemento. **Cómo resolverlo:** Comprueba el nombre y la página y genera un plan nuevo con `--dry-run`. |
| `QA_PLAN_ID_INVALID`, `QA_PLAN_ID_MISMATCH`, `QA_ARTIFACT_INVALID`, `QA_PREVIEW_BINDING_INVALID`, `QA_PLAN_COLLISION` | El plan de `.docara-qa/plans/` difiere del hash, está dañado o ya existe. **Cómo resolverlo:** Usa el `plan_id` exacto devuelto por `--dry-run` o genera un plan nuevo. |
| `QA_REFERENCE_DRAFT_INVALID`, `QA_REFERENCE_DRAFT_BINDING_INVALID`, `QA_REFERENCE_DRAFT_SCENARIOS_INVALID`, `QA_REFERENCE_COLLISION` | El borrador de la referencia está incompleto, se capturó con otro plan o ya se ha aprobado. **Cómo resolverlo:** Vuelve a capturar la referencia con el plan actual y repite `--finalize-reference`. |
| `QA_REFERENCE_INVALID`, `QA_REFERENCE_BINDING_INVALID`, `QA_REFERENCE_ID_MISMATCH`, `QA_REFERENCE_MANIFEST_MISMATCH` | La referencia aprobada se ha modificado desde su aprobación. **Cómo resolverlo:** Aprueba una referencia nueva y evita editar las capturas a mano. |
| `QA_SCREENSHOT_INVALID`, `QA_REPORT_BINDING_INVALID`, `QA_REPORT_SCENARIOS_INCOMPLETE` | Hay menos capturas de las previstas o el informe se obtuvo con otro plan. **Cómo resolverlo:** Repite la comparación con el plan aprobado. |
| `QA_VISUAL_DIFF_MISMATCH` | Una captura difiere de la referencia. **Cómo resolverlo:** Revisa la diferencia. Si el cambio es intencionado, aprueba una nueva referencia. |
| `QA_ACCEPTANCE_FAILED` | Se han encontrado problemas de accesibilidad, errores en la consola del navegador o desplazamiento horizontal. **Cómo resolverlo:** Corrige los problemas del informe y repite la comprobación. |

## Seguimiento de la documentación

El seguimiento compara las páginas con sus fuentes, como las descripciones de componentes de SIMAI Framework. Consulta la configuración en [Vigencia de la documentación](/es/authoring/documentation-tracking/).

| Código | Causa y solución |
| --- | --- |
| `DOCUMENTATION_TRACKING_DISABLED` | El seguimiento está desactivado. **Cómo resolverlo:** Activa `documentation_tracking` en `docara.json`. |
| `DOCUMENTATION_PROVIDER_UNKNOWN` | Proveedor de la fuente desconocido. **Cómo resolverlo:** Utiliza `simai_framework`, `contract_json` o `page_sources`. |
| `DOCUMENTATION_SOURCE_UNKNOWN`, `DOCUMENTATION_SOURCE_DUPLICATE`, `DOCUMENTATION_SOURCE_ID_MISMATCH` | La fuente no está configurada, está duplicada o su `id` en la configuración difiere del `id` del archivo de origen. **Cómo resolverlo:** Conserva una sola fuente con el mismo `id` en ambos lugares. |
| `DOCUMENTATION_SOURCE_CONTRACT_INVALID`, `DOCUMENTATION_SOURCE_HASH_MISMATCH` | El archivo de origen está dañado o no coincide con la versión fijada. **Cómo resolverlo:** Recupera el archivo de la versión que indica `simai-framework.lock.json`. |
| `DOCUMENTATION_FRAMEWORK_LOCK_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_MISSING` | La versión fijada de SIMAI Framework no es compatible con esta versión de Docara. **Cómo resolverlo:** Actualiza Docara o restaura el archivo de bloqueo que distribuye esta instalación. |
| `DOCUMENTATION_ENTITY_UNKNOWN`, `DOCUMENTATION_ENTITY_DUPLICATE` | No existe ninguna entidad con esa clave en la fuente o la clave aparece más de una vez. **Cómo resolverlo:** Consulta las claves con `docara documentation status --json`. |
| `DOCUMENTATION_ROUTE_INVALID`, `DOCUMENTATION_ROUTE_LOCALE_INVALID` | Falta la página de la entidad, hay varias páginas o el idioma no coincide con el principal de la fuente. **Cómo resolverlo:** Vincula la entidad a una sola página del idioma `source_locale`. |
| `DOCUMENTATION_EXAMPLE_CASES_MISSING` | La página carece de ejemplos obligatorios enumerados en la fuente. **Cómo resolverlo:** Añade los ejemplos indicados en el mensaje. |
| `DOCUMENTATION_EXCLUSION_REASON_REQUIRED` | Se ha excluido una entidad sin explicar el motivo. **Cómo resolverlo:** Indica la razón de la exclusión. |
| `DOCUMENTATION_REVIEW_INVALID` | Nivel de revisión desconocido en `--review`. **Cómo resolverlo:** Utiliza `ai_verified` o `human_reviewed`. |
| `DOCUMENTATION_STATUS_FILTER_INVALID` | Estado desconocido en `--status`. **Cómo resolverlo:** Consulta los valores en [Estados](/es/authoring/documentation-tracking/#estados). |
| `DOCUMENTATION_LOCK_INVALID`, `DOCUMENTATION_LOCK_DUPLICATE`, `DOCUMENTATION_LOCK_SOURCE_LOCALE_MISMATCH` | El archivo `documentation.lock.json` está dañado, contiene una entidad duplicada o su idioma no coincide con la configuración. **Cómo resolverlo:** Recupéralo del historial y acepta los cambios con `docara documentation accept`. Evita editarlo a mano. |
| `DOCUMENTATION_LINKAGE_NOT_CONFIGURED` | Se ha ejecutado `docara documentation linkage` sin ninguna fuente que declare `linkage`. **Cómo resolverlo:** Añade `linkage` a una fuente en `documentation_tracking.sources`. |
| `DOCUMENTATION_LINKAGE_INVENTORY_INVALID`, `DOCUMENTATION_LINKAGE_CHANGES_INVALID`, `DOCUMENTATION_LINKAGE_JOURNAL_INVALID` | El inventario de componentes, el informe de cambios o el historial de SIMAI Framework está dañado, utiliza otro formato o queda fuera del proyecto. **Cómo resolverlo:** Copia sin modificar el archivo de la versión correspondiente: `simai.framework.unit-inventory`, `simai.framework.unit-change-report` o `simai.change-journal`. |
| `DOCUMENTATION_LINKAGE_USAGE_INVALID` | El registro de uso de `linkage.usage` no cumple la versión 1 de `simai.framework.unit-usage`. El mensaje enumera los campos afectados. **Cómo resolverlo:** Corrige los campos indicados. |
| `DOCUMENTATION_LINKAGE_BASELINE_REQUIRED` | Se desconoce la última versión con la que se sincronizaron las páginas. **Cómo resolverlo:** Indica su inventario de componentes en `linkage.since` o proporciona `linkage.usage`. |
| `DOCUMENTATION_PAGE_SOURCES_DUPLICATE` | El proveedor `page_sources` aparece más de una vez en `documentation_tracking.sources`. **Cómo resolverlo:** Deja una sola fuente `page_sources` e indica sus secciones en el campo `routes`. |
| `DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN` | Una ruta de `sources` de una página empieza por un nombre de raíz que no está definido en `roots` de la fuente `page_sources`. **Cómo resolverlo:** Corrige el nombre de la raíz en la página o añade la raíz a `roots`. |
| `DOCUMENTATION_PAGE_SOURCE_UNSAFE` | Un archivo de `sources` sale de su raíz mediante un enlace simbólico, o el enlace está roto. **Cómo resolverlo:** Indica un archivo real dentro de la raíz. |
| `DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE` | Una ruta de `sources` apunta a una carpeta. **Cómo resolverlo:** Enumera los archivos o usa un patrón como `folder/*.js`. |
| `DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING` | Advertencia: una carpeta raíz de `roots` no existe, así que todos sus archivos reciben el estado `missing`. **Cómo resolverlo:** Coloca las fuentes junto al sitio (por ejemplo, clona el repositorio) o corrige la ruta de la raíz. |
| `DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED` | Advertencia: `sources` está indicado en una página traducida. Solo la página del idioma de origen declara fuentes; las traducciones la siguen mediante el seguimiento de traducciones. **Cómo resolverlo:** Traslada `sources` a la página de `source_locale`. |
| `DOCUMENTATION_PAGE_SOURCES_UNBOUND` | Se está aceptando una página sin `sources`. **Cómo resolverlo:** Añade `sources` al front matter o excluye la página: `--exclude-reason "…"`. |
| `DOCUMENTATION_PAGE_SOURCES_MISSING` | Se está aceptando una página mientras una ruta de sus `sources` no coincide con ningún archivo. **Cómo resolverlo:** Corrige la ruta o restaura el archivo y repite `accept --dry-run`. |
| `DOCUMENTATION_STRICT_SECTION_BLOCKED` | Una sección de `documentation_tracking.strict_sections` contiene una página con el estado `changed` o `missing`; la compilación y `docara documentation status` se detienen. **Cómo resolverlo:** Actualiza las páginas indicadas y acéptalas con `docara documentation accept`, o quita la sección de `strict_sections`. |
| `DOCUMENTATION_LINKAGE_RELEASE_MISMATCH` | Advertencia: el inventario de `linkage.inventory` corresponde a una versión distinta de la fijada en `simai-framework.lock.json`. **Cómo resolverlo:** Utiliza el inventario de la versión fijada. |
| `DOCUMENTATION_PLAN_ID_INVALID`, `DOCUMENTATION_PLAN_INVALID`, `DOCUMENTATION_PLAN_HASH_MISMATCH`, `DOCUMENTATION_PLAN_COLLISION` | El plan de `.docara/documentation-plans/` difiere del hash, está dañado o ya existe. **Cómo resolverlo:** Utiliza el `plan_id` exacto que devuelve `--dry-run` o genera un plan nuevo. |
| `DOCUMENTATION_PLAN_STALE` | La página o la fuente ha cambiado después de ejecutar `--dry-run`. **Cómo resolverlo:** Repite `--dry-run` y aplica el plan nuevo. |
| `DOCUMENTATION_PAGE_INVALID`, `DOCUMENTATION_INPUT_UNSAFE` | La página o la fuente es un enlace o se encuentra fuera del proyecto. **Cómo resolverlo:** Utiliza un archivo normal dentro del proyecto. |
| `DOCUMENTATION_WRITE_FAILED`, `DOCUMENTATION_WRITE_PATH_UNSAFE`, `DOCUMENTATION_WRITE_CASE_COLLISION` | No se ha podido escribir el archivo por falta de permisos, porque la ruta atraviesa un enlace o porque solo se distingue de otra por las mayúsculas y minúsculas. **Cómo resolverlo:** Corrige la ruta o los permisos y repite el comando. |
| `DOCUMENTATION_SOURCE_COMPATIBILITY_ADAPTER` | Advertencia: la versión fijada de SIMAI Framework no proporciona su propia descripción para el seguimiento. Docara la genera a partir de las reglas de SIMAI Framework incluidas en su paquete. **Cómo resolverlo:** No se requiere ninguna acción. La advertencia desaparecerá cuando la versión fijada proporcione la descripción. |

## MCP local

| Código | Causa y solución |
| --- | --- |
| `MCP_METHOD_NOT_FOUND`, `MCP_TOOL_UNKNOWN` | El cliente ha solicitado un método o herramienta que Docara no ofrece. **Cómo resolverlo:** Obtén la lista de herramientas mediante `tools/list` y utiliza las indicadas. |
| `MCP_WRITE_CAPABILITY_REQUIRED` | Se ha intentado aplicar un plan con el servidor MCP en modo de solo lectura. **Cómo resolverlo:** Revisa el plan y reinicia el MCP local con `--allow-writes`. |

## Véase también

- [SDK para desarrolladores y agentes de IA](/es/development/developer-sdk/)
- [Comandos](/es/reference/cli/)
- [Vigencia de la documentación](/es/authoring/documentation-tracking/)
- [Códigos de error](/es/reference/errors/)
