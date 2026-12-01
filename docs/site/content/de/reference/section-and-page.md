---
description: "Alle Felder von section.json und page.json mit Beschreibung, Standardwert, Typ und Validierungsregel sowie gemeinsame Darstellungsfelder und Metadatenschlüssel."
tags: [section-json, page-json, front-matter, settings, fields]
---

# section.json und page.json

`section.json` konfiguriert einen Abschnitt: die zugehörige Übersichtsseite und alle Seiten im Verzeichnis. `<page>.page.json` passt eine einzelne Seite an und kann zusätzlich `description` und `slug` festlegen. Siehe [Website, Abschnitt und Seite](/de/settings/levels-and-inheritance/) für Vererbung und Zurücksetzen.

## Die Feldtabellen lesen

Die Tabellen werden beim Build aus den JSON-Schemas erzeugt. Fehlt ein Feld, gilt der Wert der nächsthöheren Ebene: der nächsten `section.json` in einem übergeordneten Verzeichnis oder der `docara.json`. Unter der Beschreibung steht der eingebaute Standardwert für den Fall, dass das Feld auf keiner Ebene gesetzt ist. Die technischen Details enthalten Typ, Validierungsregel und Position im Schema.

## section.json

### Grundeinstellungen

:::schema_reference {schema=section scope=section fields=schema,version,title,locale,preset}
:::

### Erscheinungsbild

:::schema_reference {schema=section scope=section fields=branding,settings,layout}
:::

### Menü, Lesen und Suche

:::schema_reference {schema=section scope=section fields=navigation,header_navigation,reading,search}
:::

### Beispiele und Code

:::schema_reference {schema=section scope=section fields=examples,code}
:::

## page.json

### Grundeinstellungen

:::schema_reference {schema=page scope=page fields=schema,version,title,description,slug,locale,preset}
:::

### Erscheinungsbild

:::schema_reference {schema=page scope=page fields=branding,settings,layout}
:::

### Menü, Lesen und Suche

:::schema_reference {schema=page scope=page fields=navigation,header_navigation,reading,search}
:::

### Beispiele und Code

:::schema_reference {schema=page scope=page fields=examples,code}
:::

## Gemeinsame Darstellungsfelder

Diese Einstellungsgruppen sind auf allen drei Ebenen identisch. Die Tabelle stammt aus `presentation.schema.json`.

:::schema_reference {schema=presentation scope=shared}
:::

## Markdown-Metadaten

Im Metadatenblock (Frontmatter) am Anfang einer Markdown-Seite sind nur `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile` und `composition_recipe` zulässig. Die einzelnen Schlüssel sind unter [Markdown](/de/authoring/markdown/#метаданные-страницы) erklärt.
