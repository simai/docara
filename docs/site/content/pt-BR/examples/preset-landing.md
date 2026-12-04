---
description: "Crie uma landing page de produto sem o menu de documentação. Use o tipo landing, uma seção inicial, cartões e um botão de ação."
---

# Landing page de produto

A página inicial do produto apresenta uma área de destaque, cartões de benefícios e um botão de ação, sem menu nem sumário. O Docara a compila a partir do mesmo formato Markdown usado na documentação.

::::example {src="/pt-br/demonstrator-results/preset-landing/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/preset-landing.page.json" lang=json highlight="5"}
:::

### Markdown da página

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown}
:::
::::

## Como funciona

1. `"preset": "landing"` remove o menu e o sumário e libera toda a largura da página.
2. `:::hero` cria a área inicial com um título, um texto curto e o botão principal.
3. `:::features` transforma a lista em cartões, e `:::cta` transforma um link em botão.
4. A busca está desativada porque esta landing page não precisa dela.

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown lines="5-12"}
:::

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `preset` | Tipo de página: `landing` ou `docs` |
| `layout.container.max` | Largura do conteúdo, de 1 a 8 |
| `search.enabled` | Busca no cabeçalho |
| `search.indexed` | Incluir a página nos resultados da busca |

## Veja também

- [Área inicial](/pt-br/components/layout/hero/)
- [Blocos de landing page](/pt-br/components/layout/landing-blocks/)
- [Página de documentação](../preset-docs/)
