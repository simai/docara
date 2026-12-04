---
description: "Configura en page.json las tres regiones de una página de documentación: cabecera, menú a la izquierda e índice a la derecha. Escribe el contenido en Markdown."
---

# Cabecera, menú e índice

Una página de documentación típica tiene cuatro partes: la cabecera, el menú izquierdo, el texto principal y el índice derecho. Escribe el texto en Markdown y selecciona por nombre las demás partes en `page.json`.

::::example {src="/es/demonstrator-results/regions-composed/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json highlight="7-18"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/regions-composed.md" lang=markdown}
:::
::::

Pulsa «Probar el diseño adaptable» sobre el ejemplo y elige un teléfono. El menú y la navegación de la cabecera pasan al botón de la izquierda y la columna derecha con el índice se oculta.

## Cómo funciona

1. La página se divide en regiones: `header` es la cabecera, `sidebar` es el menú izquierdo y `outline` es la columna derecha. El texto en Markdown siempre se muestra en la región principal.
2. Asigna una parte integrada de Docara a cada región: `docara.header` para la cabecera con nombre, búsqueda y ajustes; `docara.navigation` para el menú del sitio, y `docara.outline` para el índice.
3. Docara genera el índice a partir de los títulos `##` y `###` de la página y el menú a partir de los directorios del sitio.

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json lines="5-20" highlight="3,7,11" dedent=true}
:::

Docara activa estas tres regiones por defecto en las páginas de documentación. Decláralas de forma explícita cuando cambies su contenido, como en el ejemplo de la [nota bajo el menú](../region-sidebar/).

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `enabled` | Muestra u oculta la región con `true` o `false` |
| `sections` | Partes que contiene la región, de arriba abajo, hasta ocho |
| `id` | Nombre de la parte dentro de esta región, en caracteres latinos, para distinguirla de las demás |
| `section` | Parte de Docara: `docara.header`, `docara.navigation`, `docara.outline` o `docara.shell` para bloques propios |

## Véase también

- [Regiones del diseño](/es/settings/layout-and-regions/)
- [Menú con una nota](../region-sidebar/)
- [Página sin columnas laterales](../regions-disabled/)
