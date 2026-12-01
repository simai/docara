---
description: "Landingpage-Blöcke features, showcase, promo, columns und cta mit Live-Beispielen für Vorteile, Ergebnispräsentation, Handlungsaufforderungen und Spalten."
tags: [landing, landing-page, features, showcase, promo, columns, cta]
---

# Landingpage-Blöcke

Mit diesen Blöcken gestalten Sie Produktseiten. Die [Startseite](/de/) dieser Website kombiniert sie mit einem Hero-Bereich und ausklappbaren Fragen. Schreiben Sie normales Markdown zwischen `:::name` und `:::`. Der Inhalt bestimmt die Darstellung. SIMAI Framework steuert Breite, Abstände und Theme.

| Fluss | Einsatz |
| --- | --- |
| [`features`](#features-vorteilskarten) | Zwei bis sechs Karten mit Symbol oder Bild, Überschrift und kurzem Text |
| [`showcase`](#showcase-ergebnis-präsentieren) | Überschrift, Erläuterung, Aktion und großes Ergebnisbild |
| [`promo`](#promo-abschließende-handlungsaufforderung) | Abschließender Seitenblock mit einer Aktion |
| [`columns`](../columns/) | Zwei bis vier Spalten mit vorgegebenen Breitenanteilen |
| [`cta`](#cta-aktionsschaltfläche) | Eine hervorgehobene Link-Schaltfläche |

## Beispiel

:::example {label="Vorteilskarten"}
```markdown
:::features
- :icon[description]{size=2 container=square variant=tonal scheme=primary} **Markdown.** Seiten werden als einfacher Text verfasst.
- :icon[tune]{size=2 container=square variant=tonal scheme=primary} **JSON.** Schemas prüfen die Einstellungen.
- :icon[public]{size=2 container=square variant=tonal scheme=primary} **HTML.** Die fertige Website lässt sich ohne Server öffnen.
:::
```
:::

## Syntax

- Der Block beginnt ohne Einrückung mit der Zeile `:::name` und endet mit `:::`.
- Verschachteln Sie diese Blöcke weder ineinander noch in andere Docara-Blöcke. In `columns` können Sie normales Markdown schreiben.
- Verwenden Sie für Links und Bilder `https://` oder Pfade innerhalb der Website.
- Bei Verstößen bricht der Build mit einem Fehlercode wie `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` oder `MARKDOWN_CTA_LINK_REQUIRED` ab. Weitere Codes, Ursachen und Abhilfen finden Sie unter [Fehler in Seiten](/de/reference/errors/content/#features-logos-cta-showcase-promo-columns-surface).

Siehe [Hero-Bereich](../hero/) für die Einleitung und [Ausklappbarer Abschnitt](../../blocks/details/) für Fragen und Antworten. Die Seite [Aufbau der Startseite](/de/landing/) erklärt die vollständige Zusammenstellung.

### Features: Vorteilskarten

Der Block stellt eine Aufzählung als Kartenraster dar. Verwenden Sie zwei bis sechs Punkte mit je einem Absatz. Ein einleitendes Symbol `:icon[...]` oder Bild erscheint über dem Kartentext. Fett geschriebener Text am Anfang wird zum Kartentitel.

:::example {label="Karten mit Symbolen"}
```markdown
:::features
- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **Schnell.** Der Build erzeugt HTML, CSS und JavaScript.
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **Suche.** Der Index läuft ohne Server im Browser des Lesers.
- :icon[translate]{size=2 container=square variant=tonal scheme=primary} **Sprachen.** Jede Sprache hat ein eigenes Verzeichnis mit Markdown.
:::
```
:::

Ein Symbol an anderer Stelle bleibt ein Inline-Symbol. Sie können am Anfang auch ein Bild verwenden: `- ![](../../../assets/feature-layout.webp) **JSON.** Text.` Das Bild ist hier dekorativ und kann einen leeren Alternativtext haben.

:::example {label="Karten mit Bildern"}
```markdown
:::features
- ![](../../../assets/feature-content.webp) **Markdown.** Der Inhalt bleibt als lesbarer Quelltext erhalten.
- ![](../../../assets/feature-layout.webp) **JSON.** Einstellungen werden vererbt und anhand von Schemas geprüft.
- ![](../../../assets/feature-build.webp) **PHP.** Der Build benötigt kein Node.js.
:::
```
:::

### Showcase: Ergebnis präsentieren

Der Block zeigt das Ergebnis großformatig. Er enthält eine Überschrift der zweiten Ebene, einen oder zwei beschreibende Absätze, optional einen Aktionslink und als letzte Zeile ein Bild. Das informative Bild benötigt einen Alternativtext. Auf breiten Bildschirmen steht der Text daneben, auf schmalen darüber.

:::example {label="Ergebnispräsentation"}
```markdown
:::showcase
## Ergebnis vor der Veröffentlichung ansehen

Docara erstellt die Dokumentationsoberfläche aus Markdown, JSON und geprüften
Komponenten.

[Schnellstart öffnen](/de/start/quick-start/)

![Dokumentationsseite im hellen und dunklen Theme](../../../assets/showcase.webp)
:::
```
:::

### Promo: abschließende Handlungsaufforderung

Der abschließende Block enthält eine Überschrift zweiter Ebene, einen oder zwei Absätze und genau einen Aktionslink. In der letzten Zeile kann ein Bild folgen. Ein dezenter Hintergrund hebt den Block hervor. Auf der Startseite dieser Website führt der abschließende Promo-Block zum Schnellstart.

:::example {label="Abschließende Handlungsaufforderung"}
```markdown
:::promo
## Bauen Sie Ihre erste Website

Der Schnellstart führt vom leeren Verzeichnis bis zur fertigen Seite im Browser.

[Zum Schnellstart](/de/start/quick-start/)
:::
```
:::

:::example {label="Handlungsaufforderung mit Bild"}
```markdown
:::promo
## Eine Quelle für Website und Dokumentation

Markdown und JSON werden zu einer geprüften statischen Website.

[So funktioniert es](/de/start/component-model/)

![](../../../assets/promo.webp)
:::
```
:::

### Columns: Spalten

Spalten stellen zwei bis vier Bereiche mit festgelegten Breitenanteilen nebeneinander. Siehe [Spalten und Breiten](../columns/).

### CTA: Aktionsschaltfläche

Der Block hebt einen Link als Schaltfläche hervor. Er muss genau einen Link mit Text enthalten.

:::example {label="Aktionsschaltfläche"}
```markdown
:::cta
[Komponentenkatalog öffnen](/de/components/)
:::
```
:::

Verwenden Sie für mehrere Aktionen [Link-Schaltflächen](/de/components/inline/button/) in einem Absatz oder einen Showcase-Block mit Links.

## Barrierefreiheit

- Die Karten von `features` und die Spalten von `columns` folgen der Quellreihenfolge. Auf Smartphones erscheinen sie in derselben Reihenfolge untereinander.
- Das Bild in `showcase` vermittelt Inhalt und benötigt einen Alternativtext. Bilder in `features` und `promo` sind dekorativ. Ein leerer Alternativtext wie `![](…)` ist zulässig.
- Aktionslinks in `showcase`, `promo` und `cta` sind mit Tab und Enter bedienbar. Benennen Sie die Aktion, etwa „Zum Schnellstart“.
- Die Überschriften der Blöcke (`##` in `showcase` und `promo`, `###` in `columns`) gehören zur Seitenhierarchie. Halten Sie ihre Ebenen ein.

## Parameter

<!-- docara:component-parameters:start -->

### `:::cta`

Keine Parameter.

### `:::features`

Keine Parameter.

### `:::promo`

Keine Parameter.

### `:::showcase`

Keine Parameter.

<!-- docara:component-parameters:end -->

## Siehe auch

- [Hero-Bereich](../hero/)
- [Raster](../grid/) und [Karte](../card/) für individuelle Kartenraster
- [Link-Schaltfläche](../../inline/button/)
- [Aufbau der Startseite](/de/landing/)
