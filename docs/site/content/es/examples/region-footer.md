---
description: "Añade un pie de página con texto y un enlace mediante la región footer de page.json, sin escribir HTML."
---

# Pie de página

Al final de la página aparecen una línea de información sobre la empresa y un enlace. El pie está desactivado por defecto y se activa para esta página.

::::example {src="/es/demonstrator-results/region-footer/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/region-footer.page.json" lang=json highlight="7-30"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/region-footer.md" lang=markdown}
:::
::::

Desplázate hasta el final de la página en la vista previa para ver el pie.

## Cómo funciona

1. La región `footer` está desactivada por defecto en todas las páginas. Usa `"enabled": true` para activarla.
2. El pie contiene una parte `docara.shell` con dos elementos: un párrafo y un enlace.
3. Docara añade la línea de separación y los márgenes, y alinea el texto del pie con las entradas del menú. No necesitas CSS propio.

:::code {src="../demonstrator-results/region-footer.page.json" lang=json lines="7-30" highlight="2,7" dedent=true}
:::

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `enabled` | Muestra u oculta el pie |
| `tag` | Tipo de elemento: `p`, `a`, `span` o `div` |
| `text` | Texto del elemento, hasta 500 caracteres |
| `href` | Dirección del enlace: una ruta interna o un fragmento como `#ancla` |
| `utilities` | Clases de SIMAI Framework que controlan el espaciado, el fondo y la disposición |

Para mostrar el pie en todas las páginas del sitio, traslada `layout` a `docara.json`.

## Véase también

- [Nota bajo el menú](../region-sidebar/)
- [Configuración en tres niveles](../composition-inheritance/)
- [Regiones del diseño](/es/settings/layout-and-regions/)
