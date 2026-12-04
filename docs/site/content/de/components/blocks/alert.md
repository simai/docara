---
description: "Heben Sie Tipps, Warnungen und Fehlermeldungen so hervor, dass sie beim Lesen auffallen."
---

# Hinweis

Ein Hinweis hebt einen Tipp, ein Ergebnis, eine Warnung oder einen Fehler im Fließtext hervor.

## Beispiel

:::example {label="Hinweis"}
```markdown
:::alert {type=info}
#### Gut zu wissen

Fahren Sie wie gewohnt fort.
:::
```
:::

## Syntax

```markdown
:::alert {type=warning}
#### Kurze Überschrift zur Situation

Was ist passiert und wie geht es weiter?.
:::
```

- Die erste Zeile ist eine Überschrift der Ebene `##` bis `#####`. Sie beschreibt die Situation in wenigen Worten.
- Darauf folgt eine Erläuterung oder die nächste Aktion. Fehlt die Erläuterung, bricht der Build ab.
- Die Überschrift ist optional. Für eine seitenweite Ankündigung genügt eine kurze Mitteilung von ein bis zwei Zeilen.

Die Komponente verwendet den Hinweis von SIMAI Framework (`sf-alert`).

## Varianten

### Typ

`type` legt die Bedeutung der Meldung fest. Daraus ergeben sich Farbe und Symbol.

:::example {label="Hinweistypen"}
```markdown
:::alert {type=clear}
#### Zur Information

Diese Meldung erfordert keine Aktion.
:::

:::alert {type=info}
#### Gut zu wissen

Fahren Sie wie gewohnt fort.
:::

:::alert {type=success}
#### Fertig

Der Build hat die Prüfung bestanden.
:::

:::alert {type=warning}
#### Bitte beachten

Prüfen Sie vor der Veröffentlichung die Parameter.
:::

:::alert {type=danger}
#### Korrektur erforderlich

Die Konfiguration hat die Prüfung nicht bestanden.
:::
```
:::

### Ohne Überschrift

Eine seitenweite Ankündigung zur Dokumentationsversion, zur Gültigkeitsdauer oder zu einer wichtigen Änderung steht ohne Überschrift am Seitenanfang.

:::example {label="Hinweis ohne Überschrift"}
```markdown
:::alert {type=warning variant=flat}
Diese Version erhält keine Sicherheitsupdates mehr.
:::
```
:::

Früher gab es dafür den eigenen Block `:::banner`. Er wird weiterhin wie bisher gerendert. `docara validate page` empfiehlt jedoch einen Hinweis ohne Überschrift (`MARKDOWN_PARAMETER_DEPRECATED`).

### Darstellung

`variant` steuert die optische Gewichtung. Die Bedeutung bleibt gleich.

:::example {label="Darstellung des Hinweises"}
```markdown
:::alert {type=info variant=default}
#### Mit Hintergrund

Für die meisten Hinweise geeignet.
:::

:::alert {type=info variant=flat}
#### Ohne Schatten

Für eine zurückhaltende Mitteilung.
:::

:::alert {type=info variant=outlined}
#### Mit Rahmen

Für zurückhaltende Hervorhebungen.
:::
```
:::

## Barrierefreiheit

- Ein Hinweis ist ein `status`-Bereich, dessen Name aus der Überschrift stammt. Screenreader kündigen ihn als eigenen Block an. Ein Hinweis vom Typ `danger` ohne Überschrift erhält die Rolle `alert` und wird sofort angekündigt.
- Neben der Farbe vermitteln Symbol und Überschrift die Bedeutung. Benennen Sie die Situation ausdrücklich, etwa mit „Bitte beachten“ oder „Korrektur erforderlich“.
- Vermeiden Sie mehrere Hinweise hintereinander. Sonst verlieren sie ihre Wirkung.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `type` | `clear`, `info`, `success`, `warning`, `danger` | `info` | Bedeutung der Meldung: `clear` neutral, `info` Information, `success` Erfolg, `warning` Warnung, `danger` Gefahr oder Fehler. |
| `variant` | `default`, `flat`, `outlined` | `default` | Darstellung: `default` mit Hintergrund, `flat` ohne Schatten, `outlined` mit Rahmen. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Ausklappbarer Abschnitt](../details/) für ergänzende Informationen
- [Komponenten von SIMAI Framework ui.*](../../simai-framework/smart-ui/) zum Hinweis `ui.alert`
