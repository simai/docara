---
description: "Binden Sie Ausschnitte einer Projektdatei anhand von Zeilennummern, benannten Bereichen oder Markierungen ein. So bleibt der Code auf der Seite mit der Quelldatei synchron."
---

# Code aus einer Datei

Der Block bindet einen Ausschnitt einer Projektdatei ein, ohne den Code ins Markdown zu kopieren. Der Build liest die Datei bei jeder Ausführung. So zeigt die veröffentlichte Seite den aktuellen Stand des Quellcodes.

## Beispiel

:::example {label="Code aus einer Datei"}
```markdown
:::code {src="../../../../snippets/install.php" lines="1-8"}
:::
```
:::

## Syntax

```markdown
:::code {src="../../../../snippets/install.php" lines="1-8"}
:::
```

- Der Block bleibt leer. Der Code stammt aus der Datei in `src`. Der Pfad ist relativ zum Verzeichnis der Seite und muss innerhalb des Projekts bleiben.
- Sprache und Beschriftung werden aus dem Dateinamen abgeleitet. Mit `lang` und `title` können Sie sie angeben.
- Wählen Sie genau eine Methode für den Ausschnitt: `lines`, `region` oder die Kombination aus `start_after` und `end_before`. Bei mehreren Methoden bricht der Build mit `MARKDOWN_CODE_OPTIONS_CONFLICT` ab.
- `highlight`, `numbers`, `focus` und `layout` funktionieren wie im [normalen Codeblock](../code/).

## Varianten

### Dateizeilen

`lines` wählt eine Zeile wie `4` oder einen Bereich wie `4-12`. Die Zählung beginnt bei eins. Liegt das Ende außerhalb der Datei, wird bis zur letzten Dateizeile angezeigt.

### Benannter Bereich

Kennzeichnen Sie den Bereich in der Datei durch Kommentare in der jeweiligen Sprache, etwa `// #region build` und `// #endregion build`. Auch `# region build` und `<!-- #region build -->` sind möglich. Die Markierungszeilen erscheinen nicht im Ausschnitt.

:::example {label="Bereich build mit Zeilennummern der Datei"}
```markdown
:::code {src="../../../../snippets/site-builder.php" region=build dedent=true numbers highlight=3}
:::
```
:::

`numbers` zeigt die ursprünglichen Zeilennummern der Datei. So ist die Position im Quelltext erkennbar. `highlight` zählt ab Beginn des Ausschnitts. `dedent=true` entfernt die gemeinsame Einrückung der angezeigten Zeilen.

### Zwischen zwei Markierungen

Enthält die Datei keine benannten Bereiche, wählen Sie den Ausschnitt über Text in den angrenzenden Zeilen aus. Die Zeilen mit `start_after` und `end_before` gehören nicht zum Ausschnitt.

:::example {label="Zwischen zwei Markierungen"}
```markdown
:::code {src="../../../../snippets/site-builder.php" start_after="#region read" end_before="#endregion read"}
:::
```
:::

## Zustände

### Prüfung beim Build

Der Build prüft die Datei vorab und bricht in diesen Fällen ab:

- Der Pfad ist absolut oder führt aus dem Projektstamm heraus.
- Die Datei fehlt, ist ein Verzeichnis oder ein symbolischer Link.
- Die Datei ist größer als 1 MiB oder nicht UTF-8-codiert.
- Der Bereich in `lines` ist ungültig, das Ende liegt vor dem Anfang oder der Anfang hinter der letzten Dateizeile.
- Der mit `region` bezeichnete Bereich oder die Markierungstexte für `start_after` und `end_before` fehlen.

Fehlercodes und Abhilfen finden Sie unter [Code aus einer Datei](/de/reference/errors/content/#code-aus-einer-datei) in der Fehlerreferenz.

## Barrierefreiheit

- Der Block entspricht dem normalen Codeblock und bietet dieselben Schaltflächen zum Kopieren und Umbrechen sowie dieselben Änderungsmarkierungen.
- Standardmäßig steht über dem Block der Dateiname. Machen Sie bei einem Ausschnitt deutlich, welchen Teil der Datei er zeigt, etwa mit `title="install.php, Installation"`.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `src` (erforderlich) | Zeichenkette | — | Pfad der Projektdatei mit dem gewünschten Quelltext. |
| `lang` | Zeichenkette | `text` | Sprache für die Syntaxhervorhebung. |
| `lines` | Zeichenkette | — | Zeilenbereich der Datei, etwa `10-24`. |
| `title` | Zeichenkette | — | Beschriftung über dem Code. Standardmäßig erscheint der Dateiname. |
| `highlight` | Zeichenkette | — | Hervorzuhebende Zeilen als kommagetrennte Nummern und Bereiche. |
| `numbers` | Zeichenkette | `false` | Zeilennummern anzeigen. Geben Sie `true` oder die Nummer der ersten Zeile an. |
| `focus` | Zeichenkette | — | Zeilen im Fokus. Die übrigen erscheinen abgeschwächt. |
| `layout` | `default`, `terminal` | `default` | `terminal` gestaltet den Block als Terminalfenster. |
| `region` | Zeichenkette | — | Name des Bereichs, der mit den Kommentaren `#region` und `#endregion` markiert ist. |
| `start_after` | Zeichenkette | — | Markierung, nach deren Zeile der Ausschnitt beginnt. |
| `end_before` | Zeichenkette | — | Markierung, vor deren Zeile der Ausschnitt endet. |
| `dedent` | `true`, `false` | `false` | Gemeinsame Einrückung aller Zeilen im Ausschnitt entfernen. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Code](../code/)
- [Interaktives Beispiel](../../blocks/example/) für ein gemeinsam verwendetes Projektbeispiel
- [Projektdateien](/de/start/project-files/)
