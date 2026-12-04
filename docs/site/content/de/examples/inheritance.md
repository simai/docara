---
description: "Gemeinsame Werte in section.json festlegen und auf einer einzelnen Seite gezielt überschreiben."
---

# Gemeinsame Abschnittseinstellungen mit Ausnahme für eine Seite

Die API-Referenz erscheint in einer schmalen Spalte ohne Inhaltsverzeichnis. Eine einzelne
Seite enthält eine breite Tabelle. Sie vergrößert nur die Spaltenbreite
und übernimmt alle anderen Einstellungen vom Abschnitt.

::::example {src="/de/demonstrator-results/inheritance/page/" label="Ergebnis"}
### Section section.json

:::code {src="../demonstrator-results/inheritance/section.json" lang=json highlight="4-10"}
:::

### Page page.json

:::code {src="../demonstrator-results/inheritance/page.page.json" lang=json highlight="5-7"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/inheritance/page.md" lang=markdown}
:::
::::

## Funktionsweise

1. Die Datei `section.json` liegt im Abschnittsordner. Ihre Einstellungen gelten für alle
   Seiten dieses Ordners und seiner Unterordner.
2. Der Abschnitt setzt eine schmale Spalte (`container.max: 4`) und blendet das Inhaltsverzeichnis sowie
   die Links „Zurück“ und „Weiter“ aus.
3. Die gleichnamige `page.json` der Seite ändert nur die Breite.
   Inhaltsverzeichnis und Nachbarlinks bleiben wie im Abschnitt
   ausgeblendet.

Zuerst gilt die `docara.json` der Website. Dann folgen die `section.json` der Abschnitte von außen nach innen
und schließlich die `page.json` der Seite. Jede Datei überschreibt nur die Werte,
die sie tatsächlich enthält.

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `layout.container.max` | Breite der Textspalte von 1 bis 8 |
| `reading.toc` | Inhaltsverzeichnis der Seite |
| `reading.previous_next` | Links zu benachbarten Seiten am unteren Rand |
| `reading.breadcrumbs` | Navigationspfad über dem Titel |

## Siehe auch

- [Einstellungen auf drei Ebenen](../composition-inheritance/)
- [Website, Abschnitt und Seite](/de/settings/levels-and-inheritance/)
