---
description: "Configuración de Docara: niveles, direcciones, SEO y GEO, identidad visual, temas, diseño, búsqueda y preferencias de lectura. Por dónde empezar y cómo comprobar el resultado."
tags: [ajustes, configuración, docara-json]
---

# Configuración del sitio

Docara valida archivos JSON en tres niveles: el sitio (`docara.json`), la sección (`section.json`) y la página (`<page>.page.json`). Identifica qué quieres cambiar, edita el archivo correspondiente y comprueba el plan efectivo de la página.

## Secciones

- [Sitio, sección y página](/es/settings/levels-and-inheritance/): qué se configura
  en cada nivel, cómo heredar o restablecer valores y cómo identificar su origen.
- [Dirección del sitio y buscadores](/es/settings/site-address/):
  `base_url`, `site_url`, `sitemap.xml`, `robots.txt` y `llms.txt`.
- [SEO y GEO](/es/settings/seo-and-geo/): cómo encuentran el sitio los buscadores y los
  asistentes de IA, qué debes configurar y qué conviene comprobar antes de publicar.
- [Identidad visual y tema](/es/settings/branding-and-theme/): logotipo, nombre,
  icono del sitio, colores y temas claro y oscuro.
- [Regiones del diseño](/es/settings/layout-and-regions/): presentación, anchura,
  barras de desplazamiento, cabecera, menú, índice y pie de página.
- [Búsqueda](/es/settings/search/): índice, exclusión de páginas y sinónimos.
- [Navegación de lectura](/es/settings/reading/): ruta de navegación, índice
  de la página y enlaces a otras páginas.
- [Preferencias de lectura](/es/settings/reader-preferences/): tema, tamaño de letra y
  anchura de texto que puede elegir cada lector.

Consulta [Sitios multilingües](/es/authoring/multilingual-site/) para los idiomas y traducciones, y [Menú y secciones](/es/authoring/navigation/) para la navegación. La referencia enumera los campos, sus tipos y valores predeterminados en [docara.json](/es/reference/docara-json/) y en [section.json y page.json](/es/reference/section-and-page/).

## Cómo cambiar la configuración

1. Busca el campo en la referencia y comprueba en qué nivel se admite.
2. Modifica `docara.json`, el `section.json` más cercano, el archivo de la página o
   sus metadatos Markdown según lo permita el esquema.
3. Ejecuta `docara doctor`, compila la página con `build --page` y ejecuta
   `verify-static`. Si cambias la estructura compartida, compila todo el sitio.
4. Si el valor difiere del esperado, consulta su origen en el
   [plan de la página](/es/settings/levels-and-inheritance/#de-dónde-procede-el-valor).
