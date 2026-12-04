---
description: "Genera una página a partir de una plantilla de SIMAI Framework y selecciona la cabecera con un solo ajuste antes de que se genere el HTML."
---

# Página con plantilla y cabecera seleccionable

La plantilla describe las partes de la página. Un ajuste selecciona la cabecera compacta o ampliada. Las dos páginas siguientes usan los mismos archivos de plantilla y solo cambia el valor de ese ajuste.

Esta función avanzada está pensada para generar páginas mediante código. Es opcional en las páginas de documentación habituales.

## Cabecera compacta

::::example {src="/es/demonstrator-recipes/compact/" label="Resultado"}
### inputs-compact.es.json

:::code {src="../../../composition/inputs-compact.es.json" lang=json highlight="5-7"}
:::

### header-compact.es.json

:::code {src="../../../composition/header-compact.es.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## Cabecera ampliada

::::example {src="/es/demonstrator-recipes/expanded/" label="Resultado"}
### inputs-expanded.es.json

:::code {src="../../../composition/inputs-expanded.es.json" lang=json highlight="5-7"}
:::

### header-expanded.es.json

:::code {src="../../../composition/header-expanded.es.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## Cómo funciona

1. `recipe.json` define la plantilla. El valor de `headerMode` selecciona el fragmento de la cabecera y el de `body` proporciona el texto principal.
2. El archivo de entradas establece `headerMode` en `compact` o `expanded`. El resto de la configuración es común.
3. Cada cabecera tiene su propio archivo. La compacta muestra solo el título. La ampliada indica la sección y la versión de la API sobre el título y, debajo, resume la solicitud, el plazo y el evento que se recibirá al terminar.
4. En los metadatos iniciales del Markdown, `composition_recipe` indica qué archivos usa la página. SIMAI Framework la genera durante la compilación del sitio, sin cálculos en el navegador.

:::code {src="../demonstrator-recipes/compact.md" lang=markdown highlight=4}
:::

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `headerMode` | Variante de la cabecera: `compact` o `expanded` |
| `composition_recipe` | Grupo de archivos de plantilla con el que se genera la página |

## Véase también

- [Cabecera, menú e índice](../regions-composed/)
- [Página de documentación](../preset-docs/)
