---
description: "Blocos features, showcase, promo, columns e cta para landing pages. Veja exemplos interativos de benefícios, apresentações de resultados, chamadas para ação e colunas."
tags: [landing-page, landing, features, showcase, promo, columns, cta]
---

# Blocos de landing page

Use esses blocos para criar uma página de produto. A [página inicial](/pt-br/) deste site combina os blocos com uma área de destaque e perguntas expansíveis. Escreva Markdown comum entre `:::nome` e `:::`. O conteúdo determina a aparência, e o SIMAI Framework define a largura, o espaçamento e o tema.

| Bloco | Uso |
| --- | --- |
| [`features`](#features-cartões-de-benefícios) | Dois a seis cartões com ícone ou imagem, título e texto breve |
| [`showcase`](#showcase-apresentar-o-resultado) | Título, explicação, ação e imagem grande do resultado |
| [`promo`](#promo-chamada-final) | Bloco de encerramento da página com uma única ação |
| [`columns`](../columns/) | Duas a quatro colunas lado a lado com proporções definidas |
| [`cta`](#cta-botão-de-ação) | Um único link destacado como botão |

## Exemplo

:::example {label="Cartões de benefícios"}
```markdown
:::features
- :icon[description]{size=2 container=square variant=tonal scheme=primary} **Markdown.** Escreva as páginas em texto simples.
- :icon[tune]{size=2 container=square variant=tonal scheme=primary} **JSON.** Esquemas validam a configuração.
- :icon[public]{size=2 container=square variant=tonal scheme=primary} **HTML.** Abra o site gerado sem servidor.
:::
```
:::

## Sintaxe

- Um bloco começa com `:::nome` no início da linha e termina em uma linha com `:::`.
- Não aninhe esses blocos uns nos outros nem dentro de outros blocos do Docara. Dentro de `columns`, você pode escrever Markdown comum.
- Links e imagens devem usar `https://` ou caminhos internos do site.
- Violar essas regras interrompe a compilação com um código, como `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` ou `MARKDOWN_CTA_LINK_REQUIRED`. Consulte as causas e soluções na [referência de erros das páginas](/pt-br/reference/errors/content/#features-logos-cta-showcase-promo-columns-surface).

Consulte [Área de destaque](../hero/) para o bloco de abertura e [Bloco expansível](../../blocks/details/) para perguntas. Veja como os componentes funcionam juntos em [Como a página inicial foi criada](/pt-br/landing/).

### Features. Cartões de benefícios

O bloco converte uma lista com marcadores em uma grade de cartões. Inclua de dois a seis itens com um parágrafo cada. O item pode começar com um ícone
`:icon[...]` ou uma imagem, que aparece acima do texto do cartão. O texto em negrito no
início do item se torna o título do cartão.

:::example {label="Cartões com ícones"}
```markdown
:::features
- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **Rapidez.** A compilação gera HTML, CSS e JavaScript prontos para uso.
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **Busca.** O índice funciona no navegador do leitor sem servidor.
- :icon[translate]{size=2 container=square variant=tonal scheme=primary} **Idiomas.** Cada idioma tem sua própria pasta com Markdown.
:::
```
:::

Um ícone em outra posição aparece dentro do texto. Você também pode usar uma imagem: `- ![](../../../assets/feature-layout.webp) **JSON.** Texto.` A imagem é decorativa e pode ter o texto alternativo vazio.

:::example {label="Cartões com imagens"}
```markdown
:::features
- ![](../../../assets/feature-content.webp) **Markdown.** O conteúdo permanece legível no texto de origem.
- ![](../../../assets/feature-layout.webp) **JSON.** A configuração é herdada e validada com esquemas.
- ![](../../../assets/feature-build.webp) **PHP.** A compilação dispensa Node.js.
:::
```
:::

### Showcase. Apresentar o resultado

Este bloco dá destaque ao resultado. Inclua um título de segundo nível, um ou dois parágrafos, um link de ação opcional e uma imagem na última linha. A imagem é informativa e exige texto alternativo. Em telas largas, o texto fica ao lado da imagem. Nas estreitas, fica acima.

:::example {label="Apresentação do resultado"}
```markdown
:::showcase
## Confira o resultado antes de publicar

O Docara monta a interface da documentação a partir de Markdown, JSON e componentes
validados.

[Abrir o guia de início rápido](/pt-br/start/quick-start/)

![Página de documentação nos temas claro e escuro](../../../assets/showcase.webp)
:::
```
:::

### Promo. Chamada final

O bloco encerra a página com um título de segundo nível, um ou dois parágrafos e exatamente um link de ação. A imagem na última linha é opcional. Um fundo suave diferencia o bloco. Na página inicial deste site, ele aparece no fim e leva ao guia de início rápido.

:::example {label="Chamada final"}
```markdown
:::promo
## Compile seu primeiro site

O guia de início rápido leva você de um diretório vazio a uma página pronta para abrir no navegador.

[Ir para o guia de início rápido](/pt-br/start/quick-start/)
:::
```
:::

:::example {label="Chamada com imagem"}
```markdown
:::promo
## Uma fonte para o site e a documentação

Markdown e JSON se transformam em um site estático validado.

[Como funciona](/pt-br/start/component-model/)

![](../../../assets/promo.webp)
:::
```
:::

### Columns. Colunas

Coloque de duas a quatro partes da página lado a lado com proporções definidas. Consulte [Colunas e largura](../columns/).

### CTA. Botão de ação

O bloco destaca um link como botão. Inclua exatamente um link com texto.

:::example {label="Botão de ação"}
```markdown
:::cta
[Abrir o catálogo de componentes](/pt-br/components/)
:::
```
:::

Se houver várias ações, use [links com aparência de botão](/pt-br/components/inline/button/) em um parágrafo ou um bloco showcase com links.

## Acessibilidade

- Os cartões de `features` e as colunas de `columns` mantêm a ordem de origem. No celular, eles se empilham na ordem em que foram escritos.
- A imagem de `showcase` é informativa e precisa de uma descrição. As imagens de `features` e `promo` são decorativas e podem ter texto alternativo vazio `![](…)`.
- Os links de ação em `showcase`, `promo` e `cta` são links comuns. Use Tab e Enter. Indique a ação no texto, como “Ir para o início rápido”.
- Os títulos dos blocos (`##` em `showcase` e `promo`, e `###` em `columns`) fazem parte da hierarquia da página. Respeite os níveis.

## Parâmetros

<!-- docara:component-parameters:start -->

### `:::cta`

Não aceita parâmetros.

### `:::features`

Não aceita parâmetros.

### `:::promo`

Não aceita parâmetros.

### `:::showcase`

Não aceita parâmetros.

<!-- docara:component-parameters:end -->

## Veja também

- [Área de destaque](../hero/)
- [Grade](../grid/) e [cartão](../card/) para criar suas próprias grades de cartões
- [Link com aparência de botão](../../inline/button/)
- [Como a página inicial foi criada](/pt-br/landing/)
