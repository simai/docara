---
description: "Comprobaciones internas de Docara, independientes de los cambios de contenido o configuración. Consulta cómo actuar si fallan y cómo identificar las comprobaciones superadas en la salida."
tags: [error, error-interno, informar-de-errores, validate, doctor]
---

# Errores internos

Docara comprueba la coherencia de sus propias descripciones de componentes, plantillas y datos intermedios de compilación. Estas comprobaciones son independientes del texto y de la configuración de las páginas. Un fallo de este tipo señala un problema interno de Docara.

## Cómo actuar

1. Vuelve a ejecutar una compilación completa con `docara build <entorno>`. Una compilación anterior interrumpida puede causar el error.
2. Comprueba que Docara esté íntegra y que nadie haya modificado sus archivos a mano. El comando `composer install` restaura los archivos del paquete a partir de `composer.lock`.
3. Si el error se repite, comunícalo en el [repositorio de Docara](https://github.com/simai/docara/issues). Incluye el código, la salida de `docara doctor --json` y, si es posible, la página en la que se detuvo la compilación. Omite las contraseñas y los tokens.

Evita editar el resultado para sortear el error. La compilación siguiente lo sustituirá.

## Códigos de las comprobaciones internas

### Análisis de la página

Representación intermedia que Docara construye antes de generar la salida.

| Código | Qué se comprueba |
| --- | --- |
| `DOCUMENT_AST_EMPTY`, `DOCUMENT_AST_INVALID`, `DOCUMENT_IR_EMPTY`, `DOCUMENT_INPUT_INVALID` | La página se ha convertido en una estructura válida que contiene datos. |
| `DOCUMENT_IR_SOURCE_LOCATION_INVALID`, `DOCUMENT_IR_SOURCE_NODE_TYPE_INVALID`, `DOCUMENT_SOURCE_SPAN_INVALID` | Cada bloque tiene una ubicación exacta en el archivo fuente. |
| `DOCUMENT_HEADING_INVALID`, `DOCUMENT_LINK_INVALID`, `DOCUMENT_MARKDOWN_NODE_INVALID` | Los encabezados, enlaces y elementos Markdown convencionales se han analizado sin pérdidas. |
| `DOCUMENT_IR_COMPONENT_NODE_INVALID`, `DOCUMENT_IR_COMPONENT_BLOCK_NODE_INVALID`, `DOCUMENT_IR_CONTAINER_NODE_INVALID`, `DOCUMENT_COMPONENT_RENDERER_NODE_INVALID`, `DOCUMENT_COMPONENT_BLOCK_RENDERER_NODE_INVALID` | Los bloques y componentes llegan al renderizador con la estructura prevista. |
| `DOCUMENT_SMART_CALL_NODE_INVALID`, `DOCUMENT_SMART_COMPONENT_NODE_INVALID`, `DOCUMENT_SMART_COMPONENT_ORDINAL_INVALID`, `DOCUMENT_SMART_VIEW_INVALID` | Las invocaciones de componentes Smart están numeradas y se entregan completas al renderizador. |
| `DOCUMENT_CONTAINER_CONTRACT_MISSING`, `DOCUMENT_CONTAINER_ORDER_INVALID`, `DOCUMENT_CONTAINER_SLOT_INVALID`, `DOCUMENT_CONTAINER_DEPTH_SEMANTICS_INVALID`, `DOCUMENT_CONTAINER_RENDERER_INVALID`, `DOCUMENT_CONTAINER_RENDERER_UNSUPPORTED`, `DOCUMENT_CONTAINER_CHILD_ARTIFACTS_REQUIRED` | La franja, la cuadrícula y la tarjeta tienen una descripción completa de su estructura anidada. |
| `DOCUMENT_IR_RENDERER_UNKNOWN`, `DOCUMENT_IR_RENDERER_DUPLICATE` | Cada tipo de bloque tiene exactamente un método de renderizado. |
| `DOCUMENT_OUTLINE_PARSE_FAILED`, `DOCUMENT_OUTLINE_SERIALIZE_FAILED` | El índice se ha generado a partir de la página final. |

### Renderizado de la página

| Código | Qué se comprueba |
| --- | --- |
| `PAGE_BUILDER_FAILED` | Este error envuelve otro fallo de renderizado. La causa original aparece después de los dos puntos. Si incluye otro código, búscalo en esta referencia. |
| `PAGE_BUILDER_DOCUMENT_ARTIFACT_REQUIRED`, `PAGE_BUILDER_DOCUMENT_IR_REQUIRED`, `RENDER_ARTIFACT_HTML_REQUIRED` | Cada página dispone de su documento analizado y del HTML generado. |
| `RESOLVED_BLOCK_PLAN_INVALID`, `RESOLVED_RENDER_PLAN_INVALID`, `RESOLVED_SMART_PLAN_INVALID`, `COMPOSITION_RECIPE_PAGE_RESULT_INVALID` | El plan de renderizado de la página está completo. |
| `DECLARATIVE_BLOCK_RENDERER_UNSUPPORTED`, `DECLARATIVE_DOCUMENT_ELEMENT_INVALID`, `DECLARATIVE_DOCUMENT_MARKDOWN_INVALID`, `DECLARATIVE_DOCUMENT_NODES_REQUIRED`, `DECLARATIVE_DOCUMENT_NODE_INVALID`, `DECLARATIVE_DOCUMENT_NODE_RESOLVERS_REQUIRED`, `DECLARATIVE_DOCUMENT_NODE_RESOLVER_DUPLICATED`, `DECLARATIVE_DOCUMENT_RENDERERS_REQUIRED`, `DECLARATIVE_DOCUMENT_RENDERER_DUPLICATED`, `DECLARATIVE_DOCUMENT_SMART_INVALID`, `DECLARATIVE_REGION_SMART_INVALID` | La plantilla de página ha recibido todas las partes del documento y de las regiones. |
| `LAYOUT_DESCRIPTOR_INVALID`, `LAYOUT_REGION_INVALID`, `NAVIGATION_SCOPE_INVALID` | Las descripciones del diseño, de sus regiones y de la navegación son coherentes. |
| `SURFACE_SEMANTIC_FRAME_INVALID`, `SURFACE_SEMANTIC_PADDING_INVALID`, `SURFACE_SEMANTIC_TONE_INVALID`, `SURFACE_PADDING_2XL_REQUIRES_CONTAINER` | Los estilos de la franja y del hero han recibido valores validados. |
| `MARKDOWN_HERO_EFFECT_ANCHOR_MISSING` | El hero con un efecto de fondo dispone de un espacio para dicho efecto. |
| `SMART_INVOCATION_INVALID`, `SMART_TEMPLATE_CONTEXT_INVALID`, `SMART_CONTEXT_BRANDING_INVALID` | La plantilla del componente Smart ha recibido todos los datos necesarios. |

### Descripciones integradas de Docara

| Código | Qué se comprueba |
| --- | --- |
| `TYPED_COMPONENT_SOURCE_INVALID`, `TYPED_COMPONENT_DEFINITION_INVALID`, `TYPED_COMPONENT_DEFINITION_MISMATCH`, `TYPED_COMPONENT_DUPLICATE`, `TYPED_COMPONENT_RENDERER_UNKNOWN` | Las descripciones de los bloques de Docara están presentes, son únicas y coinciden con el código de renderizado. |
| `CONTENT_COMPONENT_REGISTRY_EMPTY`, `CONTENT_COMPONENT_DEFINITION_INVALID`, `CONTENT_COMPONENT_TEMPLATE_INVALID`, `CONTENT_COMPONENT_ALIAS_INVALID`, `CONTENT_COMPONENT_ALIAS_MISMATCH`, `CONTENT_COMPONENT_PROP_CONTRACT_INVALID`, `CONTENT_COMPONENT_SLOT_CONTRACT_INVALID`, `CONTENT_COMPONENT_NORMALIZATION_INVALID` | Las descripciones de los componentes en línea son válidas. |
| `SCHEMA_INVALID`, `SCHEMA_NOT_FOUND` | Los esquemas de configuración están incluidos en el paquete y se pueden leer. |
| `NATIVE_MARKDOWN_PROFILE_INVALID` | Las construcciones Markdown admitidas coinciden con las extensiones activas. |
| `DOCARA_AI_CONTRACT_INVALID`, `DOCARA_AI_CONTRACT_MISSING` | El paquete incluye la descripción de capacidades para el agente de IA. |
| `SDK_RESULT_CONTRACT_INVALID` | La respuesta del comando con `--json` cumple su esquema. |
| `TARGET_SITE_JSON_FORBIDDEN`, `TARGET_PUBLIC_INPUT_FORBIDDEN`, `TARGET_COMPOSITION_KIND_INVALID`, `TARGET_CONFIG_PROSE_FORBIDDEN`, `TARGET_COMPONENT_PROSE_FORBIDDEN` | Los archivos del paquete no forman parte de las entradas del sitio y el texto de las páginas no se guarda en la configuración de componentes. |

### Estructura del sitio y catálogos

| Qué se comprueba | Códigos |
| --- | --- |
| El catálogo de componentes está completo. Cada componente tiene propietario, fuente, variantes verificadas y limitaciones documentadas. | `COMPONENT_CATALOG_DUPLICATE_ID`, `COMPONENT_CATALOG_ENTRY_INVALID`, `COMPONENT_CATALOG_FAMILY_CONTRACT_INVALID`, `COMPONENT_CATALOG_GAP_INCOMPLETE`, `COMPONENT_CATALOG_GAP_OWNER_REQUIRED`, `COMPONENT_CATALOG_HASH_MISMATCH`, `COMPONENT_CATALOG_ID_INVALID`, `COMPONENT_CATALOG_MANIFEST_REFERENCE_MISMATCH`, `COMPONENT_CATALOG_METADATA_INVALID`, `COMPONENT_CATALOG_ORDER_INVALID`, `COMPONENT_CATALOG_OVERCLAIM_FORBIDDEN`, `COMPONENT_CATALOG_PATH_INVALID`, `COMPONENT_CATALOG_PROVENANCE_UNSAFE`, `COMPONENT_CATALOG_PROVIDER_REVISION_MISMATCH`, `COMPONENT_CATALOG_PUBLIC_SLUG_INVALID`, `COMPONENT_CATALOG_REFERENCE_MISSING`, `COMPONENT_CATALOG_REQUIREMENT_EXECUTABLE_FORBIDDEN`, `COMPONENT_CATALOG_SMART_ADMISSION_MISMATCH`, `COMPONENT_CATALOG_SMART_CONSTRAINTS_INVALID`, `COMPONENT_CATALOG_SMART_METADATA_INVALID`, `COMPONENT_CATALOG_SMART_METADATA_PROVENANCE_FORBIDDEN`, `COMPONENT_CATALOG_SMART_METADATA_WIDENS_MANIFEST`, `COMPONENT_CATALOG_SMART_POLICY_MISMATCH`, `COMPONENT_CATALOG_SMART_PROP_ENUM_INVALID`, `COMPONENT_CATALOG_SMART_PROP_INVALID`, `COMPONENT_CATALOG_SMART_PROP_RULE_INVALID`, `COMPONENT_CATALOG_SMART_PROP_TYPE_UNSUPPORTED`, `COMPONENT_CATALOG_SMART_PROVENANCE_MISMATCH`, `COMPONENT_CATALOG_SOURCE_INVALID`, `COMPONENT_CATALOG_SUPPORTED_EVIDENCE_REQUIRED`, `COMPONENT_CATALOG_UNSUPPORTED_DEMO_FORBIDDEN`, `COMPONENT_CATALOG_VARIANT_COVERAGE_MISMATCH`, `COMPONENT_CATALOG_VARIANT_COVERAGE_REQUIRED`, `COMPONENT_SOURCE_METADATA_HASH_MISMATCH`, `COMPONENT_SOURCE_METADATA_INVALID`, `COMPONENT_SOURCE_METADATA_MISSING`, `COMPONENT_SOURCE_METADATA_ORDER_INVALID`, `COMPONENT_SOURCE_METADATA_REFERENCE_MISSING` |
| Plantillas de la estructura del sitio, sus datos y la carga de estilos. | `DECLARATIVE_BLADE_CACHE_UNAVAILABLE`, `DECLARATIVE_BLADE_COMPILE_FAILED`, `DECLARATIVE_DEFINITION_INVALID`, `DECLARATIVE_DEFINITION_MISSING`, `DECLARATIVE_DOCUMENT_NODE_CONTRACT_INVALID`, `DECLARATIVE_DOCUMENT_NODE_UNSUPPORTED`, `DECLARATIVE_DOCUMENT_RENDERER_UNSUPPORTED`, `DECLARATIVE_GENERATED_ASSET_INVALID`, `DECLARATIVE_GENERATED_ASSET_PUBLICATION_FAILED`, `DECLARATIVE_MOBILE_TOC_HEADING_CONTRACT_INVALID`, `DECLARATIVE_NAVIGATION_NODE_INVALID`, `DECLARATIVE_OUTLINE_ITEM_INVALID`, `DECLARATIVE_PORTABLE_TEMPLATE_CONTEXT_INVALID`, `DECLARATIVE_PRIMARY_ASSET_BASE_INVALID`, `DECLARATIVE_PRIMARY_COPY_REQUIRED`, `DECLARATIVE_PRIMARY_INPUT_REQUIRED`, `DECLARATIVE_PRIMARY_REGIONS_REQUIRED`, `DECLARATIVE_PUBLISHER_ASSET_INVALID`, `DECLARATIVE_PUBLISHER_ASSET_MISSING`, `DECLARATIVE_PUBLISHER_ASSET_PUBLICATION_FAILED`, `DECLARATIVE_RENDERED_CONTENT_PARITY_FAILED`, `DECLARATIVE_SHELL_ASSET_MISSING`, `DECLARATIVE_SHELL_STYLESHEET_LINKS_INVALID`, `DECLARATIVE_SMART_ASSET_INVALID`, `DECLARATIVE_SMART_ASSET_MISSING`, `DECLARATIVE_SMART_ASSET_PUBLICATION_FAILED`, `DECLARATIVE_SMART_PROVIDER_UNAVAILABLE`, `DECLARATIVE_TEMPLATE_CONTEXT_INVALID`, `DECLARATIVE_TEMPLATE_EMPTY`, `DECLARATIVE_TEMPLATE_NOT_ALLOWED`, `DECLARATIVE_TEMPLATE_UNSAFE`, `DECLARATIVE_THEME_ASSET_INVALID`, `DECLARATIVE_VIEW_IDENTITY_INVALID`, `DECLARATIVE_VIEW_REGION_UNRESOLVED`, `DECLARATIVE_VIEW_SLOT_UNRESOLVED`, `DECLARATIVE_VIEW_UTILITY_REGISTRY_INVALID`, `DECLARATIVE_VIEW_UTILITY_REGISTRY_MISSING`, `PORTABLE_LOCAL_ASSET_RECEIPT_INVALID` |
| Registro de componentes Smart y de sus métodos de renderizado. | `SMART_CONTEXT_ADAPTER_DUPLICATE`, `SMART_CONTEXT_ADAPTER_UNKNOWN`, `SMART_PROVIDER_ADAPTER_INVALID`, `SMART_PROVIDER_DESCRIPTOR_MISMATCH`, `SMART_PROVIDER_DUPLICATE`, `SMART_PROVIDER_RESOLVER_DUPLICATE`, `SMART_REGISTRY_ASSET_NOT_FOUND`, `SMART_REGISTRY_DUPLICATE_ALIAS`, `SMART_REGISTRY_DUPLICATE_ASSET`, `SMART_REGISTRY_DUPLICATE_COMPONENT`, `SMART_REGISTRY_KEY_MISMATCH`, `SMART_REGISTRY_TEMPLATE_NOT_FOUND`, `SMART_RENDER_STRATEGY_DUPLICATE`, `SMART_RENDER_STRATEGY_UNKNOWN`, `SMART_TEMPLATE_ABI_UNKNOWN` |
| Registro de vinculaciones de datos y descripciones de diseño integradas. | `BINDING_ALIAS_COLLISION`, `BINDING_DESCRIPTOR_INVALID`, `BINDING_DUPLICATE`, `BINDING_NAMESPACE_COLLISION`, `BINDING_NAMESPACE_FORBIDDEN`, `BINDING_NAMESPACE_INVALID`, `BINDING_PROVENANCE_INVALID`, `BINDING_PROVIDER_DUPLICATE`, `BINDING_RESOLVER_OUTPUT_FORBIDDEN`, `DESIGN_PROVIDER_DUPLICATE`, `DESIGN_PROVIDER_INVALID`, `DESIGN_PROVIDER_NAMESPACE_INVALID` |
| Segunda comprobación del icono, la insignia, el botón, la tecla y el aviso. Normalmente ya se habrá indicado un código `MARKDOWN_…` de [Errores de páginas y Markdown](/es/reference/errors/content/). También se comprueban el idioma del contenido, la referencia de configuración y los ajustes de lectura. | `CONTENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `CONTENT_COMPONENT_BLOCK_HEADING_REQUIRED`, `CONTENT_COMPONENT_DOCUMENT_BODY_REQUIRED`, `CONTENT_COMPONENT_INLINE_BODY_FORBIDDEN`, `CONTENT_COMPONENT_SLOT_REQUIRED`, `CONTENT_COMPONENT_UNKNOWN`, `CONTENT_LANGUAGE_ROOT_INVALID`, `PUBLIC_SCHEMA_DESCRIPTIONS_INVALID`, `PUBLIC_SCHEMA_REFERENCE_INVALID`, `PUBLIC_SCHEMA_REFERENCE_UNKNOWN`, `READER_PREFERENCE_DUPLICATE`, `READER_PREFERENCE_UNKNOWN` |

## Indicadores de comprobaciones superadas

`docara doctor` y `docara validate` también enumeran las comprobaciones superadas, incluso con `--json`. Llevan el estado `pass` y no requieren corrección.

| Código | Qué se ha comprobado |
| --- | --- |
| `PROJECT_CONFIG_VALID` | Configuración del proyecto. |
| `SCHEMA_CATALOG_VALID` | Catálogo de esquemas de configuración. |
| `SMART_REGISTRY_VALID`, `DESIGN_REGISTRY_VALID`, `BINDING_REGISTRY_VALID` | Listas de componentes Smart, descripciones de diseño y vinculaciones, junto con sus cantidades. |
| `DESIGN_ARTIFACT_VALID` | Una descripción de diseño. |
| `PAGE_MARKDOWN_VALID` | El Markdown de una página. |
| `DOCUMENTATION_SOURCES_VALID`, `DOCUMENTATION_SOURCE_VALID` | Las fuentes de seguimiento de la documentación, en conjunto e individualmente. |
| `PROJECT_REGISTRIES_VALID` | Todos los registros del proyecto en conjunto, con el número de componentes y descripciones de diseño. |
| `COMPOSITION_EXPANDED`, `SAFE_VIEW_TREE_VALIDATED` | Se ha compuesto la estructura de la página a partir de las regiones y se han validado las etiquetas y los atributos de su árbol. |
| `AUTHOR_EXECUTABLE_SURFACES` | El estado `absent` indica que la configuración de la página no contiene plantillas ni código. |

## Véase también

- [Códigos de error](/es/reference/errors/)
- [Solución de problemas](/es/troubleshooting/).
