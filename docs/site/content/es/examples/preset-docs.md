---
description: "Configura una página de documentación estándar de Docara con menú e índice mediante una sola línea en page.json."
---

# Página de documentación

El diseño `docs` incluye una cabecera, un menú a la izquierda y un índice a la derecha. Se aplica a todas las páginas del sitio salvo que elijas otro.

::::example {src="/es/demonstrator-results/preset-docs/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/preset-docs.page.json" lang=json highlight="5"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/preset-docs.md" lang=markdown}
:::
::::

## Cómo funciona

1. `"preset": "docs"` selecciona el diseño completo, incluidas las regiones disponibles y su disposición.
2. Como `docs` es el valor predeterminado, puedes omitirlo. Aquí se incluye para mostrar dónde se selecciona el diseño.
3. El resto de la página se escribe en Markdown.

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `preset` | Diseño de página: `docs` para documentación o `landing` para una página de presentación |

## Véase también

- [Página de presentación del producto](../preset-landing/)
- [Cabecera, menú e índice](../regions-composed/)
