---
description: "Einen auffälligen Hinweis des SIMAI Framework direkt in Markdown mit ui.alert und seinen Parametern einfügen."
---

# Hinweis im Seitentext

Mitten im Seitentext erscheint ein hervorgehobener Hinweis. Hier warnt er davor, dass im
Testmodus kein Geld abgebucht wird. Sie definieren ihn direkt in Markdown.

::::example {src="/de/demonstrator-results/smart-alert/" label="Ergebnis"}
### Markdown der Seite

:::code {src="../demonstrator-results/smart-alert.md" lang=markdown highlight="10-12"}
:::
::::

## Funktionsweise

1. `:::ui.alert` ruft die Hinweiskomponente des SIMAI Framework auf.
2. Die nächste Zeile enthält die Parameter als JSON. Docara prüft sie beim Build.
   Unbekannte Parameter und unzulässige Werte stoppen den Build.
3. Der Hinweis verwendet das Farbschema der Website.

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `type` | Bedeutung: `info`, `success`, `warning`, `danger` oder `clear` |
| `variant` | Darstellung: `default`, `flat` oder `outlined` |
| `title` | Titel mit bis zu 160 Zeichen |
| `supporting-text` | Text mit bis zu 500 Zeichen |
| `closable` | Legt fest, ob sich der Hinweis schließen lässt |
| `aria-label` | Zugänglicher Name des Hinweises für Screenreader |

Für einfache Hinweise ohne SIMAI Framework steht der [Docara-Hinweisblock](/de/components/blocks/alert/) bereit.

## Siehe auch

- [Hinweis neben dem Inhaltsverzeichnis](../region-aside/)
- [Schaltfläche im Seitentext](../smart-button/)
- [Komponenten des SIMAI Framework](/de/components/simai-framework/smart-ui/)
