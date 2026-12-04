---
description: "Todos los campos de section.json y page.json con su descripción, valor predeterminado, tipo y regla de validación, además de los campos de presentación compartidos y las claves de metadatos de página."
tags: [section-json, page-json, front-matter, configuración, campos]
---

# section.json y page.json

`section.json` configura la página de presentación que acompaña al directorio y todas las páginas que contiene. Con `<page>.page.json` puedes ajustar una sola página y definir también `description` y `slug`. Consulta cómo funcionan la herencia y el restablecimiento en [Sitio, sección y página](/es/settings/levels-and-inheritance/).

## Cómo leer las tablas de campos

Durante la compilación, Docara genera las tablas a partir de JSON Schema. Si omites un campo, se aplica el valor del nivel superior: el de `section.json` del directorio superior más cercano o el de `docara.json`. La línea «Valor predeterminado» muestra el valor integrado que se aplica si el campo no se define en ningún nivel. «Datos técnicos» indica el tipo, la regla de validación y la ubicación en el esquema.

## section.json

### Opciones generales

:::schema_reference {schema=section scope=section fields=schema,version,title,locale,preset}
:::

### Apariencia

:::schema_reference {schema=section scope=section fields=branding,settings,layout}
:::

### Menú, lectura y búsqueda

:::schema_reference {schema=section scope=section fields=navigation,header_navigation,reading,search}
:::

### Ejemplos y código

:::schema_reference {schema=section scope=section fields=examples,code}
:::

## page.json

### Opciones generales

:::schema_reference {schema=page scope=page fields=schema,version,title,description,slug,locale,preset}
:::

### Apariencia

:::schema_reference {schema=page scope=page fields=branding,settings,layout}
:::

### Menú, lectura y búsqueda

:::schema_reference {schema=page scope=page fields=navigation,header_navigation,reading,search}
:::

### Ejemplos y código

:::schema_reference {schema=page scope=page fields=examples,code}
:::

## Campos de presentación compartidos

Estos grupos de opciones son iguales en los tres niveles. La tabla se genera a partir de `presentation.schema.json`.

:::schema_reference {schema=presentation scope=shared}
:::

## Metadatos de Markdown

El bloque de metadatos (front matter) al principio de una página Markdown solo admite las claves `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile` y `composition_recipe`. Consulta la función de cada una en [Markdown](/es/authoring/markdown/#metadatos-de-la-página).
