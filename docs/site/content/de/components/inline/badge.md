---
description: "Status, Version oder Kategorie im Text kennzeichnen und Darstellung, Farbe und Größe des Badges anpassen."
---

# Badge

Ein Badge kennzeichnet im Text einen Status, eine Version oder eine Kategorie. Verwenden Sie es für ein oder zwei Wörter, die beim Lesen sofort auffallen sollen.

## Beispiel

:::example {label="Badge"}
```markdown
Die Komponente ist einsatzbereit :badge[Neu]{variant=tonal scheme=primary size=1}
```
:::

## Syntax

```markdown
:badge[Beschriftung]{scheme=success}
```

- Die Beschriftung steht in eckigen Klammern, optionale Parameter in geschweiften Klammern.
- Badges lassen sich in Absätzen, Listeneinträgen, Tabellenzellen und Überschriften verwenden.
- Ein Absatz, der nur Badges enthält, wird zu einer Reihe von Kennzeichnungen. Bei Bedarf brechen sie mit gleichmäßigem Abstand um.

Die Komponente verwendet das Badge von SIMAI Framework (`sf-badge`).

## Varianten

### Darstellung

`variant` bestimmt, wie stark sich das Badge abhebt.

:::example {label="Darstellung des Badges"}
```markdown
:badge[Mit Hintergrund]{variant=main size=1}
:badge[Dezenter Hintergrund]{variant=tonal size=1}
:badge[Rahmen]{variant=outline size=1}
```
:::

### Farbe

`scheme` wählt eine Farbe aus der Palette von SIMAI Framework: Primär-, Akzent-, Neutral- oder Statusfarbe.

:::example {label="Badge-Farben"}
```markdown
:badge[Primär]{scheme=primary size=1}
:badge[Sekundär]{scheme=secondary size=1}
:badge[Tertiär]{scheme=tertiary size=1}
:badge[Neutral]{scheme=neutral size=1}
:badge[Information]{scheme=info size=1}
:badge[Erfolg]{scheme=success size=1}
:badge[Warnung]{scheme=warning size=1}
:badge[Fehler]{scheme=danger size=1}
:badge[Auf der Oberfläche]{variant=main scheme=on-surface size=1}
```
:::

### Größe

`size` wählt eine Stufe der Größenskala von SIMAI Framework. Die kleine Standardgröße fügt sich in den Fließtext ein.

:::example {label="Badge-Größen"}
```markdown
:badge[1/3]{size=1/3}
:badge[1/2]{size=1/2}
:badge[1]{size=1}
```
:::

### Name und Wert

`value` ergänzt die Beschriftung um einen zweiten Text. So entsteht das Paar „Name │ Wert“, etwa für Paketname und Version. Ein dünner senkrechter Strich in Texthöhe trennt beide Teile. Innerhalb des Badges gibt es keinen Zeilenumbruch. Ein langer Name endet mit Auslassungspunkten, der Wert bleibt vollständig sichtbar. Ohne `value` erscheint das gewöhnliche Badge.

:::example {label="Badge mit Name und Wert"}
```markdown
:badge[@simai-studio/view]{value=1.19.1 variant=outline scheme=neutral size=1}
:badge[docara]{value=3.20.0 variant=outline scheme=primary size=1}
:badge[Build-Status]{value=Fertig scheme=success size=1}
```
:::

Setzen Sie Werte mit Leerzeichen in Anführungszeichen, etwa `value="1.19.1 beta"`. Ein leerer Wert führt zum Build-Fehler. Das Badge ist statisch und kopiert beim Anklicken nichts.

## Barrierefreiheit

- Ein Badge ist normaler Text und wird von Screenreadern mit dem umgebenden Satz vorgelesen. Verwenden Sie eine Beschriftung, die auch ohne Farbe verständlich bleibt.
- Ergänzen Sie Statusfarben durch Text, etwa „Fehler“ auf rotem Hintergrund.
- Badges sind nicht anklickbar. Für die Navigation verwenden Sie eine [Link-Schaltfläche](../button/).

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `variant` | `main`, `tonal`, `outline` | `tonal` | Darstellung: `main` mit kräftiger Füllfarbe, `tonal` mit dezentem Hintergrund, `outline` mit Rahmen. Der alte Name `type` wird mit einer Warnung akzeptiert. |
| `scheme` | `primary`, `secondary`, `tertiary`, `neutral`, `info`, `success`, `warning`, `danger`, `on-surface` | `primary` | Primär-, Akzent-, Neutral- oder Statusfarbe aus der Palette von SIMAI Framework. |
| `size` | `1/3`, `1/2`, `1` | `1/3` | Größenstufe des Badges. |
| `value` | Zeichenkette | — | Wert nach dem Namen, etwa eine Paketversion. Zwischen Name und Wert steht ein dünner Trennstrich. Ein leerer Wert ist unzulässig. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Link-Schaltfläche](../button/)
- [Symbol](../icon/)
- [Tastatureingabe](../kbd/)
