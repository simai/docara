# Risoluzione dei problemi

Individua il sintomo, correggi il sorgente Markdown o JSON e ripeti la build. I file in `build_local` e `build_production` vengono sostituiti a ogni build.

Se un comando mostra un codice tra parentesi quadre, ad esempio `[FRONT_MATTER_KEY_UNKNOWN]`, cercalo nel [riferimento dei codici di errore](/it/reference/errors/) per conoscere la causa e la correzione.

## Composer non trova la versione 3.x

Il messaggio `Root composer.json requires simai/docara ^3.0, found simai/docara[... v2.18.2] but it does not match the constraint` indica che Composer vede soltanto la serie 2.x. Docara 3.x è disponibile su Packagist. Le cause più comuni sono i metadati obsoleti nella cache di Composer e una voce `repositories` in `composer.json` che punta al vecchio repository. Rimuovi la voce obsoleta, svuota la cache e riprova:

```bash
composer clear-cache
composer require simai/docara:^3.0
```

## Composer richiede un’estensione PHP

Il messaggio `simai/docara requires ext-intl * -> it is missing from your system` indica che manca un’estensione. Docara usa `ctype`, `dom`, `intl`, `json`, `libxml` e `mbstring`. Installa l’estensione per la versione di PHP indicata da `php -v` e verifica che compaia nell’output di `php -m`.

## Il comando init rifiuta di creare il progetto

`Initialization requires an empty target directory` indica che la directory contiene già dei file. `init` accetta una directory vuota oppure una directory con i soli file prodotti da `composer require` (`composer.json`, `composer.lock` e `vendor/`). Ammette anche `.git/`, `.gitignore`, `.gitattributes` e `.DS_Store`. Crea il progetto in una nuova directory o sposta altrove gli altri file.

`Detected an existing Docara project` indica che il progetto esiste già. Esegui `docara update` per aggiornare i file di servizio o `docara upgrade` per cambiare versione di Docara. Consulta [Aggiornare Docara](/it/build/update/).

## La build non trova Node.js

Il codice `COMPOSITION_RECIPE_RUNTIME_REQUIRED` indica che il comando `node` non è disponibile. Per comporre le pagine, la build esegue il codice di SIMAI Framework in Node.js 20 o successivo. Installa Node.js o indica il percorso dell’eseguibile:

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

Node.js serve solo sulla macchina che genera il sito. Il sito statico funziona anche su un server privo di Node.js.

## La build si ferma durante la validazione JSON

Cerca nel messaggio di errore il nome del file, il JSON Pointer e il codice `SCHEMA_VALIDATION_FAILED`.

1. Controlla virgole, virgolette e tipo del valore.
2. Verifica il campo nel [riferimento degli schemi](/it/reference/schemas/).
3. Rimuovi i campi sconosciuti anche se pensi di utilizzarli in seguito.
4. Esegui di nuovo `php vendor/bin/docara build local`.

Se hai modificato le impostazioni di una sezione, controlla il file `section.json` più vicino. Per una singola pagina, controlla il relativo file `<page>.page.json`.

Il codice `SECTION_DESCRIPTOR_LEGACY_NAME` segnala un file con il vecchio nome `_section.json`. Rinomina il file indicato in `section.json` e conserva soltanto il nome canonico. Gli altri errori di validazione dei file si trovano tra i [codici generali](/it/reference/errors/#codici-generali).

## La pagina si apre senza stili

Apri l’anteprima via HTTP, evitando di aprire il file HTML con `file://`:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Nella scheda Rete controlla che il browser carichi il CSS e il JavaScript del Core dalla revisione esatta e i file locali in `_docara/framework`. In ServBay o in un altro server web locale, imposta la radice del sito su `build_local` o `build_production`. La directory dei sorgenti non è la radice da servire.

## L’anteprima mostra ancora la vecchia versione

Con `--no-build` il server mostra l’ultima build disponibile. Interrompi l’anteprima con `Ctrl+C` e riavvia `serve` senza il flag:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Se Docara chiede di svuotare la directory di destinazione e rifiuti, l’anteprima non parte. In questo modo eviti di scambiare una build precedente per quella appena richiesta.

## Un percorso annidato o un componente restituisce 404

In locale usa `docara serve`. Il router integrato di sola lettura gestisce gli URL leggibili e gli identificatori con punti, inclusi i percorsi dei componenti come `/it/components/blocks/alert/`.

Su un server esterno configura la risoluzione standard di ogni directory verso il relativo `index.html`. Evita le riscritture verso PHP e le richieste dirette ai sorgenti Markdown.

## La build rifiuta un componente

Apri il [catalogo dei componenti](/it/components/) e cerca l’identificatore esatto:

- Una voce `supported` include la sintassi utilizzabile e un esempio interattivo.
- Una voce non disponibile spiega il motivo, l’alternativa sicura e le condizioni di ammissione.
- Rimuovi le proprietà sconosciute.
- `FRAMEWORK_PROP_MANAGED` indica un campo calcolato da Docara.
- In presenza di `FRAMEWORK_COMPONENT_UNSUPPORTED`, evita di sostituire il componente con un elemento personalizzato simile per aggirare il controllo.

Trovi i codici nella sezione [Componenti e proprietà](/it/reference/errors/content/#componenti-e-proprieta).

Le pagine generate del catalogo riportano la sintassi esatta dei componenti supportati. I vecchi percorsi mantenuti a mano possono essere obsoleti.

## La ricerca non trova una pagina

Controlla il valore finale delle impostazioni ereditate:

```json
{
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Dopo la modifica rigenera il sito. `search.enabled` abilita l’interfaccia di ricerca, mentre `search.indexed: false` esclude una singola pagina dall’indice.

## verify-static segnala un link interrotto

Correggi il link nel sorgente Markdown e ripeti la build di produzione:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Usa il percorso pubblico finale, ad esempio `/section/page/`, al posto del percorso del file `page.md`. Se il link contiene `#fragment`, verifica l’effettivo attributo `id` del titolo nella pagina generata. Per le annotazioni `@...` nel rapporto consulta [Verifica della build](/it/reference/errors/verify-static/).

## Nella pagina si mescolano due temi

Evita di inserire classi personalizzate `theme-light` o `theme-dark` nel Markdown. Seleziona il tema nelle preferenze di lettura, azzera la scelta salvata e prova la modalità `system`. Per i colori dell’interfaccia usa i token di SIMAI Framework.

## La porta dell’anteprima è occupata

Interrompi il processo precedente con `Ctrl+C` oppure scegli un’altra porta:

```bash
php vendor/bin/docara serve local --host=localhost --port=8010
```

Per trasferire un sito esistente, segui la [procedura di migrazione](/it/migration/).
