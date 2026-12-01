---
description: "Alle 22 in Docara verfügbaren Mermaid-Diagrammtypen mit gerenderter Grafik, Quelltext und Beispielen aus der Dokumentation."
tags: [mermaid, diagrams, charts, flowchart, gantt]
---

# Diagrammgalerie

Die Galerie zeigt alle Diagrammtypen der in Docara enthaltenen Mermaid-Version 11.16. Für jeden Typ finden Sie einen Einsatzbereich, eine gerenderte Grafik und unter „Markdown“ den Quelltext. Kopieren Sie ihn auf Ihre Seite und passen Sie die Beschriftungen an.

Wie Sie Diagramme einbinden, ihre Parameter setzen und Beschriftungsprobleme vermeiden, erklärt die Seite [Diagramm](/de/components/code-and-data/diagram/).

## Prozesse und Verhalten

### Flussdiagramm

`flowchart` zeigt die Abfolge von Schritten und die Verzweigungen eines Prozesses. Jede Entscheidung führt zum entsprechenden nächsten Schritt.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Eine Dokumentationsseite veröffentlichen"}
flowchart LR
  draft[Entwurf in Markdown] --> build(Website bauen)
  build --> check{Prüfungen bestanden?}
  check -->|ja| publish[Veröffentlichen]
  check -->|nein| fix[Fehler korrigieren]
  fix --> build
  publish --> reader([Leser sieht die Seite])
:::
```
:::

### Sequenzdiagramm

`sequenceDiagram` zeigt, wer in welcher Reihenfolge Anfragen und Antworten sendet. Das eignet sich etwa für die Beschreibung einer API.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Seitenliste abrufen über die API"}
sequenceDiagram
  autonumber
  participant app as Anwendung
  participant api as API
  participant db as Datenbank
  app->>api: GET /v1/pages?section=components
  api->>api: Token prüfen
  alt Token gültig
    api->>db: Seiten des Abschnitts abrufen
    db-->>api: 30 Einträge
    api-->>app: 200 OK und Seitenliste
  else Token abgelaufen
    api-->>app: 401 Unauthorized
  end
:::
```
:::

### Zustandsdiagramm

`stateDiagram-v2` zeigt mögliche Zustände eines Objekts und die Ereignisse, die einen Zustandswechsel auslösen.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Lebenszyklus einer Seite"}
stateDiagram-v2
  state "In Prüfung" as review
  state "Veraltet" as outdated
  [*] --> Entwurf
  Entwurf --> review: zur Prüfung eingereicht
  review --> Entwurf: Änderungen erforderlich
  review --> Veröffentlicht: freigegeben
  Veröffentlicht --> outdated: neue Version erschienen
  outdated --> Entwurf: Seite wird überarbeitet
  outdated --> [*]: Seite gelöscht
:::
```
:::

### Benutzerreise

`journey` zeigt die Schritte einer Person und ihr Erlebnis bei jedem Schritt auf einer Skala von 1 bis 5.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Vom Suchen zur Antwort"}
journey
  title Vom Suchen zur Antwort
  section Suche
    Sucht mit einer Suchmaschine: 3: Leser
    Öffnet die Seite: 4: Leser
  section Lesen
    Findet ein Beispiel: 5: Leser
    Kopiert den Quelltext: 5: Leser
  section Anwenden
    Fügt ihn auf der eigenen Website ein: 4: Leser, Autor
    Schreibt dem Support: 2: Leser, Support
:::
```
:::

## Struktur und Daten

### Klassendiagramm

`classDiagram` zeigt Klassen im Code, ihre Felder, Methoden und Beziehungen.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Modell für Seiten und Komponenten"}
classDiagram
  class Section["Abschnitt"] {
    +string title
    +pages() list~Page~
  }
  class Page["Seite"] {
    +string slug
    +string title
    +render() string
  }
  class Component["Komponente"] {
    <<interface>>
    +render(attributes) string
  }
  class Diagram["Diagramm"]
  class Example["Beispiel"]
  Section "1" o-- "*" Page : enthält
  Page ..> Component : verwendet
  Component <|.. Diagram
  Component <|.. Example
:::
```
:::

### Datenmodell

`erDiagram` zeigt Entitäten, ihre Felder und wie viele Datensätze jeweils miteinander in Beziehung stehen.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Datenmodell der Dokumentationswebsite"}
erDiagram
  SITE["Website"] {
    string base_url "Website-Adresse"
    string locale "Standardsprache"
  }
  SECTION["Abschnitt"] {
    string title "Menübezeichnung"
  }
  PAGE["Seite"] {
    string slug PK "Seitenadresse"
    string title "Titel"
    int order "Position im Menü"
  }
  TAG["Markierung"]
  EXAMPLE["Beispiel"]
  SITE ||--|{ SECTION : "enthält"
  SECTION ||--o{ PAGE : "enthält"
  PAGE }o--o{ TAG : "gekennzeichnet mit"
  PAGE ||--o{ EXAMPLE : "zeigt"
:::
```
:::

### Anforderungen

`requirementDiagram` verbindet Anforderungen mit den Elementen, die sie erfüllen und testen.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Anforderungen an den Build"}
requirementDiagram
  requirement offline_build {
    id: R1
    text: "Build funktioniert offline"
    risk: medium
    verifymethod: test
  }
  performanceRequirement page_weight {
    id: R2
    text: "Seitengröße bleibt im Budget"
    risk: low
    verifymethod: analysis
  }
  element build_command {
    type: "Befehl"
    docref: "docara build"
  }
  element weight_check {
    type: "Skript"
    docref: "verify-page-weight.php"
  }
  build_command - satisfies -> offline_build
  weight_check - verifies -> page_weight
:::
```
:::

### Mindmap

`mindmap` verzweigt ein Thema von der Mitte nach außen. Damit lassen sich etwa die Struktur eines Abschnitts oder der Aufbau einer Dokumentation planen.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Aufbau der Dokumentation"}
mindmap
  root((Dokumentation))
    Erste Schritte
      Installation
      Erste Website
    Inhalte verfassen
      Markdown
      Komponenten
      Diagramme
    Einstellungen
      docara.json
      Navigation
    Build
      Prüfungen
      Veröffentlichen
:::
```
:::

### Treemap

`treemap-beta` stellt Anteile verschachtelter Elemente als Rechtecke dar. Je größer der Anteil, desto größer die Fläche.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Dokumentationsbereiche nach Seitenanzahl"}
treemap-beta
"Dokumentation"
    "Komponenten": 31
    "Referenz": 15
    "Anleitungen"
        "Erste Schritte": 6
        "Inhalte verfassen": 8
        "Build": 8
        "Einstellungen": 8
        "Entwicklung": 8
    "Beispiele": 17
    "Demo-Ergebnisse": 14
:::
```
:::

### Blöcke

`block-beta` ordnet Blöcke in einem Raster an, wenn ihre räumliche Anordnung wichtiger ist als eine zeitliche Abfolge.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Layout einer Dokumentationsseite"}
block-beta
  columns 3
  header["Kopfzeile und Suche"]:3
  nav["Abschnittsmenü"] article["Artikel"] toc["Inhaltsverzeichnis"]
  footer["Fußzeile"]:3
:::
```
:::

### Paket

`packet-beta` zeigt die Felder und Bitpositionen eines Pakets oder eines Datensatzes im Binärformat.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Paketkopf TCP"}
packet-beta
  title Kopf TCP
  0-15: "Quellport"
  16-31: "Zielport"
  32-63: "Sequenznummer"
  64-95: "Bestätigungsnummer"
  96-99: "Länge"
  100-103: "Reserviert"
  104-111: "Flags"
  112-127: "Fenster"
  128-143: "Prüfsumme"
  144-159: "Dringlichkeitszeiger"
:::
```
:::

## Architektur

### Systemkontext

`C4Context` zeigt das System, seine Benutzer und externe Systeme auf der ersten Ebene des C4-Modells.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Kontext des Dokumentationssystems"}
C4Context
  title Kontext des Dokumentationssystems
  Person(author, "Autor", "Verfasst Seiten in Markdown")
  Person(reader, "Leser", "Sucht eine Antwort auf der Website")
  System(docara, "Docara", "Baut die statische Website")
  System_Ext(git, "GitHub", "Speichert die Quelldateien")
  System_Ext(hosting, "Hosting", "Liefert fertige Seiten aus")
  Rel(author, git, "Sendet Änderungen")
  Rel(git, docara, "Startet den Build")
  Rel(docara, hosting, "Veröffentlicht HTML")
  Rel(reader, hosting, "Öffnet Seiten")
  UpdateLayoutConfig($c4ShapeInRow="3", $c4BoundaryInRow="1")
:::
```
:::

### Dienstarchitektur

`architecture-beta` zeigt Dienste und Gruppen mit Symbolen für Cloud, Server, Datenträger und Datenbanken. Setzen Sie kyrillische Beschriftungen in doppelte Anführungszeichen.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Architektur der Dokumentationswebsite"}
architecture-beta
  group site(cloud)["Dokumentationswebsite"]
  service cdn(internet)["CDN"] in site
  service web(server)["Web-Server"] in site
  service search(disk)["Suchindex"] in site
  service builds(database)["Build-Speicher"] in site
  cdn:R --> L:web
  web:B --> T:search
  web:R --> L:builds
:::
```
:::

## Planung und Verlauf

### Gantt-Diagramm

`gantt` stellt Aufgaben, Termine, Abhängigkeiten und Meilensteine auf einer Zeitachse dar.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Releaseplan"}
gantt
  title Releaseplan
  dateFormat YYYY-MM-DD
  axisFormat %d.%m
  section Vorbereitung
    Seiten prüfen    :done, audit, 2026-10-19, 3d
    Diagrammgalerie :active, gallery, after audit, 4d
  section Prüfung
    Tests und Build   :tests, after gallery, 2d
    Abnahme          :crit, accept, after tests, 1d
  section Veröffentlichung
    Veröffentlichen       :milestone, release, after accept, 0d
:::
```
:::

### Zeitleiste

`timeline` zeigt eine chronologische Ereignisfolge, etwa den Verlauf mehrerer Releases.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Releases Docara 3"}
timeline
  title Releases Docara 3
  section 14–18 Oktober
    3.0 : Framework enthalten
    3.2 : Kleinere Websites
  section 19–21 Oktober
    3.4 : Portal-Build
    3.5 : Hintergrundeffekte
    3.6 : Prüfung der Seitengröße
  section 21–23 Oktober
    3.7 : Seite 404
    3.8 : Fehlercode-Referenz
:::
```
:::

### Git-Branches

`gitGraph` zeigt Branches, Commits und Merges, etwa bei der Umsetzung einer Änderung.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Änderung umsetzen in Git"}
gitGraph
  commit id: "3.8.0" tag: "v3.8.0"
  branch feature/gallery
  checkout feature/gallery
  commit id: "Diagrammgalerie"
  commit id: "Prüfung Mermaid"
  checkout main
  commit id: "Suchfunktion korrigieren"
  merge feature/gallery id: "Branch zusammenführen"
  commit id: "3.9.0" tag: "v3.9.0"
:::
```
:::

### Kanban

`kanban` ordnet Aufgaben nach ihrem Status in Spalten an.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Aufgabenboard der Dokumentation"}
kanban
  todo[Offen]
    t1[Beschreibungen der Einstellungsseiten]
    t2[Englische Startseite]
  doing[In Arbeit]
    t3[Diagrammgalerie]@{ assigned: 'Autor', priority: 'High' }
  review[In Prüfung]
    t4[Neues Logo]
  done[Fertig]
    t5[Prüfung der Seitengröße]
:::
```
:::

## Diagramme und Vergleiche

### Kreisdiagramm

`pie` zeigt Anteile am Ganzen. Es eignet sich bei wenigen Kategorien, deren Größenverhältnis wichtig ist.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Dokumentationsseiten nach Typ"}
pie showData
  title Seiten nach Typ
  "Anleitung" : 38
  "Komponente" : 31
  "Beispiel" : 31
  "Referenz" : 15
:::
```
:::

### Achsendiagramm

`xychart-beta` zeigt Balken und Linien, etwa die Seitengrößen dieser Website im Vergleich zum Gesamtbudget von 4,5 MB.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Seitengröße und Gesamtbudget"}
xychart-beta
  title "Seitengröße, MB"
  x-axis ["Median der Website", "Symbole", "Diagramm", "Galerie"]
  y-axis "Megabyte" 0 --> 8
  bar [2.75, 4.51, 6.35, 6.46]
  line [4.5, 4.5, 4.5, 4.5]
:::
```
:::

### Quadrantendiagramm

`quadrantChart` ordnet Elemente entlang zweier Achsen vier Gruppen zu. Damit lassen sich etwa Prioritäten festlegen.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Prioritäten für Dokumentationsaufgaben"}
quadrantChart
  title Aufgabenprioritäten
  x-axis Geringer Aufwand --> Hoher Aufwand
  y-axis Geringer Nutzen --> Hoher Nutzen
  quadrant-1 Einplanen
  quadrant-2 Sofort erledigen
  quadrant-3 Bei Gelegenheit
  quadrant-4 Auslassen
  Seitenbeschreibungen: [0.2, 0.8]
  Diagrammgalerie: [0.45, 0.7]
  Englische Fassung: [0.85, 0.9]
  Neue Symbole: [0.3, 0.25]
  Eigener Diagrammrenderer: [0.9, 0.15]
:::
```
:::

### Sankey-Diagramm

`sankey-beta` zeigt Mengenflüsse zwischen Stufen. Die Breite jedes Bands entspricht der Menge. Verwenden Sie lateinische Beschriftungen, da das Diagramm mit kyrillischen Zeichen nicht gerendert wird.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Dateifluss beim Build"}
sankey-beta
Markdown pages,Build,118
Page settings,Build,118
Images,Build,40
Build,HTML pages,118
Build,Search index,118
Build,Assets,40
:::
```
:::

### Netzdiagramm

`radar-beta` vergleicht mehrere Varianten anhand derselben Bewertungskriterien.

:::example {label="Schema"}
```markdown
:::diagram {engine=mermaid title="Qualität der Dokumentationsbereiche"}
radar-beta
  title Qualität der Abschnitte
  axis complete["Vollständigkeit"], accuracy["Genauigkeit"], examples["Beispiele"], navigation["Navigation"], speed["Geschwindigkeit"]
  curve components["Komponenten"]{5, 4, 5, 4, 3}
  curve settings["Einstellungen"]{3, 5, 2, 4, 5}
  max 5
  min 0
:::
```
:::

## Siehe auch

- [Diagramm](/de/components/code-and-data/diagram/)
- [Interaktives Beispiel](/de/components/blocks/example/)
- [Mathematische Formel](/de/components/code-and-data/math/)
