---
description: "Den Docara-Skill für einen KI-Agenten installieren und damit eine Website anlegen, Inhalte umziehen, Seiten bearbeiten und die Veröffentlichung vorbereiten."
tags: [ki, agent, skill, claude, codex]
---

# Mit einem KI-Agenten arbeiten

Mit dem Docara-Skill kann ein KI-Agent eine Dokumentationswebsite betreuen. Er legt das Projekt an, schreibt Seiten, fügt Komponenten ein und baut und prüft die Website. Der Agent arbeitet in Ihrem Projektordner und erhält seine Aufgaben in natürlicher Sprache. Der Skill steht unter der Apache-Lizenz 2.0 und benötigt neben Docara keine weiteren Werkzeuge.

## Installation

Der Skill ist im Docara-Paket enthalten: Nach `composer require simai/docara` liegt er im Ordner `vendor/simai/docara/skills/docara` Ihres Projekts. Verlinken Sie ihn aus dem Projektstamm, dann wird der Skill bei jedem `composer update` zusammen mit Docara aktualisiert:

```bash
# Claude Code, für alle Projekte
mkdir -p ~/.claude/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.claude/skills/docara
# Claude Code, nur für dieses Projekt
mkdir -p .claude/skills
ln -s ../../vendor/simai/docara/skills/docara .claude/skills/docara
# Codex
mkdir -p ~/.codex/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.codex/skills/docara
```

Der Skill funktioniert auch mit anderen Agenten, die das Format [Agent Skills](https://agentskills.io/specification) unterstützen. Den jeweiligen Skill-Ordner finden Sie in der Dokumentation Ihres Agenten. Für den Build gelten dieselben Voraussetzungen für [PHP, Composer und Node.js](/de/start/templates/) wie beim Arbeiten ohne Agenten.

## Welche Aufgaben kann der Agent übernehmen?

Der Agent wählt den Skill selbst aus, wenn das Projekt eine `docara.json` enthält oder Sie Docara erwähnen. Einige Beispiele:

- „Erstelle für meine Bibliothek eine Dokumentationswebsite auf Englisch und Russisch.“
- „Übertrage die Dokumentation aus dem Ordner `docs/` nach Docara und richte das Menü ein.“
- „Ergänze eine Installationsanleitung mit einem Tab pro Betriebssystem.“
- „Aktualisiere Docara auf die neueste Version und prüfe, ob sich die Website bauen lässt.“
- „Der Build bricht mit einer Fehlermeldung ab. Finde die Ursache und behebe sie.“

Der Skill orientiert sich an der installierten Docara-Version. Er liest `docara capabilities --json` und verwendet nur verfügbare Befehle. Zum Abschluss nennt der Agent seine Änderungen und die ausgeführten Prüfungen.

## Veröffentlichen

Der Agent baut die Website, führt `verify-static` aus und zeigt das Ergebnis unter einer lokalen Adresse. Den fertigen Ordner `build_production/` können Sie [auf jedem statischen Webhost veröffentlichen](/de/build/publish/). Sie verwalten die Zugangsdaten, sichern den bisherigen Stand und geben die Veröffentlichung frei. Der Skill führt selbst keine Bereitstellung auf einem öffentlichen Server aus.

## Die Datei AGENTS.md

In einem neuen Projekt legt `init` eine `AGENTS.md` an. Sie enthält die Regeln für Seiten und die Prüfbefehle für Agenten, auch wenn der Skill fehlt. Der Skill ergänzt Informationen zu Einstellungen, Komponenten, Updates und Fehlerdiagnose.

## Siehe auch

- [Schnellstart](/de/start/quick-start/) – dieselben Schritte ohne Agenten
- [Entwickler-SDK](/de/development/developer-sdk/) – Befehle mit JSON-Ausgabe und MCP-Server für den Agenten
- [Qualität der Dokumentation](/de/authoring/documentation-quality/) – vom Agenten erstellte Inhalte prüfen
