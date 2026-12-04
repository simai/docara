---
description: "Tutti i campi di docara.json con descrizione, valore predefinito, tipo e regola di validazione. Le tabelle sono generate dallo schema JSON durante la build."
tags: [docara-json, configurazione, campi, schema]
---

# docara.json

Il file `docara.json` configura l’intero sito. Solo a questo livello puoi impostare la radice dei contenuti, gli indirizzi di base e pubblico, il registro delle lingue e le regole dei percorsi, la versione della documentazione, il file dei reindirizzamenti, le preferenze del lettore, il file di blocco del Framework e lo spazio dei nomi dei componenti Smart del progetto. Le impostazioni di presentazione, menu e lettura diventano i valori predefiniti per tutte le pagine.

## Come leggere le tabelle dei campi

Le tabelle vengono generate dallo schema JSON e dal codice di Docara durante la build. Comprendono tutti i campi di `docara.json`. Sotto la descrizione, la voce del valore predefinito indica cosa usa Docara se il campo è assente. Se la voce manca, non esiste un valore predefinito: il campo è obbligatorio oppure, in sua assenza, la funzionalità rimane disattivata. I dettagli tecnici indicano tipo, regola di validazione e posizione nello schema.

Le impostazioni di presentazione, menu e lettura si possono definire anche in [section.json e page.json](/it/reference/section-and-page/). Consulta [Sito, sezione e pagina](/it/settings/levels-and-inheritance/) per capire come funzionano i livelli e l’ereditarietà.

## Impostazioni generali

:::schema_reference {schema=site scope=site fields=schema,version,title,preset,framework_lock,content_root,documentation_version}
:::

## Indirizzo e pubblicazione

Consulta [Indirizzo del sito e motori di ricerca](/it/settings/site-address/).

:::schema_reference {schema=site scope=site fields=base_url,site_url,discovery,redirects_file,not_found,page_transforms,portal}
:::

## Lingue e traduzioni

Consulta [Lingue e percorsi del sito multilingue](/it/authoring/multilingual-site/).

:::schema_reference {schema=site scope=site fields=locale,default_locale,authoring_locale,locales,locale_routing,translation_tracking}
:::

## Aspetto

Consulta [Identità visiva e tema](/it/settings/branding-and-theme/) e [Regioni del layout](/it/settings/layout-and-regions/).

:::schema_reference {schema=site scope=site fields=theme,branding,settings,layout,effects}
:::

## Menu, lettura e ricerca

Consulta [Menu e sezioni](/it/authoring/navigation/), [Navigazione durante la lettura](/it/settings/reading/), [Ricerca](/it/settings/search/) e [Preferenze del lettore](/it/settings/reader-preferences/).

:::schema_reference {schema=site scope=site fields=navigation,header_navigation,header,reading,search,reader_preferences}
:::

## Esempi, codice ed estensioni

:::schema_reference {schema=site scope=site fields=examples,code,documentation_tracking,smart}
:::
