# Eine bestehende Website migrieren

Docara konvertiert Websites aus anderen Generatoren nicht automatisch. Legen Sie ein neues Verzeichnis an, übertragen Sie die unterstützten Inhalte und stellen Sie die Veröffentlichung erst um, nachdem Sie beide Websites verglichen haben.

Wird das Projekt bereits mit Docara 2.x gebaut, können Sie im vorhandenen Verzeichnis arbeiten. Folgen Sie der Anleitung [Umstieg von 2.x auf 3.0](/de/build/update/#umstieg-von-2-x-auf-3-0).

## Vorgehen

1. Halten Sie die Ausgangsrevision fest, sichern Sie einen funktionierenden Build und erstellen Sie eine Liste der öffentlichen URLs.
2. Legen Sie mit `docara init` ein Projekt in einem leeren Verzeichnis an.
3. Übertragen Sie Markdown und projektspezifische Ressourcen. Erfassen Sie die Einstellungen in `docara.json`, `section.json` und `<page>.page.json`.
4. Tragen Sie die bisherigen öffentlichen URLs in `redirects.json` ein.
5. Führen Sie `build production` und anschließend `verify-static build_production` aus.
6. Vergleichen Sie über HTTP die Inhalte, Routen, Suche und Farbschemata sowie die Darstellung bei unterschiedlichen Bildschirmbreiten.
7. Sichern Sie das veröffentlichte Verzeichnis und testen Sie, wie Sie den vorherigen Stand wiederherstellen.

Code, Vorlagen und Frontend-Build des bisherigen Systems können Sie zurücklassen. Die neue Website verwendet die registrierten Komponenten und SIMAI Framework für ihre Oberfläche.

:::ui.alert
{"type":"info","variant":"default","title":"Inhalte gezielt übertragen","supporting-text":"Der Befehl init legt ein neues Projekt an. Die Inhalte aus dem bisherigen Verzeichnis übertragen Sie selbst.","closable":false,"aria-label":"Migration in einem neuen Verzeichnis"}

:::
