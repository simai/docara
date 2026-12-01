---
description: "Códigos de erro de menus e regiões de layout, composição da estrutura da página, componentes do projeto, layouts em design/ e receitas, com as causas e as correções."
tags: [erro, layout, regiões, smart, design, receita, vinculação]
---

# Erros de apresentação e extensão

Estes erros dizem respeito à montagem da estrutura da página: menus, regiões de layout, seções personalizadas, componentes do projeto em `smart/`, layouts e seções em `design/` e receitas de composição. Consulte [Regiões do layout](/pt-br/settings/layout-and-regions/) e [Composição da interface](/pt-br/development/composition/).

## Menu e layout

| Código | Causa e como corrigir |
| --- | --- |
| `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` | O menu excede quatro níveis. **Como corrigir:** Mova as páginas mais profundas para um nível acima ou agrupe as seções. |
| `DECLARATIVE_CONTAINER_MAX_INVALID` | O valor de `layout.container.max` não é um inteiro de 1 a 8. **Como corrigir:** Use um inteiro de 1 a 8. O valor `7` atende à maioria dos sites. |
| `DECLARATIVE_CONTENT_GAP_INVALID` | O valor de `layout.content.gap` não é um inteiro de 0 a 8. **Como corrigir:** Use `0` para um artigo comum ou um valor de até 8 para uma landing page. |
| `DECLARATIVE_REQUIRED_REGION_DISABLED` | A região principal `main` está desativada. **Como corrigir:** Remova `layout.regions.main.enabled: false`. |
| `DECLARATIVE_LAYOUT_CONFIGURATION_INVALID` | A chave `layout.key` indica um layout sem registro. **Como corrigir:** Use `docara.docs` ou um layout do projeto em `design/layouts/`. |
| `DECLARATIVE_SHELL_BRANDING_INVALID` | Foi definido um logotipo para o tema escuro sem o logotipo principal ou foi escolhido o modo `logo` sem um arquivo de logotipo. **Como corrigir:** Indique o logotipo principal na seção `brand`. |

## Composição personalizada de uma região

As regiões em `layout.regions.<região>.sections` são compostas por seções e blocos.

| Código | Causa e como corrigir |
| --- | --- |
| `DECLARATIVE_REGION_UNKNOWN` | Uma região em `layout.regions` não existe no layout. **Como corrigir:** Use `header`, `sidebar`, `main`, `outline` ou `footer`. |
| `DECLARATIVE_REGION_CONFIGURATION_INVALID`, `DECLARATIVE_REGION_SECTION_INVALID`, `DECLARATIVE_REGION_BLOCK_INVALID`, `DECLARATIVE_REGION_ELEMENT_INVALID` | A descrição de uma região, seção ou bloco está malformada: não é um objeto, falta `id` ou `section`, ou há um campo desconhecido. **Como corrigir:** Compare a entrada com o exemplo em [Composição personalizada de uma região](/pt-br/settings/layout-and-regions/#собственная-композиция-области). |
| `DECLARATIVE_REGION_SECTION_LIMIT_EXCEEDED`, `DECLARATIVE_REGION_BLOCK_LIMIT_EXCEEDED` | Uma região contém mais de 8 seções ou uma seção contém mais de 12 blocos. **Como corrigir:** Agrupe ou remova os elementos excedentes. |
| `DECLARATIVE_SECTION_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_BLOCK_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_DOCUMENT_NODE_ID_DUPLICATED` | Dois elementos têm o mesmo `id`. **Como corrigir:** Dê a cada seção e bloco um `id` exclusivo. |
| `DECLARATIVE_DOCUMENT_REGION_MANAGED` | A própria página preenche a região `main`, que não aceita uma lista de seções. **Como corrigir:** Remova `sections` de `main`. |
| `DECLARATIVE_SECTION_CAPABILITY_MISMATCH`, `DECLARATIVE_SECTION_REGION_FORBIDDEN` | A seção não é compatível com a região. **Como corrigir:** Use `docara atlas --json` para identificar a região compatível e mova a seção para ela. |
| `DECLARATIVE_BLOCK_SECTION_FORBIDDEN`, `DECLARATIVE_BLOCK_SLOT_FORBIDDEN`, `DECLARATIVE_REGION_BLOCK_KIND_FORBIDDEN`, `DECLARATIVE_BLOCK_PAYLOAD_MISMATCH` | O bloco não é permitido na seção ou na posição escolhida, ou seus dados não correspondem ao seu tipo. **Como corrigir:** Use `shell.element` ou `shell.smart` e compare os campos com o exemplo. |
| `DECLARATIVE_ELEMENT_INVALID`, `DECLARATIVE_ELEMENT_HREF_FORBIDDEN`, `DECLARATIVE_ELEMENT_HREF_INVALID`, `DECLARATIVE_ELEMENT_ARIA_LABEL_INVALID` | Um `shell.element` atribui `href` a um elemento que não é link, aponta para fora deste site ou tem um rótulo vazio para leitores de tela. **Como corrigir:** Use `href` apenas no elemento `a`, informe um caminho a partir da raiz do site e preencha o rótulo. |
| `DECLARATIVE_REGION_SET_PASSPORT_INVALID`, `SET_PASSPORT_PACKAGE_UNKNOWN`, `SET_PASSPORT_INVALID` | O bloco `shell.set-passport` está malformado, fora do rodapé ou aponta para um pacote que não é um conjunto de componentes em `simai-framework.lock.json`. A descrição do conjunto em `set.json` também pode estar ilegível ou sem nome. **Como corrigir:** Coloque o bloco em `footer`, informe em `package` o nome do conjunto registrado no lock e em `history` o caminho a partir da raiz do site. Se o erro estiver em `set.json`, integre novamente o pacote do conjunto. |
| `DECLARATIVE_VIEW_UTILITY_NOT_ALLOWED` | A lista `utilities` contém uma classe ausente da versão fixada do SIMAI Framework. **Como corrigir:** Use as classes da [referência de utilitários do Framework](https://ui.simai.io/). |
| `DECLARATIVE_AUTHOR_EXECUTABLE_SURFACE_FORBIDDEN` | As configurações de `layout` contêm um campo que parece um modelo ou código, com nome que inclui `template`, `html`, `script`, `style`, `php`, `path` ou similar, ou um valor com `<script`, `<style`, `<?php` ou `javascript:`. Essas configurações só selecionam partes registradas. **Como corrigir:** Remova o campo e implemente a marcação personalizada como uma seção em `design/`. |

## Vinculação de dados da estrutura da página

| Código | Causa e como corrigir |
| --- | --- |
| `DECLARATIVE_REGION_BINDING_FORBIDDEN`, `DECLARATIVE_BINDING_CAPABILITY_MISMATCH` | O valor de `bind` indica uma vinculação desconhecida ou incompatível com a região. **Como corrigir:** Escolha uma vinculação para a região em `docara atlas --json`. |
| `BINDING_SMART_MISMATCH`, `BINDING_PRESENTATION_FORBIDDEN` | A vinculação não pode preencher o componente ou sua visualização. **Como corrigir:** Escolha um componente e uma visualização indicados pela vinculação. |
| `BINDING_OWNED_PROP_COLLISION` | Um parâmetro preenchido pela vinculação também foi definido manualmente. **Como corrigir:** Remova-o de `props`. |

## Componentes do projeto

Os componentes do projeto ficam em `smart/<nome>/`. Para planejar a criação de um componente, use `docara scaffold smart <nome> --dry-run`.

| Código | Causa e como corrigir |
| --- | --- |
| `SMART_PROJECT_NAMESPACE_RESERVED` | Os namespaces `ui` e `docara` são reservados para componentes integrados. **Como corrigir:** Escolha outro nome em `smart.namespace`, como `project`. |
| `SMART_PROVIDER_NAMESPACE_INVALID`, `SMART_PROVIDER_NAMESPACE_REQUIRED`, `SMART_PROVIDER_NAMESPACE_NOT_OWNED`, `SMART_PROVIDER_NAMESPACE_COLLISION` | O nome do componente não começa com o namespace do projeto ou coincide com outro nome. **Como corrigir:** Nomeie o diretório `smart/<namespace>.<nome>/`, por exemplo, `smart/project.notice/`. |
| `SMART_PROVIDER_JSON_INVALID`, `SMART_MANIFEST_INVALID`, `DECLARATIVE_SMART_MANIFEST_INVALID` | O arquivo `manifest.json` ou o arquivo de visualização contém JSON inválido ou não inclui campos como o exemplo de parâmetros para o atlas. **Como corrigir:** Execute `docara validate smart <nome>` e corrija o campo indicado. |
| `SMART_PROVIDER_TEMPLATE_REQUIRED` | O diretório `template/` do componente não contém modelos `.php` ou `.blade.php`. **Como corrigir:** Adicione um modelo, como `template/default.php`. |
| `SMART_PROVIDER_ASSET_INVALID` | O caminho de um estilo ou script em `assets` de `manifest.json` não é uma string ou o arquivo não existe. **Como corrigir:** Coloque o arquivo no diretório do componente e informe o caminho como string. |
| `SMART_PROVIDER_ALIASES_INVALID` | Os nomes alternativos do componente em `extensions.docara.aliases` estão malformados. **Como corrigir:** Use um objeto como `{"outro.nome": "motivo"}` com um motivo não vazio. |
| `SMART_PROVIDER_ROOT_UNSAFE`, `SMART_PROVIDER_PATH_UNSAFE`, `SMART_PROVIDER_SYMLINK_FORBIDDEN` | O diretório do componente contém um link simbólico ou um caminho sai de `smart/`. **Como corrigir:** Substitua os links por arquivos comuns. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | Uma página ou um comando indica um componente inexistente, geralmente por erro de digitação depois de `:::`. **Como corrigir:** Use um nome de `docara list smart`. |
| `DECLARATIVE_COMPOSITE_PRESET_UNKNOWN`, `DECLARATIVE_COMPOSITE_PRESET_INVALID` | O componente composto não tem a predefinição indicada ou o nome dela não é uma string. **Como corrigir:** Use um nome de predefinição de `docara inspect smart <nome> --json`. |
| `DECLARATIVE_COMPOSITE_PROPS_INVALID`, `DECLARATIVE_COMPOSITE_MANIFEST_INVALID` | Os parâmetros do componente composto não correspondem à descrição ou a descrição está corrompida. **Como corrigir:** Confira os parâmetros em `docara inspect smart <nome> --json`. |

## Layouts e seções do projeto

Layouts, visualizações, seções e blocos personalizados ficam em `design/layouts/`, `design/views/`, `design/sections/` e `design/blocks/`.

| Código | Causa e como corrigir |
| --- | --- |
| `DESIGN_PROJECT_NAMESPACE_RESERVED` | Os namespaces `docara`, `content`, `shell` e `ui` são reservados. **Como corrigir:** Use o namespace do projeto. |
| `DESIGN_ARTIFACT_JSON_INVALID` | Um arquivo em `design/` contém JSON inválido. **Como corrigir:** Corrija a sintaxe. |
| `DESIGN_ARTIFACT_ID_INVALID`, `DESIGN_VIEW_ID_INVALID` | O nome do arquivo ou o `id` está incorreto. **Como corrigir:** Nomeie as visualizações no formato `layout.<namespace>.<nome>` ou `section.<namespace>.<nome>`. |
| `DESIGN_ARTIFACT_NAMESPACE_FORBIDDEN`, `DESIGN_NAMESPACE_COLLISION` | A descrição usa o namespace de outro projeto. **Como corrigir:** Use o namespace deste projeto. |
| `DESIGN_ARTIFACT_DUPLICATE` | Duas descrições têm o mesmo `id`. **Como corrigir:** Renomeie uma delas. |
| `DESIGN_ARTIFACT_PATH_INVALID`, `DESIGN_ARTIFACT_OUTSIDE_ROOT`, `DESIGN_PROVIDER_ROOT_INVALID`, `DESIGN_PROVIDER_ROOT_MISSING`, `DESIGN_PROVIDER_DIRECTORY_INVALID` | O diretório `design/` ou um subdiretório é um link simbólico, está ausente ou um arquivo está no subdiretório incorreto. **Como corrigir:** Use diretórios comuns em `design/layouts`, `views`, `sections` e `blocks`. |
| `DESIGN_DEFAULT_LAYOUT_INVALID` | Nenhum layout ou vários layouts foram declarados como padrão. **Como corrigir:** Deixe exatamente um layout padrão. |
| `DESIGN_LAYOUT_VIEW_INVALID`, `DESIGN_LAYOUT_REGION_CONTRACT_INVALID`, `DECLARATIVE_LAYOUT_VIEW_REGIONS_MISMATCH` | O layout aponta para uma visualização inexistente ou a visualização omite ou repete uma das regiões. **Como corrigir:** Inclua cada região do layout exatamente uma vez na visualização. |
| `DESIGN_SECTION_VIEW_INVALID`, `DESIGN_SECTION_SLOT_CONTRACT_INVALID`, `DESIGN_SECTION_REGION_CONTRACT_INVALID`, `DESIGN_SECTION_BLOCK_CONTRACT_INVALID`, `DECLARATIVE_SECTION_VIEW_SLOTS_MISMATCH` | A seção aponta para uma visualização ou bloco inexistente, seus espaços não correspondem aos da visualização ou ela não é compatível com a região. **Como corrigir:** Verifique a seção com `docara validate section <id>`. |
| `DESIGN_VIEW_TREE_INVALID`, `DECLARATIVE_VIEW_TAG_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_INVALID`, `DECLARATIVE_VIEW_UTILITY_INVALID`, `DECLARATIVE_VIEW_NODE_INVALID`, `DECLARATIVE_VIEW_TARGET_DUPLICATED` | A árvore da visualização contém uma tag ou atributo proibido, está malformada ou repete um espaço. **Como corrigir:** Consulte `docara schema view --json` e use as tags e os atributos permitidos. |
| `DECLARATIVE_DEFINITION_NOT_ALLOWED`, `DESIGN_ARTIFACT_NOT_FOUND` | A descrição indicada não está registrada. **Como corrigir:** Use um `id` de `docara list layout`, `view`, `section` ou `block`. |

## Receitas de composição

Uma receita de composição (`composition_recipe` no front matter) monta a página com partes prontas.

| Código | Causa e como corrigir |
| --- | --- |
| `COMPOSITION_RECIPE_PAGE_CONTENT_CONFLICT` | A página com receita contém texto próprio. **Como corrigir:** Mova o texto visível para as fontes da receita e mantenha no arquivo da página apenas as configurações entre `---`. |
| `COMPOSITION_RECIPE_PLAN_PARITY_FAILED`, `COMPOSITION_RECIPE_DOCUMENT_INVALID` | A receita alterou o plano da página que deveria reproduzir ou a descrição da página está incompleta. **Como corrigir:** Recompile todo o site. Se o erro persistir, informe-o. |
| `COMPOSITION_RECIPE_LOCK_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_CONFLICT` | Outra compilação está processando a receita. **Como corrigir:** Aguarde o término e tente novamente. |
| `COMPOSITION_RECIPE_SNAPSHOT_MISSING`, `COMPOSITION_RECIPE_SNAPSHOT_UNKNOWN`, `COMPOSITION_RECIPE_SNAPSHOT_INTEGRITY_FAILED`, `COMPOSITION_RECIPE_SNAPSHOT_COLLISION`, `COMPOSITION_RECIPE_HEAD_INVALID`, `COMPOSITION_RECIPE_HEAD_COLLISION`, `COMPOSITION_RECIPE_DIGEST_INVALID`, `COMPOSITION_RECIPE_PAGE_KEY_INVALID`, `COMPOSITION_RECIPE_RESULT_INVALID`, `COMPOSITION_RECIPE_ACTIVATION_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_REVISION_INVALID` | O resultado salvo da receita está corrompido, foi alterado manualmente ou não pôde ser gravado. **Como corrigir:** Exclua o diretório `.docara/composition-recipe/` na raiz do projeto e execute uma compilação completa. |

## Veja também

- [Regiões do layout](/pt-br/settings/layout-and-regions/)
- [Composição da interface](/pt-br/development/composition/)
- [Componentes Smart](/pt-br/development/smart-components/)
- [Códigos de erro](/pt-br/reference/errors/)
