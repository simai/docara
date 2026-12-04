---
description: "Inserisci il codice Mermaid accanto al testo della pagina. La versione di Mermaid inclusa in Docara disegna nel browser diagrammi di flusso, grafici e gli altri tipi supportati."
---

# Diagramma

Il blocco conserva il sorgente Mermaid nella pagina, accanto al testo dell’articolo. Il browser lo visualizza come immagine. Puoi aggiornare e revisionare il diagramma insieme al resto della documentazione, come un normale file di testo.

## Esempio

:::example {label="Blocco-diagramma"}
```markdown
:::diagram {title="Pubblicazione di una pagina di documentazione" label="Bozza in Markdown passa alla compilazione del sito; se i controlli vengono superati, la pagina viene pubblicata, altrimenti si correggono gli errori e si ricompila"}
flowchart LR
  draft[Bozza in Markdown] --> build(Compilazione del sito)
  build --> check{Controlli superati?}
  check -->|sì| publish[Pubblicazione]
  check -->|no| fix[Correzione degli errori]
  fix --> build
:::
```
:::

## Sintassi

```markdown
:::diagram {title="Titolo descrittivo del diagramma"}
flowchart LR
  A[Primo passaggio] --> B[Secondo passaggio]
:::
```

- Scrivi il diagramma in sintassi Mermaid. La prima riga ne indica il tipo: `flowchart`, `sequenceDiagram`, `gantt` e così via.
- Usa etichette brevi: un testo lungo allarga il diagramma.
- Docara accetta tutti i tipi di diagrammi supportati dalla versione inclusa, Mermaid 11.16.

## Varianti

### Tipo di diagramma

Nella [galleria di diagrammi](../diagram-gallery/) trovi esempi interattivi dei 22 tipi verificati nel browser.

| Scopo | Tipi di diagramma Mermaid |
| --- | --- |
| Processi e comportamento | `flowchart` per passaggi e decisioni, `sequenceDiagram` per scambi di richieste, `stateDiagram-v2` per stati e transizioni, `journey` per il percorso utente |
| Struttura e dati | `classDiagram` per le classi, `erDiagram` per i dati, `requirementDiagram` per i requisiti, `mindmap` per una mappa mentale, `treemap-beta` per proporzioni tra parti annidate, `block-beta` per una griglia di blocchi, `packet-beta` per i campi di un pacchetto |
| Architettura | `C4Context` per il contesto del sistema, `architecture-beta` per servizi e gruppi |
| Pianificazione e cronologia | `gantt` per le attività a calendario, `timeline` per la cronologia, `gitGraph` per i rami Git, `kanban` per la bacheca delle attività |
| Grafici e confronti | `pie` per le proporzioni, `xychart-beta` per barre e linee, `quadrantChart` per quattro gruppi su due assi, `sankey-beta` per i flussi, `radar-beta` per confronti tra punteggi |

Mermaid considera sperimentali i tipi con suffisso `-beta`. La sintassi può cambiare nelle versioni successive.

:::example {label="Diagramma di sequenza"}
```markdown
:::diagram {title="Richiesta a API"}
sequenceDiagram
  participant app as Applicazione
  participant api as API
  participant db as Database
  app->>api: GET /v1/pages
  api->>db: Seleziona le pagine
  db-->>api: Elenco dei record
  api-->>app: 200 OK
:::
```
:::

:::example {label="Diagramma di stato"}
```markdown
:::diagram {title="Ciclo di vita della pagina"}
stateDiagram-v2
  state "In revisione" as review
  [*] --> Bozza
  Bozza --> review: inviata dall’autore
  review --> Bozza: modifiche richieste
  review --> Pubblicata: approvata
  Pubblicata --> [*]
:::
```
:::

### Etichette in italiano

- **In `sankey-beta` usa etichette in caratteri latini.** Le etichette in cirillico impediscono la visualizzazione anche se racchiuse tra virgolette.
- **In `architecture-beta` e `xychart-beta` racchiudi tra virgolette doppie le etichette con caratteri non ASCII**, ad esempio `service web(server)["Server web"]` e `x-axis ["Pagina iniziale", "Icone"]`.
- **In `erDiagram` usa un alias per il nome visualizzato di un’entità**, specificato nel suo blocco. Nelle relazioni usa l’identificatore in caratteri latini:

:::example {label="Modello dei dati"}
```markdown
:::diagram {title="Modello dei dati del sito"}
erDiagram
  SECTION["Sezione"] {
    string title "nome nel menu"
  }
  PAGE["Pagina"] {
    string slug PK "indirizzo della pagina"
    string title "titolo"
  }
  SECTION ||--o{ PAGE : "contiene"
:::
```
:::

## Stati

### Visualizzazione del diagramma

La compilazione salva il sorgente nella pagina e include la libreria Mermaid distribuita con Docara, senza CDN esterne. Il file, di circa 3,6 MB, entra nella distribuzione solo se almeno una pagina contiene un diagramma. Il browser lo carica una sola volta per pagina e solo dove serve.

### Senza JavaScript o in caso di errore

Con JavaScript disattivato rimane visibile il sorgente. Se Mermaid non riesce a interpretare il diagramma, Docara conserva il sorgente e assegna al blocco l’attributo `data-docara-render-error="diagram"`.

### Limitazioni

- **I link e i gestori dei clic all’interno dei diagrammi sono disattivati.** Mermaid usa la modalità di sicurezza rigorosa e ignora `click` e `href`. Inserisci i link nel testo accanto al diagramma.
- **Il pacchetto non include ZenUML.** I diagrammi `zenuml` non vengono visualizzati.

## Accessibilità

- Per i lettori di schermo il diagramma è un’immagine con il nome indicato da `label` o, in sua assenza, da `title`. Usa `label` per descrivere brevemente l’informazione trasmessa.

```markdown
:::diagram {title="Fasi di compilazione" label="Il sorgente viene trasformato in una ricetta, la ricetta — in un documento di composizione, il documento — in HTML"}
graph LR
  Sorgente --> Ricetta --> Documento --> HTML
:::
```

- Senza `title` viene usata l’etichetta generica della lingua, «Diagramma» su questo sito in italiano. Un valore `label` vuoto interrompe la compilazione con `MARKDOWN_DIAGRAM_LABEL_EMPTY`.
- Scrivi la sintassi direttamente nel blocco. Se la racchiudi in un ulteriore blocco ```` ```mermaid ````, la compilazione si interrompe con `MARKDOWN_DIAGRAM_SOURCE_FENCED`.
- Per i diagrammi complessi, descrivi nel testo adiacente la sequenza dei passaggi o la decisione principale.
- Evita di comunicare il significato solo con il colore. Assegna etichette ai nodi e alle frecce.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `engine` | `mermaid` | `mermaid` | Motore di visualizzazione. Attualmente è supportato Mermaid. |
| `title` | stringa | `Diagram` | Titolo mostrato sopra il diagramma e usato come nome dai lettori di schermo. |
| `label` | stringa | — | Testo alternativo che descrive il diagramma ai lettori di schermo. Se omesso, viene letto `title`. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Galleria di diagrammi](../diagram-gallery/)
- [Esempio interattivo](../../blocks/example/)
- [Formula matematica](../math/)
- [Figura](../../images-and-files/figure/)
