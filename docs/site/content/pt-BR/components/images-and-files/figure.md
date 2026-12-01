---
description: Insira uma ilustração com texto alternativo, legenda e proporção fixa.
---

# Ilustração

Uma ilustração mostra uma imagem com legenda em um quadro de proporção fixa. Use-a quando a imagem explicar o texto e precisar de uma legenda ou de um quadro uniforme.

## Exemplo

:::example {label="Ilustração"}
```markdown
:::figure {ratio=16/9 fit=cover}
![Painel do projeto com gráfico e cartão](../../../assets/figure-scene.webp)

A ilustração panorâmica preenche uma área de 16:9.
:::
```
:::

## Sintaxe

```markdown
:::figure {ratio=4/3}
![Descrição da imagem](../../../assets/scheme.webp)

Legenda da imagem.
:::
```

- Comece com uma imagem em Markdown. Sem imagem, a compilação é interrompida.
- A linha seguinte vira a legenda. Ela é opcional.
- Use uma imagem por bloco.

## Variantes

### Proporção

`ratio` define a proporção do quadro sem distorcer o arquivo. Por padrão,
a imagem mantém as proporções originais.

:::example {label="Quadrado e panorama"}
```markdown
:::figure {ratio=1/1 fit=contain}
![Símbolo do Docara](../../../assets/docara-mark.svg)

Quadro quadrado.
:::

:::figure {ratio=21/9 fit=cover}
![Painel do projeto com gráfico e cartão](../../../assets/figure-scene.webp)

Panorama de 21:9.
:::
```
:::

### Ajuste da imagem

`fit=cover` preenche o quadro e corta as bordas. É adequado para fotografias e cenas.
`fit=contain` exibe a imagem inteira. É adequado para símbolos e diagramas.

:::example {label="Recortar ou mostrar a imagem inteira"}
```markdown
:::figure {ratio=16/9 fit=cover}
![Celular com uma página de documentação](../../../assets/figure-tall.webp)

`cover` corta a parte superior e a inferior da captura de tela vertical.
:::

:::figure {ratio=16/9 fit=contain}
![Celular com uma página de documentação](../../../assets/figure-tall.webp)

`contain` mostra a mesma captura por inteiro.
:::
```
:::

## Acessibilidade

- O texto entre colchetes descreve a imagem (`alt`) para os leitores de tela. Explique o que ela representa, por exemplo “Processo de compilação: Markdown → HTML”.
- A descrição vazia (`![](…)`) identifica uma imagem decorativa, que os leitores de tela ignoram. Use-a apenas quando a imagem não acrescentar informação ao texto.
- A legenda fica visível para todos e complementa o texto alternativo.
- A imagem começa a carregar quando se aproxima da área visível, sem atrasar a abertura da página.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `auto` | Proporção do quadro da imagem. |
| `fit` | `cover`, `contain` | `cover` | `cover` preenche o quadro recortando as bordas. `contain` mostra a imagem inteira. |

<!-- docara:component-parameters:end -->

## Veja também

- [Texto com imagem](../media/) para colocar uma imagem ao lado do texto
- [Links e imagens](/pt-br/authoring/markdown/#links-e-imagens) para inserir uma imagem comum no texto
- [Área de destaque](../../layout/hero/)
