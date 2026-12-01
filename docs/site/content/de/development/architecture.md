---
description: "Aufbau des Docara-Pakets, Schritte eines Builds und die Quelldateien, aus denen Website und Nachweise entstehen."
---

# Architektur

Das Paket `simai/docara` umfasst Kommandozeile, JSON-Schemas, Vererbung von Einstellungen, Übersetzung von Markdown in HTML, Anbindung des SIMAI Framework, Projektvorlagen und statischen Build.

Docara erkennt einen Projektordner an der Datei `docara.json` mit dem Schema `docara.site.v1`.

## Ablauf eines Builds

:::steps
1. Docara lädt und prüft die Einstellungen von Website, Abschnitt und Seite sowie die Framework-Lockdatei.
2. Es löst für jede Seite die Vererbung auf und ermittelt die Herkunft der Werte.
3. Es übersetzt Markdown und Smart-Aufrufe einmalig in eine typisierte Darstellung im Arbeitsspeicher, den `DocumentIr`.
4. Aus den geprüften Einstellungen erstellt es Seite, Bereiche, Abschnitte und Blöcke. Es übergibt diese Struktur als Recipe an den Standard-Builder des SIMAI Framework. Aus dem geprüften Composition Document gewinnt es die Eingabe für den PHP-Renderer.
5. Es erstellt die Routen und den kanonischen Seitenbaum.
6. Aus demselben Baum leitet es sichtbares Menü, Navigationspfad und Links zur vorherigen und nächsten Seite ab.
7. Docara rendert den Inhalt über das gemeinsame Komponentenverzeichnis und den gemeinsamen Einstiegspunkt für Smart-Komponenten. Für Layoutbereiche verwendet es registrierte Vorlagen und unveränderliche Ansichtsmodelle.
8. Aus den Ergebnissen des PageBuilder erzeugt es Index, Menü, Navigationspfade, Inhaltsverzeichnisse, Nachbarseiten, Suche und den maschinenlesbaren Komponentenkatalog.
9. Mit der registrierten Ausgabevorlage erstellt es eine vorläufige Fassung des vollständigen Dokuments und übergibt sie an den gemeinsamen Framework Asset Planner.
10. Das vorhandene Loader-Verzeichnis liefert die benötigten CSS-, JavaScript- und Erstanzeige-Abhängigkeiten. Docara baut das Dokument mit diesem Plan erneut auf und prüft, dass der Plan für das endgültige HTML stabil bleibt.
11. Es schreibt HTML, CSS mit Inhaltshash im Dateinamen, Framework-Nachweise je Seite, Suchindex und die übrigen Pläne.
12. Erst wenn alle Schritte erfolgreich waren, ersetzt es das vorhandene `build_*` in einer Transaktion.

:::

## Menü und Inhaltsverzeichnis

Der kanonische Seitenbaum enthält auch ausgeblendete Seiten. Das Menü lässt sie aus, behält aber ihre sichtbaren Unterzweige bei. Navigationspfade und Nachbarseiten stammen aus demselben Baum. Menü, Pfadanzeige und Seitenreihenfolge bleiben damit konsistent.

Grundlage für das Inhaltsverzeichnis ist das sichere Markdown-HTML vor dem Einsetzen der Smart-Komponenten. Jede Überschrift von H1 bis H6 erhält eine eindeutige `id`. Die Komponente `docara.toc` zeigt Überschriften von H2 bis H6 innerhalb der festgelegten `reading.toc_depth`. `outline` ist der feste Name des rechten Layoutbereichs in der Konfiguration.

## Quellen und abgeleitete Ergebnisse

- Unter `resources/component-catalog/native`, `typed`, `smart` und `requirements` liegen die Einträge der zuständigen Teams zu den Komponentenfunktionen.
- Die genaue Version in der Framework-Lockdatei und die Manifeste legen fest, welche Smart-Komponenten zugelassen sind.
- `EffectiveComponentCatalogBuilder` erstellt daraus einen prüfbaren Katalog.
- Komponentenseiten werden in Markdown geschrieben. Ihre Liste entsteht aus den Metadaten der PageBuilder-Ergebnisse ohne separaten Seitengenerator.
- `_docara/component-catalog.json`, HTML und der Diagnosenachweis sind abgeleitete Ergebnisse.

Der technische Komponenteneintrag enthält eine dauerhafte Kennung, einen Vertrag und einen Status. Der Text jeder Seite steht je Sprache in einer Markdown-Datei. Wiederkehrende Oberflächentexte stehen in der jeweiligen `lang.json`, etwa `content/de/lang.json`. Testvorlagen des Pakets und Daten anderer Sprachen sind keine Quellen für diesen Seitentext.

## Das Seitendokument

Alle Seiten durchlaufen denselben PageBuilder und den gemeinsamen Composition-Recipe-Builder des SIMAI Framework. Der typisierte `DocumentIr` beschreibt das eingelesene Markdown. Das Composition Document beschreibt die fertig aufgebaute Seite mit ihren Bereichen, Abschnitten und Blöcken. Der Layout-Builder nimmt ausschließlich das typisierte PageBuilder-Ergebnis entgegen. Weder rohes HTML noch eine anderweitig generierte Seite kann diesen Schritt umgehen.

Quelldaten sind Dateien. Datenbank, Bearbeitung im Browser, Rollen und redaktionelle Freigaben gehören nicht zu Docara.

`resources/publisher/templates/page.php` bildet nur die äußere HTML-Dokumentvorlage. Die Elemente der Seitenhülle liegen in registrierten Vorlagen unter `resources/publisher/components`. Vorlagen, Beschreibungen, CSS und JavaScript der Docara-Smart-Komponenten stehen unter `resources/smart`. `resources/portable` enthält das gemeinsame Raster der Seitenhülle und das Verhalten des Gesamtdokuments. Der Builder selbst enthält weder HTML und CSS noch Browsercode.

## Voraussetzungen für den Build

Der Build benötigt PHP ab 8.2 und Node.js ab 20. Docara bringt die festgelegte Distribution des SIMAI Framework samt Composition-Recipe-Laufzeitumgebung mit. Node.js führt den gemeinsamen Recipe-Resolver einmal pro Build aus. Ein eigenes Frontend-Projekt ist nicht erforderlich. Die fertige Website ist statisch und lässt sich ohne PHP oder Node.js veröffentlichen.

Ist `node` nicht in `PATH`, geben Sie den Pfad an:

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

Mit der optionalen Variable `DOCARA_SIMAI_UI_ROOT` (oder `SIMAI_UI_ROOT`) können Sie auf eine andere Framework-Distribution mit derselben Recipe-Spezifikation verweisen. Ein regulärer Build benötigt die Variable nicht.

Für jede Seite erfasst der Build-Bericht die Fingerabdrücke von Recipe und fertigem Dokument. Schlägt die Prüfung fehl, bleibt die vorherige Ausgabe erhalten. [Zwei Seitenvarianten](/de/development/examples/) zeigen ein explizites Recipe, das die Kopfzeile anhand einer Einstellung auswählt. Für gewöhnliche Seiten erstellt Docara das Recipe automatisch.
