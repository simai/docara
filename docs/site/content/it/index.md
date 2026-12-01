:::hero {space=6 layout=centered padding=2xl effect=text-flow}
# Crea un sito di documentazione con Markdown

Docara trasforma i file Markdown in un sito statico con menu, ricerca e supporto per più lingue. Controlla i link prima della pubblicazione. Puoi ospitare il sito su GitHub Pages o sul servizio di hosting che preferisci.

[Inizia](/it/start/quick-start/)

[Documentazione](/it/start/)
:::

::::grid {space=7 columns=3 gap=4}
:::card
### La documentazione come codice

```markdown
# Guida rapida
Installa il pacchetto e crea il sito.

1. composer require simai/docara
2. docara init .
```

I testi sono semplici file Markdown conservati insieme al progetto. Per aggiornare una pagina basta modificare il file. GitHub conserva la cronologia e le modifiche si possono rivedere in una pull request.
:::

:::card
### Un sito statico pronto da pubblicare

:icon[check_circle]{scheme=success} Generazione del sito\
:icon[check_circle]{scheme=success} Verifica dei link e della ricerca\
:icon[check_circle]{scheme=success} Pubblicazione su GitHub Pages

Puoi generare il sito direttamente su GitHub e pubblicarlo su GitHub Pages o su un altro hosting. Le pagine si caricano rapidamente perché sono file statici, senza server applicativo né database. Su GitHub Pages l’hosting è gratuito.
:::

:::card
### Blocchi pronti all’uso

:badge[Passaggi]{size=1} :badge[Schede]{size=1} :badge[Pannelli a schede]{size=1} :badge[Diagrammi]{size=1} :badge[Tabelle]{size=1}
:badge[Avvisi]{size=1} :badge[Sezione introduttiva]{size=1} :badge[Colonne]{size=1} :badge[Esempi]{size=1}

Combina i blocchi per creare pagine di riferimento, guide e pagine di presentazione.
:::
::::

## Come funziona

::::grid {columns=3 gap=4}
:::card
### 1. Scrivi in Markdown

```markdown
## Installazione
Esegui nel terminale:
`composer require simai/docara`
```

Ogni pagina è un file nella cartella `docs/`. Anche i blocchi si scrivono in Markdown, per esempio `:::steps`,
`:::tabs`, `:::card`.
:::

:::card
### 2. Invia le modifiche a GitHub

```bash
git commit -m "Aggiunge la pagina di installazione"
git push
```

Usa `git push` o apri una pull request, come per il codice.
:::

:::card
### 3. Il sito si aggiorna automaticamente

```text
✓ Generazione   ✓ Verifica   ✓ GitHub Pages
```

GitHub Actions genera il sito, lo verifica e lo pubblica su GitHub Pages. Se la verifica fallisce, resta online la versione precedente.
:::
::::

:::container {width=full space=7}
Trovi il file del workflow per GitHub Actions nella guida alla
[generazione in CI](/it/build/ci/).
:::

## I blocchi di una pagina

Gli esempi qui sotto sono interattivi. Apri la scheda Markdown per vedere il sorgente di ciascun esempio.

:::::tabs
### Passaggi

::::example
```markdown
:::steps {current=2}
1. Crea il progetto.
2. Aggiungi le pagine.
3. Pubblica il sito.
:::
```
::::

### Schede

::::example
```markdown
::::grid {columns=3}
:::card
#### Markdown

Le pagine sono file di testo con titoli ed elenchi.
:::

:::card
#### JSON

Impostazioni del sito, delle sezioni e delle pagine.
:::

:::card
#### PHP

Un solo pacchetto Composer per generare e verificare il sito.
:::
::::
```
::::

### Pannelli a schede

::::example
````markdown
:::tabs
### Composer
```bash
composer require simai/docara:^3.0
```
### Archivio
Scarica l’archivio ed estrailo in una cartella vuota.
### Risultato
Troverai il sito pronto nella cartella di build.
:::
````
::::

### Codice

::::example
`````markdown
````php {title="config/site.php" highlight=3 numbers}
return [
    'name' => 'Docara',
    'locale' => 'it',
];
````
`````
::::

### Terminale

::::example
`````markdown
````bash {layout=terminal}
composer require simai/docara:^3.0
php vendor/bin/docara init .
php vendor/bin/docara build production
````
`````
::::

### Albero dei file

::::example
```markdown
:::tree
- content
  - it
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
::::

### Diagramma

::::example
```markdown
:::diagram {title="Pubblicazione di una pagina di documentazione" label="La bozza Markdown passa alla generazione del sito. Se le verifiche hanno esito positivo, la pagina viene pubblicata. In caso contrario si correggono gli errori e si genera di nuovo il sito."}
flowchart LR
  draft[Bozza Markdown] --> build(Generazione del sito)
  build --> check{Verifiche superate?}
  check -->|Sì| publish[Pubblicazione]
  check -->|No| fix[Correzione degli errori]
  fix --> build
:::
```
::::

### Sezione espandibile

::::example
```markdown
:::details
#### Cosa fare se la build si interrompe?

Docara indica il codice di errore, il file interessato e cosa correggere. Modifica il file e riavvia la build.
:::
```
::::

### Avviso

::::example
```markdown
:::alert {type=info}
#### Informazioni utili

Puoi proseguire normalmente.
:::
```
::::
:::::

## Per i team e i progetti più grandi

::::grid {space=7 columns=3 gap=2}
:::card
:icon[translate]{size=2 container=square variant=tonal scheme=primary}

#### [Più lingue](/it/authoring/multilingual-site/)

Ogni lingua ha la sua cartella. Docara individua le traduzioni che non riflettono più l’originale e può pubblicare solo le pagine aggiornate.
:::

:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [Ricerca senza server](/it/settings/search/)

L’indice viene generato insieme al sito. La ricerca avviene nel browser di chi legge, senza inviare le richieste a un servizio esterno.
:::

:::card
:icon[dark_mode]{size=2 container=square variant=tonal scheme=primary}

#### [Preferenze di lettura](/it/settings/reader-preferences/)

Chi legge può scegliere il tema chiaro o scuro, la dimensione dei caratteri e la larghezza del testo.
:::

:::card
:icon[fact_check]{size=2 container=square variant=tonal scheme=primary}

#### [Verifica prima della pubblicazione](/it/build/verify/)

Prima di pubblicare, Docara controlla i link, i file e la ricerca. Se qualcosa non funziona, la pubblicazione si interrompe.
:::

:::card
:icon[package_2]{size=2 container=square variant=tonal scheme=primary}

#### [Installazione con Composer](/it/build/update/)

Docara è il pacchetto PHP `simai/docara`. La versione è fissata in `composer.lock`. Un solo comando avvia l’aggiornamento e ripristina la versione precedente in caso di errore.
:::

:::card
:icon[menu_book]{size=2 container=square variant=tonal scheme=primary}

#### [Documentazione completa](/it/start/)

Consulta gli esempi interattivi di ogni blocco, tutte le impostazioni e le guide alla generazione e alla pubblicazione.
:::
::::

## Lavorare con gli agenti di IA

Puoi usare Docara anche senza IA. Se scrivi con Claude Code o Codex, aggiungi la skill Docara: l’agente conoscerà i blocchi e le regole del sito e potrà verificare il risultato generando le pagine.

::::grid {columns=3 gap=2}
:::card
:icon[language]{size=2 container=square variant=tonal scheme=primary}

#### Tradurre le pagine

L’agente prepara la traduzione. Docara verifica che rispetti la struttura della pagina e che sia aggiornata rispetto all’originale.
:::

:::card
:icon[drive_file_move]{size=2 container=square variant=tonal scheme=primary}

#### Trasferire i contenuti

L’agente trasforma README, cartella `docs/` e appunti in pagine Docara complete di menu e ricerca.
:::

:::card
:icon[edit_note]{size=2 container=square variant=tonal scheme=primary}

#### Creare una pagina da una descrizione

Chiedi «Aggiungi una pagina sull’installazione con una scheda per ogni sistema operativo»: l’agente la comporrà con i blocchi disponibili.
:::
::::

:::container {width=full space=7}
[Come aggiungere la skill](/it/start/ai-agent/). L’agente genera e verifica il sito.
Decidi tu quando pubblicarlo.
:::

## Domande frequenti

:::details {layout=lines}
### Servono un server e un database?

No. Il sito generato contiene file statici HTML, CSS e JavaScript. PHP 8.2 o successivo, Composer e Node.js 20 o successivo servono solo dove avviene la build, sul tuo computer o in GitHub Actions.
:::

:::details {layout=lines}
### Posso creare anche altri tipi di sito?

Sì. Con gli stessi blocchi puoi creare una pagina di presentazione, una pagina di prodotto o una raccolta di esempi. Per la pagina iniziale è disponibile il modello `landing`.
:::

:::details {layout=lines}
### Come si aggiorna Docara?

Esegui `php vendor/bin/docara upgrade`. Docara genera e verifica il sito con la nuova versione in una cartella separata prima di sostituire la versione precedente. Se si verifica un errore, resta in uso la versione precedente.
:::

:::details {layout=lines}
### È obbligatorio usare l’IA?

No. Puoi svolgere tutte le operazioni modificando i file e usando i comandi. La skill per gli agenti di IA è facoltativa.
:::

:::details {space=7 layout=lines}
### In cosa si differenzia Docara da VitePress e Docusaurus?

Docara si installa con Composer come un normale pacchetto PHP. Non richiede un’installazione da npm e include ricerca, verifica dei link prima della pubblicazione e monitoraggio delle traduzioni.
:::

:::surface {width=full tone=muted padding=xl space=0}
## Inizia con una frase o tre comandi

Chiedi all’agente di creare il sito oppure installa Docara personalmente. Puoi generare le pagine sul tuo computer o con GitHub Actions.

:button[Affida il sito all’agente]{href=/it/start/ai-agent/} :button[Guida rapida]{href=/it/start/quick-start/ variant=outline scheme=on-surface}
:::
