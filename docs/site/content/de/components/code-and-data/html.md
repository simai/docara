---
description: "Zeigen Sie vertrauenswürdiges HTML ohne Skriptausführung und ohne Zugriff auf die Dokumentationsseite in einem isolierten Frame."
---

# Isoliertes HTML

Der Block zeigt HTML in einem isolierten Frame. Das Markup hat keinen Zugriff auf die Dokumentationsseite und führt keine Skripte aus. Verwenden Sie ihn für Inhalte, die sich mit Markdown nicht ausdrücken lassen.

## Beispiel

:::example {label="Isoliertes HTML"}
````markdown
:::html
```html
<article>
  <h2>Eigenständiger Ausschnitt</h2>
  <p>Das Markup erscheint getrennt von der Oberfläche der Dokumentation.</p>
</article>
```
:::
````
:::

## Syntax

~~~markdown
:::html
```html
<p>Vertrauenswürdiges statisches Fragment.</p>
```
:::
~~~

- Der Block enthält genau einen Codeblock mit der Sprachangabe `html`. Fehlt er oder sind mehrere vorhanden, bricht der Build mit `MARKDOWN_HTML_FENCE_REQUIRED` ab.
- Website-Stylesheets wirken innerhalb des Frames nicht. Das Markup erscheint in seiner eigenen Gestaltung.

## Varianten

Der Block hat keine Gestaltungsparameter.

## Zustände

### Isolierung

Docara stellt das Markup in einem eigenen Dokument innerhalb eines `iframe` mit leerem `sandbox`-Attribut dar. Der Browser wendet alle Sandbox-Beschränkungen an:

- Skripte werden nicht ausgeführt, Formulare nicht abgeschickt.
- Das Markup kann weder auf die Dokumentationsseite noch auf deren Stylesheets oder Leserdaten zugreifen.
- Der Frame kann weder ein Fenster öffnen noch zu einer anderen Seite navigieren.

Der Frame lädt erst, wenn er in den sichtbaren Bereich kommt.

## Barrierefreiheit

- Der Frame verwendet auf russischen Seiten eine russische Beschriftung und in anderen Sprachen „HTML example“. Ist der Ausschnitt für das Verständnis wichtig, beschreiben Sie ihn im begleitenden Text.
- Im Frame gelten die üblichen HTML-Regeln. Geben Sie Überschriften, Alternativtexte und Feldbeschriftungen im Fragment selbst an.
- Verwenden Sie für Texte, Links, Bilder und Komponenten Markdown. Diese Inhalte sind für Suche, Inhaltsverzeichnis und Screenreader zugänglich.

## Parameter

<!-- docara:component-parameters:start -->

Keine Parameter.

<!-- docara:component-parameters:end -->

## Siehe auch

- [Eingebetteter Inhalt](../../images-and-files/embed/)
- [Interaktives Beispiel](../../blocks/example/)
- [Sicherheit](/de/reference/security-and-errors/)
