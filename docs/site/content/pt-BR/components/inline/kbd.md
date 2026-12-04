---
description: Indique uma tecla ou combinação de teclas de forma que o leitor possa distingui-la do texto e do código de uma instrução.
---

# Entrada de teclado

Este componente distingue as teclas do texto e do código nas instruções.

## Exemplo

:::example {label="Tecla"}
```markdown
Pressione :kbd[Esc] para fechar a janela.
```
:::

## Sintaxe

```markdown
:kbd[Ctrl]
```

- Escreva entre colchetes o nome que aparece na tecla. O conteúdo é texto simples. O HTML não é interpretado e os caracteres `<` e `>` aparecem literalmente.
- Uma tecla vazia (`:kbd[]`) interrompe a compilação com `CONTENT_COMPONENT_SLOT_REQUIRED`.

## Variantes

### Combinações

Escreva cada tecla separadamente, com um sinal `+` entre elas. As teclas ligadas por `+` aparecem como uma combinação do SIMAI Framework, lado a lado e sem mostrar `+`. Para indicar uma sequência, separe as teclas com palavras como “depois”.

:::example {label="Combinação de teclas"}
```markdown
Abra a busca com :kbd[⌘] + :kbd[K] e depois pressione :kbd[Enter].
```
:::

## Acessibilidade

- O componente de tecla do SIMAI Framework gera um elemento `<kbd class="sf-kbd">`. Quando contém um único caractere (`⌘` ou `K`), a tecla aparece como um quadrado. Uma combinação inclui várias teclas em `<kbd class="sf-kbd--group">`. O sinal `+` permanece na marcação como `.sf-kbd-join`. Os leitores de tela reconhecem o conjunto como entrada de teclado.
- Use a palavra ou o símbolo que aparece na tecla, como `Esc`, `Enter` ou `⌘`.
- Para comandos de menu, nomes de arquivo ou código, use texto comum ou crases.

## Parâmetros

<!-- docara:component-parameters:start -->

Não aceita parâmetros.

<!-- docara:component-parameters:end -->

A inclusão de parâmetros, como `:kbd[Esc]{size=1}`, interrompe a compilação com `CONTENT_COMPONENT_PROP_UNKNOWN`.

## Veja também

- [Distintivo](../badge/)
- [Código](../../code-and-data/code/)
