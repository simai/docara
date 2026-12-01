---
description: "Veja como as configurações do site, da seção e da página são combinadas, quais valores são herdados e como redefini-los."
---

# Configurações em três níveis

Os níveis superiores definem o nome e o tema. A seção “Pagamentos” acrescenta um bloco abaixo do menu e oculta o sumário. Uma das páginas restaura o sumário, inclui um aviso próprio ao lado dele e ativa o rodapé.

::::example {src="/pt-br/demonstrator-results/composition-inheritance/page/" label="Resultado"}
### section.json da seção

:::code {src="../demonstrator-results/composition-inheritance/section.json" lang=json highlight="8-21"}
:::

### page.json da página

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json highlight="7-9,22-23"}
:::

### Markdown da página

:::code {src="../demonstrator-results/composition-inheritance/page.md" lang=markdown}
:::
::::

## Como funciona

1. **Níveis superiores.** O `docara.json` do site define o tema, enquanto o `section.json` da seção de demonstrações fornece o nome “Acme Pay” e as seções do cabeçalho. Os arquivos da seção “Pagamentos” e da página herdam esses dados.
2. **Seção.** `section.json` insere um bloco sob o menu e desativa o sumário (`"outline": {"enabled": false}`) em todas as páginas da seção.
3. **Página.** Na região `outline`, `"$reset": true` descarta os valores herdados da seção. A página então define a coluna direita com o sumário e seu próprio aviso. O rodapé é ativado somente para essa página.

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json lines="5-21" highlight="3-5" dedent=true}
:::

Sem `$reset`, os campos da página seriam combinados com os da seção. Com a redefinição, `page.json` descreve a região por completo, sem depender das opções dos níveis superiores.

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `$reset` | Descartar uma configuração herdada e defini-la novamente |
| `enabled` | Exibir ou ocultar a região |
| `sections` | Conteúdo da região, de cima para baixo |

## Veja também

- [Configurações comuns da seção e exceção para uma página](../inheritance/)
- [Rodapé da página](../region-footer/)
- [Site, seção e página](/pt-br/settings/levels-and-inheritance/)
