---
description: "Ergänzende Erläuterungen lassen sich in einem ausklappbaren Abschnitt unterbringen, damit die eigentliche Anleitung kurz bleibt."
---

# Ausklappbarer Abschnitt

Ein ausklappbarer Abschnitt zeigt zusätzliche Informationen, sobald ihn der Leser öffnet. Er eignet sich für Details und häufige Fragen. Die eigentliche Anleitung bleibt sichtbar.

## Beispiel

:::example {label="Ausklappbarer Abschnitt"}
```markdown
:::details
## Was geschieht nach dem Build?

Docara erstellt eine statische Website, die ohne serverseitige Laufzeitumgebung funktioniert.
:::
```
:::

## Syntax

```markdown
:::details
## Kurze Frage

Antwort oder Erläuterung: Absätze, Listen, Code.
:::
```

- Die erste Zeile im Block ist eine Überschrift der Ebene `##`, `###` oder `####`. Sie wird zur Schaltflächenbeschriftung und erscheint nicht im Inhaltsverzeichnis.
- Auf die Überschrift muss mindestens ein Inhaltselement folgen. Ohne Überschrift oder Inhalt bricht der Build ab.

Der Block verwendet das Akkordeon von SIMAI Framework (`sf-accordion`).

## Varianten

### Darstellung

`layout` bestimmt das Aussehen des Blocks. Seine Funktion bleibt gleich.

:::example {label="Darstellung des Blocks"}
```markdown
:::details
## Mit dünnem Rahmen

Die Standarddarstellung eignet sich für die meisten Fälle.
:::

:::details {layout=surface}
## Mit Hintergrund

Für einen eigenständigen Block, der besonders auffallen soll.
:::

:::details {layout=lines}
## Zwischen Trennlinien

Für mehrere aufeinanderfolgende Fragen.
:::

:::details {layout=lines}
## Noch eine Frage

Die Linien trennen benachbarte Blöcke.
:::
```
:::

## Zustände

### Von Anfang an geöffnet

Der Block ist zunächst geschlossen. Mit `open=true` öffnet er sich beim Laden der Seite. Verwenden Sie dies für ergänzende Erläuterungen, die sofort sichtbar sein sollen.

:::example {label="Geöffneter Block"}
```markdown
:::details {open=true}
## Anfangs geöffnet

Der Inhalt ist sofort sichtbar, und lässt sich bei Bedarf einklappen.
:::
```
:::

## Barrierefreiheit

- Die Beschriftung ist eine Schaltfläche. Mit Tab erhält sie den Fokus. Enter oder die Leertaste öffnen bzw. schließen den Block.
- Die Schaltfläche ist mit dem Inhalt verknüpft und meldet an Screenreader, ob der Block geöffnet oder geschlossen ist (`aria-expanded`).
- Die Seitensuche des Browsers findet auch Text in geschlossenen Abschnitten und klappt diese automatisch auf.
- Lassen Sie Pflichtschritte, Fehler und Warnungen außerhalb des Blocks sichtbar, damit jeder Leser sie sieht.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `open` | `true`, `false` | `false` | Öffnet den Block beim Laden der Seite. |
| `layout` | `outline`, `surface`, `lines` | `outline` | Darstellung: `outline` mit dünnem Rahmen, `surface` mit Hintergrund, `lines` zwischen Trennlinien. Der alte Name `view` wird mit einer Warnung akzeptiert. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Rückverweise](../backlinks/) für eine Liste der verweisenden Seiten
- [Hinweis](../alert/) für Inhalte, die jederzeit sichtbar sein müssen
- [Registerkarten](../tabs/) für gleichwertige Varianten
