---
description: Mostre a árvore de diretórios e arquivos do projeto com níveis de aninhamento visíveis e pastas que podem ser recolhidas.
---

# Árvore de arquivos

A árvore mostra a organização dos diretórios e arquivos. Use-a para indicar onde fica um arquivo e quais itens estão ao redor.

## Exemplo

:::example {label="Árvore de arquivos"}
```markdown
:::tree
- content
  - ru
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
:::

## Sintaxe

```markdown
:::tree
- pasta
  - arquivo aninhado
- arquivo
:::
```

- Inclua uma lista Markdown com marcadores. Use dois espaços de recuo por nível.
- Itens com uma sublista representam pastas, e os demais representam arquivos. O rótulo pode conter código: `` `index.md` ``.

O bloco usa a árvore do SIMAI Framework (`sf-tree`).

## Variantes

### Recolher pastas

Por padrão, as pastas podem ser recolhidas. `interactive=false` cria uma lista aninhada estática com todas as pastas abertas e sem controles interativos. Um ícone identifica cada arquivo ou pasta. Cada novo nível é alinhado sob o nome da pasta que o contém.

:::example {label="Árvore estática"}
```markdown
:::tree {interactive=false}
- content
  - index.md
- docara.json
:::
```
:::

## Estados

### Pastas abertas

Todas as pastas aparecem abertas ao carregar a página, mesmo sem scripts. Ao recolher uma pasta, o ícone muda para o de pasta fechada.

## Acessibilidade

- A árvore usa `tree`. Tab leva o foco à árvore. Percorra as linhas com as setas para cima e para baixo. A seta para a direita expande a pasta e a esquerda a recolhe. Home e End levam à primeira e à última linha.
- Você também pode recolher uma pasta clicando no ícone.
- A árvore estática é uma lista aninhada. Ela não recebe foco e o leitor de tela anuncia os níveis da lista.
- Use a árvore para explicar a estrutura. Para navegar pelas páginas, use o menu lateral do site.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `interactive` | `true`, `false` | `true` | Permite recolher pastas com o mouse ou o teclado. Com `false`, a árvore permanece expandida. |

<!-- docara:component-parameters:end -->

## Veja também

- [Arquivos do projeto](/pt-br/start/project-files/) para ver a árvore de um projeto Docara
- [Listas e citações](/pt-br/authoring/markdown/#listas-e-citações)
- [Código](../../code-and-data/code/)
