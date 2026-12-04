---
description: "Inserisci una figura con testo alternativo, didascalia e proporzioni definite."
---

# Figura

Una figura presenta un’immagine con una didascalia e può riservarle un riquadro di proporzioni definite. Usala quando l’immagine aiuta a capire il testo e richiede una didascalia o un riquadro regolare.

## Esempio

:::example {label="Figura"}
```markdown
:::figure {ratio=16/9 fit=cover}
![Pannello del progetto con un grafico e una scheda](../../../assets/figure-scene.webp)

La figura panoramica riempie il riquadro 16:9.
:::
```
:::

## Sintassi

```markdown
:::figure {ratio=4/3}
![Descrizione dell’immagine](../../../assets/scheme.webp)

Didascalia sotto l’immagine.
:::
```

- La prima riga è un’immagine Markdown. In sua assenza la build si interrompe.
- La riga dopo l’immagine diventa la didascalia. Puoi ometterla.
- Inserisci una sola immagine per blocco.

## Varianti

### Proporzioni

`ratio` fissa le proporzioni del riquadro senza deformare l’immagine. Per impostazione predefinita l’immagine conserva le sue proporzioni originali.

:::example {label="Quadrato e panorama"}
```markdown
:::figure {ratio=1/1 fit=contain}
![Simbolo di Docara](../../../assets/docara-mark.svg)

Riquadro quadrato.
:::

:::figure {ratio=21/9 fit=cover}
![Pannello del progetto con un grafico e una scheda](../../../assets/figure-scene.webp)

Panorama 21:9.
:::
```
:::

### Riempimento

`fit=cover` riempie il riquadro ritagliando i bordi ed è adatto a foto e scene. `fit=contain` mostra l’immagine intera ed è indicato per simboli e diagrammi.

:::example {label="Ritagliare o mostrare l’immagine intera"}
```markdown
:::figure {ratio=16/9 fit=cover}
![Telefono con una pagina della documentazione](../../../assets/figure-tall.webp)

`cover` ritaglia l’immagine verticale in alto e in basso.
:::

:::figure {ratio=16/9 fit=contain}
![Telefono con una pagina della documentazione](../../../assets/figure-tall.webp)

`contain` mostra la stessa immagine per intero.
:::
```
:::

## Accessibilità

- Il testo tra parentesi quadre è la descrizione dell’immagine (`alt`) per i lettori di schermo. Spiega cosa comunica, ad esempio «Fasi della build: Markdown → HTML».
- Un testo alternativo vuoto, `![](…)`, indica un’immagine decorativa che i lettori di schermo possono ignorare. Usalo solo se l’immagine non aggiunge informazioni al testo.
- La didascalia è visibile a tutti. Serve anche una descrizione alternativa se l’immagine comunica informazioni.
- L’immagine viene caricata quando si avvicina all’area visibile, senza rallentare l’apertura della pagina.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Significato |
| --- | --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `auto` | Proporzioni del riquadro dell’immagine. |
| `fit` | `cover`, `contain` | `cover` | `cover` riempie il riquadro ritagliando i bordi, mentre `contain` mantiene visibile l’intera immagine. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Testo con immagine](../media/) per affiancare testo e immagine
- [Link e immagini](/it/authoring/markdown/#link-e-immagini) per una normale immagine nel testo
- [Hero](../../layout/hero/)
