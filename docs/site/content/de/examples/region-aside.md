---
description: "Einen wichtigen Hinweis unter das rechte Inhaltsverzeichnis setzen: ein Alert des SIMAI Framework im zweiten Abschnitt des Bereichs outline."
---

# Hinweis neben dem Inhaltsverzeichnis

Unter dem rechten Inhaltsverzeichnis bleibt eine Warnung beim Scrollen sichtbar. Das eignet
sich für Regeln, die Leser während der Arbeit beachten sollen.

::::example {src="/de/demonstrator-results/region-aside/" label="Ergebnis"}
### page.json

:::code {src="../demonstrator-results/region-aside.page.json" lang=json highlight="11-32"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/region-aside.md" lang=markdown}
:::
::::

Öffnen Sie über dem Beispiel die Prüfung für unterschiedliche Bildschirmbreiten und wählen Sie ein Smartphone.
Dort entfallen die rechte Spalte und damit auch der Hinweis. Warnungen, die
alle Leser sehen müssen, gehören in den Seitentext.

## Funktionsweise

1. `outline` ist die rechte Spalte. Ihr erster Abschnitt `docara.outline` baut das
   Inhaltsverzeichnis aus den Überschriften der Seite auf.
2. Der zweite Abschnitt enthält `ui.alert` aus dem SIMAI Framework.
   Docara prüft die Parameter beim Build.
3. Der Hinweis übernimmt das Farbschema der Website und erscheint im dunklen Modus ebenfalls dunkel.

:::code {src="../demonstrator-results/region-aside.page.json" lang=json lines="16-30" highlight="5-13" dedent=true}
:::

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `type` | Bedeutung: `info`, `success`, `warning`, `danger` oder `clear` |
| `variant` | Darstellung: `default` mit Füllung, `flat` oder `outlined` mit Rahmen |
| `title` | Titel mit bis zu 160 Zeichen |
| `supporting-text` | Text mit bis zu 500 Zeichen |
| `closable` | Legt fest, ob sich der Hinweis schließen lässt |
| `aria-label` | Zugänglicher Name des Hinweises für Screenreader |

## Siehe auch

- [Hinweis unter dem Menü](../region-sidebar/)
- [Hinweis im Seitentext](../smart-alert/)
- [Komponenten des SIMAI Framework](/de/components/simai-framework/smart-ui/)
