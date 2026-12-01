---
description: "Produkt-, Partner- oder Teilnehmerlogos mit Text, Links und Bildern in einem Raster darstellen."
---

# Logos und Beteiligte

Der Block zeigt Produkte, Partner oder Beteiligte in einer kompakten Reihe. Die einzelnen Einträge können Text, Links oder Bilder enthalten.

## Beispiel

:::example {label="Logos"}
```markdown
:::logos
- [![SIMAI](../../../assets/simai.svg)](https://simai.io/)
- ![Docara](../../../assets/docara-mark.svg)
- SIMAI Effects
:::
```
:::

## Syntax

```markdown
:::logos
- Erster Teilnehmer
- [Zweiter Teilnehmer](https://example.com/)
- ![Dritter Teilnehmer](../../../assets/logo.svg)
:::
```

- Der Block enthält genau eine flache Aufzählung ohne Unterlisten oder zusätzlichen Text.
- Verwenden Sie zwei bis zwölf Einträge. Jeder Eintrag besteht aus einem kurzen Absatz mit Text, einem Link oder einem Bild.
- Die Fehlercodes finden Sie unter [Landingpage-Blöcke](/de/reference/errors/content/#landingpage-blöcke) in der Fehlerreferenz.

## Varianten

### Farbton

`tone=muted` stellt die Logos dezenter dar, damit der Hauptinhalt im Vordergrund bleibt. Die Beschriftungen bleiben sichtbar.

:::example {label="Dezente Logoreihe"}
```markdown
:::logos {tone=muted}
- [SIMAI](https://simai.io/)
- [GitHub](https://github.com/)
- [Dokumentation](../../)
:::
```
:::

### Spalten

Die Spaltenzahl passt sich automatisch an. Smartphones zeigen zwei Spalten, Tablets drei und breite Bildschirme sechs.

## Barrierefreiheit

- Die Logos bilden eine Liste. Screenreader kündigen die Anzahl der Einträge an.
- Geben Sie im Alternativtext eines Bildes den Namen des Produkts oder der Person an, etwa `![SIMAI](…)`. Ohne Text bleibt die Identität des Logos für Screenreader verborgen.
- Verwenden Sie pro Eintrag ein Logo. Längere Erläuterungen gehören in den begleitenden Text.

## Parameter

<!-- docara:component-parameters:start -->

| Parameter | Werte | Standardwert | Bedeutung |
| --- | --- | --- | --- |
| `tone` | `default`, `muted` | `default` | `muted` schwächt die Logos optisch ab und lässt den Hauptinhalt im Vordergrund. |

<!-- docara:component-parameters:end -->

## Siehe auch

- [Landingpage-Blöcke](../../layout/landing-blocks/)
- [Hero-Bereich](../../layout/hero/)
- [Abbildung](../figure/)
