---
description: "Errores de configuración del sitio y sus soluciones: redirecciones, idiomas, lang.json, búsqueda, efectos, página 404, dirección, tema, marca y portal."
---

# Errores de configuración del sitio

Estos errores afectan a `docara.json`, `redirects.json`, `lang.json` y a opciones que se aplican a todo el sitio. Consulta los campos en la [referencia de configuración del sitio](/es/reference/docara-json/).

## Redirecciones

El campo `redirects_file` indica el archivo de redirecciones, normalmente `redirects.json`. Cada entrada tiene la forma `{"from": "ruta/anterior", "to": "ruta/nueva"}`, sin `/` inicial. Consulta [Redirecciones](/es/authoring/redirects/).

| Código | Causa y solución |
| --- | --- |
| `PORTABLE_REDIRECT_SOURCE_INVALID` | La ruta de `redirects_file` es absoluta o contiene `..`. **Cómo resolverlo:** Indica un archivo dentro del proyecto, como `redirects.json`. |
| `PORTABLE_REDIRECT_SOURCE_UNSAFE`, `PORTABLE_REDIRECT_SOURCE_READ_FAILED` | El archivo no existe o no se puede leer. **Cómo resolverlo:** Comprueba el nombre y los permisos de lectura. |
| `PORTABLE_REDIRECT_SOURCE_SYMLINK_FORBIDDEN` | La ruta al archivo atraviesa un enlace simbólico. **Cómo resolverlo:** Sustituye el enlace por el archivo real. |
| `PORTABLE_REDIRECT_JSON_INVALID` | El JSON del archivo no es válido. **Cómo resolverlo:** Corrige la sintaxis. |
| `PORTABLE_REDIRECT_DOCUMENT_INVALID` | El contenido del archivo no es un objeto. **Cómo resolverlo:** Utiliza la estructura `{"schema": "docara.redirects.v1", "version": 1, "redirects": [...]}`. |
| `PORTABLE_REDIRECT_RECORD_INVALID` | Una entrada de `redirects` no es un objeto. **Cómo resolverlo:** Escribe cada entrada como `{"from": "...", "to": "..."}`. |
| `PORTABLE_REDIRECT_SOURCE_DUPLICATED` | La misma dirección antigua aparece dos veces. **Cómo resolverlo:** Conserva una sola entrada. |
| `PORTABLE_REDIRECT_CHAIN_FORBIDDEN` | Una redirección apunta a sí misma o a otra redirección. **Cómo resolverlo:** Haz que cada redirección apunte directamente a su página de destino. |
| `PORTABLE_REDIRECT_TARGET_NOT_FOUND` | La dirección nueva no corresponde a ninguna página del sitio. **Cómo resolverlo:** Indica la dirección de una página existente, por ejemplo, `es/start/quick-start`. Incluye el prefijo del idioma si está configurado. |
| `PORTABLE_REDIRECT_TARGET_IDENTITY_INVALID` | La dirección de destino se parece a la de una página pero no coincide exactamente. **Cómo resolverlo:** Copia la dirección de la página compilada sin la `/` inicial ni final. |
| `PORTABLE_REDIRECT_PAGE_COLLISION` | Todavía hay una página en la dirección antigua. **Cómo resolverlo:** Retira o renombra la página antigua, o elimina la redirección. |
| `PORTABLE_REDIRECT_ASSET_COLLISION` | La dirección antigua está ocupada por un archivo de `assets/` o del contenido. **Cómo resolverlo:** Elige otra dirección o mueve el archivo. |
| `PORTABLE_REDIRECT_PUBLICATION_FAILED`, `PORTABLE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | No se ha podido escribir la página de redirección. **Cómo resolverlo:** Comprueba el espacio en disco y los permisos del directorio de salida, y vuelve a compilar. |
| `PORTABLE_REDIRECT_PAGE_IDENTITY_INVALID` | Error interno de compilación: aún no se conocen las direcciones exactas de las páginas al generar las redirecciones. **Cómo resolverlo:** Ejecuta una compilación completa. Si el error se repite, comunícalo en el repositorio de Docara. |

## Idiomas

Los idiomas se declaran en `locales` y sus rutas en `locale_routing`. Consulta [Idiomas y rutas](/es/authoring/multilingual-site/).

| Código | Causa y solución |
| --- | --- |
| `LOCALE_TAG_INVALID` | El código de idioma no es válido. **Cómo resolverlo:** Utiliza una etiqueta BCP 47 como `ru`, `en` o `fr-CA`. |
| `LOCALE_REGISTRY_EMPTY` | El objeto `locales` está vacío. **Cómo resolverlo:** Añade al menos un idioma. |
| `LOCALE_DEFINITION_INVALID` | La descripción del idioma no es un objeto. **Cómo resolverlo:** Define un objeto con `label`, `direction` y `content_root`. |
| `LOCALE_NOT_CONFIGURED` | Una página o un comando hace referencia a un idioma que no figura en `locales`. **Cómo resolverlo:** Añade el idioma a `locales` o corrige su código. |
| `LOCALE_DUPLICATE` | Se ha declarado dos veces el mismo idioma con distinta capitalización, por ejemplo, `en-us` y `en-US`. **Cómo resolverlo:** Conserva una sola clave. |
| `LOCALE_DIRECTION_INVALID` | El valor de `direction` es distinto de `ltr` y `rtl`. **Cómo resolverlo:** Utiliza `ltr` o `rtl`. |
| `LOCALE_CONTENT_ROOT_INVALID` | El `content_root` del idioma está vacío. **Cómo resolverlo:** Indica un directorio, por ejemplo, `content/es`. |
| `LOCALE_CONTENT_ROOT_OVERLAP` | Los directorios de dos idiomas están anidados. **Cómo resolverlo:** Asigna a cada uno un directorio independiente, por ejemplo, `content/es` y `content/en`. |
| `LOCALE_PUBLIC_PREFIX_INVALID` | El prefijo de la URL contiene caracteres no permitidos. **Cómo resolverlo:** Utiliza letras latinas minúsculas, dígitos y guiones. |
| `LOCALE_PUBLIC_PREFIX_DUPLICATE` | Dos idiomas tienen el mismo prefijo. **Cómo resolverlo:** Asigna un prefijo distinto a cada uno. |
| `LOCALE_FALLBACK_INVALID` | El idioma de respaldo no es una cadena. **Cómo resolverlo:** Escribe los códigos como cadenas, por ejemplo, `["en"]`. |
| `LOCALE_FALLBACK_DUPLICATE` | Un idioma de respaldo aparece dos veces. **Cómo resolverlo:** Retira la entrada duplicada. |
| `LOCALE_FALLBACK_NOT_CONFIGURED` | El idioma de respaldo no figura en `locales`. **Cómo resolverlo:** Añádelo a `locales` o retíralo de `fallbacks`. |
| `LOCALE_FALLBACK_CYCLE` | Los idiomas de respaldo forman un ciclo, por ejemplo, `ru` → `en` → `ru`. **Cómo resolverlo:** Rompe el ciclo dejando vacío `fallbacks` en uno de los idiomas. |
| `DEFAULT_LOCALE_NOT_CONFIGURED` | El valor de `default_locale` no figura en `locales`. **Cómo resolverlo:** Añade ese idioma a `locales` o corrige `default_locale`. |
| `DEFAULT_LOCALE_NOT_PUBLISHED` | El idioma predeterminado tiene un `state` distinto de `published`. **Cómo resolverlo:** Publica el idioma predeterminado o elige como predeterminado un idioma publicado. |
| `AUTHORING_LOCALE_NOT_CONFIGURED` | El valor de `authoring_locale` no figura en `locales`. **Cómo resolverlo:** Añade ese idioma a `locales` o corrige `authoring_locale`. |
| `LOCALE_STATE_INVALID` | El `state` de un idioma no es `planned`, `in_progress` ni `published`. **Cómo resolverlo:** Utiliza uno de estos valores. |
| `DEFAULT_LOCALE_MUST_BE_UNPREFIXED` | Con `strategy: default_unprefixed`, el idioma principal tiene un prefijo. Si no se especifica `public_prefix`, el código de idioma se utiliza como prefijo. **Cómo resolverlo:** Indica `"public_prefix": ""` en el idioma principal. |
| `DEFAULT_LOCALE_ROOT_COLLISION` | Se ha configurado `root: default_locale`, pero el idioma principal no se abre en la raíz. **Cómo resolverlo:** Indica `"public_prefix": ""` para el idioma principal o utiliza `root: redirect`. |
| `LOCALE_PREFIX_REQUIRED` | Con `strategy: prefixed`, hay un idioma sin prefijo. **Cómo resolverlo:** Define `public_prefix` para todos los idiomas. |
| `LOCALE_ROOT_REDIRECT_REQUIRED` | Con `strategy: prefixed`, falta `root: redirect`. **Cómo resolverlo:** Indica `"root": "redirect"`. |
| `LOCALE_ROOT_REDIRECT_TARGET_INVALID` | Se ha configurado `root: redirect`, pero el prefijo del idioma principal está vacío. **Cómo resolverlo:** Asigna un prefijo al idioma principal. |
| `LOCALE_ROUTING_INVALID`, `LOCALE_ROUTING_STRATEGY_INVALID`, `LOCALE_ROOT_ROUTE_INVALID` | El valor de `locale_routing` no es un objeto o contiene un valor desconocido. **Cómo resolverlo:** Comprueba los campos en la [referencia de configuración](/es/reference/docara-json/#idiomas-y-traducciones). |
| `LEGACY_LOCALE_REDIRECT_COLLISION` | La dirección antigua sin prefijo que se quiere redirigir está ocupada por una página. **Cómo resolverlo:** Cambia el nombre de la página o desactiva `legacy_unprefixed_redirects`. |
| `LEGACY_UNPREFIXED_REDIRECTS_REQUIRE_PREFIXED_ROUTING` | Se ha activado `legacy_unprefixed_redirects: true` sin `strategy: prefixed`. **Cómo resolverlo:** Activa estas redirecciones solo con `prefixed` o elimina el campo. |
| `LOCALE_MISSING_PAGE_POLICY_INVALID` | El valor de `locales.missing_page_policy` es distinto de `skip`, `error`, `redirect` y `source`. **Cómo resolverlo:** Utiliza uno de estos valores. |
| `LOCALE_PAGE_MISSING` | Falta una página en un idioma y `missing_page_policy` tiene el valor `error`. El mensaje indica la ruta esperada. **Cómo resolverlo:** Crea la página en esa ruta o configura `missing_page_policy: skip`. |
| `PAGE_OUTSIDE_LOCALE_CONTENT_ROOTS` | La página está fuera de los directorios de todos los idiomas. **Cómo resolverlo:** Muévela al directorio de su idioma. |
| `PAGE_LOCALE_CONTENT_ROOT_MISMATCH` | La opción `locale` de la página o de la sección no coincide con el idioma del directorio. **Cómo resolverlo:** Corrige `locale` o elimina el campo. |
| `PORTABLE_LOCALE_CONTENT_EMPTY` | El directorio del idioma no contiene páginas Markdown. **Cómo resolverlo:** Añade páginas o elimina el idioma de `locales`. |
| `LOCALE_CANONICAL_URL_MISMATCH` | La dirección de la página no corresponde a su idioma. Suele deberse a otro error en la configuración de idiomas. **Cómo resolverlo:** Comprueba `public_prefix` y `content_root` de los idiomas. |
| `LOCALE_REDIRECT_OUTPUT_DUPLICATE`, `LOCALE_REDIRECT_PUBLICATION_FAILED`, `LOCALE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | No se han podido escribir las redirecciones entre idiomas por una colisión de rutas o un error de escritura. **Cómo resolverlo:** Comprueba que las rutas de los idiomas no coincidan con las de páginas y vuelve a compilar. |

## Textos de interfaz (`lang.json`)

Consulta la lista de claves y valores de referencia en [Textos de interfaz en lang.json](/es/reference/lang-json/#todos-los-textos-de-interfaz).

| Código | Causa y solución |
| --- | --- |
| `MESSAGE_NOT_FOUND` | Falta un texto obligatorio en el `lang.json` del idioma y en sus idiomas de respaldo. El mensaje indica la clave, por ejemplo, `search.placeholder`. **Cómo resolverlo:** Añade el texto a `lang.json` o indica en `fallbacks` un idioma que lo contenga. |
| `MESSAGE_ID_INVALID`, `MESSAGE_PARAMETER_INVALID` | Error interno al solicitar un texto. **Cómo resolverlo:** Comunícalo en el repositorio de Docara. |
| `CONTENT_LANGUAGE_INVALID` | El archivo `lang.json` contiene JSON no válido o su raíz no es un objeto. **Cómo resolverlo:** Corrige la sintaxis. |
| `CONTENT_LANGUAGE_SOURCE_INVALID` | `lang.json` es un enlace simbólico o está fuera del directorio del idioma. **Cómo resolverlo:** Utiliza un archivo real en `content/<idioma>/lang.json`. |
| `TARGET_LANG_NAMESPACE_FORBIDDEN` | El archivo `lang.json` incluye un grupo desconocido, como `pages`. **Cómo resolverlo:** Conserva solo los grupos de interfaz enumerados en [Textos de interfaz en lang.json](/es/reference/lang-json/). |
| `TARGET_LANG_VALUE_INVALID` | El texto está vacío, supera los 280 caracteres, ocupa varias líneas o contiene HTML. **Cómo resolverlo:** Utiliza una sola línea de texto, con contenido y sin etiquetas, dentro del límite. |
| `READER_PREFERENCES_COPY_MISSING` | Falta la etiqueta de un ajuste en el panel de lectura. **Cómo resolverlo:** Añade los textos del grupo `reader` a `lang.json` o a un idioma de respaldo. |

## Traducciones

Los comandos `docara translations` y la compilación emiten estos códigos cuando está activo `translation_tracking`.

| Código | Causa y solución |
| --- | --- |
| `TRANSLATION_TRACKING_DISABLED` | El seguimiento de traducciones está desactivado. **Cómo resolverlo:** Activa `translation_tracking.enabled` en `docara.json`. |
| `TRANSLATION_CONFIG_INVALID` | No se puede leer `docara.json` como JSON. **Cómo resolverlo:** Corrige la sintaxis. |
| `TRANSLATION_PROJECT_ROOT_INVALID` | El comando se ha ejecutado fuera del directorio del proyecto o el directorio es un enlace. **Cómo resolverlo:** Ejecútalo desde el directorio del sitio. |
| `TRANSLATION_KIND_INVALID` | El valor de `--kind` es distinto de `page` y `lang`. **Cómo resolverlo:** Indica `--kind=page` o `--kind=lang`. |
| `TRANSLATION_STATUS_FILTER_INVALID` | El filtro incluye un estado desconocido. **Cómo resolverlo:** Usa uno de los estados que muestra `docara translations status`. |
| `TRANSLATION_TARGET_LOCALE_INVALID` | El idioma de destino coincide con el del original. **Cómo resolverlo:** Indica otro idioma. |
| `TRANSLATION_SOURCE_LOCALE_CONFLICT` | `translation_tracking.source_locale` y `authoring_locale` indican idiomas distintos. **Cómo resolverlo:** Indica en ambos campos el idioma en el que se escriben las páginas. |
| `TRANSLATION_REVIEW_INVALID` | El nivel de revisión es distinto de `ai_verified` y `human_reviewed`. **Cómo resolverlo:** Indica uno de esos valores. |
| `TRANSLATION_ACCEPT_SELECTION_REQUIRED` | No se han seleccionado las traducciones que se van a aceptar. **Cómo resolverlo:** Indica claves, un prefijo de clave o un estado. |
| `TRANSLATION_ACCEPT_SELECTION_EMPTY` | La selección no contiene traducciones pendientes de revisión ni obsoletas. **Cómo resolverlo:** Revisa los criterios de selección. Es posible que las traducciones ya estén aceptadas. |
| `TRANSLATION_ACCEPT_TARGET_INVALID` | La clave no corresponde a ninguna traducción o resulta ambigua. **Cómo resolverlo:** Consulta la clave en el informe de `docara translations status`. |
| `TRANSLATION_EXCLUSION_REASON_REQUIRED` | Se excluye una traducción sin motivo. **Cómo resolverlo:** Indica el motivo. |
| `TRANSLATION_LOCK_PATH_INVALID` | El valor de `translation_tracking.lock_file` no es un nombre de archivo en la raíz del proyecto. **Cómo resolverlo:** Escribe un nombre de archivo, por ejemplo, `translations.lock.json`. |
| `TRANSLATION_LOCK_INVALID` | El archivo de traducciones aceptadas está dañado. **Cómo resolverlo:** Recupéralo del control de versiones. |
| `TRANSLATION_LOCK_SOURCE_LOCALE_MISMATCH` | El idioma original en el archivo de traducciones aceptadas difiere del declarado en `docara.json`. **Cómo resolverlo:** Restaura el valor anterior de `source_locale` o vuelve a aceptar las traducciones. |
| `TRANSLATION_LANG_INVALID`, `TRANSLATION_PAGE_SOURCE_INVALID` | El archivo `lang.json` o una página está fuera del proyecto o no está codificado en UTF-8. **Cómo resolverlo:** Guarda el archivo en UTF-8 dentro del directorio del idioma. |
| `TRANSLATION_GENERATED_REGION_INVALID` | Los marcadores de una parte generada están anidados o no forman pareja. **Cómo resolverlo:** Escribe `<!-- docara:generated -->` y `<!-- /docara:generated -->` por parejas y cada marcador en su propia línea. |
| `TRANSLATION_PLAN_ID_INVALID`, `TRANSLATION_PLAN_INVALID`, `TRANSLATION_PLAN_HASH_MISMATCH` | El identificador difiere del generado por `--dry-run` o el plan se ha modificado. **Cómo resolverlo:** Repite `--dry-run` y utiliza el identificador que devuelva. |
| `TRANSLATION_PLAN_STALE` | Los archivos han cambiado desde que se ejecutó `--dry-run`. **Cómo resolverlo:** Repite `--dry-run`. |
| `TRANSLATION_PLAN_PATH_UNSAFE`, `TRANSLATION_PLAN_WRITE_FAILED`, `TRANSLATION_WRITE_FAILED` | El comando no ha podido escribir el archivo porque el directorio es un enlace o faltan permisos. **Cómo resolverlo:** Comprueba los permisos del directorio del proyecto y de `.docara/`. |
| `TRANSLATION_WRITE_COLLISION` | El archivo de traducción ya existe. **Cómo resolverlo:** Elimina o renombra el archivo existente. |
| `TRANSLATION_GATE_REPORT_INVALID` | El modo `publish-current` está activo sin un informe de traducciones. **Cómo resolverlo:** Activa `translation_tracking.enabled`. |
| `TRANSLATION_DUPLICATE_KEY_BLOCKS_PUBLICATION` | Varias páginas del mismo idioma comparten `translation_key`. **Cómo resolverlo:** Asigna una clave distinta a cada página. |

## Añadir un idioma con `locale add`

El comando `docara locale add` emite estos códigos. Si se produce un error, no se escribe ningún archivo. Consulta [Sitios multilingües](/es/authoring/multilingual-site/).

| Código | Causa y solución |
| --- | --- |
| `LOCALE_ACTION_INVALID` | Acción desconocida. **Cómo resolverlo:** Utiliza `docara locale add <código>`. |
| `LOCALE_ADD_CODE_INVALID` | El código no es una etiqueta BCP 47 con un idioma de dos o tres letras, por ejemplo, `english` o `en_US`. **Cómo resolverlo:** Usa un código como `en`, `de`, `pt-BR` o `zh-Hans`. |
| `LOCALE_ADD_EXISTS` | El idioma ya figura en `locales`, posiblemente con distinta capitalización (`EN` y `en`). **Cómo resolverlo:** Traduce sus páginas. Si quieres usarlo como principal, cambia `default_locale` a mano. |
| `LOCALE_ADD_SITE_INVALID` | La validación de `docara.json` ha fallado. El mensaje contiene el código original. **Cómo resolverlo:** Corrige el archivo hasta que se complete `docara validate project` y repite el comando. |
| `LOCALE_ADD_PORTAL_SINGLE_LOCALE` | El sitio está configurado como `portal` y ese tipo de compilación publica un solo idioma. **Cómo resolverlo:** Crea un sitio separado para el otro idioma. |
| `LOCALE_ADD_CONTENT_LAYOUT_UNSUPPORTED` | Las páginas del idioma principal están directamente en `content/`, sin un subdirectorio junto al que crear el nuevo idioma. **Cómo resolverlo:** Muévelas a `content/<idioma>/`, por ejemplo, `content/es/`. Indica ese directorio en el `content_root` del idioma y repite el comando. |
| `LOCALE_ADD_CONTENT_ROOT_UNSAFE` | Hay un archivo o un enlace simbólico donde se esperaba el directorio del idioma nuevo o su `lang.json`. **Cómo resolverlo:** Retira los elementos que ocupan esas rutas o sustitúyelos por un directorio normal según corresponda y repite el comando. |
| `LOCALE_ADD_DIRECTION_INVALID` | El valor de `--direction` es distinto de `ltr` y `rtl`. **Cómo resolverlo:** Indica `--direction=ltr` o `--direction=rtl`. |
| `LOCALE_ADD_ROUTE_COLLISION` | Una página del idioma principal sin prefijo ya utiliza el prefijo del idioma nuevo como inicio de su dirección, por ejemplo, `/en/`. **Cómo resolverlo:** Renombra o mueve esa página y repite el comando. |
| `LOCALE_DEFAULT_HOME_MISSING` | Se ha indicado `--default`, pero el nuevo idioma carece de una página de inicio publicada. Falta `content/<código>/index.md` o es un borrador. **Cómo resolverlo:** Traduce primero la página de inicio o añade el idioma sin `--default`. |
| `LOCALE_DEFAULT_REDIRECTS_INVALID` | El archivo de redirecciones no se puede leer como lista `docara.redirects.v1` o no es un archivo normal. **Cómo resolverlo:** Corrígelo y repite el comando. |
| `LOCALE_DEFAULT_REDIRECT_CONFLICT` | La dirección antigua de la página ya redirige a otra. **Cómo resolverlo:** Corrige o quita la redirección indicada en el mensaje y repite el comando. |
| `LOCALE_ADD_CHANGED_DURING_WRITE` | Otro programa modificó un archivo durante la escritura. El comando ha restaurado el estado anterior. **Cómo resolverlo:** Repite el comando. |
| `LOCALE_ADD_WRITE_FAILED` | No se ha podido escribir un archivo o directorio, por ejemplo, por falta de permisos o porque no existe el directorio del archivo de redirecciones. Se ha restaurado el estado anterior. **Cómo resolverlo:** Comprueba los permisos y la ruta indicada, y repite el comando. |
| `LOCALE_ADD_TRACKING_DISABLED` | Advertencia: `translation_tracking` está desactivado y el informe no mostrará el idioma nuevo. **Cómo resolverlo:** Activa `translation_tracking.enabled`. |
| `LOCALE_ADD_PAGES_MISSING` | Advertencia: con `missing_page_policy: "error"`, la compilación se detiene mientras falten páginas del nuevo idioma. **Cómo resolverlo:** Traduce las páginas o utiliza provisionalmente `"skip"`. |

## Búsqueda

| Código | Causa y solución |
| --- | --- |
| `SEARCH_INDEX_LOCALE_EMPTY` | La búsqueda está activa, pero se han excluido todas las páginas del idioma. **Cómo resolverlo:** Activa `search.indexed` al menos para una página o desactiva la búsqueda en ese idioma. |
| `SEARCH_DOCUMENT_OUTSIDE_BASE` | La dirección de la página queda fuera de `base_url`. **Cómo resolverlo:** Revisa `base_url` y el `slug` de la página. |
| `SEARCH_TEXT_INVALID_UTF8`, `SEARCH_TEXT_PARSE_FAILED` | No se puede analizar el texto de la página para indexarlo. **Cómo resolverlo:** Guárdalo en UTF-8 y corrige el marcado cerca de la posición indicada. |
| `SEARCH_RUNTIME_MISSING`, `SEARCH_RUNTIME_INVALID_UTF8` | Falta un archivo de búsqueda en el paquete de Docara o está dañado. **Cómo resolverlo:** Reinstala Docara con `composer install`. |
| `SEARCH_COMPONENT_CALL_INVALID` | Los datos internos de búsqueda del componente están dañados. **Cómo resolverlo:** Comunica el error en el repositorio de Docara. |

## Efectos de fondo

Para activar un efecto, configura `effects` en `docara.json` e indica el parámetro `effect` en el bloque [hero](/es/components/layout/hero/).

| Código | Causa y solución |
| --- | --- |
| `EFFECTS_INVALID` | El valor de `effects` no es un objeto. **Cómo resolverlo:** Usa `"effects": {"catalogue": "https://.../"}`. |
| `EFFECTS_CATALOGUE_INVALID` | La dirección del catálogo no empieza por `https://`, no termina en `/` o no fija un commit. **Cómo resolverlo:** Indica una dirección como `https://cdn.jsdelivr.net/gh/simai/ui-effects@<commit>/`. |
| `EFFECTS_CATALOGUE_REQUIRED` | La página usa un efecto sin haber definido `effects.catalogue`. **Cómo resolverlo:** Añade `effects.catalogue` en `docara.json`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | La dirección del efecto está fuera del catálogo definido en `effects.catalogue`. **Cómo resolverlo:** Utiliza efectos del catálogo configurado. |
| `EFFECTS_INDEX_INVALID` | El valor de `effects.index` no es una ruta relativa a un archivo `.json`. **Cómo resolverlo:** Indica una ruta como `catalogue/index.json`. |
| `EFFECTS_INDEX_SHA256_INVALID` | El valor de `effects.index_sha256` no está formado por 64 caracteres hexadecimales en minúsculas. **Cómo resolverlo:** Copia la suma SHA-256 completa del archivo. |
| `EFFECTS_BOOT_INVALID` | Se ha modificado el script que inicia los efectos después de la compilación. **Cómo resolverlo:** Vuelve a compilar y evita editar los archivos del directorio generado. |

Consulta los códigos de los parámetros de efecto del bloque en [Hero](/es/reference/errors/content/#hero).

## Página 404

Docara genera `404.html` en la raíz del sitio salvo que `not_found.enabled` sea `false`. Utiliza el texto del `404.md` del idioma principal o las claves `error.not_found.*` de `lang.json`.

| Código | Causa y solución |
| --- | --- |
| `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` | La compilación de portal establece `not_found.enabled: true`. El portal gestiona la página 404. **Cómo resolverlo:** Quita `not_found` de `docara.json`. |
| `PORTAL_FILE_COLLISION` | La compilación publica un archivo reservado al portal: `404.html`, `robots.txt`, `sitemap.xml`, `CNAME` o `.nojekyll`. **Cómo resolverlo:** Elimina ese archivo del contenido. |

## Dirección del sitio y `llms.txt`

| Código | Causa y solución |
| --- | --- |
| `SITE_URL_INVALID` | El valor de `site_url` no es una dirección `http(s)://` completa o incluye `?`, `#`, credenciales de usuario o `..`. **Cómo resolverlo:** Indica una dirección como `https://example.com/docs/`. |
| `SITE_URL_BASE_MISMATCH` | La ruta de `site_url` no coincide con `base_url`. **Cómo resolverlo:** Define ambos valores de acuerdo con la misma dirección de publicación. |
| `DISCOVERY_FILE_COLLISION` | El contenido ya publica `sitemap.xml`, `robots.txt` o `llms.txt`. **Cómo resolverlo:** Retira el archivo propio o quita `site_url`. |
| `DISCOVERY_AI_CRAWLERS_INVALID` | El valor de `discovery.ai_crawlers` es distinto de `allow` y `deny`. **Cómo resolverlo:** Usa `allow` para permitir el acceso de los rastreadores de texto para IA o `deny` para denegarlo. |
| `DISCOVERY_LINK_INVALID` | Una ruta de `discovery.llms_links` no es segura. **Cómo resolverlo:** Utiliza una ruta relativa a `base_url` sin `..`. |
| `DISCOVERY_URL_OUTSIDE_BASE` | Una dirección de `llms.txt` queda fuera de `base_url`. **Cómo resolverlo:** Revisa `base_url`, `site_url` y las rutas de los enlaces. |

## Tema y marca

| Código | Causa y solución |
| --- | --- |
| `THEME_INVALID` | El valor de `theme` no es un objeto con un campo `color`. **Cómo resolverlo:** Usa `"theme": {"color": "#0a7d4f"}`. |
| `THEME_COLOR_INVALID` | El valor del color no tiene el formato `#rgb` o `#rrggbb`. **Cómo resolverlo:** Indica un código hexadecimal. No se admiten nombres de colores. |
| `THEME_CHOICES_INVALID` | La lista `theme.choices` está vacía o contiene más de 8 opciones; a alguna le falta `id`, `color` o `title`; o el `id` se repite, es `site` o contiene caracteres distintos de letras latinas minúsculas, dígitos y guiones. **Cómo resolverlo:** Usa este formato: `{"id": "forest", "color": "#2e7d32", "title": "Bosque"}`. |
| `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` | El valor de `hue` queda fuera de 0–360 o el de `chroma` fuera de 0–150. **Cómo resolverlo:** Indica un entero dentro del intervalo o elimina el campo. |
| `THEME_FRAMEWORK_UNSUPPORTED` | La versión fijada de SIMAI Framework no puede generar la paleta. **Cómo resolverlo:** Actualiza `simai-framework.lock.json` a una versión con generador de temas o elimina `theme`. |
| `THEME_PALETTE_FAILED`, `THEME_PALETTE_RESULT_INVALID`, `THEME_PALETTE_RUNTIME_UNAVAILABLE` | El generador de la paleta no se inició o devolvió un resultado inesperado. **Cómo resolverlo:** Comprueba que Node.js esté disponible durante la compilación y vuelve a compilar. |
| `BRANDING_CREDIT_SITE_ONLY` | `branding.credit` está definido en `section.json` o en `<page>.page.json`. **Cómo resolverlo:** Muévelo a `docara.json`. |
| `BRAND_ASSET_NOT_FOUND` | Falta el archivo del logotipo, el icono o la imagen de redes sociales. **Cómo resolverlo:** Comprueba la ruta desde la raíz del proyecto. |
| `BRAND_ASSET_PATH_INVALID`, `BRAND_ASSET_SYMLINK_FORBIDDEN` | La ruta es insegura o atraviesa un enlace. **Cómo resolverlo:** Sitúa el archivo dentro del proyecto e indica una ruta relativa. |
| `BRAND_ASSET_TYPE_FORBIDDEN` | Formato de archivo incompatible. **Cómo resolverlo:** Usa SVG, PNG, JPEG, WebP o ICO. |
| `BRAND_SHARE_IMAGE_TYPE_FORBIDDEN` | La imagen de redes sociales no es PNG, JPEG ni WebP. **Cómo resolverlo:** Guárdala en uno de esos formatos. |
| `BRAND_ASSET_TOO_LARGE` | El archivo supera los 2 MB. **Cómo resolverlo:** Reduce su tamaño. |
| `BRAND_DARK_LOGO_REQUIRES_LOGO` | Se ha definido `logo_dark` sin `logo`. **Cómo resolverlo:** Añade el `logo` principal. |
| `BRAND_ASSET_READ_FAILED`, `BRAND_ASSET_PUBLICATION_FAILED` | No se puede leer el archivo o copiarlo a la compilación. **Cómo resolverlo:** Comprueba los permisos del archivo y el espacio en disco. |

## Menú de cabecera y panel de lectura

| Código | Causa y solución |
| --- | --- |
| `DECLARATIVE_HEADER_NAVIGATION_ITEMS_REQUIRED` | Se ha indicado `header_navigation.enabled: true` sin `items`. **Cómo resolverlo:** Añade enlaces a `items` o desactiva el menú. |
| `DECLARATIVE_HEADER_NAVIGATION_LIMIT_EXCEEDED` | Hay más de ocho enlaces. **Cómo resolverlo:** Deja un máximo de ocho. |
| `DECLARATIVE_HEADER_NAVIGATION_INVALID` | Un enlace no es válido o su `id` está repetido. **Cómo resolverlo:** Revisa `id`, `label` y `href` en cada enlace. |
| `READER_PREFERENCES_FIELD_UNKNOWN`, `READER_PREFERENCES_FIELD_INVALID` | Se ha indicado un ajuste desconocido para el panel de lectura. **Cómo resolverlo:** Utiliza `appearance.theme`, `appearance.font_size` o `appearance.content_width`. |
| `READER_PREFERENCES_FIELD_DUPLICATE`, `READER_PREFERENCES_GROUP_DUPLICATE` | Un ajuste o grupo se ha indicado dos veces. **Cómo resolverlo:** Elimina la entrada repetida. |
| `READER_PREFERENCES_FIELD_GROUP_MISMATCH` | Un ajuste figura en el grupo equivocado. **Cómo resolverlo:** Muévelo al grupo `appearance`. |
| `READER_PREFERENCES_FIELD_HIDDEN_CONFLICT` | Un ajuste figura en un grupo y en `hidden_fields` al mismo tiempo. **Cómo resolverlo:** Consérvalo en un solo lugar. |
| `READER_PREFERENCES_GROUP_INVALID`, `READER_PREFERENCES_HIDDEN_FIELDS_INVALID`, `READER_PREFERENCES_VIEW_INVALID` | Un grupo, la lista de ajustes ocultos o `view` tienen un formato incorrecto. **Cómo resolverlo:** Contrasta `reader_preferences` con la [configuración del sitio](/es/reference/docara-json/#menú-lectura-y-búsqueda). |
| `READER_PREFERENCES_AUTHORED_VALUE_INVALID` | El valor predeterminado de un ajuste de lectura no está entre los admitidos. **Cómo resolverlo:** Elige un valor válido para ese ajuste. |

## Compilación para un portal

Consulta [Compilación para un portal](/es/build/portal/).

| Código | Causa y solución |
| --- | --- |
| `PORTAL_INVALID` | El valor de `portal` no es un objeto. **Cómo resolverlo:** Define `portal` como objeto con `product` y `home_url`. |
| `PORTAL_PRODUCT_INVALID` | El valor de `portal.product` no es válido. **Cómo resolverlo:** Empieza con una letra latina minúscula y utiliza solo letras latinas minúsculas, dígitos y guiones. |
| `PORTAL_HOME_URL_INVALID`, `PORTAL_HOME_INVALID` | El valor de `home_url` no es una dirección `https://` o contiene `?` o `#`. **Cómo resolverlo:** Indica una dirección como `https://simai.io/ru/`. |
| `PORTAL_HOME_LABEL_INVALID` | El valor de `home_label` está vacío o supera los 80 caracteres. **Cómo resolverlo:** Escribe un texto breve dentro del límite. |
| `PORTAL_SITE_URL_REQUIRED` | Falta `site_url`. **Cómo resolverlo:** Indica la dirección completa del sitio en el portal. |
| `PORTAL_SINGLE_LOCALE_REQUIRED` | La compilación del portal incluye más de un idioma. **Cómo resolverlo:** Compila cada idioma por separado. |
| `PORTAL_UNPREFIXED_ROUTING_REQUIRED` | El valor de `locale_routing.strategy` es distinto de `default_unprefixed`. **Cómo resolverlo:** Utiliza `default_unprefixed`: la ruta del portal ya incluye el idioma. |
| `PORTAL_PROFILE_MISSING`, `PORTAL_SITE_MISSING` | Se ha ejecutado `docara portal-artifact` para un sitio sin `portal` o sin `docara.json`. **Cómo resolverlo:** Ejecuta el comando en un directorio de sitio que tenga configurado `portal`. |
| `PORTAL_BUILD_MISSING`, `PORTAL_INDEX_MISSING` | Falta el directorio de compilación o su `index.html`. **Cómo resolverlo:** Ejecuta primero `docara build`. |
| `PORTAL_BUILD_LINK`, `PORTAL_BUILD_UNREADABLE`, `PORTAL_PATH_TOO_LONG` | La compilación contiene un enlace, un archivo ilegible o un nombre demasiado largo. **Cómo resolverlo:** Acorta las rutas largas y vuelve a compilar. |
| `PORTAL_PAGE_INVALID`, `PORTAL_FRAMEWORK_PAIR_MISSING` | Una página no coincide con la salida que se espera de Docara para este portal. **Cómo resolverlo:** Vuelve a compilar sin modificar a mano los archivos generados. |
| `PORTAL_OUTPUT_INVALID`, `PORTAL_RELEASE_INVALID`, `PORTAL_DOCARA_VERSION_MISSING` | No se ha podido crear el archivo de distribución o la instalación de Docara está dañada. **Cómo resolverlo:** Comprueba el directorio de destino y reinstala Docara. |
