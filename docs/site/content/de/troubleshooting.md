# Fehlerbehebung

Wählen Sie das beobachtete Symptom aus, korrigieren Sie die Markdown- oder JSON-Quelldatei und bauen Sie die Website erneut. Änderungen in `build_local` oder `build_production` gehen beim nächsten Build verloren.

Gibt ein Befehl einen Code in eckigen Klammern aus, etwa `[FRONT_MATTER_KEY_UNKNOWN]`, finden Sie Ursache und Abhilfe in der [Fehlercode-Referenz](/de/reference/errors/).

## Composer findet Version 3.x nicht

Die Meldung `Root composer.json requires simai/docara ^3.0, found simai/docara[... v2.18.2] but it does not match the constraint` bedeutet, dass Composer nur die Versionsreihe 2.x findet. Docara 3.x ist auf Packagist verfügbar. Meist enthält der Metadaten-Cache von Composer veraltete Einträge oder ein Eintrag unter `repositories` in der `composer.json` verweist auf das frühere Repository. Entfernen Sie einen solchen Verweis, leeren Sie den Cache und wiederholen Sie die Installation:

```bash
composer clear-cache
composer require simai/docara:^3.0
```

## Composer verlangt eine PHP-Erweiterung

Bei einer Meldung wie `simai/docara requires ext-intl * -> it is missing from your system` fehlt eine PHP-Erweiterung. Docara verwendet `ctype`, `dom`, `intl`, `json`, `libxml` und `mbstring`. Installieren Sie die fehlende Erweiterung für die von `php -v` angezeigte PHP-Version. Prüfen Sie mit `php -m`, ob sie geladen ist.

## `init` legt das Projekt nicht an

`Initialization requires an empty target directory` bedeutet, dass das Zielverzeichnis bereits Dateien enthält. Nach einem `composer require` dürfen `composer.json`, `composer.lock` und `vendor/` vorhanden sein. Auch `.git/`, `.gitignore`, `.gitattributes` und `.DS_Store` sind zulässig. Verschieben Sie andere Dateien aus dem Verzeichnis oder legen Sie das Projekt in einem leeren Verzeichnis an.

Bei `Detected an existing Docara project` besteht das Projekt bereits. Mit `docara update` aktualisieren Sie die von Docara verwalteten Projektdateien. Für den Wechsel auf eine neue Docara-Version verwenden Sie `docara upgrade`. Siehe [Docara aktualisieren](/de/build/update/).

## Der Build findet Node.js nicht

Der Code `COMPOSITION_RECIPE_RUNTIME_REQUIRED` bedeutet, dass der Befehl `node` nicht gefunden wurde. Beim Bauen führt Docara die Seitenkomposition von SIMAI Framework mit Node.js ab Version 20 aus. Installieren Sie Node.js oder geben Sie den Pfad zur ausführbaren Datei an:

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

Node.js wird nur auf dem Build-Rechner benötigt. Die fertige Website lässt sich statisch ausliefern.

## Der Build bricht bei der JSON-Prüfung ab

Suchen Sie in der Fehlermeldung nach dem Dateinamen, dem JSON Pointer und dem Code `SCHEMA_VALIDATION_FAILED`.

1. Prüfen Sie Kommas, Anführungszeichen und den Datentyp des Werts.
2. Schlagen Sie das Feld in der [Schema-Referenz](/de/reference/schemas/) nach.
3. Entfernen Sie unbekannte Felder, auch wenn sie erst für später vorgesehen sind.
4. Führen Sie `php vendor/bin/docara build local` erneut aus.

Haben Sie einen Abschnitt geändert, prüfen Sie die nächstgelegene `section.json`. Bei Änderungen an einer einzelnen Seite prüfen Sie die zugehörige `<page>.page.json` daneben.

Bei `SECTION_DESCRIPTOR_LEGACY_NAME` hat Docara den alten Dateinamen `_section.json` gefunden. Benennen Sie die in der Meldung angegebene Datei in `section.json` um. Nur dieser Name ist gültig. Weitere Codes zur Dateiprüfung finden Sie unter [Allgemeine Codes](/de/reference/errors/#allgemeine-codes).

## Die Seite erscheint ohne Formatierung

Öffnen Sie die Seite über die HTTP-Vorschau. Beim direkten Öffnen über `file://` fehlt der Webserver:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Prüfen Sie im Netzwerkbereich der Browser-Entwicklertools, ob das Core-CSS und -JavaScript der festgelegten Revision sowie die lokalen Dateien unter `_docara/framework` erfolgreich geladen werden. In ServBay oder einem anderen Webserver muss das Stammverzeichnis der Website auf `build_local` oder `build_production` zeigen. Die Projektquellen liegen außerhalb dieses Verzeichnisses.

## Nach einer Änderung erscheint die alte Version

Mit `--no-build` zeigt Docara den bereits vorhandenen Build. Beenden Sie die Vorschau mit `Ctrl+C` und starten Sie `serve` ohne diese Option:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Fordert Docara eine Bestätigung zum Leeren des Zielverzeichnisses an und lehnen Sie ab, startet die Vorschau nicht. So sehen Sie nicht versehentlich einen alten Build.

## Ein verschachtelter Pfad oder eine Komponente liefert 404

Verwenden Sie für die lokale Vorschau `docara serve`. Der integrierte, schreibgeschützte Router unterstützt lesbare URLs wie `/components/blocks/alert/` sowie Bezeichner mit Punkt.

Konfigurieren Sie einen externen Webserver so, dass er bei Verzeichnisanfragen die jeweilige `index.html` ausliefert. Verzichten Sie auf Umschreibungen auf PHP oder auf die Markdown-Quelldateien.

## Eine Komponente wird abgewiesen

Suchen Sie in der [Komponentenreferenz](/de/components/) nach dem genauen Bezeichner.

- Für einen Eintrag mit `supported` gibt es einen gültigen Aufruf und ein interaktives Beispiel.
- Bei einem nicht verfügbaren Eintrag finden Sie den Grund, eine sichere Alternative und die Voraussetzung für die Freigabe.
- Entfernen Sie unbekannte Eigenschaften aus dem Aufruf.
- `FRAMEWORK_PROP_MANAGED` bedeutet, dass Docara das Feld berechnet.
- Umgehen Sie `FRAMEWORK_COMPONENT_UNSUPPORTED` nicht mit einem ähnlich benannten Custom Element.

Die zugehörigen Fehlercodes sind unter [Komponenten und ihre Parameter](/de/reference/errors/content/#komponenten-und-ihre-parameter) beschrieben.

Die gültige Syntax jeder unterstützten Komponente finden Sie auf ihrer generierten Referenzseite. Frühere, manuell gepflegte Pfade sind dafür ungeeignet.

## Die Suche findet eine Seite nicht

Prüfen Sie, welche Einstellungen nach der Vererbung für die Seite gelten:

```json
{
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Bauen Sie die Website nach jeder Änderung neu. `search.enabled` aktiviert die Suchoberfläche. Mit `search.indexed: false` schließen Sie eine einzelne Seite vom Index aus.

## `verify-static` meldet einen fehlerhaften Link

Korrigieren Sie den Link im Markdown-Quelltext und wiederholen Sie den Produktionsbuild:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Verweisen Sie im Inhalt auf den fertigen Pfad `/section/page/`. Ein Dateiname wie `page.md` bezeichnet die Quelldatei. Bei einem Link mit `#fragment` prüfen Sie die tatsächliche `id` der Überschrift im fertigen HTML. Die Bedeutung der Markierungen `@...` im Bericht finden Sie unter [Build-Prüfung](/de/reference/errors/verify-static/).

## Die Seite mischt helle und dunkle Farben

Entfernen Sie eigene Klassen wie `theme-light` und `theme-dark` aus dem Markdown. Wählen Sie das Farbschema in den Leseeinstellungen, setzen Sie die Benutzerauswahl zurück und prüfen Sie den Modus `system`. Die Oberfläche sollte die Farbvariablen von SIMAI Framework verwenden. Fest eingetragene Farbwerte können den Wechsel des Farbschemas verhindern.

## Der Port für die Vorschau ist belegt

Beenden Sie den vorherigen Prozess mit `Ctrl+C` oder wählen Sie einen anderen Port:

```bash
php vendor/bin/docara serve local --host=localhost --port=8010
```

Für den Umzug einer bestehenden Website gibt es eine eigene [Migrationsanleitung](/de/migration/).
