---
description: Eine Docara-Seite in Markdown schreiben – Metadaten, Überschriften, Hervorhebungen, Listen, Zitate, Links, Bilder, Tabellen, Code und Fußnoten.
tags: [markdown, auszeichnung, front-matter, tabellen, links, fußnoten]
---

# Markdown

Eine Docara-Seite ist eine gewöhnliche Markdown-Datei. Beginnen Sie mit genau einer H1-Überschrift. Danach können Sie H2 bis H6, Absätze, Listen, Links, Bilder, Zitate, Code, Tabellen und Fußnoten verwenden. Komponenten brauchen Sie erst, wenn Markdown allein nicht ausreicht.

```markdown
# Installation

Beschreiben Sie kurz, welches Ergebnis die Leser erreichen.

## Schritte

1. Installieren Sie das Paket.
2. Initialisieren Sie die Website.

| Befehl | Ergebnis |
| --- | --- |
| `docara build production` | Statisches Ausgabeverzeichnis für die Produktion |
```

## Seitenmetadaten

Vor der H1 können Sie einen Metadatenblock (Frontmatter) zwischen zwei Zeilen mit `---` setzen:

```markdown
---
title: Installation
description: Bereiten Sie Ihre erste Docara-Website vor.
tags: [start, install]
draft: false
translation_key: guide.install
---

# Installation
```

Der Block erlaubt nur die folgenden Schlüssel. Jeder andere stoppt den Build mit [`FRONT_MATTER_KEY_UNKNOWN`](/de/reference/errors/content/#frontmatter-der-seite):

- `title` und `description` geben Titel und Beschreibung der Seite an.
- `tags` enthält eine einzeilige Liste, etwa `tags: [Deployment, Veröffentlichung]`. Über diese Schlagwörter findet die [Suche](/de/settings/search/#synonyme-über-schlagwörter-ergänzen) die Seite.
- `draft` ist `true` oder `false`. Ein Entwurf wird nicht veröffentlicht und lässt sich nicht als öffentliche Seite mit `--page` bauen.
- `noindex` ist `true` oder `false`. Bei `true` wird die Seite mit `<meta name="robots" content="noindex">` veröffentlicht und aus `sitemap.xml` und `llms.txt` entfernt (siehe [Website-Adresse](/de/settings/site-address/)). Die interne Suche konfigurieren Sie separat mit `"search": {"indexed": false}` in `<route>.page.json`.
- `translation_key` ist ein stabiler Schlüssel für die Übersetzungen derselben Seite.
- `profile` wählt ein integriertes [Prüfprofil](/de/authoring/page-profiles/): `landing`, `article`, `tutorial`, `how_to`, `reference` oder `explanation`.
- `template` verweist auf eine [Seitenvorlage](/de/authoring/page-templates/) aus `docara.authoring.json`, die Abschnitte und Reihenfolge festlegt.
- `template_omit` nennt bewusst ausgelassene Vorlagenabschnitte in einer einzeiligen Liste, etwa `template_omit: [classes]`.
- `composition_recipe` ist der projektbezogene Pfad zum JSON-Deskriptor einer Composition Recipe. Ein Beispiel zeigt [Composition Recipe: erweiterte Kopfzeile](/de/demonstrator-recipes/expanded/).
- `sources` sind die Codedateien, die die Seite beschreibt, als einzeilige Liste wie `sources: [ui-source:src/smart/settings/index.js]`. Die Quelle `page_sources` verwendet sie, siehe [Aktualität der Dokumentation](/de/authoring/documentation-tracking/#dateien-die-eine-seite-beschreibt).

Layout, HTML und beliebige Zusatzfelder sind in den Metadaten nicht zulässig. Fehler nennen Quelldatei, Zeile und Spalte. Weitere Seiteneinstellungen stehen in der benachbarten `<page>.page.json` (siehe [Website, Abschnitt und Seite](/de/settings/levels-and-inheritance/)).

## Überschriften und Text

Überschriften gliedern den Text. Wichtige Wörter können Sie direkt in Markdown hervorheben, ohne HTML zu schreiben.

:::example {label="Überschriften und Hervorhebungen"}
```markdown
## Projekt einrichten

Geben Sie zuerst die **erforderlichen Einstellungen** an und ergänzen Sie dann *nützliche
Erläuterungen*. Eine überholte Empfehlung können Sie vorübergehend als
~~veraltet~~ kennzeichnen. Einen Eintrag, den Leser schnell finden sollen, können Sie
==hervorheben==.
```
:::

| Schreibweise | Zweck |
| --- | --- |
| `#` | Titel der Seite, einmal pro Seite |
| `##` | Hauptabschnitt |
| `###` | Unterabschnitt eines Hauptabschnitts |
| `####` bis `######` | Weitere Untergliederung, falls wirklich nötig |

Überspringen Sie keine Ebene, um eine bestimmte Schriftgröße zu erhalten. Das Erscheinungsbild bestimmt das Theme. Die Ebene beschreibt die Dokumentstruktur.

```markdown
**wichtiger Text**
*betonte Aussage*
~~überholte Formulierung~~
==gesuchter Text==
`parametername`
```

Fettdruck eignet sich für das zentrale Ergebnis, Kursivschrift für eine kurze Betonung, Durchstreichen für eindeutig überholte Angaben und Inline-Code für Befehle, Dateien und Werte. Doppelte Gleichheitszeichen heben Text wie mit einem Textmarker hervor, zum Beispiel einen Treffer in einem Beispiel. Verwenden Sie anstelle von Markdown kein beliebiges HTML.

Trennen Sie kurze Teile einer Zeile, etwa in der Beschriftung unter einer Abschnittsüberschrift, durch `•` mit einem Leerzeichen auf beiden Seiten. Der Punkt erscheint als etwas kleineres, helleres Trennzeichen auf Zeilenmitte. Screenreader überspringen ihn.

:::example {label="Trennzeichen innerhalb einer Zeile"}
```markdown
`appearance` • Standardwert `default` • [Referenz](#überschriften-und-text)
```
:::

Ohne umgebende Leerzeichen und innerhalb von Code bleibt der Punkt ein normales Zeichen.

Überschriften erhalten nach festen Regeln Anker, auf die Sie verlinken können. Die Bildung der Anker ist unter [Lesekontext](/de/settings/reading/#wie-sprungmarken-entstehen) beschrieben. Wenn Sie eine Überschrift umbenennen, ändert sich die Fragmentadresse. Führen Sie danach `verify-static` erneut aus.

## Listen und Zitate

Listen stellen eine Menge von Einträgen oder eine Abfolge von Schritten dar. Ein Zitat hebt eine wörtlich übernommene Formulierung vom eigenen Text ab.

:::example {label="Liste und Zitat"}
```markdown
1. Prüfen Sie die Konfiguration.
2. Bauen Sie die Dokumentation.
3. Öffnen Sie die fertige Seite.

> Gute Dokumentation hilft, eine Aufgabe zu lösen.
```
:::

Verwenden Sie für Einträge ohne feste Reihenfolge eine Aufzählung:

- kurzer Verwendungszweck;
- zulässige Parameter;
- relevante Einschränkungen.

Für eine Abfolge eignet sich eine nummerierte Liste:

1. Bereiten Sie das Markdown vor.
2. Starten Sie den Build.
3. Prüfen Sie die Links und die Darstellung.

Unterpunkte eignen sich für Details. Achten Sie darauf, dass keine schwer überschaubare Hierarchie entsteht.

Zu einem Zitat können Sie die Quelle angeben:

> Klären Sie zuerst, was die Leser erreichen möchten. Erklären Sie dann, wie das System funktioniert.
{author="Autor des Beitrags" source="Titel der Quelle" href="https://example.com/source"}

```markdown
> Klären Sie zuerst, was die Leser erreichen möchten. Erklären Sie dann, wie das System funktioniert.
{author="Autor des Beitrags" source="Titel der Quelle" href="https://example.com/source"}
```

`author` nennt den Verfasser, `source` die Veröffentlichung und `href` fügt einen sicheren Link hinzu. Lassen Sie unbekannte Angaben weg. Ein Zitat ohne Quellenzeile ist besser als eine erfundene Quelle.

## Checklisten und Definitionen

Eine Aufgabenliste zeigt, was bereits erledigt ist. Eine Definitionsliste ordnet Begriffen ihre Erläuterungen zu, ohne sie im Fließtext unterzubringen.

:::example {label="Checkliste und Definitionen"}
```markdown
- [x] Die Aufgabe der Leser beschreiben
- [ ] Das Beispiel im Browser prüfen

Rezept
: Von Docara erstellter Plan für den Build einer einzelnen Seite.

Kompositionsdokument
: Fertige Seite mit ihren Bereichen, Abschnitten und Blöcken.
```
:::

Ein Eintrag mit `[x]` ist abgehakt, einer mit `[ ]` offen. Die Kästchen lassen sich auf der gebauten Seite nicht anklicken. Sie zeigen den Stand an und erfassen keine Antworten. Das eignet sich für eine Checkliste vor der Veröffentlichung oder einen Arbeitsplan. Zum Abhaken bearbeiten Sie die Seite.

Schreiben Sie den Begriff auf eine eigene Zeile. Beginnen Sie die Definition auf der nächsten Zeile mit Doppelpunkt und Leerzeichen. Sie können beliebig viele Begriffe aneinanderreihen und einem Begriff mehrere Definitionen zuordnen.

Wenn der Begriff ein Link ist, entsteht eine Linkliste: der verlinkte Name auf einer Zeile und die Erläuterung darunter in dezenterer Farbe. So ist die Übersicht unter [Erste Schritte](/de/start/) aufgebaut.

```markdown
[Schnellstart](/de/start/quick-start/)
: In vier Schritten vom leeren Verzeichnis zur per HTTP erreichbaren Website.
```

## Links und Bilder

Links führen zum nächsten sinnvollen Schritt. Bilder ergänzen den Text um eine anschauliche Erklärung und eine zugängliche Beschreibung.

:::example {label="Link und Bild"}
```markdown
[Komponentenkatalog öffnen](/de/components/)

![Docara-Logo](../../assets/docara-mark.svg)
```
:::

Wählen Sie einen Linktext, aus dem das Ziel hervorgeht:

- [Schnellstart lesen](/de/start/quick-start/);
- [Seite zu Rückverweisen öffnen](/de/components/blocks/backlinks/);
- [Docara-Repository ansehen](https://github.com/simai/docara).

„Hier klicken“ sagt nichts über das Ziel aus. Für Seiten verwenden Sie Pfade von der Website-Wurzel aus, für Bilder relative Pfade zu Projektdateien. Wo vorgesehen, ergänzt der Generator `base_url` selbst. Unsichere Protokolle werden abgelehnt.

![Docara-Logo in einem Rahmen mit dem Seitenverhältnis 16:9](../../assets/docara-icon.svg){ratio=16/9 fit=contain}

| Parameter | Werte | Zweck |
| --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | Seitenverhältnis der Bildfläche |
| `fit` | `cover`, `contain` | Fläche durch Zuschneiden füllen oder das gesamte Bild zeigen |

```markdown
![Seite mit Illustration](../../assets/markdown-scene.webp){ratio=16/9 fit=contain}
```

Der Alternativtext soll den Zweck des Bildes vermitteln. Verwenden Sie dekorative Bilder nicht als Ersatz für Überschriften oder Anweisungen. Eine Bildunterschrift und ein festes Seitenverhältnis bietet die Komponente [Abbildung](/de/components/images-and-files/figure/).

## Tabellen

In einer Tabelle können Sie mehrere Objekte anhand derselben Merkmale vergleichen. Auf schmalen Bildschirmen scrollt sie in ihrem eigenen Bereich.

:::example {label="Tabelle"}
```markdown
| Datei | Aufgabe |
| --- | --- |
| `docara.json` | Einstellungen der Website |
| `section.json` | Einstellungen des Abschnitts |
| `.page.json` | Einstellungen einer einzelnen Seite |
```
:::

Tabellen eignen sich für Parameter, Kompatibilitätsangaben und kurze Vergleiche. Wenn Zellen lange Absätze oder verschachtelte Listen enthalten, sind gewöhnliche Abschnitte leichter zu lesen.

| Funktion | Vollständiger Build | Einzelner Build | Ergebnis |
| --- | --- | --- | --- |
| Markdown | Alle ausgewählten Seiten | Eine ausgewählte Route | HTML |
| Linkprüfung | Gesamte Website | Gespeicherter Kontext des vollständigen Builds | 0 defekte Links |
| Navigation | Gemeinsame Reihenfolge | Dieselbe Reihenfolge | Gleiche Seitenwechsel |

Die erste Zeile enthält die Spaltenüberschriften, die zweite die Trennzeichen. Dies ist eine gewöhnliche Markdown-Tabelle für Inhalte, keine Schnittstelle für komplexe interaktive Datenansichten.

## Code

Ein mit drei Backticks eingefasster Codeblock bleibt als statisches `<pre><code>` lesbar. Die festgelegte Version von SIMAI Framework ergänzt Sprachbezeichnung, zugängliche Kopierschaltfläche, Syntaxhervorhebung und Scrollen für lange Zeilen. Kopiert wird nur der Code. Fehlt das Sprachwörterbuch, bleibt der Code als sicherer Text lesbar. Nach der Sprache können Sie in geschweiften Klammern einen Dateinamen, Zeilennummern, Hervorhebungen, Fokus oder eine Terminaldarstellung angeben, etwa `` ```php {title="app.php" highlight="2-3" numbers} ``. Alle Optionen und das Einfügen eines Ausschnitts aus einer Projektdatei beschreiben [Code](/de/components/code-and-data/code/) und [Code aus Datei](/de/components/code-and-data/code-from-file/).

Innerhalb eines normalen Codeblocks bleiben Direktiven als Text sichtbar. So können Sie gefahrlos zeigen, wie eine Komponente aufgerufen wird:

````markdown
```markdown
:::ui.<component>
{"<prop>":"<value>"}
:::
```
````

## Fußnoten und Quellen

Eine Fußnote ergänzt einen überprüfbaren Hinweis oder eine Quelle, ohne den Lesefluss zu unterbrechen. Leser können zur Anmerkung springen und anschließend zur Textstelle zurückkehren.

:::example {label="Fußnote"}
```markdown
Docara baut Dokumentation aus Markdown.[^source]

[^source]: Projekthandbuch, aktuelle Version und Veröffentlichungsadresse.
```
:::

Die Kennung zwischen `[^` und `]` sollte kurz und beständig sein, etwa `source`, `api` oder eine Zahl. Dieselbe Kennung verbindet den Verweis im Text mit genau einer nachfolgenden Definition.

| Bestandteil | Zweck |
| --- | --- |
| `[^source]` | Verweis im Haupttext |
| `[^source]: ...` | Anmerkung oder Quellenbeschreibung |
| Veröffentlichungsadresse | Ermöglicht es, die Aussage zu überprüfen |

Eine Fußnote ersetzt keinen verständlichen Haupttext. Beruht eine Aussage auf einer externen Quelle, nennen Sie Autor, Titel, Version oder Datum und eine erreichbare Adresse.

## Wann eine Komponente nötig ist

Rohes HTML wird entfernt. Reicht gewöhnliches Markdown nicht aus:

1. Öffnen Sie den [Komponentenkatalog](/de/components/).
2. Wählen Sie einen Eintrag mit dem Status `supported`.
3. Kopieren Sie den genauen Aufruf von der Komponentenseite.
4. Bauen und prüfen Sie die Website erneut.

Für einen gestalteten Seitenstreifen verwenden Sie [Surface](/de/components/layout/surface/), für den Einstiegsbereich [Hero](/de/components/layout/hero/). Hero, Showcase und Promo verwenden bereits die Gestaltung von Surface. Verschachteln Sie sie nicht in Surface und fügen Sie weder CSS noch einen Vorlagenpfad oder einen separaten Hintergrund hinzu.

Übernehmen Sie Komponentenparameter nicht aus einer alten Seite oder einem anderen Projekt. Maßgeblich ist der Komponentenkatalog des aktuellen Builds. Erklärungen stehen auf der jeweiligen Komponentenseite. Das gemeinsame Modell beschreibt [Wie Komponenten funktionieren](/de/start/component-model/).

## Prüfung

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` erkennt Verweise auf fehlende Seiten oder Anker, doppelte HTML-`id`-Werte und falsch codierte Fragmente.

## Siehe auch

- [Menüs und Abschnitte](/de/authoring/navigation/) – wie Seiten ins Menü gelangen
- [Komponentenkatalog](/de/components/)
- [Fehlercodes für Seiten](/de/reference/errors/content/)
