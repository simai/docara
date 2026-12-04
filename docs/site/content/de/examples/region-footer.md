---
description: "Eine Fußzeile mit Text und Link über den Bereich footer in page.json einfügen, ohne HTML zu schreiben."
---

# Fußzeile

Die Fußzeile zeigt eine Firmenangabe und einen Link. Standardmäßig ist sie ausgeblendet.
Die Beispielseite schaltet sie ausdrücklich ein.

::::example {src="/de/demonstrator-results/region-footer/" label="Ergebnis"}
### page.json

:::code {src="../demonstrator-results/region-footer.page.json" lang=json highlight="7-30"}
:::

### Markdown der Seite

:::code {src="../demonstrator-results/region-footer.md" lang=markdown}
:::
::::

Scrollen Sie im Beispielfenster bis zum Seitenende, um die Fußzeile zu sehen.

## Funktionsweise

1. Der Bereich `footer` ist standardmäßig auf jeder Seite ausgeschaltet. `"enabled": true` aktiviert ihn.
2. Die Fußzeile enthält einen Abschnitt `docara.shell` mit zwei Elementen: einem Absatz und
   einem Link.
3. Docara setzt die Trennlinie und die Abstände. Der Text beginnt bündig mit den
   Menüeinträgen. Eigenes CSS ist dafür nicht erforderlich.

:::code {src="../demonstrator-results/region-footer.page.json" lang=json lines="7-30" highlight="2,7" dedent=true}
:::

## Was Sie anpassen können

| Parameter | Wirkung |
|---|---|
| `enabled` | Sichtbarkeit der Fußzeile |
| `tag` | Elementtyp: `p`, `a`, `span` oder `div` |
| `text` | Text des Elements, bis zu 500 Zeichen |
| `href` | Linkziel: ein Pfad innerhalb der Website oder `#anker` |
| `utilities` | Hilfsklassen des SIMAI Framework für Abstände, Hintergrund und Anordnung |

Damit die Fußzeile auf jeder Seite erscheint, verschieben Sie `layout` in die `docara.json`.

## Siehe auch

- [Hinweis unter dem Menü](../region-sidebar/)
- [Einstellungen auf drei Ebenen](../composition-inheritance/)
- [Layoutbereiche](/de/settings/layout-and-regions/)
