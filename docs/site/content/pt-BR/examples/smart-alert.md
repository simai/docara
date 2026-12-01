---
description: "Inclua um aviso do SIMAI Framework no texto da página chamando ui.alert e definindo seus parâmetros diretamente no Markdown."
---

# Aviso no corpo da página

O aviso aparece no corpo do texto. Neste exemplo, informa que não há cobrança no modo de teste. Basta defini-lo em Markdown, sem HTML.

::::example {src="/pt-br/demonstrator-results/smart-alert/" label="Resultado"}
### Markdown da página

:::code {src="../demonstrator-results/smart-alert.md" lang=markdown highlight="10-12"}
:::
::::

## Como funciona

1. `:::ui.alert` insere um aviso do SIMAI Framework.
2. A linha seguinte contém os parâmetros em JSON. O Docara os valida na compilação. Um parâmetro desconhecido ou um valor inválido interrompe o processo.
3. O aviso acompanha o tema do site.

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `type` | Finalidade: `info`, `success`, `warning`, `danger` ou `clear` |
| `variant` | Estilo: `default`, `flat` ou `outlined` |
| `title` | Título com até 160 caracteres |
| `supporting-text` | Texto com até 500 caracteres |
| `closable` | Permitir que o aviso seja fechado |
| `aria-label` | Nome do aviso para leitores de tela |

Para notas simples que dispensam o SIMAI Framework, use [bloco de aviso](/pt-br/components/blocks/alert/).

## Veja também

- [Aviso ao lado do sumário](../region-aside/)
- [Botão no corpo da página](../smart-button/)
- [Componentes do SIMAI Framework](/pt-br/components/simai-framework/smart-ui/)
