---
description: "verify-static legge i file statici del sito generato e segnala le violazioni del contratto senza eseguire il PHP del progetto o modificare la build."
---

# Verificare la build

`verify-static` esamina una build portabile già generata. Legge i file statici e segnala un errore quando non può confermare il rispetto del contratto. Non esegue la configurazione PHP del progetto e non corregge i file.

## Specificare la directory

```bash
php vendor/bin/docara verify-static build_production
```

## Directory predefinita

```bash
php vendor/bin/docara verify-static
```

Senza argomenti viene verificata `build_production`.

## Riscontri della build

Il verificatore legge i file di riscontro dalla directory adiacente `build_production.docara/`. Per i siti generati con Docara 3.0.0 legge ancora la vecchia directory `.docara/` interna alla build. Se hai già copiato il sito sull’hosting senza questi file, indica esplicitamente la directory che li contiene:

```bash
php vendor/bin/docara verify-static /var/www/docs --receipts=build_production.docara
```

Se i file di riscontro si trovano all’esterno ma nella directory da verificare compare anche `.docara/`, la verifica segnala `@build-receipts-in-output`. I file di servizio della build devono rimanere fuori dalla directory pubblica.

## Cosa viene verificato

- Il manifest `resolved-page-plans.json` nei riscontri della build.
- La corrispondenza fra le pagine dichiarate e i file effettivamente generati.
- Percorsi locali, link e frammenti.
- Identificatori HTML duplicati e codifica dei frammenti.
- Le risorse pubblicate con i contenuti.
- L’indice di ricerca e la versione fissata del runtime di ricerca.
- Il riscontro dei reindirizzamenti, le pagine statiche che li implementano e le loro destinazioni.
- Il catalogo effettivo dei componenti e i file Markdown da cui provengono le relative pagine.
- La corrispondenza esatta delle risorse di SIMAI Framework e dei file condivisi `docara-shell.<sha256>.css`. Ciascun file contiene i byte esatti dei CSS sorgenti, la pagina include i file del riscontro nell’ordine previsto e l’insieme dei CSS richiesti dalla pagina conserva l’ordine della cascata.
- L’assenza di elementi aggiuntivi o mancanti nell’ambito coperto dal manifest.

Un codice di uscita di successo conferma la coerenza interna della directory verificata. La distribuzione in produzione o il rilascio pubblico prevedono una decisione separata.

## Ciclo di verifica consigliato

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Apri `http://127.0.0.1:8000`, visita la pagina iniziale e una pagina annidata, prova la ricerca e un link a un frammento. Premi `Ctrl+C` per terminare.

Con `--no-build` l’anteprima mostra esattamente la directory appena verificata. Usa il server HTTP anziché aprire le pagine con `file://`.

## Se la verifica fallisce

1. Sospendi la pubblicazione della directory.
2. Individua la prima annotazione diagnostica o il primo file indicato nell’output.
3. Correggi il Markdown, il JSON o la risorsa di runtime responsabile.
4. Lascia intatta la directory generata `build_production`.
5. Ripeti build e verifica dagli stessi input.

Annotazioni frequenti per link e frammenti:

- `@missing-fragment`;
- `@duplicate-html-id`;
- `@unsafe-fragment-encoding`.

La pagina [Annotazioni di verifica della build](/it/reference/errors/verify-static/) spiega causa e rimedio per ciascuna annotazione. I codici di errore della build sono nel [riferimento degli errori](/it/reference/errors/). Se la causa rimane incerta, conserva il comando, il codice di uscita, l’output completo, la revisione esatta dei sorgenti e il percorso della directory verificata.

## Peso delle pagine

`verify-static` non impone limiti al peso delle pagine. Per individuare immagini pesanti o caratteri superflui prima della pubblicazione, esegui un controllo separato sulla directory generata:

```bash
php vendor/simai/docara/scripts/verify-page-weight.php build_production --config=page-weight.json
```

Per ogni pagina lo script somma l’HTML e i file che il browser deve caricare: fogli di stile inclusi gli `@import`, script, precaricamenti, favicon, immagini (prendendo la variante più grande da `srcset`), caratteri e sfondi CSS. Le risorse di un `@font-face` e gli `url()` delle regole contano solo se nella pagina sono presenti tutte le classi del selettore. Per `unicode-range` serve anche un carattere nell’intervallo specificato. Tra gli spessori di una famiglia si considera quello più vicino al normale (400): il browser carica gli altri quando il testo o le icone li richiedono. Un file viene contato una sola volta per pagina. Le risorse caricate dinamicamente dagli script sfuggono all’analisi statica. Nel sito della documentazione corrispondono a circa 0,8 MB per pagina.

La verifica fallisce se:

- la pagina supera `max_page_bytes` (3 MB per impostazione predefinita);
- un’immagine supera `max_image_bytes` (1 MB per impostazione predefinita);
- una pagina con sole icone standard del sottoinsieme della shell carica l’intero carattere Material Symbols;
- per un elemento `<img>` con `width` o `height`, le dimensioni dell’immagine raster superano quelle dichiarate di un fattore maggiore di `image_oversize_ratio` (2,5 per impostazione predefinita).

Definisci le soglie nel file JSON e le eccezioni per singole pagine nella proprietà `pages`:

```json
{
  "max_page_bytes": 4500000,
  "max_image_bytes": 1300000,
  "pages": {
    "/it/components/code-and-data/diagram/": {"max_page_bytes": 6900000, "reason": "Mermaid"}
  }
}
```

I parametri `--max-page-bytes`, `--max-image-bytes`, `--image-oversize-ratio` e `--base-url` della CLI hanno precedenza sul file. Con `--json` ottieni un rapporto leggibile dai programmi. Le pagine di reindirizzamento sono escluse.

## Verificare la riproducibilità

Per un candidato al rilascio genera il sito due volte dallo stesso albero di sorgenti immutabile in due directory vuote. Confronta l’impronta canonica dei due alberi. Una copia di lavoro modificabile o una vecchia directory `build_*` ignorata da Git non identificano con certezza gli input verificati.

[Perché la build deve essere riproducibile](/it/build/php-only/#riproducibilità).
