---
description: "Eine Abbildung mit Alternativtext, sichtbarer Bildunterschrift und festem Seitenverhältnis einfügen."
---

# Abbildung

Der Block zeigt ein Bild mit Beschriftung und festem Seitenverhältnis. Er eignet sich für Bilder, die den Text erklären und eine Bildunterschrift oder einen gleichmäßigen Rahmen benötigen.

## Beispiel

:::example {label="Abbildung"}
```markdown
:::figure {ratio=16/9 fit=cover}
![Projektübersicht mit Diagramm und Karte](../../../assets/figure-scene.webp)

Die breite Abbildung füllt den Bereich im Format 16:9 aus.
:::
```
:::

## Syntax

```markdown
:::figure {ratio=4/3}
![Bildbeschreibung](../../../assets/scheme.webp)

Bildunterschrift.
:::
```

- Die erste Zeile enthält ein Markdown-Bild. Ohne Bild bricht der Build ab.
- Die Zeile nach dem Bild wird zur optionalen Bildunterschrift.
- Pro Block ist ein Bild vorgesehen.

## Varianten

### Seitenverhältnis

`ratio` legt das Seitenverhältnis des Rahmens fest, ohne das Bild zu verzerren. Standardmäßig behält das Bild sein eigenes Seitenverhältnis.

:::example {label="Quadrat und Panorama"}
```markdown
:::figure {ratio=1/1 fit=contain}
![Docara-Logo](../../../assets/docara-mark.svg)

Quadratischer Rahmen.
:::

:::figure {ratio=21/9 fit=cover}
![Projektübersicht mit Diagramm und Karte](../../../assets/figure-scene.webp)

Panorama 21:9.
:::
```
:::

### Rahmen ausfüllen

`fit=cover` füllt den Rahmen und schneidet die Ränder ab. Das eignet sich für Fotos und Szenen. `fit=contain` zeigt das gesamte Bild und eignet sich für Logos und Diagramme.

:::example {label="Zuschneiden oder vollständig anzeigen"}
```markdown
:::figure {ratio=16/9 fit=cover}
![Smartphone mit Dokumentationsseite](../../../assets/figure-tall.webp)

`cover` beschneidet die hohe Aufnahme oben und unten.
:::

:::figure {ratio=16/9 fit=contain}
![Smartphone mit Dokumentationsseite](../../../assets/figure-tall.webp)

`contain` zeigt dieselbe Aufnahme vollständig an.
:::
```
:::

## Barrierefreiheit

- Der Text in eckigen Klammern ist der Alternativtext (`alt`) für Screenreader. Beschreiben Sie die Aussage, etwa „Build-Ablauf: Markdown → HTML“.
- Bei leerem Alternativtext (`![](…)`) gilt das Bild als dekorativ. Screenreader überspringen es. Verwenden Sie dies nur, wenn das Bild keine zusätzliche Information vermittelt.
- Die Bildunterschrift ist für alle sichtbar. Ergänzen Sie bei informativen Bildern außerdem einen Alternativtext.
- Das Bild lädt erst, wenn der Leser sich ihm nähert. Der Seitenaufruf wird dadurch nicht verzögert.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `auto` | Seitenverhältnis des Bildrahmens. |
| `fit` | `cover`, `contain` | `cover` | `cover` füllt den Rahmen und beschneidet die Ränder. `contain` zeigt das gesamte Bild. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Text mit Bild](../media/) für eine Abbildung neben dem Text
- [Links und Bilder](/de/authoring/markdown/#links-und-bilder) für ein gewöhnliches Bild im Text
- [Hero-Bereich](../../layout/hero/)
