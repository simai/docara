---
description: "Effetti di sfondo nel blocco Hero: catalogo in docara.json, scelta dell’effetto e del tema, pausa, movimento ridotto, Content-Security-Policy ed errori."
tags: [animazione, animazioni, effetto, effetti, effects, sfondo]
---

# Effetti di sfondo

Un effetto di sfondo è un’animazione dietro al testo del [blocco Hero](/it/components/layout/hero/), ad esempio un cielo stellato, una griglia o delle onde. Sostituisce l’immagine di sfondo senza richiedere una versione grafica per lingua. Il testo sovrapposto rimane selezionabile, traducibile e ricercabile.

SIMAI Framework visualizza gli effetti forniti dal catalogo SIMAI. Docara registra nel blocco Hero l’effetto richiesto e controlla le impostazioni durante la compilazione.

## Come attivare un effetto

### 1. Collega il catalogo

Imposta il catalogo una volta per tutto il sito in `docara.json`:

```json
{
  "effects": {
    "catalogue": "https://cdn.jsdelivr.net/gh/simai/ui-effects@264cb2efc182fd7af6bc273bdcc3006f1588af18/"
  }
}
```

`catalogue` è l’indirizzo del catalogo. Fissalo a un commit preciso: con un ramo come `@main`, gli effetti del sito potrebbero cambiare in seguito. Questo sito usa l’indirizzo dell’esempio.

Altri due campi sono facoltativi:

| Campo | Descrizione |
| --- | --- |
| `index` | Percorso dell’indice degli effetti nel catalogo. Il valore predefinito è `catalogue/index.json`. |
| `index_sha256` | Checksum SHA-256 dell’indice. Se specificato, il browser esegue soltanto gli effetti il cui indice corrisponde al checksum. |

### 2. Scegli l’effetto

Su [effects.simai.io](https://effects.simai.io/) puoi vedere tutti gli effetti del catalogo, provare le impostazioni e copiarle. Consulta quel sito per l’elenco completo: Docara non scarica il catalogo durante la compilazione.

Annota l’identificatore dell’effetto. Usa lettere latine minuscole, cifre e trattini, ad esempio `constellation-net` o `aurora-curtain`.

### 3. Imposta l’effetto nel blocco Hero

:::example {label="Costellazioni"}
```markdown
:::hero {layout=centered effect=constellation-net}
# Documentazione facile da leggere

L’effetto appare dietro il testo senza ostacolare la lettura.
:::
```
:::

La [pagina iniziale](/it/) di questo sito usa le figure di Chladni (`chladni`) con la spaziatura `padding=2xl`. Gli effetti sono compatibili con le varianti Hero, ma non con un’immagine di sfondo. Scegli `effect` o `media=background`.

## Parametri

| Parametro | Valore |
| --- | --- |
| `effect` | Identificatore del catalogo da 2 a 41 caratteri o indirizzo `https` del file `effect.json` nel catalogo. |
| `effect_theme` | Variante dell’effetto: `auto` segue il tema della pagina (predefinito), `dark` e `light` fissano il tema. |
| `effect_settings` | Oggetto JSON tra apici singoli, ad esempio `'{"speed": 80}'`. Le impostazioni disponibili per ciascun effetto sono su effects.simai.io. |
| `effect_data` | Percorso, relativo alla cartella del sito, del file `.json` con i dati che l’effetto legge dalla pagina, ad esempio `data/registry-graph.json`. |

```markdown
:::hero {layout=centered effect=aurora-curtain effect_theme=dark effect_settings='{"speed": 80}'}
# Hero in tema scuro

L’effetto utilizza sempre il tema scuro, e il testo diventa chiaro.
:::
```

### Tema dell’effetto

Con `effect_theme=auto` l’effetto segue i cambi di tema della pagina. Con `dark` o `light` mantiene il tema specificato e il testo Hero si adatta. Il blocco adotta subito lo sfondo e il colore del testo di quel tema per rimanere leggibile durante il caricamento.

Se l’effetto non dispone della variante richiesta, ad esempio supporta solo il tema scuro e la pagina è chiara, il blocco Hero viene visualizzato senza l’effetto.

### Dati dell’effetto

Alcuni effetti visualizzano dati del sito, come il grafo dei componenti di SIMAI Framework. Leggono i dati da un elemento `<script type="application/json">` con un `id` uguale al nome dell’effetto. Salva il JSON nella cartella del sito e imposta il percorso in `effect_data`:

```markdown
:::hero {layout=stage effect=registry-graph effect_theme=dark effect_data="data/registry-graph.json"}
# Componenti del Framework e relative connessioni

Ogni punto rappresenta un componente, ogni linea indica dove viene utilizzato.
:::
```

Docara verifica che il file contenga JSON e si trovi nella cartella del sito, poi lo inserisce dopo i pulsanti del blocco Hero come `<script type="application/json" id="registry-graph">`. L’effetto definisce il formato dei dati. Se indichi l’URL di `effect.json`, il nome dell’effetto deriva dalla sua cartella. Il file può pesare fino a 1 MiB e viene riletto a ogni compilazione.

## Altri effetti

Ecco altri tre effetti del catalogo del sito. Cambia il tema per passare dalla variante chiara a quella scura. L’animazione è attiva soltanto quando l’effetto è visibile e si arresta nelle schede nascoste.

:::example {label="Guide di luce"}
```markdown
:::hero {layout=compact effect=hex-conduits}
# Guide di luce

Gli impulsi luminosi percorrono una griglia esagonale.
:::
```
:::

:::example {label="Onde di simboli"}
```markdown
:::hero {layout=compact effect=glyph-tide effect_settings='{"charset": "binary"}'}
# Onde di simboli

Un’onda di simboli. L’opzione `charset` seleziona le cifre binarie al posto di quelle
esadecimali.
:::
```
:::

:::example {label="Curve di livello"}
```markdown
:::hero {layout=compact effect=contour-map}
# Curve di livello

Curve di livello, come su una carta topografica.
:::
```
:::

Esplora tutti gli effetti e le impostazioni su [effects.simai.io](https://effects.simai.io/).

## Scena a schermo intero

`layout=stage` trasforma il blocco Hero in una scena interattiva alta l’82% della finestra, con un minimo di 576 e un massimo di 832 px. Il testo si sovrappone alla scena generata dall’effetto. Senza `effect` la compilazione si interrompe e questa variante non accetta immagini.

:::example {label="Scena a schermo intero"}
```markdown
:::hero {layout=stage effect=constellation-net effect_theme=dark}
# Documentazione facile da leggere
Elementi pronti all’uso, dai token ai componenti Smart. Si caricano tramite CDN, senza npm né compilazione.

[Inizia in 5 minuti](/it/start/quick-start/)
:::
```
:::

La scena differisce da un normale blocco Hero con effetto sotto diversi aspetti:

- **Interazione.** L’effetto riceve movimenti del puntatore, clic, pressioni prolungate, scorrimento con Ctrl e tocchi. Il testo lascia passare gli eventi. Sono cliccabili solo link e pulsanti.
- **Leggibilità.** Una sfumatura del colore della superficie copre l’area dietro il testo: a sinistra sugli schermi larghi, a destra per le lingue da destra a sinistra e in alto sul telefono.
- **Scena visibile anche sul telefono.** Il testo occupa la parte superiore, protetta dalla sfumatura.
- **Titolo più grande.** La scena usa le dimensioni di visualizzazione 11 su schermi larghi e 9 sul telefono nella scala di SIMAI Framework.
- **Navigazione da tastiera.** Premendo Tab compare il link per saltare la scena e raggiungere il blocco successivo al Hero. Il testo del link proviene dalla voce `effects.skip` di `lang.json`.

`effect_theme` determina il tema della scena. Con `dark` rimane scura in entrambi i temi della pagina. Lingua e direzione di scrittura provengono dalla pagina. Pausa, fotogramma statico con movimento ridotto e arresto fuori schermo funzionano come negli altri effetti.

## Pausa e riduzione del movimento

Mentre l’effetto è in movimento, in basso a destra nel Hero compare il pulsante per sospendere l’animazione. Nelle lingue scritte da destra a sinistra appare in basso a sinistra. Il pulsante non copre testo o immagini neppure sul telefono. Premilo di nuovo per riprendere. Il browser memorizza la preferenza per tutto il sito.

Il pulsante si trova nella spaziatura inferiore del blocco. Con `padding=2xl` l’altezza non cambia. Con `lg` o `xl` la spaziatura inferiore aumenta a 52 px sugli schermi stretti e a 56 px dai 960 px.

Se il sistema del lettore richiede movimento ridotto, l’effetto mostra un fotogramma statico senza pulsante.

Le etichette provengono da `effects.pause` ed `effects.play` in `lang.json`. I testi russi e inglesi sono inclusi. Per le altre lingue, vedi [Testi dell’interfaccia in lang.json](/it/reference/lang-json/).

## Schermi stretti

Sotto 704 px, il blocco Hero dispone il testo in una sola colonna a tutta larghezza. Per evitare animazioni sotto il titolo, il testo e i pulsanti, nasconde l’effetto e il pulsante di pausa e mantiene lo sfondo iniziale. Quando lo spazio aumenta, l’effetto torna visibile.

## Quando l’effetto non viene visualizzato

Il sito rimane statico, ma il browser del lettore carica l’effetto dal catalogo. Il blocco Hero conserva il suo aspetto senza animazione se:

- il browser non può scaricare i file del catalogo, ad esempio quando il lettore è offline;
- il file dell’effetto non corrisponde al checksum registrato nell’indice;
- manca la variante del tema richiesto;
- il sito utilizza una versione di SIMAI Framework precedente al supporto degli effetti (`ui-08c07b3e938a`). La versione distribuita con Docara li supporta.

Per individuare il problema, ispeziona la sezione Hero negli strumenti di sviluppo. L’attributo `data-sf-effect-state` vale `refused` o `failed` e `data-sf-effect-reason` indica la causa, ad esempio `fetch-failed` o `integrity`.

## Content-Security-Policy

Docara non imposta l’intestazione Content-Security-Policy. Se il servizio di hosting la aggiunge, consenti le risorse richieste dagli effetti:

| Direttiva | Risorsa da consentire | Motivo |
| --- | --- | --- |
| `connect-src` | Indirizzo del catalogo, ad esempio `https://cdn.jsdelivr.net` | Il Framework scarica l’indice e i file dell’effetto e ne verifica i checksum |
| `script-src` | `blob:` | Il file verificato viene eseguito dalla memoria del browser senza un secondo download |
| `script-src` | Script in linea della pagina (`'unsafe-inline'` o i relativi hash) | Il breve script `<script data-docara-effects>` comunica al Framework l’indirizzo del catalogo |

In assenza delle autorizzazioni necessarie, il browser blocca l’effetto e il blocco Hero viene visualizzato senza animazione.

## Errori di compilazione

Un effetto configurato in modo errato interrompe la compilazione. Per cause e correzioni, consulta i riferimenti degli [errori di pagina](/it/reference/errors/content/) e degli [errori nelle impostazioni del sito](/it/reference/errors/site/).

| Codice | Quando si verifica |
| --- | --- |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` non è un identificatore valido né un indirizzo di `effect.json`. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | È stato specificato `effect_theme`, `effect_settings` o `effect_data` senza `effect`. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` non è un oggetto JSON. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | Il file indicato da `effect_data` è assente dalla cartella del sito. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | Il file indicato da `effect_data` non contiene JSON valido o supera 1 MiB. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` non è un percorso a un file `.json` nella cartella del sito, è un link o esce dalla cartella con `..`. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | Lo stesso blocco Hero contiene sia un effetto sia un’immagine di sfondo. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | `effect_theme` ha un valore diverso da `auto`, `dark` o `light`. |
| `EFFECTS_CATALOGUE_REQUIRED` | Una pagina usa un effetto ma `docara.json` non contiene `effects.catalogue`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | L’URL dell’effetto è esterno al catalogo configurato. Docara accetta solo gli effetti del catalogo. |
| `EFFECTS_CATALOGUE_INVALID` | L’indirizzo del catalogo non inizia con `https://`, non termina con `/` o contiene caratteri non ammessi. |
| `EFFECTS_INDEX_INVALID`, `EFFECTS_INDEX_SHA256_INVALID` | `index` non indica un file `.json` oppure `index_sha256` non contiene esattamente 64 cifre esadecimali. |
