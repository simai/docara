---
description: "Eine Karte mit Titel und Text für kurze Erläuterungen, Auswahlmöglichkeiten und kleine Linkgruppen gestalten."
---

# Karte

Eine Karte fasst eine Überschrift und den dazugehörigen Inhalt auf einer eigenen Fläche zusammen. Verwenden Sie sie für kurze Erläuterungen, Optionen oder kleine Linkgruppen. Mehrere Karten lassen sich in einem [Raster](../grid/) anordnen.

## Beispiel

:::example {label="Karte"}
```markdown
:::card
### Portables Projekt

Markdown und JSON lassen sich zusammen mit dem Code speichern und in Git prüfen.
:::
```
:::

## Syntax

```markdown
:::card
### Aussagekräftige Überschrift

Kurzer zusammengehöriger Inhalt.
:::
```

- Beginnen Sie die Karte mit einer Überschrift, die ihren Inhalt benennt.
- Der Inhalt besteht aus normalem Markdown. Docara-Blöcke (`:::`) können hier nicht verschachtelt werden.

## Varianten

### Darstellung

`variant=plain` entfernt Rahmen, Hintergrund und Innenabstände. Dadurch fügt sich die Karte in eine andere Fläche ein, etwa in einen Abschnitt oder ein Raster mit gemeinsamem Hintergrund.

:::example {label="Darstellung der Karte"}
```markdown
:::card
### Mit Gestaltung

Hintergrund, Rahmen und Innenabstände.
:::

:::card {variant=plain}
### Ohne Gestaltung

Nur der Inhalt, ohne eigene Fläche.
:::
```
:::

### Verlinkte Karte

Besteht die Überschrift aus einem einzigen Link, ist die ganze Karte anklickbar. Die Überschrift bleibt in Textfarbe und ohne Unterstreichung. Beim Überfahren wird der Rahmen hervorgehoben und die Überschrift unterstrichen. Ein Symbol können Sie in einer eigenen Zeile über der Überschrift platzieren.

:::example
```markdown
:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [Suche ohne Server](/de/settings/search/)

Der Index entsteht beim Build und läuft im Browser des Lesers.
:::
```
:::

## Barrierefreiheit

- Eine Karte ist ein semantischer Bereich (`section`) mit eigener Überschrift. Screenreader können sie wie einen Seitenabschnitt ansteuern.
- Wählen Sie die Überschriftenebene passend zur Seite, etwa `###` für eine Karte in einem `##`-Abschnitt.
- Die Überschrift ist der einzige Link der verlinkten Karte. Screenreader lesen den Titel als Linknamen vor.
- Lange Artikel sind ohne umgebende Karte leichter zu lesen. Verwenden Sie Karten für abgeschlossene Inhalte.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `variant` | `default`, `plain` | `default` | Darstellung: `default` mit Rahmen und Hintergrund, `plain` ohne beides. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Raster](../grid/) für mehrere Karten nebeneinander
- [Gestaltete Fläche](../surface/) als gemeinsamer Hintergrund für mehrere Blöcke
- [Landingpage-Blöcke](../landing-blocks/) für Karten mit Vorteilen
