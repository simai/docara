---
description: "Karten, Raster, Hero-Bereiche und weitere Bausteine für Dokumentationsseiten und Landingpages."
---

# Layout

Karten, Raster, Hero-Bereiche und weitere Bausteine für Dokumentationsseiten und Landingpages.

| Komponente | Einsatz |
| --- | --- |
| [Karte](/de/components/layout/card/) | Kurzer, eigenständiger Block mit Überschrift |
| [Raster](/de/components/layout/grid/) | Mehrere Karten nebeneinander, auf dem Smartphone untereinander |
| [Spalten und Breiten](/de/components/layout/columns/) | Seitenbereiche mit vorgegebenen Breitenanteilen sowie Blöcke, die schmaler als die Inhaltsspalte sind |
| [Gestaltete Fläche](/de/components/layout/surface/) | Hintergrund über die gesamte Seitenbreite für einen Teil der Inhalte |
| [Hero-Bereich](/de/components/layout/hero/) | Einstieg einer Landingpage mit Überschrift, Beschreibung, Aktionen und Bild |
| [Hintergrundeffekte](/de/components/layout/effects/) | Animation hinter dem Hero-Text als Alternative zum Bild |
| [Landingpage-Blöcke](/de/components/layout/landing-blocks/) | Karten für Vorteile, Ergebnisvorschau, Spalten und Handlungsaufforderung |

## Den passenden Block wählen

Eine Landingpage beginnt mit einem Hero-Bereich aus Überschrift, Beschreibung, Aktionen und Bild oder Hintergrundeffekt. Darauf folgen Karten im Raster, Spalten und weitere Landingpage-Blöcke. Eine gestaltete Fläche hebt einen Bereich mit einem Hintergrund über die gesamte Breite hervor. Auf Smartphones wechseln die Layoutblöcke automatisch in eine Spalte.

## Abstand unter einem Block

Docara lässt unter jedem Block einen kleinen Abstand. Abschnittsüberschriften erhalten darüber zusätzlichen, größeren Abstand. Mit `space` legen Sie den Abstand unter einem Block auf der Framework-Skala von `0` bis `8` ausdrücklich fest. Standard ist `1`. Der Parameter gilt für alle Blöcke, etwa Hero-Bereiche, Raster, Spalten, Flächen und Hinweise.

Ist `space` gesetzt, gilt dieser Abstand auch vor einer folgenden Überschrift. Die Überschrift addiert keinen oberen Abstand. Ohne ausdrückliche Angabe bleibt der normale Abstand erhalten. So können Sie den Abstand am jeweils vorhergehenden Block festlegen.

```markdown
:::hero {layout=split padding=2xl space=6}
# Dokumentation aus Dateien

Automatischer Website-Build.
:::

## Vorteile

::::grid {columns=3 space=6}
:::card
#### Schnell

Build mit einem Befehl.
:::
::::
```

Für eine Landingpage eignet sich ein einheitlicher Abstand für alle Abschnitte, etwa `space=6`.
