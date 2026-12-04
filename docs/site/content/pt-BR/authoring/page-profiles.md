---
description: "Perfis de página em docara.authoring.json: tipos de página, verificação com docara validate page, identificação automática do tipo, criação por tipo e AGENTS.md."
---

# Perfis de página

O perfil identifica o tipo de página, como guia prático, referência ou landing page. Com base nele, `docara validate page` confere se a página contém as partes necessárias, como passos numerados em um guia, e lista perguntas para o editor. A verificação preserva o Markdown, dispensa IA e não interrompe a compilação.

Os perfis são opcionais. Sem o arquivo `docara.authoring.json` e sem `profile` nos metadados iniciais, as páginas não passam por essa verificação e a compilação não gera novas mensagens. Um novo projeto criado com `docara init` já inclui o arquivo, a estrutura inicial por tipo de página e `AGENTS.md` para os assistentes de IA.

## Arquivo `docara.authoring.json`

O arquivo fica na raiz do projeto, ao lado de `docara.json`:

```json
{
  "schema": "docara.authoring.v1",
  "default_profile": "article",
  "rules": [
    {"match": "index.md", "profile": "landing"},
    {"match": "start.md", "profile": "tutorial"},
    {"match": "reference/**", "profile": "reference"},
    {"match": "development/architecture.md", "profile": "explanation"}
  ]
}
```

| Campo | O que define |
| --- | --- |
| `schema` | Tipo de arquivo. Sempre `docara.authoring.v1`. |
| `default_profile` | Perfil das páginas às quais nenhuma regra se aplica. Sem esse valor, o tipo é inferido. Consulte [Quando o perfil não é definido](#quando-o-perfil-não-é-definido). |
| `infer_profiles` | `false` desativa a identificação automática do perfil. Padrão: `true`. |
| `rules` | Regras que atribuem perfis por caminho de página. |
| `rules[].match` | Caminho do arquivo de página relativo ao diretório do idioma, por exemplo `reference/cli.md`. `*` substitui parte do nome em um diretório, `**` aceita qualquer número de diretórios e `?` representa um caractere. |
| `rules[].profile` | Perfil para as páginas correspondentes. |
| `rules[].template` | Modelo para as páginas correspondentes. Consulte [Modelos de página](/pt-br/authoring/page-templates/). A regra deve incluir `profile`, `template` ou ambos. |
| `templates` | Modelos de página: quais seções usar e em que ordem. Consulte [Modelos de página](/pt-br/authoring/page-templates/). |
| `audiences` | Lista dos públicos do site, por exemplo `["reader", "author"]`. Por enquanto, apenas o formato é validado, sem efeito sobre o resultado. |

Se duas regras com perfis diferentes se aplicarem à mesma página, a verificação será interrompida com `AUTHORING_RULE_CONFLICT`. Refine os caminhos para que cada página tenha um único perfil.

## Perfil nos metadados iniciais

O perfil pode ser definido na própria página e tem prioridade sobre as regras em `docara.authoring.json`:

```markdown
---
profile: how_to
---

# Como publicar o site
```

## Perfis e suas verificações

| Perfil | Finalidade | O que a página deve conter |
| --- | --- | --- |
| `landing` | Entrada de seção e chamada para ação | Um único título `#`, introdução, pelo menos duas seções `##` e um link ou bloco |
| `article` | Explicação contínua de um único assunto | Um único título `#`, introdução e pelo menos uma seção `##` |
| `tutorial` | Aprendizado com um exemplo do início ao resultado | Um único título `#` e lista numerada com pelo menos dois passos |
| `how_to` | Resolução de uma tarefa prática | Um único título `#` e lista numerada com pelo menos dois passos |
| `reference` | Informações precisas para a busca | Um único título `#`, introdução e tabela, lista, código ou bloco |
| `explanation` | Motivos, funcionamento e limitações | Um único título `#`, introdução e pelo menos uma seção `##` |

Se faltar uma parte, `docara validate page` retorna um código `PAGE_PROFILE_<PARTE>_MISSING`, por exemplo `PAGE_PROFILE_ORDERED_STEPS_MISSING`. Cada página verificada recebe também `PAGE_EDITORIAL_REVIEW_REQUIRED`, uma lista de questões de conteúdo que dependem da avaliação do editor.

```bash
php vendor/bin/docara validate page /pt-br/start/ --json
```

Após `docara build`, a compilação exibe uma linha com a pontuação de qualidade da documentação e o número de páginas que exigem atenção, mas continua gerando o site. Para o relatório completo, execute `docara qa report`. Consulte [Qualidade da documentação](/pt-br/authoring/documentation-quality/).

## Quando o perfil não é definido

Se a página não tiver um perfil nos metadados iniciais e nenhuma regra ou `default_profile` for aplicável, o Docara infere o perfil a partir do caminho e do texto. A primeira regra correspondente vence:

| Sinal | Perfil |
| --- | --- |
| Arquivo `index.md` em qualquer diretório | `landing` |
| Diretório ou nome de arquivo: `tutorial`, `getting-started`, `quickstart`, `learn` | `tutorial` |
| Diretório ou nome de arquivo: `how-to`, `howto` | `how_to` |
| Diretório ou nome de arquivo: `reference`, `api`, `glossary` | `reference` |
| Diretório ou nome de arquivo: `explanation`, `concepts`, `architecture` | `explanation` |
| Pelo menos três passos numerados | `how_to` |
| Tabelas, listas e definições ocupam pelo menos 60% das linhas de texto | `reference` |
| Demais itens | `article` |

O perfil inferido é uma sugestão. `docara validate page` o mostra com o código `PAGE_PROFILE_INFERRED` e o motivo, e identifica as partes ausentes com `advisory`. Elas não entram na contagem da compilação nem a interrompem. Se o tipo estiver correto, escreva `profile:` nos metadados iniciais. Para desativar a inferência, acrescente `"infer_profiles": false` a `docara.authoring.json`.

A inferência só funciona em projetos com `docara.authoring.json`. Sites antigos sem esse arquivo continuam compilando como antes.

## Nova página por tipo

`docara scaffold page` cria uma página do tipo escolhido com metadados iniciais, espaço para `description` e as seções desse tipo.

```bash
php vendor/bin/docara scaffold page --type=how_to --title="Como trocar as chaves"
php vendor/bin/docara scaffold page guides/install --type=tutorial --title="Instalação"
```

Sem um endereço explícito, a página vai para o diretório do tipo, se existir (`getting-started/`, `how-to/`, `reference/`, `explanation/`), e o nome do arquivo deriva do título. O texto do modelo usa o idioma principal quando é inglês ou russo. Nos demais casos, usa inglês. A página é criada com `draft: true`. Substitua os textos de orientação e remova essa linha para publicá-la. Com `--dry-run`, o comando apenas prepara o plano, como nos componentes Smart.

## Instrução para assistentes de IA

`docara init` coloca `AGENTS.md` na raiz do projeto. Vários assistentes de programação leem esse arquivo, que descreve o projeto, os tipos de página, suas partes obrigatórias, as regras de redação, o comando de criação de página e as verificações a executar antes de concluir o trabalho. Você pode editá-lo.

Se `AGENTS.md` já existir, `init` o preserva e grava as instruções em `docs/AGENTS.docara.md`. Inclua uma referência a elas em seu `AGENTS.md`.

`docara capabilities --json` (campo `documentation_standard`) e a ferramenta MCP `docara_authoring_standard` fornecem o mesmo padrão.

## Erros do arquivo

| Código | Causa e solução |
| --- | --- |
| `AUTHORING_JSON_INVALID` | O arquivo não contém JSON válido. **O que fazer:** Corrija a sintaxe. |
| `AUTHORING_SCHEMA_INVALID` | O arquivo não contém um objeto. **O que fazer:** Comece o arquivo com `{"schema": "docara.authoring.v1", ...}`. |
| `SCHEMA_VALIDATION_FAILED` | Campo desconhecido, perfil inválido ou caminho em `match` com `/` no início ou com `..`. **O que fazer:** Confira o arquivo com a tabela acima. |
| `AUTHORING_FILE_UNSAFE` | O arquivo é um link simbólico ou físico. **O que fazer:** Substitua-o por um arquivo comum. |
| `AUTHORING_RULE_CONFLICT` | Regras com perfis diferentes se aplicam à mesma página. **O que fazer:** Refine os caminhos em `match`. |
| `AUTHORING_PROFILE_UNKNOWN` | Perfil desconhecido. **O que fazer:** Use um dos seis perfis. |

## Veja também

- [Modelos de página](/pt-br/authoring/page-templates/): lista exata de seções para páginas do mesmo tipo
- [Metadados da página](/pt-br/authoring/markdown/#metadados-da-página): chave `profile`
- [Modelos e ambiente](/pt-br/start/templates/): estrutura por tipo de página e `AGENTS.md`
- [Comandos da CLI](/pt-br/reference/cli/): `scaffold page` e `validate page`
- [Qualidade da documentação](/pt-br/authoring/documentation-quality/): pontuação de 0 a 100 e material para revisão de conteúdo
- [Atualidade da documentação](/pt-br/authoring/documentation-tracking/)
- [Esquemas JSON](/pt-br/reference/schemas/): esquema `docara.authoring.v1`
- [Códigos de erro](/pt-br/reference/errors/)
