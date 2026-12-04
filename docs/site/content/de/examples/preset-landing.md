---
description: "Eine Produkt-Landingpage ohne Dokumentationsmenü mit der Voreinstellung landing, einem Einstiegsbereich, Karten und einer Aktionsschaltfläche erstellen."
---

# Produkt-Landingpage

Auf der Produktstartseite stehen ein großer Einstiegsbereich, Vorteilskarten und
eine Aktionsschaltfläche. Menü und Inhaltsverzeichnis entfallen. Docara
baut die Seite aus demselben Markdown wie die Dokumentation.

::::example {src="/de/demonstrator-results/preset-landing/" label="Ergebnis"}
### page.json

:::code {src="../demonstrator-results/preset-landing.page.json" lang=json highlight="5"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown}
:::
::::

## Funktionsweise

1. `"preset": "landing"` blendet Menü und Inhaltsverzeichnis aus und gibt der Seite die volle
   Breite.
2. `:::hero` enthält den ersten sichtbaren Bereich mit Titel, kurzem Text und Hauptaktion.
3. `:::features` wandelt eine Liste in Karten um. `:::cta` macht aus einem Link eine Schaltfläche.
4. Die Suche ist auf dieser Landingpage ausgeschaltet, weil sie hier nicht benötigt wird.

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown lines="5-12"}
:::

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `preset` | Seitenansicht: `landing` oder `docs` |
| `layout.container.max` | Inhaltsbreite von 1 bis 8 |
| `search.enabled` | Suche in der Kopfzeile |
| `search.indexed` | Legt fest, ob die Seite in Suchergebnissen erscheint |

## Siehe auch

- [Hero](/de/components/layout/hero/)
- [Landingpage-Blöcke](/de/components/layout/landing-blocks/)
- [Dokumentationsseite](../preset-docs/)
