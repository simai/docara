---
description: "Esquemas JSON dos arquivos de configuração e dos arquivos auxiliares do Docara. Consulte o esquema de cada arquivo e as verificações adicionais feitas pela compilação."
---

# Esquemas JSON

Os esquemas JSON descrevem cada arquivo de configuração e cada arquivo auxiliar do Docara. O Docara usa JSON Schema Draft 2020-12 e rejeita campos desconhecidos, valores de tipo incorreto e caminhos inseguros.

| Identificador do esquema | Arquivo | Finalidade |
| --- | --- | --- |
| `docara.site.v1` | `docara.json` | Configurações do site |
| `docara.section.v1` | `section.json` | Configurações herdadas da seção |
| `docara.page.v1` | `<page>.page.json` | Configurações de uma página |
| `docara.redirects.v1` | Arquivo indicado por `redirects_file` | Redirecionamentos internos |
| `docara.redirect_receipt.v2` | `build_<environment>.docara/redirects.json` | Resultado da publicação dos redirecionamentos, com o idioma, a direção de escrita e os textos de cada destino. A verificação também aceita os registros v1 de versões anteriores. |
| `docara.component_call.v1` | Chamada normalizada de componente | Formato do identificador e dos parâmetros. As regras de admissão determinam quais componentes podem ser chamados. |
| `docara.framework_lock.v1` | `simai-framework.lock.json` | Versões fixadas do ambiente de execução, das descrições dos componentes e dos recursos |
| `https://schemas.simai.io/docara/component-catalog-entry/v1` | Entrada no código-fonte do pacote | Uma entrada do catálogo de componentes |
| `https://schemas.simai.io/docara/typed-component-definition/v1` | `resources/component-catalog/typed/*.json` | Descrição de um componente tipado |
| `docara.effective_component_catalog.v1` | `_docara/component-catalog.json` | Catálogo de componentes de uma compilação específica |
| `docara.search_index.v1` | `_docara/search-index.json` | Índice de busca local |
| `docara.lang.v1` | `content/<locale>/lang.json` | Apenas os textos compartilhados da interface de um idioma |
| `docara.translation_lock.v1` | `translations.lock.json` | Hashes das traduções aceitas, nível de revisão e exceções |
| `docara.translation_status.v1` | `build_<environment>.docara/translation-status.json` | Relatório determinístico das páginas e chaves do idioma |
| `docara.documentation_source.v1` | JSON do projeto ou provedor integrado | Contrato público do que a documentação descreve |
| `docara.documentation_lock.v1` | `documentation.lock.json` | Relações aceitas entre páginas, exemplos e impressões digitais da API de origem |
| `docara.documentation_status.v1` | `build_<environment>.docara/documentation-status.json` | Relatório gerado que indica se a documentação acompanha o código-fonte |
| `docara.authoring.v1` | `docara.authoring.json` | [Perfis de página](/pt-br/authoring/page-profiles/) para `docara validate page` |

Outro arquivo do projeto não tem esquema do Docara: `page-weight.json` estabelece limites de peso das páginas para o script `verify-page-weight.php`. Consulte [Verificação da compilação](/pt-br/build/verify/). O formato de `redirects.json` está descrito em [Redirecionamentos](/pt-br/authoring/redirects/), e o de `lang.json`, em [Textos da interface em lang.json](/pt-br/reference/lang-json/).

## Exemplos de validação

Site mínimo válido:

<!-- docara-example valid schema=site.schema.json -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json"
}
```

Site inválido com um campo desconhecido:

<!-- docara-example invalid schema=site.schema.json error=SCHEMA_VALIDATION_FAILED -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "unknown_setting": true
}
```

O exemplo inválido demonstra o erro esperado. Evite copiá-lo para o projeto.

## Campos e níveis

Em [Site, seção e página](/pt-br/settings/levels-and-inheritance/), você encontra os campos que podem ser definidos em cada nível, as regras de herança e os valores integrados. As tabelas completas de campos, tipos e regras de validação estão em [docara.json](/pt-br/reference/docara-json/) e [section.json e page.json](/pt-br/reference/section-and-page/).

Um grupo de opções de apresentação deve conter pelo menos um campo. Tanto `{}` quanto `[]` são rejeitados. Para limpar os valores explicitamente, use `{"$reset": true}`. Você pode acrescentar novas chaves no mesmo grupo. Os valores do modelo inicial, como a busca ativada, vêm do `docara.json` distribuído com ele.

## Catálogo de componentes da compilação

O catálogo legível por máquina reúne Markdown comum, componentes tipados do Docara e componentes Smart admitidos pela versão fixada do SIMAI Framework. As entradas de necessidades documentam recursos ainda indisponíveis, sem oferecer sintaxe para chamá-los.

A raiz do catálogo contém os dados imutáveis da versão do SIMAI Framework e do provedor, as entradas ordenadas, `content_sha256` e uma lista breve do que o catálogo não garante. Os parâmetros exatos, estados, restrições e exemplos ficam nas entradas de origem e nos exemplos de referência. Você pode consultá-los na [referência de componentes](/pt-br/components/).

A compilação gera `_docara/component-catalog.json`. O autor não edita esse arquivo. Nem o catálogo, nem o Markdown, nem o JSON de apresentação permitem ampliar o conjunto de componentes Smart.

## Plano final da página

Antes de gravar o HTML, o Docara resolve o plano de cada página e registra como chegou ao resultado.

O arquivo `build_<environment>.docara/resolved-page-plans.json` faz parte do registro da compilação e fica ao lado do diretório de saída. Contém uma lista de páginas com os seguintes dados:

| Campo | Significado |
| --- | --- |
| `resolved_page_plan.configuration` | Resultado após a herança |
| `trace` | Arquivos de entrada, função de cada um, esquema e SHA-256 |
| `provenance` | Arquivo que definiu cada valor |
| `canonical_hash` | Hash do plano canônico |
| `component_runtime` | Chamadas de componentes e plano de recursos |
| `output`, `url` | Rotas físicas e públicas |
| `declarative.plan.schema` | Versão do plano completo `docara.resolved_render_plan.v2` |
| `declarative.plan.layout.view_tree` | Estrutura de layout segura e permitida |
| `declarative.plan.regions.*[].slots` | Espaços nomeados da seção |
| `declarative.plan.regions.*[].blocks` | Chamadas de blocos com identificador estável, espaço e componente Smart |
| `declarative.plan.diagnostics` | Resultado da composição e da validação da árvore de visualização (View Tree) |

O plano é um arquivo gerado para diagnóstico e integração. Para alterar a página, edite o Markdown ou o JSON e compile o site novamente.

Os valores finais de `/reading/breadcrumbs`, `/reading/toc`, `/reading/toc_depth` e `/reading/previous_next` ficam em `configuration`; `provenance` registra a origem de cada um. O caminho de navegação, o sumário e os links para páginas vizinhas são derivados de forma determinística a partir do conteúdo e da topologia canônica durante a compilação. O plano não os armazena como configurações editáveis.

## Verificações além do esquema

O esquema valida a estrutura do arquivo. A compilação também verifica:

- se os caminhos existem e permanecem dentro dos respectivos diretórios;
- links simbólicos e diretórios reservados da saída;
- tipo, tamanho e hash dos arquivos da marca;
- o conteúdo do arquivo de bloqueio do SIMAI Framework e a imutabilidade das referências às versões;
- as descrições dos componentes, os parâmetros, as dependências e a distribuição dos recursos;
- se cada página pertence a um idioma declarado, se as tags seguem BCP 47, se os diretórios dos idiomas não se sobrepõem e se há ciclos entre idiomas alternativos; também verifica `locales.missing_page_policy` e o valor separado de `documentation_version`;
- se os destinos dos redirecionamentos existem, se há colisões, cadeias ou ciclos e se os endereços permanecem dentro de `base_url`;
- se duas páginas tentam gravar no mesmo arquivo.

Mesmo que o JSON passe na validação do esquema, a compilação pode falhar por causa de um arquivo externo ou de uma regra de compilação.
