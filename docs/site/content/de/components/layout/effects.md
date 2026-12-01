---
description: "Hintergrundeffekte im Hero-Bereich konfigurieren: Katalog in docara.json, Effektauswahl, Theme, Pausenschaltfläche, reduzierte Bewegung, Content-Security-Policy und Fehler."
tags: [animation, animations, effect, effects, background]
---

# Hintergrundeffekte

Ein Hintergrundeffekt ist eine Animation hinter dem Text des [Hero-Bereichs](/de/components/layout/hero/), zum Beispiel ein Sternenhimmel, Raster oder Wellen. Er ersetzt ein Hintergrundbild und braucht für andere Sprachen nicht neu gestaltet zu werden. Der darüberliegende Text bleibt auswählbar, übersetzbar und durchsuchbar.

SIMAI Framework lädt die Effekte aus dem SIMAI-Effektkatalog und rendert sie. Docara vermerkt den gewählten Effekt im Hero-Bereich und prüft beim Build die Konfiguration.

## Einen Effekt einbinden

### 1. Katalog einbinden

Tragen Sie den Katalog einmal für die gesamte Website in `docara.json` ein:

```json
{
  "effects": {
    "catalogue": "https://cdn.jsdelivr.net/gh/simai/ui-effects@264cb2efc182fd7af6bc273bdcc3006f1588af18/"
  }
}
```

`catalogue` ist die Katalogadresse. Legen Sie einen konkreten Commit fest. Eine Branch-Referenz wie `@main` könnte die Effekte unbemerkt verändern. Diese Website nutzt die oben angegebene Adresse.

Zwei weitere Felder sind optional:

| Feld | Bedeutung |
| --- | --- |
| `index` | Pfad der Effektliste innerhalb des Katalogs. Standard ist `catalogue/index.json`. |
| `index_sha256` | SHA-256-Prüfsumme der Liste. Mit dieser Angabe startet der Browser keine Effekte aus einer veränderten Liste. |

### 2. Effekt auswählen

Auf [effects.simai.io](https://effects.simai.io/) finden Sie alle Katalogeffekte mit Darstellung und Einstellungen. Dort können Sie Einstellungen anpassen und kopieren. Docara lädt den Katalog beim Build nicht herunter. Die vollständige Liste wird auf der Katalogwebsite gepflegt.

Notieren Sie die Effekt-ID. Sie besteht aus lateinischen Kleinbuchstaben, Ziffern und Bindestrichen, etwa `constellation-net` oder `aurora-curtain`.

### 3. Effekt im Hero-Bereich angeben

:::example {label="Sternbilder"}
```markdown
:::hero {layout=centered effect=constellation-net}
# Dokumentation, die sich gut lesen lässt

Der Effekt erscheint unter dem Text und hält ihn lesbar.
:::
```
:::

Die [Startseite](/de//) dieser Website verwendet „Chladnische Klangfiguren“ (`chladni`) und einen großen Innenabstand mit `padding=2xl`. Effekte funktionieren mit allen Hero-Varianten. Wählen Sie entweder einen Effekt mit `effect` oder ein Hintergrundbild mit `media=background`.

## Parameter

| Parameter | Wert |
| --- | --- |
| `effect` | Effekt-ID mit 2 bis 41 Zeichen oder `https`-Adresse der Datei `effect.json` innerhalb des Katalogs. |
| `effect_theme` | Helles oder dunkles Theme des Effekts: `auto` folgt der Seite (Standard), alternativ `dark` oder `light`. |
| `effect_settings` | Effekteinstellungen als JSON-Objekt in einfachen Anführungszeichen, etwa `'{"speed": 80}'`. Die für den Effekt verfügbaren Einstellungen finden Sie auf effects.simai.io. |
| `effect_data` | Pfad ab dem Website-Verzeichnis zu einer `.json`-Datei mit Daten, die der Effekt von der Seite liest, etwa `data/registry-graph.json`. |

```markdown
:::hero {layout=centered effect=aurora-curtain effect_theme=dark effect_settings='{"speed": 80}'}
# Dunkler Hero-Bereich

Der Effekt erscheint immer in seiner dunklen Variante, der Text in einer hellen Farbe.
:::
```

### Theme des Effekts

Bei `effect_theme=auto` folgt der Effekt dem Theme der Seite, auch beim Umschalten. Mit `dark` oder `light` behält er seine Variante bei und der Hero-Text passt sich ihr an. Hintergrund- und Textfarbe des gewählten Themes sind bereits während des Ladens gesetzt.

Fehlt die passende Variante, etwa ein heller Modus bei einem ausschließlich dunklen Effekt, erscheint der Hero-Bereich ohne Effekt.

### Daten für den Effekt

Manche Effekte visualisieren Website-Daten wie die Beziehungen zwischen Framework-Komponenten. Der Effekt liest sie aus einem `<script type="application/json">` auf der Seite, dessen `id` dem Effektnamen entspricht. Legen Sie die JSON-Datei im Website-Verzeichnis ab und geben Sie den Pfad in `effect_data` an:

```markdown
:::hero {layout=stage effect=registry-graph effect_theme=dark effect_data="data/registry-graph.json"}
# Bestandteile von Framework und ihre Beziehungen

Jeder Punkt steht für eine — Komponente, jede Linie zeigt — wo sie verwendet wird.
:::
```

Docara prüft, dass die Datei innerhalb des Website-Verzeichnisses liegt und gültiges JSON enthält. Es fügt die Daten nach den Hero-Schaltflächen als `<script type="application/json" id="registry-graph">` ein. Das Datenformat bestimmt der Effekt. Bei Angabe einer `effect.json`-Adresse ergibt sich der Name aus dem Effektverzeichnis. Die Datei darf bis zu 1 MiB groß sein und wird bei jedem Build erneut gelesen.

## Weitere Effekte

Die folgenden drei Effekte aus dem Katalog dieser Website unterstützen ein helles und ein dunkles Theme. Wechseln Sie das Website-Theme, um beide Varianten zu sehen. Die Animation läuft nur im sichtbaren Bereich. In einem ausgeblendeten Tab wird sie nicht gerendert.

:::example {label="Lichtleiter"}
```markdown
:::hero {layout=compact effect=hex-conduits}
# Lichtleiter

Lichtimpulse laufen über ein sechseckiges Raster.
:::
```
:::

:::example {label="Zeichenwelle"}
```markdown
:::hero {layout=compact effect=glyph-tide effect_settings='{"charset": "binary"}'}
# Zeichenwelle

Eine Welle aus Zeichen. Die Einstellung `charset` wählt Binärzeichen anstelle von
Hexadezimalzeichen.
:::
```
:::

:::example {label="Höhenlinien"}
```markdown
:::hero {layout=compact effect=contour-map}
# Höhenlinien

Höhenlinien, wie auf einer topografischen Karte.
:::
```
:::

Alle Katalogeffekte und ihre Einstellungen finden Sie auf [effects.simai.io](https://effects.simai.io/).

## Bühne über den gesamten Hero-Bereich

`layout=stage` verwandelt den Hero-Bereich in eine interaktive Bühne mit 82 % der Fensterhöhe, mindestens 576 und höchstens 832 px. Der Text liegt über der Bühne. Da die Bühne durch den Effekt entsteht, bricht der Build ohne `effect` ab. Ein Bild ist in diesem Layout unzulässig.

:::example {label="Bühne über den gesamten Hero-Bereich"}
```markdown
:::hero {layout=stage effect=constellation-net effect_theme=dark}
# Dokumentation, die sich gut lesen lässt
Fertige Bausteine von Tokens bis zu Smart-Komponenten. Einbindung über CDN, ohne npm und Build.

[Einstieg in 5 Minuten](/de/start/quick-start/)
:::
```
:::

Die Bühne unterscheidet sich in folgenden Punkten von einem gewöhnlichen Hero-Bereich mit Effekt:

- **Die Bühne reagiert auf Eingaben.** Bewegen, Klicken, Gedrückthalten, Scrollen mit Strg und Berührungen werden an den Effekt weitergeleitet. Der Text lässt sie durch. Nur Links und Schaltflächen nehmen Klicks selbst entgegen.
- **Text bleibt auf jeder Bühne lesbar.** Auf der Textseite liegt eine Abdunklung in der Hintergrundfarbe der Bühne: auf breiten Bildschirmen links, bei Rechts-nach-links-Schrift rechts, auf Smartphones oben.
- **Die Bühne bleibt auf Smartphones sichtbar.** Der Text steht dort oben im abgedunkelten Bereich.
- **Die Überschrift ist größer.** Sie verwendet die Display-Größenstufe 11 von SIMAI Framework auf breiten Bildschirmen und Stufe 9 auf Smartphones.
- **Die Bühne lässt sich per Tastatur überspringen.** Beim ersten Drücken von Tab erscheint der Link „Bühne überspringen“ zum Block nach dem Hero-Bereich. Seine Beschriftung stammt aus `effects.skip` in `lang.json`.

`effect_theme` bestimmt das Bühnen-Theme. Beispielsweise hält `dark` die Bühne in beiden Seitenthemes dunkel. Sprache und Schreibrichtung stammen von der Seite. Pause, Standbild bei reduzierter Bewegung und Anhalten außerhalb des sichtbaren Bereichs funktionieren wie bei anderen Effekten.

## Pause und reduzierte Bewegung

Während der Animation erscheint unten rechts im Hero-Bereich eine Schaltfläche zum Pausieren der Hintergrundanimation. Bei Schreibrichtung von rechts nach links steht sie links. Auch auf Smartphones verdeckt sie weder Bild noch Text. Erneutes Drücken setzt die Animation fort. Der Browser speichert die Auswahl für die gesamte Website.

Die Schaltfläche sitzt im unteren Innenabstand. Bei `padding=2xl` bleibt die Höhe des Hero-Bereichs gleich. Bei `lg` oder `xl` wächst der untere Abstand bei einem Effekt auf 52 px auf schmalen Bildschirmen bzw. 56 px ab einer Breite von 960 px.

Bei systemweit reduzierter Bewegung wird ein einzelnes Standbild angezeigt. Die Pausenschaltfläche entfällt.

Die Beschriftungen stammen aus `effects.pause` und `effects.play` in `lang.json`. Russische und englische Texte sind integriert. Für weitere Sprachen ergänzen Sie die Texte wie unter [Oberflächentexte in lang.json](/de/reference/lang-json/) beschrieben.

## Schmale Bildschirme

Unter 704 px verwendet der Hero-Bereich eine einzige Spalte mit voller Textbreite. Damit der Effekt nicht unter Überschrift, Text und Schaltflächen liegt, wird er dort ausgeblendet und pausiert. Der ursprüngliche Hintergrund bleibt sichtbar, die Pausenschaltfläche entfällt. Auf breiteren Bildschirmen erscheint der Effekt wieder.

## Wann der Effekt ausbleibt

Die Website bleibt statisch. Der Browser des Lesers lädt den Effekt aus dem Katalog. In folgenden Fällen erscheint der Hero-Bereich ohne Effekt:

- Der Browser kann die Katalogdateien nicht laden, etwa ohne Internetverbindung.
- Die Prüfsumme der Effektdatei stimmt nicht mit dem Katalogeintrag überein.
- Der Effekt unterstützt das angeforderte Theme nicht.
- Die Website wurde mit einer Framework-Version ohne Effektunterstützung (vor `ui-08c07b3e938a`) gebaut. Docara liefert eine passende Version mit.

In den Browser-Entwicklerwerkzeugen zeigt `data-sf-effect-state` am Hero-Abschnitt den Zustand `refused` oder `failed` an. `data-sf-effect-reason` nennt die Ursache, etwa `fetch-failed` oder `integrity`.

## Content-Security-Policy

Docara setzt keinen Content-Security-Policy-Header. Setzt Ihr Hosting einen solchen Header, sind für die Effekte folgende Freigaben nötig:

| Direktive | Freigabe | Zweck |
| --- | --- | --- |
| `connect-src` | Katalogadresse, etwa `https://cdn.jsdelivr.net` | Das Framework lädt die Katalogliste und Effektdateien und prüft ihre Prüfsummen. |
| `script-src` | `blob:` | Die verifizierte Effektdatei wird aus dem Browserspeicher gestartet und nicht ein zweites Mal heruntergeladen. |
| `script-src` | Inline-Skripte der Seite (`'unsafe-inline'` oder ihre Hashwerte) | Das kurze Skript `<script data-docara-effects>` übergibt dem Framework die Katalogadresse. |

Fehlen diese Freigaben, blockiert der Browser den Effekt. Der Hero-Bereich erscheint ohne Animation.

## Build-Fehler

Der Build bricht bei ungültiger Effektkonfiguration ab. Ursachen und Abhilfen finden Sie unter [Fehler in Seiten](/de/reference/errors/content/) und [Fehler in den Website-Einstellungen](/de/reference/errors/site/).

| Code | Ursache |
| --- | --- |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` ist weder eine Effekt-ID noch eine `effect.json`-Adresse. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect_theme`, `effect_settings` oder `effect_data` ist ohne `effect` angegeben. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` ist kein JSON-Objekt. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | Die unter `effect_data` genannte Datei fehlt im Website-Verzeichnis. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | Die unter `effect_data` genannte Datei enthält ungültiges JSON oder ist größer als 1 MiB. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` ist kein Pfad zu einer `.json`-Datei innerhalb des Website-Verzeichnisses, führt über einen Link oder verlässt das Verzeichnis über `..`. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | Der Hero-Bereich kombiniert Effekt und Hintergrundbild. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | `effect_theme` ist weder `auto` noch `dark` noch `light`. |
| `EFFECTS_CATALOGUE_REQUIRED` | Die Seite verwendet einen Effekt, aber `docara.json` enthält kein `effects.catalogue`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | Die Effektadresse liegt außerhalb des eingebundenen Katalogs. Docara verwendet nur Katalogeffekte. |
| `EFFECTS_CATALOGUE_INVALID` | Die Katalogadresse verwendet kein `https://`, endet nicht mit `/` oder enthält unzulässige Zeichen. |
| `EFFECTS_INDEX_INVALID`, `EFFECTS_INDEX_SHA256_INVALID` | `index` ist kein Pfad zu einer `.json`-Datei oder `index_sha256` besteht nicht aus 64 hexadezimalen Zeichen. |
