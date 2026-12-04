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

## Statuswerte

- `current` – Quelle, Markdown und erforderliche Beispiele sind abgenommen.
- `new` und `changed` – ein Eintrag wurde hinzugefügt oder sein öffentlicher Vertrag hat sich geändert.
- `missing` und `missing_example` – eine Seite oder ein erforderliches Beispiel fehlt.
- `unverified` – das abgenommene Markdown oder Beispiel wurde bearbeitet.
- `orphan` – der ursprüngliche Eintrag existiert nicht mehr.
- `excluded` – die Dokumentation ist bewusst nicht erforderlich und ein Grund ist hinterlegt.

Schlüsselkonflikte und mehrdeutige Zuordnungen erscheinen separat als technische Diagnosen. Ein redaktioneller Status verdeckt sie nicht.

## Abgleich mit einer Framework-Version

Ein optionaler `linkage`-Block einer Quelle in `documentation_tracking.sources` verbindet Seiten nach dem Standard `simai.linkage` mit dem Änderungsprotokoll einer SIMAI-Framework-Version. Die Felder heißen `inventory`, `since`, `changes`, `journal`, `usage` und `brought_up_on`. `docara documentation linkage` zeigt mit einem Auszug aus dem Protokoll, welche Seiten Komponenten beschreiben, die sich seit `since` geändert haben. Der Build schreibt dieselben Angaben nach `build_<environment>.docara/framework-linkage.json` und läuft bei Treffern weiter. Die Optionen stehen in der [Befehlsreferenz](/de/reference/cli/).

## Sicher mit einem Agenten arbeiten

Der Agent liest zuerst `documentation status` und die konkrete Ausgabe von `inspect source`, bearbeitet Markdown und gemeinsame Beispiele und führt `validate project`, den Build und `verify-static` aus. Die Abnahme wird separat mit `documentation accept --dry-run` vorbereitet. Jede Änderung der Eingaben macht den Plan ungültig. Docara ruft keine KI auf, greift nicht auf das Netzwerk zu und bearbeitet die Dokumentation nicht eigenständig.

## Siehe auch

- [Seitenprofile](/de/authoring/page-profiles/) – eine weitere optionale Seitenprüfung
- [Mehrsprachige Website](/de/authoring/multilingual-site/) – Aktualität von Übersetzungen
- [CLI-Befehle](/de/reference/cli/) – die `documentation`-Befehle
