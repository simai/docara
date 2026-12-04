---
description: "Muestra un aviso importante bajo el índice lateral mediante un componente de alerta de SIMAI Framework en la segunda parte de la región outline."
---

# Nota junto al índice

Bajo el índice de la derecha aparece un aviso que sigue visible mientras el lector se desplaza por la página. Úsalo para destacar reglas importantes.

::::example {src="/es/demonstrator-results/region-aside/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/region-aside.page.json" lang=json highlight="11-32"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/region-aside.md" lang=markdown}
:::
::::

Pulsa «Probar el diseño adaptable» sobre el ejemplo y elige un teléfono. La columna derecha y su nota se ocultan. Si todos los lectores necesitan ver el aviso, inclúyelo en el cuerpo de la página.

## Cómo funciona

1. La región `outline` es la columna derecha. Su primera parte, `docara.outline`, genera el índice a partir de los títulos de la página.
2. La segunda parte contiene una alerta `ui.alert` de SIMAI Framework. Docara comprueba sus parámetros al compilar.
3. La alerta sigue el tema del sitio, incluido el tema oscuro.

:::code {src="../demonstrator-results/region-aside.page.json" lang=json lines="16-30" highlight="5-13" dedent=true}
:::

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `type` | Tipo de aviso: `info`, `success`, `warning`, `danger` o `clear` |
| `variant` | Apariencia: `default` con relleno, `flat` plano u `outlined` con borde |
| `title` | Título, hasta 160 caracteres |
| `supporting-text` | Texto, hasta 500 caracteres |
| `closable` | Indica si se puede cerrar el aviso |
| `aria-label` | Nombre accesible del aviso para lectores de pantalla |

## Véase también

- [Nota bajo el menú](../region-sidebar/)
- [Alerta en el cuerpo de la página](../smart-alert/)
- [Componentes de SIMAI Framework](/es/components/simai-framework/smart-ui/)
