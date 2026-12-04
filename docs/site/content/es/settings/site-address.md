---
description: Ruta base con base_url y dirección pública con site_url: mapa del sitio, robots.txt, llms.txt, direcciones canónicas, tarjetas sociales y título de la pestaña.
tags: [site_url, base_url, sitemap, robots, llms, seo, dirección]
---

# Dirección del sitio y buscadores

## Ruta base: base_url

`base_url` es la ruta desde la que el servidor publica el sitio. Utiliza `"/"` en la raíz del dominio o, por ejemplo, `"/docs/"` para un subdirectorio. Configúrala antes de compilar para producción. El generador la añade a los enlaces internos y a las direcciones de archivos, y `verify-static` comprueba que los enlaces permanezcan dentro de ella.

## Dirección pública: site_url

`site_url` es la dirección pública absoluta: el origen seguido de `base_url`. Su ruta debe coincidir con `base_url`. En caso contrario, la compilación se detiene con `SITE_URL_BASE_MISMATCH`.

```json
{
  "base_url": "/docara/",
  "site_url": "https://simai.github.io/docara/",
  "discovery": {
    "description": "Documentación de Docara.",
    "llms_links": [
      {"title": "Manifiesto de IA", "path": "ai.json", "description": "Índice de documentación legible por máquinas"}
    ]
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

Al definir `site_url`, la compilación también:

- Genera `sitemap.xml`, `robots.txt`, `llms.txt` y `llms-full.txt` en la raíz del sitio bajo `base_url`.
- Genera una copia de texto `index.md` junto a cada página indexable.
- Convierte en absolutos los enlaces `canonical` y `hreflang` de cada página y la dirección canónica de las redirecciones.
- Añade datos estructurados schema.org (JSON-LD): `WebSite`, `TechArticle` (o `WebPage` para la portada del idioma) con `inLanguage`, `dateModified` e imagen, y `BreadcrumbList` en páginas que tengan una ruta de navegación.
- Añade los campos de Open Graph y de tarjeta de Twitter: `og:title`, `og:description`, `og:url`, `og:type` (`website` en la portada de cada idioma y `article` en las demás páginas), `og:locale`, `og:locale:alternate` para las traducciones, `og:site_name`, `twitter:card`, `og:image` y `twitter:image`.

**`sitemap.xml`** enumera cada página publicada e indexable con su dirección absoluta y `lastmod`, la fecha del último commit Git que modificó el archivo de origen (si no hay Git, se omite la fecha). Las páginas traducidas incluyen enlaces `xhtml:link hreflang` a todas sus traducciones. Se excluyen borradores (`draft: true`), páginas con `noindex: true` en los metadatos, redirecciones, `404.html`, otras páginas de error cuya ruta termina en un código 4xx o 5xx (como `404/`) y páginas que, en modo `publish-current`, muestran el original en lugar de la traducción.

**`robots.txt`** permite rastrear el sitio e indica la ubicación de `sitemap.xml`. Con `discovery.ai_crawlers: "deny"` impide además el rastreo por recopiladores de texto para IA como GPTBot, ClaudeBot, Google-Extended, PerplexityBot y CCBot. Los buscadores convencionales siguen teniendo acceso. Los rastreadores consultan `robots.txt` en la raíz del dominio. Para un sitio en un subdirectorio, como un proyecto de GitHub Pages, resulta útil si la raíz sirve el mismo archivo o indica dónde está el mapa del sitio.

**`llms.txt`** sigue la convención de [llmstxt.org](https://llmstxt.org/). Empieza con el nombre del sitio y la descripción (`discovery.description` o, en su defecto, la descripción de la portada del idioma principal). Después enumera las secciones de primer nivel del menú de ese idioma con sus enlaces y descripciones, las portadas de otros idiomas y los archivos legibles por máquinas: los enlaces de `discovery.llms_links`, `sitemap.xml` y `_docara/page-metadata.json`. Las rutas de `llms_links` parten de `base_url`. El archivo puede generarse después de compilar (por ejemplo, un `ai.json` creado por otro script), pero debe existir al ejecutar `verify-static`.

**`llms-full.txt`** reúne el texto de todas las páginas indexables del idioma principal. Cada página comienza con título, descripción y dirección, y todos los enlaces internos son absolutos. El **`index.md`** que acompaña a cada página contiene su copia individual. El HTML lo enlaza mediante `<link rel="alternate" type="text/markdown">`. Solo se generan copias de las páginas escritas en Markdown, sin los metadatos iniciales ni los bloques `:::preserved`. Consulta [SEO y GEO](/es/settings/seo-and-geo/) para saber cómo escribir páginas para IA y por qué son útiles estas copias.

`branding.share_image` define la imagen para redes sociales: un PNG o JPEG del proyecto (algunas redes no admiten WebP), `"auto"` o `false`. Con el valor predeterminado `"auto"`, Docara genera una imagen de 1200 × 630 por idioma con el nombre del sitio, la descripción de la portada (para el idioma principal, `discovery.description`) y la dirección. Se necesitan las extensiones GD y FreeType de PHP; sin ellas no se genera la imagen. Se admite texto en alfabetos latino, cirílico y griego. Los demás sistemas de escritura no se incluyen en la imagen. Utiliza `false` para omitirla. Puedes sobrescribir el valor por sección o página en `section.json` o `*.page.json`. Sin `site_url` la imagen no se publica.

Sin `site_url`, la compilación no crea estos archivos ni etiquetas. Si el contenido ya publica `robots.txt`, `sitemap.xml`, `llms.txt` o `llms-full.txt` en la raíz, definir `site_url` provoca `DISCOVERY_FILE_COLLISION`.

Con `site_url` configurado, `verify-static` comprueba que los tres archivos existan y sean válidos. `sitemap.xml` debe ser un urlset válido con todas y solo las páginas generadas e indexables, situadas bajo `site_url`. Los enlaces `hreflang` deben apuntar a páginas del idioma indicado. `robots.txt` debe coincidir con el resultado esperado y todos los enlaces de `llms.txt` deben apuntar a archivos de la compilación bajo `site_url`.

Un sitio compilado para una ruta de portal añade `portal` junto a `site_url`. Entonces solo genera `llms.txt` y deja `sitemap.xml` y `robots.txt` a cargo del portal. Consulta [Compilar para un portal](/es/build/portal/).

En CI puedes configurar `site_url` en el mismo paso que `base_url`. En GitHub Pages ambos valores los proporciona `actions/configure-pages`:

```bash
jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
  '.base_url = $base | .site_url = $site' docara.json > docara.json.pages
mv docara.json.pages docara.json
```

Aquí `BASE_PATH` es `steps.pages.outputs.base_path` y `SITE_URL` es `steps.pages.outputs.base_url`. Así se compila <https://simai.github.io/docara/>.

## Título de la pestaña

El `<title>` tiene el formato «Título de la página — Nombre del sitio». Cuando ambos coinciden, normalmente en la portada, el nombre aparece una sola vez: `<title>Docara</title>`.

## Véase también

- [Alojar el sitio](/es/build/hosting/): `base_url` en distintas plataformas.
- [Compilar para un portal](/es/build/portal/)
- [Campos de dirección y publicación de docara.json](/es/reference/docara-json/#dirección-y-publicación)
