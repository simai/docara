---
description: "Galleria dei 22 tipi di diagrammi Mermaid visualizzati da Docara, con anteprime, sorgenti ed esempi tratti da un sito di documentazione."
tags: [mermaid, schemi, diagrammi, flowchart, gantt]
---

# Galleria di diagrammi

Questa galleria raccoglie i tipi di diagrammi supportati da Mermaid 11.16, incluso in Docara. Ogni voce spiega quando usare il diagramma e ne mostra l’anteprima. Nella scheda «Markdown» trovi il sorgente da copiare nella tua pagina e adattare.

Per inserire un diagramma, impostarne i parametri e scrivere etichette valide, consulta la pagina [Diagramma](/it/components/code-and-data/diagram/).

## Processi e comportamento

### Diagramma di flusso

`flowchart` mostra i passaggi di un processo, l’ordine in cui si susseguono e i possibili esiti di una decisione.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Pubblicazione di una pagina di documentazione"}
flowchart LR
  draft[Bozza in Markdown] --> build(Compilazione del sito)
  build --> check{Controlli superati?}
  check -->|sì| publish[Pubblicazione]
  check -->|no| fix[Correzione degli errori]
  fix --> build
  publish --> reader([Il lettore vede la pagina])
:::
```
:::

### Diagramma di sequenza

`sequenceDiagram` mostra l’ordine e i destinatari delle richieste e delle risposte, ad esempio in un’API.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Richiesta di un elenco di pagine tramite API"}
sequenceDiagram
  autonumber
  participant app as Applicazione
  participant api as API
  participant db as Database
  app->>api: GET /v1/pages?section=components
  api->>api: Verifica il token
  alt token valido
    api->>db: Seleziona le pagine della sezione
    db-->>api: 30 record
    api-->>app: 200 OK ed elenco delle pagine
  else token scaduto
    api-->>app: 401 Unauthorized
  end
:::
```
:::

### Diagramma di stato

`stateDiagram-v2` mostra gli stati di un oggetto e gli eventi che provocano una transizione.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Ciclo di vita della pagina"}
stateDiagram-v2
  state "In revisione" as review
  state "Obsoleta" as outdated
  [*] --> Bozza
  Bozza --> review: inviata dall’autore
  review --> Bozza: modifiche richieste
  review --> Pubblicata: approvata
  Pubblicata --> outdated: nuova versione disponibile
  outdated --> Bozza: aggiornamento della pagina
  outdated --> [*]: pagina eliminata
:::
```
:::

### Percorso utente

`journey` illustra le tappe di un percorso e l’esperienza della persona a ogni tappa, con un punteggio da 1 a 5.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Il percorso del lettore verso la risposta"}
journey
  title Il percorso del lettore verso la risposta
  section Ricerca
    Cerca sul Web: 3: Lettore
    Apre la pagina: 4: Lettore
  section Lettura
    Trova un esempio: 5: Lettore
    Copia il sorgente: 5: Lettore
  section Utilizzo
    Incolla nel proprio sito: 4: Lettore, Autore
    Scrive all’assistenza: 2: Lettore, Assistenza
:::
```
:::

## Struttura e dati

### Diagramma delle classi

`classDiagram` mostra classi, campi, metodi e relazioni nel codice.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Modello di pagine e componenti"}
classDiagram
  class Section["Sezione"] {
    +string title
    +pages() list~Page~
  }
  class Page["Pagina"] {
    +string slug
    +string title
    +render() string
  }
  class Component["Componente"] {
    <<interface>>
    +render(attributes) string
  }
  class Diagram["Diagramma"]
  class Example["Esempio"]
  Section "1" o-- "*" Page : contiene
  Page ..> Component : utilizza
  Component <|.. Diagram
  Component <|.. Example
:::
```
:::

### Modello dei dati

`erDiagram` descrive le entità, i loro campi e il numero di record che possono essere collegati in ciascuna relazione.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Modello dei dati del sito di documentazione"}
erDiagram
  SITE["Sito"] {
    string base_url "indirizzo del sito"
    string locale "lingua predefinita"
  }
  SECTION["Sezione"] {
    string title "nome nel menu"
  }
  PAGE["Pagina"] {
    string slug PK "indirizzo della pagina"
    string title "titolo"
    int order "posizione nel menu"
  }
  TAG["Etichetta"]
  EXAMPLE["Esempio"]
  SITE ||--|{ SECTION : "si divide in"
  SECTION ||--o{ PAGE : "contiene"
  PAGE }o--o{ TAG : "è contrassegnata da"
  PAGE ||--o{ EXAMPLE : "mostra"
:::
```
:::

### Requisiti

`requirementDiagram` collega i requisiti agli elementi che li soddisfano o li verificano.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Requisiti di compilazione"}
requirementDiagram
  requirement offline_build {
    id: R1
    text: "La compilazione funziona offline"
    risk: medium
    verifymethod: test
  }
  performanceRequirement page_weight {
    id: R2
    text: "Il peso della pagina rientra nel budget"
    risk: low
    verifymethod: analysis
  }
  element build_command {
    type: "comando"
    docref: "docara build"
  }
  element weight_check {
    type: "script"
    docref: "verify-page-weight.php"
  }
  build_command - satisfies -> offline_build
  weight_check - verifies -> page_weight
:::
```
:::

### Mappa mentale

`mindmap` presenta un argomento tramite ramificazioni che partono dal centro. Si presta alla struttura di una sezione o al piano della documentazione.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Struttura della documentazione"}
mindmap
  root((Documentazione))
    Primi passi
      Installazione
      Primo sito
    Scrittura
      Markdown
      Componenti
      Diagrammi
    Impostazioni
      docara.json
      Navigazione
    Compilazione
      Controlli
      Pubblicazione
:::
```
:::

### Mappa ad albero

`treemap-beta` rappresenta elementi annidati con rettangoli di area proporzionale alla loro dimensione.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Sezioni della documentazione per numero di pagine"}
treemap-beta
"Documentazione"
    "Componenti": 31
    "Riferimento": 15
    "Guide"
        "Primi passi": 6
        "Scrittura": 8
        "Compilazione": 8
        "Impostazioni": 8
        "Sviluppo": 8
    "Esempi": 17
    "Risultati delle dimostrazioni": 14
:::
```
:::

### Blocchi

`block-beta` dispone i blocchi su una griglia quando conta la posizione reciproca.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Struttura di una pagina di documentazione"}
block-beta
  columns 3
  header["Intestazione e ricerca"]:3
  nav["Menu della sezione"] article["Articolo"] toc["Indice"]
  footer["Piè di pagina"]:3
:::
```
:::

### Pacchetto

`packet-beta` mostra i campi e i bit che compongono un pacchetto o un record binario.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Intestazione del pacchetto TCP"}
packet-beta
  title Intestazione TCP
  0-15: "Porta di origine"
  16-31: "Porta di destinazione"
  32-63: "Numero di sequenza"
  64-95: "Numero di conferma"
  96-99: "Lunghezza"
  100-103: "Riservato"
  104-111: "Flag"
  112-127: "Finestra"
  128-143: "Checksum"
  144-159: "Puntatore urgente"
:::
```
:::

## Architettura

### Contesto del sistema

`C4Context` mostra il sistema, i suoi utenti e i sistemi esterni. È il primo livello del modello C4.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Contesto del sistema di documentazione"}
C4Context
  title Contesto del sistema di documentazione
  Person(author, "Autore", "Scrive pagine in Markdown")
  Person(reader, "Lettore", "Cerca una risposta sul sito")
  System(docara, "Docara", "Compila un sito statico")
  System_Ext(git, "GitHub", "Conserva i sorgenti")
  System_Ext(hosting, "Hosting", "Distribuisce le pagine generate")
  Rel(author, git, "Invia modifiche")
  Rel(git, docara, "Avvia la compilazione")
  Rel(docara, hosting, "Pubblica HTML")
  Rel(reader, hosting, "Apre le pagine")
  UpdateLayoutConfig($c4ShapeInRow="3", $c4BoundaryInRow="1")
:::
```
:::

### Architettura dei servizi

`architecture-beta` visualizza gruppi di servizi con icone per cloud, server, disco e database. Racchiudi le etichette con spazi o caratteri non ASCII tra virgolette doppie.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Architettura del sito di documentazione"}
architecture-beta
  group site(cloud)["Sito di documentazione"]
  service cdn(internet)["CDN"] in site
  service web(server)["Server web"] in site
  service search(disk)["Indice di ricerca"] in site
  service builds(database)["Archivio delle compilazioni"] in site
  cdn:R --> L:web
  web:B --> T:search
  web:R --> L:builds
:::
```
:::

## Pianificazione e cronologia

### Diagramma di Gantt

`gantt` dispone le attività su un calendario con scadenze, dipendenze e traguardi.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Piano di rilascio"}
gantt
  title Piano di rilascio
  dateFormat YYYY-MM-DD
  axisFormat %d.%m
  section Preparazione
    Revisione delle pagine    :done, audit, 2026-10-19, 3d
    Galleria di diagrammi :active, gallery, after audit, 4d
  section Verifica
    Test e compilazione   :tests, after gallery, 2d
    Collaudo          :crit, accept, after tests, 1d
  section Rilascio
    Pubblicazione       :milestone, release, after accept, 0d
:::
```
:::

### Cronologia

`timeline` dispone gli eventi in ordine temporale ed è adatto alla cronologia dei rilasci.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Versioni Docara 3"}
timeline
  title Versioni Docara 3
  section 14–18 ottobre
    3.0 : Framework incluso
    3.2 : Siti più leggeri
  section 19–21 ottobre
    3.4 : Compilazione per il portale
    3.5 : Effetti di sfondo
    3.6 : Verifica del peso delle pagine
  section 21–23 ottobre
    3.7 : Pagina 404
    3.8 : Riferimento dei codici di errore
:::
```
:::

### Rami Git

`gitGraph` mostra rami, commit e unioni, ad esempio per illustrare lo sviluppo di una modifica.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Lavorare a una modifica in Git"}
gitGraph
  commit id: "3.8.0" tag: "v3.8.0"
  branch feature/gallery
  checkout feature/gallery
  commit id: "Galleria di diagrammi"
  commit id: "Verifica Mermaid"
  checkout main
  commit id: "Correzione della ricerca"
  merge feature/gallery id: "Unione del ramo"
  commit id: "3.9.0" tag: "v3.9.0"
:::
```
:::

### Kanban

`kanban` dispone le attività in colonne in base allo stato.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Bacheca delle attività di documentazione"}
kanban
  todo[Da fare]
    t1[Descrizioni delle pagine delle impostazioni]
    t2[Pagina iniziale in inglese]
  doing[In corso]
    t3[Galleria di diagrammi]@{ assigned: 'Autore', priority: 'High' }
  review[In revisione]
    t4[Nuovo logo]
  done[Completato]
    t5[Verifica del peso delle pagine]
:::
```
:::

## Grafici e confronti

### Grafico a torta

`pie` mostra le proporzioni di un insieme composto da poche parti.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Pagine della documentazione per tipo"}
pie showData
  title Pagine per tipo
  "Guida" : 38
  "Componente" : 31
  "Esempio" : 31
  "Riferimento" : 15
:::
```
:::

### Grafico

`xychart-beta` rappresenta barre e linee sugli stessi assi. L’esempio confronta il peso delle pagine con il budget di 4,5 MB.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Peso delle pagine e budget complessivo"}
xychart-beta
  title "Peso delle pagine, MB"
  x-axis ["Mediana del sito", "Icone", "Diagramma", "Galleria"]
  y-axis "Megabyte" 0 --> 8
  bar [2.75, 4.51, 6.35, 6.46]
  line [4.5, 4.5, 4.5, 4.5]
:::
```
:::

### Quadranti

`quadrantChart` distribuisce gli elementi in quattro gruppi in base a due assi, ad esempio per assegnare priorità.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Priorità delle attività di documentazione"}
quadrantChart
  title Priorità delle attività
  x-axis Impegno basso --> Impegno alto
  y-axis Utilità bassa --> Utilità alta
  quadrant-1 Pianificare
  quadrant-2 Fare subito
  quadrant-3 Fare nei ritagli di tempo
  quadrant-4 Evitare
  Descrizioni delle pagine: [0.2, 0.8]
  Galleria di diagrammi: [0.45, 0.7]
  Versione inglese: [0.85, 0.9]
  Nuove icone: [0.3, 0.25]
  Motore di diagrammi personalizzato: [0.9, 0.15]
:::
```
:::

### Flusso

`sankey-beta` mostra la quantità che passa da una fase all’altra: la larghezza di ogni fascia è proporzionale al valore. Usa etichette in caratteri latini; questa versione non visualizza il diagramma con etichette in cirillico.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Flusso dei file durante la compilazione"}
sankey-beta
Pagine Markdown,Compilazione,118
Impostazioni delle pagine,Compilazione,118
Immagini,Compilazione,40
Compilazione,Pagine HTML,118
Compilazione,Indice di ricerca,118
Compilazione,Risorse,40
:::
```
:::

### Grafico radar

`radar-beta` confronta più elementi in base agli stessi criteri.

:::example {label="Diagramma"}
```markdown
:::diagram {engine=mermaid title="Qualità delle sezioni della documentazione"}
radar-beta
  title Qualità delle sezioni
  axis complete["Completezza"], accuracy["Precisione"], examples["Esempi"], navigation["Navigazione"], speed["Velocità"]
  curve components["Componenti"]{5, 4, 5, 4, 3}
  curve settings["Impostazioni"]{3, 5, 2, 4, 5}
  max 5
  min 0
:::
```
:::

## Vedi anche

- [Diagramma](/it/components/code-and-data/diagram/)
- [Esempio interattivo](/it/components/blocks/example/)
- [Formula matematica](/it/components/code-and-data/math/)
