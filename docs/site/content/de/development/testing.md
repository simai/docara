---
description: "Änderungen an Docara testen: passende Tests vor der Übergabe ausführen und die gebaute Dokumentation prüfen."
---

# Tests

Prüfen Sie vor der Übergabe zunächst gezielt die Änderung und anschließend das gesamte Repository.

## Websites bauen

Diese Tests erfassen Markdown-Parser, Menü, Inhaltsverzeichnis, Komponentenkatalog und Website-Build:

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableConfigurationTest.php \
  tests/Unit/PortableDocumentOutlineBuilderTest.php \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/PortableNavigationBuilderTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/Unit/FrameworkComponentRuntimeTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/DocumentationContractTest.php \
  tests/Unit/DocumentationExamplesTest.php \
  tests/PortableSiteBuilderTest.php \
  tests/PortableInitCommandTest.php \
  tests/PortableDocumentationSiteTest.php
```

## Gesamtes Repository

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
composer validate --strict --no-check-publish
git diff --check
```

Die generierten Referenzen haben eigene Prüfbefehle mit `--check`:

```bash
php scripts/capture-component-source-metadata.php --check
php scripts/capture-component-parameters.php --check
php scripts/capture-lang-reference.php --check
php scripts/capture-diagnostic-code-coverage.php --check
php scripts/capture-icon-names.php --check
```

Prüfen Sie außerdem die JSON-Verarbeitung, das Anlegen und Bauen eines neuen Projekts, identische Ergebnisse aus zwei Builds sowie die Links in Quelltext und Ausgabe. Stellen Sie sicher, dass keine beweglichen Versionsangaben wie `main` oder `latest` verwendet werden. Prüfen Sie Dokumentation und Landingpage im Browser, jeweils im hellen und dunklen Farbschema und auf breiten und schmalen Bildschirmen.

Führen Sie lange Testsuiten nacheinander aus. Einige ältere Tests verwenden denselben temporären Ordner.

## Dokumentation

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../scripts/verify-page-weight.php build_production --config=page-weight.json
php ../../docara serve production --host=localhost --port=8000 --no-build
```

Für die gebaute Dokumentation gilt:

- Auf jeder redaktionell erstellten Seite gibt es eine H1.
- Jeder öffentlichen Adresse entspricht genau eine Markdown-Datei. Ohne eine solche Datei entsteht keine Seite.
- Alle lokalen Links führen zu vorhandenen Zielen.
- In jedem Datensatz des Build-Nachweises steht `main_source=pagebuilder_document_ir`. Vollständiger Build und Einzelbuild erzeugen dasselbe HTML.

Der maschinenlesbare Komponentenkatalog ist ein abgeleitetes Build-Ergebnis. Er erzeugt keine öffentlichen Seiten.

### Seitengröße und Ladeverhalten

Der Nachweis `build_production.docara/performance.json` zeigt je Seite, welche Styles, Schriften und Skripte sofort geladen werden, wie viele Anfragen entstehen, wie groß die Dateien sind und welche gemeinsamen Dateien den größten Anteil haben. `verify-static` berechnet die Angaben neu und meldet veraltete Größen und Hashwerte. Die Grenzwerte prüft `verify-page-weight.php` (siehe [Seitengröße](/de/build/verify/#übertragungsgröße-der-seiten)). Legen Sie sie anhand von Messwerten für Ihr Projekt fest. Für Referenz, Landingpage und einfache Website sind unterschiedliche Grenzen sinnvoll.

### Orientierung beim Lesen

Prüfen Sie auch die Fehlerfälle: Gliederungstiefe 1 oder 7, doppelte HTML-IDs, einen Link auf eine fehlende Sprungmarke und eine falsch kodierte Adresse. Prüfen Sie im Browser das rechte Inhaltsverzeichnis auf breiten Bildschirmen, das aufklappbare Inhaltsverzeichnis auf Tablet und Smartphone, gewöhnliche Links, eine sichtbare Fokusmarkierung sowie „Zurück“ und „Weiter“ ohne horizontales Scrollen.

## Siehe auch

- [Einstieg in die Entwicklung](/de/development/getting-started/)
- [Architektur](/de/development/architecture/)
- [Build prüfen](/de/build/verify/)
