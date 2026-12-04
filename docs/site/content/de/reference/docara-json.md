---
description: "Alle Felder von docara.json mit Beschreibung, Standardwert, Typ und Validierungsregel. Die Tabellen werden beim Build aus dem JSON-Schema erzeugt."
tags: [docara-json, settings, fields, schema]
---

# docara.json

`docara.json` konfiguriert die gesamte Website. Nur hier legen Sie das Verzeichnis der Inhalte, den Basispfad und die öffentliche Adresse, die Sprachen und ihre URL-Regeln, die Dokumentationsversion, die Weiterleitungsdatei, die Leseeinstellungen, die Framework-Lockdatei und den Namensraum für eigene Smart-Komponenten fest. Einstellungen für Darstellung, Menü und Lesen gelten als Standard für alle Seiten.

## Die Feldtabellen lesen

Die folgenden Tabellen werden beim Build aus den JSON-Schemas und dem Docara-Code erzeugt. Sie enthalten alle Felder von `docara.json`. Unter der Beschreibung steht der Standardwert, den Docara verwendet, wenn das Feld fehlt. Ist kein Standardwert angegeben, ist das Feld erforderlich oder die Funktion bleibt ohne das Feld ausgeschaltet. Die technischen Details zeigen Typ, Validierungsregel und Position im Schema.

Darstellung, Menü und Leseeinstellungen lassen sich auch in `section.json` und `<page>.page.json` festlegen. Siehe [section.json und page.json](/de/reference/section-and-page/). Die Vererbung zwischen den Ebenen erklärt [Website, Abschnitt und Seite](/de/settings/levels-and-inheritance/).

## Grundeinstellungen

:::schema_reference {schema=site scope=site fields=schema,version,title,preset,framework_lock,content_root,documentation_version}
:::

## Adresse und Veröffentlichung

Siehe [Websiteadresse und Suchmaschinen](/de/settings/site-address/).

:::schema_reference {schema=site scope=site fields=base_url,site_url,discovery,redirects_file,not_found,page_transforms,portal}
:::

## Sprachen und Übersetzungen

Siehe [Sprachen und Routing](/de/authoring/multilingual-site/).

:::schema_reference {schema=site scope=site fields=locale,default_locale,authoring_locale,locales,locale_routing,translation_tracking}
:::

## Erscheinungsbild

Siehe [Markenauftritt und Farbschema](/de/settings/branding-and-theme/) und [Layoutbereiche](/de/settings/layout-and-regions/).

:::schema_reference {schema=site scope=site fields=theme,branding,settings,layout,effects}
:::

## Menü, Lesen und Suche

Siehe [Menü und Abschnitte](/de/authoring/navigation/), [Navigation beim Lesen](/de/settings/reading/), [Suche](/de/settings/search/) und [Leseeinstellungen](/de/settings/reader-preferences/).

:::schema_reference {schema=site scope=site fields=navigation,header_navigation,header,reading,search,reader_preferences}
:::

## Beispiele, Code und Erweiterungen

:::schema_reference {schema=site scope=site fields=examples,code,documentation_tracking,smart}
:::
