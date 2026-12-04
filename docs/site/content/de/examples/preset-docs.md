---
description: "Eine gewöhnliche Docara-Dokumentationsseite mit Menü und Inhaltsverzeichnis durch eine Zeile in page.json konfigurieren."
---

# Dokumentationsseite

Die Voreinstellung `docs` liefert eine gewöhnliche Dokumentationsseite mit Kopfzeile, Menü links und
Inhaltsverzeichnis rechts. Ohne andere
Einstellung gilt sie für jede Seite der Website.

::::example {src="/de/demonstrator-results/preset-docs/" label="Ergebnis"}
### page.json

:::code {src="../demonstrator-results/preset-docs.page.json" lang=json highlight="5"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/preset-docs.md" lang=markdown}
:::
::::

## Funktionsweise

1. `"preset": "docs"` bestimmt die Bereiche und deren Anordnung
   für die gesamte Seite.
2. `docs` ist der Standard und kann entfallen. Das Beispiel gibt den Wert ausdrücklich
   an, um die zuständige Stelle zu zeigen.
3. Der übrige Seiteninhalt besteht aus gewöhnlichem Markdown.

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `preset` | Seitenansicht: `docs` für Dokumentation, `landing` für eine Landingpage |

## Siehe auch

- [Produkt-Landingpage](../preset-landing/)
- [Kopfzeile, Menü und Inhaltsverzeichnis](../regions-composed/)
