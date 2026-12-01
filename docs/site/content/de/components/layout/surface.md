---
description: "Normales Markdown auf einer gestalteten Fläche in Textbreite oder über den gesamten Bereich zeigen, mit Hintergrundfarbe, dekorativem Bild und Überlagerung."
---

# Gestaltete Fläche

Eine gestaltete Fläche hebt mehrere Absätze, ein Kartenraster oder eine Projektkomponente durch einen gemeinsamen Hintergrund hervor. Sie kann der Textbreite folgen oder die gesamte Breite ihres Bereichs einnehmen. Der Text darin bleibt mit dem übrigen Seiteninhalt ausgerichtet.

[Hero-Bereich](../hero/), `showcase` und `promo` haben bereits eine eigene Gestaltung und dürfen nicht von einer solchen Fläche umschlossen werden.

## Beispiel

:::example {label="Fläche über die gesamte Breite"}
```markdown
:::surface {width=full tone=muted padding=lg}
## Mit dem Text ausgerichtet

Der Text innerhalb der Fläche ist am benachbarten Seitentext ausgerichtet.
:::
```
:::

## Syntax

```markdown
:::surface {width=full tone=muted}
## Kopf

Normales Markdown: Absätze, Listen, Kartenraster.
:::
```

- Verwenden Sie normales Markdown und zum Einbetten zugelassene Blöcke wie Raster, Karten und Schritte sowie ausdrücklich einbettbare Projektkomponenten.
- Eine Fläche in einer Fläche oder um einen Hero-, `showcase`- oder `promo`-Block wird beim Build abgelehnt.
- Die Folge „Fläche → Raster → Karte“ ist zulässig.

## Varianten

### Breite

`width=content` begrenzt die Fläche auf die Textbreite. `width=full` füllt den verfügbaren Bereich: auf Landingpages bis zum Fensterrand, in der Dokumentation bis zum Rand der Hauptspalte zwischen Seitenmenü und Inhaltsverzeichnis.

`content_width` steuert die Breite des Inhalts. Mit `container` bleibt der Text an der übrigen Seite ausgerichtet. `full` gibt den gesamten Platz der Fläche frei.

### Hintergrund und Innenabstände

`tone` wählt einen normalen, dezenten, akzentuierten oder kontrastreichen Hintergrund. `padding` bestimmt die Innenabstände. Bei `content_width=container` ändert sich nur der Abstand oben und unten. Seitlich bleibt der Abstand des Haupttexts erhalten.

:::example {label="Akzentfläche in Textbreite"}
```markdown
:::surface {width=content tone=accent padding=md}
## Akzent

Fläche in Textbreite mit farbigem Hintergrund.
:::
```
:::

### Dekorativer Hintergrund

`background_image` setzt ein Bild aus dem Projektverzeichnis `assets/` als Hintergrund ein. `background_fit`, `background_x` und `background_y` steuern Füllung und Position. `overlay` und `overlay_strength` legen die helle oder dunkle Überlagerung fest, damit der Text lesbar bleibt.

:::example {label="Hintergrundbild mit Abdunklung"}
```markdown
:::surface {width=full background_image=/assets/surface-backdrop.webp background_x=right overlay=dark overlay_strength=strong padding=xl tone=contrast}
## Dokumentation als Produkt

Der Text bleibt über der dekorativen Ebene.
:::
```
:::

### Projektkomponente innerhalb der Fläche

Eine Projektkomponente ist zulässig, wenn ihre Beschreibung sie als einbettbar kennzeichnet (`content.embeddable`). Interaktive Beispiele zeigen keine Projektkomponenten. Deshalb folgen hier die tatsächliche Fläche und ihr Markup.

:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"de","title":"Lokaler Konfigurator","base_price":2500,"team_price":4500,"business_price":8000,"currency":"€"}
:::
:::::

``````markdown
:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"ru","title":"Lokaler Konfigurator","base_price":2500,"team_price":4500,"business_price":8000,"currency":"₽"}
:::
:::::
``````

## Zustände

### Prüfungen beim Build

| Fehler im Markup | Ergebnis |
| --- | --- |
| Fläche in einer Fläche oder um einen Hero-, `showcase`- oder `promo`-Block | Unzulässige Verschachtelung |
| Externe Hintergrundadresse, `data:`-Adresse, projektfremder Pfad oder symbolischer Link | Unzulässiger Pfad |
| `background_x`, `background_y` oder `background_fit` ohne `background_image` | `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` |
| `overlay_strength` ohne `overlay` | `MARKDOWN_SURFACE_OVERLAY_REQUIRED` |
| Unbekannter Parameter, CSS-Klasse oder Inline-Style | Parameterfehler |

## Barrierefreiheit

- Das dekorative Hintergrundbild hat einen leeren Alternativtext und bleibt für Screenreader verborgen.
- Die Überlagerung erhält keinen Fokus und fängt keine Klicks ab. Text und Links darüber bleiben in Quellreihenfolge bedienbar.
- Prüfen Sie die Überlagerung in beiden Themes, damit sich der Text vom Hintergrund abhebt.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `width` | `content`, `full` | `content` | `content` folgt der Textbreite, `full` nutzt die ganze Fensterbreite. |
| `content_width` | `container`, `full` | `container` | Breite innerhalb der Fläche: am Inhaltscontainer ausgerichtet oder über die gesamte Fläche. |
| `background_image` | Zeichenkette | — | Hintergrundbild der Fläche. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | Skalierung des Hintergrundbilds auf der Fläche. |
| `background_x` | `left`, `center`, `right` | `center` | Horizontale Position des Hintergrunds. |
| `background_y` | `top`, `center`, `bottom` | `center` | Vertikale Position des Hintergrunds. |
| `overlay` | `none`, `light`, `dark` | `none` | Helle oder dunkle Überlagerung über dem Hintergrund. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | Stärke der hellen oder dunklen Überlagerung. |
| `padding` | `none`, `sm`, `md`, `lg`, `xl` | `md` | Innenabstände der Fläche. |
| `tone` | `default`, `muted`, `accent`, `contrast` | `default` | Hintergrundton: normal, dezent, akzentuiert oder kontrastreich. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Hero-Bereich](../hero/)
- [Raster](../grid/) und [Karte](../card/)
- [Landingpage-Blöcke](../landing-blocks/)
- [Schritte](../../blocks/steps/) für eine Abfolge innerhalb der Fläche
