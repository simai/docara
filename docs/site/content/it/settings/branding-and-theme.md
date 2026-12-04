---
description: Logo, nome, sottotitolo, favicon e dicitura «Realizzato con Docara». Come ricavare i colori del sito da un colore principale e impostare tema chiaro o scuro, sfocatura e angoli.
tags: [logo, favicon, marchio, tema, colore, colori]
---

# Marchio e tema

Il marchio comprende il logo, il nome visibile del prodotto, un sottotitolo facoltativo e la favicon. I file appartengono al progetto e vengono conservati quando aggiorni Docara. Il componente Smart `docara.brand` genera l'intestazione: le impostazioni non richiedono HTML, percorsi di template o classi CSS. Il tema comprende i colori del sito e lo schema chiaro o scuro.

## File del marchio

Inserisci le immagini nella cartella `assets` alla radice:

```text
assets/
  logo.svg
  favicon.ico
```

Usa percorsi relativi privi di `..`, barre inverse e `/` iniziale. Usa file reali anziché collegamenti simbolici. Per un SVG, specifica `viewBox` affinché l'immagine si adatti agli schermi stretti.

Sono ammessi SVG, PNG, JPG, WebP e ICO fino a 2 MiB. Un collegamento simbolico, un percorso in una cartella riservata o di output, o un logo scuro senza il logo principale vengono rifiutati prima che la build precedente venga rimossa. La favicon può essere SVG, PNG o ICO.

## Configurazione in docara.json

Ecco un file di configurazione minimo e completo che definisce il marchio:

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "content_root": "content/ru",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "ru",
  "base_url": "/",
  "branding": {
    "title": "Acme",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  }
}
```

`branding.title` è il nome del prodotto e il nome accessibile del link alla pagina iniziale. È obbligatorio anche quando mostri solo il logo. `branding.logo` vale per i temi chiaro e scuro. Aggiungi `logo_dark` se hai un file distinto per lo sfondo scuro.

`branding.mode` determina come disporre gli elementi:

| Valore | Cosa appare | Quando usarlo |
| --- | --- | --- |
| `compact` | Logo e nome su una riga | Configurazione consigliata per la documentazione |
| `full` | Logo, nome e sottotitolo facoltativo | Quando il sottotitolo aggiunge informazioni importanti |
| `logo` | Solo il logo | Per un simbolo riconoscibile. `title` resta accessibile ai lettori di schermo |
| `text` | Nome e sottotitolo facoltativo senza logo | Quando manca un simbolo grafico |

In modalità `logo` l'intestazione mostra soltanto il logo. `title` rimane il nome accessibile del link alla pagina iniziale. Il logo è un elemento `<img>`; usa `logo_dark` se per il tema scuro occorre un'immagine diversa.

Un logo largo con scritta può occupare troppo spazio accanto alla ricerca, alla lingua e alle impostazioni su uno smartphone. In modalità `logo` specifica in `branding.logo_icon` un simbolo senza scritta, ad esempio un marchio quadrato. Sotto i 456 px l'intestazione lo mostra in entrambi i temi. Senza `logo_icon` il logo si restringe per non sovrapporsi ai pulsanti. Sotto i 360 px scompare il link al repository per lasciare spazio agli altri controlli.

`branding.label` è una breve seconda riga, ad esempio «Documentazione» o «API». Compare solo in `full` e `text`. Aggiungila quando serve. `branding.size` accetta `small`, `medium` e `large` e ridimensiona il gruppo secondo la scala di SIMAI Framework. Il logo è alto rispettivamente 24, 32 o 40 px e mantiene le proprie proporzioni. Un nome lungo rimane su una riga e viene abbreviato con i puntini di sospensione per lasciare spazio ai pulsanti.

Per mostrare soltanto il logo, ad esempio:

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "mode": "logo",
    "size": "medium"
  }
}
```

`header` è una regione del layout. Per impostazione predefinita contiene la sezione di sistema `docara.header`, che richiama il componente Smart `docara.brand`. Il componente riceve l'oggetto `branding` già convalidato. L'autore non deve inserire nel JSON l'HTML del logo o il percorso del template.

## Pulsante della lingua

Nei siti multilingue il pulsante della lingua si trova nell'intestazione o, sugli smartphone, nel pannello laterale. Il campo `header.language.trigger` di `docara.json` ne controlla il contenuto:

| Valore | Contenuto del pulsante |
| --- | --- |
| `code` | Icona della lingua, codice della lingua corrente e freccia. Valore predefinito |
| `icon` | Solo l'icona, in un pulsante quadrato come quello delle impostazioni |
| `name` | Icona e nome della lingua nella lingua stessa, ad esempio «Italiano» o «English», con aspetto di link |

```json
{
  "schema": "docara.site.v1",
  "header": {
    "language": {"trigger": "icon"}
  }
}
```

La larghezza di `code` e `icon` è fissa per evitare spostamenti dell'intestazione durante il caricamento. `name` segue la larghezza del nome. Se lo spazio è limitato, `code` mostra solo il codice. Le altre due varianti mantengono il proprio contenuto.

## Marchio di una sezione

In `content/api/section.json` puoi modificare il sottotitolo per la cartella e i suoi discendenti:

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "label": "API Reference",
    "mode": "full"
  }
}
```

Gli altri campi rimangono ereditati da `docara.json`. Per sostituire l'intero insieme inizia l'oggetto con `"$reset": true` e specifica tutti i campi necessari. Consulta gli [esempi di ereditarietà e reset](/it/settings/levels-and-inheritance/#esempi-di-ereditarietà-e-reset).

## Dicitura «Realizzato con Docara»

In fondo al menu laterale, nelle pagine che lo prevedono, Docara mostra una breve dicitura con il proprio logo alto 14 px. Il testo segue la lingua della pagina, ad esempio «Realizzato con» in italiano e «Made with» in inglese. L'intera dicitura è un unico link a
<https://docara.io/>, che si apre nella stessa scheda. I lettori di schermo
annunciano «Realizzato con Docara» nella versione italiana. La stessa frase compare nel suggerimento al passaggio del puntatore.

Il logo è un SVG incorporato: un quadrato grigio con un anello chiaro e lettere nel colore del testo (`on-surface-variant`). È leggibile sia sul tema chiaro sia su quello scuro. Al passaggio del puntatore le lettere acquistano contrasto e il quadrato diventa rosso.

La dicitura resta fissa in fondo al pannello del menu, separata da una linea sottile. Le voci scorrono sopra di essa anche quando la navigazione è lunga. Sugli schermi stretti compare per ultima nel pannello di navigazione, sotto l'albero della documentazione. Le pagine prive del menu laterale, come le landing page, la omettono.

Per rimuovere la dicitura da tutto il sito, configura `docara.json`:

```json
{
  "branding": {"credit": false}
}
```

L'impostazione rimuove sia la dicitura sia la linea. Il valore predefinito di `credit` è `true`. È un campo esclusivo del sito: usarlo in `section.json` o `*.page.json` interrompe la build con `BRANDING_CREDIT_SITE_ONLY`. Il pannello del lettore non espone questa opzione.

## Schema chiaro e scuro, densità, sfocatura e arrotondamento

Il ramo `settings` viene ereditato e può essere ridefinito in `section.json` e `<page>.page.json`. Sono ammessi i seguenti valori:

```json
{
  "settings": {"theme": "system", "density": "normal", "modal_blur": "none", "ui_radius": "default"}
}
```

- `settings.theme`: `system`, `light` o `dark`. Determina lo schema alla prima visita. La scelta del lettore nel [pannello delle preferenze](/it/settings/reader-preferences/) ha la precedenza.
- `settings.density`: `normal` (predefinito) o `compact`. In modalità compatta tutti i componenti di SIMAI Framework scendono di una misura, inclusi pulsanti, campi, menu, tabelle e spaziature interne. È indicata per le pagine ricche di dati. Docara applica `data-sf-density="compact"` alla radice della pagina, quindi funziona anche senza script. Il lettore può cambiarla nel [pannello delle preferenze](/it/settings/reader-preferences/).
- `settings.modal_blur`: `none`, `small`, `medium` o `large`. Controlla la sfocatura dietro le finestre di ricerca e delle impostazioni. Il valore predefinito `none` mantiene soltanto l'oscuramento dello sfondo.
- `settings.ui_radius`: `default`, `medium` o `large`. Agisce sul token comune `--sf-radius--ui`. `default` mantiene `--sf-radius-1/3` del Framework, `medium` assegna `--sf-radius-1/2` e `large` assegna `--sf-radius-1`. I componenti usano le proprie variabili con questo token come valore di riserva.

Solo l'autore configura sfocatura e arrotondamento. I lettori non li trovano tra le loro preferenze. Il Framework genera gli stili, senza accettare CSS arbitrario dalle impostazioni.

## Generare i colori del sito da un colore

La chiave `theme` in `docara.json` definisce il colore principale. Docara ricava da esso gli altri colori:

```json
{
  "theme": {"color": "#0a7d4f"}
}
```

Durante la build Docara passa il colore al generatore di SIMAI Framework (`SF.ThemePalette`, lo stesso calcolo di `sf-theme-generator`). Il generatore crea quattro palette — primaria, secondaria, aggiuntiva e neutra — con 16 toni ciascuna: 64 variabili `--sf-<palette>-<tono>` e 80 varianti semitrasparenti `--sf-<palette>-<tono>--alfa-<n>`, per un totale di 144. Errore, avviso, successo e informazione mantengono i colori fissi del Framework. I colori semantici (`--sf-primary`, `--sf-surface`, `--sf-outline` e altri) provengono dalle palette del tema: pulsanti, link, sfondi e bordi si aggiornano insieme nei due schemi. Gli esempi nei frame ricevono gli stessi colori e gli altri token della pagina.

- `color` accetta `#rgb` o `#rrggbb` senza distinzione tra maiuscole e minuscole. È obbligatorio in assenza di `choices`.
- `hue` (0–360) e `chroma` (0–150) sono facoltativi e indicano tonalità e saturazione, come nei controlli di regolazione fine di `sf-theme-generator`. Quando specificati, prevalgono sui valori ricavati dal colore. Per conservare una scelta di `sf-theme-generator`, copia in `theme` tutti e tre i valori: `value` come `color`, `hue` e `chroma`.
- Senza la chiave `theme` il sito usa i colori originali del Framework, con un risultato identico byte per byte alla build senza configurazione del tema.

Il tono principale della palette può differire dal colore scelto. Il generatore ne usa tonalità e saturazione per creare la palette con le proprie regole. Ad esempio, da `#0a7d4f` il colore principale dello schema chiaro (`--sf-primary-40`) diventa `#006d44`.

Le varianti semitrasparenti colorano i contenitori, i pulsanti tonali e gli sfondi al passaggio del puntatore o alla selezione, seguendo anch'esse il colore scelto.

Il tema di colori è comune al sito e si configura esclusivamente in `docara.json`. Il campo `settings.theme` sceglie lo schema chiaro o scuro; il ramo `theme` ne definisce i colori.

La build pubblica un solo file `_docara/docara-theme.<sha256>.css`, caricato da ogni pagina dopo gli stili necessari alla prima visualizzazione. La sezione `build.theme` di `resolved-page-plans.json` registra il riferimento e i dati per la verifica. `docara verify-static` controlla che il file corrisponda alla registrazione, contenga soltanto i toni e le varianti semitrasparenti previsti e sia incluso in ogni pagina.

### Colori a disposizione del lettore

Con `theme.choices` il [pannello del lettore](/it/settings/reader-preferences/#colore) mostra la voce «Colore». Il lettore può scegliere «Colore del sito» o una delle varianti disponibili. Il browser memorizza la scelta come le altre preferenze:

```json
{
  "theme": {
    "color": "#005bbe",
    "choices": [
      {"id": "forest", "color": "#2e7d32", "title": {"it": "Bosco", "en": "Forest"}},
      {"id": "brick", "color": "#c62828", "title": {"it": "Mattone", "en": "Brick"}}
    ]
  }
}
```

- `id` inizia con una lettera e contiene lettere latine minuscole, cifre e trattini. Il valore `site` è riservato a «Colore del sito».
- `color`, `hue` e `chroma` seguono le stesse regole del colore principale.
- `title` è il nome mostrato nel menu, lungo al massimo 40 caratteri. Può essere una stringa o un oggetto con una voce per ogni lingua del sito. Se manca la lingua della pagina, viene usato il primo nome disponibile.
- Puoi offrire da 1 a 8 varianti.

Se specifichi `choices`, puoi omettere il colore principale `color`: «Colore del sito» userà i colori originali del Framework. La build genera ogni variante con lo stesso generatore e la include nello stesso file di tema sotto il selettore `:root[data-docara-color="<id>"]`. La scelta del lettore applica l'attributo alla radice prima della prima visualizzazione. Senza `choices` il menu omette la voce «Colore».

Possibili errori:

- `THEME_COLOR_INVALID`: `color` non segue il formato `#rgb` o `#rrggbb`, ad esempio `"green"` o `"#0a7d4"`;
- `THEME_CHOICES_INVALID`: `choices` è vuoto o contiene più di 8 varianti, mancano `id`, `color` o `title`, oppure un `id` è duplicato, riservato (`site`) o non valido;
- `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID`: il numero è fuori dall'intervallo ammesso;
- `THEME_FRAMEWORK_UNSUPPORTED`: la versione bloccata in `simai-framework.lock.json` non comprende il generatore del tema. Usa il lock fornito in `vendor/simai/docara/stubs/portable/simai-framework.lock.json`;
- `PORTABLE_INCREMENTAL_THEME_CHANGED`: è stata richiesta la build di una pagina (`build --page`) dopo aver cambiato il colore. Ricompila l'intero sito, perché le altre pagine fanno ancora riferimento al vecchio tema.

## Verifica

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Verifica intestazione, favicon e temi chiaro e scuro, poi interrompi l'anteprima con `Ctrl+C`. Se manca una risorsa o il suo percorso esce dal progetto, la build deve interrompersi prima di sostituire l'output precedente.

## Vedi anche

- [Regioni del layout](/it/settings/layout-and-regions/) — l'intestazione come regione del layout
- [Pannello del lettore](/it/settings/reader-preferences/) — scelta dello schema del lettore
- [Campi branding, settings e theme](/it/reference/docara-json/#aspetto)
