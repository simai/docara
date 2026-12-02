---
description: "Ricerca nel browser: attivazione, esclusione delle pagine, contenuto dell'indice, sinonimi con i tag, link alla ricerca e risoluzione dei problemi."
tags: [ricerca, search, indice, sinonimi, tag]
---

# Ricerca

Docara costruisce l'indice di ricerca insieme al sito statico. La ricerca avviene nel browser senza inviare richieste a servizi esterni e senza richiedere un database sul server.

## Attivazione

Aggiungi la configurazione a `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

- `enabled` mostra il pulsante e la finestra di ricerca nelle pagine dell'ambito corrente;
- `indexed` include nell'indice le pagine dell'ambito.

Entrambe le impostazioni si ereditano tramite `section.json` e il file della pagina. Il ramo supporta `$reset` come branding, layout, navigation e settings (vedi [l'esempio](/it/settings/levels-and-inheritance/#ricerca)). Modificare le impostazioni di ricerca richiede una build completa.

## Escludere pagine

Per escludere un'intera sezione dai risultati, imposta nel suo `section.json`:

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

`navigation.hidden` e `search.indexed` agiscono separatamente. Una pagina nascosta dal menu può restare raggiungibile con un link diretto e tramite la ricerca. Entrambe le impostazioni lasciano pubblici i file statici generati, inclusi la pagina HTML e l'indice JSON. Evita quindi di pubblicare dati riservati in un sito portabile.

Se una lingua ha la ricerca attiva ma tutte le sue pagine sono escluse, la build si interrompe con `SEARCH_INDEX_LOCALE_EMPTY` prima di cancellare l'output precedente.

## Contenuti indicizzati

L'indice comprende:

- titolo e descrizione della pagina;
- tag `tags` all'inizio della pagina;
- percorso delle sezioni ricavato dallo stesso albero che alimenta il menu;
- titoli Markdown;
- testo visibile di paragrafi, elenchi, tabelle e blocchi di codice;
- attributi testuali dei componenti Smart: `title`, `text`, `supporting-text`, `label` e `description`.

Il testo proviene dalla pagina generata e la ricerca non richiede un elenco separato di componenti. Restano esclusi `script`, `style`, `template`, nodi nascosti (`hidden`, `aria-hidden="true"`) e parametri tecnici. Menu, indice della pagina, percorso di navigazione e link tra le pagine usano lo stesso albero del percorso indicizzato.

## Sinonimi tramite i tag

La ricerca trova le parole presenti nella pagina. Se i lettori usano termini diversi, ad esempio «deploy» per «pubblicazione» o «pittogramma» per «icona», aggiungili come `tags` all'inizio della pagina:

```markdown
---
tags: [deploy, pubblicazione, rilascio]
---

# Pubblicazione del sito
```

I tag entrano nell'indice. Una pagina con un tag corrispondente alla ricerca precede quelle in cui la parola compare soltanto nel corpo o nei sottotitoli, ma segue quelle che la contengono nel titolo. I tag non compaiono nella pagina.

Un tag è una parola o un gruppo di parole separate da `-`. Può contenere lettere minuscole di qualsiasi alfabeto, cifre, `.`, `_` e `-`, ad esempio `rilascio`, `i18n` o `material-symbols`. Maiuscole e spazi causano `FRONT_MATTER_TAG_INVALID`. La ricerca confronta il prefisso: il tag `icone` corrisponde alla ricerca «icon», ma non a «icona». Aggiungi come tag separati le forme utili.

## Ricerca nel browser

La finestra usa `sf-search` di SIMAI Framework. Docara fornisce i risultati della lingua corrente, ordinati per titolo, tag, sottotitoli e testo. L'indice si carica alla prima ricerca. Premi «Cerca», `Cmd/Ctrl + K` oppure `/`, inserisci almeno due caratteri e usa le frecce e Invio per aprire una pagina. Su schermi larghi un estratto a destra mostra il contesto della corrispondenza. Le ultime ricerche vengono memorizzate nel browser. Escape cancella la ricerca; se il campo è vuoto chiude la finestra e riporta il focus sul pulsante.

### Link per aprire la ricerca

Per aprire la finestra da un link nel testo, usa `#docara-search` come destinazione Markdown:

```markdown
Non hai trovato la risposta? [Apri la ricerca](#docara-search).
```

Puoi usarlo in un paragrafo, un elenco, un pulsante Hero o una CTA. La build genera un link alla pagina iniziale della lingua con l'attributo `data-docara-search-open`. Lo script `_docara/search.js` lo intercetta e apre la finestra come il pulsante «Cerca». Senza JavaScript o con `search.enabled: false`, il link conduce alla pagina iniziale. La stessa destinazione è disponibile nella [pagina 404 integrata](/it/build/hosting/#pagina-404).

La ricerca normalizza maiuscole e minuscole, Unicode e le lettere russe `е/ё`. Ordina i risultati per titolo, `tags`, sottotitoli, descrizione e testo principale. Si tratta di una ricerca locale a testo integrale per prefisso. Non include correzione dei refusi, analisi morfologica o ricerca semantica tramite IA.

## Risolvere i problemi di ricerca

1. Controlla che il piano risolto della pagina contenga `search.enabled: true`.
2. Verifica che esistano `_docara/search-index.json` e `_docara/search.js`.
3. Esegui `php vendor/bin/docara verify-static build_production`.
4. Correggi il primo errore di ricerca segnalato e ricompila il sito.

«Nessun risultato» indica una ricerca riuscita senza corrispondenze. «Ricerca temporaneamente non disponibile» indica che l'indice non è stato caricato o che viola il contratto previsto.

## Vedi anche

- [Metadati della pagina](/it/authoring/markdown/#metadati-della-pagina) — dove impostare `tags`
- [Codici di errore della ricerca](/it/reference/errors/site/#ricerca)
- [Menu e sezioni](/it/authoring/navigation/) — pagine nascoste e ricerca
