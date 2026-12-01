---
description: Scegli un modello per init, scopri quali file crea e prepara e verifica l’ambiente di compilazione.
tags: [init, modello, progetto-iniziale]
---

# Modelli e ambiente di sviluppo

Il comando `init` della [guida rapida](/it/start/quick-start/) crea un progetto a partire da un modello. Qui trovi i criteri per sceglierlo, i file che crea e le istruzioni per preparare la compilazione.

## Scegliere un modello

`init` accetta due opzioni principali: `--template` (`-t`) seleziona il modello e `--lang` (`-l`) la lingua dei contenuti. Per impostazione predefinita, `--template=minimal --lang=en` crea un piccolo sito funzionante in inglese. Scegli il modello alla prima chiamata a `init` ([passaggio 1 della guida rapida](/it/start/quick-start/#1-creare-un-progetto)). Se il progetto esiste già, `init` si interrompe.

```bash
# Piccolo sito in inglese (predefinito)
php vendor/bin/docara init .

# Lo stesso sito in russo
php vendor/bin/docara init . --lang=ru

# Catalogo dei componenti, landing page, guide annidate ed esempi Smart
php vendor/bin/docara init . --template=showcase --lang=ru

# Sito del set di componenti di SIMAI Framework con identificativo «view»
php vendor/bin/docara init . --template=set --set=view --lang=ru
```

| Modello | Contenuto | Lingue |
| --- | --- | --- |
| `minimal` | Pagina iniziale, pagina di scrittura (Markdown, codice, tabelle e `:::example`) e pagina di componenti (avviso, pulsante e componente JSON `:::ui.button`) | `en`, `ru` |
| `showcase` | Catalogo di componenti, landing page, guide annidate ed esempi di componenti Smart del progetto | `ru` |
| `set` | Sito di un set di componenti di SIMAI Framework: panoramica, integrazione, componenti, demo e cronologia delle modifiche | `en`, `ru` |

Il modello `showcase` è disponibile solo in russo. Con `--template=showcase --lang=en`, il comando segnala un errore prima di scrivere alcun file.

## Sito di un set di componenti

Il modello `set` genera la documentazione di un set di componenti di SIMAI Framework. Il menu presenta cinque sezioni in quest’ordine:

| Sezione | Pagina | Cosa personalizzare |
| --- | --- | --- |
| Panoramica | `index.md` | La tabella dei componenti e la licenza |
| Integrazione | `connection.md` | La tabella delle versioni. L’esempio di integrazione contiene già l’identificativo del set |
| Componenti | `components/` | Una pagina per componente al posto dell’esempio `first-component.md` |
| Demo | `demos/` | Le pagine con schermate realizzate con i componenti |
| Cronologia | `changes.md` | Una sezione per ogni versione del set |

`--set` corrisponde all’identificativo nel file `set.json` del set, ad esempio `view`. Il modello lo inserisce in `data-sf-sets`, in `SF_BOOT_CONFIG` e nei titoli. In assenza di questa opzione usa `my-set`. Prima di scrivere file, `init` rifiuta gli identificativi contenenti maiuscole o spazi. Al posto delle quattro cartelle abituali per tipo di pagina, `docara.authoring.json` associa un tipo a ogni sezione: landing page per la pagina iniziale, riferimento per componenti e cronologia, articolo per integrazione e demo.

Se in `simai-framework.lock.json` è bloccata la versione del pacchetto del set, il blocco `shell.set-passport` nella regione `footer` aggiunge i dati della versione al piè di pagina. Consulta le [informazioni sul set di componenti nel piè di pagina](/it/settings/layout-and-regions/#informazioni-sul-set-di-componenti-nel-piè-di-pagina).

## Ambiente di compilazione

Docara comprende una distribuzione a versione fissa di SIMAI Framework e l’ambiente di esecuzione di Composition Recipe. Non servono una copia separata del Framework né una variabile d’ambiente per individuarla.

Node.js deve essere accessibile con il comando `node`. Se l’eseguibile si trova altrove, imposta `export DOCARA_NODE_BINARY=/percorso/di/node` nell’ambiente di compilazione, comprese le verifiche automatiche e gli aggiornamenti di Docara.

Per verificare l’installazione senza compilare, esegui questi due comandi. `capabilities` mostra versione e funzionalità disponibili. `doctor` verifica lo stato dei contratti del progetto.

```bash
php vendor/bin/docara capabilities --json
php vendor/bin/docara doctor --json
```

## Aggiornamento

Esegui `php vendor/bin/docara upgrade` per aggiornare Docara. Per ripristinare l’ultima versione verificata, usa `php vendor/bin/docara upgrade --rollback=latest`. Procedura e controlli sono descritti in [Aggiornare Docara](/it/build/update/).

## File creati dal modello

Il modello `minimal` con `--lang=ru` crea i seguenti file:

```text
docara.json
docara.authoring.json
AGENTS.md
composer.json
composer.lock
vendor/
redirects.json
simai-framework.lock.json
assets/
contracts/
.docara/
  engine/
content/
  ru/
    section.json
    lang.json
    index.md
    index.page.json
    writing.md
    writing.page.json
    components.md
    components.page.json
    getting-started/
    how-to/
    reference/
    explanation/
```

Con `--lang=en` i contenuti si trovano in `content/en/`. Il sito è monolingue e i percorsi non hanno prefisso di lingua: `/`, `/writing/` e `/components/`.

Le quattro cartelle suddividono la documentazione per tipo di pagina: tutorial, guida pratica, riferimento e spiegazione. Ognuna contiene un esempio breve che puoi sostituire. `docara.authoring.json` attiva la validazione dei tipi di pagina. `AGENTS.md` descrive le stesse convenzioni per gli agenti IA. Consulta i [profili di pagina](/it/authoring/page-profiles/).

## Vedi anche

- [File del progetto](/it/start/project-files/): funzione di ogni file e cartella.
- [Comandi della CLI](/it/reference/cli/): tutte le opzioni di `init`, `capabilities` e `doctor`.
