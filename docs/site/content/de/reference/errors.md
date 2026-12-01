---
description: "Fehlercodes von Docara mit Ursachen und Abhilfen. So lesen Sie Fehlermeldungen, beheben Konfigurationsfehler und finden Codes zu einzelnen Bereichen."
tags: [error, errors, error-code, diagnostics]
---

# Fehlercodes

Bricht ein Build oder Befehl ab, gibt Docara einen Code in eckigen Klammern und eine kurze Erläuterung auf Englisch aus:

```text
[FRONT_MATTER_KEY_UNKNOWN] Supported keys: title, description, ... Source [content/de/start.md], line [3], column [1].
```

Der Code bleibt über Versionen und Sprachen hinweg gleich und eignet sich daher als Suchbegriff. Die Erläuterung nennt die betroffene Datei, Zeile oder das Feld. Befehle mit `--json` liefern denselben Code im Feld `code` der Diagnoseliste.

Korrigieren Sie die Quelldateien (Markdown, `docara.json`, `section.json`, `<page>.page.json`, `lang.json`, `redirects.json`) und starten Sie den Build erneut. Änderungen in `build_local` oder `build_production` gehen beim nächsten Build verloren.

## Bestandteile einer Diagnose

Jeder Fehler enthält einen stabilen Code und einen Schweregrad, einen zur Anzeige geeigneten Dateipfad und den JSON Pointer des Felds, bei Dateieingaben Zeile und Spalte sowie Zuständigkeit, Herkunft des Werts (Provenienz) und einen Hinweis zur Behebung. Die normale Ausgabe, `--json` und der optionale MCP-Adapter stellen dasselbe `OperationResult` auf unterschiedliche Weise dar.

```bash
docara doctor --json
docara atlas --json
docara inspect smart ui.dropdown --json
docara inspect page /de/start/component-model/ --json
docara schema smart --json
```

Der Build-Nachweis verknüpft die Seitenadresse mit der Kette der Quelldateien und Einstellungen, den Versionen der Engine und von SIMAI Framework, den Prüfsummen der Komponentenbeschreibungen, Vorlagen und Assets, der Prüfsumme des geparsten Dokuments und der Herkunft der Werte. Private absolute Pfade bleiben verborgen. Die Feldtabellen im Referenzteil verweisen für jedes Feld auf die genaue Stelle im Schema: `resources/schemas/<file>#<pointer>`.

Nennt eine Meldung eine Datei, korrigieren Sie zuerst den angegebenen Pfad, das Feld oder die Zeile. Wiederholen Sie dann `doctor` oder `validate`, die Vorschau und den Build. Korrigieren Sie die Quelle eines Werts in den Quelldateien. Lassen Sie den Build-Nachweis unverändert.

## Codes nach Bereich

| Bereich | Themen |
| --- | --- |
| [Fehler in Seiten und Markdown](/de/reference/errors/content/) | Frontmatter, Markdown-Blöcke, Komponenten und ihre Parameter, Inhaltsverzeichnis |
| [Fehler in den Website-Einstellungen](/de/reference/errors/site/) | Weiterleitungen, Sprachen und Übersetzungen, Suche, Hintergrundeffekte, 404-Seite, Website-Adresse, Theme, Markenauftritt und Portal |
| [Build-Fehler](/de/reference/errors/build/) | Projektstamm und Pfade, Konfigurationsebenen, erneuter Build einer einzelnen Seite, Ausgabedateien und Austausch des Build-Verzeichnisses |
| [Fehler der Entwicklerwerkzeuge](/de/reference/errors/developer/) | Die Befehle `scaffold`, `preview`, `qa`, `documentation` und der lokale MCP-Adapter |
| [Fehler bei der Bereitstellung von SIMAI Framework](/de/reference/errors/framework/) | Lockdatei `simai-framework.lock.json`, Presets, Ladewarnungen und Prüfung der Framework-Dateien |
| [Fehler bei Gestaltung und Erweiterungen](/de/reference/errors/extend/) | Menüs und Layoutbereiche, eigene Zusammenstellung der Seitenschale, Datenbindungen, Projektkomponenten, Layouts und Abschnitte sowie Kompositionsrezepte |
| [Update-Fehler](/de/reference/errors/upgrade/) | Der Befehl `upgrade` und das zugehörige Rollback |
| [Prüfkennzeichen der statischen Ausgabe](/de/reference/errors/verify-static/) | Kennzeichen von `verify-static`, die mit `@` beginnen |
| [Fehler bei der Dokumentationsqualität](/de/reference/errors/quality/) | Befunde von `docara qa report` zu Vollständigkeit, Aktualität, Auffindbarkeit, Lesbarkeit, Barrierefreiheit und Links |
| [Interne Fehler](/de/reference/errors/internal/) | Interne Prüfungen von Docara, Umgang mit Befunden und Kennzeichen erfolgreicher Prüfungen |

## Allgemeine Codes

Diese Codes können in jedem Projekt auftreten. Sie betreffen Konfigurationsdateien und die Verzeichnisstruktur.

| Code | Ursache und Abhilfe |
| --- | --- |
| `JSON_INVALID` | Die Konfigurationsdatei enthält ungültiges JSON, etwa ein überzähliges oder fehlendes Komma, einfache Anführungszeichen oder einen Kommentar. **Abhilfe:** Öffnen Sie die angegebene Datei und korrigieren Sie die Syntax. Ein Editor mit JSON-Prüfung zeigt die genaue Stelle. |
| `JSON_OBJECT_REQUIRED` | Die Datei enthält ein Array, eine Zeichenkette oder eine Zahl statt eines Objekts `{...}`. **Abhilfe:** Umschließen Sie die Einstellungen mit geschweiften Klammern. |
| `SCHEMA_VALIDATION_FAILED` | Das Feld ist unbekannt, hat den falschen Typ oder enthält einen nicht zugelassenen Wert. Die Meldung nennt den JSON Pointer, etwa `/settings/theme`. **Abhilfe:** Vergleichen Sie das Feld mit der Referenz für [Website-Einstellungen](/de/reference/docara-json/), [Abschnitte](/de/reference/section-and-page/) oder [Seiten](/de/reference/section-and-page/). Entfernen Sie unbekannte Felder. |
| `FILE_NOT_FOUND` | Eine Pflichtdatei fehlt: `docara.json` oder eine darin referenzierte Datei wie `simai-framework.lock.json`. **Abhilfe:** Führen Sie den Befehl im Website-Verzeichnis aus oder stellen Sie die Datei wieder her. Der Pfad in `framework_lock` ist relativ zum Website-Verzeichnis. |
| `SYMLINK_FORBIDDEN`, `ROOT_SYMLINK_FORBIDDEN` | Der Inhaltspfad oder das Website-Verzeichnis selbst führt über einen symbolischen Link. **Abhilfe:** Ersetzen Sie den Link durch ein echtes Verzeichnis oder eine Datei. Docara folgt keinen solchen Links, damit der Build keine projektfremden Dateien liest. |
| `PATH_ESCAPE_FORBIDDEN` | Ein konfigurierter Pfad führt aus dem Website-Verzeichnis heraus, etwa über `../`. **Abhilfe:** Geben Sie einen Pfad innerhalb des Projekts an. |
| `CONTENT_ROOT_INVALID`, `CONTENT_ROOT_NOT_FOUND` | `content_root` ist leer, unsicher oder verweist auf ein fehlendes Verzeichnis. **Abhilfe:** Geben Sie einen relativen Pfad zu einem vorhandenen Verzeichnis mit Markdown-Dateien an, etwa `content`. |
| `PAGE_EXTENSION_INVALID` | Die Seite hat eine andere Endung als `.md` oder `.markdown`. **Abhilfe:** Benennen Sie die Datei um. |
| `PAGE_OUTSIDE_CONTENT_ROOT` | Die Seite liegt außerhalb von `content_root`. **Abhilfe:** Verschieben Sie die Seite ins Verzeichnis der Inhalte oder korrigieren Sie `content_root`. |
| `PORTABLE_OUTPUT_COLLISION`, `PAGE_SOURCE_ROUTE_AMBIGUOUS` | Zwei Seiten haben dieselbe Adresse, etwa `guide.md` und `guide/index.md`. **Abhilfe:** Behalten Sie eine der beiden Seiten oder benennen Sie die zweite um. |
| `FILE_INVALID` | Ein konfigurierter Pfad verweist etwa auf ein Verzeichnis statt auf eine reguläre Datei. **Abhilfe:** Geben Sie einen Dateipfad an. |
| `PAGE_SOURCE_EXTENSION_INVALID` | Eine Seite im Verzeichnis der Inhalte hat nicht die Endung `.md`. **Abhilfe:** Geben Sie der Datei die Endung `.md`. |
| `PAGE_SOURCE_PATH_INVALID`, `PAGE_SOURCE_OUTSIDE_LOCALE_ROOT` | Der Seitenpfad enthält `..` oder führt aus dem Sprachverzeichnis heraus. **Abhilfe:** Legen Sie die Seite innerhalb des Sprachverzeichnisses ab. |
| `PAGE_SOURCE_LOCALE_ROOT_MISSING` | Das für eine Sprache in `locales` angegebene Verzeichnis der Inhalte fehlt. **Abhilfe:** Erstellen Sie das Verzeichnis oder korrigieren Sie `content_root` für die Sprache. |
| `PAGE_SOURCE_SYMLINK_FORBIDDEN` | Das Verzeichnis der Inhalte enthält einen symbolischen Link. **Abhilfe:** Ersetzen Sie ihn durch die tatsächliche Datei oder das Verzeichnis. |
| `PAGE_SLUG_INVALID` | Der `slug` der Seite enthält unzulässige Zeichen oder `..`. **Abhilfe:** Verwenden Sie lateinische Kleinbuchstaben, Ziffern, `-` und `/`. |
| `PAGE_SLUG_RESERVED` | Der `slug` belegt eine für Docara reservierte Adresse wie `_docara`. **Abhilfe:** Wählen Sie eine andere Adresse. |
| `PAGE_DRAFT_NOT_PUBLISHED` | Ein Einzelbuild (`--page`) wurde für einen Entwurf mit `draft: true` angefordert. **Abhilfe:** Entfernen Sie `draft` oder bauen Sie eine andere Seite. |
| `PAGE_ROUTE_UNKNOWN` | Für die übergebene Adresse gibt es keine Seite. **Abhilfe:** Prüfen Sie die Adresse. Sie muss mit `/` beginnen und enden, etwa `/de/start/`. |
| `SECTION_DESCRIPTOR_LEGACY_NAME` | Die Abschnittsdatei trägt den alten Namen `_section.json`. **Abhilfe:** Benennen Sie sie in `section.json` um. Behalten Sie nur die neue Datei. |
| `COMPOSITION_RECIPE_RUNTIME_REQUIRED` | Der Befehl `node` oder der Code zur Seitenkomposition von SIMAI Framework fehlt. Der Build benötigt Node.js 20 oder neuer, die gebaute Website läuft ohne Node.js. **Abhilfe:** Installieren Sie Node.js 20 oder neuer oder setzen Sie den Pfad in `DOCARA_NODE_BINARY`. |
| `PORTABLE_PAGE_TRANSFORM_FAILED` | Ein Befehl aus `page_transforms` wurde mit einem Fehler beendet. Die Meldung enthält Exitcode und Ausgabe. **Abhilfe:** Korrigieren Sie den Befehl oder seine Eingaben. Er erhält das Verzeichnis der gebauten Website als letztes Argument. |
| `PORTABLE_INCREMENTAL_BASE_MISSING` | Ein Einzelbuild (`--page`) wurde ohne vorhandenen vollständigen Build gestartet. **Abhilfe:** Führen Sie zuerst einen vollständigen Build ohne `--page` aus. |
| `AUTHORING_JSON_INVALID`, `AUTHORING_SCHEMA_INVALID`, `AUTHORING_FILE_UNSAFE`, `AUTHORING_RULE_CONFLICT`, `AUTHORING_PROFILE_UNKNOWN` | Fehler in `docara.authoring.json`: ungültiges JSON, ein Link anstelle einer Datei, zwei Regeln mit unterschiedlichen Profilen für dieselbe Seite oder ein unbekanntes Profil. **Abhilfe:** Siehe [Seitenprofile](/de/authoring/page-profiles/#fehler-in-der-konfiguration). |
| `AUTHORING_TEMPLATE_UNKNOWN`, `AUTHORING_TEMPLATE_INVALID`, `AUTHORING_RULE_INVALID`, `AUTHORING_TEMPLATE_OMIT_INVALID`, `PAGE_TEMPLATE_GENERATED_REGION_INVALID` | Fehler in den Seitenvorlagen: unbekannte Vorlage, doppelte ID oder Abschnittsüberschrift, Regel ohne Profil und Vorlage, ungültiges `template_omit` oder fehlende Gegenmarkierung für einen generierten Bereich. **Abhilfe:** Siehe [Seitenvorlagen](/de/authoring/page-templates/#fehler-in-der-konfiguration). |
| `PAGE_PROFILE_ONE_H1_MISSING`, `PAGE_PROFILE_INTRODUCTION_MISSING`, `PAGE_PROFILE_MULTIPLE_SECTIONS_MISSING`, `PAGE_PROFILE_MAIN_MATERIAL_MISSING`, `PAGE_PROFILE_ORDERED_STEPS_MISSING`, `PAGE_PROFILE_STRUCTURED_REFERENCE_MISSING`, `PAGE_PROFILE_ACTION_MISSING` | Warnung von `docara validate page`: Ein vom Profil vorgeschriebener Bestandteil fehlt. Der Build läuft weiter. **Abhilfe:** Ergänzen Sie den Bestandteil oder wechseln Sie das Profil. Siehe [Seitenprofile](/de/authoring/page-profiles/#profile-und-ihre-prüfkriterien). |
| `PAGE_PROFILE_INFERRED` | Hinweis von `docara validate page`: Die Seite hat kein Profil. Docara hat eines aus Pfad und Inhalt abgeleitet. Der Build läuft weiter. **Abhilfe:** Trifft die Zuordnung zu, ergänzen Sie `profile:` im Frontmatter. Siehe [Seitenprofile](/de/authoring/page-profiles/#wenn-kein-profil-angegeben-ist). |
| `PAGE_EDITORIAL_REVIEW_REQUIRED` | Erinnerung von `docara validate page`: Die inhaltlichen Fragen zum Profil erfordern eine Prüfung durch einen Menschen. **Abhilfe:** Gehen Sie die Fragen im Bericht durch. Die Meldung ist kein Fehler. |
| `PAGE_TEMPLATE_SECTION_MISSING`, `PAGE_TEMPLATE_SECTION_UNKNOWN`, `PAGE_TEMPLATE_SECTION_ORDER` | Hinweis von `docara validate page`: Die `##`-Abschnitte weichen von der Vorlage ab. Ein Pflichtabschnitt fehlt, ein zusätzlicher Abschnitt ist vorhanden oder die Reihenfolge stimmt nicht. Der Build läuft weiter. **Abhilfe:** Passen Sie die Abschnitte an die Vorlage an oder führen Sie bewusst ausgelassene Abschnitte in `template_omit` auf. Siehe [Seitenvorlagen](/de/authoring/page-templates/#was-docara-validate-page-prüft). |
| `PAGE_TEMPLATE_EXAMPLE_MISSING`, `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | Hinweis von `docara validate page`: In einem Abschnitt oder unter seiner `###`-Überschrift fehlt ein von der Vorlage gefordertes ausführbares Beispiel. **Abhilfe:** Fügen Sie einen Block `:::example` hinzu. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | Hinweis von `docara validate page`: Ein generierter Abschnitt enthält Text außerhalb der Markierungen `<!-- docara:generated -->`. **Abhilfe:** Ändern Sie die Quelldatei oder das Programm, das den Abschnitt erzeugt, und führen Sie es erneut aus. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | Hinweis von `docara validate page`: Die Vorlage enthält keine Überschriften in der Seitensprache. Die Seite wird daher nicht geprüft. **Abhilfe:** Ergänzen Sie die Überschriften für diese Sprache im Feld `heading` der Vorlagenabschnitte. |
| `QA_DRY_RUN_REQUIRED` | `docara qa` wurde ohne den Typ `report` oder `review-packet` und ohne `--dry-run` mit einer konkreten `--page` aufgerufen. **Abhilfe:** Verwenden Sie `docara qa report` für die Qualitätsbewertung oder `docara qa <Typ> <id> --dry-run --page=<Pfad>` für einen Browsertest. |

## Wenn ein Code in der Referenz fehlt

Die Referenz beginnt mit den Codes, die Autoren und Website-Verantwortlichen am häufigsten begegnen. Weitere interne Prüfungen zu Build, Smart-Komponenten und Framework-Lockdatei sind bisher nur in den jeweiligen Fehlermeldungen erklärt. Die Liste undokumentierter Codes steht im Docara-Repository in `docs/diagnostic-code-coverage.json` und wird zusammen mit dem Code aktualisiert.

Lesen Sie die Erläuterung nach dem Code. Sie nennt meist Datei und Feld. Brauchen Sie weitere Hilfe, öffnen Sie die [Fehlerbehebung](/de/troubleshooting/) oder stellen Sie im [Docara-Repository](https://github.com/simai/docara/issues) eine Frage mit dem vollständigen Fehlertext.
