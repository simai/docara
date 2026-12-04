---
description: "Come si compone l'interfaccia di Docara: il layout definisce le regioni, le sezioni vi dispongono i blocchi e i componenti Smart generano i singoli elementi."
tags: [composizione, design, layout, sezione, blocco, atlas, anteprima]
---

# Composizione dell'interfaccia

Docara assembla l'interfaccia su tre livelli. Il layout definisce le regioni della pagina, ogni sezione dispone i blocchi in una regione e un componente Smart o una vista produce il singolo elemento. Le impostazioni selezionano definizioni già convalidate nei registri.

## I tre livelli

1. Il **layout** definisce la geometria della pagina e i nomi delle regioni.
2. La **sezione** si colloca in una regione compatibile e distribuisce i blocchi negli slot.
3. Il **blocco**, il componente Smart o la vista riceve dati convalidati e produce l'HTML finale tramite i registri condivisi e `SmartComponentGateway`.

Il Markdown della pagina viene analizzato separatamente e rappresentato in memoria come documento tipizzato (Document IR). La lunghezza del delimitatore `:::` è indipendente dal livello di composizione.

Dalle impostazioni convalidate e dal Markdown analizzato si ricava una ricetta comune (Composition Recipe). Il generatore standard di SIMAI Framework la trasforma nel Composition Document, l'albero completo della pagina. Da questo albero Docara ricostruisce i dati richiesti dai propri renderer e genera l'HTML, lasciando intatti i file sorgente.

## Dal file alla pagina

Ogni passaggio ha una propria definizione registrata:

| Passaggio | File o posizione | Funzione |
| --- | --- | --- |
| Layout | `resources/layouts/docara.docs.json` | Regioni, obbligatorietà e larghezza del contenitore |
| Albero del layout | `resources/views/layout.docara.docs.json` | Elementi ammessi e posizione delle regioni |
| Regione | `header`, `sidebar`, `main`, `outline`, `footer` nella definizione del layout | Punto di inserimento indipendente dall'ID del componente |
| Sezione | `resources/sections/docara.article.json`, `docara.header.json`, `docara.navigation.json`, `docara.outline.json`, `docara.shell.json` | Regioni compatibili e blocchi ammessi |
| Albero della sezione | `resources/views/section.docara.article.json`, `section.docara.header.json`, `section.docara.shell.json` | Slot disponibili |
| Blocco | `resources/blocks/content.document.json`, `content.markdown.json`, `content.smart.json`, `shell.element.json`, `shell.smart.json` | Schema dei dati del blocco e funzionalità offerta |
| Componente Smart | Pacchetto Docara, SIMAI Framework o progetto | Parametri, viste, preset, slot, risorse e attivazione nel browser |
| Vista | Vista, preset o template registrato | HTML finale, risorse e provenienza |
| Presentazione condivisa | `src/PortableSite/SurfacePresentation.php` | Cornice comune di Surface, Hero, Showcase e Promo |

Una normale pagina di documentazione segue questo percorso:

```text
Markdown owner
  -> typed Document IR
  -> Layout docara.docs
  -> region main
  -> Section docara.article
  -> slot content
  -> Block content.document
  -> generated Composition Recipe
  -> Framework resolveRecipe
  -> Composition Document
  -> Docara renderer projection
  -> SmartComponentGateway when a Smart leaf is present
  -> registered View
  -> DeclarativePageRenderer: regions into the layout View Tree
  -> PageBuilder result
```

## Chi verifica la compatibilità

Per ogni contenitore Atlas mostra le regole di annidamento: `allowed_children`, `slots`, `min_children`, `max_children`, `order`, `max_depth` e `depth_semantics`. Il valore `relative_subtree_root_level_1` indica che ogni contenitore conta la propria radice come livello 1.

Prima della registrazione, il registro rifiuta alberi di presentazione (View Tree) con tipi di nodo, tag, attributi, utilità, regioni o slot sconosciuti. Le impostazioni del progetto selezionano esclusivamente ID ammessi. Non accettano classi, callback, codice PHP o percorsi di template.

### Responsabilità dei blocchi con presentazione condivisa

Surface contiene il materiale dell'autore. Hero, Showcase e Promo sono blocchi tipizzati con una propria funzione. Ciascuna definizione specifica il responsabile, gli stati, i parametri e la provenienza del blocco. La presentazione immutabile di Surface fornisce a tutti la stessa cornice esterna, con larghezza, contenitore e sfondo. Hero, Showcase e Promo non possono essere annidati in Surface. L'applicazione gestisce la pagina completa e `<head>`, mentre `DeclarativePageRenderer` inserisce le regioni nell'albero del layout.

## Atlas del progetto

Atlas elenca ciò che puoi inserire in una pagina: layout, sezioni, blocchi, viste, associazioni e preset. Il comando `docara atlas --json` ricava questi dati esclusivamente dai registri ammessi `DesignRegistry`, `SmartRegistry` e `BindingRegistry`. La build annota l'impronta di Atlas nella ricevuta. Per aggiornare Atlas modifica i registri da cui deriva. Qui sotto ne trovi il contenuto aggiornato:

:::atlas_index {kind=layout,section,block,view,binding,preset}
:::

## Elementi dell'interfaccia del sito

L'interfaccia esterna è condivisa dai tipi di pagina `docs`, `site` e `landing`. Le varianti cambiano la presentazione registrata mantenendo lo stesso percorso di rendering.

| Elemento | Responsabile | Funzionalità o presentazione | Sostituibile dal progetto |
| --- | --- | --- | --- |
| Logo e nome | `docara.brand` tramite l'associazione `docara.branding` | `full`, `compact`, `logo`, `text` | Tramite la funzionalità di branding ammessa |
| Menu nell'intestazione | `docara.navigation` | `header` | Sì |
| Albero delle sezioni nella barra laterale | `docara.navigation` | `tree` | Sì |
| Menu compatto per dispositivi mobili | `docara.navigation` | `compact` | Sì |
| Indice della pagina | `docara.toc` | Associazione `docara.outline` | Sì |
| Ricerca | Componente Smart di ricerca registrato | Ricerca nell'interfaccia | Sì |
| Percorso di navigazione | Componente Smart registrato | Contesto di lettura | Sì |
| Link precedente e successivo | Componente Smart registrato | Contesto di lettura | Sì |
| Preferenze di lettura | `docara.preferences` | Pannello laterale | Sì |
| Piè di pagina | Componente Smart del pacchetto o del progetto | Funzionalità del piè di pagina | Sì |
| Documento completo: `<head>`, URL canonico, metadati, elenco delle risorse | `PageBuilder` e applicazione | Gestito dall'applicazione | No |

`header`, `tree` e `compact` sono tre viste dello stesso `docara.navigation`. `BindingRegistry` seleziona quella adatta in base alla funzionalità e alla descrizione del provider. Il percorso continua a usare `SmartComponentGateway`, il renderer, `DeclarativePageRenderer` e `PageBuilder`. Omettendo `view` si conserva il comportamento predefinito esistente.

Le estensioni del progetto non possono sostituire l'URL canonico, i metadati della lingua, la ricevuta di build, la provenienza della ricerca e del menu o singoli frammenti di `<head>`. Questi elementi spettano all'applicazione, così `verify-static` può verificare il sito e la build completa e quella di una pagina producono lo stesso risultato.

## Associazioni dei dati dell'interfaccia

Il blocco `shell.smart` può selezionare nel campo `bind` soltanto un'associazione registrata. L'associazione collega i dati della pagina a un componente Smart già registrato. Il registro integrato comprende tre associazioni e non accetta funzioni PHP o percorsi di template:

| ID | Funzionalità | Componente Smart |
| --- | --- | --- |
| `docara.branding` | `shell.brand` | `docara.brand` |
| `docara.navigation` | `shell.primary-navigation`, `shell.secondary-navigation` | `docara.navigation` |
| `docara.outline` | `shell.outline` | `docara.toc` |

Per consultare la definizione dell'associazione e la sua provenienza, esegui:

```bash
docara list binding
docara inspect binding docara.navigation
docara schema binding
```

La regione del layout e la sezione dichiarano le funzionalità compatibili. Prima del rendering la build rifiuta le associazioni sconosciute, le funzionalità incompatibili, i parametri riservati all'associazione e i tentativi di sostituire un ID del pacchetto. Il JSON del progetto non può specificare classi, funzioni o percorsi di file PHP, template o altri file.

## Layout e blocchi del progetto

Nella cartella `design/` il progetto può aggiungere layout, sezioni, blocchi e alberi di presentazione sicuri. Il motore applica la sequenza abituale:

```text
Layout → Regione → Sezione → Slot → Blocco → Componente Smart o elemento sicuro
```

`DesignRegistry` legge tutte le definizioni. Gli ID integrati appartengono al pacchetto, mentre quelli del progetto usano il namespace definito in `docara.json`:

```json
{"smart":{"namespace":"project"}}
```

Gli ID del progetto devono cominciare con `project.` e non possono sostituire `docara.*`, `content.*`, `shell.*` o `ui.*`. Duplicati, collegamenti simbolici, percorsi esterni alla radice e definizioni sconosciute interrompono la build.

### File

```text
design/
├── layouts/project.docs.json
├── sections/project.article.json
├── blocks/project.document.json
└── views/
    ├── layout.project.docs.json
    └── section.project.article.json
```

Il layout definisce l'albero di presentazione sicuro, le regioni e i loro valori predefiniti, oltre alla posizione del documento:

```json
{
  "schema": "docara.layout.v1",
  "key": "project.docs",
  "default": false,
  "view": "layout.project.docs",
  "configuration": {
    "container": {"max": 7},
    "scrollbar": {"preset": "overlay"},
    "content": {"gap": 0}
  },
  "document": {
    "region": "stage",
    "section": "project.article",
    "slot": "content",
    "block": "project.document"
  },
  "regions": {
    "stage": {
      "required": true,
      "default_enabled": true,
      "default_sections": [],
      "section_types": ["content"]
    }
  },
  "assets": []
}
```

La sezione dichiara le regioni compatibili, gli slot e i blocchi. Il blocco seleziona uno dei tipi di renderer sicuri già registrati. Il JSON esclude codice PHP, percorsi di template, funzioni, HTML o CSS arbitrari.

Per selezionare il layout del progetto, azzera il ramo ereditato:

```json
{
  "layout": {
    "$reset": true,
    "key": "project.docs"
  }
}
```

## Estendere l'interfaccia del sito

Il progetto estende l'interfaccia con file di dati nelle cartelle ammesse `design/` o `smart/` e un riferimento all'ID di un'associazione ammessa. Puoi integrare un elemento senza modificare la cartella `src/` del motore:

1. Scegli il namespace del progetto in `docara.json`.
2. Crea i file con `docara scaffold`: esegui prima `--dry-run`, poi `--apply` con l'hash del piano.
3. Verifica la definizione, lo schema, il namespace e le funzionalità.
4. Con `docara atlas --json` controlla che l'elemento riporti `owner=project` e `support=project`.
5. Apri l'anteprima separata dell'elemento su una pagina reale.
6. Esegui la build completa del sito.

La build si interrompe quando:

- l'ID del progetto coincide con quello di un pacchetto o di SIMAI Framework;
- le impostazioni tentano di ridefinire parametri riservati all'associazione;
- una funzionalità, regione o slot è incompatibile con elementi già presenti;
- un percorso esce dalla radice, attraversa un collegamento simbolico o fisico, differisce da un altro soltanto per le maiuscole o punta a un file arbitrario;
- un'estensione dell'interfaccia tenta di modificare l'intera pagina o `<head>`.

Il progetto iniziale include un semplice piè di pagina. La sezione e il blocco del progetto ammettono nella regione `footer` soltanto il componente registrato `project.footer-links`. Il provider ordinario dei componenti Smart del progetto individua il componente, la vista e le risorse. Le impostazioni e il Markdown non selezionano percorsi di file PHP o template.

Il piè di pagina fa parte dell'interfaccia esterna. I componenti `project.install-builder` e `project.product-configurator` formano invece parte del contenuto. Tutti e tre passano per gli stessi registri e per `SmartComponentGateway`. Ecco gli elementi del progetto usati in questo sito:

:::atlas_index {support=project}
:::

## Anteprima

`PreviewKernel` avvia il normale `PortableSiteBuilder`, che usa lo stesso parser Markdown e gli stessi `DesignRegistry`, `SmartComponentGateway`, renderer, gestore delle risorse, `DeclarativePageRenderer` e `PageBuilder` della build. Il kernel estrae poi la parte richiesta dalla pagina completa.

### Composizione completa

:::internal_preview {size=tall title="Composizione delle regioni"}
[Apri il risultato](/it/demonstrator-results/regions-composed/)
:::

### Vista docs

:::internal_preview {size=tall title="Vista docs"}
[Apri il risultato](/it/demonstrator-results/preset-docs/)
:::

### Vista landing

:::internal_preview {size=tall title="Vista landing"}
[Apri il risultato](/it/demonstrator-results/preset-landing/)
:::

### Comandi

Il comando `docara preview smart|region|layout|page` genera la parte selezionata in `.docara-preview/output/<target>/`:

```bash
docara preview page --page=/it/components/blocks/alert/
docara preview layout --page=/it/components/blocks/alert/
docara preview region --page=/it/components/blocks/alert/ --selector=main
docara preview smart --page=/it/components/blocks/alert/ --selector=ui.alert
```

Per l'automazione aggiungi `--json`. Con `--watch` il comando osserva tutte le dipendenze della pagina: le stringhe dell'interfaccia nella sua lingua e il layout, la sezione, il blocco, il componente Smart, il template e le risorse effettivamente usati, sia del pacchetto sia del progetto:

```bash
docara preview region --page=/it/components/blocks/alert/ --selector=main --watch
```

La cartella risultante contiene tre file:

- `artifact.html` contiene il frammento selezionato;
- `index.html` contiene la stessa pagina della build ordinaria, pronta per la verifica nel browser;
- `preview.json` elenca risorse, provenienza, dipendenze e hash.

La stessa cartella riceve i file CSS, JavaScript e SIMAI Framework locali e le risorse della pagina. Servi quindi `.docara-preview/output/<target>/` tramite HTTP e apri `index.html`. La ricevuta della build ordinaria e le altre pagine restano nelle rispettive cartelle. L'anteprima preserva le directory `build_*` della build ordinaria.

La modifica di un componente Smart estraneo al risultato non rigenera l'anteprima. Cambiare, creare o eliminare un file all'interno di un elemento effettivamente usato del progetto o del pacchetto produce una sola nuova build della pagina. Il valore `target_only=true` si ricava da questo comportamento e dall'esito della build.

### Come si distingue l'anteprima dal sito pubblicabile

L'anteprima rimane in `.docara-preview/`. La ricevuta riporta `build.purpose=preview`, perciò `verify-static` restituisce `PREVIEW_BUILD_PURPOSE_FORBIDDEN`. Il controllo si basa sulla ricevuta stessa e non dipende da file indicatori aggiuntivi. Per pubblicare il sito occorre una build completa ordinaria.

## Verifica

```bash
php vendor/bin/phpunit --filter 'DesignRegistryTest|ProjectDesignCompositionTest|PreviewKernelTest'
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
```

Mantieni gli ID del progetto fuori dal codice PHP del motore e dalle enumerazioni degli schemi. Un nuovo renderer eseguibile o una nuova API richiede un'estensione della piattaforma separata dal JSON del progetto.

## Vedi anche

- [Regioni del layout](/it/settings/layout-and-regions/) — configurare le regioni come autore del sito
- [Componenti Smart](/it/development/smart-components/) — definizione, provider e gateway
- [Architettura](/it/development/architecture/) — dal Markdown all'HTML
- [SDK per sviluppatori e agenti IA](/it/development/developer-sdk/) — comandi `inspect`, `schema`, `scaffold` e `preview`
- [Glossario](/it/reference/glossary/)
- [Esempi per sviluppatori](/it/development/examples/)
