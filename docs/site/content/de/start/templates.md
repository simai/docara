---
description: "Die init-Vorlagen minimal, showcase und set, ihre Dateien, die Voraussetzungen für den Build und die Prüfung der Installation."
tags: [init, projektvorlage, vorlage]
---

# Projektvorlagen und Build-Umgebung

Der Befehl `init` aus dem [Schnellstart](/de/start/quick-start/) legt ein Projekt aus einer Vorlage an. Hier erfahren Sie, welche Vorlage zu Ihrem Vorhaben passt, welche Dateien entstehen und was der Build-Rechner benötigt.

## Vorlage auswählen

Mit `--template` (`-t`) wählen Sie die Vorlage, mit `--lang` (`-l`) die Sprache ihres Inhalts. Standard ist `--template=minimal --lang=en`, eine kleine funktionsfähige Website auf Englisch. Sie wählen die Vorlage beim ersten `init` ([Schritt 1 des Schnellstarts](/de/start/quick-start/#1-projekt-anlegen)). In einem bereits eingerichteten Projekt lehnt `init` den Aufruf ab.

```bash
# Kleine Website auf Englisch (Standard)
php vendor/bin/docara init .

# Dieselbe Website auf Russisch
php vendor/bin/docara init . --lang=ru

# Komponentenkatalog, Landingpage, verschachtelte Anleitungen und Smart-Beispiele
php vendor/bin/docara init . --template=showcase --lang=ru

# Website für ein Komponentenset des SIMAI Framework mit der ID "view"
php vendor/bin/docara init . --template=set --set=view --lang=ru
```

| Vorlage | Inhalt | Sprachen |
| --- | --- | --- |
| `minimal` | Startseite, Einführung ins Schreiben (Markdown, Code, Tabelle, `:::example`) sowie eine Komponentenseite mit Hinweis, Schaltfläche und der JSON-Komponente `:::ui.button` | `en`, `ru` |
| `showcase` | Komponentenkatalog, Landingpage, verschachtelte Anleitungen und Beispiele für Smart-Komponenten des Projekts | `ru` |
| `set` | Website für ein Komponentenset des SIMAI Framework mit Übersicht, Einbindung, Komponenten, Demos und Änderungen | `en`, `ru` |

Die Vorlage `showcase` ist nur auf Russisch verfügbar. Bei `--template=showcase --lang=en` meldet der Befehl einen Fehler und schreibt keine Dateien.

## Website für ein Komponentenset

Die Vorlage `set` liefert die Dokumentation eines Komponentensets des SIMAI Framework. Das Menü enthält die für Sets vorgesehenen fünf Bereiche in folgender Reihenfolge:

| Bereich | Seite | Was Sie anpassen |
| --- | --- | --- |
| Übersicht | `index.md` | Komponententabelle und Lizenz |
| Einbindung | `connection.md` | Releasetabelle; die Einbindungszeile enthält bereits die Set-ID |
| Komponenten | `components/` | eine eigene Seite pro Komponente nach dem Muster von `first-component.md` |
| Demos | `demos/` | Seiten mit Ansichten, die aus den Komponenten aufgebaut sind |
| Änderungen | `changes.md` | ein Abschnitt pro Set-Version |

Mit `--set` übergeben Sie die Set-ID aus der zugehörigen `set.json`, etwa `view`. Die Vorlage übernimmt sie in die Einbindungszeile mit `data-sf-sets`, die Einstellung `SF_BOOT_CONFIG` und die Titel. Ohne `--set` verwendet sie `my-set`. Bei Großbuchstaben oder Leerzeichen in der ID bricht `init` ab, ohne Dateien zu schreiben. Anstelle der vier üblichen Ordner für Seitentypen weist `docara.authoring.json` den Bereichen ihren Typ zu. Die Übersicht ist eine Landingpage, Komponenten und Änderungen sind Referenzseiten, Einbindung und Demos sind Artikel.

Sobald das Paket des Sets in `simai-framework.lock.json` festgeschrieben ist, zeigt der Block `shell.set-passport` im Bereich `footer` die Set-Version auf jeder Seite an. Details finden Sie unter [Layout und Bereiche](/de/settings/layout-and-regions/#versionsangabe-des-komponentensets-in-der-fußzeile).

## Build-Umgebung

Docara enthält eine festgelegte Version des SIMAI Framework einschließlich der Laufzeitumgebung für Composition Recipes. Sie benötigen dafür weder eine separate Framework-Kopie noch eigene Umgebungsvariablen.

Node.js muss als `node` aufrufbar sein. Liegt die ausführbare Datei an einem anderen Ort, setzen Sie in der Build-Umgebung `export DOCARA_NODE_BINARY=/path/to/node`. Das gilt auch für automatisierte Prüfungen und Docara-Updates.

Zwei Befehle prüfen die Installation ohne Website-Build. `capabilities` zeigt Version und Funktionsumfang der installierten Docara-Version an, `doctor` den Zustand der Projektverträge.

```bash
php vendor/bin/docara capabilities --json
php vendor/bin/docara doctor --json
```

## Aktualisieren

Mit `php vendor/bin/docara upgrade` aktualisieren Sie Docara. Mit `php vendor/bin/docara upgrade --rollback=latest` wechseln Sie zur letzten geprüften Version zurück. Ablauf und Prüfungen beschreibt [Docara aktualisieren](/de/build/update/).

## Welche Dateien legt die Vorlage an?

Die Vorlage `minimal` erzeugt mit `--lang=en` folgende Dateien:

```text
docara.json
docara.authoring.json
AGENTS.md
composer.json
composer.lock
vendor/
redirects.json
simai-framework.lock.json
assets/
contracts/
.docara/
  engine/
content/
  en/
    section.json
    lang.json
    index.md
    index.page.json
    writing.md
    writing.page.json
    components.md
    components.page.json
    getting-started/
    how-to/
    reference/
    explanation/
```

Mit `--lang=ru` liegen die Inhalte unter `content/ru/`. Die Website verwendet eine Sprache und Adressen ohne Sprachpräfix, etwa `/`, `/writing/` und `/components/`.

Die vier Ordner gliedern die Dokumentation nach Seitentyp in Tutorial, Anleitung, Referenz und Erklärung. Jeder enthält eine kurze Beispielseite, die Sie durch eigene Inhalte ersetzen. In `docara.authoring.json` sind die Prüfungen für die Seitentypen aktiviert. `AGENTS.md` erläutert KI-Assistenten denselben Standard. Weitere Einzelheiten stehen unter [Seitenprofile](/de/authoring/page-profiles/).

## Siehe auch

- [Projektdateien](/de/start/project-files/) – Zweck der einzelnen Dateien und Ordner
- [CLI-Befehle](/de/reference/cli/) – alle Optionen für `init`, `capabilities` und `doctor`
