---
description: Eine Docara-Website für einen Portalpfad erstellen und als Release-Archiv mit Prüfsumme und Paketnachweis bereitstellen.
---

# Build für ein Portal

Ein Portal wie `https://portal.example.com/` bündelt mehrere Produkte auf einer Website. Jedes Produkt erhält einen eigenen Pfad, etwa `/de/acme/docs/`. Das Portal verwaltet die Startseite, den Sprachpräfix und die Hostingdateien. Der Abschnitt `portal` in der `docara.json` konfiguriert den Build für diesen Pfad. Der Befehl `portal-artifact` erzeugt drei Release-Dateien, die das Portal herunterladen, prüfen und an den vorgesehenen Pfaden bereitstellen kann.

## Konfiguration

Legen Sie für den Portal-Build eine eigene Websitekonfiguration an. Sie enthält genau eine Sprache, den Portalpfad als `base_url`, die vollständige Adresse als `site_url` und den Abschnitt `portal`.

```json
{
  "default_locale": "de",
  "locales": {
    "de": {
      "label": "Deutsch",
      "direction": "ltr",
      "content_root": "content/de",
      "public_prefix": "",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "default_unprefixed",
    "root": "default_locale",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": false
  },
  "base_url": "/de/acme/docs/",
  "site_url": "https://portal.example.com/de/acme/docs/",
  "portal": {
    "product": "acme-docs",
    "home_url": "https://portal.example.com/de/",
    "home_label": "portal.example.com"
  }
}
```

| Schlüssel | Pflicht | Bedeutung |
|---|---|---|
| `portal.product` | Ja | Produktkennung im Portalregister. Zulässig sind lateinische Kleinbuchstaben, Ziffern und Bindestriche. Das erste Zeichen muss ein Buchstabe sein. Die Kennung wird in den Namen der Release-Dateien verwendet. |
| `portal.home_url` | Ja | Absolute `https`-Adresse der Portalstartseite. Die Kopfzeile jeder Seite verweist darauf. |
| `portal.home_label` | Nein | Linktext für die Portalstartseite, höchstens 80 Zeichen. Standardmäßig wird der Hostname aus `home_url` verwendet. |

Der Build bricht in folgenden Fällen mit einem Fehlercode ab:

- `site_url` fehlt (`PORTAL_SITE_URL_REQUIRED`).
- Mehrere Sprachen sind konfiguriert (`PORTAL_SINGLE_LOCALE_REQUIRED`). Für jede Sprache ist ein separater Build unter ihrem Portalpfad erforderlich.
- `locale_routing.strategy` hat einen anderen Wert als `default_unprefixed` (`PORTAL_UNPREFIXED_ROUTING_REQUIRED`). Der Portalpfad enthält den Sprachpräfix bereits. Die Seiten innerhalb des Builds brauchen daher keinen zusätzlichen Präfix.

Ohne den Abschnitt `portal` wird die Website wie gewohnt erstellt.

## Besonderheiten des Portal-Builds

- Die kanonische Adresse (`canonical`) jeder Seite besteht aus `site_url` und der Seitenroute.
- Die Kopfzeile beginnt mit einem Link zu `portal.home_url` und trägt das Attribut `data-portal-shell="header"`. Die Fußzeile trägt `data-portal-shell="footer"`. An diesen Attributen erkennt das Portal, ob die gemeinsame Seitenstruktur verwendet wird.
- `llms.txt` wird mitgeliefert und verweist über Portaladressen auf die Seiten und auf `_docara/page-metadata.json`. Die Dateien `sitemap.xml` und `robots.txt` erzeugt das Portal selbst.
- Würden Inhalte oder Assets eine Datei namens `CNAME`, `.nojekyll`, `robots.txt`, `sitemap.xml` oder `404.html` im Stammverzeichnis des Builds veröffentlichen, bricht der Build mit `PORTAL_FILE_COLLISION` ab.
- Fehlende Adressen beantwortet das Portal. Eine eigene [404-Seite](/de/build/hosting/#404-seite) als `404.html` wird daher nicht erzeugt. Bei `"not_found": {"enabled": true}` bricht der Portal-Build mit `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` ab. Eine Quelldatei `404.md` erscheint als reguläre Seite unter `404/`.
- Interne Links mit Sprachpräfix werden relativ zum Portalpfad aufgelöst. Beispielsweise führt `[Schnellstart](/de/start/quick-start/)` im Build für `/de/acme/docs/` zu `/de/acme/docs/start/quick-start/`. Dasselbe gilt für einen Link ab der Websitewurzel wie `/start/`.
- Suchindex, Assets, Medien und eingebettete Beispiele liegen innerhalb des Builds und sind unter `base_url` erreichbar.

Erstellen und prüfen Sie den Portal-Build mit denselben Befehlen wie andere Builds:

```bash
php vendor/bin/docara build portal
php vendor/bin/docara verify-static build_portal
```

Bei Portal-Builds prüft `verify-static` die Datei `llms.txt` und kontrolliert, dass keine vom Portal verwalteten Dateien enthalten sind. Entsprechende Fehler tragen `reference: "@discovery-files"`.

## Release-Paket erstellen

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

Der Befehl liest `build_<environment>` (standardmäßig `build_production`) und den Abschnitt `portal` aus der `docara.json`. Er schreibt die folgenden Dateien nach `--output` (standardmäßig `build_<environment>.portal/`):

| Datei | Inhalt |
|---|---|
| `<product>-<version>-portal.tar.gz` | Fertiger Build mit `index.html` im Stammverzeichnis des Archivs. |
| `<product>-<version>-portal.tar.gz.sha256` | SHA-256-Prüfsumme des Archivs im Format von `sha256sum`. |
| `<product>-<version>-portal-receipt.json` | Paketnachweis im Format `simai.io.portal-artifact`, Version 1. |

Für `<version>` wird der Wert von `--product-version` verwendet. Fehlt er, verwendet Docara den Wert von `--release` ohne führendes `v`.

```bash
php vendor/bin/docara portal-artifact portal \
  --release=v1.2.0 \
  --repository=acme/docs \
  --commit="$(git rev-parse HEAD)" \
  --output=portal-out
```

Ein Beispiel für den Paketnachweis:

```json
{
    "schema": "simai.io.portal-artifact",
    "version": 1,
    "product": "acme-docs",
    "release": "v1.2.0",
    "repository": "acme/docs",
    "commit": "<40 hex>",
    "locale": "de",
    "base_path": "/de/acme/docs/",
    "archive": "acme-docs-1.2.0-portal.tar.gz",
    "sha256": "<64 hex>",
    "files": 1706,
    "framework_pair": "ui-<12 hex>",
    "docara_version": "3.6.0"
}
```

`files` gibt die Anzahl der Dateien im Archiv an, `framework_pair` das von den Seiten geladene SIMAI-Framework-Versionspaar und `docara_version` die Version von Docara, mit der das Paket erstellt wurde.

Vor dem Schreiben prüft der Befehl den Build. Er bricht mit `PORTAL_PAGE_INVALID`, `PORTAL_FILE_COLLISION`, `PORTAL_INDEX_MISSING` oder `PORTAL_BUILD_LINK` ab, wenn eine der folgenden Bedingungen zutrifft:

- Der Build enthält einen symbolischen Link oder eine vom Portal verwaltete Datei.
- Im Stammverzeichnis fehlt `index.html`.
- Einer Seite fehlen das zur Build-Sprache passende `<html lang>`, ein nicht leerer `<title>`, eine Beschreibung oder der Link zur Portalstartseite.
- Die kanonische Adresse einer Seite liegt außerhalb von `site_url`.
- Die Seiten laden unterschiedliche Framework-Versionspaare.

Fehlt `description` in den Front-Matter-Metadaten, verwendet Docara den ersten Absatz als Beschreibung. Hat die Seite keinen Absatz, ergänzen Sie `description` in den Metadaten. Weiterleitungsseiten benötigen keine Beschreibung. Ihre kanonische Adresse zeigt auf ein Ziel innerhalb von `base_url`.

## Reproduzierbare Archive

Docara schreibt das Archiv so, dass derselbe Build dieselben Bytes ergibt:

- Die tar-Einträge sind nach Pfad sortiert. Verzeichnisse stehen vor ihrem Inhalt.
- Jeder Eintrag hat den Änderungszeitpunkt 0 und gehört `root` (0:0). Dateien haben die Berechtigungen `0644`, Verzeichnisse `0755`.
- Der gzip-Header enthält keinen Dateinamen, den Zeitstempel 0 und keine Angabe zum Betriebssystem.

Die komprimierten Bytes hängen von der zlib-Implementierung ab. Vergleichen Sie daher Archive, die auf derselben Plattform erstellt wurden. Erzeugen Sie das maßgebliche Archiv an einer festen Stelle, etwa in der CI Ihres Projekts. Das Portal übernimmt seine SHA-256-Prüfsumme aus dem Paketnachweis.

Die Dokumentation von Docara selbst wird seit Version 3.5.0 ausschließlich auf GitHub Pages veröffentlicht. Der Release-Workflow von Docara erzeugt dafür kein Portalarchiv mehr und hängt auch keines an das Release an. Projekte können den Abschnitt `portal` und den Befehl `portal-artifact` weiterhin verwenden.

Prüfen Sie das Archiv nach dem Herunterladen:

```bash
sha256sum -c acme-docs-1.2.0-portal.tar.gz.sha256
jq -r .sha256 acme-docs-1.2.0-portal-receipt.json
```

Die beiden Prüfsummen müssen übereinstimmen.
