---
description: "Crie uma página com um modelo do SIMAI Framework e escolha a variante do cabeçalho por configuração, antes da geração do HTML."
---

# Página baseada em modelo com escolha de cabeçalho

O modelo descreve as partes da página, e uma configuração determina se o cabeçalho será compacto ou expandido. As duas páginas abaixo usam os mesmos arquivos de modelo. A única diferença é o valor dessa configuração.

Este recurso avançado atende a quem gera páginas por meio de um programa. Páginas de documentação comuns dispensam seu uso.

## Cabeçalho compacto

::::example {src="/pt-br/demonstrator-recipes/compact/" label="Resultado"}
### inputs-compact.pt-br.json

:::code {src="../../../composition/inputs-compact.pt-br.json" lang=json highlight="5-7"}
:::

### header-compact.pt-br.json

:::code {src="../../../composition/header-compact.pt-br.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## Cabeçalho expandido

::::example {src="/pt-br/demonstrator-recipes/expanded/" label="Resultado"}
### inputs-expanded.pt-br.json

:::code {src="../../../composition/inputs-expanded.pt-br.json" lang=json highlight="5-7"}
:::

### header-expanded.pt-br.json

:::code {src="../../../composition/header-expanded.pt-br.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## Como funciona

1. `recipe.json` é o modelo. O valor de `headerMode` seleciona o fragmento do cabeçalho, e `body` fornece o texto da região principal.
2. O arquivo de valores define `headerMode` como `compact` ou `expanded`. As duas páginas compartilham todo o restante.
3. Cada cabeçalho tem seu arquivo. O compacto exibe apenas o título. No expandido, a seção e a versão da API aparecem acima do título. Abaixo, um resumo mostra a solicitação, o prazo e o evento de conclusão.
4. A linha `composition_recipe` no início do Markdown indica o conjunto de arquivos da página. O SIMAI Framework monta a página durante a compilação do site, sem cálculos no navegador.

:::code {src="../demonstrator-recipes/compact.md" lang=markdown highlight=4}
:::

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `headerMode` | Variante do cabeçalho: `compact` ou `expanded` |
| `composition_recipe` | Conjunto de arquivos do modelo usado para montar a página |

## Veja também

- [Cabeçalho, menu e sumário](../regions-composed/)
- [Página de documentação](../preset-docs/)
