---
description: Rendere visibile un sito Docara nei motori di ricerca e nelle risposte degli assistenti IA, configurare la build e verificare il risultato prima di pubblicare.
tags: [seo, geo, ricerca, ia, llms, sitemap, robots, json-ld, scheda, share_image]
---

# SEO e GEO

La SEO aiuta i lettori a trovare il sito nei motori di ricerca. La GEO (generative engine optimization) aiuta gli assistenti come ChatGPT, Claude, Perplexity e Alice, e i motori con risposte generate dall'IA, a interpretare e citare la documentazione. Docara prepara gran parte del lavoro quando imposti l'[indirizzo pubblico del sito](/it/settings/site-address/#indirizzo-pubblico-con-site-url).

## Cosa genera Docara

Con `site_url` impostato, la build produce:

- Una **sitemap** `sitemap.xml` con tutte le pagine indicizzabili, le traduzioni e la data dell'ultima modifica (`lastmod`).
- Un file **`robots.txt`** che consente la scansione e indica la sitemap.
- L'**URL canonico** e i collegamenti alle traduzioni (`hreflang`) per ogni pagina.
- Una **descrizione** per i risultati della ricerca e per la scheda social.
- Una **scheda per social e app di messaggistica** con titolo, descrizione e immagine per Open Graph e Twitter.
- I **dati strutturati** schema.org in JSON-LD per il sito, l'articolo con lingua e data di modifica e il percorso di navigazione.
- I **file per l'IA**:
  - `llms.txt`, l'indice del sito secondo la convenzione [llmstxt.org](https://llmstxt.org/);
  - `llms-full.txt`, tutto il testo delle pagine nella lingua principale in un solo file;
  - una copia testuale per ogni pagina: `index.md` accanto a `index.html`, a cui la pagina rimanda con `<link rel="alternate" type="text/markdown">`.
- Un **reindirizzamento dalla radice del sito** alla lingua principale, con URL canonico assoluto e `noindex`.

Senza `site_url` questi elementi vengono omessi e puoi continuare a usare la consueta build per la consultazione locale.

## Cosa configurare nel progetto

1. **Indirizzo pubblico del sito** in `docara.json`, campo `site_url`. Puoi impostarlo in CI durante la pubblicazione, come descritto in [Indirizzo del sito](/it/settings/site-address/).
2. **Descrizione di ogni pagina** nel campo `description` del front matter. Indica in una frase di massimo 160 caratteri cosa troverà il lettore. Se ometti il campo Docara usa il primo paragrafo, ma una frase scritta appositamente è in genere più precisa.
3. **Immagine per i social** con `branding.share_image`. Per impostazione predefinita Docara genera un'immagine per lingua con nome, descrizione e indirizzo del sito. Per usarne una personalizzata scegli un PNG o JPEG da 1200 × 630 pixel. Docara accetta anche WebP, che alcune app non visualizzano. Usa `false` per disattivare l'immagine. Puoi sostituirla in `section.json` o in `<page>.page.json`; ogni lingua possiede una propria cartella dei contenuti, quindi puoi localizzare anche l'immagine.
4. **Descrizione del sito per l'IA** in `discovery.description`. Bastano una o due frasi che identifichino il prodotto. Se ometti il campo, `llms.txt` usa la descrizione della pagina iniziale.
5. **Accesso dei crawler per l'IA** in `discovery.ai_crawlers`:

   | Valore | Effetto |
   |---|---|
   | `allow` (predefinito) | I crawler per l'IA possono leggere il sito e gli assistenti possono citarlo. |
   | `deny` | `robots.txt` blocca GPTBot, ClaudeBot, Google-Extended, PerplexityBot, CCBot e altri crawler per l'IA. I normali motori di ricerca mantengono l'accesso. |

```json
{
  "site_url": "https://docs.example.com/",
  "discovery": {
    "description": "Documentazione del prodotto Example: installazione, configurazione e API.",
    "ai_crawlers": "allow"
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

## Scrivere pagine comprensibili agli assistenti IA

Un assistente IA legge la pagina per parti e può citarne singoli paragrafi. Per facilitare la lettura:

- Usa **un solo titolo di primo livello** e sottotitoli che aiutino a trovare le risposte.
- **Rispondi nella prima frase della sezione**, poi illustra i dettagli.
- **Usa gli stessi termini in tutte le pagine.** Spiega ogni termine nuovo alla prima occorrenza e aggiungilo al glossario.
- Fornisci **codice e comandi completi**, indicando il linguaggio del blocco, così possono essere copiati senza modifiche.
- **Collega le pagine correlate** con etichette che descrivano la destinazione, evitando «qui».

Il [rapporto sulla qualità](/it/authoring/documentation-quality/) controlla presenza e lunghezza delle descrizioni, titoli, frasi lunghe e terminologia.

## Radice del sito

Docara genera l'indirizzo principale del sito (ad esempio `https://docs.example.com/`) come pagina di reindirizzamento verso la lingua principale. I motori di ricerca la interpretano, ma un reindirizzamento HTTP 301 risulta più affidabile. Se l'hosting lo consente, configuralo seguendo gli [esempi per i server più comuni](/it/build/hosting/#reindirizzare-dalla-radice-del-sito).

## Date di modifica

La data di ogni pagina proviene dall'ultimo commit Git che ne ha modificato il file sorgente. Compare in `sitemap.xml` (`lastmod`), nei dati strutturati (`dateModified`) e in `_docara/page-metadata.json`.

La build in CI deve avere accesso alla cronologia Git. In GitHub Actions configura `fetch-depth: 0` nel passaggio `actions/checkout`, altrimenti tutte le pagine avranno la data dell'ultimo commit. Per sorgenti esterne a Git la build prosegue senza date.

## Verifica prima della pubblicazione

1. Compila il sito con `site_url` ed esegui `verify-static`: controlla `sitemap.xml`, `robots.txt`, `llms.txt` e tutti i link contenuti in questi file.
2. Esegui `docara qa report` e correggi le descrizioni vuote o troppo lunghe.
3. Apri `llms.txt` e `llms-full.txt` nel browser e controlla se un lettore che arriva da questi file riesce a identificare il sito e il suo scopo.
4. Verifica la scheda del link in un'app di messaggistica o in un [validatore Open Graph](https://www.opengraph.xyz/) e controlla i dati strutturati con il [Test dei risultati avanzati](https://search.google.com/test/rich-results).
5. Invia `sitemap.xml` a Yandex Webmaster e a Google Search Console.

## Vedi anche

- [Indirizzo del sito e motori di ricerca](/it/settings/site-address/) — contenuto di `sitemap.xml`, `robots.txt` e `llms.txt`
- [Marchio e tema](/it/settings/branding-and-theme/) — logo e immagine per i social
- [Campi di docara.json](/it/reference/docara-json/#indirizzo-e-pubblicazione)
