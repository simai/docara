# Wie Komponenten funktionieren

Eine Dokumentationsseite beginnt als gewöhnliches Markdown. Eine Komponente brauchen Sie erst, wenn ein Fragment eine eigene Bedeutung, Parameter, einen Zustand oder Regeln für die Zusammensetzung hat. In allen Fällen führt der Weg von Markdown und Einstellungen über ein Recipe zum fertigen Composition Document und schließlich zu HTML. Docara erzeugt das Recipe automatisch. Der gemeinsame Builder des SIMAI Framework prüft die Seitenstruktur.

Zum Einlesen von Markdown verwendet Docara die typisierte Darstellung `DocumentIr`. Das Composition Document beschreibt dagegen die fertige Seite mit ihren Bereichen, Abschnitten und Blöcken. Die [Architekturübersicht](/de/development/architecture/) erläutert die einzelnen Build-Schritte.

## Die passende Form wählen

| Aufgabe | Geeignete Form | Dokumentation |
| --- | --- | --- |
| Überschrift, Absatz, Link, Bild, Liste, Zitat, Code oder Tabelle | Markdown | [Markdown](/de/authoring/markdown/) |
| Kurze Kennzeichnung, Link-Schaltfläche, Symbol oder Taste im Text | Inline-Komponente von Docara | [Komponentenkatalog](/de/components/) |
| Eigenständiger inhaltlicher Abschnitt | Blockkomponente von Docara | [Komponentenkatalog](/de/components/) |
| Mehrere verschachtelte Blöcke mit Strukturvorgaben | Docara-Container | [Surface](/de/components/layout/surface/) und [Grid](/de/components/layout/grid/) |
| Geprüftes Bedienelement aus dem SIMAI Framework | Smart-Komponente des Framework | [Framework-Komponenten](/de/development/smart-components/#neue-komponente-des-simai-framework) |
| Projektspezifische Komponente | Projekt-Smart-Komponente oder Beitrag zur Seitenhülle | [Entwickler-SDK](/de/development/developer-sdk/) |

## Gewöhnliches Markdown

Markdown ist die erste Wahl für Überschriften, Text, Links, Bilder, Listen, Zitate, Inline-Code, Codeblöcke, Tabellen und Fußnoten. Rohes HTML in Seiten ist unzulässig. Der Build bricht dann mit `MARKDOWN_RAW_HTML_FORBIDDEN` ab. Alle unterstützten Konstrukte stehen im [Komponentenkatalog](/de/components/) und sind im [Markdown-Leitfaden](/de/authoring/markdown/) beschrieben.

## Inline-Komponenten von Docara

Eine Inline-Komponente bleibt im Absatz:

```markdown
Der Build ist :badge[fertig]{variant=main scheme=success size=1/2}.
Drücken Sie :kbd[⌘ K] oder :button[öffnen Sie den Katalog]{href=/de/components/ variant=link}.
```

Unterstützt werden `badge`, `button`, `icon` und `kbd`. Unbekannte Namen und Parameter sowie unsichere Werte werden vor der HTML-Ausgabe abgewiesen.

## Blockkomponenten von Docara

Ein Block belegt einen eigenen Platz im Seitendokument:

```markdown
:::alert {type=warning variant=outlined}
#### Hinweis

Prüfen Sie vor der Veröffentlichung die Parameter.
:::
```

Docara sucht den Namen nach `:::` im Verzeichnis der typisierten Komponenten. Welche Parameter zulässig sind und welche Fehler auftreten können, steht auf der jeweiligen Komponentenseite.

## Container und Komposition

Ein Container akzeptiert nur die verschachtelten Blöcke und Slots, die seine Beschreibung vorsieht. Er prüft `min_children`, `max_children`, Reihenfolge und Verschachtelungstiefe. Zusätzliche Doppelpunkte wie in `::::` machen die Verschachtelung im Quelltext sichtbar. Der Blocktyp und seine Prüfungen bleiben gleich.

```markdown
::::grid {columns=2 gap=2}
:::card
### Erster Schritt

Prüfen Sie die Konfiguration.
:::
:::card
### Zweiter Schritt

Bauen Sie die Seite.
:::
::::
```

Für einen gemeinsamen Inhaltsbereich eignet sich [Surface](/de/components/layout/surface/). Hero, Showcase und Promo sind bereits wie Surface gestaltet und benötigen keine zusätzliche Hülle.

## SIMAI Framework

Docara akzeptiert nur Smart-Komponenten der festgelegten Framework-Version, die vom zuständigen Team freigegeben und in mehreren Hostsystemen geprüft wurden. Vor der HTML-Ausgabe prüft Docara die Komponentenbeschreibung, Ansichten, Voreinstellungen, Slots, Vorlagen, Dateien und das Verhalten im Browser (Hydration). Der Status `supported` gilt jeweils für die ausdrücklich freigegebene Komponente. Er überträgt sich nicht auf ähnliche Framework-Komponenten.

Ein Beispiel für verschachtelte Komponenten ist `ui.list-item`: Das Element belegt den Slot `options` von `ui.dropdown`. Dafür muss `simai-framework.lock.json` beide Komponenten freigeben. Diese Dokumentationswebsite lässt derzeit `ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`, `ui.progress-bar`, `ui.reference-link` und `ui.button-copy` zu. Daher erscheint das Beispiel hier als Quelltext.

```markdown
::::ui.dropdown {label="Plan"}
:::ui.list-item {slot=options type=text value=team label="Team"}
:::
::::
```

## Projektkomponenten

In den zugelassenen Projektordnern können eigene Smart-Komponenten für Inhalte und Beiträge zur Seitenhülle liegen. In den Einstellungen wählen Sie freigegebene Kennungen aus. Callbacks, PHP-Klassen und beliebige Pfade zu Vorlagen oder Dateien sind dort unzulässig. Ein Probelauf (`dry-run`) hält die geplanten Änderungen und die Hashwerte der Eingabedateien fest. Der Plan lässt sich nur anwenden, solange er selbst und die Dateien unverändert sind.

Das [Entwickler-SDK](/de/development/developer-sdk/) zeigt den Ablauf: `inspect` → `scaffold` → `validate` → `preview` → `test`.

## Gleiche Bedeutung, gleicher Name

Parameter mit derselben Aufgabe heißen in allen Komponenten gleich:

| Parameter | Bedeutung |
| --- | --- |
| `type` | Inhaltliche Einordnung: Information, Erfolg, Warnung oder Gefahr |
| `variant` | Darstellung: gefüllt, umrandet oder rahmenlos |
| `scheme` | Farbe aus der Palette des SIMAI Framework |
| `layout` | Anordnung der Teile eines Blocks |
| `size` | Größe aus der gemeinsamen Skala des SIMAI Framework |
| `ratio` | Seitenverhältnis als Breite/Höhe, etwa `16/9` |
| `label` | Bezeichnung für Screenreader, die auf der Seite unsichtbar bleiben kann |
| `title` | Sichtbare Überschrift |
| `caption` | Beschriftung |
| `href`, `src` | Zieladresse eines Links bzw. Adresse einer Datei |
| `open` | Ob der Block anfangs geöffnet ist |
| `sync` | Gruppe gemeinsam umschaltbarer Blöcke |
| `tone` | Farbton des Hintergrunds |

`caption` und `sync` sind für neue Komponenten reserviert.

## Veraltete Parameternamen

Die Parameternamen folgen einem gemeinsamen Wortschatz. Alte Namen und Werte funktionieren vorerst weiter; die Darstellung bleibt gleich. Der Build gibt in einer Zeile die Anzahl der noch vorhandenen alten Namen an. Mit `docara validate page <address>` finden Sie für jede Stelle die Zeile, den alten Namen und seinen Ersatz (Code `MARKDOWN_PARAMETER_DEPRECATED`). Die alten Namen entfallen frühestens mit der nächsten Minor-Version.

| Komponente | Bisher | Jetzt |
| --- | --- | --- |
| [Badge](/de/components/inline/badge/), [Link-Schaltfläche](/de/components/inline/button/) | `type` | `variant` |
| [Aufklappbarer Block](/de/components/blocks/details/), [Schritte](/de/components/blocks/steps/) | `view` | `layout` |
| [Hero](/de/components/layout/hero/) | `variant` | `layout` |
| [Dateidownload](/de/components/images-and-files/download/) | `name`, `size` | `title`, `file_size` |
| [Eingebetteter Inhalt](/de/components/images-and-files/embed/) | `title` | `label` |
| [Zitat mit Quellenangabe](/de/authoring/markdown/) | `url` | `href` |
| Bild, [Abbildung](/de/components/images-and-files/figure/), [Medien](/de/components/images-and-files/media/), eingebetteter Inhalt | `ratio=16x9` | `ratio=16/9` |
| [Logos](/de/components/images-and-files/logos/) | `tone=normal` | `tone=default` |

Abbildungen, Medien und eingebettete Inhalte unterstützen jetzt dieselben Seitenverhältnisse: `1/1`, `4/3`, `3/2`, `16/9` und `21/9`.

## Wann bricht der Build ab?

Der Build erkennt unbekannte Komponenten und Parameter, unzulässige Kindblöcke oder Slots sowie Fehler bei Anzahl, Reihenfolge und Verschachtelungstiefe. Auch ein offener `:::`-Block, kollidierende Namensräume, abweichende Hashwerte, Pfade außerhalb des Projektordners über `..` oder Dateiverknüpfungen sowie ausführbare oder nicht zugelassene Pfade führen zum Abbruch. Die Prüfungen laufen vor der Verarbeitung von Vorlagen und gelten auch in der Vorschau.
