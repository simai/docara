# Projektdateien

Ein neues Projekt enthält drei JSON-Dateien im Stammverzeichnis, einen Ordner für die Seitentexte und eine Verwaltungsdatei, in der Docara seine eigenen Dateien verzeichnet.

## Verzeichnisstruktur

```text
docara.json
redirects.json
simai-framework.lock.json
assets/
  logo.svg
  logo-dark.svg
  favicon.svg
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
content/
  en/
    lang.json
    section.json
    index.md
    guides.md
    guides/
      section.json
      install.md
      install.page.json  # optionale Einstellungen dieser Seite
translations.lock.json  # optional: freigegebener Übersetzungsstand
.docara/
  engine/
    ownership.json
```

## Einstellungen für Website, Abschnitt und Seite

`docara.json` enthält gemeinsame Einstellungen und verweist über `redirects_file` auf die Weiterleitungen. In `redirects.json` stehen frühere interne Adressen und deren Ziele. Wenn Sie keine alten Adressen unterstützen müssen, können Sie das Feld und die Datei weglassen. Eine `section.json` gilt für ihren Ordner und alle Unterordner. Legen Sie sie nur an, wenn dieser Zweig eigene Einstellungen braucht.

Die optionale `<page>.page.json` überschreibt Einstellungen für eine einzelne Seite. So lässt sich `install.md` auch ohne `install.page.json` bauen und erbt dann die Einstellungen der Website und der übergeordneten Abschnitte. Die JSON-Datei brauchen Sie etwa für eine eigene URL-Kennung, Ansicht, Navigation oder ein eigenes Layout. `title`, `description`, `tags`, `draft` und `translation_key` gehören in die Metadaten am Anfang der Markdown-Datei.

Empfohlen wird eine flache Struktur. `content/en/guides.md` ist die Seite unter `/en/guides/`. Im benachbarten Ordner `content/en/guides/` liegen die Unterseiten und die `section.json`. Alternativ erkennt der Build `content/en/guides/index.md`. Sind beide Formen gleichzeitig vorhanden, bricht er mit `PAGE_SOURCE_ROUTE_AMBIGUOUS` ab.

Die Datei heißt auf jeder Ebene `section.json`, ohne führenden Unterstrich. Benennen Sie eine ältere `_section.json` um. Der Build meldet sonst `SECTION_DESCRIPTOR_LEGACY_NAME`, damit Einstellungen nicht unbemerkt verloren gehen.

## Welche Dateien erzeugt Docara?

`build_local` und `build_production` enthalten die erzeugte Website. Beim Build legt Docara darin auch den internen Ordner `_docara` an.

Unter `.docara/engine` liegen die zum Docara-Paket gehörenden Verwaltungsdateien und ihr Verzeichnis `ownership.json`. Daneben speichert der Update-Befehl vorübergehend einen Ablaufplan und geprüfte Pakete für eine Rückkehr zum vorherigen Stand. Bearbeiten Sie diese Dateien nicht von Hand.

## Ihre Projektdateien

`content`, `assets`, die JSON-Dateien im Stammverzeichnis und Ihre `composer.lock` gehören zum Projekt. Docara-Updates lassen sie unverändert.

- `examples/` enthält die Quelldateien der interaktiven Beispiele. Mehrere Seiten und Sprachen können denselben Beispielordner nutzen.
- `translations.lock.json` wird nur durch den geschützten Befehl `translations accept` geändert. Statusabfragen und Builds überschreiben sie nicht.
- Der Stammordner `assets/` eignet sich für Logos und das Website-Symbol. Bilder für einzelne Seiten können neben der Markdown-Datei liegen. Die Pfade für die Markendateien legen Sie in `docara.json` fest. Docara prüft sie, bevor es den vorherigen Build entfernt.

Weiter zu [Einstellungsebenen und Vererbung](/de/settings/levels-and-inheritance/).
