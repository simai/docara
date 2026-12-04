---
description: "Genera e verifica un sito Docara a ogni modifica. Usa i comandi con il tuo servizio CI o il flusso GitHub Actions per GitHub Pages."
tags: [ci, github-actions, github-pages, build-automatica, verifica]
---

# Build in CI

Una build automatica individua gli errori prima della pubblicazione. A ogni modifica il servizio di integrazione continua rigenera il sito da zero, lo verifica e lo pubblica solo se i controlli riescono. Docara restituisce un codice di uscita diverso da zero in caso di errore, così il servizio CI può segnalarlo.

## Requisiti del server di build

- PHP 8.2 o successivo con le estensioni `ctype`, `dom`, `intl`, `json`, `libxml` e `mbstring`;
- Composer;
- Node.js 20 o successivo.

Il sito generato contiene file statici. Il server che lo ospita non richiede PHP o Node.js.

## Comandi per qualsiasi servizio CI

Puoi usare questi comandi con GitHub Actions, GitLab CI, Jenkins o uno script sul tuo server. Eseguili nella radice del progetto, dove si trovano `docara.json` e `composer.json`.

```bash
composer install --no-interaction --prefer-dist
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/simai/docara/scripts/verify-page-weight.php build_production
```

| Passaggio | Funzione |
| --- | --- |
| `composer install` | Installa la versione di Docara registrata in `composer.lock` |
| `build production` | Genera il sito e si ferma se trova errori nelle pagine o nella configurazione |
| `verify-static` | Verifica link, file, ricerca e dati di servizio nella directory generata |
| `qa report --min-score=80` | Interrompe la verifica se il punteggio della documentazione è inferiore a 80 su 100 |
| `verify-page-weight.php` | Interrompe la verifica se una pagina o un’immagine supera la soglia di peso |

Gli ultimi due passaggi sono facoltativi. Per mantenere la soglia di qualità nel progetto, imposta `quality.min_score` in `docara.authoring.json`. Consulta [Qualità della documentazione](/it/authoring/documentation-quality/). Puoi specificare le soglie di peso con `--config=page-weight.json`, come descritto in [Peso delle pagine](/it/build/verify/#peso-delle-pagine).

Pubblica solo la directory `build_production` dopo il completamento di tutti i controlli.

## GitHub Actions e GitHub Pages

Il flusso seguente genera il sito a ogni modifica al ramo `main` e lo pubblica su GitHub Pages. Anche il sito della documentazione di Docara viene generato in questo modo.

Prima della prima esecuzione, scegli **Settings → Pages → Source → GitHub Actions** nelle impostazioni del repository. Salva poi il file `.github/workflows/docs.yml`:

```yaml {title=".github/workflows/docs.yml"}
name: Documentazione

on:
  push:
    branches: [main]
  pull_request:
  workflow_dispatch:

permissions:
  contents: read

concurrency:
  group: pages
  cancel-in-progress: false

jobs:
  build:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@11d5960a326750d5838078e36cf38b85af677262
      - id: pages
        uses: actions/configure-pages@45bfe0192ca1faeb007ade9deae92b16b8254a0d # v6.0.0
      - uses: shivammathur/setup-php@f3e473d116dcccaddc5834248c87452386958240
        with:
          php-version: "8.3"
          coverage: none
          tools: composer
      - run: composer install --no-interaction --prefer-dist
      - uses: actions/setup-node@49933ea5288caeca8642d1e84afbd3f7d6820020 # v4.4.0
        with:
          node-version: "24"
      - name: Imposta l’indirizzo del sito
        env:
          BASE_PATH: ${{ steps.pages.outputs.base_path }}
          SITE_URL: ${{ steps.pages.outputs.base_url }}
        run: |
          jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
            '.base_url = $base | .site_url = $site' docara.json > docara.json.ci
          mv docara.json.ci docara.json
      - run: php vendor/bin/docara build production
      - run: php vendor/bin/docara verify-static build_production
      - uses: actions/upload-pages-artifact@fc324d3547104276b827a68afc52ff2a11cc49c9 # v5.0.0
        with:
          path: build_production

  deploy:
    if: github.event_name != 'pull_request'
    needs: build
    runs-on: ubuntu-latest
    permissions:
      pages: write
      id-token: write
    environment:
      name: github-pages
      url: ${{ steps.deployment.outputs.page_url }}
    steps:
      - id: deployment
        uses: actions/deploy-pages@368f82528645a54fb793d4d04e342629a3f51346 # v5.0.1
```

Dettagli del flusso:

- **Indirizzo del sito.** Un sito di progetto su GitHub Pages si apre in una sottodirectory, ad esempio `https://<proprietario>.github.io/<repository>/`. Il passaggio «Imposta l’indirizzo del sito» legge l’indirizzo da GitHub e lo scrive in `base_url` e `site_url`. Il file `docara.json` nel repository conserva `"base_url": "/"` per il lavoro locale. Con un dominio personalizzato GitHub restituisce un percorso vuoto e il sito viene servito dalla radice. Consulta [Indirizzo del sito](/it/settings/site-address/).
- **Pull request.** Con l’evento `pull_request` il sito viene generato e verificato. La condizione `if` del job `deploy` impedisce di pubblicarlo.
- **Versioni delle azioni.** I riferimenti puntano a commit esatti. Un nuovo rilascio dell’azione non cambia il comportamento del flusso. Aggiorna i riferimenti quando decidi di adottare la nuova versione.

## Se la verifica si interrompe

Docara mostra il codice di errore tra parentesi quadre. Cerca il codice nel [riferimento degli errori](/it/reference/errors/) per individuarne la causa e la correzione. Per riprodurre il problema, esegui localmente gli stessi comandi a partire da `composer install`.

Cause frequenti in CI:

| Sintomo | Causa e correzione |
| --- | --- |
| La build fallisce in CI ma riesce in locale | Le versioni di Docara sono diverse. Conserva `composer.lock` nel repository ed esegui `composer install` per installare le versioni fissate. |
| I controlli riescono ma il sito pubblicato è privo di stili o i link aprono percorsi errati | `base_url` non corrisponde all’indirizzo pubblico. `verify-static` verifica la build rispetto al suo `base_url`. Controlla il passaggio che imposta l’indirizzo del sito. |
| `QUALITY_SCORE_BELOW_MINIMUM` | La qualità è sotto la soglia. Esegui `qa report` in locale e correggi per prime le pagine indicate come prioritarie. |

## Vedi anche

- [Verificare la build](/it/build/verify/)
- [Configurare l’hosting](/it/build/hosting/)
- [Pubblicazione e ripristino](/it/build/publish/)
- [Indirizzo del sito](/it/settings/site-address/)
