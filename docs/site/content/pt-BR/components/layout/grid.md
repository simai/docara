---
description: Distribua blocos em uma grade responsiva de várias colunas que se reduz a uma coluna no celular.
---

# Grade

A grade distribui blocos independentes, geralmente [cartões](../card/), em colunas. Ela responde à própria largura. Abaixo de 44rem, mostra uma coluna. Até 60rem, mostra duas. Acima disso, usa a quantidade configurada. Assim, os cartões não ficam espremidos entre o menu e o sumário da documentação.

## Exemplo

:::example {label="Grade"}
```markdown
::::grid {columns=3 gap=2}
:::card
#### Markdown

Formato de origem fácil de ler.
:::
:::card
#### JSON

Configuração verificável.
:::
:::card
#### HTML

Site estático pronto para uso.
:::
::::
```
:::

## Sintaxe

```markdown
::::grid {columns=3}
:::card
#### Primeiro bloco

Conteúdo.
:::
:::card
#### Segundo bloco

Conteúdo.
:::
::::
```

- A grade envolve os outros blocos, portanto seu delimitador precisa de um sinal de dois-pontos a mais que os internos, como `::::grid` ao redor de `:::card`.
- Dentro da grade, use blocos do Docara, normalmente cartões. Se houver mais blocos que colunas, os restantes passam para a linha seguinte.

## Variantes

### Colunas

`columns` define quantas colunas aparecem em telas largas, de uma a quatro.

:::example {label="Duas colunas"}
```markdown
::::grid {columns=2 gap=2}
:::card
#### Conteúdo

Primeiro bloco independente.
:::
:::card
#### Composição

Segundo bloco independente.
:::
::::
```
:::

### Espaçamento

`gap` define o espaço entre blocos na escala de espaçamento do SIMAI Framework, de `0` a
`8`. Use o mesmo valor para o grupo inteiro e mantenha o espaçamento uniforme.

:::example {label="Espaçamento de nível 4"}
```markdown
::::grid {columns=2 gap=4}
:::card
#### Mais espaço

Mais distância entre os cartões.
:::
:::card
#### Espaço livre

Útil para blocos grandes.
:::
::::
```
:::

### Quantas colunas couberem

`min` define a largura mínima de cada célula em rem. Aceita `20`, `24` ou `32`. Cada fileira contém
quantas células couberem e distribui o espaço restante entre elas.
Use `min` no lugar de `columns`.

:::example {label="Células com pelo menos 20rem"}
```markdown
::::grid {min=20 gap=2}
:::card
#### Tabela

Linhas e colunas com ordenação.
:::
:::card
#### Quadro

Colunas por estado.
:::
:::card
#### Lista

Registros um abaixo do outro.
:::
::::
```
:::

## Acessibilidade

- A grade controla apenas a disposição. A leitura visual e os leitores de tela seguem a ordem de origem, da esquerda para a direita e de cima para baixo.
- Mantenha a ordem lógica dos blocos. No celular, eles se empilham nessa mesma ordem.
- Os blocos aninhados definem os títulos e a estrutura semântica.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `columns` | `1`, `2`, `3`, `4` | `3` | Número de colunas quando há espaço suficiente na grade. Ela responde à própria largura. Abaixo de 44rem, mostra uma coluna, e até 60rem, duas. |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | Espaço entre as células na escala do SIMAI Framework, de `0` a `8`. |
| `min` | `20`, `24`, `32` | — | Largura mínima de uma célula em rem. Cada fileira recebe quantas células couberem. Este parâmetro é incompatível com `columns`. |

<!-- docara:component-parameters:end -->

## Veja também

- [Cartão](../card/)
- [Colunas e largura](../columns/) para colocar partes da página lado a lado em proporções definidas
- [Blocos de landing page](../landing-blocks/) para grades de cartões de benefícios
- [Como os componentes funcionam](/pt-br/start/component-model/) para saber mais sobre blocos aninhados
