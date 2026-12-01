---
description: "Ein Mermaid-Diagramm liegt als Text im Artikel und wird im Browser mit der mitgelieferten Mermaid-Version gerendert. Unterstützt sind Diagrammtypen vom Flussdiagramm bis zur grafischen Auswertung."
---

# Diagramm

Die Mermaid-Beschreibung liegt im selben Dokument wie der Artikel. Der Browser rendert daraus die Grafik. Änderungen am Diagramm lassen sich zusammen mit dem Text in der Versionsverwaltung prüfen.

## Beispiel

:::example {label="Fluss-diagramm"}
```markdown
:::diagram {title="Eine Dokumentationsseite veröffentlichen" label="Entwurf in Markdown geht in den Website-Build; bei erfolgreichen Prüfungen, wird die Seite veröffentlicht, andernfalls werden Fehler behoben und der Build wird wiederholt"}
flowchart LR
  draft[Entwurf in Markdown] --> build(Website bauen)
  build --> check{Prüfungen bestanden?}
  check -->|ja| publish[Veröffentlichen]
  check -->|nein| fix[Fehler korrigieren]
  fix --> build
:::
```
:::

## Syntax

```markdown
:::diagram {title="Aussagekräftiger Diagrammtitel"}
flowchart LR
  A[Erster Schritt] --> B[Zweiter Schritt]
:::
```

- Im Block steht die Mermaid-Beschreibung. Die erste Zeile legt den Typ fest, etwa `flowchart`, `sequenceDiagram` oder `gantt`.
- Halten Sie die Beschriftungen kurz. Lange Texte machen das Diagramm breit.
- Docara unterstützt alle Diagrammtypen der mitgelieferten Mermaid-Version 11.16.

## Varianten

### Diagrammtyp

Die [Diagrammgalerie](../diagram-gallery/) zeigt Live-Beispiele für alle 22 im Browser geprüften Typen.

| Aufgabe | Mermaid-Typen |
| --- | --- |
| Prozesse und Verhalten | `flowchart` für Schritte und Verzweigungen, `sequenceDiagram` für Nachrichtenfolgen, `stateDiagram-v2` für Zustände, `journey` für den Weg des Benutzers |
| Struktur und Daten | `classDiagram` für Klassen, `erDiagram` für Datenmodelle, `requirementDiagram` für Anforderungen, `mindmap` für Mindmaps, `treemap-beta` für Größenverhältnisse verschachtelter Teile, `block-beta` für Blockraster, `packet-beta` für Paketfelder |
| Architektur | `C4Context` für den Systemkontext, `architecture-beta` für Dienste und Gruppen |
| Planung und Verlauf | `gantt` für die Zeitplanung, `timeline` für Ereignisse im Zeitverlauf, `gitGraph` für Git-Branches, `kanban` für Aufgabenboards |
| Diagramme und Vergleiche | `pie` für Anteile am Ganzen, `xychart-beta` für Balken und Linien, `quadrantChart` für vier Gruppen auf zwei Achsen, `sankey-beta` für Flüsse, `radar-beta` für den Vergleich mehrerer Bewertungen |

Mermaid kennzeichnet Typen mit `-beta` als experimentell. Ihre Syntax kann sich in späteren Mermaid-Versionen ändern.

:::example {label="Sequenzdiagramm"}
```markdown
:::diagram {title="Anfrage an API"}
sequenceDiagram
  participant app as Anwendung
  participant api as API
  participant db as Datenbank
  app->>api: GET /v1/pages
  api->>db: Seiten abrufen
  db-->>api: Liste der Einträge
  api-->>app: 200 OK
:::
```
:::

:::example {label="Zustandsdiagramm"}
```markdown
:::diagram {title="Lebenszyklus einer Seite"}
stateDiagram-v2
  state "In Prüfung" as review
  [*] --> Entwurf
  Entwurf --> review: zur Prüfung eingereicht
  review --> Entwurf: Änderungen erforderlich
  review --> Veröffentlicht: freigegeben
  Veröffentlicht --> [*]
:::
```
:::

### Beschriftungen in kyrillischer Schrift

- **`sankey-beta` rendert keine kyrillischen Beschriftungen**, auch nicht in Anführungszeichen. Verwenden Sie für Flussbeschriftungen lateinische Zeichen.
- **`architecture-beta` und `xychart-beta` benötigen für kyrillische Beschriftungen doppelte Anführungszeichen.** Verwenden Sie die Form `service web(server)["Webserver"]` oder `x-axis ["Startseite", "Symbole"]`.
- **In `erDiagram` werden kyrillische Entitätsnamen als Alias im Entitätsblock angegeben.** Für Beziehungen verwenden Sie den lateinischen Bezeichner:

:::example {label="Datenmodell"}
```markdown
:::diagram {title="Datenmodell der Website"}
erDiagram
  SECTION["Abschnitt"] {
    string title "Menübezeichnung"
  }
  PAGE["Seite"] {
    string slug PK "Seitenadresse"
    string title "Titel"
  }
  SECTION ||--o{ PAGE : "enthält"
:::
```
:::

## Zustände

### So erscheint das Diagramm

Der Build übernimmt den Diagrammquelltext in die Seite und bindet Mermaid aus dem Docara-Paket ohne externes CDN ein. Seiten ohne Diagramme laden die Bibliothek nicht. Der Build enthält sie nur, wenn mindestens eine Seite ein Diagramm verwendet. Mermaid ist rund 3,6 MB groß und lädt pro Seite nur einmal, unabhängig von der Anzahl der Diagramme.

### Ohne JavaScript oder bei einem Fehler

Bei deaktiviertem JavaScript erscheint der Diagrammquelltext. Kann Mermaid ihn nicht parsen, bleibt der Quelltext sichtbar und der Block erhält das Attribut `data-docara-render-error="diagram"`.

### Einschränkungen

- **Links und Klick-Handler in Diagrammen sind deaktiviert.** Mermaid läuft im strengen Sicherheitsmodus und ignoriert `click` und `href` innerhalb der Grafik. Setzen Sie den Link im begleitenden Text.
- **ZenUML wird nicht mitgeliefert**. Diagramme vom Typ `zenuml` werden nicht gerendert.

## Barrierefreiheit

- Das Diagramm ist ein Bild. Screenreader lesen `label` vor, ohne diese Angabe den Titel aus `title`. Beschreiben Sie in `label` kurz die Aussage der Grafik.

```markdown
:::diagram {title="Build-Schritte" label="Aus der Quelle entsteht ein Rezept, aus dem Rezept — ein Kompositionsdokument, aus dem Dokument — wird HTML"}
graph LR
  Quelle --> Rezept --> Dokument --> HTML
:::
```

- Ohne `title` verwendet Docara einen allgemeinen Titel: auf russischen Seiten das russische Wort für Diagramm, in anderen Sprachen „Diagram“. Ein leeres `label` führt zum Build-Fehler `MARKDOWN_DIAGRAM_LABEL_EMPTY`.
- Schreiben Sie Mermaid direkt in den Block. Eine zusätzliche Begrenzung mit ```` ```mermaid ```` führt zum Build-Fehler `MARKDOWN_DIAGRAM_SOURCE_FENCED`.
- Erläutern Sie eine komplexe Grafik zusätzlich im Text. Beschreiben Sie etwa die Schrittfolge und die wichtigste Verzweigung.
- Beschriften Sie Knoten und Pfeile, damit Leser nicht auf Farben angewiesen sind.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `engine` | `mermaid` | `mermaid` | Renderer für das Diagramm. Derzeit wird Mermaid unterstützt. |
| `title` | Zeichenkette | `Diagram` | Diagrammtitel als sichtbare Beschriftung und zugänglicher Name. |
| `label` | Zeichenkette | — | Textalternative für Screenreader. Ohne diese Angabe wird der Titel aus `title` vorgelesen. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Diagrammgalerie](../diagram-gallery/)
- [Interaktives Beispiel](../../blocks/example/)
- [Mathematische Formel](../math/)
- [Abbildung](../../images-and-files/figure/)
