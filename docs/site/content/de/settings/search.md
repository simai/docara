---
description: "Richten Sie die Suche im Browser ein, schließen Sie Seiten aus, ergänzen Sie Suchbegriffe und öffnen Sie die Suche über einen Link."
tags: [suche, search, index, synonyme, schlagwörter]
---

# Suche

Docara erstellt den Suchindex zusammen mit der statischen Website. Die Suche läuft im Browser. Sie benötigt keine serverseitige Datenbank und sendet Suchanfragen an keinen externen Dienst.

## Suche einschalten

Ergänzen Sie die Einstellungen in `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

- `enabled` aktiviert die Suchschaltfläche und das Suchfenster auf den Seiten des aktuellen Bereichs.
- `indexed` nimmt die Seiten dieses Bereichs in den Index auf.

Beide Einstellungen werden über `section.json` und die Seitendatei vererbt. Der Konfigurationszweig unterstützt `$reset` ebenso wie branding, layout, navigation und settings. Siehe das [Beispiel zur Vererbung](/de/settings/levels-and-inheritance/#suche). Nach Änderungen an den Sucheinstellungen ist ein vollständiger Build erforderlich.

## Seiten ausschließen

Um einen Bereich aus den Suchergebnissen auszuschließen, setzen Sie in seiner `section.json`:

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

Mit `navigation.hidden` blenden Sie eine Seite im Menü aus. Über direkte Links und die Suche kann sie weiterhin erreichbar sein. Mit `search.indexed` steuern Sie unabhängig davon die Aufnahme in den Suchindex. Beide Einstellungen betreffen die Auffindbarkeit. Die HTML-Seite und der JSON-Index bleiben öffentlich zugängliche statische Dateien. Veröffentlichen Sie in einer portablen Website keine vertraulichen Daten.

Ist die Suche für eine Sprache aktiviert, aber keine ihrer Seiten für die Indexierung freigegeben, bricht der Build mit `SEARCH_INDEX_LOCALE_EMPTY` ab. Die bisherige Build-Ausgabe bleibt erhalten.

## Inhalte des Suchindex

Der Index umfasst:

- Titel und Beschreibung der Seite,
- Schlagwörter aus dem Feld `tags` am Seitenanfang,
- den Bereichspfad aus derselben Seitenhierarchie wie das Menü,
- Markdown-Überschriften,
- sichtbaren Text in Absätzen, Listen, Tabellen und Codeblöcken,
- Textattribute von Smart-Komponenten: `title`, `text`, `supporting-text`, `label` und `description`.

Der Text stammt aus der fertig gerenderten Seite. Eine separate Komponentenliste für die Suche ist daher überflüssig. Ausgenommen sind `script`, `style`, `template`, ausgeblendete Elemente (`hidden`, `aria-hidden="true"`) und technische Parameter. Menü, Inhaltsverzeichnis, Navigationspfad und Links zu benachbarten Seiten werden aus derselben Seitenhierarchie erzeugt wie die Bereichspfade im Index.

## Synonyme über Schlagwörter ergänzen

Die Suche findet Wörter, die auf der Seite vorkommen. Suchen Leserinnen und Leser etwa nach „Deployment“ statt „Veröffentlichung“ oder nach „Icon“ statt „Symbol“, ergänzen Sie solche Varianten im Feld `tags` am Seitenanfang:

```markdown
---
tags: [deployment, veröffentlichung, deploy]
---

# Website veröffentlichen
```

Die Schlagwörter erscheinen im Index, sind aber auf der Seite unsichtbar. Eine Übereinstimmung im Seitentitel wiegt stärker als ein passendes Schlagwort. Dieses wiegt wiederum stärker als ein Treffer nur im Text oder in einer Zwischenüberschrift.

Ein Schlagwort besteht aus einem Wort oder mehreren durch Bindestriche getrennten Wörtern. Zulässig sind Kleinbuchstaben beliebiger Alphabete, Ziffern, Punkte, Unterstriche und Bindestriche, etwa `deployment`, `i18n` oder `material-symbols`. Großbuchstaben und Leerzeichen führen zum Build-Fehler `FRONT_MATTER_TAG_INVALID`. Die Suche vergleicht Wortanfänge: Zum Schlagwort `symbole` passt die Eingabe „symb“, aber nicht „symbolen“. Ergänzen Sie bei Bedarf weitere Wortformen als eigene Schlagwörter.

## Suche im Browser

Das Suchfenster verwendet die Komponente `sf-search` des SIMAI Framework. Docara liefert Ergebnisse für die aktuelle Sprache und gewichtet Titel, Schlagwörter, Zwischenüberschriften und Text. Der Browser lädt den Index erst bei der ersten Suchanfrage. Öffnen Sie die Suche mit der Schaltfläche „Suche“, mit `Cmd/Ctrl + K` oder mit `/`. Geben Sie mindestens zwei Zeichen ein. Mit den Pfeiltasten wählen Sie einen Treffer und mit der Eingabetaste öffnen Sie ihn. Auf breiten Bildschirmen erscheint rechts neben der Trefferliste ein Textausschnitt rund um den Suchbegriff. Das Suchfenster speichert die letzten Suchanfragen im Browser. Escape leert zunächst das Suchfeld. Ist es bereits leer, schließt Escape das Fenster und setzt den Fokus zurück auf die Suchschaltfläche.

### Suchfenster über einen Link öffnen

Verwenden Sie in einem Markdown-Link das Ziel `#docara-search`:

```markdown
Keine passende Antwort gefunden? [Suche öffnen](#docara-search).
```

Das funktioniert in Absätzen und Listen sowie mit Schaltflächen in einem Hero- oder CTA-Block. Der Build erzeugt einen Link zur Startseite der jeweiligen Sprache mit dem Attribut `data-docara-search-open`. Das Skript `_docara/search.js` erkennt dieses Attribut und öffnet das Suchfenster. Ohne JavaScript führt der Link zur Startseite. Dasselbe gilt, wenn die Suche auf der Seite deaktiviert ist (`search.enabled: false`). Auch die integrierte [404-Seite](/de/build/hosting/#404-seite) verwendet einen solchen Link.

Die Suche normalisiert Groß- und Kleinschreibung sowie Unicode und behandelt die russischen Buchstaben *je* (U+0435) und *jo* (U+0451) als gleichwertig. Titel, Schlagwörter (`tags`), Überschriften, Beschreibung und Haupttext fließen in die Rangfolge ein. Die lokale Volltextsuche erkennt Wortanfänge. Tippfehlerkorrektur, automatische Erkennung von Wortformen und semantische KI-Suche werden derzeit nicht unterstützt.

## Probleme mit der Suche beheben

1. Prüfen Sie, ob der aufgelöste Seitenplan `search.enabled: true` enthält.
2. Prüfen Sie, ob `_docara/search-index.json` und `_docara/search.js` vorhanden sind.
3. Führen Sie `php vendor/bin/docara verify-static build_production` aus.
4. Beheben Sie den zuerst gemeldeten Suchfehler und erstellen Sie die Website erneut.

„Keine Ergebnisse gefunden“ bedeutet, dass die Suche erfolgreich war und keine Treffer geliefert hat. „Die Suche ist vorübergehend nicht verfügbar“ bedeutet, dass der Index nicht geladen werden konnte oder vom erwarteten Format abweicht.

## Siehe auch

- [Seitenmetadaten](/de/authoring/markdown/#seitenmetadaten) – Schlagwörter im Feld `tags` festlegen
- [Fehlercodes der Suche](/de/reference/errors/site/#suche)
- [Menü und Bereiche](/de/authoring/navigation/) – ausgeblendete Seiten und Suche
