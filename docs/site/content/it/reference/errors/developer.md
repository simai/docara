---
description: "Errori dei comandi per sviluppatori e agenti IA: scaffold, preview, controlli visivi qa, tracciamento della documentazione e MCP. Cause e rimedi."
tags: [errore, scaffold, preview, qa, documentation, mcp, sdk]
---

# Errori degli strumenti di sviluppo

Questi errori provengono dai comandi che creano e verificano parti del progetto: `scaffold`, `preview`, `qa`, `documentation` e le stesse operazioni esposte dal server MCP locale. Consulta [SDK per sviluppatori e agenti IA](/it/development/developer-sdk/).

La maggior parte dei comandi opera in due passaggi. `--dry-run` crea un piano e ne restituisce l’hash `plan_id`. Poi `--apply=<plan_id>` applica proprio quel piano. Se nel frattempo il progetto è cambiato, il piano viene rifiutato.

## Progetto

| Codice | Causa e rimedio |
| --- | --- |
| `SDK_PROJECT_ROOT_INVALID` | La directory del progetto manca o è un collegamento simbolico. Esegui il comando dalla directory reale. |
| `SDK_PROJECT_CONFIG_MISSING` | Nella directory non c’è un file normale `docara.json`. Spostati nella directory del sito o crea il progetto con `docara init`. |
| `SDK_PROJECT_CONFIG_INVALID` | `docara.json` non è JSON valido. Correggi la sintassi. |
| `SDK_PROJECT_NAMESPACE_INVALID` | `smart.namespace` in `docara.json` contiene caratteri vietati. Inizia con una lettera latina minuscola e usa solo lettere minuscole, cifre, `_` e `-`, per esempio `project`. |
| `SDK_PROJECT_OWNED_ROOT_UNSAFE` | Il comando deve scrivere in `smart/` o `design/`, ma la directory è un collegamento simbolico. Sostituiscilo con una directory normale. |
| `SDK_WRITE_PATH_UNSAFE`, `SDK_WRITE_COLLISION` | Scrittura non sicura: il percorso esce dal progetto, passa per un collegamento o il file esiste già. Rimuovi il collegamento o il file esistente indicato e ripeti `--dry-run`. |
| `SDK_DISCOVERY_KIND_UNKNOWN`, `SDK_SCHEMA_KIND_UNKNOWN` | Il tipo passato a `list`, `inspect` o `schema` è sconosciuto. Sceglilo da `docara list` o da `--help` del comando. |
| `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` | La pagina passata a `docara test layout` usa un layout diverso. Indica con `--page` una pagina che usa effettivamente il layout da verificare. |
| `SDK_ARGUMENT_REQUIRED` | Manca l’argomento obbligatorio indicato dopo i due punti. Aggiungilo, per esempio `id` per `validate smart <id>`. |
| `SDK_DISCOVERY_SUBJECT_UNKNOWN` | `inspect` non trova un oggetto con questo `id`. Copia l’identificatore da `docara list <kind>`. |
| `SDK_VALIDATION_KIND_UNKNOWN`, `SDK_TEST_KIND_UNKNOWN` | Il tipo passato a `validate` o `test` è sconosciuto. Per `validate` usa `project`, `page`, `source`, `smart`, `layout`, `view`, `section` o `block`; per `test` usa `smart` o `layout`. |
| `SDK_TEST_PAGE_REQUIRED` | Hai eseguito `docara test` senza una pagina. Aggiungi `--page=/it/indirizzo/`. |
| `SDK_OPERATION_UNKNOWN` | L’operazione chiamata tramite MCP o SDK è sconosciuta. Consulta `docara capabilities --json`. |
| `SDK_INPUT_INVALID` | Un argomento del comando è errato. Verifica `docara <command> --help`. |
| `SDK_OPERATION_FAILED` | L’operazione è fallita per un motivo privo di codice specifico. Leggi il messaggio e, se non basta, consulta [Errori interni](/it/reference/errors/internal/). |

## Creazione da modello: scaffold

| Codice | Causa e rimedio |
| --- | --- |
| `SCAFFOLD_KIND_INVALID` | Il tipo di modello è sconosciuto. Usa `smart`, `design` o `page`. |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | Il nome del componente non inizia con il namespace del progetto. Se `docara.json` specifica `"namespace": "project"`, scrivi `project.name`. |
| `SCAFFOLD_TARGET_EXISTS` | Il file o la directory da creare esiste già. Scegli un altro nome o elimina il vecchio modello. |
| `SCAFFOLD_PAGE_ARGUMENT_REQUIRED` | Manca la lingua o il titolo della pagina. Aggiungi `--locale=it --title="…"`. |
| `SCAFFOLD_PAGE_ROUTE_INVALID` | L’indirizzo della pagina non è valido. Usa un percorso relativo alla lingua con lettere latine minuscole, cifre e trattini, per esempio `guides/new-page`. |
| `SCAFFOLD_PAGE_PROFILE_INVALID` | `--type` è sconosciuto oppure il modello in `--template` non ha profilo e manca `--type`. Usa `landing`, `article`, `tutorial`, `how_to`, `reference` o `explanation` oppure aggiungi `profile` al modello. |
| `SCAFFOLD_PAGE_SOURCE_ARGUMENT_INVALID` | Hai specificato solo uno tra `--source` e `--entity`. Usali entrambi o omettili entrambi. |
| `SCAFFOLD_PAGE_VALIDATION_FAILED` | La pagina è stata creata ma la build non la trova, per esempio a causa della configurazione di navigazione. Verifica il `section.json` della sezione ed esegui `docara validate page <address>`. |
| `SCAFFOLD_DRY_RUN_REQUIRED` | Stai applicando un piano senza averlo preparato. Esegui prima `--dry-run`, poi `--apply=<plan_id>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | L’hash passato a `--apply` è errato. Copia il `plan_id` completo restituito da `--dry-run`. |
| `SCAFFOLD_PLAN_INVALID`, `SCAFFOLD_PLAN_HASH_MISMATCH` | Il piano in `.docara/sdk-plans/` è danneggiato o è stato modificato a mano. Rigeneralo con `--dry-run`. |
| `SCAFFOLD_PLAN_STALE`, `SCAFFOLD_CONTENT_HASH_MISMATCH` | Dopo `--dry-run` sono cambiati `docara.json` o i file interessati dal piano. Ripeti `--dry-run` e applica il nuovo piano. |
| `SCAFFOLD_PLAN_COLLISION` | Esiste già un piano con questo hash. Applicalo con `--apply=<plan_id>` o elimina il suo file da `.docara/sdk-plans/`. |
| `SCAFFOLD_SOURCE_TEMPLATE_INVALID` | Il modello dell’esempio nella fonte documentale è danneggiato. Aggiorna la fonte e ripeti `--dry-run`. |

## Anteprima di un frammento: preview

`docara preview` mostra un componente, una regione o un layout di una pagina del sito già costruita.

| Codice | Causa e rimedio |
| --- | --- |
| `PREVIEW_PAGE_INVALID`, `PREVIEW_PAGE_UNKNOWN` | La pagina in `--page` non esiste o non è indicata come indirizzo pubblico. Usa `/` iniziale e finale, per esempio `/it/project-demos/`. |
| `PREVIEW_PAGE_MISSING`, `PREVIEW_PAGE_OUTPUT_INVALID`, `PREVIEW_RECEIPT_INVALID` | La pagina non è ancora costruita o la build è obsoleta. Esegui una build completa e riprova. |
| `PREVIEW_SELECTOR_INVALID`, `PREVIEW_SELECTOR_FORBIDDEN` | `--selector` è presente per `page` o `layout`, oppure manca o non è valido per gli altri tipi. Rimuovilo per `page` e `layout`; negli altri casi usa il nome minuscolo, per esempio `--selector=ui.dropdown`. |
| `PREVIEW_TARGET_NOT_FOUND` | La pagina non contiene il componente o la regione. Verifica il nome o scegli una pagina che lo contiene. |
| `PREVIEW_WATCH_OPTIONS_INVALID` | `--interval` o `--max-cycles` è fuori intervallo. Imposta da 50 a 5000 millisecondi e un numero di cicli maggiore o uguale a zero. |
| `PREVIEW_DEPENDENCY_PATH_INVALID` | Un file sorvegliato da `--watch` è fuori dal progetto o è diventato un collegamento. Rimuovi il collegamento e riavvia l’anteprima. |
| `PREVIEW_OUTPUT_COLLISION`, `PREVIEW_PUBLIC_ROOT_INVALID`, `PREVIEW_PUBLIC_ROOT_PURPOSE_INVALID`, `PREVIEW_PUBLIC_FILE_INVALID`, `PREVIEW_HTML_INVALID`, `PREVIEW_ASSET_PROVENANCE_INVALID` | La directory di anteprima è occupata, danneggiata o non è stata generata per l’anteprima. Rimuovi la directory di anteprima indicata e ripeti il comando. |

## Verifica visiva: qa

`docara qa` acquisisce immagini di un componente, una regione o un layout con tema chiaro e scuro e schermi larghi e stretti, quindi le confronta con un riferimento.

| Codice | Causa e rimedio |
| --- | --- |
| `QA_KIND_INVALID` | Il tipo di verifica è sconosciuto. Usa `smart`, `region` o `layout`. |
| `QA_LAYOUT_CONTEXT_MISMATCH` | La pagina in `--page` usa un altro layout. Indica una pagina che usa quello da verificare. |
| `QA_TARGET_LOCATOR_MISSING`, `QA_TARGET_BINDING_INVALID` | L’elemento non è nella pagina o il piano riguarda un altro elemento. Controlla nome e pagina e rigenera il piano con `--dry-run`. |
| `QA_PLAN_ID_INVALID`, `QA_PLAN_ID_MISMATCH`, `QA_ARTIFACT_INVALID`, `QA_PREVIEW_BINDING_INVALID`, `QA_PLAN_COLLISION` | Il piano in `.docara-qa/plans/` non corrisponde al suo hash, è danneggiato o esiste già. Passa il `plan_id` esatto restituito da `--dry-run` o rigenera il piano. |
| `QA_REFERENCE_DRAFT_INVALID`, `QA_REFERENCE_DRAFT_BINDING_INVALID`, `QA_REFERENCE_DRAFT_SCENARIOS_INVALID`, `QA_REFERENCE_COLLISION` | La bozza del riferimento è incompleta, è stata acquisita per un altro piano o è già approvata. Acquisisci il riferimento per il piano corrente e ripeti `--finalize-reference`. |
| `QA_REFERENCE_INVALID`, `QA_REFERENCE_BINDING_INVALID`, `QA_REFERENCE_ID_MISMATCH`, `QA_REFERENCE_MANIFEST_MISMATCH` | Il riferimento approvato è stato modificato. Non ritoccare a mano le immagini: approva un nuovo riferimento. |
| `QA_SCREENSHOT_INVALID`, `QA_REPORT_BINDING_INVALID`, `QA_REPORT_SCENARIOS_INCOMPLETE` | Mancano acquisizioni previste o il rapporto riguarda un altro piano. Ripeti il confronto per il piano approvato. |
| `QA_VISUAL_DIFF_MISMATCH` | Un’immagine differisce dal riferimento. Esamina la differenza e, se intenzionale, approva un nuovo riferimento. |
| `QA_ACCEPTANCE_FAILED` | Il rapporto segnala problemi di accessibilità, errori della console o scorrimento orizzontale. Risolvili e ripeti la verifica. |

## Tracciamento della documentazione

Il tracciamento confronta le pagine con le fonti, per esempio i descrittori dei componenti di SIMAI Framework. Per configurarlo consulta [Aggiornamento della documentazione](/it/authoring/documentation-tracking/).

| Codice | Causa e rimedio |
| --- | --- |
| `DOCUMENTATION_TRACKING_DISABLED` | Il tracciamento è disattivato. Attiva `documentation_tracking` in `docara.json`. |
| `DOCUMENTATION_PROVIDER_UNKNOWN` | Il provider della fonte è sconosciuto. Usa `simai_framework`, `contract_json` o `page_sources`. |
| `DOCUMENTATION_SOURCE_UNKNOWN`, `DOCUMENTATION_SOURCE_DUPLICATE`, `DOCUMENTATION_SOURCE_ID_MISMATCH` | La fonte manca, è duplicata o l’`id` nelle impostazioni non coincide con quello nel file. Mantieni una sola fonte con lo stesso `id` in entrambi i punti. |
| `DOCUMENTATION_SOURCE_CONTRACT_INVALID`, `DOCUMENTATION_SOURCE_HASH_MISMATCH` | Il file sorgente è danneggiato o di una versione diversa. Ripristinalo dalla versione fissata in `simai-framework.lock.json`. |
| `DOCUMENTATION_FRAMEWORK_LOCK_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_MISSING` | La versione fissata di SIMAI Framework non è adatta a questa versione di Docara. Aggiorna Docara o ripristina il file di blocco distribuito. |
| `DOCUMENTATION_ENTITY_UNKNOWN`, `DOCUMENTATION_ENTITY_DUPLICATE` | La chiave dell’entità manca nella fonte o è duplicata. Copiala da `docara documentation status --json`. |
| `DOCUMENTATION_ROUTE_INVALID`, `DOCUMENTATION_ROUTE_LOCALE_INVALID` | La pagina dell’entità manca, è ambigua o non è nella lingua principale della fonte. Collega l’entità a una sola pagina in `source_locale`. |
| `DOCUMENTATION_EXAMPLE_CASES_MISSING` | Mancano esempi obbligatori elencati nella fonte. Aggiungi quelli indicati nel messaggio. |
| `DOCUMENTATION_EXCLUSION_REASON_REQUIRED` | L’entità è stata esclusa senza una motivazione. Indica il motivo dell’esclusione. |
| `DOCUMENTATION_REVIEW_INVALID` | Il livello in `--review` non è riconosciuto. Usa `ai_verified` o `human_reviewed`. |
| `DOCUMENTATION_STATUS_FILTER_INVALID` | Lo stato in `--status` non è riconosciuto. Sceglilo dall’[elenco degli stati](/it/authoring/documentation-tracking/#stati). |
| `DOCUMENTATION_LOCK_INVALID`, `DOCUMENTATION_LOCK_DUPLICATE`, `DOCUMENTATION_LOCK_SOURCE_LOCALE_MISMATCH` | `documentation.lock.json` è danneggiato, contiene un’entità duplicata o una lingua diversa da quella configurata. Ripristinalo dalla cronologia e accetta le modifiche con `docara documentation accept`, senza modifiche manuali. |
| `DOCUMENTATION_LINKAGE_NOT_CONFIGURED` | `docara documentation linkage` non ha trovato fonti con `linkage`. Aggiungi `linkage` a una fonte in `documentation_tracking.sources`. |
| `DOCUMENTATION_LINKAGE_INVENTORY_INVALID`, `DOCUMENTATION_LINKAGE_CHANGES_INVALID`, `DOCUMENTATION_LINKAGE_JOURNAL_INVALID` | L’inventario delle unità, il rapporto o il registro delle modifiche di SIMAI Framework ha un formato errato, è danneggiato o è esterno al progetto. Copia invariato il file del rilascio: `simai.framework.unit-inventory`, `simai.framework.unit-change-report` o `simai.change-journal`. |
| `DOCUMENTATION_LINKAGE_USAGE_INVALID` | Il record in `linkage.usage` non rispetta `simai.framework.unit-usage` versione 1. Correggi i campi indicati nel messaggio. |
| `DOCUMENTATION_LINKAGE_BASELINE_REQUIRED` | Manca il rilascio rispetto al quale le pagine sono state aggiornate l’ultima volta. Imposta `linkage.since` sull’inventario di quel rilascio oppure configura `linkage.usage`. |
| `DOCUMENTATION_PAGE_SOURCES_DUPLICATE` | Il provider `page_sources` compare più di una volta in `documentation_tracking.sources`. Mantieni una sola fonte `page_sources` e indicane le sezioni nel campo `routes`. |
| `DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN` | Un percorso in `sources` di una pagina inizia con un nome di radice non definito in `roots` della fonte `page_sources`. Correggi il nome della radice nella pagina o aggiungi la radice a `roots`. |
| `DOCUMENTATION_PAGE_SOURCE_UNSAFE` | Un file di `sources` porta fuori dalla sua radice tramite un collegamento simbolico, oppure il collegamento è interrotto. Indica un file reale all’interno della radice. |
| `DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE` | Un percorso di `sources` indica una cartella. Elenca i file oppure usa un modello come `folder/*.js`. |
| `DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING` | Avviso: una cartella radice di `roots` non esiste, quindi tutti i file al suo interno ricevono lo stato `missing`. Metti i sorgenti accanto al sito (ad esempio clonando il repository) oppure correggi il percorso della radice. |
| `DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED` | Avviso: `sources` è impostato su una pagina di traduzione. Solo la pagina della lingua sorgente dichiara i sorgenti; le traduzioni la seguono tramite il monitoraggio delle traduzioni. Sposta `sources` nella pagina della `source_locale`. |
| `DOCUMENTATION_PAGE_SOURCES_UNBOUND` | Si sta accettando una pagina senza `sources`. Aggiungi `sources` al front matter oppure escludi la pagina: `--exclude-reason "…"`. |
| `DOCUMENTATION_PAGE_SOURCES_MISSING` | Si sta accettando una pagina mentre un percorso dei suoi `sources` non corrisponde a nessun file. Correggi il percorso o ripristina il file, poi ripeti `accept --dry-run`. |
| `DOCUMENTATION_STRICT_SECTION_BLOCKED` | Una sezione di `documentation_tracking.strict_sections` contiene una pagina con stato `changed` o `missing`; la build e `docara documentation status` si interrompono. Aggiorna le pagine indicate e accettale con `docara documentation accept`, oppure rimuovi la sezione da `strict_sections`. |
| `DOCUMENTATION_LINKAGE_RELEASE_MISMATCH` | Avviso: l’inventario in `linkage.inventory` non proviene dal rilascio fissato in `simai-framework.lock.json`. Usa l’inventario del rilascio fissato. |
| `DOCUMENTATION_PLAN_ID_INVALID`, `DOCUMENTATION_PLAN_INVALID`, `DOCUMENTATION_PLAN_HASH_MISMATCH`, `DOCUMENTATION_PLAN_COLLISION` | Il piano in `.docara/documentation-plans/` ha un hash diverso, è danneggiato o esiste già. Passa il `plan_id` esatto da `--dry-run` o rigenera il piano. |
| `DOCUMENTATION_PLAN_STALE` | Una pagina o la fonte è cambiata dopo `--dry-run`. Ripeti `--dry-run` e applica il nuovo piano. |
| `DOCUMENTATION_PAGE_INVALID`, `DOCUMENTATION_INPUT_UNSAFE` | Una pagina o un file sorgente è un collegamento o risiede fuori dal progetto. Usa un file normale interno al progetto. |
| `DOCUMENTATION_WRITE_FAILED`, `DOCUMENTATION_WRITE_PATH_UNSAFE`, `DOCUMENTATION_WRITE_CASE_COLLISION` | Impossibile scrivere un file per permessi, collegamenti nel percorso o conflitto di nomi che differiscono solo per maiuscole e minuscole. Correggi il percorso o i permessi e riprova. |
| `DOCUMENTATION_SOURCE_COMPATIBILITY_ADAPTER` | Avviso: la versione fissata di SIMAI Framework non fornisce un proprio descrittore per il tracciamento. Docara ne ricava uno dalle proprie regole del Framework. Non occorre intervenire: l’avviso scompare quando il rilascio fissato include il descrittore. |

## MCP locale

| Codice | Causa e rimedio |
| --- | --- |
| `MCP_METHOD_NOT_FOUND`, `MCP_TOOL_UNKNOWN` | Il client ha chiamato un metodo o uno strumento assente in Docara. Richiedi l’elenco con `tools/list` e usa solo gli strumenti restituiti. |
| `MCP_WRITE_CAPABILITY_REQUIRED` | L’applicazione del piano è vietata perché MCP è in sola lettura. Esamina il piano, poi riavvia il server MCP locale con `--allow-writes`. |

## Vedi anche

- [SDK per sviluppatori e agenti IA](/it/development/developer-sdk/)
- [Comandi della CLI](/it/reference/cli/)
- [Aggiornamento della documentazione](/it/authoring/documentation-tracking/)
- [Codici di errore](/it/reference/errors/)
