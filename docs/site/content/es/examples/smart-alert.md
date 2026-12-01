---
description: "Inserta una alerta de SIMAI Framework en el cuerpo de una página llamando a ui.alert desde Markdown con sus parámetros."
---

# Alerta en el cuerpo de la página

El aviso destaca entre los párrafos. Aquí advierte de que el modo de prueba no realiza cargos. Se configura en Markdown, sin escribir HTML.

::::example {src="/es/demonstrator-results/smart-alert/" label="Resultado"}
### Markdown de la página

:::code {src="../demonstrator-results/smart-alert.md" lang=markdown highlight="10-12"}
:::
::::

## Cómo funciona

1. `:::ui.alert` invoca el componente de alerta de SIMAI Framework.
2. La línea siguiente contiene los parámetros en JSON. Docara los comprueba al compilar y detiene la compilación si encuentra un parámetro desconocido o un valor incorrecto.
3. La alerta adopta el tema del sitio.

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `type` | Tipo: `info`, `success`, `warning`, `danger` o `clear` |
| `variant` | Apariencia: `default`, `flat` u `outlined` |
| `title` | Título, hasta 160 caracteres |
| `supporting-text` | Texto, hasta 500 caracteres |
| `closable` | Indica si se puede cerrar el aviso |
| `aria-label` | Nombre accesible del aviso para lectores de pantalla |

Para notas sencillas puedes usar el [bloque de alerta de Docara](/es/components/blocks/alert/) sin SIMAI Framework.

## Véase también

- [Nota junto al índice](../region-aside/)
- [Botón en el cuerpo de la página](../smart-button/)
- [Componentes de SIMAI Framework](/es/components/simai-framework/smart-ui/)
