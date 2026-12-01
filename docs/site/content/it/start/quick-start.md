---
tags: [installazione, installare, install, primi-passi]
---

# Guida rapida

In quattro passaggi puoi trasformare una cartella vuota in un sito consultabile via HTTP. Per compilarlo installa PHP 8.2 o successivo con le estensioni `ctype`, `dom`, `intl`, `json`, `libxml` e `mbstring`, Composer e Node.js 20 o successivo. Il sito generato è statico: questi strumenti servono solo sulla macchina di compilazione.

## 1. Creare un progetto

Installa la versione stabile di Docara nella cartella del nuovo progetto. Composer scarica il pacchetto da Packagist.

```bash
mkdir /path/to/my-docara
cd /path/to/my-docara
composer require simai/docara:^3.0
php vendor/bin/docara init .
```

Composer registra la versione esatta in `composer.lock`. L’eseguibile `vendor/bin/docara` appartiene al progetto. `init` accetta una cartella vuota o contenente soltanto i file verificati dell’installazione di `simai/docara`: `composer.json`, `composer.lock` e `vendor/`. Puoi lasciare anche `.git/`, `.gitignore`, `.gitattributes`, `.DS_Store` e il tuo `AGENTS.md`: `init` li conserva.

Il percorso può essere assoluto o relativo alla cartella corrente. Se lo ometti, `init` usa la cartella corrente. Le altre opzioni sono descritte in [Modelli e ambiente di sviluppo](/it/start/templates/).

## 2. Compilare il sito per la produzione

```bash
php vendor/bin/docara build production
```

Il risultato si trova in `build_production`.

## 3. Verificare il sito statico

```bash
php vendor/bin/docara verify-static build_production
```

Attendi che il comando termini correttamente. Verifica le pagine, i link interni e i loro frammenti, le risorse, la ricerca, i piani risolti, il catalogo dei componenti e i file del Framework inclusi nel sito.

## 4. Aprire il sito via HTTP

```bash
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Quando nel terminale compare questa riga:

```text
Server started on http://127.0.0.1:8000
```

Apri `http://127.0.0.1:8000` nel browser. Controlla che la pagina iniziale di Docara mostri gli stili e che i link funzionino. Il server occupa il terminale corrente. Premi `Ctrl+C` per arrestarlo.

Usa HTTP per consultare il sito. Aprendo `build_production/index.html` con `file://` non puoi verificare gli URL leggibili, `base_url`, la ricerca o il caricamento delle risorse.

## Modificare una pagina

1. Apri `content/en/index.md` (oppure `content/ru/index.md` se hai scelto il modello russo).
2. Modifica il titolo o il testo.
3. Dopo una prima compilazione completa, esegui `php vendor/bin/docara build production --page=/`.
4. Esegui nuovamente `verify-static`.
5. Riavvia il server di anteprima HTTP oppure esegui `serve production` senza `--no-build` per ricompilare il sito prima di servirlo.

Una normale pagina Markdown non necessita di un file JSON. `docara.json` contiene le impostazioni del sito. Aggiungi `section.json` per definire impostazioni ereditabili in una cartella e un file adiacente `<pagina>.page.json` per configurare una singola pagina. Il modello include esempi funzionanti di questi file facoltativi.

Usa `--page` quando modifichi una pagina Markdown esistente il cui percorso è già noto. Se aggiungi, rinomini o elimini file `.md`, oppure cambi percorsi, menu, impostazioni globali o il file di blocco del Framework, esegui la compilazione completa con `php vendor/bin/docara build production`.

Il modello imposta `default_locale`, un registro esplicito delle `locales`, `locale_routing` senza prefisso di lingua e un file dichiarativo `redirects_file`. Per aggiungere una lingua, consulta [Sito multilingue](/it/authoring/multilingual-site/). Per pubblicare un’altra versione della documentazione, crea una variante del sito con una propria cartella di output.

## Quali file conservare in Git?

Conserva tutto ciò che crea `init`, compresa `.docara/engine/`. I comandi `docara update` e `docara upgrade` usano questi file per verificare il progetto. Escludi le dipendenze e i risultati della compilazione con un file `.gitignore` come questo:

```text
/vendor/
/build_*
/.docara-preview/
/.docara-qa/
/.docara/upgrades/
```

Accanto al sito compilato, `build_production.docara/` contiene i rapporti usati da `verify-static`. La regola `/build_*` esclude questa cartella e i file di blocco `build_*.docara-lock`.

## Passi successivi

- [Modelli e ambiente di sviluppo](/it/start/templates/): file creati da `init` e verifica dell’installazione.
- [File del progetto](/it/start/project-files/)
- [Come funzionano i componenti](/it/start/component-model/)
- [Tutorial: la tua prima landing page](/it/start/first-landing/)
- [Scrivere le pagine](/it/authoring/)
- [Configurare il sito](/it/settings/)
- [Verificare la compilazione](/it/build/verify/)
- [Pubblicare e ripristinare la versione precedente](/it/build/publish/)
- [Ospitare il sito](/it/build/hosting/)
- [Compilare in integrazione continua](/it/build/ci/)
