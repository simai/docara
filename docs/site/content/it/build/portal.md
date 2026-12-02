---
description: "Genera un sito Docara per un percorso del portale e prepara un archivio di rilascio con somma di controllo e ricevuta."
---

# Generare un sito per il portale

Un portale come `https://portal.example.com/` riunisce più prodotti nello stesso sito. Ogni prodotto ha un percorso, ad esempio `/it/acme/docs/`. Il portale gestisce la pagina iniziale, i prefissi linguistici e i file dell’hosting. La sezione `portal` di `docara.json` configura la build per questo percorso. Il comando `portal-artifact` prepara tre file di rilascio che il portale può scaricare e verificare per distribuire il prodotto nel percorso previsto.

## Configurazione

Per il portale usa una configurazione separata con una sola lingua, il percorso del portale in `base_url`, l’indirizzo completo in `site_url` e la sezione `portal`.

```json
{
  "default_locale": "it",
  "locales": {
    "it": {
      "label": "Italiano",
      "direction": "ltr",
      "content_root": "content/it",
      "public_prefix": "",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "default_unprefixed",
    "root": "default_locale",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": false
  },
  "base_url": "/it/acme/docs/",
  "site_url": "https://portal.example.com/it/acme/docs/",
  "portal": {
    "product": "acme-docs",
    "home_url": "https://portal.example.com/it/",
    "home_label": "portal.example.com"
  }
}
```

| Chiave | Obbligatoria | Significato |
|---|---|---|
| `portal.product` | Sì | Identificatore nel registro prodotti del portale. Usa lettere latine minuscole, cifre e trattini e inizia con una lettera. Compare nei nomi dei file di rilascio. |
| `portal.home_url` | Sì | Indirizzo `https` assoluto della pagina iniziale del portale. L’intestazione di ogni pagina contiene un link a questa destinazione. |
| `portal.home_label` | No | Testo del link alla pagina iniziale del portale, fino a 80 caratteri. Per impostazione predefinita viene usato il nome dell’host di `home_url`. |

La build si interrompe con un errore nei casi seguenti:

- Manca `site_url` (`PORTAL_SITE_URL_REQUIRED`).
- Sono attive più lingue (`PORTAL_SINGLE_LOCALE_REQUIRED`). Ogni lingua va generata separatamente per il proprio percorso del portale.
- `locale_routing.strategy` è diverso da `default_unprefixed` (`PORTAL_UNPREFIXED_ROUTING_REQUIRED`). Il percorso del portale contiene già il prefisso linguistico e le pagine interne devono essere prive di prefisso.

Un sito senza la sezione `portal` mantiene il normale comportamento di build.

## Cosa cambia nella build

- L’URL `canonical` di ogni pagina è l’indirizzo completo sul portale, formato da `site_url` e dal percorso della pagina.
- L’intestazione inizia con un link a `portal.home_url` e ha l’attributo `data-portal-shell="header"`. Il piè di pagina ha `data-portal-shell="footer"`. Il portale verifica questi attributi per passare all’interfaccia condivisa.
- Il file `llms.txt` rimane nella build e rimanda alle pagine e a `_docara/page-metadata.json` usando gli indirizzi del portale. Il portale stesso genera `sitemap.xml` e `robots.txt`.
- Se i contenuti o le risorse pubblicano `CNAME`, `.nojekyll`, `robots.txt`, `sitemap.xml` o `404.html` nella radice della build, compare l’errore `PORTAL_FILE_COLLISION`.
- La build omette la [pagina 404](/it/build/hosting/#pagina-404) perché è il portale a rispondere agli indirizzi inesistenti. L’opzione `"not_found": {"enabled": true}` interrompe la build con `PORTAL_NOT_FOUND_PAGE_FORBIDDEN`. Il file `404.md` viene pubblicato come una normale pagina `404/`.
- I link scritti per il sito con il prefisso linguistico vengono risolti senza ripetere il prefisso. Ad esempio, per un sito servito in `/it/acme/docs/`, il link Markdown `[Guida rapida](/it/start/quick-start/)` punta sotto `/it/acme/docs/start/quick-start/`. Lo stesso vale per percorsi dalla radice come `/start/`.
- Indice di ricerca, risorse, file multimediali e riquadri degli esempi rimangono nella build e sono serviti sotto `base_url`.

Genera e verifica il sito come per gli altri ambienti:

```bash
php vendor/bin/docara build portal
php vendor/bin/docara verify-static build_portal
```

Per un sito destinato al portale, `verify-static` controlla `llms.txt` e l’assenza dei file gestiti dal portale. Gli errori riportano `reference: "@discovery-files"`.

## Preparare i file di rilascio

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

Il comando legge `build_<environment>` (per impostazione predefinita `build_production`) e la sezione `portal` di `docara.json`. Scrive nella directory indicata da `--output` o, per impostazione predefinita, in `build_<environment>.portal/`:

| File | Contenuto |
|---|---|
| `<product>-<version>-portal.tar.gz` | Build con `index.html` nella radice dell’archivio. |
| `<product>-<version>-portal.tar.gz.sha256` | SHA-256 dell’archivio nel formato di `sha256sum`. |
| `<product>-<version>-portal-receipt.json` | Ricevuta `simai.io.portal-artifact` versione 1. |

`<version>` deriva da `--product-version` oppure da `--release` senza la `v` iniziale.

```bash
php vendor/bin/docara portal-artifact portal \
  --release=v1.2.0 \
  --repository=acme/docs \
  --commit="$(git rev-parse HEAD)" \
  --output=portal-out
```

Esempio di ricevuta:

```json
{
    "schema": "simai.io.portal-artifact",
    "version": 1,
    "product": "acme-docs",
    "release": "v1.2.0",
    "repository": "acme/docs",
    "commit": "<40 hex>",
    "locale": "it",
    "base_path": "/it/acme/docs/",
    "archive": "acme-docs-1.2.0-portal.tar.gz",
    "sha256": "<64 hex>",
    "files": 1706,
    "framework_pair": "ui-<12 hex>",
    "docara_version": "3.6.0"
}
```

`files` è il numero di file nell’archivio. `framework_pair` identifica la coppia di versioni di SIMAI Framework che le pagine caricano. `docara_version` indica la versione di Docara che ha preparato l’archivio.

Prima di scrivere i file, il comando verifica il sito e si interrompe con `PORTAL_PAGE_INVALID`, `PORTAL_FILE_COLLISION`, `PORTAL_INDEX_MISSING` o `PORTAL_BUILD_LINK` quando:

- la build contiene un link simbolico o un file riservato al portale;
- manca `index.html` nella radice;
- una pagina non contiene `<html lang>` nella lingua della build, un `<title>` non vuoto, una descrizione o il link alla pagina iniziale del portale;
- l’URL `canonical` di una pagina è esterno a `site_url`;
- le pagine caricano coppie diverse del Framework.

Se manca `description` nei metadati iniziali, Docara usa il primo paragrafo. Se la pagina non ha paragrafi, aggiungi `description` nei metadati. Le pagine di reindirizzamento non richiedono una descrizione: il loro `canonical` punta alla destinazione sotto `base_url`.

## Riproducibilità dell’archivio

A parità di build, questi accorgimenti rendono riproducibile l’archivio:

- Le voci tar sono ordinate per percorso e le directory precedono il proprio contenuto.
- Ogni voce ha data di modifica 0, proprietario `root` (0:0) e permessi `0644` per i file o `0755` per le directory.
- L’intestazione gzip ha valori fissi. Omette il nome del file e usa tempo 0 e sistema operativo non specificato.

I byte compressi dipendono dall’implementazione di zlib. Confronta archivi prodotti sulla stessa piattaforma. Genera l’archivio canonico in un unico ambiente, ad esempio nella CI del progetto. Il portale usa lo SHA-256 riportato nella ricevuta.

Dalla versione 3.5.0, la documentazione di Docara viene pubblicata solo su GitHub Pages. Il flusso di rilascio del motore non genera né allega più l’archivio per il portale della propria documentazione. La sezione `portal` e il comando `portal-artifact` rimangono disponibili ai progetti.

Verifica dopo il download:

```bash
sha256sum -c acme-docs-1.2.0-portal.tar.gz.sha256
jq -r .sha256 acme-docs-1.2.0-portal-receipt.json
```

Le due impronte devono coincidere.
