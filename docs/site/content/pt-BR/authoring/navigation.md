---
description: "Como o Docara monta os menus a partir dos arquivos e diretórios: páginas de seção, ordem, páginas ocultas, menu superior, profundidade da árvore e navegação em telas estreitas."
tags: [menu, navegação, seções, ordem, order, hidden]
---

# Menu e seções

O Docara monta o menu lateral a partir da estrutura dos arquivos Markdown. Ao adicionar uma página, ela aparece no menu. Ao mover o arquivo, sua posição na árvore muda. Não é preciso manter uma lista separada de itens.

## Como a árvore é formada

A hierarquia segue os diretórios e os arquivos Markdown, independentemente do `slug` público. Uma página de seção e o diretório de mesmo nome formam um único item: o link abre a visão geral, e um botão separado revela o conteúdo da seção.

```text
content/
  guides.md
  guides/
    install.md
    configuration.md
    configuration/
      theme.md
      advanced/
        overrides.md
```

Você pode usar `guides/index.md` em vez de `guides.md`, mas apenas uma das duas formas. Um diretório sem visão geral aparece como grupo sem link.

O menu exibe até quatro níveis de profundidade. Uma página em um nível mais profundo interrompe a compilação com `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED`. Mova-a para um nível acima ou combine as seções.

## Ordem e visibilidade

Defina a ordem e a visibilidade no arquivo adjacente `<page>.page.json`. Para uma página de seção, use o arquivo da visão geral, por exemplo `guides.page.json`:

```json
{
  "schema": "docara.page.v1",
  "navigation": { "order": 20 }
}
```

- `navigation.order` é um inteiro não negativo. Valores menores aparecem primeiro entre itens do mesmo nível;
- páginas sem `order` aparecem depois das que têm `order` explícito;
- em caso de empate, vale o caminho estável do arquivo de origem;
- `navigation.hidden: true` oculta a página no menu.

Defina `order` explicitamente em todas as páginas da seção para evitar que os nomes dos arquivos em inglês determinem uma ordem diferente da sequência de leitura.

A página oculta continua pública em HTML, acessível pelo endereço direto. Para excluí-la também da busca, defina `search.indexed: false`. Se uma página oculta tiver descendentes visíveis, o ramo permanece no menu como um grupo sem link. Nem `hidden` nem `indexed` restringem o acesso à página.

## Menu superior do site

Defina os links principais do cabeçalho no `content/<locale>/section.json` da raiz. Como os rótulos pertencem ao idioma, cada versão pode ter seus próprios itens e sua própria ordem:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {
        "id": "guide",
        "label": "Guia",
        "href": "/pt-br/start/",
        "sections": ["/pt-br/start/", "/pt-br/authoring/", "/pt-br/settings/", "/pt-br/build/"]
      },
      {"id": "components", "label": "Componentes", "href": "/pt-br/components/"}
    ]
  }
}
```

`id` é um identificador técnico estável, `label` é o rótulo traduzido, e `href` pode ser um caminho interno, uma âncora ou um endereço HTTPS seguro. São aceitos até oito itens de um único nível.

Para exibir o ícone do repositório à direita do cabeçalho, depois da busca, do idioma e das preferências, adicione a `header_navigation` o campo `repository` com o endereço `https://…`:

```json
{
  "header_navigation": {
    "enabled": true,
    "repository": "https://github.com/simai/docara",
    "items": [{"id": "home", "label": "Início", "href": "/pt-br/"}]
  }
}
```

Para endereços em github.com, o Docara exibe o logotipo do GitHub. Para os demais, usa um ícone genérico de código. O nome para leitores de tela vem de `navigation.repository` em `lang.json`. O ícone só aparece quando `repository` está definido. Remova o campo para ocultá-lo em todo o site. Seções aninhadas herdam o campo. Para ocultá-lo em uma única seção, defina `header_navigation` com `"$reset": true` e os demais campos, omitindo `repository`.

A opção `sections` reúne várias seções de primeiro nível sob um só item sem mudar seus endereços. O item fica ativo nas páginas dessas seções, e a barra lateral mostra as seções juntas, cada uma em seu grupo. Assim o cabeçalho pode ter dois ou três itens mesmo com mais seções. Para desativar o menu em uma seção aninhada, defina `"header_navigation": {"enabled": false}`. Para substituir a lista herdada, forneça outro `items`. A lista inteira é substituída de uma vez.

Um item do menu superior fica ativo na própria página e nas páginas da sua seção. Na compilação, o Docara escolhe um único item: primeiro aquele que aparece mais acima na cadeia de seções da página atual na navegação. Se nenhum corresponder, escolhe o de prefixo de URL coincidente mais longo. O item da página inicial só fica ativo nela. A página atual recebe `aria-current="page"` e o item da seção recebe `aria-current="true"`. Ambos têm a mesma aparência do item ativo no menu lateral.

O cabeçalho usa o componente `sf-header-site` do SIMAI Framework, comum aos sites SIMAI. Em telas largas, o menu superior fica entre a marca e os controles de busca, idioma, preferências e repositório. Abaixo de 1152 px (nível `xl` do Framework), aparece um botão à esquerda da marca. Em vez de serem comprimidos ou cortados, os links passam para o painel “Navegação”, primeiro na seção “Principal” e depois na árvore da documentação. Sem menu superior, o botão só aparece abaixo de 960 px (nível `lg`), quando o menu lateral desaparece. Em landing pages sem árvore, o painel contém apenas os links principais. Ele fecha ao usar o botão, pressionar Escape, clicar fora ou escolher um link e preserva a posição da rolagem.

## Árvore inteira ou uma única seção

`navigation.scope=section` mantém na barra lateral apenas as páginas da seção de primeiro nível em que o leitor se encontra. `navigation.scope=site` mostra a árvore inteira.

Com o menu superior ativo, o padrão é `section`: o leitor escolhe a seção no cabeçalho e vê apenas suas páginas à esquerda. Por isso vale a pena incluir as principais seções no menu superior. Sem ele, o padrão é `site`. Um valor explícito de `navigation.scope` prevalece sobre essa regra.

Uma seção oculta no menu do site (`navigation.hidden: true` no seu `section.json`), como uma demonstração de exemplo, mostra o menu de todo o site nas próprias páginas. Para exibir somente as páginas dessa seção, adicione `"scope": "section"` ao mesmo `section.json`:

```json
{
  "schema": "docara.section.v1",
  "navigation": {"hidden": true, "scope": "section"}
}
```

A barra lateral ordena as páginas dessa seção pelo respectivo `order`. A seção continua oculta no menu do site.

O menu superior, o caminho de navegação, a busca e os links entre páginas continuam usando a árvore completa.

## Página atual e tela estreita

O link atual recebe `aria-current="page"` e todos os seus ancestrais são expandidos automaticamente. Em telas largas, a árvore fica fixa à esquerda. Em telas estreitas, ela se abre sobre o artigo no painel “Navegação”, sem deslocar o conteúdo. Escape, o botão de fechar e um clique sobre o fundo escurecido fecham o painel e devolvem o foco ao botão que o abriu.

O caminho de navegação, o sumário e os links de página anterior e próxima usam a mesma árvore e mantêm a ordem consistente. Consulte [Navegação de leitura](/pt-br/settings/reading/). Landing pages (`preset: landing`) não exibem esses elementos.

Um único componente Smart, `docara.navigation`, renderiza o menu em três visualizações: `header` (menu superior), `tree` (árvore lateral) e `compact` (painel móvel). A configuração do site não escolhe o modelo, a classe ou o método de renderização. Para substituir ou complementar o menu em uma região do layout, consulte [Regiões do layout](/pt-br/settings/layout-and-regions/).

## Após a alteração

Faça uma compilação completa após adicionar, renomear ou remover páginas ou alterar `order`, `hidden` ou os itens do menu superior. Menu, busca, caminho de navegação e links entre páginas dependem de dados derivados de todas as páginas. Ao renomear uma página, adicione [redirecionamento](/pt-br/authoring/redirects/) a partir da URL antiga.

## Veja também

- [Navegação de leitura](/pt-br/settings/reading/): caminho de navegação e links entre páginas
- [Redirecionamentos](/pt-br/authoring/redirects/)
- [Campos navigation e header_navigation](/pt-br/reference/section-and-page/)
