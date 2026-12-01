---
description: "Rückverweise zeigen Seiten desselben Builds, die auf die aktuelle Seite verweisen. Die Liste entsteht automatisch aus internen Links."
---

# Rückverweise

Rückverweise zeigen, welche Seiten desselben Builds auf die aktuelle Seite verweisen. Die Liste entsteht automatisch aus internen Links. Setzen Sie den Block ans Ende des Artikels, nach dem Haupttext.

## Beispiel

:::example {label="Rückverweise"}
```markdown
:::backlinks
:::
```
:::

## Syntax

```markdown
:::backlinks {limit=10}
:::
```

- Lassen Sie den Block leer. Der Build ermittelt den Inhalt.
- Es zählen ausschließlich interne Links von Seiten desselben Builds. Externe Links und Menülinks bleiben unberücksichtigt.

## Varianten

### Länge der Liste

`limit` begrenzt die Anzahl der Links auf einen Wert von `1` bis `50`. Bei mehr eingehenden Links erscheinen die ersten in einer festen Reihenfolge. So bleibt die Liste über mehrere Builds hinweg stabil.

:::example {label="Höchstens zwei Links"}
```markdown
:::backlinks {limit=2}
:::
```
:::

## Zustände

### Keine Rückverweise

Wenn noch keine Seite hierher verlinkt, zeigt der Block eine kurze Meldung an.

## Barrierefreiheit

- Der Block besteht aus einem Abschnitt mit der Überschrift „Verweise auf diese Seite“ und einer normalen Linkliste. Screenreader können den Abschnitt über die Überschrift ansteuern.
- Als Linktext dient der Titel der Zielseite.
- Der Block ergänzt die Artikelnavigation. Verlinken Sie wichtige Ziele auch im Text oder unter „Siehe auch“.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `limit` | ganze Zahl | `5` | Höchstzahl der angezeigten Rückverweise. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Links und Bilder](/de/authoring/markdown/#links-und-bilder)
- [Menüs und Abschnitte](/de/authoring/navigation/)
