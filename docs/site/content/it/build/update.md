---
description: "Aggiorna Docara con upgrade, verifica il candidato e ripristina la versione precedente anche offline. Come usare update e migrare da 2.x a 3.0."
tags: [aggiornamento, upgrade, update, ripristino, rollback, migrazione-3]
---

# Aggiornare Docara

Puoi avviare un aggiornamento ordinario con un solo comando dalla directory del progetto. Docara non si aggiorna in background e non usa la rete durante `build` o `serve`.

## Aggiornamento ordinario

```bash
git status --short
php vendor/bin/docara upgrade
```

Docara esegue automaticamente questi passaggi:

1. Verifica il runtime Composer locale del progetto, PHP, la titolarità dei file, il file di blocco del Framework e le transazioni in sospeso.
2. Seleziona la versione patch o minor stabile più recente compatibile con la versione major corrente e con il vincolo in `composer.json`.
3. Prepara un candidato separato in `.docara/upgrades/<id>/`.
4. Su una copia isolata del progetto usa il candidato per eseguire `doctor`, `validate project`, la sincronizzazione del motore, la build di produzione e `verify-static`.
5. Verifica di nuovo gli hash di tutti gli input.
6. Sostituisce dipendenze, motore e build verificata dopo il superamento dei controlli.

Se un passaggio fallisce, Docara ripristina localmente `composer.lock`, `vendor/`, il motore originale e l’ultima build verificata. Conserva Markdown, esempi, risorse, impostazioni, traduzioni, sorgenti Smart e di design e file di blocco del Framework.

## Controllare la versione e il piano esatto

```bash
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.6.0 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
```

`--to` accetta soltanto una versione stabile esatta nel formato `X.Y.Z`. Rami, `dev`, `latest`, intervalli e versioni preliminari vengono rifiutati. La versione deve appartenere alla serie major corrente e soddisfare il vincolo Composer del progetto. Se dopo la preparazione del piano cambiano `composer.json`, `composer.lock`, il motore, i contenuti, gli esempi, le risorse, le impostazioni, il file di blocco del Framework o l’ultima build verificata, il piano diventa obsoleto.

## Ripristino senza rete

```bash
php vendor/bin/docara upgrade --rollback=latest
# oppure il rollback_id esatto restituito da apply
php vendor/bin/docara upgrade --rollback=<id>
```

Prima dell’applicazione del piano, Docara conserva localmente entrambe le versioni delle dipendenze. Il ripristino non richiede Packagist o altri servizi esterni. Se il runtime è cambiato dopo l’applicazione, il ripristino automatico si ferma per preservare le modifiche successive.

## Nuova versione major

`upgrade` gestisce solo aggiornamenti all’interno della versione major corrente. Se chiedi un’altra versione major, ad esempio `upgrade --to=3.0.0` per un progetto su Docara 2.x, ricevi `MAJOR_UPGRADE_REQUIRED`. Segui la procedura manuale [Aggiornare da 2.x a 3.0](#aggiornare-da-2-x-a-3-0).

## Progetto esistente senza manifest di titolarità

Il motore precedente rimane nella sua posizione. Se il progetto contiene già documentazione ma è privo di `.docara/engine`, crea il runtime locale e registra esplicitamente il motore come gestito dal pacchetto. Questo passaggio serve una sola volta:

```bash
composer require simai/docara:^3.0
php vendor/bin/docara capabilities --json
php vendor/bin/docara update --dry-run --adopt --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --verify --json
php vendor/bin/docara upgrade --check --json
```

Controlla le operazioni di `--dry-run` prima di eseguire `--apply`. L’adozione crea soltanto `.docara/engine` di competenza del pacchetto, preservando Markdown, impostazioni, esempi e risorse. Se avvii prima `upgrade`, Docara restituisce `UPGRADE_ENGINE_ADOPTION_REQUIRED` e indica questa procedura. Dopo l’adozione usa `upgrade` per gli aggiornamenti compatibili successivi.

## Il comando di basso livello update

`update` sincronizza soltanto `.docara/engine` con la versione esatta del pacchetto già scelta, verificando la titolarità dei file nel manifest:

```bash
php vendor/bin/docara update --verify --json
php vendor/bin/docara update --dry-run --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --rollback=latest
```

Senza un’opzione di azione, `update` esegue `--verify`. Non avvia Composer e conserva il file di blocco delle dipendenze. Evita di modificare a mano `.docara`, `vendor/` o `build_production`. Le operazioni `--dry-run` e `--apply` sono legate allo stesso piano immutabile tramite hash.

`init --update` è disattivato. Restituisce un errore che indica di eseguire nell’ordine `update --verify`, `--dry-run` e un `--apply` esplicito.

## Aggiornare da 2.x a 3.0

Docara 3.0 introduce una nuova versione major. La procedura manuale seguente per i progetti 2.x mantiene Markdown, configurazione, traduzioni e risorse del progetto.

### Cosa cambia

#### Il pacchetto include il Framework

Docara 3.0 include un rilascio fissato di SIMAI Framework dal repository pubblico `simai/ui`, con il Core da `distr/` e i componenti Smart da `distr/smart/` dello stesso commit, insieme al runtime Composition Recipe. Le revisioni incluse sono `ui-82fc0ba882ba` per 3.0.0–3.0.5, `ui-25beeb814ae8` per 3.1.0–3.5.0, `ui-32c7a64e4575` per 3.6.0–3.9.1, `ui-7153f7a9c092` per 3.10.0–3.11.1, `ui-c3015f76bcc2` per 3.12.0–3.12.2, `ui-2a671352d67b` per 3.13.0–3.13.1, `ui-b4a77681f0a7` per 3.14.0–3.14.2, `ui-7fb26d395af2` per 3.14.3, `ui-141822273efe` per 3.15.0–3.17.0, `ui-dc9fc39aeb26` per 3.18.0–3.19.0, `ui-73df5d1b4d4c` per 3.20.0, `ui-da57c86bfa12` per 3.21.0–3.22.0 e `ui-23a7f858ed53` per le versioni successive. Per la build non occorre più tenere una copia separata del Framework. Puoi rimuovere `DOCARA_SIMAI_UI_ROOT` e `SIMAI_UI_ROOT` dall’ambiente di build e dalla CI. Queste variabili facoltative servono solo per usare una distribuzione alternativa che implementi la stessa specifica Recipe.

La macchina di build richiede ancora Node.js 20 o successivo per eseguire il runtime Recipe. Se `node` non è nel `PATH`, indica il percorso con `DOCARA_NODE_BINARY`. Il sito generato rimane statico.

#### File di blocco del Framework nel progetto

- Il file `simai-framework.lock.json` fornito con Docara 2.18 funziona con il rilascio incluso nel pacchetto senza modifiche.
- Un file di blocco che indica una revisione Smart precedente fa usare alla build la vecchia distribuzione portabile dei componenti Smart. Per usare il rilascio del pacchetto, sostituiscilo con `vendor/simai/docara/stubs/portable/simai-framework.lock.json`.

#### Componenti sf-admin-menu e sf-table

Il rilascio libero di SIMAI Framework non include più `sf-admin-menu` e `sf-table`. Ora fanno parte del pacchetto commerciale di componenti SIMAI. Aggiorna le pagine che li usano. Per esempio, puoi sostituire `sf-table` con una [tabella Markdown](/it/authoring/markdown/#tabelle).

#### Nuovi progetti e interfaccia a riga di comando

- `docara init` accetta `--template=minimal|showcase` e `--lang=en|ru`. Il modello predefinito è `minimal` in inglese: pagina iniziale, pagina sulla scrittura dei contenuti e pagina dei componenti, con una sola lingua e percorsi senza prefisso. Per creare il catalogo dei componenti in russo usa `init . --template=showcase --lang=ru`. Consulta la [guida rapida](/it/start/quick-start/).
- `docara` senza argomenti e `docara list` senza specificare una vista mostrano l’elenco dei comandi. `docara --version` indica la versione. Consulta il [riferimento della CLI](/it/reference/cli/).

#### Risultato della build

- Le risorse comuni vengono pubblicate una sola volta in `<base_url>_docara/`. Non sono duplicate sotto ogni prefisso linguistico, ad esempio `/it/_docara/`.
- Le stringhe integrate che Docara scrive nelle pagine seguono la lingua della pagina. Comprendono intestazioni delle tabelle degli schemi, testo dell’indice Atlas, titolo predefinito di `internal_preview` ed etichetta dell’esempio nel modello. Per le lingue prive di traduzioni integrate, Docara usa l’inglese.
- I metadati del catalogo dei componenti (campo `metadata` delle voci di `_docara/component-catalog.json`) includono `release`, la versione di Docara, e i link `source_url` e `history_url` al tag di rilascio. I campi `revision`, `author` e `changed_at` sono stati rimossi. Aggiorna gli strumenti esterni che li leggevano.

#### Requisiti

Il `composer.json` del pacchetto richiede PHP 8.2 o successivo e le estensioni `ctype`, `dom`, `intl`, `json`, `libxml` e `mbstring`. Composer interrompe l’installazione di Docara 3.0 se manca un’estensione richiesta.

### Procedura di migrazione

Esegui i passaggi nella directory del progetto.

#### 1. Salvare lo stato corrente

```bash
git status --short
```

Salva le modifiche in corso con un commit o una copia di sicurezza. Conserva l’ultima `build_production` verificata per poterla ripristinare.

#### 2. Installare Docara 3.0

```bash
composer require simai/docara:^3.0 -W
```

`-W` consente a Composer di aggiornare anche le dipendenze di Docara.

#### 3. Sincronizzare il motore del progetto

```bash
php vendor/bin/docara update --verify
php vendor/bin/docara update --dry-run
php vendor/bin/docara update --apply
```

`--verify` verifica la titolarità dei file. `--dry-run` elenca le operazioni esatte. `--apply` aggiorna atomicamente `.docara/engine`, gestito dal pacchetto, secondo il piano. Contenuti, `docara.json` e impostazioni di pagine e sezioni restano intatti. Per un [progetto esistente senza manifest di titolarità](#progetto-esistente-senza-manifest-di-titolarità), esegui il dry-run con `--adopt`.

#### 4. Verificare il file di blocco del Framework

Leggi il valore di `runtime.pair_id` in `simai-framework.lock.json`:

```bash
php -r 'echo json_decode(file_get_contents("simai-framework.lock.json"), true)["runtime"]["pair_id"], PHP_EOL;'
```

Le revisioni elencate sopra, da `ui-82fc0ba882ba` per Docara 3.0.0–3.0.5 a `ui-23a7f858ed53`, e la revisione `ui-4f5e5067afeb-smart-7d932ed51408` del file di blocco di Docara 2.18 sono compatibili con il rilascio del pacchetto. Per altri valori sostituisci il file di blocco:

```bash
cp vendor/simai/docara/stubs/portable/simai-framework.lock.json simai-framework.lock.json
```

#### 5. Individuare i componenti rimossi

```bash
grep -rn "sf-admin-menu\|sf-table" content
```

Aggiorna le pagine restituite dal comando.

#### 6. Rimuovere le variabili del Framework

Rimuovi `DOCARA_SIMAI_UI_ROOT` e `SIMAI_UI_ROOT` dall’ambiente di build e dalla CI se puntavano a una copia del Framework utilizzata solo per la build.

#### 7. Generare e verificare il sito

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Apri `http://127.0.0.1:8000` e controlla la pagina iniziale, una pagina annidata, la ricerca, il cambio di tema e le pagine con componenti. Per pubblicare la directory segui [Configurare l’hosting](/it/build/hosting/) e [Pubblicazione e ripristino](/it/build/publish/).

Per i successivi aggiornamenti compatibili della serie 3.x usa `php vendor/bin/docara upgrade`.

## Vedi anche

- [Pubblicazione e ripristino](/it/build/publish/)
- [Codici di errore degli aggiornamenti](/it/reference/errors/upgrade/)
- [Comando upgrade](/it/reference/cli/)
