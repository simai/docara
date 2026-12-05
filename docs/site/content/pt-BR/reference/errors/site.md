---
description: "Códigos de erro das configurações do site e como corrigi-los: redirecionamentos, idiomas, lang.json, busca, efeitos, página 404, endereço, tema, marca e portal."
---

# Erros nas configurações do site

Estes erros se referem a `docara.json`, `redirects.json`, `lang.json` e às configurações que se aplicam a todo o site. Consulte os campos na [referência de configurações do site](/pt-br/reference/docara-json/).

## Redirecionamentos

O campo `redirects_file` indica o arquivo de redirecionamentos, normalmente `redirects.json`. Escreva cada entrada no formato `{"from": "caminho/antigo", "to": "caminho/novo"}`, sem a `/` inicial. Consulte [Redirecionamentos](/pt-br/authoring/redirects/).

| Código | Causa e como corrigir |
| --- | --- |
| `PORTABLE_REDIRECT_SOURCE_INVALID` | O caminho em `redirects_file` é absoluto ou contém `..`. **Como corrigir:** Indique um arquivo dentro do projeto, como `redirects.json`. |
| `PORTABLE_REDIRECT_SOURCE_UNSAFE`, `PORTABLE_REDIRECT_SOURCE_READ_FAILED` | O arquivo não existe ou não pode ser lido. **Como corrigir:** Confira o nome do arquivo e as permissões de leitura. |
| `PORTABLE_REDIRECT_SOURCE_SYMLINK_FORBIDDEN` | O caminho do arquivo passa por um link simbólico. **Como corrigir:** Substitua o link pelo arquivo real. |
| `PORTABLE_REDIRECT_JSON_INVALID` | O arquivo contém JSON inválido. **Como corrigir:** Corrija a sintaxe. |
| `PORTABLE_REDIRECT_DOCUMENT_INVALID` | O arquivo não contém um objeto. **Como corrigir:** Comece com `{"schema": "docara.redirects.v1", "version": 1, "redirects": [...]}`. |
| `PORTABLE_REDIRECT_RECORD_INVALID` | Uma entrada em `redirects` não é um objeto. **Como corrigir:** Escreva cada entrada no formato `{"from": "...", "to": "..."}`. |
| `PORTABLE_REDIRECT_SOURCE_DUPLICATED` | Um endereço antigo aparece duas vezes. **Como corrigir:** Mantenha apenas uma entrada. |
| `PORTABLE_REDIRECT_CHAIN_FORBIDDEN` | O redirecionamento aponta para si mesmo ou para outro endereço que também redireciona. **Como corrigir:** Faça cada redirecionamento apontar diretamente para a página de destino. |
| `PORTABLE_REDIRECT_TARGET_NOT_FOUND` | O novo endereço não corresponde a nenhuma página do site. **Como corrigir:** Indique uma página existente, por exemplo, `pt-br/start/quick-start`. Inclua o prefixo do idioma quando houver. |
| `PORTABLE_REDIRECT_TARGET_IDENTITY_INVALID` | O novo endereço parece apontar para uma página, mas não corresponde exatamente a ela. **Como corrigir:** Copie o endereço da página do site compilado, sem a `/` inicial e final. |
| `PORTABLE_REDIRECT_PAGE_COLLISION` | Ainda existe uma página no endereço antigo. **Como corrigir:** Exclua ou renomeie a página antiga ou remova o redirecionamento. |
| `PORTABLE_REDIRECT_ASSET_COLLISION` | O endereço antigo coincide com um arquivo em `assets/` ou no conteúdo. **Como corrigir:** Escolha outro endereço ou mova o arquivo. |
| `PORTABLE_REDIRECT_PUBLICATION_FAILED`, `PORTABLE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | A compilação não conseguiu gravar a página de redirecionamento. **Como corrigir:** Confira o espaço em disco e as permissões do diretório de saída e compile novamente. |
| `PORTABLE_REDIRECT_PAGE_IDENTITY_INVALID` | Erro interno de compilação: as páginas ainda não têm endereços definitivos ao gerar os redirecionamentos. **Como corrigir:** Recompile todo o site. Se o erro persistir, informe-o no repositório do Docara. |

## Idiomas

Configure os idiomas em `locales` e os endereços em `locale_routing`. Consulte [Idiomas e roteamento](/pt-br/authoring/multilingual-site/).

| Código | Causa e como corrigir |
| --- | --- |
| `LOCALE_TAG_INVALID` | O código do idioma é inválido. **Como corrigir:** Use um código BCP 47, como `ru`, `en` ou `fr-CA`. |
| `LOCALE_REGISTRY_EMPTY` | O campo `locales` está vazio. **Como corrigir:** Adicione pelo menos um idioma. |
| `LOCALE_DEFINITION_INVALID` | A configuração do idioma não é um objeto. **Como corrigir:** Defina o idioma como um objeto com `label`, `direction` e `content_root`. |
| `LOCALE_NOT_CONFIGURED` | Uma página ou um comando usa um idioma ausente em `locales`. **Como corrigir:** Adicione o idioma a `locales` ou corrija o código. |
| `LOCALE_DUPLICATE` | O mesmo idioma aparece duas vezes com grafias diferentes, por exemplo, `en-us` e `en-US`. **Como corrigir:** Mantenha uma única chave. |
| `LOCALE_DIRECTION_INVALID` | O valor de `direction` é inválido. **Como corrigir:** Use `ltr` ou `rtl`. |
| `LOCALE_CONTENT_ROOT_INVALID` | O idioma tem `content_root` vazio. **Como corrigir:** Indique um diretório, como `content/pt-BR`. |
| `LOCALE_CONTENT_ROOT_OVERLAP` | O diretório de um idioma fica dentro do diretório de outro. **Como corrigir:** Use diretórios distintos, como `content/pt-BR` e `content/en`. |
| `LOCALE_PUBLIC_PREFIX_INVALID` | O prefixo do endereço contém caracteres inválidos. **Como corrigir:** Use letras latinas minúsculas, dígitos e hífens. |
| `LOCALE_PUBLIC_PREFIX_DUPLICATE` | Dois idiomas têm o mesmo prefixo. **Como corrigir:** Atribua um prefixo diferente a cada idioma. |
| `LOCALE_FALLBACK_INVALID` | O idioma de fallback não é uma string. **Como corrigir:** Escreva os códigos dos idiomas como strings: `["en"]`. |
| `LOCALE_FALLBACK_DUPLICATE` | O idioma de fallback aparece duas vezes. **Como corrigir:** Remova a duplicata. |
| `LOCALE_FALLBACK_NOT_CONFIGURED` | O idioma de fallback não está em `locales`. **Como corrigir:** Adicione-o a `locales` ou remova-o de `fallbacks`. |
| `LOCALE_FALLBACK_CYCLE` | Os idiomas formam um ciclo de fallback, como `ru` → `en` → `ru`. **Como corrigir:** Interrompa o ciclo deixando `fallbacks` vazio em um dos idiomas. |
| `DEFAULT_LOCALE_NOT_CONFIGURED` | O valor de `default_locale` não consta em `locales`. **Como corrigir:** Adicione o idioma a `locales` ou corrija `default_locale`. |
| `DEFAULT_LOCALE_NOT_PUBLISHED` | O idioma padrão tem `state` diferente de `published`. **Como corrigir:** Publique o idioma padrão ou torne padrão um idioma publicado. |
| `AUTHORING_LOCALE_NOT_CONFIGURED` | O valor de `authoring_locale` não consta em `locales`. **Como corrigir:** Adicione o idioma a `locales` ou corrija `authoring_locale`. |
| `LOCALE_STATE_INVALID` | O `state` de um idioma não é `planned`, `in_progress` nem `published`. **Como corrigir:** Use um desses valores. |
| `DEFAULT_LOCALE_MUST_BE_UNPREFIXED` | Com `strategy: default_unprefixed`, o idioma padrão tem um prefixo. Quando `public_prefix` é omitido, o código do idioma vira o prefixo. **Como corrigir:** Defina `"public_prefix": ""` para o idioma padrão. |
| `DEFAULT_LOCALE_ROOT_COLLISION` | Com `root: default_locale`, o idioma padrão não abre na raiz. **Como corrigir:** Defina `"public_prefix": ""` para o idioma padrão ou use `root: redirect`. |
| `LOCALE_PREFIX_REQUIRED` | Com `strategy: prefixed`, um idioma está sem prefixo. **Como corrigir:** Defina `public_prefix` para cada idioma. |
| `LOCALE_ROOT_REDIRECT_REQUIRED` | Com `strategy: prefixed`, faltou configurar `root: redirect`. **Como corrigir:** Use `"root": "redirect"`. |
| `LOCALE_ROOT_REDIRECT_TARGET_INVALID` | Com `root: redirect`, o idioma padrão tem prefixo vazio. **Como corrigir:** Atribua um prefixo ao idioma padrão. |
| `LOCALE_ROUTING_INVALID`, `LOCALE_ROUTING_STRATEGY_INVALID`, `LOCALE_ROOT_ROUTE_INVALID` | O valor de `locale_routing` não é um objeto ou contém um valor desconhecido. **Como corrigir:** Compare os campos com as [configurações do site](/pt-br/reference/docara-json/#idiomas-e-traduções). |
| `LEGACY_LOCALE_REDIRECT_COLLISION` | Uma página ocupa o endereço antigo sem prefixo que deveria redirecionar. **Como corrigir:** Renomeie a página ou desative `legacy_unprefixed_redirects`. |
| `LEGACY_UNPREFIXED_REDIRECTS_REQUIRE_PREFIXED_ROUTING` | A opção `legacy_unprefixed_redirects: true` está ativa sem `strategy: prefixed`. **Como corrigir:** Use esses redirecionamentos somente com `prefixed` ou remova o campo. |
| `LOCALE_MISSING_PAGE_POLICY_INVALID` | O valor de `locales.missing_page_policy` não é `skip`, `error`, `redirect` nem `source`. **Como corrigir:** Use um desses valores. |
| `LOCALE_PAGE_MISSING` | Falta a página em um idioma e `missing_page_policy` está definido como `error`. A mensagem mostra o caminho esperado. **Como corrigir:** Crie a página nesse caminho ou use `missing_page_policy: skip`. |
| `PAGE_OUTSIDE_LOCALE_CONTENT_ROOTS` | A página está fora dos diretórios de todos os idiomas. **Como corrigir:** Mova-a para o diretório do idioma. |
| `PAGE_LOCALE_CONTENT_ROOT_MISMATCH` | O campo `locale` nas configurações da página ou seção diverge do idioma do diretório. **Como corrigir:** Remova ou corrija `locale`. |
| `PORTABLE_LOCALE_CONTENT_EMPTY` | O diretório do idioma não contém nenhuma página Markdown. **Como corrigir:** Adicione páginas ou remova o idioma de `locales`. |
| `LOCALE_CANONICAL_URL_MISMATCH` | O endereço da página não pertence ao idioma dela. Geralmente a causa é outro erro na configuração de idiomas. **Como corrigir:** Confira `public_prefix` e `content_root` dos idiomas. |
| `LOCALE_REDIRECT_OUTPUT_DUPLICATE`, `LOCALE_REDIRECT_PUBLICATION_FAILED`, `LOCALE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | A compilação não gravou os redirecionamentos entre idiomas porque dois redirecionamentos ocupam o mesmo endereço ou houve falha de gravação. **Como corrigir:** Confira se os endereços dos idiomas se sobrepõem aos das páginas e compile novamente. |

## Textos da interface (`lang.json`)

Consulte a lista de textos e seus valores padrão em [Textos compartilhados do idioma](/pt-br/reference/lang-json/#todos-os-textos-da-interface).

| Código | Causa e como corrigir |
| --- | --- |
| `MESSAGE_NOT_FOUND` | Uma string obrigatória não consta no `lang.json` do idioma nem dos idiomas de fallback. A mensagem indica a chave, por exemplo, `search.placeholder`. **Como corrigir:** Adicione a string a `lang.json` ou inclua em `fallbacks` um idioma que a forneça. |
| `MESSAGE_ID_INVALID`, `MESSAGE_PARAMETER_INVALID` | Erro interno ao solicitar uma string. **Como corrigir:** Informe o erro no repositório do Docara. |
| `CONTENT_LANGUAGE_INVALID` | O conteúdo de `lang.json` é JSON inválido ou não é um objeto. **Como corrigir:** Corrija a sintaxe. |
| `CONTENT_LANGUAGE_SOURCE_INVALID` | O arquivo `lang.json` é um link simbólico ou está fora do diretório do idioma. **Como corrigir:** Coloque um arquivo real em `content/<idioma>/lang.json`. |
| `TARGET_LANG_NAMESPACE_FORBIDDEN` | O arquivo `lang.json` contém um grupo desconhecido, como `pages`. **Como corrigir:** Mantenha apenas os grupos listados em [Textos compartilhados do idioma](/pt-br/reference/lang-json/). |
| `TARGET_LANG_VALUE_INVALID` | A string está vazia, excede 280 caracteres, ocupa várias linhas ou contém HTML. **Como corrigir:** Encurte o texto e remova as tags. |
| `READER_PREFERENCES_COPY_MISSING` | Falta o rótulo de uma opção no painel do leitor. **Como corrigir:** Adicione os textos do grupo `reader` a `lang.json` ou configure um idioma de fallback. |

## Traduções

Os comandos `docara translations` e a compilação emitem estes códigos quando `translation_tracking` está ativo.

| Código | Causa e como corrigir |
| --- | --- |
| `TRANSLATION_TRACKING_DISABLED` | O acompanhamento de traduções está desativado. **Como corrigir:** Ative `translation_tracking.enabled` em `docara.json`. |
| `TRANSLATION_CONFIG_INVALID` | O arquivo `docara.json` contém JSON ilegível. **Como corrigir:** Corrija a sintaxe. |
| `TRANSLATION_PROJECT_ROOT_INVALID` | O comando foi executado fora do diretório do projeto ou o diretório é um link simbólico. **Como corrigir:** Execute o comando no diretório do site. |
| `TRANSLATION_KIND_INVALID` | O valor de `--kind` é inválido. **Como corrigir:** Use `--kind=page` ou `--kind=lang`. |
| `TRANSLATION_STATUS_FILTER_INVALID` | O filtro especifica um status desconhecido. **Como corrigir:** Use os valores exibidos por `docara translations status`. |
| `TRANSLATION_TARGET_LOCALE_INVALID` | O idioma de destino é igual ao de origem. **Como corrigir:** Escolha outro idioma. |
| `TRANSLATION_SOURCE_LOCALE_CONFLICT` | `translation_tracking.source_locale` e `authoring_locale` indicam idiomas diferentes. **Como corrigir:** Informe nos dois campos o idioma em que as páginas são escritas. |
| `TRANSLATION_REVIEW_INVALID` | O nível de revisão deve ser `ai_verified` ou `human_reviewed`. **Como corrigir:** Use um desses dois valores. |
| `TRANSLATION_ACCEPT_SELECTION_REQUIRED` | O comando não informa quais traduções aceitar. **Como corrigir:** Indique as chaves, um prefixo de chave ou um status. |
| `TRANSLATION_ACCEPT_SELECTION_EMPTY` | A seleção não contém traduções pendentes de revisão ou desatualizadas. **Como corrigir:** Confira a seleção. As traduções podem já ter sido aceitas. |
| `TRANSLATION_ACCEPT_TARGET_INVALID` | A chave não identifica uma tradução ou é ambígua. **Como corrigir:** Confira a chave no relatório de `docara translations status`. |
| `TRANSLATION_EXCLUSION_REASON_REQUIRED` | Falta o motivo da exclusão de uma tradução. **Como corrigir:** Informe o motivo. |
| `TRANSLATION_LOCK_PATH_INVALID` | O valor de `translation_tracking.lock_file` não é um nome de arquivo na raiz do projeto. **Como corrigir:** Indique um nome de arquivo, como `translations.lock.json`. |
| `TRANSLATION_LOCK_INVALID` | O arquivo das traduções aceitas está corrompido. **Como corrigir:** Restaure-o a partir do controle de versão. |
| `TRANSLATION_LOCK_SOURCE_LOCALE_MISMATCH` | O idioma de origem registrado no arquivo de traduções aceitas diverge de `docara.json`. **Como corrigir:** Restaure o valor anterior de `source_locale` ou aceite as traduções novamente. |
| `TRANSLATION_LANG_INVALID`, `TRANSLATION_PAGE_SOURCE_INVALID` | O arquivo `lang.json` ou a página não pode ser lido como UTF-8 ou está fora do projeto. **Como corrigir:** Salve o arquivo em UTF-8 dentro do diretório do idioma. |
| `TRANSLATION_GENERATED_REGION_INVALID` | Os marcadores de conteúdo gerado não formam um par ou estão aninhados. **Como corrigir:** Use pares de `<!-- docara:generated -->` e `<!-- /docara:generated -->`, com um marcador por linha. |
| `TRANSLATION_PLAN_ID_INVALID`, `TRANSLATION_PLAN_INVALID`, `TRANSLATION_PLAN_HASH_MISMATCH` | O identificador do plano diverge do retornado por `--dry-run` ou o plano foi alterado. **Como corrigir:** Execute `--dry-run` novamente e aplique o identificador retornado. |
| `TRANSLATION_PLAN_STALE` | Os arquivos mudaram após `--dry-run`. **Como corrigir:** Execute `--dry-run` novamente. |
| `TRANSLATION_PLAN_PATH_UNSAFE`, `TRANSLATION_PLAN_WRITE_FAILED`, `TRANSLATION_WRITE_FAILED` | O comando não conseguiu gravar o arquivo porque o diretório é um link simbólico ou faltam permissões. **Como corrigir:** Confira as permissões do diretório do projeto e de `.docara/`. |
| `TRANSLATION_WRITE_COLLISION` | O arquivo de tradução já existe. **Como corrigir:** Renomeie ou exclua o arquivo existente. |
| `TRANSLATION_GATE_REPORT_INVALID` | O modo `publish-current` está ativo sem o relatório de traduções. **Como corrigir:** Ative `translation_tracking.enabled`. |
| `TRANSLATION_DUPLICATE_KEY_BLOCKS_PUBLICATION` | Várias páginas do mesmo idioma compartilham um `translation_key`. **Como corrigir:** Atribua uma chave própria a cada página. |

## Adicionar um idioma com `locale add`

O comando `docara locale add` emite estes códigos. Em caso de erro, ele não grava alterações. Consulte [Site multilíngue](/pt-br/authoring/multilingual-site/).

| Código | Causa e como corrigir |
| --- | --- |
| `LOCALE_ACTION_INVALID` | A ação do comando é desconhecida. **Como corrigir:** Use `docara locale add <código>`. |
| `LOCALE_ADD_CODE_INVALID` | O código não é uma tag BCP 47 com um idioma de duas ou três letras. Exemplos inválidos incluem `english` e `en_US`. **Como corrigir:** Use um código como `en`, `de`, `pt-BR` ou `zh-Hans`. |
| `LOCALE_ADD_EXISTS` | O idioma já consta em `locales`, possivelmente com outra capitalização (`EN` e `en`). **Como corrigir:** Traduza as páginas desse idioma. Para torná-lo o idioma padrão, altere `default_locale` manualmente. |
| `LOCALE_ADD_SITE_INVALID` | A validação de `docara.json` falhou. A mensagem inclui o código do erro original. **Como corrigir:** Corrija o arquivo até que `docara validate project` passe e repita o comando. |
| `LOCALE_ADD_PORTAL_SINGLE_LOCALE` | O site é compilado para um portal (`portal`), que publica um único idioma. **Como corrigir:** Crie um site separado para o outro idioma. |
| `LOCALE_ADD_CONTENT_LAYOUT_UNSUPPORTED` | As páginas do idioma padrão ficam diretamente em `content/`, sem espaço para um diretório paralelo do novo idioma. **Como corrigir:** Mova as páginas para `content/<idioma>/`, por exemplo, `content/pt-BR/`, indique o diretório em `content_root` e repita o comando. |
| `LOCALE_ADD_CONTENT_ROOT_UNSAFE` | Há um arquivo ou link simbólico no lugar do diretório do novo idioma ou do respectivo `lang.json`. **Como corrigir:** Substitua o item por um diretório comum ou remova-o e repita o comando. |
| `LOCALE_ADD_DIRECTION_INVALID` | O valor de `--direction` deve ser `ltr` ou `rtl`. **Como corrigir:** Use `--direction=ltr` ou `--direction=rtl`. |
| `LOCALE_ADD_ROUTE_COLLISION` | Uma página do idioma padrão sem prefixo tem um endereço que começa com o prefixo do novo idioma, por exemplo, `/en/`. **Como corrigir:** Renomeie ou mova a página e repita o comando. |
| `LOCALE_DEFAULT_HOME_MISSING` | Com `--default`, o novo idioma não tem uma página inicial publicada. O arquivo `content/<código>/index.md` está ausente ou é um rascunho. **Como corrigir:** Traduza primeiro a página inicial ou adicione o idioma sem `--default`. |
| `LOCALE_DEFAULT_REDIRECTS_INVALID` | O arquivo de redirecionamentos não pode ser lido como uma lista `docara.redirects.v1` ou não é um arquivo comum. **Como corrigir:** Corrija o arquivo e repita o comando. |
| `LOCALE_DEFAULT_REDIRECT_CONFLICT` | O endereço antigo da página já redireciona para outra página. **Como corrigir:** Remova ou corrija o redirecionamento indicado e repita o comando. |
| `LOCALE_ADD_CHANGED_DURING_WRITE` | Outro programa alterou o arquivo durante a gravação. As alterações foram revertidas. **Como corrigir:** Repita o comando. |
| `LOCALE_ADD_WRITE_FAILED` | Não foi possível gravar um arquivo ou criar um diretório, por exemplo, por falta de permissões ou porque o diretório do arquivo de redirecionamentos não existe. As alterações foram revertidas. **Como corrigir:** Confira as permissões e o caminho indicado e repita o comando. |
| `LOCALE_ADD_TRACKING_DISABLED` | Aviso: `translation_tracking` está desativado, portanto o relatório de traduções não mostrará o novo idioma. **Como corrigir:** Ative `translation_tracking.enabled`. |
| `LOCALE_ADD_PAGES_MISSING` | Aviso: com `missing_page_policy: "error"`, a compilação falha enquanto faltarem páginas no novo idioma. **Como corrigir:** Traduza as páginas ou use `"skip"` durante a tradução. |

## Busca

| Código | Causa e como corrigir |
| --- | --- |
| `SEARCH_INDEX_LOCALE_EMPTY` | A busca está ativa, mas todas as páginas desse idioma estão excluídas do índice. **Como corrigir:** Ative `search.indexed` em pelo menos uma página ou desative a busca no idioma. |
| `SEARCH_DOCUMENT_OUTSIDE_BASE` | O endereço da página está fora de `base_url`. **Como corrigir:** Confira `base_url` e o `slug` da página. |
| `SEARCH_TEXT_INVALID_UTF8`, `SEARCH_TEXT_PARSE_FAILED` | Não foi possível processar o texto da página para a busca. **Como corrigir:** Salve a página em UTF-8 e corrija a marcação perto do ponto indicado. |
| `SEARCH_RUNTIME_MISSING`, `SEARCH_RUNTIME_INVALID_UTF8` | Um arquivo de busca do pacote Docara está ausente ou corrompido. **Como corrigir:** Reinstale o Docara com `composer install`. |
| `SEARCH_COMPONENT_CALL_INVALID` | Os dados internos do componente para a busca estão corrompidos. **Como corrigir:** Informe o erro no repositório do Docara. |

## Efeitos de fundo

Configure os efeitos no campo `effects` de `docara.json` e no parâmetro `effect` do bloco [hero](/pt-br/components/layout/hero/).

| Código | Causa e como corrigir |
| --- | --- |
| `EFFECTS_INVALID` | O valor de `effects` não é um objeto. **Como corrigir:** Use `"effects": {"catalogue": "https://.../"}`. |
| `EFFECTS_CATALOGUE_INVALID` | O endereço do catálogo não começa com `https://`, não termina em `/` ou não está fixado a um commit. **Como corrigir:** Use um endereço como `https://cdn.jsdelivr.net/gh/simai/ui-effects@<commit>/`. |
| `EFFECTS_CATALOGUE_REQUIRED` | A página usa um efeito, mas `effects.catalogue` está ausente. **Como corrigir:** Adicione `effects.catalogue` a `docara.json`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | O endereço do efeito está fora do catálogo indicado em `effects.catalogue`. **Como corrigir:** Use apenas efeitos do catálogo configurado. |
| `EFFECTS_INDEX_INVALID` | O valor de `effects.index` não é um caminho relativo para um arquivo `.json`. **Como corrigir:** Use um caminho como `catalogue/index.json`. |
| `EFFECTS_INDEX_SHA256_INVALID` | O valor de `effects.index_sha256` deve conter 64 dígitos hexadecimais minúsculos. **Como corrigir:** Copie o hash SHA-256 completo do arquivo. |
| `EFFECTS_BOOT_INVALID` | O script de inicialização dos efeitos mudou após a compilação. **Como corrigir:** Recompile o site e preserve os arquivos no diretório de saída. |

Consulte os códigos dos parâmetros do efeito no próprio bloco em [Hero](/pt-br/reference/errors/content/#hero).

## Página 404

O Docara cria `404.html` na raiz do site, a menos que `not_found.enabled` seja `false`. O texto vem de `404.md` no idioma padrão ou das strings `error.not_found.*` em `lang.json`.

| Código | Causa e como corrigir |
| --- | --- |
| `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` | Uma compilação para portal define `not_found.enabled: true`. O portal controla a página 404. **Como corrigir:** Remova `not_found` de `docara.json`. |
| `PORTAL_FILE_COLLISION` | A compilação para portal publica um arquivo controlado pelo portal: `404.html`, `robots.txt`, `sitemap.xml`, `CNAME` ou `.nojekyll`. **Como corrigir:** Remova o arquivo do conteúdo. |

## Endereço do site e `llms.txt`

| Código | Causa e como corrigir |
| --- | --- |
| `SITE_URL_INVALID` | O valor de `site_url` não é um endereço `http(s)://` completo ou contém `?`, `#`, nome de usuário ou `..`. **Como corrigir:** Use um endereço como `https://example.com/docs/`. |
| `SITE_URL_BASE_MISMATCH` | O caminho de `site_url` diverge de `base_url`. **Como corrigir:** Derive ambos do mesmo endereço de publicação. |
| `DISCOVERY_FILE_COLLISION` | O conteúdo já publica `sitemap.xml`, `robots.txt` ou `llms.txt`. **Como corrigir:** Remova seu arquivo ou retire `site_url`. |
| `DISCOVERY_AI_CRAWLERS_INVALID` | O valor de `discovery.ai_crawlers` deve ser `allow` ou `deny`. **Como corrigir:** Use `allow` para permitir que rastreadores de IA coletem texto ou `deny` para bloquear o acesso deles. |
| `DISCOVERY_LINK_INVALID` | O caminho em `discovery.llms_links` é inseguro. **Como corrigir:** Indique um caminho relativo a `base_url` sem `..`. |
| `DISCOVERY_URL_OUTSIDE_BASE` | Um endereço gerado em `llms.txt` fica fora de `base_url`. **Como corrigir:** Confira `base_url`, `site_url` e os caminhos dos links. |

## Tema e marca

| Código | Causa e como corrigir |
| --- | --- |
| `THEME_INVALID` | O valor de `theme` não é um objeto com `color`. **Como corrigir:** Use `"theme": {"color": "#0a7d4f"}`. |
| `THEME_COLOR_INVALID` | A cor não segue o formato `#rgb` ou `#rrggbb`. **Como corrigir:** Informe um código hexadecimal. O campo não aceita nomes de cores. |
| `THEME_CHOICES_INVALID` | A lista `theme.choices` está vazia ou tem mais de 8 opções. Também ocorre quando falta `id`, `color` ou `title`, ou quando um `id` se repete, é igual a `site` ou contém outros caracteres além de letras latinas minúsculas, dígitos e hífens. **Como corrigir:** Siga o modelo `{"id": "forest", "color": "#2e7d32", "title": "Floresta"}`. |
| `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` | O valor de `hue` está fora de 0–360 ou o de `chroma` está fora de 0–150. **Como corrigir:** Use um inteiro no intervalo ou remova o campo. |
| `THEME_FRAMEWORK_UNSUPPORTED` | A versão fixada do SIMAI Framework não gera paletas. **Como corrigir:** Atualize `simai-framework.lock.json` para uma versão com o gerador de temas ou remova `theme`. |
| `THEME_PALETTE_FAILED`, `THEME_PALETTE_RESULT_INVALID`, `THEME_PALETTE_RUNTIME_UNAVAILABLE` | O gerador de paletas não iniciou ou retornou um resultado inesperado. **Como corrigir:** Verifique se o processo de compilação tem acesso ao Node.js e compile novamente. |
| `BRANDING_CREDIT_SITE_ONLY` | O campo `branding.credit` aparece em `section.json` ou `<page>.page.json`. **Como corrigir:** Mova-o para `docara.json`. |
| `BRAND_ASSET_NOT_FOUND` | O arquivo do logotipo, ícone ou imagem para redes sociais não foi encontrado. **Como corrigir:** Confira o caminho relativo à raiz do projeto. |
| `BRAND_ASSET_PATH_INVALID`, `BRAND_ASSET_SYMLINK_FORBIDDEN` | O caminho é inseguro ou passa por um link simbólico. **Como corrigir:** Coloque o arquivo dentro do projeto e informe um caminho relativo. |
| `BRAND_ASSET_TYPE_FORBIDDEN` | O formato do arquivo não é compatível. **Como corrigir:** Use SVG, PNG, JPEG, WebP ou ICO. |
| `BRAND_SHARE_IMAGE_TYPE_FORBIDDEN` | A imagem para redes sociais não está em PNG, JPEG ou WebP. **Como corrigir:** Salve-a em um desses formatos. |
| `BRAND_ASSET_TOO_LARGE` | O arquivo excede 2 MB. **Como corrigir:** Reduza o tamanho do arquivo. |
| `BRAND_DARK_LOGO_REQUIRES_LOGO` | A configuração inclui `logo_dark` sem `logo`. **Como corrigir:** Adicione o logotipo principal em `logo`. |
| `BRAND_ASSET_READ_FAILED`, `BRAND_ASSET_PUBLICATION_FAILED` | Não foi possível ler o arquivo ou copiá-lo para a saída. **Como corrigir:** Confira as permissões do arquivo e o espaço em disco. |

## Menu do cabeçalho e painel do leitor

| Código | Causa e como corrigir |
| --- | --- |
| `DECLARATIVE_HEADER_NAVIGATION_ITEMS_REQUIRED` | A configuração contém `header_navigation.enabled: true` sem `items`. **Como corrigir:** Adicione links a `items` ou desative o menu. |
| `DECLARATIVE_HEADER_NAVIGATION_LIMIT_EXCEEDED` | O menu contém mais de oito links. **Como corrigir:** Mantenha no máximo oito. |
| `DECLARATIVE_HEADER_NAVIGATION_INVALID` | Um link está malformado ou há um `id` duplicado. **Como corrigir:** Confira `id`, `label` e `href` de cada link. |
| `READER_PREFERENCES_FIELD_UNKNOWN`, `READER_PREFERENCES_FIELD_INVALID` | Uma opção do painel do leitor é desconhecida. **Como corrigir:** Use `appearance.theme`, `appearance.font_size` ou `appearance.content_width`. |
| `READER_PREFERENCES_FIELD_DUPLICATE`, `READER_PREFERENCES_GROUP_DUPLICATE` | Uma opção ou um grupo aparece duas vezes. **Como corrigir:** Remova a duplicata. |
| `READER_PREFERENCES_FIELD_GROUP_MISMATCH` | Uma opção está no grupo errado. **Como corrigir:** Mova-a para o grupo `appearance`. |
| `READER_PREFERENCES_FIELD_HIDDEN_CONFLICT` | Uma opção aparece em um grupo e em `hidden_fields`. **Como corrigir:** Mantenha-a em apenas um lugar. |
| `READER_PREFERENCES_GROUP_INVALID`, `READER_PREFERENCES_HIDDEN_FIELDS_INVALID`, `READER_PREFERENCES_VIEW_INVALID` | Um grupo, a lista de opções ocultas ou `view` está malformado. **Como corrigir:** Compare `reader_preferences` com as [configurações do site](/pt-br/reference/docara-json/#menu-leitura-e-busca). |
| `READER_PREFERENCES_AUTHORED_VALUE_INVALID` | O valor padrão de uma preferência do leitor não é permitido. **Como corrigir:** Escolha um dos valores aceitos pela opção. |

## Compilação para portal

Consulte [Compilação para portal](/pt-br/build/portal/).

| Código | Causa e como corrigir |
| --- | --- |
| `PORTAL_INVALID` | O valor de `portal` não é um objeto. **Como corrigir:** Defina `portal` como um objeto com `product` e `home_url`. |
| `PORTAL_PRODUCT_INVALID` | O valor de `portal.product` é inválido. **Como corrigir:** Comece com uma letra e use apenas letras latinas minúsculas, dígitos e hífens. |
| `PORTAL_HOME_URL_INVALID`, `PORTAL_HOME_INVALID` | O valor de `home_url` não é um endereço `https://` ou contém `?` ou `#`. **Como corrigir:** Use um endereço como `https://simai.io/ru/`. |
| `PORTAL_HOME_LABEL_INVALID` | O valor de `home_label` está vazio ou excede 80 caracteres. **Como corrigir:** Use um rótulo curto. |
| `PORTAL_SITE_URL_REQUIRED` | Falta `site_url`. **Como corrigir:** Indique o endereço completo do site no portal. |
| `PORTAL_SINGLE_LOCALE_REQUIRED` | A compilação para portal contém mais de um idioma. **Como corrigir:** Compile cada idioma separadamente. |
| `PORTAL_UNPREFIXED_ROUTING_REQUIRED` | O valor de `locale_routing.strategy` difere de `default_unprefixed`. **Como corrigir:** Use `default_unprefixed`, pois o caminho do portal já inclui o idioma. |
| `PORTAL_PROFILE_MISSING`, `PORTAL_SITE_MISSING` | O comando `docara portal-artifact` foi executado para um site sem `portal` ou sem `docara.json`. **Como corrigir:** Execute-o no diretório de um site com `portal` configurado. |
| `PORTAL_BUILD_MISSING`, `PORTAL_INDEX_MISSING` | O diretório de saída não existe ou não contém `index.html`. **Como corrigir:** Execute primeiro `docara build`. |
| `PORTAL_BUILD_LINK`, `PORTAL_BUILD_UNREADABLE`, `PORTAL_PATH_TOO_LONG` | A saída contém um link simbólico, um arquivo ilegível ou um nome longo demais. **Como corrigir:** Encurte os caminhos longos e recompile o site. |
| `PORTAL_PAGE_INVALID`, `PORTAL_FRAMEWORK_PAIR_MISSING` | Uma página da saída não corresponde ao que o Docara gera para esse portal. **Como corrigir:** Recompile o site e preserve os arquivos gerados. |
| `PORTAL_OUTPUT_INVALID`, `PORTAL_RELEASE_INVALID`, `PORTAL_DOCARA_VERSION_MISSING` | Não foi possível criar o arquivo compactado ou a instalação do Docara está corrompida. **Como corrigir:** Confira o diretório de destino do arquivo e reinstale o Docara. |
