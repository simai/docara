---
description: "Errori di docara upgrade nella scelta della versione, nella verifica del candidato, nell’applicazione del piano e nel ripristino."
---

# Errori di aggiornamento

Questi codici provengono da `docara upgrade`. I file del progetto restano invariati fino al superamento delle verifiche. Se l’applicazione fallisce, Docara ripristina `composer.lock`, `vendor/` e la build precedenti. Consulta [Aggiornare Docara](/it/build/update/).

## Scelta della versione

| Codice | Causa e rimedio |
| --- | --- |
| `UPGRADE_ACTION_CONFLICT` | Hai indicato più di un’azione tra `--check`, `--dry-run`, `--apply` e `--rollback`. Mantienine una sola. |
| `UPGRADE_TARGET_VERSION_INVALID` | `--to` indica un ramo, un intervallo, `latest` o una prerelease. Specifica una versione stabile esatta `X.Y.Z`, per esempio `--to=3.7.0`. |
| `UPGRADE_CURRENT_VERSION_INVALID` | La versione installata di Docara in `composer.lock` non è riconosciuta. Esegui `composer install` e riprova. |
| `MAJOR_UPGRADE_REQUIRED` | Hai richiesto una major diversa, per esempio 3.x da un progetto 2.x. La migrazione è manuale: segui [Passare da 2.x a 3.0](/it/build/update/#aggiornare-da-2-x-a-3-0). |
| `UPGRADE_DOWNGRADE_FORBIDDEN` | La versione richiesta precede quella installata. Per tornare indietro usa `docara upgrade --rollback=latest`. |
| `UPGRADE_TARGET_RESOLUTION_MISMATCH` | Composer ha scelto una versione diversa da quella richiesta. Verifica il vincolo di `simai/docara` in `composer.json`. |
| `UPGRADE_ENGINE_ADOPTION_REQUIRED` | Il progetto è precedente al file di titolarità del motore (`.docara/engine`). Esegui una volta `docara update --dry-run --adopt --json`, esamina il piano, poi esegui `docara update --apply --json` e ripeti `upgrade`. |

## Progetto e Composer

| Codice | Causa e rimedio |
| --- | --- |
| `UPGRADE_PROJECT_UNSAFE`, `UPGRADE_PROJECT_INVALID` | La directory del progetto manca, è un collegamento o non contiene un file obbligatorio, per esempio `docara.json`. Esegui il comando dalla directory del sito. |
| `PROJECT_LOCAL_RUNTIME_REQUIRED` | Il progetto non ha `composer.json`, `composer.lock` e `vendor/` propri: Docara non è installato localmente. Esegui `composer require simai/docara:^3.0` nella directory del sito e riprova. Il vecchio motore rimane intatto. |
| `UPGRADE_PROJECT_PATH_UNSAFE` | La directory `.docara/upgrades` è un collegamento simbolico. Rimuovi il collegamento. |
| `UPGRADE_COMPOSER_MISSING` | Il comando `composer` non è disponibile. Installa Composer o aggiungilo al `PATH`. |
| `UPGRADE_COMPOSER_INVALID`, `UPGRADE_COMPOSER_LOCK_INVALID` | `composer.json` o `composer.lock` è danneggiato. Ripristina il file ed esegui `composer install`. |
| `UPGRADE_COMPOSER_FAILED` | Composer non riesce a installare la nuova versione a causa della rete o di un conflitto di dipendenze. Leggi il messaggio di Composer, correggi la causa e riprova. |

## Verifica della versione candidata

Prima della sostituzione Docara costruisce e verifica il sito su una copia del progetto.

| Codice | Causa e rimedio |
| --- | --- |
| `UPGRADE_CANDIDATE_CHECK_FAILED` | Un controllo con la nuova versione è fallito: `doctor`, `validate`, build o `verify-static`. Leggi i dettagli e correggi l’errore nel progetto oppure mantieni la versione corrente. |
| `UPGRADE_CANDIDATE_INCOMPLETE`, `UPGRADE_CANDIDATE_INVALID` | La build della copia del progetto con la nuova versione è incompleta. Esegui di nuovo `docara upgrade`. |
| `UPGRADE_FAILED` | Errore di aggiornamento senza un codice più specifico. Leggi il messaggio. I file del progetto vengono ripristinati. |

## Piano e applicazione

| Codice | Causa e rimedio |
| --- | --- |
| `UPGRADE_PLAN_ID_INVALID` | L’identificatore passato a `--apply` non corrisponde a quello di `--dry-run`. Copia `plan_sha256` dal risultato di `--dry-run`. |
| `UPGRADE_PLAN_NOT_FOUND`, `UPGRADE_PLAN_INVALID`, `UPGRADE_PLAN_HASH_MISMATCH` | Il piano manca o è cambiato. Ripeti `--dry-run`. |
| `UPGRADE_PLAN_STALE` | I file del progetto sono cambiati dopo `--dry-run`. Ripeti `--dry-run` e applica il nuovo piano. |
| `UPGRADE_INCOMPLETE` | L’aggiornamento precedente è stato interrotto. Esegui `docara upgrade --rollback=latest` e riprova. |
| `UPGRADE_PROMOTION_FAILED`, `UPGRADE_COMPENSATION_FAILED` | Permessi insufficienti o disco pieno impediscono la sostituzione o il ripristino di `vendor/`. Verifica i permessi della directory del progetto e lo spazio disponibile, poi esegui `composer install`. |
| `UPGRADE_STATE_COLLISION`, `UPGRADE_STATE_COPY_FAILED`, `UPGRADE_STATE_WRITE_FAILED`, `UPGRADE_STATE_CLEANUP_FAILED`, `UPGRADE_JOURNAL_INVALID` | I file di servizio in `.docara/upgrades/` non sono leggibili o scrivibili. Controlla i permessi di `.docara/`. |

## Ripristino

| Codice | Causa e rimedio |
| --- | --- |
| `UPGRADE_ROLLBACK_ID_INVALID` | L’identificatore di ripristino non è valido. Passa `latest` o il `rollback_id` restituito da `--apply`. |
| `UPGRADE_ROLLBACK_UNAVAILABLE` | Non c’è un aggiornamento da annullare. Il progetto si trova già alla versione precedente. |
| `UPGRADE_ROLLBACK_STALE` | `vendor/` è cambiato dopo l’aggiornamento. Per evitare di sovrascrivere le modifiche, ripristina manualmente la versione con `composer require simai/docara:<version>`. |
