---
description: Escreva fórmulas TeX em linha ou em um bloco separado e inclua uma descrição para leitores de tela.
---

# Fórmula matemática

O bloco renderiza uma fórmula escrita em TeX. Use-o para expressões breves ou fórmulas independentes. Divida deduções longas em vários blocos e inclua explicações entre eles.

## Exemplo

:::example {label="Fórmula"}
```markdown
:::math {label="Teorema de Pitágoras"}
a^2 + b^2 = c^2
:::
```
:::

## Sintaxe

```markdown
:::math {label="Área do círculo"}
S = \pi r^2
:::
```

- Inclua somente a fórmula TeX, sem os delimitadores `$`.
- Um bloco vazio interrompe a compilação com `MARKDOWN_MATH_SOURCE_REQUIRED`.

O Docara preserva o TeX original no HTML sem interpretá-lo na compilação. O navegador renderiza a fórmula com o KaTeX incluído no Docara. Ele carrega apenas nas páginas com fórmulas e funciona offline.

## Variantes

### Apresentação

`display=block` mostra a fórmula em uma linha própria e `display=inline` a apresenta de forma
compacta dentro do texto.

:::example {label="Fórmulas em linha e em bloco"}
```markdown
:::math {display=inline label="Teorema de Pitágoras"}
a^2 + b^2 = c^2
:::

:::math {display=block label="Integral de zero a infinito"}
\int_0^\infty e^{-x}\,dx = 1
:::
```
:::

## Estados

### Sem JavaScript

Se os scripts estiverem desativados, o código TeX original aparece em fonte monoespaçada.

## Acessibilidade

- A fórmula tem o papel `math` e o nome acessível definido por `label`, anunciado pelo leitor de tela.
- Descreva o significado da expressão, como “Teorema de Pitágoras”, em vez de enumerar seus símbolos.
- Sem `label`, o nome é genérico. Ele equivale a “Fórmula matemática” em russo e a “Mathematical formula” nos demais idiomas. Dê um nome específico a cada fórmula.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `display` | `inline`, `block` | `block` | `block` posiciona a fórmula em uma linha própria e `inline` a inclui no texto. |
| `label` | String | `Mathematical formula` | Descrição da fórmula para leitores de tela. |

<!-- docara:component-parameters:end -->

## Veja também

- [Diagrama](../diagram/)
- [Código](../code/)
