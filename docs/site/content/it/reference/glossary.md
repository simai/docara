---
description: "Glossario dei termini di Docara usati nella documentazione e nei messaggi di errore, dal file di blocco al manifest, dai componenti Smart alle ricevute di build."
tags: [glossario, termini, lock, manifest, preset]
---

# Glossario

Alcuni termini di Docara compaiono in inglese nei file, nelle impostazioni e nei messaggi di errore. Qui trovi per ciascuno una spiegazione e un collegamento per approfondire. Gli altri argomenti sono nel [Riferimento](/it/reference/).

## Progetto e impostazioni

- **Modello iniziale (template)** — insieme di file con cui `docara init` crea un progetto, per esempio `minimal` o `showcase`. Consulta [Modelli iniziali e ambiente](/it/start/templates/).

- **Metadati della pagina (front matter)** — blocco delimitato da due righe `---` all’inizio di un file Markdown. Contiene titolo, descrizione, tag e altre chiavi ammesse. Consulta [Markdown](/it/authoring/markdown/#metadati-della-pagina).

- **File di pagina (sidecar, `<page>.page.json`)** — file JSON facoltativo accanto alla pagina Markdown che contiene le impostazioni specifiche di quella pagina. Consulta [Sito, sezione e pagina](/it/settings/levels-and-inheritance/).

- **Vista della pagina (preset)** — `docs` per la documentazione con menu e sommario, `landing` per una pagina di destinazione senza questi elementi. Consulta [Regioni del layout](/it/settings/layout-and-regions/#due-tipi-di-pagina).

- **Ripristino (`$reset`)** — chiave che azzera un ramo delle impostazioni ereditate. Consulta gli [esempi di ereditarietà e ripristino](/it/settings/levels-and-inheritance/#esempi-di-ereditarietà-e-reset).

- **Schema** — schema JSON a cui deve conformarsi un file di configurazione, identificato dal suo campo `schema`. Consulta [Schemi JSON](/it/reference/schemas/).

- **Percorso e slug** — indirizzo di una pagina nel sito. Normalmente segue il percorso del file Markdown. Il campo `slug` nel file di pagina permette di cambiarlo. Consulta [Menu e sezioni](/it/authoring/navigation/).

- **base_url e site_url** — rispettivamente il percorso su cui è montato il sito nel server e il suo indirizzo pubblico completo. Consulta [Indirizzo del sito e motori di ricerca](/it/settings/site-address/).

- **Locale** — lingua del sito identificata da un tag BCP 47, per esempio `it`, `en` o `fr-CA`. La **lingua di riserva** fornisce le etichette dell’interfaccia che mancano nella lingua selezionata. Consulta [Sito multilingue](/it/authoring/multilingual-site/).

- **Titolarità dei file (ownership)** — elenco in `.docara/engine/ownership.json` che distingue i file del pacchetto Docara (**package-owned**) da quelli del progetto (**project-owned**). Un aggiornamento di Docara modifica soltanto i primi. Consulta [Aggiornare Docara](/it/build/update/).

- **Reindirizzamento** — pagina che, dal vecchio indirizzo, porta il lettore a quello nuovo. Consulta [Reindirizzamenti](/it/authoring/redirects/).

## Componenti e interfaccia

- **SIMAI Framework** — libreria d’interfaccia dai cui componenti Docara costruisce il sito. Il pacchetto Docara include una versione precisa della libreria.

- **File di blocco del Framework (`simai-framework.lock.json`)** — fissa la versione esatta di SIMAI Framework, i descrittori dei componenti e gli hash dei file usati dal sito. Consulta [File di blocco del Framework](/it/reference/framework-lock/).

- **Manifest (descrittore del componente)** — descrizione leggibile dalle macchine di un componente Smart, con parametri, stati, modelli, risorse e versione. La build lo usa per verificare la chiamata al componente. Consulta [Componenti Smart](/it/development/smart-components/).

- **Componente Smart** — elemento autonomo dell’interfaccia dotato di manifest, per esempio `ui.button` o `docara.navigation`. Consulta [Componenti Smart ui.*](/it/components/simai-framework/smart-ui/).

- **Componente Docara tipizzato** — blocco Docara con sintassi definita e parametri verificati, per esempio `:::card` o `:::steps`. Un **componente inline** funziona allo stesso modo all’interno di una riga di testo, come `:badge[...]`. Consulta [Come funzionano i componenti](/it/start/component-model/).

- **Proprietà e slot** — le proprietà sono i valori passati per nome nella chiamata, come `type=info`. Gli slot sono gli spazi destinati al contenuto interno, come il testo di un pulsante. La build verifica entrambi rispetto al descrittore.

- **Namespace e provider** — prefisso del nome di un componente (`ui.`, `docara.` o il nome del progetto) e responsabile di tutti i componenti con quel prefisso. Consulta [Componenti Smart](/it/development/smart-components/).

- **Renderer** — parte della build che trasforma Markdown o una chiamata a un componente in HTML.

- **Markdown nativo** — Markdown senza componenti, con titoli, elenchi, collegamenti, tabelle, codice e note a piè di pagina.

- **Stato del componente (ciclo di vita)** — `supported` indica un componente disponibile. `admission_pending`, `framework_gap` e `deferred` indicano che il componente non è ancora ammesso. Consulta [Catalogo dei componenti](/it/components/).

- **Ammissione di un componente** — verifica che autorizza l’uso di un componente SIMAI Framework in Docara. Controlla descrittore, parametri, modelli ed esempi rispetto alla versione fissata del Framework. Prima dell’ammissione lo stato è `admission_pending`.

- **Layout** — struttura che determina quali regioni contiene una pagina e cosa appare in ciascuna. Le cinque **regioni del layout** sono `header`, `sidebar`, `main`, `outline` e `footer`. Una **sezione** occupa una regione e un **blocco** occupa una sezione. Consulta [Regioni del layout](/it/settings/layout-and-regions/).

- **View Tree** — albero di markup verificabile di un layout o di una sezione. Usa tag, attributi e utilità di SIMAI Framework ammessi al posto di HTML arbitrario. Consulta [Composizione dell’interfaccia](/it/development/composition/).

- **Vista (view)** — variante di presentazione registrata per un componente o una sezione, descritta da un modello o da un albero di markup. Per esempio, `docara.navigation` ha le viste `header`, `tree` e `compact`. Consulta [Composizione dell’interfaccia](/it/development/composition/).

- **Struttura comune del sito (shell)** — parti condivise che circondano il testo della pagina: intestazione, menu, sommario, ricerca e piè di pagina. Un progetto può sostituirle mediante i binding. Consulta [Composizione dell’interfaccia](/it/development/composition/#elementi-dell-interfaccia-del-sito).

- **Binding dei dati** — fonte dei dati per un componente Smart della struttura comune, per esempio l’albero del menu per `docara.navigation`.

- **Atlante** — elenco di layout, sezioni, blocchi, viste e binding disponibili nel progetto. Si consulta con `docara atlas`. Vedi [Composizione dell’interfaccia](/it/development/composition/).

- **Hero e Surface** — la prima schermata di una pagina di destinazione e una fascia con uno stile comune che racchiude parte di una pagina. Un **overlay** è uno strato che scurisce l’immagine di sfondo per mantenere leggibile il testo. Consulta [Prima schermata](/it/components/layout/hero/) e [Surface](/it/components/layout/surface/).

## Build e verifiche

- **Ambiente di build** — nome dopo `build`, per esempio `local` o `production`. Il risultato viene scritto in `build_<environment>`. La produzione è il sito pubblico operativo e lo staging è la sua copia di prova prima del rilascio. Consulta [Costruire il sito](/it/build/php-only/).

- **Risorsa (asset)** — file richiesto oltre all’HTML, per esempio foglio di stile, script, carattere o immagine. La build copia le risorse usate e ne registra gli hash.

- **Runtime** — CSS e JavaScript di SIMAI Framework e dei componenti eseguiti nel browser del lettore. La versione esatta è fissata nel file di blocco del Framework.

- **Revisione** — versione esatta dei sorgenti in Git, identificata dall’hash di un commit. Il file di blocco del Framework fissa le revisioni di SIMAI Framework.

- **Artefatto** — risultato di una fase di distribuzione o di build, per esempio i file di un componente del Framework, un piano o il documento di una pagina.

- **Indirizzo canonico** — indirizzo principale della pagina per i motori di ricerca. Docara lo scrive in ogni pagina e lo rende assoluto se è configurato `site_url`. Consulta [Indirizzo del sito e motori di ricerca](/it/settings/site-address/).

- **Ricevuta di build** — file di servizio in `build_<environment>.docara/`, accanto al risultato. Registra cosa è stato costruito e da quali fonti. Le ricevute sono lette da `verify-static`, `build --page` e `inspect`.

- **Piano di pagina risolto** — impostazioni finali di una pagina dopo l’ereditarietà, con le loro fonti. Consulta [Schemi JSON](/it/reference/schemas/#piano-di-pagina-dopo-la-build).

- **Provenienza del valore** — registrazione del file che ha impostato ciascun valore. Consulta [Origine di un valore](/it/settings/levels-and-inheritance/#origine-del-valore).

- **Composition Recipe e Composition Document** — rispettivamente la descrizione della pagina che Docara passa al generatore di SIMAI Framework e l’albero completo della pagina che il generatore restituisce. Consulta [Architettura](/it/development/architecture/).

- **verify-static** — comando che verifica la directory generata, comprese pagine, collegamenti e ancore, risorse, ricerca e ricevute. Consulta [Verificare la build](/it/build/verify/).

- **Fail closed** — regola per cui dati non validi interrompono la build, senza tentare di indovinare l’intenzione dell’autore. Consulta [Sicurezza](/it/reference/security-and-errors/).

- **Hash (SHA-256)** — impronta del contenuto di un file. La build la usa per rilevare le modifiche.

## Sviluppo

- **Dry-run e applicazione vincolata all’hash** — il comando mostra un piano di modifica e il suo identificatore, quindi applica esattamente quel piano. Se cambiano i file di input, l’applicazione viene rifiutata. Consulta [SDK per sviluppatori e agenti IA](/it/development/developer-sdk/).

- **Anteprima** — build di una pagina, una regione o un componente nella directory `.docara-preview/` per verificarne il risultato. L’anteprima non viene pubblicata: `verify-static` la rifiuta. Consulta [Composizione dell’interfaccia](/it/development/composition/#anteprima).

- **Fixture** — esempio verificabile di una chiamata a un componente, usato dai test per confrontare il risultato.

- **SDK e MCP** — comandi per sviluppatori e agenti IA (`inspect`, `schema`, `scaffold`, `validate`, `preview`, `test`, `qa`) e adattatore facoltativo che espone gli stessi comandi tramite il protocollo MCP. Consulta [SDK per sviluppatori e agenti IA](/it/development/developer-sdk/).
