---
description: "Docara erzeugt Navigationspfad, Inhaltsverzeichnis und Links zu benachbarten Seiten aus der Projektstruktur und den Überschriften des Artikels."
tags: [navigationspfad, inhaltsverzeichnis, toc, sprungmarken, seitennavigation]
---

# Orientierung beim Lesen

Wo befinde ich mich, was steht auf dieser Seite und wo geht es weiter? Docara beantwortet diese Fragen automatisch anhand der Markdown-Projektstruktur und der Überschriften des Artikels.

## Was auf der Seite erscheint

Die Voreinstellung `docs` verwendet folgende Werte:

| Feld | Standard | Wirkung |
| --- | --- | --- |
| `reading.breadcrumbs` | `true` | Zeigt den Pfad von der Startseite zur aktuellen Seite |
| `reading.toc` | `true` | Zeigt ein Inhaltsverzeichnis aus den Artikelüberschriften |
| `reading.mobile_toc` | `"auto"` | Steuert die mobile Schaltfläche für das Inhaltsverzeichnis: `auto`, `always` oder `never` |
| `reading.toc_depth` | `3` | Berücksichtigt Überschriften ab H2 bis zur angegebenen Ebene (2–6) |
| `reading.previous_next` | `true` | Zeigt benachbarte Seiten in der Reihenfolge des Seitenbaums |

Das Inhaltsverzeichnis nutzt die Komponente `sf-contents` des SIMAI Framework. Auf breiten Bildschirmen erscheint es als rechte Spalte, die den aktuellen Abschnitt hervorhebt. Unter 1152 px zeigt der Modus `auto` oberhalb des Artikels eine Schaltfläche mit dem aktuellen Abschnitt. Ein Klick öffnet die Liste. Sie erscheint erst ab vier Einträgen oder einer untergeordneten Überschrift der Ebenen H3 bis H6. Bei kurzen, flachen Seiten bleibt der Platz für den Text frei.

„Zurück“ und „Weiter“ unter dem Artikel sind die zwei Karten der Komponente `sf-pager` des SIMAI Framework.

`always` zeigt die mobile Schaltfläche, sobald das Verzeichnis Einträge hat. `never` blendet sie unabhängig von der Seitenlänge aus. Die feste Spalte auf großen Bildschirmen bleibt in beiden Fällen erhalten.

Bei mehr als drei Ebenen im Navigationspfad bleiben die Wurzel und die aktuelle Seite sichtbar. Mittlere Ebenen verbergen sich hinter einer Schaltfläche mit Auslassungspunkten, über die Sie den gesamten Pfad auf der Seite öffnen können. Vor dem Laden von JavaScript und bei deaktiviertem JavaScript steht der vollständige, serverseitig erzeugte Pfad bereit. Auf schmalen Bildschirmen lässt er sich in seinem Bereich scrollen.

Für das Einklappen nutzt Docara die Basiskomponente `breadcrumbs` des SIMAI Framework. Docara führt keine Kopie des Pfads und benötigt keine eigene Komponente. Navigationspfad, Abschnittsbaum und Seitenlinks beziehen ihre Ebenen aus derselben Quelle.

Die Voreinstellung `landing` blendet Navigationspfad, Inhaltsverzeichnis und Seitenlinks aus. Diese Elemente dienen dem Lesen einer Dokumentation.

## Einstellungen für Website und Abschnitt

Meist genügt es, die Lesehilfen einmal in `docara.json` zu aktivieren:

```json
{
  "schema": "docara.site.v1",
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Ein Abschnitt kann einzelne Felder ändern und die übrigen Werte erben:

```json
{
  "schema": "docara.section.v1",
  "reading": { "toc_depth": 4 }
}
```

## Einstellungen für eine Seite

Um alle Lesehilfen auszublenden und die Sprungmarken der Überschriften zu behalten, ergänzen Sie `<page>.page.json`:

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "breadcrumbs": false,
    "toc": false,
    "previous_next": false
  }
}
```

Docara weist den Überschriften weiterhin reproduzierbare `id`-Werte zu. Solange Text und Reihenfolge gleich bleiben, funktionieren Links auf einen Abschnitt auch bei ausgeblendetem Inhaltsverzeichnis. Beim Umbenennen einer Überschrift ändert sich die erzeugte Sprungmarke. Prüfen Sie dann eingehende Links.

## Wie Sprungmarken entstehen

Alle Überschriften von H1 bis H6 erhalten eine reproduzierbare Unicode-Sprungmarke. Docara wandelt den Text in Kleinbuchstaben um und ersetzt Leer- und Satzzeichen durch Bindestriche:

```text
## Installation und Einrichtung
→ #installation-und-einrichtung
```

Bei gleichlautenden Überschriften hängt Docara `-1`, `-2` usw. an. Eine Überschrift ohne Buchstaben oder Ziffern erhält den Grundnamen `section`. Im Inhaltsverzeichnis stehen nur Überschriften von H2 bis H6 innerhalb der festgelegten `toc_depth`. Die H1 bleibt der Seitentitel.

Verweisen Sie in Markdown mit einem gewöhnlichen lokalen Link auf den Abschnitt:

```markdown
[Zur Einrichtung](#installation-und-einrichtung)
```

Die Prüfung der statischen Ausgabe meldet Links mit fehlendem Zielabschnitt und Seiten mit doppelten HTML-IDs.

## Reihenfolge der Seiten

Navigationspfad und Seitenlinks verwenden denselben Seitenbaum:

1. Die Ordnerstruktur bestimmt die Verschachtelung.
2. `navigation.order` legt die Reihenfolge benachbarter Seiten fest.
3. Bei gleichem Wert entscheidet der stabile Quellpfad.
4. Seiten anderer Sprachen sowie Seiten mit der Voreinstellung `landing` werden als Nachbarn übersprungen.
5. Eine ausgeblendete Seite bleibt Teil des Pfads, dient aber nicht als Linkziel.

`navigation.hidden: true` blendet die Seite nur im globalen Menü aus. Hat eine ausgeblendete Seite sichtbare Unterseiten, erscheint der Zweig als Gruppe ohne irreführenden Link. Der Navigationspfad zeigt dank des gemeinsamen Seitenbaums den tatsächlichen Pfad an. Seitenlinks führen zu den nächsten sichtbaren Nachbarn.

Auf der Startseite entfällt ein Navigationspfad mit nur einem Eintrag. Eine Seite mit einer einzigen H1 zeigt kein leeres Inhaltsverzeichnis. Die H1 erhält trotzdem eine Sprungmarke.

## Wann Elemente ausgeblendet werden sollten

- Schalten Sie `toc` aus, wenn die Seite kurz ist und nur eine Überschrift besitzt.
- Wählen Sie `mobile_toc: "never"`, wenn auch lange Seiten keine mobile Inhaltsnavigation benötigen. Mit `"always"` bleibt der Schnellzugriff verfügbar.
- Verringern Sie `toc_depth`, wenn tiefe technische Unterabschnitte die rechte Spalte überfrachten.
- Deaktivieren Sie `previous_next` bei eigenständigen Referenzseiten ohne vorgegebene Lesereihenfolge.
- Deaktivieren Sie `breadcrumbs` nur, wenn der Standort bereits auf der Seite erkennbar ist. Der linke Seitenbaum bleibt zugänglich.

Nach Änderungen an `reading` für die Website oder einen Abschnitt ist ein vollständiger Build erforderlich. Im [Seitenplan nach dem Build](/de/reference/schemas/#seitenplan-nach-dem-build) sehen Sie die wirksamen Werte und ihre Herkunft.

## Siehe auch

- [Menü und Abschnitte](/de/authoring/navigation/) – Reihenfolge im Seitenbaum
- [Leseeinstellungen](/de/settings/reader-preferences/) – die Schaltflächen für Lesemodus und Inhaltsverzeichnis
- [Das Feld reading](/de/reference/section-and-page/)
