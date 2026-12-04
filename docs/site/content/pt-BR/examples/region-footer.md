---
description: "Inclua um rodapé com texto e link usando a região footer em page.json, sem escrever HTML."
---

# Rodapé da página

A página passa a exibir no rodapé uma linha sobre a empresa e um link. Por padrão, o rodapé fica desativado. Esta página o ativa explicitamente.

::::example {src="/pt-br/demonstrator-results/region-footer/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/region-footer.page.json" lang=json highlight="7-30"}
:::

### Markdown da página

:::code {src="../demonstrator-results/region-footer.md" lang=markdown}
:::
::::

Role até o fim da página na janela do exemplo para ver o rodapé.

## Como funciona

1. A região `footer` fica desativada por padrão em todas as páginas. `"enabled": true` a ativa.
2. O rodapé contém uma parte `docara.shell` com dois elementos: um parágrafo e um link.
3. O Docara acrescenta a linha acima do rodapé e os espaçamentos. O texto se alinha aos itens do menu, dispensando CSS próprio.

:::code {src="../demonstrator-results/region-footer.page.json" lang=json lines="7-30" highlight="2,7" dedent=true}
:::

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `enabled` | Exibir ou ocultar o rodapé |
| `tag` | Tipo de elemento: `p`, `a`, `span` ou `div` |
| `text` | Texto do elemento com até 500 caracteres |
| `href` | Destino do link: caminho dentro do site ou `#âncora` |
| `utilities` | Classes do SIMAI Framework para espaçamento, fundo e posicionamento |

Para incluir o rodapé em todas as páginas, mova `layout` para `docara.json`.

## Veja também

- [Dica abaixo do menu](../region-sidebar/)
- [Configurações em três níveis](../composition-inheritance/)
- [Regiões do layout](/pt-br/settings/layout-and-regions/)
