---
description: "Tasten und Tastenkombinationen in Anleitungen so kennzeichnen, dass sie sich von Text und Code unterscheiden."
---

# Tastatureingabe

Die Komponente kennzeichnet eine Taste innerhalb einer Anleitung und hebt sie von Text und Code ab.

## Beispiel

:::example {label="Taste"}
```markdown
Drücken Sie :kbd[Esc], um das Fenster zu schließen.
```
:::

## Syntax

```markdown
:kbd[Ctrl]
```

- Schreiben Sie die Beschriftung der Taste als einfachen Text in eckige Klammern. HTML wird nicht interpretiert. Die Zeichen `<` und `>` erscheinen unverändert.
- Eine leere Taste `:kbd[]` führt zum Build-Fehler `CONTENT_COMPONENT_SLOT_REQUIRED`.

## Varianten

### Tastenkombinationen

Schreiben Sie jede Taste einzeln und dazwischen ein `+` als normalen Text. Mit `+` verbundene Tasten bilden eine Framework-Tastenkombination. In der Darstellung stehen sie nebeneinander ohne `+`. Mit Wörtern wie „danach“ getrennte Tasten bleiben einzeln und werden nacheinander gedrückt.

:::example {label="Tastenkombination"}
```markdown
Öffnen Sie die Suche mit :kbd[⌘] + :kbd[K], drücken Sie anschließend :kbd[Enter].
```
:::

## Barrierefreiheit

- Jede Taste erscheint als `<kbd class="sf-kbd">` von SIMAI Framework. Tasten mit einem einzelnen Zeichen (`⌘`, `K`) sind quadratisch. Eine Kombination erhält ein äußeres `<kbd class="sf-kbd--group">` mit den einzelnen Tasten darin. Das `+` bleibt als `.sf-kbd-join` im Markup. Screenreader erkennen die Gruppe als Tastatureingabe.
- Verwenden Sie die Beschriftung der Tastatur, etwa `Esc`, `Enter` oder `⌘`.
- Menübefehle, Dateinamen und Code gehören in normalen Text oder in Backticks.

## Parameter

<!-- docara:component-parameters:start -->

Keine Parameter.

<!-- docara:component-parameters:end -->

Parameter wie in `:kbd[Esc]{size=1}` führen zum Build-Fehler `CONTENT_COMPONENT_PROP_UNKNOWN`.

## Siehe auch

- [Badge](../badge/)
- [Code](../../code-and-data/code/)
