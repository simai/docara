# Build e pubblicazione

Per generare il sito servono PHP e Node.js 20 o successivo. Puoi fare a meno di Vite, dei pacchetti npm e di altri strumenti di build del frontend. Il comando legge Markdown e JSON, verifica il file di blocco del Framework e produce una directory statica pronta da servire. Node.js esegue il codice di SIMAI Framework che compone le pagine.

## Procedura di pubblicazione

:::steps
1. Genera il sito per l’ambiente `production`.
2. Verifica il risultato con `verify-static`.
3. Apri la stessa build via HTTP con `serve --no-build`.
4. Prima di pubblicare, copia la directory verificata nell’ambiente di staging.
5. Confronta l’impronta dei file ed esegui i test essenziali. Solo a quel punto instrada il traffico verso la nuova versione.
6. Se qualcosa va storto, ripristina la directory della versione precedente.

:::

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Il server di anteprima rimane attivo nel terminale finché non premi `Ctrl+C`. Apri il sito via HTTP ed evita `file://`.

## Guide

- [Generare il sito](/it/build/php-only/) comprende i comandi, la directory generata e i requisiti per una build riproducibile.
- [Anteprima locale](/it/build/local-preview/)
- [Verificare la build](/it/build/verify/)
- [Build in CI](/it/build/ci/) presenta i comandi per qualsiasi servizio di integrazione continua e un flusso GitHub Actions per GitHub Pages.
- [Configurare l’hosting](/it/build/hosting/)
- [Pubblicazione e ripristino](/it/build/publish/)
- [Generare un sito per il portale](/it/build/portal/)
- [Aggiornare Docara](/it/build/update/) include la migrazione dalla versione 2.x alla 3.0.

Una verifica locale riuscita conferma la validità della build. Per pubblicarla o distribuirla in produzione serve l’autorizzazione prevista dal progetto.
