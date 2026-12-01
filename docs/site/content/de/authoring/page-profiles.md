---
description: "Seitenprofile in docara.authoring.json: Seitentypen wählen oder ableiten, mit docara validate page prüfen, Seiten nach Typ anlegen und AGENTS.md verwenden."
---

# Seitenprofile

Ein Profil benennt den Typ der Seite, zum Beispiel Anleitung, Referenz oder Landingpage. Mit `docara validate page` prüfen Sie, ob die erforderlichen Bestandteile vorhanden sind, etwa nummerierte Schritte in einer Anleitung. Der Befehl gibt außerdem Fragen für die Redaktion aus. Er verändert kein Markdown, ruft keine KI auf und stoppt den Build nicht.

Profile sind optional. Ohne `docara.authoring.json` und ohne `profile` im Frontmatter werden Seiten nicht geprüft und die Build-Ausgabe bleibt unverändert. Ein neues Projekt aus `docara init` enthält die Datei von Anfang an, zusammen mit typbezogenen Seitengerüsten und einer `AGENTS.md` für KI-Assistenten.

## Die Datei `docara.authoring.json`

Die Datei liegt im Projektstamm neben `docara.json`:

```json
{
  "schema": "docara.authoring.v1",
  "default_profile": "article",
  "rules": [
    {"match": "index.md", "profile": "landing"},
    {"match": "start.md", "profile": "tutorial"},
    {"match": "reference/**", "profile": "reference"},
    {"match": "development/architecture.md", "profile": "explanation"}
  ]
}
```

| Feld | Bedeutung |
| --- | --- |
| `schema` | Dateityp, immer `docara.authoring.v1`. |
| `default_profile` | Profil für Seiten ohne passende Regel. Fehlt es, wird das Profil [automatisch abgeleitet](#wenn-kein-profil-angegeben-ist). |
| `infer_profiles` | `false` schaltet die Ableitung aus. Standard: `true`. |
| `rules` | Regeln, die Seiten anhand ihres Pfads ein Profil zuweisen. |
| `rules[].match` | Pfad der Seite relativ zum Sprachverzeichnis, etwa `reference/cli.md`. `*` steht für einen Namensteil im selben Verzeichnis, `**` für beliebig viele Verzeichnisse, `?` für ein Zeichen. |
| `rules[].profile` | Profil für die passenden Seiten. |
| `rules[].template` | [Vorlage](/de/authoring/page-templates/) für passende Seiten. Eine Regel benötigt `profile`, `template` oder beides. |
| `templates` | [Seitenvorlagen](/de/authoring/page-templates/) mit den vorgesehenen Abschnitten und ihrer Reihenfolge. |
| `audiences` | Zielgruppen der Website, z. B. `["reader", "author"]`. Derzeit wird nur das Format geprüft. Der Inhalt beeinflusst das Ergebnis nicht. |

Treffen zwei Regeln mit unterschiedlichen Profilen auf dieselbe Seite zu, stoppt die Prüfung mit `AUTHORING_RULE_CONFLICT`. Grenzen Sie die Pfade so ein, dass jede Seite genau ein Profil erhält.

## Profil im Frontmatter

Das Profil einer einzelnen Seite können Sie direkt in ihrem Frontmatter festlegen. Diese Angabe hat Vorrang vor den Regeln in `docara.authoring.json`:

```markdown
---
profile: how_to
---

# Eine Website veröffentlichen
```

## Profile und ihre Prüfkriterien

| Profil | Zweck | Erforderliche Bestandteile |
| --- | --- | --- |
| `landing` | Einstieg in einen Bereich und Aufforderung zum Handeln | Genau eine `#`-Überschrift, Einleitung, mindestens zwei `##`-Abschnitte sowie ein Link oder Block |
| `article` | Zusammenhängender Beitrag zu einem Thema | Genau eine `#`-Überschrift, Einleitung, mindestens ein `##`-Abschnitt |
| `tutorial` | Lernen anhand eines Beispiels vom Einstieg bis zum Ergebnis | Genau eine `#`-Überschrift, nummerierte Liste mit mindestens zwei Schritten |
| `how_to` | Lösung einer konkreten praktischen Aufgabe | Genau eine `#`-Überschrift, nummerierte Liste mit mindestens zwei Schritten |
| `reference` | Genaue Angaben zum Nachschlagen | Genau eine `#`-Überschrift, Einleitung sowie Tabelle, Liste, Code oder Block |
| `explanation` | Gründe, Aufbau und Grenzen erklären | Genau eine `#`-Überschrift, Einleitung, mindestens ein `##`-Abschnitt |

Fehlt ein Bestandteil, meldet `docara validate page` einen Code der Form `PAGE_PROFILE_<PART>_MISSING`, etwa `PAGE_PROFILE_ORDERED_STEPS_MISSING`. Jede geprüfte Seite erhält außerdem `PAGE_EDITORIAL_REVIEW_REQUIRED` mit inhaltlichen Fragen für die Redaktion, die ein Programm nicht beantwortet.

```bash
php vendor/bin/docara validate page /de/start/ --json
```

`docara build` gibt nach dem Build eine Zeile mit der Qualitätsbewertung und der Anzahl prüfbedürftiger Seiten aus. Die Website wird trotzdem gebaut. Einzelheiten liefert `docara qa report` (siehe [Qualität der Dokumentation](/de/authoring/documentation-quality/)).

## Wenn kein Profil angegeben ist

Greifen weder Frontmatter noch Regel noch `default_profile`, leitet Docara das Profil aus Pfad und Text ab. Es gilt der erste Treffer in dieser Reihenfolge:

| Merkmal | Profil |
| --- | --- |
| Datei `index.md` in einem beliebigen Verzeichnis | `landing` |
| Verzeichnis- oder Dateiname: `tutorial`, `getting-started`, `quickstart`, `learn` | `tutorial` |
| Verzeichnis- oder Dateiname: `how-to`, `howto` | `how_to` |
| Verzeichnis- oder Dateiname: `reference`, `api`, `glossary` | `reference` |
| Verzeichnis- oder Dateiname: `explanation`, `concepts`, `architecture` | `explanation` |
| Mindestens drei nummerierte Schritte | `how_to` |
| Tabellen, Listen und Definitionen machen mindestens 60 % der Textzeilen aus | `reference` |
| Alle übrigen Fälle | `article` |

Ein abgeleitetes Profil ist nur ein Hinweis. `docara validate page` meldet es mit `PAGE_PROFILE_INFERRED` und der Begründung. Fehlende Bestandteile sind als `advisory` gekennzeichnet. Der Build zählt sie nicht und läuft weiter. Stimmt der Typ, tragen Sie `profile:` ins Frontmatter ein. Mit `"infer_profiles": false` in `docara.authoring.json` schalten Sie die Ableitung aus.

Die Ableitung funktioniert nur in Projekten mit `docara.authoring.json`. Ältere Websites ohne diese Datei lassen sich wie gewohnt bauen.

## Eine Seite nach Typ anlegen

`docara scaffold page` erstellt eine Seite des gewünschten Typs mit Frontmatter, einem Platz für `description` und den typischen Abschnitten:

```bash
php vendor/bin/docara scaffold page --type=how_to --title="Schlüssel wechseln"
php vendor/bin/docara scaffold page guides/install --type=tutorial --title="Installation"
```

Ohne Adresse landet die Seite im Verzeichnis ihres Typs, sofern es existiert (`getting-started/`, `how-to/`, `reference/`, `explanation/`). Der Titel bestimmt den Dateinamen. Der Vorlagentext erscheint in der Standardsprache, wenn sie Englisch oder Russisch ist, andernfalls auf Englisch. Die neue Seite trägt `draft: true`. Ersetzen Sie die Anleitungstexte und entfernen Sie diese Zeile, um die Seite zu veröffentlichen. Mit `--dry-run` wird wie bei Smart-Komponenten nur ein Plan erstellt.

## Anleitung für KI-Assistenten

`docara init` legt eine `AGENTS.md` im Projektstamm an. Viele KI-Assistenten für die Softwareentwicklung lesen diese Datei. Sie beschreibt das Projekt, Seitentypen und Pflichtbestandteile, Schreibregeln, den Befehl zum Anlegen einer Seite und die vor Abschluss auszuführenden Prüfungen. Sie können die Datei bearbeiten.

Existiert `AGENTS.md` bereits, lässt `init` sie unverändert und schreibt die Anleitung nach `docs/AGENTS.docara.md`. Verweisen Sie in Ihrer `AGENTS.md` darauf.

Denselben Standard liefern `docara capabilities --json` im Feld `documentation_standard` und das MCP-Werkzeug `docara_authoring_standard`.

## Fehler in der Konfiguration

| Code | Ursache und Abhilfe |
| --- | --- |
| `AUTHORING_JSON_INVALID` | Die Datei enthält kein gültiges JSON. **Abhilfe:** Korrigieren Sie die Syntax. |
| `AUTHORING_SCHEMA_INVALID` | Die Datei enthält kein Objekt. **Abhilfe:** Beginnen Sie mit `{"schema": "docara.authoring.v1", ...}`. |
| `SCHEMA_VALIDATION_FAILED` | Unbekanntes Feld, ungültiges Profil oder ein `match`-Pfad mit führendem `/` oder mit `..`. **Abhilfe:** Vergleichen Sie die Datei mit der Tabelle oben. |
| `AUTHORING_FILE_UNSAFE` | Die Datei ist ein symbolischer oder harter Link. **Abhilfe:** Ersetzen Sie sie durch eine reguläre Datei. |
| `AUTHORING_RULE_CONFLICT` | Auf die Seite treffen Regeln mit unterschiedlichen Profilen zu. **Abhilfe:** Grenzen Sie die Pfade in `match` ein. |
| `AUTHORING_PROFILE_UNKNOWN` | Unbekanntes Profil. **Abhilfe:** Wählen Sie eines der sechs Profile. |

## Siehe auch

- [Seitenvorlagen](/de/authoring/page-templates/) – genaue Abschnittsfolge für Seiten derselben Art
- [Seitenmetadaten](/de/authoring/markdown/#seitenmetadaten) – der Schlüssel `profile`
- [Projektvorlagen und Umgebung](/de/start/templates/) – Gerüste nach Seitentyp und `AGENTS.md`
- [CLI-Befehle](/de/reference/cli/) – `scaffold page` und `validate page`
- [Qualität der Dokumentation](/de/authoring/documentation-quality/) – Bewertung von 0 bis 100 und Fragen zur inhaltlichen Prüfung
- [Aktualität der Dokumentation](/de/authoring/documentation-tracking/)
- [JSON-Schemas](/de/reference/schemas/) – das Schema `docara.authoring.v1`
- [Fehlercodes](/de/reference/errors/)
