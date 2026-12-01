---
description: "Códigos de error de la distribución de SIMAI Framework. Identifica problemas del archivo de bloqueo, los ajustes predefinidos, la carga y la integridad de los archivos, y consulta cómo resolverlos."
tags: [error, framework, simai-framework, lock, versiones-fijadas]
---

# Errores de la distribución de SIMAI Framework

Docara distribuye en su paquete los estilos, scripts, iconos, fuentes y descripciones de los componentes de SIMAI Framework. El archivo `simai-framework.lock.json` del proyecto, indicado en el campo `framework_lock` de `docara.json`, identifica la versión exacta. Antes de compilar, Docara comprueba cada archivo contra el hash fijado. Así, el sitio no depende de servidores externos ni cambia de forma imprevista. Consulta [Archivo de bloqueo de SIMAI Framework](/es/reference/framework-lock/).

## Solución habitual

Casi todos los códigos de esta página indican una discrepancia entre el archivo de bloqueo y la distribución instalada o archivos dañados en el paquete.

1. Evita editar `simai-framework.lock.json` a mano.
2. Si acabas de actualizar Docara, sustituye el archivo de bloqueo del proyecto por el del paquete:

   ```bash
   cp vendor/simai/docara/stubs/portable/simai-framework.lock.json simai-framework.lock.json
   ```

3. Restaura los archivos del paquete a partir de `composer.lock`: elimina el directorio `vendor/simai/docara` y ejecuta `composer install`.
4. Ejecuta una compilación completa. Si el error persiste, comunícalo como se indica en [Errores internos](/es/reference/errors/internal/#cómo-actuar).

## Archivo de bloqueo

| Código | Causa y cómo resolverlo |
| --- | --- |
| `FRAMEWORK_LOCK_MISSING`, `FRAMEWORK_LOCK_PATH_INVALID` | No existe el archivo indicado por `framework_lock`. **Cómo resolverlo:** Copia el archivo del paquete como se indica arriba y comprueba la ruta en `docara.json`. |
| `FRAMEWORK_LOCK_JSON_INVALID` | El archivo de bloqueo contiene JSON no válido. **Cómo resolverlo:** Recupéralo del historial del proyecto o sustitúyelo por el archivo del paquete. |
| `FRAMEWORK_LOCK_SCHEMA_INVALID`, `FRAMEWORK_LOCK_INVALID`, `FRAMEWORK_LOCK_IDENTITY_INVALID` | Faltan campos o las versiones declaradas en el archivo son incompatibles entre sí. **Cómo resolverlo:** Sustituye el archivo por el que proporciona el paquete. |
| `FRAMEWORK_MOVING_REFERENCE_FORBIDDEN`, `FRAMEWORK_ASSET_MOVING_REFERENCE_FORBIDDEN` | La versión utiliza una referencia variable como `main`, `master` o `latest`. **Cómo resolverlo:** Indica una versión exacta con el formato `v1.2.3` o utiliza el archivo del paquete. |
| `FRAMEWORK_RUNTIME_RELEASE_REFERENCE_INVALID`, `FRAMEWORK_ASSET_COMMIT_REQUIRED` | La versión no tiene el formato `v1.2.3` o la dirección del archivo no incluye el commit exacto. **Cómo resolverlo:** Utiliza el archivo del paquete. |
| `FRAMEWORK_MANIFEST_NOT_LOCKED`, `FRAMEWORK_MANIFEST_UPSTREAM_REVISION_MISMATCH`, `FRAMEWORK_RUNTIME_PROJECTION_MISMATCH` | El archivo de bloqueo identifica una versión de SIMAI Framework distinta de la que distribuye la instalación de Docara. Suele ocurrir después de actualizar Docara. **Cómo resolverlo:** Sustituye el archivo por el del paquete. |
| `FRAMEWORK_LOCK_CHANGED_DURING_BUILD` | El archivo de bloqueo cambió durante la compilación. **Cómo resolverlo:** Espera a que termine la edición y vuelve a compilar. |
| `FRAMEWORK_RUNTIME_MISSING` | El proyecto no tiene páginas. **Cómo resolverlo:** Añade una al directorio de un idioma, por ejemplo, `content/es/index.md`. |
| `FRAMEWORK_ASSET_PLAN_NOT_STABLE` | Después de renderizar la página cambió el conjunto de archivos de SIMAI Framework que necesita. **Cómo resolverlo:** Vuelve a compilar el sitio. Si se repite el error, comunícalo. |

## Invocación de componentes

| Código | Causa y cómo resolverlo |
| --- | --- |
| `FRAMEWORK_PRESET_UNKNOWN` | El componente de SIMAI Framework no tiene un ajuste predefinido con ese nombre. **Cómo resolverlo:** Consulta los nombres en `docara inspect smart <componente> --json` o elimina `preset`. |
| `FRAMEWORK_PRESET_INVALID` | El valor de `preset` no es una cadena. **Cómo resolverlo:** Utiliza `"preset": "nombre"`. |

## Advertencias de carga

Docara suele conocer de antemano los estilos y scripts de SIMAI Framework que necesita cada página y carga únicamente esos recursos. Estas advertencias indican que parte del código se cargará bajo demanda en el navegador. La compilación continúa y el sitio funciona.

| Código | Significado |
| --- | --- |
| `FRAMEWORK_COMPONENT_DYNAMIC_FALLBACK`, `FRAMEWORK_SMART_DYNAMIC_FALLBACK`, `FRAMEWORK_RELATION_DYNAMIC_FALLBACK` | El componente o una de sus dependencias se cargará bajo demanda en el navegador. **Cómo resolverlo:** Si la página funciona, no necesitas hacer nada. |
| `FRAMEWORK_SHELL_PRELOAD_METADATA_MISSING` | La versión fijada carece de lista de archivos de precarga. **Cómo resolverlo:** No requiere intervención. La advertencia desaparecerá cuando actualices Docara y el archivo de bloqueo. |

## Comprobaciones de la distribución

Estos códigos se refieren a archivos del paquete de Docara o a su descripción en el archivo de bloqueo. En todos los casos, sigue los pasos de la [solución habitual](#solución-habitual).

| Qué se comprueba | Códigos |
| --- | --- |
| Los archivos de SIMAI Framework están presentes en el paquete y coinciden con sus hashes. | `FRAMEWORK_BUNDLED_ASSET_HASH_MISMATCH`, `FRAMEWORK_BUNDLED_ASSET_MISSING`, `FRAMEWORK_BUNDLED_ASSET_UNSAFE`, `FRAMEWORK_BUNDLED_DYNAMIC_ASSET_HASH_MISMATCH`, `FRAMEWORK_BUNDLED_DYNAMIC_ASSET_MISSING`, `FRAMEWORK_BUNDLED_DYNAMIC_ASSET_UNSAFE`, `FRAMEWORK_BUNDLED_RUNTIME_INVALID`, `FRAMEWORK_BUNDLED_RUNTIME_MISSING`, `FRAMEWORK_BUNDLED_RUNTIME_UNSAFE`, `FRAMEWORK_PACKAGE_ARCHIVE_ENTRY_FORBIDDEN`, `FRAMEWORK_PACKAGE_ARCHIVE_HASH_MISMATCH`, `FRAMEWORK_PACKAGE_ARCHIVE_UNREADABLE`, `FRAMEWORK_PACKAGE_ASSET_HASH_MISMATCH`, `FRAMEWORK_PACKAGE_ASSET_MISSING`, `FRAMEWORK_PACKAGE_ASSET_NOT_PROJECTED`, `FRAMEWORK_PACKAGE_ASSET_PUBLICATION_FAILED`, `FRAMEWORK_PACKAGE_ASSET_UNSAFE`, `FRAMEWORK_PACKAGE_FILE_HASH_MISMATCH`, `FRAMEWORK_PACKAGE_FILE_MISSING`, `FRAMEWORK_PACKAGE_FILE_NOT_IN_RECEIPT`, `FRAMEWORK_PACKAGE_OUTPUT_MISSING`, `FRAMEWORK_PACKAGE_OUTPUT_SYMLINK_FORBIDDEN`, `FRAMEWORK_PACKAGE_RECEIPT_INVALID`, `FRAMEWORK_PACKAGE_RECEIPT_MANIFEST_MISMATCH`, `FRAMEWORK_PACKAGE_RECEIPT_RELEASE_MISSING`, `FRAMEWORK_PACKAGE_RECEIPT_REQUIRED_FILE_UNLISTED`, `FRAMEWORK_PACKAGE_RECEIPT_SCHEMA_UNSUPPORTED`, `FRAMEWORK_PACKAGE_RECEIPT_UNREADABLE` |
| El archivo de bloqueo enumera todos los archivos publicados y los describe de forma coherente. | `FRAMEWORK_ASSET_NOT_PROJECTED`, `FRAMEWORK_ASSET_PATH_INVALID`, `FRAMEWORK_ASSET_PROJECTION_FILE_INVALID`, `FRAMEWORK_ASSET_PROJECTION_INVALID`, `FRAMEWORK_ASSET_PUBLICATION_FAILED`, `FRAMEWORK_DYNAMIC_ASSET_NOT_PROJECTED`, `FRAMEWORK_DYNAMIC_ASSET_PROJECTION_FILE_INVALID`, `FRAMEWORK_DYNAMIC_ASSET_PROJECTION_INVALID`, `FRAMEWORK_DYNAMIC_ASSET_PUBLICATION_FAILED`, `FRAMEWORK_NONCLAIMS_INVALID`, `FRAMEWORK_PACKAGE_PROJECTIONS_INVALID`, `FRAMEWORK_PACKAGE_PROJECTION_FILE_INVALID`, `FRAMEWORK_PACKAGE_PROJECTION_INVALID`, `FRAMEWORK_PACKAGE_PROJECTION_UNSUPPORTED`, `FRAMEWORK_PORTABLE_ASSET_ENCODING_INVALID`, `FRAMEWORK_PORTABLE_ASSET_HASH_INVALID`, `FRAMEWORK_PORTABLE_ASSET_HASH_MISMATCH`, `FRAMEWORK_PORTABLE_ASSET_MISSING`, `FRAMEWORK_PORTABLE_ASSET_PROJECTION_COLLISION`, `FRAMEWORK_PORTABLE_ASSET_PROJECTION_INVALID`, `FRAMEWORK_PORTABLE_ASSET_PROJECTION_PATH_INVALID`, `FRAMEWORK_PORTABLE_ASSET_UNSAFE`, `FRAMEWORK_RUNTIME_ASSET_HASH_MISMATCH`, `FRAMEWORK_RUNTIME_ASSET_MISSING`, `FRAMEWORK_RUNTIME_ASSET_NOT_PROJECTED`, `FRAMEWORK_RUNTIME_ASSET_UNSAFE`, `FRAMEWORK_RUNTIME_COMPONENT_MISSING`, `FRAMEWORK_RUNTIME_DEPENDENCY_INVALID`, `FRAMEWORK_RUNTIME_LOCK_INVALID`, `FRAMEWORK_RUNTIME_LOCK_V2_INVALID`, `FRAMEWORK_RUNTIME_MANIFEST_FILE_INVALID`, `FRAMEWORK_RUNTIME_MANIFEST_HASH_MISMATCH`, `FRAMEWORK_RUNTIME_MANIFEST_INVALID`, `FRAMEWORK_RUNTIME_MANIFEST_MISSING`, `FRAMEWORK_RUNTIME_MANIFEST_NOT_PROJECTED`, `FRAMEWORK_RUNTIME_MANIFEST_UNSAFE`, `FRAMEWORK_RUNTIME_PACKET_HASH_MISMATCH`, `FRAMEWORK_RUNTIME_PROJECTION_INVALID` |
| Descripciones de los componentes de SIMAI Framework y reglas para utilizarlos en Docara. | `FRAMEWORK_CONSTRAINTS_INVALID`, `FRAMEWORK_CONSTRAINT_COMBINATION_INVALID`, `FRAMEWORK_CONSTRAINT_REQUIREMENT_INVALID`, `FRAMEWORK_CONSUMER_POLICY_ASSET_NOT_OMITTED`, `FRAMEWORK_CONSUMER_POLICY_INVALID`, `FRAMEWORK_CONSUMER_POLICY_MISSING`, `FRAMEWORK_CONSUMER_POLICY_WIDENS_MANIFEST`, `FRAMEWORK_CRITICAL_ASSET_UNACCOUNTED`, `FRAMEWORK_EXAMPLE_PROPS_MISSING`, `FRAMEWORK_GATEWAY_CALL_INVALID`, `FRAMEWORK_MANIFEST_ATLAS_INVALID`, `FRAMEWORK_MANIFEST_COMPONENT_ASSET_MISSING`, `FRAMEWORK_MANIFEST_CONSTRAINT_INVALID`, `FRAMEWORK_MANIFEST_CONTROL_INVALID`, `FRAMEWORK_MANIFEST_HASH_MISMATCH`, `FRAMEWORK_MANIFEST_INVALID`, `FRAMEWORK_MANIFEST_JSON_INVALID`, `FRAMEWORK_MANIFEST_LOCKS_INVALID`, `FRAMEWORK_MANIFEST_LOCK_INVALID`, `FRAMEWORK_MANIFEST_MISSING`, `FRAMEWORK_MANIFEST_PROP_PATTERN_INVALID`, `FRAMEWORK_MANIFEST_PROP_SCHEMA_INVALID`, `FRAMEWORK_MANIFEST_PROP_TYPE_UNSUPPORTED`, `FRAMEWORK_MANIFEST_PROVIDER_MISMATCH`, `FRAMEWORK_MANIFEST_READINESS_NOT_ADMITTED`, `FRAMEWORK_MANIFEST_SOURCE_UNSAFE`, `FRAMEWORK_PRESET_CONTRACT_INVALID`, `FRAMEWORK_PROPS_SCHEMA_INVALID`, `FRAMEWORK_RENDER_MANIFEST_INVALID` |
| Componentes Smart de SIMAI Framework fijados para Docara. | `SMART_FRAMEWORK_ARTIFACT_CONSTRAINT_INVALID`, `SMART_FRAMEWORK_ARTIFACT_CONTRACT_MISMATCH`, `SMART_FRAMEWORK_ARTIFACT_DEPENDENCY_INVALID`, `SMART_FRAMEWORK_ARTIFACT_DUPLICATE`, `SMART_FRAMEWORK_ARTIFACT_FILE_LOCK_INVALID`, `SMART_FRAMEWORK_ARTIFACT_HASH_MISMATCH`, `SMART_FRAMEWORK_ARTIFACT_LOCK_INVALID`, `SMART_FRAMEWORK_ARTIFACT_LOCK_ORDER_INVALID`, `SMART_FRAMEWORK_ARTIFACT_NOT_LOCKED`, `SMART_FRAMEWORK_ARTIFACT_PATH_UNSAFE`, `SMART_FRAMEWORK_ARTIFACT_TREE_MISMATCH`, `SMART_FRAMEWORK_PACKET_LOCK_INVALID`, `SMART_FRAMEWORK_PACKET_NOT_LOCKED`, `SMART_FRAMEWORK_PORTABLE_LOCK_CONTRACT_INVALID`, `SMART_FRAMEWORK_PORTABLE_LOCK_INVALID`, `SMART_FRAMEWORK_PORTABLE_LOCK_MISSING`, `SMART_FRAMEWORK_REVISION_IMMUTABLE_REQUIRED`, `SMART_FRAMEWORK_RUNTIME_ASSET_LOCK_INVALID`, `SMART_FRAMEWORK_RUNTIME_ASSET_MISMATCH` |
| Iconos y fuentes | `FRAMEWORK_ICON_ASSET_HASH_MISMATCH`, `FRAMEWORK_ICON_ASSET_INVALID`, `FRAMEWORK_ICON_ASSET_MISSING`, `FRAMEWORK_ICON_ASSET_NOT_PROJECTED`, `FRAMEWORK_ICON_ASSET_UNSAFE`, `FRAMEWORK_ICON_CATALOG_FONT_SIZE_MISMATCH`, `FRAMEWORK_ICON_CATALOG_INDEX_HASH_MISMATCH`, `FRAMEWORK_ICON_CATALOG_INDEX_INVALID`, `FRAMEWORK_ICON_CATALOG_MANIFEST_HASH_MISMATCH`, `FRAMEWORK_ICON_CATALOG_MANIFEST_INVALID`, `FRAMEWORK_ICON_PACKET_HASH_MISMATCH`, `FRAMEWORK_ICON_PRELOAD_MISSING`, `FRAMEWORK_ICON_PROJECTION_INVALID`, `FRAMEWORK_ICON_SUBSET_CSS_HASH_MISMATCH`, `FRAMEWORK_ICON_SUBSET_FONT_SIZE_MISMATCH`, `FRAMEWORK_ICON_SUBSET_MANIFEST_HASH_MISMATCH`, `FRAMEWORK_ICON_SUBSET_MANIFEST_INVALID`, `FRAMEWORK_TYPOGRAPHY_ASSET_HASH_MISMATCH`, `FRAMEWORK_TYPOGRAPHY_ASSET_INVALID`, `FRAMEWORK_TYPOGRAPHY_ASSET_MISSING`, `FRAMEWORK_TYPOGRAPHY_ASSET_NOT_PROJECTED`, `FRAMEWORK_TYPOGRAPHY_ASSET_UNSAFE`, `FRAMEWORK_TYPOGRAPHY_PRELOAD_MISSING`, `FRAMEWORK_TYPOGRAPHY_PROJECTION_INVALID`, `FRAMEWORK_TYPOGRAPHY_PUBLIC_PATH_INVALID` |
| Plan de carga de estilos y scripts de las páginas. | `FRAMEWORK_ASSET_BASE_INVALID`, `FRAMEWORK_ASSET_PLAN_HTML_ENCODING_INVALID`, `FRAMEWORK_ASSET_PLAN_HTML_INVALID`, `FRAMEWORK_ASSET_PROJECTION_CLOSURE_MISMATCH`, `FRAMEWORK_ASSET_SOURCE_REVISION_REQUIRED`, `FRAMEWORK_COMPONENT_TAG_INVALID`, `FRAMEWORK_EXPLICIT_REQUIREMENT_INVALID`, `FRAMEWORK_EXPLICIT_REQUIREMENT_UNKNOWN`, `FRAMEWORK_RULE_REGISTRY_ENTRY_INVALID`, `FRAMEWORK_RULE_REGISTRY_INVALID`, `FRAMEWORK_RULE_REGISTRY_REGEX_INVALID`, `FRAMEWORK_RULE_REGISTRY_TAGS_INVALID`, `FRAMEWORK_RULE_REGISTRY_TAG_CONFLICT`, `FRAMEWORK_RULE_REGISTRY_TAG_INVALID`, `FRAMEWORK_RULE_REGISTRY_TYPE_INVALID`, `FRAMEWORK_RUNTIME_DEPENDENCY_MISSING`, `FRAMEWORK_RUNTIME_FONT_PRELOAD_INVALID`, `FRAMEWORK_RUNTIME_PUBLIC_PATH_INVALID`, `FRAMEWORK_SHELL_CSS_ENCODING_INVALID`, `FRAMEWORK_SHELL_CSS_INVALID`, `FRAMEWORK_SHELL_CSS_ORDER_INVALID`, `FRAMEWORK_SHELL_CSS_URL_EXTERNAL`, `FRAMEWORK_SHELL_CSS_URL_INVALID`, `FRAMEWORK_SHELL_CSS_URL_TRAVERSAL`, `FRAMEWORK_SHELL_CSS_URL_UNSUPPORTED`, `FRAMEWORK_SHELL_PRELOAD_METADATA_INVALID`, `FRAMEWORK_SHELL_PUBLIC_PATH_INVALID`, `FRAMEWORK_SMART_ASSET_PATH_INVALID`, `FRAMEWORK_UI_ASSET_PATH_INVALID` |

## Véase también

- [Archivo de bloqueo de SIMAI Framework](/es/reference/framework-lock/).
- [Actualización](/es/build/update/).
- [Códigos de error](/es/reference/errors/)
