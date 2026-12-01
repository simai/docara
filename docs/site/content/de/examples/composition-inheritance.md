---
description: "Wie eine Seite die Einstellungen von Website und Abschnitt erbt, einzelne Werte überschreibt und einen geerbten Bereich zurücksetzt."
---

# Einstellungen auf drei Ebenen

Die übergeordneten Ebenen legen Namen und Design fest. Der Abschnitt „Zahlungen“ ergänzt einen Block unter
dem Menü und blendet das Inhaltsverzeichnis aus. Eine einzelne Seite blendet es mit einem eigenen Hinweis wieder ein und aktiviert
zusätzlich die Fußzeile.

::::example {src="/de/demonstrator-results/composition-inheritance/page/" label="Ergebnis"}
### Section section.json

:::code {src="../demonstrator-results/composition-inheritance/section.json" lang=json highlight="8-21"}
:::

### Page page.json

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json highlight="7-9,22-23"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/composition-inheritance/page.md" lang=markdown}
:::
::::

## Funktionsweise

1. **Übergeordnete Ebenen.** Die `docara.json` der Website legt das Design fest. Die gemeinsame
   `section.json` der Demos bestimmt den Namen „Acme Pay“ und die Abschnitte der Kopfzeile.
   Deshalb fehlen diese Angaben in den Dateien des Abschnitts „Zahlungen“ und seiner Seite.
2. **Abschnitt.** Die `section.json` fügt unter dem Menü einen eigenen Block ein und
   deaktiviert das Inhaltsverzeichnis für alle Seiten des Abschnitts (`"outline": {"enabled": false}`).
3. **Seite.** Mit `"$reset": true` im Bereich `outline` verwirft die Seite die geerbte
   Einstellung. Sie definiert die rechte Spalte neu, mit Inhaltsverzeichnis und
   eigenem Hinweis. Die Fußzeile aktiviert sie nur für sich selbst.

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json lines="5-21" highlight="3-5" dedent=true}
:::

Ohne `$reset` würden die Felder der Seite mit denen des Abschnitts zusammengeführt. Nach dem Zurücksetzen beschreibt
`page.json` den Bereich vollständig. Sie müssen die geerbten Einstellungen nicht im Kopf behalten.

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `$reset` | Verwirft die geerbte Einstellung, damit Sie sie neu festlegen können |
| `enabled` | Legt fest, ob der Bereich sichtbar ist |
| `sections` | Bestimmt den Inhalt des Bereichs in der Reihenfolge von oben nach unten |

## Siehe auch

- [Gemeinsame Abschnittseinstellungen mit Ausnahme für eine Seite](../inheritance/)
- [Fußzeile](../region-footer/)
- [Website, Abschnitt und Seite](/de/settings/levels-and-inheritance/)
