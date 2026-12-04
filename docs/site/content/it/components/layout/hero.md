---
description: "Il blocco Hero apre una pagina di presentazione a tutta larghezza con titolo, descrizione, azioni e un’immagine o un effetto di sfondo."
---

# Blocco Hero

Il blocco Hero presenta in poche righe la pagina o il prodotto e propone un’azione successiva. Si usa in apertura di una pagina di presentazione. Occupa da sé l’intera larghezza della finestra e gestisce lo sfondo, quindi non occorre inserirlo in una [fascia](../surface/).

## Esempio

:::example {label="Blocco Hero"}
```markdown
:::hero
# Documentazione facile da creare e da leggere

Docara trasforma Markdown e le impostazioni JSON convalidate in un sito statico veloce.

[Apri la guida introduttiva](../../../start/)

![Pagina di documentazione e relativi componenti](../../../assets/hero-split.webp)
:::
```
:::

## Sintassi

```markdown
:::hero
# Titolo breve

Una o due frasi sull’utilità della pagina.

[Azione principale](/it/start/)

![Descrizione dell’immagine](/assets/hero.webp)
:::
```

- Inizia con un solo titolo `#`, seguito da uno o due paragrafi.
- Dopo il testo inserisci fino a due link di azione e un’immagine, in questo ordine.
- Non inserire altri blocchi Docara o componenti Smart all’interno di Hero. Anche l’inserimento di Hero in una fascia viene rifiutato perché il blocco gestisce già larghezza e sfondo.

Senza immagine o effetto, Hero usa uno sfondo tenue con accenti semitrasparenti che si adatta al tema chiaro o scuro.

## Varianti

### Disposizione

Con `layout=split` testo e immagine sono affiancati sugli schermi larghi, con `centered` tutto è centrato, con `compact` si ottiene una breve introduzione senza immagine.

:::example {label="Centrato e compatto"}
```markdown
:::hero {layout=centered}
# Inizia da una cartella vuota

Un solo comando crea la struttura verificabile del sito.

[Apri la guida introduttiva](../../../start/)
:::

:::hero {layout=compact}
# Introduzione breve

La variante compatta è adatta a una pagina interna senza immagini.
:::
```
:::

### Lato

Con `side=left` l’immagine o l’effetto appare a sinistra del testo sugli schermi larghi. La posizione predefinita è a destra. Questa opzione richiede `layout=split`. Nel sorgente il testo viene sempre per primo, così i lettori di schermo lo leggono prima dell’immagine. Sul telefono l’immagine passa sotto il testo.

### Altezza

`padding` regola lo spazio interno superiore e inferiore. Il valore predefinito è `lg` per `compact` e `xl` per gli altri layout.

| Valore | Spaziatura superiore e inferiore |
| --- | --- |
| `lg` | Livello 3 di SIMAI Framework: 16 px sugli schermi stretti, 24 px a partire da 960 px |
| `xl` | Livello 4 di SIMAI Framework: 24 px sugli schermi stretti, 32 px a partire da 960 px |
| `2xl` | Aumenta con la finestra: 48 px fino a 400 px di larghezza, poi cresce gradualmente fino a 112 px a partire da 1470 px |

`2xl` consente di creare un blocco Hero ampio senza CSS personalizzato. Il pulsante di pausa dell’effetto rientra nella spaziatura inferiore e non aumenta l’altezza del blocco.

:::example {label="Hero alto"}
```markdown
:::hero {layout=centered padding=2xl}
# Documentazione facile da leggere

Hero alto per una pagina di presentazione: la spaziatura aumenta con la larghezza della finestra.

[Apri la guida introduttiva](../../../start/)
:::
```
:::

### Immagine

`media` specifica il ruolo dell’immagine:

| Valore | Significato |
| --- | --- |
| `auto` | Immagine facoltativa, visualizzata accanto al testo se presente |
| `side` | Una sola immagine informativa accanto al testo, con descrizione. Richiede `layout=split` |
| `background` | Una sola immagine decorativa di sfondo, con testo alternativo vuoto `![](…)` |
| `none` | Nessuna immagine |

Per lo sfondo usa la consueta immagine Markdown alla fine del blocco. Il file deve trovarsi in `assets/` nel progetto. La compilazione rifiuta indirizzi esterni e percorsi che escono dal progetto. Con `media=background` puoi regolare dimensioni, posizione, sovrapposizione e intensità tramite `background_fit`, `background_x`, `background_y`, `overlay` e `overlay_strength`.

:::example {label="Immagine accanto al testo"}
```markdown
:::hero {layout=split media=side}
# Documentazione che si compila con un solo comando

Testo a sinistra, immagine informativa a destra: ha una descrizione, perché
comunica informazioni, oltre a decorare la pagina.

[Guida introduttiva](/it/start/quick-start/)

![Pagina di documentazione con menu laterale e indice](/assets/hero-side.webp)
:::
```
:::

:::example {label="Immagine di sfondo"}
```markdown
:::hero {media=background background_x=right overlay=dark overlay_strength=strong}
# Documentazione senza complicazioni

Il testo rimane leggibile sullo sfondo scurito.

![](/assets/hero-backdrop.webp)
:::
```
:::

### Effetto di sfondo

Al posto di un’immagine di sfondo puoi usare un’animazione del catalogo SIMAI. Configura il catalogo una volta in `docara.json` e scegli l’animazione con `effect`. Questa opzione è incompatibile con `media=background`.

```markdown
:::hero {layout=centered padding=2xl effect=constellation-net}
# Documentazione facile da leggere

L’effetto appare dietro il testo senza ostacolare la lettura.
:::
```

Con `layout=split` e senza immagine, l’effetto occupa la seconda metà del blocco. Il testo mantiene lo sfondo normale e sugli schermi stretti l’effetto passa sotto il testo. Questo vale solo quando indichi esplicitamente `layout=split`: senza `layout` e con `media=none`, l’effetto rimane sullo sfondo dell’intero blocco.

```markdown
:::hero {layout=split padding=2xl effect=chladni}
# Documentazione a partire dai file

Il sito viene generato a partire da Markdown e da impostazioni verificabili.

[Inizia](/it/start/)
:::
```

Per configurare il catalogo, scegliere un effetto e impostare Content-Security-Policy sul servizio di hosting, vedi [Effetti di sfondo](../effects/).

## Stati

### Pausa e riduzione del movimento

Durante l’animazione compare un pulsante di pausa nella spaziatura inferiore. Se il sistema richiede movimento ridotto, viene visualizzato un fotogramma statico.

## Accessibilità

- Il titolo del blocco Hero è il titolo principale `<h1>`. Usane uno solo per pagina.
- I link di azione si raggiungono con Tab e si aprono con Invio. Descrivi l’azione, ad esempio «Apri la guida introduttiva».
- Un’immagine informativa (`side`) richiede un testo alternativo: se manca, la compilazione si interrompe. Un’immagine di sfondo è decorativa e usa un testo alternativo vuoto.
- La sovrapposizione `overlay` mantiene il contrasto del testo. Verifica la leggibilità sia nel tema chiaro sia nel tema scuro.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `layout` | `split`, `centered`, `compact`, `stage` | `split` | Layout: `split` affianca testo e immagine, `centered` centra il contenuto, `compact` riduce l’altezza. Il vecchio nome `variant` viene accettato con un avviso. |
| `padding` | `lg`, `xl`, `2xl` | — | Spaziatura interna superiore e inferiore. |
| `media` | `auto`, `side`, `background`, `none` | `auto` | Posizione dell’immagine: `auto` segue il layout, `side` la affianca al testo, `background` la usa come sfondo, `none` la esclude. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | Modalità di adattamento dell’immagine di sfondo al blocco. |
| `background_x` | `left`, `center`, `right` | `center` | Posizione orizzontale dell’immagine di sfondo. |
| `background_y` | `top`, `center`, `bottom` | `center` | Posizione verticale dell’immagine di sfondo. |
| `overlay` | `light`, `dark` | `dark` | Sovrapposizione scura o chiara che migliora la leggibilità del testo. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | Intensità della sovrapposizione scura o chiara. |
| `effect` | stringa | — | Nome dell’effetto di sfondo di SIMAI Framework. |
| `effect_theme` | `auto`, `dark`, `light` | `auto` | Tema dell’effetto: automatico in base alla pagina, sempre scuro o sempre chiaro. |
| `effect_settings` | stringa | — | Impostazioni dell’effetto in formato JSON. |
| `effect_data` | stringa | — | Percorso del file JSON con i dati dell’effetto, relativo alla cartella del sito. |
| `side` | `left`, `right` | `right` | Lato dell’immagine o della scena in `layout=split` sugli schermi larghi. Nel sorgente il testo viene per primo. Sul telefono l’immagine segue il testo. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Effetti di sfondo](../effects/)
- [Blocchi per pagine di presentazione](../landing-blocks/)
- [Fascia](../surface/)
- [Avviso](../../blocks/alert/) per gli annunci nel corpo di un articolo
