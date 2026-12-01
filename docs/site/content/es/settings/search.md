---
description: "Búsqueda en el navegador: habilitarla, excluir páginas, contenido del índice, sinónimos con etiquetas, enlaces para abrir la búsqueda y diagnóstico."
tags: [búsqueda, search, índice, sinónimos, etiquetas]
---

# Búsqueda

Docara genera el índice de búsqueda al compilar el sitio estático. La búsqueda se ejecuta en el navegador, sin enviar las consultas a un servicio externo ni necesitar una base de datos en el servidor.

## Activar la búsqueda

Añade estos ajustes a `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

- `enabled` muestra el botón y la ventana de búsqueda en las páginas del ámbito actual.
- `indexed` incorpora las páginas del ámbito al índice.

Ambos ajustes se heredan a través de `section.json` y del archivo de la página. Esta rama admite `$reset` igual que branding, layout, navigation y settings. Consulta el [ejemplo](/es/settings/levels-and-inheritance/#búsqueda). Si cambias la configuración de búsqueda debes compilar el sitio completo.

## Excluir páginas

Para excluir una sección de los resultados, define lo siguiente en su `section.json`:

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

`navigation.hidden` y `search.indexed` son independientes. Una página puede quedar fuera del menú y seguir accesible mediante un enlace directo o una búsqueda. Ninguno de estos ajustes controla el acceso: el HTML y el índice JSON son archivos estáticos públicos. No publiques secretos ni datos restringidos en un sitio portátil.

Si habilitas la búsqueda para un idioma y excluyes todas sus páginas, la compilación falla con `SEARCH_INDEX_LOCALE_EMPTY` antes de limpiar la salida anterior.

## Qué se indexa

El índice incluye:

- El título y la descripción de la página.
- Las etiquetas `tags` de los metadatos iniciales.
- La ruta de secciones del mismo árbol que utiliza el menú.
- Los encabezados Markdown.
- El texto visible de párrafos, listas, tablas y bloques de código.
- Los atributos textuales de los componentes Smart: `title`, `text`, `supporting-text`, `label` y `description`.

El texto se obtiene de la página generada, por lo que no hace falta una lista especial de componentes. Se excluyen `script`, `style`, `template`, los nodos ocultos (`hidden`, `aria-hidden="true"`) y los parámetros técnicos. El menú, el índice de la página, la ruta de navegación y los enlaces entre páginas utilizan el mismo árbol que la ruta de secciones del índice.

## Sinónimos mediante etiquetas

La búsqueda encuentra las palabras presentes en la página. Si los lectores buscan «despliegue» en lugar de «publicación», o «iconos» en lugar de «símbolos», añade esos términos a `tags` al principio de la página:

```markdown
---
tags: [despliegue, publicación, deploy]
---

# Publicar el sitio
```

Las etiquetas se incorporan al índice sin mostrarse en la página. Una coincidencia en el título tiene mayor prioridad que una coincidencia en etiquetas. A su vez, estas se sitúan por encima de coincidencias solo en el texto o los subtítulos.

Cada etiqueta es una palabra o varias unidas por `-`. Admite letras minúsculas de cualquier alfabeto, cifras, `.`, `_` y `-`, por ejemplo `despliegue`, `i18n` o `material-symbols`. Los espacios y las mayúsculas provocan `FRONT_MATTER_TAG_INVALID`. La búsqueda compara prefijos: `publicación` coincide con «publica», pero no con «publicar». Añade cada forma necesaria como una etiqueta separada.

## Funcionamiento en el navegador

La ventana utiliza el componente `sf-search` de SIMAI Framework. Docara le proporciona las páginas del idioma actual, ordenadas según el título, las etiquetas, los encabezados y el texto. El índice se carga tras la primera consulta. Pulsa Buscar, `Cmd/Ctrl + K` o `/`, introduce al menos dos caracteres y usa las flechas e Intro para abrir un resultado. En pantallas anchas aparece a la derecha un fragmento del texto alrededor de la coincidencia. El navegador recuerda las consultas recientes. Escape borra primero la consulta y, si el campo está vacío, cierra la ventana y devuelve el foco al botón.

### Enlace para abrir la búsqueda

Para abrir la ventana desde un enlace Markdown, utiliza `#docara-search` como destino:

```markdown
¿No encuentras la respuesta? [Abre la búsqueda](#docara-search).
```

Puedes usar este enlace en un párrafo, una lista, un botón de la cabecera o una llamada a la acción. Al compilar, se convierte en un enlace a la portada del idioma con el atributo `data-docara-search-open`. El script `_docara/search.js` lo utiliza para abrir la ventana igual que el botón Buscar. Sin JavaScript o con la búsqueda desactivada en la página (`search.enabled: false`), lleva a la portada. La [página 404](/es/build/hosting/#página-404) integrada utiliza este mismo enlace.

La búsqueda normaliza mayúsculas y minúsculas, Unicode y las dos variantes rusas de la letra e (U+0435 y U+0451). Ordena resultados según el título, las etiquetas `tags`, los encabezados, la descripción y el texto principal. Es una búsqueda local de texto completo con coincidencia por prefijo. No incluye corrección ortográfica, análisis morfológico ni búsqueda semántica con IA.

## Si la búsqueda no funciona

1. Comprueba que `search.enabled: true` figure en el plan resuelto de la página.
2. Comprueba que existan `_docara/search-index.json` y `_docara/search.js`.
3. Ejecuta `php vendor/bin/docara verify-static build_production`.
4. Corrige el primer código de error de búsqueda y vuelve a compilar el sitio.

«No se encontraron resultados» indica una búsqueda válida sin coincidencias. «La búsqueda no está disponible temporalmente» indica que el índice no pudo cargarse o incumplió el contrato fijado.

## Véase también

- [Metadatos de la página](/es/authoring/markdown/#metadatos-de-la-página): dónde se definen las etiquetas `tags`.
- [Códigos de error de búsqueda](/es/reference/errors/site/#búsqueda)
- [Menú y secciones](/es/authoring/navigation/): páginas ocultas y búsqueda.
