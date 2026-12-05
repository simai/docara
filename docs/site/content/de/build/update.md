---
description: "Docara mit upgrade aktualisieren, den Kandidaten prüfen und ohne Netzwerk zurückrollen. Anleitung zur Engine-Synchronisierung mit update und zum Umstieg von 2.x auf 3.0."
tags: [aktualisierung, upgrade, update, rollback, migration]
---

# Docara aktualisieren

Ein reguläres Update starten Sie mit einem Befehl im Projektverzeichnis. Docara aktualisiert sich nicht im Hintergrund und greift bei Build und Vorschau nicht auf das Netzwerk zu.

## Reguläres Update

```bash
git status --short
php vendor/bin/docara upgrade
```

Docara führt die folgenden Schritte aus:

1. Es prüft die projektlokale Composer-Laufzeitumgebung, PHP, die Zuständigkeit für Dateien, die Framework-Lockdatei und offene Transaktionen.
2. Es wählt die höchste stabile Patch- oder Minor-Version innerhalb der aktuellen Hauptversion, die der Versionsvorgabe in `composer.json` entspricht.
3. Es erstellt unter `.docara/upgrades/<id>/` einen separaten Update-Kandidaten.
4. In einer isolierten Projektkopie führt es mit dem Kandidaten `doctor`, `validate project`, die Synchronisierung der Engine, den Produktionsbuild und `verify-static` aus.
5. Es prüft die Hashwerte aller Eingaben erneut.
6. Erst nach erfolgreicher Prüfung ersetzt es Abhängigkeiten, Engine und geprüften Build.

Schlägt ein Schritt fehl, stellt Docara die ursprüngliche `composer.lock`, das Verzeichnis `vendor/`, die Engine und den letzten geprüften Build lokal wieder her. Markdown, Beispiele, Assets, Einstellungen, Übersetzungen, Smart- und Design-Quelldateien sowie die Framework-Lockdatei bleiben erhalten.

## Update prüfen und gezielt anwenden

```bash
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.6.0 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
```

`--to` akzeptiert nur eine genaue stabile Version im Format `X.Y.Z`. Branches, `dev`, `latest`, Versionsbereiche und Vorabversionen werden abgelehnt. Die Zielversion muss zur aktuellen Hauptversion gehören und die Composer-Vorgabe erfüllen. Änderungen an `composer.json`, `composer.lock`, Engine, Inhalten, Beispielen, Assets, Einstellungen, Framework-Lockdatei oder dem zuvor geprüften Build machen den Plan ungültig.

## Rollback ohne Netzwerkverbindung

```bash
php vendor/bin/docara upgrade --rollback=latest
# Alternativ: genaue rollback_id aus der Ausgabe von apply
php vendor/bin/docara upgrade --rollback=<id>
```

Vor dem Anwenden sichert Docara beide Stände der Abhängigkeiten lokal. Ein Rollback funktioniert deshalb ohne Packagist oder andere externe Dienste. Wurde die laufende Installation nach dem Update verändert, bricht das automatische Rollback ab, um spätere Änderungen zu erhalten.

## Neue Hauptversion

`upgrade` arbeitet nur innerhalb der aktuellen Hauptversion. Fordern Sie bei einem Projekt mit Docara 2.x mit `upgrade --to=3.0.0` eine andere Hauptversion an, lautet der Fehler `MAJOR_UPGRADE_REQUIRED`. Folgen Sie der Anleitung [Umstieg von 2.x auf 3.0](#umstieg-von-2-x-auf-3-0).

## Älteres Projekt ohne Zuständigkeitsmanifest

Eine ältere Engine wird weder automatisch gelöscht noch verschoben. Enthält das Projekt bereits Dokumentation, aber kein Verzeichnis `.docara/engine`, richten Sie einmalig die projektlokale Laufzeitumgebung ein und übernehmen Sie ausdrücklich die vom Paket verwaltete Engine:

```bash
composer require simai/docara:^3.0
php vendor/bin/docara capabilities --json
php vendor/bin/docara update --dry-run --adopt --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --verify --json
php vendor/bin/docara upgrade --check --json
```

Prüfen Sie vor `--apply` die im Probelauf aufgeführten Änderungen. Die Übernahme legt nur die vom Paket verwaltete `.docara/engine` an. Markdown, Einstellungen, Beispiele und Assets bleiben erhalten. Starten Sie vorher `upgrade`, verweist Docara mit `UPGRADE_ENGINE_ADOPTION_REQUIRED` auf diese Schritte. Nach der Übernahme führen Sie weitere kompatible Updates mit `upgrade` durch.

## Engine mit `update` synchronisieren

`update` synchronisiert anhand des prüfbaren Zuständigkeitsmanifests ausschließlich die vom Paket verwaltete `.docara/engine` mit der bereits gewählten exakten Version:

```bash
php vendor/bin/docara update --verify --json
php vendor/bin/docara update --dry-run --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --rollback=latest
```

Ohne Aktionsflag führt `update` die Prüfung `--verify` aus. Es startet Composer nicht und verändert die Lockdatei der Abhängigkeiten nicht. Bearbeiten Sie `.docara`, `vendor/` und `build_production` nicht von Hand. Der mit `--dry-run` erstellte Plan ist durch seinen Hash festgelegt. Genau dieser Plan wird mit `--apply` angewendet.

`init --update` ist deaktiviert. Der Befehl endet mit einer Fehlermeldung und verweist auf die Reihenfolge `update --verify`, `--dry-run` und anschließend ausdrücklich `--apply`.

## Umstieg von 2.x auf 3.0

Docara 3.0 ist eine neue Hauptversion. Führen Sie für ein Projekt mit 2.x die folgenden Schritte manuell durch. Markdown, Einstellungen, Übersetzungen und Assets des Projekts bleiben erhalten.

### Änderungen im Überblick

#### Das Framework ist im Paket enthalten

Docara 3.x enthält einen festgelegten Release des SIMAI Framework aus dem öffentlichen Repository `simai/ui` samt Laufzeitumgebung für Composition Recipe. Core stammt aus `distr/`, Smart aus `distr/smart/` desselben Commits. Die mitgelieferten Revisionen sind: `ui-82fc0ba882ba` für 3.0.0–3.0.5, `ui-25beeb814ae8` für 3.1.0–3.5.0, `ui-32c7a64e4575` für 3.6.0–3.9.1, `ui-7153f7a9c092` für 3.10.0–3.11.1, `ui-c3015f76bcc2` für 3.12.0–3.12.2, `ui-2a671352d67b` für 3.13.0–3.13.1, `ui-b4a77681f0a7` für 3.14.0–3.14.2, `ui-7fb26d395af2` für 3.14.3, `ui-141822273efe` für 3.15.0–3.17.0, `ui-dc9fc39aeb26` für 3.18.0–3.19.0, `ui-73df5d1b4d4c` für 3.20.0, `ui-da57c86bfa12` für 3.21.0–3.22.0, `ui-23a7f858ed53` für spätere Versionen. Eine separate Framework-Kopie ist nicht mehr erforderlich. Sie können `DOCARA_SIMAI_UI_ROOT` und `SIMAI_UI_ROOT` aus der Build- und CI-Umgebung entfernen. Diese optionalen Variablen benötigen Sie nur für eine andere Distribution, die dieselbe Recipe-Spezifikation implementiert.

Der Build-Rechner benötigt weiterhin Node.js ab Version 20 für die Recipe-Laufzeitumgebung. Liegt `node` nicht im `PATH`, geben Sie den Pfad mit `DOCARA_NODE_BINARY` an. Die fertige Website bleibt statisch.

#### Framework-Lockdatei des Projekts

- Die mit Docara 2.18 ausgelieferte `simai-framework.lock.json` funktioniert unverändert mit dem Release aus dem Paket.
- Verweist die Lockdatei auf eine ältere Smart-Revision, verwendet der Build die ältere portable Smart-Kopie. Um den Release aus dem Paket zu verwenden, ersetzen Sie die Lockdatei des Projekts durch `vendor/simai/docara/stubs/portable/simai-framework.lock.json`.

#### Komponenten `sf-admin-menu` und `sf-table`

Beide Komponenten gehören inzwischen zum kommerziellen Komponentenpaket von SIMAI und sind im freien Release nicht mehr enthalten. Passen Sie betroffene Seiten an. Beispielsweise können Sie `sf-table` durch eine [Markdown-Tabelle](/de/authoring/markdown/#tabellen) ersetzen.

#### Neues Projekt und Befehlszeile

- `docara init` unterstützt `--template=minimal|showcase` und `--lang=en|ru`. Die Voreinstellung ist die englische Vorlage `minimal` mit Startseite, einer Seite zum Schreiben von Dokumentation und einer Komponentenseite. Sie verwendet eine Sprache und Routen ohne Präfix. Mit `init . --template=showcase --lang=en` erstellen Sie ein Projekt mit Komponentenkatalog. Siehe [Schnellstart](/de/start/quick-start/).
- `docara` ohne Argumente und `docara list` ohne Kategorie zeigen die verfügbaren Befehle an. `docara --version` gibt die Version aus. Einzelheiten stehen in der [CLI-Referenz](/de/reference/cli/).

#### Build-Ausgabe

- Gemeinsame Ressourcen werden einmalig unter `<base_url>_docara/` veröffentlicht und nicht für jeden Sprachpräfix unter Adressen wie `/de/_docara/` dupliziert.
- Integrierte Texte folgen der Seitensprache. Dazu gehören Tabellenüberschriften der Schemareferenz, Texte des Atlas-Index, der Standardtitel für `internal_preview` und die Beispielbeschriftung der Vorlage. Fehlen integrierte Texte für eine Sprache, verwendet Docara Englisch.
- Das Feld `metadata` der Einträge in `_docara/component-catalog.json` enthält die Docara-Version als `release` sowie `source_url` und `history_url` mit Links zum Release-Tag. Die früheren Felder `revision`, `author` und `changed_at` entfallen. Passen Sie externe Werkzeuge an, die diese Felder auswerten.

#### Voraussetzungen

Die `composer.json` des Pakets verlangt PHP ab 8.2 sowie `ctype`, `dom`, `intl`, `json`, `libxml` und `mbstring`. Fehlt eine dieser Erweiterungen, lehnt Composer die Installation von Docara 3.0 ab.

### Ablauf der Migration

Führen Sie die Befehle im Projektverzeichnis aus.

#### 1. Aktuellen Stand sichern

```bash
git status --short
```

Committen oder sichern Sie offene Änderungen. Bewahren Sie den letzten geprüften `build_production` auf, damit Sie bei Bedarf zu ihm zurückkehren können.

#### 2. Docara 3.0 installieren

```bash
composer require simai/docara:^3.0 -W
```

Mit `-W` darf Composer zusammen mit Docara auch dessen Abhängigkeiten aktualisieren.

#### 3. Projekt-Engine synchronisieren

```bash
php vendor/bin/docara update --verify
php vendor/bin/docara update --dry-run
php vendor/bin/docara update --apply
```

`--verify` prüft die Zuständigkeiten, `--dry-run` zeigt die genauen Operationen und `--apply` aktualisiert die vom Paket verwaltete `.docara/engine` anhand dieses Plans atomar. Inhalte, `docara.json` sowie Bereichs- und Seiteneinstellungen bleiben erhalten. Fehlt das Zuständigkeitsmanifest, starten Sie den Probelauf mit `--adopt`. Siehe [Älteres Projekt ohne Zuständigkeitsmanifest](#älteres-projekt-ohne-zuständigkeitsmanifest).

#### 4. Framework-Lockdatei prüfen

Lesen Sie `runtime.pair_id` aus `simai-framework.lock.json`:

```bash
php -r 'echo json_decode(file_get_contents("simai-framework.lock.json"), true)["runtime"]["pair_id"], PHP_EOL;'
```

Die oben aufgeführten Revisionen (`ui-23a7f858ed53`, `ui-da57c86bfa12`, `ui-73df5d1b4d4c`, `ui-dc9fc39aeb26`, `ui-141822273efe`, `ui-7fb26d395af2`, `ui-b4a77681f0a7`, `ui-2a671352d67b`, `ui-c3015f76bcc2`, `ui-7153f7a9c092`, `ui-32c7a64e4575`, `ui-25beeb814ae8`, `ui-82fc0ba882ba`) und `ui-4f5e5067afeb-smart-7d932ed51408` aus der Lockdatei von Docara 2.18 lassen sich mit dem Release des Pakets bauen. Ersetzen Sie die Lockdatei bei jedem anderen Wert:

```bash
cp vendor/simai/docara/stubs/portable/simai-framework.lock.json simai-framework.lock.json
```

#### 5. Entfernte Komponenten finden

```bash
grep -rn "sf-admin-menu\|sf-table" content
```

Passen Sie die gefundenen Seiten an.

#### 6. Nicht mehr benötigte Framework-Variablen entfernen

Entfernen Sie `DOCARA_SIMAI_UI_ROOT` und `SIMAI_UI_ROOT` aus der Build- und CI-Umgebung, wenn sie nur für den Build auf eine separate Framework-Kopie verwiesen haben.

#### 7. Website erstellen und prüfen

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Öffnen Sie `http://127.0.0.1:8000`. Prüfen Sie die Startseite, eine untergeordnete Seite, die Suche, den Wechsel des Farbschemas und die Seiten mit Komponenten. Veröffentlichen Sie das geprüfte Verzeichnis wie unter [Webhosting](/de/build/hosting/) und [Veröffentlichung und Rollback](/de/build/publish/) beschrieben.

Weitere kompatible Aktualisierungen innerhalb von 3.x übernimmt `php vendor/bin/docara upgrade`.

## Siehe auch

- [Veröffentlichung und Rollback](/de/build/publish/)
- [Fehlercodes beim Update](/de/reference/errors/upgrade/)
- [Befehl upgrade](/de/reference/cli/)
