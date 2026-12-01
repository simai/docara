---
description: "Códigos de erro de compilação, com causas e correções: raiz do projeto, caminhos, camadas de configuração, compilação de uma página, arquivos gerados e diretório de saída."
tags: [erro, compilação, build, page, caminho, diretório-de-saída]
---

# Erros de compilação

Estes erros ocorrem quando o Docara lê o projeto e grava a saída com `build`, `serve` ou a recompilação de uma página com `build --page`. Para erros no texto, consulte [Erros de páginas e Markdown](/pt-br/reference/errors/content/).

## Raiz do projeto e caminhos

A raiz do projeto é o diretório que contém `docara.json`. Todos os caminhos da configuração são relativos a esse diretório.

| Código | Causa e como corrigir |
| --- | --- |
| `ROOT_NOT_FOUND`, `PORTABLE_ROOT_INVALID` | Pasta do projeto não existe ou não pode ser lida. **Como corrigir:** Execute o comando na pasta com `docara.json` ou especifique o caminho para ela. |
| `ROOT_PATH_INVALID` | O caminho do projeto está vazio ou contém `..`. **Como corrigir:** Informe o caminho do diretório do projeto sem subir para um diretório superior. |
| `ABSOLUTE_PATH_FORBIDDEN` | A configuração contém um caminho absoluto, como `/Users/…/content`. **Como corrigir:** Use um caminho relativo à raiz do projeto, como `content/pt-BR`. |
| `RELATIVE_PATH_INVALID` | Um caminho da configuração está vazio ou contém uma barra invertida `\`. **Como corrigir:** Use `/` como separador, por exemplo, `content/pt-BR`. |
| `PORTABLE_FILE_READ_FAILED` | O arquivo da página não é lido. **Como corrigir:** Verifique se o arquivo existe e está acessível para leitura. |

## Camadas de configuração

As configurações combinam os valores de `docara.json`, `section.json` e `<página>.page.json`. Consulte como redefinir um ramo em [Site, seção e página](/pt-br/settings/levels-and-inheritance/#ordem-de-herança).

| Código | Causa e como corrigir |
| --- | --- |
| `CONFIGURATION_ROOT_INVALID` | O arquivo de configuração contém um array, uma string ou outro valor que não é um objeto JSON. **Como corrigir:** Comece o arquivo com `{` e termine com `}`. |
| `RESET_DIRECTIVE_INVALID` | O valor de `$reset` difere de `true` ou há outras chaves além de `$value`. **Como corrigir:** Use `{"$reset": true}` ou `{"$reset": true, "$value": {…}}`, sem outras chaves. |

## Recompilação de uma página

`docara build --page /pt-br/secao/pagina/` recompila uma página sobre uma compilação completa existente. Se a compilação completa estiver desatualizada ou houver alterações afetando outras páginas, o processo é interrompido para não deixar o site em estado parcialmente obsoleto.

| Código | Causa e como corrigir |
| --- | --- |
| `PORTABLE_PAGE_SELECTOR_INVALID` | O endereço da página não está no formato de endereço público. **Como corrigir:** Use `/` no início e no fim, por exemplo, `/pt-br/components/inline/badge/`. |
| `PORTABLE_PAGE_NOT_FOUND` | Na última compilação completa não há a página com esse endereço — por exemplo, a página foi apenas adicionada ou renomeada. **Como corrigir:** Execute uma compilação completa. |
| `PORTABLE_INCREMENTAL_BUILD_PURPOSE_CHANGED` | A compilação existente foi gerada para outro ambiente. **Como corrigir:** Faça uma compilação completa para o ambiente desejado antes de recompilar páginas individuais. |
| `PORTABLE_INCREMENTAL_ENGINE_CHANGED` | Após a compilação completa, atualizaram-se o Docara ou suas dependências. **Como corrigir:** Realize a compilação completa. |
| `PORTABLE_INCREMENTAL_THEME_CHANGED` | O tema do site mudou após a compilação completa. **Como corrigir:** Faça uma compilação completa. |
| `PORTABLE_INCREMENTAL_EXAMPLE_CHANGED` | Um exemplo compartilhado de `examples/` mudou e pode ser usado em outras páginas. **Como corrigir:** Faça uma compilação completa. |
| `PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE`, `PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID` | Na compilação final não há informações completas sobre as páginas ou a página alterou seu endereço. **Como corrigir:** Execute uma compilação completa. |
| `PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID`, `PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID`, `PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID`, `PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID`, `PORTABLE_INCREMENTAL_FRAMEWORK_ASSET_BASE_INVALID`, `PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID`, `PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID` | Os dados compartilhados do catálogo de componentes, dos links de entrada, da busca ou dos exemplos estão ausentes ou corrompidos na saída. Geralmente a compilação foi interrompida ou gerada com uma versão anterior. **Como corrigir:** Faça uma compilação completa. |
| `PORTABLE_INCREMENTAL_BASE_COPY_FAILED` | Não foi possível copiar a compilação existente para um diretório temporário. **Como corrigir:** Confira o espaço em disco e as permissões do diretório de saída e tente novamente. |

## Arquivos e endereços no resultado

| Código | Causa e como corrigir |
| --- | --- |
| `PORTABLE_ASSET_OUTPUT_COLLISION` | Um arquivo de conteúdo ocupa o mesmo endereço que um arquivo interno do Docara ou uma página, por exemplo, em `_docara/`. **Como corrigir:** Renomeie o arquivo ou mova-o para `assets/`. |
| `PORTABLE_ASSET_SOURCE_COLLISION` | Arquivo da pasta raiz `assets/`, a que a página faz referência, e outro arquivo da pasta de idioma recebem o mesmo endereço, mas diferem no conteúdo. **Como corrigir:** Renomeie um dos arquivos. |
| `PORTABLE_LOCAL_ASSET_RECEIPT_UNSAFE` | Arquivo do `/assets/`, a que a página se refere, não existe, ou é um link simbólico ou rígido. **Como corrigir:** Coloque em `assets/` um arquivo normal e recompile o site. |
| `PORTABLE_BUILD_LOCALE_MISMATCH` | A página pertence ao diretório de um idioma, mas a compilação usa outro. **Como corrigir:** Confira o `content_root` de cada idioma em `docara.json` e coloque a página no diretório correto. |

## Gravação e substituição do diretório de compilação

Docara compila o site em uma pasta temporária e substitui o resultado antigo, apenas quando a nova compilação estiver pronta. Se a substituição falhar, a compilação anterior é retornada ao lugar.

| Código | Causa e como corrigir |
| --- | --- |
| `DESTINATION_OUTSIDE_SITE_FORBIDDEN` | O diretório de saída está fora do projeto ou seu nome não segue `build` ou `build_*`. **Como corrigir:** Compile em `build_<ambiente>` dentro do projeto. |
| `DESTINATION_SYMLINK_FORBIDDEN` | O diretório de saída é um link simbólico. **Como corrigir:** Substitua o link por um diretório comum. Para publicar em outro local, copie a saída já compilada. |
| `DESTINATION_INPUT_OVERLAP_FORBIDDEN` | O diretório de saída coincide com um dos diretórios de origem ou fica dentro dele, por exemplo, em `content/`. **Como corrigir:** Escolha um diretório `build_<ambiente>` separado. |
| `DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN` | O diretório de saída ou o diretório dos recibos é um link simbólico. **Como corrigir:** Substitua o link por um diretório comum. Para publicar em outro local, copie a saída já compilada. |
| `DESTINATION_ROLLBACK_PREPARE_FAILED`, `DESTINATION_PROMOTION_FAILED` | A nova compilação não pôde ser instalada no lugar da antiga; a compilação antiga foi restaurada. **Como corrigir:** Verifique os permissões do diretório e feche os programas que estão mantendo seus arquivos, em seguida, repita. |
| `DESTINATION_PROMOTION_AND_RESTORE_FAILED` | Não foi possível instalar a nova compilação nem restaurar a anterior. **Como corrigir:** Execute uma compilação completa antes de publicar o diretório de saída. |
| `DESTINATION_ROLLBACK_CLEANUP_FAILED` | Compilação pronta, mas falhou ao remover a cópia temporária da compilação anterior. **Como corrigir:** Remova manualmente o diretório `<diretorio-de-saida>.docara-rollback` ou `<diretorio-de-saida>.docara.rollback` ao lado do diretório de compilação. |
| `DESTINATION_CANDIDATE_INVALID` | O diretório temporário da nova compilação desapareceu ou não contém recibos. **Como corrigir:** Repita a compilação. Execute apenas uma compilação do projeto por vez. |
| `PORTABLE_BUILD_IN_PROGRESS` | Na mesma pasta de compilação, há outra compilação em andamento: por exemplo, `serve` e `build` estão sendo executados simultaneamente. A segunda compilação para imediatamente e não realiza nenhuma alteração. **Como corrigir:** Aguarde o fim da primeira compilação e inicie a segunda novamente. O arquivo `<diretorio-de-saida>.docara-lock` ao lado da pasta de compilação não deve ser removido. |
| `PORTABLE_BUILD_LOCK_FAILED` | Não foi possível abrir o arquivo `<diretorio-de-saida>.docara-lock`, que indica a compilação em andamento. **Como corrigir:** Verifique os permissões de gravação na pasta do projeto, depois repita. |
| `BUILD_PURPOSE_UNSUPPORTED` | O comando `verify-static` verifica uma compilação que não foi preparada para publicação, como a gerada por `serve`. **Como corrigir:** Compile o site com `docara build production` e verifique essa saída. |
| `PORTABLE_DIAGNOSTIC_WRITE_FAILED`, `PORTABLE_PERFORMANCE_RECEIPT_WRITE_FAILED` | Não foi possível gravar o relatório de compilação. **Como corrigir:** Confira o espaço em disco e as permissões de gravação e tente novamente. |
| `PORTABLE_PERFORMANCE_HTML_INVALID`, `PORTABLE_PERFORMANCE_PAGE_INVALID`, `PORTABLE_PERFORMANCE_PAGE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_OUTSIDE_BASE`, `PORTABLE_PERFORMANCE_RESOURCE_TRAVERSAL`, `PORTABLE_PERFORMANCE_RESOURCE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_URL_INVALID`, `PORTABLE_VENDOR_SELECTION_INPUT_INVALID` | O relatório de tamanho das páginas não conseguiu analisar uma página compilada ou um arquivo referenciado por ela. O arquivo desapareceu, aponta para fora de `base_url` ou passou a ser um link. **Como corrigir:** Confira `base_url` em `docara.json` e as referências a arquivos nos modelos do projeto. Depois, faça uma compilação completa. |

## Veja também

- [Códigos de erro](/pt-br/reference/errors/)
- [Comandos](/pt-br/reference/cli/)
- [Site, seção e página](/pt-br/settings/levels-and-inheritance/)
