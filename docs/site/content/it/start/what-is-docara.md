---
description: Scopri a cosa serve Docara, i suoi limiti, i requisiti di compilazione e le differenze rispetto a VitePress, Docusaurus e MkDocs.
tags: [docara, introduzione, confronto, vitepress, docusaurus, mkdocs, requisiti]
---

# Che cos’è Docara?

Docara è un generatore di siti statici di documentazione. Scrivi le pagine in Markdown e definisci le impostazioni in pochi file JSON. Docara genera menu, ricerca, indici, collegamenti alla pagina precedente e successiva ed esempi interattivi. L’interfaccia usa i componenti di [SIMAI Framework](https://github.com/simai/ui). Il risultato è un insieme di file HTML, CSS e JavaScript pubblicabili su qualsiasi hosting web.

Docara è distribuito come pacchetto Composer open source `simai/docara`, con licenza Apache 2.0. Puoi utilizzare gli stessi sorgenti anche per creare landing page. Sono disponibili due layout: documentazione (`docs`) e landing page (`landing`).

## Quando scegliere Docara

- Il tuo gruppo lavora con PHP e Composer e preferisce evitare una pipeline di compilazione separata per il frontend o la manutenzione di un tema personalizzato.
- Vuoi generare tutto il sito a partire dai file del repository e pubblicare una cartella statica senza database né codice lato server.
- Ti occorre una validazione rigorosa. Un campo di configurazione sconosciuto o un parametro errato di un componente interrompe la compilazione. Prima della pubblicazione, [`verify-static`](/it/build/verify/) individua link interrotti, ancore inesistenti e file mancanti nella cartella di output.
- Il sito comprende più lingue, anche con scrittura da destra a sinistra. Ogni lingua ha pagine, testi dell’interfaccia e URL propri.
- Vuoi mantenere un’interfaccia coerente con gli altri prodotti che utilizzano SIMAI Framework.

## Limiti

- **Sito statico.** Il server non esegue il codice PHP del progetto. Docara non gestisce moduli, autenticazione o altri servizi lato server.
- **HTML e script nelle pagine.** Docara non ammette HTML grezzo nel Markdown. Per estendere le pagine si usano componenti validati con parametri definiti in anticipo.
- **Una versione della documentazione per compilazione.** Compila ogni versione del prodotto nella propria cartella. Non c’è un selettore di versione integrato.
- **Ricerca semplice.** Il browser cerca le parole per prefisso. Non corregge i refusi e non analizza le forme grammaticali. Puoi definire sinonimi con i tag delle pagine.
- **Catalogo di componenti delimitato.** Usa i componenti del [catalogo](/it/components/). Per aggiungerne uno, uno sviluppatore deve seguire la [procedura di validazione](/it/development/smart-components/).
- **Lingue dei modelli.** Il modello `showcase` è disponibile solo in russo. Il modello `minimal` crea siti in inglese o in russo.

## Requisiti

Sul computer o sul server che esegue la compilazione occorrono:

- PHP 8.2 o successivo con le estensioni `ctype`, `dom`, `intl`, `json`, `libxml` e `mbstring`.
- Composer.
- Node.js 20 o successivo, accessibile con il comando `node`. I comandi che non compilano il sito possono essere eseguiti senza Node.js.

Il pacchetto Docara include una versione precisa di SIMAI Framework. Non occorre installarla separatamente. Dopo la compilazione basta un server di file statici. L’hosting non richiede PHP, Composer o Node.js.

Per leggere la documentazione usa un browser moderno. Docara e SIMAI Framework utilizzano funzionalità supportate da Chromium, Gecko e WebKit. Le funzionalità specifiche di un solo motore sono miglioramenti facoltativi.

## Confronto con altri generatori

Tutti e quattro gli strumenti generano siti statici da Markdown. Le differenze principali riguardano l’ambiente di compilazione e il modo di estendere le pagine.

| | Docara | VitePress | Docusaurus | MkDocs |
| --- | --- | --- | --- | --- |
| Ambiente di compilazione | PHP, Composer e Node.js | Node.js | Node.js | Python |
| Formato delle pagine | Markdown con configurazione JSON | Markdown con componenti Vue | Markdown e MDX con componenti React | Markdown con configurazione YAML |
| Interfaccia | SIMAI Framework | Tema Vue predefinito | Tema React predefinito | Temi come Material for MkDocs |
| Estensioni | Componenti con parametri validati | Componenti Vue e plugin Vite | Plugin e componenti React | Plugin Python |
| Versioni della documentazione | Una compilazione per versione | Gestione manuale | Supporto integrato | Plugin di terze parti |
| Ricerca | Integrata nel browser | Integrata o tramite servizio esterno | Servizio esterno o plugin | Integrata nel browser |

Docara è adatto ai progetti che utilizzano già PHP e SIMAI Framework o che preferiscono verificare la struttura in fase di compilazione anziché scrivere JavaScript nelle pagine. Se il tuo gruppo usa Vue o React e vuole integrare componenti interattivi propri, VitePress o Docusaurus potrebbero essere più adatti. Chi lavora soprattutto in Python potrebbe preferire MkDocs.

## Vedi anche

- [Primi passi](/it/start/): dalla scelta dello strumento alla prima compilazione.
- [Guida rapida](/it/start/quick-start/): crea il tuo primo sito in quattro passaggi.
- [File del progetto](/it/start/project-files/): esplora la struttura delle cartelle.
- [Come funzionano i componenti](/it/start/component-model/): combina Markdown e componenti.
