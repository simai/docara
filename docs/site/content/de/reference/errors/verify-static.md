---
description: "Prüfkennzeichen von verify-static für defekte Links und Anker, doppelte IDs, Suche, Sprachen, Weiterleitungen und Build-Dateien mit Ursachen und Abhilfen."
---

# Prüfkennzeichen der statischen Ausgabe

`docara verify-static` prüft den fertigen Build und gibt einen JSON-Bericht aus. Für jedes Problem enthält die Liste `broken` einen Eintrag:

```json
{"page": "ru/start/index.html", "reference": "../guide/#setup", "target": "@missing-fragment:setup"}
```

- `page` bezeichnet die Seite mit dem Fehler oder bei einem Fehler im gesamten Build `@build`.
- `reference` enthält den Link auf der Seite oder ein mit `@` beginnendes Prüfkennzeichen.
- `target` enthält das Linkziel, ein Kennzeichen oder eine Erläuterung.

Ein Eintrag ohne `@`-Kennzeichen bezeichnet einen defekten Link. Die Datei unter `target` fehlt im Build. Korrigieren Sie den Link in der Markdown-Quelldatei und bauen Sie die Website neu. Siehe [Build-Ergebnis prüfen](/de/build/verify/).

Die meisten folgenden Kennzeichen weisen darauf hin, dass das Build-Verzeichnis nach `docara build` verändert oder mit einer anderen Docara-Version erzeugt wurde. Bauen Sie die Website mit derselben Version neu. Bearbeiten Sie die Dateien unter `build_*` nicht von Hand.

## Links und Anker

Diese Fehler lassen sich meist im Markdown korrigieren.

| Kennzeichen | Ursache und Abhilfe |
| --- | --- |
| `@missing-fragment` | Der Link verweist auf einen Anker `#...`, der auf der Seite fehlt. Sein Name steht nach dem Doppelpunkt. **Abhilfe:** Suchen Sie die tatsächliche `id` der Überschrift auf der gebauten Seite und korrigieren Sie den Link. Änderungen an der Überschrift ändern auch den Anker. |
| `@duplicate-html-id` | Zwei Elemente auf der Seite haben dieselbe `id`, meist wegen zweier identischer Überschriften. **Abhilfe:** Benennen Sie eine Überschrift um. |
| `@unsafe-fragment-encoding` | Der Anker ist falsch codiert. Die `%XX`-Sequenzen sind ungültig oder die Zeichen sind nicht UTF-8-codiert. **Abhilfe:** Schreiben Sie den Anker als normalen Text oder korrigieren Sie die Codierung. |
| `@unsafe-percent-encoding` | Der Linkpfad enthält ungültige `%XX`-Sequenzen. **Abhilfe:** Korrigieren Sie den Pfad. |
| `@unsafe-decoded-path-segment` | Der decodierte Pfad enthält `/`, `\` oder `..`. **Abhilfe:** Verwenden Sie einen gewöhnlichen Pfad ohne codierte Trennzeichen. |
| `@outside-root` | Der relative Link führt mit `../` über das Stammverzeichnis der Website hinaus. **Abhilfe:** Geben Sie einen Pfad ab dem Stamm der Website an, etwa `/abschnitt/seite/`. |
| `@outside-deployment-base` | Ein vom Stamm ausgehender Link `/...` führt über `base_url` hinaus. **Abhilfe:** Prüfen Sie `base_url` oder geben Sie einen Pfad innerhalb der Website an. |
| `@html-fragment-inventory` | Die Seite ließ sich zur Ermittlung ihrer `id`-Werte nicht parsen. **Abhilfe:** Bauen Sie die Website neu. Melden Sie den Fehler, falls er erneut auftritt. |
| `@unreadable` | Eine HTML-Datei des Builds ist nicht lesbar. **Abhilfe:** Prüfen Sie die Dateiberechtigungen und bauen Sie die Website neu. |

## Build-Inhalt

| Kennzeichen | Ursache und Abhilfe |
| --- | --- |
| `@unsafe-artifact-entry` | Der Build enthält einen symbolischen Link, einen Hardlink oder eine Sonderdatei. **Abhilfe:** Entfernen Sie solche Einträge aus `assets/` und den Inhalten und bauen Sie die Website neu. |
| `@build-receipts-in-output` | Das interne Verzeichnis `.docara/` liegt im veröffentlichten Verzeichnis. Es gehört neben den Build. **Abhilfe:** Bauen Sie die Website neu und lassen Sie `.docara/` beim Kopieren in das zu veröffentlichende Verzeichnis aus. |
| `@html-base-element` | Die Seite enthält ein `<base>`-Tag. **Abhilfe:** Entfernen Sie es. Docara erzeugt Links ohne `<base>`. |
| `@page-build-identity` | Die internen Seitenmerkmale wie Sprache und Dokumentationsversion stimmen nicht mit dem Build-Plan überein. **Abhilfe:** Bauen Sie die gesamte Website neu. |
| `@resolved-page-plans` | Der Plan der gebauten Seiten fehlt oder ist beschädigt. **Abhilfe:** Bauen Sie die gesamte Website neu. |
| `@standalone-examples` | Die Dateien der isolierten Beispiele stimmen nicht mit der Build-Beschreibung überein. **Abhilfe:** Bauen Sie die gesamte Website neu. |
| `@discovery-files` | `sitemap.xml`, `robots.txt` oder `llms.txt` weichen vom erwarteten Inhalt ab oder ein Link aus `llms.txt` verweist auf eine fehlende Datei. **Abhilfe:** Bauen Sie die Website neu. Erzeugen Sie die von einem separaten Skript geschriebenen Dateien aus `discovery.llms_links` vor der Prüfung. |

## Suche, Sprachen und Weiterleitungen

| Kennzeichen | Ursache und Abhilfe |
| --- | --- |
| `@search-artifacts-missing` | Die Suche ist aktiv, aber in `_docara/` fehlen die Suchdateien. **Abhilfe:** Bauen Sie die Website neu. |
| `@search-artifacts-unexpected` | Die Suche ist deaktiviert, aber Suchdateien oder Links darauf sind noch vorhanden. **Abhilfe:** Bauen Sie die Website in einem leeren Verzeichnis neu. |
| `@search-index-contract` | Der Suchindex stimmt nicht mit den gebauten Seiten überein. **Abhilfe:** Bauen Sie die gesamte Website neu. |
| `@locale-route-contract` | Sprachübergreifende Weiterleitungen stimmen nicht mit `locale_routing` überein. **Abhilfe:** Bauen Sie die gesamte Website neu. |
| `@redirect-contract` | Die Weiterleitungsseiten stimmen nicht mit `redirects.json` überein. **Abhilfe:** Bauen Sie die gesamte Website neu. |

## SIMAI Framework und Komponentenkatalog

| Kennzeichen | Ursache und Abhilfe |
| --- | --- |
| `@framework-asset-projection`, `@framework-shell-asset`, `@vendor-asset-selection` | Die Dateien von SIMAI Framework in `_docara/` entsprechen nicht dem festgeschriebenen Stand in `simai-framework.lock.json`. **Abhilfe:** Bauen Sie die Website neu. Ändern Sie die Dateien in `_docara/` nicht von Hand. |
| `@framework-shell-stylesheet`, `@site-theme-stylesheet` | Die Gestaltungs- oder Theme-Stylesheets der Website wurden nach dem Build verändert. **Abhilfe:** Bauen Sie die Website neu. |
| `@framework-preload-order`, `@framework-preload-contract` | Die Reihenfolge der vorab geladenen Dateien von SIMAI Framework auf der Seite weicht von der erwarteten ab. **Abhilfe:** Bauen Sie die Website neu. |
| `@component-catalog-contract`, `@component-index-contract`, `@public-registry-schema-projections` | Der Komponentenkatalog oder die Schema-Referenz der Website stimmt nicht mit dem Docara-Paket überein. **Abhilfe:** Bauen Sie die Website mit der im Projekt installierten Docara-Version neu. |

## Fehlercode anstelle eines Prüfkennzeichens

| Code | Ursache und Abhilfe |
| --- | --- |
| `PREVIEW_BUILD_PURPOSE_FORBIDDEN` | Geprüft wird ein Vorschauverzeichnis anstelle der Ausgabe für die Veröffentlichung. **Abhilfe:** Bauen Sie die Website mit `docara build production` und prüfen Sie `build_production`. |
