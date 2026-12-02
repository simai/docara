---
description: "Prepara una copia di lavoro del motore Docara, esegui i test e genera il sito di documentazione."
---

# Primi passi nello sviluppo

Questa guida è rivolta a chi si occupa della manutenzione del motore Docara. Per realizzare un sito, segui la [guida rapida](/it/start/quick-start/).

## Preparare la copia di lavoro

1. Clona il repository e apri la directory principale.
2. Verifica di usare PHP 8.2 o successivo.
3. Installa le versioni esatte delle dipendenze registrate nel file di blocco.

```bash
composer install
composer validate --strict --no-check-publish
```

I test della build richiedono Node.js 20 o successivo. La copia di lavoro include la distribuzione fissata di SIMAI Framework. Se Node.js non è nel `PATH`, indica l’eseguibile con `DOCARA_NODE_BINARY`. La variabile facoltativa `DOCARA_SIMAI_UI_ROOT` permette di scegliere un’altra distribuzione che implementi la stessa specifica Recipe. Non occorre installare dipendenze npm per il sito.

## Eseguire test mirati

Scegli i test del modulo responsabile del contratto che stai modificando. Per il Markdown portabile, i componenti e l’output statico puoi eseguire:

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/PortableSiteBuilderTest.php
```

Dopo i test mirati esegui l’intera suite in sequenza:

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
git diff --check
```

## Generare la documentazione

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../docara serve production --host=localhost --port=8000 --no-build
```

Apri il sito via HTTP. Prova la funzionalità modificata da tastiera a 1440, 768 e 390 px, con i temi chiaro e scuro. Per chiudere l’anteprima premi `Ctrl+C`.

## Preparare la modifica per l’accettazione

- Mantieni la correzione separata dal rilascio, dalla pubblicazione e dalle modifiche al repository di competenza del Framework.
- Aggiungi test positivi e negativi prima di promuovere lo stato della funzionalità.
- Mantieni i JSON canonici coerenti con il contratto. Evita di modificarli per far coincidere l’HTML generato.
- Confronta due build pulite per verificare che il risultato sia deterministico.
- Comunica lo SHA esatto del commit e l’ambito del risultato verificato.

Un test superato attesta solo il comportamento coperto. La distribuzione in produzione, il rilascio pubblico e l’accettazione degli altri componenti hanno criteri propri.
