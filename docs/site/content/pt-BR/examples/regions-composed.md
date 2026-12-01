---
description: "Monte uma página de documentação com cabeçalho, menu esquerdo e sumário direito. Defina as três regiões em page.json e escreva o texto em Markdown."
---

# Cabeçalho, menu e sumário

Uma página de documentação comum tem quatro partes: cabeçalho, menu esquerdo, texto e sumário direito. Escreva o texto em Markdown e inclua as outras partes pelo nome em `page.json`.

::::example {src="/pt-br/demonstrator-results/regions-composed/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json highlight="7-18"}
:::

### Markdown da página

:::code {src="../demonstrator-results/regions-composed.md" lang=markdown}
:::
::::

Selecione o controle de visualização responsiva acima do exemplo e escolha um celular. O menu e as seções do cabeçalho passam para o botão à esquerda do cabeçalho. A coluna direita com o sumário fica oculta.

## Como funciona

1. A página tem regiões distintas: `header` é o cabeçalho, `sidebar` é o menu esquerdo e `outline` é a coluna direita. O texto Markdown sempre ocupa a região principal.
2. Cada região recebe uma parte integrada do Docara: `docara.header` exibe o cabeçalho com nome, busca e configurações. `docara.navigation` exibe o menu, e `docara.outline`, o sumário.
3. O Docara gera o sumário a partir dos títulos `##` e `###` da página. O menu segue a árvore de diretórios do site.

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json lines="5-20" highlight="3,7,11" dedent=true}
:::

O Docara ativa essas três regiões por padrão, mesmo sem essas linhas. Declare-as explicitamente quando quiser mudar sua composição, como nos [exemplos relacionados](../region-sidebar/).

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `enabled` | Exibir ou ocultar a região: `true` ou `false` |
| `sections` | Partes da região em ordem, de cima para baixo, limitadas a oito |
| `id` | Nome em caracteres latinos que identifica a parte dentro da região |
| `section` | Parte do Docara a usar: `docara.header`, `docara.navigation`, `docara.outline` ou `docara.shell` para blocos próprios |

## Veja também

- [Regiões do layout](/pt-br/settings/layout-and-regions/)
- [Menu com dica](../region-sidebar/)
- [Página sem colunas laterais](../regions-disabled/)
