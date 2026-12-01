---
description: "Codeblöcke in Docara mit Sprache und Dateiname, Syntaxhervorhebung, Zeilennummern, Änderungen, Fokus, Terminalansicht, Kopieren und Zeilenumbruch."
---

# Code

In dreifache Backticks eingeschlossener Text erscheint in Docara als Codeblock, etwa HTML, PHP, JSON, Terminalbefehle, Konfiguration oder einfacher Text. Der Block führt den Code nicht aus. Er bewahrt Leerzeichen und Zeilenumbrüche, hebt die Syntax hervor und bietet eine Kopierfunktion.

## Beispiel

:::example {label="Codeblock"}
````markdown
```php {title="config/app.php"}
return [
    'name' => 'Docara',
];
```
````
:::

## Syntax

~~~markdown
```php {title="install.php" highlight=2 numbers}
<?php
echo 'Fertig';
```
~~~

- Die Sprache steht direkt nach den öffnenden Backticks. Sie bestimmt die Syntaxhervorhebung und erscheint in der Kopfzeile. Ohne Sprachangabe lautet die Beschriftung `Code`.
- Die Parameter stehen nach der Sprache in geschweiften Klammern. Ihre Reihenfolge ist beliebig. Ein Parameter ohne Wert, etwa `numbers`, aktiviert die betreffende Funktion.
- Zeilennummern beginnen bei eins. Ist eine Nummer größer als die Zeilenzahl oder steht ein Bereich in umgekehrter Reihenfolge, bricht der Build mit `MARKDOWN_CODE_RANGE_INVALID` ab.

Die Schreibweise ähnelt bekannten Werkzeugen. Wie bei MkDocs Material stehen die Optionen als Wörter hinter der Sprache, hier innerhalb geschweifter Klammern. Wie bei VitePress kennzeichnen Kommentare mit `[!code ++]` Änderungen. Die Kurzform `` ```js{1,4-6} `` hebt Zeilen hervor.

Der Block verwendet die Syntaxhervorhebung von SIMAI Framework (`sf-highlight`).

## Varianten

### Zeilen hervorheben und nummerieren

`highlight` hebt Zeilen hervor, `numbers` nummeriert sie. Die Zählung kann bei jeder Zahl beginnen, etwa bei der ursprünglichen Dateizeile mit `numbers=42`.

:::example {label="Hervorgehobene Zeilen mit Nummern"}
````markdown
```php {highlight="2-3" numbers}
$site = new Site('docs');
$site->theme('light');
$site->build();
echo 'Fertig';
```
````
:::

### Änderungen im Code

Kennzeichnen Sie hinzugefügte und entfernte Zeilen durch einen Kommentar am Zeilenende in der jeweiligen Sprache: `// [!code ++]`, `# [!code --]` oder `<!-- [!code ++] -->`. Docara blendet die Markierung im angezeigten Code aus.

| Markierung | Bedeutung |
| --- | --- |
| `[!code ++]` | Hinzugefügte Zeile |
| `[!code --]` | Entfernte Zeile |
| `[!code focus]` | Zeile im Fokus |
| `[!code highlight]` | Hervorgehobene Zeile |

:::example {label="Hinzugefügte und entfernte Zeile"}
````markdown
```js
const site = createSite();
site.build(); // [!code --]
await site.build(); // [!code ++]
```
````
:::

Um die Markierung selbst zu zeigen, verwenden Sie zwei Ausrufezeichen: `[!!code ++]` erscheint als `[!code ++]`. In `markdown`-Blöcken bleiben die Markierungen unverändert, damit Markup-Beispiele vollständig sichtbar sind.

### Fokus

`focus` hebt ausgewählte Zeilen hervor und schwächt die übrigen ab. Sobald sich der Mauszeiger oder der Tastaturfokus im Block befindet, werden alle Zeilen wieder normal dargestellt.

:::example {label="Einzelne Zeile im Fokus"}
````markdown
```js {focus=2}
const site = createSite();
site.theme('dark');
site.build();
```
````
:::

### Terminal

`layout=terminal` gestaltet den Block als Terminalfenster. Eine mit `$ ` beginnende Zeile gilt als Befehl. Das `$` erscheint separat und wird nicht kopiert. Alle anderen Zeilen gelten als Befehlsausgabe.

:::example {label="Befehle und Ausgabe im Terminal"}
````markdown
```bash {layout=terminal}
$ composer require simai/docara
Using version ^3.9 for simai/docara
$ php vendor/bin/docara build
Built 12 page(s) into build_local.
```
````
:::

## Zustände

### Lange Zeilen umbrechen

Lange Zeilen lassen sich zunächst innerhalb des Blocks horizontal scrollen. Mit „Lange Zeilen umbrechen“ wechseln Sie zum visuellen Umbruch. Quelltext, Einrückung und kopierter Text bleiben unverändert. Die Auswahl wird im Browser gespeichert und gilt für alle Codeblöcke auf der Seite.

Für die Website, einen Abschnitt oder eine Seite können Sie die Schaltfläche mit `code.wrap` deaktivieren:

```json
{
  "code": {
    "wrap": false
  }
}
```

### Kopieren

„Kopieren“ übernimmt nur den benötigten Code:

- ohne Zeilennummern, Plus- und Minuszeichen oder Markierungen wie `[!code …]`,
- ohne entfernte Zeilen, sodass der Code nach der Änderung kopiert wird,
- im Terminal ausschließlich die Befehle, ohne `$` und ohne Ausgabe.

## Barrierefreiheit

- Über Tab erreichen Sie die Schaltflächen für Kopieren und Zeilenumbruch. Der Tastaturfokus hat eine sichtbare Umrandung.
- Hinzugefügte Zeilen tragen ein Pluszeichen und einen grünen Hintergrund, entfernte ein Minuszeichen und einen roten Hintergrund. Screenreader sagen „hinzugefügt“ bzw. „entfernt“ an. Die Ansagen lassen sich in `lang.json` über `code.added` und `code.removed` anpassen.
- Zeigen Sie in Beispielen keine Kennwörter, Tokens oder andere Geheimnisse. Soll der Leser den Code ausführen, erläutern Sie die benötigte Umgebung und das erwartete Ergebnis.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `title` | Zeichenkette | — | Beschriftung über dem Code, etwa der Dateiname. Ohne Beschriftung erscheint die Sprache. |
| `highlight` | Zeichenkette | — | Hervorzuhebende Zeilen als kommagetrennte Nummern und Bereiche, etwa `1,4-6`. |
| `numbers` | Zeichenkette | `false` | Zeilennummern anzeigen. Geben Sie `true` oder die Nummer der ersten Zeile an. |
| `focus` | Zeichenkette | — | Zeilen im Fokus. Die übrigen erscheinen abgeschwächt. Die Syntax entspricht `highlight`. |
| `layout` | `default`, `terminal` | `default` | `terminal` zeigt ein Terminalfenster mit dem Prompt `$` vor jedem Befehl. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Code aus einer Datei](../code-from-file/) für Ausschnitte aus Projektdateien mit denselben Optionen
- [Code in Markdown](/de/authoring/markdown/#code)
- [Interaktives Beispiel](../../blocks/example/)
