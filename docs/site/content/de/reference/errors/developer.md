---
description: "Fehlercodes der Befehle für Entwickler und KI-Agenten: scaffold, preview, QA-Prüfungen, Dokumentationsverfolgung und MCP mit Ursachen und Abhilfen."
tags: [error, scaffold, preview, qa, documentation, mcp, sdk]
---

# Fehler der Entwicklerwerkzeuge

Diese Fehler melden Befehle zum Erstellen und Prüfen von Projektbestandteilen: `scaffold`, `preview`, `qa`, `documentation` sowie dieselben Operationen über den lokalen MCP-Adapter. Siehe [SDK für Entwickler und KI-Agenten](/de/development/developer-sdk/).

Die meisten Befehle haben zwei Schritte. `--dry-run` erstellt einen Plan und liefert seine Prüfsumme `plan_id`. Anschließend wendet `--apply=<plan_id>` genau diesen Plan an. Hat sich das Projekt zwischenzeitlich geändert, wird der Plan verworfen.

## Projekt

| Code | Ursache und Abhilfe |
| --- | --- |
| `SDK_PROJECT_ROOT_INVALID` | Das Projektverzeichnis fehlt oder ist ein symbolischer Link. **Abhilfe:** Starten Sie den Befehl im regulären Projektverzeichnis. |
| `SDK_PROJECT_CONFIG_MISSING` | Im Verzeichnis fehlt eine reguläre Datei `docara.json`. **Abhilfe:** Wechseln Sie ins Website-Verzeichnis oder legen Sie mit `docara init` ein Projekt an. |
| `SDK_PROJECT_CONFIG_INVALID` | `docara.json` enthält ungültiges JSON. **Abhilfe:** Korrigieren Sie die Dateisyntax. |
| `SDK_PROJECT_NAMESPACE_INVALID` | `smart.namespace` in `docara.json` enthält unzulässige Zeichen. **Abhilfe:** Beginnen Sie mit einem lateinischen Kleinbuchstaben und verwenden Sie ausschließlich Kleinbuchstaben, Ziffern, `_` und `-`, etwa `project`. |
| `SDK_PROJECT_OWNED_ROOT_UNSAFE` | Das für Schreibvorgänge verwendete Verzeichnis `smart/` oder `design/` ist ein symbolischer Link. **Abhilfe:** Ersetzen Sie den Link durch ein reguläres Verzeichnis. |
| `SDK_WRITE_PATH_UNSAFE`, `SDK_WRITE_COLLISION` | Der Befehl kann die Datei nicht sicher schreiben. Der Pfad verlässt das Projekt, führt über einen Link oder die Datei existiert bereits. **Abhilfe:** Entfernen Sie den in der Meldung genannten Link bzw. die vorhandene Datei und wiederholen Sie `--dry-run`. |
| `SDK_DISCOVERY_KIND_UNKNOWN`, `SDK_SCHEMA_KIND_UNKNOWN` | `list`, `inspect` oder `schema` hat einen unbekannten Typ erhalten. **Abhilfe:** Wählen Sie einen Typ aus `docara list` oder aus der Befehlshilfe `--help`. |
| `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` | Die an `docara test layout` übergebene Seite verwendet ein anderes Layout. **Abhilfe:** Geben Sie mit `--page` eine Seite an, auf der das Layout tatsächlich ausgewählt ist. |
| `SDK_ARGUMENT_REQUIRED` | Ein Pflichtargument fehlt. Die Meldung nennt es nach dem Doppelpunkt. **Abhilfe:** Ergänzen Sie das Argument, etwa `id` bei `validate smart <id>`. |
| `SDK_DISCOVERY_SUBJECT_UNKNOWN` | `inspect` hat kein Objekt mit dieser `id` gefunden. **Abhilfe:** Verwenden Sie eine `id` aus `docara list <Typ>`. |
| `SDK_VALIDATION_KIND_UNKNOWN`, `SDK_TEST_KIND_UNKNOWN` | `validate` oder `test` hat einen unbekannten Typ erhalten. **Abhilfe:** Für `validate` sind `project`, `page`, `source`, `smart`, `layout`, `view`, `section` und `block` zulässig, für `test` nur `smart` und `layout`. |
| `SDK_TEST_PAGE_REQUIRED` | `docara test` wurde ohne Seite gestartet. **Abhilfe:** Ergänzen Sie `--page=/de/pfad/`. |
| `SDK_OPERATION_UNKNOWN` | Über MCP oder SDK wurde eine unbekannte Operation aufgerufen. **Abhilfe:** Verwenden Sie eine Operation aus `docara capabilities --json`. |
| `SDK_INPUT_INVALID` | Ein Befehlsargument ist ungültig. **Abhilfe:** Prüfen Sie die Ausgabe von `docara <Befehl> --help`. |
| `SDK_OPERATION_FAILED` | Der Vorgang ist aus einem Grund ohne eigenen Fehlercode abgebrochen. **Abhilfe:** Lesen Sie den Meldungstext. Weitere Hilfe finden Sie unter [Interne Fehler](/de/reference/errors/internal/). |

## Gerüste mit scaffold erstellen

| Code | Ursache und Abhilfe |
| --- | --- |
| `SCAFFOLD_KIND_INVALID` | Unbekannter Gerüsttyp. **Abhilfe:** Verwenden Sie `smart`, `design` oder `page`. |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | Der Komponentenname beginnt nicht mit dem Projektnamensraum. **Abhilfe:** Verwenden Sie `project.name`, wenn in `docara.json` der Eintrag `"namespace": "project"` steht. |
| `SCAFFOLD_TARGET_EXISTS` | Die Datei oder das Verzeichnis für das Gerüst existiert bereits. **Abhilfe:** Wählen Sie einen anderen Namen oder entfernen Sie das alte Gerüst. |
| `SCAFFOLD_PAGE_ARGUMENT_REQUIRED` | Sprache oder Titel der Seite fehlt. **Abhilfe:** Ergänzen Sie `--locale=de --title="…"`. |
| `SCAFFOLD_PAGE_ROUTE_INVALID` | Die Seitenadresse ist ungültig. **Abhilfe:** Geben Sie einen sprachrelativen Pfad mit lateinischen Kleinbuchstaben, Ziffern und Bindestrichen an, etwa `guides/new-page`. |
| `SCAFFOLD_PAGE_PROFILE_INVALID` | Der Seitentyp in `--type` ist unbekannt oder der mit `--template` gewählten Vorlage fehlt ein Profil, ohne dass `--type` angegeben wurde. **Abhilfe:** Wählen Sie `landing`, `article`, `tutorial`, `how_to`, `reference` oder `explanation` oder ergänzen Sie `profile` in der Vorlage. |
| `SCAFFOLD_PAGE_SOURCE_ARGUMENT_INVALID` | Nur eine der Optionen `--source` und `--entity` ist angegeben. **Abhilfe:** Verwenden Sie beide oder keine. |
| `SCAFFOLD_PAGE_VALIDATION_FAILED` | Die Seite wurde angelegt, aber beim Build nicht gefunden, etwa weil eine Navigationseinstellung sie ausblendet. **Abhilfe:** Prüfen Sie die `section.json` des Abschnitts und führen Sie `docara validate page <Pfad>` aus. |
| `SCAFFOLD_DRY_RUN_REQUIRED` | Der Plan soll ohne vorherige Vorschau angewendet werden. **Abhilfe:** Führen Sie den Befehl zuerst mit `--dry-run` und dann mit `--apply=<plan_id>` aus. |
| `SCAFFOLD_PLAN_ID_INVALID` | `--apply` hat die falsche Prüfsumme erhalten. **Abhilfe:** Kopieren Sie die vollständige `plan_id` aus der Ausgabe von `--dry-run`. |
| `SCAFFOLD_PLAN_INVALID`, `SCAFFOLD_PLAN_HASH_MISMATCH` | Die Plandatei unter `.docara/sdk-plans/` ist beschädigt oder wurde manuell bearbeitet. **Abhilfe:** Erstellen Sie mit `--dry-run` einen neuen Plan. |
| `SCAFFOLD_PLAN_STALE`, `SCAFFOLD_CONTENT_HASH_MISMATCH` | Seit `--dry-run` hat sich `docara.json` oder eine vom Plan zu schreibende Datei geändert. **Abhilfe:** Wiederholen Sie `--dry-run` und wenden Sie den neuen Plan an. |
| `SCAFFOLD_PLAN_COLLISION` | Ein Plan mit dieser Prüfsumme existiert bereits. **Abhilfe:** Wenden Sie ihn mit `--apply=<plan_id>` an oder entfernen Sie die Plandatei aus `.docara/sdk-plans/`. |
| `SCAFFOLD_SOURCE_TEMPLATE_INVALID` | Die Beispielvorlage aus der Dokumentationsquelle ist beschädigt. **Abhilfe:** Aktualisieren Sie die Quelle und wiederholen Sie `--dry-run`. |

## Ausschnitt mit preview anzeigen

`docara preview` zeigt eine einzelne Komponente, einen Bereich oder ein Layout aus einer fertig gebauten Seite an.

| Code | Ursache und Abhilfe |
| --- | --- |
| `PREVIEW_PAGE_INVALID`, `PREVIEW_PAGE_UNKNOWN` | Die Adresse in `--page` ist keine öffentliche Route oder es gibt keine solche Seite. **Abhilfe:** Geben Sie eine Adresse mit `/` am Anfang und Ende an, etwa `/de/project-demos/`. |
| `PREVIEW_PAGE_MISSING`, `PREVIEW_PAGE_OUTPUT_INVALID`, `PREVIEW_RECEIPT_INVALID` | Die Seite wurde noch nicht gebaut oder der Build ist veraltet. **Abhilfe:** Führen Sie einen vollständigen Build aus und versuchen Sie es erneut. |
| `PREVIEW_SELECTOR_INVALID`, `PREVIEW_SELECTOR_FORBIDDEN` | Für `page` oder `layout` ist `--selector` angegeben oder bei einem anderen Typ fehlt der Selektor bzw. ist er ungültig. **Abhilfe:** Lassen Sie `--selector` bei `page` und `layout` weg. Bei anderen Typen geben Sie einen Namen in Kleinbuchstaben an, etwa `--selector=ui.dropdown`. |
| `PREVIEW_TARGET_NOT_FOUND` | Die Seite enthält die Komponente oder den Bereich nicht. **Abhilfe:** Wählen Sie eine Seite, die das Element enthält, oder prüfen Sie den Namen. |
| `PREVIEW_WATCH_OPTIONS_INVALID` | `--interval` oder `--max-cycles` ist außerhalb des zulässigen Bereichs. **Abhilfe:** Geben Sie ein Intervall von 50 bis 5000 Millisekunden und eine Zyklusanzahl von mindestens 0 an. |
| `PREVIEW_DEPENDENCY_PATH_INVALID` | Eine von `--watch` überwachte Datei liegt außerhalb des Projekts oder ist inzwischen ein Link. **Abhilfe:** Entfernen Sie den Link und starten Sie die Vorschau erneut. |
| `PREVIEW_OUTPUT_COLLISION`, `PREVIEW_PUBLIC_ROOT_INVALID`, `PREVIEW_PUBLIC_ROOT_PURPOSE_INVALID`, `PREVIEW_PUBLIC_FILE_INVALID`, `PREVIEW_HTML_INVALID`, `PREVIEW_ASSET_PROVENANCE_INVALID` | Das Vorschauverzeichnis ist belegt, beschädigt oder enthält keine Vorschauausgabe. **Abhilfe:** Entfernen Sie das genannte Vorschauverzeichnis und wiederholen Sie den Befehl. |

## Visuelle Prüfung mit qa

`docara qa` erstellt Aufnahmen einer Komponente, eines Bereichs oder eines Layouts mit hellem und dunklem Theme sowie breitem und schmalem Bildschirm und vergleicht sie mit einer Referenz.

| Code | Ursache und Abhilfe |
| --- | --- |
| `QA_KIND_INVALID` | Unbekannter Prüftyp. **Abhilfe:** Geben Sie `smart`, `region` oder `layout` an. |
| `QA_LAYOUT_CONTEXT_MISMATCH` | Die Seite in `--page` verwendet ein anderes Layout. **Abhilfe:** Geben Sie eine Seite mit dem gewünschten Layout an. |
| `QA_TARGET_LOCATOR_MISSING`, `QA_TARGET_BINDING_INVALID` | Das geprüfte Element fehlt auf der Seite oder der Plan bezieht sich auf ein anderes Element. **Abhilfe:** Prüfen Sie Namen und Seite und erstellen Sie den Plan mit `--dry-run` erneut. |
| `QA_PLAN_ID_INVALID`, `QA_PLAN_ID_MISMATCH`, `QA_ARTIFACT_INVALID`, `QA_PREVIEW_BINDING_INVALID`, `QA_PLAN_COLLISION` | Der Plan unter `.docara-qa/plans/` stimmt nicht mit der Prüfsumme überein, ist beschädigt oder existiert bereits. **Abhilfe:** Übergeben Sie die genaue `plan_id` aus `--dry-run` oder erstellen Sie einen neuen Plan. |
| `QA_REFERENCE_DRAFT_INVALID`, `QA_REFERENCE_DRAFT_BINDING_INVALID`, `QA_REFERENCE_DRAFT_SCENARIOS_INVALID`, `QA_REFERENCE_COLLISION` | Der Referenzentwurf ist unvollständig, stammt aus einem anderen Plan oder wurde bereits bestätigt. **Abhilfe:** Erstellen Sie die Referenzaufnahmen gemäß dem aktuellen Plan neu und wiederholen Sie `--finalize-reference`. |
| `QA_REFERENCE_INVALID`, `QA_REFERENCE_BINDING_INVALID`, `QA_REFERENCE_ID_MISMATCH`, `QA_REFERENCE_MANIFEST_MISMATCH` | Die bestätigte Referenz wurde nachträglich geändert. **Abhilfe:** Bestätigen Sie eine neue Referenz. Bearbeiten Sie Referenzbilder nicht von Hand. |
| `QA_SCREENSHOT_INVALID`, `QA_REPORT_BINDING_INVALID`, `QA_REPORT_SCENARIOS_INCOMPLETE` | Der Bericht enthält weniger Aufnahmen als vorgesehen oder stammt aus einem anderen Plan. **Abhilfe:** Wiederholen Sie den Vergleich mit dem bestätigten Plan. |
| `QA_VISUAL_DIFF_MISMATCH` | Eine Aufnahme weicht von der Referenz ab. **Abhilfe:** Sehen Sie die Unterschiede durch. Ist die Änderung beabsichtigt, bestätigen Sie eine neue Referenz. |
| `QA_ACCEPTANCE_FAILED` | Es gibt Barrierefreiheitsfehler, Fehler in der Browserkonsole oder horizontales Scrollen. **Abhilfe:** Beheben Sie die Befunde aus dem Bericht und prüfen Sie erneut. |

## Dokumentationsverfolgung

Die Verfolgung gleicht Seiten mit Quellen wie den Komponentenbeschreibungen von SIMAI Framework ab. Siehe [Aktualität der Dokumentation](/de/authoring/documentation-tracking/).

| Code | Ursache und Abhilfe |
| --- | --- |
| `DOCUMENTATION_TRACKING_DISABLED` | Die Verfolgung ist deaktiviert. **Abhilfe:** Aktivieren Sie `documentation_tracking` in `docara.json`. |
| `DOCUMENTATION_PROVIDER_UNKNOWN` | Unbekannter Quellenanbieter. **Abhilfe:** Verwenden Sie `simai_framework`, `contract_json` oder `page_sources`. |
| `DOCUMENTATION_SOURCE_UNKNOWN`, `DOCUMENTATION_SOURCE_DUPLICATE`, `DOCUMENTATION_SOURCE_ID_MISMATCH` | Die Quelle fehlt in der Konfiguration, ist doppelt angegeben oder ihre konfigurierte `id` weicht von der `id` in der Quelldatei ab. **Abhilfe:** Verwenden Sie eine einzige Quelle mit derselben `id` an beiden Stellen. |
| `DOCUMENTATION_SOURCE_CONTRACT_INVALID`, `DOCUMENTATION_SOURCE_HASH_MISMATCH` | Die Quelldatei ist beschädigt oder stimmt nicht mit der festgeschriebenen Version überein. **Abhilfe:** Stellen Sie die Quelldatei aus der in `simai-framework.lock.json` genannten Version wieder her. |
| `DOCUMENTATION_FRAMEWORK_LOCK_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_MISSING` | Die festgeschriebene Version von SIMAI Framework ist mit dieser Docara-Version inkompatibel. **Abhilfe:** Aktualisieren Sie Docara oder stellen Sie den mitgelieferten Framework-Stand wieder her. |
| `DOCUMENTATION_ENTITY_UNKNOWN`, `DOCUMENTATION_ENTITY_DUPLICATE` | Der Entitätsschlüssel fehlt in der Quelle oder ist doppelt vergeben. **Abhilfe:** Verwenden Sie einen Schlüssel aus `docara documentation status --json`. |
| `DOCUMENTATION_ROUTE_INVALID`, `DOCUMENTATION_ROUTE_LOCALE_INVALID` | Die zugehörige Seite fehlt, mehrere Seiten passen oder die Seite ist nicht in der Hauptsprache der Quelle verfasst. **Abhilfe:** Verknüpfen Sie die Entität mit genau einer Seite in der Sprache `source_locale`. |
| `DOCUMENTATION_EXAMPLE_CASES_MISSING` | Auf der Seite fehlen von der Quelle vorgeschriebene Beispiele. **Abhilfe:** Ergänzen Sie die in der Meldung genannten Beispiele. |
| `DOCUMENTATION_EXCLUSION_REASON_REQUIRED` | Die Entität ist ohne Begründung ausgeschlossen. **Abhilfe:** Begründen Sie den Ausschluss. |
| `DOCUMENTATION_REVIEW_INVALID` | Unbekannte Prüfstufe in `--review`. **Abhilfe:** Verwenden Sie `ai_verified` oder `human_reviewed`. |
| `DOCUMENTATION_STATUS_FILTER_INVALID` | Unbekannter Status in `--status`. **Abhilfe:** Wählen Sie einen Wert aus dem Abschnitt [Statuswerte](/de/authoring/documentation-tracking/#statuswerte). |
| `DOCUMENTATION_LOCK_INVALID`, `DOCUMENTATION_LOCK_DUPLICATE`, `DOCUMENTATION_LOCK_SOURCE_LOCALE_MISMATCH` | `documentation.lock.json` ist beschädigt, enthält eine Entität doppelt oder nennt eine andere Sprache als die Konfiguration. **Abhilfe:** Stellen Sie die Datei aus der Versionshistorie wieder her und übernehmen Sie Änderungen mit `docara documentation accept`. Bearbeiten Sie die Datei nicht von Hand. |
| `DOCUMENTATION_LINKAGE_NOT_CONFIGURED` | `docara documentation linkage` wurde aufgerufen, aber keine Quelle enthält `linkage`. **Abhilfe:** Ergänzen Sie `linkage` bei einer Quelle in `documentation_tracking.sources`. |
| `DOCUMENTATION_LINKAGE_INVENTORY_INVALID`, `DOCUMENTATION_LINKAGE_CHANGES_INVALID`, `DOCUMENTATION_LINKAGE_JOURNAL_INVALID` | Das Komponentenverzeichnis, der Änderungsbericht oder das Änderungsprotokoll von SIMAI Framework ist beschädigt, hat das falsche Format oder liegt außerhalb des Projekts. **Abhilfe:** Kopieren Sie die unveränderte Release-Datei vom Typ `simai.framework.unit-inventory`, `simai.framework.unit-change-report` oder `simai.change-journal`. |
| `DOCUMENTATION_LINKAGE_USAGE_INVALID` | Der Verwendungseintrag in `linkage.usage` entspricht nicht Version 1 von `simai.framework.unit-usage`. Die Meldung führt die Felder auf. **Abhilfe:** Korrigieren Sie die genannten Felder. |
| `DOCUMENTATION_LINKAGE_BASELINE_REQUIRED` | Es ist unbekannt, mit welchem Release die Seiten zuletzt abgeglichen wurden. **Abhilfe:** Geben Sie unter `linkage.since` das Komponentenverzeichnis dieses Releases oder alternativ `linkage.usage` an. |
| `DOCUMENTATION_PAGE_SOURCES_DUPLICATE` | Der Provider `page_sources` steht mehrfach in `documentation_tracking.sources`. **Abhilfe:** Behalten Sie eine `page_sources`-Quelle und legen Sie ihre Abschnitte über das Feld `routes` fest. |
| `DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN` | Ein Pfad in `sources` einer Seite beginnt mit einem Wurzelnamen, den `roots` der `page_sources`-Quelle nicht definiert. **Abhilfe:** Korrigieren Sie den Wurzelnamen auf der Seite oder ergänzen Sie die Wurzel in `roots`. |
| `DOCUMENTATION_PAGE_SOURCE_UNSAFE` | Eine Datei aus `sources` führt über einen symbolischen Link aus ihrer Wurzel heraus, oder der Link ist defekt. **Abhilfe:** Geben Sie eine echte Datei innerhalb der Wurzel an. |
| `DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE` | Ein Pfad aus `sources` bezeichnet einen Ordner. **Abhilfe:** Listen Sie die Dateien auf oder verwenden Sie ein Muster wie `folder/*.js`. |
| `DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING` | Warnung: Ein Wurzelordner aus `roots` existiert nicht, daher erhält jede Datei darunter den Status `missing`. **Abhilfe:** Legen Sie die Quellen neben die Website (etwa durch Klonen des Repositorys) oder korrigieren Sie den Wurzelpfad. |
| `DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED` | Warnung: `sources` ist auf einer Übersetzungsseite gesetzt. Nur die Seite der Ausgangssprache deklariert Quellen; Übersetzungen folgen ihr über die Übersetzungsverfolgung. **Abhilfe:** Verschieben Sie `sources` auf die Seite der `source_locale`. |
| `DOCUMENTATION_PAGE_SOURCES_UNBOUND` | Eine Seite ohne `sources` wird abgenommen. **Abhilfe:** Ergänzen Sie `sources` im Frontmatter oder schließen Sie die Seite aus: `--exclude-reason "…"`. |
| `DOCUMENTATION_PAGE_SOURCES_MISSING` | Eine Seite wird abgenommen, während ein Pfad aus ihren `sources` keine Datei findet. **Abhilfe:** Korrigieren Sie den Pfad oder stellen Sie die Datei wieder her und wiederholen Sie `accept --dry-run`. |
| `DOCUMENTATION_STRICT_SECTION_BLOCKED` | Ein Abschnitt aus `documentation_tracking.strict_sections` enthält eine Seite mit dem Status `changed` oder `missing`; der Build und `docara documentation status` brechen ab. **Abhilfe:** Aktualisieren Sie die genannten Seiten und nehmen Sie sie mit `docara documentation accept` ab, oder entfernen Sie den Abschnitt aus `strict_sections`. |
| `DOCUMENTATION_LINKAGE_RELEASE_MISMATCH` | Warnung: Das Verzeichnis in `linkage.inventory` gehört nicht zu dem in `simai-framework.lock.json` festgeschriebenen Release. **Abhilfe:** Verwenden Sie das Komponentenverzeichnis des festgeschriebenen Releases. |
| `DOCUMENTATION_PLAN_ID_INVALID`, `DOCUMENTATION_PLAN_INVALID`, `DOCUMENTATION_PLAN_HASH_MISMATCH`, `DOCUMENTATION_PLAN_COLLISION` | Der Plan unter `.docara/documentation-plans/` stimmt nicht mit der Prüfsumme überein, ist beschädigt oder existiert bereits. **Abhilfe:** Übergeben Sie die genaue `plan_id` aus `--dry-run` oder erstellen Sie einen neuen Plan. |
| `DOCUMENTATION_PLAN_STALE` | Seite oder Quelle wurde nach `--dry-run` geändert. **Abhilfe:** Wiederholen Sie `--dry-run` und wenden Sie den neuen Plan an. |
| `DOCUMENTATION_PAGE_INVALID`, `DOCUMENTATION_INPUT_UNSAFE` | Die Seite oder Quelldatei ist ein Link oder liegt außerhalb des Projekts. **Abhilfe:** Ersetzen Sie den Link durch eine reguläre Datei im Projekt. |
| `DOCUMENTATION_WRITE_FAILED`, `DOCUMENTATION_WRITE_PATH_UNSAFE`, `DOCUMENTATION_WRITE_CASE_COLLISION` | Die Datei konnte nicht geschrieben werden. Berechtigungen fehlen, der Pfad führt über einen Link oder unterscheidet sich von einem vorhandenen Pfad nur durch Groß- und Kleinschreibung. **Abhilfe:** Korrigieren Sie Pfad oder Berechtigungen und versuchen Sie es erneut. |
| `DOCUMENTATION_SOURCE_COMPATIBILITY_ADAPTER` | Warnung: Die festgeschriebene Version von SIMAI Framework liefert keine eigene Beschreibung zur Verfolgung mit. Docara erstellt sie aus den mitgelieferten Framework-Regeln. **Abhilfe:** Es ist kein Eingriff erforderlich. Die Warnung entfällt bei einem Framework-Stand mit eigener Beschreibung. |

## Lokaler MCP-Adapter

| Code | Ursache und Abhilfe |
| --- | --- |
| `MCP_METHOD_NOT_FOUND`, `MCP_TOOL_UNKNOWN` | Der Client hat eine von Docara nicht unterstützte Methode oder ein unbekanntes Werkzeug aufgerufen. **Abhilfe:** Rufen Sie mit `tools/list` die Liste der verfügbaren Werkzeuge ab und verwenden Sie nur diese. |
| `MCP_WRITE_CAPABILITY_REQUIRED` | Der MCP-Adapter läuft im Lesemodus und kann den Plan nicht anwenden. **Abhilfe:** Prüfen Sie den Plan und starten Sie den lokalen MCP-Adapter mit `--allow-writes` neu. |

## Siehe auch

- [SDK für Entwickler und KI-Agenten](/de/development/developer-sdk/)
- [Befehle](/de/reference/cli/)
- [Aktualität der Dokumentation](/de/authoring/documentation-tracking/)
- [Fehlercodes](/de/reference/errors/)
