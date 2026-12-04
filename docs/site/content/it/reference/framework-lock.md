---
description: "Riferimento di simai-framework.lock.json: revisioni del Core e dei componenti Smart, manifest, regole per il sito, hash e risorse incluse nella build."
---

# File di blocco del Framework

Il file `simai-framework.lock.json` associa le revisioni esatte del Core e dei componenti Smart all’identità del registro, ai manifest, alle regole per il sito che li usa, agli hash e alle risorse da includere. Oltre agli artefatti Smart e ai caratteri tipografici, fissa il pacchetto locale del Core: JavaScript di avvio, moduli webpack e file di lingua necessari, Material Symbols, risorse dei componenti ammessi e utilità usate da Docara.

## Perché esiste un file separato

I file JSON di presentazione definiscono l’aspetto della pagina. Per ammettere un componente Smart occorre un input immutabile, che determina quali funzionalità sono disponibili durante l’esecuzione e permette di confrontare due build.

Sono vietati riferimenti variabili come `main`, `master` e `latest`. Prima della pubblicazione vengono confrontati gli SHA-256 dei file locali da distribuire. Il manifest del runtime registra ogni percorso relativo alla distribuzione e un inventario generale ordinato per percorso. I percorsi restano relativi a `distr` perché il Core carica moduli e utilità su richiesta a partire da `window.sfPath`.

## Cosa verificare

1. Lo schema del file di blocco è `docara.framework_lock.v1`.
2. Tutte le revisioni sono immutabili.
3. Il manifest incluso e la revisione del fornitore corrispondono al file di blocco.
4. Il piano delle risorse include soltanto le dipendenze ammesse e le esclusioni previste dal contratto.
5. La build e `verify-static` si concludono correttamente sugli stessi identici input.

La build di Docara funziona senza jsDelivr, Google Fonts o altri servizi di distribuzione di risorse. Inter, Material Symbols, Core, utilità e risorse Smart ammesse sono pubblicati in `_docara/vendor` e `_docara/framework`. I link esterni nei contenuti rimangono normali collegamenti e non costituiscono dipendenze del runtime.

La presenza di un nome o di un file nel runtime non basta ad ammettere un componente. Servono un contratto completo per gli autori, un manifest, le dipendenze, un renderer nel sistema ospitante, requisiti di accessibilità, test e regole per il sito.

Per identificare la configurazione esatta di una build, consulta `simai-framework.lock.json`, `build_<environment>.docara/resolved-page-plans.json` e `_docara/component-catalog.json`. Questi file registrano i commit, gli identificatori delle coppie di revisioni e il catalogo effettivo. Copiarli in un riferimento scritto a mano rischia di renderli obsoleti.

SIMAI Framework gestisce anche componenti di comportamento del Core. Ad esempio, `sf-scrollbar` fornisce le modalità `overlay`, `persistent`, `standard` e `hidden`. Docara seleziona la modalità tramite `layout.scrollbar.preset` e riutilizza l’implementazione del Framework.

## Campi del file

Il comando `docara init` crea il file insieme al progetto. Normalmente non occorre modificarlo a mano: la build verifica gli hash dei file fissati. Le tabelle elencano gli elementi registrati.

### Versione e build di SIMAI Framework

:::schema_reference {schema=framework-lock scope=lock fields=schema,version,runtime,nonclaims}
:::

### File e risorse

:::schema_reference {schema=framework-lock scope=lock fields=runtime_projection,asset_projection,dynamic_asset_projection,package_projections}
:::

### Icone e caratteri tipografici

:::schema_reference {schema=framework-lock scope=lock fields=icon_projection,typography_projection}
:::

### Descrizioni dei componenti

:::schema_reference {schema=framework-lock scope=lock fields=manifests}
:::

## Verifica dei componenti Smart

Consulta `docara atlas --json` e `docara inspect smart <id> --json` per il supporto effettivo. L’identità neutra è `sf.smart_artifact_abi / 1.0.0 / sf-smart-artifact-abi-v1`. Alias di compatibilità dell’archiviazione, adattatore del fornitore e ABI del modello sono riportati separatamente.

Il gruppo di componenti per moduli già accettato comprende `ui.input`, `ui.dropdown` e `ui.checkbox`. Per mostrare le opzioni, il menu a discesa dipende da una revisione esatta di `ui.list-item` con solo testo. L’accettazione non comprende icone, avatar ed etichette correlati.

Prima della pubblicazione vengono verificati per ogni componente Smart lo schema, il responsabile della distribuzione, lo spazio dei nomi, il modello, le risorse, l’idratazione e gli hash.

## Archiviazione di ripiego nel browser

Se il Core fissato usa l’archiviazione del browser, il livello di integrazione può fornire un’alternativa limitata in memoria per la pagina corrente. I dati non persistono e questa alternativa non introduce una nuova implementazione di SIMAI Framework.

## Limiti

Il file di blocco documenta il contratto della singola build dal punto di vista del sito che consuma il Framework. La presenza di un file nel pacchetto locale non autorizza l’uso diretto di qualsiasi componente. Il contratto non attesta che l’intero ecosistema sia pronto per la produzione o per un rilascio pubblico e non concede diritti di distribuzione su altri file del fornitore.

## Vedi anche

- [Schemi JSON](/it/reference/schemas/)
- [Aggiornare Docara](/it/build/update/) per cambiare la versione fissata
- [Componenti Smart](/it/development/smart-components/) per l’ammissione tramite il file di blocco
