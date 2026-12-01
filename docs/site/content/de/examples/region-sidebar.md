---
description: "Unter dem linken Menü einen Hinweis mit Link einfügen: ein zweiter Abschnitt im Bereich sidebar, konfiguriert in page.json."
---

# Hinweis unter dem Menü

Unter dem linken Menü erscheint ein kurzer Hinweis mit einem weiterführenden
Link. Er hilft insbesondere Lesern, die über die Suche auf die Seite gelangen.

::::example {src="/de/demonstrator-results/region-sidebar/" label="Ergebnis"}
### page.json

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json highlight="11-29"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/region-sidebar.md" lang=markdown}
:::
::::

Öffnen Sie über dem Beispiel die Vorschau für unterschiedliche Bildschirmbreiten und wählen Sie ein Smartphone.
Das Menü mit dem Hinweis ist nun über eine Schaltfläche in der Kopfzeile erreichbar.

## Funktionsweise

1. Der Bereich `sidebar` enthält zwei Abschnitte. Der erste, `docara.navigation`,
   zeigt das reguläre Menü.
2. Der zweite, `docara.shell`, bietet Platz für eigene Blöcke. Hier enthält
   er einen Absatz `p` und einen Link `a`.
3. Sie beschreiben die Elemente mit Feldern. Docara erzeugt das Markup und lässt weder
   Skripte noch fremde Adressen zu.

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json lines="11-29" highlight="10,16" dedent=true}
:::

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `tag` | Elementtyp: `p` für einen Absatz, `a` für einen Link, `span` oder `div` |
| `text` | Text des Elements, bis zu 500 Zeichen |
| `href` | Linkziel: ein Pfad innerhalb der Website oder `#anker` |
| `aria_label` | Zugänglicher Name des Links für Screenreader |
| `utilities` | Bis zu 16 Hilfsklassen des SIMAI Framework für Abstände und Hintergrund |

Für einen Hinweis auf allen Seiten eines Abschnitts verschieben Sie
`layout` in dessen `section.json`.

## Siehe auch

- [Kopfzeile, Menü und Inhaltsverzeichnis](../regions-composed/)
- [Hinweis neben dem Inhaltsverzeichnis](../region-aside/)
- [Layoutbereiche](/de/settings/layout-and-regions/)
