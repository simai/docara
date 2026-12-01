---
description: "Mit einem Abschnitt in page.json die Hauptaktion der Website neben dem Logo anzeigen, ohne HTML zu schreiben."
---

# Kopfzeile mit Aktionsschaltfläche

Neben dem Logo steht die Hauptaktion der Website, etwa „Schlüssel
anfordern“, „Starten“ oder „Herunterladen“. Dafür genügt ein
Abschnitt in `page.json`.

::::example {src="/de/demonstrator-results/region-header/" label="Ergebnis"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="12-29"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::

Öffnen Sie über dem Beispiel die Vorschau für unterschiedliche Bildschirmbreiten und
wechseln Sie die Breite. Auf breiten Bildschirmen steht die Schaltfläche rechts vor der
Suche. Auf Smartphones wandert sie zusammen mit den Abschnitten ins ausklappbare Menü.

## Funktionsweise

1. Die Kopfzeile besteht aus Abschnitten. Der erste Abschnitt `docara.header` enthält die
   Standardkopfzeile mit Name, Abschnitten, Suche und Einstellungen.
2. Der zweite Abschnitt fügt die Schaltfläche `ui.button` des SIMAI Framework
   hinzu. Ergänzungen der Kopfzeile platziert Docara rechts vor der Suche.
3. Docara prüft die Parameter beim Build. Bei einem Tippfehler im
   Parameternamen bricht der Build mit einer verständlichen Meldung ab.

:::code {src="../demonstrator-results/region-header.page.json" lang=json lines="10-31" highlight="3-20" dedent=true}
:::

Die gemeinsame `section.json` der Demos legt „Acme Pay“ und die Abschnitte der Kopfzeile fest. Deshalb enthält
die `page.json` diese Angaben nicht. Auf einer regulären Website stehen sie meist einmalig
in `docara.json`.

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `text` | Beschriftung der Schaltfläche |
| `preset` | Darstellung: `primary` für die Hauptaktion, `secondary` für eine nachgeordnete Aktion |
| `aria-label` | Zugänglicher Name für Screenreader, wenn die sichtbare Beschriftung nicht ausreicht |
| Reihenfolge der Abschnitte | Reihenfolge der Elemente in der Kopfzeile |

Soll die Schaltfläche auf allen Seiten eines Abschnitts erscheinen, verschieben
Sie `layout` aus `page.json` in dessen `section.json`.

## Siehe auch

- [Layoutbereiche](/de/settings/layout-and-regions/)
- [Komponenten des SIMAI Framework](/de/components/simai-framework/smart-ui/)
