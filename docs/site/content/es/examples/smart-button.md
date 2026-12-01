---
description: "Inserta un botón de SIMAI Framework en una página llamando a ui.button desde Markdown con el texto y el estilo que quieras."
---

# Botón en el cuerpo de la página

Con tres líneas de Markdown puedes mostrar un botón con el estilo de SIMAI Framework sin escribir HTML.

::::example {src="/es/demonstrator-results/smart-button/" label="Resultado"}
### Markdown de la página

:::code {src="../demonstrator-results/smart-button.md" lang=markdown highlight="10-12"}
:::
::::

## Cómo funciona

1. `:::ui.button` invoca el componente de botón de SIMAI Framework.
2. `text` define la etiqueta y `preset` elige el estilo predefinido. El resto de los parámetros procede del estilo.
3. El botón no abre una página por sí solo. Para navegar a otra página, usa el [botón de enlace de Docara](/es/components/inline/button/).

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `text` | Etiqueta, hasta 120 caracteres |
| `preset` | Estilo predefinido: `primary`, `secondary`, `outline`, `link` y sus variantes `_on_surface` |
| `size` | Tamaño: `1/3`, `1/2`, `1`, `2` o `3` |
| `disabled` | Desactiva el botón |
| `aria-label` | Nombre accesible del botón |

## Véase también

- [Cabecera con un botón de acción](../region-header/)
- [Alerta en el cuerpo de la página](../smart-alert/)
- [Componentes de SIMAI Framework](/es/components/simai-framework/smart-ui/)
