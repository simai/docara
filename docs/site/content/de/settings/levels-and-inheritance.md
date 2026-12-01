---
description: "Wie Docara Einstellungen für Website, Abschnitt und Seite zusammenführt, wie Vererbung und Zurücksetzen funktionieren und woher ein Wert stammt."
tags: [einstellungen, konfiguration, vererbung, zurücksetzen, docara-json, section-json, page-json]
---

# Website, Abschnitt und Seite

Docara liest Einstellungen auf drei Ebenen aus JSON-Dateien:

| Ebene | Datei | Geltungsbereich |
| --- | --- | --- |
| Website | `docara.json` | Alle Seiten |
| Abschnitt | `section.json` | Der Ordner und alle darin enthaltenen Seiten |
| Seite | `<page>.page.json` | Eine Markdown-Seite |

Jede Datei enthält das Feld `schema`. Das optionale Feld `version` hat, wenn vorhanden, den Wert `1` und bezeichnet das Dateiformat. Ein unbekanntes Feld, ein falscher Typ, ein leerer Konfigurationszweig für die Gestaltung oder ein unsicherer Pfad stoppt den Build. Die Referenzen zu [docara.json](/de/reference/docara-json/) und [section.json und page.json](/de/reference/section-and-page/) beschreiben die einzelnen Felder.

## Was lässt sich auf welcher Ebene festlegen?

| Feld | Website | Abschnitt | Seite |
| --- | :---: | :---: | :---: |
| `preset`, `title`, `locale` | ✓ | ✓ | ✓ |
| `branding`, `layout`, `settings`, `examples`, `code` | ✓ | ✓ | ✓ |
| `navigation`, `header_navigation`, `search`, `reading` | ✓ | ✓ | ✓ |
| `reader_preferences` | ✓ | — | — |
| `framework_lock`, `content_root`, `base_url`, `site_url`, `default_locale`, `locales`, `locale_routing`, `translation_tracking`, `documentation_tracking` | ✓ | — | — |
| `documentation_version`, `redirects_file`, `page_transforms`, `not_found`, `discovery`, `portal`, `theme`, `effects`, `smart` | ✓ | — | — |
| `description`, `slug` | — | — | ✓ |

`section.json` gilt für die benachbarte Übersichtsseite und alle Unterseiten des Ordners. Framework-Lockdatei, Inhaltsstamm, Basisadresse, Sprachverzeichnis, Dokumentationsversion, Weiterleitungen und Projektnamensraum bleiben der Website vorbehalten. Braucht ein Zweig keine eigenen Einstellungen, entfällt die Datei.

Auch die Seitendatei ist optional: `install.md` lässt sich ohne `install.page.json` bauen und erbt dabei die Einstellungen der Website und der übergeordneten Abschnitte. Der Text bleibt in `<route>.md`. Für `title`, `description`, `tags`, `draft` und `translation_key` bieten sich die [Markdown-Metadaten](/de/authoring/markdown/#seitenmetadaten) an. Die Seitendatei steuert `slug`, Ansicht, Menü, Layout und weitere Darstellungsoptionen. Nach dem Umbenennen einer Seite benötigen Sie einen vollständigen Build und eine [Weiterleitung](/de/authoring/redirects/) von der bisherigen Adresse.

## Eingebaute Werte und Projektvorlage

Docara beginnt mit folgenden eingebauten Werten:

| Feld | Eingebauter Wert |
| --- | --- |
| `content_root` | `"content"` |
| `layout.key` | `"docara.docs"` |
| `layout.container.max` | `7` |
| `layout.content.gap` | `0` |
| `layout.scrollbar.preset` | `"overlay"` |
| `layout.regions.header.enabled` | `true` |
| `layout.regions.sidebar.enabled` | `true` |
| `layout.regions.main.enabled` | `true` |
| `layout.regions.outline.enabled` | `true` |
| `layout.regions.footer.enabled` | `false` |
| `search.enabled` | `false` |
| `search.indexed` | `true` |
| `reading.breadcrumbs` | `true` |
| `reading.toc` | `true` |
| `reading.mobile_toc` | `"auto"` |
| `reading.toc_depth` | `3` |
| `reading.previous_next` | `true` |
| `examples.fullscreen` | `true` |
| `examples.wrap` | `true` |
| `code.wrap` | `true` |

Die Vorlage von `init` setzt anschließend eigene Werte in `docara.json`: Ansicht `docs`, Sprache, `base_url` für die Website-Wurzel, Markenauftritt, Containerstufe `7`, Systemfarbschema, Dokumentationsversion, Weiterleitungsdatei, aktive Suche und Leseeinstellungen mit Farbschema-Auswahl. Diese Vorgaben sind in der Projektdatei sichtbar und lassen sich ändern.

## Beispiel für docara.json

```json
{
  "schema": "docara.site.v1",
  "title": "Mein Projekt",
  "preset": "docs",
  "content_root": "content/de",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "de",
  "locales": {
    "missing_page_policy": "skip",
    "de": {
      "label": "Deutsch",
      "direction": "ltr",
      "content_root": "content/de",
      "public_prefix": "de",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "documentation_version": "current",
  "redirects_file": "redirects.json",
  "base_url": "/",
  "branding": {
    "title": "Mein Projekt",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  },
  "layout": {
    "key": "docara.docs",
    "container": { "max": 7 },
    "content": { "gap": 0 },
    "scrollbar": { "preset": "overlay" }
  },
  "settings": {
    "theme": "system",
    "modal_blur": "none",
    "ui_radius": "default"
  },
  "examples": {
    "fullscreen": true,
    "wrap": true
  },
  "code": {
    "wrap": true
  },
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.font_size", "appearance.content_width"]
      }
    ]
  },
  "search": { "enabled": true, "indexed": true },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Ein Abschnitt, etwa `content/de/guides/section.json`:

```json
{
  "schema": "docara.section.v1",
  "title": "Anleitungen",
  "branding": { "label": "Benutzerhandbuch" },
  "layout": { "container": { "max": 6 } },
  "search": { "indexed": true },
  "reading": { "toc_depth": 4 }
}
```

Eine Seite, etwa `content/de/guides/install.page.json`:

```json
{
  "schema": "docara.page.v1",
  "title": "Installation",
  "description": "So installieren Sie das Projekt.",
  "slug": "guides/install",
  "navigation": { "order": 20 },
  "reading": { "previous_next": false }
}
```

## Reihenfolge der Vererbung

Für `content/guides/install.md` wendet Docara die Ebenen in dieser Reihenfolge an:

:::steps
1. Eingebaute Werte von Docara.
2. `docara.json`.
3. Optionale `section.json` im Projektstamm.
4. `content/section.json`.
5. `content/guides/section.json`.
6. `content/guides/install.page.json`.
7. Markdown als Seiteninhalt.

:::

Eine spätere Ebene überschreibt nur ausdrücklich angegebene Werte. Auch auf einer näheren Ebene sind nur zugelassene Felder erlaubt. Unbekannte Schlüssel werden beim Zusammenführen von Objekten abgelehnt.

| Eingabe | Ergebnis |
| --- | --- |
| Feld fehlt | Der geerbte Wert bleibt erhalten |
| Objekt mit einem Teil der Schlüssel | Die Objekte werden rekursiv zusammengeführt |
| Array | Das neue Array ersetzt das bisherige vollständig |
| Skalar | Der neue Wert ersetzt den bisherigen |
| `{}` oder `[]` in einem Gestaltungszweig | Schemafehler |
| `{"$reset": true}` | Der Zweig wird zu einem leeren Objekt |
| Reset mit weiteren Schlüsseln | Der Zweig wird geleert und neu gefüllt |

Um wieder den übergeordneten Wert zu verwenden, entfernen Sie das Feld auf der näheren Ebene. Kopieren Sie nicht das ganze aufgelöste Objekt nach unten. Das verschleiert die Herkunft der Werte und verhindert, dass spätere Änderungen an Vorgaben übernommen werden.

Für strukturelle Teile von `layout` gilt eine Ausnahme. Nach dem Leeren stellt Docara den registrierten `layout.key` und die vollständige Zuordnung `layout.regions` wieder her, damit die Seite einen prüfbaren Rahmen behält. Ohne neuen Wert fällt `layout.container` auf `{"max": 7}` zurück. Eigene Layoutwerte entfallen.

Dieselbe Hierarchie gilt für `examples.fullscreen`, `examples.wrap` und `code.wrap`. `fullscreen` aktiviert die Prüfung eines isolierten Beispiels bei verschiedenen Bildschirmbreiten. Der Name bleibt aus Kompatibilitätsgründen erhalten. Die Parameter `fullscreen` und `wrap` eines einzelnen `:::example` werden nach der Konfiguration angewendet und steuern nur diesen Block.

## Beispiele für Vererbung und Zurücksetzen

### Einzelne Werte überschreiben

Der Website-Markenauftritt kann Titel, Zusatztext und Logo enthalten. Ein Abschnitt ändert hier nur den Zusatztext:

```json
{
  "schema": "docara.section.v1",
  "branding": { "label": "API" }
}
```

Titel und Logo werden weiterhin vererbt.

### Zurücksetzen und neue Werte setzen

Um die geerbten Markendateien zu entfernen und nur einen Namen als Text zu behalten:

```json
{
  "schema": "docara.page.v1",
  "branding": {
    "$reset": true,
    "title": "Druckfassung"
  }
}
```

Die Seite hat anschließend keine geerbten Werte für `logo`, `logo_dark`, `favicon` oder `label` mehr.

### Zurücksetzen ohne neue Werte

```json
{
  "schema": "docara.page.v1",
  "navigation": { "$reset": true }
}
```

Im aufgelösten Plan ist `navigation` danach ein leeres JSON-Objekt. Als Herkunft des Zweigs steht dort die Seitendatei. Frühere Werte entfallen. Beim Rendern gelten ohne konkrete Werte sichere Vorgaben: Die Seite ist sichtbar und hat keine ausdrückliche Sortierposition. Fehlt der gesamte Zweig dagegen in der Seitendatei, bleiben frühere Werte wirksam.

### Suche

Ein Abschnitt schließt seine Seiten aus dem Index aus:

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

Eine einzelne Seite kann diesen Zweig leeren und das gewünschte Ergebnis vollständig neu setzen:

```json
{
  "schema": "docara.page.v1",
  "search": {
    "$reset": true,
    "enabled": true,
    "indexed": true
  }
}
```

Wenn Sie lediglich `{"indexed": true}` angeben, wird `enabled` weiter vererbt.

### Orientierung beim Lesen

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "$reset": true,
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 2,
    "previous_next": false
  }
}
```

Der Reset betrifft nur `reading`. Markenauftritt, Layout, Suche und Navigation werden unabhängig davon vererbt.

### Layoutbereiche

Ein Abschnitt schaltet das rechte Inhaltsverzeichnis für alle Unterseiten aus:

```json
{
  "schema": "docara.section.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": false }
    }
  }
}
```

Eine einzelne Seite kann es wieder aktivieren:

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": true }
    }
  }
}
```

Die geerbte Liste `sections` bleibt erhalten. Geben Sie `sections` ausdrücklich an, ersetzt das neue Array die gesamte vorherige Zusammenstellung. Einzelheiten stehen unter [Layoutbereiche](/de/settings/layout-and-regions/).

Das [Beispiel zur Vererbung von Website, Abschnitt und Seite](/de/examples/composition-inheritance/) zeigt einen geerbten Markenauftritt, eine ersetzte Seitenleiste, einen abschnittsweise abgeschalteten und auf der Seite zurückgesetzten Randbereich sowie eine Fußzeile, die nur auf einer Seite aktiv ist.

## Woher ein Wert stammt

Öffnen Sie nach dem Build die Nachweisdatei neben der Ausgabe:

```text
build_<environment>.docara/resolved-page-plans.json
```

Suchen Sie die Seite anhand von `output` oder `url`. Gehen Sie dann wie folgt vor:

1. Lesen Sie den wirksamen Wert unter `resolved_page_plan.configuration`.
2. Bestimmen Sie den JSON Pointer des Felds, etwa `/layout/container/max`.
3. Suchen Sie denselben Pointer in `provenance`.
4. Prüfen Sie die unter `trace` genannte Quelle und ihren SHA-256-Hash.

`@defaults` steht für einen eingebauten Wert. Bei `docara.json`, `section.json` oder einer Seitendatei ist die konkrete Quelldatei angegeben. Fehlt der Pointer nach einem Reset, wurde der Wert entfernt. Der Pointer für den geleerten Zweig bleibt erhalten und nennt die Datei mit dem Reset. Die Nachweisfelder beschreibt die Referenz zu den [JSON-Schemas](/de/reference/schemas/#seitenplan-nach-dem-build).

Für eine einzelne Seite erhalten Sie dieselben Angaben per Befehl:

```bash
docara inspect page /de/start/quick-start/ --json
docara build production --page=/de/start/quick-start/
```

## Wann ein vollständiger Build nötig ist

Änderungen an Sprachen, Adressen, Menü, gemeinsamen Texten in `lang.json`, Schema oder `section.json` erfordern einen vollständigen Build. Sie betreffen gleichzeitig Menü, Suche, Seitenlinks und mehrere Unterseiten. Ändern Sie nur Text oder Einstellungen einer Seite, genügt `build --page`, solange der Nachweis des vollständigen Builds vorhanden ist.

## Siehe auch

- [docara.json](/de/reference/docara-json/) – alle Felder der Website
- [section.json und page.json](/de/reference/section-and-page/) – Felder für Abschnitte und Seiten
- [Markenauftritt und Design](/de/settings/branding-and-theme/)
