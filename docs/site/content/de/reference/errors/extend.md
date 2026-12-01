---
description: "Fehlercodes für Menüs und Layoutbereiche, eigene Seitenschalen, Projektkomponenten, Layouts in design/ und Kompositionsrezepte mit Ursachen und Abhilfen."
tags: [error, layout, regions, smart, design, recipe, binding]
---

# Fehler bei Gestaltung und Erweiterungen

Diese Fehler betreffen den Aufbau der Seite: Menüs, Layoutbereiche, eigene Abschnitte der Seitenschale, Projektkomponenten in `smart/`, Layouts und Abschnitte in `design/` sowie Kompositionsrezepte. Siehe [Layoutbereiche](/de/settings/layout-and-regions/) und [Oberfläche zusammenstellen](/de/development/composition/).

## Menü und Layout

| Code | Ursache und Abhilfe |
| --- | --- |
| `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` | Das Menü ist tiefer als vier Ebenen verschachtelt. **Abhilfe:** Verschieben Sie tiefer liegende Seiten nach oben oder fassen Sie Abschnitte zusammen. |
| `DECLARATIVE_CONTAINER_MAX_INVALID` | `layout.container.max` ist keine ganze Zahl von 1 bis 8. **Abhilfe:** Geben Sie eine ganze Zahl von 1 bis 8 an. Für die meisten Websites eignet sich `7`. |
| `DECLARATIVE_CONTENT_GAP_INVALID` | `layout.content.gap` ist keine ganze Zahl von 0 bis 8. **Abhilfe:** Nutzen Sie für einen gewöhnlichen Artikel `0`, für eine Landingpage einen Wert bis 8. |
| `DECLARATIVE_REQUIRED_REGION_DISABLED` | Der Hauptbereich `main` ist deaktiviert. **Abhilfe:** Entfernen Sie `layout.regions.main.enabled: false`. |
| `DECLARATIVE_LAYOUT_CONFIGURATION_INVALID` | `layout.key` nennt ein nicht registriertes Layout. **Abhilfe:** Verwenden Sie `docara.docs` oder ein Projektlayout aus `design/layouts/`. |
| `DECLARATIVE_SHELL_BRANDING_INVALID` | Ein Logo für das dunkle Theme ist ohne primäres Logo angegeben oder der Modus `logo` ist ohne Logodatei gewählt. **Abhilfe:** Geben Sie das primäre Logo im Abschnitt `brand` an. |

## Eigener Aufbau eines Bereichs

Die Bereiche in `layout.regions.<Bereich>.sections` setzen sich aus Abschnitten und Blöcken zusammen.

| Code | Ursache und Abhilfe |
| --- | --- |
| `DECLARATIVE_REGION_UNKNOWN` | `layout.regions` nennt einen Bereich, den das Layout nicht enthält. **Abhilfe:** Verwenden Sie `header`, `sidebar`, `main`, `outline` oder `footer`. |
| `DECLARATIVE_REGION_CONFIGURATION_INVALID`, `DECLARATIVE_REGION_SECTION_INVALID`, `DECLARATIVE_REGION_BLOCK_INVALID`, `DECLARATIVE_REGION_ELEMENT_INVALID` | Die Beschreibung eines Bereichs, Abschnitts oder Blocks ist kein Objekt, enthält ein unbekanntes Feld oder enthält keine `id` bzw. `section`. **Abhilfe:** Vergleichen Sie den Eintrag mit dem Beispiel unter [Eigener Aufbau eines Bereichs](/de/settings/layout-and-regions/#eigene-bereiche-zusammenstellen). |
| `DECLARATIVE_REGION_SECTION_LIMIT_EXCEEDED`, `DECLARATIVE_REGION_BLOCK_LIMIT_EXCEEDED` | Ein Bereich enthält mehr als 8 Abschnitte oder ein Abschnitt mehr als 12 Blöcke. **Abhilfe:** Fassen Sie Einträge zusammen oder entfernen Sie überzählige. |
| `DECLARATIVE_SECTION_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_BLOCK_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_DOCUMENT_NODE_ID_DUPLICATED` | Zwei Elemente haben dieselbe `id`. **Abhilfe:** Geben Sie jedem Abschnitt und jedem Block eine eigene `id`. |
| `DECLARATIVE_DOCUMENT_REGION_MANAGED` | Der Seiteninhalt belegt den Bereich `main`. Eine Konfiguration mit Abschnitten ist hier unzulässig. **Abhilfe:** Entfernen Sie `sections` aus `main`. |
| `DECLARATIVE_SECTION_CAPABILITY_MISMATCH`, `DECLARATIVE_SECTION_REGION_FORBIDDEN` | Der Abschnitt passt nicht zum Bereich. **Abhilfe:** Platzieren Sie ihn in einem dafür vorgesehenen Bereich. Die Zuordnung zeigt `docara atlas --json`. |
| `DECLARATIVE_BLOCK_SECTION_FORBIDDEN`, `DECLARATIVE_BLOCK_SLOT_FORBIDDEN`, `DECLARATIVE_REGION_BLOCK_KIND_FORBIDDEN`, `DECLARATIVE_BLOCK_PAYLOAD_MISMATCH` | Der Block ist für diesen Abschnitt oder diesen Platz nicht zugelassen oder seine Daten passen nicht zum Typ. **Abhilfe:** Verwenden Sie `shell.element` oder `shell.smart` und vergleichen Sie die Felder mit dem Beispiel. |
| `DECLARATIVE_ELEMENT_INVALID`, `DECLARATIVE_ELEMENT_HREF_FORBIDDEN`, `DECLARATIVE_ELEMENT_HREF_INVALID`, `DECLARATIVE_ELEMENT_ARIA_LABEL_INVALID` | Ein `shell.element` ist ungültig. Mögliche Ursachen sind `href` bei einem anderen Element als einem Link, ein externes Linkziel oder eine leere Beschriftung für Screenreader. **Abhilfe:** Verwenden Sie `href` nur bei `a`, geben Sie einen vom Website-Stamm ausgehenden Pfad an und ergänzen Sie die Beschriftung. |
| `DECLARATIVE_REGION_SET_PASSPORT_INVALID`, `SET_PASSPORT_PACKAGE_UNKNOWN`, `SET_PASSPORT_INVALID` | Der Block `shell.set-passport` ist ungültig, steht außerhalb der Fußzeile oder nennt ein Paket, das in `simai-framework.lock.json` kein Komponentenset ist. Auch eine unlesbare `set.json` oder ein fehlender Set-Name in dieser Datei löst den Fehler aus. **Abhilfe:** Platzieren Sie den Block in `footer`, setzen Sie `package` auf den Set-Namen aus der Lockdatei und `history` auf einen Pfad ab dem Website-Stamm. Bei einem Fehler in `set.json` binden Sie das Set-Paket neu ein. |
| `DECLARATIVE_VIEW_UTILITY_NOT_ALLOWED` | `utilities` nennt eine Klasse, die im festgeschriebenen Stand von SIMAI Framework fehlt. **Abhilfe:** Verwenden Sie Klassen aus der [Framework-Utility-Referenz](https://ui.simai.io/). |
| `DECLARATIVE_AUTHOR_EXECUTABLE_SURFACE_FORBIDDEN` | Ein Feld in `layout` ähnelt einer Vorlage oder enthält Code. Beispiele sind Namen mit `template`, `html`, `script`, `style`, `php` oder `path` und Werte mit `<script`, `<style`, `<?php` oder `javascript:`. In den Einstellungen können nur registrierte Bestandteile ausgewählt werden. **Abhilfe:** Entfernen Sie das Feld und hinterlegen Sie eigenes Markup als Abschnitt in `design/`. |

## Datenbindungen der Seitenschale

| Code | Ursache und Abhilfe |
| --- | --- |
| `DECLARATIVE_REGION_BINDING_FORBIDDEN`, `DECLARATIVE_BINDING_CAPABILITY_MISMATCH` | `bind` nennt eine unbekannte oder für diesen Bereich ungeeignete Bindung. **Abhilfe:** Wählen Sie eine Bindung für den entsprechenden Bereich aus `docara atlas --json`. |
| `BINDING_SMART_MISMATCH`, `BINDING_PRESENTATION_FORBIDDEN` | Die Bindung kann diese Komponente oder Ansicht nicht mit Daten versorgen. **Abhilfe:** Wählen Sie eine für die Bindung angegebene Komponente und Ansicht. |
| `BINDING_OWNED_PROP_COLLISION` | Ein von der Bindung gesetzter Parameter ist zusätzlich manuell angegeben. **Abhilfe:** Entfernen Sie ihn aus `props`. |

## Projekt-Komponenten

Projektkomponenten liegen in `smart/<Name>/`. Mit `docara scaffold smart <Name> --dry-run` erstellen Sie ein Gerüst.

| Code | Ursache und Abhilfe |
| --- | --- |
| `SMART_PROJECT_NAMESPACE_RESERVED` | Der Namensraum `ui` oder `docara` ist für integrierte Komponenten reserviert. **Abhilfe:** Wählen Sie für `smart.namespace` einen anderen Namen, etwa `project`. |
| `SMART_PROVIDER_NAMESPACE_INVALID`, `SMART_PROVIDER_NAMESPACE_REQUIRED`, `SMART_PROVIDER_NAMESPACE_NOT_OWNED`, `SMART_PROVIDER_NAMESPACE_COLLISION` | Der Komponentenname beginnt nicht mit dem Projektnamensraum oder überschneidet sich mit einem fremden Namen. **Abhilfe:** Benennen Sie das Verzeichnis nach `smart/<Namensraum>.<Name>/`, etwa `smart/project.notice/`. |
| `SMART_PROVIDER_JSON_INVALID`, `SMART_MANIFEST_INVALID`, `DECLARATIVE_SMART_MANIFEST_INVALID` | `manifest.json` oder die Ansichtsdatei enthält ungültiges JSON oder es fehlen Felder, etwa die Beispielparameter für den Atlas. **Abhilfe:** Führen Sie `docara validate smart <Name>` aus und korrigieren Sie das genannte Feld. |
| `SMART_PROVIDER_TEMPLATE_REQUIRED` | Im Komponentenverzeichnis `template/` fehlt eine Vorlage mit der Endung `.php` oder `.blade.php`. **Abhilfe:** Ergänzen Sie eine Vorlage, etwa `template/default.php`. |
| `SMART_PROVIDER_ASSET_INVALID` | Der Pfad zu einem Stylesheet oder Skript im Abschnitt `assets` der `manifest.json` ist keine Zeichenkette oder die Datei fehlt. **Abhilfe:** Legen Sie die Datei im Komponentenverzeichnis ab und geben Sie den Pfad als Zeichenkette an. |
| `SMART_PROVIDER_ALIASES_INVALID` | Die zusätzlichen Komponentennamen in `extensions.docara.aliases` sind ungültig. **Abhilfe:** Verwenden Sie ein Objekt wie `{"anderer.name": "Grund"}` und geben Sie eine nichtleere Begründung an. |
| `SMART_PROVIDER_ROOT_UNSAFE`, `SMART_PROVIDER_PATH_UNSAFE`, `SMART_PROVIDER_SYMLINK_FORBIDDEN` | Das Komponentenverzeichnis enthält einen symbolischen Link oder ein Pfad führt aus `smart/` heraus. **Abhilfe:** Verwenden Sie reguläre Dateien im Komponentenverzeichnis. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | Seite oder Befehl nennt eine unbekannte Komponente, meist wegen eines Tippfehlers nach `:::`. **Abhilfe:** Wählen Sie den Namen aus `docara list smart`. |
| `DECLARATIVE_COMPOSITE_PRESET_UNKNOWN`, `DECLARATIVE_COMPOSITE_PRESET_INVALID` | Das Preset der zusammengesetzten Komponente fehlt oder ist keine Zeichenkette. **Abhilfe:** Wählen Sie einen Preset-Namen aus `docara inspect smart <Name> --json`. |
| `DECLARATIVE_COMPOSITE_PROPS_INVALID`, `DECLARATIVE_COMPOSITE_MANIFEST_INVALID` | Die Parameter der zusammengesetzten Komponente passen nicht zu ihrer Beschreibung oder die Beschreibung ist beschädigt. **Abhilfe:** Vergleichen Sie die Parameter mit `docara inspect smart <Name> --json`. |

## Projektlayouts und Abschnitte

Eigene Layouts, Ansichten, Abschnitte und Blöcke liegen in `design/layouts/`, `design/views/`, `design/sections/` bzw. `design/blocks/`.

| Code | Ursache und Abhilfe |
| --- | --- |
| `DESIGN_PROJECT_NAMESPACE_RESERVED` | Der Namensraum `docara`, `content`, `shell` oder `ui` ist reserviert. **Abhilfe:** Verwenden Sie den Projektnamensraum. |
| `DESIGN_ARTIFACT_JSON_INVALID` | Eine Datei unter `design/` enthält ungültiges JSON. **Abhilfe:** Korrigieren Sie die Syntax. |
| `DESIGN_ARTIFACT_ID_INVALID`, `DESIGN_VIEW_ID_INVALID` | Der Dateiname oder die `id` ist ungültig. **Abhilfe:** Benennen Sie Ansichten nach `layout.<Namensraum>.<Name>` oder `section.<Namensraum>.<Name>`. |
| `DESIGN_ARTIFACT_NAMESPACE_FORBIDDEN`, `DESIGN_NAMESPACE_COLLISION` | Die Beschreibung verwendet einen fremden Namensraum. **Abhilfe:** Verwenden Sie den Projektnamensraum. |
| `DESIGN_ARTIFACT_DUPLICATE` | Zwei Beschreibungen haben dieselbe `id`. **Abhilfe:** Benennen Sie eine um. |
| `DESIGN_ARTIFACT_PATH_INVALID`, `DESIGN_ARTIFACT_OUTSIDE_ROOT`, `DESIGN_PROVIDER_ROOT_INVALID`, `DESIGN_PROVIDER_ROOT_MISSING`, `DESIGN_PROVIDER_DIRECTORY_INVALID` | `design/` oder ein Unterverzeichnis fehlt oder ist ein Link. Auch eine Datei im falschen Unterverzeichnis führt zu diesem Fehler. **Abhilfe:** Legen Sie die Dateien in den regulären Verzeichnissen `design/layouts`, `views`, `sections` und `blocks` ab. |
| `DESIGN_DEFAULT_LAYOUT_INVALID` | Kein Layout oder mehrere Layouts sind als Standard deklariert. **Abhilfe:** Legen Sie genau ein Standardlayout fest. |
| `DESIGN_LAYOUT_VIEW_INVALID`, `DESIGN_LAYOUT_REGION_CONTRACT_INVALID`, `DECLARATIVE_LAYOUT_VIEW_REGIONS_MISMATCH` | Das Layout verweist auf eine fehlende Ansicht oder die Ansicht lässt einen Layoutbereich aus bzw. platziert ihn doppelt. **Abhilfe:** Platzieren Sie jeden Layoutbereich genau einmal in der Ansicht. |
| `DESIGN_SECTION_VIEW_INVALID`, `DESIGN_SECTION_SLOT_CONTRACT_INVALID`, `DESIGN_SECTION_REGION_CONTRACT_INVALID`, `DESIGN_SECTION_BLOCK_CONTRACT_INVALID`, `DECLARATIVE_SECTION_VIEW_SLOTS_MISMATCH` | Der Abschnitt verweist auf eine fehlende Ansicht oder einen fehlenden Block, seine Plätze stimmen nicht mit der Ansicht überein oder der Abschnitt passt nicht zum gewählten Bereich. **Abhilfe:** Prüfen Sie den Abschnitt mit `docara validate section <id>`. |
| `DESIGN_VIEW_TREE_INVALID`, `DECLARATIVE_VIEW_TAG_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_INVALID`, `DECLARATIVE_VIEW_UTILITY_INVALID`, `DECLARATIVE_VIEW_NODE_INVALID`, `DECLARATIVE_VIEW_TARGET_DUPLICATED` | Der Ansichtsbaum verwendet einen unzulässigen Tag oder ein unzulässiges Attribut, ist fehlerhaft aufgebaut oder platziert denselben Platz zweimal. **Abhilfe:** Verwenden Sie die von `docara schema view --json` aufgeführten Tags und Attribute. |
| `DECLARATIVE_DEFINITION_NOT_ALLOWED`, `DESIGN_ARTIFACT_NOT_FOUND` | Die angegebene Beschreibung ist nicht registriert. **Abhilfe:** Verwenden Sie eine `id` aus `docara list layout` oder den entsprechenden Listen für `view`, `section` oder `block`. |

## Kompositionsrezepte

Ein Kompositionsrezept (`composition_recipe` im Frontmatter) stellt eine Seite aus vorhandenen Bestandteilen zusammen.

| Code | Ursache und Abhilfe |
| --- | --- |
| `COMPOSITION_RECIPE_PAGE_CONTENT_CONFLICT` | Die Seite enthält neben ihrem Rezept eigenen Text. **Abhilfe:** Verschieben Sie sichtbaren Text in die Rezeptquellen. Lassen Sie in der Seitendatei nur das Frontmatter zwischen den `---`-Zeilen stehen. |
| `COMPOSITION_RECIPE_PLAN_PARITY_FAILED`, `COMPOSITION_RECIPE_DOCUMENT_INVALID` | Das Rezept verändert den Seitenplan, den es lediglich wiedergeben soll, oder die Seitenbeschreibung ist unvollständig. **Abhilfe:** Bauen Sie die gesamte Website neu. Melden Sie den Fehler, falls er erneut auftritt. |
| `COMPOSITION_RECIPE_LOCK_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_CONFLICT` | Ein anderer Build verarbeitet dasselbe Rezept. **Abhilfe:** Warten Sie sein Ende ab und versuchen Sie es erneut. |
| `COMPOSITION_RECIPE_SNAPSHOT_MISSING`, `COMPOSITION_RECIPE_SNAPSHOT_UNKNOWN`, `COMPOSITION_RECIPE_SNAPSHOT_INTEGRITY_FAILED`, `COMPOSITION_RECIPE_SNAPSHOT_COLLISION`, `COMPOSITION_RECIPE_HEAD_INVALID`, `COMPOSITION_RECIPE_HEAD_COLLISION`, `COMPOSITION_RECIPE_DIGEST_INVALID`, `COMPOSITION_RECIPE_PAGE_KEY_INVALID`, `COMPOSITION_RECIPE_RESULT_INVALID`, `COMPOSITION_RECIPE_ACTIVATION_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_REVISION_INVALID` | Das gespeicherte Rezeptergebnis ist beschädigt, wurde manuell geändert oder ließ sich nicht schreiben. **Abhilfe:** Entfernen Sie `.docara/composition-recipe/` im Projektstamm und führen Sie einen vollständigen Build aus. |

## Siehe auch

- [Layoutbereiche](/de/settings/layout-and-regions/)
- [Oberfläche zusammenstellen](/de/development/composition/)
- [Smart-Komponenten](/de/development/smart-components/)
- [Fehlercodes](/de/reference/errors/)
