---
description: Crie um cartão com título e texto para explicações breves, opções ou pequenos grupos de links.
---

# Cartão

O cartão reúne um título e o texto relacionado em uma superfície própria. Use-o para explicações breves, opções ou pequenos grupos de links. Para colocar vários cartões lado a lado, use uma [grade](../grid/).

## Exemplo

:::example {label="Cartão"}
```markdown
:::card
### Projeto portátil

Você pode manter Markdown e JSON junto ao código e revisar as alterações pelo Git.
:::
```
:::

## Sintaxe

```markdown
:::card
### Título descritivo

Conteúdo breve sobre um mesmo assunto.
:::
```

- Comece o cartão com um título que identifique o conteúdo.
- Dentro do cartão, escreva Markdown comum. O cartão não aceita blocos do Docara (`:::`) aninhados.

## Variantes

### Aparência

`variant=plain` remove a borda, o fundo e o espaçamento interno para integrar o cartão a
outra superfície, como uma faixa ou uma grade com fundo compartilhado.

:::example {label="Aparência do cartão"}
```markdown
:::card
### Com estilo

Superfície, borda e espaçamento interno.
:::

:::card {variant=plain}
### Sem estilo

Apenas o conteúdo, sem superfície própria.
:::
```
:::

### Cartão com link

Se o título do cartão for um único link, você pode clicar em qualquer parte do cartão para abri-lo. O título mantém a cor do texto e aparece sem sublinhado. Ao passar o ponteiro, a borda ganha destaque e o título fica sublinhado. Você pode colocar um ícone em uma linha acima do título.

:::example
```markdown
:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [Busca sem servidor](/pt-br/settings/search/)

O índice é gerado durante a compilação do site e funciona no navegador do leitor.
:::
```
:::

## Acessibilidade

- O cartão é uma região semântica (`section`) com título próprio. Os leitores de tela podem navegar até ela como uma seção da página.
- Escolha o nível do título conforme a posição na página. Use `###` em um cartão dentro de uma seção de nível `##`.
- Em um cartão com link, o único link é o título. O leitor de tela anuncia o nome do link sem ler todo o texto do cartão.
- Evite usar um cartão apenas para colocar uma borda em um texto longo. Um artigo extenso fica mais legível sem ela.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `variant` | `default`, `plain` | `default` | Aparência. `default` exibe borda e fundo, e `plain` remove ambos. |

<!-- docara:component-parameters:end -->

## Veja também

- [Grade](../grid/) para colocar vários cartões em uma fileira
- [Faixa](../surface/) para dar um fundo comum a vários blocos
- [Blocos de landing page](../landing-blocks/) para apresentar benefícios em cartões
