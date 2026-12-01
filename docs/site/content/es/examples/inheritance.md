---
description: "Define ajustes comunes para una sección en section.json y modifica uno de ellos en una página concreta."
---

# Configuración común de la sección y excepciones por página

La sección Referencia de la API usa una columna estrecha y oculta el índice. Una página con una tabla extensa necesita más espacio. Solo cambia el ancho de la columna y hereda el resto de los ajustes.

::::example {src="/es/demonstrator-results/inheritance/page/" label="Resultado"}
### section.json de la sección

:::code {src="../demonstrator-results/inheritance/section.json" lang=json highlight="4-10"}
:::

### page.json de la página

:::code {src="../demonstrator-results/inheritance/page.page.json" lang=json highlight="5-7"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/inheritance/page.md" lang=markdown}
:::
::::

## Cómo funciona

1. Coloca `section.json` en el directorio de la sección. Sus ajustes se aplican a todas las páginas del directorio y sus subdirectorios.
2. La sección limita el ancho de la columna con `container.max: 4` y desactiva el índice y los enlaces «Anterior» y «Siguiente».
3. El archivo `page.json` asociado a la página solo cambia el ancho. El índice y los enlaces entre páginas siguen desactivados por herencia.

Docara lee primero el `docara.json` del sitio, después los archivos `section.json` desde la sección más externa hasta la más interna y, por último, el `page.json` de la página. Cada nivel sobrescribe solo los campos que declara.

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `layout.container.max` | Ancho de la columna de texto, de 1 a 8 |
| `reading.toc` | Índice de la página |
| `reading.previous_next` | Enlaces a páginas contiguas al pie de la página |
| `reading.breadcrumbs` | Ruta de navegación sobre el título |

## Véase también

- [Configuración en tres niveles](../composition-inheritance/)
- [Sitio, sección y página](/es/settings/levels-and-inheritance/)
