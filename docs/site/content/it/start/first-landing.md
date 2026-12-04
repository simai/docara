---
description: Crea in quindici minuti una landing page con una sezione iniziale, tre vantaggi e un invito all’azione partendo da un progetto vuoto.
tags: [tutorial, presentazione, landing, introduzione]
profile: tutorial
---

# Tutorial: la tua prima landing page

Creerai una landing page per un servizio immaginario di appunti. Comprenderà una sezione iniziale con titolo e pulsante, tre vantaggi e un invito all’azione. Occorrono circa quindici minuti.

Il tutorial comprende sei passaggi:

1. Creare un progetto.
2. Configurare la landing page.
3. Aggiungere la sezione iniziale.
4. Presentare i vantaggi.
5. Concludere con un invito all’azione.
6. Compilare il sito e aprirlo nel browser.

Installa PHP 8.2 o successivo, Composer e Node.js 20 o successivo, come indicato nella [guida rapida](/it/start/quick-start/).

## 1. Creare un progetto

```bash
mkdir notes-site
cd notes-site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=en
```

Il comando crea un piccolo sito dal modello inglese. La pagina iniziale si trova in `content/en/index.md`.

## 2. Configurare la landing page

Una landing page usa un layout senza menu laterale e può contenere blocchi a tutta larghezza. Crea il file di configurazione `content/en/product.page.json`:

```json {title="content/en/product.page.json"}
{
  "schema": "docara.page.v1",
  "title": "Servizio di appunti",
  "description": "Scopri il servizio di appunti e impara a utilizzarlo.",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true }
}
```

- `"preset": "landing"` seleziona il layout per le landing page.
- `"navigation": { "hidden": true }` nasconde la pagina dal menu laterale della documentazione. In genere i lettori la raggiungono tramite un link.

## 3. Aggiungere la sezione iniziale

Crea `content/en/product.md` con questa sezione:

```markdown {title="content/en/product.md"}
:::hero {layout=centered padding=2xl}
# I tuoi appunti, senza cercarli

Il servizio raccoglie gli appunti da email, chat e documenti
e li mostra dove lavori.

[Inizia gratis](/getting-started/first-page/)
:::
```

La [sezione iniziale](/it/components/layout/hero/) contiene un solo titolo `#`, una descrizione e un link che diventa un pulsante. `layout=centered` centra il contenuto e `padding=2xl` aumenta l’altezza della sezione.

## 4. Presentare i vantaggi

Aggiungi queste righe allo stesso file:

```markdown
## Cosa offre il servizio

:::features
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **Ricerca semantica.** Ritrova un appunto anche se non ricordi le parole esatte.
- :icon[sync]{size=2 container=square variant=tonal scheme=primary} **Sincronizzazione.** Consulta gli stessi appunti sul telefono e sul computer.
- :icon[lock]{size=2 container=square variant=tonal scheme=primary} **Riservatezza.** I tuoi appunti vengono conservati in forma cifrata.
:::
```

Ogni voce dell’elenco nel blocco `features` diventa una scheda con un’icona, un titolo in grassetto e del testo. Trovi i nomi delle icone in [Icona](/it/components/inline/icon/).

## 5. Concludere con un invito all’azione

Aggiungi in fondo al file:

```markdown
## Prova il servizio oggi

I primi trenta giorni sono gratuiti. Non serve una carta di credito.

:::cta
[Crea un account](/getting-started/first-page/)
:::
```

Il blocco `cta` contiene esattamente un link. Scrivi il titolo e la spiegazione prima del blocco, in normale Markdown.

## 6. Compilare e aprire la pagina

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Apri `http://127.0.0.1:8000/product/`. La sezione iniziale mostra il titolo «I tuoi appunti, senza cercarli» e un pulsante. Più in basso trovi le tre schede e il pulsante «Crea un account». Apri le impostazioni con l’ingranaggio a destra nell’intestazione e prova il tema chiaro e quello scuro.

Arresta l’anteprima con `Ctrl+C`.

## Risoluzione dei problemi

| Messaggio | Soluzione |
| --- | --- |
| `MARKDOWN_CTA_LINK_REQUIRED` | Il blocco `cta` deve contenere esattamente un link. Sposta il titolo e il testo prima del blocco. |
| `MARKDOWN_BLOCK_UNCLOSED` | Manca una riga `:::` alla fine di un blocco. Controlla che ogni blocco sia chiuso. |
| `MARKDOWN_HERO_H1_REQUIRED`, `MARKDOWN_HERO_STRUCTURE_INVALID` | Rispetta l’ordine della sezione iniziale: un solo titolo `#`, poi il testo, i link e l’immagine. |

Trovi gli altri codici nel [riferimento degli errori](/it/reference/errors/content/).

## Passi successivi

- Aggiungi un’immagine alla sezione iniziale. Consulta la variante `layout=split` in [Hero](/it/components/layout/hero/).
- Scopri gli altri [blocchi per le landing page](/it/components/layout/landing-blocks/).
- Usa la landing page come pagina iniziale, come nel [sito di questa documentazione](/it/landing/).
