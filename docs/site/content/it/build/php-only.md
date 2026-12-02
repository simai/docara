---
description: "Genera il sito statico, esplora i file prodotti e scopri come Docara include stili e script, elabora le pagine e rende la build riproducibile."
tags: [build, sito-statico, riproducibilità, cache]
---

# Generare il sito

La build richiede PHP 8.2 o successivo, Composer e Node.js 20 o successivo. PHP legge Markdown e impostazioni, Node.js esegue il runtime Composition Recipe e Docara scrive le pagine HTML. Il pacchetto Docara include la distribuzione fissata di SIMAI Framework e non richiede una copia separata.

```bash
php vendor/bin/docara build local
php vendor/bin/docara build production
```

Se `node` non compare nel `PATH`, imposta `DOCARA_NODE_BINARY=/path/to/node`. Non occorre installare dipendenze npm del sito.

Il primo argomento identifica l’ambiente. Il valore predefinito è `local`. Il risultato viene scritto nella directory `build_<environment>`, immediatamente sotto la radice del sito.

Il generatore può svuotare soltanto una directory sicura con nome `build` o `build_*`. Se rileva un link simbolico, un percorso esterno alla radice o una sovrapposizione con gli input, interrompe la build prima di rimuovere il risultato esistente.

Per ospitare il sito bastano i file HTML, CSS e JavaScript serviti dal server web. L’hosting non richiede PHP, Composer o Node.js. Per un sito ordinario non occorre codice PHP specifico del progetto.

## Elaborare le pagine generate

Con `page_transforms` puoi indicare comandi da eseguire sul sito prima che Docara lo misuri, ad esempio per evidenziare il codice durante la build. Ogni comando viene eseguito dalla radice del progetto e riceve come ultimo argomento la directory del sito, dove modifica direttamente le pagine:

```json
{
  "page_transforms": [
    {"command": ["node", "scripts/highlight-code.mjs"]}
  ]
}
```

I comandi vengono eseguiti in ordine dopo la scrittura delle pagine e prima del rapporto sulle prestazioni e dei riscontri della build. In questo modo `verify-static` verifica le pagine nella forma che assumeranno una volta pubblicate. Un codice di uscita diverso da zero interrompe la build con `PORTABLE_PAGE_TRANSFORM_FAILED`. La verifica continua a rifiutare le pagine modificate a mano dopo la build.

## Contenuto della directory generata

La directory contiene pagine HTML, copie delle risorse dei contenuti e risorse di servizio del Framework. Accanto alla directory pubblica, Docara scrive i riscontri che descrivono come è stato generato il sito:

```text
build_production/                  da pubblicare per intero
  index.html
  404.html                         pagina per gli indirizzi inesistenti
  section/page/index.html
  _docara/search-index.json
  _docara/search.js
  _docara/docara-shell.<sha256>.css   stili condivisi per il primo rendering, più file per pagina
  _docara/framework/
  _docara/vendor/simai-framework/runtime/<revision>/
  old/route/index.html
build_production.docara/           riscontri della build, da conservare fuori dall’hosting
  resolved-page-plans.json
  redirects.json
  locale-routes.json
  performance.json
  examples.json
  …
```

Puoi copiare `build_production/` direttamente sull’hosting perché non contiene file di servizio della build. I comandi `verify-static`, `build --page` per rigenerare una pagina, `preview` e `inspect` leggono i riscontri da `build_production.docara/`. Docara 3.0.0 li salvava in `.docara/` all’interno della build. Queste build rimangono verificabili. Una nuova build scrive i riscontri all’esterno.

In `_docara/vendor/` vengono inclusi i file usati dalle pagine. Mermaid viene pubblicato se una pagina contiene un diagramma, KaTeX con i caratteri se c’è una formula, le famiglie Rounded e Sharp se richieste dal markup, dagli script degli esempi o dagli stili del sito, e il CSS completo `utility.full.css` del Framework se una pagina lo richiama. Ogni libreria è accompagnata dalla licenza. Il sottoinsieme delle icone, il catalogo Outlined e il carattere completo Outlined sono sempre inclusi perché i componenti Smart possono scegliere nel browser icone estranee al sottoinsieme. `verify-static` ricalcola la selezione a partire dalle pagine e segnala `@vendor-asset-selection` se un file richiesto manca o differisce da quello del pacchetto.

Il catalogo statico in `_docara/vendor/docara/icon-catalog/` contiene tutte le icone Material Symbols per ogni combinazione di famiglia (`outlined`, `rounded`, `sharp`), spessore (`light`, `regular`, `medium`) e riempimento. Ogni file pesa circa 0,3 MB. Il browser carica solo le combinazioni richieste. Per una pagina ordinaria basta il sottoinsieme Outlined. Per altre famiglie, spessori o riempimenti, il browser carica un file per combinazione, evitando il carattere completo da 3,5–5,3 MB. Il carattere completo serve quando un’icona usa un altro spessore (come `bold`), una gradazione (`grade`) o una dimensione ottica personalizzata.

Puoi servire l’HTML con un normale server statico. Imposta `base_url` sul prefisso di pubblicazione: `/` per la radice del dominio o un percorso come `/project/docs/` per una sottodirectory.

I file della ricerca vengono creati solo se almeno una pagina ha `search.enabled: true`. L’indice viene generato prima di svuotare la destinazione ed è validato rispetto allo schema JSON. Contiene esclusivamente URL delle pagine pubblicate, lingua, titoli, descrizioni, percorsi di navigazione e testo visibile. Il browser lo carica su richiesta. Indice e runtime usano revisioni di query SHA-256 indipendenti.

Il verificatore legge `base_url` da `resolved-page-plans.json`. Per individuare un file nella directory generata rimuove il prefisso di distribuzione solo se coincide esattamente e rifiuta percorsi assoluti simili o esterni.

Il verificatore richiede lo schema esatto del manifest, un elenco non vuoto di pagine e la corrispondenza tra i valori `output`, il riscontro dei reindirizzamenti e tutti i file HTML. Rifiuta output mancanti, duplicati, aggiuntivi o costituiti da link simbolici o fisici. L’elemento HTML `<base>` è vietato per assicurare che il verificatore e il browser risolvano allo stesso modo i percorsi relativi negli attributi `href` e `src` tra virgolette.

Il file `404.html` mostra «Pagina non trovata» con l’interfaccia del sito. È registrato in `resolved-page-plans.json` con `"not_found": true` e usa indirizzi dalla radice. Non compare nell’indice di ricerca, in `sitemap.xml`, in `llms.txt` o in `_docara/page-metadata.json`. Per configurarlo sul server consulta [Pagina 404](/it/build/hosting/#pagina-404).

Se `redirects_file` è valorizzato, il riscontro `redirects.json` registra lo SHA-256 del sorgente, la lingua, la versione della documentazione, `base_url`, gli URL di origine e destinazione e l’output di ogni reindirizzamento. L’HTML generato include il link canonico, `noindex`, un meta refresh e un link visibile alla stessa destinazione interna.

Il verificatore confronta i link locali con `#fragment` con gli `id` effettivi dell’HTML, sia quando il frammento è espresso in Unicode sia con codifica percentuale. Le annotazioni principali sono:

| Annotazione | Causa |
| --- | --- |
| `@duplicate-html-id` | Uno stesso `id` compare più volte nella pagina |
| `@missing-fragment` | Il link locale punta a un’ancora inesistente |
| `@unsafe-fragment-encoding` | Il frammento contiene una codifica percentuale errata o testo UTF-8 non valido |

Ciascuna di queste annotazioni fa fallire la verifica.

Il file di blocco corrente include localmente i file di SIMAI Framework richiesti da Docara: Core, utilità utilizzate, moduli webpack e di lingua necessari, Inter, Material Symbols e risorse Smart ammesse. La pagina non deve scaricarli da una CDN durante l’esecuzione.

Prima del primo rendering, l’Asset Planner di produzione condiviso di SIMAI Framework analizza l’HTML finale con le stesse regole di `distr/rule/rule.json` usate dal loader dinamico. Risolve le dipendenze e inserisce i CSS necessari alla pagina e al layout di Docara rispettando l’ordine della cascata.

I CSS sono pubblicati in più file condivisi `docara-shell.<sha256>.css` il cui nome dipende dal contenuto. Dopo aver generato tutte le pagine, Docara raggruppa i CSS che ricorrono insieme: una parte comune a tutto il sito, altri file per combinazioni frequenti di componenti e piccoli file per le risorse rare. Ogni pagina carica solo i propri CSS, in media 4–6 file invece di una cinquantina. Il browser li riutilizza nelle pagine successive. Il peso complessivo dei file è limitato al doppio della dimensione totale dei CSS sorgenti distinti del sito.

La cascata resta invariata. Ogni file concatena i byte esatti dei CSS sorgenti. Due CSS possono essere riordinati solo se ciò non influisce su alcuna dichiarazione: non devono condividere proprietà nello stesso livello della cascata né regole con lo stesso nome, come `@keyframes`, `@property` o `@font-face`. Le notazioni abbreviate, le proprietà logiche e fisiche collegate e gli alias con prefisso vengono considerati insieme. L’ordine dei livelli è stabilito da `core.css`, caricato prima degli altri file. Le regole che l’analisi non riconosce mantengono la loro posizione. I moduli JavaScript necessari vengono collegati prima del Core, nell’ordine delle dipendenze. `window.SF_PRELOADED` elenca solo le risorse effettivamente pubblicate. Dopo il primo rendering il loader evita di caricarle di nuovo e gestisce soltanto il contenuto aggiunto successivamente.

Docara è il primo progetto a usare questo meccanismo condiviso di build. Non mantiene un elenco separato dei componenti del Framework. I progetti senza pianificazione di produzione usano ancora il caricamento dinamico con `sfPath`, `sfSmartPath`, `core.css` e `core.js`. Per una risorsa necessaria al primo rendering che l’HTML finale non rende identificabile, puoi usare l’attributo facoltativo `data-sf-require`.

Le risorse iniziali includono anche i sottoinsiemi di Inter e Material Symbols usati dalla pagina. Un normale blocco di codice delimitato ha un’intestazione della lingua generata sul server con le stesse dimensioni della barra di copia interattiva finale. Il contenuto è subito disponibile e la registrazione successiva dei componenti non modifica le dimensioni della struttura della pagina o dei blocchi di codice.

Mentre Inter viene caricato, il Framework usa un carattere locale con metriche compatibili. Testo e controlli mantengono dimensioni naturali e il cambio di carattere non sposta intestazione, menu o colonne. Non servono altezza fissa dell’intestazione, occultamento della pagina o una cache aggiuntiva del progetto.

Per ogni pagina HTML, `resolved-page-plans.json` include un riscontro separato delle risorse del Framework: input e SHA-256, ordine dei JavaScript, moduli precaricati, hash del contenuto HTML e nomi pubblici dei CSS generati nell’ordine in cui vengono collegati. `verify-static` ricalcola ogni piano dall’HTML finale e rifiuta precaricamenti ingiustificati, CSS modificati, risorse mancanti, riscontri obsoleti e ordini diversi. In modalità di produzione con selezione esatta, `utility.full.css` non viene pubblicato.

Su un hosting statico puoi distinguere due politiche di cache:

- Per i file con SHA-256 nel nome, usa `Cache-Control: public, max-age=31536000, immutable`.
- Per l’HTML, ometti `immutable` e usa la normale convalida con `ETag` o `Last-Modified`.

Questa pianificazione non rende automaticamente disponibile un componente a monte. L’ammissione dipende dal manifest, dalle regole del fornitore e dal file di blocco esatto.

Prima di dichiarare un rilascio pubblico o una build pronta per la produzione occorre accettare separatamente l’artefatto specifico e le sue condizioni di distribuzione.

### Cosa registra la build

Il riscontro `build_production.docara/resolved-page-plans.json` conserva la configurazione effettiva di ogni pagina e l’origine dei valori. Il file `_docara/component-catalog.json` registra i componenti disponibili nella build specifica.

## Riproducibilità

Con lo stesso Markdown, gli stessi file JSON, lo stesso file di blocco del Framework e la stessa versione del generatore, due build devono produrre un risultato identico byte per byte.

Docara non scrive nell’output portabile la data corrente né percorsi assoluti locali. Se disponibile, `_docara/page-metadata.json` usa la cronologia Git dei sorgenti esatti. Una distribuzione Composer senza `.git` imposta `updated_at`, `revision` e `author` a `null`. La data di estrazione o di modifica dei file non compare nel risultato pubblico. Per ogni pagina, il riscontro `build_production.docara/resolved-page-plans.json` contiene:

- la configurazione finale;
- l’elenco ordinato dei file di input con SHA-256;
- l’origine di ciascun valore;
- l’hash canonico del piano;
- le chiamate normalizzate ai componenti;
- il piano esatto delle risorse;
- il percorso del file generato e l’URL pubblico.

Per verificare la riproducibilità, genera due volte il sito in directory vuote e confronta gli hash degli alberi di file. Una modifica a un input o al file di blocco deve produrre una variazione spiegabile nel piano interessato.

Se la ricerca è attiva, `content_sha256` in `_docara/search-index.json` è calcolato sui documenti canonici. La revisione nella query di `_docara/search.js` deriva dai byte del runtime. Le modifiche ai contenuti e al codice della ricerca invalidano così la cache in modo indipendente e riproducibile.

Il CSS della struttura permanente combina le risorse fissate del Framework con `declarative-shell.css` in file condivisi `docara-shell.<sha256>.css`, denominati in base ai byte esatti. Il raggruppamento dipende solo dagli insiemi di CSS delle pagine. A parità di build si ottengono gli stessi file. Il riscontro della shell registra i CSS sorgenti, i file collegati e il loro ordine, i moduli precaricati e l’hash di ciascun file. Una modifica al contenuto produce un nome diverso. La rigenerazione di una singola pagina con `build --page` riusa i file pubblicati e ne aggiunge solo per l’insieme modificato. Una build completa ricalcola i gruppi per tutto il sito.

Se configuri i reindirizzamenti, anche il riscontro `redirects.json` registra le voci canoniche, lo SHA-256 del sorgente normalizzato, la lingua, la versione della documentazione e `base_url`. Formattazione e ordine delle voci nel JSON sorgente non cambiano il risultato.

## Vedi anche

- [Verificare la build](/it/build/verify/) per conoscere i controlli di `verify-static`
- [Configurare l’hosting](/it/build/hosting/)
- [Anteprima locale](/it/build/local-preview/)
