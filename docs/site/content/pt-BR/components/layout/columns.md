---
description: Distribua texto e blocos em colunas de diferentes proporções ou crie um bloco mais estreito que a coluna da página.
---

# Colunas e largura

As colunas permitem colocar partes da página lado a lado, como texto e código, perguntas e ajuda, ou um resumo e seus detalhes. O bloco de largura `:::container` deixa uma parte mais estreita que a coluna, por exemplo, para centralizar uma chamada para ação.

Os dois blocos respondem à própria largura. A mesma marcação funciona entre o menu e o sumário da documentação, em uma landing page de largura total e dentro de outro bloco.

## Exemplo

:::example {label="Colunas 1:2"}
```markdown
:::columns {ratio=1/2 gap=4 align=start}
### Versão 1.10

O que mudou nesta versão.

---

- Nova coluna “Estado”
- O registro abre ao lado da lista
- Mais rapidez em listas grandes
:::
```
:::

## Sintaxe

```markdown
:::columns {ratio=2/1}
Primeira coluna com conteúdo em Markdown.

---

Segunda coluna.
:::
```

- Separe as colunas com uma linha `---` e deixe uma linha em branco antes e depois.
- O bloco aceita de duas a quatro colunas. Dentro delas, você pode usar Markdown, cartões, avisos, passos e blocos expansíveis. O delimitador externo precisa de um sinal de dois-pontos a mais, por exemplo `::::columns` ao redor de `:::details`.
- Quando falta espaço, as colunas se empilham na mesma ordem.

## Variantes

### Proporções

`ratio` define as proporções da esquerda para a direita. Com `2/1`, a coluna esquerda tem o dobro da largura da direita.
Com `1/1/1`, são três colunas iguais. Informe uma proporção para cada coluna. Se omitir o parâmetro, todas terão
a mesma largura.

:::example {label="Texto e anotação na proporção 3:1"}
```markdown
:::columns {ratio=3/1 align=center}
Largura padrão do painel de registro.

---

**52 caracteres**
:::
```
:::

### Blocos dentro de colunas

Uma coluna pode conter [blocos expansíveis](/pt-br/components/blocks/details/), um [cartão](/pt-br/components/layout/card/), um [aviso](/pt-br/components/blocks/alert/), uma [ilustração](/pt-br/components/images-and-files/figure/) ou [passos](/pt-br/components/blocks/steps/). Nesse caso, acrescente um sinal de dois-pontos ao delimitador externo.

:::example {label="Perguntas e ajuda lado a lado"}
```markdown
::::columns {ratio=2/1}
### Perguntas frequentes

:::details {layout=lines}
### É preciso ter Node.js no servidor?

Não. Ele só é necessário para compilar. O site gerado é estático.
:::

:::details {layout=lines}
### Posso criar uma landing page?

Sim. A predefinição `landing` remove o menu de documentação.
:::

---

:::card
### Em resumo

Docara 3, licença Apache 2.0.
:::
::::
```
:::

### Quando empilhar as colunas

`fold` define em que largura do bloco as colunas passam a ficar uma abaixo da outra. Com `sm`, elas se empilham abaixo de
32rem. Com `md`, abaixo de 44rem. Com `lg`, abaixo de 60rem. Com `none`, nunca se empilham. Por padrão, duas colunas se empilham em `md`, e três ou quatro em `lg`.

:::example {label="Três colunas que nunca se empilham"}
```markdown
:::columns {ratio=1/1/1 fold=none gap=1}
**Markdown**

---

**JSON**

---

**HTML**
:::
```
:::

### Espaçamento e alinhamento

`gap` define o espaço entre colunas na escala de espaçamento do SIMAI Framework, de `0`
a `8`. O padrão é `2`. `align` controla o alinhamento vertical. `start` alinha ao topo, `center` centraliza, `end` alinha à base e `stretch` estende as colunas por toda a altura da linha.

## Largura do bloco

`:::container` deixa o bloco mais estreito que a coluna da página. `width` define a fração da largura:
`1/4`, `1/3`, `1/2`, `2/3`, `3/4` ou `full`. `align` indica onde o bloco fica:
`start`, `center` ou `end`. As frações `1/3`, `1/2` e `2/3` podem ser centralizadas.
Abaixo de 44rem, o bloco ocupa toda a largura da coluna.

:::example {label="Metade da largura, centralizada"}
```markdown
:::container {width=1/2 align=center}
**Comece com um comando.** O Docara cuida do restante.
:::
```
:::

:::example {label="Dois terços no início"}
```markdown
:::container {width=2/3}
Uma legenda de seção ou nota que não precisa ocupar toda a largura.
:::
```
:::

Larguras em caracteres (`width=44`, `width=64`) estarão disponíveis quando o SIMAI Framework incluir sua escala de larguras de texto.

## Acessibilidade

- Esses blocos controlam apenas a disposição. Tanto a leitura visual quanto a navegação com leitores de tela seguem a ordem de origem, da esquerda para a direita.
- Mantenha as partes em uma ordem lógica. Em uma tela estreita, elas se empilham nessa mesma ordem.
- Um título dentro de uma coluna faz parte da hierarquia da página. Respeite os níveis dos títulos.

## Parâmetros

<!-- docara:component-parameters:start -->

### `:::columns`

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `ratio` | `1/1`, `2/1`, `1/2`, `3/1`, `1/3`, `3/2`, `2/3`, `1/1/1`, `2/1/1`, `1/2/1`, `1/1/2`, `1/1/1/1` | — | Proporções das colunas em telas largas, da esquerda para a direita. Com `2/1`, a esquerda tem o dobro da largura da direita. Informe uma proporção por coluna. Sem o parâmetro, as colunas têm larguras iguais. No celular, elas se empilham. |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | Espaço entre as colunas na escala de espaçamento do SIMAI Framework, de `0` a `8`. |
| `fold` | `sm`, `md`, `lg`, `none` | — | Largura do bloco a partir da qual as colunas se empilham. `sm` corresponde a menos de 32rem, `md` a menos de 44rem e `lg` a menos de 60rem. Com `none`, elas nunca se empilham. Por padrão, duas colunas se empilham em `md`, e três ou quatro em `lg`. |
| `align` | `start`, `center`, `end`, `stretch` | — | Alinhamento vertical das colunas. `start` alinha ao topo, `center` centraliza, `end` alinha à base e `stretch` estende as colunas por toda a altura da linha. |

### `:::container`

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `width` (obrigatório) | `1/4`, `1/3`, `1/2`, `2/3`, `3/4`, `full` | — | Largura do bloco como fração da coluna da página. Os valores são `1/4`, `1/3`, `1/2`, `2/3`, `3/4` e `full` para a largura total. Abaixo de 44rem, o bloco ocupa toda a largura. |
| `align` | `start`, `center`, `end` | `start` | Posição do bloco. `start` o coloca no início da linha, `center` o centraliza (para `1/3`, `1/2` e `2/3`) e `end` o coloca no fim. |

<!-- docara:component-parameters:end -->

## Veja também

- [Grade](../grid/) para cartões iguais na mesma fileira
- [Layout](../../layout/) para ajustar o espaço após um bloco com `space`
- [Blocos de landing page](../landing-blocks/)
