---
description: "O Docara gera automaticamente a navegação estrutural, o sumário da página e os links entre páginas a partir da estrutura do projeto e dos títulos do artigo."
tags: [caminho-de-navegação, sumário, sumário, âncoras, navegação]
---

# Navegação de leitura

Os recursos de navegação ajudam o leitor a saber onde está, o que encontrará na página e para onde pode ir em seguida. O Docara os gera com base na estrutura do projeto Markdown e nos títulos de cada artigo.

## O que aparece na página

A predefinição `docs` oferece quatro configurações:

| Campo | Valor padrão | O que faz |
| --- | --- | --- |
| `reading.breadcrumbs` | `true` | Mostra o caminho da página inicial até a página atual |
| `reading.toc` | `true` | Exibe um sumário com os títulos do artigo |
| `reading.mobile_toc` | `"auto"` | Controla o botão de sumário em dispositivos móveis: `auto`, `always` ou `never` |
| `reading.toc_depth` | `3` | Inclui títulos a partir de H2 até o nível indicado, de 2 a 6 |
| `reading.previous_next` | `true` | Mostra as páginas vizinhas na ordem da árvore |

O componente `sf-contents` do SIMAI Framework exibe o sumário. Em telas largas, ele ocupa uma coluna à direita e destaca a seção em leitura. Abaixo de 1152 px, o modo `auto` exibe acima do artigo um botão com a seção atual que abre a lista. O botão só aparece quando o sumário tem ao menos quatro itens ou inclui um subtítulo de H3 a H6. Assim, páginas curtas com um único nível de seções preservam espaço no início da tela.

Os links “Anterior” e “Próxima” abaixo do artigo são dois cartões do componente `sf-pager` do SIMAI Framework.

Com `always`, o botão móvel aparece sempre que houver itens no sumário. `never` oculta o botão independentemente do tamanho da página. Essas opções preservam o sumário fixo na versão para desktop.

Quando o caminho tem mais de três níveis, o Docara deixa a raiz e a página atual visíveis e agrupa os níveis intermediários em um botão de reticências. Acione-o para expandir o caminho sem sair da página. Antes de o JavaScript carregar, ou quando ele está desativado, o caminho completo enviado pelo servidor continua acessível. Em telas estreitas, ele rola dentro da própria área.

O recolhimento usa o componente básico `breadcrumbs` do SIMAI Framework. O Docara usa a mesma fonte para os níveis da navegação estrutural, a árvore de seções e os links entre páginas, sem manter uma cópia separada do caminho ou criar outro componente.

A predefinição `landing` omite navegação estrutural, sumário e links entre páginas. Esses recursos atendem à leitura da documentação e não fazem parte do layout da landing page.

## Configuração do site e da seção

Em geral, basta ativar esses recursos uma vez em `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

A seção pode substituir um campo específico e manter os demais valores:

```json
{
  "schema": "docara.section.v1",
  "reading": { "toc_depth": 4 }
}
```

## Configuração de uma página

Para manter links estáveis para títulos e ocultar os controles de navegação auxiliares, acrescente a `<page>.page.json`:

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "breadcrumbs": false,
    "toc": false,
    "previous_next": false
  }
}
```

O Docara continua atribuindo valores `id` determinísticos aos títulos. Se o texto e a ordem dos títulos permanecerem iguais, o link para uma seção continuará funcionando mesmo com o sumário oculto. Renomear um título altera a âncora gerada automaticamente. Nesse caso, confira os links que apontam para o fragmento.

## Como as âncoras são geradas

Cada título de H1 a H6 recebe uma âncora Unicode determinística. As letras são convertidas em minúsculas. Espaços e sinais de pontuação se tornam hífens:

```text
## Instalação e configuração
→ #instalação-e-configuração
```

Para títulos repetidos, o Docara acrescenta os sufixos `-1`, `-2` e assim por diante. Títulos sem letras ou números recebem a base `section`. O sumário inclui títulos de H2 a H6 até o limite de `toc_depth`. O H1 continua sendo o título da página.

No Markdown, use um link local comum para apontar à seção gerada:

```markdown
[Ir para a configuração](#instalação-e-configuração)
```

A verificação estática da compilação rejeita links para fragmentos ausentes e páginas com valores HTML `id` duplicados.

## Ordem das páginas

A navegação estrutural e os links entre páginas seguem as mesmas regras de organização:

1. a estrutura dos diretórios define a hierarquia;
2. `navigation.order` define a ordem das páginas do mesmo nível;
3. em caso de empate, o caminho estável do arquivo-fonte determina a ordem;
4. páginas em outros idiomas e páginas com a predefinição `landing` ficam fora da sequência de páginas vizinhas;
5. uma página oculta permanece no caminho, mas não pode ser destino dos links para a página anterior ou seguinte.

`navigation.hidden: true` oculta a página apenas no menu global. Quando ela tem descendentes visíveis, o menu conserva o grupo sem um link artificial. A árvore compartilhada preserva o caminho real da página oculta na navegação estrutural e permite encontrar as páginas visíveis mais próximas para os links de navegação.

A página inicial omite uma trilha de navegação de item único. Uma página com apenas um H1 omite o sumário vazio, mas o H1 continua recebendo uma âncora.

## Quando desativar elementos

- Desative `toc` se a página for curta e tiver apenas um título.
- Use `mobile_toc: "never"` para dispensar a navegação móvel mesmo em páginas longas ou `"always"` para manter sempre o acesso rápido.
- Reduza `toc_depth` se subseções técnicas muito profundas sobrecarregarem a coluna direita.
- Desative `previous_next` em uma página de referência independente que dispense uma ordem de leitura.
- Desative `breadcrumbs` somente quando o conteúdo da página deixar claro o caminho até ela. A árvore à esquerda continua disponível.

Alterar `reading` no nível do site ou da seção exige uma compilação completa. Consulte os valores finais e suas origens em [plano da página após a compilação](/pt-br/reference/schemas/#plano-final-da-página).

## Veja também

- [Menu e seções](/pt-br/authoring/navigation/): ordem das páginas na árvore
- [Preferências de leitura](/pt-br/settings/reader-preferences/) — botões “Modo de leitura” e “Ocultar sumário”
- [Campo reading](/pt-br/reference/section-and-page/)
