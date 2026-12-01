# Seiten schreiben

Die Projektdateien sind die maßgebliche Quelle für die Website. Markdown enthält den Text und die Struktur der Seiten. JSON-Dateien legen Einstellungen für die Website, einzelne Bereiche und Seiten fest. Beim Build erstellt Docara daraus HTML, den Suchindex und die Prüfprotokolle.

:::card
## Mit Markdown beginnen

Schreiben Sie den Inhalt zunächst in gewöhnlichem Markdown. Ergänzen Sie JSON für Layout und Navigation. Wenn Markdown allein nicht ausreicht, wählen Sie eine Komponente und übernehmen Sie den Aufruf von ihrer Referenzseite.

:::

## Vorgehen beim Schreiben

1. [Schreiben Sie eine Seite in Markdown](/de/authoring/markdown/). Verwenden Sie Überschriften, Listen, Links, Tabellen, Code und Seitenmetadaten.
2. [Ordnen Sie die Seiten im Menü an](/de/authoring/navigation/). Legen Sie Bereiche, Reihenfolge, ausgeblendete Seiten und das Hauptmenü fest.
3. Für mehrere Sprachfassungen richten Sie eine [mehrsprachige Website](/de/authoring/multilingual-site/) ein.
4. Wenn sich die Adresse einer Seite ändert, [richten Sie eine Weiterleitung ein](/de/authoring/redirects/).
5. Bei Bedarf können Sie [Seitenprofile](/de/authoring/page-profiles/) und die [Aktualität der Dokumentation](/de/authoring/documentation-tracking/) prüfen lassen.
6. Wenn Markdown nicht ausreicht, [wählen Sie eine Komponente](/de/components/).
7. Prüfen Sie die [Barrierefreiheit der Seiten](/de/authoring/accessibility/).
8. Passen Sie die Darstellung in den [Websiteeinstellungen](/de/settings/) an. [Erstellen und prüfen Sie anschließend den Build](/de/build/verify/).

## Änderungen in den Quelldateien vornehmen

Das Verzeichnis `build_*`, die Prüfprotokolle in `build_*.docara/` (darunter `resolved-page-plans.json` und `redirects.json`) sowie `_docara/component-catalog.json` entstehen bei jedem Build neu. Korrigieren Sie bei einem fehlerhaften Ergebnis die Markdown- oder JSON-Quelldatei und wiederholen Sie den Build.

## Dokumentation und Landingpages

Dokumentationsseiten (`docs`) und Landingpages (`landing`) verwenden dasselbe Inhaltsformat, dieselbe Version des SIMAI Framework und dieselben Sicherheitsregeln. Das Layout bestimmt, ob die Seite ein Menü und ein Inhaltsverzeichnis enthält oder als eigenständige Landingpage erscheint. Einzelheiten finden Sie unter [Layoutbereiche](/de/settings/layout-and-regions/).
