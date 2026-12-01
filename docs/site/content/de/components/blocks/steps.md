---
description: "Anleitungsschritte als nummerierte Liste oder als Zeitleiste mit aktuellem Prozessstand darstellen."
---

# Schritte

Schritte zeigen eine kurze Folge von Aktionen in ihrer Ausführungsreihenfolge. Eine Zeitleiste kann erledigte, aktuelle und kommende Schritte unterscheiden. Für Anleitungen ohne Status genügt eine einfache Liste.

Verwenden Sie Schritte für Abläufe mit fester Reihenfolge. Für Abschnittsseiten oder Aufgaben ohne vorgegebene Reihenfolge verwenden Sie eine normale Liste oder eine [Definitionsliste](/de/authoring/markdown/#checklisten-und-definitionen) mit dem Link als Begriff und der Beschreibung darunter.

## Beispiel

:::example {label="Schritte"}
```markdown
:::steps {current=2}
1. Projekt anlegen.
2. Seiten hinzufügen.
3. Website veröffentlichen.
:::
```
:::

## Syntax

```markdown
:::steps
1. Erste Aktion.
2. Nächste Aktion.
3. Letzte Aktion.
:::
```

- Der Block enthält genau eine nummerierte Liste. Eine fehlende Liste oder ein anderer Listentyp führt zum Abbruch des Builds.
- Formulieren Sie die Schritte kurz und einheitlich, etwa „Projekt erstellen“ und „Seiten hinzufügen“. Formatieren Sie eine Überschrift innerhalb eines Schritts **fett**. Eine `###`-Überschrift ist dafür ungeeignet.
- Um die Schritte vom Fließtext abzuheben, können Sie sie in einer [gestalteten Fläche](../../layout/surface/) platzieren.

## Varianten

### Darstellung

`layout=timeline` stellt die Schritte an einer vertikalen Linie mit Statusmarkierungen dar. `layout=list` erzeugt eine kompakte nummerierte Liste ohne Markierungen.

:::example {label="Liste ohne Statusmarkierungen"}
```markdown
:::steps {layout=list}
1. Bereiten Sie die Markdown-Dateien vor.
2. Prüfen Sie JSON.
3. Bauen Sie die statische Website.
:::
```
:::

## Zustände

### Aktueller Schritt

`current` gibt die bei `1` beginnende Nummer des aktuellen Schritts an. Vorherige Schritte erhalten ein Häkchen für „erledigt“, spätere gelten als ausstehend. Setzen Sie den Parameter nur, wenn der Leser sich tatsächlich im Ablauf befindet. Ohne `current` tragen alle Schritte lediglich ihre Nummer.

:::example {label="Schritt drei ist aktuell"}
```markdown
:::steps {current=3}
1. Struktur erstellt.
2. Seiten hinzugefügt.
3. Ergebnis prüfen.
:::
```
:::

## Barrierefreiheit

- Die Schritte bilden eine gewöhnliche nummerierte Liste. Screenreader lesen Nummer und Text jedes Schritts vor.
- Ist `current` gesetzt, kennzeichnet `aria-current="step"` den aktuellen Schritt für Screenreader. Das Häkchen für erledigte Schritte ist nur sichtbar. Ist dieser Status wichtig, nennen Sie ihn auch im Text.
- Nummer und Text stehen in getrennten Spalten, damit sie sich bei großer Schrift nicht überlagern.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `layout` | `timeline`, `list` | `timeline` | `timeline` zeigt Schritte entlang einer Linie mit Status, `list` eine einfache nummerierte Liste. Der alte Name `view` wird mit einer Warnung akzeptiert. |
| `current` | ganze Zahl | — | Nummer des aktuellen Schritts. Vorherige Schritte gelten als erledigt. Ohne Angabe wird kein Schritt hervorgehoben. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Registerkarten](../tabs/) für gleichwertige Varianten
- [Listen und Zitate](/de/authoring/markdown/#listen-und-zitate)
- [Ausklappbarer Abschnitt](../details/)
