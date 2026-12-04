---
description: Come Docara ricava il menu da file e cartelle, gestisce ordine, pagine nascoste e profondità e presenta la navigazione nell'intestazione e sugli schermi stretti.
tags: [menu, navigazione, sezioni, ordine, order, hidden]
---

# Menu e sezioni

Docara costruisce il menu di sinistra a partire dai file Markdown. Quando aggiungi una pagina entra nel menu; quando sposti il file cambia la sua posizione nell'albero. Non occorre mantenere un elenco separato delle voci.

## Come si forma l'albero

La gerarchia deriva dalle cartelle e dai file Markdown, indipendentemente dallo `slug` pubblico. Una pagina di sezione e la cartella omonima formano una sola voce. Il link apre la panoramica della sezione e un pulsante separato espande le pagine sottostanti.

```text
content/
  guides.md
  guides/
    install.md
    configuration.md
    configuration/
      theme.md
      advanced/
        overrides.md
```

Puoi usare `guides.md` oppure `guides/index.md`, mai entrambe le forme insieme. Una cartella priva di panoramica rimane un gruppo senza link.

Il menu ammette al massimo quattro livelli. Se una pagina si trova più in profondità, la build restituisce `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED`: sposta la pagina a un livello superiore o unisci le sezioni.

## Ordine e visibilità

Imposta ordine e visibilità nel file `<page>.page.json` accanto alla pagina. Per una sezione usa il file della panoramica, ad esempio `guides.page.json`:

```json
{
  "schema": "docara.page.v1",
  "navigation": { "order": 20 }
}
```

- `navigation.order` è un intero non negativo. I numeri più bassi precedono quelli più alti tra le voci dello stesso livello;
- le pagine senza `order` seguono quelle con un ordine esplicito;
- a parità di valore viene usato il percorso stabile del file sorgente;
- `navigation.hidden: true` rimuove la pagina dal menu.

Imposta `order` per tutte le pagine della sezione. Altrimenti decide il nome del file, che in inglese può non rispecchiare il percorso di lettura.

Una pagina nascosta resta un file HTML pubblico, raggiungibile tramite link diretto. Per escluderla anche dalla ricerca usa `search.indexed: false`. Se ha discendenti visibili, il ramo rimane nel menu come gruppo senza link. Né `hidden` né `indexed` controllano l'accesso alla pagina.

## Menu superiore del sito

Definisci i link principali dell'intestazione in `content/<locale>/section.json`. Ogni lingua possiede le proprie etichette e può presentare voci o un ordine diversi:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {
        "id": "guide",
        "label": "Guida",
        "href": "/it/start/",
        "sections": ["/it/start/", "/it/authoring/", "/it/settings/", "/it/build/"]
      },
      {"id": "components", "label": "Componenti", "href": "/it/components/"}
    ]
  }
}
```

`id` è l'identificatore tecnico stabile, `label` è l'etichetta localizzata e `href` accetta un percorso interno, un'ancora o un indirizzo HTTPS sicuro. Sono ammesse fino a otto voci, tutte sullo stesso livello.

Per mostrare l'icona del repository a destra dell'intestazione, dopo ricerca, lingua e impostazioni, aggiungi a `header_navigation` il campo `repository` con un indirizzo `https://…`:

```json
{
  "header_navigation": {
    "enabled": true,
    "repository": "https://github.com/simai/docara",
    "items": [{"id": "home", "label": "Home", "href": "/it/"}]
  }
}
```

Per gli indirizzi su github.com Docara usa il logo di GitHub. Per gli altri usa un'icona generica del codice. L'etichetta accessibile proviene dalla chiave `navigation.repository` in `lang.json`. Rimuovi `repository` per nascondere l'icona su tutto il sito. Nelle sezioni che ereditano il campo, per nasconderla solo localmente imposta `header_navigation` con `"$reset": true` e specifica gli altri campi senza `repository`.

Il campo facoltativo `sections` raggruppa più sezioni di primo livello sotto un'unica voce lasciando invariati i rispettivi URL. La voce risulta attiva sulle pagine di ciascuna sezione e la barra laterale le mostra per gruppi. Questo consente di tenere nell'intestazione poche voci anche se le sezioni sono numerose. Per disattivare il menu in una sezione, imposta `"header_navigation": {"enabled": false}`. Per sostituire le voci ereditate fornisci un nuovo `items`: l'array viene sostituito per intero.

La voce del menu superiore risulta attiva sia sulla propria pagina sia sulle pagine della sezione. Durante la build Docara seleziona una sola voce. Cerca prima quella più in alto tra le antenate della pagina nell'albero di navigazione. In mancanza di corrispondenze sceglie la voce con il prefisso URL corrispondente più lungo. La voce della pagina iniziale è attiva solo sulla pagina iniziale. La pagina corrente riceve `aria-current="page"`, la voce della sezione `aria-current="true"`. Entrambe usano l'aspetto della voce attiva nel menu laterale.

L'intestazione usa `sf-header-site` di SIMAI Framework, comune ai siti SIMAI. Sugli schermi larghi il menu superiore si trova fra il marchio e i pulsanti di ricerca, lingua, impostazioni e repository. Sotto i 1152 px (soglia `xl` del Framework), a sinistra del marchio compare un pulsante e i link passano al pannello «Navigazione»: prima i link principali, poi l'albero della documentazione. Se manca il menu superiore il pulsante compare sotto i 960 px (soglia `lg`), quando scompare il menu di sinistra. Su una landing page senza albero il pannello contiene soltanto i link principali. Puoi chiuderlo dal pulsante, con Escape, facendo clic all'esterno o selezionando un link. Mantiene la posizione di scorrimento.

## Intero albero o singola sezione

`navigation.scope=section` limita la barra laterale alle pagine della sezione di primo livello che contiene la pagina corrente. `navigation.scope=site` mostra l'intero albero del sito.

Con il menu superiore attivo, il valore predefinito è `section`: i lettori scelgono la sezione in alto e trovano a sinistra le sue pagine. Conviene quindi inserire le sezioni principali nel menu superiore. Senza menu superiore il valore predefinito è `site`. Un valore esplicito di `navigation.scope` ha sempre la precedenza.

Una sezione nascosta dal menu del sito (`navigation.hidden: true` nel suo `section.json`), ad esempio un sito dimostrativo, mostra sulle proprie pagine il menu completo del sito. Per limitare la barra laterale alle sole pagine della sezione, aggiungi `"scope": "section"` nello stesso file:

```json
{
  "schema": "docara.section.v1",
  "navigation": {"hidden": true, "scope": "section"}
}
```

La barra laterale ordina le pagine di questa sezione secondo `order`. La sezione rimane nascosta dal menu del sito.

Menu superiore, percorso di navigazione, ricerca e link tra le pagine continuano a usare l'intero albero.

## Pagina corrente e schermi stretti

Il link corrente riceve `aria-current="page"` e tutti i rami superiori vengono aperti automaticamente. Sugli schermi larghi l'albero rimane fisso a sinistra. Sugli schermi stretti la finestra «Navigazione» si apre sopra l'articolo, senza spostarlo. Escape, il pulsante di chiusura o un clic sullo sfondo oscurato chiudono il pannello e riportano il focus al pulsante di apertura.

Percorso di navigazione, indice e link «Precedente» e «Successiva» si basano sullo stesso albero e ne rispettano l'ordine. Consulta [Contesto di lettura](/it/settings/reading/). La landing page (`preset: landing`) li omette.

Il componente Smart `docara.navigation` genera il menu in tre viste: `header` per il menu superiore, `tree` per l'albero di sinistra e `compact` per il pannello mobile. Le impostazioni non selezionano template, classi o metodi di rendering. Per sostituire o integrare un menu consulta [Regioni del layout](/it/settings/layout-and-regions/).

## Dopo una modifica

Quando aggiungi, rinomini o elimini una pagina, oppure modifichi `order`, `hidden` o le voci del menu superiore, esegui una build completa. Menu, ricerca, percorso di navigazione e link tra le pagine vengono ricavati congiuntamente da tutte le pagine. Se rinomini una pagina, configura un [reindirizzamento](/it/authoring/redirects/) dal vecchio indirizzo.

## Vedi anche

- [Contesto di lettura](/it/settings/reading/) — percorso di navigazione e link tra pagine
- [Reindirizzamenti](/it/authoring/redirects/)
- [Campi navigation e header_navigation](/it/reference/section-and-page/)
