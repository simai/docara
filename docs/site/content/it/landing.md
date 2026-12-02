---
noindex: true
---

# Come è realizzata la pagina iniziale

La pagina iniziale di Docara presenta il prodotto e dà accesso alla documentazione. Combina Markdown, componenti tipizzati di Docara e classi di utilità di SIMAI Framework.

:::cta
[Apri la pagina iniziale](/it/)
:::

## I blocchi utilizzati

:::features
- :icon[web]{size=2 container=square variant=tonal scheme=primary} **Presentazione e azioni.** Al centro della prima schermata il lettore scopre a chi serve Docara e trova il link alla guida rapida. Dietro al testo viene disegnato un effetto di sfondo, così si può tradurre la pagina senza creare un’immagine per ogni lingua.
- :icon[code]{size=2 container=square variant=tonal scheme=primary} **Codice e schede delle funzionalità.** Bastano poche righe di comandi per creare il primo sito. Le schede con icone Material Symbols presentano le caratteristiche di Docara e le funzionalità già incluse.
- :icon[help]{size=2 container=square variant=tonal scheme=primary} **Domande e invito all’azione.** Le risposte espandibili chiariscono i dubbi più comuni. Il blocco finale propone una sola azione.
:::

La pagina iniziale non usa immagini con testo incorporato. Per inserire un’icona in una scheda `features`, scrivi il componente `:icon[...]` all’inizio della voce di elenco, per esempio
`- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **Titolo.** Testo.`
L’icona appare sopra il titolo della scheda, nella posizione che occuperebbe un’immagine.

Il sorgente Markdown della pagina iniziale italiana si trova in `content/it/index.md`. Per la prima schermata e le risposte espandibili, consulta [Hero](/it/components/layout/hero/) e [Blocchi espandibili](/it/components/blocks/details/). Gli [effetti di sfondo](/it/components/layout/effects/) hanno una pagina dedicata. In [Blocchi per le landing page](/it/components/layout/landing-blocks/) trovi esempi interattivi di `features`, `showcase`, `promo`, `columns` e `cta`. Gli altri componenti sono raccolti nel [catalogo dei componenti](/it/components/).
