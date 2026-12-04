---
description: "Eine Schaltfläche des SIMAI Framework mit ui.button, Beschriftung und Voreinstellung direkt in Markdown definieren."
---

# Schaltfläche im Seitentext

Mit drei Markdown-Zeilen fügen Sie in den Text eine Schaltfläche im Stil des SIMAI Framework ein.
Eigenes HTML ist nicht erforderlich.

::::example {src="/de/demonstrator-results/smart-button/" label="Ergebnis"}
### Markdown der Seite

:::code {src="../demonstrator-results/smart-button.md" lang=markdown highlight="10-12"}
:::
::::

## Funktionsweise

1. `:::ui.button` ruft die Schaltfläche des SIMAI Framework auf.
2. `text` legt die Beschriftung fest, `preset` die vordefinierte Darstellung. Die übrigen Parameter
   stammen aus der Ansicht.
3. Diese Schaltfläche öffnet von sich aus keine andere Seite. Für einen Seitenwechsel verwenden
   Sie die [Link-Schaltfläche von Docara](/de/components/inline/button/).

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `text` | Beschriftung mit bis zu 120 Zeichen |
| `preset` | Voreinstellung: `primary`, `secondary`, `outline`, `link` und ihre Varianten mit `_on_surface` |
| `size` | Größe: `1/3`, `1/2`, `1`, `2` oder `3` |
| `disabled` | Deaktiviert die Schaltfläche |
| `aria-label` | Zugänglicher Name der Schaltfläche für Screenreader |

## Siehe auch

- [Kopfzeile mit Aktionsschaltfläche](../region-header/)
- [Hinweis im Seitentext](../smart-alert/)
- [Komponenten des SIMAI Framework](/de/components/simai-framework/smart-ui/)
