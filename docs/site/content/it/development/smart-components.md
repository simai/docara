---
description: "Come funzionano i componenti Smart: chi gestisce ui.*, docara.* e i componenti del progetto, come dichiararli, verificarli e integrarli."
---

# Componenti Smart

Un componente Smart è un elemento portabile dell'interfaccia. Durante la build vengono verificati la definizione (`manifest.json`), le viste, il template, i fogli di stile e gli script. Tutti i componenti seguono lo stesso percorso:

```text
Markdown -> typed Document IR -> renderer registry
-> SmartComponentGateway -> DeclarativePageRenderer -> PageBuilder
```

Il registro dei provider identifica il responsabile del namespace. Il punto di accesso comune (`SmartComponentGateway`) verifica quindi la definizione, la vista, il preset, i parametri, il template e i file. Un valore sconosciuto o non sicuro interrompe la build. Il nome del componente non determina il metodo di rendering.

## Chi gestisce i componenti

| Namespace | Provider | Funzione |
| --- | --- | --- |
| `ui.*` | Versione bloccata di SIMAI Framework (`simai-framework.lock.json`) | Componenti Smart di SIMAI Framework |
| `docara.*` | Pacchetto Docara (`docara.package`) | Interfaccia e navigazione di Docara |
| Namespace del progetto | `project.<namespace>` | Componenti specifici del sito |

`ui.alert`, `ui.button`, `docara.brand`, `docara.navigation`, `docara.toc` e `docara.preferences` passano per lo stesso punto di accesso. I nomi precedenti `docara.header` e `docara.outline` sono alias dichiarati nella definizione del componente.

## Componente del progetto

Dichiara un solo namespace in `docara.json`:

```json
{"smart":{"namespace":"project"}}
```

I componenti risiedono esclusivamente in `smart/`. Le impostazioni e il Markdown non possono indicare classi PHP, funzioni o percorsi di template.

```text
smart/project.notice/
├── manifest.json
├── view/default.json
├── template/default.php
└── assets/notice.css
```

Scrivi `manifest.json` nel formato dei componenti Smart di SIMAI Framework. Il progetto di esempio creato con `docara init --template=showcase --lang=ru` include componenti pronti come `project.notice`; il modello di base non contiene la cartella `smart/`. Per crearne uno, segui [Il primo componente del progetto](/it/start/first-component/). Per richiamarlo nel Markdown usa:

```markdown
:::project.notice
{"title":"Componente del progetto","text":"Generato con la procedura condivisa."}
:::
```

Aggiungere un componente `project.*` non richiede modifiche al codice di Docara. La build si interrompe se il nome è duplicato, il namespace appartiene a un altro provider, la cartella contiene un collegamento simbolico, un percorso esce dalla cartella con `..` oppure una vista, un preset, un parametro, un template o un file è sconosciuto.

### Esempi nel progetto iniziale

Dopo `docara init --template=showcase`, nella versione russa del progetto di esempio la pagina `/ru/project-demos/` presenta due componenti:

- `project.install-builder` compone e copia un comando Composer a partire dai campi `ui.input` e `ui.checkbox`;
- `project.product-configurator` calcola nel browser un prezzo dimostrativo. Le opzioni di `ui.dropdown` nello slot `options` sono componenti figli `ui.list-item` con `type=text`.

Entrambi hanno una vista `default` in inglese. La vista `view/ru.json` contiene i testi russi e la pagina russa del modello la seleziona con `"view":"ru"`.

Entrambi gli esempi operano nel browser: non effettuano richieste al server, non inoltrano ordini, non accettano pagamenti e non eseguono comandi. Puoi anche richiamarli con gli alias `project.install_builder` e `project.product_configurator`; i nomi principali usano il trattino. Tutti e quattro i componenti del Framework attraversano lo stesso registro e lo stesso gateway degli altri. Prima di generare l'HTML, Docara verifica definizioni, template, file e comportamento nel browser rispetto alla versione bloccata.

In questo contesto `ui.list-item` è ammesso soltanto come opzione testuale di `ui.dropdown`. Non sono supportati icone, avatar, etichette o un `ui.list-item` autonomo. Mantieni le opzioni come componenti figli: un array `items`, del markup personalizzato o una copia del componente Framework non sono equivalenti.

### Come viene selezionata la vista

La precedenza è uguale per tutti i provider. Viene prima la vista esplicita (`view`), quindi la vista selezionata dal preset (`preset`) e infine `default`. La scelta dipende dai dati del componente, quindi una nuova variante non richiede condizioni nel codice di Docara.

## Template e file del componente

Il template è un normale file PHP. Docara gli passa le variabili nel formato dei componenti Smart di SIMAI Framework 5 e usa direttamente PHP come linguaggio dei template.

| Variabile | Contenuto |
| --- | --- |
| `$id` | Identificatore del nodo (stringa) |
| `$smart` | Nome completo del componente |
| `$manifest` | Definizione convalidata del componente (array) |
| `$view` | Vista selezionata (array) |
| `$preset` | Preset selezionato o array vuoto |
| `$props` | Parametri convalidati della chiamata (array) |
| `$childrenHtml` | HTML già generato dei componenti figli (stringa) |
| `$slot` | Nome dello slot o stringa vuota |

Applica l'escape ai parametri prima di visualizzarli, ad esempio con `<?= htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>`. L'oggetto `$view` e `SmartTemplateContext` sono riservati ai template precedenti interni al pacchetto Docara.

Il template del progetto è codice attendibile scritto dallo sviluppatore. Il suo percorso dipende esclusivamente dalla cartella del componente e dalle voci del manifest e della vista. Anche fogli di stile e script vanno elencati in `manifest.json`: Docara ne verifica i file e li include nelle pagine insieme alle altre risorse della build.

Le etichette dell'interfaccia provengono da `content/<lingua>/lang.json` e i testi delle pagine dal Markdown. La definizione del componente e le impostazioni del progetto hanno una funzione di configurazione.

### Formato del componente

SIMAI Framework mantiene il formato `sf.smart_artifact_abi` versione `1.0.0`, con identificatore di compatibilità `sf-smart-artifact-abi-v1`. Il vecchio nome `sf5.smart.artifact.v1` identifica la disposizione precedente dei file. La revisione bloccata `b3cdff87563ff78e7eddf044048a4b298fc69036` trasmette vista, preset, slot e regole di attivazione nello stesso modo in SIMAI Framework 5 e in Docara.

`docara schema smart --json` restituisce lo schema originale `smart.manifest.schema.json` di SIMAI Framework, con cui puoi convalidare direttamente il `manifest.json` del progetto iniziale. Docara controlla i requisiti aggiuntivi con le regole distinte `docara.smart_admission.v1`. `inspect smart ... --json` riporta lo stesso formato per `ui.*`, `docara.*` e i componenti del progetto. I campi `provider_adapter` e `template_abi` descrivono l'integrazione con il provider.

## Verifica

```bash
docara doctor
docara inspect smart project.notice --json
docara validate smart project.notice
docara build production
docara verify-static build_production
```

Per un nuovo componente prepara il piano con `docara scaffold smart project.name
--dry-run`, poi applicalo con `docara scaffold --apply=<plan_id>`. Per i dettagli consulta [SDK per sviluppatori e agenti IA](/it/development/developer-sdk/).

La build completa e quella di una pagina (`--page`) usano lo stesso generatore. Se cambiano gli URL occorre ricompilare l'intero sito. Se modifichi il testo di una pagina esistente puoi ricompilare quella sola pagina.

## Nuovo componente di SIMAI Framework

Questa sezione è rivolta a chi sviluppa Docara. L'ammissione di una nuova chiamata `:::ui.*` dipende dal contenuto esatto del file di lock `simai-framework.lock.json`. Una modifica al parser Markdown, allo schema o al catalogo da sola non abilita la chiamata.

Controlla prima se bastano il Markdown standard o un blocco Docara esistente, come descritto nella [panoramica dello sviluppo](/it/development/#estendere-le-funzionalita). Procedi quindi così:

1. Aggiungi la definizione secondo lo schema pubblico `sf.smart_artifact_abi` / `smart.manifest.schema.json`, specificando parametri, metodo di rendering e revisione immutabile della sorgente.
2. Registra la definizione nel file di lock di SIMAI Framework con la revisione del provider e l'hash SHA-256.
3. Elenca tutti i file necessari, comprese le dipendenze transitive.
4. Aggiungi i dati specifici per l'uso in Docara in `resources/component-catalog/smart/`, rispettando i limiti della definizione.
5. Aggiungi test per parametri validi e non validi, vincoli, dipendenze e lock.
6. Verifica nel browser comportamento, tastiera, temi, larghezze dello schermo e accessibilità.
7. Aggiungi una pagina Markdown e un esempio di prova separato. Il testo della pagina appartiene al Markdown, indipendentemente dalla definizione e da `lang.json`.

Ogni file obbligatorio nella definizione deve comparire nel piano di inclusione oppure avere un motivo esplicito di esclusione nelle regole Docara. Per ogni file pubblicato del Framework, `verify-static` verifica percorso, tipo, SHA-256 e completezza dell'insieme rispetto al lock. Prima di svuotare la cartella della build, Docara controlla il contenuto di ogni file bloccato e che l'insieme copra esattamente le dipendenze dei componenti ammessi.

Il core e le utilità del Framework vengono pubblicati separatamente, mantenendo i percorsi originali di `distr`. Il core può così trovare le proprie parti senza richieste esterne. Per ammettere un componente occorrono anche una definizione accettata e le regole di Docara. Il catalogo leggibile da macchina indica esplicitamente l'esclusione dei gestori lato server, delle associazioni dati e dell'esecuzione di azioni provenienti dai pacchetti commerciali SIMAI.

### Come leggere il catalogo dei componenti

`authoring.parameters` descrive i parametri che scrive l'autore. `required: false` indica che il parametro è facoltativo. `default` è presente quando `atlas.example_props` specifica un valore preciso; negli altri casi il parametro resta assente finché l'autore non lo indica o applica un preset. `preset` è un parametro facoltativo separato. `validation` riporta le regole per stringhe e numeri. `mirrors` indica la proprietà correlata che viene compilata automaticamente, ad esempio il nome accessibile. `authoring.constraints` conserva integralmente `allowed_combinations` e `requires` della definizione, così sviluppatori e agenti IA possono evitare combinazioni incompatibili.

La build richiede che il catalogo corrisponda esattamente alle definizioni ammesse dal lock. Una scheda in eccesso, una definizione mancante, un hash diverso o una revisione mobile interrompono la build. Lo schema `docara.component_call.v1` verifica soltanto la forma della chiamata `ui.*`. L'ammissione del componente viene controllata separatamente.

Le schede Docara rispettano il livello di supporto, il nome, la categoria e gli stati definiti dal componente. Un componente supportato deve avere entrambi i marcatori `safe_to_suggest` e `safe_to_render`. Gli stati mantengono l'ordine della definizione, eccetto quelli elencati in `consumer_policy.excluded_states`. Ogni esclusione corrisponde a una precisa coppia proprietà-valore vietata, verificata a sua volta rispetto allo schema. Le regole di Docara descrivono il comportamento effettivamente supportato dal sito.

Le chiamate supportate, i parametri e gli esempi sono disponibili nel [riferimento dei componenti](/it/components/).

### Registrare un requisito ancora da soddisfare

Se il metodo di rendering o i materiali per l'ammissione sono incompleti, aggiungi una voce non eseguibile in `resources/component-catalog/requirements/` con stato `admission_pending`, `framework_gap` o `deferred`. Indica il responsabile, il motivo, l'alternativa temporanea e la condizione per l'ammissione. La voce documenta il requisito mantenendo disabilitata la chiamata.

Una voce di requisito non passa direttamente a `supported`. Quando il lavoro è completo, rimuovila e registra la funzionalità nella fonte appropriata: profilo Markdown, definizione di un blocco Docara o scheda del componente Smart ammesso dal lock. Una funzionalità operativa richiede rendering, test, documentazione e un esempio di prova. Il file generato `_docara/component-catalog.json` descrive quanto disponibile in Docara; il registro principale di SIMAI Framework e la decisione sul rilascio restano separati. Il vecchio schema v1 sopravvive soltanto nei file interni del pacchetto per compatibilità.
