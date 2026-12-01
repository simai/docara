---
description: "Den Docara-Quellcode vorbereiten, passende Prüfungen ausführen und die Dokumentation bauen."
---

# Einstieg in die Entwicklung

Diese Anleitung richtet sich an Entwickler, die den Docara-Generator selbst ändern. Für eine gewöhnliche Dokumentationswebsite genügt der [Schnellstart](/de/start/quick-start/).

## Arbeitskopie vorbereiten

1. Laden Sie das Repository und wechseln Sie in sein Stammverzeichnis.
2. Prüfen Sie, dass Sie PHP ab Version 8.2 verwenden.
3. Installieren Sie die in der Lockdatei festgeschriebenen Abhängigkeiten.

```bash
composer install
composer validate --strict --no-check-publish
```

Die Build-Prüfungen benötigen Node.js ab Version 20. Die Arbeitskopie enthält bereits die festgelegte Distribution des SIMAI Framework. Liegt Node.js außerhalb von `PATH`, setzen Sie `DOCARA_NODE_BINARY`. Mit der optionalen Variable `DOCARA_SIMAI_UI_ROOT` können Sie eine andere Distribution angeben, die dieselbe Recipe-Spezifikation umsetzt. Eine separate Installation von npm-Abhängigkeiten für die Website entfällt.

## Gezielte Prüfungen ausführen

Wählen Sie zunächst die Tests für den Vertrag aus, den Sie ändern. Für portables Markdown, Komponenten und statische Ausgabe:

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/PortableSiteBuilderTest.php
```

Führen Sie danach die gesamte Testsuite sequenziell aus:

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
git diff --check
```

## Dokumentation bauen

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../docara serve production --host=localhost --port=8000 --no-build
```

Öffnen Sie die Website über HTTP und prüfen Sie den geänderten Ablauf mit der Tastatur, bei 1440, 768 und 390 px Breite sowie im hellen und dunklen Farbschema. Beenden Sie die Vorschau mit `Strg+C`.

## Änderung zur Abnahme vorbereiten

- Halten Sie die Korrektur getrennt von Release, Veröffentlichung und Änderungen im zuständigen Framework-Repository.
- Ergänzen Sie Positiv- und Negativtests, bevor Sie den Freigabestatus anheben.
- Richten Sie das kanonische JSON nicht nach der bereits erzeugten HTML-Ausgabe aus.
- Prüfen Sie die Reproduzierbarkeit mit zwei Builds aus sauberem Zustand.
- Geben Sie bei der Übergabe den genauen Commit-SHA und den Umfang des geprüften Ergebnisses an.

Ein bestandener Einzeltest genügt weder als Freigabe für den Produktionsbetrieb oder die Veröffentlichung noch als Nachweis für alle Komponenten.
