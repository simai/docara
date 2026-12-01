---
description: "Codes aus docara qa report zu Vollständigkeit, Aktualität, Auffindbarkeit, Lesbarkeit, Barrierefreiheit und Links mit Ursachen und Abhilfen."
tags: [quality, score, errors]
---

# Fehler bei der Dokumentationsqualität

Diese Codes meldet [`docara qa report`](/de/authoring/documentation-quality/). Der Code jedes Befunds steht in `quality-report.json` bei der jeweiligen Seite und in der Liste „Fix first“. Befunde unterbrechen den Build nicht. „warning“ weist auf ein wahrscheinliches Hindernis für den Leser hin, „advice“ empfiehlt eine Prüfung. Jeder fehlgeschlagene Prüfschritt kostet die Seite in der betroffenen Gruppe 25 Punkte (warning) oder 10 Punkte (advice).

## Vollständigkeit

| Code | Schweregrad | Ursache und Abhilfe |
| --- | --- | --- |
| `QUALITY_PROFILE_PART_MISSING` | warning | Der Seite fehlt ein vom Profil vorgeschriebener Bestandteil, etwa eine nummerierte Schrittfolge. Bei einem automatisch ermittelten Profil ist der Schweregrad advice. **Abhilfe:** Ergänzen Sie den Bestandteil oder weisen Sie ein passendes Profil zu. Einzelheiten zeigt `docara validate page <Pfad>`. |
| `QUALITY_TEMPLATE_MISMATCH` | warning | Die Seite weicht von ihrer Vorlage in `docara.authoring.json` ab. Ein Pflichtabschnitt fehlt, ein zusätzlicher Abschnitt ist vorhanden, die Reihenfolge stimmt nicht, ein ausführbares Beispiel fehlt oder ein generierter Abschnitt wurde von Hand bearbeitet. **Abhilfe:** Passen Sie die Abschnitte an, vermerken Sie bewusst ausgelassene Abschnitte in `template_omit` oder starten Sie den Generator erneut. Einzelheiten zeigt `docara validate page <Pfad>`. Siehe [Seitenvorlagen](/de/authoring/page-templates/). |
| `QUALITY_DESCRIPTION_MISSING` | warning | Weder das Frontmatter noch `<page>.page.json` enthält `description`. Eine beim Build aus dem ersten Absatz abgeleitete Beschreibung zählt nicht. **Abhilfe:** Beschreiben Sie in einem Satz, was die Seite dem Leser bietet. |
| `QUALITY_DESCRIPTION_LENGTH` | advice | Die Beschreibung ist kürzer als 40 oder länger als 160 Zeichen. **Abhilfe:** Fassen Sie die Beschreibung in einem Satz passender Länge zusammen. |
| `QUALITY_PAGE_STUB` | warning | Die Seite enthält außerhalb von Codeblöcken weniger als 80 Wörter. **Abhilfe:** Ergänzen Sie die Seite, führen Sie sie mit einer benachbarten Seite zusammen oder setzen Sie `draft: true`. |
| `QUALITY_PLACEHOLDER_LEFT` | warning | Die Seite enthält noch einen Hinweistext aus der Vorlage von `docara scaffold page`. Texte in Codeblöcken zählen nicht. **Abhilfe:** Ersetzen Sie den Hinweis durch den eigentlichen Inhalt. |
| `QUALITY_DRAFT_LINKED` | warning | Die Seite verweist auf einen unveröffentlichten Entwurf mit `draft: true`. **Abhilfe:** Veröffentlichen Sie den Entwurf oder entfernen Sie den Link. |

## Aktualität

| Code | Schweregrad | Ursache und Abhilfe |
| --- | --- | --- |
| `QUALITY_SOURCE_CHANGED` | warning | Die überwachte Quelle der Seite wurde seit dem letzten Abgleich geändert. Diese Prüfung setzt die [Dokumentationsverfolgung](/de/authoring/documentation-tracking/) voraus. **Abhilfe:** Aktualisieren Sie die Seite und bestätigen Sie den Abgleich mit `docara documentation plan` und `apply`. |

## Auffindbarkeit

| Code | Schweregrad | Ursache und Abhilfe |
| --- | --- | --- |
| `QUALITY_NOT_IN_NAVIGATION` | advice | Kein Menü der Website verlinkt die Seite. **Abhilfe:** Nehmen Sie die Seite ins Menü auf oder verlinken Sie sie auf der Abschnittsseite. |
| `QUALITY_NOT_IN_SEARCH` | advice | Die Suche ist aktiv, aber die Seite fehlt im Suchindex. **Abhilfe:** Entfernen Sie `search.indexed: false` oder schließen Sie eine interne Seite mit `quality.exclude` von der Bewertung aus. |
| `QUALITY_ORPHAN_PAGE` | warning | Keine andere Seite verweist aus ihrem Text auf diese Seite. Menülinks zählen nicht. Die Startseite einer Sprache ist von der Prüfung ausgenommen. **Abhilfe:** Verlinken Sie die Seite von Seiten, die Leser vorher besuchen. |
| `QUALITY_NO_RELATED_LINKS` | advice | Der Text enthält weder Links auf andere Seiten der Website noch einen Abschnitt „Siehe auch“. **Abhilfe:** Ergänzen Sie Links im Text oder einen Abschnitt „Siehe auch“. |
| `QUALITY_TOPIC_UNCLEAR` | advice | Die Seite hat keine Tags. Weder Beschreibung noch erster Absatz enthalten ein Wort des Titels mit mindestens vier Buchstaben, auch nicht in abgewandelter Form. **Abhilfe:** Ergänzen Sie `tags` oder nennen Sie das Thema des Titels in der Beschreibung. |

## Lesbarkeit

| Code | Schweregrad | Ursache und Abhilfe |
| --- | --- | --- |
| `QUALITY_SENTENCES_LONG` | advice | Die Sätze sind im Durchschnitt länger als 20 Wörter. Inline-Code zählt als ein Wort. Tabellen und Absätze, die Codebezeichner aufzählen, etwa Symbolnamen, zählen nicht. **Abhilfe:** Teilen Sie lange Sätze auf. Behandeln Sie pro Satz einen Gedanken. |
| `QUALITY_SENTENCE_TOO_LONG` | advice | Ein Satz enthält mehr als 40 Wörter. Wie bei der mittleren Satzlänge zählen Tabellen und Aufzählungen von Codebezeichnern nicht. **Abhilfe:** Teilen Sie den Satz in zwei oder drei Sätze auf. |
| `QUALITY_PAGE_TOO_LONG` | advice | Die Seite enthält außerhalb von Codeblöcken mehr als 2500 Wörter. **Abhilfe:** Teilen Sie die Seite nach Aufgaben oder Themen auf. |
| `QUALITY_NO_SUBHEADINGS` | advice | Die Seite enthält mehr als 600 Wörter, aber keine `##`-Überschrift. **Abhilfe:** Gliedern Sie die Seite in Abschnitte, damit Leser sie überfliegen können. |
| `QUALITY_HEADING_TOO_DEEP` | advice | Die Seite enthält Überschriften der Ebene 5 oder 6. **Abhilfe:** Beschränken Sie sich auf vier Ebenen oder teilen Sie die Seite auf. |
| `QUALITY_LATIN_HEAVY` | advice | In einer Sprache mit nichtlateinischer Schrift sind mehr als 25 % der Wörter außerhalb von Code in lateinischer Schrift geschrieben. **Abhilfe:** Übersetzen oder erklären Sie die Begriffe. Formatieren Sie Datei-, Feld- und Befehlsnamen als Code. |
| `QUALITY_TERM_NOT_IN_GLOSSARY` | advice | Mindestens drei englische Fachbegriffe kommen im Text jeweils mindestens zweimal vor und fehlen im Website-Glossar. Gewöhnliche englische Wörter wie source, output oder title zählen nicht als Fachbegriffe. Die Prüfung setzt ein Glossar voraus. **Abhilfe:** Erläutern Sie die Begriffe im Glossar oder verwenden Sie verständliche Alternativen. |

## Barrierefreiheit

| Code | Schweregrad | Ursache und Abhilfe |
| --- | --- | --- |
| `QUALITY_IMAGE_ALT_MISSING` | warning | Einem Bild fehlt der Alternativtext. **Abhilfe:** Beschreiben Sie das Bild, etwa mit `![Build-Ablauf](scheme.png)`. |
| `QUALITY_LINK_TEXT_GENERIC` | warning | Der Linktext fehlt oder benennt das Ziel nicht, etwa „hier“, „mehr“ oder „click here“. **Abhilfe:** Nennen Sie das Ziel: `[Website veröffentlichen](/de/build/publish/)`. |
| `QUALITY_HEADING_ORDER` | warning | Die Seite beginnt nicht mit einer einzelnen `#`-Überschrift oder enthält mehrere solcher Überschriften. **Abhilfe:** Setzen Sie genau eine `#`-Überschrift an den Anfang. |
| `QUALITY_HEADING_LEVEL_SKIPPED` | warning | Eine Überschrift überspringt eine Ebene, etwa von `##` direkt zu `####`. **Abhilfe:** Steigen Sie jeweils um eine Ebene ab. |
| `QUALITY_TABLE_HEADER_MISSING` | warning | Der Tabelle fehlt die Kopfzeile. **Abhilfe:** Tragen Sie die Spaltennamen in die erste Zeile ein. |
| `QUALITY_LANG_MISSING` | warning | Der gebauten Seite fehlt das Attribut `lang` oder sein Wert entspricht nicht der Seitensprache. **Abhilfe:** Prüfen Sie die Sprache der Seite in `docara.json`. Der Build setzt daraus `lang`. |

## Links

| Code | Schweregrad | Ursache und Abhilfe |
| --- | --- | --- |
| `QUALITY_LINK_BROKEN` | warning | Ein Link im Text verweist auf eine im Build fehlende Seite oder Datei oder führt aus der Website heraus. **Abhilfe:** Korrigieren Sie die Adresse oder stellen Sie die Seite wieder her. |
| `QUALITY_ANCHOR_MISSING` | warning | Ein Link verweist auf einen Anker `#…`, der auf der Zielseite fehlt. **Abhilfe:** Verweisen Sie auf eine vorhandene Überschrift. Beim Umbenennen einer Überschrift ändert sich auch ihr Anker. |

## Fehler des Befehls

| Code | Ursache und Abhilfe |
| --- | --- |
| `QUALITY_BUILD_MISSING` | Für die Prüfung fehlt ein vollständiger Build. Unter `build_<env>/_docara/` fehlt `page-metadata.json`. **Abhilfe:** Führen Sie `docara build <env>` ohne `--page` aus und wiederholen Sie den Bericht mit demselben `--env`. |
| `QUALITY_ENVIRONMENT_INVALID` | Der Umgebungsname in `--env` enthält ungültige Zeichen. **Abhilfe:** Verwenden Sie wie bei `docara build` Buchstaben, Ziffern, `_` und `-`. |
| `QUALITY_MIN_SCORE_INVALID` | `--min-score` ist keine ganze Zahl zwischen 0 und 100. **Abhilfe:** Geben Sie eine ganze Zahl an, etwa `--min-score=80`. |
| `QUALITY_TOP_INVALID` | `--top` ist keine ganze Zahl. **Abhilfe:** Verwenden Sie etwa `--top=15`. |
| `QUALITY_OUTPUT_UNSAFE` | Das Verzeichnis `build_<env>.docara` oder die Berichtsdatei ist ein symbolischer Link, der Verzeichnispfad bezeichnet kein Verzeichnis oder der Schreibvorgang ist fehlgeschlagen. **Abhilfe:** Entfernen Sie den Link und starten Sie den Build erneut. |
| `QUALITY_SCORE_BELOW_MINIMUM` | Die Punktzahl liegt im strengen Modus unter `--min-score` oder `quality.min_score`. Der Befehl endet mit Exitcode 1. **Abhilfe:** Beheben Sie die Befunde aus „Fix first“ oder senken Sie den Mindestwert. |

## Siehe auch

- [Qualität der Dokumentation](/de/authoring/documentation-quality/) – Berechnung der Punktzahl
- [Seitenprofile](/de/authoring/page-profiles/)
- [Fehlercodes](/de/reference/errors/)
