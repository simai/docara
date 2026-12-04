---
description: Recolha uma explicação complementar em um bloco expansível para manter a instrução principal curta.
---

# Bloco expansível

O bloco expansível oculta informações complementares até que o leitor decida abri-lo. Use-o para detalhes e perguntas frequentes. A instrução principal permanece visível na página.

## Exemplo

:::example {label="Bloco expansível"}
```markdown
:::details
## O que acontece após a compilação?

O Docara cria um site estático que você pode abrir sem um ambiente de execução no servidor.
:::
```
:::

## Sintaxe

```markdown
:::details
## Pergunta breve

Resposta ou explicação com parágrafos, listas ou código.
:::
```

- A primeira linha dentro do bloco é um título `##`, `###` ou `####`. Ele vira o rótulo do botão do bloco e fica fora do sumário da página.
- Depois do título, inclua pelo menos um elemento de conteúdo. Um bloco sem título ou sem conteúdo interrompe a compilação.

O bloco usa o componente de acordeão do SIMAI Framework (`sf-accordion`).

## Variantes

### Aparência

`layout` define a aparência do bloco. Seu significado permanece o mesmo.

:::example {label="Aparência do bloco"}
```markdown
:::details
## Com borda fina

Aparência padrão, adequada para a maioria dos casos.
:::

:::details {layout=surface}
## Com preenchimento

Para um bloco independente que precisa de destaque.
:::

:::details {layout=lines}
## Entre linhas

Para várias perguntas em sequência.
:::

:::details {layout=lines}
## Mais uma pergunta

As linhas separam blocos adjacentes.
:::
```
:::

## Estados

### Aberto ao carregar

O bloco começa fechado. `open=true` o abre quando a página carrega. Use essa opção quando for importante mostrar a informação desde o início, mesmo que seja complementar.

:::example {label="Bloco aberto"}
```markdown
:::details {open=true}
## Aberto por padrão

O conteúdo fica visível desde o início e o leitor pode recolhê-lo quando quiser.
:::
```
:::

## Acessibilidade

- O rótulo do bloco é um botão. Use Tab para focá-lo e Enter ou a barra de espaço para abrir ou fechar o bloco.
- O botão informa aos leitores de tela se o bloco está aberto ou fechado (`aria-expanded`) e está associado ao conteúdo.
- A busca do navegador encontra o texto dentro de um bloco fechado e o abre automaticamente.
- Mantenha ações obrigatórias, mensagens de erro e alertas fora do bloco para que todos os leitores possam vê-los.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `open` | `true`, `false` | `false` | Abre o bloco assim que a página carrega. |
| `layout` | `outline`, `surface`, `lines` | `outline` | Aparência. `outline` usa borda fina, `surface` adiciona preenchimento e `lines` separa a seção com linhas. O nome antigo `view` gera um aviso, mas continua aceito. |

<!-- docara:component-parameters:end -->

## Veja também

- [Links de entrada](../backlinks/) para listar páginas que apontam para esta
- [Aviso](../alert/) para informações que precisam ficar visíveis
- [Abas](../tabs/) para apresentar alternativas equivalentes
