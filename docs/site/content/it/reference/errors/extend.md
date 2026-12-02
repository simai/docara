---
description: "Errori di menu, regioni del layout, composizione della struttura comune, componenti del progetto, layout in design/ e ricette di composizione. Cause e rimedi."
tags: [errore, layout, regioni, smart, design, ricetta, binding]
---

# Errori di presentazione ed estensioni

Questi errori riguardano la struttura della pagina: menu, regioni del layout, sezioni personalizzate della struttura comune, componenti del progetto in `smart/`, layout e sezioni in `design/` e ricette di composizione. Consulta [Regioni del layout](/it/settings/layout-and-regions/) e [Composizione dell’interfaccia](/it/development/composition/).

## Menu e layout

| Codice | Causa e rimedio |
| --- | --- |
| `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` | Il menu supera quattro livelli. Sposta le pagine più profonde verso l’alto oppure unisci le sezioni. |
| `DECLARATIVE_CONTAINER_MAX_INVALID` | `layout.container.max` non è un intero da 1 a 8. Indica un valore in questo intervallo. Per la maggior parte dei siti è adatto `7`. |
| `DECLARATIVE_CONTENT_GAP_INVALID` | `layout.content.gap` non è un intero da 0 a 8. Usa `0` per un articolo normale o un valore fino a 8 per una pagina di destinazione. |
| `DECLARATIVE_REQUIRED_REGION_DISABLED` | La regione principale `main` è disattivata. Rimuovi `layout.regions.main.enabled: false`. |
| `DECLARATIVE_LAYOUT_CONFIGURATION_INVALID` | `layout.key` indica un layout non registrato. Usa `docara.docs` o un layout del progetto in `design/layouts/`. |
| `DECLARATIVE_SHELL_BRANDING_INVALID` | Hai impostato il logo del tema scuro senza il logo principale oppure hai scelto la modalità `logo` senza file. Specifica il logo principale in `brand`. |

## Composizione personalizzata delle regioni

Le regioni in `layout.regions.<region>.sections` sono composte da sezioni e blocchi.

| Codice | Causa e rimedio |
| --- | --- |
| `DECLARATIVE_REGION_UNKNOWN` | `layout.regions` indica una regione assente nel layout. Usa `header`, `sidebar`, `main`, `outline` o `footer`. |
| `DECLARATIVE_REGION_CONFIGURATION_INVALID`, `DECLARATIVE_REGION_SECTION_INVALID`, `DECLARATIVE_REGION_BLOCK_INVALID`, `DECLARATIVE_REGION_ELEMENT_INVALID` | Il descrittore di regione, sezione o blocco non è un oggetto, manca di `id` o `section` oppure contiene un campo sconosciuto. Confrontalo con l’esempio in [Composizione personalizzata delle regioni](/it/settings/layout-and-regions/#composizione-personalizzata-di-una-regione). |
| `DECLARATIVE_REGION_SECTION_LIMIT_EXCEEDED`, `DECLARATIVE_REGION_BLOCK_LIMIT_EXCEEDED` | Una regione supera otto sezioni o una sezione supera dodici blocchi. Unisci o elimina gli elementi in eccesso. |
| `DECLARATIVE_SECTION_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_BLOCK_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_DOCUMENT_NODE_ID_DUPLICATED` | Due elementi hanno lo stesso `id`. Assegna un identificatore univoco a ogni sezione e blocco. |
| `DECLARATIVE_DOCUMENT_REGION_MANAGED` | La regione `main` è occupata dalla pagina stessa. Elimina `sections` da `main`. |
| `DECLARATIVE_SECTION_CAPABILITY_MISMATCH`, `DECLARATIVE_SECTION_REGION_FORBIDDEN` | La sezione non è ammessa in questa regione. Usa la regione indicata da `docara atlas --json`. |
| `DECLARATIVE_BLOCK_SECTION_FORBIDDEN`, `DECLARATIVE_BLOCK_SLOT_FORBIDDEN`, `DECLARATIVE_REGION_BLOCK_KIND_FORBIDDEN`, `DECLARATIVE_BLOCK_PAYLOAD_MISMATCH` | Il blocco non è ammesso nella sezione o in quella sua posizione, oppure i dati non corrispondono al tipo. Usa `shell.element` o `shell.smart` e confronta i campi con l’esempio. |
| `DECLARATIVE_ELEMENT_INVALID`, `DECLARATIVE_ELEMENT_HREF_FORBIDDEN`, `DECLARATIVE_ELEMENT_HREF_INVALID`, `DECLARATIVE_ELEMENT_ARIA_LABEL_INVALID` | Il blocco `shell.element` usa `href` su un elemento diverso da un collegamento, punta fuori dal sito o non ha un’etichetta per i lettori di schermo. Specifica `href` solo sugli elementi `a`, usa un indirizzo dalla radice del sito e compila l’etichetta. |
| `DECLARATIVE_REGION_SET_PASSPORT_INVALID`, `SET_PASSPORT_PACKAGE_UNKNOWN`, `SET_PASSPORT_INVALID` | Il blocco `shell.set-passport` è errato, si trova fuori dal piè di pagina o indica un pacchetto che `simai-framework.lock.json` non identifica come set di componenti. Può anche mancare un `set.json` leggibile con titolo. Usa la regione `footer`, il nome del set dal file di blocco in `package` e un indirizzo dalla radice in `history`. Se il problema è `set.json`, recupera di nuovo il pacchetto del set. |
| `DECLARATIVE_VIEW_UTILITY_NOT_ALLOWED` | `utilities` indica una classe assente dalla versione fissata di SIMAI Framework. Scegli le classi dal [riferimento delle utilità](https://ui.simai.io/). |
| `DECLARATIVE_AUTHOR_EXECUTABLE_SURFACE_FORBIDDEN` | Le impostazioni `layout` contengono un campo che richiama codice o modelli (`template`, `html`, `script`, `style`, `php`, `path`, ecc.) o valori con `<script`, `<style`, `<?php`, `javascript:`. Le impostazioni selezionano parti registrate. Rimuovi il campo e definisci il markup in una sezione in `design/`. |

## Binding dei dati della struttura comune

| Codice | Causa e rimedio |
| --- | --- |
| `DECLARATIVE_REGION_BINDING_FORBIDDEN`, `DECLARATIVE_BINDING_CAPABILITY_MISMATCH` | `bind` indica un binding sconosciuto o inadatto alla regione. Scegli un binding per la regione da `docara atlas --json`. |
| `BINDING_SMART_MISMATCH`, `BINDING_PRESENTATION_FORBIDDEN` | Il binding non può popolare il componente o la vista. Scegli una combinazione prevista per il binding. |
| `BINDING_OWNED_PROP_COLLISION` | Un parametro fornito dal binding è stato impostato anche manualmente. Rimuovilo da `props`. |

## Componenti del progetto

I componenti del progetto risiedono in `smart/<name>/`. Puoi crearli con `docara scaffold smart <name> --dry-run`.

| Codice | Causa e rimedio |
| --- | --- |
| `SMART_PROJECT_NAMESPACE_RESERVED` | I namespace `ui` e `docara` sono riservati ai componenti integrati. Imposta un altro `smart.namespace`, per esempio `project`. |
| `SMART_PROVIDER_NAMESPACE_INVALID`, `SMART_PROVIDER_NAMESPACE_REQUIRED`, `SMART_PROVIDER_NAMESPACE_NOT_OWNED`, `SMART_PROVIDER_NAMESPACE_COLLISION` | Il nome del componente non inizia con il namespace del progetto o è già in uso. Usa `smart/<namespace>.<name>/`, per esempio `smart/project.notice/`. |
| `SMART_PROVIDER_JSON_INVALID`, `SMART_MANIFEST_INVALID`, `DECLARATIVE_SMART_MANIFEST_INVALID` | `manifest.json` o il file di una vista non è JSON valido o manca di campi, per esempio un esempio di parametro per l’atlante. Esegui `docara validate smart <name>` e correggi il campo segnalato. |
| `SMART_PROVIDER_TEMPLATE_REQUIRED` | La directory `template/` non contiene un modello `.php` o `.blade.php`. Aggiungine uno, per esempio `template/default.php`. |
| `SMART_PROVIDER_ASSET_INVALID` | Il percorso di uno stile o script nella sezione `assets` di `manifest.json` non è una stringa o il file manca. Inserisci il file nella directory del componente e usa una stringa per il percorso. |
| `SMART_PROVIDER_ALIASES_INVALID` | I nomi aggiuntivi in `extensions.docara.aliases` non sono validi. Usa un oggetto come `{"other.name": "motivazione"}`, con una motivazione non vuota. |
| `SMART_PROVIDER_ROOT_UNSAFE`, `SMART_PROVIDER_PATH_UNSAFE`, `SMART_PROVIDER_SYMLINK_FORBIDDEN` | La directory contiene un collegamento simbolico o un percorso esce da `smart/`. Sostituisci i collegamenti con file normali. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | La pagina o il comando indica un componente inesistente, spesso per un refuso dopo `:::`. Copia il nome da `docara list smart`. |
| `DECLARATIVE_COMPOSITE_PRESET_UNKNOWN`, `DECLARATIVE_COMPOSITE_PRESET_INVALID` | Il componente composto non ha il preset indicato oppure il preset non è una stringa. Copia il nome da `docara inspect smart <name> --json`. |
| `DECLARATIVE_COMPOSITE_PROPS_INVALID`, `DECLARATIVE_COMPOSITE_MANIFEST_INVALID` | I parametri del componente composto non corrispondono al descrittore oppure il descrittore è danneggiato. Confrontali con `docara inspect smart <name> --json`. |

## Layout e sezioni del progetto

I layout, le viste, le sezioni e i blocchi personalizzati si trovano rispettivamente in `design/layouts/`, `design/views/`, `design/sections/` e `design/blocks/`.

| Codice | Causa e rimedio |
| --- | --- |
| `DESIGN_PROJECT_NAMESPACE_RESERVED` | I namespace `docara`, `content`, `shell` e `ui` sono riservati. Usa il namespace del progetto. |
| `DESIGN_ARTIFACT_JSON_INVALID` | Un file in `design/` non è JSON valido. Correggi la sintassi. |
| `DESIGN_ARTIFACT_ID_INVALID`, `DESIGN_VIEW_ID_INVALID` | Il nome del file o l’`id` non è valido. Per le viste usa `layout.<namespace>.<name>` o `section.<namespace>.<name>`. |
| `DESIGN_ARTIFACT_NAMESPACE_FORBIDDEN`, `DESIGN_NAMESPACE_COLLISION` | Il descrittore usa un namespace altrui. Usa quello del progetto. |
| `DESIGN_ARTIFACT_DUPLICATE` | Due descrittori hanno lo stesso `id`. Rinomina uno dei due. |
| `DESIGN_ARTIFACT_PATH_INVALID`, `DESIGN_ARTIFACT_OUTSIDE_ROOT`, `DESIGN_PROVIDER_ROOT_INVALID`, `DESIGN_PROVIDER_ROOT_MISSING`, `DESIGN_PROVIDER_DIRECTORY_INVALID` | `design/` o una sottodirectory manca o è un collegamento, oppure un file è nella sottodirectory errata. Usa directory normali `design/layouts`, `views`, `sections`, `blocks`. |
| `DESIGN_DEFAULT_LAYOUT_INVALID` | Non è dichiarato un layout predefinito, o ne sono dichiarati più di uno. Mantienine esattamente uno. |
| `DESIGN_LAYOUT_VIEW_INVALID`, `DESIGN_LAYOUT_REGION_CONTRACT_INVALID`, `DECLARATIVE_LAYOUT_VIEW_REGIONS_MISMATCH` | La vista del layout manca oppure omette o duplica una regione. Posiziona ciascuna regione del layout esattamente una volta nella vista. |
| `DESIGN_SECTION_VIEW_INVALID`, `DESIGN_SECTION_SLOT_CONTRACT_INVALID`, `DESIGN_SECTION_REGION_CONTRACT_INVALID`, `DESIGN_SECTION_BLOCK_CONTRACT_INVALID`, `DECLARATIVE_SECTION_VIEW_SLOTS_MISMATCH` | Una vista o un blocco della sezione manca, gli slot differiscono da quelli della vista o la sezione non è adatta alla regione. Esegui `docara validate section <id>`. |
| `DESIGN_VIEW_TREE_INVALID`, `DECLARATIVE_VIEW_TAG_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_INVALID`, `DECLARATIVE_VIEW_UTILITY_INVALID`, `DECLARATIVE_VIEW_NODE_INVALID`, `DECLARATIVE_VIEW_TARGET_DUPLICATED` | Il View Tree contiene tag o attributi vietati, non è valido o duplica uno slot. Consulta l’elenco dei tag e attributi ammessi con `docara schema view --json`. |
| `DECLARATIVE_DEFINITION_NOT_ALLOWED`, `DESIGN_ARTIFACT_NOT_FOUND` | Il descrittore indicato non è registrato. Copia l’`id` da `docara list layout`, `view`, `section` o `block`. |

## Ricette di composizione

Una ricetta (`composition_recipe` nei metadati della pagina) costruisce una pagina a partire da parti già pronte.

| Codice | Causa e rimedio |
| --- | --- |
| `COMPOSITION_RECIPE_PAGE_CONTENT_CONFLICT` | La pagina con ricetta contiene anche testo proprio. Sposta il testo visibile nei sorgenti della ricetta e lascia nel file di pagina solo le impostazioni tra `---`. |
| `COMPOSITION_RECIPE_PLAN_PARITY_FAILED`, `COMPOSITION_RECIPE_DOCUMENT_INVALID` | La ricetta ha modificato il piano che doveva riprodurre oppure il descrittore della pagina è incompleto. Ricostruisci il sito per intero e segnala l’errore se si ripete. |
| `COMPOSITION_RECIPE_LOCK_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_CONFLICT` | Un’altra build sta già elaborando la ricetta. Attendi che termini e riprova. |
| `COMPOSITION_RECIPE_SNAPSHOT_MISSING`, `COMPOSITION_RECIPE_SNAPSHOT_UNKNOWN`, `COMPOSITION_RECIPE_SNAPSHOT_INTEGRITY_FAILED`, `COMPOSITION_RECIPE_SNAPSHOT_COLLISION`, `COMPOSITION_RECIPE_HEAD_INVALID`, `COMPOSITION_RECIPE_HEAD_COLLISION`, `COMPOSITION_RECIPE_DIGEST_INVALID`, `COMPOSITION_RECIPE_PAGE_KEY_INVALID`, `COMPOSITION_RECIPE_RESULT_INVALID`, `COMPOSITION_RECIPE_ACTIVATION_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_REVISION_INVALID` | Il risultato salvato è danneggiato, è stato modificato a mano o non è stato scritto. Elimina la directory `.docara/composition-recipe/` nella radice del progetto ed esegui una build completa. |

## Vedi anche

- [Regioni del layout](/it/settings/layout-and-regions/)
- [Composizione dell’interfaccia](/it/development/composition/)
- [Componenti Smart](/it/development/smart-components/)
- [Codici di errore](/it/reference/errors/)
