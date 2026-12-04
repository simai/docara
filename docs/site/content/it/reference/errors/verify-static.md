---
description: "Indicatori di verify-static per collegamenti e ancore interrotti, ID duplicati, ricerca, lingue, reindirizzamenti e file della build. Cause e rimedi."
---

# Indicatori di verifica della build

`docara verify-static` verifica il risultato della build e stampa un rapporto JSON. Ogni problema compare come voce dell’elenco `broken`:

```json
{"page": "ru/start/index.html", "reference": "../guide/#setup", "target": "@missing-fragment:setup"}
```

- `page` — pagina interessata, oppure `@build` per un problema dell’intera build;
- `reference` — collegamento nella pagina oppure indicatore della verifica con prefisso `@`;
- `target` — destinazione del collegamento, indicatore o spiegazione.

Una voce senza indicatore `@` segnala un normale collegamento interrotto: manca il file all’indirizzo `target`. Correggi il Markdown sorgente e ricostruisci il sito. Consulta [Verificare la build](/it/build/verify/).

Molti indicatori segnalano una directory modificata dopo `docara build` o generata con una versione diversa di Docara. Ricostruiscila con la stessa versione e lascia intatti i file in `build_*`.

## Collegamenti e ancore

Di solito questi errori si correggono nel Markdown.

| Indicatore | Causa e rimedio |
| --- | --- |
| `@missing-fragment` | La pagina non contiene l’ancora `#...` indicata dopo i due punti. Cerca l’`id` effettivo del titolo nella pagina generata e correggi il collegamento. L’ancora cambia se il titolo viene rinominato. |
| `@duplicate-html-id` | Due elementi hanno lo stesso `id`, spesso per due titoli identici. Rinomina uno dei titoli. |
| `@unsafe-fragment-encoding` | Ancora con codifica non valida: sequenza `%XX` errata o testo non UTF-8. Scrivila come testo normale o correggi la codifica. |
| `@unsafe-percent-encoding` | Il percorso contiene una sequenza `%XX` non valida. Correggi il collegamento. |
| `@unsafe-decoded-path-segment` | Dopo la decodifica il percorso contiene `/`, `\` o `..`. Scrivi un percorso normale senza separatori codificati. |
| `@outside-root` | Un percorso relativo risale oltre la radice con `../`. Usa un percorso dalla radice del sito, per esempio `/sezione/pagina/`. |
| `@outside-deployment-base` | Un collegamento dalla radice `/...` esce da `base_url`. Controlla `base_url` o usa un percorso interno. |
| `@html-fragment-inventory` | Impossibile analizzare la pagina per raccogliere gli `id`. Ricostruisci il sito. Se l’errore si ripete, segnalalo. |
| `@unreadable` | Un file HTML della build non è leggibile. Controlla i permessi e ricostruisci il sito. |

## Contenuto della build

| Indicatore | Causa e rimedio |
| --- | --- |
| `@unsafe-artifact-entry` | La build contiene un collegamento simbolico o fisico oppure un file speciale. Rimuovilo da `assets/` e dai contenuti, poi ricostruisci. |
| `@build-receipts-in-output` | La directory pubblicata contiene `.docara/`, che deve stare accanto alla build. Ricostruisci senza copiare `.docara/` nel contenuto da pubblicare. |
| `@html-base-element` | La pagina contiene un tag `<base>`. Rimuovilo: Docara genera i collegamenti senza `<base>`. |
| `@page-build-identity` | I metadati della pagina, come lingua e versione della documentazione, non corrispondono al piano. Esegui una build completa. |
| `@resolved-page-plans` | Il piano delle pagine generate manca o è danneggiato. Esegui una build completa. |
| `@standalone-examples` | I file degli esempi isolati non corrispondono alla descrizione della build. Esegui una build completa. |
| `@discovery-files` | `sitemap.xml`, `robots.txt` o `llms.txt` non corrispondono al risultato atteso oppure `llms.txt` rimanda a un file inesistente. Ricostruisci il sito. Prima della verifica genera con lo script separato i file elencati in `discovery.llms_links`. |

## Ricerca, lingue e reindirizzamenti

| Indicatore | Causa e rimedio |
| --- | --- |
| `@search-artifacts-missing` | La ricerca è attiva ma in `_docara/` mancano i file della ricerca. Ricostruisci il sito. |
| `@search-artifacts-unexpected` | La ricerca è disattivata ma restano i suoi file o collegamenti. Ricostruisci in una directory pulita. |
| `@search-index-contract` | L’indice di ricerca non corrisponde alle pagine generate. Esegui una build completa. |
| `@locale-route-contract` | I reindirizzamenti tra lingue non corrispondono a `locale_routing`. Esegui una build completa. |
| `@redirect-contract` | Le pagine di reindirizzamento non corrispondono a `redirects.json`. Esegui una build completa. |

## SIMAI Framework e catalogo dei componenti

| Indicatore | Causa e rimedio |
| --- | --- |
| `@framework-asset-projection`, `@framework-shell-asset`, `@vendor-asset-selection` | I file di SIMAI Framework in `_docara/` non corrispondono a quelli fissati da `simai-framework.lock.json`. Ricostruisci e lascia intatti i file in `_docara/`. |
| `@framework-shell-stylesheet`, `@site-theme-stylesheet` | Gli stili di presentazione o del tema sono stati modificati dopo la build. Ricostruisci il sito. |
| `@framework-preload-order`, `@framework-preload-contract` | L’ordine di precaricamento dei file di SIMAI Framework non è quello previsto. Ricostruisci il sito. |
| `@component-catalog-contract`, `@component-index-contract`, `@public-registry-schema-projections` | Il catalogo dei componenti o il riferimento agli schemi non corrisponde al pacchetto Docara. Ricostruisci con la versione di Docara installata nel progetto. |

## Codice di errore al posto di un indicatore

| Codice | Causa e rimedio |
| --- | --- |
| `PREVIEW_BUILD_PURPOSE_FORBIDDEN` | Stai verificando una directory di anteprima. Costruisci la versione da pubblicare con `docara build production` e verifica `build_production`. |
