# Come funzionano i componenti

Inizia una pagina di documentazione in Markdown. Usa un componente quando un elemento ha una funzione propria, parametri, stato o regole di composizione. In entrambi i casi il percorso è lo stesso: Markdown e configurazione → Recipe → Composition Document finale → HTML. Docara crea automaticamente la Recipe e il compilatore condiviso di SIMAI Framework convalida la struttura della pagina.

Per leggere Markdown, Docara utilizza una rappresentazione intermedia tipizzata, `DocumentIr`. Il Composition Document descrive la pagina finale con regioni, sezioni e blocchi. Le fasi di compilazione sono illustrate in [Architettura](/it/development/architecture/).

## Scegliere lo strumento giusto

| Esigenza | Strumento | Riferimento |
| --- | --- | --- |
| Titolo, paragrafo, link, immagine, elenco, citazione, codice o tabella | Markdown | [Markdown](/it/authoring/markdown/) |
| Badge, pulsante-link, icona o scorciatoia da tastiera in una riga di testo | Componente in linea di Docara | [Catalogo dei componenti](/it/components/) |
| Elemento di contenuto con una funzione propria | Componente a blocchi di Docara | [Catalogo dei componenti](/it/components/) |
| Più blocchi annidati con vincoli | Contenitore Docara | [Surface](/it/components/layout/surface/) e [griglia](/it/components/layout/grid/) |
| Elemento di interfaccia già approvato di SIMAI Framework | Componente Smart di SIMAI Framework | [Componenti di SIMAI Framework](/it/development/smart-components/#integrare-un-componente-di-simai-framework) |
| Componente specifico del progetto | Componente Smart del progetto o estensione della struttura del sito | [SDK per sviluppatori](/it/development/developer-sdk/) |

## Markdown

Markdown è la prima scelta. Supporta titoli, testo, link, immagini, elenchi, citazioni, codice in linea e in blocchi, tabelle e note a piè di pagina. L’HTML grezzo interrompe la compilazione con `MARKDOWN_RAW_HTML_FORBIDDEN`. Il [catalogo dei componenti](/it/components/) elenca i costrutti supportati. La [guida a Markdown](/it/authoring/markdown/) ne descrive l’uso.

## Componente in linea di Docara

Un componente in linea si inserisce in un paragrafo:

```markdown
Compilazione :badge[pronta]{variant=main scheme=success size=1/2}.
Premi :kbd[⌘ K] oppure :button[apri il catalogo]{href=/it/components/ variant=link}.
```

I nomi supportati sono `badge`, `button`, `icon` e `kbd`. Docara rifiuta nomi o parametri sconosciuti e valori non sicuri prima di generare l’HTML.

## Componente a blocchi di Docara

Un componente a blocchi occupa un’area distinta della pagina:

```markdown
:::alert {type=warning variant=outlined}
#### Attenzione

Verifica i parametri prima di pubblicare.
:::
```

Docara cerca il nome dopo `:::` nel registro dei componenti tipizzati. La pagina di ciascun componente ne descrive parametri ed errori.

## Contenitori e composizione

Un contenitore accetta soltanto i blocchi figli e gli slot dichiarati nella sua definizione. Verifica `min_children`, `max_children`, l’ordine e la profondità di annidamento. Il numero di due punti in `::::` distingue i livelli di annidamento senza cambiare il tipo di blocco o le sue regole di validazione.

```markdown
::::grid {columns=2 gap=2}
:::card
### Primo passaggio

Verifica la configurazione.
:::
:::card
### Secondo passaggio

Compila la pagina.
:::
::::
```

Usa [Surface](/it/components/layout/surface/) per creare una fascia di contenuto. Hero, Showcase e Promo includono già gli stili di Surface e non richiedono un contenitore aggiuntivo.

## SIMAI Framework

Docara accetta componenti Smart di una versione fissata con precisione dopo l’approvazione del responsabile e la validazione su più sistemi ospitanti. Prima di generare l’HTML verifica la descrizione del componente, le viste, le preimpostazioni, gli slot, i template, le risorse e l’attivazione nel browser (idratazione). Lo stato `supported` si applica singolarmente a ogni componente approvato in modo esplicito.

Nell’esempio il figlio `ui.list-item` occupa lo slot `options` di `ui.dropdown`. La composizione richiede un file `simai-framework.lock.json` che autorizzi entrambi i componenti. Quello di questo sito ammette `ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`, `ui.progress-bar`, `ui.reference-link` e `ui.button-copy`. L’esempio è quindi presentato come codice.

```markdown
::::ui.dropdown {label="Piano"}
:::ui.list-item {slot=options type=text value=team label="Gruppo"}
:::
::::
```

## Componenti del progetto

Un progetto può conservare componenti Smart ed estensioni della struttura nelle cartelle dedicate. La configurazione seleziona identificativi consentiti e rifiuta callback, classi PHP e percorsi arbitrari a template o file. La simulazione (`dry-run`) registra le modifiche previste e le impronte dei file di input. Il piano può essere applicato soltanto se il suo contenuto e i file sono rimasti invariati.

Procedura: [inspect → scaffold → validate → preview → test](/it/development/developer-sdk/).

## Un nome per ogni concetto

I parametri che svolgono la stessa funzione hanno lo stesso nome nei diversi componenti:

| Parametro | Funzione |
| --- | --- |
| `type` | Significato del messaggio: informazione, esito positivo, avvertimento o pericolo |
| `variant` | Stile visivo: pieno, con contorno o senza bordo |
| `scheme` | Colore nella tavolozza di SIMAI Framework |
| `layout` | Disposizione degli elementi nel blocco |
| `size` | Dimensione nella scala condivisa di SIMAI Framework |
| `ratio` | Rapporto larghezza/altezza, ad esempio `16/9` |
| `label` | Nome accessibile agli screen reader, anche quando non è visibile |
| `title` | Titolo visibile |
| `caption` | Didascalia |
| `href`, `src` | Indirizzo del link e indirizzo del file |
| `open` | Indica se il blocco è inizialmente aperto |
| `sync` | Gruppo di blocchi che cambiano stato insieme |
| `tone` | Tonalità dello sfondo |

I nomi `caption` e `sync` sono riservati ai nuovi componenti.

## Nomi precedenti dei parametri

I parametri utilizzano ora un vocabolario comune. I nomi e i valori precedenti continuano a funzionare e conservano l’aspetto della pagina. La compilazione indica quanti nomi obsoleti sono ancora in uso. `docara validate page <indirizzo>` elenca ogni occorrenza con numero di riga, nome precedente e sostituto (codice `MARKDOWN_PARAMETER_DEPRECATED`). I nomi precedenti saranno supportati almeno fino alla prossima versione minore.

| Componente | Nome o valore precedente | Sostituzione |
| --- | --- | --- |
| [Badge](/it/components/inline/badge/) e [pulsante-link](/it/components/inline/button/) | `type` | `variant` |
| [Blocco espandibile](/it/components/blocks/details/) e [passaggi](/it/components/blocks/steps/) | `view` | `layout` |
| [Hero](/it/components/layout/hero/) | `variant` | `layout` |
| [Download](/it/components/images-and-files/download/) | `name`, `size` | `title`, `file_size` |
| [Contenuto incorporato](/it/components/images-and-files/embed/) | `title` | `label` |
| [Citazione con attribuzione](/it/authoring/markdown/) | `url` | `href` |
| Immagine, [figura](/it/components/images-and-files/figure/), [contenuto multimediale](/it/components/images-and-files/media/) e contenuto incorporato | `ratio=16x9` | `ratio=16/9` |
| [Loghi](/it/components/images-and-files/logos/) | `tone=normal` | `tone=default` |

Figure, contenuti multimediali e contenuti incorporati accettano gli stessi rapporti: `1/1`, `4/3`, `3/2`, `16/9` e `21/9`.

## Quando si interrompe la compilazione?

La compilazione si interrompe in caso di componente o parametro sconosciuto, blocco o slot vietato, numero, ordine o profondità di annidamento non validi, delimitatore `:::` non chiuso, conflitto di namespace o impronta diversa da quella prevista. Si interrompe anche se un percorso esce dal progetto tramite `..` o un link simbolico, oppure se viene indicato un percorso eseguibile o vietato. I controlli precedono l’esecuzione dei template e si applicano anche all’anteprima.
