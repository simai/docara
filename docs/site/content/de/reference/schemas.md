---
description: "JSON-Schemas für Konfigurations- und Verwaltungsdateien in Docara. Welche Datei welchem Schema folgt und was der Build zusätzlich prüft."
---

# JSON-Schemas

Für jede Konfigurations- und Verwaltungsdatei gibt es ein JSON-Schema. Docara verwendet JSON Schema Draft 2020-12 und lehnt unbekannte Felder, Werte mit falschem Typ und unsichere Pfade ab.

| Schemakennung | Datei | Zweck |
| --- | --- | --- |
| `docara.site.v1` | `docara.json` | Websiteeinstellungen |
| `docara.section.v1` | `section.json` | Vererbbare Einstellungen eines Abschnitts |
| `docara.page.v1` | `<page>.page.json` | Einstellungen einer einzelnen Seite |
| `docara.redirects.v1` | Datei aus `redirects_file` | Websiteinterne Weiterleitungen |
| `docara.redirect_receipt.v2` | `build_<environment>.docara/redirects.json` | Nachweis der veröffentlichten Weiterleitungen mit Sprache, Schreibrichtung und Anzeigetexten für jedes Ziel. Die Prüfung unterstützt auch v1-Nachweise aus älteren Versionen. |
| `docara.component_call.v1` | Normalisierter Komponentenaufruf | Form der Kennung und der Parameter. Welche Komponente aufgerufen werden darf, bestimmt ihre Freigabe. |
| `docara.framework_lock.v1` | `simai-framework.lock.json` | Festgelegte Versionen von Laufzeit, Komponentenbeschreibungen und Assets |
| `https://schemas.simai.io/docara/component-catalog-entry/v1` | Eintrag im Paketquellcode | Ein einzelner Eintrag im Komponentenkatalog |
| `https://schemas.simai.io/docara/typed-component-definition/v1` | `resources/component-catalog/typed/*.json` | Beschreibung einer typisierten Komponente |
| `docara.effective_component_catalog.v1` | `_docara/component-catalog.json` | Komponentenkatalog eines bestimmten Builds |
| `docara.search_index.v1` | `_docara/search-index.json` | Lokaler Suchindex |
| `docara.lang.v1` | `content/<locale>/lang.json` | Ausschließlich gemeinsame Oberflächentexte einer Sprache |
| `docara.translation_lock.v1` | `translations.lock.json` | Bestätigte Übersetzungshashes, Prüfstatus und Ausnahmen |
| `docara.translation_status.v1` | `build_<environment>.docara/translation-status.json` | Reproduzierbarer Bericht über Seiten und Sprachschlüssel |
| `docara.documentation_source.v1` | JSON aus dem Projektquellcode oder integrierter Anbieter | Öffentlicher Vertrag für den Gegenstand der Dokumentation |
| `docara.documentation_lock.v1` | `documentation.lock.json` | Bestätigte Zuordnungen von Seiten, Beispielen und Fingerabdrücken der Quell-API |
| `docara.documentation_status.v1` | `build_<environment>.docara/documentation-status.json` | Aus dem Quellcode abgeleiteter Bericht zur Aktualität der Dokumentation |
| `docara.authoring.v1` | `docara.authoring.json` | [Seitenprofile](/de/authoring/page-profiles/) für `docara validate page` |

Eine weitere Projektdatei hat kein Docara-Schema: `page-weight.json` legt Größenbudgets für das Skript `verify-page-weight.php` fest. Siehe [Build prüfen](/de/build/verify/). Das Format von `redirects.json` steht unter [Weiterleitungen](/de/authoring/redirects/), das von `lang.json` unter [Oberflächentexte in lang.json](/de/reference/lang-json/).

## Prüfbare Beispiele

Minimale gültige Website:

<!-- docara-example valid schema=site.schema.json -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json"
}
```

Ungültige Website mit einem unbekannten Feld:

<!-- docara-example invalid schema=site.schema.json error=SCHEMA_VALIDATION_FAILED -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "unknown_setting": true
}
```

Das ungültige Beispiel zeigt den erwarteten Fehler. Übernehmen Sie es nicht in Ihr Projekt.

## Felder und Ebenen

[Website, Abschnitt und Seite](/de/settings/levels-and-inheritance/) beschreibt die Felder der drei Ebenen, ihre Vererbung und eingebauten Werte. Die vollständigen Tabellen mit Typen und Prüfregeln stehen in den Referenzen für [docara.json](/de/reference/docara-json/) sowie [section.json und page.json](/de/reference/section-and-page/).

Eine Gruppe von Darstellungseinstellungen muss mindestens ein Feld enthalten. `{}` und `[]` werden abgelehnt. Zum ausdrücklichen Zurücksetzen dient `{"$reset": true}`. Im selben Zweig können Sie gleichzeitig neue Schlüssel setzen. Vorlagenwerte wie die aktivierte Suche stammen aus der mitgelieferten `docara.json`.

## Komponentenkatalog des Builds

Der maschinenlesbare Katalog umfasst gewöhnliches Markdown, typisierte Docara-Komponenten und die für die festgelegte Framework-Version freigegebenen Smart-Komponenten. Bedarfseinträge nennen fehlende Funktionen. Sie definieren keine Syntax, mit der sich diese aufrufen ließen.

Auf oberster Ebene enthält der Katalog unveränderliche Angaben zur Framework-Version und zum Anbieter, sortierte Einträge, `content_sha256` sowie eine kurze Liste der Grenzen des Katalogs. Die genauen Parameter, Zustände, Einschränkungen und Beispiele stehen in den Quelldefinitionen und Referenzbeispielen und werden in der [Komponentenreferenz](/de/components/) angezeigt.

`_docara/component-catalog.json` entsteht beim Build. Autoren bearbeiten diese Datei nicht und können die Menge der Smart-Komponenten weder darin noch über Markdown oder Darstellungs-JSON erweitern.

## Seitenplan nach dem Build

Bevor Docara HTML schreibt, erzeugt es für jede Seite einen nachvollziehbaren, vollständig aufgelösten Seitenplan (resolved page plan).

Die Datei `build_<environment>.docara/resolved-page-plans.json` ist ein Build-Protokoll neben dem Ausgabeverzeichnis. Sie enthält ein Array von Seiten mit folgenden Angaben:

| Feld | Bedeutung |
| --- | --- |
| `resolved_page_plan.configuration` | Endgültige Konfiguration nach der Vererbung |
| `trace` | Eingabedateien mit ihrer Rolle, ihrem Schema und SHA-256 |
| `provenance` | Datei, aus der der jeweilige Wert stammt |
| `canonical_hash` | Hash des kanonischen Plans |
| `component_runtime` | Komponentenaufrufe und Asset-Plan |
| `output`, `url` | Physischer und öffentlicher Pfad |
| `declarative.plan.schema` | Version des vollständigen Plans `docara.resolved_render_plan.v2` |
| `declarative.plan.layout.view_tree` | Zulässige und sichere Grundstruktur des Layouts |
| `declarative.plan.regions.*[].slots` | Benannte Slots des Abschnitts |
| `declarative.plan.regions.*[].blocks` | Blockaufrufe mit fester Kennung, Slot und Smart-Komponente |
| `declarative.plan.diagnostics` | Zusammengesetztes Ergebnis und Prüfung des View Tree |

Der Plan ist ein generiertes Artefakt für Diagnose und Integration. Bearbeiten Sie das ursprüngliche Markdown oder JSON und bauen Sie die Website anschließend neu.

Die endgültigen Werte für `/reading/breadcrumbs`, `/reading/toc`, `/reading/toc_depth` und `/reading/previous_next` stehen in `configuration`, ihre Herkunft in `provenance`. Die errechneten Navigationspfade, Inhaltsverzeichnisse und Links zu Nachbarseiten sind keine editierbaren Einstellungen im Plan. Der Build leitet sie reproduzierbar aus den Inhalten und der kanonischen Websitestruktur ab.

## Prüfungen über das Schema hinaus

Das Schema bestätigt die Form einer Datei. Zusätzlich prüft der Build:

- Ob die Pfade existieren und innerhalb ihrer jeweiligen Verzeichnisse bleiben.
- Symbolische Links und reservierte Ausgabeverzeichnisse.
- Typ, Größe und Hash der Dateien für den Markenauftritt.
- Die inhaltliche Gültigkeit des Framework-Locks und die Unveränderlichkeit der Versionsreferenzen.
- Komponentenbeschreibungen, Parameter, Abhängigkeiten und die Anordnung der Assets.
- Die Zugehörigkeit jeder Seite zu genau einer registrierten Sprache, BCP-47-Tags, überschneidungsfreie Sprachverzeichnisse, Zyklen bei Ausweichsprachen, `locales.missing_page_policy` und die separate `documentation_version`.
- Ob die Weiterleitungsziele existieren, alle Adressen innerhalb von `base_url` liegen und weder Überschneidungen noch Ketten oder Zyklen vorkommen.
- Ob zwei Seiten in dieselbe Datei schreiben würden.

Auch schemakonformes JSON kann deshalb zu einem Buildfehler führen, wenn eine externe Datei fehlt oder eine Buildregel verletzt wird.
