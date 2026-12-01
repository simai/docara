---
description: "Todos os campos de section.json e page.json, com descrição, valor padrão, tipo e regra de validação, além dos campos de apresentação compartilhados e das chaves de metadados da página."
tags: [section-json, page-json, front-matter, configuração, campos]
---

# section.json e page.json

O arquivo `section.json` configura a seção: a página de apresentação ao lado do diretório e todas as páginas dentro dele. O arquivo `<page>.page.json` ajusta uma única página e também define `description` e `slug`. Consulte as regras de herança e redefinição em [Site, seção e página](/pt-br/settings/levels-and-inheritance/).

## Como ler as tabelas de campos

As tabelas são geradas a partir do JSON Schema durante a compilação. Quando um campo é omitido, aplica-se o valor do nível superior: o `section.json` do diretório pai mais próximo ou o `docara.json`. A linha «Padrão», abaixo da descrição, mostra o valor integrado que se aplica quando o campo não foi definido em nenhum nível. Em «Detalhes técnicos» aparecem o tipo, a regra de validação e a localização no esquema.

## section.json

### Configurações gerais

:::schema_reference {schema=section scope=section fields=schema,version,title,locale,preset}
:::

### Aparência

:::schema_reference {schema=section scope=section fields=branding,settings,layout}
:::

### Menu, leitura e busca

:::schema_reference {schema=section scope=section fields=navigation,header_navigation,reading,search}
:::

### Exemplos e código

:::schema_reference {schema=section scope=section fields=examples,code}
:::

## page.json

### Configurações gerais

:::schema_reference {schema=page scope=page fields=schema,version,title,description,slug,locale,preset}
:::

### Aparência

:::schema_reference {schema=page scope=page fields=branding,settings,layout}
:::

### Menu, leitura e busca

:::schema_reference {schema=page scope=page fields=navigation,header_navigation,reading,search}
:::

### Exemplos e código

:::schema_reference {schema=page scope=page fields=examples,code}
:::

## Campos de apresentação compartilhados

Esses grupos são iguais nos três níveis. A tabela é gerada a partir de `presentation.schema.json`.

:::schema_reference {schema=presentation scope=shared}
:::

## Metadados do Markdown

O bloco de metadados (front matter) no início da página Markdown aceita apenas as chaves `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile` e `composition_recipe`. Consulte a função de cada chave em [Markdown](/pt-br/authoring/markdown/#metadados-da-página).
