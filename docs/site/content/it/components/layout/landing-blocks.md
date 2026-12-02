---
description: "I blocchi features, showcase, promo, columns e cta presentano vantaggi, risultati, colonne e inviti all’azione nelle pagine di presentazione. Ogni blocco è illustrato da un esempio interattivo."
tags: [pagina-di-presentazione, landing, features, showcase, promo, columns, cta]
---

# Blocchi per pagine di presentazione

Usa questi blocchi per comporre una pagina prodotto. La [pagina iniziale](/it/) di questo sito li combina con un blocco Hero e domande espandibili. Inserisci normale Markdown tra `:::nome` e `:::`. Il contenuto determina la presentazione, mentre SIMAI Framework regola larghezza, spaziatura e tema.

| Blocco | A cosa serve |
| --- | --- |
| [`features`](#features-schede-dei-vantaggi) | Da due a sei schede con icona o immagine, titolo e breve testo |
| [`showcase`](#showcase-presentare-il-risultato) | Titolo, spiegazione, azione e immagine grande del risultato |
| [`promo`](#promo-invito-all-azione-finale) | Blocco finale della pagina con un’azione |
| [`columns`](../columns/) | Da due a quattro colonne affiancate con proporzioni definite |
| [`cta`](#cta-pulsante-di-azione) | Un link ben visibile in forma di pulsante |

## Esempio

:::example {label="Schede dei vantaggi"}
```markdown
:::features
- :icon[description]{size=2 container=square variant=tonal scheme=primary} **Markdown.** Le pagine si scrivono in testo semplice.
- :icon[tune]{size=2 container=square variant=tonal scheme=primary} **JSON.** Le impostazioni vengono convalidate tramite schemi.
- :icon[public]{size=2 container=square variant=tonal scheme=primary} **HTML.** Il sito generato si apre senza server.
:::
```
:::

## Sintassi

- Apri il blocco con `:::nome` a inizio riga e chiudilo con una riga `:::`.
- Evita di annidare questi blocchi tra loro o in altri blocchi Docara. All’interno di `columns` puoi scrivere normale Markdown.
- Per link e immagini usa indirizzi `https://` o percorsi interni al sito.
- Se la sintassi viola le regole la compilazione si interrompe con un codice, ad esempio `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` o `MARKDOWN_CTA_LINK_REQUIRED`. Per l’elenco completo con cause e correzioni, vedi gli [errori di pagina](/it/reference/errors/content/#caratteristiche-loghi-inviti-all-azione-vetrine-promozioni-colonne-e-superfici).

Vedi [Blocco Hero](../hero/) per la sezione di apertura, [Blocco espandibile](../../blocks/details/) per le domande e [Com’è costruita la pagina iniziale](/it/landing/) per l’insieme.

### Features: schede dei vantaggi

Il blocco trasforma un elenco puntato da due a sei voci in una griglia di schede. Ogni voce contiene un paragrafo e può iniziare con un’icona `:icon[...]` o un’immagine, che verrà visualizzata sopra il testo. Il testo in grassetto all’inizio della voce diventa il titolo della scheda.

:::example {label="Schede con icone"}
```markdown
:::features
- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **Veloce.** La compilazione produce file pronti in formato HTML, CSS e JavaScript.
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **Ricerca.** L’indice funziona nel browser del lettore senza un server.
- :icon[translate]{size=2 container=square variant=tonal scheme=primary} **Lingue.** Ogni lingua ha una cartella dedicata ai suoi file Markdown.
:::
```
:::

Un’icona inserita dopo il testo rimane un’icona in linea. Puoi sostituire l’icona iniziale con un’immagine, ad esempio `- ![](../../../assets/feature-layout.webp) **JSON.** Testo.`. L’immagine della scheda è decorativa e può avere il testo alternativo vuoto.

:::example {label="Schede con immagini"}
```markdown
:::features
- ![](../../../assets/feature-content.webp) **Markdown.** Il sorgente rimane leggibile come testo.
- ![](../../../assets/feature-layout.webp) **JSON.** Le impostazioni vengono ereditate e convalidate tramite schemi.
- ![](../../../assets/feature-build.webp) **PHP.** Per la compilazione non serve Node.js.
:::
```
:::

### Showcase: presentare il risultato

Il blocco presenta un risultato con un titolo di secondo livello, uno o due paragrafi descrittivi, un link di azione facoltativo e un’immagine nell’ultima riga. L’immagine è informativa e richiede un testo alternativo. Sugli schermi larghi appare accanto al testo, su quelli stretti sotto il testo.

:::example {label="Anteprima del risultato"}
```markdown
:::showcase
## Guarda il risultato prima di pubblicare

Docara crea l’interfaccia della documentazione da Markdown, JSON e da componenti Smart convalidati.

[Apri la guida introduttiva](/it/start/quick-start/)

![Pagina di documentazione in tema chiaro e scuro](../../../assets/showcase.webp)
:::
```
:::

### Promo: invito all’azione finale

Il blocco chiude la pagina con un titolo di secondo livello, uno o due paragrafi e un solo link di azione. Nell’ultima riga puoi aggiungere un’immagine. Lo sfondo tenue distingue il blocco. Nella pagina iniziale di questo sito, il promo finale rimanda alla guida introduttiva.

:::example {label="Invito all’azione finale"}
```markdown
:::promo
## Compila il tuo primo sito

La guida introduttiva ti accompagna dalla cartella vuota alla prima pagina nel browser.

[Vai alla guida introduttiva](/it/start/quick-start/)
:::
```
:::

:::example {label="Invito all’azione con immagine"}
```markdown
:::promo
## Una sola fonte per il sito e la documentazione

Markdown e JSON diventano un sito statico convalidato.

[Come funziona](/it/start/component-model/)

![](../../../assets/promo.webp)
:::
```
:::

### Columns: colonne

Le colonne affiancano da due a quattro parti della pagina con le proporzioni indicate. Vedi [Colonne e larghezza](../columns/).

### CTA: pulsante di azione

Il blocco presenta un unico link con testo come pulsante in evidenza.

:::example {label="Pulsante di azione"}
```markdown
:::cta
[Apri il catalogo dei componenti](/it/components/)
:::
```
:::

Per più azioni usa [pulsanti con link](/it/components/inline/button/) in un paragrafo o un blocco showcase con link.

## Accessibilità

- Le schede `features` e le colonne `columns` seguono l’ordine del sorgente. Sul telefono si impilano nello stesso ordine.
- L’immagine in `showcase` è informativa e richiede una descrizione. Le immagini in `features` e `promo` sono decorative e possono avere testo alternativo vuoto `![](…)`.
- I link di azione di `showcase`, `promo` e `cta` si raggiungono con Tab e si aprono con Invio. Descrivi l’azione, ad esempio «Vai alla guida introduttiva».
- I titoli dei blocchi (`##` in `showcase` e `promo`, `###` in `columns`) fanno parte della struttura della pagina. Rispetta la gerarchia dei livelli.

## Parametri

<!-- docara:component-parameters:start -->

### `:::cta`

Nessun parametro.

### `:::features`

Nessun parametro.

### `:::promo`

Nessun parametro.

### `:::showcase`

Nessun parametro.

<!-- docara:component-parameters:end -->

## Vedi anche

- [Blocco Hero](../hero/)
- [Griglia](../grid/) e [scheda](../card/) per griglie di schede personalizzate
- [Pulsante con link](../../inline/button/)
- [Com’è costruita la pagina iniziale](/it/landing/)
