---
description: "Erstellen Sie die Website mit dem Befehl serve, öffnen Sie sie auf Ihrem Rechner und prüfen Sie die Darstellung im Browser."
---

# Lokale Vorschau

Mit `serve` erstellen Sie die Website für die gewählte Umgebung und starten anschließend den integrierten PHP-Webserver.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Liegt der fertige Build bereits vor, starten Sie die Vorschau mit `--no-build`:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000 --no-build
```

Wenn Sie ServBay oder einen anderen lokalen Webserver verwenden, legen Sie `build_local` oder `build_production` als Dokumentenstamm fest. Der Server soll die fertigen Dateien ausliefern. Das Verzeichnis mit den Markdown- und JSON-Quelldateien eignet sich dafür nicht.

Öffnen Sie die Startseite und eine untergeordnete Seite direkt über ihre URL. Prüfen Sie das helle und dunkle Farbschema sowie die Netzwerk- und Konsolenausgabe der Browser-Entwicklertools.

Prüfen Sie auf einer Seite mit mehreren H2- und H3-Überschriften zusätzlich:

- Auf dem Desktop bleibt das Inhaltsverzeichnis rechts sichtbar. Navigationspfad und Links zur vorherigen und nächsten Seite führen zu den erwarteten Zielen.
- Bei einer Ansichtsbreite bis 1152 px lässt sich das Inhaltsverzeichnis über dem Artikel mit dem nativen HTML-Element `details` aufklappen.
- Bei einer Ansichtsbreite bis 704 px stehen die Links zur vorherigen und nächsten Seite untereinander. Die Seite lässt sich ohne horizontales Scrollen lesen.
- Beim Navigieren mit der Tabulatortaste ist der Fokus deutlich sichtbar. Die Eingabetaste öffnet Links. Ein Link mit `#fragment` bringt die zugehörige Überschrift in den sichtbaren Bereich.
- Navigationspfad, Inhaltsverzeichnis und Seitennavigation bleiben bei hellem und dunklem Farbschema kontrastreich.

## Siehe auch

- [Build prüfen](/de/build/verify/)
- [Website erstellen](/de/build/php-only/)
- [Befehl serve](/de/reference/cli/)
