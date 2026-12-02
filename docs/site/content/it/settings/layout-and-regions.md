---
description: "Tipi di pagina docs e landing, larghezza, spaziatura, barre di scorrimento e cinque regioni del layout: header, sidebar, main, outline e footer."
tags: [layout, regioni, preset, landing, larghezza]
---

# Regioni del layout

Il layout definisce la struttura della pagina: il tipo, la larghezza della griglia, le barre di scorrimento e le regioni che la compongono. Tutti questi dati si configurano in JSON e vengono convalidati rispetto allo schema prima del rendering.

## Due tipi di pagina

Uno stesso formato di contenuto supporta due tipi di pagina (`preset`):

| Tipo | Uso | Cosa vede il lettore |
| --- | --- | --- |
| `docs` | Guide, documentazione di riferimento e basi di conoscenza | Menu, percorso di navigazione, indice e link alle pagine adiacenti |
| `landing` | Pagina promozionale o punto di ingresso dedicato | Contenuti senza il menu della documentazione |

Entrambi condividono Markdown, JSON, lock del Framework e regole di sicurezza. Imposta `preset` in `docara.json`, `section.json` o `<page>.page.json`.

## Creare una pagina di documentazione

Crea `content/guides/install.md`, poi affiancagli `content/guides/install.page.json`:

```json
{
  "schema": "docara.page.v1",
  "title": "Installazione",
  "description": "Come installare il progetto da zero.",
  "preset": "docs",
  "layout": { "container": { "max": 6 } },
  "navigation": { "order": 20 },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Compila il sito. Verifica che la pagina compaia nel menu, che il ramo che la contiene sia aperto, che il percorso di navigazione conduca alla panoramica della sezione e che l'indice riporti i titoli H2 e H3.

## Creare una landing page

Crea `content/landing.md` e il relativo file di configurazione:

```json
{
  "schema": "docara.page.v1",
  "title": "Pagina di presentazione",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true },
  "search": { "enabled": false, "indexed": false }
}
```

Il contenuto rimane in Markdown. Per la composizione usa i blocchi della landing page:

- [hero](/it/components/layout/hero/) crea la prima sezione a tutta larghezza;
- [grid](/it/components/layout/grid/) e [card](/it/components/layout/card/) dispongono le funzionalità su una riga senza richiedere un componente specifico;
- [figure](/it/components/images-and-files/figure/) o [media](/it/components/images-and-files/media/) mostrano una schermata del prodotto;
- [logos](/it/components/images-and-files/logos/) presenta partecipanti o clienti;
- [alert](/it/components/blocks/alert/) senza titolo, con un [button](/it/components/inline/button/), conclude la pagina indicando l'azione successiva.

Titoli, testo e codice ordinari rimangono nel contenitore interno. Soltanto i blocchi registrati per la visualizzazione a tutta larghezza occupano l'intera regione. L'autore non deve impostare margini negativi, classi CSS o dimensioni dei media.

Consulta [Blocchi per landing page](/it/components/layout/landing-blocks/) per i blocchi pronti dedicati a vantaggi, risultati e inviti all'azione. [Apri la pagina iniziale di questa documentazione](/it/).

## Verificare entrambi gli esempi

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Apri `/guides/install/` e `/landing/` tramite HTTP, poi premi `Ctrl+C`.

## Larghezza, spaziatura e barre di scorrimento

```json
{"layout":{"key":"docara.docs","container":{"max":7},"scrollbar":{"preset":"overlay"},"content":{"gap":0}}}
```

- `layout.key` seleziona un layout registrato; è disponibile `docara.docs`. I valori di configurazione non sono percorsi di file, classi o template.
- `layout.container.max` è un intero da `1` a `8`. Docara lo converte nella classe `max-container-N` di SIMAI Framework. La larghezza viene dal token di sistema del Framework senza duplicazione nel CSS di Docara. Il valore `7` è adatto alla maggior parte dei siti: valori più piccoli o più grandi restringono o allargano la griglia. Intestazione, documentazione, piè di pagina e contenuto interno dei blocchi a tutta larghezza si allineano alla stessa griglia.
- `layout.content.gap` determina la distanza tra blocchi adiacenti dell'articolo, sulla scala `gap-0..gap-8` di SIMAI Framework. Per la documentazione ordinaria usa `0`: l'articolo rimane nel flusso normale e i margini verticali di titoli, paragrafi, elenchi e altri elementi adiacenti collassano secondo le regole CSS. I valori da `1` a `8` servono per una pila di blocchi verticali con spaziatura esplicita, ad esempio in una landing page.
- `layout.scrollbar.preset` controlla le barre di scorrimento del menu di sinistra e dell'indice.

L'albero di navigazione e l'indice usano il componente `sf-scrollbar` della versione bloccata di SIMAI Framework.

| Modalità | Comportamento |
| --- | --- |
| `overlay` | Predefinita. La barra sottile non occupa spazio nella griglia, appare durante lo scorrimento, si allarga al passaggio del puntatore e scompare dopo una pausa |
| `persistent` | La stessa barra compatta rimane sempre visibile |
| `standard` | Usa la barra standard del browser e del sistema operativo |
| `hidden` | Nasconde la barra mantenendo il contenuto scorrevole |

Se ometti `layout.scrollbar`, si applica `overlay`. Una sezione può ereditare l'impostazione e una pagina può ridefinirla. Colore, larghezza, passaggio del puntatore, trascinamento, tempo di scomparsa, uso della tastiera e direzione `ltr/rtl` dipendono dal Framework. Il CSS del progetto non li sostituisce.

Per schema dei colori, sfocatura e arrotondamento consulta [Marchio e tema](/it/settings/branding-and-theme/#schema-chiaro-e-scuro-densità-sfocatura-e-arrotondamento).

## Le cinque regioni

Il layout `docara.docs` comprende cinque regioni con un nome:

| Regione | Contenuto predefinito | Obbligatoria |
| --- | --- | :---: |
| `header` | Marchio e link alla pagina iniziale | — |
| `sidebar` | Menu a più livelli | — |
| `main` | Markdown della pagina corrente | ✓ |
| `outline` | Indice della pagina con link ai titoli H2–H6 | — |
| `footer` | Vuota | — |

Le regioni `sidebar` e `outline` generano elementi semantici `aside`. `outline` è il nome tecnico stabile della regione di destra, denominata «Indice della pagina» nell'interfaccia. Non esiste una regione distinta chiamata `aside`.

## Attivare e disattivare le regioni

Per disattivare il menu di sinistra e l'indice di destra su una singola pagina, aggiungi al suo file di configurazione:

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "sidebar": { "enabled": false },
      "outline": { "enabled": false }
    }
  }
}
```

Rimangono l'intestazione e il contenuto principale. I due elementi `aside` e il pulsante del menu mobile vengono omessi dall'HTML. [Apri l'esempio con il risultato e i file sorgente](/it/examples/regions-disabled/).

Puoi collocare l'impostazione in:

- `docara.json` per l'intero sito;
- `section.json` per la sezione e tutti i discendenti;
- `<page>.page.json` per la sola pagina Markdown associata.

Il livello successivo modifica soltanto le regioni esplicitamente dichiarate.

Negli [esempi per sviluppatori](/it/development/examples/) puoi confrontare regioni attive, configurazioni pronte dell'interfaccia, ereditarietà, tipi di pagina e componenti Smart. Il generatore è lo stesso del resto del sito.

## Come si compone una regione

La configurazione estesa usa la stessa sequenza dei pacchetti commerciali SIMAI:

```text
Page -> Region -> Section -> Block -> Smart
```

Ecco, ad esempio, la navigazione standard di sinistra:

```json
{
  "layout": {
    "regions": {
      "sidebar": {
        "enabled": true,
        "sections": [
          {
            "id": "docs-navigation",
            "section": "docara.navigation"
          }
        ]
      }
    }
  }
}
```

Le sezioni standard richiedono soltanto un ID di istanza stabile e il riferimento alla sezione registrata. Gli slot, il blocco `shell.smart`, il componente Smart, `maximum_depth` e l'associazione dati sono definiti in `resources/sections/docara.navigation.json` e non vanno ricopiati in ogni pagina:

| Regione | Sezione | Componente Smart | Dati |
| --- | --- | --- | --- |
| `header` | `docara.header` | `docara.brand` | `docara.branding` |
| `sidebar` | `docara.navigation` | `docara.navigation` | `docara.navigation` |
| `outline` | `docara.outline` | `docara.toc` | `docara.outline` |

Una sezione è una definizione registrata che specifica come popolare la regione. Un componente Smart è un elemento autonomo con manifest, parametri, viste, template, risorse e stato di supporto. `docara.header` rimane il nome della sezione e `docara.brand` è il componente del marchio. Analogamente, la sezione `docara.outline` usa il componente dell'indice `docara.toc`.

La build rifiuta combinazioni diverse da quella prevista dalla sezione standard.

## Composizione personalizzata di una regione

Per popolare una regione usa la sezione registrata `docara.shell`. Accetta ID di blocco stabili, utilità verificate di SIMAI Framework e due tipi di chiamata:

- `shell.element` genera un elemento semantico sicuro con testo e, per il tag `a`, un `href` locale;
- `shell.smart` richiama un componente Smart registrato con parametri convalidati rispetto al suo manifest. Per un componente che legge i dati dell'interfaccia, il campo `bind` deve riferirsi a una voce tipizzata di `BindingRegistry` compatibile con la funzionalità della regione.

Un piè di pagina minimo:

```json
{
  "layout": {
    "regions": {
      "footer": {
        "enabled": true,
        "sections": [
          {
            "id": "site-footer",
            "section": "docara.shell",
            "utilities": ["flex", "flex-col", "gap-1"],
            "blocks": [
              {
                "id": "copyright",
                "block": "shell.element",
                "slot": "content",
                "element": {
                  "tag": "p",
                  "text": "Docara: documentazione come codice.",
                  "utilities": ["m-0"]
                }
              }
            ]
          }
        ]
      }
    }
  }
}
```

Docara gestisce la distanza dal bordo della colonna. Nella colonna di sinistra il testo si allinea alle voci del menu; a destra si allinea all'indice e rimane separato dalla linea della colonna. Il piè di pagina ha una linea di separazione e spazi propri in alto e in basso. Usa le utilità per disporre gli elementi all'interno della regione.

L'autore seleziona il tag ammesso, il testo, un eventuale link locale e le utilità previste dalla versione del Framework. Sono esclusi PHP, Blade, HTML grezzo, gestori di eventi, URL JavaScript, stringhe style/class arbitrarie, callback e percorsi di template.

Le utilità ammesse si trovano in `resources/framework/view-utilities.json`. Sono classi di SIMAI Framework, ad esempio `bg-surface-page` per lo sfondo e `border-bottom-1 border-bottom-solid` per il bordo inferiore. Il Framework ha ritirato `surface-0`, `bg-surface-0` e `border-bottom`. Docara le accetta ancora, genera le classi sostitutive e annota la conversione nel piano della pagina (`deprecated_utilities`). Nei file nuovi usa i nomi del Framework.

Per la navigazione sono registrate tre viste: `header`, `tree` e `compact`. Appartengono allo stesso `docara.navigation` e passano per lo stesso gateway. Esempio di blocco in una sezione compatibile:

```json
{
  "id": "navigation",
  "block": "shell.smart",
  "slot": "content",
  "smart": "docara.navigation",
  "view": "compact",
  "bind": "docara.navigation",
  "props": {"maximum_depth": 4}
}
```

I campi `items`, `label`, `expand_label`, `collapse_label` e `contains_current_label` appartengono all'associazione dati e non vanno impostati manualmente.

Esempi con i file sorgente:

- [intestazione con il marchio](/it/examples/region-header/);
- [barra laterale con un blocco aggiuntivo](/it/examples/region-sidebar/);
- [regione laterale con indice e avviso](/it/examples/region-aside/);
- [piè di pagina composto da elementi sicuri](/it/examples/region-footer/).

### Informazioni sul set di componenti nel piè di pagina

La documentazione di un set come SIMAI View può mostrare nel piè di pagina nome e versione del set, versione di SIMAI Framework richiesta, licenza, link al codice e cronologia delle versioni. Il blocco `shell.set-passport` genera la riga a ogni build dai dati in `set.json` e dalla ricevuta del pacchetto, bloccati in `simai-framework.lock.json`. Quando aggiorni il set, si aggiorna anche la riga.

```json
{
  "id": "set",
  "block": "shell.set-passport",
  "slot": "content",
  "package": "view",
  "history": "/it/guide/history/"
}
```

- `package` è il nome del set in `package_projections` del file di lock. Il pacchetto deve contenere `set.json`.
- `history` è il link facoltativo alla cronologia delle versioni, a partire dalla radice del sito.

Se `set.json` non contiene ancora il numero di versione, viene mostrato il codice breve della build del pacchetto, ad esempio «SIMAI View, build 4d70706». Il link al codice punta al repository GitHub indicato nella definizione del set ed è l'unico link esterno inserito automaticamente da Docara nel piè di pagina. Il blocco è ammesso solo nella regione `footer`. Le etichette si configurano con le chiavi `set.*` in [lang.json](/it/reference/lang-json/).

## Come viene generato il markup

Layout e sezioni fanno riferimento ad alberi di presentazione sicuri e registrati (View Tree):

```text
Layout View Tree -> Region
Section View Tree -> Slot -> Block -> Smart
```

Gli alberi si trovano in `resources/views/*.json`. Accettano un insieme limitato di tag semantici, attributi sicuri e le precise utilità della versione selezionata di SIMAI Framework. Classi o tag sconosciuti, regioni o slot duplicati causano un errore di build. Gli elementi di presentazione complessi possono usare Blade solo tramite il registro interno di Docara. I file dell'autore non possono specificare il percorso di un template Blade.

## Regione obbligatoria

`main` è obbligatoria per `docara.docs`. Con `layout.regions.main.enabled: false` la build restituisce `DECLARATIVE_REQUIRED_REGION_DISABLED`.

Se serve una struttura radicalmente diversa, registra un altro layout che ne definisca il contratto.

## Ereditarietà e origine dei valori

`sections` è un array: l'ultimo array sostituisce integralmente quello ereditato. Ridefinire soltanto `enabled` mantiene l'elenco ereditato delle sezioni. Gli ID delle sezioni e dei blocchi devono essere univoci e mantengono l'ordine deterministico dell'array. Nell'[esempio dei tre livelli con reset](/it/examples/composition-inheritance/) puoi osservare il risultato di `docara.json → section.json → page.page.json`.

Per trovare il risultato e il file che lo determina, apri:

```text
build_<environment>.docara/resolved-page-plans.json
```

Esamina `configuration.layout.regions` e i relativi puntatori in `provenance`, ad esempio `/layout/regions/sidebar/enabled`.

:::ui.alert
{"type":"info","title":"Le regioni sono già dati","supporting-text":"Il compilatore riceve il contratto di layout ammesso e usa le sue definizioni per intestazione, barra laterale e indice."}
:::

Le sezioni, gli slot e i blocchi compatibili sono elencati in [Composizione dell'interfaccia](/it/development/composition/). Prima del rendering vengono rifiutati regioni sconosciute, sezioni o blocchi incompatibili, utilità non ammesse nell'albero e percorsi non sicuri.

## Vedi anche

- [Ereditarietà delle regioni](/it/settings/levels-and-inheritance/#regioni-del-layout)
- [Componenti Smart](/it/development/smart-components/) — funzionamento di intestazione, menu e indice
- [Esempio di intestazione, menu e indice](/it/examples/regions-composed/)
