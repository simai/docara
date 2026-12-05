---
description: "Códigos de erro dos comandos para desenvolvedores e agentes de IA: scaffold, preview, verificações de qualidade, acompanhamento da documentação e MCP. Consulte a causa e a correção de cada erro."
tags: [erro, scaffold, preview, qa, documentation, mcp, sdk]
---

# Erros nas ferramentas de desenvolvimento

Os comandos `scaffold`, `preview`, `qa` e `documentation` criam ou verificam partes do projeto. Estas mensagens também se aplicam às mesmas operações executadas pelo MCP local. Consulte [SDK para desenvolvedores e agentes de IA](/pt-br/development/developer-sdk/).

A maioria dos comandos tem duas etapas. Primeiro, `--dry-run` cria um plano e retorna seu hash em `plan_id`. Depois, `--apply=<plan_id>` aplica exatamente esse plano. Se o projeto mudar entre as etapas, o plano não será aplicado.

## Projeto

| Código | Causa e como corrigir |
| --- | --- |
| `SDK_PROJECT_ROOT_INVALID` | O diretório do projeto é um link simbólico ou não existe. **Como corrigir:** Execute o comando no diretório real do projeto. |
| `SDK_PROJECT_CONFIG_MISSING` | O diretório não contém um arquivo comum chamado `docara.json`. **Como corrigir:** Acesse o diretório do site ou crie um projeto com `docara init`. |
| `SDK_PROJECT_CONFIG_INVALID` | O conteúdo de `docara.json` é JSON inválido. **Como corrigir:** Corrija a sintaxe do arquivo. |
| `SDK_PROJECT_NAMESPACE_INVALID` | O valor de `smart.namespace` em `docara.json` contém caracteres inválidos. **Como corrigir:** Comece com uma letra latina minúscula e use apenas letras minúsculas, dígitos, `_` e `-`, como em `project`. |
| `SDK_PROJECT_OWNED_ROOT_UNSAFE` | O diretório `smart/` ou `design/`, no qual os comandos gravam arquivos, é um link simbólico. **Como corrigir:** Substitua o link por um diretório comum. |
| `SDK_WRITE_PATH_UNSAFE`, `SDK_WRITE_COLLISION` | O comando não pode gravar o arquivo com segurança: o caminho sai do projeto, passa por um link simbólico ou o arquivo já existe. **Como corrigir:** Remova o link ou arquivo indicado e repita `--dry-run`. |
| `SDK_DISCOVERY_KIND_UNKNOWN`, `SDK_SCHEMA_KIND_UNKNOWN` | O tipo informado a `list`, `inspect` ou `schema` é desconhecido. **Como corrigir:** Consulte os tipos em `docara list` ou na ajuda do comando com `--help`. |
| `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` | A página usada com `docara test layout` usa outro layout. **Como corrigir:** Informe em `--page` uma página que use o layout em questão. |
| `SDK_ARGUMENT_REQUIRED` | Falta um argumento obrigatório. A mensagem indica o nome depois dos dois-pontos. **Como corrigir:** Inclua o argumento, por exemplo, `id` em `validate smart <id>`. |
| `SDK_DISCOVERY_SUBJECT_UNKNOWN` | O comando `inspect` não encontrou um objeto com esse `id`. **Como corrigir:** Use um `id` de `docara list <tipo>`. |
| `SDK_VALIDATION_KIND_UNKNOWN`, `SDK_TEST_KIND_UNKNOWN` | O tipo informado a `validate` ou `test` é desconhecido. **Como corrigir:** Para `validate`, use `project`, `page`, `source`, `smart`, `layout`, `view`, `section` ou `block`. Para `test`, use `smart` ou `layout`. |
| `SDK_TEST_PAGE_REQUIRED` | O comando `docara test` foi executado sem uma página. **Como corrigir:** Adicione `--page=/pt-br/caminho/`. |
| `SDK_OPERATION_UNKNOWN` | O MCP ou SDK recebeu uma operação desconhecida. **Como corrigir:** Use uma operação de `docara capabilities --json`. |
| `SDK_INPUT_INVALID` | Um argumento do comando está malformado. **Como corrigir:** Consulte `docara <comando> --help`. |
| `SDK_OPERATION_FAILED` | A operação falhou por uma causa sem código específico. **Como corrigir:** Leia a mensagem. Se precisar de mais informações, consulte [Erros internos](/pt-br/reference/errors/internal/). |

## Geração de estruturas iniciais com scaffold

| Código | Causa e como corrigir |
| --- | --- |
| `SCAFFOLD_KIND_INVALID` | O tipo de estrutura inicial é desconhecido. **Como corrigir:** Use `smart`, `design` ou `page`. |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | O nome do componente não começa com o namespace do projeto. **Como corrigir:** Use `project.nome` se `docara.json` definir `"namespace": "project"`. |
| `SCAFFOLD_TARGET_EXISTS` | O arquivo ou diretório da estrutura já existe. **Como corrigir:** Escolha outro nome ou remova a estrutura anterior. |
| `SCAFFOLD_PAGE_ARGUMENT_REQUIRED` | Falta o idioma ou o título da página. **Como corrigir:** Adicione `--locale=pt-BR --title="…"`. |
| `SCAFFOLD_PAGE_ROUTE_INVALID` | O endereço da página está malformado. **Como corrigir:** Use letras latinas minúsculas, dígitos e hífens no caminho relativo ao idioma, como `guides/new-page`. |
| `SCAFFOLD_PAGE_PROFILE_INVALID` | O tipo de página em `--type` é desconhecido ou o modelo de `--template` não tem perfil e falta `--type`. **Como corrigir:** Use `landing`, `article`, `tutorial`, `how_to`, `reference` ou `explanation`, ou adicione `profile` ao modelo. |
| `SCAFFOLD_PAGE_SOURCE_ARGUMENT_INVALID` | Apenas uma das opções `--source` e `--entity` foi informada. **Como corrigir:** Informe ambas ou omita ambas. |
| `SCAFFOLD_PAGE_VALIDATION_FAILED` | A página foi criada, mas a compilação não a encontra, por exemplo, porque a configuração de navegação a oculta. **Como corrigir:** Confira o `section.json` da seção e execute `docara validate page <caminho>`. |
| `SCAFFOLD_DRY_RUN_REQUIRED` | O plano está sendo aplicado sem uma prévia. **Como corrigir:** Execute primeiro o comando com `--dry-run` e depois com `--apply=<plan_id>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | O hash em `--apply` está incorreto. **Como corrigir:** Copie o `plan_id` completo da resposta de `--dry-run`. |
| `SCAFFOLD_PLAN_INVALID`, `SCAFFOLD_PLAN_HASH_MISMATCH` | O arquivo do plano em `.docara/sdk-plans/` está corrompido ou foi alterado manualmente. **Como corrigir:** Gere outro plano com `--dry-run`. |
| `SCAFFOLD_PLAN_STALE`, `SCAFFOLD_CONTENT_HASH_MISMATCH` | Após `--dry-run`, houve alterações em `docara.json` ou nos arquivos que o plano pretendia gravar. **Como corrigir:** Repita `--dry-run` e aplique o novo plano. |
| `SCAFFOLD_PLAN_COLLISION` | Já existe um plano salvo com esse hash. **Como corrigir:** Aplique-o com `--apply=<plan_id>` ou remova o arquivo do plano de `.docara/sdk-plans/`. |
| `SCAFFOLD_SOURCE_TEMPLATE_INVALID` | O modelo do exemplo na fonte de documentação está corrompido. **Como corrigir:** Atualize a fonte e repita `--dry-run`. |

## Prévia de um fragmento com preview

O comando `docara preview` exibe um componente, uma região ou um layout de uma página compilada do site.

| Código | Causa e como corrigir |
| --- | --- |
| `PREVIEW_PAGE_INVALID`, `PREVIEW_PAGE_UNKNOWN` | O valor de `--page` não é um endereço público ou a página não existe. **Como corrigir:** Indique um endereço com `/` no início e no fim, como `/pt-br/project-demos/`. |
| `PREVIEW_PAGE_MISSING`, `PREVIEW_PAGE_OUTPUT_INVALID`, `PREVIEW_RECEIPT_INVALID` | A página ainda não foi compilada ou a compilação está desatualizada. **Como corrigir:** Execute uma compilação completa e tente novamente. |
| `PREVIEW_SELECTOR_INVALID`, `PREVIEW_SELECTOR_FORBIDDEN` | A opção `--selector` está presente para `page` ou `layout`, ou está ausente ou malformada para outro tipo. **Como corrigir:** Remova `--selector` para `page` e `layout`. Para os outros tipos, informe o nome em minúsculas, como `--selector=ui.dropdown`. |
| `PREVIEW_TARGET_NOT_FOUND` | A página não contém o componente ou a região indicada. **Como corrigir:** Escolha uma página que contenha o item ou confira o nome. |
| `PREVIEW_WATCH_OPTIONS_INVALID` | O valor de `--interval` ou `--max-cycles` está fora do intervalo permitido. **Como corrigir:** Use um intervalo de 50 a 5000 milissegundos e um número de ciclos maior ou igual a 0. |
| `PREVIEW_DEPENDENCY_PATH_INVALID` | O arquivo monitorado por `--watch` está fora do projeto ou passou a ser um link simbólico. **Como corrigir:** Remova o link e reinicie a prévia. |
| `PREVIEW_OUTPUT_COLLISION`, `PREVIEW_PUBLIC_ROOT_INVALID`, `PREVIEW_PUBLIC_ROOT_PURPOSE_INVALID`, `PREVIEW_PUBLIC_FILE_INVALID`, `PREVIEW_HTML_INVALID`, `PREVIEW_ASSET_PROVENANCE_INVALID` | O diretório de prévia está em uso, corrompido ou foi gerado para outro fim. **Como corrigir:** Exclua o diretório de prévia indicado e repita o comando. |

## Verificação visual com qa

O comando `docara qa` captura imagens de um componente, região ou layout nos temas claro e escuro, em telas largas e estreitas, e as compara com a referência.

| Código | Causa e como corrigir |
| --- | --- |
| `QA_KIND_INVALID` | O tipo de verificação é desconhecido. **Como corrigir:** Use `smart`, `region` ou `layout`. |
| `QA_LAYOUT_CONTEXT_MISMATCH` | A página em `--page` usa outro layout. **Como corrigir:** Escolha uma página que use o layout solicitado. |
| `QA_TARGET_LOCATOR_MISSING`, `QA_TARGET_BINDING_INVALID` | O elemento em teste não está na página ou o plano se refere a outro elemento. **Como corrigir:** Confira o nome e a página e gere outro plano com `--dry-run`. |
| `QA_PLAN_ID_INVALID`, `QA_PLAN_ID_MISMATCH`, `QA_ARTIFACT_INVALID`, `QA_PREVIEW_BINDING_INVALID`, `QA_PLAN_COLLISION` | O plano em `.docara-qa/plans/` não corresponde ao hash, está corrompido ou já existe. **Como corrigir:** Informe o `plan_id` exato de `--dry-run` ou gere outro plano. |
| `QA_REFERENCE_DRAFT_INVALID`, `QA_REFERENCE_DRAFT_BINDING_INVALID`, `QA_REFERENCE_DRAFT_SCENARIOS_INVALID`, `QA_REFERENCE_COLLISION` | O rascunho da referência está incompleto, foi capturado com outro plano ou já foi aprovado. **Como corrigir:** Capture a referência novamente com o plano atual e repita `--finalize-reference`. |
| `QA_REFERENCE_INVALID`, `QA_REFERENCE_BINDING_INVALID`, `QA_REFERENCE_ID_MISMATCH`, `QA_REFERENCE_MANIFEST_MISMATCH` | A referência aprovada foi alterada após a aprovação. **Como corrigir:** Aprove uma nova referência em vez de editar as capturas manualmente. |
| `QA_SCREENSHOT_INVALID`, `QA_REPORT_BINDING_INVALID`, `QA_REPORT_SCENARIOS_INCOMPLETE` | Há menos capturas do que o plano especifica ou o relatório foi gerado com outro plano. **Como corrigir:** Repita a comparação com o plano aprovado. |
| `QA_VISUAL_DIFF_MISMATCH` | Uma captura difere da referência. **Como corrigir:** Examine a diferença e, se a alteração for intencional, aprove uma nova referência. |
| `QA_ACCEPTANCE_FAILED` | Há problemas de acessibilidade, erros no console do navegador ou rolagem horizontal. **Como corrigir:** Corrija o que o relatório indica e repita a verificação. |

## Acompanhamento da documentação

O acompanhamento compara as páginas com suas fontes, como as descrições de componentes do SIMAI Framework. Consulte [Atualização da documentação](/pt-br/authoring/documentation-tracking/).

| Código | Causa e como corrigir |
| --- | --- |
| `DOCUMENTATION_TRACKING_DISABLED` | O acompanhamento está desativado. **Como corrigir:** Ative `documentation_tracking` em `docara.json`. |
| `DOCUMENTATION_PROVIDER_UNKNOWN` | O provedor da fonte é desconhecido. **Como corrigir:** Use `simai_framework`, `contract_json` ou `page_sources`. |
| `DOCUMENTATION_SOURCE_UNKNOWN`, `DOCUMENTATION_SOURCE_DUPLICATE`, `DOCUMENTATION_SOURCE_ID_MISMATCH` | A fonte não está configurada, está duplicada ou o `id` na configuração difere do `id` no arquivo da fonte. **Como corrigir:** Mantenha uma única fonte e use o mesmo `id` nos dois locais. |
| `DOCUMENTATION_SOURCE_CONTRACT_INVALID`, `DOCUMENTATION_SOURCE_HASH_MISMATCH` | O arquivo da fonte está corrompido ou diverge da versão fixada. **Como corrigir:** Restaure o arquivo da versão registrada em `simai-framework.lock.json`. |
| `DOCUMENTATION_FRAMEWORK_LOCK_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_MISSING` | A versão fixada do SIMAI Framework é incompatível com esta versão do Docara. **Como corrigir:** Atualize o Docara ou restaure o lock distribuído com ele. |
| `DOCUMENTATION_ENTITY_UNKNOWN`, `DOCUMENTATION_ENTITY_DUPLICATE` | A fonte não contém uma entidade com essa chave ou a chave está duplicada. **Como corrigir:** Use uma chave de `docara documentation status --json`. |
| `DOCUMENTATION_ROUTE_INVALID`, `DOCUMENTATION_ROUTE_LOCALE_INVALID` | A página da entidade está ausente, há mais de uma ou a página não está no idioma principal da fonte. **Como corrigir:** Vincule a entidade a uma única página no idioma `source_locale`. |
| `DOCUMENTATION_EXAMPLE_CASES_MISSING` | Faltam exemplos obrigatórios indicados pela fonte. **Como corrigir:** Adicione os exemplos citados na mensagem. |
| `DOCUMENTATION_EXCLUSION_REASON_REQUIRED` | A entidade foi excluída sem justificativa. **Como corrigir:** Informe o motivo da exclusão. |
| `DOCUMENTATION_REVIEW_INVALID` | O nível de revisão em `--review` é desconhecido. **Como corrigir:** Use `ai_verified` ou `human_reviewed`. |
| `DOCUMENTATION_STATUS_FILTER_INVALID` | O status em `--status` é desconhecido. **Como corrigir:** Escolha um dos [status disponíveis](/pt-br/authoring/documentation-tracking/#estados). |
| `DOCUMENTATION_LOCK_INVALID`, `DOCUMENTATION_LOCK_DUPLICATE`, `DOCUMENTATION_LOCK_SOURCE_LOCALE_MISMATCH` | O arquivo `documentation.lock.json` está corrompido, repete uma entidade ou registra um idioma diferente do configurado. **Como corrigir:** Restaure o arquivo pelo histórico e aceite as alterações com `docara documentation accept`, sem editá-lo manualmente. |
| `DOCUMENTATION_LINKAGE_NOT_CONFIGURED` | O comando `docara documentation linkage` foi executado sem nenhuma fonte com `linkage`. **Como corrigir:** Adicione `linkage` a uma fonte em `documentation_tracking.sources`. |
| `DOCUMENTATION_LINKAGE_INVENTORY_INVALID`, `DOCUMENTATION_LINKAGE_CHANGES_INVALID`, `DOCUMENTATION_LINKAGE_JOURNAL_INVALID` | O inventário de componentes, o relatório de alterações ou o histórico de alterações do SIMAI Framework tem formato incompatível, está corrompido ou está fora do projeto. **Como corrigir:** Copie o arquivo original da versão: `simai.framework.unit-inventory`, `simai.framework.unit-change-report` ou `simai.change-journal`. |
| `DOCUMENTATION_LINKAGE_USAGE_INVALID` | Uma entrada de uso em `linkage.usage` diverge de `simai.framework.unit-usage` versão 1. A mensagem lista os campos. **Como corrigir:** Corrija os campos indicados. |
| `DOCUMENTATION_LINKAGE_BASELINE_REQUIRED` | Não se sabe para qual versão as páginas foram atualizadas pela última vez. **Como corrigir:** Informe o inventário dessa versão em `linkage.since` ou configure `linkage.usage`. |
| `DOCUMENTATION_PAGE_SOURCES_DUPLICATE` | O provedor `page_sources` aparece mais de uma vez em `documentation_tracking.sources`. **Como corrigir:** Mantenha uma única fonte `page_sources` e defina as seções dela no campo `routes`. |
| `DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN` | Um caminho em `sources` da página começa com um nome de raiz que não está definido em `roots` da fonte `page_sources`. **Como corrigir:** Corrija o nome da raiz na página ou adicione a raiz a `roots`. |
| `DOCUMENTATION_PAGE_SOURCE_UNSAFE` | Um arquivo de `sources` leva para fora da sua raiz por um link simbólico, ou o link está quebrado. **Como corrigir:** Indique um arquivo real dentro da raiz. |
| `DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE` | Um caminho de `sources` aponta para uma pasta. **Como corrigir:** Liste os arquivos ou use um padrão como `folder/*.js`. |
| `DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING` | Aviso: uma pasta raiz de `roots` não existe, então todos os arquivos dentro dela recebem o estado `missing`. **Como corrigir:** Coloque os códigos-fonte ao lado do site (por exemplo, clone o repositório) ou corrija o caminho da raiz. |
| `DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED` | Aviso: `sources` está definido em uma página de tradução. Somente a página do idioma de origem declara fontes; as traduções a acompanham pelo monitoramento de traduções. **Como corrigir:** Mova `sources` para a página de `source_locale`. |
| `DOCUMENTATION_PAGE_SOURCES_UNBOUND` | Uma página sem `sources` está sendo aceita. **Como corrigir:** Adicione `sources` ao front matter ou exclua a página: `--exclude-reason "…"`. |
| `DOCUMENTATION_PAGE_SOURCES_MISSING` | Uma página está sendo aceita enquanto um caminho de `sources` não corresponde a nenhum arquivo. **Como corrigir:** Corrija o caminho ou restaure o arquivo e repita `accept --dry-run`. |
| `DOCUMENTATION_STRICT_SECTION_BLOCKED` | Uma seção de `documentation_tracking.strict_sections` contém uma página com o estado `changed` ou `missing`; a compilação e `docara documentation status` são interrompidos. **Como corrigir:** Atualize as páginas indicadas e aceite-as com `docara documentation accept`, ou remova a seção de `strict_sections`. |
| `DOCUMENTATION_LINKAGE_RELEASE_MISMATCH` | Aviso: o inventário em `linkage.inventory` pertence a uma versão diferente da fixada em `simai-framework.lock.json`. **Como corrigir:** Use o inventário da versão fixada. |
| `DOCUMENTATION_PLAN_ID_INVALID`, `DOCUMENTATION_PLAN_INVALID`, `DOCUMENTATION_PLAN_HASH_MISMATCH`, `DOCUMENTATION_PLAN_COLLISION` | O plano em `.docara/documentation-plans/` não corresponde ao hash, está corrompido ou já existe. **Como corrigir:** Informe o `plan_id` exato de `--dry-run` ou gere outro plano. |
| `DOCUMENTATION_PLAN_STALE` | A página ou a fonte mudou após `--dry-run`. **Como corrigir:** Repita `--dry-run` e aplique o novo plano. |
| `DOCUMENTATION_PAGE_INVALID`, `DOCUMENTATION_INPUT_UNSAFE` | A página ou o arquivo da fonte é um link simbólico ou está fora do projeto. **Como corrigir:** Substitua o link por um arquivo comum dentro do projeto. |
| `DOCUMENTATION_WRITE_FAILED`, `DOCUMENTATION_WRITE_PATH_UNSAFE`, `DOCUMENTATION_WRITE_CASE_COLLISION` | Não foi possível gravar o arquivo: faltam permissões, o caminho passa por um link simbólico ou só difere de um caminho existente no uso de maiúsculas e minúsculas. **Como corrigir:** Corrija o caminho ou as permissões e tente novamente. |
| `DOCUMENTATION_SOURCE_COMPATIBILITY_ADAPTER` | Aviso: a versão fixada do SIMAI Framework não fornece sua própria descrição para acompanhamento. O Docara a gera a partir das regras do Framework distribuídas com o mecanismo. **Como corrigir:** Nenhuma ação é necessária. O aviso desaparecerá quando a versão fixada fornecer sua própria descrição. |

## MCP local

| Código | Causa e como corrigir |
| --- | --- |
| `MCP_METHOD_NOT_FOUND`, `MCP_TOOL_UNKNOWN` | O cliente chamou um método ou ferramenta que o Docara não oferece. **Como corrigir:** Obtenha as ferramentas com `tools/list` e chame apenas as listadas. |
| `MCP_WRITE_CAPABILITY_REQUIRED` | O MCP foi iniciado em modo somente leitura, o que impede a aplicação do plano. **Como corrigir:** Confira o plano e reinicie o MCP local com `--allow-writes`. |

## Veja também

- [SDK para desenvolvedores e agentes de IA](/pt-br/development/developer-sdk/)
- [Comandos](/pt-br/reference/cli/)
- [Atualização da documentação](/pt-br/authoring/documentation-tracking/)
- [Códigos de erro](/pt-br/reference/errors/)
