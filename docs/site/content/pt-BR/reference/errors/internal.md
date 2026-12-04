---
description: "Verificações internas do Docara, independentes das alterações no conteúdo e nas configurações. Saiba como agir se falharem e como identificar verificações bem-sucedidas na saída dos comandos."
tags: [erro, erro-interno, relatar-erros, validate, doctor]
---

# Erros internos

O Docara verifica tanto o projeto quanto a coerência de suas próprias descrições de componentes, modelos e dados intermediários de compilação. Essas verificações não dependem do conteúdo ou das configurações das páginas. Uma falha desse tipo indica um problema interno do Docara.

## O que fazer

1. Repita a compilação completa com `docara build <ambiente>`. Uma compilação anterior interrompida pode causar o erro.
2. Verifique se a instalação do Docara está completa e se os arquivos não foram editados à mão. O comando `composer install` restaura os arquivos do pacote a partir de `composer.lock`.
3. Se o erro se repetir, informe o problema no [repositório do Docara](https://github.com/simai/docara/issues). Inclua o código, a saída de `docara doctor --json` e, se possível, a página em que a compilação parou. Exclua senhas e tokens.

Evite contornar o erro editando o resultado da compilação. A próxima compilação substituirá essas alterações.

## Códigos das verificações internas

### Análise da página

Representação intermediária da página criada pelo Docara antes da renderização.

| Código | O que é verificado |
| --- | --- |
| `DOCUMENT_AST_EMPTY`, `DOCUMENT_AST_INVALID`, `DOCUMENT_IR_EMPTY`, `DOCUMENT_INPUT_INVALID` | A página foi convertida em uma estrutura válida e não vazia. |
| `DOCUMENT_IR_SOURCE_LOCATION_INVALID`, `DOCUMENT_IR_SOURCE_NODE_TYPE_INVALID`, `DOCUMENT_SOURCE_SPAN_INVALID` | Cada bloco tem uma posição exata no arquivo-fonte. |
| `DOCUMENT_HEADING_INVALID`, `DOCUMENT_LINK_INVALID`, `DOCUMENT_MARKDOWN_NODE_INVALID` | Os títulos, links e elementos Markdown comuns foram analisados sem perdas. |
| `DOCUMENT_IR_COMPONENT_NODE_INVALID`, `DOCUMENT_IR_COMPONENT_BLOCK_NODE_INVALID`, `DOCUMENT_IR_CONTAINER_NODE_INVALID`, `DOCUMENT_COMPONENT_RENDERER_NODE_INVALID`, `DOCUMENT_COMPONENT_BLOCK_RENDERER_NODE_INVALID` | Os blocos e componentes foram entregues ao renderizador no formato esperado. |
| `DOCUMENT_SMART_CALL_NODE_INVALID`, `DOCUMENT_SMART_COMPONENT_NODE_INVALID`, `DOCUMENT_SMART_COMPONENT_ORDINAL_INVALID`, `DOCUMENT_SMART_VIEW_INVALID` | As chamadas de componentes Smart foram numeradas e entregues integralmente ao renderizador. |
| `DOCUMENT_CONTAINER_CONTRACT_MISSING`, `DOCUMENT_CONTAINER_ORDER_INVALID`, `DOCUMENT_CONTAINER_SLOT_INVALID`, `DOCUMENT_CONTAINER_DEPTH_SEMANTICS_INVALID`, `DOCUMENT_CONTAINER_RENDERER_INVALID`, `DOCUMENT_CONTAINER_RENDERER_UNSUPPORTED`, `DOCUMENT_CONTAINER_CHILD_ARTIFACTS_REQUIRED` | A faixa, a grade e o cartão têm uma descrição completa da estrutura aninhada. |
| `DOCUMENT_IR_RENDERER_UNKNOWN`, `DOCUMENT_IR_RENDERER_DUPLICATE` | Cada tipo de bloco possui exatamente um método de renderização. |
| `DOCUMENT_OUTLINE_PARSE_FAILED`, `DOCUMENT_OUTLINE_SERIALIZE_FAILED` | O sumário foi gerado a partir da página final. |

### Renderização da página

| Código | O que é verificado |
| --- | --- |
| `PAGE_BUILDER_FAILED` | Este erro encapsula uma falha na renderização da página. A causa original aparece depois dos dois-pontos. Se houver outro código, procure-o nesta referência. |
| `PAGE_BUILDER_DOCUMENT_ARTIFACT_REQUIRED`, `PAGE_BUILDER_DOCUMENT_IR_REQUIRED`, `RENDER_ARTIFACT_HTML_REQUIRED` | Cada página recebeu o documento analisado e o HTML final. |
| `RESOLVED_BLOCK_PLAN_INVALID`, `RESOLVED_RENDER_PLAN_INVALID`, `RESOLVED_SMART_PLAN_INVALID`, `COMPOSITION_RECIPE_PAGE_RESULT_INVALID` | O plano de renderização da página está completo. |
| `DECLARATIVE_BLOCK_RENDERER_UNSUPPORTED`, `DECLARATIVE_DOCUMENT_ELEMENT_INVALID`, `DECLARATIVE_DOCUMENT_MARKDOWN_INVALID`, `DECLARATIVE_DOCUMENT_NODES_REQUIRED`, `DECLARATIVE_DOCUMENT_NODE_INVALID`, `DECLARATIVE_DOCUMENT_NODE_RESOLVERS_REQUIRED`, `DECLARATIVE_DOCUMENT_NODE_RESOLVER_DUPLICATED`, `DECLARATIVE_DOCUMENT_RENDERERS_REQUIRED`, `DECLARATIVE_DOCUMENT_RENDERER_DUPLICATED`, `DECLARATIVE_DOCUMENT_SMART_INVALID`, `DECLARATIVE_REGION_SMART_INVALID` | O modelo da página recebeu todas as partes do documento e das regiões. |
| `LAYOUT_DESCRIPTOR_INVALID`, `LAYOUT_REGION_INVALID`, `NAVIGATION_SCOPE_INVALID` | As descrições do layout, das regiões e da navegação são consistentes. |
| `SURFACE_SEMANTIC_FRAME_INVALID`, `SURFACE_SEMANTIC_PADDING_INVALID`, `SURFACE_SEMANTIC_TONE_INVALID`, `SURFACE_PADDING_2XL_REQUIRES_CONTAINER` | A apresentação da faixa e do hero recebeu valores validados. |
| `MARKDOWN_HERO_EFFECT_ANCHOR_MISSING` | O hero com efeito de fundo contém um espaço para o efeito. |
| `SMART_INVOCATION_INVALID`, `SMART_TEMPLATE_CONTEXT_INVALID`, `SMART_CONTEXT_BRANDING_INVALID` | O modelo do componente Smart recebeu o conjunto completo de dados. |

### Descrições integradas do Docara

| Código | O que é verificado |
| --- | --- |
| `TYPED_COMPONENT_SOURCE_INVALID`, `TYPED_COMPONENT_DEFINITION_INVALID`, `TYPED_COMPONENT_DEFINITION_MISMATCH`, `TYPED_COMPONENT_DUPLICATE`, `TYPED_COMPONENT_RENDERER_UNKNOWN` | As descrições dos blocos do Docara estão presentes, não se repetem e correspondem ao código de renderização. |
| `CONTENT_COMPONENT_REGISTRY_EMPTY`, `CONTENT_COMPONENT_DEFINITION_INVALID`, `CONTENT_COMPONENT_TEMPLATE_INVALID`, `CONTENT_COMPONENT_ALIAS_INVALID`, `CONTENT_COMPONENT_ALIAS_MISMATCH`, `CONTENT_COMPONENT_PROP_CONTRACT_INVALID`, `CONTENT_COMPONENT_SLOT_CONTRACT_INVALID`, `CONTENT_COMPONENT_NORMALIZATION_INVALID` | As descrições dos componentes em linha são válidas. |
| `SCHEMA_INVALID`, `SCHEMA_NOT_FOUND` | Os esquemas de configuração fazem parte do pacote e podem ser lidos. |
| `NATIVE_MARKDOWN_PROFILE_INVALID` | As construções Markdown aceitas correspondem às extensões ativas. |
| `DOCARA_AI_CONTRACT_INVALID`, `DOCARA_AI_CONTRACT_MISSING` | O pacote inclui a descrição dos recursos para o agente de IA. |
| `SDK_RESULT_CONTRACT_INVALID` | A resposta do comando com `--json` corresponde ao esquema. |
| `TARGET_SITE_JSON_FORBIDDEN`, `TARGET_PUBLIC_INPUT_FORBIDDEN`, `TARGET_COMPOSITION_KIND_INVALID`, `TARGET_CONFIG_PROSE_FORBIDDEN`, `TARGET_COMPONENT_PROSE_FORBIDDEN` | Os arquivos do pacote não entram nos dados de entrada do site e o texto das páginas não é armazenado nas configurações dos componentes. |

### Estrutura do site e catálogos

| O que é verificado | Códigos |
| --- | --- |
| O catálogo de componentes está completo. Cada componente tem proprietário, origem, variantes verificadas e limitações documentadas. | `COMPONENT_CATALOG_DUPLICATE_ID`, `COMPONENT_CATALOG_ENTRY_INVALID`, `COMPONENT_CATALOG_FAMILY_CONTRACT_INVALID`, `COMPONENT_CATALOG_GAP_INCOMPLETE`, `COMPONENT_CATALOG_GAP_OWNER_REQUIRED`, `COMPONENT_CATALOG_HASH_MISMATCH`, `COMPONENT_CATALOG_ID_INVALID`, `COMPONENT_CATALOG_MANIFEST_REFERENCE_MISMATCH`, `COMPONENT_CATALOG_METADATA_INVALID`, `COMPONENT_CATALOG_ORDER_INVALID`, `COMPONENT_CATALOG_OVERCLAIM_FORBIDDEN`, `COMPONENT_CATALOG_PATH_INVALID`, `COMPONENT_CATALOG_PROVENANCE_UNSAFE`, `COMPONENT_CATALOG_PROVIDER_REVISION_MISMATCH`, `COMPONENT_CATALOG_PUBLIC_SLUG_INVALID`, `COMPONENT_CATALOG_REFERENCE_MISSING`, `COMPONENT_CATALOG_REQUIREMENT_EXECUTABLE_FORBIDDEN`, `COMPONENT_CATALOG_SMART_ADMISSION_MISMATCH`, `COMPONENT_CATALOG_SMART_CONSTRAINTS_INVALID`, `COMPONENT_CATALOG_SMART_METADATA_INVALID`, `COMPONENT_CATALOG_SMART_METADATA_PROVENANCE_FORBIDDEN`, `COMPONENT_CATALOG_SMART_METADATA_WIDENS_MANIFEST`, `COMPONENT_CATALOG_SMART_POLICY_MISMATCH`, `COMPONENT_CATALOG_SMART_PROP_ENUM_INVALID`, `COMPONENT_CATALOG_SMART_PROP_INVALID`, `COMPONENT_CATALOG_SMART_PROP_RULE_INVALID`, `COMPONENT_CATALOG_SMART_PROP_TYPE_UNSUPPORTED`, `COMPONENT_CATALOG_SMART_PROVENANCE_MISMATCH`, `COMPONENT_CATALOG_SOURCE_INVALID`, `COMPONENT_CATALOG_SUPPORTED_EVIDENCE_REQUIRED`, `COMPONENT_CATALOG_UNSUPPORTED_DEMO_FORBIDDEN`, `COMPONENT_CATALOG_VARIANT_COVERAGE_MISMATCH`, `COMPONENT_CATALOG_VARIANT_COVERAGE_REQUIRED`, `COMPONENT_SOURCE_METADATA_HASH_MISMATCH`, `COMPONENT_SOURCE_METADATA_INVALID`, `COMPONENT_SOURCE_METADATA_MISSING`, `COMPONENT_SOURCE_METADATA_ORDER_INVALID`, `COMPONENT_SOURCE_METADATA_REFERENCE_MISSING` |
| Modelos da estrutura do site, seus dados e o carregamento de estilos. | `DECLARATIVE_BLADE_CACHE_UNAVAILABLE`, `DECLARATIVE_BLADE_COMPILE_FAILED`, `DECLARATIVE_DEFINITION_INVALID`, `DECLARATIVE_DEFINITION_MISSING`, `DECLARATIVE_DOCUMENT_NODE_CONTRACT_INVALID`, `DECLARATIVE_DOCUMENT_NODE_UNSUPPORTED`, `DECLARATIVE_DOCUMENT_RENDERER_UNSUPPORTED`, `DECLARATIVE_GENERATED_ASSET_INVALID`, `DECLARATIVE_GENERATED_ASSET_PUBLICATION_FAILED`, `DECLARATIVE_MOBILE_TOC_HEADING_CONTRACT_INVALID`, `DECLARATIVE_NAVIGATION_NODE_INVALID`, `DECLARATIVE_OUTLINE_ITEM_INVALID`, `DECLARATIVE_PORTABLE_TEMPLATE_CONTEXT_INVALID`, `DECLARATIVE_PRIMARY_ASSET_BASE_INVALID`, `DECLARATIVE_PRIMARY_COPY_REQUIRED`, `DECLARATIVE_PRIMARY_INPUT_REQUIRED`, `DECLARATIVE_PRIMARY_REGIONS_REQUIRED`, `DECLARATIVE_PUBLISHER_ASSET_INVALID`, `DECLARATIVE_PUBLISHER_ASSET_MISSING`, `DECLARATIVE_PUBLISHER_ASSET_PUBLICATION_FAILED`, `DECLARATIVE_RENDERED_CONTENT_PARITY_FAILED`, `DECLARATIVE_SHELL_ASSET_MISSING`, `DECLARATIVE_SHELL_STYLESHEET_LINKS_INVALID`, `DECLARATIVE_SMART_ASSET_INVALID`, `DECLARATIVE_SMART_ASSET_MISSING`, `DECLARATIVE_SMART_ASSET_PUBLICATION_FAILED`, `DECLARATIVE_SMART_PROVIDER_UNAVAILABLE`, `DECLARATIVE_TEMPLATE_CONTEXT_INVALID`, `DECLARATIVE_TEMPLATE_EMPTY`, `DECLARATIVE_TEMPLATE_NOT_ALLOWED`, `DECLARATIVE_TEMPLATE_UNSAFE`, `DECLARATIVE_THEME_ASSET_INVALID`, `DECLARATIVE_VIEW_IDENTITY_INVALID`, `DECLARATIVE_VIEW_REGION_UNRESOLVED`, `DECLARATIVE_VIEW_SLOT_UNRESOLVED`, `DECLARATIVE_VIEW_UTILITY_REGISTRY_INVALID`, `DECLARATIVE_VIEW_UTILITY_REGISTRY_MISSING`, `PORTABLE_LOCAL_ASSET_RECEIPT_INVALID` |
| Registro de componentes Smart e formas de renderizá-los. | `SMART_CONTEXT_ADAPTER_DUPLICATE`, `SMART_CONTEXT_ADAPTER_UNKNOWN`, `SMART_PROVIDER_ADAPTER_INVALID`, `SMART_PROVIDER_DESCRIPTOR_MISMATCH`, `SMART_PROVIDER_DUPLICATE`, `SMART_PROVIDER_RESOLVER_DUPLICATE`, `SMART_REGISTRY_ASSET_NOT_FOUND`, `SMART_REGISTRY_DUPLICATE_ALIAS`, `SMART_REGISTRY_DUPLICATE_ASSET`, `SMART_REGISTRY_DUPLICATE_COMPONENT`, `SMART_REGISTRY_KEY_MISMATCH`, `SMART_REGISTRY_TEMPLATE_NOT_FOUND`, `SMART_RENDER_STRATEGY_DUPLICATE`, `SMART_RENDER_STRATEGY_UNKNOWN`, `SMART_TEMPLATE_ABI_UNKNOWN` |
| Registro de vinculações de dados e descrições de design integradas. | `BINDING_ALIAS_COLLISION`, `BINDING_DESCRIPTOR_INVALID`, `BINDING_DUPLICATE`, `BINDING_NAMESPACE_COLLISION`, `BINDING_NAMESPACE_FORBIDDEN`, `BINDING_NAMESPACE_INVALID`, `BINDING_PROVENANCE_INVALID`, `BINDING_PROVIDER_DUPLICATE`, `BINDING_RESOLVER_OUTPUT_FORBIDDEN`, `DESIGN_PROVIDER_DUPLICATE`, `DESIGN_PROVIDER_INVALID`, `DESIGN_PROVIDER_NAMESPACE_INVALID` |
| Verificação adicional de ícone, selo, botão, tecla e aviso. Em geral já terá ocorrido um código `MARKDOWN_…` de [Erros em páginas e Markdown](/pt-br/reference/errors/content/). Também são verificados o idioma do conteúdo, a referência de configuração e as preferências de leitura. | `CONTENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `CONTENT_COMPONENT_BLOCK_HEADING_REQUIRED`, `CONTENT_COMPONENT_DOCUMENT_BODY_REQUIRED`, `CONTENT_COMPONENT_INLINE_BODY_FORBIDDEN`, `CONTENT_COMPONENT_SLOT_REQUIRED`, `CONTENT_COMPONENT_UNKNOWN`, `CONTENT_LANGUAGE_ROOT_INVALID`, `PUBLIC_SCHEMA_DESCRIPTIONS_INVALID`, `PUBLIC_SCHEMA_REFERENCE_INVALID`, `PUBLIC_SCHEMA_REFERENCE_UNKNOWN`, `READER_PREFERENCE_DUPLICATE`, `READER_PREFERENCE_UNKNOWN` |

## Indicadores de verificações bem-sucedidas

`docara doctor` e `docara validate` também listam as verificações concluídas com sucesso, inclusive com `--json`. Elas têm o estado `pass` e não exigem correção.

| Código | O que passou na verificação |
| --- | --- |
| `PROJECT_CONFIG_VALID` | Configurações do projeto. |
| `SCHEMA_CATALOG_VALID` | Catálogo de esquemas de configuração. |
| `SMART_REGISTRY_VALID`, `DESIGN_REGISTRY_VALID`, `BINDING_REGISTRY_VALID` | Listas de componentes Smart, descrições de design e vinculações, acompanhadas das respectivas quantidades. |
| `DESIGN_ARTIFACT_VALID` | Uma descrição de design. |
| `PAGE_MARKDOWN_VALID` | O Markdown de uma página. |
| `DOCUMENTATION_SOURCES_VALID`, `DOCUMENTATION_SOURCE_VALID` | Fontes de acompanhamento da documentação, em conjunto e individualmente. |
| `PROJECT_REGISTRIES_VALID` | Todos os registros do projeto em conjunto, com o número de componentes e descrições de design. |
| `COMPOSITION_EXPANDED`, `SAFE_VIEW_TREE_VALIDATED` | A estrutura da página foi montada a partir das regiões, e a árvore passou na validação de tags e atributos. |
| `AUTHOR_EXECUTABLE_SURFACES` | O estado `absent` indica que não há modelos nem código nas configurações da página. |

## Veja também

- [Códigos de erro](/pt-br/reference/errors/)
- [Solução de problemas](/pt-br/troubleshooting/)
