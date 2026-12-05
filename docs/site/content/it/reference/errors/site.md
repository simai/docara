---
description: "Errori delle impostazioni del sito relativi a reindirizzamenti, lingue, lang.json, ricerca, effetti, pagina 404, indirizzo, tema, marchio e portale. Cause e rimedi."
---

# Errori delle impostazioni del sito

Questi errori riguardano `docara.json`, `redirects.json`, `lang.json` e le impostazioni dell’intero sito. Consulta il riferimento alle [impostazioni del sito](/it/reference/docara-json/) per la descrizione dei campi.

## Reindirizzamenti

Il campo `redirects_file` indica il file delle regole, di solito `redirects.json`. Ogni voce ha la forma `{"from": "vecchio/indirizzo", "to": "nuovo/indirizzo"}`, senza `/` iniziale. Consulta [Reindirizzamenti](/it/authoring/redirects/).

| Codice | Causa e rimedio |
| --- | --- |
| `PORTABLE_REDIRECT_SOURCE_INVALID` | Il percorso in `redirects_file` è assoluto o contiene `..`. Indica un file interno al progetto, per esempio `redirects.json`. |
| `PORTABLE_REDIRECT_SOURCE_UNSAFE`, `PORTABLE_REDIRECT_SOURCE_READ_FAILED` | Il file manca o non è leggibile. Verifica il nome e i permessi di lettura. |
| `PORTABLE_REDIRECT_SOURCE_SYMLINK_FORBIDDEN` | Il percorso attraversa un collegamento simbolico. Sostituiscilo con un file normale. |
| `PORTABLE_REDIRECT_JSON_INVALID` | Il file non è JSON valido. Correggi la sintassi. |
| `PORTABLE_REDIRECT_DOCUMENT_INVALID` | Il file non contiene un oggetto. Usa la struttura `{"schema": "docara.redirects.v1", "version": 1, "redirects": [...]}`. |
| `PORTABLE_REDIRECT_RECORD_INVALID` | Una voce in `redirects` non è un oggetto. Scrivila come `{"from": "...", "to": "..."}`. |
| `PORTABLE_REDIRECT_SOURCE_DUPLICATED` | Lo stesso vecchio indirizzo compare due volte. Mantieni una sola voce. |
| `PORTABLE_REDIRECT_CHAIN_FORBIDDEN` | Un reindirizzamento punta a se stesso o a un indirizzo già reindirizzato. Punta direttamente alla destinazione finale. |
| `PORTABLE_REDIRECT_TARGET_NOT_FOUND` | Il nuovo indirizzo non corrisponde a una pagina esistente. Usa un indirizzo come `it/start/quick-start`, includendo il prefisso se la lingua ne usa uno. |
| `PORTABLE_REDIRECT_TARGET_IDENTITY_INVALID` | Il nuovo indirizzo assomiglia a quello di una pagina ma non coincide esattamente. Copialo dal sito generato senza le barre `/` iniziale e finale. |
| `PORTABLE_REDIRECT_PAGE_COLLISION` | All’indirizzo originario esiste ancora una pagina. Elimina o rinomina la pagina oppure rimuovi il reindirizzamento. |
| `PORTABLE_REDIRECT_ASSET_COLLISION` | L’indirizzo originario coincide con un file di `assets/` o dei contenuti. Scegli un indirizzo diverso o sposta il file. |
| `PORTABLE_REDIRECT_PUBLICATION_FAILED`, `PORTABLE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | La build non è riuscita a scrivere la pagina di reindirizzamento. Verifica spazio libero e permessi della directory, poi ripeti la build. |
| `PORTABLE_REDIRECT_PAGE_IDENTITY_INVALID` | Errore interno: durante la generazione dei reindirizzamenti mancano gli indirizzi esatti delle pagine. Esegui una build completa. Se il problema persiste, segnalalo nel repository Docara. |

## Lingue

Definisci le lingue in `locales` e i relativi indirizzi in `locale_routing`. Consulta [Sito multilingue](/it/authoring/multilingual-site/).

| Codice | Causa e rimedio |
| --- | --- |
| `LOCALE_TAG_INVALID` | Il codice della lingua non è valido. Usa un tag BCP 47 come `it`, `en` o `fr-CA`. |
| `LOCALE_REGISTRY_EMPTY` | `locales` è vuoto. Aggiungi almeno una lingua. |
| `LOCALE_DEFINITION_INVALID` | Il descrittore della lingua non è un oggetto. Specifica un oggetto con `label`, `direction` e `content_root`. |
| `LOCALE_NOT_CONFIGURED` | Una pagina o un comando fa riferimento a una lingua non dichiarata. Aggiungila in `locales` o correggi il codice. |
| `LOCALE_DUPLICATE` | Una lingua è indicata due volte con grafie diverse, per esempio `en-us` e `en-US`. Mantieni una sola chiave. |
| `LOCALE_DIRECTION_INVALID` | `direction` deve essere `ltr` o `rtl`. Scegli il valore corretto. |
| `LOCALE_CONTENT_ROOT_INVALID` | La lingua ha un `content_root` vuoto. Indica una directory, per esempio `content/it`. |
| `LOCALE_CONTENT_ROOT_OVERLAP` | Le directory di due lingue sono annidate. Usa directory distinte, per esempio `content/it` e `content/en`. |
| `LOCALE_PUBLIC_PREFIX_INVALID` | Il prefisso dell’indirizzo contiene caratteri vietati. Usa lettere latine minuscole, cifre e trattini. |
| `LOCALE_PUBLIC_PREFIX_DUPLICATE` | Due lingue hanno lo stesso prefisso. Assegna prefissi diversi. |
| `LOCALE_FALLBACK_INVALID` | Una lingua di riserva non è una stringa. Elenca i codici come stringhe, per esempio `["en"]`. |
| `LOCALE_FALLBACK_DUPLICATE` | Una lingua di riserva è duplicata. Rimuovi il duplicato. |
| `LOCALE_FALLBACK_NOT_CONFIGURED` | La lingua di riserva non è in `locales`. Aggiungila o rimuovila da `fallbacks`. |
| `LOCALE_FALLBACK_CYCLE` | Le lingue di riserva formano un ciclo, per esempio `en` → `it` → `en`. Interrompilo lasciando vuoto `fallbacks` per una lingua. |
| `DEFAULT_LOCALE_NOT_CONFIGURED` | `default_locale` non è dichiarata. Aggiungila in `locales` o correggi `default_locale`. |
| `DEFAULT_LOCALE_NOT_PUBLISHED` | La lingua predefinita ha uno `state` diverso da `published`. Pubblica la lingua predefinita o rendi predefinita una lingua pubblicata. |
| `AUTHORING_LOCALE_NOT_CONFIGURED` | `authoring_locale` non è dichiarata in `locales`. Aggiungi quella lingua in `locales` o correggi `authoring_locale`. |
| `LOCALE_STATE_INVALID` | Lo `state` di una lingua non è `planned`, `in_progress` o `published`. Specifica uno di questi valori. |
| `DEFAULT_LOCALE_MUST_BE_UNPREFIXED` | Con `strategy: default_unprefixed` la lingua principale ha un prefisso. Senza `public_prefix` esplicito viene usato il codice lingua. Imposta `"public_prefix": ""` per la lingua principale. |
| `DEFAULT_LOCALE_ROOT_COLLISION` | Con `root: default_locale` la lingua principale non è accessibile dalla radice. Usa `"public_prefix": ""` per questa lingua o `root: redirect`. |
| `LOCALE_PREFIX_REQUIRED` | Con `strategy: prefixed` manca il prefisso di una lingua. Imposta `public_prefix` per ogni lingua. |
| `LOCALE_ROOT_REDIRECT_REQUIRED` | Con `strategy: prefixed` manca `root: redirect`. Imposta `"root": "redirect"`. |
| `LOCALE_ROOT_REDIRECT_TARGET_INVALID` | Con `root: redirect` il prefisso della lingua principale è vuoto. Assegnale un prefisso. |
| `LOCALE_ROUTING_INVALID`, `LOCALE_ROUTING_STRATEGY_INVALID`, `LOCALE_ROOT_ROUTE_INVALID` | `locale_routing` non è un oggetto o ha un valore sconosciuto. Confronta i campi con le [impostazioni del sito](/it/reference/docara-json/#lingue-e-traduzioni). |
| `LEGACY_LOCALE_REDIRECT_COLLISION` | Una pagina occupa un vecchio indirizzo senza prefisso per cui serve il reindirizzamento. Rinomina la pagina o disattiva `legacy_unprefixed_redirects`. |
| `LEGACY_UNPREFIXED_REDIRECTS_REQUIRE_PREFIXED_ROUTING` | Hai attivato `legacy_unprefixed_redirects: true` senza `strategy: prefixed`. Usalo solo con `prefixed` o elimina il campo. |
| `LOCALE_MISSING_PAGE_POLICY_INVALID` | `locales.missing_page_policy` deve essere `skip`, `error`, `redirect` o `source`. Specifica uno di questi valori. |
| `LOCALE_PAGE_MISSING` | Manca una pagina in una lingua e `missing_page_policy` è `error`. Creala nel percorso indicato dal messaggio o imposta `missing_page_policy: skip`. |
| `PAGE_OUTSIDE_LOCALE_CONTENT_ROOTS` | La pagina è fuori dalle directory delle lingue. Spostala nella directory della sua lingua. |
| `PAGE_LOCALE_CONTENT_ROOT_MISMATCH` | `locale` nelle impostazioni della pagina o della sezione non corrisponde alla directory. Rimuovi o correggi `locale`. |
| `PORTABLE_LOCALE_CONTENT_EMPTY` | La directory della lingua non contiene pagine Markdown. Aggiungi pagine o rimuovi la lingua da `locales`. |
| `LOCALE_CANONICAL_URL_MISMATCH` | L’indirizzo della pagina non appartiene alla sua lingua, spesso a causa di un altro errore di configurazione. Verifica `public_prefix` e `content_root` delle lingue. |
| `LOCALE_REDIRECT_OUTPUT_DUPLICATE`, `LOCALE_REDIRECT_PUBLICATION_FAILED`, `LOCALE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | Impossibile scrivere i reindirizzamenti tra lingue: due destinazioni coincidono o la scrittura è fallita. Verifica che gli indirizzi linguistici non si sovrappongano alle pagine e ripeti la build. |

## Stringhe dell’interfaccia di lang.json

L’elenco delle stringhe e dei valori predefiniti è in [Etichette dell’interfaccia in lang.json](/it/reference/lang-json/#tutte-le-stringhe-dell-interfaccia).

| Codice | Causa e rimedio |
| --- | --- |
| `MESSAGE_NOT_FOUND` | Una stringa obbligatoria manca nel `lang.json` della lingua e delle sue lingue di riserva. Il messaggio indica la chiave, per esempio `search.placeholder`. Aggiungila oppure indica in `fallbacks` una lingua che la contenga. |
| `MESSAGE_ID_INVALID`, `MESSAGE_PARAMETER_INVALID` | Errore interno nella richiesta di una stringa. Segnalalo nel repository Docara. |
| `CONTENT_LANGUAGE_INVALID` | `lang.json` non è JSON valido o non è un oggetto. Correggi la sintassi. |
| `CONTENT_LANGUAGE_SOURCE_INVALID` | `lang.json` è un collegamento simbolico o è esterno alla directory della lingua. Usa un file normale in `content/<language>/lang.json`. |
| `TARGET_LANG_NAMESPACE_FORBIDDEN` | `lang.json` contiene un gruppo sconosciuto, per esempio `pages`. Mantieni solo i gruppi in [Etichette dell’interfaccia in lang.json](/it/reference/lang-json/). |
| `TARGET_LANG_VALUE_INVALID` | La stringa è vuota, supera 280 caratteri, occupa più righe o contiene HTML. Scrivi una stringa non vuota su una riga, entro il limite e senza tag. |
| `READER_PREFERENCES_COPY_MISSING` | Manca l’etichetta di un’impostazione del pannello di lettura. Aggiungi le stringhe del gruppo `reader` in `lang.json` o nella lingua di riserva. |

## Traduzioni

Questi codici provengono da `docara translations` e dalla build con `translation_tracking` attivo.

| Codice | Causa e rimedio |
| --- | --- |
| `TRANSLATION_TRACKING_DISABLED` | Il tracciamento delle traduzioni è disattivato. Attiva `translation_tracking.enabled` in `docara.json`. |
| `TRANSLATION_CONFIG_INVALID` | Impossibile leggere `docara.json` come JSON. Correggi la sintassi. |
| `TRANSLATION_PROJECT_ROOT_INVALID` | Il comando è stato eseguito fuori dalla directory del progetto o su un collegamento. Eseguilo dalla directory reale del sito. |
| `TRANSLATION_KIND_INVALID` | `--kind` deve essere `page` o `lang`. Usa `--kind=page` o `--kind=lang`. |
| `TRANSLATION_STATUS_FILTER_INVALID` | Il filtro contiene uno stato sconosciuto. Usa gli stati restituiti da `docara translations status`. |
| `TRANSLATION_TARGET_LOCALE_INVALID` | La lingua della traduzione coincide con quella sorgente. Specifica una lingua diversa. |
| `TRANSLATION_SOURCE_LOCALE_CONFLICT` | `translation_tracking.source_locale` e `authoring_locale` indicano lingue diverse. In entrambi i campi specifica la lingua in cui si scrivono le pagine. |
| `TRANSLATION_REVIEW_INVALID` | Il livello di revisione non è valido. Usa `ai_verified` o `human_reviewed`. |
| `TRANSLATION_ACCEPT_SELECTION_REQUIRED` | Non hai selezionato le traduzioni da accettare. Specifica chiavi, prefisso o stato. |
| `TRANSLATION_ACCEPT_SELECTION_EMPTY` | La selezione non contiene traduzioni non verificate o obsolete. Verifica i filtri: le traduzioni potrebbero essere già accettate. |
| `TRANSLATION_ACCEPT_TARGET_INVALID` | La chiave di traduzione manca o è ambigua. Verificala con `docara translations status`. |
| `TRANSLATION_EXCLUSION_REASON_REQUIRED` | La traduzione è esclusa senza una motivazione. Indica il motivo. |
| `TRANSLATION_LOCK_PATH_INVALID` | `translation_tracking.lock_file` non è un nome file nella radice del progetto. Usa per esempio `translations.lock.json`. |
| `TRANSLATION_LOCK_INVALID` | Il file delle traduzioni accettate è danneggiato. Ripristinalo dal controllo di versione. |
| `TRANSLATION_LOCK_SOURCE_LOCALE_MISMATCH` | La lingua sorgente del file delle traduzioni accettate differisce da `docara.json`. Ripristina il vecchio `source_locale` o accetta di nuovo le traduzioni. |
| `TRANSLATION_LANG_INVALID`, `TRANSLATION_PAGE_SOURCE_INVALID` | Un file di pagina o `lang.json` non è leggibile in UTF-8 o risiede fuori dal progetto. Salvalo in UTF-8 dentro la directory della lingua. |
| `TRANSLATION_GENERATED_REGION_INVALID` | I marcatori delle aree generate sono annidati o spaiati. Usa coppie di `<!-- docara:generated -->` e `<!-- /docara:generated -->`, ciascun marcatore su una riga distinta. |
| `TRANSLATION_PLAN_ID_INVALID`, `TRANSLATION_PLAN_INVALID`, `TRANSLATION_PLAN_HASH_MISMATCH` | L’identificatore del piano non è quello di `--dry-run` oppure il piano è stato modificato. Ripeti `--dry-run` e applica l’identificatore restituito. |
| `TRANSLATION_PLAN_STALE` | I file sono cambiati dopo `--dry-run`. Ripeti `--dry-run`. |
| `TRANSLATION_PLAN_PATH_UNSAFE`, `TRANSLATION_PLAN_WRITE_FAILED`, `TRANSLATION_WRITE_FAILED` | Impossibile scrivere il file: la directory è un collegamento o mancano i permessi. Verifica i permessi del progetto e di `.docara/`. |
| `TRANSLATION_WRITE_COLLISION` | Il file della traduzione esiste già. Rinomina o rimuovi il file esistente. |
| `TRANSLATION_GATE_REPORT_INVALID` | `publish-current` è attivo senza rapporto sulle traduzioni. Attiva `translation_tracking.enabled`. |
| `TRANSLATION_DUPLICATE_KEY_BLOCKS_PUBLICATION` | Più pagine della stessa lingua condividono `translation_key`. Assegna una chiave diversa a ciascuna. |

## Aggiunta di una lingua: locale add

Questi codici provengono da `docara locale add`. In caso di errore il comando non scrive file. Consulta [Sito multilingue](/it/authoring/multilingual-site/).

| Codice | Causa e rimedio |
| --- | --- |
| `LOCALE_ACTION_INVALID` | Azione sconosciuta. Usa `docara locale add <code>`. |
| `LOCALE_ADD_CODE_INVALID` | Il codice non è un tag BCP 47 con lingua di due o tre lettere, per esempio `english` o `en_US`. Usa `en`, `de`, `pt-BR` o `zh-Hans`. |
| `LOCALE_ADD_EXISTS` | La lingua è già in `locales`, anche con grafia diversa (`EN` e `en`). Traduci le sue pagine. Per renderla predefinita modifica `default_locale`. |
| `LOCALE_ADD_SITE_INVALID` | `docara.json` non supera la verifica. Il messaggio riporta il codice originario. Correggi il file finché `docara validate project` riesce, poi riprova. |
| `LOCALE_ADD_PORTAL_SINGLE_LOCALE` | Il sito è configurato per un portale (`portal`) e la relativa build pubblica una sola lingua. Crea un sito separato per l’altra lingua. |
| `LOCALE_ADD_CONTENT_LAYOUT_UNSUPPORTED` | Le pagine della lingua predefinita sono direttamente in `content/`, senza spazio per una directory sorella. Spostale in `content/<language>/`, per esempio `content/it/`, aggiorna `content_root` e ripeti il comando. |
| `LOCALE_ADD_CONTENT_ROOT_UNSAFE` | Un file o un collegamento simbolico occupa il percorso della directory della lingua o del suo `lang.json`. Sostituiscilo con una directory normale o rimuovilo e riprova. |
| `LOCALE_ADD_DIRECTION_INVALID` | `--direction` non è valido. Usa `--direction=ltr` o `--direction=rtl`. |
| `LOCALE_ADD_ROUTE_COLLISION` | Un indirizzo senza prefisso della lingua predefinita comincia con il prefisso della nuova lingua, per esempio `/en/`. Rinomina o sposta la pagina e riprova. |
| `LOCALE_DEFAULT_HOME_MISSING` | Con `--default` la nuova lingua non ha una pagina iniziale pubblicata: `content/<code>/index.md` manca o è una bozza. Traduci prima la pagina iniziale oppure aggiungi la lingua senza `--default`. |
| `LOCALE_DEFAULT_REDIRECTS_INVALID` | Il file dei reindirizzamenti non è un file normale o non è leggibile come elenco `docara.redirects.v1`. Correggilo e riprova. |
| `LOCALE_DEFAULT_REDIRECT_CONFLICT` | Un vecchio indirizzo rimanda già a un’altra pagina. Rimuovi o correggi la regola segnalata e riprova. |
| `LOCALE_ADD_CHANGED_DURING_WRITE` | Un altro programma ha modificato un file durante la scrittura. Le modifiche parziali sono state annullate. Ripeti il comando. |
| `LOCALE_ADD_WRITE_FAILED` | Impossibile scrivere un file o una directory, per esempio per i permessi o una directory mancante per i reindirizzamenti. Le modifiche parziali sono state annullate. Verifica percorso e permessi indicati, poi riprova. |
| `LOCALE_ADD_TRACKING_DISABLED` | Avviso: con `translation_tracking` disattivato il rapporto non mostra la nuova lingua. Attiva `translation_tracking.enabled`. |
| `LOCALE_ADD_PAGES_MISSING` | Avviso: con `missing_page_policy: "error"` la build si interrompe finché la nuova lingua non contiene tutte le pagine. Completa la traduzione o usa temporaneamente `"skip"`. |

## Ricerca

| Codice | Causa e rimedio |
| --- | --- |
| `SEARCH_INDEX_LOCALE_EMPTY` | La ricerca è attiva ma tutte le pagine della lingua sono escluse. Attiva `search.indexed` per almeno una pagina o disattiva la ricerca per questa lingua. |
| `SEARCH_DOCUMENT_OUTSIDE_BASE` | L’indirizzo della pagina esce da `base_url`. Verifica `base_url` e lo `slug` della pagina. |
| `SEARCH_TEXT_INVALID_UTF8`, `SEARCH_TEXT_PARSE_FAILED` | Impossibile analizzare il testo da indicizzare. Salva la pagina in UTF-8 e correggi il markup nella posizione segnalata. |
| `SEARCH_RUNTIME_MISSING`, `SEARCH_RUNTIME_INVALID_UTF8` | Il file della ricerca nel pacchetto Docara manca o è danneggiato. Reinstalla il pacchetto con `composer install`. |
| `SEARCH_COMPONENT_CALL_INVALID` | I dati interni dei componenti per la ricerca sono danneggiati. Segnala l’errore nel repository Docara. |

## Effetti di sfondo

Gli effetti si configurano nel campo `effects` di `docara.json` e nel parametro `effect` del blocco [hero](/it/components/layout/hero/).

| Codice | Causa e rimedio |
| --- | --- |
| `EFFECTS_INVALID` | `effects` non è un oggetto. Scrivi `"effects": {"catalogue": "https://.../"}`. |
| `EFFECTS_CATALOGUE_INVALID` | L’indirizzo del catalogo non usa `https://`, non termina con `/` o non fissa un commit. Usa un indirizzo come `https://cdn.jsdelivr.net/gh/simai/ui-effects@<commit>/`. |
| `EFFECTS_CATALOGUE_REQUIRED` | Una pagina usa un effetto senza un catalogo configurato. Aggiungi `effects.catalogue` a `docara.json`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | L’indirizzo dell’effetto non appartiene a `effects.catalogue`. Usa effetti del catalogo configurato. |
| `EFFECTS_INDEX_INVALID` | `effects.index` non è un percorso relativo a un file `.json`. Indica un percorso come `catalogue/index.json`. |
| `EFFECTS_INDEX_SHA256_INVALID` | `effects.index_sha256` non è una sequenza di 64 caratteri esadecimali minuscoli. Copia l’intero SHA-256 del file. |
| `EFFECTS_BOOT_INVALID` | Lo script di avvio degli effetti è stato modificato dopo la build. Ricostruisci il sito senza modificare i file generati. |

Per i codici dei parametri dell’effetto dentro il blocco consulta [Hero](/it/reference/errors/content/#hero).

## Pagina 404

Docara crea `404.html` nella radice del sito se `not_found.enabled` non è `false`. Il testo proviene da `404.md` della lingua principale oppure dalle stringhe `error.not_found.*` in `lang.json`.

| Codice | Causa e rimedio |
| --- | --- |
| `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` | La build per il portale imposta `not_found.enabled: true`, ma la pagina 404 è gestita dal portale. Rimuovi `not_found` da `docara.json`. |
| `PORTAL_FILE_COLLISION` | La build pubblica un file riservato al portale: `404.html`, `robots.txt`, `sitemap.xml`, `CNAME` o `.nojekyll`. Rimuovilo dai contenuti. |

## Indirizzo del sito e llms.txt

| Codice | Causa e rimedio |
| --- | --- |
| `SITE_URL_INVALID` | `site_url` non è un indirizzo `http(s)://` completo o contiene `?`, `#`, credenziali o `..`. Usa un indirizzo come `https://example.com/docs/`. |
| `SITE_URL_BASE_MISMATCH` | Il percorso in `site_url` non corrisponde a `base_url`. Ricava entrambi dallo stesso indirizzo di pubblicazione. |
| `DISCOVERY_FILE_COLLISION` | I contenuti pubblicano già `sitemap.xml`, `robots.txt` o `llms.txt`. Elimina il file personalizzato oppure rimuovi `site_url`. |
| `DISCOVERY_AI_CRAWLERS_INVALID` | `discovery.ai_crawlers` non è `allow` o `deny`. Usa `allow` per consentire l’accesso ai crawler che raccolgono testi per l’IA oppure `deny` per impedirlo. |
| `DISCOVERY_LINK_INVALID` | Un percorso in `discovery.llms_links` non è sicuro. Indica un percorso relativo a `base_url`, senza `..`. |
| `DISCOVERY_URL_OUTSIDE_BASE` | Un indirizzo in `llms.txt` esce da `base_url`. Verifica `base_url`, `site_url` e i percorsi dei collegamenti. |

## Tema e marchio

| Codice | Causa e rimedio |
| --- | --- |
| `THEME_INVALID` | `theme` non è un oggetto con `color`. Scrivi `"theme": {"color": "#0a7d4f"}`. |
| `THEME_COLOR_INVALID` | Il colore non rispetta il formato `#rgb` o `#rrggbb`. Usa un codice esadecimale. I nomi dei colori non sono ammessi. |
| `THEME_CHOICES_INVALID` | `theme.choices` è vuoto o supera otto voci, manca `id`, `color` o `title`, oppure un `id` è duplicato, è `site` o contiene caratteri diversi da lettere latine minuscole, cifre e trattini. Usa come modello `{"id": "forest", "color": "#2e7d32", "title": "Foresta"}`. |
| `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` | `hue` è fuori da 0–360 o `chroma` da 0–150. Specifica un intero nell’intervallo previsto o rimuovi il campo. |
| `THEME_FRAMEWORK_UNSUPPORTED` | La versione fissata di SIMAI Framework non può generare una tavolozza. Aggiorna `simai-framework.lock.json` a una versione con generatore di temi o rimuovi `theme`. |
| `THEME_PALETTE_FAILED`, `THEME_PALETTE_RESULT_INVALID`, `THEME_PALETTE_RUNTIME_UNAVAILABLE` | Il generatore della tavolozza non è partito o ha restituito dati imprevisti. Verifica che Node.js sia disponibile durante la build e riprova. |
| `BRANDING_CREDIT_SITE_ONLY` | `branding.credit` è in `section.json` o `<page>.page.json`. Spostalo in `docara.json`. |
| `BRAND_ASSET_NOT_FOUND` | Manca il file del logo, dell’icona o dell’immagine per le condivisioni. Verifica il percorso dalla radice del progetto. |
| `BRAND_ASSET_PATH_INVALID`, `BRAND_ASSET_SYMLINK_FORBIDDEN` | Il percorso non è sicuro o passa per un collegamento. Inserisci il file nel progetto e usa un percorso relativo. |
| `BRAND_ASSET_TYPE_FORBIDDEN` | Il formato non è supportato. Usa SVG, PNG, JPEG, WebP o ICO. |
| `BRAND_SHARE_IMAGE_TYPE_FORBIDDEN` | L’immagine per le condivisioni non è PNG, JPEG o WebP. Salvala in uno di questi formati. |
| `BRAND_ASSET_TOO_LARGE` | Il file supera 2 MB. Riducine le dimensioni. |
| `BRAND_DARK_LOGO_REQUIRES_LOGO` | `logo_dark` è impostato senza `logo`. Aggiungi il `logo` principale. |
| `BRAND_ASSET_READ_FAILED`, `BRAND_ASSET_PUBLICATION_FAILED` | Impossibile leggere o copiare il file nella build. Verifica permessi e spazio disponibile. |

## Menu dell’intestazione e pannello di lettura

| Codice | Causa e rimedio |
| --- | --- |
| `DECLARATIVE_HEADER_NAVIGATION_ITEMS_REQUIRED` | `header_navigation.enabled: true` è impostato senza `items`. Aggiungi collegamenti a `items` o disattiva il menu. |
| `DECLARATIVE_HEADER_NAVIGATION_LIMIT_EXCEEDED` | Il menu supera otto collegamenti. Mantienine al massimo otto. |
| `DECLARATIVE_HEADER_NAVIGATION_INVALID` | Un collegamento è errato o un `id` è duplicato. Verifica `id`, `label` e `href` di ogni voce. |
| `READER_PREFERENCES_FIELD_UNKNOWN`, `READER_PREFERENCES_FIELD_INVALID` | Impostazione del pannello di lettura sconosciuta. Usa `appearance.theme`, `appearance.font_size` o `appearance.content_width`. |
| `READER_PREFERENCES_FIELD_DUPLICATE`, `READER_PREFERENCES_GROUP_DUPLICATE` | Un’impostazione o un gruppo è duplicato. Rimuovi la ripetizione. |
| `READER_PREFERENCES_FIELD_GROUP_MISMATCH` | L’impostazione non si trova nel gruppo previsto. Spostala in `appearance`. |
| `READER_PREFERENCES_FIELD_HIDDEN_CONFLICT` | L’impostazione compare sia in un gruppo sia in `hidden_fields`. Mantienila in una sola posizione. |
| `READER_PREFERENCES_GROUP_INVALID`, `READER_PREFERENCES_HIDDEN_FIELDS_INVALID`, `READER_PREFERENCES_VIEW_INVALID` | Un gruppo, l’elenco delle impostazioni nascoste o `view` non è valido. Confronta `reader_preferences` con le [impostazioni del sito](/it/reference/docara-json/#menu-lettura-e-ricerca). |
| `READER_PREFERENCES_AUTHORED_VALUE_INVALID` | Il valore predefinito di una preferenza non è ammesso. Scegli un valore previsto per l’impostazione. |

## Build per un portale

Per la procedura completa consulta [Build per un portale](/it/build/portal/).

| Codice | Causa e rimedio |
| --- | --- |
| `PORTAL_INVALID` | `portal` non è un oggetto. Definisci un oggetto con `product` e `home_url`. |
| `PORTAL_PRODUCT_INVALID` | `portal.product` non è valido. Inizia con una lettera e usa lettere latine minuscole, cifre e trattini. |
| `PORTAL_HOME_URL_INVALID`, `PORTAL_HOME_INVALID` | `home_url` non è un indirizzo `https://` o contiene `?` o `#`. Usa un indirizzo come `https://simai.io/en/`. |
| `PORTAL_HOME_LABEL_INVALID` | `home_label` è vuoto o supera 80 caratteri. Scrivi un’etichetta entro il limite. |
| `PORTAL_SITE_URL_REQUIRED` | Manca `site_url`. Specifica l’indirizzo completo del sito sul portale. |
| `PORTAL_SINGLE_LOCALE_REQUIRED` | La build per il portale comprende più di una lingua. Costruisci ogni lingua separatamente. |
| `PORTAL_UNPREFIXED_ROUTING_REQUIRED` | `locale_routing.strategy` non è `default_unprefixed`. Usa `default_unprefixed`: la lingua fa già parte del percorso del portale. |
| `PORTAL_PROFILE_MISSING`, `PORTAL_SITE_MISSING` | Hai eseguito `docara portal-artifact` senza `portal` o senza `docara.json`. Eseguilo dalla directory del sito con l’impostazione `portal`. |
| `PORTAL_BUILD_MISSING`, `PORTAL_INDEX_MISSING` | Manca la directory di build o il suo `index.html`. Esegui prima `docara build`. |
| `PORTAL_BUILD_LINK`, `PORTAL_BUILD_UNREADABLE`, `PORTAL_PATH_TOO_LONG` | La build contiene un collegamento, un file illeggibile o un nome troppo lungo. Accorcia i percorsi e ricostruisci. |
| `PORTAL_PAGE_INVALID`, `PORTAL_FRAMEWORK_PAIR_MISSING` | Una pagina non corrisponde al formato generato da Docara per il portale. Ricostruisci il sito senza modificare i file della build. |
| `PORTAL_OUTPUT_INVALID`, `PORTAL_RELEASE_INVALID`, `PORTAL_DOCARA_VERSION_MISSING` | Impossibile creare l’archivio o installazione di Docara danneggiata. Verifica la directory dell’archivio e reinstalla Docara. |
