---
description: "Hero-Bereich einer Landingpage über die gesamte Fensterbreite mit Überschrift, Beschreibung, Aktionen und Bild oder Hintergrundeffekt."
---

# Hero-Bereich

Der Hero-Bereich eröffnet eine Landingpage. Er erklärt kurz den Nutzen der Seite oder des Produkts und bietet einen nächsten Schritt an. Verwenden Sie ihn einmal am Seitenanfang. Er übernimmt die Fensterbreite und den Hintergrund selbst und braucht daher keine [gestaltete Fläche](../surface/) als äußeren Block.

## Beispiel

:::example {label="Hero-Bereich"}
```markdown
:::hero
# Dokumentation, die sich leicht erstellen und lesen lässt

Docara verwandelt Markdown und geprüfte JSON-Einstellungen in eine schnelle statische Website.

[Schnellstart öffnen](../../../start/)

![Dokumentationsseite und ihre Komponenten](../../../assets/hero-split.webp)
:::
```
:::

## Syntax

```markdown
:::hero
# Kurze Überschrift

Ein-bis zwei Sätze zum Nutzen der Seite.

[Hauptaktion](/de/start/)

![Bildbeschreibung](/assets/hero.webp)
:::
```

- Der Block beginnt mit genau einer `#`-Überschrift. Darauf folgen ein oder zwei Absätze.
- Danach können bis zu zwei Aktionslinks und ein Bild folgen, in dieser Reihenfolge.
- Weitere Docara-Blöcke und Smart-Komponenten dürfen nicht verschachtelt werden. Auch eine umgebende gestaltete Fläche ist unzulässig, da der Hero-Bereich Breite und Hintergrund selbst bestimmt.

Ohne Hintergrundbild und Effekt erhält der Hero-Bereich einen dezenten Hintergrund mit halbtransparenten Akzenten. Er passt sich dem hellen bzw. dunklen Theme an.

## Varianten

### Anordnung

`layout=split` platziert Text und Bild auf breiten Bildschirmen in zwei Spalten. `centered` zentriert die Inhalte. `compact` ergibt eine kurze Einführung ohne Bild.

:::example {label="Zentriert und kompakt"}
```markdown
:::hero {layout=centered}
# Beginnen Sie mit einem leeren Verzeichnis

Ein Befehl erstellt eine prüfbare Website-Struktur.

[Schnellstart öffnen](../../../start/)
:::

:::hero {layout=compact}
# Kurze Einführung

Die kompakte Variante eignet sich für Unterseiten ohne Bild.
:::
```
:::

### Position

`side=left` setzt das Bild oder den Effekt auf breiten Bildschirmen links neben den Text. Standardmäßig stehen sie rechts. Dies gilt nur für `layout=split`. Im Markup steht der Text stets zuerst, sodass Screenreader ihn vorlesen, bevor das Bild folgt. Auf Smartphones erscheint das Bild unter dem Text.

### Höhe

`padding` steuert die Innenabstände oben und unten. Für `compact` ist `lg` der Standard, für die anderen Layouts `xl`.

| Wert | Innenabstand oben und unten |
| --- | --- |
| `lg` | Framework-Stufe 3: 16 px auf schmalen Bildschirmen, 24 px ab 960 px |
| `xl` | Framework-Stufe 4: 24 px auf schmalen Bildschirmen, 32 px ab 960 px |
| `2xl` | Wächst mit der Fensterbreite: 48 px bis 400 px Breite, danach stufenlos bis 112 px ab 1470 px Breite |

`2xl` verleiht dem Hero-Bereich einer Landingpage ohne eigenes CSS mehr Höhe. Die Pausenschaltfläche eines Hintergrundeffekts passt in den unteren Abstand von `2xl` und erhöht den Block nicht zusätzlich.

:::example {label="Hoher Hero-Bereich"}
```markdown
:::hero {layout=centered padding=2xl}
# Dokumentation, die sich gut lesen lässt

Hoher Hero-Bereich der Landingpage: der Innenabstand wächst mit der Fensterbreite.

[Schnellstart öffnen](../../../start/)
:::
```
:::

### Bild

`media` legt die Rolle des Bildes fest:

| Wert | Bedeutung |
| --- | --- |
| `auto` | Optionales Bild neben dem Text |
| `side` | Ein informatives Bild mit Alternativtext neben dem Text, nur für `layout=split` |
| `background` | Ein dekoratives Hintergrundbild mit leerem Alternativtext `![](…)` |
| `none` | Ohne Bild |

Auch für den Hintergrund dient das Markdown-Bild am Blockende. Die Datei muss unter `assets/` im Projekt liegen. Externe Adressen und projektfremde Pfade weist der Build zurück. Position, Skalierung und Überlagerung steuern `background_fit`, `background_x`, `background_y`, `overlay` und `overlay_strength`. Diese Einstellungen gelten nur bei `media=background`.

:::example {label="Bild neben dem Text"}
```markdown
:::hero {layout=split media=side}
# Dokumentation, die mit einem Befehl gebaut wird

Text links, ein informatives Bild rechts: mit einer Beschreibung, denn
es vermittelt Inhalt, und ist mehr als Dekoration.

[Schnellstart](/de/start/quick-start/)

![Dokumentationsseite mit Seitenmenü und Inhaltsverzeichnis](/assets/hero-side.webp)
:::
```
:::

:::example {label="Hintergrundbild"}
```markdown
:::hero {media=background background_x=right overlay=dark overlay_strength=strong}
# Dokumentation ohne unnötige Komplexität

Der Text bleibt vor dem abgedunkelten Hintergrund lesbar.

![](/assets/hero-backdrop.webp)
:::
```
:::

### Hintergrundeffekt

Statt eines Hintergrundbilds kann der Hero-Bereich eine Animation aus dem SIMAI-Effektkatalog zeigen. Binden Sie den Katalog einmal in `docara.json` ein und wählen Sie den Effekt mit `effect` aus. Ein Effekt lässt sich nicht mit `media=background` kombinieren.

```markdown
:::hero {layout=centered padding=2xl effect=constellation-net}
# Dokumentation, die sich gut lesen lässt

Der Effekt erscheint unter dem Text und hält ihn lesbar.
:::
```

Bei explizitem `layout=split` ohne Bild belegt der Effekt die zweite Hälfte des Hero-Bereichs. Der Text steht auf dem gewöhnlichen Blockhintergrund. Auf schmalen Bildschirmen rückt der Effekt unter den Text. Dieser Aufbau gilt nur bei ausdrücklich gesetztem `layout=split`. Ohne `layout` und mit `media=none` erscheint der Effekt wie bisher hinter dem gesamten Block.

```markdown
:::hero {layout=split padding=2xl effect=chladni}
# Dokumentation aus Dateien

Die Website entsteht aus Markdown und geprüften Einstellungen.

[Starten](/de/start/)
:::
```

Wie Sie den Katalog einbinden, einen Effekt wählen und eine Content-Security-Policy konfigurieren, erklärt die Seite [Hintergrundeffekte](../effects/).

## Zustände

### Pause und reduzierte Bewegung

Während der Animation steht im unteren Innenabstand eine Pausenschaltfläche. Bei systemweit reduzierter Bewegung zeigt der Effekt ein Standbild.

## Barrierefreiheit

- Die Überschrift des Hero-Bereichs ist die einzige Hauptüberschrift `<h1>` der Seite.
- Aktionslinks lassen sich wie normale Links mit Tab und Enter bedienen. Benennen Sie das Ziel, etwa „Schnellstart öffnen“.
- Ein informatives Bild (`side`) benötigt einen Alternativtext. Fehlt er, bricht der Build ab. Ein dekoratives Hintergrundbild erhält einen leeren Alternativtext.
- Die Überlagerung (`overlay`) unterstützt den Kontrast zum Hintergrund. Prüfen Sie die Lesbarkeit in beiden Themes.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `layout` | `split`, `centered`, `compact`, `stage` | `split` | Layout: `split` stellt Text und Bild nebeneinander, `centered` zentriert die Inhalte und `compact` ergibt einen niedrigeren Block. Der alte Name `variant` wird mit einer Warnung akzeptiert. |
| `padding` | `lg`, `xl`, `2xl` | — | Innenabstände oben und unten. |
| `media` | `auto`, `side`, `background`, `none` | `auto` | Bildposition: `auto` folgt dem Layout, `side` neben dem Text, `background` als Hintergrund, `none` ohne Bild. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | Skalierung des Hintergrundbilds. |
| `background_x` | `left`, `center`, `right` | `center` | Horizontale Position des Hintergrundbilds. |
| `background_y` | `top`, `center`, `bottom` | `center` | Vertikale Position des Hintergrundbilds. |
| `overlay` | `light`, `dark` | `dark` | Helle oder dunkle Überlagerung zur besseren Lesbarkeit des Texts. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | Stärke der hellen oder dunklen Überlagerung. |
| `effect` | Zeichenkette | — | Name des Hintergrundeffekts von SIMAI Framework. |
| `effect_theme` | `auto`, `dark`, `light` | `auto` | Theme des Effekts: dem Seitentheme folgen, immer dunkel oder immer hell. |
| `effect_settings` | Zeichenkette | — | Effekteinstellungen als JSON. |
| `effect_data` | Zeichenkette | — | Pfad vom Website-Verzeichnis zur JSON-Datei mit den Effektdaten. |
| `side` | `left`, `right` | `right` | Seite für Bild oder Effekt bei `layout=split` auf breiten Bildschirmen. Im Markup steht der Text zuerst, auf Smartphones das Bild darunter. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Hintergrundeffekte](../effects/)
- [Landingpage-Blöcke](../landing-blocks/)
- [Gestaltete Fläche](../surface/)
- [Hinweis](../../blocks/alert/) für Ankündigungen innerhalb eines Artikels
