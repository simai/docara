---
description: "Consulta todos los campos de docara.json, sus descripciones, valores predeterminados, tipos y reglas de validación. Docara genera las tablas a partir de JSON Schema durante la compilación."
tags: [docara-json, configuración, campos, esquema]
---

# docara.json

`docara.json` configura todo el sitio. Es el único lugar donde se establecen la raíz del contenido, la ruta base y la URL pública, el registro de idiomas y las reglas de enrutamiento, la versión de la documentación, el archivo de redirecciones, el panel de lectura, el archivo de bloqueo de SIMAI Framework y el espacio de nombres de los componentes Smart del proyecto. Los campos de presentación, menú y lectura que definas aquí se aplicarán por defecto a todas las páginas.

## Cómo leer las tablas de campos

Durante la compilación, Docara genera estas tablas a partir de JSON Schema y de su código, por lo que incluyen todos los campos de `docara.json`. La línea «Valor predeterminado» bajo la descripción indica el valor que se aplica si omites el campo. Si no aparece, el campo es obligatorio o la función permanece desactivada hasta que lo configures. En «Datos técnicos» encontrarás el tipo, la regla de validación y la ubicación en el esquema.

Puedes definir también los campos de presentación, menú y lectura en `section.json` y `<page>.page.json`. Consulta [section.json y page.json](/es/reference/section-and-page/) y, para conocer las reglas de herencia, [Sitio, sección y página](/es/settings/levels-and-inheritance/).

## Opciones generales

:::schema_reference {schema=site scope=site fields=schema,version,title,preset,framework_lock,content_root,documentation_version}
:::

## Dirección y publicación

Consulta [Dirección del sitio y motores de búsqueda](/es/settings/site-address/).

:::schema_reference {schema=site scope=site fields=base_url,site_url,discovery,redirects_file,not_found,page_transforms,portal}
:::

## Idiomas y traducciones

Consulta [Idiomas y rutas](/es/authoring/multilingual-site/).

:::schema_reference {schema=site scope=site fields=locale,default_locale,authoring_locale,locales,locale_routing,translation_tracking}
:::

## Apariencia

Consulta [Marca y tema](/es/settings/branding-and-theme/) y [Regiones del diseño](/es/settings/layout-and-regions/).

:::schema_reference {schema=site scope=site fields=theme,branding,settings,layout,effects}
:::

## Menú, lectura y búsqueda

Consulta [Menú y secciones](/es/authoring/navigation/), [Contexto de lectura](/es/settings/reading/), [Búsqueda](/es/settings/search/) y [Panel de lectura](/es/settings/reader-preferences/).

:::schema_reference {schema=site scope=site fields=navigation,header_navigation,header,reading,search,reader_preferences}
:::

## Ejemplos, código y extensiones

:::schema_reference {schema=site scope=site fields=examples,code,documentation_tracking,smart}
:::
