---
description: "Schemi JSON dei file di configurazione e di servizio di Docara. La tabella indica lo schema di ciascun file e le verifiche aggiuntive eseguite durante la build."
---

# Schemi JSON

Ogni file di configurazione o di servizio di Docara ha uno schema JSON. Docara usa JSON Schema Draft 2020-12 e rifiuta campi sconosciuti, valori del tipo sbagliato e percorsi non sicuri.

| Identificatore dello schema | File | Funzione |
| --- | --- | --- |
| `docara.site.v1` | `docara.json` | Impostazioni del sito |
| `docara.section.v1` | `section.json` | Impostazioni ereditate dalla sezione |
| `docara.page.v1` | `<page>.page.json` | Impostazioni di una singola pagina |
| `docara.redirects.v1` | Il file indicato in `redirects_file` | Reindirizzamenti interni |
| `docara.redirect_receipt.v2` | `build_<environment>.docara/redirects.json` | Risultato dei reindirizzamenti, con lingua, direzione di scrittura e testo di ogni destinazione. La verifica accetta anche le ricevute v1 delle versioni precedenti. |
| `docara.component_call.v1` | Una chiamata normalizzata a un componente | Formato dell’identificatore e dei parametri. Si possono richiamare soltanto componenti ammessi. |
| `docara.framework_lock.v1` | `simai-framework.lock.json` | Versioni fissate del runtime, dei descrittori dei componenti e delle risorse |
| `https://schemas.simai.io/docara/component-catalog-entry/v1` | Una voce nei sorgenti del pacchetto | Una voce del catalogo dei componenti |
| `https://schemas.simai.io/docara/typed-component-definition/v1` | `resources/component-catalog/typed/*.json` | Descrittore di un componente tipizzato |
| `docara.effective_component_catalog.v1` | `_docara/component-catalog.json` | Catalogo dei componenti di una specifica build |
| `docara.search_index.v1` | `_docara/search-index.json` | Indice della ricerca locale |
| `docara.lang.v1` | `content/<locale>/lang.json` | Etichette condivise dell’interfaccia di una lingua |
| `docara.translation_lock.v1` | `translations.lock.json` | Hash delle traduzioni accettate, livello di revisione ed esclusioni |
| `docara.translation_status.v1` | `build_<environment>.docara/translation-status.json` | Rapporto deterministico sulle pagine e sulle chiavi di una lingua |
| `docara.documentation_source.v1` | JSON dai sorgenti del progetto o da un provider integrato | Contratto pubblico degli elementi descritti nella documentazione |
| `docara.documentation_lock.v1` | `documentation.lock.json` | Collegamenti accettati fra pagine, esempi e impronte dell’API sorgente |
| `docara.documentation_status.v1` | `build_<environment>.docara/documentation-status.json` | Rapporto che indica se la documentazione è aggiornata rispetto al codice sorgente |
| `docara.authoring.v1` | `docara.authoring.json` | [Profili delle pagine](/it/authoring/page-profiles/) per `docara validate page` |

Un altro file di progetto, `page-weight.json`, non ha uno schema Docara. Definisce i limiti di peso delle pagine per lo script `verify-page-weight.php`, descritto in [Verificare la build](/it/build/verify/). Per il formato di `redirects.json` consulta [Reindirizzamenti](/it/authoring/redirects/). Per `lang.json` consulta [Etichette dell’interfaccia](/it/reference/lang-json/).

## Esempi verificati

Configurazione minima valida di un sito:

<!-- docara-example valid schema=site.schema.json -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json"
}
```

Configurazione non valida con un campo sconosciuto:

<!-- docara-example invalid schema=site.schema.json error=SCHEMA_VALIDATION_FAILED -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "unknown_setting": true
}
```

Il secondo esempio serve a mostrare l’errore previsto. Evita di copiarlo nel progetto.

## Campi e livelli

[Impostazioni di sito, sezione e pagina](/it/settings/levels-and-inheritance/) spiega quali campi sono disponibili a ogni livello, come si ereditano e quali sono i valori predefiniti. Le tabelle complete dei tipi e delle regole di validazione si trovano nei riferimenti a [docara.json](/it/reference/docara-json/) e a [section.json e page.json](/it/reference/section-and-page/).

Un ramo della configurazione di presentazione deve contenere almeno un campo: `{}` e `[]` vengono rifiutati. Per azzerare esplicitamente un ramo usa `{"$reset": true}`, anche insieme a nuovi campi dello stesso ramo. Le impostazioni iniziali, come la ricerca attiva, provengono dal `docara.json` distribuito con il progetto.

## Catalogo dei componenti della build

Il catalogo leggibile dalle macchine riunisce Markdown standard, componenti Docara tipizzati e componenti Smart ammessi dalla versione fissata di SIMAI Framework. Le voci che descrivono requisiti indicano le funzionalità non disponibili senza fornire una sintassi per richiamarle.

La radice del catalogo contiene i dati immutabili sulla versione di SIMAI Framework e sul provider, le voci ordinate, `content_sha256` e un breve elenco dei limiti del catalogo. Parametri, stati, vincoli ed esempi si trovano nelle voci sorgente e negli esempi di riferimento consultabili nel [catalogo dei componenti](/it/components/).

`_docara/component-catalog.json` è un risultato della build. L’autore non lo modifica. Per ampliare l’insieme dei componenti Smart non si può intervenire su questo file, sul Markdown o sul JSON di presentazione.

## Piano di pagina dopo la build

Prima di scrivere l’HTML, Docara calcola per ogni pagina un piano che permette di risalire all’origine di ciascun valore.

Il file `build_<environment>.docara/resolved-page-plans.json`, una ricevuta accanto alla directory del risultato, contiene un array di pagine con i dati seguenti.

| Campo | Significato |
| --- | --- |
| `resolved_page_plan.configuration` | Configurazione risultante dall’ereditarietà |
| `trace` | File di input con ruolo, schema e SHA-256 |
| `provenance` | File da cui proviene ciascun valore |
| `canonical_hash` | Hash del piano canonico |
| `component_runtime` | Chiamate ai componenti e piano delle risorse |
| `output`, `url` | Percorsi fisici e pubblici |
| `declarative.plan.schema` | Versione del piano completo `docara.resolved_render_plan.v2` |
| `declarative.plan.layout.view_tree` | Struttura del layout verificata e risolta |
| `declarative.plan.regions.*[].slots` | Slot denominati di una sezione |
| `declarative.plan.regions.*[].blocks` | Chiamate ai blocchi con identificatore stabile, slot e componente Smart |
| `declarative.plan.diagnostics` | Risultato della composizione e della verifica del View Tree |

Il piano generato serve alla diagnostica e all’integrazione. Per apportare una modifica, intervieni sul Markdown o sul JSON e ricostruisci il sito.

In `configuration` trovi i valori effettivi di `/reading/breadcrumbs`, `/reading/toc`, `/reading/toc_depth` e `/reading/previous_next`. La loro origine è in `provenance`. Il percorso di navigazione, il sommario e i collegamenti alle pagine adiacenti vengono calcolati in modo deterministico a partire dal contenuto e dalla struttura canonica del sito e non sono impostazioni modificabili del piano.

## Verifiche oltre lo schema

Lo schema verifica il formato del file. Durante la build Docara controlla anche:

- che i percorsi esistano e rimangano nelle directory previste;
- i collegamenti simbolici e le directory di output riservate;
- tipo, dimensioni e hash dei file del marchio;
- la validità del file di blocco di SIMAI Framework e l’immutabilità dei riferimenti di versione;
- i descrittori dei componenti, i parametri, le dipendenze e la disposizione delle risorse;
- l’appartenenza delle pagine a una lingua dichiarata, i tag BCP 47, la separazione delle directory delle lingue, i cicli nelle lingue di riserva, `locales.missing_page_policy` e il valore separato di `documentation_version`;
- che le destinazioni dei reindirizzamenti esistano, che non ci siano duplicati, catene o cicli e che gli indirizzi restino sotto `base_url`;
- che due pagine non scrivano nello stesso file.

Anche un JSON conforme allo schema può quindi causare un errore di build se un file esterno o una regola del progetto non supera queste verifiche.
