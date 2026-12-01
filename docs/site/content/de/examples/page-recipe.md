---
description: "Eine Seite aus einer SIMAI-Framework-Vorlage bauen und vor der HTML-Ausgabe mit einer Einstellung die Kopfzeilenvariante wählen."
---

# Seite aus einer Vorlage mit wählbarer Kopfzeile

Die Seitenvorlage beschreibt den Aufbau. Eine Einstellung wählt die kompakte oder
die erweiterte Kopfzeile. Beide Seiten unten verwenden dieselben Vorlagendateien
und unterscheiden sich nur im Wert dieser Einstellung.

Diese Funktion eignet sich für programmatisch erzeugte Seiten. Reguläre
Dokumentationsseiten benötigen sie nicht.

## Kompakte Kopfzeile

::::example {src="/de/demonstrator-recipes/compact/" label="Ergebnis"}
### inputs-compact.de.json

:::code {src="../../../composition/inputs-compact.de.json" lang=json highlight="5-7"}
:::

### header-compact.de.json

:::code {src="../../../composition/header-compact.de.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## Erweiterte Kopfzeile

::::example {src="/de/demonstrator-recipes/expanded/" label="Ergebnis"}
### inputs-expanded.de.json

:::code {src="../../../composition/inputs-expanded.de.json" lang=json highlight="5-7"}
:::

### header-expanded.de.json

:::code {src="../../../composition/header-expanded.de.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## Funktionsweise

1. `recipe.json` ist die Vorlage. Der Wert `headerMode` wählt das Fragment
   für die Kopfzeile aus, der Wert `body` liefert den Text für den Hauptbereich.
2. Die Wertedatei setzt `headerMode` auf `compact` oder `expanded`. Alle anderen Bestandteile
   sind für beide Seiten gleich.
3. Die Kopfzeilen liegen in separaten Dateien. Die kompakte Fassung enthält nur
   den Titel. Die erweiterte nennt darüber Abschnitt und API-Version. Unter dem Titel fasst sie Anfrage,
   Frist und Ergebnisereignis zusammen.
4. Am Anfang der Markdown-Datei verweist
   `composition_recipe` auf die zugehörigen Dateien. SIMAI Framework setzt die Seite beim
   Build zusammen. Im Browser wird nichts nachberechnet.

:::code {src="../demonstrator-recipes/compact.md" lang=markdown highlight=4}
:::

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `headerMode` | Kopfzeilenvariante: `compact` oder `expanded` |
| `composition_recipe` | Dateisatz, aus dem die Vorlage die Seite erstellt |

## Siehe auch

- [Kopfzeile, Menü und Inhaltsverzeichnis](../regions-composed/)
- [Dokumentationsseite](../preset-docs/)
