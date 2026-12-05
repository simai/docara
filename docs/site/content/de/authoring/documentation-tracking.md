---
description: "Wie Sie Referenzseiten und Beispiele optional mit der öffentlichen Schnittstelle Ihres Projekts abgleichen und die Aktualität der Dokumentation verfolgen."
title: "Aktualität der Dokumentation"
profile: reference
---

# Aktualität der Dokumentation

Docara zeigt auf Wunsch, welche Referenzseiten und Beispiele der aktuellen öffentlichen API des Projekts entsprechen. Ohne `documentation_tracking` funktioniert die Website wie bisher.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## Quellen

Der integrierte Provider `simai_framework` liest Core, Utilities sowie reguläre und Smart-Komponenten aus dem über einen Hash gebundenen Vertrag der festgelegten Framework-Laufzeit. Bei älteren Laufzeiten ohne diesen Verweis nutzt er einen kompatiblen `rule.json`-Adapter und warnt vor eingeschränkter Genauigkeit. Für ein anderes Projekt verwenden Sie `provider: "contract_json"` und eine Datei mit dem Schema `docara.documentation_source.v1`. Der Vertrag enthält nur stabile Schlüssel und öffentliches Verhalten. Die interne Formatierung des Quellcodes beeinflusst den Fingerabdruck nicht.

## Dateien, die eine Seite beschreibt

Der Provider `page_sources` eignet sich für beliebigen Code in jeder Sprache: Die Seite listet selbst die Dateien auf, die sie beschreibt, und Docara speichert bei der Abnahme den SHA-256 ihres Inhalts. Ändert sich eine dieser Dateien, erhält die Seite den Status `changed`, und der Bericht zeigt, welche Dateien sich geändert haben.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: Einstellungen
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots` – Namen für Codeordner: relativ zum Website-Ordner (`../ui-source`) oder absolut. Ein Pfad `wurzel:pfad` beginnt in einem solchen Ordner, ein Pfad ohne Wurzelnamen im Website-Ordner.
- `routes` – Abschnitte ohne Sprachpräfix. Eine Seite der Ausgangssprache darin ohne `sources` erhält den Status `unbound`. Ohne `routes` werden alle Seiten der Ausgangssprache überwacht.
- Nur die Seite der `source_locale` deklariert `sources`. Übersetzungen folgen ihr über die [Übersetzungsverfolgung](/de/authoring/multilingual-site/).
- `*` und `?` sind nur im letzten Pfadsegment erlaubt: `src/view/*.scss`. Ein Muster, das keine Datei findet, und eine fehlende Datei ergeben den Status `missing`.
- Pfade sind nur relativ: Ein absoluter Pfad, `..`, `\` und ein symbolischer Link aus der Wurzel heraus brechen die Prüfung mit einem Fehler ab.
- Die Bytes der Datei werden unverändert gehasht: Auch eine Änderung an einem Kommentar oder an der Formatierung macht die Seite `changed`. Listen Sie möglichst eng gefasste Dateien auf.

Die Abnahme ist derselbe Plan, der Schlüssel der Seite ist ihre Adresse:

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

Eine Seite ohne Code schließen Sie mit Begründung aus:
`--key=/ru/guide/overview/ --exclude-reason="Überblick ohne Code" --dry-run`.

### Strenge Abschnitte

`strict_sections` listet Abschnitte ohne Sprachpräfix auf. Eine Seite mit dem Status `changed` oder `missing` in einem solchen Abschnitt bricht den Build mit `DOCUMENTATION_STRICT_SECTION_BLOCKED` ab, und `docara documentation status` endet mit einem Exit-Code ungleich null. Die Statuswerte `new`, `unverified` und `unbound` sowie Seiten außerhalb strenger Abschnitte bleiben im Bericht und halten den Build nicht an. Ohne `strict_sections` ist alles nur ein Bericht.

## Statuswerte

- `current` – Quelle, Markdown und erforderliche Beispiele sind abgenommen.
- `new` und `changed` – ein Eintrag wurde hinzugefügt oder sein öffentlicher Vertrag hat sich geändert.
- `missing` und `missing_example` – eine Seite oder ein erforderliches Beispiel fehlt.
- `unverified` – das abgenommene Markdown oder Beispiel wurde bearbeitet.
- `orphan` – der ursprüngliche Eintrag existiert nicht mehr.
- `excluded` – die Dokumentation ist bewusst nicht erforderlich und ein Grund ist hinterlegt.
- `unbound` – eine Seite in einem `page_sources`-Abschnitt deklariert keine `sources`.

Bei `page_sources` bedeutet `changed`, dass sich mindestens eine deklarierte Datei geändert hat (aufgeführt in `changed_sources`), und `missing`, dass ein Pfad keine Datei gefunden hat (aufgeführt in `missing_sources`).

Schlüsselkonflikte und mehrdeutige Zuordnungen erscheinen separat als technische Diagnosen. Ein redaktioneller Status verdeckt sie nicht.

## Abgleich mit einer Framework-Version

Ein optionaler `linkage`-Block einer Quelle in `documentation_tracking.sources` verbindet Seiten nach dem Standard `simai.linkage` mit dem Änderungsprotokoll einer SIMAI-Framework-Version. Die Felder heißen `inventory`, `since`, `changes`, `journal`, `usage` und `brought_up_on`. `docara documentation linkage` zeigt mit einem Auszug aus dem Protokoll, welche Seiten Komponenten beschreiben, die sich seit `since` geändert haben. Der Build schreibt dieselben Angaben nach `build_<environment>.docara/framework-linkage.json` und läuft bei Treffern weiter. Die Optionen stehen in der [Befehlsreferenz](/de/reference/cli/).

## Sicher mit einem Agenten arbeiten

Der Agent liest zuerst `documentation status` und die konkrete Ausgabe von `inspect source`, bearbeitet Markdown und gemeinsame Beispiele und führt `validate project`, den Build und `verify-static` aus. Die Abnahme wird separat mit `documentation accept --dry-run` vorbereitet. Jede Änderung der Eingaben macht den Plan ungültig. Docara ruft keine KI auf, greift nicht auf das Netzwerk zu und bearbeitet die Dokumentation nicht eigenständig.

## Siehe auch

- [Seitenprofile](/de/authoring/page-profiles/) – eine weitere optionale Seitenprüfung
- [Mehrsprachige Website](/de/authoring/multilingual-site/) – Aktualität von Übersetzungen
- [CLI-Befehle](/de/reference/cli/) – die `documentation`-Befehle
