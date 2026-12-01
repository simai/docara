---
description: Gere a referência de um componente com base em seus manifestos, incluindo atributos, eventos, métodos, variáveis CSS e acessibilidade. Um dicionário traduz as descrições.
---

# Referência de componente

A referência mostra a tag, os atributos, os eventos, os métodos, as variáveis CSS e os dados de acessibilidade do componente. O Docara lê os manifestos durante a compilação para que as informações correspondam à versão publicada. Coloque o bloco na página do componente em “Parâmetros” ou “Referência”.

## Exemplo

:::example {label="Referência de componente"}
```markdown
:::component_reference {component=demo-counter}
:::
```
:::

## Sintaxe

```markdown
:::component_reference {component=sf-view-table}
:::
```

- Deixe o bloco vazio. O Docara insere o conteúdo durante a compilação.
- `component` é a tag do componente. O Docara procura os manifestos em `components/`: `components/<diretório>/smart.manifest.json` e, se existir, `components/<diretório>/component.json`. Para obter o nome do diretório, remova o prefixo `sf-` da tag. Assim, `sf-view-table` corresponde a `components/view-table/` e `demo-counter` a `components/demo-counter/`. Essa também é a estrutura de `smart/` na distribuição do SIMAI Framework ou de um conjunto, permitindo copiá-la diretamente.
- O manifesto precisa descrever a mesma tag (`custom_element`). Em caso de divergência, a compilação para.

```text
docara.json
components/
  view-table/
    smart.manifest.json
    component.json
content/
  pt-BR/
    lang.json
    component-reference.json
```

## Conteúdo da referência

| Parte | Origem |
| --- | --- |
| `overview` | Tag, `summary`, `id`, `version` e `lifecycle` do manifesto |
| `attributes` | `inputs.properties`: tipo ou valores aceitos, valor padrão e `description`. Os obrigatórios vêm de `inputs.required`. |
| `events` | `events`: dados `detail` de `payload` e `summary`. Nomes antigos marcados com `alias_of` aparecem abaixo da tabela. |
| `methods` | `methods`: argumentos, `returns` e `summary` |
| `css` | `css-variables` de `component.json`: nome e tipo |
| `accessibility` | `accessibility`: papel, nome acessível, teclas e foco |

Descrições que apenas repetem o nome, como “Public runtime method reset.”, são omitidas. Quando falta uma seção no manifesto, a referência mantém o título e informa que ela não foi declarada.

## Variantes

### Mostrar parte da referência

`sections` seleciona as partes e a ordem. Ao incluir várias, todas, exceto
`overview`, recebem um título de terceiro nível. Uma parte exibida sozinha aparece sem
título, para que você possa escrevê-lo na página.

:::example {label="Somente eventos"}
```markdown
:::component_reference {component=demo-counter sections=events}
:::
```
:::

## Tradução

As descrições dos manifestos estão em inglês. Para traduzi-las, coloque o dicionário `component-reference.json` no diretório de conteúdo do idioma, ao lado de `lang.json`:

```json
{
    "schema": "docara.component_reference.v1",
    "strings": {
        "The current value.": "Valor atual.",
        "css:--demo-counter-gap": "Espaço entre o campo e os botões."
    }
}
```

- Cada chave é uma string exata do manifesto e o valor é a tradução. Use crases para exibir código.
- Em `component.json`, as variáveis CSS não têm descrição para o leitor. Use a chave `css:<nome da variável>` para acrescentá-la. Sem dicionário, a célula fica vazia.
- Sem dicionário para o idioma, a referência exibe o texto original do manifesto.
- O dicionário é verificado em cada compilação. Se faltar a tradução de uma string usada pelo bloco, a compilação para com `COMPONENT_REFERENCE_TRANSLATION_MISSING` e informa as primeiras strings ausentes. Se sobrar uma entrada que nenhum bloco usa, a compilação completa para com `COMPONENT_REFERENCE_TRANSLATION_STALE`. Remova-a ou atualize-a de acordo com o manifesto. A compilação de uma página isolada não verifica entradas obsoletas.

Rótulos da referência como “Atributos”, “Padrão” e “Descrição” vêm das strings `reference.*` em [`lang.json`](/pt-br/reference/lang-json/). Você pode personalizá-los.

## Acessibilidade

- Atributos, eventos, métodos e variáveis CSS aparecem em tabelas com cabeçalhos de coluna.
- A tag, o contrato e os dados de acessibilidade usam listas de definições para que o leitor de tela anuncie cada nome junto ao valor.
- Os títulos das partes aparecem no sumário da página.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `component` (obrigatório) | String | — | Tag do componente documentado, por exemplo `sf-view-table`. O Docara lê os manifestos em `components/<diretório>/`. |
| `sections` | String | `overview,attributes,events,methods,css,accessibility` | Partes exibidas, em ordem e separadas por vírgulas: `overview`, `attributes`, `events`, `methods`, `css` e `accessibility`. Se omitido, o bloco exibe todas. |

<!-- docara:component-parameters:end -->

## Veja também

- [Erros de páginas e Markdown](/pt-br/reference/errors/content/)
- [Strings de interface de lang.json](/pt-br/reference/lang-json/)
