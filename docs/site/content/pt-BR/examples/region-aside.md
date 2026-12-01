---
description: "Exiba um aviso importante sob o sumário direito usando o componente de aviso do SIMAI Framework na segunda parte da região outline."
---

# Aviso ao lado do sumário

O aviso sob o sumário, à direita, continua visível durante a rolagem. Use esse espaço para destacar regras importantes para quem lê nessa coluna.

::::example {src="/pt-br/demonstrator-results/region-aside/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/region-aside.page.json" lang=json highlight="11-32"}
:::

### Markdown da página

:::code {src="../demonstrator-results/region-aside.md" lang=markdown}
:::
::::

Na visualização responsiva acima do exemplo, selecione um celular. A coluna direita e o aviso ficam ocultos. Avisos que todos precisam ver devem ficar no corpo da página.

## Como funciona

1. A região `outline` é a coluna direita. Sua primeira parte, `docara.outline`, gera o sumário a partir dos títulos da página.
2. A segunda parte contém um aviso `ui.alert` do SIMAI Framework. O Docara valida os parâmetros na compilação.
3. O aviso acompanha o tema do site e também fica escuro no modo escuro.

:::code {src="../demonstrator-results/region-aside.page.json" lang=json lines="16-30" highlight="5-13" dedent=true}
:::

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `type` | Finalidade do aviso: `info`, `success`, `warning`, `danger` ou `clear` |
| `variant` | Estilo: `default` com preenchimento, `flat` plano ou `outlined` com contorno |
| `title` | Título com até 160 caracteres |
| `supporting-text` | Texto com até 500 caracteres |
| `closable` | Permitir que o aviso seja fechado |
| `aria-label` | Nome do aviso para leitores de tela |

## Veja também

- [Dica abaixo do menu](../region-sidebar/)
- [Aviso no corpo da página](../smart-alert/)
- [Componentes do SIMAI Framework](/pt-br/components/simai-framework/smart-ui/)
