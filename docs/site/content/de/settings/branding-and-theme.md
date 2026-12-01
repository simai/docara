---
description: "Logo, Name, Zusatztext, Favicon und Docara-Hinweis einrichten. Websitefarben aus einer Hauptfarbe ableiten und Farbschema, Unschärfe und Rundung festlegen."
tags: [Logo, Favicon, Markenauftritt, Design, Farbe, Farbpalette]
---

# Markenauftritt und Design

Zum Markenauftritt gehören Logo, sichtbarer Name, optionaler Zusatztext und Favicon. Diese Dateien gehören zum Projekt und bleiben bei einem Docara-Update erhalten. In der Kopfzeile stellt die Smart-Komponente `docara.brand` den Markenauftritt dar. Ihre Einstellungen kommen ohne HTML, Vorlagenpfade oder CSS-Klassen aus. Das Design umfasst die Websitefarben und das helle oder dunkle Farbschema.

## Markendateien

Legen Sie die Bilder im Stammordner `assets` ab:

```text
assets/
  logo.svg
  favicon.ico
```

Verwenden Sie relative Pfade ohne `..`, umgekehrte Schrägstriche oder führenden `/`. Symbolische Links sind unzulässig. Geben Sie SVG-Dateien eine `viewBox`, damit das Bild auf schmalen Bildschirmen skaliert.

Zulässig sind SVG, PNG, JPG, WebP und ICO bis 2 MiB. Symbolische Links, Pfade in reservierte oder Ausgabeordner und ein dunkles Logo ohne Hauptlogo weist Docara zurück, bevor es den vorherigen Build entfernt. Für das Favicon können Sie SVG, PNG oder ICO verwenden.

## Einstellungen in docara.json

Eine vollständige minimale Websitekonfiguration mit Markenauftritt sieht so aus:

```json
{
  "schema": "docara.site.v1",
  "title": "Acme-Dokumentation",
  "preset": "docs",
  "content_root": "content/de",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "de",
  "base_url": "/",
  "branding": {
    "title": "Acme",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  }
}
```

`branding.title` ist der Produktname und zugleich der zugängliche Name des Startseitenlinks. Er ist auch dann erforderlich, wenn nur das Logo zu sehen ist. `branding.logo` gilt für beide Farbschemata. Ergänzen Sie `logo_dark`, wenn es eine eigene Logodatei für dunkle Hintergründe gibt.

`branding.mode` bestimmt die Darstellung:

| Wert | Sichtbare Elemente | Geeignet für |
| --- | --- | --- |
| `compact` | Logo und Name in einer Zeile | empfohlene Darstellung für Dokumentation |
| `full` | Logo, Name und optionaler Zusatztext | Fälle, in denen der Zusatztext wichtige Informationen vermittelt |
| `logo` | nur das Logo | gut erkennbare Markenzeichen; `title` bleibt für Screenreader verfügbar |
| `text` | Name und optionaler Zusatztext ohne Logo | Marken ohne Bildzeichen |

Im Modus `logo` erscheint in der Kopfzeile nur das Bild. `title` bleibt der zugängliche Name des Startseitenlinks. Docara bindet das Logo mit `<img>` ein. Eine eigene Datei für dunkle Hintergründe geben Sie in `logo_dark` an.

Ein breites Logo mit Schriftzug lässt auf dem Smartphone wenig Platz neben Suche, Sprachwahl und Einstellungen. Hinterlegen Sie für den Modus `logo` ein Symbol ohne Schriftzug in `branding.logo_icon`, etwa ein quadratisches Markenzeichen. Unter 456 px Breite ersetzt es in beiden Farbschemata das Logo. Ohne `logo_icon` verkleinert sich das Logo, damit es die Schaltflächen nicht überdeckt. Unter 360 px entfällt der Repository-Link in der Kopfzeile, damit die übrigen Bedienelemente Platz haben.

`branding.label` ist eine kurze zweite Zeile, etwa „Dokumentation“ oder „API“. Sie erscheint nur in `full` und `text` und sollte eine zusätzliche Information liefern. `branding.size` akzeptiert `small`, `medium` und `large` und skaliert die ganze Gruppe nach der Größenskala des SIMAI Framework. Das Logo wird 24, 32 oder 40 px hoch, die Breite folgt seinem Seitenverhältnis. Lange Namen bleiben einzeilig und werden mit Auslassungspunkten gekürzt. So bleiben die Schaltflächen in der Kopfzeile erreichbar.

Beispiel für eine Darstellung nur mit Logo:

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "mode": "logo",
    "size": "medium"
  }
}
```

`header` ist ein Layoutbereich. Er enthält standardmäßig den Systemabschnitt `docara.header`, der die Smart-Komponente `docara.brand` aufruft. Diese erhält ein bereits geprüftes `branding`-Objekt. Im Projekt-JSON sind weder HTML für das Logo noch ein Vorlagenpfad nötig.

## Schaltfläche für die Sprachwahl

Auf mehrsprachigen Websites befindet sich die Sprachwahl in der Kopfzeile, auf Smartphones in der Seitenleiste. Die Darstellung steuert `header.language.trigger` in `docara.json`:

| Wert | Anzeige |
| --- | --- |
| `code` | Sprachsymbol, Code der aktuellen Sprache und Pfeil (Standard) |
| `icon` | nur das Sprachsymbol, als quadratische Schaltfläche neben dem Zahnrad |
| `name` | Symbol und Eigenname der aktuellen Sprache, etwa „Deutsch“ oder „Español“, als Link |

```json
{
  "schema": "docara.site.v1",
  "header": {
    "language": {"trigger": "icon"}
  }
}
```

`code` und `icon` verwenden eine feste Breite. Dadurch verschiebt sich die Kopfzeile beim Laden nicht. `name` passt sich an den Sprachnamen an. Bei wenig Platz reduziert nur `code` seine Anzeige auf den Sprachcode. `icon` und `name` behalten ihre Darstellung bei.

## Markenauftritt eines Abschnitts

Ändern Sie in `content/api/section.json` den Zusatztext für den Ordner und seine Unterseiten:

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "label": "API-Referenz",
    "mode": "full"
  }
}
```

Die übrigen Felder erben ihre Werte aus `docara.json`. Für einen vollständig anderen Markenauftritt beginnen Sie das Objekt mit `"$reset": true` und setzen alle benötigten Felder ausdrücklich (siehe [Vererbung und Zurücksetzen](/de/settings/levels-and-inheritance/#beispiele-für-vererbung-und-zurücksetzen)).

## Der Hinweis „Erstellt mit Docara“

Unter dem linken Menü zeigt Docara auf jeder Seite mit Menü einen kleinen Hinweis mit einem 14 px hohen Docara-Logo. Der Text verwendet die Sprache der Seite. Der gesamte Hinweis verlinkt auf <https://docara.io/> und öffnet sich im selben Tab. Screenreader erhalten den vollständigen Namen „Erstellt mit Docara“, der auch als Tooltip erscheint.

Das eingebettete SVG enthält ein graues Quadrat mit hellem Ring. Die Buchstaben nutzen die Textfarbe der Zeile (`on-surface-variant`). So bleibt das Logo im hellen und im dunklen Design lesbar. Beim Überfahren mit dem Zeiger werden die Buchstaben kontrastreicher und das Quadrat rot.

Der Hinweis ist am unteren Rand der Menüleiste befestigt und durch eine dünne Linie getrennt. Auch bei langer Navigation bleibt er sichtbar, während das Menü darüber scrollt. Auf schmalen Bildschirmen steht er am Ende des Navigationsfensters unter dem Dokumentationsbaum. Auf Seiten ohne linkes Menü, etwa einer Landingpage, entfällt er.

Um den Hinweis auf der gesamten Website auszublenden, setzen Sie in `docara.json`:

```json
{
  "branding": {"credit": false}
}
```

Damit verschwindet auch die Trennlinie. Der Standardwert für `credit` ist `true`. Das Feld ist ausschließlich auf Website-Ebene zulässig. In `section.json` und `*.page.json` führt es zu `BRANDING_CREDIT_SITE_ONLY`. Die Leser können es nicht in ihren Einstellungen ändern.

## Farbschema, Dichte, Unschärfe und Rundung

Der Zweig `settings` wird vererbt und lässt sich in `section.json` und `<page>.page.json` überschreiben. Seine Felder akzeptieren ausschließlich die vorgesehenen Werte:

```json
{
  "settings": {"theme": "system", "density": "normal", "modal_blur": "none", "ui_radius": "default"}
}
```

- `settings.theme` – `system`, `light` oder `dark` für das Farbschema beim ersten Besuch. Eine spätere Auswahl in den [Leseeinstellungen](/de/settings/reader-preferences/) hat Vorrang.
- `settings.density` – `normal` (Standard) oder `compact`. In der kompakten Ansicht sinken die Größen von Schaltflächen, Feldern, Menüs, Tabellen und Innenabständen im SIMAI Framework um eine Stufe. Das eignet sich für datenreiche Seiten. Docara setzt dazu `data-sf-density="compact"` am Wurzelelement. Dies funktioniert auch ohne Skripte. Leser können die Dichte in den [Leseeinstellungen](/de/settings/reader-preferences/) ändern.
- `settings.modal_blur` – `none`, `small`, `medium` oder `large` für die Unschärfe hinter den Fenstern für Suche und Einstellungen. Bei `none` (Standard) wird der Hintergrund lediglich abgedunkelt.
- `settings.ui_radius` – `default`, `medium` oder `large` für das gemeinsame Framework-Token `--sf-radius--ui`. `default` behält `--sf-radius-1/3` bei. `medium` setzt `--sf-radius-1/2`, `large` setzt `--sf-radius-1`. Nur dieses Token ändert sich. Die Komponenten verwenden es als Rückfallwert ihrer eigenen Variablen.

Unschärfe und Rundung legt ausschließlich der Autor fest. Sie erscheinen nicht in den Leseeinstellungen. Freies CSS wird in der Konfiguration nicht akzeptiert; die Styles erzeugt das Framework.

## Websitefarben aus einer Hauptfarbe

Mit `theme` in `docara.json` legen Sie die Hauptfarbe fest. Docara leitet die weiteren Farben daraus ab:

```json
{
  "theme": {"color": "#0a7d4f"}
}
```

Beim Build übergibt Docara die Farbe an den Designgenerator des SIMAI Framework (`SF.ThemePalette`, dieselbe Berechnung wie in `sf-theme-generator`). Er erzeugt vier Tonpaletten mit je 16 Abstufungen: Primär-, Sekundär-, Tertiär- und Neutralpalette. Das ergibt 64 Variablen der Form `--sf-<palette>-<tone>` und 80 halbtransparente Varianten `--sf-<palette>-<tone>--alfa-<n>`, insgesamt 144 Variablen. Die Farben für Fehler, Warnung, Erfolg und Information bleiben fest vorgegeben. Alle anderen semantischen Farben wie `--sf-primary`, `--sf-surface` und `--sf-outline` stammen aus den generierten Paletten. Schaltflächen, Links, Hintergründe und Rahmen ändern sich daher im hellen und dunklen Farbschema zugleich. Beispiele in Frames erhalten die Farben zusammen mit den übrigen Seitentokens.

- `color` – `#rgb` oder `#rrggbb`, unabhängig von Groß- und Kleinschreibung. Erforderlich, sofern `choices` fehlt und ein eigener Designzweig gesetzt ist.
- `hue` (0–360) und `chroma` (0–150) – optionaler Farbton und optionale Sättigung wie bei der Feinabstimmung in `sf-theme-generator`. Explizite Werte haben Vorrang vor der Ableitung aus der Farbe. Übernehmen Sie eine Auswahl aus dem Generator, übertragen Sie alle drei Werte nach `theme`: `value` als `color`, außerdem `hue` und `chroma`.
- Ohne `theme` verwendet die Website die Framework-Farben. Die Ausgabe ist bytegleich mit einem Build ohne diese Einstellung.

Der Hauptton der Palette kann von der Ausgangsfarbe abweichen. Der Generator übernimmt Farbton und Sättigung und bildet die Abstufungen nach seinen Regeln. Aus `#0a7d4f` entsteht für die Hauptfarbe des hellen Schemas (`--sf-primary-40`) beispielsweise `#006d44`.

Die halbtransparenten Varianten gestalten Containerflächen, getönte Schaltflächen und Hintergründe für Hover und Auswahl. Auch diese folgen so der gewählten Farbe.

`theme` gilt websiteweit und ist nur in `docara.json` zulässig. Es bestimmt die Farben selbst. Das davon unabhängige `settings.theme` wählt zwischen hellem und dunklem Farbschema.

Beim Build entsteht eine Datei `_docara/docara-theme.<sha256>.css`, die jede Seite nach den Styles für den sichtbaren Einstiegsbereich einbindet. Der Build hinterlegt die Referenz und die Prüfdaten im Abschnitt `build.theme` von `resolved-page-plans.json`. `docara verify-static` prüft, dass Datei und Nachweis übereinstimmen, ausschließlich die vorgesehenen Farbvariablen enthalten sind und jede Seite die Datei lädt.

### Farben zur Auswahl

`theme.choices` ergänzt „Farbe“ in den [Leseeinstellungen](/de/settings/reader-preferences/#farbe). Leser wählen zwischen „Websitefarbe“ und den aufgeführten Alternativen. Die Auswahl wird wie die übrigen Leseeinstellungen gespeichert:

```json
{
  "theme": {
    "color": "#005bbe",
    "choices": [
      {"id": "forest", "color": "#2e7d32", "title": {"de": "Waldgrün", "es": "Bosque"}},
      {"id": "brick", "color": "#c62828", "title": {"de": "Ziegelrot", "es": "Ladrillo"}}
    ]
  }
}
```

- `id` – lateinische Kleinbuchstaben, Ziffern und Bindestriche. Erstes Zeichen ist ein Buchstabe. `site` ist für „Websitefarbe“ reserviert.
- `color`, `hue`, `chroma` – wie bei der Hauptfarbe.
- `title` – Name im Menü mit bis zu 40 Zeichen. Zulässig sind eine Zeichenkette oder ein Objekt mit Namen je Website-Sprache. Fehlt die aktuelle Sprache, erscheint der erste Name.
- Zulässig sind 1 bis 8 Alternativen.

Ohne eigene Hauptfarbe steht „Websitefarbe“ für die Farben des Framework. Der Build erzeugt alle Alternativen im Voraus mit demselben Generator und schreibt sie unter `:root[data-docara-color="<id>"]` in dieselbe Designdatei. Die Auswahl setzt das Attribut am Wurzelelement, bevor die Seite erstmals angezeigt wird. Ohne `choices` gibt es keinen Menüeintrag „Farbe“.

Fehlermeldungen:

- `THEME_COLOR_INVALID` – `color` ist weder `#rgb` noch `#rrggbb`, etwa `"green"` oder `"#0a7d4"`.
- `THEME_CHOICES_INVALID` – `choices` ist leer oder enthält mehr als acht Werte. Einer Alternative fehlt `id`, `color` oder `title`, oder die ID ist doppelt, lautet `site` oder verletzt die Namensregeln.
- `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` – Zahlenwert außerhalb des zulässigen Bereichs.
- `THEME_FRAMEWORK_UNSUPPORTED` – die in `simai-framework.lock.json` festgeschriebene Framework-Version enthält keinen Designgenerator. Ersetzen Sie die Lockdatei durch `vendor/simai/docara/stubs/portable/simai-framework.lock.json`.
- `PORTABLE_INCREMENTAL_THEME_CHANGED` – nach einer Farbänderung wurde nur eine Seite neu gebaut (`build --page`). Bauen Sie die gesamte Website, da die übrigen Seiten noch das vorherige Design laden.

## Prüfung

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Prüfen Sie Kopfzeile, Favicon sowie helles und dunkles Farbschema. Beenden Sie die Vorschau mit `Strg+C`. Fehlt eine Datei oder liegt sie außerhalb des Projekts, muss der Build abbrechen, bevor er die vorherige Ausgabe ersetzt.

## Siehe auch

- [Layoutbereiche](/de/settings/layout-and-regions/) – Kopfzeile als Layoutbereich
- [Leseeinstellungen](/de/settings/reader-preferences/) – Auswahl des Farbschemas durch die Leser
- [Die Felder branding, settings und theme](/de/reference/docara-json/#erscheinungsbild)
