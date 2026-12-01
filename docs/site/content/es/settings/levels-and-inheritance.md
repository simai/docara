---
description: Cómo combina Docara la configuración del sitio, la sección y la página. Herencia, restablecimiento y procedencia de cada valor.
tags: [ajustes, configuración, herencia, reset, docara-json, section-json, page-json]
---

# Sitio, sección y página

Docara lee la configuración de archivos JSON en tres niveles:

| Nivel | Archivo | Ámbito |
| --- | --- | --- |
| Sitio | `docara.json` | Todas las páginas |
| Sección | `section.json` | El directorio y todas sus páginas descendientes |
| Página | `<page>.page.json` | Una página Markdown |

Cada archivo incluye el campo `schema`. `version` es opcional y, si se incluye, debe valer `1`. Identifica el formato del archivo, no la versión de la documentación. Un campo desconocido, un tipo incorrecto, una rama de presentación vacía o una ruta insegura detienen la compilación. Consulta los campos en [docara.json](/es/reference/docara-json/) y [section.json y page.json](/es/reference/section-and-page/).

## Campos de cada nivel

| Campo | Sitio | Sección | Página |
| --- | :---: | :---: | :---: |
| `preset`, `title`, `locale` | ✓ | ✓ | ✓ |
| `branding`, `layout`, `settings`, `examples`, `code` | ✓ | ✓ | ✓ |
| `navigation`, `header_navigation`, `search`, `reading` | ✓ | ✓ | ✓ |
| `reader_preferences` | ✓ | — | — |
| `framework_lock`, `content_root`, `base_url`, `site_url`, `default_locale`, `locales`, `locale_routing`, `translation_tracking`, `documentation_tracking` | ✓ | — | — |
| `documentation_version`, `redirects_file`, `page_transforms`, `not_found`, `discovery`, `portal`, `theme`, `effects`, `smart` | ✓ | — | — |
| `description`, `slug` | — | — | ✓ |

`section.json` se aplica a la página de resumen contigua al directorio y a todos sus descendientes. No puede definir el archivo de bloqueo de Framework, la raíz del contenido, la dirección base, el registro de idiomas, la versión de la documentación, las redirecciones ni el espacio de nombres del proyecto. Si la rama no necesita ajustes propios, omite este archivo.

El archivo de página también es opcional: `install.md` se compila sin `install.page.json`, heredando los ajustes del sitio y de sus secciones superiores. El texto se mantiene en `<route>.md`. Puedes definir `title`, `description`, `tags`, `draft` y `translation_key` en los [metadatos Markdown](/es/authoring/markdown/#metadatos-de-la-página). Usa el archivo de página para `slug`, la presentación, el menú, el diseño y otros aspectos visuales. Si cambias el nombre de una página, haz una compilación completa y crea una [redirección](/es/authoring/redirects/) desde la dirección anterior.

## Valores integrados y plantilla

Docara comienza con un pequeño conjunto de valores integrados:

| Campo | Valor integrado |
| --- | --- |
| `content_root` | `"content"` |
| `layout.key` | `"docara.docs"` |
| `layout.container.max` | `7` |
| `layout.content.gap` | `0` |
| `layout.scrollbar.preset` | `"overlay"` |
| `layout.regions.header.enabled` | `true` |
| `layout.regions.sidebar.enabled` | `true` |
| `layout.regions.main.enabled` | `true` |
| `layout.regions.outline.enabled` | `true` |
| `layout.regions.footer.enabled` | `false` |
| `search.enabled` | `false` |
| `search.indexed` | `true` |
| `reading.breadcrumbs` | `true` |
| `reading.toc` | `true` |
| `reading.mobile_toc` | `"auto"` |
| `reading.toc_depth` | `3` |
| `reading.previous_next` | `true` |
| `examples.fullscreen` | `true` |
| `examples.wrap` | `true` |
| `code.wrap` | `true` |

La plantilla de `init` define después sus propios valores en `docara.json`: presentación `docs`, idioma, `base_url` en la raíz, identidad visual, contenedor `7`, tema del sistema, versión de la documentación, archivo de redirecciones, búsqueda activa y preferencias de lectura con el campo de tema. Puedes consultar y editar esos valores directamente en el proyecto.

## Ejemplo de docara.json

```json
{
  "schema": "docara.site.v1",
    "title": "Mi proyecto",
  "preset": "docs",
  "content_root": "content/ru",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "ru",
  "locales": {
    "missing_page_policy": "skip",
    "ru": {
      "label": "Ruso",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "documentation_version": "current",
  "redirects_file": "redirects.json",
  "base_url": "/",
  "branding": {
    "title": "Mi proyecto",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  },
  "layout": {
    "key": "docara.docs",
    "container": { "max": 7 },
    "content": { "gap": 0 },
    "scrollbar": { "preset": "overlay" }
  },
  "settings": {
    "theme": "system",
    "modal_blur": "none",
    "ui_radius": "default"
  },
  "examples": {
    "fullscreen": true,
    "wrap": true
  },
  "code": {
    "wrap": true
  },
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.font_size", "appearance.content_width"]
      }
    ]
  },
  "search": { "enabled": true, "indexed": true },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Sección, por ejemplo `content/es/guides/section.json`:

```json
{
  "schema": "docara.section.v1",
  "title": "Guías",
  "branding": { "label": "Guía del usuario" },
  "layout": { "container": { "max": 6 } },
  "search": { "indexed": true },
  "reading": { "toc_depth": 4 }
}
```

Página, por ejemplo `content/es/guides/install.page.json`:

```json
{
  "schema": "docara.page.v1",
  "title": "Instalación",
  "description": "Cómo instalar el proyecto.",
  "slug": "guides/install",
  "navigation": { "order": 20 },
  "reading": { "previous_next": false }
}
```

## Orden de herencia

Para `content/guides/install.md`, las capas se aplican en este orden:

:::steps
1. Valores integrados de Docara.
2. `docara.json`.
3. `section.json` opcional de la raíz.
4. `content/section.json`.
5. `content/guides/section.json`.
6. `content/guides/install.page.json`.
7. Markdown como contenido.

:::

Una capa posterior solo sustituye valores declarados de forma explícita. Un nivel más cercano solo puede sobrescribir un campo admitido. La combinación de objetos no autoriza claves desconocidas.

| Entrada | Resultado |
| --- | --- |
| Campo omitido | Conserva el valor heredado. |
| Objeto con parte de las claves | Combina los objetos de forma recursiva. |
| Array | Reemplaza por completo el array anterior. |
| Escalar | Reemplaza el valor anterior. |
| `{}` o `[]` en una rama de presentación | Error de esquema. |
| `{"$reset": true}` | Vacía la rama y deja un objeto vacío. |
| Restablecimiento con otras claves | Vacía la rama y la rellena con las nuevas claves. |

Para recuperar un valor del nivel superior, elimina el campo del nivel más cercano. Copiar todo el objeto efectivo a un nivel inferior oculta la procedencia de los valores e impide que se hereden futuras mejoras en los valores predeterminados.

La parte estructural de `layout` es una excepción. Tras un restablecimiento, Docara repone el `layout.key` registrado y el mapa completo de `layout.regions` para mantener una estructura verificable. `layout.container` vuelve al valor integrado `{"max": 7}` si no se proporciona uno nuevo en la misma configuración. Los ajustes de diseño anteriores del autor se eliminan.

La misma jerarquía se aplica a `examples.fullscreen`, `examples.wrap` y `code.wrap`. `fullscreen` activa la vista para probar el diseño adaptable de un ejemplo aislado. El nombre se conserva por compatibilidad. Los parámetros `fullscreen` y `wrap` de un `:::example` concreto se aplican después de la configuración efectiva y solo afectan a ese bloque.

## Ejemplos de herencia y restablecimiento

### Sobrescribir parte de un objeto

La identidad visual de la raíz puede tener title, label y logo. Esta sección cambia solo label:

```json
{
  "schema": "docara.section.v1",
  "branding": { "label": "API" }
}
```

Title y logo siguen heredándose.

### Restablecer y definir nuevos valores

Para eliminar los archivos de identidad visual heredados y conservar un nombre de texto:

```json
{
  "schema": "docara.page.v1",
  "branding": {
    "$reset": true,
    "title": "Versión para imprimir"
  }
}
```

La página resultante ya no hereda `logo`, `logo_dark`, `favicon` ni `label`.

### Restablecer sin definir valores

```json
{
  "schema": "docara.page.v1",
  "navigation": { "$reset": true }
}
```

En el plan efectivo, `navigation` se convierte en un objeto JSON vacío. La procedencia de la rama identifica el archivo de página. Los valores anteriores desaparecen, de modo que la página queda visible y sin orden explícito. Si omites la rama por completo en el archivo de página, en cambio, los valores anteriores se siguen heredando.

### Búsqueda

Esta sección excluye sus páginas del índice:

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

Una página puede vaciar la rama y definir el resultado completo:

```json
{
  "schema": "docara.page.v1",
  "search": {
    "$reset": true,
    "enabled": true,
    "indexed": true
  }
}
```

Si escribes solo `{"indexed": true}` sin restablecer la rama, se sigue heredando `enabled`.

### Navegación de lectura

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "$reset": true,
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 2,
    "previous_next": false
  }
}
```

El restablecimiento solo afecta a `reading`. La identidad visual, el diseño, la búsqueda y la navegación se heredan por separado.

### Regiones del diseño

Una sección puede desactivar el índice derecho de todos sus descendientes:

```json
{
  "schema": "docara.section.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": false }
    }
  }
}
```

Una página puede volver a activarlo:

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": true }
    }
  }
}
```

La lista `sections` se conserva por herencia. Si se define `sections` de forma explícita, el nuevo array sustituye por completo la composición anterior. Consulta [Regiones del diseño](/es/settings/layout-and-regions/).

El [ejemplo de composición entre sitio, sección y página](/es/examples/composition-inheritance/) muestra la identidad heredada, la sustitución de la barra lateral, el área lateral desactivada en la sección y restablecida en la página, y un pie activo solo para una página.

## De dónde procede el valor

Después de compilar, abre el registro situado junto al resultado:

```text
build_<environment>.docara/resolved-page-plans.json
```

Busca la página por `output` o `url` y sigue estos pasos:

1. Consulta el resultado en `resolved_page_plan.configuration`.
2. Toma el puntero JSON del campo, por ejemplo `/layout/container/max`.
3. Busca el mismo puntero en `provenance`.
4. Comprueba en `trace` el origen indicado y su SHA-256.

`@defaults` indica un valor integrado. `docara.json`, `section.json` o el archivo de página identifican el archivo exacto que define el valor. Si el puntero deja de existir tras un restablecimiento, el valor se eliminó. El puntero de la rama vaciada permanece y señala el archivo que la restableció. Los campos del registro se describen en [Esquemas JSON](/es/reference/schemas/#plan-de-página-resultante).

Para una sola página puedes consultar la misma información con este comando:

```bash
docara inspect page /ru/components/blocks/alert/ --json
docara build production --page=/ru/components/blocks/alert/
```

## Cuándo compilar todo el sitio

Los cambios en idiomas, direcciones, menús, textos compartidos de `lang.json`, esquemas o `section.json` requieren una compilación completa, pues afectan al menú, la búsqueda, los enlaces entre páginas y varios descendientes. Para ajustes o texto de una sola página se puede usar `build --page` si conservas el registro de una compilación completa.

## Véase también

- [docara.json](/es/reference/docara-json/): todos los campos del sitio.
- [section.json y page.json](/es/reference/section-and-page/): campos de secciones y páginas.
- [Identidad visual y tema](/es/settings/branding-and-theme/)
