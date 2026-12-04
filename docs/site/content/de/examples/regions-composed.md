---
description: "Eine Dokumentationsseite aus Kopfzeile, linkem Menü und rechtem Inhaltsverzeichnis aufbauen: drei Bereiche in page.json und der Seitentext in Markdown."
---

# Kopfzeile, Menü und Inhaltsverzeichnis

Eine gewöhnliche Dokumentationsseite besteht aus Kopfzeile, linkem Menü, Seitentext
und rechtem Inhaltsverzeichnis. Den Text schreiben Sie in Markdown. Die übrigen Teile binden
Sie über ihren Namen in `page.json` ein.

::::example {src="/de/demonstrator-results/regions-composed/" label="Ergebnis"}
### page.json

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json highlight="7-18"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/regions-composed.md" lang=markdown}
:::
::::

Öffnen Sie die Vorschau für unterschiedliche Bildschirmbreiten und wählen Sie ein Smartphone. Menü
und Kopfzeilenabschnitte wechseln hinter die Schaltfläche links in der Kopfzeile. Die rechte Spalte mit dem Inhaltsverzeichnis
entfällt.

## Funktionsweise

1. Die Seite ist in Bereiche gegliedert: `header` für die Kopfzeile, `sidebar` für das linke
   Menü und `outline` für die rechte Spalte. Der Markdown-Text kommt immer in den
   Hauptbereich.
2. Jeder Bereich enthält einen fertigen Docara-Abschnitt: `docara.header` zeigt
   Namen, Suche und Einstellungen, `docara.navigation` das Menü und
   `docara.outline` das Inhaltsverzeichnis.
3. Docara erzeugt das Inhaltsverzeichnis aus den Überschriften `##` und `###`. Das
   Menü folgt der Ordnerstruktur der Website.

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json lines="5-20" highlight="3,7,11" dedent=true}
:::

Auch ohne diese Angaben aktiviert Docara die drei Bereiche jeder Dokumentationsseite.
Legen Sie sie ausdrücklich fest, wenn Sie ihren Inhalt anpassen, wie in
den [weiteren Beispielen](../region-sidebar/).

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `enabled` | Sichtbarkeit des Bereichs: `true` oder `false` |
| `sections` | Inhalt des Bereichs von oben nach unten, höchstens acht Abschnitte |
| `id` | Name in lateinischer Schrift zur Unterscheidung der Abschnitte innerhalb des Bereichs |
| `section` | Docara-Abschnitt: `docara.header`, `docara.navigation`, `docara.outline` oder `docara.shell` für eigene Blöcke |

## Siehe auch

- [Layoutbereiche](/de/settings/layout-and-regions/)
- [Menü mit Hinweis](../region-sidebar/)
- [Seite ohne Seitenspalten](../regions-disabled/)
