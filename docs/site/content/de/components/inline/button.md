---
description: "Wichtige Links zu Seiten und Dateien als Schaltfläche gestalten und Darstellung, Farbe, Größe und Symbol festlegen."
---

# Link-Schaltfläche

Die Komponente hebt wichtige Links hervor, etwa den nächsten Schritt, eine Seite oder eine Datei. Der als Schaltfläche gestaltete Link funktioniert auch ohne Skripte.

## Beispiel

:::example {label="Schaltfläche-Link"}
```markdown
:button[Komponenten ansehen]{href=../../ variant=outline scheme=on-surface icon=arrow_forward}
```
:::

## Syntax

```markdown
:button[Aussagekräftige Aktion]{href=/de/start/}
```

- Der Text steht in eckigen Klammern, die Parameter in geschweiften Klammern. `href` ist erforderlich. Ohne Zieladresse bricht der Build ab.
- Die Zieladresse ist ein Website-Pfad, ein Anker oder eine `https://`-Adresse. Unsichere Adressen weist der Build zurück.

Die Komponente verwendet die Schaltfläche von SIMAI Framework (`sf-button`).

## Varianten

### Darstellung

`variant` steuert die optische Gewichtung von der gefüllten Hauptaktion bis zur Darstellung als Textlink.

:::example {label="Darstellung der Schaltfläche"}
```markdown
:button[Mit Hintergrund]{href=../../../ variant=default}
:button[Dezenter Hintergrund]{href=../../../ variant=tonal}
:button[Rahmen]{href=../../ variant=outline}
:button[Wie ein Textlink]{href=../../../ variant=link}
```
:::

### Farbe

`scheme` wählt die Primärfarbe, eine Akzentfarbe oder die Textfarbe der Seite.

:::example {label="Farbe der Schaltfläche"}
```markdown
:button[Primär]{href=../../../ scheme=primary}
:button[Akzentfarbe]{href=../../../ scheme=secondary}
:button[Textfarbe]{href=../../../ variant=outline scheme=on-surface}
```
:::

### Größe und Symbol

`size` wählt die Größenstufe. Mit `icon` ergänzen Sie ein Material Symbol anhand seines Namens.

:::example {label="Größen und Symbol"}
```markdown
:button[Kompakt]{href=../../../ size=1/2}
:button[Normal]{href=../../../ size=1 icon=arrow_forward}
:button[Groß]{href=../../../ size=2}
```
:::

## Barrierefreiheit

- Die Schaltfläche ist ein Link (`<a>`). Tab setzt den Fokus darauf, Enter öffnet das Ziel.
- Der Text liefert den zugänglichen Namen. Benennen Sie die Aktion, etwa „Archiv herunterladen“. Das dekorative Symbol wird nicht vorgelesen.
- Heben Sie pro Ansicht eine Hauptaktion durch Füllfarbe hervor. Verwenden Sie für weitere Aktionen Rahmen oder Textlinks.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `href` (erforderlich) | Zeichenkette | — | Ziel der Schaltfläche: Website-Pfad, Anker oder `https://`-Adresse. |
| `variant` | `default`, `tonal`, `outline`, `link` | `default` | Darstellung: `default` mit Füllfarbe, `tonal` mit dezentem Hintergrund, `outline` mit Rahmen, `link` als Textlink. Der alte Name `type` wird mit einer Warnung akzeptiert. |
| `scheme` | `primary`, `secondary`, `on-surface` | `primary` | Primärfarbe, Akzentfarbe oder Textfarbe der Seite. |
| `size` | `1/2`, `1`, `2` | `1` | Größenstufe der Schaltfläche. |
| `icon` | Zeichenkette | — | Name eines Material Symbols hinter dem Schaltflächentext. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Badge](../badge/) für eine statische Kennzeichnung
- [Komponenten von SIMAI Framework ui.*](../../simai-framework/smart-ui/) zur Schaltfläche `ui.button`
- [Links und Bilder](/de/authoring/markdown/#links-und-bilder)
