---
description: "Verifiche da eseguire quando modifichi Docara: test mirati, suite completa e controlli sulla documentazione generata."
---

# Test

Prima di consegnare una modifica, esegui prima i test mirati e poi i controlli completi.

## Generazione dei siti

Per verificare il parser Markdown, menu, indice, catalogo dei componenti e generazione del sito:

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableConfigurationTest.php \
  tests/Unit/PortableDocumentOutlineBuilderTest.php \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/PortableNavigationBuilderTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/Unit/FrameworkComponentRuntimeTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/DocumentationContractTest.php \
  tests/Unit/DocumentationExamplesTest.php \
  tests/PortableSiteBuilderTest.php \
  tests/PortableInitCommandTest.php \
  tests/PortableDocumentationSiteTest.php
```

## Intero repository

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
composer validate --strict --no-check-publish
git diff --check
```

Per i riferimenti generati esegui separatamente i comandi con `--check`:

```bash
php scripts/capture-component-source-metadata.php --check
php scripts/capture-component-parameters.php --check
php scripts/capture-lang-reference.php --check
php scripts/capture-diagnostic-code-coverage.php --check
php scripts/capture-icon-names.php --check
```

Verifica anche il parsing dei JSON, la creazione e la build di un progetto da zero, la riproducibilità di due build, i link nei sorgenti e nelle pagine generate e l’assenza di riferimenti variabili (`main`, `latest`). Prova nel browser sia la documentazione sia la landing page, in tema chiaro e scuro, su schermi ampi e stretti.

Esegui una sola suite di test lunghi alla volta. Alcuni test meno recenti condividono una directory temporanea.

## Documentazione

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../scripts/verify-page-weight.php build_production --config=page-weight.json
php ../../docara serve production --host=localhost --port=8000 --no-build
```

Nella documentazione generata verifica che ci siano:

- un solo titolo H1 per pagina scritta dall’autore;
- un unico file Markdown per ogni indirizzo pubblico e nessuna pagina generata senza il proprio file;
- nessun link locale interrotto;
- `main_source=pagebuilder_document_ir` in ogni voce del riscontro della build e lo stesso HTML per la build completa e per quella di una singola pagina.

Il catalogo dei componenti leggibile dai programmi deriva dalla build e non genera pagine pubbliche.

### Peso e caricamento delle pagine

Il file `build_production.docara/performance.json` indica per ogni pagina gli stili, i caratteri e gli script caricati subito, il numero di richieste, i byte e i file condivisi più pesanti. `verify-static` ricalcola questi dati e rifiuta dimensioni e hash obsoleti. Per le soglie usa `verify-page-weight.php`, descritto in [Peso delle pagine](/it/build/verify/#peso-delle-pagine). Sceglile in base alle misurazioni del tuo progetto. Un riferimento, una landing page e un sito semplice possono richiedere soglie diverse.

### Navigazione durante la lettura

I test negativi devono coprire i livelli di profondità 1 e 7 per l’indice, gli `id` HTML duplicati, i link ad ancore inesistenti e la codifica errata degli indirizzi. Nel browser prova l’indice a destra su uno schermo ampio e quello espandibile su tablet e telefono. Verifica i link, l’indicatore di focus e i pulsanti «Precedente» e «Successiva» senza scorrimento orizzontale.

## Vedi anche

- [Primi passi nello sviluppo](/it/development/getting-started/)
- [Architettura](/it/development/architecture/)
- [Verificare la build](/it/build/verify/)
