---
description: "Coloque uma dica curta com um link abaixo do menu esquerdo. Use a segunda parte da região sidebar em page.json, sem HTML."
---

# Dica abaixo do menu

Um bloco curto sob o menu esquerdo apresenta uma dica e um link para a página relevante. Isso ajuda quem chegou pelo mecanismo de busca a encontrar a próxima etapa.

::::example {src="/pt-br/demonstrator-results/region-sidebar/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json highlight="11-29"}
:::

### Markdown da página

:::code {src="../demonstrator-results/region-sidebar.md" lang=markdown}
:::
::::

Selecione um celular na visualização responsiva acima do exemplo. O menu se recolhe sob um botão no cabeçalho, e a dica o acompanha.

## Como funciona

1. A região `sidebar` recebe duas partes. A primeira, `docara.navigation`, exibe o menu padrão do site.
2. A segunda, `docara.shell`, é um contêiner vazio para blocos próprios. Aqui, ele contém dois elementos: um parágrafo `p` e um link `a`.
3. Os elementos são definidos por campos. O Docara gera o HTML e impede a inserção de scripts ou de endereços de terceiros.

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json lines="11-29" highlight="10,16" dedent=true}
:::

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `tag` | Tipo de elemento: `p` para um parágrafo, `a` para um link, `span` ou `div` |
| `text` | Texto do elemento com até 500 caracteres |
| `href` | Destino do link: caminho dentro do site ou `#âncora` |
| `aria_label` | Nome do link para leitores de tela |
| `utilities` | Até 16 classes do SIMAI Framework para espaçamento e fundo |

Para exibir a dica em todas as páginas da seção, mova `layout` para o `section.json` da seção.

## Veja também

- [Cabeçalho, menu e sumário](../regions-composed/)
- [Aviso ao lado do sumário](../region-aside/)
- [Regiões do layout](/pt-br/settings/layout-and-regions/)
