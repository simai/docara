---
tags: [Installation, Einstieg, Schnellstart]
---

# Schnellstart

In vier Schritten gelangen Sie vom leeren Ordner zur ersten Seite im Browser. Für den Build brauchen Sie PHP ab Version 8.2 mit den Erweiterungen `ctype`, `dom`, `intl`, `json`, `libxml` und `mbstring`, Composer und Node.js ab Version 20. Der fertige Auftritt besteht aus statischen Dateien. Die Werkzeuge werden nur auf dem Build-Rechner benötigt.

## 1. Projekt anlegen

Installieren Sie das stabile Docara-Paket direkt im künftigen Projektordner. Composer bezieht es von Packagist.

```bash
mkdir /path/to/my-docara
cd /path/to/my-docara
composer require simai/docara:^3.0
php vendor/bin/docara init .
```

Composer hält die installierte Version in `composer.lock` fest. `vendor/bin/docara` gehört damit zu diesem Projekt. `init` akzeptiert einen leeren Ordner oder einen Ordner, der bisher nur `composer.json`, `composer.lock` und ein `vendor/` mit `simai/docara` enthält. Vorhandene Dateien wie `.git/`, `.gitignore`, `.gitattributes`, `.DS_Store` und Ihre eigene `AGENTS.md` bleiben erhalten.

Sie können einen absoluten oder relativen Pfad angeben. Ohne Pfad arbeitet `init` im aktuellen Ordner. Das Beispiel erzeugt die englische Vorlage. Weitere Varianten finden Sie unter [Projektvorlagen und Build-Umgebung](/de/start/templates/).

## 2. Produktionsfassung bauen

```bash
php vendor/bin/docara build production
```

Das Ergebnis liegt in `build_production`.

## 3. Statische Ausgabe prüfen

```bash
php vendor/bin/docara verify-static build_production
```

Fahren Sie fort, wenn der Befehl erfolgreich war. Er prüft Seiten, lokale Links und Sprungmarken, Dateien, Suche, Build-Nachweise, Komponentenkatalog und die Dateien des SIMAI Framework.

## 4. Website über HTTP öffnen

```bash
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Warten Sie auf die Meldung

```text
Server started on http://127.0.0.1:8000
```

und öffnen Sie `http://127.0.0.1:8000` im Browser. Die Docara-Startseite sollte mit ihren Styles erscheinen und die Links sollten funktionieren. Der Server läuft im aktuellen Terminal. Mit `Strg+C` beenden Sie ihn.

Wenn Sie `build_production/index.html` über `file://` öffnen, können Sie weder die lesbaren URLs noch `base_url`, Suche oder das Laden der Dateien zuverlässig prüfen.

## Eine Seite ändern

1. Öffnen Sie `content/en/index.md` (bei der russischen Vorlage `content/ru/index.md`).
2. Ändern Sie die Überschrift oder den Text.
3. Nach dem ersten vollständigen Build können Sie die Seite mit `php vendor/bin/docara build production --page=/` neu bauen.
4. Führen Sie erneut `verify-static` aus.
5. Starten Sie die Vorschau neu. Mit `serve production` ohne `--no-build` wird die Website zuvor neu gebaut.

Eine einfache Markdown-Seite kommt ohne JSON-Datei aus. Websiteweite Einstellungen stehen in `docara.json`. Legen Sie eine `section.json` an, wenn ein Ordner Einstellungen vererben soll, und eine `<page>.page.json`, wenn nur diese eine Seite eigene Einstellungen benötigt. Die Vorlage enthält Beispiele für beide Fälle.

Mit `--page` lässt sich eine vorhandene Markdown-Seite neu bauen. Wenn Sie eine `.md`-Datei anlegen, umbenennen oder löschen oder Routing, Menü, globale Einstellungen oder die Lockdatei des Framework ändern, starten Sie einen vollständigen Build mit `php vendor/bin/docara build production`.

Die Vorlage definiert `default_locale`, ein ausdrückliches `locales`-Verzeichnis, `locale_routing` ohne Sprachpräfix und eine `redirects_file`. Wie Sie eine zweite Sprache hinzufügen, erklärt [Mehrsprachige Websites](/de/authoring/multilingual-site/). Für eine weitere Version der Dokumentation legen Sie eine eigene Websitevariante mit eigenem Ausgabeordner an.

## Welche Dateien gehören ins Git-Repository?

Übernehmen Sie alle von `init` angelegten Projektdateien einschließlich `.docara/engine/`. `docara update` und `docara upgrade` gleichen das Projekt mit diesen Dateien ab. Abhängigkeiten und Build-Ergebnisse lassen Sie über die `.gitignore` außen vor:

```text
/vendor/
/build_*
/.docara-preview/
/.docara-qa/
/.docara/upgrades/
```

Im Verzeichnis `build_production.docara/` neben der fertigen Website liegen die Build-Berichte für `verify-static`. Das Muster `/build_*` erfasst auch dieses Verzeichnis und die Sperrdateien `build_*.docara-lock`.

## Weiterlesen

- [Projektvorlagen und Build-Umgebung](/de/start/templates/) – Dateien aus `init` und Installation prüfen
- [Projektdateien](/de/start/project-files/)
- [Wie Komponenten funktionieren](/de/start/component-model/)
- [Die erste Landingpage](/de/start/first-landing/)
- [Seiten schreiben](/de/authoring/)
- [Website-Einstellungen](/de/settings/)
- [Build prüfen](/de/build/verify/)
- [Veröffentlichen und zurückrollen](/de/build/publish/)
- [Hosting](/de/build/hosting/)
- [Build in der CI](/de/build/ci/)
