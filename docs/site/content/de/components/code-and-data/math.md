---
description: "TeX-Formeln im Text oder als eigenen Block mit einer Beschriftung für Screenreader darstellen."
---

# Mathematische Formel

Der Block zeigt eine in TeX geschriebene Formel. Er eignet sich für kurze Ausdrücke und eigenständige Formeln. Teilen Sie lange Herleitungen in mehrere Blöcke mit Erläuterungen dazwischen auf.

## Beispiel

:::example {label="Formel"}
```markdown
:::math {label="Satz des Pythagoras"}
a^2 + b^2 = c^2
:::
```
:::

## Syntax

```markdown
:::math {label="Kreisfläche"}
S = \pi r^2
:::
```

- Der Block enthält nur die TeX-Formel ohne umschließende `$`-Zeichen.
- Ein leerer Block führt zum Build-Fehler `MARKDOWN_MATH_SOURCE_REQUIRED`.

Der Build parst TeX nicht, sondern speichert den Quelltext in der Seite. Im Browser rendert KaTeX die Formel. Docara liefert die Bibliothek mit und bindet sie nur auf Seiten mit Formeln ein. Netzwerkzugriff ist dafür nicht erforderlich.

## Varianten

### Darstellung

`display=block` zeigt die Formel in einer eigenen Zeile, `display=inline` kompakt im Text.

:::example {label="Formeln im Text und als Block"}
```markdown
:::math {display=inline label="Satz des Pythagoras"}
a^2 + b^2 = c^2
:::

:::math {display=block label="Integral von null bis unendlich"}
\int_0^\infty e^{-x}\,dx = 1
:::
```
:::

## Zustände

### Ohne JavaScript

Bei deaktiviertem JavaScript erscheint der TeX-Quelltext in nichtproportionaler Schrift.

## Barrierefreiheit

- Die Formel hat die Rolle `math` und erhält ihre Beschriftung aus `label`. Screenreader lesen diese vor.
- Beschreiben Sie die Bedeutung des Ausdrucks, etwa „Satz des Pythagoras“, statt die mathematischen Zeichen einzeln vorzulesen.
- Ohne `label` verwendet Docara auf russischen Seiten eine russische Standardbeschriftung, in anderen Sprachen „Mathematical formula“. Geben Sie jeder Formel eine aussagekräftige Beschriftung.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `display` | `inline`, `block` | `block` | `block` zeigt die Formel in einer eigenen Zeile, `inline` innerhalb des Texts. |
| `label` | Zeichenkette | `Mathematical formula` | Beschreibung der Formel für Screenreader. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Diagramm](../diagram/)
- [Code](../code/)
