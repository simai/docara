---
description: "Versionsnummern von Docara, Änderungen in Major-, Minor- und Patch-Versionen, Änderungsprotokoll, Hinweise auf veraltete Namen und Updates."
tags: [versions, changelog, update, deprecated]
---

# Versionen und Änderungen

Docara folgt der [semantischen Versionierung](https://semver.org/lang/de/): `major.minor.patch`, zum Beispiel `3.10.0`.

| Teil der Versionsnummer | Was sich ändert | Anpassung des Projekts |
| --- | --- | --- |
| patch: `3.10.0` → `3.10.1` | Fehlerkorrekturen | Nicht erforderlich |
| minor: `3.9` → `3.10` | Neue Komponenten, Parameter und Befehle. Ältere Namen funktionieren mit einer Warnung weiter. | Nicht erforderlich. Beheben Sie Warnungen vor dem nächsten Minor-Update. |
| major: `2.x` → `3.0` | Änderungen, die mit früheren Projekten nicht kompatibel sind | Erforderlich, gemäß Migrationsanleitung |

Fehlercodes bleiben über Versionswechsel hinweg stabil. Eine anhand des Codes gefundene Lösung gilt daher auch nach einem Update.

## Änderungsprotokoll

Alle Änderungen stehen im englischsprachigen [CHANGELOG.md](https://github.com/simai/docara/blob/main/CHANGELOG.md) des Docara-Repositorys, gegliedert in „Added“ (hinzugefügt), „Changed“ (geändert), „Fixed“ (behoben) und „Deprecated“ (veraltet). Derselbe Text erscheint in der jeweiligen Versionsbeschreibung unter [Releases](https://github.com/simai/docara/releases). „Unreleased“ am Anfang des Protokolls enthält Änderungen für die nächste Version.

Die installierte Version finden Sie in `composer.lock` oder mit diesem Befehl:

```bash
composer show simai/docara
```

## Veraltete Namen

Wenn ein Parametername oder ein Wert ersetzt wird, funktioniert die bisherige Schreibweise bis zur nächsten Minor-Version. Der Build läuft weiter und meldet in einer Zeile, wie viele veraltete Namen noch verwendet werden. `docara validate page <Pfad>` zeigt jede Stelle und ihren Ersatz mit dem Code `MARKDOWN_PARAMETER_DEPRECATED`. Siehe [Veraltete Parameternamen](/de/start/component-model/#устаревшие-имена-параметров).

Prüfen Sie vor dem Wechsel auf eine neue Minor-Version, dass keine Warnungen mehr vorliegen:

```bash
php vendor/bin/docara build production
```

## Docara aktualisieren

Innerhalb einer Major-Version wählt `docara upgrade` die neue Version, baut und prüft die Website in einer Projektkopie und ersetzt die Dateien erst nach erfolgreicher Prüfung. Der Wechsel auf eine neue Major-Version erfolgt manuell. Beide Verfahren sind unter [Docara aktualisieren](/de/build/update/) beschrieben.

## Siehe auch

- [Docara aktualisieren](/de/build/update/)
- [Fehlercodes](/de/reference/errors/)
- [Befehle](/de/reference/cli/)
