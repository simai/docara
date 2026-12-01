---
description: Mostre as páginas da compilação que apontam para o conteúdo atual. A lista é gerada a partir dos links internos.
---

# Links de entrada

O bloco lista as páginas da mesma compilação que apontam para o conteúdo atual. A lista é gerada automaticamente a partir dos links internos. Coloque o bloco no fim do artigo, depois do texto principal.

## Exemplo

:::example {label="Links de entrada"}
```markdown
:::backlinks
:::
```
:::

## Sintaxe

```markdown
:::backlinks {limit=10}
:::
```

- Deixe o bloco vazio. O Docara insere o conteúdo durante a compilação.
- Só são considerados os links internos de páginas da mesma compilação. Links externos e itens de menu ficam de fora.

## Variantes

### Tamanho da lista

`limit` limita o número de links a um valor de `1` a `50`. Se o número de links
ultrapassar o limite, são exibidos os primeiros em ordem estável, para que a lista não varie entre compilações.

:::example {label="Até dois links"}
```markdown
:::backlinks {limit=2}
:::
```
:::

## Estados

### Nenhum link

Se nenhuma página apontar para a página atual, o bloco mostra uma mensagem curta.

## Acessibilidade

- O bloco é uma seção com o título “Páginas que apontam para esta página” e uma lista de links. Os leitores de tela permitem acessá-lo pelo título.
- Cada link usa o título da página de destino.
- O bloco complementa a navegação do artigo. Inclua os links mais importantes no texto ou em “Veja também”.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `limit` | número inteiro | `5` | Quantidade de links de entrada a exibir. |

<!-- docara:component-parameters:end -->

## Veja também

- [Links e imagens](/pt-br/authoring/markdown/#links-e-imagens)
- [Menus e seções](/pt-br/authoring/navigation/)
