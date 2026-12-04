---
description: "Raggruppa contenuti Markdown in una fascia della larghezza del testo o dell’intera area disponibile. Puoi scegliere la tonalità di sfondo, aggiungere un’immagine decorativa e applicare una sovrapposizione."
---

# Fascia

La fascia raggruppa contenuti con uno sfondo comune: paragrafi, una griglia di schede o un componente del progetto. Può seguire la larghezza del testo o occupare l’intera area disponibile, mantenendo il contenuto allineato al resto della pagina.

Il [blocco Hero](../hero/), `showcase` e `promo` gestiscono già sfondo e larghezza e non possono essere inseriti in una fascia.

## Esempio

:::example {label="Fascia a tutta larghezza"}
```markdown
:::surface {width=full tone=muted padding=lg}
## Allineamento con il testo

Il testo della fascia è allineato al testo circostante.
:::
```
:::

## Sintassi

```markdown
:::surface {width=full tone=muted}
## Titolo

Contenuto Markdown: paragrafi, elenchi, griglia di schede.
:::
```

- Inserisci normale Markdown o blocchi che ammettono l’annidamento: griglie, schede, passaggi e componenti del progetto dichiarati incorporabili.
- La compilazione rifiuta una fascia dentro un’altra fascia o attorno a Hero, `showcase` o `promo`.
- È consentito annidare una scheda in una griglia inserita in una fascia.

## Varianti

### Larghezza

Con `width=content` la fascia segue la larghezza del testo. Con `width=full` occupa l’intera area disponibile: arriva ai bordi della finestra in una pagina di presentazione e ai bordi della colonna principale nella documentazione, senza coprire il menu laterale o l’indice.

`content_width` regola il contenuto interno. `container` lo mantiene allineato al resto del testo, mentre `full` gli assegna l’intera larghezza della fascia.

### Tonalità e spaziatura

`tone` seleziona uno sfondo normale, tenue, in risalto o a contrasto. `padding` imposta la spaziatura interna. Con `content_width=container` cambia solo la spaziatura verticale, mentre i margini laterali rimangono allineati al testo.

:::example {label="Fascia in risalto della stessa larghezza del testo"}
```markdown
:::surface {width=content tone=accent padding=md}
## In risalto

Fascia della stessa larghezza del testo con sfondo in risalto.
:::
```
:::

### Sfondo decorativo

`background_image` usa un’immagine della cartella `assets/` del progetto. Per posizione e adattamento usa `background_fit`, `background_x` e `background_y`. Per aumentare la leggibilità del testo, applica una sovrapposizione chiara o scura con `overlay` e `overlay_strength`.

:::example {label="Immagine di sfondo scurita"}
```markdown
:::surface {width=full background_image=/assets/surface-backdrop.webp background_x=right overlay=dark overlay_strength=strong padding=xl tone=contrast}
## La documentazione come prodotto

Il testo rimane sopra lo sfondo decorativo.
:::
```
:::

### Componente del progetto nella fascia

La fascia ammette i componenti del progetto che dichiarano `content.embeddable`. Gli esempi interattivi non visualizzano questi componenti: di seguito trovi la fascia effettiva e il suo markup.

:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"it","title":"Configuratore locale","base_price":2500,"team_price":4500,"business_price":8000,"currency":"€"}
:::
:::::

``````markdown
:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"it","title":"Configuratore locale","base_price":2500,"team_price":4500,"business_price":8000,"currency":"€"}
:::
:::::
``````

## Stati

### Controlli durante la compilazione

| Errore nel sorgente | Risultato |
| --- | --- |
| Fascia dentro un’altra fascia o attorno a Hero, `showcase` o `promo` | Annidamento rifiutato |
| Sfondo con indirizzo esterno, `data:`, percorso fuori dal progetto o collegamento simbolico | Percorso rifiutato |
| `background_x`, `background_y` o `background_fit` senza `background_image` | `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` |
| `overlay_strength` senza `overlay` | `MARKDOWN_SURFACE_OVERLAY_REQUIRED` |
| Parametro sconosciuto, classe CSS o stile | Errore nei parametri |

## Accessibilità

- L’immagine di sfondo è decorativa: ha testo alternativo vuoto ed è nascosta ai lettori di schermo.
- La sovrapposizione non riceve il focus e non intercetta i clic. Il testo e i link rimangono accessibili nell’ordine originale.
- Scegli una sovrapposizione che mantenga il testo leggibile sia nel tema chiaro sia in quello scuro.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `width` | `content`, `full` | `content` | `content` segue la larghezza del testo, `full` occupa tutta l’area disponibile. |
| `content_width` | `container`, `full` | `container` | Larghezza del contenuto interno: quella del contenitore o l’intera fascia. |
| `background_image` | stringa | — | Immagine di sfondo della fascia. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | Adattamento dell’immagine di sfondo alla fascia. |
| `background_x` | `left`, `center`, `right` | `center` | Posizione orizzontale dello sfondo. |
| `background_y` | `top`, `center`, `bottom` | `center` | Posizione verticale dello sfondo. |
| `overlay` | `none`, `light`, `dark` | `none` | Sovrapposizione chiara o scura sullo sfondo. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | Intensità della sovrapposizione scura o chiara. |
| `padding` | `none`, `sm`, `md`, `lg`, `xl` | `md` | Spaziatura interna della fascia. |
| `tone` | `default`, `muted`, `accent`, `contrast` | `default` | Tonalità dello sfondo: normale, tenue, in risalto o a contrasto. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Blocco Hero](../hero/)
- [Griglia](../grid/) e [scheda](../card/)
- [Blocchi per pagine di presentazione](../landing-blocks/)
- [Passaggi](../../blocks/steps/) per una sequenza di azioni nella fascia
