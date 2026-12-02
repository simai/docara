---
description: "Campi di section.json e page.json con descrizione, valore predefinito, tipo e regola di validazione, campi di presentazione condivisi e metadati Markdown."
tags: [section-json, page-json, front-matter, configurazione, campi]
---

# section.json e page.json

Il file `section.json` configura una sezione, compresa la sua pagina di panoramica adiacente e tutte le pagine della directory. Il file `<page>.page.json` personalizza una singola pagina e permette anche di definirne `description` e `slug`. Consulta [Sito, sezione e pagina](/it/settings/levels-and-inheritance/) per le regole di ereditarietà e azzeramento.

## Come leggere le tabelle dei campi

La build genera le tabelle dallo schema JSON. Quando un campo manca, si applica il valore del livello superiore, dal file `section.json` più vicino tra le directory superiori o dal file `docara.json`. La voce del valore predefinito sotto la descrizione riporta il valore integrato di Docara se nessun livello imposta il campo. Nei dettagli tecnici trovi tipo, regola di validazione e posizione nello schema.

## section.json

### Impostazioni generali

:::schema_reference {schema=section scope=section fields=schema,version,title,locale,preset}
:::

### Aspetto

:::schema_reference {schema=section scope=section fields=branding,settings,layout}
:::

### Menu, lettura e ricerca

:::schema_reference {schema=section scope=section fields=navigation,header_navigation,reading,search}
:::

### Esempi e codice

:::schema_reference {schema=section scope=section fields=examples,code}
:::

## page.json

### Impostazioni generali

:::schema_reference {schema=page scope=page fields=schema,version,title,description,slug,locale,preset}
:::

### Aspetto

:::schema_reference {schema=page scope=page fields=branding,settings,layout}
:::

### Menu, lettura e ricerca

:::schema_reference {schema=page scope=page fields=navigation,header_navigation,reading,search}
:::

### Esempi e codice

:::schema_reference {schema=page scope=page fields=examples,code}
:::

## Campi di presentazione condivisi

Questi gruppi sono identici su tutti e tre i livelli. La tabella proviene da `presentation.schema.json`.

:::schema_reference {schema=presentation scope=shared}
:::

## Metadati Markdown

Il blocco dei metadati iniziali (front matter) di una pagina Markdown accetta soltanto le chiavi `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile` e `composition_recipe`. Per il significato di ciascuna chiave, consulta [Metadati della pagina](/it/authoring/markdown/#metadati-della-pagina).
