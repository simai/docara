---
description: "Verzeichnisse und Dateien als Baum mit sichtbarer Hierarchie und einklappbaren Verzeichnissen darstellen."
---

# Dateibaum

Ein Dateibaum zeigt die Hierarchie der Verzeichnisse und Dateien. Verwenden Sie ihn, wenn Leser den Speicherort einer Datei und ihren Kontext verstehen sollen.

## Beispiel

:::example {label="Dateibaum"}
```markdown
:::tree
- content
  - ru
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
:::

## Syntax

```markdown
:::tree
- Verzeichnis
  - untergeordnete Datei
- Datei
:::
```

- Der Block enthält genau eine nicht nummerierte Markdown-Liste. Zwei Leerzeichen Einrückung ergeben die nächste Ebene.
- Ein Eintrag mit Unterliste wird zum Verzeichnis, ein Eintrag ohne Unterliste zur Datei. In den Beschriftungen ist Inline-Code zulässig, etwa `` `index.md` ``.

Der Block verwendet die Baumkomponente von SIMAI Framework (`sf-tree`).

## Varianten

### Verzeichnisse einklappen

Verzeichnisse lassen sich standardmäßig einklappen. Mit `interactive=false` bleibt der Baum als verschachtelte Liste vollständig geöffnet und ist nicht anklickbar. Vor jedem Namen steht ein Ordner- oder Dateisymbol. Die nächste Ebene beginnt direkt unter dem Namen des übergeordneten Eintrags.

:::example {label="Statischer Dateibaum"}
```markdown
:::tree {interactive=false}
- content
  - index.md
- docara.json
:::
```
:::

## Zustände

### Geöffnete Verzeichnisse

Beim Laden sind alle Verzeichnisse geöffnet. Die Struktur ist daher auch ohne Skripte sichtbar. Eingeklappte Verzeichnisse erhalten ein geschlossenes Ordnersymbol.

## Barrierefreiheit

- Der Baum hat die Rolle `tree`. Tab setzt den Fokus auf den Baum. Die Pfeiltasten nach oben und unten wechseln die Zeile, rechts öffnet ein Verzeichnis und links schließt es. Pos1 und Ende wählen die erste bzw. letzte Zeile.
- Auch ein Klick auf das Verzeichnissymbol klappt den Ordner ein.
- Der statische Baum ist eine verschachtelte Liste ohne Tastaturfokus. Screenreader erkennen die Listenebenen.
- Ein Dateibaum erklärt die Struktur. Für die Navigation zwischen Seiten dient das Seitenmenü.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `interactive` | `true`, `false` | `true` | Verzeichnisse lassen sich mit Maus und Tastatur einklappen. Bei `false` bleibt der Baum vollständig geöffnet. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Projektdateien](/de/start/project-files/) mit der Verzeichnisstruktur eines Docara-Projekts
- [Listen und Zitate](/de/authoring/markdown/#listen-und-zitate)
- [Code](../../code-and-data/code/)
