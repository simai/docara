---
description: "Oberflächentexte in content/<locale>/lang.json: Suche, Inhaltsverzeichnis, Kopieren, Navigation und Barrierefreiheit. Alle Schlüssel und Standardwerte."
tags: [lang-json, labels, translation, interface, i18n]
---

# Oberflächentexte in lang.json

Jede Sprache speichert wiederkehrende Oberflächentexte in `content/<locale>/lang.json`. Dazu gehören Suche, Inhaltsverzeichnis, Kopierschaltflächen, Navigation und Beschriftungen für Screenreader. Seitentexte und Komponentenbeschreibungen bleiben im Markdown.

## `lang.json` erstellen

Beispiel für `content/de/lang.json`:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "search": {
    "placeholder": "Dokumentation durchsuchen"
  },
  "code": {
    "copy": "Kopieren",
    "copied": "Kopiert"
  }
}
```

Die obersten Gruppen sind in `resources/schemas/lang.schema.json` festgelegt: `accessibility`, `atlas`, `blocks`, `code`, `common`, `copy`, `effects`, `error`, `examples`, `language`, `navigation`, `reader`, `redirect`, `reference`, `search`, `shell`, `toc` und `transitions`. In `examples` stehen nur Bedienelemente der Beispiele, etwa die Schaltfläche für verschiedene Ansichtsbreiten. `blocks` und `atlas` enthalten Beschriftungen, die Docara für Blöcke und die Liste im Design Atlas erzeugt. `reference` enthält Texte der [Komponentenreferenz](/de/components/code-and-data/component-reference/). Die Gruppen `pages`, `components` und `catalog` sind nicht zulässig. Seitentexte und Komponentenbeschreibungen gehören ins Markdown.

## Sprache registrieren

Tragen Sie in `docara.json` das Verzeichnis für die Inhalte der jeweiligen Sprache, das URL-Präfix, die Schreibrichtung und die ausdrücklich festgelegten Ausweichsprachen (`fallbacks`) ein:

```json
{
  "label": "Deutsch",
  "direction": "ltr",
  "content_root": "content/de",
  "public_prefix": "de",
  "fallbacks": ["en"]
}
```

Das Beispiel zeigt den Eintrag `locales.de` innerhalb von `docara.json`. Fehlt ein gemeinsamer Text in der deutschen `lang.json`, kann Docara ihn aus der ausdrücklich angegebenen `content/en/lang.json` übernehmen. Markdown-Seiten werden auf diesem Weg nie ersetzt.

## Website prüfen

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Der Build prüft das Schema von `lang.json`, die BCP-47-Tags, die Ketten der Ausweichsprachen und alle tatsächlich verwendeten Oberflächentexte. Häufige Fehler:

- `LOCALE_FALLBACK_NOT_CONFIGURED`: Eine Ausweichsprache ist nicht in `locales` eingetragen.
- `LOCALE_FALLBACK_CYCLE`: Die Ausweichsprachen verweisen im Kreis aufeinander.
- `MESSAGE_NOT_FOUND`: Der Text fehlt sowohl in der Sprache selbst als auch in ihren Ausweichsprachen.

Docara verwendet weder ein separates Sprachpaket noch ein Feld `language_pack` oder ein Verzeichnis `languages/`.

## Alle Oberflächentexte

Die Tabellen führen alle Docara bekannten Oberflächentexte auf. Schreiben Sie einen Schlüssel in `lang.json` als verschachtelte Objekte: Für `search.placeholder` lautet die Struktur `{"search": {"placeholder": "..."}}`. Platzhalter in geschweiften Klammern wie `{count}` ersetzt Docara durch den jeweiligen Wert. Lassen Sie diese Platzhalter in der Übersetzung stehen.

Der Befehl `php scripts/capture-lang-reference.php` erzeugt die Tabellen aus dem Docara-Code. Dadurch erscheinen auch neu hinzugekommene Texte in der Referenz.

<!-- docara:lang-reference:start -->

### Erforderliche Texte

Diese Texte müssen in der `lang.json` der jeweiligen Sprache oder einer unter `fallbacks` angegebenen Sprache stehen. Andernfalls bricht der Build mit `MESSAGE_NOT_FOUND` ab. Es gibt keine eingebauten Ersatztexte. `docara init` schreibt je nach Vorlagensprache englische oder russische Anfangswerte. Die Tabelle zeigt die englischen Werte und deutsche Beispiele.

| Schlüssel und Verwendung | Englisch | Deutsches Beispiel |
| --- | --- | --- |
| `shell.skip_to_content` – Link am Seitenanfang, um per Tastatur direkt zum Inhalt zu springen | Skip to content | Zum Inhalt springen |
| `navigation.open` – Schaltfläche zum Öffnen des mobilen Menüs | Open navigation | Navigation öffnen |
| `navigation.mobile_title` – Überschrift im mobilen Menü | Navigation | Navigation |
| `navigation.primary` – Name des oberen Menüs für Screenreader | Primary | Hauptnavigation |
| `navigation.sections` – Name des Abschnittsmenüs auf der linken Seite | Documentation | Dokumentation |
| `navigation.title` – Überschrift der Abschnittsliste | Sections | Abschnitte |
| `navigation.close` – Schaltfläche zum Schließen des mobilen Menüs | Close navigation | Navigation schließen |
| `navigation.breadcrumbs` – Name der Brotkrumennavigation für Screenreader | Breadcrumbs | Brotkrumennavigation |
| `navigation.breadcrumbs_expand` – Schaltfläche zum Einblenden ausgelassener Ebenen im Navigationspfad | Show hidden breadcrumb levels | Ausgeblendete Ebenen des Navigationspfads anzeigen |
| `navigation.outline` – Überschrift des Inhaltsverzeichnisses der Seite | Contents | Inhaltsverzeichnis |
| `navigation.outline_close` – Schaltfläche zum Schließen des mobilen Inhaltsverzeichnisses | Close page outline | Inhaltsverzeichnis schließen |
| `navigation.previous_next` – Name der Linkgruppe für die vorherige und nächste Seite | Page navigation | Seitennavigation |
| `navigation.previous` – Link zur vorherigen Seite | Previous | Zurück |
| `navigation.next` – Link zur nächsten Seite | Next | Weiter |
| `navigation.expand` – Anfang der Beschriftung zum Aufklappen eines Menüabschnitts | «Expand: » | Aufklappen:  |
| `navigation.collapse` – Anfang der Beschriftung zum Zuklappen eines Menüabschnitts | «Collapse: » | Einklappen:  |
| `navigation.contains_current` – Zusatz zum Namen des Abschnitts, zu dem die aktuelle Seite gehört | , contains the current page | , enthält die aktuelle Seite |
| `language.label` – Beschriftung der Sprachauswahl | Language | Sprache |
| `search.open` – Schaltfläche zum Öffnen der Suche | Open documentation search | Dokumentationssuche öffnen |
| `search.label` – Beschriftung der Suchschaltfläche | Search | Suche |
| `search.title` – Titel des Suchdialogs | Search documentation | Dokumentation durchsuchen |
| `search.close` – Schaltfläche zum Schließen des Suchdialogs | Close search | Suche schließen |
| `search.query` – Beschriftung des Suchfelds | Query | Suchbegriff |
| `search.placeholder` – Platzhalter im leeren Suchfeld | For example, inheritance | Zum Beispiel: Vererbung |
| `search.idle` – Hinweis vor Eingabe einer Suchanfrage | Enter at least 2 characters | Geben Sie mindestens zwei Zeichen ein. |
| `search.loading` – Meldung beim Laden des Suchindex | Loading search… | Suche wird geladen … |
| `search.found` – Anzahl der Treffer; `{count}` steht für die Anzahl | Found: {count} | Gefunden: {count} |
| `search.empty` – Meldung bei einer Suche ohne Treffer | No results found | Keine Ergebnisse gefunden |
| `search.error` – Meldung, wenn die Suche nicht geladen werden kann | Search is temporarily unavailable. Reload the page and try again. | Die Suche ist vorübergehend nicht verfügbar. Laden Sie die Seite neu und versuchen Sie es erneut. |
| `search.navigate` – Tastaturhinweis zum Navigieren durch die Treffer | navigate | Navigieren |
| `search.open_result` – Tastaturhinweis zum Öffnen eines Treffers | open | Öffnen |
| `search.dismiss` – Tastaturhinweis zum Schließen der Suche | close | Schließen |
| `reader.open` – Schaltfläche zum Öffnen der Leseeinstellungen | Open reading settings | Leseeinstellungen öffnen |
| `reader.close` – Schaltfläche zum Schließen der Leseeinstellungen | Close reading settings | Leseeinstellungen schließen |
| `reader.theme_title` – Name der Einstellung für das Farbschema | Theme | Farbschema |
| `reader.theme_description` – Beschreibung der Einstellung für das Farbschema | Choose a light or dark appearance. | Wählen Sie eine helle oder dunkle Darstellung. |
| `reader.theme_system` – Option zum Übernehmen des Farbschemas des Systems | Use system setting | Systemeinstellung verwenden |
| `reader.theme_light` – Option für das helle Farbschema | Light | Hell |
| `reader.theme_dark` – Option für das dunkle Farbschema | Dark | Dunkel |
| `reader.saved` – Speicherbestätigung; `{setting}` bezeichnet die Einstellung und `{value}` den Wert | Saved: {setting} — {value}. | Gespeichert: {setting} – {value}. |
| `reader.applied_not_saved` – Meldung, wenn der Browser die Einstellung nicht speichern kann | The setting was applied. The browser did not allow the choice to be saved. | Die Einstellung wurde angewendet. Der Browser hat das Speichern nicht zugelassen. |
| `reader.restored` – Meldung nach dem Zurücksetzen der Einstellungen | The site settings have been restored. | Die Standardeinstellungen der Website wurden wiederhergestellt. |
| `redirect.title` – Titel der Weiterleitungsseite | Page moved | Seite verschoben |
| `redirect.message` – Text der Weiterleitungsseite | The page address has changed. | Die Adresse dieser Seite hat sich geändert. |
| `redirect.link` – Link auf der Weiterleitungsseite zur neuen Adresse | Open the current page | Seite unter der neuen Adresse öffnen |

### Optionale Texte

Fehlt ein Text in `lang.json`, verwendet Docara für Russisch den eingebauten russischen Text und für andere Sprachen den englischen.

| Schlüssel und Verwendung | Englisch | Deutsches Beispiel |
| --- | --- | --- |
| `code.copy` – Schaltfläche zum Kopieren des Codes | Copy | Kopieren |
| `code.copied` – Bestätigung nach dem Kopieren | Copied | Kopiert |
| `code.plain` — Beschriftung eines Codeblocks ohne Sprachangabe | Code | Code |
| `code.wrap` – Schaltfläche zum Umbrechen langer Codezeilen | Wrap source lines | Lange Codezeilen umbrechen |
| `code.unwrap` – Schaltfläche zum Ausschalten des Zeilenumbruchs | Keep original source lines | Code ohne Zeilenumbruch anzeigen |
| `code.added` – Wort, das Screenreader vor einer hinzugefügten Zeile vorlesen | added | Hinzugefügt |
| `code.removed` – Wort, das Screenreader vor einer entfernten Zeile vorlesen | removed | Entfernt |
| `navigation.repository` – Beschriftung des Repository-Symbols im Seitenkopf | Source repository | Repository |
| `effects.pause` – Schaltfläche zum Anhalten der Hero-Hintergrundanimation | Pause background animation | Hintergrundanimation anhalten |
| `effects.play` – Schaltfläche zum Starten der Hero-Hintergrundanimation | Play background animation | Hintergrundanimation abspielen |
| `effects.skip` – Link zum Überspringen einer Hero-Szene mit `layout=stage` per Tastatur | Skip the scene | Szene überspringen |
| `examples.example` – Beschriftung des interaktiven Beispiels | Example | Beispiel |
| `examples.viewer` – Schaltfläche zum Testen verschiedener Ansichtsbreiten | Check responsive preview | Responsive Vorschau öffnen |
| `examples.viewer_exit` – Schaltfläche zum Verlassen der Testansicht | Exit responsive preview | Responsive Vorschau beenden |
| `examples.viewer_dialog` – Name des Fensters zum Testen der Ansichtsbreite | Responsive example preview | Responsive Vorschau des Beispiels |
| `examples.desktop_scroll` – Beschriftung über einem horizontal scrollbar dargestellten Desktopbeispiel | 1280 · 100 % · scroll | 1280 · 100 % · horizontal scrollbar |
| `examples.desktop_scroll_label` – Name des horizontalen Scrollbereichs im Desktopbeispiel | Example 1280 px wide, scrolls sideways | Beispiel mit 1280 Pixeln Breite, horizontal scrollbar |
| `examples.tablet_scroll` – Beschriftung über einem horizontal scrollbar dargestellten Tabletbeispiel | 768 · 100 % · scroll | 768 · 100 % · horizontal scrollbar |
| `examples.tablet_scroll_label` – Name des horizontalen Scrollbereichs im Tabletbeispiel | Example 768 px wide, scrolls sideways | Beispiel mit 768 Pixeln Breite, horizontal scrollbar |
| `examples.viewport_group` – Beschriftung der Breitenauswahl | Preview width | Vorschaubreite |
| `examples.viewport_desktop` – Option für Desktopbreite | Desktop | Desktop |
| `examples.viewport_tablet` – Option für Tabletbreite | Tablet | Tablet |
| `examples.viewport_mobile` – Option für Smartphonebreite | Mobile | Smartphone |
| `examples.log_title` – Beschriftung des Protokolls unter dem Beispiel | Example log | Beispielprotokoll |
| `examples.log_events` – Ereignisregister im Beispielprotokoll | Events | Ereignisse |
| `examples.log_console` – Konsolenregister im Beispielprotokoll | Console | Konsole |
| `examples.log_clear` – Schaltfläche zum Leeren des Protokolls | Clear the log | Protokoll leeren |
| `examples.log_collapse` – Schaltfläche zum Zuklappen des Protokolls | Collapse the log | Protokoll einklappen |
| `examples.log_expand` – Schaltfläche zum Aufklappen des Protokolls | Expand the log | Protokoll aufklappen |
| `examples.log_events_empty` – Text bei leerem Ereignisregister | The example's events appear here | Hier erscheinen die Ereignisse des Beispiels. |
| `examples.log_console_empty` – Text bei leerem Konsolenregister | The console is empty | Die Konsole ist leer. |
| `reader.font_size_title` – Name der Einstellung für die Schriftgröße | Font size | Schriftgröße |
| `reader.font_size_description` – Beschreibung der Einstellung für die Schriftgröße | Changes the size of the whole documentation interface. | Ändert die Schriftgröße in der gesamten Dokumentationsoberfläche. |
| `reader.font_size_small` – Option für kleine Schrift | Small | Klein |
| `reader.font_size_normal` – Option für normale Schriftgröße | Normal | Normal |
| `reader.font_size_large` – Option für große Schrift | Large | Groß |
| `reader.content_width_title` – Name der Einstellung für die Seitenbreite | Page width | Seitenbreite |
| `reader.content_width_description` – Beschreibung der Einstellung für die Seitenbreite | Wide uses the full window and does not limit line length. | Bei voller Breite nutzt der Text das gesamte Fenster. Die Zeilenlänge ist unbegrenzt. |
| `reader.content_width_normal` – Option für normale Seitenbreite | Normal | Normal |
| `reader.content_width_wide` – Option für breite Seiten | Wide | Volle Breite |
| `reader.density_title` – Name der Einstellung für die Anzeigedichte | Density | Anzeigedichte |
| `reader.density_description` – Beschreibung der Einstellung für die Anzeigedichte | Compact makes every element one size smaller, so more fits on the screen. | In der kompakten Ansicht werden die Elemente eine Stufe kleiner dargestellt. So passt mehr Inhalt auf den Bildschirm. |
| `reader.density_normal` – Option für normale Anzeigedichte | Normal | Normal |
| `reader.density_compact` – Option für kompakte Darstellung | Compact | Kompakt |
| `reader.color_title` – Name der Einstellung für die Websitefarbe | Colour | Farbe |
| `reader.color_description` – Beschreibung der Einstellung für die Websitefarbe | The main colour of the site design. | Hauptfarbe der Website. |
| `reader.color_site` – Option für die eigene Farbe der Website | Site colour | Websitefarbe |
| `reader.outline_hide` – Schaltfläche zum Ausblenden des Inhaltsverzeichnisses | Hide page contents | Inhaltsverzeichnis ausblenden |
| `reader.outline_show` – Schaltfläche zum Wiedereinblenden des Inhaltsverzeichnisses | Show page contents | Inhaltsverzeichnis anzeigen |
| `reader.focus_mode` – Schaltfläche zum Aktivieren des Lesemodus | Reading mode | Lesemodus |
| `reader.focus_mode_exit` – Schaltfläche zum Verlassen des Lesemodus | Exit reading mode (Esc) | Lesemodus beenden (Esc) |
| `reader.reset_all` – Schaltfläche zum Zurücksetzen aller Leseeinstellungen | Reset settings | Einstellungen zurücksetzen |
| `reader.panel_title` – Titel des Einstellungsbereichs | Settings | Einstellungen |
| `navigation.backlinks_heading` – Überschrift des Blocks für eingehende Links `:::backlinks` | Referenced by | Links auf diese Seite |
| `navigation.backlinks_empty` – Meldung bei einem Block ohne eingehende Links | No backlinks yet. | Noch keine eingehenden Links. |

### Beim Build erzeugte Texte

Diese Texte können Sie in den Gruppen `error`, `language`, `blocks`, `atlas` und `examples` in `lang.json` festlegen. Ohne Eintrag schreibt der Build für Russisch die eingebauten russischen Texte, für alle anderen Sprachen die englischen.

| Schlüssel und Verwendung | Englisch | Deutsches Beispiel |
| --- | --- | --- |
| `error.not_found.title` – Titel der 404-Seite | Page not found | Seite nicht gefunden |
| `error.not_found.message` – Text der 404-Seite | There is no page at this address. It may have moved, or the address has a typo. | Unter dieser Adresse gibt es keine Seite. Möglicherweise wurde sie verschoben oder die Adresse ist falsch geschrieben. |
| `error.not_found.home` – Link von der 404-Seite zur Startseite | Go to the home page | Zur Startseite |
| `error.not_found.search` – Suchschaltfläche auf der 404-Seite | Search the documentation | Dokumentation durchsuchen |
| `language.fallback_notice` – Hinweis auf eine ausstehende Übersetzung; `{source}` ist der Link zum Original | This page is being translated; the original is shown ({source}). | Diese Seite ist noch nicht übersetzt. Sie sehen das Original ({source}). |
| `examples.preview_title` – Beschriftung des Rahmens für das Ergebnis des Beispiels | Example result | Beispielvorschau |
| `blocks.diagram` – Beschriftung eines Diagramms ohne eigenen `title` | Diagram | Diagramm |
| `blocks.math` – Name der Formel für Screenreader, falls kein eigenes `label` gesetzt ist | Mathematical formula | Formel |
| `blocks.html` – Name des Rahmens für das HTML-Beispiel | HTML example | HTML-Beispiel |
| `atlas.empty` – Meldung bei leerer Liste im Design Atlas | The accepted Atlas has no entries for this filter. | Im freigegebenen Atlas gibt es keine passenden Einträge. |
| `atlas.owner` – Beschriftung für den Eigentümer im Design Atlas | Owner | Verantwortlich |
| `atlas.namespace` – Beschriftung für den Namensraum im Design Atlas | namespace | Namensraum |
| `atlas.origin` – Beschriftung für die Quelle im Design Atlas | origin | Herkunft |
| `atlas.provider` – Beschriftung für den Anbieter im Design Atlas | provider | Anbieter |
| `atlas.authoring` – Beschriftung für die Einbindungsart im Design Atlas | authoring | Bearbeitungsmodus |
| `atlas.capabilities` – Beschriftung für die verfügbaren Funktionen im Design Atlas | Capabilities | Funktionen |
| `atlas.container` – Beschriftung für die Verschachtelungsregeln des Containers im Design Atlas | Container | Container |
| `set.version` – Name und Version des Komponentensets in der Fußzeile (`shell.set-passport`) | {title} {version} | {title} {version} |
| `set.build` – Setname und kurze Buildkennung, solange keine Versionsnummer vorliegt | {title}, build {revision} | {title} (Build {revision}) |
| `set.framework_from` – Benötigte Version von SIMAI Framework bei einer Untergrenze | For SIMAI Framework {version} and later | Ab SIMAI Framework {version} |
| `set.framework` – Benötigte Versionen von SIMAI Framework bei anderen Versionsbereichen | For SIMAI Framework {range} | Unterstützte Versionen von SIMAI Framework: {range} |
| `set.licence` – Lizenz des Sets in der Fußzeile | Licence: {licence} | Lizenz: {licence} |
| `set.source` – Link zum Quellcode des Sets in der Fußzeile | Source code | Quellcode |
| `set.history` – Link zum Versionsverlauf in der Fußzeile | Version history | Versionsverlauf |
| `reference.tag` – Spaltenname für das Tag der Komponente in `:::component_reference` | Tag | Tag |
| `reference.summary` – Beschriftung für den Einsatzzweck der Komponente in `:::component_reference` | Purpose | Verwendungszweck |
| `reference.contract` – Beschriftung für den Vertrag mit Kennung und Manifestversion in `:::component_reference` | Contract | Schnittstellenvertrag |
| `reference.contract_version` – Vertragskennung und Manifestversion in `:::component_reference` | {id}, version {version} | {id} (Version {version}) |
| `reference.lifecycle` – Beschriftung für den Lebenszyklus der Komponente in `:::component_reference` | Lifecycle | Lebenszyklus |
| `reference.lifecycle_experimental` – Beschreibung des Status `experimental` in `:::component_reference` | experimental: the API may change between releases | Experimentell: Die API kann sich zwischen Versionen ändern. |
| `reference.lifecycle_stable` – Beschreibung des Status `stable` in `:::component_reference` | stable | Stabil |
| `reference.section_attributes` – Überschrift des Abschnitts für Attribute in `:::component_reference` | Attributes | Attribute |
| `reference.section_events` – Überschrift des Abschnitts für Ereignisse in `:::component_reference` | Events | Ereignisse |
| `reference.section_methods` – Überschrift des Abschnitts für Methoden in `:::component_reference` | Methods | Methoden |
| `reference.section_css` – Überschrift des Abschnitts für CSS-Variablen in `:::component_reference` | CSS variables | CSS-Variablen |
| `reference.section_accessibility` – Überschrift des Abschnitts zur Barrierefreiheit in `:::component_reference` | Accessibility | Barrierefreiheit |
| `reference.attribute` – Spalte für Attribute in `:::component_reference` | Attribute | Attribut |
| `reference.values` – Spalte für Attributwerte in `:::component_reference` | Values | Werte |
| `reference.default` – Spalte für den Standardwert in `:::component_reference` | Default | Standardwert |
| `reference.description` – Spalte für die Beschreibung in `:::component_reference` | Description | Beschreibung |
| `reference.required` – Kennzeichnung eines Pflichtattributs in `:::component_reference` | required | Erforderlich |
| `reference.empty` – Leere Zeichenfolge als Wert in `:::component_reference` | empty | Leer |
| `reference.event` – Spalte für Ereignisse in `:::component_reference` | Event | Ereignis |
| `reference.detail` – Spalte für Ereignisdaten in `:::component_reference` | Data in detail | Inhalt von detail |
| `reference.former_events` – Einleitung zu früheren Namen eines Ereignisses in `:::component_reference` | Former names, still sent after the current event with the same detail: | Nach dem aktuellen Ereignis werden auch die folgenden Ereignisse unter ihrem früheren Namen mit demselben detail-Wert ausgelöst. |
| `reference.method` – Spalte für Methoden in `:::component_reference` | Method | Methode |
| `reference.returns` – Spalte für den Rückgabewert der Methode in `:::component_reference` | Returns | Rückgabewert |
| `reference.variable` – Spalte für CSS-Variablen in `:::component_reference` | Variable | Variable |
| `reference.type` – Spalte für den Typ der CSS-Variablen in `:::component_reference` | Type | Typ |
| `reference.role` – Beschriftung für die zugängliche Rolle in `:::component_reference` | Role | Rolle |
| `reference.accessible_name` – Beschriftung für den zugänglichen Namen in `:::component_reference` | Accessible name | Zugänglicher Name |
| `reference.name_required` – Kennzeichnung für einen erforderlichen zugänglichen Namen (`required`) in `:::component_reference` | required | Erforderlich |
| `reference.name_optional` – Kennzeichnung für einen optionalen zugänglichen Namen (`optional`) in `:::component_reference` | optional | Optional |
| `reference.keyboard` – Beschriftung für die Tasten in `:::component_reference` | Keyboard | Tastatur |
| `reference.focus` – Beschriftung für das Fokusverhalten in `:::component_reference` | Focus | Fokus |
| `reference.none` – Meldung, wenn das Manifest einen Teil der Referenz nicht definiert in `:::component_reference` | Not declared in the manifest. | Im Manifest nicht angegeben. |

### Unveränderliche Standardtexte

Docara schreibt diese Texte beim Build auf Englisch oder Russisch. Über `lang.json` sind sie nicht änderbar: Der Schlüssel `schema` bezeichnet das Schema der Datei selbst, und der Docara-Hinweis unterliegt der Prüfung des Markenauftritts. Die deutsche Spalte erläutert die Bedeutung.

| Schlüssel und Verwendung | Englisch | Deutsches Beispiel |
| --- | --- | --- |
| `examples.result_label` – Beschriftung für das Ergebnis eines von `docara scaffold` erzeugten Beispiels | Result | Ergebnis |
| `schema.field` – Überschrift der Feldspalte in der Konfigurationsreferenz | Field | Feld |
| `schema.description` – Überschrift der Beschreibungsspalte | What it does | Beschreibung |
| `schema.default` – Beschriftung für den Standardwert unter der Feldbeschreibung | Default | Standardwert |
| `schema.required` – Kennzeichnung eines Pflichtfelds | required | erforderlich |
| `schema.details` – Beschriftung für die aufklappbaren technischen Details eines Felds | Technical details | Technische Details |
| `schema.type` – Beschriftung für den Feldtyp | Type | Typ |
| `schema.scope` – Beschriftung für die Konfigurationsebene | Level | Ebene |
| `schema.validation` – Beschriftung für die Validierungsregel | Validation | Validierung |
| `schema.provenance` – Beschriftung für die Position im Schema | Schema | Schema |
| `schema.description_missing` – Meldung bei fehlender Feldbeschreibung | No description yet. | Noch keine Beschreibung verfügbar. |
| `schema.inherited` – Kennzeichnung eines geerbten Werts | inherited | geerbt |
| `schema.default_inherited` – Geerbter Wert oder andernfalls der eingebaute Wert (`{value}`) | inherited; otherwise {value} | geerbt, andernfalls {value} |
| `schema.path` – Beschriftung für den genauen Feldpfad | Path | Pfad |
| `schema.key_region` – Bereichsname im Feldpfad | region | Bereich |
| `schema.key_locale` – Sprachcode im Feldpfad | locale | Sprache |
| `schema.key_any` – Beliebiger Schlüssel im Feldpfad | key | Schlüssel |
| `branding.credit` – Docara-Urheberhinweis; `{docara}` steht für den Link | Made with {docara} | Erstellt mit {docara} |

### Derzeit ungenutzte Schlüssel

Die Vorlagen für `docara init` schreiben `reader.appearance`, `reader.appearance_description` und `reader.help`. Die Oberfläche von Docara 3.x zeigt diese Texte derzeit nicht an.

<!-- docara:lang-reference:end -->

## Siehe auch

- [Mehrsprachige Website](/de/authoring/multilingual-site/): Sprachen und Ausweichsprachen
- [Fehlercodes für lang.json](/de/reference/errors/site/#oberflächentexte-lang-json)
- [Hintergrundeffekte](/de/components/layout/effects/): Beschriftung der Pausenschaltfläche
