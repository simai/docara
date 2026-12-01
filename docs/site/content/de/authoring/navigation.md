---
description: Wie Docara aus Dateien und Verzeichnissen Menüs erstellt und wie Sie Abschnittsseiten, Reihenfolge, Sichtbarkeit, Hauptmenü, Baumtiefe und die Darstellung auf schmalen Bildschirmen steuern.
tags: [menü, navigation, abschnitte, reihenfolge, order, hidden]
---

# Menüs und Abschnitte

Docara erstellt das linke Menü aus der Struktur der Markdown-Dateien. Eine eigene Liste der Menüeinträge ist nicht nötig. Neue Seiten erscheinen automatisch im Menü. Verschieben Sie eine Datei, ändert sich ihre Position im Baum.

## Wie der Baum entsteht

Die Hierarchie folgt Verzeichnissen und Markdown-Dateien, unabhängig vom öffentlichen `slug`. Eine Abschnittsseite und das gleichnamige Verzeichnis bilden einen Eintrag. Der Link öffnet die Übersicht, eine separate Schaltfläche klappt die Unterseiten auf.

```text
content/
  guides.md
  guides/
    install.md
    configuration.md
    configuration/
      theme.md
      advanced/
        overrides.md
```

Anstelle von `guides.md` können Sie `guides/index.md` verwenden, aber nicht beides gleichzeitig. Ein Verzeichnis ohne Übersichtsseite bleibt eine Gruppe ohne Link.

Das Menü zeigt bis zu vier Ebenen. Liegt eine Seite tiefer, endet der Build mit `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED`. Verschieben Sie die Seite nach oben oder legen Sie Abschnitte zusammen.

## Reihenfolge und Sichtbarkeit

Reihenfolge und Sichtbarkeit eines Eintrags stehen in der zugehörigen `<page>.page.json`. Bei einer Abschnittsseite ist das die Datei der Übersicht, zum Beispiel `guides.page.json`:

```json
{
  "schema": "docara.page.v1",
  "navigation": { "order": 20 }
}
```

- `navigation.order` ist eine nichtnegative Ganzzahl. Kleinere Werte stehen unter Einträgen derselben Ebene weiter oben.
- Seiten ohne `order` folgen nach den Seiten mit ausdrücklich gesetztem `order`.
- Bei Gleichstand entscheidet der stabile Pfad der Quelldatei.
- `navigation.hidden: true` entfernt die Seite aus dem Menü.

Setzen Sie `order` für alle Seiten eines Abschnitts ausdrücklich. Sonst richtet sich die Reihenfolge nach den englischen Dateinamen, die nicht unbedingt der Lesereihenfolge entsprechen.

Eine ausgeblendete Seite bleibt öffentliches HTML und über einen direkten Link erreichbar. Mit `search.indexed: false` entfernen Sie sie zusätzlich aus der Suche. Hat sie sichtbare Unterseiten, bleibt ihr Zweig als Gruppe ohne Link erhalten. Weder `hidden` noch `indexed` ist eine Zugriffsbeschränkung.

## Hauptmenü der Website

Die wichtigsten Links der Kopfzeile legen Sie in `content/<locale>/section.json` an der Wurzel fest. Jede Sprachversion besitzt eigene Beschriftungen und kann ihre Einträge und deren Reihenfolge selbst bestimmen:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {
        "id": "guide",
        "label": "Handbuch",
        "href": "/de/start/",
        "sections": ["/de/start/", "/de/authoring/", "/de/settings/", "/de/build/"]
      },
      {"id": "components", "label": "Komponenten", "href": "/de/components/"}
    ]
  }
}
```

`id` ist die stabile technische Kennung, `label` die lokalisierte Beschriftung und `href` ein interner Pfad, ein Anker oder eine sichere HTTPS-Adresse. Zulässig sind höchstens acht Einträge auf einer Ebene.

Soll rechts in der Kopfzeile nach Suche, Sprache und Einstellungen ein Repository-Symbol erscheinen, setzen Sie in `header_navigation` das Feld `repository` auf eine `https://…`-Adresse:

```json
{
  "header_navigation": {
    "enabled": true,
    "repository": "https://github.com/simai/docara",
    "items": [{"id": "home", "label": "Startseite", "href": "/de/"}]
  }
}
```

Bei einer Adresse auf github.com zeigt Docara das GitHub-Logo, andernfalls ein allgemeines Codesymbol. Der zugängliche Name für Screenreader stammt aus `navigation.repository` in `lang.json`. Entfernen Sie `repository`, um das Symbol auf der ganzen Website auszublenden. Unterabschnitte erben das Feld. Für eine Ausnahme setzen Sie dort `header_navigation` mit `"$reset": true` und den übrigen gewünschten Feldern ohne `repository`.

Mit dem optionalen `sections` fassen Sie mehrere Abschnitte der ersten Ebene unter einem Eintrag zusammen, ohne deren Adressen zu ändern. Der Eintrag ist auf allen zugehörigen Seiten aktiv. Die Seitenleiste zeigt die Abschnitte als getrennte Gruppen. So reichen zwei oder drei Einträge im Hauptmenü für mehr Abschnitte. Deaktivieren Sie das Menü für einen Unterabschnitt mit `"header_navigation": {"enabled": false}`. Eine neue `items`-Liste ersetzt die geerbte Liste vollständig. Sie wird nicht nach Indizes zusammengeführt.

Ein Hauptmenüeintrag ist sowohl auf der eigenen Seite als auch auf den Seiten seines Abschnitts aktiv. Docara wählt genau einen Eintrag: zuerst den obersten passenden Eintrag in der Vorfahrenkette der aktuellen Seite im Navigationsbaum. Gibt es keinen, gewinnt das längste übereinstimmende URL-Präfix. Die Startseite ist nur auf sich selbst aktiv. Die aktuelle Seite erhält `aria-current="page"`, ein aktiver Abschnitt `aria-current="true"`. Beide werden wie der aktive Eintrag im linken Menü dargestellt.

Die Kopfzeile nutzt `sf-header-site`, die gemeinsame Header-Komponente von SIMAI Framework für alle SIMAI-Websites. Auf breiten Bildschirmen liegt das Hauptmenü zwischen Marke und den Schaltflächen für Suche, Sprache, Einstellungen und Repository. Unter 1.152 px (Framework-Stufe `xl`) erscheint links der Marke eine Menüschaltfläche. Die Links wechseln vollständig in das Seitenpanel „Navigation“, zuerst die Hauptlinks, dann der Dokumentationsbaum. Ohne Hauptmenü erscheint die Schaltfläche erst unter 960 px (`lg`), wenn das linke Menü verschwindet. Auf einer Landingpage ohne Baum enthält das Panel nur die Hauptlinks. Es merkt sich die Scrollposition und schließt sich über die Schaltfläche, Escape, einen Klick außerhalb oder die Auswahl eines Links.

## Gesamter Baum oder einzelner Abschnitt

`navigation.scope=section` begrenzt die Seitenleiste auf den Abschnitt der ersten Ebene, in dem sich die aktuelle Seite befindet. `navigation.scope=site` zeigt den gesamten Navigationsbaum.

Mit Hauptmenü gilt standardmäßig `section`: Oben wählen Leser einen Abschnitt, links eine seiner Seiten. Nehmen Sie deshalb die Hauptabschnitte in das Hauptmenü auf. Ohne Hauptmenü gilt standardmäßig `site`. Ein expliziter Wert in `navigation.scope` hat Vorrang.

Ein im Website-Menü ausgeblendeter Abschnitt (`navigation.hidden: true` in seiner `section.json`), etwa eine Beispielwebsite, zeigt auf seinen Seiten das Menü der gesamten Website. Damit sich seine Seiten nur gegenseitig anzeigen, ergänzen Sie in derselben `section.json` die Einstellung `"scope": "section"`:

```json
{
  "schema": "docara.section.v1",
  "navigation": {"hidden": true, "scope": "section"}
}
```

Die Seiten stehen dann nach `order` sortiert in der Seitenleiste. Der Abschnitt bleibt im Website-Menü ausgeblendet.

Hauptmenü, Brotkrumenpfad, Suche und Links zur vorherigen und nächsten Seite verwenden weiterhin den vollständigen Baum.

## Aktuelle Seite und schmale Bildschirme

Der aktuelle Link erhält `aria-current="page"`. Alle übergeordneten Einträge klappen automatisch auf. Auf breiten Bildschirmen bleibt der Baum links. Auf schmalen öffnet er sich im Panel „Navigation“ über dem Artikel, ohne den Inhalt zu verschieben. Escape, die Schließen-Schaltfläche oder ein Klick auf den abgedunkelten Hintergrund schließen das Panel und setzen den Fokus zurück auf die Schaltfläche, die es geöffnet hat.

Brotkrumenpfad, Seiteninhaltsverzeichnis sowie „Zurück“ und „Weiter“ nutzen denselben Baum und damit dieselbe Reihenfolge. Sie sind unter [Lesekontext](/de/settings/reading/) beschrieben. Landingpages (`preset: landing`) geben sie nicht aus.

Eine einzige Smart-Komponente, `docara.navigation`, rendert das Menü in drei Ansichten: `header` für das Hauptmenü, `tree` für den linken Baum und `compact` für das mobile Panel. Die Website-Einstellungen wählen weder Vorlage noch Klasse noch Renderingverfahren. Wie Sie ein Menü in einem Layoutbereich ersetzen oder ergänzen, erfahren Sie unter [Layoutbereiche](/de/settings/layout-and-regions/).

## Nach Änderungen

Nach dem Hinzufügen, Umbenennen oder Entfernen einer Seite und nach Änderungen an `order`, `hidden` oder den Hauptmenüeinträgen ist ein vollständiger Build nötig. Menü, Suche, Brotkrumen und Seitenwechsel werden aus allen Seiten gemeinsam abgeleitet. Beim Umbenennen ergänzen Sie eine [Weiterleitung](/de/authoring/redirects/) von der alten Adresse.

## Siehe auch

- [Lesekontext](/de/settings/reading/) – Brotkrumen und Seitenwechsel
- [Weiterleitungen](/de/authoring/redirects/)
- [Felder navigation und header_navigation](/de/reference/section-and-page/)
