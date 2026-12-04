---
description: Uma faixa com estilo para envolver conteúdo Markdown na largura do texto ou em toda a área disponível, com tom de fundo, imagem decorativa e sobreposição.
---

# Faixa

A faixa destaca com um fundo comum um grupo de parágrafos, uma grade de cartões ou um componente do projeto. Ela pode acompanhar a largura do texto ou ocupar toda a área disponível. O texto interno continua alinhado com o restante da página.

A [área de destaque](../hero/), `showcase` e `promo` já têm esse estilo e não aceitam uma faixa ao redor.

## Exemplo

:::example {label="Faixa de largura total"}
```markdown
:::surface {width=full tone=muted padding=lg}
## Alinhamento com o texto

O texto da faixa fica alinhado com o texto adjacente da página.
:::
```
:::

## Sintaxe

```markdown
:::surface {width=full tone=muted}
## Título

Markdown comum com parágrafos, listas ou grade de cartões.
:::
```

- A faixa aceita Markdown e blocos que permitem aninhamento, como grades, cartões, passos e componentes do projeto declarados incorporáveis.
- A compilação rejeita faixas aninhadas e faixas ao redor de uma área de destaque, `showcase` ou `promo`.
- Você pode colocar um cartão em uma grade dentro de uma faixa.

## Variantes

### Largura

`width=content` ajusta a faixa à largura do texto. `width=full` ocupa toda a largura
da área disponível. Em uma landing page, chega às bordas da janela. Em documentação, chega às bordas da coluna principal, deixando livres o menu lateral e o sumário.

`content_width` controla a largura do conteúdo interno. `container` mantém o texto
alinhado com o restante da página e `full` permite usar toda a largura da faixa.

### Tom e espaçamento

`tone` seleciona um fundo normal, atenuado, de destaque ou de contraste.
`padding` define o espaçamento interno. Com `content_width=container`, ele altera
apenas o espaço superior e inferior. As laterais mantêm o recuo do texto principal.

:::example {label="Faixa de destaque na largura do texto"}
```markdown
:::surface {width=content tone=accent padding=md}
## Destaque

Faixa na largura do texto com um fundo de destaque.
:::
```
:::

### Fundo decorativo

`background_image` usa como fundo uma imagem da pasta `assets/` do projeto.
`background_fit`, `background_x` e
`background_y` controlam a posição e o preenchimento. Para clarear ou escurecer o fundo e facilitar a leitura, use `overlay` e
`overlay_strength`.

:::example {label="Imagem de fundo com camada escura"}
```markdown
:::surface {width=full background_image=/assets/surface-backdrop.webp background_x=right overlay=dark overlay_strength=strong padding=xl tone=contrast}
## Documentação como produto

O texto fica acima da camada decorativa.
:::
```
:::

### Componente do projeto dentro de uma faixa

Você pode colocar um componente do projeto na faixa se sua descrição o declarar incorporável (`content.embeddable`). Os componentes do projeto não aparecem dentro de exemplos interativos. A seguir, veja a faixa em funcionamento e sua marcação.

:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"pt-br","title":"Configurador local","base_price":2500,"team_price":4500,"business_price":8000,"currency":"R$"}
:::
:::::

``````markdown
:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"pt-br","title":"Configurador local","base_price":2500,"team_price":4500,"business_price":8000,"currency":"R$"}
:::
:::::
``````

## Estados

### Verificações durante a compilação

| Erro de autoria | Resultado |
| --- | --- |
| Faixa dentro de outra faixa ou ao redor da área de destaque, `showcase` ou `promo` | O aninhamento é rejeitado |
| Fundo com endereço externo, `data:`, caminho fora do projeto ou link simbólico | O caminho é rejeitado |
| `background_x`, `background_y` ou `background_fit` sem `background_image` | `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` |
| `overlay_strength` sem `overlay` | `MARKDOWN_SURFACE_OVERLAY_REQUIRED` |
| Parâmetro, classe CSS ou estilo desconhecido | Erro nos parâmetros |

## Acessibilidade

- A imagem de fundo é decorativa. Ela é gerada com texto alternativo vazio e fica oculta para leitores de tela.
- A sobreposição não recebe foco nem intercepta cliques. O texto e os links continuam funcionando na ordem de origem.
- Ajuste a sobreposição para manter o texto legível nos temas claro e escuro.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `width` | `content`, `full` | `content` | `content` ocupa a largura do texto e `full` ocupa toda a largura da janela. |
| `content_width` | `container`, `full` | `container` | Largura do conteúdo dentro da faixa, limitada ao contêiner ou a toda a largura disponível. |
| `background_image` | String | — | Imagem de fundo da faixa. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | Como a imagem de fundo preenche a faixa. |
| `background_x` | `left`, `center`, `right` | `center` | Posição horizontal do fundo. |
| `background_y` | `top`, `center`, `bottom` | `center` | Posição vertical do fundo. |
| `overlay` | `none`, `light`, `dark` | `none` | Camada clara ou escura sobre o fundo. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | Intensidade da camada clara ou escura. |
| `padding` | `none`, `sm`, `md`, `lg`, `xl` | `md` | Espaçamento interno da faixa. |
| `tone` | `default`, `muted`, `accent`, `contrast` | `default` | Tom do fundo, normal, atenuado, de destaque ou de contraste. |

<!-- docara:component-parameters:end -->

## Veja também

- [Área de destaque](../hero/)
- [Grade](../grid/) e [cartão](../card/)
- [Blocos de landing page](../landing-blocks/)
- [Passos](../../blocks/steps/) para mostrar uma sequência dentro da faixa
