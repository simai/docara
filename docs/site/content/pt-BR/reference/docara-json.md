---
description: "Todos os campos de docara.json com descrição, valor padrão, tipo e regra de validação. O Docara gera as tabelas a partir do JSON Schema durante a compilação."
tags: [docara-json, configuração, campos, esquema]
---

# docara.json

O arquivo `docara.json` configura o site inteiro. Só ele define a raiz do conteúdo, o caminho base e a URL pública, o registro de idiomas e as regras de roteamento, a versão da documentação, o arquivo de redirecionamentos, o painel de leitura, o arquivo de bloqueio do SIMAI Framework e o namespace dos componentes Smart do projeto. Os campos de apresentação, menu e leitura definidos nele servem de padrão para todas as páginas.

## Como ler as tabelas de campos

As tabelas são geradas a partir do JSON Schema e do código do Docara durante a compilação e incluem todos os campos de `docara.json`. A linha «Padrão» abaixo da descrição indica o valor que o Docara usa quando o campo é omitido. Quando não há valor padrão, o campo é obrigatório ou o recurso permanece desativado até que seja configurado. Em «Detalhes técnicos» aparecem o tipo, a regra de validação e a localização no esquema.

Os campos de apresentação, menu e leitura também podem ser definidos em `section.json` e `<page>.page.json`. Consulte [section.json e page.json](/pt-br/reference/section-and-page/) e as regras de herança em [Site, seção e página](/pt-br/settings/levels-and-inheritance/).

## Configurações gerais

:::schema_reference {schema=site scope=site fields=schema,version,title,preset,framework_lock,content_root,documentation_version}
:::

## Endereço e publicação

Consulte [Endereço do site e mecanismos de busca](/pt-br/settings/site-address/).

:::schema_reference {schema=site scope=site fields=base_url,site_url,discovery,redirects_file,not_found,page_transforms,portal}
:::

## Idiomas e traduções

Consulte [Idiomas e roteamento](/pt-br/authoring/multilingual-site/).

:::schema_reference {schema=site scope=site fields=locale,default_locale,authoring_locale,locales,locale_routing,translation_tracking}
:::

## Aparência

Consulte [Marca e tema](/pt-br/settings/branding-and-theme/) e [Regiões do layout](/pt-br/settings/layout-and-regions/).

:::schema_reference {schema=site scope=site fields=theme,branding,settings,layout,effects}
:::

## Menu, leitura e busca

Consulte [Menu e seções](/pt-br/authoring/navigation/), [Contexto de leitura](/pt-br/settings/reading/), [Busca](/pt-br/settings/search/) e [Painel de leitura](/pt-br/settings/reader-preferences/).

:::schema_reference {schema=site scope=site fields=navigation,header_navigation,header,reading,search,reader_preferences}
:::

## Exemplos, código e extensões

:::schema_reference {schema=site scope=site fields=examples,code,documentation_tracking,smart}
:::
