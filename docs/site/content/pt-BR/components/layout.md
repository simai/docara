---
description: Cartões, grades, áreas de destaque e outros blocos para compor páginas de documentação ou landing pages.
---

# Layout

Cartões, grades, áreas de destaque e outros blocos para compor páginas de documentação ou landing pages.

| Componente | Uso |
| --- | --- |
| [Cartão](/pt-br/components/layout/card/) | Bloco curto e independente com título |
| [Grade](/pt-br/components/layout/grid/) | Cartões em uma fileira que se empilham no celular |
| [Colunas e largura](/pt-br/components/layout/columns/) | Partes da página lado a lado com proporções definidas e blocos mais estreitos que a coluna da página |
| [Faixa](/pt-br/components/layout/surface/) | Faixa com estilo que ocupa toda a largura de uma parte da página |
| [Área de destaque](/pt-br/components/layout/hero/) | Abertura da landing page com título, descrição, ações e imagem |
| [Efeitos de fundo](/pt-br/components/layout/effects/) | Animação atrás do texto da área de destaque em vez de imagem de fundo |
| [Blocos de landing page](/pt-br/components/layout/landing-blocks/) | Cartões de benefícios, apresentação de resultados, colunas e chamada para ação |

## Como escolher

A landing page começa com uma área de destaque que reúne título, descrição, ações e uma imagem ou efeito de fundo. Em seguida vêm os cartões em grade, as colunas e os blocos de apresentação. Uma faixa pode destacar uma parte da página com um fundo de largura total. No celular, os blocos passam automaticamente para uma coluna, sem marcação adicional.

## Espaço após um bloco

O Docara deixa um pequeno espaço após cada bloco e um maior antes dos títulos de seção. `space` define explicitamente o espaço após o bloco usando a escala do SIMAI Framework, de `0` a `8`, com `1` como padrão. Todos os blocos aceitam o parâmetro, incluindo áreas de destaque, grades, colunas, faixas e avisos.

Se `space` for informado, ele define a distância exata até o próximo bloco ou título. Um título após esse bloco não adiciona sua própria margem superior. Sem o parâmetro, o espaçamento habitual permanece. Assim, o bloco anterior controla a distância.

```markdown
:::hero {layout=split padding=2xl space=6}
# Documentação a partir de arquivos

O site é compilado automaticamente.
:::

## Por que usar

::::grid {columns=3 space=6}
:::card
#### Rapidez

Compilação com um único comando.
:::
::::
```

Em uma landing page, você pode usar o mesmo espaçamento para todas as seções, por exemplo `space=6`.
