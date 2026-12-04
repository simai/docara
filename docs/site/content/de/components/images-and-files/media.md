---
description: "Eine kurze Erläuterung neben einem Bild platzieren und auf dem Smartphone in einer Spalte anzeigen."
---

# Text mit Bild

Der Block kombiniert eine kurze Erläuterung mit einem Bild. Auf breiten Bildschirmen stehen sie in zwei Spalten, auf dem Smartphone folgen sie in Lesereihenfolge untereinander.

## Beispiel

:::example {label="Text mit Bild"}
```markdown
:::media
## Text links

Das Bild ergänzt den Text und rückt auf schmalen Bildschirmen darunter.

![Schema: Quelldateien, Komponenten und fertige Seite](../../../assets/media-flow.webp)
:::
```
:::

## Syntax

```markdown
:::media
## Aussagekräftige Überschrift

Kurze Erläuterung zum Zusammenhang zwischen Bild und Text.

![Bildbeschreibung](../../../assets/scheme.webp)
:::
```

- Schreiben Sie Text und darunter ein Bild in einem eigenen Absatz. Fehlt Bild oder Text, bricht der Build mit `MARKDOWN_MEDIA_CONTENT_REQUIRED` ab.
- Bei mehreren Bildern belegt das erste die Bildspalte. Weitere bleiben im Text. Verwenden Sie für mehrere Bilder [Abbildungen](../figure/).

## Varianten

### Position

`side` legt die Bildseite auf breiten Bildschirmen fest. Die Reihenfolge im Markdown bleibt gleich.

:::example {label="Bild links"}
```markdown
:::media {side=left}
## Bild links

Die gespiegelte Variante behält die Reihenfolge im ursprünglichen Markdown bei.

![Seitenkomponenten rund um das Logo Docara](../../../assets/media-components.webp)
:::
```
:::

### Seitenverhältnis

`ratio` legt das Seitenverhältnis fest. So bleibt das Layout beim Laden stabil.

:::example {label="Quadratisches Bild"}
```markdown
:::media {ratio=1/1}
## Quadrat

Für Logos und Porträts geeignet.

![Seitenkomponenten rund um das Logo Docara](../../../assets/media-components.webp)
:::
```
:::

## Barrierefreiheit

- Unabhängig von der Bildposition wird zuerst der Text und dann das Bild gelesen.
- Beschreiben Sie den Bildinhalt, etwa „Docara-Seite auf breitem und schmalem Bildschirm“.
- Das Bild lädt beim Scrollen und verzögert den Seitenaufruf nicht.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `side` | `left`, `right` | `right` | Seite, auf der das Bild erscheint. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | Seitenverhältnis des Bildes. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Abbildung](../figure/)
- [Landingpage-Blöcke](../../layout/landing-blocks/)
- [Hero-Bereich](../../layout/hero/)
