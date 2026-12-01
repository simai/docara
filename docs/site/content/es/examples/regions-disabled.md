---
description: "Oculta el menú y el índice de un documento largo para que el texto ocupe todo el ancho disponible."
---

# Página sin columnas laterales

En un documento largo, como unas condiciones de uso, una política o un contrato, puedes prescindir de las columnas laterales. La página desactiva el menú y el índice y aprovecha todo el ancho para el texto.

::::example {src="/es/demonstrator-results/regions-disabled/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/regions-disabled.page.json" lang=json highlight="6-9"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/regions-disabled.md" lang=markdown}
:::
::::

## Cómo funciona

1. `"enabled": false` desactiva una región. Docara recupera el espacio que ocupaba.
2. `container.max` ajusta el ancho de la columna de texto en la escala de SIMAI Framework, del 1 al 8. El valor 7 del ejemplo produce una columna ancha.
3. La cabecera sigue mostrando el nombre, la búsqueda y los ajustes.

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `sidebar.enabled` | Menú de la izquierda |
| `outline.enabled` | Índice de la derecha |
| `container.max` | Ancho de la columna de texto, desde 1 (estrecha) hasta 8 (pantalla completa) |

## Véase también

- [Cabecera, menú e índice](../regions-composed/)
- [Configuración común de la sección y excepciones por página](../inheritance/)
- [Regiones del diseño](/es/settings/layout-and-regions/)
