---
description: Cómo compilar un sitio Docara para una ruta de un portal y generar un archivo de distribución con su suma de comprobación y su registro.
---

# Compilar para un portal

Un portal reúne varios productos en un mismo sitio, como `https://portal.example.com/`. Cada producto ocupa una ruta, por ejemplo `/ru/acme/docs/`. El portal gestiona la página principal, el prefijo de idioma y los archivos de alojamiento. La sección `portal` de `docara.json` permite compilar un sitio para esa ruta. `portal-artifact` empaqueta el resultado en tres archivos que el portal descarga, verifica y distribuye en sus rutas.

## Configuración

Utiliza una configuración de sitio independiente: un solo idioma, la ruta del portal como `base_url`, la dirección completa como `site_url` y la sección `portal`.

```json
{
  "default_locale": "ru",
  "locales": {
    "ru": {
      "label": "Ruso",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "default_unprefixed",
    "root": "default_locale",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": false
  },
  "base_url": "/ru/acme/docs/",
  "site_url": "https://portal.example.com/ru/acme/docs/",
  "portal": {
    "product": "acme-docs",
    "home_url": "https://portal.example.com/ru/",
    "home_label": "portal.example.com"
  }
}
```

| Clave | Obligatoria | Valor |
|---|---|---|
| `portal.product` | Sí | Identificador del producto en el registro del portal. Admite letras latinas minúsculas, dígitos y guiones, y debe empezar por una letra. Forma parte de los nombres de los archivos de distribución. |
| `portal.home_url` | Sí | Dirección `https` absoluta de la página principal del portal. La cabecera de cada página enlaza con ella. |
| `portal.home_label` | No | Texto del enlace a la página principal del portal, de hasta 80 caracteres. Por defecto se utiliza el nombre del host de `home_url`. |

La compilación se detiene con un error explícito si:

- Falta `site_url` (`PORTAL_SITE_URL_REQUIRED`).
- Se configura más de un idioma (`PORTAL_SINGLE_LOCALE_REQUIRED`). Cada idioma se compila por separado para su propia ruta en el portal.
- `locale_routing.strategy` difiere de `default_unprefixed` (`PORTAL_UNPREFIXED_ROUTING_REQUIRED`). La ruta del portal ya contiene el prefijo de idioma, por lo que las páginas internas no lo repiten.

Los sitios sin sección `portal` se compilan de la forma habitual.

## Cambios en el resultado

- El `canonical` de cada página contiene la dirección completa en el portal: `site_url` más la ruta de la página.
- La cabecera comienza con un enlace a `portal.home_url` y lleva `data-portal-shell="header"`. El pie lleva `data-portal-shell="footer"`. El portal comprueba mediante estos atributos que la página utiliza la interfaz compartida.
- `llms.txt` se mantiene y enlaza con las páginas y con `_docara/page-metadata.json` mediante direcciones del portal. El propio portal genera `sitemap.xml` y `robots.txt`.
- Si el contenido o los recursos intentan publicar `CNAME`, `.nojekyll`, `robots.txt`, `sitemap.xml` o `404.html` en la raíz, la compilación falla con `PORTAL_FILE_COLLISION`.
- El portal responde a las direcciones inexistentes, por lo que no se genera la [página 404](/es/build/hosting/#página-404) `404.html`. Configurar `"not_found": {"enabled": true}` en este modo provoca `PORTAL_NOT_FOUND_PAGE_FORBIDDEN`. El archivo `404.md` se publica como una página normal en `404/`.
- Los enlaces escritos para un sitio con prefijo de idioma apuntan a páginas internas sin ese prefijo. Por ejemplo, `[Inicio](/ru/start/quick-start/)` se convierte en `/ru/acme/docs/start/quick-start/` al compilar para `/ru/acme/docs/`. Los enlaces desde la raíz del sitio (`/start/`) funcionan de la misma manera.
- El índice de búsqueda, los recursos, los medios y los marcos de los ejemplos quedan dentro de la compilación y sus direcciones parten de `base_url`.

Compila y verifica el sitio del portal como cualquier otro:

```bash
php vendor/bin/docara build portal
php vendor/bin/docara verify-static build_portal
```

Para las compilaciones de portal, `verify-static` comprueba `llms.txt` y la ausencia de archivos reservados al portal. Los errores incluyen `reference: "@discovery-files"`.

## Empaquetar una versión

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

El comando lee `build_<environment>` (por defecto `build_production`) y la sección `portal` de `docara.json`. Escribe los siguientes archivos en `--output` (por defecto `build_<environment>.portal/`):

| Archivo | Contenido |
|---|---|
| `<product>-<version>-portal.tar.gz` | Sitio compilado con `index.html` en la raíz del archivo. |
| `<product>-<version>-portal.tar.gz.sha256` | SHA-256 del archivo en formato `sha256sum`. |
| `<product>-<version>-portal-receipt.json` | Registro `simai.io.portal-artifact` de versión 1. |

`<version>` se toma de `--product-version` o `--release`, sin la `v` inicial.

```bash
php vendor/bin/docara portal-artifact portal \
  --release=v1.2.0 \
  --repository=acme/docs \
  --commit="$(git rev-parse HEAD)" \
  --output=portal-out
```

Ejemplo de registro:

```json
{
    "schema": "simai.io.portal-artifact",
    "version": 1,
    "product": "acme-docs",
    "release": "v1.2.0",
    "repository": "acme/docs",
    "commit": "<40 hex>",
    "locale": "ru",
    "base_path": "/ru/acme/docs/",
    "archive": "acme-docs-1.2.0-portal.tar.gz",
    "sha256": "<64 hex>",
    "files": 1706,
    "framework_pair": "ui-<12 hex>",
    "docara_version": "3.6.0"
}
```

`files` indica el número de archivos, `framework_pair` identifica la pareja de SIMAI Framework que cargan las páginas y `docara_version` es la versión de Docara que creó el paquete.

Antes de escribir, el comando valida la compilación y falla con `PORTAL_PAGE_INVALID`, `PORTAL_FILE_COLLISION`, `PORTAL_INDEX_MISSING` o `PORTAL_BUILD_LINK` si:

- Hay un enlace simbólico o un archivo reservado al portal.
- Falta `index.html` en la raíz.
- Alguna página carece de `<html lang>` con el idioma de la compilación, un `<title>` no vacío, una descripción o un enlace a la página principal del portal.
- El `canonical` de alguna página queda fuera de `site_url`.
- Las páginas cargan parejas de Framework distintas.

Si el bloque de metadatos de una página no incluye `description`, se utiliza el primer párrafo. Si no hay párrafo, añade `description` a los metadatos. Las páginas de redirección no necesitan descripción: su `canonical` apunta al destino dentro de `base_url`.

## Reproducibilidad del archivo

Para que compilaciones idénticas den lugar a archivos idénticos byte a byte:

- Las entradas tar se ordenan por ruta y los directorios preceden a su contenido.
- Cada entrada tiene fecha de modificación 0 y propietario `root` (0:0). Los permisos son `0644` para archivos y `0755` para directorios.
- La cabecera gzip es fija: sin nombre de archivo, con fecha 0 y sin sistema operativo definido.

Los bytes comprimidos dependen de la implementación de zlib. Compara archivos generados en la misma plataforma. Genera el archivo canónico en un único entorno, por ejemplo la CI del proyecto. El portal fija su SHA-256 a partir del registro.

Desde la versión 3.5.0, la documentación de Docara se publica únicamente en GitHub Pages. El flujo de publicación de Docara ya no compila ni adjunta su propio archivo de portal, pero la sección `portal` y el comando `portal-artifact` siguen disponibles para los proyectos.

Después de descargar, comprueba:

```bash
sha256sum -c acme-docs-1.2.0-portal.tar.gz.sha256
jq -r .sha256 acme-docs-1.2.0-portal-receipt.json
```

Los dos valores deben coincidir.
