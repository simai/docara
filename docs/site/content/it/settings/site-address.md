---
description: Percorso base_url e indirizzo pubblico site_url, sitemap, robots.txt, llms.txt, URL canonici, schede social e titolo della scheda del browser.
tags: [site_url, base_url, sitemap, robots, llms, seo, indirizzo]
---

# Indirizzo del sito e motori di ricerca

## Percorso di base con base_url

`base_url` indica dove viene pubblicato il sito sul server: `"/"` per la radice del dominio oppure, ad esempio, `"/docs/"` per una sottocartella. Impostalo prima della build di produzione. Il generatore lo aggiunge a tutti i link interni e agli indirizzi dei file. `verify-static` verifica che i link restino entro questo percorso.

## Indirizzo pubblico con site_url

`site_url` è l'URL pubblico assoluto, formato dall'origine del sito e da `base_url`. La parte del percorso deve coincidere con `base_url`, altrimenti la build si interrompe con `SITE_URL_BASE_MISMATCH`.

```json
{
  "base_url": "/docara/",
  "site_url": "https://simai.github.io/docara/",
  "discovery": {
    "description": "Documentazione di Docara.",
    "llms_links": [
      {"title": "Manifest IA", "path": "ai.json", "description": "Indice della documentazione leggibile da macchina"}
    ]
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

Quando imposti `site_url`, la build inoltre:

- scrive `sitemap.xml`, `robots.txt`, `llms.txt` e `llms-full.txt` alla radice del sito, sotto `base_url`;
- salva una copia testuale `index.md` accanto a ogni pagina indicizzabile;
- genera URL assoluti per `canonical` e `hreflang` di ogni pagina e per l'indirizzo canonico delle pagine di reindirizzamento;
- aggiunge dati strutturati schema.org in JSON-LD, tra cui `WebSite`, `TechArticle` (oppure `WebPage` per la pagina iniziale di una lingua) con `inLanguage`, `dateModified` e immagine, e `BreadcrumbList` per le pagine con percorso di navigazione;
- aggiunge le schede Open Graph e Twitter con `og:title`, `og:description`, `og:url`, `og:type` (`website` per la pagina iniziale della lingua, `article` per le altre), `og:locale`, `og:locale:alternate` per le traduzioni, `og:site_name`, `twitter:card`, `og:image` e `twitter:image`.

**`sitemap.xml`** elenca l'URL assoluto di ogni pagina pubblicata e indicizzabile. Il campo `lastmod` contiene la data dell'ultimo commit Git relativo al file sorgente della pagina. Se manca Git, la data viene omessa. Le pagine tradotte includono riferimenti `xhtml:link hreflang` a tutte le traduzioni. La sitemap esclude bozze (`draft: true`), pagine con `noindex: true` nel front matter, reindirizzamenti, `404.html`, altre pagine di errore (ultimo segmento della rotta con codice 4xx o 5xx, ad esempio `404/`) e pagine che in modalità `publish-current` mostrano il testo originale al posto della traduzione.

**`robots.txt`** autorizza la scansione del sito e indica dove si trova `sitemap.xml`. Con `discovery.ai_crawlers: "deny"` impedisce l'accesso ai crawler per l'IA, tra cui GPTBot, ClaudeBot, Google-Extended, PerplexityBot e CCBot. I normali motori di ricerca possono ancora accedere. I crawler leggono il file solo alla radice del dominio. Per un sito in una sottocartella, come un progetto su GitHub Pages, la radice deve servire lo stesso file o indicare la sitemap.

**`llms.txt`** segue la convenzione [llmstxt.org](https://llmstxt.org/). Contiene il nome del sito come titolo, una descrizione (da `discovery.description` oppure dalla descrizione della pagina iniziale della lingua principale), le sezioni principali del menu di quella lingua con link e descrizioni, le pagine iniziali delle altre lingue e i file leggibili da macchina: le voci di `discovery.llms_links`, `sitemap.xml` e `_docara/page-metadata.json`. Specifica i percorsi in `llms_links` a partire da `base_url`. Puoi creare un file anche dopo la build, ad esempio `ai.json` con uno script separato, purché sia presente quando esegui `verify-static`.

**`llms-full.txt`** raccoglie in un unico file il testo di tutte le pagine indicizzabili della lingua principale. Ogni pagina comincia con titolo, descrizione e URL e usa link assoluti verso le altre pagine del sito. Il file **`index.md`** accanto a ciascuna pagina contiene la corrispondente copia testuale ed è segnalato da `<link rel="alternate" type="text/markdown">`. Docara crea queste copie solo per le pagine scritte in Markdown, escludendo il front matter e i blocchi `:::preserved`. Per gli usi di questi file e la scrittura per l'IA, consulta [SEO e GEO](/it/settings/seo-and-geo/).

`branding.share_image` imposta l'immagine social. Accetta un PNG o JPEG del progetto (alcuni social non visualizzano WebP), `"auto"` o `false`. Con `"auto"`, valore predefinito, Docara genera un'immagine di 1200 × 630 pixel per lingua con il nome del sito, la descrizione della pagina iniziale di quella lingua (`discovery.description` per la lingua principale) e l'indirizzo del sito. Sono necessari PHP con GD e FreeType. Se mancano, l'immagine viene omessa. Sono supportati i caratteri latini, cirillici e greci; il testo in altri sistemi di scrittura viene omesso. Usa `false` per disattivare l'immagine. Puoi ridefinirla in `section.json` o in `*.page.json`. La pubblicazione dell'immagine richiede `site_url`.

Se ometti `site_url`, questi file e tag non vengono generati. Se la radice dei contenuti pubblica già `robots.txt`, `sitemap.xml`, `llms.txt` o `llms-full.txt`, impostare `site_url` causa l'errore `DISCOVERY_FILE_COLLISION`.

Con `site_url` configurato, `verify-static` verifica la presenza e il contenuto di tre file. Per `sitemap.xml` controlla che il formato sia un urlset valido, che ogni URL si trovi sotto `site_url` e conduca a una pagina generata e indicizzabile, che tutte queste pagine compaiano nella sitemap e che ogni `hreflang` punti alla lingua corretta. Controlla inoltre che `robots.txt` corrisponda al contenuto previsto e che ogni link di `llms.txt` punti a un file della build sotto `site_url`.

Se il sito occupa un percorso di un portale, configura `portal` insieme a `site_url`: la build genera solo `llms.txt` e lascia al portale `sitemap.xml` e `robots.txt`. Consulta [Build per un portale](/it/build/portal/).

In CI puoi impostare `site_url` nello stesso passaggio di `base_url`. Su GitHub Pages entrambi i valori provengono da `actions/configure-pages`:

```bash
jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
  '.base_url = $base | .site_url = $site' docara.json > docara.json.pages
mv docara.json.pages docara.json
```

Qui `BASE_PATH` corrisponde a `steps.pages.outputs.base_path` e `SITE_URL` a `steps.pages.outputs.base_url`. È la configurazione usata per
<https://simai.github.io/docara/>.

## Titolo della scheda del browser

Il tag `<title>` usa il formato «Titolo della pagina — Nome del sito». Se coincidono, come spesso accade nella pagina iniziale, il nome compare una volta sola: `<title>Docara</title>`.

## Vedi anche

- [Pubblicare su un servizio di hosting](/it/build/hosting/) — impostare `base_url` su diversi servizi
- [Build per un portale](/it/build/portal/)
- [Campi di indirizzo e pubblicazione in docara.json](/it/reference/docara-json/#indirizzo-e-pubblicazione)
