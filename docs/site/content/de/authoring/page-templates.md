---
description: "Seitenvorlagen in docara.authoring.json: gemeinsame Abschnitte für gleichartige Seiten definieren, ihre Reihenfolge prüfen und Seiten mit generierten Abschnitten anlegen."
---

# Seitenvorlagen

Eine Vorlage gibt Seiten derselben Art eine gemeinsame Struktur: welche `##`-Abschnitte vorkommen, in welcher Reihenfolge sie stehen und welche erforderlich sind. Leser finden dieselbe Information so auf jeder Referenzseite an derselben Stelle. Autoren und KI-Assistenten können weitere Seiten nach demselben Muster schreiben.

Ein [Profil](/de/authoring/page-profiles/) bestimmt den Seitentyp, etwa Referenz, und prüft allgemeine Merkmale wie eine Tabelle oder Liste. Die Vorlage gibt darüber hinaus die konkreten Abschnitte vor. Weist sie ein Profil zu, gilt es auch für die anhand dieser Vorlage erstellte Seite.

Vorlagen sind optional. Solange keiner Seite eine Vorlage zugewiesen ist, führt Docara keine zusätzlichen Prüfungen durch.

## Beispiel

Eine Vorlage für Komponentenseiten und die Regel, die sie allen Seiten im Verzeichnis `components/` zuweist:

```json
{
  "schema": "docara.authoring.v1",
  "templates": {
    "component": {
      "description": "Referenzseite einer Komponente.",
      "profile": "reference",
      "sections": [
        {"id": "example", "heading": "Beispiel", "required": true, "example": true},
        {"id": "markup", "heading": "Markup", "required": true,
         "hint": "Minimales gültiges Markup mit den erforderlichen Bestandteilen."},
        {"id": "variants", "heading": "Varianten", "example_per_subsection": true},
        {"id": "accessibility", "heading": "Barrierefreiheit", "required": true},
        {"id": "classes", "heading": "Klassen", "required": true, "generated": true},
        {"id": "see-also", "heading": "Siehe auch"}
      ]
    }
  },
  "rules": [
    {"match": "components/**", "template": "component"}
  ]
}
```

Eine Seite nach dieser Vorlage beginnt mit `#` und einer kurzen Einleitung. Es folgen `## Beispiel`, `## Markup` und die weiteren Abschnitte der Liste. „Varianten“ und „Siehe auch“ sind optional, die übrigen Abschnitte sind Pflicht.

## Vorlagenfelder

| Feld | Bedeutung |
| --- | --- |
| `templates` | Vorlagen des Projekts. Als Schlüssel dient die Vorlagen-ID aus lateinischen Kleinbuchstaben, Ziffern, `_` und `-`. |
| `description` | Verwendungszweck. Hilft KI-Assistenten bei der Auswahl der Vorlage. |
| `profile` | Profil der Seiten nach dieser Vorlage. Ein Profil im Frontmatter oder eine Regel mit `profile` hat Vorrang. |
| `other_sections` | `true` erlaubt zusätzliche `##`-Abschnitte außerhalb der Vorlage. Standard: `false`. Ein zusätzlicher Abschnitt erzeugt dann einen Hinweis. |
| `sections` | Abschnitte in der vorgesehenen Reihenfolge. |
| `sections[].id` | Feste ID des Abschnitts. `template_omit` verweist auf sie. |
| `sections[].heading` | Text der `##`-Überschrift. Eine Zeichenkette für alle Sprachen oder ein Objekt nach Sprache, etwa `{"de": "Beispiel", "en": "Example"}`. |
| `sections[].required` | Bei `true` ist der Abschnitt erforderlich. |
| `sections[].example` | Bei `true` muss im Abschnitt ein Live-Beispiel mit `:::example` stehen. |
| `sections[].example_per_subsection` | Bei `true` benötigt jeder `###`-Unterabschnitt ein Live-Beispiel. So hat jede Variante und jeder Zustand ein eigenes Beispiel. |
| `sections[].generated` | Bei `true` erzeugt ein Projektprogramm den Abschnitt. Siehe [Generierte Abschnitte](#generierte-abschnitte). |
| `sections[].hint` | Beschreibt, was in den Abschnitt gehört. Erscheint im Gerüst einer neuen Seite als Kommentar. |

## Vorlagen einer Seite zuweisen

Der erste zutreffende Eintrag bestimmt die Vorlage:

1. `template` im Frontmatter der Seite.
2. Eine Regel in `rules`, deren Pfad auf die Seite passt und die `template` enthält.

Treffen Regeln mit unterschiedlichen Vorlagen zu, stoppt die Prüfung mit `AUTHORING_RULE_CONFLICT`. Dieselbe Regel kann sowohl `profile` als auch `template` angeben.

```markdown
---
template: component
---

# Schaltfläche
```

Fehlt ein Abschnitt absichtlich, etwa weil eine Komponente keine eigenen Klassen hat, führen Sie seine ID unter `template_omit` auf:

```markdown
---
template_omit: [classes]
---
```

## Was docara validate page prüft

`docara validate page` vergleicht die `##`-Abschnitte mit der Vorlage und meldet jede Abweichung mit einem eigenen Code. Überschriften innerhalb von Codeblöcken zählen nicht. Ein abschließender Anker `{#id}` beeinflusst die Prüfung nicht.

| Code | Problem |
| --- | --- |
| `PAGE_TEMPLATE_SECTION_MISSING` | Ein Pflichtabschnitt fehlt. |
| `PAGE_TEMPLATE_SECTION_UNKNOWN` | Der Abschnitt steht nicht in der Vorlage und `other_sections` ist ausgeschaltet. |
| `PAGE_TEMPLATE_SECTION_ORDER` | Die Reihenfolge der Abschnitte stimmt nicht. |
| `PAGE_TEMPLATE_EXAMPLE_MISSING` | In einem Abschnitt mit `example` fehlt das Live-Beispiel. |
| `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | Unter einer `###`-Überschrift eines Abschnitts mit `example_per_subsection` fehlt das Live-Beispiel. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | Ein generierter Abschnitt enthält Text außerhalb des generierten Bereichs. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | Für die Seitensprache sind keine Überschriften in der Vorlage definiert. Dies ist ein Hinweis. Seiten dieser Sprache werden nicht geprüft. |

Wie bei Profilhinweisen läuft der Build weiter. In `docara qa report` werden diese Befunde unter `QUALITY_TEMPLATE_MISMATCH` zusammengefasst und mindern die Vollständigkeitsbewertung der Seite.

```bash
php vendor/bin/docara validate page /de/components/inline/button/ --json
```

## Eine Seite aus einer Vorlage erstellen

`docara scaffold page --template` erzeugt eine Seite mit allen Abschnitten in der Reihenfolge der Vorlage:

```bash
php vendor/bin/docara scaffold page components/inline/badge --template=component --title="Abzeichen"
```

Das Gerüst enthält:

- `template` und das zugehörige Profil im Frontmatter sowie `draft: true`;
- Anleitungstext für Einleitung und Abschnitte;
- den Hinweis aus `hint` als unsichtbaren HTML-Kommentar;
- einen leeren generierten Bereich im dafür vorgesehenen Abschnitt;
- einen Hinweis zum Einfügen eines Live-Beispiels an allen erforderlichen Stellen.

Ersetzen Sie die Anleitungstexte, ergänzen Sie die Beispiele und entfernen Sie `draft: true`. `docara qa report` erkennt auf der Seite verbliebene Anleitungstexte. Die Gerüste aus einer Vorlage und aus einer [Dokumentationsquelle](/de/authoring/documentation-tracking/) lassen sich nicht kombinieren. Wählen Sie eine der beiden Möglichkeiten.

## Generierte Abschnitte

Ein Programm des Projekts schreibt den generierten Abschnitt, etwa eine Klassentabelle aus CSS oder eine API-Referenz aus dem Manifest. Änderungen nehmen Sie am Quellcode oder am erzeugenden Programm vor, nicht am generierten Text.

Das Programm schreibt den Abschnitt zwischen zwei Markierungen, die jeweils auf einer eigenen Zeile stehen:

```markdown
## Klassen

<!-- docara:generated -->
| Klasse | CSS |
| --- | --- |
| `sf-button` | `display: inline-flex` |
<!-- /docara:generated -->
```

Erzeugt das Programm den gesamten Abschnitt, kann auch die Überschrift zwischen den Markierungen stehen. Die Markierungen funktionieren auf jeder Seite, unabhängig von Vorlagen. Der generierte Bereich beeinflusst die Aktualität der Übersetzung nicht. Das Programm baut ihn für jede Sprache neu. Eine Markierung ohne Gegenstück stoppt die Prüfung mit `PAGE_TEMPLATE_GENERATED_REGION_INVALID`.

## Fehler in der Konfiguration

| Code | Ursache und Abhilfe |
| --- | --- |
| `AUTHORING_TEMPLATE_UNKNOWN` | Regel, Frontmatter oder `--template` nennt eine Vorlage, die nicht in `templates` steht. **Abhilfe:** Korrigieren Sie die ID oder ergänzen Sie die Vorlage. |
| `AUTHORING_TEMPLATE_INVALID` | Zwei Abschnitte haben dieselbe ID oder Überschrift, oder ein generierter Abschnitt verlangt ein Live-Beispiel. **Abhilfe:** Verwenden Sie eindeutige IDs und Überschriften. Beispiele in einem generierten Abschnitt erstellt das Programm. |
| `AUTHORING_RULE_INVALID` | Die Regel enthält weder `profile` noch `template`. **Abhilfe:** Ergänzen Sie eines der Felder oder entfernen Sie die Regel. |
| `AUTHORING_TEMPLATE_OMIT_INVALID` | `template_omit` enthält eine für die Vorlage unbekannte ID. **Abhilfe:** Geben Sie nur IDs vorhandener Vorlagenabschnitte an. |

## Siehe auch

- [Seitenprofile](/de/authoring/page-profiles/) – Seitentypen und `docara.authoring.json`
- [Seitenmetadaten](/de/authoring/markdown/#seitenmetadaten) – `template` und `template_omit`
- [Qualität der Dokumentation](/de/authoring/documentation-quality/) – Bewertung von 0 bis 100
