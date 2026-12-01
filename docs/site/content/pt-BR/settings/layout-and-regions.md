---
description: "Escolha o tipo de página, docs ou landing, a largura, os espaçamentos, as barras de rolagem e as cinco regiões do layout: header, sidebar, main, outline e footer."
tags: [layout, layout, regiões, regiões, preset, landing page, largura]
---

# Regiões do layout

O layout define a estrutura da página: tipo, largura da grade, barras de rolagem e regiões que a compõem. Esses dados ficam no JSON e passam pela validação do esquema antes da renderização.

## Dois tipos de página

O mesmo formato de conteúdo atende a dois tipos de página (`preset`):

| Tipo | Quando usar | O que o leitor vê |
| --- | --- | --- |
| `docs` | Guia, referência, base de conhecimento | Menu, navegação estrutural, sumário da página e links para páginas vizinhas |
| `landing` | Página inicial de apresentação ou página de entrada com um objetivo específico | Conteúdo sem o menu da documentação |

Os dois tipos usam o mesmo Markdown, JSON, lock do Framework e regras de segurança. Defina o campo `preset` em `docara.json`, `section.json` ou `<page>.page.json` para escolher o tipo.

## Recipe de uma página de documentação

Crie `content/guides/install.md` e depois o arquivo adjacente `content/guides/install.page.json`:

```json
{
  "schema": "docara.page.v1",
  "title": "Instalação",
  "description": "Como instalar o projeto do zero.",
  "preset": "docs",
  "layout": { "container": { "max": 6 } },
  "navigation": { "order": 20 },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Compile o site e confira se a página aparece no menu com o caminho expandido, se a navegação estrutural leva à visão geral da seção e se o sumário inclui H2 e H3.

## Recipe da landing page

Crie `content/landing.md` e o arquivo de configuração adjacente:

```json
{
  "schema": "docara.page.v1",
  "title": "Landing page",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true },
  "search": { "enabled": false, "indexed": false }
}
```

O conteúdo continua em Markdown. Os blocos de landing page determinam a composição:

- [hero](/pt-br/components/layout/hero/) cria uma área de destaque de largura total;
- [grid](/pt-br/components/layout/grid/) e [card](/pt-br/components/layout/card/) apresentam uma série de recursos sem exigir um componente adicional;
- [figure](/pt-br/components/images-and-files/figure/) ou [media](/pt-br/components/images-and-files/media/) exibem uma captura de tela do produto;
- [logos](/pt-br/components/images-and-files/logos/) exibe os participantes ou clientes;
- [alert](/pt-br/components/blocks/alert/) sem título e com [button](/pt-br/components/inline/button/) encerra a página com uma ação clara.

Títulos comuns, texto e código permanecem no contêiner interno. Somente blocos de largura total registrados ocupam toda a região da landing page. O autor pode dispensar margens negativas, classes CSS e dimensões de mídia.

Consulte [Blocos de landing page](/pt-br/components/layout/landing-blocks/) para conhecer os blocos de benefícios, apresentação de resultados e chamada para ação. [Abrir a página inicial desta documentação](/pt-br/).

## Verificação das duas Recipes

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Acesse `/guides/install/` e `/landing/` por HTTP. Em seguida, pressione `Ctrl+C`.

## Largura, espaçamento e barras de rolagem

```json
{"layout":{"key":"docara.docs","container":{"max":7},"scrollbar":{"preset":"overlay"},"content":{"gap":0}}}
```

- `layout.key` seleciona um layout registrado. Atualmente, está disponível `docara.docs`. A configuração não aceita modelos, arquivos ou classes.
- `layout.container.max` é um número inteiro `1..8`. O Docara o converte na classe `max-container-N` do SIMAI Framework. O token de sistema do Framework fornece a largura real, sem duplicá-la no CSS do Docara. `7` serve para a maioria dos sites. Valores menores estreitam a grade, e valores maiores a alargam. Cabeçalho, grade da documentação, rodapé e conteúdo interno dos blocos de largura total usam o mesmo alinhamento.
- `layout.content.gap` é a distância entre blocos consecutivos do artigo na escala `gap-0..gap-8` do SIMAI Framework. Para documentação convencional, use `0`. O artigo mantém o fluxo normal de blocos, e as margens verticais de títulos, parágrafos, listas e outros elementos adjacentes colapsam conforme as regras do CSS, preservando o espaçamento de cada elemento. Use `1..8` apenas em páginas em que os blocos formam de propósito uma pilha vertical espaçada, como em uma landing page.
- `layout.scrollbar.preset` controla as barras de rolagem do menu esquerdo e do sumário.

A árvore à esquerda e o sumário usam o componente `sf-scrollbar` da versão fixada do SIMAI Framework. O Docara não desenha barras próprias.

| Modo | Comportamento |
| --- | --- |
| `overlay` | Padrão. A barra fina não ocupa espaço na grade. Ela aparece durante a rolagem, alarga quando o ponteiro passa sobre ela e desaparece após uma pausa |
| `persistent` | A mesma barra compacta permanece visível o tempo todo |
| `standard` | Usa a barra padrão do navegador e do sistema operacional |
| `hidden` | Oculta a barra visualmente e mantém a rolagem do conteúdo |

Na ausência do grupo `layout.scrollbar`, o padrão é `overlay`. A seção pode herdar a configuração, e cada página pode substituí-la. O Framework controla cor, largura, resposta ao ponteiro, arraste, tempo até ocultar, rolagem por teclado e direção `ltr/rtl`. O CSS do projeto não substitui esses comportamentos.

Consulte [Identidade visual e tema](/pt-br/settings/branding-and-theme/#esquema-claro-e-escuro-densidade-desfoque-e-cantos) para as opções de esquema de cores, desfoque e cantos.

## Cinco regiões

O layout `docara.docs` contém cinco regiões nomeadas:

| Região | Conteúdo padrão | Obrigatório |
| --- | --- | :---: |
| `header` | Marca e link para a página inicial | — |
| `sidebar` | Menu com vários níveis | — |
| `main` | Markdown da página atual | ✓ |
| `outline` | Sumário da página com links para títulos de H2 a H6 | — |
| `footer` | Vazio | — |

`sidebar` e `outline` são renderizados como elementos semânticos `aside`. `outline` é o nome técnico estável da região direita, identificada na interface como “Sumário da página”. O layout não tem uma região separada chamada `aside`.

## Ativação e desativação simples

Para desativar o menu esquerdo e o sumário direito em uma página, acrescente ao arquivo auxiliar da página:

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "sidebar": { "enabled": false },
      "outline": { "enabled": false }
    }
  }
}
```

O resultado mantém o cabeçalho e o conteúdo principal. O HTML omite os dois elementos `aside` e o botão de menu para dispositivos móveis. [Abrir o exemplo interativo, o resultado e os arquivos-fonte correspondentes](/pt-br/examples/regions-disabled/).

Você pode configurar em:

- `docara.json`: para todo o site;
- `section.json`: para a seção e todos os seus descendentes;
- `<page>.page.json` se aplica somente à página Markdown ao lado do arquivo.

O nível posterior altera apenas as regiões indicadas explicitamente.

Em [exemplos para desenvolvedores](/pt-br/development/examples/), compare regiões ativas, receitas de estrutura da página, herança, ambos os tipos de página e componentes Smart. Os resultados são compilados com o mesmo gerador do site.

## Como uma região é composta

A forma expandida segue a mesma sequência dos pacotes comerciais SIMAI:

```text
Page -> Region -> Section -> Block -> Smart
```

Por exemplo, a navegação esquerda padrão é definida assim:

```json
{
  "layout": {
    "regions": {
      "sidebar": {
        "enabled": true,
        "sections": [
          {
            "id": "docs-navigation",
            "section": "docara.navigation"
          }
        ]
      }
    }
  }
}
```

As seções padrão contêm apenas um identificador estável de instância e a referência a uma seção registrada. Os slots, o bloco `shell.smart`, o componente Smart, `maximum_depth` e a vinculação de dados ficam na definição de `resources/sections/docara.navigation.json`, sem duplicação por página:

| Região | Seção | Componente Smart | Dados |
| --- | --- | --- | --- |
| `header` | `docara.header` | `docara.brand` | `docara.branding` |
| `sidebar` | `docara.navigation` | `docara.navigation` | `docara.navigation` |
| `outline` | `docara.outline` | `docara.toc` | `docara.outline` |

Uma seção é uma receita registrada para preencher uma região. Um componente Smart é um elemento de interface independente com manifesto, props, views, modelos, recursos e estado de prontidão. Por isso, `docara.header` continua sendo o nome da seção, enquanto o componente de marca se chama `docara.brand`. Da mesma forma, `docara.outline` é o nome da seção e `docara.toc` é o componente de sumário.

A compilação rejeita outras combinações para uma seção padrão.

## Composição própria da região

Para preencher uma região, use a seção registrada `docara.shell`. Ela aceita identificadores estáveis de blocos, utilitários validados do SIMAI Framework e dois tipos de chamada:

- `shell.element` — um elemento semântico seguro com texto e, para `a`, um `href` local;
- `shell.smart` — um Smart registrado com props validadas pelo seu manifesto exato. Se o Smart ler dados da estrutura da página, escolha `bind` somente entre as opções de `BindingRegistry` tipado e respeite a capacidade declarada da região.

Rodapé mínimo:

```json
{
  "layout": {
    "regions": {
      "footer": {
        "enabled": true,
        "sections": [
          {
            "id": "site-footer",
            "section": "docara.shell",
            "utilities": ["flex", "flex-col", "gap-1"],
            "blocks": [
              {
                "id": "copyright",
                "block": "shell.element",
                "slot": "content",
                "element": {
                  "tag": "p",
                  "text": "Docara — documentação como código.",
                  "utilities": ["m-0"]
                }
              }
            ]
          }
        ]
      }
    }
  }
}
```

O Docara define o espaçamento entre a borda da coluna e o conteúdo. Na coluna esquerda, o texto se alinha aos itens de menu. Na direita, se alinha ao sumário sem encostar na linha divisória. O rodapé tem uma linha divisória e espaçamento vertical próprio. Use utilitários apenas para posicionar os elementos dentro da região.

Selecione apenas uma tag permitida, texto, link local e utilitários presentes na projeção exata do Framework. O contrato não aceita strings HTML, PHP, Blade, HTML bruto, manipuladores de eventos, URLs JavaScript, strings de estilo ou classe, callbacks nem caminhos para modelos.

`resources/framework/view-utilities.json` lista os utilitários permitidos. São classes do SIMAI Framework, como `bg-surface-page` para o fundo da página e a dupla `border-bottom-1 border-bottom-solid` para a borda inferior. Os nomes antigos `surface-0`, `bg-surface-0` e `border-bottom` saíram do Framework, mas o Docara continua aceitando-os. Na página, ele emite as classes atuais e registra a substituição no plano da página (`deprecated_utilities`). Use os nomes atuais nos arquivos novos.

A navegação oferece três variantes de apresentação registradas: `header`, `tree` e `compact`. Elas pertencem ao mesmo `docara.navigation` e passam pelo mesmo Gateway. Exemplo de bloco em uma seção compatível:

```json
{
  "id": "navigation",
  "block": "shell.smart",
  "slot": "content",
  "smart": "docara.navigation",
  "view": "compact",
  "bind": "docara.navigation",
  "props": {"maximum_depth": 4}
}
```

Os campos `items`, `label`, `expand_label`, `collapse_label` e `contains_current_label` são fornecidos pela vinculação de dados e não são preenchidos manualmente.

Fontes dos exemplos interativos:

- [cabeçalho com a marca](/pt-br/examples/region-header/);
- [Barra lateral com bloco adicional](/pt-br/examples/region-sidebar/);
- [aside com sumário e aviso](/pt-br/examples/region-aside/);
- [Rodapé com elementos seguros](/pt-br/examples/region-footer/).

### Dados do conjunto de componentes no rodapé

Um site que documenta um conjunto de componentes, como o SIMAI View, identifica o conjunto no rodapé de cada página. Ele mostra nome, versão, SIMAI Framework exigido, licença, link para o código-fonte e histórico de versões. Em cada compilação, o bloco `shell.set-passport` monta a linha com base na descrição do conjunto `set.json` e no comprovante do pacote fixados em `simai-framework.lock.json`. Assim, a linha acompanha as atualizações do conjunto.

```json
{
  "id": "set",
  "block": "shell.set-passport",
  "slot": "content",
  "package": "view",
  "history": "/pt-br/guide/history/"
}
```

- `package` é o nome do conjunto em `package_projections` no arquivo de lock. O pacote precisa declarar `set.json` para ser reconhecido como conjunto.
- `history` é um link opcional para o histórico de versões, com endereço relativo à raiz do site.

Enquanto `set.json` não informar um número de versão, aparece o código curto da compilação, por exemplo “SIMAI View, compilação 4d70706”. O link para o código-fonte usa o repositório GitHub indicado na descrição do conjunto. Esse é o único link externo que o Docara acrescenta ao rodapé automaticamente. O bloco só pode ficar na região `footer`. Os textos da linha usam as chaves `set.*` em `lang.json` (consulte [referência de `lang.json`](/pt-br/reference/lang-json/)).

## Como a marcação é formada

Layout e Section apontam para View Trees seguras e registradas:

```text
Layout View Tree -> Region
Section View Tree -> Slot -> Block -> Smart
```

A View Tree fica em `resources/views/*.json` e aceita um conjunto limitado de tags semânticas, atributos seguros e utilitários da projeção exata do SIMAI Framework. Classes ou tags desconhecidas, regiões repetidas e slots repetidos interrompem a compilação com erro. Elementos finais com apresentação complexa podem usar Blade por meio do registro interno do Docara. Arquivos do autor não fornecem caminhos para Blade.

## O que não pode ser desativado

`main` é obrigatório para `docara.docs`. O valor `layout.regions.main.enabled: false` interrompe a compilação com `DECLARATIVE_REQUIRED_REGION_DISABLED`.

Para uma estrutura substancialmente diferente, registre outro layout e preserve o contrato do layout existente.

## Herança e origem dos valores

`sections` é um array. Um array definido posteriormente substitui o herdado por inteiro. Uma alteração parcial em `enabled` preserva a lista de seções herdada. Os identificadores de seções e blocos devem ser únicos, e sua ordem segue a do array de forma determinística. [Exemplo interativo de três níveis com redefinição](/pt-br/examples/composition-inheritance/) mostra o resultado de `docara.json → section.json → page.page.json`.

O resultado e o arquivo responsável estão em:

```text
build_<environment>.docara/resolved-page-plans.json
```

Confira `configuration.layout.regions` e os ponteiros correspondentes no formato `/layout/regions/sidebar/enabled` em `provenance`.

:::ui.alert
{"type":"info","title":"As regiões já são definidas por dados","supporting-text":"O compilador recebe um contrato de layout permitido. Cabeçalho, barra lateral e sumário passam a ser definidos pelo contrato, sem seleção fixa no código."}
:::

[composição da interface](/pt-br/development/composition/) lista as seções compatíveis com cada região, os slots e os blocos. Antes de renderizar, o Docara rejeita regiões desconhecidas, seções ou blocos incompatíveis, utilitários inválidos na View Tree e caminhos inseguros.

## Veja também

- [Herança das regiões](/pt-br/settings/levels-and-inheritance/#regiões-do-layout)
- [Componentes Smart](/pt-br/development/smart-components/) — componentes do cabeçalho, do menu e do sumário
- [Exemplo interativo de cabeçalho, menu e sumário](/pt-br/examples/regions-composed/)
