---
description: "Adicione um botão de ação ao lado do logotipo com uma seção em page.json, sem escrever HTML."
---

# Cabeçalho com botão de ação

O botão principal do site aparece ao lado do logotipo, com um rótulo como “Obter chave”, “Começar” ou “Baixar”. Basta uma seção em `page.json`, sem HTML.

::::example {src="/pt-br/demonstrator-results/region-header/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="12-29"}
:::

### Markdown da página

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::

Abra a visualização responsiva acima do exemplo e altere a largura. Em telas largas, o botão fica à direita, antes da busca. No celular, o cabeçalho se recolhe e o botão acompanha as seções no menu lateral.

## Como funciona

1. O cabeçalho é composto por seções. A primeira, `docara.header`, é o cabeçalho padrão do Docara com nome, seções, busca e configurações.
2. A segunda seção acrescenta o botão `ui.button` do SIMAI Framework. O Docara posiciona os itens adicionais à direita, antes da busca.
3. O Docara valida os parâmetros do botão na compilação. Um erro de digitação no nome de um parâmetro interrompe a compilação com uma mensagem que identifica o problema.

:::code {src="../demonstrator-results/region-header.page.json" lang=json lines="10-31" highlight="3-20" dedent=true}
:::

O `section.json` comum à seção de demonstrações define o nome “Acme Pay” e as seções do cabeçalho. Por isso, `page.json` omite esses campos. Em um site real, eles normalmente são definidos uma vez em `docara.json`.

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `text` | Rótulo do botão |
| `preset` | Tipo de botão: `primary` para principal e `secondary` para secundário |
| `aria-label` | Nome do botão para leitores de tela quando o rótulo visual for insuficiente |
| Ordem das seções | Ordem dos elementos no cabeçalho |

Para exibir o botão nas páginas de toda a seção, mova `layout` de `page.json` para o `section.json` da seção.

## Veja também

- [Regiões do layout](/pt-br/settings/layout-and-regions/)
- [Componentes do SIMAI Framework](/pt-br/components/simai-framework/smart-ui/)
