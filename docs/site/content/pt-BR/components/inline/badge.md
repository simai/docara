---
description: "Acrescente um distintivo de estado, versão ou categoria ao texto e escolha sua aparência, cor e tamanho."
---

# Distintivo

O distintivo é um rótulo curto que indica um estado, uma versão ou uma categoria no texto. Use-o para destacar uma ou duas palavras.

## Exemplo

:::example {label="Distintivo"}
```markdown
O componente está pronto :badge[Novo]{variant=tonal scheme=primary size=1}
```
:::

## Sintaxe

```markdown
:badge[Texto do rótulo]{scheme=success}
```

- Escreva o rótulo entre colchetes e os parâmetros entre chaves. Todos os parâmetros são opcionais.
- O distintivo faz parte de uma linha de texto, em um parágrafo, uma lista, uma célula ou um título.
- Um parágrafo formado apenas por distintivos os dispõe em uma fileira. Quando falta espaço, eles passam para a linha seguinte e mantêm a mesma distância entre si.

O distintivo usa o componente `sf-badge` do SIMAI Framework.

## Variantes

### Aparência

`variant` controla o destaque visual do distintivo.

:::example {label="Estilos de distintivo"}
```markdown
:badge[Com preenchimento]{variant=main size=1}
:badge[Fundo suave]{variant=tonal size=1}
:badge[Com borda]{variant=outline size=1}
```
:::

### Cor

`scheme` seleciona uma cor da paleta do SIMAI Framework, que pode ser primária, secundária,
neutra ou de estado.

:::example {label="Cores do distintivo"}
```markdown
:badge[Primária]{scheme=primary size=1}
:badge[Secundária]{scheme=secondary size=1}
:badge[Terciária]{scheme=tertiary size=1}
:badge[Neutra]{scheme=neutral size=1}
:badge[Informação]{scheme=info size=1}
:badge[Sucesso]{scheme=success size=1}
:badge[Atenção]{scheme=warning size=1}
:badge[Erro]{scheme=danger size=1}
:badge[Sobre a superfície]{variant=main scheme=on-surface size=1}
```
:::

### Tamanho

`size` seleciona um nível da escala do SIMAI Framework. Por padrão, o distintivo
é pequeno para caber na linha de texto.

:::example {label="Tamanhos do distintivo"}
```markdown
:badge[1/3]{size=1/3}
:badge[1/2]{size=1/2}
:badge[1]{size=1}
```
:::

### Nome e valor

`value` adiciona um segundo texto, formando o par “nome │
valor”, por exemplo, um pacote e sua versão. Uma linha vertical fina da altura do texto separa os dois. O par fica na mesma linha. Nomes longos são abreviados com reticências e o valor permanece inteiro. Sem `value`, o distintivo aparece como de costume.

:::example {label="Distintivo com nome e valor"}
```markdown
:badge[@simai-studio/view]{value=1.19.1 variant=outline scheme=neutral size=1}
:badge[docara]{value=3.20.0 variant=outline scheme=primary size=1}
:badge[Estado da compilação]{value=Pronto scheme=success size=1}
```
:::

Coloque entre aspas um valor que contenha espaços, como `value="1.19.1 beta"`. Um valor vazio causa erro de compilação. O distintivo é estático e clicar nele não copia o texto.

## Acessibilidade

- Os leitores de tela leem o distintivo junto com o restante da linha. Escolha um rótulo que faça sentido mesmo sem a cor.
- A cor reforça o rótulo. Por exemplo, mostre a palavra “Erro” sobre um fundo vermelho.
- Para levar o leitor a outra página, use um [link com aparência de botão](../button/). Os distintivos são estáticos.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `variant` | `main`, `tonal`, `outline` | `tonal` | Aparência. `main` aplica o preenchimento principal, `tonal` usa um fundo suave e `outline` adiciona uma borda. O nome antigo `type` continua aceito com um aviso. |
| `scheme` | `primary`, `secondary`, `tertiary`, `neutral`, `info`, `success`, `warning`, `danger`, `on-surface` | `primary` | Cor da paleta do SIMAI Framework. Pode ser primária, secundária, neutra ou de estado. |
| `size` | `1/3`, `1/2`, `1` | `1/3` | Nível de tamanho do distintivo. |
| `value` | String | — | Valor exibido depois do nome e separado por uma linha fina, como em “nome │ valor”. Use-o, por exemplo, para a versão de um pacote. Um valor vazio causa erro. |

<!-- docara:component-parameters:end -->

## Veja também

- [Link com aparência de botão](../button/)
- [Ícone](../icon/)
- [Entrada de teclado](../kbd/)
