---
description: "Añade una nota y un enlace bajo el menú izquierdo mediante una segunda parte en la región sidebar de page.json, sin escribir HTML."
---

# Nota bajo el menú

Bajo el menú de la izquierda aparece un bloque breve con una nota y un enlace a la página pertinente. Sirve de orientación a quien ha llegado desde un buscador.

::::example {src="/es/demonstrator-results/region-sidebar/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json highlight="11-29"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/region-sidebar.md" lang=markdown}
:::
::::

Pulsa «Probar el diseño adaptable» sobre el ejemplo y elige un teléfono. El menú y la nota quedan detrás del botón de la cabecera.

## Cómo funciona

1. La región `sidebar` tiene dos partes. La primera, `docara.navigation`, muestra el menú habitual del sitio.
2. La segunda, `docara.shell`, es un contenedor para bloques propios. Aquí contiene un párrafo `p` y un enlace `a`.
3. Los campos describen los elementos. Docara genera el HTML e impide insertar scripts o direcciones externas.

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json lines="11-29" highlight="10,16" dedent=true}
:::

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `tag` | Tipo de elemento: `p` para un párrafo, `a` para un enlace, `span` o `div` |
| `text` | Texto del elemento, hasta 500 caracteres |
| `href` | Dirección del enlace: una ruta interna o un fragmento como `#ancla` |
| `aria_label` | Nombre accesible del enlace |
| `utilities` | Clases de SIMAI Framework para espaciado y fondo, hasta 16 |

Para repetir la nota en todas las páginas de una sección, mueve `layout` al `section.json` de esa sección.

## Véase también

- [Cabecera, menú e índice](../regions-composed/)
- [Nota junto al índice](../region-aside/)
- [Regiones del diseño](/es/settings/layout-and-regions/)
