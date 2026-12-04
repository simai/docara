---
description: "Codici di docara qa report per completezza, aggiornamento, reperibilità, leggibilità, accessibilità e collegamenti, con cause e rimedi."
tags: [qualità, punteggio, errori]
---

# Errori di qualità della documentazione

Questi codici provengono da [`docara qa report`](/it/authoring/documentation-quality/). Per ogni pagina compaiono in `quality-report.json` e nell’elenco delle correzioni prioritarie. Non interrompono la build. Un avviso indica un probabile ostacolo per il lettore e sottrae 25 punti al gruppo della pagina. Un consiglio suggerisce un controllo editoriale e sottrae 10 punti.

## Completezza

| Codice | Livello | Causa e rimedio |
| --- | --- | --- |
| `QUALITY_PROFILE_PART_MISSING` | Avviso | Manca un elemento richiesto dal profilo, per esempio una sequenza numerata. Per un profilo dedotto è un consiglio. Aggiungi l’elemento o scegli il profilo corretto. Consulta i dettagli con `docara validate page <address>`. |
| `QUALITY_TEMPLATE_MISMATCH` | Avviso | La pagina non segue il modello in `docara.authoring.json`: sezioni mancanti, superflue o fuori ordine, esempio mancante o sezione generata modificata a mano. Correggi le sezioni, elenca le omissioni intenzionali in `template_omit` o rigenera la sezione. Usa `docara validate page <address>` e consulta [Modelli di pagina](/it/authoring/page-templates/). |
| `QUALITY_DESCRIPTION_MISSING` | Avviso | Manca una `description` esplicita nel front matter o in `<page>.page.json`. Quella ricavata dal primo paragrafo non conta. Scrivi una frase che spieghi cosa offre la pagina. |
| `QUALITY_DESCRIPTION_LENGTH` | Consiglio | La descrizione è più breve di 40 caratteri o più lunga di 160. Riscrivila in una frase di lunghezza adeguata. |
| `QUALITY_PAGE_STUB` | Avviso | La pagina ha meno di 80 parole fuori dai blocchi di codice. Completala, uniscila a un’altra pagina o impostala come `draft: true`. |
| `QUALITY_PLACEHOLDER_LEFT` | Avviso | È rimasto del testo guida di `docara scaffold page` fuori dai blocchi di codice. Sostituiscilo con il contenuto definitivo. |
| `QUALITY_DRAFT_LINKED` | Avviso | La pagina rimanda a una bozza `draft: true` non pubblicata. Pubblica la bozza o rimuovi il collegamento. |

## Aggiornamento

| Codice | Livello | Causa e rimedio |
| --- | --- | --- |
| `QUALITY_SOURCE_CHANGED` | Avviso | La fonte è cambiata dopo l’ultima revisione. Il controllo richiede il [tracciamento della documentazione](/it/authoring/documentation-tracking/). Aggiorna la pagina e conferma la revisione con il piano e l’applicazione di `docara documentation`. |

## Reperibilità

| Codice | Livello | Causa e rimedio |
| --- | --- | --- |
| `QUALITY_NOT_IN_NAVIGATION` | Consiglio | Nessun menu del sito porta alla pagina. Aggiungila al menu o collegala dalla pagina della sezione. |
| `QUALITY_NOT_IN_SEARCH` | Consiglio | La ricerca è attiva ma la pagina non è nell’indice. Rimuovi `search.indexed: false` oppure escludi la pagina di servizio dal punteggio con `quality.exclude`. |
| `QUALITY_ORPHAN_PAGE` | Avviso | Nessun’altra pagina rimanda a questa dal proprio testo. I menu non contano e la pagina iniziale della lingua è esclusa. Inserisci un collegamento nelle pagine che il lettore apre prima. |
| `QUALITY_NO_RELATED_LINKS` | Consiglio | Il testo non rimanda ad altre pagine del sito e manca la sezione dei rimandi. Aggiungi collegamenti nel testo o una sezione «Vedi anche». |
| `QUALITY_TOPIC_UNCLEAR` | Consiglio | Mancano tag e nessuna parola del titolo di almeno quattro lettere compare nella descrizione o nel primo paragrafo, neppure in altra forma. Aggiungi `tags` o cita l’argomento del titolo nella descrizione. |

## Leggibilità

| Codice | Livello | Causa e rimedio |
| --- | --- | --- |
| `QUALITY_SENTENCES_LONG` | Consiglio | Le frasi superano in media 20 parole. Il codice inline conta come una parola. Tabelle e paragrafi che elencano nomi in codice, come un elenco di icone, sono esclusi. Dividi le frasi lunghe, esprimendo un’idea per frase. |
| `QUALITY_SENTENCE_TOO_LONG` | Consiglio | Una frase supera 40 parole. Anche qui sono escluse tabelle ed enumerazioni di nomi in codice. Dividi la frase in due o tre. |
| `QUALITY_PAGE_TOO_LONG` | Consiglio | La pagina supera 2500 parole fuori dai blocchi di codice. Dividila per attività o argomento. |
| `QUALITY_NO_SUBHEADINGS` | Consiglio | La pagina supera 600 parole e non ha sezioni `##`. Inserisci sottotitoli utili alla consultazione. |
| `QUALITY_HEADING_TOO_DEEP` | Consiglio | Ci sono titoli di livello 5 o 6. Riduci la profondità a quattro livelli o dividi la pagina. |
| `QUALITY_LATIN_HEAVY` | Consiglio | In una lingua che non usa l’alfabeto latino, oltre il 25% delle parole fuori dal codice è scritto in caratteri latini. Traduci o spiega i termini. Usa il codice per nomi di file, campi e comandi. |
| `QUALITY_TERM_NOT_IN_GLOSSARY` | Consiglio | Tre o più termini inglesi compaiono almeno due volte e mancano nel glossario. Le parole comuni come source, output o title non sono conteggiate. Il controllo richiede un glossario del sito. Spiega i termini o sostituiscili con parole comuni. |

## Accessibilità

| Codice | Livello | Causa e rimedio |
| --- | --- | --- |
| `QUALITY_IMAGE_ALT_MISSING` | Avviso | Un’immagine non ha testo alternativo. Spiega cosa mostra, per esempio `![Schema di build](scheme.png)`. |
| `QUALITY_LINK_TEXT_GENERIC` | Avviso | Il testo del collegamento è vuoto o generico, come «qui», «clicca qui», «altro» o equivalenti in altre lingue. Indica la destinazione, per esempio `[Pubblicare il sito](/it/build/publish/)`. |
| `QUALITY_HEADING_ORDER` | Avviso | La pagina non inizia con un unico titolo `#`. Mantieni un solo titolo di primo livello all’inizio. |
| `QUALITY_HEADING_LEVEL_SKIPPED` | Avviso | Tra due titoli c’è un salto di livello, per esempio da `##` a `####`. Scendi di un livello alla volta. |
| `QUALITY_TABLE_HEADER_MISSING` | Avviso | Una tabella non ha intestazioni. Aggiungi la prima riga con i nomi delle colonne. |
| `QUALITY_LANG_MISSING` | Avviso | La pagina generata non ha `lang` o il suo valore non corrisponde alla lingua della pagina. Verifica la lingua in `docara.json`: è la fonte usata dalla build per `lang`. |

## Collegamenti

| Codice | Livello | Causa e rimedio |
| --- | --- | --- |
| `QUALITY_LINK_BROKEN` | Avviso | Un collegamento nel testo conduce a una pagina o a un file assente dalla build o esterno al sito. Correggi l’indirizzo o ripristina la pagina. |
| `QUALITY_ANCHOR_MISSING` | Avviso | Il collegamento punta a un’ancora `#…` assente nella destinazione. Usa un titolo esistente, ricordando che l’ancora cambia quando il titolo viene rinominato. |

## Errori del comando

| Codice | Causa e rimedio |
| --- | --- |
| `QUALITY_BUILD_MISSING` | Manca una build completa da verificare: `page-metadata.json` non è in `build_<env>/_docara/`. Esegui `docara build <env>` senza `--page` e ripeti il rapporto con lo stesso `--env`. |
| `QUALITY_ENVIRONMENT_INVALID` | Il nome dell’ambiente in `--env` contiene caratteri vietati. Usa lettere, cifre, `_` e `-`, come per `docara build`. |
| `QUALITY_MIN_SCORE_INVALID` | `--min-score` non è un intero da 0 a 100. Indica un valore come `--min-score=80`. |
| `QUALITY_TOP_INVALID` | `--top` non è un intero. Indica per esempio `--top=15`. |
| `QUALITY_OUTPUT_UNSAFE` | `build_<env>.docara` o il file del rapporto è un collegamento simbolico, la directory non è valida o la scrittura è fallita. Rimuovi l’eventuale collegamento e ripeti la build. |
| `QUALITY_SCORE_BELOW_MINIMUM` | In modalità rigorosa il punteggio è sotto `--min-score` o `quality.min_score`. Il comando termina con codice 1. Risolvi i problemi prioritari o abbassa la soglia. |

## Vedi anche

- [Qualità della documentazione](/it/authoring/documentation-quality/) — calcolo del punteggio
- [Profili delle pagine](/it/authoring/page-profiles/)
- [Codici di errore](/it/reference/errors/)
