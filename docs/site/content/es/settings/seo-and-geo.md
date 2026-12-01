---
description: Cómo facilitar que los buscadores y asistentes de IA encuentren un sitio Docara: qué genera la compilación, qué debes configurar y qué comprobar antes de publicar.
tags: [seo, geo, búsqueda, ia, llms, sitemap, robots, json-ld, tarjeta, share_image]
---

# SEO y GEO

El SEO ayuda a encontrar el sitio en los buscadores. El GEO (optimización para motores generativos) ayuda a ChatGPT, Claude, Perplexity, Alisa y otros asistentes o buscadores con IA a interpretar y citar la documentación. Docara se encarga de casi todo al configurar la dirección pública [`site_url`](/es/settings/site-address/#dirección-pública-site-url).

## Qué genera Docara

Una compilación con `site_url` proporciona:

- Un **mapa del sitio** `sitemap.xml` con todas las páginas indexables, sus traducciones y la fecha de la última modificación (`lastmod`).
- Un **`robots.txt`** que permite el rastreo e indica la ubicación del mapa.
- Una **dirección canónica** y enlaces a traducciones (`hreflang`) por página.
- Una **descripción** para los resultados de búsqueda y las tarjetas sociales.
- Una **tarjeta para redes sociales y aplicaciones de mensajería**: Open Graph y tarjeta de Twitter con título, descripción e imagen.
- **Archivos de datos estructurados** schema.org en formato JSON-LD que describen el sitio, el artículo con su idioma y fecha de modificación, y la ruta de navegación.
- **Archivos para IA:**
  - `llms.txt`, un índice del sitio según la convención de [llmstxt.org](https://llmstxt.org/).
  - `llms-full.txt`, el texto de todas las páginas del idioma principal reunido en un archivo.
  - Una copia de texto por página: `index.md` junto a `index.html`. La página la enlaza con `<link rel="alternate" type="text/markdown">`.
- Una **redirección desde la raíz** al idioma principal, con dirección canónica absoluta y `noindex`.

Sin `site_url`, la compilación local habitual no incluye estos archivos ni etiquetas.

## Qué debes configurar

1. **`site_url`** en `docara.json`: la dirección pública. Puedes definirla en el paso de publicación de CI, como se explica en [Dirección del sitio](/es/settings/site-address/).
2. **Descripción de cada página**: define `description` en los metadatos iniciales. Resume en una frase de hasta 160 caracteres qué encontrará el lector. Si no defines el campo, Docara toma el primer párrafo, pero una descripción redactada a propósito suele ser más útil.
3. **Imagen para redes sociales**: `branding.share_image`. Es opcional. Por defecto, Docara dibuja una imagen por idioma con el nombre del sitio, la descripción y la dirección. Para dar una imagen propia, usa PNG o JPEG de 1200 × 630. También se admite WebP, aunque algunas redes y aplicaciones no lo muestran. Con `false` se omite la imagen. Puedes cambiarla por sección o página en `section.json` o `<page>.page.json`. Cada idioma cuenta con su propio directorio de contenido, así que puedes usar imágenes localizadas.
4. **Descripción del sitio para IA**: `discovery.description`. Explica el producto en una o dos frases. En su ausencia, `llms.txt` utiliza la descripción de la portada.
5. **Acceso de rastreadores de IA**: `discovery.ai_crawlers`.

   | Valor | Efecto |
   |---|---|
   | `allow` (predeterminado) | Los rastreadores de IA pueden leer el sitio y los asistentes pueden citarlo. |
   | `deny` | `robots.txt` impide el rastreo a GPTBot, ClaudeBot, Google-Extended, PerplexityBot, CCBot y otros recopiladores de texto para IA. Los buscadores convencionales conservan el acceso. |

```json
{
  "site_url": "https://docs.example.com/",
  "discovery": {
    "description": "Documentación del producto Example: instalación, configuración y API.",
    "ai_crawlers": "allow"
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

## Cómo escribir páginas que los asistentes puedan interpretar

Un asistente de IA lee la página por partes y cita párrafos concretos. Para facilitar la lectura:

- Usa **un solo encabezado de primer nivel** y subtítulos claros que permitan localizar una respuesta.
- **Da la respuesta en la primera frase de la sección** y desarrolla después los detalles.
- **Mantén los mismos términos en todo el sitio.** Define cada término nuevo la primera vez que aparezca y añádelo al glosario.
- Incluye **código y comandos completos** e indica el lenguaje del bloque para que se puedan copiar sin modificarlos.
- Utiliza **enlaces descriptivos a páginas relacionadas** que indiquen el destino en lugar de decir «aquí».

El [informe de calidad](/es/authoring/documentation-quality/) comprueba la presencia y longitud de las descripciones, los encabezados, las frases largas y los términos.

## Raíz del sitio

Docara genera en la dirección principal (`https://docs.example.com/`) una página que redirige al idioma principal. Los buscadores pueden interpretarla, aunque una redirección 301 del servidor resulta más fiable. Si el alojamiento lo permite, configúrala. Consulta [Alojar el sitio](/es/build/hosting/#redirección-desde-la-raíz-del-sitio) para ver ejemplos.

## Fechas de modificación

La fecha de cada página corresponde al último commit de Git que cambió su archivo de origen. Aparece en `sitemap.xml` (`lastmod`), en los datos estructurados (`dateModified`) y en `_docara/page-metadata.json`.

La CI debe poder leer el historial de Git. En GitHub Actions, configura `fetch-depth: 0` en el paso `actions/checkout`. De lo contrario, todas las páginas tendrán la fecha del último commit. Si las fuentes no están en Git, la compilación se completa sin fechas.

## Comprobaciones antes de publicar

1. Compila el sitio con `site_url` y ejecuta `verify-static`. Comprueba `sitemap.xml`, `robots.txt`, `llms.txt` y los enlaces que contienen.
2. Ejecuta `docara qa report` y corrige las descripciones que el informe marque como vacías o demasiado largas.
3. Abre `llms.txt` y `llms-full.txt` en un navegador. Comprueba si permiten identificar de qué trata el sitio sin contexto adicional.
4. Prueba la tarjeta del enlace en una aplicación de mensajería o en el [validador de tarjetas](https://www.opengraph.xyz/) y comprueba los datos estructurados con la [prueba de resultados enriquecidos](https://search.google.com/test/rich-results).
5. Envía `sitemap.xml` a Yandex Webmaster y Google Search Console.

## Véase también

- [Dirección del sitio y buscadores](/es/settings/site-address/): contenido de `sitemap.xml`, `robots.txt` y `llms.txt`.
- [Identidad visual y tema](/es/settings/branding-and-theme/): logotipo e imagen para redes sociales.
- [Campos de docara.json](/es/reference/docara-json/#dirección-y-publicación)
