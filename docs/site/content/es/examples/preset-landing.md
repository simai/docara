---
description: "Crea una página de presentación sin menú de documentación con el diseño landing, una sección de bienvenida, tarjetas y una llamada a la acción."
---

# Página de presentación del producto

La página principal del producto prescinde del menú y del índice. En su lugar, muestra una sección de bienvenida amplia, tarjetas con las ventajas y una llamada a la acción. Docara la genera a partir de Markdown, igual que las páginas de documentación.

::::example {src="/es/demonstrator-results/preset-landing/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/preset-landing.page.json" lang=json highlight="5"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown}
:::
::::

## Cómo funciona

1. `"preset": "landing"` oculta el menú y el índice y deja todo el ancho disponible para el contenido.
2. `:::hero` crea la sección de bienvenida con un título, un texto breve y un botón principal.
3. `:::features` convierte una lista en tarjetas y `:::cta` presenta un enlace como botón.
4. La búsqueda está desactivada porque esta página de presentación no la necesita.

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown lines="5-12"}
:::

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `preset` | Diseño de página: `landing` o `docs` |
| `layout.container.max` | Ancho del contenido, de 1 a 8 |
| `search.enabled` | Búsqueda en la cabecera |
| `search.indexed` | Indica si la página aparece en los resultados de búsqueda |

## Véase también

- [Sección de bienvenida](/es/components/layout/hero/)
- [Bloques de las páginas de presentación](/es/components/layout/landing-blocks/)
- [Página de documentación](../preset-docs/)
