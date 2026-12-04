# File del progetto

Un nuovo progetto contiene tre file JSON nella cartella principale, una cartella per le pagine e un file interno in cui Docara elenca i file che gestisce.

## Struttura del progetto

```text
docara.json
redirects.json
simai-framework.lock.json
assets/
  logo.svg
  logo-dark.svg
  favicon.svg
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
content/
  it/
    lang.json
    section.json
    index.md
    guides.md
    guides/
      section.json
      install.md
      install.page.json  # composizione facoltativa della pagina
translations.lock.json  # stato approvato delle traduzioni (facoltativo)
.docara/
  engine/
    ownership.json
```

## Configurazione di sito, sezioni e pagine

`docara.json` definisce le impostazioni globali e indica il file `redirects_file`. In `redirects.json` gli indirizzi interni precedenti sono associati alle rispettive destinazioni. Se non ci sono vecchi indirizzi da mantenere, puoi omettere sia il campo sia il file. Ogni `section.json` si applica alla cartella che lo contiene e alle sue sottocartelle. Aggiungilo quando quel ramo richiede impostazioni proprie.

Il file facoltativo `<pagina>.page.json` configura una singola pagina. In assenza di `install.page.json`, `install.md` viene compilato con le impostazioni del sito e delle sezioni superiori. Usa JSON per cambiare il percorso, la presentazione, la navigazione, il layout o altri comportamenti della pagina. Definisci `title`, `description`, `tags`, `draft` e `translation_key` nell’intestazione di metadati del Markdown.

Preferisci la struttura piatta: `content/it/guides.md` corrisponde al percorso `/it/guides/` e la cartella adiacente `content/it/guides/` contiene le pagine figlie e `section.json`. Docara accetta anche `content/it/guides/index.md`. Se esistono entrambe le varianti, la compilazione si interrompe con `PAGE_SOURCE_ROUTE_AMBIGUOUS`.

A tutti i livelli usa il nome `section.json`, senza trattino basso iniziale. Se un vecchio progetto contiene `_section.json`, rinominalo: per evitare di perdere le impostazioni la compilazione si interrompe con `SECTION_DESCRIPTOR_LEGACY_NAME`.

## File generati da Docara

Le cartelle `build_local` e `build_production` contengono i risultati della compilazione. Anche la cartella interna `_docara` viene creata durante la compilazione.

`.docara/engine` contiene i file gestiti dal pacchetto Docara. Il loro elenco si trova in `ownership.json`. Durante un aggiornamento Docara conserva temporaneamente il piano e i pacchetti verificati per consentire il ripristino. Lascia che sia Docara a gestire questi file.

## File gestiti dal progetto

`content`, `assets`, i file JSON nella cartella principale e `composer.lock` appartengono al progetto. Gli aggiornamenti di Docara li conservano.

- `examples/` contiene i sorgenti degli esempi interattivi. Più pagine e più lingue possono condividere la stessa cartella di esempio.
- Solo il comando protetto `translations accept` modifica `translations.lock.json`. La consultazione dello stato e la compilazione lasciano il file invariato.
- La cartella principale `assets/` è adatta ai loghi e all’icona del sito. Le immagini delle pagine possono stare accanto ai file Markdown. Indica i percorsi degli elementi di identità visiva in `docara.json`. Docara li verifica prima di cancellare il risultato della compilazione precedente.

Prosegui con [Configurazione ed ereditarietà tra sito, sezioni e pagine](/it/settings/levels-and-inheritance/).
