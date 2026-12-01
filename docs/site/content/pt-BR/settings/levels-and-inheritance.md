---
description: "Como o Docara combina as configurações de site, seção e página, como funcionam a herança e a redefinição e como identificar a origem de um valor."
tags: [configurações, configuração, herança, reset, docara-json, section-json, page-json]
---

# Site, seção e página

O Docara lê configurações de arquivos JSON em três níveis:

| Nível | Arquivo | Região |
| --- | --- | --- |
| Site | `docara.json` | Todas as páginas |
| Seção | `section.json` | Diretório e todas as suas páginas descendentes |
| Página | `<page>.page.json` | Uma página Markdown |

Cada arquivo inclui o campo `schema`. O campo opcional `version`, quando presente, deve ser `1`. Ele indica a versão do formato do arquivo. A versão da documentação tem configuração própria. Campos desconhecidos, tipos incorretos, grupos de aparência vazios e caminhos inseguros interrompem a compilação. Consulte a descrição dos campos em [docara.json](/pt-br/reference/docara-json/) e [section.json e page.json](/pt-br/reference/section-and-page/).

## O que pode ser definido em cada nível

| Campo | Site | Seção | Página |
| --- | :---: | :---: | :---: |
| `preset`, `title`, `locale` | ✓ | ✓ | ✓ |
| `branding`, `layout`, `settings`, `examples`, `code` | ✓ | ✓ | ✓ |
| `navigation`, `header_navigation`, `search`, `reading` | ✓ | ✓ | ✓ |
| `reader_preferences` | ✓ | — | — |
| `framework_lock`, `content_root`, `base_url`, `site_url`, `default_locale`, `locales`, `locale_routing`, `translation_tracking`, `documentation_tracking` | ✓ | — | — |
| `documentation_version`, `redirects_file`, `page_transforms`, `not_found`, `discovery`, `portal`, `theme`, `effects`, `smart` | ✓ | — | — |
| `description`, `slug` | — | — | ✓ |

`section.json` se aplica à página de visão geral ao lado do arquivo e a todos os descendentes do diretório. O lock do Framework, a raiz de conteúdo, o endereço base, o registro de idiomas, a versão da documentação, os redirecionamentos e o namespace ficam no nível do projeto. Crie o arquivo somente se a seção precisar de configurações próprias.

O arquivo de página também é opcional. Sem `install.page.json`, `install.md` herda as configurações do site e das seções superiores. O texto principal fica em `<route>.md`. Use [metadados Markdown](/pt-br/authoring/markdown/#metadados-da-página) para `title`, `description`, `tags`, `draft` e `translation_key`. O arquivo de página serve para `slug`, tipo da página, menu, layout e outras opções visuais. Renomear uma página exige uma compilação completa e um [redirecionamentos](/pt-br/authoring/redirects/) a partir do endereço antigo.

## Valores integrados e modelo inicial

O Docara começa com um pequeno conjunto de valores integrados:

| Campo | Valor integrado |
| --- | --- |
| `content_root` | `"content"` |
| `layout.key` | `"docara.docs"` |
| `layout.container.max` | `7` |
| `layout.content.gap` | `0` |
| `layout.scrollbar.preset` | `"overlay"` |
| `layout.regions.header.enabled` | `true` |
| `layout.regions.sidebar.enabled` | `true` |
| `layout.regions.main.enabled` | `true` |
| `layout.regions.outline.enabled` | `true` |
| `layout.regions.footer.enabled` | `false` |
| `search.enabled` | `false` |
| `search.indexed` | `true` |
| `reading.breadcrumbs` | `true` |
| `reading.toc` | `true` |
| `reading.mobile_toc` | `"auto"` |
| `reading.toc_depth` | `3` |
| `reading.previous_next` | `true` |
| `examples.fullscreen` | `true` |
| `examples.wrap` | `true` |
| `code.wrap` | `true` |

Em seguida, o projeto inicial `init` define em `docara.json` o tipo `docs`, o idioma, o `base_url` da raiz, a marca, o contêiner `7`, o tema do sistema, a versão da documentação, o arquivo de redirecionamentos, a busca ativada e o painel do leitor com o campo de tema. Esses valores estão explícitos no arquivo do projeto e podem ser alterados.

## Exemplo de docara.json

```json
{
  "schema": "docara.site.v1",
  "title": "Meu projeto",
  "preset": "docs",
  "content_root": "content/ru",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "ru",
  "locales": {
    "missing_page_policy": "skip",
    "ru": {
      "label": "Russo",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "documentation_version": "current",
  "redirects_file": "redirects.json",
  "base_url": "/",
  "branding": {
    "title": "Meu projeto",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  },
  "layout": {
    "key": "docara.docs",
    "container": { "max": 7 },
    "content": { "gap": 0 },
    "scrollbar": { "preset": "overlay" }
  },
  "settings": {
    "theme": "system",
    "modal_blur": "none",
    "ui_radius": "default"
  },
  "examples": {
    "fullscreen": true,
    "wrap": true
  },
  "code": {
    "wrap": true
  },
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.font_size", "appearance.content_width"]
      }
    ]
  },
  "search": { "enabled": true, "indexed": true },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Uma seção, por exemplo `content/pt-BR/guides/section.json`:

```json
{
  "schema": "docara.section.v1",
  "title": "Guias",
  "branding": { "label": "Guia do usuário" },
  "layout": { "container": { "max": 6 } },
  "search": { "indexed": true },
  "reading": { "toc_depth": 4 }
}
```

Uma página, por exemplo `content/pt-BR/guides/install.page.json`:

```json
{
  "schema": "docara.page.v1",
  "title": "Instalação",
  "description": "Como instalar o projeto.",
  "slug": "guides/install",
  "navigation": { "order": 20 },
  "reading": { "previous_next": false }
}
```

## Ordem de herança

Para `content/guides/install.md`, as camadas seguem a mesma ordem:

:::steps
1. Valores integrados do Docara.
2. `docara.json`.
3. `section.json` opcional na raiz.
4. `content/section.json`.
5. `content/guides/section.json`.
6. `content/guides/install.page.json`.
7. Markdown como conteúdo.

:::

Uma camada posterior substitui apenas os valores que define explicitamente. Um nível mais próximo só pode redefinir campos permitidos. A combinação de objetos continua sujeita à validação de chaves.

| Entrada | Resultado |
| --- | --- |
| Campo ausente | O valor herdado é preservado |
| Objeto com algumas chaves | Os objetos são combinados recursivamente |
| Array | O array anterior é substituído por inteiro |
| Escalar | O valor anterior é substituído |
| `{}` ou `[]` no ramo de apresentação | Erro de esquema |
| `{"$reset": true}` | O ramo é limpo e se torna um objeto vazio |
| Redefinição junto a outras chaves | O ramo é limpo e preenchido novamente |

Para restaurar o valor herdado, remova o campo do nível mais próximo. Copiar o objeto final inteiro para um nível inferior oculta a origem dos valores e impede que futuras mudanças nos padrões cheguem a esse nível.

A parte estrutural de `layout` é uma exceção. Após a redefinição, o Docara restaura os `layout.key` registrados e o mapa `layout.regions` completo para preservar uma estrutura de página verificável. `layout.container` volta ao valor integrado `{"max": 7}`, a menos que um novo valor seja definido junto da redefinição. Os valores de layout definidos pelo autor são removidos.

A mesma hierarquia se aplica a `examples.fullscreen`, `examples.wrap` e `code.wrap`. `fullscreen` ativa o modo de verificação responsiva para um exemplo isolado. O nome desse parâmetro foi mantido por compatibilidade. Os parâmetros `fullscreen` e `wrap` de um `:::example` específico são aplicados depois da configuração final e afetam apenas aquele bloco.

## Exemplos de herança e redefinição

### Substituição parcial

A marca na raiz pode definir title, label e logo. Neste exemplo, a seção altera apenas label:

```json
{
  "schema": "docara.section.v1",
  "branding": { "label": "API" }
}
```

O título e o logotipo continuam sendo herdados.

### Redefinição com novos valores

Para remover os arquivos de marca herdados e manter o nome em texto:

```json
{
  "schema": "docara.page.v1",
  "branding": {
    "$reset": true,
    "title": "Versão para impressão"
  }
}
```

O resultado para a página já não contém os valores herdados de `logo`, `logo_dark`, `favicon` e `label`.

### Redefinição sem valores

```json
{
  "schema": "docara.page.v1",
  "navigation": { "$reset": true }
}
```

No plano final, o grupo `navigation` será um objeto JSON vazio, e sua origem apontará para o arquivo da página. Os valores das camadas anteriores são removidos. Na renderização, os valores ausentes têm um comportamento seguro: a página permanece visível e não tem ordem explícita. Se o arquivo da página simplesmente omitir o grupo inteiro, os valores anteriores continuarão sendo herdados.

### Busca

A seção exclui páginas do índice:

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

Uma página limpa esse grupo e define um novo conjunto completo de valores:

```json
{
  "schema": "docara.page.v1",
  "search": {
    "$reset": true,
    "enabled": true,
    "indexed": true
  }
}
```

Se você definir apenas `{"indexed": true}` sem redefinir o grupo, `enabled` continuará sendo herdado.

### Navegação de leitura

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "$reset": true,
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 2,
    "previous_next": false
  }
}
```

A redefinição afeta somente `reading`. Os grupos branding, layout, search e navigation têm herança independente.

### Regiões do layout

A seção desativa o sumário à direita para todos os descendentes:

```json
{
  "schema": "docara.section.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": false }
    }
  }
}
```

Uma página pode reativá-lo:

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": true }
    }
  }
}
```

A lista `sections` herdada é preservada. Se `sections` for especificado explicitamente, o novo array substituirá toda a composição anterior. Consulte [Regiões do layout](/pt-br/settings/layout-and-regions/).

[Exemplo interativo da composição do site, da seção e da página](/pt-br/examples/composition-inheritance/) mostra a marca herdada, a substituição de sidebar, a desativação de aside na seção e sua redefinição na página, além de footer ativado apenas para uma página.

## Origem do valor

Depois da compilação, abra o comprovante ao lado do diretório de saída:

```text
build_<environment>.docara/resolved-page-plans.json
```

Encontre a página por `output` ou `url` e depois:

1. confira o resultado em `resolved_page_plan.configuration`;
2. obtenha o ponteiro JSON do campo, por exemplo `/layout/container/max`;
3. localize o mesmo ponteiro em `provenance`;
4. confira a fonte indicada em `trace` e seu SHA-256.

`@defaults` indica um valor integrado. `docara.json`, `section.json` ou o arquivo da página identificam o arquivo de origem exato. Se o ponteiro estiver ausente depois de uma redefinição, o valor foi removido. O ponteiro do grupo limpo permanece e identifica o arquivo que o redefiniu. Consulte os campos do comprovante em [Esquemas JSON](/pt-br/reference/schemas/#plano-final-da-página).

Para ver os mesmos dados de uma página específica, execute:

```bash
docara inspect page /pt-br/components/blocks/alert/ --json
docara build production --page=/pt-br/components/blocks/alert/
```

## Quando é necessária a compilação completa

Alterações nos idiomas, endereços, menus, textos compartilhados de `lang.json`, esquema ou `section.json` exigem uma compilação completa, pois afetam ao mesmo tempo menu, busca, navegação e páginas descendentes. Uma alteração comum no texto ou nas configurações de uma só página permite recompilar essa página isoladamente (`build --page`), desde que o comprovante da compilação completa esteja disponível.

## Veja também

- [docara.json](/pt-br/reference/docara-json/): todos os campos do site
- [section.json e page.json](/pt-br/reference/section-and-page/): campos da seção e da página
- [Identidade visual e tema](/pt-br/settings/branding-and-theme/)
