---
description: "Auf einer langen Textseite Menü und Inhaltsverzeichnis ausblenden, damit der Text die volle Breite nutzen kann."
---

# Seite ohne Seitenspalten

Bei langen Dokumenten wie Bedingungen, Richtlinien oder Verträgen können Seitenspalten
stören. Diese Seite blendet Menü und Inhaltsverzeichnis aus und nutzt die volle Breite für den Text.

::::example {src="/de/demonstrator-results/regions-disabled/" label="Ergebnis"}
### page.json

:::code {src="../demonstrator-results/regions-disabled.page.json" lang=json highlight="6-9"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/regions-disabled.md" lang=markdown}
:::
::::

## Funktionsweise

1. `"enabled": false` blendet einen Bereich aus. Docara lässt dort keinen leeren
   Platz zurück.
2. `container.max` steuert die Breite der Textspalte auf der Skala des SIMAI Framework von 1 bis 8.
   Im Beispiel ergibt 7 eine breite Spalte.
3. Die Kopfzeile mit Name, Suche und Einstellungen bleibt sichtbar.

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `sidebar.enabled` | Linkes Menü |
| `outline.enabled` | Rechtes Inhaltsverzeichnis |
| `container.max` | Breite der Textspalte von 1 (schmal) bis 8 (volle Breite) |

## Siehe auch

- [Kopfzeile, Menü und Inhaltsverzeichnis](../regions-composed/)
- [Gemeinsame Abschnittseinstellungen mit Ausnahme für eine Seite](../inheritance/)
- [Layoutbereiche](/de/settings/layout-and-regions/)
