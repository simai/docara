# Scrivere le pagine

In Docara i file del progetto sono la fonte dei contenuti. Il Markdown definisce il testo e la struttura delle pagine. I file JSON configurano il sito, le sezioni e le singole pagine. Da questi sorgenti la build genera HTML, indice di ricerca e file di riscontro per la verifica.

:::card
## Da dove iniziare

Scrivi la prima versione in Markdown. Aggiungi impostazioni JSON quando devi modificare l’aspetto o la navigazione. Se Markdown non basta, scegli un componente e copia la sintassi dalla sua pagina di riferimento.

:::

## Percorso per gli autori

1. [Scrivi una pagina in Markdown](/it/authoring/markdown/) con titoli, elenchi, link, tabelle, codice e metadati.
2. [Organizza le pagine nel menu](/it/authoring/navigation/) scegliendo sezioni, ordine, pagine nascoste e navigazione principale.
3. Se pubblichi in più lingue, configura un [sito multilingue](/it/authoring/multilingual-site/).
4. Se cambi l’indirizzo di una pagina, [dichiara un reindirizzamento](/it/authoring/redirects/).
5. Se necessario, attiva la verifica dei [profili di pagina](/it/authoring/page-profiles/) e della [documentazione rispetto alle versioni del prodotto](/it/authoring/documentation-tracking/).
6. Se Markdown non basta, [trova un componente](/it/components/).
7. Verifica che le pagine siano [accessibili a tutti](/it/authoring/accessibility/).
8. Personalizza l’aspetto nella [configurazione del sito](/it/settings/), poi [genera e verifica il risultato](/it/build/verify/).

## Modificare i sorgenti

A ogni build Docara rigenera le directory `build_*`, i file di riscontro in `build_*.docara/` (tra cui `resolved-page-plans.json` e `redirects.json`) e `_docara/component-catalog.json`. Per correggere l’output, modifica il sorgente Markdown o JSON e ripeti la build.

## Documentazione e landing page

Le pagine di documentazione (`docs`) e le landing page (`landing`) condividono il formato dei contenuti, la versione di SIMAI Framework e le regole di sicurezza. Cambia la presentazione: la documentazione include menu e indice, mentre la landing page lascia spazio al contenuto principale. Consulta [Regioni del layout](/it/settings/layout-and-regions/).
