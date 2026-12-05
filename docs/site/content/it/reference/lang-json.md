---
description: "Etichette di ricerca, navigazione, copia e accessibilità in content/<locale>/lang.json. Il riferimento elenca le chiavi e le stringhe associate."
tags: [lang-json, etichette, traduzione, interfaccia, i18n]
---

# Etichette dell’interfaccia in lang.json

Per ogni lingua le etichette riutilizzate nell’interfaccia si trovano in `content/<locale>/lang.json`: ricerca, sommario, pulsante di copia, collegamenti tra pagine e testi per i lettori di schermo. Il contenuto delle pagine e le descrizioni dei componenti restano in Markdown.

## Creare `lang.json`

Esempio per `content/it/lang.json`:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "search": {
    "placeholder": "Cerca nella documentazione"
  },
  "code": {
    "copy": "Copia",
    "copied": "Copiato"
  }
}
```

I gruppi di primo livello sono quelli del vocabolario condiviso dell’interfaccia in `resources/schemas/lang.schema.json`: `accessibility`, `atlas`, `blocks`, `code`, `common`, `copy`, `effects`, `error`, `examples`, `language`, `navigation`, `reader`, `redirect`, `reference`, `search`, `shell`, `toc` e `transitions`. Il gruppo `examples` contiene soltanto le etichette degli esempi, come il pulsante dell’anteprima adattiva. In `blocks` e `atlas` si trovano le etichette dei blocchi e dell’elenco Design Atlas generate durante la build. In `reference` si trovano quelle del [riferimento del componente](/it/components/code-and-data/component-reference/). I gruppi `pages`, `components` e `catalog` sono vietati: i testi delle pagine e le descrizioni dei componenti appartengono al Markdown.

## Dichiarare la lingua

In `docara.json` specifica la directory dei contenuti, il prefisso dell’indirizzo, la direzione di scrittura e le lingue di riserva esplicite (`fallbacks`):

```json
{
  "label": "Italiano",
  "direction": "ltr",
  "content_root": "content/it",
  "public_prefix": "it",
  "fallbacks": ["en"]
}
```

Questo oggetto è il contenuto della voce `locales.it` in `docara.json`. Se manca un’etichetta condivisa nel file italiano, Docara può recuperarla dal file `content/en/lang.json` esplicitamente configurato. Questo meccanismo non sostituisce le pagine Markdown.

## Verificare il sito

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

La build verifica lo schema di `lang.json`, i tag BCP 47, le catene di lingue di riserva e la presenza delle stringhe effettivamente usate. Gli errori più comuni sono:

- `LOCALE_FALLBACK_NOT_CONFIGURED` — una lingua di riserva non è dichiarata in `locales`;
- `LOCALE_FALLBACK_CYCLE` — la catena di lingue di riserva contiene un ciclo;
- `MESSAGE_NOT_FOUND` — un’etichetta condivisa manca sia nella lingua corrente sia nelle sue lingue di riserva.

Docara non prevede un pacchetto lingua separato, un campo `language_pack` o una directory `languages/`.

## Tutte le stringhe dell’interfaccia

Le tabelle elencano le stringhe riconosciute da Docara. In `lang.json` ogni chiave corrisponde a oggetti annidati, per esempio `search.placeholder` si scrive `{"search": {"placeholder": "..."}}`. Mantieni nella traduzione i segnaposto fra parentesi graffe, come `{count}`: Docara li sostituisce con i valori effettivi.

Le tabelle della versione sorgente vengono generate dal codice dell’interfaccia e dai modelli iniziali con `php scripts/capture-lang-reference.php`. Di seguito sono riportate le stringhe inglesi e i corrispondenti testi italiani.

<!-- docara:lang-reference:start -->

### Stringhe obbligatorie

Ogni lingua deve fornire queste stringhe nel proprio `lang.json` o in una lingua di riserva indicata in `fallbacks`. In caso contrario la build si interrompe con `MESSAGE_NOT_FOUND`. Non esistono valori predefiniti per queste chiavi. `docara init` inserisce i testi dei modelli iniziali inglese o russo.

| Chiave e posizione | Inglese | Italiano |
| --- | --- | --- |
| `shell.skip_to_content` — Collegamento per saltare al contenuto usando la tastiera, all’inizio della pagina | Skip to content | Vai al contenuto |
| `navigation.open` — Pulsante che apre il menu sul telefono | Open navigation | Apri il menu di navigazione |
| `navigation.mobile_title` — Titolo del menu sul telefono | Navigation | Navigazione |
| `navigation.primary` — Etichetta del menu superiore per i lettori di schermo | Primary | Navigazione principale |
| `navigation.sections` — Etichetta del menu delle sezioni a sinistra | Documentation | Documentazione |
| `navigation.title` — Titolo dell’elenco delle sezioni | Sections | Sezioni |
| `navigation.close` — Pulsante che chiude il menu sul telefono | Close navigation | Chiudi il menu di navigazione |
| `navigation.breadcrumbs` — Nome del percorso di navigazione per i lettori di schermo | Breadcrumbs | Percorso di navigazione |
| `navigation.breadcrumbs_expand` — Pulsante per mostrare i livelli nascosti del percorso | Show hidden breadcrumb levels | Mostra i livelli nascosti del percorso |
| `navigation.outline` — Titolo del sommario della pagina | Contents | Indice |
| `navigation.outline_close` — Pulsante per chiudere il sommario sul telefono | Close page outline | Chiudi l’indice della pagina |
| `navigation.previous_next` — Etichetta del gruppo di collegamenti alla pagina precedente e successiva | Page navigation | Navigazione tra le pagine |
| `navigation.previous` — Collegamento alla pagina precedente | Previous | Precedente |
| `navigation.next` — Collegamento alla pagina successiva | Next | Successiva |
| `navigation.expand` — Inizio dell’etichetta del pulsante che espande una sezione del menu | "Expand: " | Espandi:  |
| `navigation.collapse` — Inizio dell’etichetta del pulsante che comprime una sezione del menu | "Collapse: " | Comprimi:  |
| `navigation.contains_current` — Testo aggiunto all’etichetta della sezione contenente la pagina aperta | , contains the current page | , contiene la pagina corrente |
| `language.label` — Etichetta del selettore della lingua | Language | Lingua |
| `search.open` — Pulsante che apre la ricerca | Open documentation search | Apri la ricerca nella documentazione |
| `search.label` — Etichetta del pulsante di ricerca | Search | Cerca |
| `search.title` — Titolo della finestra di ricerca | Search documentation | Cerca nella documentazione |
| `search.close` — Pulsante che chiude la ricerca | Close search | Chiudi la ricerca |
| `search.query` — Etichetta del campo di ricerca | Query | Testo da cercare |
| `search.placeholder` — Suggerimento mostrato nel campo di ricerca vuoto | For example, inheritance | Ad esempio, ereditarietà |
| `search.idle` — Testo prima di immettere una ricerca | Enter at least 2 characters | Inserisci almeno 2 caratteri |
| `search.loading` — Messaggio durante il caricamento dell’indice | Loading search… | Caricamento della ricerca… |
| `search.found` — Numero di risultati, indicato da `{count}` | Found: {count} | Risultati: {count} |
| `search.empty` — Messaggio quando non ci sono risultati | No results found | Nessun risultato |
| `search.error` — Messaggio se la ricerca non si carica | Search is temporarily unavailable. Reload the page and try again. | La ricerca è temporaneamente indisponibile. Ricarica la pagina e riprova. |
| `search.navigate` — Tasto per scorrere i risultati | navigate | spostati tra i risultati |
| `search.open_result` — Tasto per aprire un risultato | open | apri il risultato |
| `search.dismiss` — Tasto per chiudere la ricerca | close | chiudi |
| `reader.open` — Pulsante per aprire il pannello delle impostazioni di lettura | Open reading settings | Apri le impostazioni di lettura |
| `reader.close` — Pulsante per chiudere il pannello | Close reading settings | Chiudi le impostazioni di lettura |
| `reader.theme_title` — Nome dell’impostazione del tema | Theme | Tema |
| `reader.theme_description` — Spiegazione dell’impostazione del tema | Choose a light or dark appearance. | Scegli un tema chiaro o scuro. |
| `reader.theme_system` — Opzione che segue il tema del sistema | Use system setting | Usa il tema di sistema |
| `reader.theme_light` — Opzione del tema chiaro | Light | Chiaro |
| `reader.theme_dark` — Opzione del tema scuro | Dark | Scuro |
| `reader.saved` — Conferma di salvataggio: `{setting}` indica l’impostazione e `{value}` il valore | Saved: {setting} — {value}. | Impostazione salvata: {setting} — {value}. |
| `reader.applied_not_saved` — Messaggio se il browser impedisce il salvataggio | The setting was applied. The browser did not allow the choice to be saved. | L’impostazione è stata applicata, ma il browser non ha consentito di salvarla. |
| `reader.restored` — Messaggio dopo il ripristino delle impostazioni | The site settings have been restored. | Le impostazioni del sito sono state ripristinate. |
| `redirect.title` — Titolo della pagina di reindirizzamento | Page moved | Pagina spostata |
| `redirect.message` — Testo della pagina di reindirizzamento | The page address has changed. | L’indirizzo della pagina è cambiato. |
| `redirect.link` — Collegamento al nuovo indirizzo nella pagina di reindirizzamento | Open the current page | Apri la pagina al nuovo indirizzo |

### Stringhe facoltative

Quando manca una stringa in `lang.json`, Docara usa il testo integrato: russo per la lingua russa, inglese per le altre.

| Chiave e posizione | Inglese | Italiano |
| --- | --- | --- |
| `code.copy` — Pulsante per copiare il codice | Copy | Copia |
| `code.copied` — Conferma della copia | Copied | Copiato |
| `code.plain` — Etichetta di un blocco di codice senza indicazione del linguaggio | Code | Codice |
| `code.wrap` — Pulsante per mandare a capo le righe di codice lunghe | Wrap source lines | Manda a capo le righe lunghe |
| `code.unwrap` — Pulsante per disattivare il ritorno a capo del codice | Keep original source lines | Mantieni le righe originali |
| `code.added` — Parola letta dal lettore di schermo prima di una riga aggiunta | added | Riga aggiunta |
| `code.removed` — Parola letta dal lettore di schermo prima di una riga rimossa | removed | Riga rimossa |
| `navigation.repository` — Etichetta dell’icona del repository nell’intestazione | Source repository | Repository del codice sorgente |
| `effects.pause` — Pulsante che sospende l’animazione dello sfondo Hero | Pause background animation | Metti in pausa l’animazione di sfondo |
| `effects.play` — Pulsante che avvia l’animazione dello sfondo Hero | Play background animation | Avvia l’animazione di sfondo |
| `effects.skip` — Collegamento da tastiera per saltare una scena Hero con `layout=stage` | Skip the scene | Salta la scena |
| `examples.example` — Etichetta di un esempio interattivo | Example | Esempio |
| `examples.viewer` — Pulsante per vedere l’esempio a larghezze diverse | Check responsive preview | Verifica l’anteprima a diverse larghezze |
| `examples.viewer_exit` — Pulsante per uscire dal controllo della larghezza | Exit responsive preview | Esci dall’anteprima adattiva |
| `examples.viewer_dialog` — Etichetta della finestra di verifica della larghezza | Responsive example preview | Anteprima dell’esempio a diverse larghezze |
| `examples.desktop_scroll` — Testo sopra un esempio desktop con scorrimento orizzontale | 1280 · 100 % · scroll | 1280 · 100% · scorrimento |
| `examples.desktop_scroll_label` — Nome dell’area di scorrimento di un esempio desktop | Example 1280 px wide, scrolls sideways | Esempio largo 1280 pixel con scorrimento orizzontale |
| `examples.tablet_scroll` — Testo sopra un esempio tablet con scorrimento orizzontale | 768 · 100 % · scroll | 768 · 100% · scorrimento |
| `examples.tablet_scroll_label` — Nome dell’area di scorrimento di un esempio tablet | Example 768 px wide, scrolls sideways | Esempio largo 768 pixel con scorrimento orizzontale |
| `examples.viewport_group` — Etichetta del selettore di larghezza | Preview width | Larghezza dell’anteprima |
| `examples.viewport_desktop` — Opzione di larghezza desktop | Desktop | Computer |
| `examples.viewport_tablet` — Opzione di larghezza tablet | Tablet | Tablet |
| `examples.viewport_mobile` — Opzione di larghezza telefono | Mobile | Telefono |
| `examples.log_title` — Etichetta del registro sotto un esempio | Example log | Registro dell’esempio |
| `examples.log_events` — Scheda degli eventi nel registro | Events | Eventi |
| `examples.log_console` — Scheda della console nel registro | Console | Console |
| `examples.log_clear` — Pulsante per svuotare il registro | Clear the log | Svuota il registro |
| `examples.log_collapse` — Pulsante per comprimere il registro | Collapse the log | Comprimi il registro |
| `examples.log_expand` — Pulsante per espandere il registro | Expand the log | Espandi il registro |
| `examples.log_events_empty` — Testo della scheda eventi vuota | The example's events appear here | Qui appariranno gli eventi dell’esempio |
| `examples.log_console_empty` — Testo della scheda console vuota | The console is empty | La console è vuota |
| `reader.font_size_title` — Nome dell’impostazione della dimensione del carattere | Font size | Dimensione del carattere |
| `reader.font_size_description` — Descrizione dell’impostazione della dimensione del carattere | Changes the size of the whole documentation interface. | Modifica la dimensione dei caratteri in tutta l’interfaccia della documentazione. |
| `reader.font_size_small` — Opzione per il carattere piccolo | Small | Piccola |
| `reader.font_size_normal` — Opzione per il carattere normale | Normal | Normale |
| `reader.font_size_large` — Opzione per il carattere grande | Large | Grande |
| `reader.content_width_title` — Nome dell’impostazione della larghezza della pagina | Page width | Larghezza della pagina |
| `reader.content_width_description` — Descrizione dell’impostazione della larghezza della pagina | Wide uses the full window and does not limit line length. | La modalità ampia utilizza l’intera finestra senza limitare la lunghezza delle righe. |
| `reader.content_width_normal` — Opzione di larghezza normale | Normal | Normale |
| `reader.content_width_wide` — Opzione di pagina larga | Wide | Ampia |
| `reader.density_title` — Nome dell’impostazione della densità dell’interfaccia | Density | Densità |
| `reader.density_description` — Descrizione dell’impostazione della densità | Compact makes every element one size smaller, so more fits on the screen. | La modalità compatta riduce ogni elemento di una misura per mostrare più contenuti sullo schermo. |
| `reader.density_normal` — Opzione di densità normale | Normal | Normale |
| `reader.density_compact` — Opzione per l’interfaccia compatta | Compact | Compatta |
| `reader.color_title` — Nome dell’impostazione del colore del sito | Colour | Colore |
| `reader.color_description` — Descrizione dell’impostazione del colore | The main colour of the site design. | Il colore principale del sito. |
| `reader.color_site` — Opzione per il colore proprio del sito | Site colour | Colore del sito |
| `reader.outline_hide` — Pulsante per nascondere il sommario | Hide page contents | Nascondi l’indice della pagina |
| `reader.outline_show` — Pulsante per mostrare di nuovo il sommario | Show page contents | Mostra l’indice della pagina |
| `reader.focus_mode` — Pulsante per attivare la modalità lettura | Reading mode | Modalità lettura |
| `reader.focus_mode_exit` — Pulsante per uscire dalla modalità lettura | Exit reading mode (Esc) | Esci dalla modalità lettura (Esc) |
| `reader.reset_all` — Pulsante per ripristinare tutte le impostazioni di lettura | Reset settings | Ripristina le impostazioni |
| `reader.panel_title` — Titolo del pannello delle impostazioni | Settings | Impostazioni |
| `navigation.backlinks_heading` — Titolo del blocco `:::backlinks` | Referenced by | Pagine che rimandano a questa pagina |
| `navigation.backlinks_empty` — Testo del blocco quando non ci sono collegamenti in entrata | No backlinks yet. | Nessuna pagina rimanda ancora a questa pagina. |

### Stringhe scritte durante la build

Anche queste etichette possono essere impostate in `lang.json` nei gruppi `error`, `language`, `blocks`, `atlas` ed `examples`. Se mancano, Docara usa il testo integrato russo per il russo e inglese per le altre lingue.

| Chiave e posizione | Inglese | Italiano |
| --- | --- | --- |
| `error.not_found.title` — Titolo della pagina 404 | Page not found | Pagina non trovata |
| `error.not_found.message` — Testo della pagina 404 | There is no page at this address. It may have moved, or the address has a typo. | Nessuna pagina a questo indirizzo. Potrebbe essere stata spostata oppure l’indirizzo potrebbe contenere un errore. |
| `error.not_found.home` — Collegamento alla pagina iniziale dalla pagina 404 | Go to the home page | Vai alla pagina iniziale |
| `error.not_found.search` — Pulsante di ricerca nella pagina 404 | Search the documentation | Cerca nella documentazione |
| `language.fallback_notice` — Avviso su una pagina in attesa di traduzione. `{source}` rimanda all’originale | This page is being translated; the original is shown ({source}). | La traduzione di questa pagina è in corso. È visualizzata la versione originale ({source}). |
| `examples.preview_title` — Etichetta del riquadro con il risultato di un esempio | Example result | Risultato dell’esempio |
| `blocks.diagram` — Etichetta di un diagramma privo di `title` | Diagram | Diagramma |
| `blocks.math` — Nome della formula per i lettori di schermo quando manca `label` | Mathematical formula | Formula matematica |
| `blocks.html` — Nome del riquadro di un esempio HTML | HTML example | Esempio HTML |
| `atlas.empty` — Testo dell’elenco vuoto nel Design Atlas | The accepted Atlas has no entries for this filter. | L’atlante approvato non contiene voci corrispondenti a questo filtro. |
| `atlas.owner` — Etichetta del responsabile nel Design Atlas | Owner | Responsabile |
| `atlas.namespace` — Etichetta del namespace nel Design Atlas | namespace | Spazio dei nomi |
| `atlas.origin` — Etichetta dell’origine nel Design Atlas | origin | Origine |
| `atlas.provider` — Etichetta del provider nel Design Atlas | provider | Fornitore |
| `atlas.authoring` — Etichetta della modalità di collegamento nel Design Atlas | authoring | Modalità di integrazione |
| `atlas.capabilities` — Etichetta delle funzionalità nel Design Atlas | Capabilities | Funzionalità |
| `atlas.container` — Etichetta delle regole di annidamento dei contenitori nel Design Atlas | Container | Contenitore |
| `set.version` — Nome e numero di versione del set nel piè di pagina (`shell.set-passport`) | {title} {version} | {title} {version} |
| `set.build` — Nome del set e codice breve di build finché non è disponibile un numero di versione | {title}, build {revision} | {title}, build {revision} |
| `set.framework_from` — Versione richiesta di SIMAI Framework quando è indicato un limite inferiore | For SIMAI Framework {version} and later | Per SIMAI Framework dalla versione {version} in poi |
| `set.framework` — Versione richiesta di SIMAI Framework per gli altri intervalli | For SIMAI Framework {range} | Per SIMAI Framework {range} |
| `set.licence` — Licenza del set nel piè di pagina | Licence: {licence} | Licenza: {licence} |
| `set.source` — Collegamento al codice sorgente del set nel piè di pagina | Source code | Codice sorgente |
| `set.history` — Collegamento alla cronologia delle versioni nel piè di pagina | Version history | Cronologia delle versioni |
| `reference.tag` — Etichetta del tag del componente in `:::component_reference` | Tag | Tag |
| `reference.summary` — Etichetta della funzione del componente in `:::component_reference` | Purpose | Scopo |
| `reference.contract` — Etichetta del contratto con ID e versione del manifest in `:::component_reference` | Contract | Contratto |
| `reference.contract_version` — Identificatore e versione del contratto dai segnaposto `{id}` e `{version}` in `:::component_reference` | {id}, version {version} | {id}, versione {version} |
| `reference.lifecycle` — Etichetta del ciclo di vita del componente in `:::component_reference` | Lifecycle | Ciclo di vita |
| `reference.lifecycle_experimental` — Stato del ciclo di vita `experimental` in `:::component_reference` | experimental: the API may change between releases | Sperimentale: l’API può cambiare tra una versione e l’altra |
| `reference.lifecycle_stable` — Stato del ciclo di vita `stable` in `:::component_reference` | stable | Stabile |
| `reference.section_attributes` — Titolo della sezione degli attributi in `:::component_reference` | Attributes | Attributi |
| `reference.section_events` — Titolo della sezione degli eventi in `:::component_reference` | Events | Eventi |
| `reference.section_methods` — Titolo della sezione dei metodi in `:::component_reference` | Methods | Metodi |
| `reference.section_css` — Titolo della sezione delle variabili CSS in `:::component_reference` | CSS variables | Variabili CSS |
| `reference.section_accessibility` — Titolo della sezione sull’accessibilità in `:::component_reference` | Accessibility | Accessibilità |
| `reference.attribute` — Intestazione della colonna dell’attributo in `:::component_reference` | Attribute | Attributo |
| `reference.values` — Intestazione della colonna dei valori dell’attributo in `:::component_reference` | Values | Valori |
| `reference.default` — Intestazione della colonna del valore predefinito in `:::component_reference` | Default | Valore predefinito |
| `reference.description` — Intestazione della colonna della descrizione in `:::component_reference` | Description | Descrizione |
| `reference.required` — Indicazione di un attributo obbligatorio in `:::component_reference` | required | Obbligatorio |
| `reference.empty` — Stringa vuota usata come valore in `:::component_reference` | empty | Vuoto |
| `reference.event` — Intestazione della colonna dell’evento in `:::component_reference` | Event | Evento |
| `reference.detail` — Intestazione della colonna dei dati dell’evento in `:::component_reference` | Data in detail | Dati in detail |
| `reference.former_events` — Testo che precede i nomi precedenti degli eventi in `:::component_reference` | Former names, still sent after the current event with the same detail: | Dopo l’evento corrente vengono ancora emessi gli eventi con i nomi precedenti e lo stesso valore di detail: |
| `reference.method` — Intestazione della colonna del metodo in `:::component_reference` | Method | Metodo |
| `reference.returns` — Intestazione della colonna del risultato del metodo in `:::component_reference` | Returns | Valore restituito |
| `reference.variable` — Intestazione della colonna della variabile CSS in `:::component_reference` | Variable | Variabile |
| `reference.type` — Intestazione della colonna del tipo della variabile CSS in `:::component_reference` | Type | Tipo |
| `reference.role` — Etichetta del ruolo in `:::component_reference` | Role | Ruolo |
| `reference.accessible_name` — Etichetta del nome accessibile in `:::component_reference` | Accessible name | Nome accessibile |
| `reference.name_required` — Nome accessibile `required` in `:::component_reference` | required | Obbligatorio |
| `reference.name_optional` — Nome accessibile `optional` in `:::component_reference` | optional | Facoltativo |
| `reference.keyboard` — Etichetta della tastiera in `:::component_reference` | Keyboard | Tastiera |
| `reference.focus` — Etichetta del comportamento del focus in `:::component_reference` | Focus | Focus |
| `reference.none` — Testo per un elemento non dichiarato dal manifest in `:::component_reference` | Not declared in the manifest. | Non dichiarato nel manifesto. |

### Stringhe integrate non modificabili

Docara scrive queste stringhe durante la build in inglese o in russo. Per queste righe il testo italiano in tabella è una traduzione di riferimento. Il file `lang.json` non consente di cambiarle: la chiave `schema` identifica lo schema del file stesso e il credito a Docara rientra nel controllo del marchio.

| Chiave e posizione | Inglese | Italiano |
| --- | --- | --- |
| `examples.result_label` — Etichetta del risultato in un esempio creato con `docara scaffold` | Result | Risultato |
| `schema.field` — Intestazione della colonna del campo nel riferimento alle impostazioni | Field | Campo |
| `schema.description` — Intestazione della colonna della descrizione | What it does | Descrizione |
| `schema.default` — Etichetta del valore predefinito sotto la descrizione di un campo | Default | Valore predefinito |
| `schema.required` — Contrassegno di un campo obbligatorio | required | Obbligatorio |
| `schema.details` — Etichetta dei dettagli tecnici espandibili del campo | Technical details | Dettagli tecnici |
| `schema.type` — Etichetta del tipo del campo | Type | Tipo |
| `schema.scope` — Etichetta del livello dell’impostazione | Level | Livello |
| `schema.validation` — Etichetta della regola di validazione | Validation | Validazione |
| `schema.provenance` — Etichetta della posizione nello schema | Schema | Schema |
| `schema.description_missing` — Testo quando manca la descrizione di un campo | No description yet. | Descrizione non ancora disponibile. |
| `schema.inherited` — Indicazione del valore ereditato | inherited | Ereditato |
| `schema.default_inherited` — Valore ereditato o integrato in assenza di eredità. `{value}` indica il valore integrato | inherited; otherwise {value} | Ereditato, altrimenti {value} |
| `schema.path` — Etichetta del percorso esatto del campo | Path | Percorso |
| `schema.key_region` — Nome della regione nel percorso del campo | region | Regione |
| `schema.key_locale` — Codice della lingua nel percorso del campo | locale | Lingua |
| `schema.key_any` — Chiave arbitraria nel percorso del campo | key | Chiave |
| `branding.credit` — Credito a Docara. `{docara}` contiene il collegamento | Made with {docara} | Realizzato con {docara} |

### Chiavi non utilizzate

I modelli di `docara init` scrivono `reader.appearance`, `reader.appearance_description` e `reader.help`, ma l’interfaccia di Docara 3.x attualmente non le mostra.

<!-- docara:lang-reference:end -->

## Vedi anche

- [Sito multilingue](/it/authoring/multilingual-site/) — lingue e lingue di riserva
- [Codici di errore di lang.json](/it/reference/errors/site/#stringhe-dell-interfaccia-di-lang-json)
- [Effetti di sfondo](/it/components/layout/effects/) — etichette del pulsante di pausa
