---
description: "Códigos de erro de docara upgrade na escolha da versão, na verificação da candidata, na aplicação do plano e na reversão. Consulte as causas e soluções."
---

# Erros de atualização

O comando `docara upgrade` emite estes códigos. Os arquivos do projeto permanecem intactos até a verificação ser concluída. Se ocorrer um erro ao aplicar a atualização, o Docara restaura `composer.lock`, `vendor/` e a compilação anterior. Consulte [Atualização do Docara](/pt-br/build/update/).

## Escolha da versão

| Código | Causa e como corrigir |
| --- | --- |
| `UPGRADE_ACTION_CONFLICT` | Foi indicada mais de uma ação entre `--check`, `--dry-run`, `--apply` e `--rollback`. **Como corrigir:** Mantenha uma única ação. |
| `UPGRADE_TARGET_VERSION_INVALID` | O valor de `--to` é uma branch, um intervalo, `latest` ou uma versão preliminar. É necessária uma versão estável exata no formato `X.Y.Z`. **Como corrigir:** Informe uma versão exata, por exemplo, `--to=3.7.0`. |
| `UPGRADE_CURRENT_VERSION_INVALID` | A versão do Docara instalada em `composer.lock` não foi reconhecida. **Como corrigir:** Execute `composer install` e tente novamente. |
| `MAJOR_UPGRADE_REQUIRED` | Foi solicitada outra versão major, por exemplo, 3.x para um projeto em 2.x. Essa migração não é automática. **Como corrigir:** Siga o procedimento manual de [Migração da versão 2.x para a 3.0](/pt-br/build/update/#migração-da-versão-2-x-para-a-3-0). |
| `UPGRADE_DOWNGRADE_FORBIDDEN` | Foi solicitada uma versão anterior à instalada. **Como corrigir:** Para reverter a atualização, use `docara upgrade --rollback=latest`. |
| `UPGRADE_TARGET_RESOLUTION_MISMATCH` | O Composer selecionou uma versão diferente da solicitada, geralmente por uma restrição de `composer.json`. **Como corrigir:** Verifique a restrição de `simai/docara` em `composer.json`. |
| `UPGRADE_ENGINE_ADOPTION_REQUIRED` | O projeto é anterior ao registro de propriedade do motor (`.docara/engine`). **Como corrigir:** Execute uma vez `docara update --dry-run --adopt --json`, revise o plano, execute `docara update --apply --json` e repita `upgrade`. |

## Projeto e Composer

| Código | Causa e como corrigir |
| --- | --- |
| `UPGRADE_PROJECT_UNSAFE`, `UPGRADE_PROJECT_INVALID` | O diretório do projeto não existe, é um link ou não contém um arquivo obrigatório como `docara.json`. **Como corrigir:** Execute o comando a partir do diretório do site. |
| `PROJECT_LOCAL_RUNTIME_REQUIRED` | O projeto não tem seus próprios `composer.json`, `composer.lock` e `vendor/`. O Docara foi instalado em outro local. **Como corrigir:** Execute `composer require simai/docara:^3.0` no diretório do site e tente novamente. O motor anterior é preservado. |
| `UPGRADE_PROJECT_PATH_UNSAFE` | O diretório `.docara/upgrades` é um link simbólico. **Como corrigir:** Remova o link. |
| `UPGRADE_COMPOSER_MISSING` | O comando `composer` não foi encontrado. **Como corrigir:** Instale o Composer ou inclua-o no `PATH`. |
| `UPGRADE_COMPOSER_INVALID`, `UPGRADE_COMPOSER_LOCK_INVALID` | O arquivo `composer.json` ou `composer.lock` está danificado. **Como corrigir:** Restaure o arquivo e execute `composer install`. |
| `UPGRADE_COMPOSER_FAILED` | O Composer não conseguiu instalar a nova versão, por falta de rede ou por conflito de dependências. A mensagem inclui o erro do Composer. **Como corrigir:** Corrija a causa indicada na saída do Composer e tente novamente. |

## Verificação da versão candidata

Antes de substituir a versão instalada, o Docara compila e verifica o site em uma cópia do projeto.

| Código | Causa e como corrigir |
| --- | --- |
| `UPGRADE_CANDIDATE_CHECK_FAILED` | Na versão nova, houve falha em `doctor`, `validate`, na compilação ou em `verify-static`. A mensagem inclui os detalhes. **Como corrigir:** Corrija o problema no projeto ou permaneça na versão atual. |
| `UPGRADE_CANDIDATE_INCOMPLETE`, `UPGRADE_CANDIDATE_INVALID` | A compilação da cópia do projeto com a versão nova não foi concluída. **Como corrigir:** Execute `docara upgrade` novamente. |
| `UPGRADE_FAILED` | Erro de atualização sem código específico. **Como corrigir:** Leia a mensagem. Os arquivos do projeto já foram restaurados. |

## Plano e aplicação

| Código | Causa e como corrigir |
| --- | --- |
| `UPGRADE_PLAN_ID_INVALID` | O identificador passado a `--apply` não corresponde ao gerado por `--dry-run`. **Como corrigir:** Copie `plan_sha256` da saída de `--dry-run`. |
| `UPGRADE_PLAN_NOT_FOUND`, `UPGRADE_PLAN_INVALID`, `UPGRADE_PLAN_HASH_MISMATCH` | O plano não foi encontrado ou foi alterado. **Como corrigir:** Execute `--dry-run` novamente. |
| `UPGRADE_PLAN_STALE` | Os arquivos do projeto mudaram depois de `--dry-run`. **Como corrigir:** Repita `--dry-run` e aplique o novo plano. |
| `UPGRADE_INCOMPLETE` | A atualização anterior foi interrompida. **Como corrigir:** Execute `docara upgrade --rollback=latest` e tente novamente. |
| `UPGRADE_PROMOTION_FAILED`, `UPGRADE_COMPENSATION_FAILED` | Não foi possível substituir ou restaurar `vendor/` por falta de permissão ou de espaço em disco. **Como corrigir:** Verifique as permissões do diretório do projeto e o espaço disponível. Em seguida, execute `composer install`. |
| `UPGRADE_STATE_COLLISION`, `UPGRADE_STATE_COPY_FAILED`, `UPGRADE_STATE_WRITE_FAILED`, `UPGRADE_STATE_CLEANUP_FAILED`, `UPGRADE_JOURNAL_INVALID` | Não foi possível gravar ou ler arquivos auxiliares em `.docara/upgrades/`. **Como corrigir:** Verifique as permissões de `.docara/`. |

## Reversão

| Código | Causa e como corrigir |
| --- | --- |
| `UPGRADE_ROLLBACK_ID_INVALID` | O identificador de reversão não é válido. **Como corrigir:** Use `latest` ou o `rollback_id` da saída de `--apply`. |
| `UPGRADE_ROLLBACK_UNAVAILABLE` | Não há atualização que possa ser revertida. **Como corrigir:** O projeto já está na versão anterior. |
| `UPGRADE_ROLLBACK_STALE` | O conteúdo de `vendor/` mudou após a atualização. Reverter sobrescreveria essas alterações. **Como corrigir:** Restaure a versão manualmente com `composer require simai/docara:<versão>`. |
