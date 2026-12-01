---
description: "Os modelos de página em docara.authoring.json definem as seções de cada tipo de página e permitem validar o conteúdo, criar um esboço e gerar seções automaticamente."
---

# Modelos de página

Um modelo define o mesmo conjunto de seções para todas as páginas de um tipo. Ele especifica quais seções `##` podem aparecer, em que ordem e quais são obrigatórias. Assim, o leitor encontra as informações no mesmo lugar em qualquer página da referência, e autores e assistentes de IA seguem a mesma estrutura ao criar páginas.

[Perfil](/pt-br/authoring/page-profiles/) indica o tipo da página, como referência, e verifica características gerais, como a presença de uma tabela ou lista. O modelo define as seções pelo nome. Se o modelo tiver um perfil, a página também herdará esse perfil.

Os modelos são opcionais. As verificações adicionais só entram em vigor quando um modelo é atribuído a uma página.

## Exemplo

Este exemplo define um modelo de página de componente e o atribui a todas as páginas do diretório `components/`:

```json
{
  "schema": "docara.authoring.v1",
  "templates": {
    "component": {
      "description": "Página de um componente na referência.",
      "profile": "reference",
      "sections": [
        {"id": "example", "heading": "Exemplo", "required": true, "example": true},
        {"id": "markup", "heading": "Marcação", "required": true,
         "hint": "Marcação mínima válida e partes obrigatórias."},
        {"id": "variants", "heading": "Variantes", "example_per_subsection": true},
        {"id": "accessibility", "heading": "Acessibilidade", "required": true},
        {"id": "classes", "heading": "Classes", "required": true, "generated": true},
        {"id": "see-also", "heading": "Veja também"}
      ]
    }
  },
  "rules": [
    {"match": "components/**", "template": "component"}
  ]
}
```

A página começa com um título `#` e uma breve introdução. Em seguida, vêm as seções `## Exemplo`, `## Marcação` e as demais na ordem definida. As seções “Variantes” e “Veja também” são opcionais. As demais são obrigatórias.

## Campos do modelo

| Campo | O que define |
| --- | --- |
| `templates` | Modelos do projeto. A chave é o identificador do modelo e aceita letras latinas minúsculas, números, `_` e `-`. |
| `description` | Descreve a finalidade do modelo para ajudar o assistente de IA a escolher qual usar. |
| `profile` | Perfil das páginas que usam o modelo. Um perfil definido no front matter ou em uma regra com `profile` tem precedência. |
| `other_sections` | `true` permite seções `##` ausentes do modelo. O padrão é `false`, que gera um aviso para cada seção extra. |
| `sections` | Ordem das seções. |
| `sections[].id` | Identificador estável da seção, referenciado por `template_omit`. |
| `sections[].heading` | Texto do título `##`. Aceita uma string para todos os idiomas ou um objeto com valores por idioma, como `{"pt-BR": "Exemplo", "en": "Example"}`. |
| `sections[].required` | `true`: seção obrigatória. |
| `sections[].example` | `true`: a seção exige um exemplo interativo `:::example`. |
| `sections[].example_per_subsection` | Com `true`, cada subtítulo `###` da seção precisa de um exemplo interativo. Assim, cada variante ou estado tem seu próprio exemplo. |
| `sections[].generated` | Com `true`, um programa do projeto gera o conteúdo da seção. Consulte [Seções geradas](#seções-geradas). |
| `sections[].hint` | Instruções sobre o que escrever na seção. Aparecem como comentário no esboço de uma nova página. |

## Como atribuir modelos às páginas

A primeira opção aplicável nesta ordem determina o modelo da página:

1. `template` nos metadados iniciais da página.
2. Uma regra em `rules` com o campo `template` cujo padrão de caminho corresponda à página.

Se regras com modelos diferentes corresponderem à mesma página, a verificação será interrompida com `AUTHORING_RULE_CONFLICT`. Uma regra pode especificar `profile` e `template` ao mesmo tempo.

```markdown
---
template: component
---

# Botão
```

Se uma seção foi omitida de propósito, por exemplo, porque o componente não tem classes próprias, inclua seu identificador em `template_omit`:

```markdown
---
template_omit: [classes]
---
```

## O que docara validate page verifica

`docara validate page` compara as seções `##` da página com o modelo e informa cada divergência com um código específico. Títulos dentro de blocos de código são ignorados. Uma âncora `{#id}` no final do título também não interfere na comparação.

| Código | Problema |
| --- | --- |
| `PAGE_TEMPLATE_SECTION_MISSING` | Falta uma seção obrigatória. |
| `PAGE_TEMPLATE_SECTION_UNKNOWN` | A seção não está no modelo e `other_sections` está desativado. |
| `PAGE_TEMPLATE_SECTION_ORDER` | As seções estão fora de ordem. |
| `PAGE_TEMPLATE_EXAMPLE_MISSING` | Falta um exemplo interativo na seção com `example`. |
| `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | Falta um exemplo interativo abaixo de um título `###` em uma seção com `example_per_subsection`. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | Há texto fora da área gerada em uma seção gerada automaticamente. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | O modelo não tem títulos no idioma da página. Esse aviso informa que as páginas nesse idioma serão ignoradas na verificação do modelo. |

Assim como os avisos do perfil, esses avisos permitem que a compilação continue. O relatório `docara qa report` os agrupa em um único aviso `QUALITY_TEMPLATE_MISMATCH` e reduz a pontuação de completude da página.

```bash
php vendor/bin/docara validate page /pt-br/components/inline/button/ --json
```

## Nova página a partir de um modelo

`docara scaffold page --template` cria uma página com todas as seções do modelo na ordem definida:

```bash
php vendor/bin/docara scaffold page components/inline/badge --template=component --title="Distintivo"
```

No modelo:

- `template` e o perfil do modelo no front matter, além de `draft: true`;
- instruções provisórias na introdução e em cada seção;
- instruções de `hint` em um comentário HTML invisível no site;
- uma área gerada vazia na seção de geração automática;
- um lembrete para incluir um exemplo interativo onde ele for obrigatório.

Substitua as instruções provisórias, complete os exemplos e remova `draft: true`. O relatório `docara qa report` identifica instruções que ficaram na página. Para criar o esboço, escolha entre o modelo e [fonte da documentação](/pt-br/authoring/documentation-tracking/). As duas opções são incompatíveis.

## Seções geradas

Um programa do projeto produz a seção gerada. Ele pode, por exemplo, criar uma tabela de classes a partir do CSS ou uma referência da API a partir do manifesto. Para alterar essa seção, edite o código-fonte ou o programa que a gera.

O programa escreve a seção entre dois marcadores, cada um em sua própria linha:

```markdown
## Classes

<!-- docara:generated -->
| Classe | CSS |
| --- | --- |
| `sf-button` | `display: inline-flex` |
<!-- /docara:generated -->
```

Se o programa gerar a seção inteira, o título também poderá ficar entre os marcadores. Os marcadores funcionam em qualquer página, mesmo fora das seções de um modelo. Uma área gerada não afeta o status de atualização da tradução, pois o programa a recria em cada idioma. Um marcador sem o par correspondente interrompe a verificação com `PAGE_TEMPLATE_GENERATED_REGION_INVALID`.

## Erros do arquivo

| Código | Causa e solução |
| --- | --- |
| `AUTHORING_TEMPLATE_UNKNOWN` | Uma regra, o front matter ou `--template` indica um modelo ausente em `templates`. **O que fazer:** Corrija o identificador ou adicione o modelo. |
| `AUTHORING_TEMPLATE_INVALID` | Duas seções do modelo têm o mesmo identificador ou título, ou uma seção gerada exige um exemplo interativo. **O que fazer:** Use identificadores e títulos distintos. Em uma seção gerada, o próprio programa escreve o exemplo. |
| `AUTHORING_RULE_INVALID` | A regra não contém `profile` nem `template`. **O que fazer:** Adicione um desses campos ou remova a regra. |
| `AUTHORING_TEMPLATE_OMIT_INVALID` | `template_omit` contém um identificador ausente do modelo da página. **O que fazer:** Use os identificadores das seções do modelo. |

## Veja também

- [Perfis de página](/pt-br/authoring/page-profiles/): tipo de página e `docara.authoring.json`
- [Metadados da página](/pt-br/authoring/markdown/#metadados-da-página): chaves `template` e `template_omit`
- [Qualidade da documentação](/pt-br/authoring/documentation-quality/): pontuação de 0 a 100
