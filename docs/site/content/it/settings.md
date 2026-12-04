---
description: "Configura un sito Docara e verifica il risultato: livelli delle impostazioni, indirizzo, SEO e GEO, identità visiva, layout, ricerca e preferenze di lettura."
tags: [impostazioni, configurazione, sito, docara-json]
---

# Configurare il sito

Docara verifica i file JSON che definiscono le impostazioni su tre livelli: sito (`docara.json`), sezione (`section.json`) e pagina (`<page>.page.json`). Scegli il livello in base alla modifica, aggiorna il file corrispondente e controlla il piano risultante della pagina.

## Argomenti

- [Sito, sezione e pagina](/it/settings/levels-and-inheritance/) spiega cosa definire a ogni livello, come funziona l’ereditarietà, come azzerare un’impostazione e come risalire al valore di origine.
- [Indirizzo del sito e motori di ricerca](/it/settings/site-address/) descrive `base_url`, `site_url`, `sitemap.xml`, `robots.txt` e `llms.txt`.
- [SEO e GEO](/it/settings/seo-and-geo/) spiega come motori di ricerca e assistenti IA trovano il sito e quali impostazioni verificare prima di pubblicare.
- [Identità visiva e tema](/it/settings/branding-and-theme/) comprende logo, nome, favicon, colori e schema chiaro o scuro.
- [Regioni del layout](/it/settings/layout-and-regions/) comprende tipo di pagina, larghezza, barre di scorrimento, intestazione, menu, indice e piè di pagina.
- [Ricerca](/it/settings/search/) descrive l’indice, l’esclusione di pagine e i sinonimi.
- [Navigazione durante la lettura](/it/settings/reading/) comprende percorso di navigazione, indice e link alle pagine adiacenti.
- [Preferenze del lettore](/it/settings/reader-preferences/) spiega come il lettore può scegliere tema, dimensione del carattere e larghezza del testo.

Per lingue e traduzioni consulta [Sito multilingue](/it/authoring/multilingual-site/). Per la navigazione consulta [Menu e sezioni](/it/authoring/navigation/). Trovi l’elenco completo dei campi con tipi e valori predefiniti nelle pagine di riferimento di [docara.json](/it/reference/docara-json/) e di [section.json e page.json](/it/reference/section-and-page/).

## Procedura di modifica

1. Cerca il campo nella documentazione di riferimento e controlla a quali livelli puoi definirlo.
2. Aggiorna `docara.json`, il file `section.json` più vicino, il file della pagina o i metadati Markdown rispettando lo schema.
3. Esegui `docara doctor`, genera una singola pagina con `build --page` e lancia `verify-static`. Se hai modificato la struttura generale, genera l’intero sito.
4. Se il valore differisce da quello previsto, trovane l’origine nel [piano della pagina](/it/settings/levels-and-inheritance/#origine-del-valore).
