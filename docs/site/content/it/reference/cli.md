---
description: "Comandi della CLI di Docara per costruire, verificare, visualizzare in anteprima e aggiornare il sito o usare l’SDK. Si eseguono nella directory del progetto con php vendor/bin/docara."
---

# Comandi della CLI

Esegui i comandi dalla directory che contiene `docara.json` e `simai-framework.lock.json`, usando il comando locale `php vendor/bin/docara`. `docara` senza argomenti e `docara list` senza un tipo elencano i comandi disponibili. `docara --version` mostra la versione installata. Le opzioni comuni di Symfony Console, come `--help`, `--quiet` e `--verbose`, sono omesse in questa pagina.

L’opzione `--json` dei comandi dell’SDK per sviluppatori e agenti IA restituisce il risultato dell’operazione in un formato stabile leggibile dalle macchine e un codice di uscita.

## `init`

```bash
php vendor/bin/docara init [path] [--template=minimal|showcase|set] [--lang=en|ru] [--set=<id>]
```

Crea un progetto in una directory vuota o che contiene solo i file locali verificati `composer.json`, `composer.lock` e `vendor/` con `simai/docara`. Il percorso può essere assoluto o relativo. Per impostazione predefinita viene usata la directory corrente.

- `--template` (`-t`) — modello iniziale: `minimal` (predefinito, con pagina iniziale, guida alla scrittura e pagina dei componenti), `showcase` (catalogo dei componenti, pagina di destinazione, guide annidate ed esempi Smart del progetto) o `set` (sito di un set di SIMAI Framework con panoramica, collegamento, componenti, demo e modifiche).
- `--lang` (`-l`) — lingua dei contenuti iniziali: `en` (predefinita) o `ru`. Il modello `showcase` è disponibile solo con `--lang=ru`. Con `--lang=en` il comando termina con un errore senza scrivere file.
- `--set` — per `--template=set`, ID del set nel relativo `set.json`, per esempio `view` (predefinito: `my-set`). Il modello lo inserisce nelle istruzioni di collegamento e nei titoli. Deve iniziare con una lettera e contenere soltanto lettere latine minuscole, cifre e trattini. In caso contrario il comando termina senza scrivere file.
- `--update` (`-u`) — protezione dagli aggiornamenti accidentali. Il comando termina con un errore, non crea file e indica la sequenza esplicita `update --verify`, poi `--dry-run`, infine `--apply`.

## `build`

```text
php vendor/bin/docara build [environment] [--page=/public/url/]
```

L’ambiente predefinito è `local` e il risultato si trova in `build_<environment>`. Per produrre la versione da pubblicare usa `build production`. La build è atomica: se fallisce, il risultato precedente rimane disponibile.

`--page` ricostruisce rapidamente una singola pagina esistente dopo una prima build completa:

```bash
php vendor/bin/docara build production --page=/it/components/inline/badge/
```

Docara verifica le ricevute accettate della build completa, seleziona il percorso prima di compilare le altre pagine e genera l’HTML con lo stesso PageBuilder. Navigazione e ricerca provengono dalla build completa accettata. Dopo aver aggiunto, eliminato o rinominato pagine, modificato il menu, `docara.json` o il file di blocco del Framework, esegui una build completa senza `--page`.

Se `docara.json` specifica `site_url`, la build genera anche `sitemap.xml`, `robots.txt` e `llms.txt`, riferimenti `canonical` e `hreflang` assoluti e tag Open Graph. Consulta [Indirizzo del sito e motori di ricerca](/it/settings/site-address/).

## `verify-static`

```text
php vendor/bin/docara verify-static [directory] [--receipts=DIR]
```

Senza argomenti verifica `build_production`. Le ricevute vengono lette dalla directory adiacente `<directory>.docara/`. Con `--receipts` puoi indicarla esplicitamente, per esempio per una copia già presente sull’hosting. Il comando legge la directory statica, le ricevute e il manifest senza eseguire codice PHP del progetto. Stampa un JSON con `html_pages`, `local_references_checked` e l’elenco `broken`. Consulta [Verificare la build](/it/build/verify/).

Con `site_url` verifica anche che `sitemap.xml`, `robots.txt` e `llms.txt` siano validi, che gli indirizzi siano sotto `site_url`, che ogni indirizzo nella sitemap corrisponda a una pagina indicizzabile e che nessuna pagina indicizzabile sia omessa. Gli errori riportano `reference: "@discovery-files"`.

## `portal-artifact`

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

Prepara una build per il portale (sezione `portal` in `docara.json`) da `build_<environment>`. Genera l’archivio `<product>-<version>-portal.tar.gz`, il relativo `.sha256` e la ricevuta `simai.io.portal-artifact`. Senza argomenti legge `build_production`. Senza `--output` scrive in `build_<environment>.portal/`. Prima verifica per ogni pagina lingua, titolo, descrizione, `canonical` sotto `site_url`, collegamento alla pagina iniziale del portale e uso di una sola coppia del Framework. Consulta [Build per un portale](/it/build/portal/).

## `serve`

```text
php vendor/bin/docara serve [environment] [--host=localhost] [--port=8000] [--no-build]
```

Costruisce l’ambiente scelto e avvia il server integrato di PHP. `--host` specifica l’indirizzo (predefinito: `localhost`), `--port` (`-p`) la porta (predefinita: `8000`). Con `--no-build` serve la directory già costruita e verificata senza ricostruirla. Arrestalo con `Ctrl+C`.

## `capabilities`

```bash
php vendor/bin/docara capabilities [--json]
```

Restituisce versione e revisione esatte dell’installazione, versione di `docara.ai_contract`, comandi e opzioni effettivi, schemi, tipi SDK, ricevute e funzionalità di tracciamento, aggiornamento e ripristino. I dati provengono dall’applicazione e dal registro degli schemi. Anche gli agenti IA usano lo stesso elenco di comandi. `--json` stampa il risultato in JSON.

## `doctor`

```bash
php vendor/bin/docara doctor [--json]
```

Verifica i contratti attivi del progetto, dalla configurazione ai registri dei componenti Smart, degli artefatti di design, dei binding e degli schemi. Ne riporta le impronte. `--json` stampa il risultato in JSON.

## `upgrade`

```bash
php vendor/bin/docara upgrade [path]
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.0.1 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
php vendor/bin/docara upgrade --rollback=<id|latest> --json
```

Su richiesta esplicita, `upgrade` seleziona e verifica una versione stabile patch o minor compatibile con la major corrente e i vincoli di Composer. Prima dell’applicazione il candidato supera doctor, validazione, sincronizzazione del motore, build di produzione e `verify-static`. In caso di errore vengono ripristinati il file di blocco originario, le dipendenze, il motore e la build verificata.

- `--check` — controlla se è disponibile un aggiornamento compatibile;
- `--to` — indica una versione stabile esatta `X.Y.Z`;
- `--dry-run` — prepara, verifica e salva un piano immutabile;
- `--apply` — applica il piano identificato dal suo SHA-256, se gli input non sono cambiati;
- `--rollback` — ripristina senza rete un aggiornamento applicato, indicandone l’ID o `latest`;
- `--json` — restituisce il risultato in JSON.

Le versioni major diverse, i riferimenti mobili e i piani obsoleti vengono rifiutati. Per una major diversa viene restituito `MAJOR_UPGRADE_REQUIRED`. Consulta [Passare da 2.x a 3.0](/it/build/update/#aggiornare-da-2-x-a-3-0).

## `update`

```bash
php vendor/bin/docara update [path] --verify
php vendor/bin/docara update [path] --dry-run
php vendor/bin/docara update [path] --apply
php vendor/bin/docara update [path] --rollback=<id|latest>
```

Sincronizza `.docara/engine`, di proprietà del pacchetto, con la versione installata. Senza opzioni di azione esegue `--verify`. È consentita una sola azione alla volta.

- `--verify` verifica la titolarità dei file e segnala eventuali modifiche;
- `--dry-run` crea un piano vincolato all’hash e mostra le operazioni esatte. `--diff` è un alias;
- `--apply` applica solo il piano invariato, sostituisce atomicamente lo stato gestito dal motore e salva i dati per il ripristino;
- `--rollback` verifica il manifest e gli hash, poi ripristina lo stato precedente del motore;
- `--adopt` è ammessa solo insieme a dry-run, per acquisire esplicitamente un progetto privo di manifest di titolarità;
- `--json` restituisce una risposta stabile leggibile dalle macchine e un codice di uscita.

L’aggiornamento non sovrascrive `content/**`, `assets/**`, `docara.json`, `section.json`, `.page.json`, i file delle lingue o il `composer.lock` del progetto utilizzatore.

## `list`

```bash
php vendor/bin/docara list [kind] [--json]
```

Senza un tipo elenca i comandi. Con un tipo elenca gli oggetti registrati nell’SDK: `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `fixture`, `state` o `schema`. Con `page` mostra i file Markdown delle pagine. `--json` stampa il risultato in JSON.

```bash
php vendor/bin/docara list page --json
```

## `inspect`

```bash
php vendor/bin/docara inspect <kind> <id> [--json]
```

Mostra un oggetto registrato con la sua titolarità e provenienza. I tipi ammessi sono `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `schema`, `fixture` e `state`. `--json` stampa il risultato in JSON.

```bash
php vendor/bin/docara inspect page /it/start/ --json
php vendor/bin/docara inspect source simai-framework:component.buttons --json
```

## `schema`

```bash
php vendor/bin/docara schema <kind> [--json]
```

Mostra lo schema JSON attivo di un elemento dell’SDK: `smart`, `layout`, `view`, `section`, `block`, `binding`, `authoring`, `documentation-source`, `documentation-tracking`, `capabilities`, `upgrade-plan`, `upgrade-result`, `upgrade-journal` o un file `*.schema.json`. `--json` stampa il risultato in JSON.

## `validate`

```bash
php vendor/bin/docara validate <kind> [id] [--json]
```

Verifica un progetto, una pagina, una fonte documentale, un componente Smart o un artefatto di design tramite gli stessi servizi usati dalla build di produzione. I tipi ammessi sono `project`, `page`, `source`, `smart`, `layout`, `view`, `section` e `block`. `--json` stampa il risultato in JSON.

```bash
php vendor/bin/docara validate project --json
php vendor/bin/docara validate page /it/start/ --json
```

Il file facoltativo `docara.authoring.json` assegna alle pagine i profili integrati `landing`, `article`, `tutorial`, `how_to`, `reference` o `explanation`. In sua assenza questa verifica non si applica. Il controllo segnala lacune strutturali misurabili e lascia una lista di domande sul contenuto con stato `review_required`, senza chiamare l’IA o modificare il Markdown. Consulta [Profili delle pagine](/it/authoring/page-profiles/).

## `scaffold`

```bash
php vendor/bin/docara scaffold page [<route>] --type=how_to --title="..." [--locale=it] [--json]
php vendor/bin/docara scaffold <kind> <id> [--locale=it] [--title="..."] \
  [--profile=how_to] [--source=<id>] [--entity=<key>] --dry-run [--json]
php vendor/bin/docara scaffold --apply=<plan-sha256> [--json]
```

Prepara un piano di creazione vincolato all’hash, da applicare esplicitamente. Il tipo è `smart`, `design` o `page`. `id` è l’identificatore dell’artefatto o il percorso della pagina relativo alla lingua. Senza `--dry-run` crea subito la pagina dal modello del suo tipo. Se ometti `<route>`, l’indirizzo deriva da tipo e titolo, per esempio `how-to/rotate-the-keys`. Consulta [Profili delle pagine](/it/authoring/page-profiles/#creare-una-pagina-per-tipo).

- `--locale` — lingua configurata per la pagina. Il valore predefinito è la lingua principale del sito;
- `--title` — titolo della pagina;
- `--type` — tipo di pagina, equivalente a `--profile`;
- `--profile` — profilo integrato della pagina;
- `--template` — modello di `docara.authoring.json`. La pagina riceve le sezioni nell’ordine previsto, come descritto in [Modelli di pagina](/it/authoring/page-templates/);
- `--source` — ID di una fonte documentale configurata;
- `--entity` — chiave stabile di un’entità della fonte;
- `--dry-run` — crea un piano deterministico da esaminare;
- `--apply` — ricontrolla gli input e applica il piano identificato dal suo SHA-256;
- `--json` — restituisce il risultato in JSON.

```bash
php vendor/bin/docara scaffold page guides/new-page \
  --locale=it --title="Nuova pagina" --profile=how_to --dry-run --json
php vendor/bin/docara scaffold --apply=<plan-sha256> --json
```

La creazione funziona solo se il file Markdown non esiste ancora. Per una pagina esistente modifica il file, poi esegui `validate`, la build e `verify-static`. Se indichi una fonte, il comando ricava dal contratto il titolo e la struttura misurabile, senza inventare API o esempi sconosciuti.

```bash
php vendor/bin/docara scaffold page /ru/components/new-component/ \
  --source=simai-framework --entity=component.new-component \
  --locale=it --profile=reference --dry-run --json
```

## `documentation`

```bash
php vendor/bin/docara documentation status [--source=<id>] [--kind=<kind>] [--status=<status>] [--json]
php vendor/bin/docara documentation accept --source=<id> --key=<key> \
  --route=<route> --example=<case>=<example-id> \
  --review=ai_verified|human_reviewed --dry-run [--json]
php vendor/bin/docara documentation accept --apply=<plan-sha256> [--json]
php vendor/bin/docara documentation linkage [--source=<id>] [--today=<yyyy-mm-dd>] [--json]
```

Le azioni sono `status`, `accept` e `linkage`. L’opzione facoltativa `documentation_tracking` confronta Markdown ed esempi condivisi con il contratto pubblico del progetto sorgente.

- `--source` — ID di una fonte documentale configurata;
- `--kind` — filtra per tipo di entità;
- `--status` — filtra il rapporto per stato;
- `--key` — chiave stabile di un’entità della fonte;
- `--route` — percorso pubblico della pagina nella lingua sorgente; non serve per una fonte `page_sources`, la cui chiave è già l’indirizzo della pagina;
- `--example` — associa un caso richiesto a un esempio con `case=example/id`. L’opzione è ripetibile;
- `--review` — `ai_verified` (predefinito) o `human_reviewed`;
- `--exclude-reason` — esclude intenzionalmente un’entità con una motivazione esplicita;
- `--dry-run` — crea un piano di accettazione vincolato all’hash;
- `--apply` — applica il piano identificato dal suo SHA-256;
- `--today` — giorno di riferimento per verificare le date dei nomi precedenti con `linkage`;
- `--json` — restituisce il risultato in JSON.

Se una fonte definisce `linkage`, il comando `linkage` confronta le pagine con un rilascio di SIMAI Framework secondo lo standard `simai.linkage`. Indica quali pagine descrivono unità modificate dopo il rilascio `since` e riporta la citazione del registro modifiche. La build scrive le stesse informazioni in `build_<environment>.docara/framework-linkage.json` e non si interrompe per i risultati.

`status`, `validate` e build leggono gli input. La build crea la ricevuta `build_<environment>.docara/documentation-status.json` e gli stati editoriali non la interrompono. Fa eccezione `documentation_tracking.strict_sections`: una pagina `changed` o `missing` in una sezione rigorosa interrompe la build e `status` termina con il codice 1. Per modificare `documentation.lock.json` serve un piano vincolato all’hash e rimasto invariato.

```bash
php vendor/bin/docara documentation status --source=simai-framework --kind=component --json
php vendor/bin/docara documentation accept \
  --source=simai-framework --key=component.buttons \
  --route=/it/components/buttons/ \
  --example=default=components/buttons/basic \
  --review=ai_verified --dry-run --json
```

## `translations`

```text
php vendor/bin/docara translations status [--locale=it] [--status=stale] [--kind=page|lang] [--check] [--json]
php vendor/bin/docara translations accept --locale=it --key=<key> --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --locale=it [--key=<key> ...] [--prefix=<prefix>] [--status=<status>] [--kind=page|lang] --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

Le azioni sono `status` e `accept`.

- `--locale` — lingua di destinazione;
- `--status` — filtra il rapporto per stato. Con `accept` accetta l’intera selezione del rapporto filtrato;
- `--kind` — `page` per le pagine, `lang` per le chiavi di `lang.json`. Senza `--kind`, `status` mostra entrambi i tipi e `accept` opera sulle pagine (`page`);
- `--key` — chiave di traduzione. Ripeti l’opzione per accettare più chiavi;
- `--prefix` — accetta tutte le chiavi `unverified` e `stale` con il prefisso specificato, per esempio la sezione `guide/`;
- `--review` — `ai_verified` (predefinito) o `human_reviewed`;
- `--exclude-reason` — esclude intenzionalmente una coppia lingua/chiave. Richiede sempre una motivazione esplicita;
- `--dry-run` — crea un piano di accettazione verificabile;
- `--apply` — applica atomicamente il piano identificato dal suo SHA-256;
- `--check` — per `status`: termina con un errore se un problema blocca il rilascio (una chiave duplicata, una pagina senza sorgente, una stringa dell’interfaccia senza traduzione inglese); per la CI;
- `--json` — restituisce il risultato in JSON.

Un solo `--key` senza `--prefix` e `--status` crea il piano per una singola chiave, che accetta anche `--exclude-reason`. Più chiavi, un prefisso o uno stato creano invece un piano per un insieme: `accepted` contiene gli elementi `unverified` e `stale` da accettare, mentre `skipped` contiene quelli selezionati in altri stati, lasciati invariati. Una selezione vuota produce `TRANSLATION_ACCEPT_SELECTION_EMPTY`.

Con `translation_tracking.mode: "publish-current"` la build pubblica soltanto traduzioni aggiornate ed elenca pagine e stringhe trattenute. Consulta [Sito multilingue](/it/authoring/multilingual-site/).

`status` legge soltanto i sorgenti e il file di blocco. Con `translation_tracking` attivo, anche una build normale crea la ricevuta `build_<environment>.docara/translation-status.json`. I problemi rilevati vengono segnalati senza interrompere la build. `--apply` modifica soltanto il file di blocco indicato e solo se tutti gli hash degli input corrispondono al piano.

## `locale`

```text
php vendor/bin/docara locale add <code> [--default] [--label=<label>] [--direction=ltr|rtl] [--dry-run] [--json]
```

L’azione è `add`. Come codice usa un tag BCP 47 con lingua di due o tre lettere, per esempio `en`, `de` o `fr-CA`.

- `--default` — imposta la lingua come predefinita (`default_locale`). Deve già esistere una pagina `content/<code>/index.md` pubblicata;
- `--label` — etichetta nel selettore delle lingue. Il valore predefinito è il nome della lingua nella lingua stessa;
- `--direction` — `ltr` o `rtl`. Il valore predefinito è la direzione di scrittura abituale della lingua;
- `--dry-run` — mostra tutte le modifiche senza scrivere file;
- `--json` — restituisce il risultato in JSON.

Il comando aggiunge la lingua a `docara.json`, crea `content/<code>/lang.json` e una bozza della pagina iniziale se la directory non contiene pagine. Attiva inoltre `translation_tracking`. Con `--default` assegna i prefissi agli indirizzi e registra in `redirects.json` i reindirizzamenti dai vecchi indirizzi della precedente lingua predefinita. La scrittura dei file è atomica. Consulta [Sito multilingue](/it/authoring/multilingual-site/).

## `atlas`

```bash
php vendor/bin/docara atlas [--json]
```

Mostra il Design Atlas deterministico costruito dai registri ammessi: artefatti di design, componenti Smart con i relativi preset e binding con le relative viste. `--json` stampa il risultato in JSON.

## `preview`

```bash
php vendor/bin/docara preview <target> [--page=/route/] [--selector=<id>] [--json]
php vendor/bin/docara preview <target> --watch [--interval=250] [--max-cycles=0]
```

Genera un’anteprima circoscritta usando il percorso di rendering di produzione. `target` è `smart`, `region`, `layout` o `page`.

- `--page` — percorso pubblico che determina il contesto di produzione;
- `--selector` — ID del componente Smart o nome della regione per circoscrivere l’anteprima;
- `--json` — restituisce il risultato in JSON;
- `--watch` — monitora le dipendenze dell’elemento usando solo PHP;
- `--interval` — intervallo tra i controlli in millisecondi (predefinito: `250`);
- `--max-cycles` — numero massimo di cicli di controllo. `0` continua fino all’interruzione.

## `test`

```bash
php vendor/bin/docara test <kind> <id> [--page=/route/] [--json]
```

Verifica e rende con PreviewKernel una fixture dichiarata di un componente Smart o di un layout. `kind` è `smart` o `layout`. `--page` specifica il percorso pubblico che determina il contesto di produzione e `--json` stampa il risultato in JSON.

## `qa`

```bash
php vendor/bin/docara qa report [--env=local] [--top=10] [--html] [--min-score=N] [--json]
php vendor/bin/docara qa review-packet [route] [--env=local] [--json]
php vendor/bin/docara qa <smart|region|layout> <id> --page=/route/ --dry-run [--json]
php vendor/bin/docara qa --finalize-reference=<draft> [--json]
php vendor/bin/docara qa --verify=<plan-sha256> [--json]
```

`qa report` verifica il sito costruito in `build_<env>/` e assegna alla documentazione un punteggio da 0 a 100. Mostra il totale, i punteggi per gruppo e l’elenco degli interventi prioritari, quindi scrive `build_<env>.docara/quality-report.json`. Prima costruisci il sito con lo stesso ambiente tramite `build <env>`.

- `--env` — ambiente della build da verificare. Il valore predefinito è `local`;
- `--top` — numero di elementi nell’elenco delle correzioni prioritarie. Il valore predefinito è 10;
- `--html` — scrive anche `build_<env>.docara/quality-report.html`, che non viene pubblicato;
- `--min-score` — modalità rigorosa: codice di uscita 1 e `QUALITY_SCORE_BELOW_MINIMUM` se il punteggio è inferiore alla soglia. Senza l’opzione vale `quality.min_score` di `docara.authoring.json`.

`qa review-packet` scrive le domande per la revisione dei contenuti di una pagina (con indirizzo) o del sito intero (senza indirizzo) in `build_<env>.docara/review-packets/`, insieme a testo, profilo e fonti. Risponde una persona o un assistente IA. Consulta [Qualità della documentazione](/it/authoring/documentation-quality/).

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/bin/docara qa review-packet /it/start/quick-start/ --env=production
```

I tipi `smart`, `region` e `layout` preparano o verificano un controllo facoltativo nel browser, di accessibilità e visivo su un’anteprima isolata generata come in produzione.

- `--page` — percorso pubblico della pagina da verificare, obbligatorio con `--dry-run`;
- `--dry-run` — pubblica l’anteprima e crea un piano deterministico degli scenari. Senza `--dry-run` e un `--page` non vuoto (e in assenza di `--verify` o `--finalize-reference`) il comando restituisce `QA_DRY_RUN_REQUIRED`;
- `--finalize-reference` — verifica una bozza di riferimento registrata e vincola il suo manifest a un nuovo piano immutabile;
- `--verify` — verifica un rapporto QA esterno usando lo SHA-256 del piano;
- `--json` — restituisce il risultato in JSON.

## Prima esecuzione con verifica

```bash
mkdir /path/to/site
cd /path/to/site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=ru
php vendor/bin/docara capabilities --json
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```
