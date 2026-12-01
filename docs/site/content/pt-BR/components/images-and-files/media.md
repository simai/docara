---
description: Coloque uma imagem ao lado de um texto breve. Em telas estreitas, o bloco organiza as duas partes em uma coluna.
---

# Texto com imagem

Este bloco coloca uma breve explicação ao lado de uma imagem. Em telas largas, usa duas colunas. No celular, as partes se empilham na ordem de leitura.

## Exemplo

:::example {label="Texto com imagem"}
```markdown
:::media
## Texto à esquerda

A imagem complementa a explicação e aparece abaixo do texto em telas estreitas.

![Diagrama com o código-fonte, os componentes e a página gerada](../../../assets/media-flow.webp)
:::
```
:::

## Sintaxe

```markdown
:::media
## Título descritivo

Uma breve explicação sobre a relação entre o texto e a imagem.

![Descrição da imagem](../../../assets/scheme.webp)
:::
```

- Inclua texto e uma imagem em um parágrafo próprio. Se faltar um dos dois, a compilação é interrompida com `MARKDOWN_MEDIA_CONTENT_REQUIRED`.
- Se o bloco contiver várias imagens, a primeira ocupará a coluna de imagem e as demais ficarão no texto. Para apresentar várias imagens, use [ilustrações](../figure/).

## Variantes

### Lado da imagem

`side` indica de que lado a imagem aparece em telas grandes. A ordem no
Markdown de origem permanece a mesma.

:::example {label="Imagem à esquerda"}
```markdown
:::media {side=left}
## Imagem à esquerda

A variante invertida mantém a ordem original no Markdown.

![Componentes da página ao redor do símbolo do Docara](../../../assets/media-components.webp)
:::
```
:::

### Proporção

`ratio` define a proporção da imagem para evitar mudanças de posição
durante o carregamento.

:::example {label="Imagem quadrada"}
```markdown
:::media {ratio=1/1}
## Quadrado

Adequado para símbolos e retratos.

![Componentes da página ao redor do símbolo do Docara](../../../assets/media-components.webp)
:::
```
:::

## Acessibilidade

- As duas disposições mantêm a ordem de leitura, primeiro o texto e depois a imagem.
- Descreva a informação transmitida pela imagem, por exemplo “Uma página do Docara em uma tela larga e em uma tela estreita”.
- A imagem começa a carregar quando o leitor se aproxima dela, sem atrasar a abertura da página.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `side` | `left`, `right` | `right` | Lado em que a imagem aparece. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | Proporção da imagem. |

<!-- docara:component-parameters:end -->

## Veja também

- [Ilustração](../figure/)
- [Blocos de landing page](../../layout/landing-blocks/)
- [Área de destaque](../../layout/hero/)
