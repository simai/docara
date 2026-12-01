---
description: Cómo alojar build_production en nginx, Apache, GitHub Pages, Netlify o S3. Solo la máquina de compilación necesita PHP, Composer y Node.js.
tags: [despliegue, alojamiento, deploy]
---

# Alojar el sitio

`build production` genera archivos estáticos que se pueden servir directamente desde `build_production/` con nginx, Apache, GitHub Pages, Netlify, almacenamiento compatible con S3 con acceso web u otro alojamiento estático. Solo el entorno donde se compila el sitio necesita PHP, Composer y Node.js.

## Antes de subir los archivos

Compila y verifica exactamente el directorio que vas a subir:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` comprueba el directorio estático sin ejecutar código PHP del proyecto. Verifica las páginas del manifiesto y los archivos HTML, los enlaces locales y sus `#fragment`, la unicidad de los `id` de HTML, los recursos, el índice de búsqueda, los planes de página resueltos, las redirecciones, el catálogo de componentes, la correspondencia de los recursos de SIMAI Framework y los registros de compilación. Si el código de salida no es cero, detén la carga. Consulta [Verificar el resultado estático](/es/build/verify/).

Sube todo el contenido de `build_production/` sin modificarlo. Los registros de compilación se guardan al lado, en `build_production.docara/`, y no hacen falta en el alojamiento público. Para la vista previa local utiliza `serve production --no-build`. Con `file://` no funcionan las rutas legibles, `base_url`, la búsqueda ni la carga de recursos.

## Rutas

Cada página ocupa un directorio con un `index.html`. Por ejemplo, `/guides/install/` corresponde a `guides/install/index.html`. El alojamiento debe servir `index.html` al recibir una solicitud de directorio. La mayoría de los servicios estáticos lo hace por defecto.

nginx:

```nginx
server {
    root /var/www/docs/current;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }
}
```

Apache (`.htaccess` o configuración del servidor virtual):

```apache
DirectoryIndex index.html
```

## Alojamiento en un subdirectorio

Si el sitio se abre en `https://example.com/docs/` u otro subdirectorio, define `base_url` en `docara.json` antes de compilar:

```json
{
  "base_url": "/docs/"
}
```

Docara aplica el prefijo a los enlaces, los recursos y la búsqueda. `verify-static` comprueba el directorio respecto al mismo prefijo. También se aplica a los enlaces que el autor escribe desde la raíz: `[Inicio rápido](/es/start/quick-start/)` en Markdown, los `href` de `header_navigation`, las direcciones de vistas previas internas, imágenes como `![Diagrama](/es/guide/scheme.png)`, `srcset` y el `poster` de un vídeo. Así puedes compilar el mismo contenido para la raíz o para un subdirectorio. Sube `build_production/` al directorio que el servidor publica en `/docs/`. Evita corregir los enlaces a mano después de compilar. Para un sitio de proyecto en GitHub Pages, la dirección suele ser `https://<owner>.github.io/<repository>/` y `base_url` es `"/<repository>/"`.

## Redirects

Por cada entrada de `redirects.json` se genera una página HTML en la dirección anterior. `old/route/index.html` contiene un enlace canónico, `noindex`, una actualización mediante meta refresh y un enlace visible al destino nuevo. No necesitas configurar redirecciones en el servidor. Si el alojamiento admite HTTP 301, puedes añadir reglas por separado y conservar las páginas de redirección estáticas. Consulta [Redirecciones](/es/authoring/redirects/).

## Redirección desde la raíz del sitio

Docara genera una página en la raíz del sitio (`/` bajo `base_url`) que redirige al idioma principal, por ejemplo `/ru/`. Incluye la dirección canónica completa y `noindex` para los buscadores. Una redirección 301 del servidor comunica la nueva dirección inmediatamente al rastreador. Si el alojamiento la admite, añade una regla:

- **nginx:**

  ```nginx
  location = / {
      return 301 /ru/;
  }
  ```

- **Apache** (`.htaccess` en la raíz):

  ```apache
  RedirectMatch 301 ^/$ /ru/
  ```

- **Netlify y Cloudflare Pages** (archivo `_redirects` en la raíz de la compilación):

  ```text
  /  /ru/  301
  ```

La página estática de redirección se mantiene para la vista previa local y los servidores que no admiten reglas propias.

## Copias de las páginas en texto

Si configuras `site_url`, cada `index.html` incluye al lado un `index.md` con una copia en texto para asistentes de IA. El servidor debe mostrar los archivos como texto, sin forzar la descarga. nginx no asigna un tipo a `.md` por defecto. Añádelo así:

```nginx
types {
    text/markdown md;
}
```

Consulta [SEO y GEO](/es/settings/seo-and-geo/) para más información sobre las copias y los archivos para IA.

## Página 404

La compilación genera `404.html` en la raíz del sitio, bajo `base_url`. La página de error utiliza la cabecera, navegación, búsqueda y tema habituales. Incluye un título, una explicación breve, un enlace a la página principal y otro que abre la búsqueda (sin JavaScript, lleva a la página principal). Los textos se toman del idioma principal del sitio (`default_locale`). Docara incluye versiones en inglés y ruso.

El servidor puede devolverla para cualquier dirección inexistente, como `/ru/a/b/c/`. Todos sus enlaces, estilos, scripts y el índice de búsqueda utilizan direcciones desde la raíz con `base_url`, por lo que funcionan a cualquier profundidad.

La página incorpora `<meta name="robots" content="noindex">`. Queda fuera de los buscadores, la navegación, el índice de búsqueda, `sitemap.xml`, `llms.txt` y `_docara/page-metadata.json`.

### Activarla en el alojamiento

Configura el servidor para que entregue `404.html` cuando falte una dirección y conserve el código HTTP 404.

- **nginx:**

  ```nginx
  server {
      root /var/www/docs/current;
      index index.html;
      error_page 404 /404.html;

      location / {
          try_files $uri $uri/ =404;
      }
  }
  ```

- **Apache** (`.htaccess` o configuración del servidor virtual):

  ```apache
  ErrorDocument 404 /404.html
  ```

- **GitHub Pages** sirve automáticamente el `404.html` de la raíz, igual que Netlify.
- **Almacenamiento compatible con S3:** define `404.html` como documento de error en la configuración de sitio estático.

Para un sitio en un subdirectorio, añade `base_url` a la ruta. Por ejemplo, usa `/docs/404.html` en lugar de `/404.html` en nginx y Apache.

### Personalizar el texto

Los textos corresponden a las claves `error.not_found.*` del `lang.json` del idioma principal:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "error": {
    "not_found": {
      "title": "Página no encontrada",
      "message": "Puede que la página haya cambiado de dirección. Ve al inicio o utiliza la búsqueda.",
      "home": "Ir al inicio",
      "search": "Buscar en la documentación"
    }
  }
}
```

Para sustituir todo el contenido, crea `404.md` en la raíz del contenido del idioma principal, por ejemplo `content/es/404.md`. Es una página Markdown normal con metadatos y componentes. Docara la publica como `404.html` en lugar de `/es/404/`, añade `noindex`, la excluye de la navegación y la búsqueda y desactiva la ruta de navegación, el índice y los enlaces anterior/siguiente. Añade tú los enlaces al inicio y a la búsqueda. `#docara-search` abre la búsqueda como en la página integrada. Sin JavaScript o en sitios sin búsqueda lleva al inicio. Consulta [Búsqueda local](/es/settings/search/#enlace-para-abrir-la-búsqueda).

```markdown
# Página no encontrada

Comprueba la dirección, vuelve al [inicio](/es/) o
[abre la búsqueda](#docara-search).
```

Escribe los enlaces desde la raíz del sitio (`/es/start/`). La compilación añadirá `base_url` y convertirá los enlaces e imágenes relativos en direcciones desde la raíz, tomando `/es/404/` como dirección de la página.

### Desactivarla

```json
{
  "not_found": {
    "enabled": false
  }
}
```

Al desactivar esta función, se recupera el comportamiento anterior a `404.html`. No se genera el archivo y, si existe `404.md`, se publica como una página normal en `/es/404/`.

### Varios idiomas y portales

Cada sitio tiene un único `404.html` en su idioma principal, ya que el servidor entrega el mismo archivo para todas las direcciones inexistentes. Docara no genera un `/en/404.html` por separado para otros idiomas. El archivo `content/en/404.md` sigue siendo una página normal en `/en/404/` y se excluye de `sitemap.xml`.

Una compilación de portal no genera `404.html` porque el portal gestiona ese archivo. Si estableces `"not_found": {"enabled": true}`, la compilación se detiene con `PORTAL_NOT_FOUND_PAGE_FORBIDDEN`. Consulta [Compilar para un portal](/es/build/portal/).

## Caché

Los recursos compartidos se publican una sola vez en `<base_url>_docara/`. Los archivos cuya ruta incluye la revisión o el SHA-256 reciben una nueva dirección con cada cambio, por lo que se pueden guardar en caché durante mucho tiempo:

- `_docara/docara-shell.<sha256>.css`: estilos de la interfaz compartidos entre páginas, de cuatro a seis archivos por página de media;
- `_docara/brand/<sha256>.*`;
- `_docara/vendor/simai-framework/runtime/<revision>/**`.

Para estos archivos puedes usar `Cache-Control: public, max-age=31536000, immutable`. Sirve las páginas HTML y otros archivos de `_docara/` sin hash en su ruta, como `_docara/search-index.json` y `_docara/search.js`, sin `immutable` y con revalidación mediante `ETag` o `Last-Modified`. Las páginas añaden parámetros de versión a algunos recursos (`?docara_v=…`, `?sf_v=…`), por lo que la clave de caché de la CDN debe incluir la cadena de consulta.

```nginx
location ~ ^/_docara/(docara-shell\.[0-9a-f]{64}\.css$|brand/[0-9a-f]{64}\.|vendor/simai-framework/runtime/) {
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

Si publicas en un subdirectorio, añade el prefijo `base_url` al inicio de la expresión.

## Archivos de los ejemplos

Los ejemplos con `preview=sandbox` se ejecutan en un marco aislado sin dirección propia que el navegador trata como otro origen. Para que el marco pueda leer las fuentes y la lista de nombres de iconos de SIMAI Framework, el servidor debe devolver `Access-Control-Allow-Origin: *` para esos archivos. Sin la cabecera faltarán los iconos y la fuente Inter, y el selector de iconos quedará vacío.

```nginx
location ~ ^/_docara/vendor/simai-framework/runtime/.+\.(woff2|otf)$|^/_docara/vendor/simai-framework/runtime/.+/core/contracts/icon-names\.v1\.json$ {
    add_header Access-Control-Allow-Origin "*";
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

La cabecera solo es necesaria para esos archivos. GitHub Pages la añade a todos automáticamente.

## Particularidades de cada plataforma

- **GitHub Pages.** Al publicar mediante GitHub Actions (`actions/upload-pages-artifact`), sube `build_production/` como artefacto. Si publicas desde una rama, añade un archivo vacío `.nojekyll` en su raíz. De lo contrario, Jekyll omitirá `_docara/` porque su nombre comienza por un guion bajo.
- **Netlify y servicios similares.** Define `build_production` como directorio de publicación. Si la compilación se ejecuta en el servicio, su entorno necesita PHP 8.2+, Composer y Node.js 20+. También puedes compilar y verificar en CI y subir el directorio generado.
- **Almacenamiento compatible con S3.** Activa el modo de sitio estático y utiliza `index.html` como documento de índice para servir direcciones de directorios. Si hay una CDN por delante del almacenamiento, comprueba que también sirve `index.html` en rutas anidadas.

## Después de subir el sitio

Abre la raíz y una página anidada. Prueba los estilos, la búsqueda, un enlace `#fragment` y una página de redirección. Visita una dirección inexistente con varios niveles: el servidor debe devolver HTTP 404 y mostrar `404.html` con sus estilos y búsqueda. Consulta [Publicar y revertir una versión](/es/build/publish/) para el proceso con directorio de preproducción, resumen de comprobación y vuelta a una versión anterior.
