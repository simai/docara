---
description: "Errori nelle pagine Markdown: metadati, blocchi, componenti e parametri, immagini, collegamenti e sommario. Come individuarli e correggerli."
---

# Errori delle pagine e di Markdown

Questi errori riguardano una singola pagina. Accanto al codice trovi di solito il percorso del file e il numero della riga. Per la sintassi consulta [Markdown](/it/authoring/markdown/) e il [catalogo dei componenti](/it/components/).

## Metadati della pagina (front matter)

Il front matter è il blocco tra due righe `---` all’inizio della pagina. Inserisci una chiave ammessa per riga: `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile`, `template`, `template_omit`, `composition_recipe` o `sources`.

| Codice | Causa e rimedio |
| --- | --- |
| `FRONT_MATTER_UNTERMINATED` | Il blocco aperto con `---` non è chiuso. Aggiungi una riga finale `---`. |
| `FRONT_MATTER_SYNTAX_INVALID` | La sintassi non è `chiave: valore`, per esempio per una chiave maiuscola o un valore su più righe. Scrivi una coppia per riga. |
| `FRONT_MATTER_KEY_UNKNOWN` | La chiave non è supportata. Eliminala o sposta l’impostazione in `<page>.page.json`. |
| `FRONT_MATTER_KEY_DUPLICATE` | La chiave compare due volte. Mantieni una sola occorrenza. |
| `FRONT_MATTER_VALUE_EMPTY` | Il valore manca o è una stringa vuota tra virgolette. Indica un valore o elimina la chiave. |
| `FRONT_MATTER_STRING_INVALID` | La stringa tra virgolette doppie non è JSON valido o il testo senza virgolette contiene `[`, `]`, `{` o `}`. Usa virgolette doppie, per esempio `title: "Campo [beta]"`. |
| `FRONT_MATTER_DRAFT_INVALID` | Il valore di `draft` non è booleano. Usa `draft: true` o `draft: false`. |
| `FRONT_MATTER_NOINDEX_INVALID` | Il valore di `noindex` non è booleano. Usa `noindex: true` o `noindex: false`. |
| `FRONT_MATTER_TAGS_INVALID` | `tags` deve essere un elenco tra parentesi quadre, per esempio `tags: [ui, status]`. |
| `FRONT_MATTER_TAG_INVALID` | Un tag contiene maiuscole, spazi o caratteri vietati. Usa lettere minuscole di qualsiasi alfabeto, cifre, `.`, `_` e `-`, per esempio `tags: [deploy, i18n]`. |
| `FRONT_MATTER_TAG_DUPLICATE` | Un tag è duplicato. Elimina il duplicato. |
| `FRONT_MATTER_TRANSLATION_KEY_INVALID` | `translation_key` non è un identificatore minuscolo. Usa lettere latine minuscole, cifre, `.`, `_` e `-`, per esempio `start.install`. |
| `FRONT_MATTER_PROFILE_INVALID` | Il profilo è sconosciuto. Scegli `landing`, `article`, `tutorial`, `how_to`, `reference` o `explanation`. |
| `FRONT_MATTER_TEMPLATE_INVALID` | `template` non è un ID valido. Usa un ID di `docara.authoring.json` composto da lettere latine minuscole, cifre, `_` e `-`. |
| `FRONT_MATTER_TEMPLATE_OMIT_INVALID` | `template_omit` non è un elenco tra parentesi quadre o contiene ID non validi. Indica gli ID delle sezioni del modello, per esempio `template_omit: [classes]`. |
| `FRONT_MATTER_SOURCES_INVALID` | `sources` non è scritto come elenco tra parentesi quadre oppure contiene più di 200 percorsi. Scrivi `sources: [ui-source:src/smart/settings/index.js]`. |
| `FRONT_MATTER_SOURCE_PATH_INVALID` | Un percorso in `sources` è assoluto, contiene `.`, `..`, `\` o un segmento vuoto, ha un modello `*`/`?` fuori dall’ultimo segmento oppure è ripetuto. Scrivi il percorso dalla sua radice, ad esempio `ui-source:src/smart/settings/*.scss`, oppure `docs/config.json` dalla cartella del sito. |
| `FRONT_MATTER_COMPOSITION_RECIPE_INVALID` | `composition_recipe` non contiene un percorso relativo sicuro a un file `.json`. Indica il percorso dalla radice del progetto senza `..` o `//`. |

## Regole comuni dei blocchi

I blocchi Markdown iniziano con una riga `:::nome` e terminano con una riga `:::`.

| Codice | Causa e rimedio |
| --- | --- |
| `MARKDOWN_BLOCK_UNCLOSED` | Manca la riga di chiusura `:::`. Aggiungila dopo il contenuto. Il messaggio indica la riga di apertura. |
| `MARKDOWN_BLOCK_EMPTY` | Il blocco viene aperto e subito richiuso. Aggiungi contenuto o rimuovilo. |
| `MARKDOWN_BLOCK_NESTING_UNSUPPORTED` | Un blocco Docara o Smart è annidato dentro il blocco. Sposta il blocco interno all’esterno. Il normale Markdown è ammesso. Fanno eccezione `grid` con `card` e `columns`. |
| `MARKDOWN_BLOCK_INDENTATION_UNSUPPORTED` | Il blocco inizia con un rientro, per esempio in un elenco o una citazione. Porta `:::nome` a inizio riga, al livello principale della pagina. |
| `MARKDOWN_BLOCK_LIMIT_EXCEEDED`, `FRAMEWORK_DIRECTIVE_LIMIT_EXCEEDED` | La pagina contiene più di 64 righe di apertura di blocchi e componenti. Dividila in più pagine. |
| `MARKDOWN_BLOCK_INPUT_INVALID`, `MARKDOWN_INLINE_INPUT_INVALID` | La codifica del file non è UTF-8. Salvalo in UTF-8. |
| `MARKDOWN_COMPONENT_ATTRIBUTES_INVALID` | Gli attributi in `{...}` dopo il nome del blocco sono errati. Usa `{nome=valore}` e racchiudi tra virgolette doppie i valori che contengono spazi. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_DUPLICATE` | Un attributo è ripetuto, anche con il nome vecchio e quello nuovo, per esempio `type` e `variant` in un badge. Mantieni solo il nome nuovo. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_UNKNOWN` | L’attributo non è supportato. Verifica l’elenco nella pagina del blocco nel [catalogo dei componenti](/it/components/). |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | Il valore dell’attributo non è ammesso. Scegli un valore dalla descrizione del blocco. |
| `MARKDOWN_PARAMETER_DEPRECATED` | Avviso per un parametro o un valore obsoleto, per esempio `view` anziché `layout` o `ratio=16x9` anziché `ratio=16/9`. La pagina conserva l’aspetto e la build stampa un riepilogo. `docara validate page <address>` indica riga e nome attuale. Sostituisci il nome o il valore. Consulta [Nomi precedenti dei parametri](/it/start/component-model/#nomi-precedenti-dei-parametri). |
| `PRESERVED_NOT_SHOWN` | Avviso per un blocco `:::preserved`: il testo rimane nei sorgenti Markdown, escluso dalla pagina generata, dal titolo e dalla descrizione. La build continua e stampa un riepilogo. Se il testo deve restare nascosto non occorre intervenire. Per mostrarlo, spostalo all’esterno o elimina apertura e chiusura `:::`. `docara validate page <address>` indica le righe. Se contiene altri blocchi, usa delimitatori più lunghi come `::::preserved` e `::::`. |
| `MARKDOWN_RAW_HTML_FORBIDDEN` | Il Markdown contiene tag HTML non ammessi nella pagina. Riscrivi in Markdown o usa un blocco [html](/it/components/code-and-data/html/) o [example](/it/components/blocks/example/) per mostrare il codice in un riquadro isolato. |
| `MARKDOWN_BLOCK_PLACEHOLDER_CARDINALITY_INVALID`, `MARKDOWN_INLINE_PLACEHOLDER_CARDINALITY_INVALID`, `FRAMEWORK_PLACEHOLDER_CARDINALITY_INVALID` | Il testo coincide con il marcatore interno che Docara usa al posto di un blocco. Cambia il testo vicino al blocco. Se l’errore si ripete, segnalalo nel repository Docara. |

## Collegamenti e immagini

| Codice | Causa e rimedio |
| --- | --- |
| `MARKDOWN_LINK_URL_UNSAFE`, `MARKDOWN_IMAGE_URL_UNSAFE` | Un collegamento o un’immagine usa uno schema non sicuro, come `javascript:` o `data:`. Usa `https://`, `mailto:` o un percorso interno al sito. |
| `MARKDOWN_LOCAL_IMAGE_UNSAFE` | L’immagine in `/assets/...` manca, si trova fuori da `assets/`, passa da un collegamento o ha un formato non supportato. Inserisci il file in `assets/` accanto a `docara.json`. Sono ammessi AVIF, GIF, JPEG, PNG, SVG e WebP. |
| `MARKDOWN_LOCAL_IMAGE_CASE_MISMATCH` | Maiuscole e minuscole del percorso non corrispondono al file, per esempio `Logo.png` e `logo.png`. Correggi il percorso: su Linux l’immagine non si apre. |
| `MARKDOWN_LOCAL_IMAGE_CONTEXT_INVALID`, `MARKDOWN_LOCAL_IMAGE_RECEIPT_INVALID` | Un file esterno alla directory della lingua usa un’immagine di `/assets/`. Usa queste immagini soltanto nelle pagine sotto `content/<language>/`. |

## Blocchi della pagina

| Codice | Causa e rimedio |
| --- | --- |
| `MARKDOWN_ALERT_CONTENT_REQUIRED` | L’avviso non contiene testo. Aggiungi una spiegazione. |
| `MARKDOWN_BANNER_CONTENT_REQUIRED` | Il blocco obsoleto `:::banner` è vuoto. Sostituiscilo con un [avviso](/it/components/blocks/alert/) senza titolo e aggiungi il testo. |
| `MARKDOWN_DETAILS_HEADING_REQUIRED` | Il blocco [details](/it/components/blocks/details/) non inizia con un titolo di livello 2–4. Inseriscilo come prima riga: diventa l’etichetta del blocco espandibile. |
| `MARKDOWN_DETAILS_CONTENT_REQUIRED` | Il blocco details non contiene testo dopo il titolo. Aggiungi il contenuto. |
| `MARKDOWN_STEPS_ORDERED_LIST_REQUIRED` | Il blocco [steps](/it/components/blocks/steps/) deve contenere esattamente un elenco numerato. Mantieni un unico elenco con `1.`, `2.`, `3.`. |
| `MARKDOWN_TABS_ITEMS_REQUIRED` | Il blocco [tabs](/it/components/blocks/tabs/) contiene meno di due schede. Aggiungi almeno due titoli `###` con il rispettivo contenuto. |
| `MARKDOWN_TABS_ITEM_INVALID` | Una scheda è priva di etichetta o di contenuto. Assegna un titolo `###` e del testo a ogni scheda. |
| `MARKDOWN_TABS_DEFAULT_NOT_FOUND` | Il parametro `default` di [tabs](/it/components/blocks/tabs/) identifica una scheda inesistente. Il messaggio elenca i nomi validi. Usa l’etichetta o il suo nome normalizzato in minuscolo, con la punteggiatura sostituita da trattini. |
| `MARKDOWN_TREE_LIST_REQUIRED` | Il blocco [tree](/it/components/blocks/tree/) richiede un unico elenco puntato annidato. Mantieni un elenco con `-` e voci figlie. |
| `MARKDOWN_FIGURE_IMAGE_REQUIRED` | Il blocco [figure](/it/components/images-and-files/figure/) contiene più di un’immagine o del testo in eccesso. Mantieni una sola immagine e, se serve, un paragrafo di didascalia. |
| `MARKDOWN_MEDIA_CONTENT_REQUIRED` | Nel blocco [media](/it/components/images-and-files/media/) manca l’immagine o il testo. Inserisci un’immagine e il testo accanto. |
| `MARKDOWN_GRID_CARD_REQUIRED` | Il blocco [grid](/it/components/layout/grid/) contiene elementi diversi da `card`. Inserisci il contenuto in blocchi [card](/it/components/layout/card/). |
| `MARKDOWN_GRID_COLUMNS_MIN_CONFLICT` | Il blocco [grid](/it/components/layout/grid/) specifica sia `columns` sia `min`. Usa `columns` per fissare il numero di colonne o `min` per adattarlo allo spazio disponibile. |
| `MARKDOWN_DOWNLOAD_LINK_REQUIRED` | Il blocco [download](/it/components/images-and-files/download/) contiene più collegamenti. Conserva solo quello al file. |
| `MARKDOWN_QUOTE_ATTRIBUTION_REQUIRED` | La citazione con attribuzione non indica l’autore né la fonte. Specificane almeno uno. |
| `MARKDOWN_MATH_SOURCE_REQUIRED` | Il blocco [math](/it/components/code-and-data/math/) è vuoto. Inserisci una formula in notazione TeX. |
| `MARKDOWN_DIAGRAM_SOURCE_REQUIRED` | Il blocco [diagram](/it/components/code-and-data/diagram/) è vuoto. Inserisci la descrizione del diagramma. |
| `MARKDOWN_DIAGRAM_LABEL_EMPTY` | Il parametro `label` di [diagram](/it/components/code-and-data/diagram/) è vuoto. Descrivi il diagramma per i lettori di schermo oppure rimuovi il parametro per usare `title`. |
| `MARKDOWN_DIAGRAM_SOURCE_FENCED` | Il codice del [diagramma](/it/components/code-and-data/diagram/) è racchiuso in una recinzione Markdown ```` ```mermaid ````. Il blocco è già un diagramma. Elimina le righe dei delimitatori ```` ``` ```` e lascia soltanto il sorgente, così Mermaid può leggerlo. |
| `MARKDOWN_HTML_FENCE_REQUIRED` | Il blocco [html](/it/components/code-and-data/html/) contiene più blocchi di codice. Mantieni un unico blocco con linguaggio `html`. |
| `MARKDOWN_BACKLINKS_LIMIT_INVALID` | Il parametro `limit` di [backlinks](/it/components/blocks/backlinks/) è fuori intervallo. Usa un numero da 1 a 50. |
| `MARKDOWN_SCHEMA_REFERENCE_FIELDS_INVALID` | `fields` in `schema_reference` contiene spazi o indica un campo assente dallo schema. Elenca i campi di primo livello separati da virgole senza spazi, per esempio `fields=reading,search`. |
| `MARKDOWN_INLINE_COMPONENT_LABEL_REQUIRED` | Un componente inline come `:badge[...]` o `:kbd[...]` è vuoto. Scrivi il testo tra parentesi quadre, per esempio `:kbd[Esc]`. |
| `MARKDOWN_ATLAS_FILTER_INVALID` | Il filtro dell’atlante contiene caratteri vietati. Separa con virgole gli identificatori composti da lettere latine minuscole, cifre, `.`, `_` e `-`. |

## Codice da un file

| Codice | Causa e rimedio |
| --- | --- |
| `MARKDOWN_CODE_SOURCE_REQUIRED` | Nel blocco [codice da file](/it/components/code-and-data/code-from-file/) manca `src`. Specifica il percorso del file in `src`. |
| `MARKDOWN_CODE_SOURCE_UNSAFE` | Il percorso in `src` è assoluto, esce dal progetto, incontra un collegamento simbolico o punta a un file inesistente. Usa il percorso di un file esistente relativo alla pagina. |
| `MARKDOWN_CODE_SOURCE_INVALID` | Il file supera 1 MiB o non è in UTF-8. Usa un file più piccolo o seleziona il frammento con `lines`. |
| `MARKDOWN_CODE_LINES_INVALID` | `lines` non segue il formato `N` o `N-M`. Usa per esempio `lines=5` o `lines=5-12`. |
| `MARKDOWN_CODE_LANGUAGE_INVALID` | Il nome del linguaggio di evidenziazione contiene caratteri vietati. Scrivilo in minuscolo, per esempio `php` o `json`. |
| `MARKDOWN_CODE_RANGE_INVALID` | Nel [blocco di codice](/it/components/code-and-data/code/), `highlight` o `focus` indica righe inesistenti o intervalli invertiti o non numerici, oppure `start_after` e `end_before` escludono tutte le righe. Numera dalla prima riga del blocco e separa con virgole, come in `highlight="1,4-6"`. |
| `MARKDOWN_CODE_REGION_UNKNOWN` | La regione indicata in `region` manca, non termina con `#endregion` o nessuna riga contiene `start_after` o `end_before`. Delimita la regione con `// #region name` e `// #endregion name` oppure correggi il nome e il testo dei marcatori. |
| `MARKDOWN_CODE_OPTIONS_CONFLICT` | Hai selezionato il frammento in due modi: `lines` insieme a `region` oppure a `start_after` e `end_before`. Mantieni un solo criterio. |

## Riferimento del componente

| Codice | Causa e rimedio |
| --- | --- |
| `MARKDOWN_COMPONENT_REFERENCE_COMPONENT_INVALID` | Il parametro `component` del [riferimento del componente](/it/components/code-and-data/component-reference/) è vuoto o non è un tag valido. Usa lettere latine minuscole, cifre e almeno un trattino, per esempio `component=sf-view-table`. |
| `MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID` | `sections` contiene una parte sconosciuta, un duplicato o spazi. Separa con virgole senza spazi le voci tra `overview`, `attributes`, `events`, `methods`, `css` e `accessibility`. |
| `COMPONENT_REFERENCE_MANIFEST_MISSING` | Manca `components/<folder>/smart.manifest.json` per il tag in `component`. Il nome della directory è il tag senza `sf-`. Copia il manifest nella directory corretta o correggi il tag. |
| `COMPONENT_REFERENCE_MANIFEST_INVALID` | `smart.manifest.json` o `component.json` non è un oggetto JSON, supera 4 MB, è un collegamento simbolico, descrive un altro `custom_element` o contiene un campo `inputs`, `events`, `methods`, `accessibility` o `css-variables` che non è un oggetto. Usa il manifest invariato del rilascio e verifica che `custom_element` corrisponda a `component`. |
| `COMPONENT_REFERENCE_DICTIONARY_INVALID` | Il dizionario `component-reference.json` della lingua non è JSON valido, non ha `"schema": "docara.component_reference.v1"` e `strings`, contiene altre chiavi o traduzioni vuote. Mantieni solo `schema`, `strings` ed eventualmente `$comment`; ogni stringa deve avere una traduzione. |
| `COMPONENT_REFERENCE_TRANSLATION_MISSING` | Manca la traduzione di una stringa del manifest mostrata dal blocco, spesso dopo un aggiornamento. Il messaggio indica il dizionario e le prime stringhe interessate. Aggiungile a `strings` come nel manifest con la relativa traduzione. Per una variabile CSS la chiave è `css:<name>`. |
| `COMPONENT_REFERENCE_TRANSLATION_STALE` | Il dizionario contiene una stringa che nessun blocco `:::component_reference` mostra più: è cambiato il manifest o il componente non compare più nelle pagine. La verifica avviene solo nelle build complete. Elimina la stringa o usa il nuovo testo del manifest come chiave. |

## Incorporamento e anteprima

| Codice | Causa e rimedio |
| --- | --- |
| `MARKDOWN_EMBED_LINK_REQUIRED` | Il blocco [embed](/it/components/images-and-files/embed/) contiene più collegamenti. Conserva solo quello al contenuto da incorporare. |
| `MARKDOWN_EMBED_LABEL_REQUIRED` | Il collegamento incorporato non contiene testo. Scrivi il testo che il lettore deve vedere prima del caricamento. |
| `MARKDOWN_EMBED_URL_UNSAFE` | Il collegamento incorporato usa uno schema non sicuro. Specifica un indirizzo `https://`. |
| `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` | L’indirizzo non è compatibile con il provider o con la modalità di consenso. Usa un indirizzo del servizio in `provider`. Consulta l’elenco nella pagina [embed](/it/components/images-and-files/embed/). |
| `MARKDOWN_EMBED_ID_INVALID` | L’`id` del blocco embed contiene caratteri vietati. Usa lettere latine minuscole, cifre e trattini. |
| `MARKDOWN_INTERNAL_PREVIEW_LINK_REQUIRED` | L’anteprima di una pagina contiene più collegamenti. Mantienine uno solo. |
| `MARKDOWN_INTERNAL_PREVIEW_TITLE_REQUIRED` | L’anteprima non ha un titolo per il riquadro. Aggiungilo per i lettori di schermo. |
| `MARKDOWN_INTERNAL_PREVIEW_URL_UNSAFE` | Il collegamento porta a un altro sito o non parte dalla radice. Indica un percorso dello stesso sito che inizi con `/`. |

## Esempi di codice

| Codice | Causa e rimedio |
| --- | --- |
| `MARKDOWN_EXAMPLE_FENCED_SOURCE_REQUIRED` | Il blocco [example](/it/components/blocks/example/) non contiene codice. Aggiungi un blocco Markdown oppure HTML, CSS e JavaScript. |
| `MARKDOWN_EXAMPLE_SOURCE_ONLY` | L’esempio contiene testo fuori dai blocchi di codice. Sposta la spiegazione fuori dall’esempio. |
| `MARKDOWN_EXAMPLE_HTML_REQUIRED` | C’è CSS o JavaScript senza HTML. Aggiungi un blocco di codice `html`. |
| `MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID` | L’esempio combina Markdown con HTML, CSS o JavaScript. Dividilo in due esempi distinti. |
| `MARKDOWN_EXAMPLE_SOURCE_DUPLICATE` | Sono presenti due blocchi dello stesso linguaggio. Riuniscili in uno. |
| `MARKDOWN_EXAMPLE_LABEL_INVALID` | L’etichetta dell’esempio è vuota. Inserisci un testo o rimuovi l’attributo. |
| `MARKDOWN_EXAMPLE_PREVIEW_INVALID` | `preview` non è `auto`, `inline` o `sandbox`. Usa uno dei tre valori. |
| `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` | `preview=inline` è incompatibile con script, stili, cambio autonomo di tema (`theme_switch=true`) o vista desktop (`viewport=desktop`), che richiedono un riquadro isolato. Rimuovi `preview=inline` o usa `preview=sandbox`. |
| `MARKDOWN_EXAMPLE_ID_INVALID` | L’`id` dell’esempio in `examples/` non è valido. Usa un percorso minuscolo con `/` interno a `examples/`. |
| `MARKDOWN_EXAMPLE_ID_BODY_CONFLICT` | L’esempio contiene sia `id` sia codice nel blocco. Mantieni una sola modalità. |
| `MARKDOWN_EXAMPLE_SRC_UNSAFE` | L’indirizzo in `src` è esterno o non valido. Indica un percorso dalla radice del sito, per esempio `/it/demo/`. |
| `MARKDOWN_EXAMPLE_SRC_CONFLICT` | L’esempio a pagina intera usa `src` insieme a `id`, `preview`, opzioni di registro (`log`, `log_console`, `log_open`), `theme_switch` o `viewport`. Mantieni solo `src`. |
| `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` | L’esempio ha `scroll=true` ma non `height`: il riquadro non ha un’altezza in cui far scorrere la pagina dell’esempio. Indicate `height` in pixel, per esempio `height=480`, oppure togliete `scroll=true`. |
| `MARKDOWN_EXAMPLE_LOG_REQUIRED` | `log_open` o `log_console=false` è configurato senza registro attivo. Indica gli eventi in `log`, imposta `log_console=true` o elimina il parametro. |
| `MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID` | Le schede dell’esempio a pagina intera mancano, sono vuote o duplicate oppure c’è testo prima del primo `###`. Inizia con `### Nome file` e inserisci un blocco `:::code` sotto ciascun titolo. |
| `MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED` | Un esempio identificato da `id` è usato fuori da una build del progetto. Costruisci la pagina dalla directory del sito con `docara build`. |
| `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` | Due esempi hanno lo stesso identificatore nella pagina. Assegna `id` o etichette distinti. |
| `MARKDOWN_EXAMPLE_INLINE_ID_CHECK_FAILED` | La pagina non è stata analizzata durante la verifica degli esempi. Correggi il markup nella posizione segnalata dalla build. |

## Blocchi delle pagine di destinazione

### Hero

| Codice | Causa e rimedio |
| --- | --- |
| `MARKDOWN_HERO_H1_REQUIRED` | Il blocco [hero](/it/components/layout/hero/) non inizia con un titolo di primo livello. Inserisci `# Titolo` come prima riga. |
| `MARKDOWN_HERO_DESCRIPTION_REQUIRED` | Il numero di paragrafi descrittivi non è valido. Inserisci uno o due paragrafi dopo il titolo. |
| `MARKDOWN_HERO_STRUCTURE_INVALID` | Il blocco Hero contiene elementi diversi da titolo, paragrafi, pulsanti con collegamento e immagine. Rimuovi elenchi, tabelle e altri blocchi. |
| `MARKDOWN_HERO_LINK_REQUIRED` | Un pulsante non ha testo. Aggiungi l’etichetta del collegamento. |
| `MARKDOWN_HERO_LINK_UNSAFE`, `MARKDOWN_HERO_IMAGE_UNSAFE` | Il collegamento o l’immagine usa uno schema non sicuro. Usa `https://` o un percorso del sito. |
| `MARKDOWN_HERO_MEDIA_IMAGE_COUNT_INVALID` | C’è più di un’immagine. Mantienine una sola. |
| `MARKDOWN_HERO_MEDIA_IMAGE_REQUIRED` | `media=side` o `media=background` è impostato senza immagine. Aggiungi un’immagine. |
| `MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN` | È presente un’immagine con `media=none`. Rimuovila o imposta `media=side`. |
| `MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE` | `media=side` richiede `layout=split`. Aggiungilo. |
| `MARKDOWN_HERO_SIDE_ALT_REQUIRED` | L’immagine laterale non ha un testo alternativo. Descrivila in `![descrizione](...)`. |
| `MARKDOWN_HERO_BACKGROUND_ALT_FORBIDDEN` | L’immagine di sfondo contiene testo alternativo. È decorativa e il lettore di schermo deve ignorarla. Lascia vuoto il testo: `![](...)`. |
| `MARKDOWN_HERO_BACKGROUND_MODE_REQUIRED` | Sono configurate opzioni dello sfondo senza `media=background`. Aggiungi quel parametro o rimuovi le opzioni. |
| `MARKDOWN_HERO_SIDE_IMAGE_UNSAFE`, `MARKDOWN_HERO_BACKGROUND_UNSAFE` | L’immagine manca in `assets/` o ha un formato non supportato. Copiala in `assets/` e indica il percorso `/assets/...`. |
| `MARKDOWN_HERO_SIDE_IMAGE_CASE_MISMATCH`, `MARKDOWN_HERO_BACKGROUND_CASE_MISMATCH` | Maiuscole e minuscole del percorso non corrispondono al nome del file. Correggi il percorso. |
| `MARKDOWN_HERO_SIDE_IMAGE_CONTEXT_INVALID`, `MARKDOWN_HERO_BACKGROUND_CONTEXT_INVALID` | Un file esterno a `content/<language>/` usa un’immagine di `/assets/`. Usa Hero nelle pagine della directory di una lingua. |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` non è un nome del catalogo né un indirizzo `https://.../effect.json`. Specifica un nome valido, per esempio `aurora-curtain`. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect_theme`, `effect_settings` o `effect_data` sono presenti senza `effect`. Aggiungi `effect` o elimina questi attributi. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` non è un oggetto JSON. Scrivi per esempio `{"speed": 0.5}`. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | Il file `effect_data` non è nella directory del sito. Verifica il percorso rispetto alla directory con `docara.json`. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | Il file `effect_data` non è JSON valido o supera 1 MiB. Correggi il JSON o riduci il file. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` indica un percorso assoluto, contiene `..`, è un collegamento, non è un file `.json` o il nome dell’effetto nell’indirizzo non è un `id` valido. Metti un file `.json` nella directory del sito e usa il percorso relativo. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | Hai indicato sia un effetto sia un’immagine di sfondo. Mantienine uno solo. |

I codici degli effetti che dipendono da `docara.json` sono descritti in [Effetti di sfondo](/it/reference/errors/site/#effetti-di-sfondo).

### Caratteristiche, loghi, inviti all’azione, vetrine, promozioni, colonne e superfici

| Codice | Causa e rimedio |
| --- | --- |
| `MARKDOWN_FEATURES_UNORDERED_LIST_REQUIRED` | Il blocco features richiede un unico elenco puntato semplice. Mantieni un elenco con `-` senza annidamenti. |
| `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` | Il numero di voci è fuori intervallo. Mantieni da due a sei voci. |
| `MARKDOWN_FEATURES_ITEM_CONTENT_INVALID` | Una voce ha più paragrafi o un elemento non supportato. Lascia un solo paragrafo di testo. |
| `MARKDOWN_FEATURES_ITEM_TEXT_REQUIRED` | Una voce non contiene testo visibile. Aggiungi il testo. |
| `MARKDOWN_FEATURES_IMAGE_UNSAFE` | L’immagine in una voce usa uno schema non sicuro. Usa `https://` o un percorso del sito. |
| `MARKDOWN_LOGOS_UNORDERED_LIST_REQUIRED` | Il blocco [logos](/it/components/images-and-files/logos/) richiede un elenco semplice. Mantieni un solo elenco con `-`. |
| `MARKDOWN_LOGOS_ITEM_COUNT_INVALID` | Il numero dei loghi è fuori intervallo. Mantieni da due a dodici loghi. |
| `MARKDOWN_LOGOS_ITEM_CONTENT_INVALID` | Una voce contiene più paragrafi. Mantieni una sola immagine, eventualmente racchiusa in un collegamento. |
| `MARKDOWN_CTA_LINK_REQUIRED` | Il blocco CTA deve contenere esattamente un collegamento con testo. Mantieni un unico pulsante con collegamento. |
| `MARKDOWN_CTA_LINK_UNSAFE` | Il collegamento usa uno schema non sicuro. Usa `https://` o un percorso del sito. |
| `MARKDOWN_SHOWCASE_HEADING_REQUIRED`, `MARKDOWN_PROMO_HEADING_REQUIRED` | Il blocco non inizia con un titolo del livello richiesto. Inseriscilo come prima riga. |
| `MARKDOWN_SHOWCASE_STRUCTURE_INVALID`, `MARKDOWN_PROMO_STRUCTURE_INVALID` | Il blocco contiene altro oltre a paragrafi, collegamenti e un’immagine finale. Elimina il contenuto in eccesso e sposta l’immagine alla fine. |
| `MARKDOWN_SHOWCASE_DESCRIPTION_REQUIRED`, `MARKDOWN_PROMO_DESCRIPTION_REQUIRED` | Manca il paragrafo descrittivo. Aggiungilo dopo il titolo. |
| `MARKDOWN_SHOWCASE_IMAGE_REQUIRED`, `MARKDOWN_PROMO_IMAGE_REQUIRED` | Manca l’immagine. Inseriscila nell’ultima riga del blocco. |
| `MARKDOWN_SHOWCASE_IMAGE_ALT_REQUIRED` | L’immagine non ha testo alternativo. Descrivila. |
| `MARKDOWN_SHOWCASE_IMAGE_UNSAFE`, `MARKDOWN_PROMO_IMAGE_UNSAFE`, `MARKDOWN_SHOWCASE_LINK_UNSAFE`, `MARKDOWN_PROMO_LINK_UNSAFE` | L’immagine o il collegamento usa uno schema non sicuro. Usa `https://` o un percorso del sito. |
| `MARKDOWN_SHOWCASE_LINK_REQUIRED`, `MARKDOWN_PROMO_LINK_REQUIRED` | Il collegamento è senza testo. Aggiungi un’etichetta. |
| `MARKDOWN_COLUMNS_REGION_COUNT_INVALID` | Il numero di colonne non è valido. Dividi il contenuto in due, tre o quattro colonne. |
| `MARKDOWN_COLUMNS_SEPARATOR_INVALID` | Manca il separatore fra colonne. Inserisci una riga `---` con una riga vuota prima e dopo. |
| `MARKDOWN_COLUMNS_REGION_EMPTY` | Una colonna è vuota. Aggiungi testo o riduci il numero delle colonne. |
| `MARKDOWN_COLUMNS_RATIO_MISMATCH` | Il numero di parti in `ratio` non corrisponde alle colonne, per esempio `ratio=2/1/1` per due colonne. Indica una quota per colonna, come `ratio=2/1`, o elimina il parametro. |
| `MARKDOWN_CONTAINER_WIDTH_REQUIRED` | Nel blocco [container](/it/components/layout/columns/#larghezza-del-blocco) manca `width`. Indica una frazione come `width=1/2`, oppure `width=full`. |
| `MARKDOWN_CONTAINER_ALIGN_INVALID` | Un blocco `container` largo `1/4` o `3/4` non si centra sulla griglia di dodici tracce. Usa `1/3`, `1/2` o `2/3` oppure allinealo a un’estremità con `align=start` o `align=end`. |
| `MARKDOWN_CONTAINER_CONTENT_REQUIRED` | Il blocco `container` non contiene nulla di visibile. Inserisci testo o un blocco, oppure rimuovilo. |
| `MARKDOWN_SURFACE_CONTENT_REQUIRED` | Il blocco [surface](/it/components/layout/surface/) è vuoto. Aggiungi contenuto. |
| `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` | È indicata una posizione dello sfondo senza `background_image`. Imposta l’immagine o rimuovi la posizione. |
| `MARKDOWN_SURFACE_OVERLAY_REQUIRED` | Hai indicato `overlay_strength` con `overlay=none`. Usa `overlay=light` o `overlay=dark`. |
| `MARKDOWN_SURFACE_BACKGROUND_UNSAFE`, `MARKDOWN_SURFACE_BACKGROUND_CASE_MISMATCH`, `MARKDOWN_SURFACE_BACKGROUND_CONTEXT_INVALID` | L’immagine non è in `assets/`, il percorso non rispetta le maiuscole oppure la pagina è fuori da `content/<language>/`. Metti il file in `assets/` e indica il percorso esatto `/assets/...`. |

## Componenti inline: icona, badge, pulsante e tasto

I componenti inline si scrivono nel paragrafo: `:icon[name]{...}`, `:badge[text]{...}`, `:button[text]{...}`, `:kbd[key]`. Consulta i parametri nelle pagine di [icona](/it/components/inline/icon/), [badge](/it/components/inline/badge/), [pulsante con collegamento](/it/components/inline/button/) e [tasto](/it/components/inline/kbd/).

| Codice | Causa e rimedio |
| --- | --- |
| `CONTENT_COMPONENT_ICON_UNKNOWN` | Il nome non compare nel set Material Symbols fornito con Docara. Verifica eventuali refusi come `:icon[setings]` invece di `:icon[settings]`. Copia il nome dall’[elenco delle icone](/it/components/inline/icon/#tutti-i-nomi-delle-icone). |
| `CONTENT_COMPONENT_SLOT_INVALID` | Il nome contiene maiuscole, spazi o caratteri non ammessi, per esempio `:icon[Search]`. Usa lettere latine minuscole, cifre e `_`, come `check_circle`. |
| `CONTENT_COMPONENT_PROP_UNKNOWN` | Il componente non supporta il parametro, per esempio `:kbd[Esc]{size=1}`. Rimuovilo o correggi il nome secondo la pagina del componente. |
| `CONTENT_COMPONENT_PROP_INVALID` | Il valore non è ammesso, per esempio `:icon[search]{weight=bold}`, o manca un `href` sicuro nel pulsante. Usa un valore previsto dalla pagina del componente. |
| `CONTENT_COMPONENT_PROP_COMBINATION_INVALID` | I parametri sono validi singolarmente ma incompatibili, per esempio `:icon[search]{variant=main}` senza contenitore. Aggiungi `container=square` o `container=circle` oppure rimuovi `variant`. |
| `CONTENT_COMPONENT_ICON_CATALOG_INVALID` | I file delle icone di Docara sono danneggiati o incoerenti. Reinstalla Docara con Composer. Se l’errore persiste, segnalalo nel repository. |

## Componenti e parametri

I componenti SIMAI Framework si richiamano con un blocco e parametri JSON. L’elenco dei parametri è nella pagina di ciascun componente del [catalogo](/it/components/).

| Codice | Causa e rimedio |
| --- | --- |
| `FRAMEWORK_COMPONENT_UNSUPPORTED` | Il componente non è nel catalogo di questa versione di Docara. Scegli un componente del catalogo senza sostituirlo con un elemento HTML simile. |
| `FRAMEWORK_COMPONENT_ID_INVALID` | Il nome del componente è errato. Copialo dalla relativa pagina. |
| `FRAMEWORK_DIRECTIVE_UNCLOSED` | Il blocco del componente non è chiuso. Aggiungi la riga di chiusura. |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | I parametri non sono JSON valido. Verifica virgolette e virgole. |
| `FRAMEWORK_DIRECTIVE_PROPS_INVALID` | I parametri non sono un oggetto `{...}`. Racchiudili tra parentesi graffe. |
| `FRAMEWORK_DIRECTIVE_NESTING_UNSUPPORTED` | Il componente è annidato in un altro componente o blocco. Spostalo al livello principale della pagina. |
| `FRAMEWORK_DIRECTIVE_INDENTATION_UNSUPPORTED` | Il blocco inizia con un rientro. Rimuovilo. |
| `FRAMEWORK_DIRECTIVE_MARKDOWN_INVALID` | La pagina non è in UTF-8. Salva il file in UTF-8. |
| `FRAMEWORK_PROP_UNKNOWN` | Il parametro non esiste per il componente. Il messaggio riporta `componente:parametro`. Eliminalo o correggine il nome. |
| `FRAMEWORK_PROP_REQUIRED` | Manca un parametro obbligatorio. Aggiungilo. |
| `FRAMEWORK_PROP_MANAGED` | Docara imposta automaticamente il parametro, per esempio un identificatore. Rimuovilo dalla chiamata. |
| `FRAMEWORK_PROP_TYPE_INVALID` | Il valore ha un tipo errato, per esempio una stringa anziché un numero. Usa il tipo atteso indicato nel messaggio. |
| `FRAMEWORK_PROP_ENUM_INVALID` | Il valore non è ammesso. Scegline uno dalla pagina del componente. |
| `FRAMEWORK_PROP_MINIMUM_INVALID`, `FRAMEWORK_PROP_MAXIMUM_INVALID` | Il numero è fuori dai limiti. Usa un valore nell’intervallo ammesso. |
| `FRAMEWORK_PROP_MIN_LENGTH_INVALID`, `FRAMEWORK_PROP_MAX_LENGTH_INVALID` | La stringa è troppo corta o troppo lunga. Modifica la lunghezza del testo. |
| `FRAMEWORK_PROP_PATTERN_INVALID` | La stringa non rispetta il formato. Verifica il formato nella pagina del componente. |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | Il valore è vietato da `simai-framework.lock.json` perché non è supportato su un sito statico, per esempio `"closable": true` o `"type": "success"` per `ui.alert`. Il messaggio indica `componente:parametro`. Scegli un valore ammesso in [Componenti Smart ui.*](/it/components/simai-framework/smart-ui/). |
| `SMART_PROPS_INVALID` | I parametri del componente Smart non superano la verifica. Il messaggio indica il percorso del campo. Confrontalo con il descrittore del componente. |
| `TYPED_COMPONENT_UNSUPPORTED` | Il blocco Docara non esiste. Controlla il nome nel [catalogo dei componenti](/it/components/). |

## Struttura della pagina

Prima di generare l’output Docara suddivide la pagina in blocchi e verifica che ciascuno sia chiuso e in una posizione ammessa.

| Codice | Causa e rimedio |
| --- | --- |
| `DOCUMENT_TYPED_DIRECTIVE_UNCLOSED`, `DOCUMENT_COMPONENT_BLOCK_UNCLOSED`, `DOCUMENT_SMART_UNCLOSED` | Manca la riga di chiusura. Aggiungi una riga `:::` con tanti due punti quanti nella riga di apertura. |
| `DOCUMENT_TYPED_DIRECTIVE_NESTED_FORBIDDEN`, `DOCUMENT_COMPONENT_BLOCK_NESTED_FORBIDDEN`, `DOCUMENT_SMART_NESTED_FORBIDDEN` | Il blocco non ammette blocchi annidati. Sposta il blocco interno all’esterno. Solo [surface](/it/components/layout/surface/), [grid](/it/components/layout/grid/) e [card](/it/components/layout/card/) ammettono altri blocchi, elencati nelle rispettive pagine. |
| `DOCUMENT_COMPONENT_ALIAS_UNKNOWN` | Il nome dopo `:::` non corrisponde a un blocco Docara o a un componente del progetto. Controllalo nel [catalogo](/it/components/). |
| `DOCUMENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `DOCUMENT_COMPONENT_SLOT_REQUIRED` | Il blocco è vuoto ma richiede contenuto visibile. Inserisci testo o rimuovi il blocco. |
| `DOCUMENT_COMPONENT_BLOCK_CHILD_INVALID`, `DOCUMENT_IR_EXAMPLE_COMPONENT_BOUNDARY_INVALID` | Un blocco di codice attraversa il confine di un blocco Docara. Chiudi il codice prima della riga `:::`. Se l’esempio contiene a sua volta `:::`, usa un delimitatore più lungo: quattro accenti gravi o `~~~`. |
| `DOCUMENT_IR_CODE_BLOCK_UNCLOSED` | Il blocco di codice non è chiuso. Aggiungi una riga finale con gli stessi accenti gravi dell’apertura. |
| `DOCUMENT_IR_CODE_BLOCK_OPENING_INVALID` | Il delimitatore iniziale è più corto di tre caratteri o mescola accenti gravi e tilde. Usa tre accenti gravi o tre tilde, seguiti dal linguaggio. |
| `DOCUMENT_IR_EXAMPLE_UNCLOSED` | Il blocco [example](/it/components/blocks/example/) non è chiuso. Aggiungi una riga `:::` dopo l’ultimo blocco di codice. |
| `DOCUMENT_HTML_COMMENT_UNCLOSED` | Il commento `<!--` non è chiuso. Aggiungi `-->`. |
| `DOCUMENT_DIRECTIVE_LIMIT_EXCEEDED` | La pagina contiene più di 128 blocchi. Dividila in più pagine. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MIN` | Un blocco surface o grid è vuoto. Aggiungi contenuto o rimuovilo. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MAX` | Troppi elementi annidati, per esempio oltre 64 schede in una surface. Dividi il contenuto in più blocchi. |
| `DOCUMENT_CONTAINER_CHILD_FORBIDDEN`, `DOCUMENT_CONTAINER_SMART_CHILD_FORBIDDEN` | Il blocco interno non è ammesso, per esempio una surface dentro un’altra o un componente del progetto non dichiarato incorporabile. Spostalo all’esterno. La pagina del blocco indica quali elementi accetta. |
| `DOCUMENT_CONTAINER_DEPTH_EXCEEDED` | L’annidamento è troppo profondo. La catena più profonda ammessa è «surface → grid → card». |
| `DOCUMENT_SMART_PROPS_JSON_INVALID` | I parametri del componente di progetto non sono JSON valido. Verifica virgolette e virgole. |
| `DOCUMENT_SMART_PROPS_INVALID` | I parametri non sono un oggetto `{…}`. Racchiudili tra parentesi graffe. |
| `DOCUMENT_IR_INPUT_INVALID` | Impossibile leggere il testo della pagina come UTF-8. Salva il file in UTF-8. |

## Componenti del progetto

I componenti del progetto si trovano in `smart/`. Richiamali con un blocco `:::project.name` e parametri JSON. Per crearli consulta [Componenti Smart](/it/development/smart-components/).

| Codice | Causa e rimedio |
| --- | --- |
| `PROJECT_SMART_ROOT_UNSAFE` | `docara.json` dichiara il namespace `smart`, ma la directory `smart/` manca o è un collegamento. Crea una directory normale `smart/` nella radice del progetto. |
| `PROJECT_SMART_TREE_UNSAFE` | La directory `smart/` contiene un collegamento simbolico o un elemento diverso da un file. Sostituisci i collegamenti con file reali. |
| `PROJECT_SMART_CONFIGURATION_INVALID` | La sezione `smart` di `docara.json` non è valida. Scrivi `{"smart": {"namespace": "project"}}`. |
| `PORTABLE_SMART_PROPS_INVALID`, `PORTABLE_SMART_PROP_POLICY_FORBIDDEN` | Un parametro non supera la verifica o non è impostabile in Markdown. Il messaggio indica componente e parametro. Confrontali con `docara inspect smart <name> --json`. |
| `PORTABLE_SMART_VIEW_UNKNOWN`, `PORTABLE_SMART_PRESET_UNKNOWN` | La vista (`view`) o il preset (`preset`) non esiste. Usa un nome restituito da `docara inspect smart <name> --json` o elimina il parametro. |
| `PORTABLE_SMART_REQUIRED_SLOT_MISSING` | Uno slot obbligatorio è vuoto, per esempio le opzioni di un menu a discesa. Aggiungi gli elementi figli nello slot. |
| `PORTABLE_SMART_CHILD_SLOT_FORBIDDEN`, `PORTABLE_SMART_CHILD_COUNT_INVALID`, `PORTABLE_SMART_CHILD_INVALID`, `PORTABLE_SMART_CHILDREN_INVALID`, `PORTABLE_SMART_CHILDREN_COLLISION`, `PORTABLE_SMART_SLOTS_INVALID` | Gli elementi figli sono nello slot errato, troppo numerosi, del tipo sbagliato o dichiarati sia nella chiamata sia nella vista. Confronta slot ed elementi con `docara inspect smart <name> --json`. |
| `PORTABLE_SMART_PARENT_FORBIDDEN` | Il componente è dentro un altro componente che non lo accetta. Spostalo all’esterno o scegli un genitore ammesso. |
| `PORTABLE_SMART_COMPOSITION_DEPTH_EXCEEDED` | I componenti sono annidati troppo in profondità. Riduci i livelli. |
| `PORTABLE_SMART_ARTIFACT_INVALID`, `PORTABLE_SMART_ARTIFACT_UNSAFE`, `PORTABLE_SMART_CONTRACT_INVALID`, `PORTABLE_SMART_PROVIDER_MISMATCH`, `PORTABLE_SMART_LEGACY_ADAPTER_INVALID` | I file in `smart/<name>/` sono danneggiati, in una posizione errata o incompatibili con `manifest.json`. Esegui `docara validate smart <name>` e correggi il file segnalato. Per un nuovo componente parti da `docara scaffold smart <name> --dry-run`. |

## Esempi condivisi della directory examples

Un esempio condiviso risiede in `examples/<path>/` e si richiama con `:::example {id="<path>"}`. Consulta [Esempio interattivo](/it/components/blocks/example/#esempio-condiviso-nel-progetto).

| Codice | Causa e rimedio |
| --- | --- |
| `PROJECT_EXAMPLES_ROOT_MISSING` | Manca `examples/` nella radice del progetto. Crea la directory accanto a `docara.json`. |
| `PROJECT_EXAMPLE_NOT_FOUND` | Nessuna directory corrisponde a questo `id`. Verifica il percorso: `id="utilities/animation-duration"` cerca `examples/utilities/animation-duration/`. |
| `PROJECT_EXAMPLE_CASE_COLLISION` | Maiuscole e minuscole dell’`id` non corrispondono alla directory oppure due file differiscono solo per questo. Scrivi il percorso in minuscolo e rinomina i duplicati. |
| `PROJECT_EXAMPLE_PATH_ESCAPE`, `PROJECT_EXAMPLE_PATH_INVALID` | Il percorso esce da `examples/` o la directory non è leggibile. Metti l’esempio in una directory normale dentro `examples/`, senza collegamenti. |
| `PROJECT_EXAMPLE_FILE_FORBIDDEN` | Oltre ai file di base sono ammessi solo la cartella `assets/` e le varianti linguistiche HTML, CSS e JS. Usa nel nome un codice dichiarato in `locales` in `docara.json` e sposta gli altri file in `assets/`. |
| `PROJECT_EXAMPLE_BASE_SOURCE_MISSING` | Esiste una variante come `index.it.html`, ma manca il file di base. Aggiungi `index.html` per le lingue senza una propria variante HTML. |
| `PROJECT_EXAMPLE_SOURCE_INVALID` | `index.html`, `index.css` o `index.js` supera 1 MiB, non è UTF-8 o è un collegamento simbolico o fisico. Usa un file normale in UTF-8 e riducine le dimensioni. |
| `PROJECT_EXAMPLE_ASSET_ROOT_INVALID` | `assets` non è una directory normale. Sostituiscilo con una directory. |
| `PROJECT_EXAMPLE_ASSET_INVALID` | Un file in `assets/` è un collegamento, supera 10 MiB o è un file di testo non UTF-8. Sostituiscilo con un file normale nel formato e nelle dimensioni ammessi. |
| `PROJECT_EXAMPLE_ASSET_TYPE_FORBIDDEN` | Il tipo di file in `assets/` non è supportato. Sono ammessi AVIF, CSS, GIF, ICO, JPEG, JS, JSON, MP3, MP4, OTF, PDF, PNG, SVG, TTF, TXT, WAV, WebM, webmanifest, WebP, WOFF e WOFF2. |
| `PROJECT_EXAMPLE_ASSET_TOTAL_LIMIT` | I file di `assets/` di un singolo esempio superano 50 MiB complessivi. Riduci o elimina i file più grandi. |

## Verifica della pagina

Questi risultati sono disponibili prima della build con `docara validate page <address>` e `docara inspect page`.

| Codice | Causa e rimedio |
| --- | --- |
| `PAGE_LINK_TARGET_MISSING` | Un collegamento punta a una pagina inesistente del sito. Correggi l’indirizzo. |
| `PAGE_ASSET_MISSING` | L’immagine punta a un file inesistente. Aggiungilo in `assets/` o correggi il percorso. |

## Sommario e ricerca nella pagina

| Codice | Causa e rimedio |
| --- | --- |
| `DOCUMENT_OUTLINE_DEPTH_INVALID` | `reading.toc_depth` è fuori intervallo. Indica un numero da 2 a 6. |
| `DOCUMENT_OUTLINE_HEADING_TEXT_REQUIRED` | Un titolo non contiene testo, per esempio è composto solo da un’immagine senza testo alternativo. Aggiungi testo al titolo o all’immagine. |
| `DOCUMENT_OUTLINE_INVALID_UTF8`, `SEARCH_TEXT_INVALID_UTF8` | La pagina contiene byte che non sono UTF-8. Salva il file in UTF-8. |
