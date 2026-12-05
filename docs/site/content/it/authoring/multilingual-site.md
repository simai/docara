---
description: "Configura un sito in più lingue con tag BCP 47, indirizzi e direzione di scrittura per ogni lingua, verifica delle traduzioni e testi dell’interfaccia."
tags: [i18n, l10n, traduzione, traduzioni, localizzazione, multilingue, lingua, lingue]
---

# Sito multilingue

Un progetto Docara può dichiarare un numero qualsiasi di impostazioni locali, identificate da tag BCP 47 come `ar`, `zh-Hans`, `fr-CA` e `sr-Latn-RS`. Per ognuna si definiscono un albero di file Markdown, un prefisso pubblico per gli URL, la direzione di scrittura e una sequenza esplicita di lingue di riserva per i testi dell’interfaccia. Un solo comando compila tutte le lingue dichiarate.

Nell’esempio, la lingua predefinita del sito è l’inglese e viene pubblicata sotto `/en/`. I testi vengono scritti in russo (`/ru/`) e tradotti in inglese e arabo (`/ar/`). L’indirizzo `/` reindirizza sempre alla lingua predefinita.

## 1. Crea la stessa struttura dei contenuti

```text
content/
  en/
    index.md
    guide/
      install.md
  ru/
    index.md
    guide/
      install.md
  ar/
    index.md
    guide/
      install.md
```

Esempio minimo di pagina nella lingua sorgente, `content/ru/index.md`:

```markdown
# Документация

Начните с руководства по установке.
```

Crea le pagine delle altre lingue con gli stessi percorsi relativi. Docara abbina `index.md` e `guide/install.md` alle rispettive traduzioni tramite il percorso, sia per `hreflang` sia per il selettore della lingua. Se manca una traduzione, il sistema non inventa una corrispondenza.

Ogni lingua deve avere un file `content/<lingua>/lang.json` per le etichette dell’interfaccia, ad esempio «Cerca», «Vai al contenuto» e «Copia». Se manca il file, la compilazione si interrompe con `MESSAGE_NOT_FOUND`. Per inglese e russo puoi copiare i file distribuiti con il pacchetto:

```bash
cp vendor/simai/docara/stubs/minimal/en/content/en/lang.json content/en/lang.json
cp vendor/simai/docara/stubs/minimal/ru/content/ru/lang.json content/ru/lang.json
```

Per un’altra lingua, traduci uno dei due file. Se hai configurato una lingua di riserva, il file può essere incompleto: le stringhe obbligatorie mancanti vengono lette dalla lingua di riserva, mentre per le altre Docara usa i testi predefiniti (passaggio 2).

## 2. Dichiara le lingue

Sostituisci `docara.json` con questa configurazione completa:

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "content_root": "content/en",
  "default_locale": "en",
  "documentation_version": "current",
  "base_url": "/",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Русский",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "translations.lock.json"
  },
  "branding": {
    "title": "Acme",
    "label": "Docs",
    "mode": "text",
    "size": "medium"
  },
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Tutte le lingue elencate in `fallbacks` devono essere dichiarate nello stesso registro. Il file arabo `content/ar/lang.json` può omettere alcune etichette obbligatorie: verranno lette da `content/en/lang.json`. Questa regola riguarda l’interfaccia. I contenuti Markdown richiedono una traduzione propria. Per la scrittura da destra a sinistra indica esplicitamente `"direction": "rtl"`.

Ogni lingua può avere un menu di intestazione distinto. Ad esempio, `content/ru/section.json` contiene etichette in russo:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "start", "label": "Быстрый старт", "href": "/ru/start/quick-start/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

In `content/en/section.json` puoi scegliere altre voci:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "docs", "label": "Documentation", "href": "/en/"},
      {"id": "components", "label": "Components", "href": "/en/components/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Il numero di voci può variare da una lingua all’altra. Le etichette devono essere tradotte dall’autore.

## 3. Verifica lo stato delle traduzioni

`translation_tracking` confronta i file Markdown e `lang.json` di ciascuna traduzione con quelli della lingua sorgente (`source_locale`, qui il russo). In modalità di report segnala le differenze senza interrompere la compilazione. Routing, lingue di riserva e `missing_page_policy` rimangono quelli configurati:

```bash
php vendor/bin/docara translations status
php vendor/bin/docara translations status --locale=en
php vendor/bin/docara translations status --status=stale --json
```

Le pagine con lo stesso percorso relativo vengono abbinate automaticamente. Se i percorsi differiscono, assegna a entrambe lo stesso `translation_key`. I titoli simili non bastano a creare una corrispondenza. Le esclusioni intenzionali vengono salvate in `translations.lock.json` con una motivazione obbligatoria.

Conserva la struttura della pagina tradotta: livelli dei titoli, blocchi `:::` e relativi parametri, link, tabelle, elenchi e blocchi di codice. Una differenza strutturale produce lo stato `structure_mismatch`. Puoi modificare:

- il testo di titoli, didascalie, paragrafi e link;
- la lingua e il frammento di un link interno: `/ru/start/#шаги` e `/en/start/#steps` sono equivalenti, così come `#шаги` e `#steps`;
- il percorso di un link esterno sullo stesso sito: `https://semver.org/lang/ru/` e `https://semver.org/` sono equivalenti e permettono di collegare la versione esterna nella lingua del lettore;
- nei parametri di un blocco `:::`, i testi per il lettore (`label`, `title`, `alt`, `caption`, `text`), la dimensione del file (`file_size`), la scheda selezionata (`default`) e la lingua negli indirizzi `src` e `href`. Ad esempio, `/ru/demo/` e `/en/demo/` sono equivalenti, così come `inputs.json` e `inputs.en.json`;
- il contenuto dei blocchi di codice, inclusi commenti e testi di esempio. Vengono confrontati soltanto il numero e il linguaggio dei blocchi.

Dopo aver verificato la traduzione, genera un piano associato agli hash dei file. Per applicarlo, usa l’identificatore di quel piano:

```bash
php vendor/bin/docara translations accept \
  --locale=en --key=guide/install.md --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

Puoi accettare un gruppo di traduzioni verificate in un unico piano. Ripeti `--key`, seleziona una sezione tramite il prefisso della chiave o usa un filtro del report:

```bash
# Due chiavi
php vendor/bin/docara translations accept --locale=en \
  --key=guide/install.md --key=guide/update.md --review=human_reviewed --dry-run --json
# Intera sezione guide/
php vendor/bin/docara translations accept --locale=en --prefix=guide/ --dry-run --json
# Tutte le voci elencate da translations status --locale=en --status=unverified
php vendor/bin/docara translations accept --locale=en --status=unverified --dry-run --json
# Stringhe di lang.json
php vendor/bin/docara translations accept --locale=en --kind=lang --status=stale --dry-run --json
```

Il piano include in `accepted` solo le voci selezionate con stato `unverified` o `stale`. Le voci con altri stati (`orphan`, `missing`, `structure_mismatch` e così via) compaiono in `skipped` e rimangono invariate. Il piano incorpora gli hash di tutti i file letti e si applica con `--apply=<plan-sha256>`. Le esclusioni tramite `--exclude-reason` continuano a riguardare una singola chiave.

Se tra i due comandi cambiano Markdown, `lang.json`, la configurazione o il file di lock, il piano non viene applicato. `ai_verified` indica una verifica tecnica e dei contenuti effettuata con l’IA. Usa `human_reviewed` solo dopo una revisione editoriale separata. Il compilatore non chiama servizi di IA, non accede alla rete e non modifica i sorgenti.

### Sezioni generate automaticamente

Uno script del progetto può generare parti della pagina che cambiano a ogni rilascio, come un numero di versione o un riferimento al codice. Per evitare che la traduzione risulti obsoleta quando il testo non è cambiato, racchiudi queste parti tra due marcatori, ognuno su una riga separata:

```markdown
<!-- docara:generated -->
Versione corrente: 2.4.1
<!-- /docara:generated -->
```

Il contenuto tra i marcatori viene escluso sia dal controllo di aggiornamento sia dal confronto strutturale. Il tuo script deve generare la sezione per ogni lingua. Docara non la traduce e non la genera. I marcatori non compaiono sul sito.

## Modalità rigorosa publish-current

In modalità `report` la compilazione pubblica tutte le traduzioni nello stato in cui si trovano. Per evitare di mostrare traduzioni obsolete o non verificate, attiva la modalità rigorosa:

```json
{
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "publish-current",
    "lock_file": "translations.lock.json"
  }
}
```

Per ogni pagina nella lingua di destinazione si applica questa regola:

| Stato della traduzione | Contenuto pubblicato all’indirizzo della traduzione |
|---|---|
| `current`, `excluded` | La traduzione esistente |
| `stale`, `unverified`, `structure_mismatch` | La pagina sorgente accompagnata da un avviso nella lingua di destinazione |
| `orphan` | Nessuna pagina: manca il sorgente |
| `missing` | Si applica `locales.missing_page_policy`, come di consueto |
| `duplicate_key` | La compilazione si interrompe perché la pagina da pubblicare è ambigua |

Mostrare il sorgente mantiene funzionanti i link, i segnalibri e il selettore della lingua che già puntano alla traduzione, evitando di presentare una versione obsoleta. Se la pagina è del tutto assente (`missing`), continua ad applicarsi `missing_page_policy`.

Una pagina che mostra il testo sorgente:

- usa il menu, il tema e l’interfaccia della lingua di destinazione (`lang="en"` nell’esempio), ma il titolo e il contenuto provengono dalla pagina sorgente;
- assegna la lingua sorgente all’elemento `<article>` e alle voci dell’indice della pagina mediante `lang`, aggiungendo `dir` quando la direzione è diversa. I lettori di schermo possono così leggere il testo nella lingua corretta. L’avviso e l’interfaccia restano nella lingua di destinazione;
- inizia con un avviso che contiene il link all’originale;
- riceve `<meta name="robots" content="noindex">` e un `canonical` che punta al sorgente. È esclusa dai riferimenti `hreflang` propri e del sorgente, dalla ricerca del sito e da `sitemap.xml`.

L’avviso predefinito inglese è «This page is being translated; the original is shown (Русский).», con un testo equivalente per il russo. Puoi personalizzarlo in `content/<locale>/lang.json` tramite `language.fallback_notice`: `{source}` viene sostituito da un link alla pagina originale.

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "language": {
    "fallback_notice": "This page is being translated; showing the Russian original ({source})."
  }
}
```

Le stringhe di `lang.json` in stato `stale`, `unverified` o `structure_mismatch` vengono sostituite dalla stringa della lingua sorgente. Per le stringhe mancanti valgono le regole ordinarie della lingua.

Al termine della compilazione vengono elencate le traduzioni non pubblicate:

```text
Translations held back (mode publish-current): 2 page(s) show the source text, 1 page(s) withheld, 1 string(s) show the source text.
- source_fallback  stale        guide/install.md [en] content/en/guide/install.md
- source_fallback  unverified   components.md [en] content/en/components.md
- withheld         orphan       legacy.md [en] content/en/legacy.md
- source_string    lang:search.placeholder [en]
```

Lo stesso elenco viene salvato in `build_<environment>.docara/translation-publication.json`. La modalità `report` conserva il comportamento consueto.

## 4. Compila e verifica tutte le lingue

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Verifica il reindirizzamento da `/` e apri `/ru/`, `/en/` e `/ar/`. Nelle pagine abbinate controlla il pulsante con l’icona della lingua, il menu delle lingue e i link `hreflang`. L’elemento HTML radice della pagina araba deve avere `lang="ar"` e `dir="rtl"`. L’indice di ricerca registra la lingua di ogni voce, distinguendo i percorsi uguali di lingue diverse.

## Traduzioni mancanti

Con `missing_page_policy: "skip"`, se manca `content/ar/guide/install.md`, la compilazione omette la pagina araba e il selettore di lingua non propone un URL inesistente. Per richiedere le stesse pagine in tutte le lingue scegli `"error"`: la compilazione si interromperà indicando il percorso atteso. Evita di copiare il Markdown russo per simulare una traduzione: se l’indirizzo serve prima della traduzione, scegli `"redirect"` o `"source"` (vedi sotto). Se una voce dell’interfaccia proviene da `fallbacks`, il report indica la lingua di riserva e continua a segnalare la traduzione propria come mancante.

## Lingua di redazione, stato della lingua e reindirizzamenti

Queste impostazioni seguono lo standard comune di localizzazione SIMAI: le pagine si scrivono in una sola lingua e si traducono prima in inglese, e chi legge non vede mai testo in un’altra lingua all’indirizzo della propria.

```json
{
  "default_locale": "ru",
  "authoring_locale": "ru",
  "locales": {
    "missing_page_policy": "redirect",
    "ru": {"label": "Русский", "direction": "ltr", "content_root": "content/ru", "public_prefix": "ru"},
    "en": {"label": "English", "direction": "ltr", "content_root": "content/en", "public_prefix": "en"},
    "it": {"label": "Italiano", "direction": "ltr", "content_root": "content/it", "public_prefix": "it"},
    "de": {"label": "Deutsch", "direction": "ltr", "content_root": "content/de", "public_prefix": "de", "state": "in_progress"}
  }
}
```

- `authoring_locale` è la lingua in cui si scrivono le pagine. Può differire da `default_locale`: in seguito la lingua predefinita può passare all’inglese senza toccare il sorgente. Se una lingua non ha un proprio elenco `fallbacks`, Docara costruisce la sequenza da sé: prima l’inglese, poi la lingua di redazione. Nell’esempio l’italiano ha la sequenza `it → en → ru` e l’inglese `en → ru`. Quando `translation_tracking` è attivo, il suo `source_locale` deve coincidere con `authoring_locale`.
- `state` di una lingua: `published` (predefinito) significa che la lingua è visibile a tutti; `in_progress` significa che le sue pagine vengono compilate solo in anteprima (`docara preview`) e mancano nella compilazione normale; `planned` significa che la lingua non viene compilata affatto. Una lingua non pubblicata non compare nel selettore della lingua, in `hreflang` né nella sitemap. La lingua predefinita deve essere sempre pubblicata.
- `missing_page_policy: "redirect"`: se in una lingua pubblicata manca una pagina, il suo indirizzo porta alla stessa pagina nella prima lingua della sequenza che la contiene. Nell’esempio `/it/guide/install/` porta a `/en/guide/install/` e, se manca anche la pagina inglese, a `/ru/guide/install/`. Se la pagina non esiste in nessuna lingua, l’indirizzo non esiste e il server risponde con la pagina 404.
- `missing_page_policy: "source"`: l’indirizzo di una pagina mancante non reindirizza, ma mostra sul posto la stessa pagina della prima lingua della sequenza che la contiene (la stessa scelta di `"redirect"`). Menu, intestazione e interfaccia restano nella lingua dell’indirizzo (`<html lang="it">`), il testo dell’articolo è contrassegnato con la lingua dell’originale (`<article lang="en">`) e in apertura compare un avviso nella lingua dell’indirizzo con un link all’originale: la stringa `language.fallback_notice` di `lang.json`, la stessa della [modalità publish-current](#modalità-rigorosa-publish-current). La pagina riceve `<meta name="robots" content="noindex">` e `<link rel="canonical">` verso l’originale ed è esclusa da `sitemap.xml`, `hreflang` e dalla ricerca del sito. I file e le immagini della lingua sorgente vengono pubblicati sotto il prefisso della lingua dell’indirizzo, così i link relativi dell’articolo funzionano. Nella ricevuta di build `resolved-page-plans.json` questa pagina ha `translation_fallback` con lo stato `missing`, la lingua sorgente e il percorso del file sorgente.
- Gli indirizzi di una lingua non ancora pubblicata portano alla lingua predefinita: nell’esempio `/de/guide/install/` porta a `/ru/guide/install/`.

Docara genera un sito statico, quindi un reindirizzamento è una piccola pagina HTML con `<meta http-equiv="refresh">`, `noindex` e un link canonico alla pagina di destinazione. Il suo testo è nella lingua dell’indirizzo. Funziona su qualsiasi hosting statico; una risposta 302 è possibile solo se il server stesso è configurato per questo. I reindirizzamenti non compaiono nella sitemap né in `hreflang`, e la compilazione scrive l’elenco di tutti i reindirizzamenti in `locale-routes.json` accanto agli altri report. La radice del sito `/` porta allo stesso modo alla lingua predefinita quando è impostato `locale_routing.root: "redirect"`.

## Come sono organizzate le lingue

### Contenuti e configurazione

- `docara.json`, `section.json`, `*.page.json` e il catalogo dei componenti contengono struttura, ID, parametri e relazioni;
- Markdown contiene i testi traducibili di ogni lingua;
- `content/<locale>/lang.json` contiene le etichette riutilizzate nell’interfaccia. I testi delle pagine e i parametri dei componenti rimangono nei rispettivi file;
- PHP, JavaScript e i template usano identificatori semantici dei messaggi, senza controllare valori di lingua specifici come `ru` o `en`.

Per aggiungere una lingua non occorre modificare il generatore o copiare codice PHP.

### Registro delle lingue e indirizzi

```json
{
  "default_locale": "en",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Русский",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    },
    "fr-CA": {
      "label": "Français (Canada)",
      "direction": "ltr",
      "content_root": "content/fr-CA",
      "public_prefix": "fr-ca",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  }
}
```

La chiave della lingua è un tag BCP 47 canonico. `public_prefix` determina l’URL e può differire dal tag. I percorsi `content_root` delle lingue devono essere distinti e non sovrapporsi. Definisci il registro `locales`, `default_locale` e `locale_routing` solo in `docara.json`.

Con `locale_routing.strategy: "prefixed"` ogni lingua, inclusa quella predefinita, ha un prefisso: l’inglese viene pubblicato in `/en/`, il russo in `/ru/`. `root: "redirect"` crea una pagina statica in `/` che reindirizza a `default_locale`. La selezione automatica in base alla lingua del browser è disattivata per associare ogni URL a una lingua stabile. Con `legacy_unprefixed_redirects: true` la compilazione reindirizza i vecchi URL senza prefisso e li registra in `build_<environment>.docara/locale-routes.json`. Imposta separatamente i reindirizzamenti specifici del progetto in [`redirects.json`](/it/authoring/redirects/).

I progetti esistenti possono mantenere la lingua predefinita alla radice con `strategy: "default_unprefixed"`, come nelle versioni precedenti di Docara. Anche il modello `minimal` usa questa modalità. La convalida accetta entrambe le strategie ma non consente di combinarne le regole nella stessa configurazione.

Con `locales.missing_page_policy: "skip"` si pubblicano solo le pagine esistenti. Con `"error"` tutte le lingue devono avere gli stessi percorsi: se manca una pagina, la compilazione si interrompe con `LOCALE_PAGE_MISSING` e il percorso atteso. Con `"redirect"` l’indirizzo di una pagina mancante porta a una lingua di riserva, mentre con `"source"` a quell’indirizzo viene mostrata la pagina della lingua di riserva con un avviso, `noindex` e un link canonico all’originale (vedi [sopra](#lingua-di-redazione-stato-della-lingua-e-reindirizzamenti)). Le altre modalità non prendono il contenuto delle pagine da un’altra lingua.

### Testi dell’interfaccia e lingue di riserva

Le etichette condivise sono in `content/<locale>/lang.json`. Docara fornisce valori predefiniti per alcune funzioni: copia e ritorno a capo nei blocchi di codice, anteprima responsive degli esempi, dimensione dei caratteri e larghezza della pagina, titolo e ripristino nel pannello delle impostazioni, modalità lettura, comando per nascondere l’indice e pulsante per sospendere o riprendere l’animazione del blocco Hero (`effects.pause`, `effects.play`). I testi incorporati sono in inglese e russo. La parte principale del tag determina il vocabolario: `ru` e `ru-RU` usano il russo, le lingue prive di un vocabolario incorporato usano l’inglese.

I valori di `lang.json` hanno la precedenza sui testi incorporati. Le etichette principali di intestazione, ricerca, navigazione e impostazioni sono obbligatorie. Se manca il file della lingua la compilazione si interrompe. In un file incompleto, le etichette obbligatorie mancanti vengono cercate seguendo la sequenza esplicita di `fallbacks`; per le stringhe con testo incorporato si usa quel testo. Docara non deduce la lingua di riserva dal nome della lingua e non sostituisce una pagina Markdown tramite questo meccanismo. Consulta il [riferimento di lang.json](/it/reference/lang-json/) per tutte le chiavi.

### Risultato della compilazione

Ogni lingua ha percorsi propri, attributi `lang` e `dir`, navigazione e catalogo dei componenti localizzati. Le pagine abbinate ricevono i link `hreflang` e il selettore della lingua. Le pagine di contenuto hanno un URL canonico che punta a se stesse, mentre `hreflang="x-default"` punta al reindirizzamento stabile alla radice. Per una lingua da destra a sinistra imposta esplicitamente `"direction": "rtl"`: Docara aggiungerà `dir="rtl"` all’elemento HTML radice, senza dedurre la direzione dal nome della lingua.

Se manca una pagina corrispondente in un’altra lingua, il selettore non propone quella traduzione. Le corrispondenze richiedono lo stesso percorso relativo dei contenuti o lo stesso `translation_key`.

### Stati delle traduzioni

`translation_tracking` segnala gli stati `current`, `stale`, `missing`, `unverified`, `orphan`, `duplicate_key`, `structure_mismatch` ed `excluded`. Le regole per lingue di riserva, URL e `missing_page_policy` sono indipendenti dal monitoraggio. La modalità predefinita `report` si limita a segnalare gli stati. Per il comportamento di pubblicazione vedi [Modalità rigorosa publish-current](#modalità-rigorosa-publish-current).

Per ogni traduzione il report mostra anche i contrassegni dello standard SIMAI: `translation_status` vale `machine` (nessuna persona ha letto la traduzione), `reviewed` (letta e accettata con `--review=human_reviewed`) oppure `outdated` (il sorgente è cambiato dopo l’accettazione), mentre `translated_at` è il giorno in cui il testo della traduzione è stato accettato nella forma attuale. L’impronta del sorgente è conservata in `source_sha256`.

Il report testuale inizia con una riga per lingua:

```text
ru       source 100%
en       100%  outdated 3
it        42%  missing 12  (in_progress)
```

`translations status --check` è adatto alla CI: il comando termina con un errore se c’è una chiave duplicata, una pagina senza sorgente o una stringa dell’interfaccia senza traduzione inglese. Le traduzioni mancanti, obsolete ed eccedenti finiscono nel report ma non bloccano un rilascio.

## Come aggiungere una lingua

Per aggiungere una lingua usa questo comando:

```bash
php vendor/bin/docara locale add en --dry-run
php vendor/bin/docara locale add en
```

Con `--dry-run` puoi vedere tutte le modifiche prima di scriverle. Senza questa opzione il comando:

1. Aggiunge la lingua a `locales` in `docara.json`. L’etichetta è il nome nella lingua stessa (`English`, `Deutsch`), la direzione è quella abituale (`rtl` per arabo, ebraico e persiano) e il prefisso è il codice in minuscolo (`fr-ca` per `fr-CA`). Per specificare etichetta e direzione usa ad esempio `--label="Français (Canada)" --direction=ltr`.
2. Crea `content/<codice>/` accanto alla cartella della lingua predefinita e vi inserisce `lang.json`. Per inglese e russo usa il file distribuito con Docara. Per le altre lingue crea un file vuoto e aggiunge la lingua sorgente a `fallbacks`, così l’interfaccia può mostrare le etichette originali finché non vengono tradotte.
3. Se la cartella non contiene ancora pagine, copia la pagina iniziale del sorgente e imposta `draft: true`. La compilazione richiede almeno una pagina per lingua ma non pubblica le bozze. Traduci il contenuto e rimuovi `draft: true`.
4. Se il monitoraggio non è ancora configurato, attiva `translation_tracking` con la precedente lingua predefinita come sorgente e crea `translations.lock.json`. Il report `translations status --locale=<codice>` mostra subito le pagine da tradurre.

Le altre pagine non vengono copiate. Crea le traduzioni con gli stessi percorsi relativi; finché mancano si applica `missing_page_policy`. Se la cartella contiene già pagine tradotte, il comando registra la lingua e lascia i file esistenti al loro posto.

### Impostare la nuova lingua come predefinita

Con `--default` la lingua aggiunta diventa anche `default_locale`:

```bash
php vendor/bin/docara locale add en --default
```

La lingua predefinita deve avere una pagina iniziale pubblicata. Traduci prima almeno `content/en/index.md`, altrimenti il comando si interrompe con `LOCALE_DEFAULT_HOME_MISSING`. Il comando poi:

- attiva i prefissi per tutte le lingue (`strategy: "prefixed"`, `root: "redirect"`): `/` porta a `/en/` e la precedente lingua predefinita rimane raggiungibile sotto il proprio prefisso, nell’esempio `/ru/`;
- inserisce in `redirects.json` un reindirizzamento per ogni pagina pubblicata della precedente lingua predefinita che aveva un URL senza prefisso, ad esempio da `guide/install` a `ru/guide/install`. Link e segnalibri continuano a raggiungere la stessa pagina nella stessa lingua. Se i reindirizzamenti provenivano da `legacy_unprefixed_redirects`, il comando li scrive nel file e disattiva l’opzione per evitare che portino alla nuova lingua;
- aggiorna i reindirizzamenti che puntavano alle vecchie pagine senza prefisso, usando direttamente i nuovi indirizzi per evitare catene di reindirizzamenti;
- mantiene come sorgente delle traduzioni la lingua precedente: gli autori continuano a scrivere in quella lingua, cambia soltanto quella che il lettore vede per prima.

Se il sito usava già i prefissi senza `legacy_unprefixed_redirects`, gli indirizzi delle pagine e `redirects.json` rimangono invariati.

Il comando non scrive alcun file se il codice non è un tag BCP 47 con una lingua di due o tre lettere, se la lingua è già in `locales`, se `docara.json` non supera la convalida o se il sito è compilato per il portale. Le modifiche vengono applicate insieme. Se una scrittura fallisce, i file già scritti vengono ripristinati. Per i codici di errore vedi [Errori nelle impostazioni del sito](/it/reference/errors/site/).

Per aggiungere una lingua manualmente:

1. Aggiungila a `locales`.
2. Crea la relativa `content_root` e l’albero Markdown con gli stessi percorsi relativi.
3. Crea `content/<locale>/lang.json` con le etichette condivise dell’interfaccia.
4. Configura esplicitamente `fallbacks` se il file è incompleto.
5. Esegui `build` e `verify-static`.

## Vedi anche

- [Testi dell’interfaccia in lang.json](/it/reference/lang-json/) per l’elenco completo delle chiavi
- [Reindirizzamenti](/it/authoring/redirects/)
- [Menu e sezioni](/it/authoring/navigation/) per il menu di intestazione di ogni lingua
