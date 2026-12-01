---
description: "Ansicht für Dokumentation oder Landingpage, Breite, Abstände, Scrollleisten und die fünf Layoutbereiche header, sidebar, main, outline und footer konfigurieren."
tags: [Layout, Bereiche, preset, Landingpage, Breite]
---

# Layoutbereiche

Das Layout bestimmt den Rahmen einer Seite: Ansicht, Rasterbreite, Scrollleisten und die Bereiche, aus denen sie aufgebaut ist. All das beschreiben Sie in JSON. Vor dem Rendern prüft Docara die Daten anhand eines Schemas.

## Zwei Seitenansichten

Ein Inhaltsformat unterstützt zwei Ansichten (`preset`):

| Ansicht | Einsatz | Was Leser sehen |
| --- | --- | --- |
| `docs` | Handbuch, Referenz oder Wissensdatenbank | Menü, Navigationspfad, Inhaltsverzeichnis und Links zu benachbarten Seiten |
| `landing` | Produktstartseite oder gezielter Einstieg | Inhalte ohne Dokumentationsmenü |

Beide Ansichten verwenden dasselbe Markdown, JSON, dieselbe Framework-Lockdatei und dieselben Sicherheitsregeln. Legen Sie die Ansicht mit `preset` in `docara.json`, `section.json` oder `<page>.page.json` fest.

## Beispiel für eine Dokumentationsseite

Erstellen Sie `content/guides/install.md` und daneben `content/guides/install.page.json`:

```json
{
  "schema": "docara.page.v1",
  "title": "Installation",
  "description": "Das Projekt von Grund auf installieren.",
  "preset": "docs",
  "layout": { "container": { "max": 6 } },
  "navigation": { "order": 20 },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Bauen Sie die Website. Prüfen Sie, ob die Seite im Menü erscheint, ihr Pfad aufgeklappt ist, der Navigationspfad zur Abschnittsübersicht führt und das Inhaltsverzeichnis die Überschriften H2 und H3 enthält.

## Beispiel für eine Landingpage

Erstellen Sie `content/landing.md` und die zugehörige JSON-Datei:

```json
{
  "schema": "docara.page.v1",
  "title": "Landingpage",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true },
  "search": { "enabled": false, "indexed": false }
}
```

Der Inhalt bleibt in Markdown. Den Aufbau bestimmen die Landingpage-Blöcke:

- [Hero](/de/components/layout/hero/) erzeugt einen Einstiegsbereich über die gesamte Breite.
- [Grid](/de/components/layout/grid/) und [Card](/de/components/layout/card/) bilden ohne eigene Spezialkomponente eine Reihe von Vorteilen ab.
- [Figure](/de/components/images-and-files/figure/) oder [Media](/de/components/images-and-files/media/) zeigen einen Produkt-Screenshot.
- [Logos](/de/components/images-and-files/logos/) stellt Beteiligte oder Kunden vor.
- Ein [Alert](/de/components/blocks/alert/) ohne Überschrift mit einer [Schaltfläche](/de/components/inline/button/) schließt die Seite mit einer klaren Handlungsmöglichkeit ab.

Gewöhnliche Überschriften, Text und Code bleiben im inneren Container. Nur die für volle Breite registrierten Blöcke nehmen den ganzen Landingpage-Bereich ein. Dafür benötigen Sie weder negative Außenabstände noch CSS-Klassen oder eigene Mediengrößen.

Fertige Blöcke für Vorteile, Ergebnispräsentation und Handlungsaufforderungen finden Sie unter [Landingpage-Blöcke](/de/components/layout/landing-blocks/). [Zur Startseite dieser Dokumentation](/de/).

## Beide Beispiele prüfen

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Öffnen Sie `/guides/install/` und `/landing/` über HTTP. Beenden Sie die Vorschau anschließend mit `Strg+C`.

## Breite, Abstände und Scrollleisten

```json
{"layout":{"key":"docara.docs","container":{"max":7},"scrollbar":{"preset":"overlay"},"content":{"gap":0}}}
```

- `layout.key` wählt ein registriertes Layout. Verfügbar ist derzeit `docara.docs`. Vorlagen-, Datei- oder Klassennamen sind in dieser Einstellung nicht vorgesehen.
- `layout.container.max` ist eine ganze Zahl von `1..8`. Docara erzeugt daraus die SIMAI-Framework-Klasse `max-container-N`. Die tatsächliche Breite stammt aus dem Systemtoken des Framework. Docara hält im eigenen CSS keine zweite Definition. `7` passt für die meisten Websites; kleinere Werte verengen das Raster, größere verbreitern es. Kopfzeile, Dokumentationsraster, Fußzeile und Innenbereiche breiter Landingpage-Blöcke richten sich an demselben Raster aus.
- `layout.content.gap` bestimmt den Abstand benachbarter Artikelblöcke auf der Framework-Skala `gap-0..gap-8`. Für gewöhnliche Dokumentation eignet sich `0`. Dann bleiben die Elemente im normalen Blockfluss; ihre vertikalen Außenabstände fallen nach den üblichen CSS-Regeln zusammen. Überschriften, Absätze und Listen behalten so ihre eigenen Abstände. Werte von `1..8` dienen dem gezielten Stapeln einzelner Blöcke, etwa auf Landingpages.
- `layout.scrollbar.preset` legt die Scrollleisten des linken Menüs und des Inhaltsverzeichnisses fest.

Beide verwenden die Komponente `sf-scrollbar` der festgeschriebenen SIMAI-Framework-Version.

| Modus | Verhalten |
| --- | --- |
| `overlay` | Standard. Die schmale Leiste belegt keinen Rasterplatz, erscheint beim Scrollen, verbreitert sich beim Überfahren mit dem Zeiger und verschwindet nach einer Pause. |
| `persistent` | Dieselbe kompakte Leiste bleibt sichtbar. |
| `standard` | Browser und Betriebssystem stellen ihre reguläre Scrollleiste dar. |
| `hidden` | Die Leiste ist unsichtbar. Der Inhalt lässt sich weiterhin scrollen. |

Ohne `layout.scrollbar` gilt `overlay`. Der Wert lässt sich im Abschnitt vererben oder für eine einzelne Seite ersetzen. Farbe, Breite, Hover-Verhalten, Ziehen, Ausblenden, Tastatursteuerung und die Richtung `ltr/rtl` steuert das Framework. Projekt-CSS überschreibt sie nicht.

Farbschema, Unschärfe und Rundung beschreibt [Markenauftritt und Design](/de/settings/branding-and-theme/#farbschema-dichte-unschärfe-und-rundung).

## Fünf Bereiche

Das Layout `docara.docs` umfasst fünf benannte Bereiche:

| Bereich | Standardinhalt | Erforderlich |
| --- | --- | :---: |
| `header` | Markenauftritt und Link zur Startseite | — |
| `sidebar` | Mehrstufiges Menü | — |
| `main` | Markdown-Inhalt der aktuellen Seite | ✓ |
| `outline` | Inhaltsverzeichnis mit Links zu den Überschriften H2 bis H6 | — |
| `footer` | Leer | — |

`sidebar` und `outline` erscheinen als semantische `aside`-Elemente. Der technische Name des rechten Bereichs ist `outline`, die Oberfläche nennt ihn „Inhaltsverzeichnis“. Einen eigenen Bereich namens `aside` gibt es nicht.

## Bereiche ein- und ausschalten

Um das linke Menü und das rechte Inhaltsverzeichnis auf einer einzelnen Seite auszublenden, ergänzen Sie die zugehörige JSON-Datei:

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "sidebar": { "enabled": false },
      "outline": { "enabled": false }
    }
  }
}
```

Kopfzeile und Hauptinhalt bleiben sichtbar. Die beiden `aside`-Elemente und die mobile Menüschaltfläche entfallen im HTML. [Zum Beispiel mit Ergebnis und Quelltext](/de/examples/regions-disabled/).

Die Einstellung kann auf drei Ebenen stehen:

- In `docara.json` gilt sie für die gesamte Website.
- In `section.json` gilt sie für den Abschnitt und alle seine Unterseiten.
- In `<page>.page.json` gilt sie für die benachbarte Markdown-Datei.

Eine spätere Ebene ändert nur ausdrücklich genannte Bereiche.

Die [Entwicklerbeispiele](/de/development/examples/) zeigen aktive Bereiche, fertige Zusammenstellungen der Seitenhülle, Vererbung, beide Seitenansichten und Smart-Komponenten. Ihre Ausgabe entsteht mit demselben Generator wie die übrige Website.

## Aufbau eines Bereichs

Die erweiterte Form folgt demselben Aufbau wie die kommerziellen SIMAI-Pakete:

```text
Page -> Region -> Section -> Block -> Smart
```

So ist beispielsweise die linke Standardnavigation beschrieben:

```json
{
  "layout": {
    "regions": {
      "sidebar": {
        "enabled": true,
        "sections": [
          {
            "id": "docs-navigation",
            "section": "docara.navigation"
          }
        ]
      }
    }
  }
}
```

Standardabschnitte enthalten nur eine stabile Instanz-ID und einen Verweis auf einen registrierten Abschnitt. Slots, Block `shell.smart`, Smart-Komponente, `maximum_depth` und Datenbindung stehen zentral in `resources/sections/docara.navigation.json`; die einzelnen Seiten übernehmen nur den Verweis.

| Bereich | Abschnitt | Smart-Komponente | Daten |
| --- | --- | --- | --- |
| `header` | `docara.header` | `docara.brand` | `docara.branding` |
| `sidebar` | `docara.navigation` | `docara.navigation` | `docara.navigation` |
| `outline` | `docara.outline` | `docara.toc` | `docara.outline` |

Ein Abschnitt ist eine registrierte Bauanleitung für einen Bereich. Eine Smart-Komponente ist ein eigenständiges Oberflächenelement mit Manifest, Parametern, Ansichten, Vorlagen, Ressourcen und Freigabestatus. Daher trägt der Kopfabschnitt den Namen `docara.header`, die Markenkomponente dagegen `docara.brand`. Entsprechend heißt der rechte Abschnitt `docara.outline`, seine Inhaltsverzeichnis-Komponente `docara.toc`.

Der Build weist andere Kombinationen für einen Standardabschnitt zurück.

## Eigene Bereiche zusammenstellen

Für eigene Inhalte verwenden Sie den registrierten Abschnitt `docara.shell`. Er akzeptiert stabile Block-IDs, geprüfte Hilfsklassen des SIMAI Framework und zwei Aufrufarten:

- `shell.element` – ein sicheres semantisches Element mit Text und bei `a` einer lokalen `href`.
- `shell.smart` – eine registrierte Smart-Komponente, deren Parameter gegen ihr Manifest geprüft werden. Liest sie Daten der Seitenhülle, muss `bind` aus der typisierten `BindingRegistry` stammen und zu den Möglichkeiten des Bereichs passen.

Eine minimale Fußzeile:

```json
{
  "layout": {
    "regions": {
      "footer": {
        "enabled": true,
        "sections": [
          {
            "id": "site-footer",
            "section": "docara.shell",
            "utilities": ["flex", "flex-col", "gap-1"],
            "blocks": [
              {
                "id": "copyright",
                "block": "shell.element",
                "slot": "content",
                "element": {
                  "tag": "p",
                  "text": "Docara – Dokumentation als Code.",
                  "utilities": ["m-0"]
                }
              }
            ]
          }
        ]
      }
    }
  }
}
```

Docara bestimmt den Abstand zu den Spaltenrändern. Links beginnt der Text bündig mit den Menüeinträgen, rechts bündig mit dem Inhaltsverzeichnis und mit Abstand zur Trennlinie. Die Fußzeile hat eine Trennlinie und oben und unten Platz. Hilfsklassen ordnen nur die Inhalte innerhalb des Elements an.

Sie wählen ein zulässiges Tag, Text, einen lokalen Link und Hilfsklassen aus der festgelegten Framework-Projektion. PHP, Blade, rohes HTML, Ereignishandler, JavaScript-URLs, frei formulierte Styles oder Klassen, Callbacks und Vorlagenpfade sind in dieser Konfiguration ausgeschlossen.

Die erlaubten Hilfsklassen stehen in `resources/framework/view-utilities.json`. Dazu gehören `bg-surface-page` für den Seitenhintergrund und die Kombination `border-bottom-1 border-bottom-solid` für eine untere Trennlinie. Die früheren Namen `surface-0`, `bg-surface-0` und `border-bottom` wurden aus dem Framework entfernt. Docara akzeptiert sie weiterhin, setzt die aktuellen Klassen ein und vermerkt die Ersetzung im Seitenplan (`deprecated_utilities`). In neuen Dateien verwenden Sie die aktuellen Framework-Namen.

Für die Navigation sind drei Ansichten registriert: `header`, `tree` und `compact`. Alle gehören zu `docara.navigation` und durchlaufen dasselbe Gateway. Beispielblock für einen kompatiblen Abschnitt:

```json
{
  "id": "navigation",
  "block": "shell.smart",
  "slot": "content",
  "smart": "docara.navigation",
  "view": "compact",
  "bind": "docara.navigation",
  "props": {"maximum_depth": 4}
}
```

Die Felder `items`, `label`, `expand_label`, `collapse_label` und `contains_current_label` kommen aus der Datenbindung. Sie werden nicht von Hand gesetzt.

Beispiele mit Quelltext:

- [Kopfzeile mit Markenauftritt](/de/examples/region-header/)
- [Seitenleiste mit zusätzlichem Block](/de/examples/region-sidebar/)
- [Randbereich mit Inhaltsverzeichnis und Hinweis](/de/examples/region-aside/)
- [Fußzeile aus sicheren Elementen](/de/examples/region-footer/)

### Versionsangabe des Komponentensets in der Fußzeile

Die Dokumentationswebsite eines Komponentensets wie SIMAI View nennt in der Fußzeile jeder Seite Name und Version des Sets, die benötigte Version des SIMAI Framework und die Lizenz. Hinzu kommen Links zum Quellcode und zum Versionsverlauf. Der Block `shell.set-passport` erstellt diese Zeile bei jedem Build aus der Set-Beschreibung `set.json` und dem in `simai-framework.lock.json` festgeschriebenen Paketnachweis. Wird das Set aktualisiert, ändern sich die Angaben automatisch.

```json
{
  "id": "set",
  "block": "shell.set-passport",
  "slot": "content",
  "package": "view",
  "history": "/de/guide/history/"
}
```

- `package` – Name des Sets in `package_projections` der Lockdatei. Das Paket muss ein Set sein und daher eine `set.json` enthalten.
- `history` – optionaler Link zum Versionsverlauf als Pfad ab Website-Wurzel.

Solange `set.json` keine Versionsnummer enthält, erscheint der kurze Build-Code des Pakets, etwa „SIMAI View, Build 4d70706“. Der Link zum Quellcode führt zum in der Set-Beschreibung genannten GitHub-Repository. Es ist der einzige externe Link, den Docara selbst in die Fußzeile einfügt. Der Block ist ausschließlich im Bereich `footer` zulässig. Die Texte kommen aus den Schlüsseln `set.*` in `lang.json` (siehe [Referenz zu lang.json](/de/reference/lang-json/)).

## Wie das Markup entsteht

Layout und Abschnitt verweisen auf registrierte, geprüfte View Trees:

```text
Layout View Tree -> Region
Section View Tree -> Slot -> Block -> Smart
```

Ein View Tree liegt unter `resources/views/*.json`. Zulässig sind bestimmte semantische Tags, sichere Attribute und die genaue Projektion der Framework-Hilfsklassen. Unbekannte Klassen oder Tags sowie doppelte Bereiche oder Slots stoppen den Build. Komplexe Darstellungselemente können Blade ausschließlich über das interne Verzeichnis von Docara verwenden. Autoren dürfen keine Blade-Pfade angeben.

## Welcher Bereich muss aktiv bleiben?

`main` ist für `docara.docs` erforderlich. Bei `layout.regions.main.enabled: false` bricht der Build mit `DECLARATIVE_REQUIRED_REGION_DISABLED` ab.

Benötigen Sie einen grundlegend anderen Rahmen, registrieren Sie ein weiteres Layout mit eigenem Vertrag.

## Vererbung und Herkunft der Werte

`sections` ist ein Array. Ein später gesetztes Array ersetzt das geerbte vollständig. Eine Änderung von `enabled` allein lässt die geerbte Abschnittsliste bestehen. IDs für Abschnitte und Blöcke müssen eindeutig sein und behalten die feste Reihenfolge im Array. Das [Beispiel mit drei Ebenen und Reset](/de/examples/composition-inheritance/) zeigt das Ergebnis der Kette `docara.json → section.json → page.page.json`.

Das Ergebnis und die Quelldatei finden Sie in:

```text
build_<environment>.docara/resolved-page-plans.json
```

Prüfen Sie `configuration.layout.regions` und die entsprechenden JSON Pointer in `provenance`, etwa `/layout/regions/sidebar/enabled`.

:::ui.alert
{"type":"info","title":"Layoutbereiche als Daten","supporting-text":"Der Compiler erhält den aufgelösten Layoutvertrag. Kopfzeile, Seitenleiste und Inhaltsverzeichnis sind nicht mehr fest im Compiler hinterlegt."}
:::

Welche Abschnitte, Slots und Blöcke zu einem Bereich passen, steht unter [Komposition der Oberfläche](/de/development/composition/). Unbekannte Bereiche, inkompatible Abschnitte oder Blöcke, unzulässige View-Tree-Hilfsklassen und unsichere Pfade werden vor dem Rendern abgewiesen.

## Siehe auch

- [Vererbung von Layoutbereichen](/de/settings/levels-and-inheritance/#layoutbereiche)
- [Smart-Komponenten](/de/development/smart-components/) – wie Kopfzeile, Menü und Inhaltsverzeichnis funktionieren
- [Beispiel für Kopfzeile, Menü und Inhaltsverzeichnis](/de/examples/regions-composed/)
