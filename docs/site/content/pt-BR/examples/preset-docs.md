---
description: "Conheça a página de documentação padrão do Docara, com menu e sumário definidos em uma linha em page.json."
---

# Página de documentação

O tipo `docs` representa uma página comum de documentação com cabeçalho, menu esquerdo e sumário direito. Ele se aplica a todas as páginas, a menos que o projeto escolha outro tipo.

::::example {src="/pt-br/demonstrator-results/preset-docs/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/preset-docs.page.json" lang=json highlight="5"}
:::

### Markdown da página

:::code {src="../demonstrator-results/preset-docs.md" lang=markdown}
:::
::::

## Como funciona

1. `"preset": "docs"` seleciona o tipo da página e define as regiões presentes e sua disposição.
2. Esse campo é opcional porque `docs` é o padrão. Neste exemplo, a configuração explícita mostra onde escolher o tipo.
3. O restante da página usa Markdown comum.

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `preset` | Tipo de página: `docs` para documentação ou `landing` para landing page |

## Veja também

- [Landing page de produto](../preset-landing/)
- [Cabeçalho, menu e sumário](../regions-composed/)
