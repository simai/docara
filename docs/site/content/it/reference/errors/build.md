---
description: "Errori di build relativi a percorsi, impostazioni, build di una pagina, file generati e sostituzione della directory di output."
tags: [errore, build, pagina, percorso, directory-build]
---

# Errori di build

Questi errori si verificano quando Docara legge il progetto o scrive il risultato dei comandi `build`, `serve` e `build --page`. Per gli errori nel testo delle pagine consulta [Errori delle pagine e di Markdown](/it/reference/errors/content/).

## Radice del progetto e percorsi

La radice del progetto è la directory che contiene `docara.json`. Scrivi tutti i percorsi delle impostazioni rispetto a questa directory.

| Codice | Causa e rimedio |
| --- | --- |
| `ROOT_NOT_FOUND`, `PORTABLE_ROOT_INVALID` | La directory del progetto non esiste o non è leggibile. Esegui il comando dalla directory con `docara.json` o indica il percorso corretto. |
| `ROOT_PATH_INVALID` | Il percorso del progetto è vuoto o contiene `..`. Specifica la directory del progetto senza risalire di livello. |
| `ABSOLUTE_PATH_FORBIDDEN` | Le impostazioni contengono un percorso assoluto, per esempio `/Users/…/content`. Indica un percorso relativo alla radice del progetto, per esempio `content/it`. |
| `RELATIVE_PATH_INVALID` | Il percorso è vuoto o contiene una barra inversa `\`. Usa `/`, per esempio `content/it`. |
| `PORTABLE_FILE_READ_FAILED` | Non è stato possibile leggere il file della pagina. Verifica che esista e sia leggibile. |

## Livelli delle impostazioni

Le impostazioni di `docara.json`, `section.json` e `<page>.page.json` si combinano. Per sapere come azzerare un ramo consulta [Sito, sezione e pagina](/it/settings/levels-and-inheritance/#ordine-di-ereditarietà).

| Codice | Causa e rimedio |
| --- | --- |
| `CONFIGURATION_ROOT_INVALID` | Il file contiene un array o una stringa anziché un oggetto JSON. Racchiudi il contenuto tra `{` e `}`. |
| `RESET_DIRECTIVE_INVALID` | `$reset` non è `true` oppure sono presenti altre chiavi oltre a `$value`. Usa `{"$reset": true}` o `{"$reset": true, "$value": {…}}` senza ulteriori chiavi. |

## Ricostruire una singola pagina

`docara build --page /it/sezione/pagina/` ricostruisce una pagina a partire dalla build completa già disponibile. Se questa è obsoleta o sono cambiati dati usati da altre pagine, il comando si interrompe per evitare di lasciare il sito parzialmente aggiornato.

| Codice | Causa e rimedio |
| --- | --- |
| `PORTABLE_PAGE_SELECTOR_INVALID` | Il percorso non è un indirizzo pubblico. Aggiungi una `/` iniziale e finale, per esempio `/it/components/inline/badge/`. |
| `PORTABLE_PAGE_NOT_FOUND` | L’ultima build completa non contiene la pagina a questo indirizzo, per esempio perché è stata appena aggiunta o rinominata. Esegui una build completa. |
| `PORTABLE_INCREMENTAL_BUILD_PURPOSE_CHANGED` | La build disponibile appartiene a un altro ambiente. Esegui una build completa dell’ambiente desiderato, poi ricostruisci le singole pagine. |
| `PORTABLE_INCREMENTAL_ENGINE_CHANGED` | Docara o le sue dipendenze sono cambiati dopo la build completa. Ripeti la build completa. |
| `PORTABLE_INCREMENTAL_THEME_CHANGED` | Il tema del sito è cambiato. Esegui una build completa. |
| `PORTABLE_INCREMENTAL_EXAMPLE_CHANGED` | È cambiato un esempio condiviso in `examples/`, che può essere usato anche da altre pagine. Esegui una build completa. |
| `PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE`, `PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID` | La build non contiene tutte le informazioni sulle pagine oppure una pagina ha cambiato indirizzo. Esegui una build completa. |
| `PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID`, `PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID`, `PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID`, `PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID`, `PORTABLE_INCREMENTAL_FRAMEWORK_ASSET_BASE_INVALID`, `PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID`, `PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID` | Mancano dati condivisi o sono danneggiati: catalogo dei componenti, collegamenti in entrata, ricerca o esempi. Di solito si tratta di una build interrotta o di una versione precedente. Esegui una build completa. |
| `PORTABLE_INCREMENTAL_BASE_COPY_FAILED` | Non è stato possibile copiare la build nella directory temporanea. Verifica spazio libero e permessi della directory di build, poi riprova. |

## File e indirizzi nel risultato

| Codice | Causa e rimedio |
| --- | --- |
| `PORTABLE_ASSET_OUTPUT_COLLISION` | Un file dei contenuti occupa l’indirizzo di un file di servizio, per esempio in `_docara/`, o di una pagina. Rinominalo o spostalo in `assets/`. |
| `PORTABLE_ASSET_SOURCE_COLLISION` | Un file richiamato dalla directory radice `assets/` e un file della directory della lingua hanno lo stesso indirizzo ma contenuti diversi. Rinomina uno dei due. |
| `PORTABLE_LOCAL_ASSET_RECEIPT_UNSAFE` | La pagina richiama un file di `/assets/` inesistente o raggiungibile tramite un collegamento simbolico o fisico. Aggiungi un file normale in `assets/` e ricostruisci il sito. |
| `PORTABLE_BUILD_LOCALE_MISMATCH` | La pagina si trova nella directory di una lingua diversa da quella in costruzione. Verifica i `content_root` in `docara.json` e sposta la pagina nella directory corretta. |

## Scrittura e sostituzione della directory di build

Docara costruisce il sito in una directory temporanea. Sostituisce la build precedente solo quando quella nuova è pronta. Se la sostituzione fallisce, ripristina la precedente.

| Codice | Causa e rimedio |
| --- | --- |
| `DESTINATION_OUTSIDE_SITE_FORBIDDEN` | La directory di build è esterna al progetto o ha un nome diverso da `build` o `build_*`. Usa `build_<environment>` all’interno del progetto. |
| `DESTINATION_SYMLINK_FORBIDDEN` | La directory di build è un collegamento simbolico. Usa una directory normale e, per pubblicare altrove, copia il risultato verificato. |
| `DESTINATION_INPUT_OVERLAP_FORBIDDEN` | La directory di build coincide con una directory sorgente o vi è contenuta, per esempio in `content/`. Scegli una directory `build_<environment>` separata. |
| `DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN` | La directory di build o quella delle ricevute è un collegamento simbolico. Sostituiscilo con una directory normale e copia la build completata se devi pubblicarla altrove. |
| `DESTINATION_ROLLBACK_PREPARE_FAILED`, `DESTINATION_PROMOTION_FAILED` | La sostituzione è fallita ed è stata ripristinata la build precedente. Verifica i permessi e chiudi i programmi che tengono aperti i file della directory, poi riprova. |
| `DESTINATION_PROMOTION_AND_RESTORE_FAILED` | Sono falliti sia la sostituzione sia il ripristino della build precedente. Esegui una build completa prima di pubblicare. |
| `DESTINATION_ROLLBACK_CLEANUP_FAILED` | La build è pronta, ma la copia temporanea della precedente non è stata eliminata. Rimuovi manualmente la directory adiacente `<build folder>.docara-rollback` o `<build folder>.docara.rollback`. |
| `DESTINATION_CANDIDATE_INVALID` | La directory temporanea è scomparsa o mancano le ricevute. Ripeti la build senza avviare due build dello stesso progetto contemporaneamente. |
| `PORTABLE_BUILD_IN_PROGRESS` | Un’altra build sta usando la stessa directory, per esempio dopo l’avvio simultaneo di `serve` e `build`. La seconda si interrompe senza modifiche. Attendi la prima e riprova. Non occorre eliminare il file adiacente `<build folder>.docara-lock`. |
| `PORTABLE_BUILD_LOCK_FAILED` | Non si riesce ad aprire `<build folder>.docara-lock`, che segnala la build in corso. Verifica i permessi di scrittura nella directory del progetto e riprova. |
| `BUILD_PURPOSE_UNSUPPORTED` | `verify-static` sta verificando una build non destinata alla pubblicazione, per esempio generata da `serve`. Esegui `docara build production` e verifica il risultato. |
| `PORTABLE_DIAGNOSTIC_WRITE_FAILED`, `PORTABLE_PERFORMANCE_RECEIPT_WRITE_FAILED` | Impossibile scrivere un rapporto di servizio della build. Verifica spazio libero e permessi di scrittura, poi riprova. |
| `PORTABLE_PERFORMANCE_HTML_INVALID`, `PORTABLE_PERFORMANCE_PAGE_INVALID`, `PORTABLE_PERFORMANCE_PAGE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_OUTSIDE_BASE`, `PORTABLE_PERFORMANCE_RESOURCE_TRAVERSAL`, `PORTABLE_PERFORMANCE_RESOURCE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_URL_INVALID`, `PORTABLE_VENDOR_SELECTION_INPUT_INVALID` | Il rapporto sul peso delle pagine non riesce a leggere una pagina generata o un file richiamato: è scomparso, esce da `base_url` o è diventato un collegamento. Verifica `base_url` in `docara.json` e i riferimenti nei modelli del progetto, poi esegui una build completa. |

## Vedi anche

- [Codici di errore](/it/reference/errors/)
- [Comandi della CLI](/it/reference/cli/)
- [Sito, sezione e pagina](/it/settings/levels-and-inheritance/)
