---
description: "Códigos de error al compilar. Consulta las causas y soluciones para los problemas con la raíz del proyecto, las rutas, la herencia de configuración, la compilación de una sola página y el directorio de salida."
tags: [error, compilación, build, page, ruta, directorio-de-salida]
---

# Errores de compilación

Estos errores ocurren cuando Docara lee el proyecto y registra el resultado: los comandos `build`, `serve` y la reconstrucción de una página individual `build --page`. Los errores en el texto de las páginas se describen por separado en el apartado [«Errores de páginas y Markdown»](/es/reference/errors/content/).

## Raíz del proyecto y rutas

La raíz del proyecto es el directorio que contiene el archivo `docara.json`. Todos los caminos en las configuraciones se escriben respecto a este directorio.

| Código | Causa y solución |
| --- | --- |
| `ROOT_NOT_FOUND`, `PORTABLE_ROOT_INVALID` | No se encuentra el directorio del proyecto o no se puede leer. **Cómo resolverlo:** Ejecuta el comando desde el directorio que contiene el archivo `docara.json` o especifique la ruta hacia él. |
| `ROOT_PATH_INVALID` | La ruta al proyecto está vacía o contiene `..`. **Cómo resolverlo:** Indica la ruta a la carpeta del proyecto sin niveles superiores. |
| `ABSOLUTE_PATH_FORBIDDEN` | En las configuraciones se especifica una ruta absoluta, por ejemplo `/Users/…/content`. **Cómo resolverlo:** Escribe la ruta relativa al origen del proyecto: `content/ru`. |
| `RELATIVE_PATH_INVALID` | El camino en las configuraciones está vacío o contiene una barra invertida `\`. **Cómo resolverlo:** Escribe el camino usando `/`: `content/ru`. |
| `PORTABLE_FILE_READ_FAILED` | El archivo de la página no se puede leer. **Cómo resolverlo:** Asegúrate de que el archivo exista y sea accesible para la lectura. |

## Capas de configuración

Docara combina los ajustes de `docara.json`, `section.json` y `<página>.page.json`. Consulta cómo restablecer un grupo en [Sitio, sección y página](/es/settings/levels-and-inheritance/#orden-de-herencia).

| Código | Causa y solución |
| --- | --- |
| `CONFIGURATION_ROOT_INVALID` | El archivo de configuración no es un objeto JSON, por ejemplo, un array o una cadena. **Cómo resolverlo:** Empieza el archivo con `{` y finalícelo con `}`. |
| `RESET_DIRECTIVE_INVALID` | El valor de `$reset` es distinto de `true` o hay claves adicionales junto a `$value`. **Cómo resolverlo:** Escribe `{"$reset": true}` o `{"$reset": true, "$value": {…}}` sin otras claves. |

## Recompilación de una sola página

`docara build --page /es/seccion/pagina/` recompila una página sobre la base de una compilación completa previa. Si esta ha quedado obsoleta o han cambiado datos que afectan a otras páginas, el comando se detiene para evitar que quede publicada una mezcla de estados.

| Código | Causa y solución |
| --- | --- |
| `PORTABLE_PAGE_SELECTOR_INVALID` | La dirección indicada no es una ruta pública válida. **Cómo resolverlo:** Escribe la ruta con una `/` al principio y al final, por ejemplo, `/es/components/inline/badge/`. |
| `PORTABLE_PAGE_NOT_FOUND` | En la última compilación completa no hay una página con ese enlace — por ejemplo, porque se ha añadido o renombrado recientemente. **Cómo resolverlo:** Realiza una compilación completa. |
| `PORTABLE_INCREMENTAL_BUILD_PURPOSE_CHANGED` | La compilación finalizada fue creada para un entorno diferente. **Cómo resolverlo:** Ejecuta una compilación completa para el entorno deseado, a continuación, vuelve a compilar las páginas. |
| `PORTABLE_INCREMENTAL_ENGINE_CHANGED` | Después de una compilación completa, Docara o sus dependencias han sido actualizadas. **Cómo resolverlo:** Realiza una compilación completa. |
| `PORTABLE_INCREMENTAL_THEME_CHANGED` | Después de una compilación completa, cambió el tema del sitio. **Cómo resolverlo:** Realiza una compilación completa. |
| `PORTABLE_INCREMENTAL_EXAMPLE_CHANGED` | Un ejemplo compartido del directorio `examples/` ha cambiado y podría aparecer en otras páginas. **Cómo resolverlo:** Ejecuta una compilación completa. |
| `PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE`, `PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID` | La última compilación tiene datos de página incompletos o la página ha cambiado de dirección. **Cómo resolverlo:** Ejecuta una compilación completa. |
| `PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID`, `PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID`, `PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID`, `PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID`, `PORTABLE_INCREMENTAL_FRAMEWORK_ASSET_BASE_INVALID`, `PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID`, `PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID` | Faltan datos compartidos del sitio o están dañados: el catálogo de componentes, los enlaces entrantes, la búsqueda o los ejemplos. Suele ocurrir con una compilación antigua o interrumpida. **Cómo resolverlo:** Ejecuta una compilación completa. |
| `PORTABLE_INCREMENTAL_BASE_COPY_FAILED` | No se pudo copiar la compilación a la carpeta temporal. **Cómo resolverlo:** Comprueba el espacio en el disco y los permisos de la carpeta de compilación, luego intente nuevamente. |

## Archivos y direcciones resultantes

| Código | Causa y solución |
| --- | --- |
| `PORTABLE_ASSET_OUTPUT_COLLISION` | Un archivo de contenido ocupa la ruta reservada a un archivo de Docara, por ejemplo en `_docara/`, o coincide con una página. **Cómo resolverlo:** Renómbralo o muévelo a `assets/`. |
| `PORTABLE_ASSET_SOURCE_COLLISION` | La página utiliza un archivo del directorio raíz `assets/` y hay otro archivo del idioma que produce la misma URL con contenido distinto. **Cómo resolverlo:** Cambia el nombre de uno de los archivos. |
| `PORTABLE_LOCAL_ASSET_RECEIPT_UNSAFE` | El archivo al que enlaza la página en `/assets/` no existe o es un enlace simbólico o físico. **Cómo resolverlo:** Coloca un archivo normal en `assets/` y vuelve a compilar. |
| `PORTABLE_BUILD_LOCALE_MISMATCH` | La página se encuentra en el directorio de un idioma, mientras que la compilación se realiza para otro. **Cómo resolverlo:** Revisa el `content_root` de los idiomas en `docara.json` y coloque la página en el directorio correspondiente al idioma. |

## Escritura y sustitución del directorio de compilación

Docara compila el sitio en una carpeta temporal y reemplaza el resultado anterior solo cuando la nueva compilación está lista. Si el reemplazo no se realiza correctamente, la compilación anterior se vuelve a colocar en su lugar.

| Código | Causa y solución |
| --- | --- |
| `DESTINATION_OUTSIDE_SITE_FORBIDDEN` | El directorio de compilación queda fuera del proyecto o no se llama `build` ni `build_*`. **Cómo resolverlo:** Compila en `build_<entorno>` dentro del proyecto. |
| `DESTINATION_SYMLINK_FORBIDDEN` | El directorio de compilación es un enlace simbólico. **Cómo resolverlo:** Sustituye el enlace por una carpeta normal; para publicar en otro lugar, copie la compilación lista. |
| `DESTINATION_INPUT_OVERLAP_FORBIDDEN` | El directorio de compilación coincide con los directorios originales o está anidado dentro de ellos, por ejemplo en `content/`. **Cómo resolverlo:** Elige un directorio separado `build_<entorno>`. |
| `DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN` | El directorio de compilación o el de sus registros es un enlace simbólico. **Cómo resolverlo:** Sustitúyelo por un directorio normal. Si necesitas publicar en otra ubicación, copia allí la compilación terminada. |
| `DESTINATION_ROLLBACK_PREPARE_FAILED`, `DESTINATION_PROMOTION_FAILED` | No se pudo instalar la nueva compilación en lugar de la anterior; la compilación anterior se ha restablecido. **Cómo resolverlo:** Comprueba los permisos de la carpeta y cierre las aplicaciones que estén usando sus archivos, luego intente nuevamente. |
| `DESTINATION_PROMOTION_AND_RESTORE_FAILED` | No se pudo instalar la nueva compilación ni devolver la versión anterior. **Cómo resolverlo:** Ejecuta nuevamente una compilación completa; antes de hacerlo, no publique el catálogo de compilación. |
| `DESTINATION_ROLLBACK_CLEANUP_FAILED` | La compilación ha terminado, pero no se ha podido eliminar la copia temporal de la anterior. **Cómo resolverlo:** Elimina manualmente `<directorio-de-salida>.docara-rollback` o `<directorio-de-salida>.docara.rollback` junto al directorio de compilación. |
| `DESTINATION_CANDIDATE_INVALID` | La carpeta temporal de la nueva compilación desapareció o no contiene registros. **Cómo resolverlo:** Repite la compilación; no inicie dos compilaciones del mismo proyecto al mismo tiempo. |
| `PORTABLE_BUILD_IN_PROGRESS` | En el mismo directorio de compilación se está ejecutando otra compilación: por ejemplo, `serve` y `build` se ejecutan al mismo tiempo. La segunda compilación se detiene inmediatamente y no realiza cambios. **Cómo resolverlo:** Espera hasta que finalice la primera compilación y vuelve a ejecutar la segunda. No es necesario eliminar el archivo `<directorio-de-salida>.docara-lock` junto al directorio de compilación. |
| `PORTABLE_BUILD_LOCK_FAILED` | No se pudo abrir el archivo `<directorio-de-salida>.docara-lock`, que indica la compilación en curso. **Cómo resolverlo:** Verifica los permisos de escritura en el directorio del proyecto, a continuación, intente nuevamente. |
| `BUILD_PURPOSE_UNSUPPORTED` | `verify-static` verifica la compilación realizada sin destino a publicación, por ejemplo mediante el comando `serve`. **Cómo resolverlo:** Compila el sitio con el comando `docara build production` y verifique esta compilación. |
| `PORTABLE_DIAGNOSTIC_WRITE_FAILED`, `PORTABLE_PERFORMANCE_RECEIPT_WRITE_FAILED` | No se pudo registrar el informe de compilación. **Cómo resolverlo:** Comprueba el espacio en el disco y los permisos de escritura, luego intente nuevamente. |
| `PORTABLE_PERFORMANCE_HTML_INVALID`, `PORTABLE_PERFORMANCE_PAGE_INVALID`, `PORTABLE_PERFORMANCE_PAGE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_OUTSIDE_BASE`, `PORTABLE_PERFORMANCE_RESOURCE_TRAVERSAL`, `PORTABLE_PERFORMANCE_RESOURCE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_URL_INVALID`, `PORTABLE_VENDOR_SELECTION_INPUT_INVALID` | El informe de peso de las páginas no puede analizar una página o un archivo enlazado porque ha desaparecido, queda fuera de `base_url` o ahora es un enlace. **Cómo resolverlo:** Revisa `base_url` en `docara.json` y las referencias a archivos en las plantillas del proyecto. Ejecuta después una compilación completa. |

## Véase también

- [Códigos de error](/es/reference/errors/)
- [Comandos](/es/reference/cli/)
- [Sitio, sección y página](/es/settings/levels-and-inheritance/)
