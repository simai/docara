---
description: "Añade el botón principal junto al logotipo de la cabecera con una sola sección en page.json, sin escribir HTML."
---

# Cabecera con un botón de acción

El botón principal del sitio aparece junto al logotipo, con un texto como «Obtener clave», «Empezar» o «Descargar». Basta con añadir una sección en `page.json`.

::::example {src="/es/demonstrator-results/region-header/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="12-29"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::

Pulsa «Probar el diseño adaptable» sobre el ejemplo y cambia el ancho. En pantallas grandes, el botón aparece a la derecha, antes de la búsqueda. En teléfonos, la cabecera se contrae y el botón pasa al menú lateral junto con las secciones.

## Cómo funciona

1. La cabecera se compone de secciones. La primera, `docara.header`, es la cabecera estándar de Docara con el nombre del sitio, las secciones, la búsqueda y los ajustes.
2. La segunda sección añade un botón `ui.button` de SIMAI Framework. Docara coloca lo que añadas a la cabecera a la derecha, antes de la búsqueda.
3. Docara comprueba los parámetros del botón al compilar. Si escribes mal un nombre, la compilación se detiene e indica el error.

:::code {src="../demonstrator-results/region-header.page.json" lang=json lines="10-31" highlight="3-20" dedent=true}
:::

El `section.json` común de las demostraciones define el nombre «Acme Pay» y las secciones de la cabecera, por lo que no aparecen en `page.json`. En un sitio real suelen definirse una sola vez en `docara.json`.

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `text` | Texto del botón |
| `preset` | Estilo del botón: `primary` para la acción principal y `secondary` para una secundaria |
| `aria-label` | Nombre accesible del botón cuando el texto visible no basta |
| Orden de las secciones | Orden de los elementos en la cabecera |

Para mostrar el botón en todas las páginas de una sección, traslada `layout` de `page.json` al `section.json` de esa sección.

## Véase también

- [Regiones del diseño](/es/settings/layout-and-regions/)
- [Componentes de SIMAI Framework](/es/components/simai-framework/smart-ui/)
