---
description: "Inclua um botão do SIMAI Framework no texto da página: declare ui.button em Markdown e especifique o rótulo e o estilo."
---

# Botão no corpo da página

O botão aparece no texto e segue o estilo do SIMAI Framework. Três linhas de Markdown bastam, sem HTML.

::::example {src="/pt-br/demonstrator-results/smart-button/" label="Resultado"}
### Markdown da página

:::code {src="../demonstrator-results/smart-button.md" lang=markdown highlight="10-12"}
:::
::::

## Como funciona

1. `:::ui.button` usa o botão do SIMAI Framework.
2. `text` fornece o rótulo e `preset` seleciona um estilo de botão predefinido. Os demais parâmetros vêm dessa predefinição.
3. O botão por si só não leva a outro endereço. Para navegar até uma página, use [botão de link do Docara](/pt-br/components/inline/button/).

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `text` | Rótulo de até 120 caracteres |
| `preset` | Estilo predefinido: `primary`, `secondary`, `outline`, `link` e suas variantes `_on_surface` |
| `size` | Tamanho: `1/3`, `1/2`, `1`, `2` ou `3` |
| `disabled` | Botão desativado |
| `aria-label` | Nome do botão para leitores de tela |

## Veja também

- [Cabeçalho com botão de ação](../region-header/)
- [Aviso no corpo da página](../smart-alert/)
- [Componentes do SIMAI Framework](/pt-br/components/simai-framework/smart-ui/)
