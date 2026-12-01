---
description: "Gleichwertige Varianten auf Registerkarten verteilen, zwischen denen Leser mit Maus oder Tastatur wechseln können."
---

# Registerkarten

Registerkarten bündeln gleichwertige Varianten, etwa Befehle für unterschiedliche Betriebssysteme, Installationswege oder Beispiele in mehreren Programmiersprachen. Leser wechseln zwischen ihnen auf derselben Seite.

## Beispiel

:::example {label="Registerkarten"}
````markdown
:::tabs {sync=install default="Archiv"}
### Composer

```bash
composer create-project simai/docara my-docs
```

### Archiv

Laden Sie das Archiv herunter und entpacken Sie es in ein leeres Verzeichnis.

### Ergebnis

Die fertige Website liegt im Build-Verzeichnis.
:::
````
:::

## Syntax

```markdown
:::tabs
### Titel des ersten Tabs

Inhalt des ersten Tabs.

### Titel des zweiten Tabs

Inhalt des zweiten Tabs.
:::
```

- Jede Registerkarte beginnt mit einer `###`-Überschrift. Diese dient als Beschriftung. Verwenden Sie kurze Beschriftungen mit einem oder zwei Wörtern.
- Der Block benötigt mindestens zwei Registerkarten mit Inhalt. Zulässig ist normales Markdown mit Text, Listen, Links und Code.

Der Block verwendet die Smart-Registerkarten von SIMAI Framework (`sf-tabs` mit Unterstreichung). Jede Überschrift liefert eine Registerkarte und der Inhalt darunter den zugehörigen Bereich.

## Anfangs geöffnete Registerkarte

Standardmäßig öffnet sich die erste Registerkarte. Mit `default` wählen Sie eine andere. Geben Sie die Beschriftung oder ihren Namen an: die kleingeschriebene Beschriftung, bei der Leer- und Sonderzeichen durch Bindestriche ersetzt sind.

```markdown
:::tabs {default=linux}
### macOS

brew install docara

### Linux

apt install docara
:::
```

Fehlt die Registerkarte, bricht der Build mit `MARKDOWN_TABS_DEFAULT_NOT_FOUND` ab und listet die verfügbaren Namen auf.

## Verknüpfte Registerkarten

`sync` gibt dem Block einen Gruppennamen. Blöcke derselben Gruppe wechseln gemeinsam. Die Auswahl bleibt für weitere Seiten erhalten: Wer am Anfang der Anleitung Linux wählt, sieht auch später die Linux-Anweisungen.

```markdown
:::tabs {sync=os}
### macOS

brew install docara

### Linux

apt install docara
:::
```

- Der Name darf maximal 32 Zeichen umfassen. Zulässig sind lateinische Kleinbuchstaben, Ziffern und Bindestriche.
- Die Zuordnung erfolgt über Namen. Blöcke können unterschiedliche Registerkarten in anderer Reihenfolge enthalten. Registerkarten mit demselben Namen wechseln gemeinsam.
- Die Auswahl wird im Browser des Lesers gespeichert (`localStorage`). Fehlt eine gespeicherte Auswahl, gilt die Vorgabe aus dem Markup.

## Varianten

Die Registerkarten sind standardmäßig unterstrichen (`variant=underline`). `variant=pills` verwendet einen abgerundeten Umschalter von SIMAI Framework, etwa für die Auswahl von Live-Beispielen auf einer Start- oder Landingpage.

Eine Registerkarte kann Beispiele, Code, Bilder oder Hinweise enthalten. Öffnen Sie den äußeren Block mit `::::tabs` und schließen Sie ihn mit `::::`. So beendet das `:::` des inneren Blocks nur diesen Block. Ein Beispiel in einer ausgeblendeten Registerkarte lädt beim Öffnen.

::::tabs {variant=pills}
### Schaltfläche

:::example {label=Schaltfläche}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">Speichern</span></button>
```
:::

### Text

:::example {label=Text}
```markdown
**Fertig.** Website gebaut und geprüft.
```
:::
::::

Quelltext dieses Blocks:

~~~markdown
::::tabs {variant=pills}
### Schaltfläche

:::example {label=Schaltfläche}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">Speichern</span></button>
```
:::

### Text

:::example {label=Text}
```markdown
**Fertig.** Website gebaut und geprüft.
```
:::
::::
~~~

## Zustände

### Ausgewählte Registerkarte

Beim Laden ist die erste oder die über `default` gewählte Registerkarte aktiv. Verknüpfte Registerkarten übernehmen die gespeicherte Auswahl. Der aktive Inhalt ist bereits vor dem Laden der Skripte sichtbar. Platzieren Sie wichtige Inhalte zuerst.

## Barrierefreiheit

- Die Registerkarten bilden eine Gruppe mit der Rolle `tablist`. Tab setzt den Fokus auf die aktive Registerkarte. Die Pfeiltasten nach links und rechts wechseln zur Nachbarkarte, Pos1 und Ende zur ersten bzw. letzten.
- Jede Registerkarte ist ihrem Inhalt zugeordnet. Screenreader geben an, welche Registerkarte ausgewählt ist.
- Bei deaktiviertem JavaScript erscheinen alle Inhalte nacheinander mit der jeweiligen Registerkartenbeschriftung als Überschrift.
- Verteilen Sie aufeinanderfolgende Schritte nicht auf Registerkarten, da jeweils nur einer sichtbar wäre. Verwenden Sie für einen Ablauf den Block [Schritte](../steps/).

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `sync` | Zeichenkette | — | Gruppenname. Blöcke mit demselben Namen wechseln gemeinsam. Die Auswahl bleibt für weitere Seiten erhalten. |
| `default` | Zeichenkette | — | Anfangs geöffnete Registerkarte, angegeben als Beschriftung oder als Name in Kleinbuchstaben mit Bindestrichen statt Sonderzeichen. |
| `variant` | `underline`, `pills` | `underline` | Aussehen der Registerkarten: unterstrichene Tabs oder abgerundeter Umschalter. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Schritte](../steps/) für aufeinanderfolgende Aktionen
- [Code](../../code-and-data/code/) für Codeblöcke in Registerkarten
- [Interaktives Beispiel](../example/) für Ergebnis und Quellcode nebeneinander
