---
description: Come Docara combina le impostazioni di sito, sezione e pagina, come funziona il ripristino e come risalire all'origine di un valore.
tags: [impostazioni, configurazione, ereditarieta, reset, docara-json, section-json, page-json]
---

# Sito, sezione e pagina

Docara legge la configurazione da file JSON su tre livelli:

| Livello | File | Ambito |
| --- | --- | --- |
| Sito | `docara.json` | Tutte le pagine |
| Sezione | `section.json` | La cartella e tutte le pagine discendenti |
| Pagina | `<page>.page.json` | Una singola pagina Markdown |

Ogni file contiene il campo `schema`. Il campo facoltativo `version`, se presente, vale `1` e indica la versione del formato del file, indipendentemente dalla versione della documentazione. Un campo sconosciuto, un tipo errato, un ramo di presentazione vuoto o un percorso non sicuro interrompono la build. I campi sono documentati in [docara.json](/it/reference/docara-json/) e [section.json e page.json](/it/reference/section-and-page/).

## Impostazioni disponibili a ciascun livello

| Campo | Sito | Sezione | Pagina |
| --- | :---: | :---: | :---: |
| `preset`, `title`, `locale` | ✓ | ✓ | ✓ |
| `branding`, `layout`, `settings`, `examples`, `code` | ✓ | ✓ | ✓ |
| `navigation`, `header_navigation`, `search`, `reading` | ✓ | ✓ | ✓ |
| `reader_preferences` | ✓ | — | — |
| `framework_lock`, `content_root`, `base_url`, `site_url`, `default_locale`, `locales`, `locale_routing`, `translation_tracking`, `documentation_tracking` | ✓ | — | — |
| `documentation_version`, `redirects_file`, `page_transforms`, `not_found`, `discovery`, `portal`, `theme`, `effects`, `smart` | ✓ | — | — |
| `description`, `slug` | — | — | ✓ |

`section.json` si applica alla pagina di panoramica associata alla cartella e a tutti i suoi discendenti. Il lock del Framework, la radice dei contenuti, l'indirizzo di base, il registro delle lingue, la versione della documentazione, i reindirizzamenti e il namespace del progetto si configurano a livello di sito. Se la sezione eredita tutte le impostazioni, puoi omettere il file.

Anche il file della pagina è facoltativo. Senza `install.page.json`, `install.md` eredita la configurazione del sito e delle sezioni superiori. Il testo principale resta in `<route>.md`. Usa i [metadati Markdown](/it/authoring/markdown/#metadati-della-pagina) per `title`, `description`, `tags`, `draft` e `translation_key` e il file della pagina per `slug`, tipo di pagina, menu, layout e altre impostazioni di presentazione. Se rinomini una pagina, esegui una build completa e configura un [reindirizzamento](/it/authoring/redirects/) dal vecchio indirizzo.

## Valori integrati e progetto iniziale

Docara parte da un piccolo insieme di valori integrati:

| Campo | Valore integrato |
| --- | --- |
| `content_root` | `"content"` |
| `layout.key` | `"docara.docs"` |
| `layout.container.max` | `7` |
| `layout.content.gap` | `0` |
| `layout.scrollbar.preset` | `"overlay"` |
| `layout.regions.header.enabled` | `true` |
| `layout.regions.sidebar.enabled` | `true` |
| `layout.regions.main.enabled` | `true` |
| `layout.regions.outline.enabled` | `true` |
| `layout.regions.footer.enabled` | `false` |
| `search.enabled` | `false` |
| `search.indexed` | `true` |
| `reading.breadcrumbs` | `true` |
| `reading.toc` | `true` |
| `reading.mobile_toc` | `"auto"` |
| `reading.toc_depth` | `3` |
| `reading.previous_next` | `true` |
| `examples.fullscreen` | `true` |
| `examples.wrap` | `true` |
| `code.wrap` | `true` |

Il progetto creato con `init` specifica in `docara.json` la vista `docs`, la lingua, `base_url` alla radice, il marchio, il contenitore `7`, il tema di sistema, la versione della documentazione, il file dei reindirizzamenti, la ricerca attiva e il pannello del lettore con la scelta del tema. Questi valori sono espliciti e modificabili nel file del progetto.

## Esempio di docara.json

```json
{
  "schema": "docara.site.v1",
  "title": "Il mio progetto",
  "preset": "docs",
  "content_root": "content/it",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "it",
  "locales": {
    "missing_page_policy": "skip",
    "it": {
      "label": "Italiano",
      "direction": "ltr",
      "content_root": "content/it",
      "public_prefix": "it",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "documentation_version": "current",
  "redirects_file": "redirects.json",
  "base_url": "/",
  "branding": {
  "title": "Il mio progetto",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  },
  "layout": {
    "key": "docara.docs",
    "container": { "max": 7 },
    "content": { "gap": 0 },
    "scrollbar": { "preset": "overlay" }
  },
  "settings": {
    "theme": "system",
    "modal_blur": "none",
    "ui_radius": "default"
  },
  "examples": {
    "fullscreen": true,
    "wrap": true
  },
  "code": {
    "wrap": true
  },
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.font_size", "appearance.content_width"]
      }
    ]
  },
  "search": { "enabled": true, "indexed": true },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Per una sezione, ad esempio `content/it/guides/section.json`:

```json
{
  "schema": "docara.section.v1",
  "title": "Guide",
  "branding": { "label": "Guida per l'utente" },
  "layout": { "container": { "max": 6 } },
  "search": { "indexed": true },
  "reading": { "toc_depth": 4 }
}
```

Per una pagina, ad esempio `content/it/guides/install.page.json`:

```json
{
  "schema": "docara.page.v1",
  "title": "Installazione",
  "description": "Come installare il progetto.",
  "slug": "guides/install",
  "navigation": { "order": 20 },
  "reading": { "previous_next": false }
}
```

## Ordine di ereditarietà

Per `content/guides/install.md` i livelli si applicano sempre in questo ordine:

:::steps
1. Valori integrati di Docara.
2. `docara.json`.
3. `section.json` facoltativo alla radice.
4. `content/section.json`.
5. `content/guides/section.json`.
6. `content/guides/install.page.json`.
7. Contenuto Markdown.

:::

Ogni livello sostituisce quello precedente solo per i valori che dichiara esplicitamente. Il livello più vicino alla pagina può ridefinire solo i campi ammessi. L'unione degli oggetti non rende ammissibili le chiavi sconosciute.

| Dato in ingresso | Risultato |
| --- | --- |
| Campo assente | Conserva il valore ereditato |
| Oggetto con parte delle chiavi | Unisce ricorsivamente gli oggetti |
| Array | Sostituisce l'intero array precedente |
| Scalare | Sostituisce il valore precedente |
| `{}` o `[]` in un ramo di presentazione | Errore di schema |
| `{"$reset": true}` | Svuota il ramo lasciando un oggetto vuoto |
| Reset con altre chiavi | Svuota il ramo, poi applica i nuovi valori |

Per ripristinare un valore del livello superiore, elimina il campo dal livello più vicino. Copiare verso il basso l'intero oggetto risultante nasconde l'origine dei valori e impedisce di ereditare i futuri aggiornamenti dei valori predefiniti.

La parte strutturale di `layout` fa eccezione. Dopo il reset, Docara ripristina il valore registrato di `layout.key` e la mappa completa di `layout.regions`, così la pagina conserva una struttura verificabile. Se il reset non specifica un nuovo valore, `layout.container` torna al valore integrato `{"max": 7}`. I valori personalizzati del layout vengono rimossi.

La stessa gerarchia vale per `examples.fullscreen`, `examples.wrap` e `code.wrap`. L'opzione `fullscreen`, il cui nome è stato mantenuto per compatibilità, abilita la verifica del comportamento responsivo di un esempio isolato. I parametri `fullscreen` e `wrap` di un singolo `:::example` si applicano dopo la configurazione risolta e agiscono solo su quel blocco.

## Esempi di ereditarietà e reset

### Sovrascrittura parziale

Il marchio di base può comprendere title, label e logo. La sezione modifica soltanto label:

```json
{
  "schema": "docara.section.v1",
  "branding": { "label": "API" }
}
```

Title e logo continuano a essere ereditati.

### Reset con nuovi valori

Per rimuovere i file del marchio ereditati e mantenere soltanto il nome testuale:

```json
{
  "schema": "docara.page.v1",
  "branding": {
    "$reset": true,
    "title": "Versione per la stampa"
  }
}
```

La pagina risultante non eredita più `logo`, `logo_dark`, `favicon` e `label`.

### Reset senza valori

```json
{
  "schema": "docara.page.v1",
  "navigation": { "$reset": true }
}
```

Nel piano risultante `navigation` diventa un oggetto JSON vuoto e la provenienza del ramo indica il file della pagina. I valori precedenti vengono eliminati. In fase di rendering, senza un valore esplicito la pagina rimane visibile e non riceve un ordine specifico. Se invece ometti l'intero ramo dal file della pagina si conservano i valori ereditati.

### Ricerca

La sezione esclude le proprie pagine dall'indice:

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

Una singola pagina azzera quel ramo e definisce una nuova configurazione completa:

```json
{
  "schema": "docara.page.v1",
  "search": {
    "$reset": true,
    "enabled": true,
    "indexed": true
  }
}
```

Indicando soltanto `{"indexed": true}` senza il reset, `enabled` rimane ereditato.

### Contesto di lettura

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "$reset": true,
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 2,
    "previous_next": false
  }
}
```

Il reset riguarda solo `reading`; branding, layout, search e navigation seguono ciascuno la propria ereditarietà.

### Regioni del layout

La sezione disattiva l'indice di destra per tutti i discendenti:

```json
{
  "schema": "docara.section.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": false }
    }
  }
}
```

Una singola pagina può riattivarlo:

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": true }
    }
  }
}
```

L'elenco `sections` ereditato viene conservato. Se specifichi esplicitamente `sections`, il nuovo array sostituisce l'intera composizione precedente. Consulta [Regioni del layout](/it/settings/layout-and-regions/).

L'[esempio di composizione tra sito, sezione e pagina](/it/examples/composition-inheritance/) mostra il marchio ereditato, la barra laterale sostituita, la regione aside disattivata dalla sezione e ripristinata dalla pagina, e il piè di pagina attivato soltanto per una pagina.

## Origine del valore

Dopo la build apri la ricevuta accanto all'output:

```text
build_<environment>.docara/resolved-page-plans.json
```

Trova la pagina tramite `output` o `url`, poi:

1. Leggi il risultato in `resolved_page_plan.configuration`.
2. Individua il JSON Pointer del campo, ad esempio `/layout/container/max`.
3. Cerca lo stesso puntatore in `provenance`.
4. Verifica in `trace` la sorgente indicata e il suo SHA-256.

`@defaults` indica un valore integrato. `docara.json`, `section.json` o il file della pagina identificano il file responsabile. Se dopo il reset manca il puntatore, il valore è stato eliminato. Rimane invece il puntatore del ramo svuotato, che identifica il file che ha eseguito il reset. Per i campi della ricevuta consulta [Schemi JSON](/it/reference/schemas/#piano-della-pagina-dopo-la-build).

Per una singola pagina puoi ottenere le stesse informazioni con:

```bash
docara inspect page /it/components/blocks/alert/ --json
docara build production --page=/it/components/blocks/alert/
```

## Quando occorre una build completa

Cambiare lingue, indirizzi, menu, etichette comuni in `lang.json`, schema o `section.json` richiede una build completa, perché menu, ricerca, link di navigazione e più pagine discendenti cambiano insieme. Se esiste ancora la ricevuta della build completa, una modifica al testo o alle impostazioni di una singola pagina consente di ricompilare soltanto quella pagina con `build --page`.

## Vedi anche

- [docara.json](/it/reference/docara-json/) — campi del sito
- [section.json e page.json](/it/reference/section-and-page/) — campi della sezione e della pagina
- [Marchio e tema](/it/settings/branding-and-theme/)
