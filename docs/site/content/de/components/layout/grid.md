---
description: "Blöcke in mehreren responsiven Spalten anordnen, die auf dem Smartphone untereinander erscheinen."
---

# Raster

Ein Raster verteilt eigenständige Blöcke, meist [Karten](../card/), auf mehrere Spalten. Maßgeblich ist seine eigene Breite. Unter 44rem erscheint eine Spalte, bis 60rem zwei, darüber die gewählte Anzahl. Dadurch bleiben Karten auch zwischen Seitenmenü und Inhaltsverzeichnis gut lesbar.

## Beispiel

:::example {label="Raster"}
```markdown
::::grid {columns=3 gap=2}
:::card
#### Markdown

Lesbares Quellformat.
:::
:::card
#### JSON

Prüfbare Einstellungen.
:::
:::card
#### HTML

Statische Ausgabe.
:::
::::
```
:::

## Syntax

```markdown
::::grid {columns=3}
:::card
#### Erster Block

Inhalt.
:::
:::card
#### Zweiter Block

Inhalt.
:::
::::
```

- Das Raster umschließt andere Blöcke. Verwenden Sie dafür einen Doppelpunkt mehr, etwa `::::grid` um `:::card`.
- Im Raster stehen Docara-Blöcke, meist Karten. Ihre Anzahl ist unabhängig von der Spaltenzahl. Weitere Blöcke rücken in die nächste Zeile.

## Varianten

### Spalten

`columns` gibt die Spaltenzahl für breite Ansichten an, von eins bis vier.

:::example {label="Zwei Spalten"}
```markdown
::::grid {columns=2 gap=2}
:::card
#### Inhalt

Erster eigenständiger Block.
:::
:::card
#### Komposition

Zweiter eigenständiger Block.
:::
::::
```
:::

### Abstand

`gap` bestimmt den Zwischenraum anhand der Framework-Abstandsskala von `0` bis `8`. Verwenden Sie innerhalb einer Gruppe dieselbe Stufe.

:::example {label="Abstand 4"}
```markdown
::::grid {columns=2 gap=4}
:::card
#### Mehr Platz

Größerer Abstand zwischen den Karten.
:::
:::card
#### Freiraum

Geeignet für größere Blöcke.
:::
::::
```
:::

### So viele Spalten wie möglich

`min` bestimmt die Mindestbreite einer Kachel in rem: `20`, `24` oder `32`. Jede Reihe enthält so viele Kacheln, wie Platz haben. Der verbleibende Raum wird gleichmäßig verteilt. Verwenden Sie `min` anstelle von `columns`.

:::example {label="Kacheln mit einer Mindestbreite von 20rem"}
```markdown
::::grid {min=20 gap=2}
:::card
#### Tabelle

Zeilen und Spalten, Sortierung.
:::
:::card
#### Board

Spalten nach Status.
:::
:::card
#### Feed

Einträge untereinander.
:::
::::
```
:::

## Barrierefreiheit

- Das Raster bestimmt nur die Anordnung. Leser und Screenreader folgen den Blöcken in Quellreihenfolge von links nach rechts und von oben nach unten.
- Behalten Sie die inhaltliche Reihenfolge bei. Auf dem Smartphone stehen die Blöcke genau in dieser Folge untereinander.
- Überschriften und Bedeutung ergeben sich aus den enthaltenen Blöcken.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `columns` | `1`, `2`, `3`, `4` | `3` | Spaltenzahl bei ausreichender Rasterbreite. Unter 44rem hat das Raster eine Spalte, bis 60rem zwei. Ausschlaggebend ist seine eigene Breite. |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | Abstand zwischen Zellen auf der Framework-Abstandsskala von `0` bis `8`. |
| `min` | `20`, `24`, `32` | — | Mindestbreite der Kacheln in rem. Es werden so viele Kacheln nebeneinander angeordnet, wie Platz haben. Verwenden Sie diese Option anstelle von `columns`. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Karte](../card/)
- [Spalten und Breiten](../columns/) für nebeneinanderstehende Seitenbereiche mit festen Anteilen
- [Landingpage-Blöcke](../landing-blocks/) für fertige Vorteilsraster
- [Komponentenmodell](/de/start/component-model/) zur Verschachtelung von Blöcken
