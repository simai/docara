---
description: "Cómo se combinan los ajustes del sitio, la sección y la página, qué valores se heredan y cómo reemplazarlos o restablecerlos."
---

# Configuración en tres niveles

Los niveles superiores definen el nombre y el tema. La sección Pagos añade un bloque bajo el menú y oculta el índice de la página. Una de sus páginas recupera el índice, añade una nota y activa el pie de página.

::::example {src="/es/demonstrator-results/composition-inheritance/page/" label="Resultado"}
### section.json de la sección

:::code {src="../demonstrator-results/composition-inheritance/section.json" lang=json highlight="8-21"}
:::

### page.json de la página

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json highlight="7-9,22-23"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/composition-inheritance/page.md" lang=markdown}
:::
::::

## Cómo funciona

1. **Niveles superiores.** El archivo `docara.json` del sitio define el tema. El `section.json` común de las demostraciones establece el nombre «Acme Pay» y las secciones de la cabecera. No hace falta repetirlos en la sección Pagos ni en la página.
2. **Sección.** `section.json` coloca un bloque bajo el menú y oculta el índice de todas las páginas de la sección mediante `"outline": {"enabled": false}`.
3. **Página.** En la región `outline`, `"$reset": true` descarta los ajustes heredados de la sección. La página vuelve a definir la columna derecha con un índice y una nota. El pie de página se activa solo para esta página.

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json lines="5-21" highlight="3-5" dedent=true}
:::

Sin `$reset`, Docara combinaría los campos de la página con los de la sección. Al restablecer la región, puedes definirla por completo en `page.json` sin tener que consultar los ajustes heredados.

## Qué puedes cambiar

| Parámetro | Función |
|---|---|
| `$reset` | Descarta un ajuste heredado y permite definirlo de nuevo |
| `enabled` | Muestra u oculta la región |
| `sections` | Partes que contiene la región, de arriba abajo |

## Véase también

- [Configuración común de la sección y excepciones por página](../inheritance/)
- [Pie de página](../region-footer/)
- [Sitio, sección y página](/es/settings/levels-and-inheritance/)
