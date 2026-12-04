---
description: "Quando cambia l’indirizzo di una pagina, configura il reindirizzamento in redirects.json senza creare pagine Markdown segnaposto o scrivere PHP."
---

# Reindirizzamenti

Quando cambia un percorso pubblico, un reindirizzamento (`redirect`) mantiene funzionanti i vecchi link e porta il lettore a una pagina dal contenuto equivalente. In Docara portabile si dichiara la regola nei dati di ingresso della build.

## Collegare il file

Indica il file nella configurazione del sito:

```json
{
  "schema": "docara.site.v1",
  "redirects_file": "redirects.json"
}
```

Crea `redirects.json`:

```json
{
  "schema": "docara.redirects.v1",
  "version": 1,
  "redirects": [
    {
      "from": "guide/old-install",
      "to": "start"
    }
  ]
}
```

In `from` e `to` scrivi i percorsi senza la barra `/` iniziale o finale. Un `to` vuoto indica la pagina radice del `base_url` corrente. Il valore vuoto di `from` è riservato al reindirizzamento di lingua gestito dal sistema e non è ammesso nel file di progetto. Il generatore applica automaticamente `base_url`.

### Aprire una sezione della pagina

Se la vecchia pagina è diventata una sezione di un’altra pagina, aggiungi a `to` il frammento preceduto da `#`, come nell’indirizzo pubblico:

```json
{ "from": "components/tree-item", "to": "components/blocks/tree#nodo-dell-albero" }
```

Il lettore arriva direttamente al titolo «Nodo dell’albero». Il frammento può essere in qualsiasi lingua. Nelle URL pubbliche la build codifica i caratteri che lo richiedono (ad esempio `è` diventa `%C3%A8`). Il browser individua il titolo dal testo originale. La verifica `verify-static` fallisce se la pagina di destinazione non contiene un elemento con quell’`id`.

Con il routing simmetrico delle lingue, una fase di pubblicazione dedicata crea il reindirizzamento da `/` a `/<default_locale>/`. Se è attiva l’opzione `legacy_unprefixed_redirects`, crea anche i reindirizzamenti delle vecchie pagine prive di prefisso linguistico. Queste voci sono in `build_<environment>.docara/locale-routes.json`. Non occorre duplicarle in `redirects.json`.

## Cosa genera la build

Per ogni percorso di origine viene generato un file statico `index.html` che contiene:

- un link `canonical` alla destinazione, senza frammento;
- la direttiva `robots: noindex`;
- un reindirizzamento tramite meta refresh;
- un link visibile alla stessa destinazione.

Il file `build_<environment>.docara/redirects.json` registra inoltre lo SHA-256 del sorgente normalizzato in forma canonica, la lingua, `documentation_version`, `base_url`, l’output e gli URL finali. Questo riscontro serve a `verify-static` e alla pubblicazione. La formattazione del JSON e l’ordine delle voci non modificano l’hash.

La pagina statica di ripiego non determina lo stato HTTP `301` o `308`, che dipende dal server. Se la migrazione richiede uno di questi stati per la SEO, genera la regola del server dallo stesso elenco verificato e sottoponila a una verifica separata.

## Quando la build si interrompe

La build si ferma prima di svuotare la directory precedente se:

- la destinazione non corrisponde a una pagina generata;
- il percorso di origine coincide con una pagina, una directory, una risorsa o un percorso di servizio;
- origine e destinazione coincidono;
- la destinazione è l’origine di un altro reindirizzamento e forma una catena o un ciclo;
- la regola contiene un URL esterno, una query, un attraversamento di directory o una codifica non sicura;
- il frammento è vuoto o contiene uno spazio oppure un secondo `#`;
- il file attraversa il confine consentito mediante link simbolici o fisici oppure non rispetta lo schema.

Il generatore ordina in forma canonica sia il file di riscontro sia l’output. L’ordine delle voci nell’array di ingresso non modifica il risultato.

## Lingue

Un reindirizzamento non attesta che due pagine abbiano lo stesso contenuto. Per i vecchi URL mantieni il riferimento precedente oppure prepara una pagina nella stessa lingua in una variante separata del sito. Un rinvio a una lingua diversa solo per evitare un 404 può disorientare il lettore.

Dopo la modifica esegui:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Apri via HTTP sia l’URL di origine sia quello di destinazione, servendo la stessa build.

## Vedi anche

- [Menu e sezioni](/it/authoring/navigation/) per le modifiche agli indirizzi delle pagine
- [Sito multilingue](/it/authoring/multilingual-site/) per i percorsi senza prefisso linguistico
- [Codici di errore dei reindirizzamenti](/it/reference/errors/site/#reindirizzamenti)
