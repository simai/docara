---
description: "Affianca un breve testo e un’immagine, che sul telefono si dispongono in una sola colonna nell’ordine di lettura."
---

# Testo con immagine

Questo blocco affianca una breve spiegazione e un’immagine. Su uno schermo ampio occupano due colonne. Sul telefono si dispongono l’una sotto l’altra nell’ordine di lettura.

## Esempio

:::example {label="Testo con immagine"}
```markdown
:::media
## Testo a sinistra

L’immagine completa la spiegazione e passa sotto il testo sugli schermi stretti.

![Schema del passaggio dai file sorgente ai componenti e alla pagina finita](../../../assets/media-flow.webp)
:::
```
:::

## Sintassi

```markdown
:::media
## Un titolo chiaro

Spiega brevemente la relazione tra il testo e l’immagine.

![Descrizione dell’immagine](../../../assets/scheme.webp)
:::
```

- Il blocco contiene testo e un’immagine in un paragrafo separato. Se manca uno dei due, la build si interrompe con `MARKDOWN_MEDIA_CONTENT_REQUIRED`.
- Se inserisci più immagini, la prima va nella colonna dedicata e le altre rimangono nel testo. Per più immagini usa le [figure](../figure/).

## Varianti

### Posizione

`side` stabilisce da quale lato appare l’immagine su uno schermo ampio. L’ordine nel Markdown sorgente rimane invariato.

:::example {label="Immagine a sinistra"}
```markdown
:::media {side=left}
## Immagine a sinistra

La variante speculare conserva l’ordine del Markdown sorgente.

![Componenti della pagina attorno al simbolo di Docara](../../../assets/media-components.webp)
:::
```
:::

### Proporzioni

`ratio` riserva lo spazio nelle proporzioni dell’immagine ed evita spostamenti del layout durante il caricamento.

:::example {label="Immagine quadrata"}
```markdown
:::media {ratio=1/1}
## Quadrato

Adatto a simboli e ritratti.

![Componenti della pagina attorno al simbolo di Docara](../../../assets/media-components.webp)
:::
```
:::

## Accessibilità

- L’ordine di lettura è sempre prima il testo e poi l’immagine, indipendentemente dal lato scelto.
- Descrivi il contenuto dell’immagine, ad esempio «Pagina Docara su uno schermo ampio e uno stretto». La sola parola «schermata» non lo spiega.
- L’immagine si carica durante lo scorrimento senza rallentare l’apertura della pagina.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Significato |
| --- | --- | --- | --- |
| `side` | `left`, `right` | `right` | Lato in cui compare l’immagine. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | Proporzioni dell’immagine. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Figura](../figure/)
- [Blocchi per le landing page](../../layout/landing-blocks/)
- [Hero](../../layout/hero/)
