---
description: "Docara-Befehle für Build, Prüfung, Vorschau, Updates und SDK. Führen Sie die Befehle im Website-Verzeichnis mit php vendor/bin/docara aus."
---

# CLI-Befehle

Führen Sie die Befehle im Website-Verzeichnis mit `docara.json` und `simai-framework.lock.json` über die lokale Installation `php vendor/bin/docara` aus. Sowohl `docara` ohne Argumente als auch `docara list` ohne Typ listen die Befehle auf. `docara --version` zeigt die installierte Version. Allgemeine Optionen von Symfony Console wie `--help`, `--quiet` und `--verbose` sind hier ausgelassen.

Bei Befehlen des Developer/AI SDK liefert `--json` das Ergebnis in einem stabilen, maschinenlesbaren Format zusammen mit einem Exitcode.

## `init`

```bash
php vendor/bin/docara init [path] [--template=minimal|showcase|set] [--lang=en|ru] [--set=<id>]
```

Erstellt ein Projekt in einem leeren Verzeichnis oder in einem Verzeichnis, das ausschließlich die geprüften lokalen Dateien `composer.json`, `composer.lock` und das Verzeichnis `vendor/` mit `simai/docara` enthält. Der Pfad kann absolut oder relativ sein. Standard ist das aktuelle Verzeichnis.

- `--template` (`-t`) wählt die Vorlage: `minimal` (Standard: Startseite, Anleitung zum Verfassen von Seiten und Komponentenseite), `showcase` (Komponentenkatalog, Landingpage, verschachtelte Anleitungen und projektspezifische Smart-Beispiele) oder `set` (Website für ein SIMAI Framework-Komponentenset mit Übersicht, Einbindung, Komponenten, Demos und Änderungen).
- `--lang` (`-l`) legt die Inhaltssprache der Vorlage fest: `en` (Standard) oder `ru`. Die Vorlage `showcase` unterstützt ausschließlich `--lang=ru`. Mit `--lang=en` endet der Befehl mit einem Fehler, bevor er Dateien schreibt.
- `--set` gibt bei `--template=set` die Set-ID aus `set.json` an, etwa `view` (Standard: `my-set`). Die Vorlage übernimmt die ID in die Einbindungsanweisung und in Überschriften. Zulässig sind lateinische Kleinbuchstaben, Ziffern und Bindestriche, beginnend mit einem Buchstaben. Bei ungültiger ID bricht der Befehl vor dem Schreiben ab.
- `--update` (`-u`) dient als Schutz: Der Befehl bricht vor dem Anlegen von Dateien mit einem Fehler ab und verweist auf die ausdrückliche Abfolge `update --verify`, `--dry-run`, `--apply`.

## `build`

```text
php vendor/bin/docara build [environment] [--page=/public/url/]
```

Die Standardumgebung ist `local`, das Ausgabeverzeichnis heißt `build_<environment>`. Für die Veröffentlichung verwenden Sie `build production`. Der Build ist atomar: Bei einem Fehler bleibt das vorherige Ergebnis erhalten.

Mit `--page` aktualisieren Sie nach dem ersten vollständigen Build gezielt eine vorhandene Seite:

```bash
php vendor/bin/docara build production --page=/de/components/inline/badge/
```

Docara prüft die Nachweise des akzeptierten vollständigen Builds, wählt die Route vor der Kompilierung anderer Seiten aus und erzeugt das HTML mit demselben PageBuilder. Navigation und Suche stammen weiterhin aus dem akzeptierten vollständigen Build. Führen Sie nach dem Hinzufügen, Löschen oder Umbenennen von Seiten sowie nach Änderungen am Menü, an `docara.json` oder an der Framework-Lockdatei einen vollständigen Build ohne `--page` aus.

Ist `site_url` in `docara.json` gesetzt, erzeugt der Build zusätzlich `sitemap.xml`, `robots.txt` und `llms.txt`, absolute `canonical`- und `hreflang`-URLs sowie Open-Graph-Tags. Siehe [Website-Adresse und Suchmaschinen](/de/settings/site-address/).

## `verify-static`

```text
php vendor/bin/docara verify-static [directory] [--receipts=DIR]
```

Ohne Argument wird `build_production` geprüft. Die Build-Nachweise stammen aus dem benachbarten Verzeichnis `<directory>.docara/`. Mit `--receipts` geben Sie es ausdrücklich an, etwa zur Prüfung einer bereits auf dem Hosting-Server abgelegten Kopie. Die Prüfung liest das statische Verzeichnis, die Nachweise und das Manifest, ohne PHP-Code des Projekts auszuführen. Die JSON-Ausgabe enthält `html_pages`, `local_references_checked` und die Liste `broken`. Siehe [Statische Ausgabe prüfen](/de/build/verify/).

Bei Websites mit `site_url` werden auch `sitemap.xml`, `robots.txt` und `llms.txt` geprüft. Die Dateien müssen gültig sein und alle URLs unterhalb von `site_url` liegen. Jede Sitemap-URL muss auf eine gebaute, indexierbare Seite verweisen und jede solche Seite in der Sitemap stehen. Fehler sind mit `reference: "@discovery-files"` gekennzeichnet.

## `portal-artifact`

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

Verpackt einen Portal-Build (mit Abschnitt `portal` in `docara.json`) aus `build_<environment>` als `<product>-<version>-portal.tar.gz` und erstellt die zugehörige `.sha256`-Datei sowie den Nachweis `simai.io.portal-artifact`. Ohne Argument wird `build_production` gelesen. Ohne `--output` landen die Dateien in `build_<environment>.portal/`. Vor dem Schreiben prüft der Befehl für jede Seite Sprache, Titel, Beschreibung, `canonical` unterhalb von `site_url`, den Link zur Portal-Startseite und die Verwendung eines einzigen Framework-Paars. Siehe [Für das Portal bauen](/de/build/portal/).

## `serve`

```text
php vendor/bin/docara serve [environment] [--host=localhost] [--port=8000] [--no-build]
```

Baut die ausgewählte Umgebung und startet den integrierten PHP-Server. `--host` setzt die Adresse (Standard: `localhost`), `--port` (`-p`) den Port (Standard: `8000`). Mit `--no-build` liefert der Server ein bereits gebautes und geprüftes Verzeichnis ohne erneuten Build aus. Mit `Ctrl+C` beenden Sie den Server.

## `capabilities`

```bash
php vendor/bin/docara capabilities [--json]
```

Liefert die genaue Version und Revision der installierten Docara-Version, die Version von `docara.ai_contract`, die tatsächlich verfügbaren Befehle und Optionen, Schemas, SDK-Typen, Nachweise sowie Tracking-, Update- und Rollback-Funktionen. Quelle sind die laufende Anwendung und die Schema-Registry. Eine separate Befehlsliste für KI gibt es nicht. `--json` gibt das Ergebnis als JSON aus.

## `doctor`

```bash
php vendor/bin/docara doctor [--json]
```

Prüft die geltenden Projektverträge für die Konfiguration, die Registrys für Smart-Komponenten, Design-Artefakte und Bindings sowie den Schema-Katalog und meldet deren Fingerabdrücke. `--json` gibt das Ergebnis als JSON aus.

## `upgrade`

```bash
php vendor/bin/docara upgrade [path]
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.0.1 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
php vendor/bin/docara upgrade --rollback=<id|latest> --json
```

Ein ausdrücklich gestartetes `upgrade` wählt und prüft eine kompatible stabile Patch- oder Minor-Version innerhalb der aktuellen Hauptversion und der Composer-Versionsbeschränkung. Vor der Anwendung durchläuft sie Doctor, Validierung, Engine-Synchronisierung, Produktions-Build und `verify-static`. Bei einem Fehler werden die ursprünglichen Lockdateien, Abhängigkeiten, die Engine und der geprüfte Build wiederhergestellt.

- `--check` prüft, ob ein kompatibles Update verfügbar ist.
- `--to` legt die genaue stabile Zielversion `X.Y.Z` fest.
- `--dry-run` erstellt und speichert einen geprüften, unveränderlichen Plan.
- `--apply` wendet den Plan anhand seiner SHA-256-Prüfsumme an, sofern die Eingaben unverändert sind.
- `--rollback` macht ein angewendetes Update anhand seiner ID oder mit `latest` ohne Netzwerkzugriff rückgängig.
- `--json` gibt das Ergebnis als JSON aus.

Ein Wechsel der Hauptversion, eine veränderliche Referenz oder ein veralteter Plan werden abgelehnt. Bei einer anderen Hauptversion lautet der Fehler `MAJOR_UPGRADE_REQUIRED`. Siehe [Von 2.x auf 3.0 umsteigen](/de/build/update/#umstieg-von-2-x-auf-3-0).

## `update`

```bash
php vendor/bin/docara update [path] --verify
php vendor/bin/docara update [path] --dry-run
php vendor/bin/docara update [path] --apply
php vendor/bin/docara update [path] --rollback=<id|latest>
```

Synchronisiert das vom Paket verwaltete Verzeichnis `.docara/engine` mit der installierten Version. Ohne Aktionsoption wird `--verify` ausgeführt. Pro Aufruf ist nur eine Aktion zulässig.

- `--verify` prüft, wer die Dateien verwaltet, und meldet Änderungen.
- `--dry-run` erstellt einen an die Prüfsumme gebundenen Plan und zeigt die einzelnen Operationen. `--diff` ist ein Alias dafür.
- `--apply` wendet nur einen unveränderten Plan an, ersetzt den von der Engine verwalteten Zustand atomar und sichert die Daten für ein Rollback.
- `--rollback` prüft zuerst das Manifest und die Prüfsummen und stellt dann den vorherigen Zustand der Engine wieder her.
- `--adopt` ist nur im Probelauf zulässig und übernimmt ausdrücklich ein Projekt, dem das Manifest für die Dateizuständigkeit fehlt.
- `--json` liefert eine stabile maschinenlesbare Antwort und einen Exitcode.

Ein Update überschreibt weder `content/**`, `assets/**`, `docara.json`, `section.json`, `.page.json` und Sprachdateien noch die vom Projekt verwaltete Datei `composer.lock`.

## `list`

```bash
php vendor/bin/docara list [kind] [--json]
```

Ohne Typ erscheint die Befehlsliste. Mit Typ listet der Befehl registrierte SDK-Objekte auf: `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `fixture`, `state` oder `schema`. Der Typ `page` zeigt die physischen Markdown-Seiten. `--json` gibt das Ergebnis als JSON aus.

```bash
php vendor/bin/docara list page --json
```

## `inspect`

```bash
php vendor/bin/docara inspect <kind> <id> [--json]
```

Zeigt ein registriertes Objekt mit Zuständigkeit und Herkunft. Gültige Typen: `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `schema`, `fixture` oder `state`. `--json` gibt das Ergebnis als JSON aus.

```bash
php vendor/bin/docara inspect page /de/start/ --json
php vendor/bin/docara inspect source simai-framework:component.buttons --json
```

## `schema`

```bash
php vendor/bin/docara schema <kind> [--json]
```

Zeigt das geltende JSON-Schema für einen SDK-Bereich: `smart`, `layout`, `view`, `section`, `block`, `binding`, `authoring`, `documentation-source`, `documentation-tracking`, `capabilities`, `upgrade-plan`, `upgrade-result`, `upgrade-journal` oder den Namen einer Datei `*.schema.json`. `--json` gibt das Ergebnis als JSON aus.

## `validate`

```bash
php vendor/bin/docara validate <kind> [id] [--json]
```

Prüft Projekt, Seite, Dokumentationsquelle, Smart-Komponente oder Design-Artefakt mit denselben Diensten wie der Produktions-Build. Gültige Typen: `project`, `page`, `source`, `smart`, `layout`, `view`, `section` oder `block`. `--json` gibt das Ergebnis als JSON aus.

```bash
php vendor/bin/docara validate project --json
php vendor/bin/docara validate page /de/start/ --json
```

Die optionale Datei `docara.authoring.json` weist Seiten eines der integrierten Profile `landing`, `article`, `tutorial`, `how_to`, `reference` oder `explanation` zu. Ohne diese Datei entfällt die Profilprüfung. Sie meldet messbare strukturelle Lücken und kennzeichnet die inhaltliche Prüfliste mit `review_required`, ohne KI aufzurufen oder Markdown zu ändern. Siehe [Seitenprofile](/de/authoring/page-profiles/).

## `scaffold`

```bash
php vendor/bin/docara scaffold page [<route>] --type=how_to --title="..." [--locale=de] [--json]
php vendor/bin/docara scaffold <kind> <id> [--locale=de] [--title="..."] \
  [--profile=how_to] [--source=<id>] [--entity=<key>] --dry-run [--json]
php vendor/bin/docara scaffold --apply=<plan-sha256> [--json]
```

Erstellt einen an die Prüfsumme gebundenen Vorlagenplan und wendet ihn nur auf ausdrückliche Anforderung an. Typ: `smart`, `design` oder `page`. `id` bezeichnet die Artefakt-ID oder die Route der Seite relativ zur Sprache. Ohne `--dry-run` erstellt der Befehl eine Seite direkt aus der Vorlage ihres Typs. Fehlt `<route>`, entsteht die Adresse aus Typ und Titel, etwa `how-to/rotate-the-keys`. Siehe [Seitenprofile](/de/authoring/page-profiles/#eine-seite-nach-typ-anlegen).

- `--locale` legt die konfigurierte Sprache der Seite fest. Standard ist die Hauptsprache der Website.
- `--title` legt den Seitentitel fest.
- `--type` legt den Seitentyp fest und entspricht `--profile`.
- `--profile` wählt das integrierte Seitenprofil.
- `--template` wählt eine Vorlage aus `docara.authoring.json`. Die Seite erhält deren Abschnitte in der vorgegebenen Reihenfolge. Siehe [Seitenvorlagen](/de/authoring/page-templates/).
- `--source` gibt die ID der konfigurierten Dokumentationsquelle an.
- `--entity` gibt den stabilen Entitätsschlüssel der Quelle an.
- `--dry-run` erstellt einen deterministischen Plan zur Prüfung.
- `--apply` wendet nach erneuter Eingabeprüfung den exakten Plan anhand seiner SHA-256-Prüfsumme an.
- `--json` gibt das Ergebnis als JSON aus.

```bash
php vendor/bin/docara scaffold page guides/new-page \
  --locale=de --title="Neue Seite" --profile=how_to --dry-run --json
php vendor/bin/docara scaffold --apply=<plan-sha256> --json
```

Das Gerüst lässt sich nur anlegen, wenn die Markdown-Datei noch fehlt. Bearbeiten Sie bestehende Seiten direkt und führen Sie anschließend `validate`, den Build und `verify-static` aus. Bei einer dokumentierten Quelle entnimmt der Befehl Titel und messbare Struktur ihrem Vertrag, ohne unbekannte APIs oder Beispiele zu erfinden:

```bash
php vendor/bin/docara scaffold page /de/components/new-component/ \
  --source=simai-framework --entity=component.new-component \
  --locale=de --profile=reference --dry-run --json
```

## `documentation`

```bash
php vendor/bin/docara documentation status [--source=<id>] [--kind=<kind>] [--status=<status>] [--json]
php vendor/bin/docara documentation accept --source=<id> --key=<key> \
  --route=<route> --example=<case>=<example-id> \
  --review=ai_verified|human_reviewed --dry-run [--json]
php vendor/bin/docara documentation accept --apply=<plan-sha256> [--json]
php vendor/bin/docara documentation linkage [--source=<id>] [--today=<yyyy-mm-dd>] [--json]
```

Aktion: `status`, `accept` oder `linkage`. Das optionale `documentation_tracking` ordnet Markdown-Dateien und gemeinsam genutzte Beispiele dem öffentlichen Vertrag des Quellprojekts zu.

- `--source` gibt die ID der konfigurierten Dokumentationsquelle an.
- `--kind` filtert nach Entitätstyp.
- `--status` filtert den Bericht nach Status.
- `--key` gibt den stabilen Entitätsschlüssel der Quelle an.
- `--route` gibt die öffentliche Seitenroute in der Ausgangssprache an. Für eine `page_sources`-Quelle ist sie nicht nötig, da deren Schlüssel bereits die Seitenadresse ist.
- `--example` ordnet einem Pflichtfall ein Beispiel zu (`case=example/id`). Die Option kann mehrfach angegeben werden.
- `--review` wählt `ai_verified` (Standard) oder `human_reviewed`.
- `--exclude-reason` schließt eine Entität ausdrücklich aus und erfordert eine aussagekräftige Begründung.
- `--dry-run` erstellt einen an die Prüfsumme gebundenen Plan für die Übernahme.
- `--apply` wendet den exakten Plan anhand seiner SHA-256-Prüfsumme an.
- `--today` setzt für `linkage` den Stichtag, mit dem die Gültigkeitsfrist früherer Namen verglichen wird.
- `--json` gibt das Ergebnis als JSON aus.

Ist für die Quelle `linkage` konfiguriert, gleicht `linkage` die Seiten gemäß dem Standard `simai.linkage` mit der Version von SIMAI Framework ab. Der Bericht nennt die Seiten zu Komponenten, die sich seit der mit `since` angegebenen Version geändert haben, und zitiert den zugehörigen Eintrag im Änderungsprotokoll. Der Build schreibt dieselben Informationen nach `build_<environment>.docara/framework-linkage.json` und läuft bei Treffern weiter.

`status`, `validate` und der Build lesen die Eingaben. Der Build erzeugt den Nachweis `build_<environment>.docara/documentation-status.json` und läuft bei redaktionellen Statusmeldungen weiter. Die Ausnahme ist `documentation_tracking.strict_sections`: Eine Seite mit `changed` oder `missing` in einem strengen Abschnitt bricht den Build ab, und `status` endet mit Exit-Code 1. Änderungen an `documentation.lock.json` erfordern einen unveränderten, an die Prüfsumme gebundenen Plan.

```bash
php vendor/bin/docara documentation status --source=simai-framework --kind=component --json
php vendor/bin/docara documentation accept \
  --source=simai-framework --key=component.buttons \
  --route=/de/components/buttons/ \
  --example=default=components/buttons/basic \
  --review=ai_verified --dry-run --json
```

## `translations`

```text
php vendor/bin/docara translations status [--locale=en] [--status=stale] [--kind=page|lang] [--check] [--json]
php vendor/bin/docara translations accept --locale=en --key=<key> --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --locale=en [--key=<key> ...] [--prefix=<prefix>] [--status=<status>] [--kind=page|lang] --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

Aktion: `status` oder `accept`.

- `--locale` gibt die Zielsprache an.
- `--status` filtert den Bericht nach Status. Bei `accept` übernimmt der Befehl alle Einträge des gefilterten Berichts.
- `--kind` wählt `page` oder `lang` für Schlüssel in `lang.json`. Ohne `--kind` zeigt `status` beide Typen an, während `accept` Seiten (`page`) verarbeitet.
- `--key` bezeichnet einen Übersetzungsschlüssel. Wiederholen Sie die Option, um mehrere Schlüssel zu übernehmen.
- `--prefix` übernimmt alle mit dem Präfix beginnenden Schlüssel im Status `unverified` oder `stale`, etwa für den Abschnitt `guide/`.
- `--review` wählt `ai_verified` (Standard) oder `human_reviewed`.
- `--exclude-reason` schließt eine Kombination aus Sprache und Schlüssel ausdrücklich aus und erfordert immer eine aussagekräftige Begründung.
- `--dry-run` erstellt einen prüfbaren Plan für die Übernahme.
- `--apply` wendet den exakten Plan anhand seiner SHA-256-Prüfsumme atomar an.
- `--check` beendet `status` mit einem Fehler, wenn ein Problem ein Release verhindert (doppelter Schlüssel, Seite ohne Quelle, Oberflächentext ohne englische Übersetzung); für CI gedacht.
- `--json` gibt das Ergebnis als JSON aus.

Ein einzelner `--key` ohne `--prefix` und `--status` erzeugt wie bisher einen Plan für einen Schlüssel. Dafür lässt sich `--exclude-reason` verwenden. Mehrere Schlüssel, ein Präfix oder ein Status erzeugen einen Sammelplan: `accepted` enthält die zu übernehmenden Einträge im Status `unverified` oder `stale`, `skipped` die unveränderten Einträge der Auswahl mit anderem Status. Eine leere Auswahl führt zu `TRANSLATION_ACCEPT_SELECTION_EMPTY`.

Bei `translation_tracking.mode: "publish-current"` veröffentlicht der Build nur aktuelle Übersetzungen und listet zurückgehaltene Seiten und Texte auf. Siehe [Mehrsprachige Website](/de/authoring/multilingual-site/).

`status` liest nur die Quelldateien und die Lockdatei. Bei aktiviertem `translation_tracking` schreibt der reguläre Build zusätzlich den Nachweis `build_<environment>.docara/translation-status.json`. Befunde erscheinen als Warnungen und lassen den Build weiterlaufen. `--apply` ändert nur die angegebene Lockdatei, sofern sämtliche Eingabeprüfsummen mit dem Plan übereinstimmen.

## `locale`

```text
php vendor/bin/docara locale add <Code> [--default] [--label=<Beschriftung>] [--direction=ltr|rtl] [--dry-run] [--json]
```

Aktion: `add`. Der Code ist ein BCP-47-Tag mit einem zwei- oder dreibuchstabigen Sprachcode, etwa `en`, `de` oder `fr-CA`.

- `--default` macht die Sprache zur Hauptsprache (`default_locale`). Sie muss bereits eine veröffentlichte Startseite unter `content/<code>/index.md` haben.
- `--label` legt die Beschriftung im Sprachumschalter fest. Standard ist der Eigenname der Sprache.
- `--direction` legt die Schreibrichtung auf `ltr` oder `rtl` fest. Standard ist die übliche Richtung der Sprache.
- `--dry-run` zeigt alle Änderungen, ohne Dateien zu schreiben.
- `--json` gibt das Ergebnis als JSON aus.

Der Befehl ergänzt die Sprache in `docara.json`, erstellt `content/<code>/lang.json` und, falls noch keine Seiten vorhanden sind, einen Startseitenentwurf. Außerdem aktiviert er `translation_tracking`. Mit `--default` stellt er die Adressen auf Sprachpräfixe um und speichert Weiterleitungen von den bisherigen Adressen der alten Hauptsprache in `redirects.json`. Alle Dateien werden gemeinsam geschrieben. Schlägt der Vorgang fehl, wird keine Datei geschrieben. Siehe [Mehrsprachige Website](/de/authoring/multilingual-site/).

## `atlas`

```bash
php vendor/bin/docara atlas [--json]
```

Zeigt den deterministischen Design Atlas aus den zugelassenen Registrys. Er umfasst Design-Artefakte, Smart-Komponenten mit ihren Presets und Bindings mit ihren Ansichten. `--json` gibt das Ergebnis als JSON aus.

## `preview`

```bash
php vendor/bin/docara preview <target> [--page=/route/] [--selector=<id>] [--json]
php vendor/bin/docara preview <target> --watch [--interval=250] [--max-cycles=0]
```

Rendert eine gezielte Vorschau über denselben Verarbeitungspfad wie in der Produktion. Werte für `target`: `smart`, `region`, `layout` oder `page`.

- `--page` gibt die öffentliche Route für den Produktionskontext an.
- `--selector` wählt für eine gezielte Vorschau die ID der Smart-Komponente oder den Namen des Bereichs.
- `--json` gibt das Ergebnis als JSON aus.
- `--watch` überwacht die Abhängigkeiten des Ziels ausschließlich mit PHP.
- `--interval` setzt das Prüfintervall in Millisekunden (Standard: `250`).
- `--max-cycles` begrenzt die Anzahl der Überwachungszyklen. `0` steht für eine unbeschränkte Laufzeit bis zur Unterbrechung.

## `test`

```bash
php vendor/bin/docara test <kind> <id> [--page=/route/] [--json]
```

Prüft und rendert eine deklarierte Fixture einer Smart-Komponente oder eines Layouts über den PreviewKernel. Werte für `kind`: `smart` oder `layout`. `--page` legt die öffentliche Route für den Produktionskontext fest. `--json` gibt das Ergebnis als JSON aus.

## `qa`

```bash
php vendor/bin/docara qa report [--env=local] [--top=10] [--html] [--min-score=N] [--json]
php vendor/bin/docara qa review-packet [route] [--env=local] [--json]
php vendor/bin/docara qa <smart|region|layout> <id> --page=/route/ --dry-run [--json]
php vendor/bin/docara qa --finalize-reference=<draft> [--json]
php vendor/bin/docara qa --verify=<plan-sha256> [--json]
```

`qa report` prüft die gebaute Website unter `build_<env>/` und bewertet die Dokumentation auf einer Skala von 0 bis 100. Der Befehl gibt Gesamtpunktzahl, Gruppenwertungen und die vorrangig zu behebenden Befunde aus und schreibt `build_<env>.docara/quality-report.json`. Bauen Sie die Website vorher mit `build <env>` für dieselbe Umgebung.

- `--env` wählt die zu prüfende Build-Umgebung (Standard: `local`).
- `--top` begrenzt die Liste „Fix first“ (Standard: 10 Einträge).
- `--html` erzeugt zusätzlich den unveröffentlichten Bericht `build_<env>.docara/quality-report.html`.
- `--min-score` aktiviert eine Mindestpunktzahl. Wird sie unterschritten, endet der Befehl mit Exitcode 1 und `QUALITY_SCORE_BELOW_MINIMUM`. Ohne die Option gilt `quality.min_score` aus `docara.authoring.json`.

`qa review-packet` schreibt Fragen zur inhaltlichen Prüfung, Seitentexte, Profile und Quellen nach `build_<env>.docara/review-packets/`. Mit Adresse betrifft die Prüfung eine Seite, ohne Adresse die gesamte Website. Die Fragen beantwortet ein Mensch oder ein KI-Assistent. Siehe [Qualität der Dokumentation](/de/authoring/documentation-quality/).

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/bin/docara qa review-packet /de/start/quick-start/ --env=production
```

Die Typen `smart`, `region` und `layout` planen oder prüfen optionale Browser-, Barrierefreiheits- und visuelle Tests anhand einer isolierten Vorschau über den Produktionspfad.

- `--page` gibt die öffentliche Seitenroute für die Prüfung an und ist zusammen mit `--dry-run` erforderlich.
- `--dry-run` veröffentlicht die Vorschau und erzeugt einen deterministischen Testplan. Ohne die Kombination aus `--dry-run` und einem nichtleeren Wert für `--page` liefert der Befehl `QA_DRY_RUN_REQUIRED`, sofern weder `--verify` noch `--finalize-reference` verwendet wird.
- `--finalize-reference` prüft den gespeicherten Referenzentwurf und bindet sein Manifest an einen neuen, unveränderlichen Plan.
- `--verify` prüft einen externen QA-Bericht anhand der SHA-256-Prüfsumme des Plans.
- `--json` gibt das Ergebnis als JSON aus.

## Erster überprüfbarer Durchlauf

```bash
mkdir /path/to/site
cd /path/to/site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=ru
php vendor/bin/docara capabilities --json
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```
