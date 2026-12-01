---
description: "Wie docara qa report die Dokumentation auf einer Skala von 0 bis 100 bewertet, wie sich die Punktzahl errechnet und wie Sie CI und inhaltliche Prüfung einrichten."
tags: [qualität, bewertung, prüfung, bericht, ci, ki]
profile: reference
---

# Qualität der Dokumentation

`docara qa report` prüft die gebaute Website und bewertet die Dokumentation mit 0 bis 100 Punkten. Der Bericht zeigt, welche Seiten Aufmerksamkeit benötigen und welche Korrekturen am meisten bewirken. `docara qa review-packet` bereitet Fragen vor, die ein Programm nicht beantworten kann: Stimmen die Angaben? Ist der Text verständlich? Hilft die Seite bei der Aufgabe? Diese Fragen beantwortet ein Mensch oder ein KI-Assistent.

Beide Befehle funktionieren offline und ändern keine Seiten. Docara selbst ruft keine KI auf. Dieselbe Website erhält immer dieselbe Bewertung.

## Bericht erstellen

Bauen Sie zuerst die Website und führen Sie dann den Bericht für denselben Build aus:

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
php vendor/bin/docara qa report --env=production --html --top=15
```

| Option | Wirkung |
| --- | --- |
| `--env` | Zu prüfender Build: `build_<env>/`. Wie bei `docara build` ist `local` voreingestellt. |
| `--top` | Anzahl der Einträge in der Liste der vorrangigen Korrekturen. Standard: 10. |
| `--html` | Speichert den Bericht zusätzlich als HTML-Seite. |
| `--min-score` | Aktiviert die strenge Prüfung. Unterhalb dieser Punktzahl schlägt der Befehl fehl. |
| `--json` | Gibt das Ergebnis als JSON aus. |

Der Bericht liegt neben dem Build unter `build_production.docara/quality-report.json`. Mit `--html` kommt `build_production.docara/quality-report.html` hinzu. Die Dateien werden nicht auf der Website veröffentlicht.

Beispielausgabe:

```text
Documentation quality: 93/100 — 102 page(s) scored, 48 need attention, 15 skipped.

  completeness   83
  freshness      n/a (documentation tracking off)
  findability    93
  readability    95
  accessibility  100
  links          100

Fix first:
  1. +0.07  /de/components/images-and-files/figure/  QUALITY_DESCRIPTION_MISSING
       No description in front matter or in the page file. Add description: one sentence about what the reader gets from the page.

Biggest gains by check (fixed on every page):
  +2.86  QUALITY_DESCRIPTION_MISSING on 42 page(s)

Report (json): build_production.docara/quality-report.json
```

Gibt es im Projekt eine `docara.authoring.json`, gibt `docara build` nach dem Build eine Zeile mit der Bewertung aus:

```text
Documentation quality: 93/100, 48 page(s) need attention (docara qa report --env=production).
```

Ohne diese Datei bleibt die Ausgabe unverändert. Die Punktzahl allein bricht den Build nie ab.

## Was geprüft wird

Die Prüfungen sind in sechs Gruppen eingeteilt. Jede hat einen festen Code, eine Stufe und einen Korrekturhinweis. Bei `warning` geraten Leser voraussichtlich in Schwierigkeiten. Bei `advice` lohnt sich ein Blick auf die betreffende Seite.

| Gruppe | Prüfkriterien |
| --- | --- |
| Vollständigkeit (completeness) | Die vom Seitenprofil geforderten Bestandteile sind vorhanden. Die Beschreibung (`description`) umfasst 40 bis 160 Zeichen, die Seite mindestens 80 Wörter. Es sind weder Anleitungstexte aus `scaffold page` noch Links auf Entwürfe übrig. |
| Aktualität (freshness) | Seit dem letzten Abgleich haben sich die überwachten Quellen nicht geändert. Diese Gruppe ist nur bei aktivierter [Dokumentationsverfolgung](/de/authoring/documentation-tracking/) relevant. |
| Auffindbarkeit (findability) | Die Seite erscheint im Menü und in der Suche. Andere Seiten verweisen darauf. Sie verlinkt selbst weitere Seiten oder enthält „Siehe auch“. Sie hat Tags, oder ein Wort des Titels kommt in der Beschreibung oder im ersten Absatz vor. |
| Lesbarkeit (readability) | Sätze haben durchschnittlich höchstens 20 Wörter, kein Satz mehr als 40. Die Seite umfasst höchstens 2.500 Wörter. Ab mehr als 600 Wörtern gibt es Abschnitte mit `##`. Überschriften der Ebenen 5 und 6 kommen nicht vor. Bei Sprachen mit nichtlateinischer Schrift stehen höchstens 25 % der Wörter in lateinischer Schrift. Englische Fachbegriffe sind im Glossar erklärt. |
| Barrierefreiheit (accessibility) | Bilder haben Alternativtexte (`alt`). Linktexte nennen ihr Ziel. Die Seite beginnt mit genau einer `#`-Überschrift. Überschriftenebenen folgen ohne Sprünge aufeinander. Tabellen haben eine Kopfzeile. Die Seitensprache ist angegeben. |
| Links (links) | Links führen zu vorhandenen Seiten und Dateien im Build. Anker `#…` existieren auf der Zielseite. |

Alle Codes mit Ursachen und Korrekturen finden Sie unter [Fehler bei der Dokumentationsqualität](/de/reference/errors/quality/).

Gezählt werden Wörter im Seitentext ohne Codeblöcke, Live-Beispiele und Schaltflächen. Den Anteil lateinischer Wörter prüft Docara nur bei Sprachen mit anderer Schrift, etwa Russisch, Ukrainisch oder Chinesisch. Docara erkennt den Namen `glossary` sowie zwei russische Namen für „Glossar“ und „Wörterbuch“. In JSON-Schreibweise lauten sie `"\u0433\u043b\u043e\u0441\u0441\u0430\u0440\u0438\u0439"` und `"\u0441\u043b\u043e\u0432\u0430\u0440\u044c"`. Gemeint sind die dekodierten Zeichen. Für jeden dieser Namen akzeptiert Docara sowohl `<Name>.md` als auch `<Name>/index.md`. Einen anderen Pfad legen Sie mit `quality.glossary` fest. Ein Begriff ist ein lateinisch geschriebenes, mit einem Kleinbuchstaben beginnendes Wort, das mindestens zweimal im Text steht. Namen wie Docara, Abkürzungen wie JSON und gängige englische Wörter wie source, output oder title zählen nicht dazu. Singular und Plural gelten als ein Begriff: Erklärt das Glossar asset, deckt das auch assets ab.

Das Thema gilt als benannt, wenn mindestens ein Titelwort mit vier oder mehr Buchstaben in der Beschreibung oder im ersten Absatz vorkommt, auch in einer anderen Wortform. So erkennt Docara einen gemeinsamen Begriff im englischen Titel „Update errors“ und im Text „error codes“. Wörter mit Bindestrich werden in Teilen verglichen. Enthält der Titel kein Wort mit mehr als drei Buchstaben, etwa „API“, entfällt die Prüfung.

Seiten mit `noindex` werden nicht bewertet, da die Website sie bewusst aus der Suche ausschließt.

## Berechnung der Punktzahl

Für alle Websites gilt dieselbe Formel:

1. Jede Gruppe einer Seite beginnt mit 100 Punkten. Eine fehlgeschlagene Prüfung kostet bei `warning` 25 Punkte und bei `advice` 10 Punkte. Derselbe Verstoß führt auch bei mehreren Vorkommen auf einer Seite nur einmal zum Abzug. Der Mindestwert ist 0.
2. Die Seitenbewertung ist ein gewichteter Mittelwert: Vollständigkeit 25, Aktualität 10, Auffindbarkeit 20, Lesbarkeit 15, Barrierefreiheit 15 und Links 15. Nicht anwendbare Gruppen, etwa Aktualität ohne aktivierte Verfolgung, entfallen. Die übrigen Gewichte behalten ihr Verhältnis.
3. Die Gruppenbewertungen für die Website und ihre Gesamtbewertung sind jeweils das arithmetische Mittel über die Seiten.

Beispiel: Fehlt die Beschreibung (completeness, warning) und bleibt das Thema unklar (findability, advice), erhält die Seite 75 Punkte für Vollständigkeit, 90 für Auffindbarkeit und 100 für die übrigen Gruppen. Ohne Dokumentationsverfolgung beträgt die Gewichtssumme 90. Die Seitenbewertung ist somit (25 × 75 + 20 × 90 + 15 × 100 × 3) / 90 ≈ 91.

Eine Seite gilt als prüfbedürftig, sobald mindestens eine Prüfung die Stufe `warning` meldet.

## Korrekturen priorisieren

Für jeden Befund berechnet der Bericht, wie stark die Gesamtbewertung steigen würde, wenn ausschließlich dieser Befund behoben wäre. Danach ist „Fix first“ sortiert. Bei Gleichstand stehen zunächst Warnungen und dann häufiger von anderen Seiten verlinkte Seiten weiter oben.

„Biggest gains by check“ zeigt darunter, wie viele Punkte die Behebung derselben Fehlerart auf allen Seiten bringen würde. Hier können Sie mit einer umfangreichen Überarbeitung beginnen.

## Strenger Modus für die CI

Standardmäßig gibt der Bericht nur Hinweise. Setzen Sie einen Mindestwert, damit die CI-Prüfung bei zu geringer Qualität fehlschlägt:

```bash
php vendor/bin/docara qa report --env=production --min-score=80
```

Alternativ legen Sie die Grenze einmal in `docara.authoring.json` fest:

```json
{
  "schema": "docara.authoring.v1",
  "quality": {
    "min_score": 80,
    "glossary": "/de/reference/glossary/",
    "exclude": ["examples/**"]
  }
}
```

| Feld | Bedeutung |
| --- | --- |
| `quality.min_score` | Mindestpunktzahl zwischen 0 und 100. Wird sie unterschritten, endet `qa report` mit Exitcode 1 und `QUALITY_SCORE_BELOW_MINIMUM`. `--min-score` hat Vorrang. |
| `quality.glossary` | Adresse der Glossarseite, falls ihr Pfad von den oben genannten Standardnamen abweicht. |
| `quality.exclude` | Seiten außerhalb der Bewertung, etwa interne Beispiele. Pfade sind wie in `rules` relativ zum Sprachverzeichnis. `*` steht für einen Namensteil, `**` für beliebig viele Verzeichnisse. |

## Inhaltliche Prüfung

Ein Programm kann die sachliche Richtigkeit einer Seite nicht allein beurteilen. `docara qa review-packet` stellt dafür Fragen für Menschen oder KI-Assistenten zusammen:

```bash
php vendor/bin/docara qa review-packet /de/start/quick-start/ --env=production
php vendor/bin/docara qa review-packet --env=production
```

Mit einer Adresse entsteht ein Paket für eine Seite, andernfalls für die ganze Website. Unter `build_production.docara/review-packets/` liegen JSON für die Verarbeitung und Markdown zum Lesen. Darin finden Sie:

- vier Fragen pro Seite: Stimmen die Angaben mit den Quellen überein? Ist der Text verständlich? Löst er die Aufgabe? Funktionieren die Beispiele?
- Fragen zum Profil, etwa für eine Anleitung: „Sind alle Voraussetzungen vor dem ersten Schritt genannt?“
- Seitentext, Profil, Zielgruppen aus `audiences` und überwachte Quellen;
- Befunde des letzten `qa report`;
- das Antwortformat: Frage, Urteil (`pass`, `fail` oder `unsure`), Belegstelle und Korrektur.

Die von `docara init` erzeugte Datei `AGENTS.md` weist KI-Assistenten an, `qa report` und `qa review-packet` für jede geänderte Seite auszuführen. Über MCP stehen dieselben Funktionen als `docara_qa_report` und `docara_qa_review_packet` bereit.

## Was der Bericht nicht prüft

- Externe Links: Die Prüfung läuft offline.
- Sachliche Richtigkeit und Beispiele: Dafür sind die Fragen im Paket zur inhaltlichen Prüfung vorgesehen.
- Gestaltung und Layout: Prüfen Sie diese im Browser mit `docara qa smart`, `region` und `layout` (siehe [CLI-Befehle](/de/reference/cli/#qa)).

## Siehe auch

- [Seitenprofile](/de/authoring/page-profiles/) – erforderliche Bestandteile je Seitentyp
- [Aktualität der Dokumentation](/de/authoring/documentation-tracking/) – Grundlage der Gruppe Aktualität
- [Fehler bei der Dokumentationsqualität](/de/reference/errors/quality/) – alle Prüfcodes
- [CLI-Befehle](/de/reference/cli/#qa) – Optionen von `qa report` und `qa review-packet`
- [Build prüfen](/de/build/verify/)
