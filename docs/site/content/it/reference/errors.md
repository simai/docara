---
description: "Codici di errore di Docara, con cause e rimedi. Come leggere i messaggi, risolvere gli errori di configurazione più comuni e trovare i codici per argomento."
tags: [errore, errori, codice-errore, diagnostica]
---

# Codici di errore

Quando una build o un comando si interrompe, Docara mostra un codice fra parentesi quadre e una breve spiegazione in inglese:

```text
[FRONT_MATTER_KEY_UNKNOWN] Supported keys: title, description, ... Source [content/en/start.md], line [3], column [1].
```

Il codice è stabile fra le versioni e indipendente dalla lingua: usalo per cercare l’errore. Il testo che segue indica il file, la riga o il campo da correggere. I comandi con `--json` restituiscono lo stesso codice nel campo `code` dell’elenco diagnostico.

Correggi i sorgenti (Markdown, `docara.json`, `section.json`, `<page>.page.json`, `lang.json`, `redirects.json`) e ripeti la build. La build successiva sostituisce ogni modifica fatta direttamente in `build_local` o `build_production`.

## Come leggere una segnalazione

Ogni errore ha un codice e un livello stabili, il percorso sicuro del file e il JSON Pointer del campo, riga e colonna per i dati letti da file, il responsabile, l’origine del valore e un’indicazione per intervenire. L’output normale, quello di `--json` e quello dell’adattatore MCP facoltativo presentano lo stesso `OperationResult`.

```bash
docara doctor --json
docara atlas --json
docara inspect smart ui.dropdown --json
docara inspect page /en/start/component-model/ --json
docara schema smart --json
```

La ricevuta di build collega l’indirizzo della pagina ai file e alle impostazioni di origine, alle versioni del motore e di SIMAI Framework, agli hash di descrittori, modelli e risorse, all’hash del documento analizzato e alle origini dei valori. Non espone percorsi assoluti privati. Le tabelle del riferimento riportano la posizione esatta di ogni campo nello schema: `resources/schemas/<file>#<pointer>`.

Se il messaggio indica un file, correggi il percorso, il campo o la riga segnalata. Ripeti `doctor` o `validate`, poi l’anteprima e la build. Per correggere l’origine di un valore intervieni sui sorgenti e lascia intatta la ricevuta.

## Codici per sezione

| Sezione | Argomenti |
| --- | --- |
| [Errori delle pagine e di Markdown](/it/reference/errors/content/) | Metadati (front matter), blocchi Markdown, componenti e parametri, sommario |
| [Errori delle impostazioni del sito](/it/reference/errors/site/) | Reindirizzamenti, lingue e traduzioni, ricerca, effetti di sfondo, pagina 404, indirizzo, tema, marchio e portale |
| [Errori di build](/it/reference/errors/build/) | Radice e percorsi, livelli delle impostazioni, build di una pagina, file generati e sostituzione della directory di build |
| [Errori degli strumenti di sviluppo](/it/reference/errors/developer/) | Comandi `scaffold`, `preview`, `qa`, `documentation` e MCP locale |
| [Errori della distribuzione di SIMAI Framework](/it/reference/errors/framework/) | File di blocco `simai-framework.lock.json`, preset, avvisi di caricamento e verifiche dei file del Framework |
| [Errori di presentazione ed estensioni](/it/reference/errors/extend/) | Menu, regioni del layout, composizione della struttura comune, binding, componenti, layout, sezioni e ricette di composizione del progetto |
| [Errori di aggiornamento](/it/reference/errors/upgrade/) | Comando `upgrade` e relativo ripristino |
| [Indicatori di verifica della build](/it/reference/errors/verify-static/) | Indicatori di `verify-static` che iniziano con `@` |
| [Errori di qualità della documentazione](/it/reference/errors/quality/) | Risultati di `docara qa report` su completezza, aggiornamento, reperibilità, leggibilità, accessibilità e collegamenti |
| [Errori interni](/it/reference/errors/internal/) | Controlli interni di Docara, interventi in caso di errore e indicatori dei controlli superati |

## Codici comuni

Questi codici possono comparire in qualsiasi progetto durante la verifica dei file di configurazione o della struttura delle directory.

| Codice | Causa e rimedio |
| --- | --- |
| `JSON_INVALID` | Il file di configurazione non è un JSON valido, per esempio per una virgola mancante o superflua, apici singoli o un commento. Apri il file indicato e correggi la sintassi. Un editor con validazione JSON individua la posizione esatta. |
| `JSON_OBJECT_REQUIRED` | Il file contiene un array, una stringa o un numero al posto di un oggetto `{...}`. Racchiudi le impostazioni tra parentesi graffe. |
| `SCHEMA_VALIDATION_FAILED` | Il campo è sconosciuto, ha un tipo errato o contiene un valore non ammesso. Il messaggio ne riporta il JSON Pointer, per esempio `/settings/theme`. Confrontalo con le impostazioni di [sito](/it/reference/docara-json/), [sezione](/it/reference/section-and-page/) o [pagina](/it/reference/section-and-page/) ed elimina i campi non previsti. |
| `FILE_NOT_FOUND` | Manca un file obbligatorio: `docara.json` o un file che questo richiama, come `simai-framework.lock.json`. Esegui il comando dalla directory del sito o ripristina il file. `framework_lock` è relativo alla directory del sito. |
| `SYMLINK_FORBIDDEN`, `ROOT_SYMLINK_FORBIDDEN` | Il percorso del contenuto o della directory del sito attraversa un collegamento simbolico. Sostituiscilo con una directory o un file reale. Per evitare la lettura di file esterni al progetto, Docara non segue questi collegamenti. |
| `PATH_ESCAPE_FORBIDDEN` | Un percorso configurato esce dalla directory del sito, per esempio tramite `../`. Indica un percorso interno al progetto. |
| `CONTENT_ROOT_INVALID`, `CONTENT_ROOT_NOT_FOUND` | `content_root` è vuoto, non sicuro o indica una directory inesistente. Specifica un percorso relativo a una directory Markdown esistente, per esempio `content`. |
| `PAGE_EXTENSION_INVALID` | L’estensione della pagina è diversa da `.md` o `.markdown`. Rinomina il file. |
| `PAGE_OUTSIDE_CONTENT_ROOT` | La pagina si trova fuori da `content_root`. Spostala nella directory dei contenuti o correggi `content_root`. |
| `PORTABLE_OUTPUT_COLLISION`, `PAGE_SOURCE_ROUTE_AMBIGUOUS` | Due pagine generano lo stesso indirizzo, per esempio `guide.md` e `guide/index.md`. Conserva una sola pagina o rinomina l’altra. |
| `FILE_INVALID` | Il percorso configurato non indica un file normale, per esempio indica una directory. Specifica il percorso di un file. |
| `PAGE_SOURCE_EXTENSION_INVALID` | Una pagina nella directory dei contenuti non ha l’estensione `.md`. Rinomina il file con l’estensione corretta. |
| `PAGE_SOURCE_PATH_INVALID`, `PAGE_SOURCE_OUTSIDE_LOCALE_ROOT` | Il percorso della pagina contiene `..` o esce dalla directory della lingua. Sposta il file all’interno di tale directory. |
| `PAGE_SOURCE_LOCALE_ROOT_MISSING` | Non esiste la directory dei contenuti di una lingua dichiarata in `locales`. Creala o correggi il suo `content_root`. |
| `PAGE_SOURCE_SYMLINK_FORBIDDEN` | La directory dei contenuti contiene un collegamento simbolico. Sostituiscilo con un file o una directory reale. |
| `PAGE_SLUG_INVALID` | Lo `slug` della pagina contiene caratteri vietati o `..`. Usa lettere latine minuscole, cifre, `-` e `/`. |
| `PAGE_SLUG_RESERVED` | Lo `slug` occupa un indirizzo riservato a Docara, per esempio `_docara`. Scegli un altro indirizzo. |
| `PAGE_DRAFT_NOT_PUBLISHED` | È stata richiesta una build singola (`--page`) per una bozza con `draft: true`. Rimuovi `draft` o seleziona un’altra pagina. |
| `PAGE_ROUTE_UNKNOWN` | Nessuna pagina corrisponde all’indirizzo indicato. Verifica che inizi e finisca con `/`, per esempio `/it/start/`. |
| `SECTION_DESCRIPTOR_LEGACY_NAME` | È ancora presente il vecchio file `_section.json`. Rinominalo in `section.json`, senza conservare entrambi. |
| `COMPOSITION_RECIPE_RUNTIME_REQUIRED` | Manca il comando `node` o il codice di composizione delle pagine di SIMAI Framework. La build richiede Node.js 20 o successivo, il sito generato no. Installa una versione adatta o indica il percorso con la variabile `DOCARA_NODE_BINARY`. |
| `PORTABLE_PAGE_TRANSFORM_FAILED` | Un comando in `page_transforms` ha restituito un errore. Il messaggio include il codice di uscita e l’output. Correggi il comando o i suoi input. L’ultimo argomento ricevuto è la directory del sito costruito. |
| `PORTABLE_INCREMENTAL_BASE_MISSING` | È stata avviata una build di pagina (`--page`) senza una build completa già conclusa. Esegui prima una build senza `--page`. |
| `AUTHORING_JSON_INVALID`, `AUTHORING_SCHEMA_INVALID`, `AUTHORING_FILE_UNSAFE`, `AUTHORING_RULE_CONFLICT`, `AUTHORING_PROFILE_UNKNOWN` | Errore in `docara.authoring.json`: JSON non valido, collegamento al posto del file, regole con profili diversi per la stessa pagina o profilo sconosciuto. Consulta [Profili delle pagine](/it/authoring/page-profiles/#errori-del-file). |
| `AUTHORING_TEMPLATE_UNKNOWN`, `AUTHORING_TEMPLATE_INVALID`, `AUTHORING_RULE_INVALID`, `AUTHORING_TEMPLATE_OMIT_INVALID`, `PAGE_TEMPLATE_GENERATED_REGION_INVALID` | Errore nei modelli di pagina: modello sconosciuto, ID o titolo di sezione duplicato, regola senza profilo né modello, `template_omit` non valido o delimitatore di area generata senza il corrispondente. Consulta [Modelli di pagina](/it/authoring/page-templates/#errori-del-file). |
| `PAGE_PROFILE_ONE_H1_MISSING`, `PAGE_PROFILE_INTRODUCTION_MISSING`, `PAGE_PROFILE_MULTIPLE_SECTIONS_MISSING`, `PAGE_PROFILE_MAIN_MATERIAL_MISSING`, `PAGE_PROFILE_ORDERED_STEPS_MISSING`, `PAGE_PROFILE_STRUCTURED_REFERENCE_MISSING`, `PAGE_PROFILE_ACTION_MISSING` | `docara validate page` segnala che manca un elemento richiesto dal profilo. La build continua. Aggiungi l’elemento o cambia profilo. Consulta [Profili delle pagine](/it/authoring/page-profiles/#profili-e-controlli). |
| `PAGE_PROFILE_INFERRED` | `docara validate page` indica che la pagina non ha un profilo esplicito. Docara lo ha dedotto dal percorso e dal testo. La build continua. Se il tipo è corretto, specifica `profile:` nel front matter. Consulta [Profili delle pagine](/it/authoring/page-profiles/#quando-manca-un-profilo). |
| `PAGE_EDITORIAL_REVIEW_REQUIRED` | `docara validate page` ricorda che le domande sul contenuto richiedono una revisione umana. Esamina le domande nel rapporto. È un promemoria. |
| `PAGE_TEMPLATE_SECTION_MISSING`, `PAGE_TEMPLATE_SECTION_UNKNOWN`, `PAGE_TEMPLATE_SECTION_ORDER` | Le sezioni `##` non corrispondono al modello: una è mancante o superflua oppure l’ordine è errato. La build continua. Allinea le sezioni al modello o indica quelle omesse intenzionalmente in `template_omit`. Consulta [Modelli di pagina](/it/authoring/page-templates/#controlli-di-docara-validate-page). |
| `PAGE_TEMPLATE_EXAMPLE_MISSING`, `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | Una sezione o una sua sottosezione `###` non ha l’esempio interattivo richiesto dal modello. Aggiungi un blocco `:::example`. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | Una sezione generata contiene testo fuori dai delimitatori `<!-- docara:generated -->`. Modifica i sorgenti o il programma che genera la sezione e rieseguilo. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | Il modello non contiene titoli nella lingua della pagina e la pagina non viene verificata. Aggiungi al campo `heading` delle sezioni i titoli in quella lingua. |
| `QA_DRY_RUN_REQUIRED` | `docara qa` è stato eseguito senza `report` o `review-packet` e senza `--dry-run` e un percorso `--page` preciso. Per valutare la documentazione usa `docara qa report`. Per una verifica nel browser usa `docara qa <kind> <id> --dry-run --page=<address>`. |

## Se il codice non è nel riferimento

Il riferimento raccoglie prima di tutto i codici più comuni per autori e responsabili del sito. Alcuni codici interni della build, dei componenti Smart e del file di blocco del Framework sono spiegati solo nel messaggio di errore. Il repository Docara tiene l’elenco dei codici senza descrizione in `docs/diagnostic-code-coverage.json` e lo aggiorna insieme al codice.

Se il codice non è documentato, leggi il testo che lo segue. Quasi sempre indica il file e il campo interessati. Se non basta, consulta [Risoluzione dei problemi](/it/troubleshooting/) oppure apri una segnalazione nel [repository Docara](https://github.com/simai/docara/issues) allegando il messaggio completo.
