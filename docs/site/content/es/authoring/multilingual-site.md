---
description: "Configura un sitio en varios idiomas con etiquetas BCP 47, direcciones propias, sentido de escritura, traducciones y textos de interfaz."
tags: [i18n, l10n, traducción, traducciones, localización, multilingüe, idioma, idiomas]
---

# Sitio multilingüe

Docara permite declarar cualquier número de variantes lingüísticas mediante etiquetas BCP 47 como `ar`, `zh-Hans`, `fr-CA` o `sr-Latn-RS`. Cada variante tiene su propio árbol Markdown, prefijo de URL y sentido de escritura, además de una cadena explícita de idiomas de respaldo para los textos de interfaz. Un solo comando compila todas las variantes declaradas.

En este ejemplo el inglés es el idioma principal del sitio y se publica en `/en/`. Los textos se redactan en ruso (`/ru/`) y se traducen al inglés y al árabe (`/ar/`). La raíz `/` siempre redirige al idioma principal.

## 1. Crea la misma estructura de contenido

```text
content/
  en/
    index.md
    guide/
      install.md
  ru/
    index.md
    guide/
      install.md
  ar/
    index.md
    guide/
      install.md
```

Una página mínima en inglés, `content/en/index.md`:

```markdown
# Documentation

Start with the installation guide.
```

Crea las páginas de los demás idiomas con las mismas rutas relativas. Las rutas coincidentes, como `index.md` y `guide/install.md`, vinculan las páginas para `hreflang` y el selector de idioma. Docara no inventa traducciones que faltan.

Cada idioma necesita su propio archivo `content/<language>/lang.json` con los textos de interfaz, como «Buscar», «Saltar al contenido» o «Copiar». Sin él, la compilación se detiene con `MESSAGE_NOT_FOUND`. Para inglés y ruso, copia los archivos que incluye el paquete:

```bash
cp vendor/simai/docara/stubs/minimal/en/content/en/lang.json content/en/lang.json
cp vendor/simai/docara/stubs/minimal/ru/content/ru/lang.json content/ru/lang.json
```

Para otro idioma, traduce uno de esos archivos. Si declaras un idioma de respaldo, puedes dejar el archivo incompleto. Docara busca allí las cadenas obligatorias que faltan y para las demás utiliza su texto integrado (véase el paso 2).

## 2. Declara los idiomas

Sustituye el contenido de `docara.json` por este registro completo:

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "content_root": "content/en",
  "default_locale": "en",
  "documentation_version": "current",
  "base_url": "/",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russian",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "translations.lock.json"
  },
  "branding": {
    "title": "Acme",
    "label": "Docs",
    "mode": "text",
    "size": "medium"
  },
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Cada idioma de `fallbacks` debe figurar en el mismo registro. Puedes dejar incompleto el archivo árabe `content/ar/lang.json`: las etiquetas obligatorias que falten se tomarán del archivo inglés `content/en/lang.json`. Este mecanismo no traduce el contenido Markdown. Para escritura de derecha a izquierda, indica expresamente `"direction": "rtl"`.

Cada idioma puede tener su propio menú superior. Por ejemplo, `content/ar/section.json` contiene las etiquetas en árabe:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "start", "label": "البدء السريع", "href": "/ar/start/quick-start/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Por su parte, `content/en/section.json` define opciones distintas:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "docs", "label": "Documentation", "href": "/en/"},
      {"id": "components", "label": "Components", "href": "/en/components/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Docara permite que ambos menús tengan distinto número de opciones. Las etiquetas se traducen por separado.

## 3. Mantén las traducciones al día

`translation_tracking` conserva las rutas, los idiomas de respaldo y la política `missing_page_policy`. Compara los archivos Markdown y `lang.json` con los de la lengua de origen (`source_locale`, ruso en este ejemplo) y genera un informe sin detener la compilación:

```bash
php vendor/bin/docara translations status
php vendor/bin/docara translations status --locale=en
php vendor/bin/docara translations status --status=stale --json
```

Las páginas con la misma ruta relativa se vinculan automáticamente. Si sus rutas difieren, asigna a ambas la misma `translation_key`. Docara no vincula páginas por la semejanza de sus títulos. Las exclusiones deliberadas se guardan en `translations.lock.json` y deben indicar el motivo.

La traducción debe conservar los niveles de encabezado, los bloques `:::` y sus parámetros, los enlaces, las tablas, las listas y los bloques de código. Si la estructura difiere, el estado es `structure_mismatch`. En una traducción se permite cambiar:

- El texto de encabezados, etiquetas, párrafos y enlaces.
- El idioma y el fragmento de un enlace interno. `/fr/start/#étapes` y `/en/start/#steps` se consideran el mismo enlace, al igual que `#étapes` y `#steps`.
- La ruta de un enlace externo dentro del mismo sitio. `https://semver.org/lang/ru/` y `https://semver.org/` cuentan como un solo enlace, de modo que puedes dirigir al lector a la versión del recurso en su idioma.
- En los parámetros de un bloque `:::`, los textos para el lector (`label`, `title`, `alt`, `caption`, `text`), el tamaño del archivo (`file_size`), la pestaña seleccionada (`default`) y el idioma de las rutas en `src` y `href`. Se consideran equivalentes `/ru/demo/` y `/en/demo/`, así como `inputs.json` e `inputs.en.json`.
- El contenido de los bloques de código, incluidos comentarios y textos de ejemplo. Solo se comparan el número de bloques y su lenguaje.

Tras revisar la traducción, crea primero un plan identificado por su hash y aplícalo con ese identificador exacto:

```bash
php vendor/bin/docara translations accept \
  --locale=en --key=guide/install.md --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

Puedes aceptar varias traducciones revisadas con un solo plan. Repite `--key`, selecciona una sección por el prefijo de sus claves o acepta la selección de un informe filtrado:

```bash
# Dos claves
php vendor/bin/docara translations accept --locale=en \
  --key=guide/install.md --key=guide/update.md --review=human_reviewed --dry-run --json
# Toda la sección guide/
php vendor/bin/docara translations accept --locale=en --prefix=guide/ --dry-run --json
# Todo lo que muestra translations status --locale=en --status=unverified
php vendor/bin/docara translations accept --locale=en --status=unverified --dry-run --json
# Cadenas de lang.json
php vendor/bin/docara translations accept --locale=en --kind=lang --status=stale --dry-run --json
```

El plan por lotes incluye en `accepted` únicamente los elementos seleccionados con estado `unverified` o `stale`. Los demás (`orphan`, `missing`, `structure_mismatch`, etc.) conservan su estado y aparecen en `skipped`. El plan queda vinculado a los hashes de todos los archivos leídos y se aplica con el mismo comando `--apply=<plan-sha256>`. Las exclusiones con `--exclude-reason` se indican para una sola clave.

Si entre los dos comandos cambia un archivo Markdown, `lang.json`, la configuración o el archivo de bloqueo, la aplicación se detiene. `ai_verified` indica que una IA verificó la traducción tanto en su estructura técnica como en su significado. `human_reviewed` se asigna después de una revisión editorial independiente. El generador no invoca ninguna IA, no accede a la red ni modifica los originales.

### Partes generadas automáticamente

Tu script puede generar partes de una página, como la línea de versión o una referencia al código. Estas partes cambian con cada versión aunque el texto siga igual. Para evitar que esos cambios marquen la traducción como desactualizada, delimita la parte generada con estos marcadores, cada uno en su propia línea:

```markdown
<!-- docara:generated -->
Versión actual: 2.4.1
<!-- /docara:generated -->
```

El contenido entre los marcadores se omite al comprobar la vigencia y la estructura de la traducción. Tu script debe generarlo en cada idioma. Docara no lo crea ni lo traduce. Los marcadores no aparecen en el sitio.

## Modo estricto publish-current

En modo `report`, la compilación publica las traducciones tal como están. Para impedir que una traducción desactualizada o pendiente de revisión llegue al lector, activa el modo estricto:

```json
{
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "publish-current",
    "lock_file": "translations.lock.json"
  }
}
```

Estas reglas se aplican a cada página del idioma de destino:

| Estado de la traducción | Contenido publicado en su dirección |
|---|---|
| `current`, `excluded` | La traducción tal como está |
| `stale`, `unverified`, `structure_mismatch` | La página original con un aviso en el idioma de destino |
| `orphan` | Nada: la página carece de original |
| `missing` | Se aplica `locales.missing_page_policy`, como antes |
| `duplicate_key` | La compilación se detiene porque no se puede determinar qué página publicar |

La URL de la traducción puede estar ya en enlaces, marcadores y en el selector de idioma. Mostrar el original conserva esa dirección y ofrece información más fiable que una traducción desactualizada. Una página ausente (`missing`) sigue sujeta a la misma regla `missing_page_policy`.

Cuando se muestra el texto original, la página:

- Usa el menú, el tema y la interfaz del idioma de destino (`lang="en"` en el ejemplo) y toma el contenido y el título de la página original.
- Marca el texto con su idioma de origen. El elemento `<article>` y las entradas del índice de la página reciben el atributo `lang` del original y, si difiere el sentido de escritura, también `dir`. Así el lector de pantalla pronuncia el contenido en su idioma y mantiene el aviso y la interfaz en el idioma de destino.
- Empieza con un aviso que enlaza al original (véase el texto a continuación).
- Incluye `<meta name="robots" content="noindex">` y un enlace `canonical` al original. Se excluye de `hreflang` tanto en la traducción como en el original, de la búsqueda del sitio y de `sitemap.xml`.

El aviso predeterminado en inglés dice «This page is being translated; the original is shown ({source}).». El ruso tiene un aviso propio. Puedes personalizar el texto en `content/<locale>/lang.json` con la clave `language.fallback_notice`. Docara sustituye `{source}` por un enlace a la página original:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "language": {
    "fallback_notice": "La traducción de esta página está en curso. Se muestra el original en ruso ({source})."
  }
}
```

Si una cadena de interfaz de `lang.json` está en estado `stale`, `unverified` o `structure_mismatch`, se muestra la cadena del idioma de origen. Para una cadena ausente se siguen aplicando las reglas del idioma.

La compilación informa de los elementos retenidos:

```text
Translations held back (mode publish-current): 2 page(s) show the source text, 1 page(s) withheld, 1 string(s) show the source text.
- source_fallback  stale        guide/install.md [en] content/en/guide/install.md
- source_fallback  unverified   components.md [en] content/en/components.md
- withheld         orphan       legacy.md [en] content/en/legacy.md
- source_string    lang:search.placeholder [en]
```

La misma lista queda en el comprobante `build_<environment>.docara/translation-publication.json`. El modo `report` sigue funcionando como antes.

## 4. Compila y comprueba todos los idiomas

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Comprueba la redirección desde `/` y, a continuación, las rutas `/ru/`, `/en/` y `/ar/`. En las páginas vinculadas deben funcionar el selector de idioma (un botón con un icono), el menú del idioma y `hreflang`. El elemento HTML raíz de la página árabe debe llevar `lang="ar"` y `dir="rtl"`. La búsqueda guarda el idioma de cada registro y distingue las rutas iguales de distintos idiomas.

## Si falta una traducción

Con `missing_page_policy: "skip"`, si falta `content/ar/guide/install.md`, no se genera la página de instalación en árabe y el selector no ofrece una URL inexistente. Si necesitas una estructura idéntica en todos los idiomas, elige `"error"`: la compilación se detiene e indica la ruta exacta esperada. Evita copiar el Markdown ruso como sustituto oculto: si la dirección hace falta antes que la traducción, elige `"redirect"` o `"source"` (consulta más abajo). Si una etiqueta de interfaz procede de `fallbacks`, el informe indica por separado el idioma de respaldo y sigue contando la traducción propia como ausente.

## Idioma de autoría, estado del idioma y redirecciones

Estos ajustes siguen el estándar común de localización de SIMAI: las páginas se escriben en un solo idioma y se traducen primero al inglés, y el lector nunca ve texto en otro idioma bajo la dirección de su propio idioma.

```json
{
  "default_locale": "ru",
  "authoring_locale": "ru",
  "locales": {
    "missing_page_policy": "redirect",
    "ru": {"label": "Русский", "direction": "ltr", "content_root": "content/ru", "public_prefix": "ru"},
    "en": {"label": "English", "direction": "ltr", "content_root": "content/en", "public_prefix": "en"},
    "it": {"label": "Italiano", "direction": "ltr", "content_root": "content/it", "public_prefix": "it"},
    "de": {"label": "Deutsch", "direction": "ltr", "content_root": "content/de", "public_prefix": "de", "state": "in_progress"}
  }
}
```

- `authoring_locale` es el idioma en el que se escriben las páginas. Puede ser distinto de `default_locale`: más adelante el idioma predeterminado puede pasar a ser el inglés sin tocar el original. Si un idioma no tiene su propia lista `fallbacks`, Docara construye la cadena por sí mismo: primero el inglés y después el idioma de autoría. En el ejemplo, el italiano tiene la cadena `it → en → ru` y el inglés, `en → ru`. Si `translation_tracking` está activado, su `source_locale` debe coincidir con `authoring_locale`.
- `state` de un idioma: `published` (valor predeterminado) significa que todos ven el idioma; `in_progress`, que sus páginas solo se generan en la vista previa (`docara preview`) y no aparecen en una compilación normal; `planned`, que el idioma no se compila en absoluto. Un idioma no publicado no aparece en el selector de idioma, en `hreflang` ni en el mapa del sitio. El idioma predeterminado siempre debe estar publicado.
- `missing_page_policy: "redirect"`: si a un idioma publicado le falta una página, su dirección lleva a la misma página en el primer idioma de la cadena que la tenga. En el ejemplo, `/it/guide/install/` lleva a `/en/guide/install/` y, si tampoco existe la página en inglés, a `/ru/guide/install/`. Si la página no existe en ningún idioma, no hay dirección y el servidor responde con la página 404.
- `missing_page_policy: "source"`: la dirección de una página ausente no redirige, sino que muestra en su lugar la misma página del primer idioma de la cadena que la tenga (la misma elección que con `"redirect"`). El menú, la cabecera y la interfaz se mantienen en el idioma de la dirección (`<html lang="it">`), el texto del artículo se marca con el idioma del original (`<article lang="en">`) y primero aparece un aviso en el idioma de la dirección con un enlace al original: la cadena `language.fallback_notice` de `lang.json`, la misma que en el [modo publish-current](#modo-estricto-publish-current). La página recibe `<meta name="robots" content="noindex">` y `<link rel="canonical">` hacia el original, y queda fuera de `sitemap.xml`, `hreflang` y la búsqueda del sitio. Los archivos e imágenes del idioma de origen se publican bajo el prefijo del idioma de la dirección para que funcionen los enlaces relativos del artículo. En el registro de compilación `resolved-page-plans.json`, esa página tiene `translation_fallback` con el estado `missing`, el idioma de origen y la ruta del archivo de origen.
- Las direcciones de un idioma que aún no está publicado llevan al idioma predeterminado: en el ejemplo, `/de/guide/install/` lleva a `/ru/guide/install/`.

Docara genera un sitio estático, así que una redirección es una pequeña página HTML con `<meta http-equiv="refresh">`, `noindex` y un enlace canónico a la página de destino. Su texto está en el idioma de la dirección. Esto funciona en cualquier alojamiento estático; una respuesta 302 solo es posible si se configura en el propio servidor. Las redirecciones no figuran en el mapa del sitio ni en `hreflang`, y la compilación escribe la lista de todas las redirecciones en `locale-routes.json`, junto a sus demás informes. La raíz del sitio `/` lleva del mismo modo al idioma predeterminado si se indica `locale_routing.root: "redirect"`.

## Cómo funcionan los idiomas

### Distribución de los datos

- `docara.json`, `section.json`, `*.page.json` y el catálogo de componentes contienen la estructura, los identificadores, los parámetros y los enlaces.
- Los archivos Markdown contienen el material traducible de cada idioma.
- `content/<locale>/lang.json` contiene únicamente textos de interfaz recurrentes. El texto de las páginas y los parámetros de los componentes permanecen en sus archivos.
- PHP, JavaScript y las plantillas emplean identificadores semánticos de mensajes y no comprueban valores concretos como `ru` o `en`.

Así puedes incorporar un idioma sin añadir una rama al generador ni duplicar código PHP.

### Registro de idiomas y direcciones

```json
{
  "default_locale": "en",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russian",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    },
    "fr-CA": {
      "label": "Français (Canada)",
      "direction": "ltr",
      "content_root": "content/fr-CA",
      "public_prefix": "fr-ca",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  }
}
```

La clave de cada idioma es una etiqueta BCP 47 canónica. `public_prefix` determina únicamente el prefijo de la URL y puede diferir de la etiqueta. Las rutas `content_root` de distintos idiomas no deben solaparse. El registro `locales`, `default_locale` y `locale_routing` se configuran exclusivamente en `docara.json`.

`locale_routing.strategy: "prefixed"` activa direcciones simétricas. Todos los idiomas, incluido el principal, necesitan un prefijo: el inglés se publica en `/en/` y el ruso en `/ru/`. Con `root: "redirect"`, Docara genera una página estática en `/` que redirige a `default_locale`. La detección automática del idioma del navegador está desactivada para que una misma dirección corresponda siempre al mismo idioma. Con `legacy_unprefixed_redirects: true`, la compilación genera una redirección por cada dirección antigua sin prefijo y las registra en `build_<environment>.docara/locale-routes.json`. Las redirecciones propias del proyecto se configuran por separado en [`redirects.json`](/es/authoring/redirects/).

Los proyectos existentes pueden mantener sus direcciones actuales. El modo `strategy: "default_unprefixed"` conserva vacío el prefijo del idioma principal y lo publica en la raíz, como en versiones anteriores de Docara. La plantilla inicial `minimal` también lo utiliza. Ambos modos pasan la misma comprobación, pero sus reglas no se pueden combinar en una misma configuración.

`locales.missing_page_policy: "skip"` publica solo las páginas existentes. El valor `"error"` exige el mismo conjunto de direcciones en todos los idiomas. Si falta alguna, detiene la compilación con `LOCALE_PAGE_MISSING` y la ruta del archivo esperado. El valor `"redirect"` envía la dirección de una página ausente a un idioma de respaldo, y `"source"` muestra en esa dirección la página del idioma de respaldo con un aviso, `noindex` y un enlace canónico al original (consulta [más arriba](#idioma-de-autoría-estado-del-idioma-y-redirecciones)). Los demás modos no toman texto de páginas de otro idioma.

### Textos de interfaz e idiomas de respaldo

Los textos comunes de interfaz de cada idioma se guardan en `content/<locale>/lang.json`. Docara incluye valores predeterminados para los botones de copiar y ajustar líneas de código, las etiquetas de la vista previa adaptable, el tamaño de letra y el ancho de página, el título «Configuración» y el botón «Restablecer configuración» del panel de ajustes, los botones «Modo de lectura» y «Ocultar contenido de la página», y el control de pausa de la animación de fondo de la cabecera (`effects.pause`, `effects.play`). Los valores integrados están en inglés y ruso. Se eligen por el subcódigo primario de la etiqueta: `ru` y `ru-RU` reciben textos rusos; los idiomas sin juego propio reciben los ingleses.

Las claves de `lang.json` tienen prioridad sobre los valores integrados. El proyecto puede personalizar cualquier etiqueta. Los textos principales de la cabecera, la búsqueda, la navegación y el panel de ajustes son obligatorios. Si falta el archivo del idioma, la compilación se detiene. El archivo sí puede ser parcial: Docara busca las cadenas obligatorias que faltan en la cadena explícita de `fallbacks`; si la cadena dispone de texto integrado, utiliza ese texto. Docara no deduce un idioma de respaldo a partir de su nombre ni sustituye por este mecanismo las páginas Markdown. Consulta todas las claves en la [referencia de textos de interfaz de lang.json](/es/reference/lang-json/).

### Resultado de la compilación

Cada idioma obtiene su propio árbol de direcciones, atributos `lang` y `dir`, navegación y catálogo de componentes localizado. Las páginas vinculadas incluyen `hreflang` y un selector de idioma. Cada página de contenido declara su propia URL canónica y `hreflang="x-default"` apunta a la redirección estable de la raíz. Para un idioma de escritura de derecha a izquierda, indica expresamente `"direction": "rtl"`. Docara añade `dir="rtl"` al elemento HTML raíz sin deducir la dirección a partir de una lista de idiomas conocidos.

Si una página carece de equivalente en otro árbol, el selector no inventa una traducción. Solo se vinculan páginas con la misma ruta relativa de contenido o la misma `translation_key`.

### Estados de traducción

`translation_tracking` genera un informe independiente y mantiene las reglas de respaldo, las direcciones y `missing_page_policy`. Los estados son `current`, `stale`, `missing`, `unverified`, `orphan`, `duplicate_key`, `structure_mismatch` y `excluded`. El modo predeterminado `report` solo informa de los estados. El modo `publish-current` se describe [más arriba](#modo-estricto-publish-current).

Para cada traducción, el informe también muestra las marcas del estándar SIMAI: `translation_status` es `machine` (ninguna persona ha revisado la traducción), `reviewed` (revisada y aceptada con `--review=human_reviewed`) u `outdated` (el original cambió después de la aceptación), y `translated_at` es el día en que se aceptó el texto de la traducción en su forma actual. La huella del original se guarda en `source_sha256`.

El informe de texto empieza con una línea por idioma:

```text
ru       source 100%
en       100%  outdated 3
it        42%  missing 12  (in_progress)
```

`translations status --check` es adecuado para CI: el comando termina con error si hay una clave duplicada, una página sin su original o una cadena de interfaz sin traducción al inglés. Las traducciones ausentes, desactualizadas y sobrantes aparecen en el informe, pero no detienen una publicación.

## Cómo añadir otro idioma

Para añadir un idioma basta un comando:

```bash
php vendor/bin/docara locale add en --dry-run
php vendor/bin/docara locale add en
```

`--dry-run` muestra todos los cambios sin escribir archivos. Al omitirlo, el comando:

1. Registra el idioma en `locales` de `docara.json`. La etiqueta usa el nombre en el propio idioma (`English`, `Deutsch`), la dirección es la habitual (`rtl` para árabe, hebreo y persa) y el prefijo es el código en minúsculas (`fr-ca` para `fr-CA`). Puedes indicar la etiqueta y la dirección: `--label="Français (Canada)" --direction=ltr`.
2. Crea el directorio `content/<code>/` junto al del idioma predeterminado y añade un `lang.json`. Para inglés y ruso utiliza el archivo que incluye Docara. Para los demás crea un archivo vacío y añade el idioma de origen a `fallbacks`. Mientras traduces las etiquetas, la interfaz usa las de ese idioma.
3. Si el directorio todavía no tiene páginas, copia allí la portada del idioma de origen con `draft: true`. La compilación necesita al menos una página por idioma. El borrador queda sin publicar hasta que traduzcas la página y retires `draft: true`.
4. Activa `translation_tracking` y crea `translations.lock.json`. Si el seguimiento aún no estaba configurado, toma como origen el idioma predeterminado anterior. El informe `translations status --locale=<code>` muestra de inmediato qué páginas faltan por traducir.

El comando no copia las demás páginas. Crea sus traducciones con las mismas rutas relativas; mientras falten, se aplicará `missing_page_policy`. Si ya existe el directorio con páginas traducidas, el comando las conserva y se limita a registrar el idioma.

### Establecer el nuevo idioma como predeterminado

La opción `--default` también establece el idioma como predeterminado (`default_locale`):

```bash
php vendor/bin/docara locale add en --default
```

El idioma predeterminado necesita una portada publicada. Traduce primero al menos `content/en/index.md`; de lo contrario el comando se detiene con `LOCALE_DEFAULT_HOME_MISSING`. A continuación:

- Pasa todos los idiomas a direcciones con prefijo (`strategy: "prefixed"`, `root: "redirect"`). La raíz `/` lleva a `/en/` y el idioma predeterminado anterior se publica en su prefijo, por ejemplo `/ru/`.
- Escribe en `redirects.json` una redirección por cada página publicada del idioma predeterminado anterior que tenía una dirección sin prefijo: `guide/install` → `ru/guide/install`. Los enlaces y marcadores antiguos siguen llevando a la misma página en el mismo idioma. Si `legacy_unprefixed_redirects` generaba esas redirecciones, el comando las guarda en el archivo y desactiva la opción para que no apunten a otro idioma después del cambio.
- Actualiza las redirecciones que apuntaban a páginas sin prefijo del anterior idioma predeterminado para que conduzcan directamente a sus nuevas direcciones, sin cadenas intermedias.
- Conserva el idioma de origen de las traducciones: los textos se siguen redactando en él. Solo cambia el idioma que ve primero el lector.

Si el sitio ya usaba prefijos y tenía desactivado `legacy_unprefixed_redirects`, tanto las direcciones de las páginas como `redirects.json` se mantienen.

El comando no escribe nada si el código no es una etiqueta BCP 47 con un subcódigo de idioma de dos o tres letras, el idioma ya figura en `locales`, `docara.json` no supera la validación o el sitio se compila para un portal. Los archivos se escriben en conjunto. Si falla la escritura, los archivos modificados se restauran. Consulta los códigos en [Errores de configuración del sitio](/es/reference/errors/site/).

Para añadir un idioma manualmente:

1. Añade el idioma a `locales`.
2. Crea su `content_root` y el árbol Markdown con las mismas rutas relativas.
3. Crea `content/<locale>/lang.json` con los textos comunes de interfaz.
4. Indica los `fallbacks` explícitos si el archivo está incompleto.
5. Ejecuta `build` y `verify-static`.

## Véase también

- [Textos de interfaz de lang.json](/es/reference/lang-json/): todas las claves del archivo.
- [Redirecciones](/es/authoring/redirects/)
- [Menús y secciones](/es/authoring/navigation/): el menú superior de cada idioma.
