---
noindex: true
---

# Como a página inicial foi construída

A página inicial apresenta o Docara e dá acesso à documentação. Ela combina Markdown comum, componentes tipados do Docara e utilitários do SIMAI Framework.

:::cta
[Abrir a página inicial](/pt-br/)
:::

## Blocos utilizados

:::features
- :icon[web]{size=2 container=square variant=tonal scheme=primary} **Destaque e ações.** A seção inicial, centralizada, explica a quem o Docara se destina e leva ao início rápido. Um efeito de fundo atrás do texto dispensa a troca de imagens ao mudar de idioma.
- :icon[code]{size=2 container=square variant=tonal scheme=primary} **Código e recursos.** Um pequeno bloco de comandos mostra como criar o primeiro site. Os cartões com ícones Material Symbols apresentam os diferenciais e os recursos incluídos no Docara.
- :icon[help]{size=2 container=square variant=tonal scheme=primary} **Perguntas e chamada final.** Perguntas expansíveis esclarecem as dúvidas mais comuns. O bloco final oferece uma única ação.
:::

A página inicial dispensa imagens com texto. O ícone de cada cartão de recursos é um componente
`:icon[...]` no início do item da lista. Por exemplo:
`- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **Título.** Texto.`
Ele aparece acima do título do cartão, como uma imagem.

O Markdown da página inicial está em `content/pt-BR/index.md`. Consulte [Área de destaque](/pt-br/components/layout/hero/) e [Bloco expansível](/pt-br/components/blocks/details/) para a seção inicial e as perguntas, e [Efeitos de fundo](/pt-br/components/layout/effects/) para a animação. Os blocos `features`, `showcase`,
`promo`, `columns` e `cta` têm exemplos interativos em
[Blocos de landing page](/pt-br/components/layout/landing-blocks/). Os demais estão na [referência de componentes](/pt-br/components/).
