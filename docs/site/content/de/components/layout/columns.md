---
description: "Text und Blöcke in Spalten mit festen Breitenanteilen anordnen oder einen einzelnen Block schmaler als die Inhaltsspalte gestalten."
---

# Spalten und Breiten

Spalten setzen mehrere Teile einer Seite nebeneinander, etwa Text und Code oder Fragen und ergänzende Hinweise. Mit `:::container` lässt sich ein einzelner Block schmaler als die Inhaltsspalte gestalten, etwa für eine zentrierte Handlungsaufforderung.

Beide Blöcke richten sich nach ihrer eigenen Breite. Dasselbe Markup funktioniert in der Dokumentationsspalte zwischen Menü und Inhaltsverzeichnis, auf einer breiten Landingpage und innerhalb eines anderen Blocks.

## Beispiel

:::example {label="Spalten 1:2"}
```markdown
:::columns {ratio=1/2 gap=4 align=start}
### Version 1.10

Änderungen in diesem Release.

---

- Neue Spalte «Status»
- Der Eintrag öffnet sich neben der Liste
- Schneller bei großen Listen
:::
```
:::

## Syntax

```markdown
:::columns {ratio=2/1}
Erste Spalte: beliebiges Markdown.

---

Zweite Spalte.
:::
```

- Trennen Sie die Spalten durch eine eigene `---`-Zeile mit einer Leerzeile davor und danach.
- Der Block enthält zwei bis vier Spalten. Sie können Markdown, Karten, Hinweise, Schritte und ausklappbare Abschnitte verwenden. Der äußere Block benötigt einen Doppelpunkt mehr, etwa `::::columns` um `:::details`.
- Bei geringer Blockbreite stehen die Spalten in derselben Reihenfolge untereinander.

## Varianten

### Breitenanteile

`ratio` legt die relativen Breiten von links nach rechts fest. Bei `2/1` ist die linke Spalte doppelt so breit wie die rechte. `1/1/1` ergibt drei gleich breite Spalten. Geben Sie einen Anteil pro Spalte an. Ohne Angabe sind alle Spalten gleich breit.

:::example {label="Text und Anmerkung 3:1"}
```markdown
:::columns {ratio=3/1 align=center}
Standardbreite des Eintragsbereichs.

---

**52 Zeichen**
:::
```
:::

### Blöcke innerhalb von Spalten

Eine Spalte kann [ausklappbare Abschnitte](/de/components/blocks/details/), eine [Karte](/de/components/layout/card/), einen [Hinweis](/de/components/blocks/alert/), eine [Abbildung](/de/components/images-and-files/figure/) oder [Schritte](/de/components/blocks/steps/) enthalten. Der äußere Block benötigt dann einen zusätzlichen Doppelpunkt.

:::example {label="Fragen und Erläuterungen nebeneinander"}
```markdown
::::columns {ratio=2/1}
### Häufige Fragen

:::details {layout=lines}
### Ist Node.js auf dem Server erforderlich?

Nein, nur für den Build. Die fertige Website ist statisch.
:::

:::details {layout=lines}
### Lässt sich eine Landingpage erstellen?

Ja, das Preset `landing` blendet das Dokumentationsmenü aus.
:::

---

:::card
### Kurz gefasst

Docara 3, Lizenz Apache 2.0.
:::
::::
```
:::

### Wann Spalten umbrechen

`fold` legt fest, unter welcher Blockbreite die Spalten untereinander erscheinen: `sm` unter 32rem, `md` unter 44rem, `lg` unter 60rem, `none` nie. Ohne Angabe erfolgt der Umbruch bei zwei Spalten an `md` und bei drei oder vier an `lg`.

:::example {label="Drei Spalten, die nicht umbrechen"}
```markdown
:::columns {ratio=1/1/1 fold=none gap=1}
**Markdown**

---

**JSON**

---

**HTML**
:::
```
:::

### Abstand und Ausrichtung

`gap` bestimmt den Spaltenabstand auf der Framework-Skala von `0` bis `8`. Standard ist `2`. `align` legt die vertikale Ausrichtung fest: `start` oben, `center` mittig, `end` unten und `stretch` über die gesamte Zeilenhöhe.

## Blockbreite

`:::container` begrenzt einen Block innerhalb der Inhaltsspalte. `width` legt den Breitenanteil fest: `1/4`, `1/3`, `1/2`, `2/3`, `3/4` oder `full`. `align` positioniert den Block mit `start`, `center` oder `end`. Zentrierbar sind `1/3`, `1/2` und `2/3`. Unter 44rem nimmt der Block die ganze Spaltenbreite ein.

:::example {label="Halbe Breite, mittig"}
```markdown
:::container {width=1/2 align=center}
**Beginnen Sie mit einem Befehl.** Den Rest erledigt Docara automatisch.
:::
```
:::

:::example {label="Zwei Drittel am Zeilenanfang"}
```markdown
:::container {width=2/3}
Beschriftung oder Anmerkung zum Abschnitt, die nur einen Teil der Breite einnehmen soll.
:::
```
:::

Zeichenbasierte Breiten (`width=44`, `width=64`) werden verfügbar, sobald SIMAI Framework entsprechende Textbreitenstufen veröffentlicht.

## Barrierefreiheit

- Spalten und Breiten steuern nur die Anordnung. Leser und Screenreader folgen den Spalten in Quellreihenfolge von links nach rechts.
- Behalten Sie die inhaltliche Reihenfolge bei. Auf schmalen Bildschirmen stehen die Teile in genau dieser Reihenfolge untereinander.
- Eine Überschrift in der Spalte ist eine reguläre Seitenüberschrift. Halten Sie die Überschriftenhierarchie ein.

## Parameter

<!-- docara:component-parameters:start -->

### `:::columns`

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `ratio` | `1/1`, `2/1`, `1/2`, `3/1`, `1/3`, `3/2`, `2/3`, `1/1/1`, `2/1/1`, `1/2/1`, `1/1/2`, `1/1/1/1` | — | Relative Breiten der Spalten von links nach rechts. Bei `2/1` ist die linke doppelt so breit wie die rechte. Geben Sie einen Anteil pro Spalte an. Ohne Angabe sind die Spalten gleich breit. Auf dem Smartphone stehen sie untereinander. |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | Spaltenabstand auf der Framework-Abstandsskala von `0` bis `8`. |
| `fold` | `sm`, `md`, `lg`, `none` | — | Schwelle für den Umbruch bezogen auf die Blockbreite: `sm` unter 32rem, `md` unter 44rem, `lg` unter 60rem, `none` nie. Ohne Angabe brechen zwei Spalten bei `md` um, drei oder vier bei `lg`. |
| `align` | `start`, `center`, `end`, `stretch` | — | Vertikale Ausrichtung: `start` oben, `center` mittig, `end` unten und `stretch` auf die gesamte Zeilenhöhe gestreckt. |

### `:::container`

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `width` (erforderlich) | `1/4`, `1/3`, `1/2`, `2/3`, `3/4`, `full` | — | Breite als Anteil der Inhaltsspalte: `1/4`, `1/3`, `1/2`, `2/3`, `3/4` oder `full` für die gesamte Breite. Unter 44rem verwendet der Block die ganze Spalte. |
| `align` | `start`, `center`, `end` | `start` | Position: `start` am Zeilenanfang, `center` mittig (für `1/3`, `1/2` oder `2/3`) oder `end` am Zeilenende. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Raster](../grid/) für gleichartige Karten nebeneinander
- [Layout](../../layout/) zum Abstand unter dem Block mit `space`
- [Landingpage-Blöcke](../landing-blocks/)
