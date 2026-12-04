---
description: "Códigos de erro do Docara, com causas e soluções. Aprenda a ler as mensagens de erro e consulte os códigos gerais de configuração e os de cada área."
tags: [erro, erros, código-de-erro, diagnóstico]
---

# Códigos de erro

Quando uma compilação ou um comando é interrompido, o Docara exibe um código entre colchetes e uma explicação curta em inglês:

```text
[FRONT_MATTER_KEY_UNKNOWN] Supported keys: title, description, ... Source [content/pt-br/start.md], line [3], column [1].
```

O código permanece o mesmo entre versões e idiomas. Use-o para pesquisar o erro. A explicação indica o arquivo, a linha ou o campo que precisa de correção. Com `--json`, o mesmo código aparece no campo `code` da lista de diagnósticos.

Corrija os arquivos de origem — Markdown, `docara.json`, `section.json`, `<page>.page.json`, `lang.json` ou `redirects.json` — e recompile. A próxima compilação substitui as alterações feitas diretamente em `build_local` ou `build_production`.

## O que contém um diagnóstico

Cada erro tem um código estável e um nível de gravidade, o caminho seguro do arquivo e o JSON Pointer do campo, a linha e a coluna dos dados lidos do arquivo, o responsável, a origem do valor e uma orientação para a correção. A saída do terminal, a saída `--json` e o adaptador MCP opcional apresentam o mesmo `OperationResult`.

```bash
docara doctor --json
docara atlas --json
docara inspect smart ui.dropdown --json
docara inspect page /pt-br/start/component-model/ --json
docara schema smart --json
```

O recibo de compilação associa o endereço da página à sequência de arquivos e configurações de origem, às versões do mecanismo e do SIMAI Framework, aos hashes das descrições de componentes, modelos e recursos, ao hash do documento analisado e às origens dos valores. O recibo omite caminhos absolutos privados. As tabelas de campos da referência indicam a localização exata de cada campo no schema em `resources/schemas/<file>#<pointer>`.

Se o erro indicar um arquivo, corrija primeiro o caminho, o campo ou a linha indicada. Repita `doctor` ou `validate`, a prévia e a compilação. Corrija o valor na origem e preserve o recibo de compilação.

## Códigos por área

| Área | Abrangência |
| --- | --- |
| [Erros de páginas e Markdown](/pt-br/reference/errors/content/) | Front matter, blocos Markdown, componentes e seus parâmetros, sumário |
| [Erros nas configurações do site](/pt-br/reference/errors/site/) | Redirecionamentos, idiomas e traduções, busca, efeitos de fundo, página 404, endereço do site, tema, marca e portal |
| [Erros de compilação](/pt-br/reference/errors/build/) | Raiz e caminhos do projeto, camadas de configuração, recompilação de uma página, arquivos de saída e substituição do diretório de saída |
| [Erros nas ferramentas de desenvolvimento](/pt-br/reference/errors/developer/) | Comandos `scaffold`, `preview`, `qa`, `documentation` e MCP local |
| [Erros na distribuição do SIMAI Framework](/pt-br/reference/errors/framework/) | Arquivo de lock `simai-framework.lock.json`, predefinições, avisos de carregamento e verificação dos arquivos do Framework |
| [Erros de apresentação e extensão](/pt-br/reference/errors/extend/) | Menu e regiões do layout, composição personalizada da estrutura da página, vinculação de dados, componentes do projeto, layouts, seções e receitas de composição |
| [Erros de atualização](/pt-br/reference/errors/upgrade/) | Comando `upgrade` e reversão de alterações |
| [Marcadores de verificação da compilação](/pt-br/reference/errors/verify-static/) | Marcadores de `verify-static` que começam com `@` |
| [Erros de qualidade da documentação](/pt-br/reference/errors/quality/) | Resultados de `docara qa report` sobre cobertura, atualização, facilidade de encontrar as páginas, legibilidade, acessibilidade e links |
| [Erros internos](/pt-br/reference/errors/internal/) | Verificações internas do Docara, como agir quando elas falham e marcadores das verificações aprovadas |

## Códigos gerais

Estes códigos podem ocorrer em qualquer projeto durante a verificação dos arquivos de configuração e da estrutura de diretórios.

| Código | Causa e como corrigir |
| --- | --- |
| `JSON_INVALID` | Um arquivo de configuração contém JSON inválido, por exemplo, por uma vírgula a mais ou a menos, aspas simples ou um comentário. **Como corrigir:** Corrija a sintaxe no arquivo indicado. Um editor com validação de JSON pode mostrar a posição exata. |
| `JSON_OBJECT_REQUIRED` | O arquivo contém um array, uma string ou um número em vez de um objeto `{...}`. **Como corrigir:** Coloque as configurações entre chaves. |
| `SCHEMA_VALIDATION_FAILED` | O campo é desconhecido, tem tipo incorreto ou contém um valor que não consta na lista permitida. A mensagem mostra seu JSON Pointer, por exemplo, `/settings/theme`. **Como corrigir:** Consulte a referência de [configurações do site](/pt-br/reference/docara-json/), [seções](/pt-br/reference/section-and-page/) ou [páginas](/pt-br/reference/section-and-page/). Remova os campos ausentes da referência. |
| `FILE_NOT_FOUND` | Falta um arquivo obrigatório: `docara.json` ou um arquivo ao qual ele se refere, como `simai-framework.lock.json`. **Como corrigir:** Execute o comando no diretório do site ou restaure o arquivo. O caminho de `framework_lock` é relativo ao diretório do site. |
| `SYMLINK_FORBIDDEN`, `ROOT_SYMLINK_FORBIDDEN` | O caminho do conteúdo ou do próprio diretório do site passa por um link simbólico. **Como corrigir:** Substitua o link pelo diretório ou arquivo real. O Docara não segue links simbólicos para evitar a leitura de arquivos fora do projeto. |
| `PATH_ESCAPE_FORBIDDEN` | Um caminho na configuração sai do diretório do site, por exemplo, por `../`. **Como corrigir:** Indique um caminho dentro do projeto. |
| `CONTENT_ROOT_INVALID`, `CONTENT_ROOT_NOT_FOUND` | O valor de `content_root` está vazio, é inseguro ou aponta para um diretório inexistente. **Como corrigir:** Indique um caminho relativo para um diretório existente com Markdown, como `content`. |
| `PAGE_EXTENSION_INVALID` | A extensão da página é diferente de `.md` ou `.markdown`. **Como corrigir:** Renomeie o arquivo. |
| `PAGE_OUTSIDE_CONTENT_ROOT` | A página está fora de `content_root`. **Como corrigir:** Mova-a para o diretório do conteúdo ou corrija `content_root`. |
| `PORTABLE_OUTPUT_COLLISION`, `PAGE_SOURCE_ROUTE_AMBIGUOUS` | Duas páginas geram o mesmo endereço, por exemplo, `guide.md` e `guide/index.md`. **Como corrigir:** Mantenha apenas uma ou renomeie a outra. |
| `FILE_INVALID` | Um caminho da configuração aponta para um diretório ou outro item que não seja um arquivo comum. **Como corrigir:** Indique o caminho de um arquivo. |
| `PAGE_SOURCE_EXTENSION_INVALID` | O diretório de conteúdo contém uma página sem a extensão `.md`. **Como corrigir:** Renomeie o arquivo com a extensão `.md`. |
| `PAGE_SOURCE_PATH_INVALID`, `PAGE_SOURCE_OUTSIDE_LOCALE_ROOT` | O caminho da página contém `..` ou sai do diretório do idioma. **Como corrigir:** Coloque a página dentro do diretório do idioma. |
| `PAGE_SOURCE_LOCALE_ROOT_MISSING` | O diretório de conteúdo de um idioma em `locales` não existe. **Como corrigir:** Crie o diretório ou corrija o `content_root` do idioma. |
| `PAGE_SOURCE_SYMLINK_FORBIDDEN` | O diretório de conteúdo contém um link simbólico. **Como corrigir:** Substitua-o por um arquivo ou diretório real. |
| `PAGE_SLUG_INVALID` | O `slug` da página contém caracteres inválidos ou `..`. **Como corrigir:** Use letras latinas minúsculas, dígitos, `-` e `/`. |
| `PAGE_SLUG_RESERVED` | O `slug` ocupa um endereço reservado do Docara, como `_docara`. **Como corrigir:** Escolha outro endereço. |
| `PAGE_DRAFT_NOT_PUBLISHED` | Foi solicitada a compilação de uma única página (`--page`) marcada como rascunho com `draft: true`. **Como corrigir:** Remova `draft` ou compile outra página. |
| `PAGE_ROUTE_UNKNOWN` | O endereço passado ao comando não corresponde a nenhuma página. **Como corrigir:** Confira se o endereço começa e termina com `/`, por exemplo, `/pt-br/start/`. |
| `SECTION_DESCRIPTOR_LEGACY_NAME` | Foi encontrado um arquivo de seção com o nome antigo `_section.json`. **Como corrigir:** Renomeie-o para `section.json` e mantenha um único arquivo. |
| `COMPOSITION_RECIPE_RUNTIME_REQUIRED` | O comando `node` ou o código de composição de páginas do SIMAI Framework não foi encontrado. A compilação requer Node.js 20 ou superior. O site compilado dispensa o Node.js. **Como corrigir:** Instale Node.js 20 ou superior ou informe o caminho em `DOCARA_NODE_BINARY`. |
| `PORTABLE_PAGE_TRANSFORM_FAILED` | Um comando de `page_transforms` falhou. A mensagem mostra o código de saída e a saída do comando. **Como corrigir:** Corrija o comando ou seus dados de entrada. O último argumento recebido pelo comando é o diretório do site compilado. |
| `PORTABLE_INCREMENTAL_BASE_MISSING` | A compilação de uma página (`--page`) foi solicitada sem uma compilação completa anterior. **Como corrigir:** Execute primeiro uma compilação completa sem `--page`. |
| `AUTHORING_JSON_INVALID`, `AUTHORING_SCHEMA_INVALID`, `AUTHORING_FILE_UNSAFE`, `AUTHORING_RULE_CONFLICT`, `AUTHORING_PROFILE_UNKNOWN` | O arquivo `docara.authoring.json` contém JSON inválido, é um link simbólico ou define perfis conflitantes para a mesma página ou um perfil desconhecido. **Como corrigir:** Consulte [Perfis de página](/pt-br/authoring/page-profiles/#erros-do-arquivo). |
| `AUTHORING_TEMPLATE_UNKNOWN`, `AUTHORING_TEMPLATE_INVALID`, `AUTHORING_RULE_INVALID`, `AUTHORING_TEMPLATE_OMIT_INVALID`, `PAGE_TEMPLATE_GENERATED_REGION_INVALID` | Os modelos de página contêm um modelo desconhecido, um identificador ou título de seção duplicado, uma regra sem perfil nem modelo, um `template_omit` inválido ou um marcador de região gerada sem seu par. **Como corrigir:** Consulte [Modelos de página](/pt-br/authoring/page-templates/#erros-do-arquivo). |
| `PAGE_PROFILE_ONE_H1_MISSING`, `PAGE_PROFILE_INTRODUCTION_MISSING`, `PAGE_PROFILE_MULTIPLE_SECTIONS_MISSING`, `PAGE_PROFILE_MAIN_MATERIAL_MISSING`, `PAGE_PROFILE_ORDERED_STEPS_MISSING`, `PAGE_PROFILE_STRUCTURED_REFERENCE_MISSING`, `PAGE_PROFILE_ACTION_MISSING` | Aviso de `docara validate page`: falta um elemento exigido pelo perfil da página. A compilação prossegue. **Como corrigir:** Adicione o elemento ou altere o perfil. Consulte [Perfis de página](/pt-br/authoring/page-profiles/#perfis-e-suas-verificações). |
| `PAGE_PROFILE_INFERRED` | Sugestão de `docara validate page`: a página não declara um perfil, e o Docara inferiu um a partir do caminho e do texto. A compilação prossegue. **Como corrigir:** Se o perfil estiver correto, defina `profile:` no front matter. Consulte [Perfis de página](/pt-br/authoring/page-profiles/#quando-o-perfil-não-é-definido). |
| `PAGE_EDITORIAL_REVIEW_REQUIRED` | Lembrete de `docara validate page`: a análise das questões de conteúdo do perfil requer uma pessoa. **Como corrigir:** Revise as perguntas do relatório. Esse lembrete não indica um erro. |
| `PAGE_TEMPLATE_SECTION_MISSING`, `PAGE_TEMPLATE_SECTION_UNKNOWN`, `PAGE_TEMPLATE_SECTION_ORDER` | Observação de `docara validate page`: as seções `##` divergem do modelo. Pode faltar uma seção obrigatória, haver uma seção extra ou a ordem estar incorreta. A compilação prossegue. **Como corrigir:** Ajuste as seções ao modelo ou registre uma omissão intencional em `template_omit`. Consulte [Modelos de página](/pt-br/authoring/page-templates/#o-que-docara-validate-page-verifica). |
| `PAGE_TEMPLATE_EXAMPLE_MISSING`, `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | Observação de `docara validate page`: falta o exemplo interativo exigido pelo modelo na seção ou sob seu título `###`. **Como corrigir:** Adicione um bloco `:::example`. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | Observação de `docara validate page`: uma seção gerada contém texto fora dos marcadores `<!-- docara:generated -->`. **Como corrigir:** Aplique a alteração ao código-fonte ou ao programa que escreve a seção e execute-o novamente. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | Sugestão de `docara validate page`: o modelo não tem títulos para o idioma da página, portanto a página não é verificada. **Como corrigir:** Adicione os títulos do idioma a `heading` nas seções do modelo. |
| `QA_DRY_RUN_REQUIRED` | O comando `docara qa` foi executado sem o tipo `report` ou `review-packet` e sem `--dry-run` com uma `--page` específica. **Como corrigir:** Para avaliar a documentação, execute `docara qa report`. Para verificação no navegador, use `docara qa <tipo> <id> --dry-run --page=<caminho>`. |

## Quando o código não aparece na referência

A referência começa pelos códigos mais comuns para autores e responsáveis pelo site. Os demais códigos de verificação interna da compilação, dos componentes Smart e do lock do Framework têm explicação apenas na própria mensagem. O repositório do Docara mantém a lista dos códigos sem documentação em `docs/diagnostic-code-coverage.json`, atualizada junto com o código.

Leia a explicação depois do código. Ela quase sempre informa o arquivo e o campo. Se precisar de mais detalhes, consulte a [solução de problemas](/pt-br/troubleshooting/) ou envie uma pergunta ao [repositório do Docara](https://github.com/simai/docara/issues) com a mensagem de erro completa.
