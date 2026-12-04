---
description: "Build-Fehler zu Projektstamm und Pfaden, Konfigurationsebenen, Einzelbuilds, Ausgabedateien und Build-Verzeichnis mit Ursachen und Abhilfen."
tags: [error, build, page, path, build-folder]
---

# Build-Fehler

Diese Fehler treten auf, wenn Docara das Projekt liest und das Ergebnis schreibt: bei `build`, `serve` und beim erneuten Bauen einer einzelnen Seite mit `build --page`. Fehler im Seitentext sind unter [Fehler in Seiten und Markdown](/de/reference/errors/content/) beschrieben.

## Projektstamm und Pfade

Der Projektstamm ist das Verzeichnis mit `docara.json`. Alle Pfade in der Konfiguration sind relativ zu diesem Verzeichnis.

| Code | Ursache und Abhilfe |
| --- | --- |
| `ROOT_NOT_FOUND`, `PORTABLE_ROOT_INVALID` | Das Projektverzeichnis fehlt oder ist nicht lesbar. **Abhilfe:** Starten Sie den Befehl im Verzeichnis mit `docara.json` oder geben Sie den Pfad zu diesem Verzeichnis an. |
| `ROOT_PATH_INVALID` | Der Projektpfad ist leer oder enthält `..`. **Abhilfe:** Geben Sie den Pfad zum Projektverzeichnis ohne Verweise auf übergeordnete Verzeichnisse an. |
| `ABSOLUTE_PATH_FORBIDDEN` | Die Konfiguration enthält einen absoluten Pfad wie `/Users/…/content`. **Abhilfe:** Geben Sie den Pfad relativ zum Projektstamm an, etwa `content/de`. |
| `RELATIVE_PATH_INVALID` | Der konfigurierte Pfad ist leer oder enthält einen umgekehrten Schrägstrich `\`. **Abhilfe:** Verwenden Sie `/`, etwa in `content/de`. |
| `PORTABLE_FILE_READ_FAILED` | Die Seitendatei ist nicht lesbar. **Abhilfe:** Prüfen Sie, ob die Datei vorhanden ist und Leserechte bestehen. |

## Konfigurationsebenen

Die Einstellungen ergeben sich aus `docara.json`, `section.json` und `<Seite>.page.json`. Wie Sie einen Zweig zurücksetzen, erklärt [Website, Abschnitt und Seite](/de/settings/levels-and-inheritance/#reihenfolge-der-vererbung).

| Code | Ursache und Abhilfe |
| --- | --- |
| `CONFIGURATION_ROOT_INVALID` | Die Konfigurationsdatei enthält etwa ein Array oder eine Zeichenkette statt eines JSON-Objekts. **Abhilfe:** Beginnen Sie die Datei mit `{` und schließen Sie sie mit `}`. |
| `RESET_DIRECTIVE_INVALID` | `$reset` ist nicht auf `true` gesetzt oder neben `$value` stehen weitere Schlüssel. **Abhilfe:** Verwenden Sie `{"$reset": true}` oder `{"$reset": true, "$value": {…}}` ohne weitere Schlüssel. |

## Eine einzelne Seite erneut bauen

`docara build --page /de/abschnitt/seite/` aktualisiert eine Seite in einem vorhandenen vollständigen Build. Ist dieser veraltet oder betrifft eine Änderung weitere Seiten, bricht der Befehl ab, damit die Website insgesamt konsistent bleibt.

| Code | Ursache und Abhilfe |
| --- | --- |
| `PORTABLE_PAGE_SELECTOR_INVALID` | Die Seitenadresse ist keine öffentliche Route. **Abhilfe:** Geben Sie eine Adresse mit `/` am Anfang und Ende an, etwa `/de/components/inline/badge/`. |
| `PORTABLE_PAGE_NOT_FOUND` | Im letzten vollständigen Build gibt es unter dieser Adresse keine Seite, etwa nach dem Anlegen oder Umbenennen einer Seite. **Abhilfe:** Führen Sie einen vollständigen Build aus. |
| `PORTABLE_INCREMENTAL_BUILD_PURPOSE_CHANGED` | Der vorhandene Build wurde für eine andere Umgebung erstellt. **Abhilfe:** Bauen Sie die Zielumgebung vollständig, bevor Sie einzelne Seiten erneut bauen. |
| `PORTABLE_INCREMENTAL_ENGINE_CHANGED` | Seit dem vollständigen Build wurden Docara oder seine Abhängigkeiten aktualisiert. **Abhilfe:** Führen Sie einen vollständigen Build aus. |
| `PORTABLE_INCREMENTAL_THEME_CHANGED` | Seit dem vollständigen Build hat sich das Theme der Website geändert. **Abhilfe:** Führen Sie einen vollständigen Build aus. |
| `PORTABLE_INCREMENTAL_EXAMPLE_CHANGED` | Ein gemeinsam verwendetes Beispiel aus `examples/` wurde geändert. Es kann auch auf anderen Seiten vorkommen. **Abhilfe:** Führen Sie einen vollständigen Build aus. |
| `PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE`, `PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID` | Im Build fehlen vollständige Seiteninformationen oder die Adresse der Seite hat sich geändert. **Abhilfe:** Führen Sie einen vollständigen Build aus. |
| `PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID`, `PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID`, `PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID`, `PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID`, `PORTABLE_INCREMENTAL_FRAMEWORK_ASSET_BASE_INVALID`, `PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID`, `PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID` | Gemeinsame Website-Daten fehlen oder sind beschädigt, etwa Komponentenkatalog, Rückverweise, Suche oder Beispiele. Meist stammt der Build aus einer älteren Version oder wurde unterbrochen. **Abhilfe:** Führen Sie einen vollständigen Build aus. |
| `PORTABLE_INCREMENTAL_BASE_COPY_FAILED` | Der vorhandene Build konnte nicht in ein temporäres Verzeichnis kopiert werden. **Abhilfe:** Prüfen Sie den freien Speicherplatz und die Berechtigungen am Build-Verzeichnis und versuchen Sie es erneut. |

## Dateien und Adressen in der Ausgabe

| Code | Ursache und Abhilfe |
| --- | --- |
| `PORTABLE_ASSET_OUTPUT_COLLISION` | Eine Inhaltsdatei belegt dieselbe Adresse wie eine interne Docara-Datei oder eine Seite, etwa unter `_docara/`. **Abhilfe:** Benennen Sie die Datei um oder verschieben Sie sie nach `assets/`. |
| `PORTABLE_ASSET_SOURCE_COLLISION` | Eine auf der Seite verlinkte Datei aus dem zentralen Verzeichnis `assets/` und eine Datei aus dem Sprachverzeichnis haben dieselbe Zieladresse, aber unterschiedliche Inhalte. **Abhilfe:** Benennen Sie eine der Dateien um. |
| `PORTABLE_LOCAL_ASSET_RECEIPT_UNSAFE` | Eine auf der Seite verlinkte Datei aus `/assets/` fehlt oder ist ein symbolischer Link oder Hardlink. **Abhilfe:** Legen Sie unter `assets/` eine reguläre Datei ab und bauen Sie die Website neu. |
| `PORTABLE_BUILD_LOCALE_MISMATCH` | Die Seite liegt im Verzeichnis einer anderen Sprache als der Sprache des Builds. **Abhilfe:** Prüfen Sie `content_root` für jede Sprache in `docara.json` und verschieben Sie die Seite in ihr Sprachverzeichnis. |

## Build-Verzeichnis schreiben und ersetzen

Docara baut die Website in einem temporären Verzeichnis. Erst wenn der neue Build fertig ist, ersetzt er den alten. Schlägt der Austausch fehl, stellt Docara den vorherigen Build wieder her.

| Code | Ursache und Abhilfe |
| --- | --- |
| `DESTINATION_OUTSIDE_SITE_FORBIDDEN` | Das Build-Verzeichnis liegt außerhalb des Projekts oder sein Name entspricht weder `build` noch `build_*`. **Abhilfe:** Bauen Sie in ein Verzeichnis `build_<Umgebung>` innerhalb des Projekts. |
| `DESTINATION_SYMLINK_FORBIDDEN` | Das Build-Verzeichnis ist ein symbolischer Link. **Abhilfe:** Ersetzen Sie den Link durch ein reguläres Verzeichnis. Kopieren Sie den fertigen Build, wenn Sie ihn an anderer Stelle veröffentlichen möchten. |
| `DESTINATION_INPUT_OVERLAP_FORBIDDEN` | Das Build-Verzeichnis entspricht einem Quellverzeichnis oder liegt darin, etwa in `content/`. **Abhilfe:** Wählen Sie ein separates Verzeichnis `build_<Umgebung>`. |
| `DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN` | Das Build-Verzeichnis oder das Verzeichnis für die Nachweise ist ein symbolischer Link. **Abhilfe:** Ersetzen Sie den Link durch ein reguläres Verzeichnis. Kopieren Sie den fertigen Build für die Veröffentlichung an einem anderen Ort. |
| `DESTINATION_ROLLBACK_PREPARE_FAILED`, `DESTINATION_PROMOTION_FAILED` | Der neue Build konnte den alten nicht ersetzen. Der alte Build wurde wiederhergestellt. **Abhilfe:** Prüfen Sie die Verzeichnisberechtigungen, schließen Sie Programme, die Dateien darin offen halten, und versuchen Sie es erneut. |
| `DESTINATION_PROMOTION_AND_RESTORE_FAILED` | Der neue Build konnte weder eingesetzt noch der vorherige wiederhergestellt werden. **Abhilfe:** Bauen Sie die Website vollständig neu, bevor Sie das Build-Verzeichnis veröffentlichen. |
| `DESTINATION_ROLLBACK_CLEANUP_FAILED` | Der Build ist fertig, aber die temporäre Kopie des vorherigen Builds ließ sich nicht löschen. **Abhilfe:** Entfernen Sie das Verzeichnis `<Build-Verzeichnis>.docara-rollback` oder `<Build-Verzeichnis>.docara.rollback` neben dem Build-Verzeichnis von Hand. |
| `DESTINATION_CANDIDATE_INVALID` | Das temporäre Verzeichnis des neuen Builds fehlt oder enthält keine Nachweise. **Abhilfe:** Wiederholen Sie den Build. Starten Sie für dasselbe Projekt jeweils nur einen Build. |
| `PORTABLE_BUILD_IN_PROGRESS` | Ein anderer Build schreibt bereits in dieses Verzeichnis, etwa weil `serve` und `build` gleichzeitig laufen. Der zweite Build bricht sofort ohne Änderungen ab. **Abhilfe:** Warten Sie den ersten Build ab und starten Sie den zweiten erneut. Die Datei `<Build-Verzeichnis>.docara-lock` neben dem Build-Verzeichnis kann bestehen bleiben. |
| `PORTABLE_BUILD_LOCK_FAILED` | Die Datei `<Build-Verzeichnis>.docara-lock`, die den laufenden Build kennzeichnet, konnte nicht geöffnet werden. **Abhilfe:** Prüfen Sie die Schreibrechte im Projektverzeichnis und versuchen Sie es erneut. |
| `BUILD_PURPOSE_UNSUPPORTED` | `verify-static` prüft eine Ausgabe, die etwa mit `serve` für die Vorschau erstellt wurde. **Abhilfe:** Bauen Sie die Website mit `docara build production` und prüfen Sie diesen Build. |
| `PORTABLE_DIAGNOSTIC_WRITE_FAILED`, `PORTABLE_PERFORMANCE_RECEIPT_WRITE_FAILED` | Der interne Build-Bericht konnte nicht geschrieben werden. **Abhilfe:** Prüfen Sie den freien Speicherplatz und die Schreibrechte und versuchen Sie es erneut. |
| `PORTABLE_PERFORMANCE_HTML_INVALID`, `PORTABLE_PERFORMANCE_PAGE_INVALID`, `PORTABLE_PERFORMANCE_PAGE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_OUTSIDE_BASE`, `PORTABLE_PERFORMANCE_RESOURCE_TRAVERSAL`, `PORTABLE_PERFORMANCE_RESOURCE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_URL_INVALID`, `PORTABLE_VENDOR_SELECTION_INPUT_INVALID` | Der Bericht zur Seitengröße konnte die gebaute Seite oder eine verlinkte Datei nicht lesen. Die Datei fehlt, liegt außerhalb von `base_url` oder wurde durch einen Link ersetzt. **Abhilfe:** Prüfen Sie `base_url` in `docara.json` und die Dateiverweise in den Projektvorlagen. Führen Sie anschließend einen vollständigen Build aus. |

## Siehe auch

- [Fehlercodes](/de/reference/errors/)
- [Befehle](/de/reference/cli/)
- [Website, Abschnitt und Seite](/de/settings/levels-and-inheritance/)
