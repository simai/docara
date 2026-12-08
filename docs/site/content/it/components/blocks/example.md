---
description: "Presenta il risultato interattivo accanto al sorgente e permetti di provarlo alle larghezze di desktop, tablet e telefono e di copiarne il codice."
---

# Esempio interattivo

Il blocco affianca il risultato e il sorgente. Il lettore può cambiare scheda, provare l’esempio a diverse larghezze e copiare il codice esatto.

## Esempio

:::example
```markdown
:badge[Completato]{variant=main scheme=success size=1/2}
```
:::

## Sintassi

~~~markdown
:::example {label="Nome del risultato"}
```markdown
:badge[Completato]{variant=main scheme=success}
```
:::
~~~

- Inserisci il sorgente in un blocco `markdown`, oppure usa un blocco `html` seguito facoltativamente da blocchi `css` e `javascript`.
- `label` aggiunge sotto l’esempio una didascalia in caratteri piccoli e attenuati che va a capo se necessario. La prima scheda si chiama sempre «Esempio» (voce `examples.example` in `lang.json`), lasciando subito visibili le schede del codice. Se ometti `label`, la didascalia non compare.
- In alternativa al sorgente puoi indicare un esempio condiviso con `id="…"`. Scegli una sola modalità.
- Per mostrare una pagina completa e i suoi file sorgente, indicane il percorso in `src`. Vedi «Esempio di pagina intera».

## Varianti

### HTML, CSS e JavaScript

Per una piccola interfaccia autonoma combina HTML con CSS e JavaScript facoltativi. L’esempio viene eseguito in un riquadro isolato senza accesso alla pagina di documentazione.

:::example {label="Esempio interattivo"}
```html
<button class="example-button" type="button">Premi</button>
<output class="example-result">Completato</output>
```
```css
:root { color-scheme: light dark; }
body { color: CanvasText; background: Canvas; }
.example-button { padding: .5rem 1rem; }
.example-result { margin-inline-start: 1rem; }
```
```javascript
document.querySelector('.example-button').addEventListener('click', () => {
  document.querySelector('.example-result').textContent = 'Completato';
});
```
:::

### Registro dell’esempio

Il registro sotto l’esempio mostra gli eventi e la console. Il lettore può premere i pulsanti e vedere subito i messaggi senza aprire gli strumenti di sviluppo. Il registro appartiene all’interfaccia che circonda l’esempio ed è disattivato per impostazione predefinita.

:::example {label="Link" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/it/start/"><span class="sf-button-text-container">Guida</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#parametri"><span class="sf-button-text-container">Riferimento</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">Scrivi</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">Nessun link</span></button>
</div>
```
```css
.links { display: flex; flex-wrap: wrap; gap: .75rem; }
```
```javascript
document.querySelector('.links').addEventListener('click', (event) => {
  const button = event.target.closest('[data-href]');
  if (!button) return;
  const href = button.dataset.href;
  docara.example.log('navigate', { href, text: button.textContent.trim() });
  if (href.startsWith('ftp:')) {
    console.warn('Protocollo FTP: il browser non apre questo indirizzo');
  } else {
    console.log('Navigazione annullata:', href);
  }
});
```
:::

Il registro si attiva con i parametri dell’esempio:

~~~markdown
:::example {label="Link" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('Navigazione annullata:', href);
```
:::
~~~

- `log` contiene i nomi degli eventi separati da spazi, ad esempio `log="click sf-button-press"`. Docara li intercetta alla radice prima dei gestori dell’esempio, registrando anche gli eventi la cui propagazione viene interrotta. Ogni riga mostra ora, nome e fino a quattro campi di `event.detail`. I valori lunghi vengono abbreviati con i puntini di sospensione. Per gli eventi senza dati propri, come `click`, compaiono l’elemento e il suo testo.
- `log_console=true` aggiunge la scheda «Console» con le chiamate dell’esempio a `console.log`, `console.info`, `console.warn`, `console.error` e gli errori non gestiti. Avvisi ed errori sono evidenziati. Questa opzione attiva il registro anche senza `log`.
- `log_open=false` mostra inizialmente il registro chiuso.
- Per scrivere nel registro dal codice dell’esempio, usa `docara.example.log('submit', { plan: 'pro' })` con un nome e dati facoltativi. La chiamata è disponibile in ogni esempio con registro attivo.

Le nuove righe compaiono in alto. Il contatore sulla scheda ne mostra il numero e conserva le ultime 200. Il cestino svuota la scheda aperta e la freccia chiude il registro. Il registro è disponibile negli esempi isolati, in quelli incorporati e durante le prove a diverse larghezze.

Anche un esempio incorporato può avere un registro, ad esempio inizialmente chiuso:

:::example {label="Esempio incorporato" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">Premi</span></button>
```
:::

Un esempio con script propri viene eseguito in un riquadro isolato. In un esempio incorporato la scheda «Console» mostra quindi la console dell’intera pagina. Nella prova a diverse larghezze l’esempio viene aperto in un riquadro e il registro mostra la console del solo esempio.

Un nome di evento non valido o duplicato, oppure più di 16 nomi, interrompe la compilazione con `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`. Usare `log_open` senza `log` né `log_console=true` causa `MARKDOWN_EXAMPLE_LOG_REQUIRED`. I testi del registro provengono dalle voci `examples.log_*` di `lang.json`.

### Tema personalizzato dell’esempio

Normalmente l’esempio segue il tema scelto dal lettore per il sito e i selettori di tema al suo interno sono disattivati. Per dimostrare un selettore, specifica `theme_switch=true`: il tema cambierà solo nel riquadro.

:::example {label="Selettore del tema" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">Il tema cambia solo in questo riquadro.</p>
</div>
```
:::

- L’esempio con questa opzione si apre sempre in un riquadro isolato. Inizialmente segue il tema della pagina, finché il lettore non sceglie un tema nel riquadro.
- I selettori del Framework (`sf-button-group theme-switch`, i pulsanti `sf-theme-button` e `SF.Loader.setTheme()`) agiscono soltanto nel riquadro. La scelta per il sito rimane invariata e quella dell’esempio non viene salvata: ricaricando la pagina l’esempio riprende il tema del sito.
- La combinazione `preview=inline` e `theme_switch=true` interrompe la compilazione con `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`, perché il selettore cambierebbe il tema del sito. Un valore non valido causa `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`.

### Esempio condiviso nel progetto

Se più pagine o lingue condividono un esempio, conservalo una sola volta nella cartella `examples/` alla radice del progetto:

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

`index.html` è obbligatorio. Aggiungi gli altri file secondo necessità. Il percorso della cartella diventa l’identificatore:

```markdown
:::example {id="utilities/animation-duration" label="Risultato"}
:::
```

Docara mostra solo le schede disponibili e pubblica i file necessari tenendo conto di `base_url`. Dopo aver modificato un esempio condiviso, esegui una compilazione completa: quella parziale si interrompe per evitare che altre pagine mantengano la versione precedente.

Affianca la traduzione al file di base, ad esempio `index.it.html`. Se necessario aggiungi `index.it.css` e `index.it.js`. Usa il codice lingua dichiarato in `locales` in `docara.json`. Sia per l’anteprima sia per le schede del codice, Docara sceglie ogni file in base alla lingua della pagina. Se manca la variante, usa il file di base corrispondente. Tutte le lingue condividono lo stesso `id` e la cartella `assets/`. Il file di base `index.html` è sempre obbligatorio. Un codice lingua sconosciuto interrompe la compilazione con `PROJECT_EXAMPLE_FILE_FORBIDDEN`.

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.it.html
      index.css
```

Usa percorsi relativi per le risorse, ad esempio `assets/photo.svg`. Nel riquadro il percorso punta alla cartella pubblicata dell’esempio. Negli esempi incorporati Docara riscrive i riferimenti agli asset negli attributi, inclusi i valori JSON degli attributi Smart. Per mostrare immagini non occorre `preview=sandbox`. Il testo e i percorsi che non corrispondono a file in `assets/` rimangono invariati.

### Immagini negli esempi

La regola D22 della documentazione SIMAI può servire da esempio per altri siti. Docara non la verifica e non genera le immagini. Gli esempi e le pagine SIMAI usano illustrazioni SVG piatte generate da un solo script con la palette statica della coppia di versioni di SIMAI Framework fissata dal progetto (`--sf-<tonalità>-<tono>` da `distr/core/css/core.css`). Sono esclusi fotografie, immagini di repertorio, servizi esterni e colori scelti a mano. Ogni SVG funziona con il tema chiaro e con quello scuro.

- **Raccolte.** Cinque raccolte di otto illustrazioni: luoghi, prodotti, persone senza tratti del viso, documenti e schermate, copertine. Uno studio cromatico separato serve per gli esempi di filtri, sfocatura e vetro.
- **Formati.** Sono disponibili 1:1, 4:3, 3:4, 3:2, 2:3 e 16:9. Il soggetto si trova nel terzo centrale dell’inquadratura e il lato lungo misura 1200 px.
- **Nomi.** Il formato è `<raccolta>-<nn>-<formato>.svg`, ad esempio `place-03-16x9.svg`. La variante che mostra numero e formato nell’angolo (`place-03-16x9-label.svg`) serve solo per dimostrare ordinamento, forma o ritaglio in una galleria, uno slider o un campo immagine.
- **Testi alternativi.** `alt` contiene una breve frase del manifest nella lingua della pagina. Per le copertine decorative è vuoto. Per gli avatar contiene il nome della persona.

Nei siti di documentazione SIMAI lo script, le immagini e `manifest.json` si trovano in `assets/illustrations/`. Docara pubblica solo la cartella del singolo esempio. Per questo `node assets/illustrations/generate.mjs sync` copia le immagini necessarie nella relativa cartella `assets/`. Nei controlli del sito, `sync --check` segnala copie diverse dall’originale, copie inutilizzate o immagini raster nell’esempio. Dopo ogni aggiornamento della coppia di versioni del Framework, esegui `generate.mjs` senza argomenti per rigenerare le immagini.

### Esempio di pagina intera

Intestazione, menu, aree del layout e impostazioni della sezione si vedono nel loro insieme solo in una pagina completa. Compilala separatamente e indica il percorso in `src`. Elenca nel blocco i sorgenti utilizzati. Ogni titolo `###` diventa una scheda, seguita da un blocco [Codice da file](../../code-and-data/code-from-file/) che legge il file effettivo:

~~~markdown
::::example {src="/it/demonstrator-results/region-header/" label="Risultato"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="20-37"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::
~~~

- Apri il blocco esterno con quattro due punti, così i blocchi interni possono chiudersi con tre.
- `src` è un percorso dalla radice del sito, senza dominio. I percorsi esterni non sono ammessi.
- Sono ammessi soltanto titoli `###` e blocchi `:::code`. Il codice mostrato proviene dagli stessi file con cui è stata compilata la pagina.
- Nell’articolo la pagina è mostrata come uno schermo desktop di 1280 px, ridotto alla larghezza della colonna. Il pulsante per provare le larghezze apre l’esempio a schermo intero con la dimensione effettiva di desktop, tablet o telefono.
- Una pagina indicata con `src` funziona in modo autonomo. Questa opzione è incompatibile con `id`, `preview`, i parametri del registro (`log`, `log_console`, `log_open`) e `theme_switch`.

Vedi l’esempio [Intestazione con pulsante di azione](/it/examples/region-header/).

### Modalità di visualizzazione

`preview` determina dove viene visualizzato il risultato:

- `auto`: durante la compilazione Docara incorpora Markdown e HTML sicuro senza stili o script propri e apre gli altri esempi in un riquadro isolato;
- `inline`: l’esempio è incorporato direttamente nella pagina. Se necessita dell’isolamento, la compilazione si interrompe con un errore;
- `sandbox`: apre un riquadro isolato, utile per stili, script o un ambiente indipendente.

In modalità `auto`, il markup con utilità responsive (`sm:`, `md:`, `lg:`, `cq-md:` e simili) richiede un riquadro. Queste utilità dipendono dalla larghezza della finestra e un esempio incorporato vedrebbe la larghezza dell’intera pagina.

:::example {label="Scheda adattiva" preview=sandbox}
```html
<article class="adaptive-card">
  <strong>Scheda prodotto</strong>
  <span>Su telefono il prezzo e il pulsante cambiano posizione.</span>
  <button type="button">Aggiungi al carrello</button>
</article>
```
```css
.adaptive-card {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border: 1px solid currentColor;
  border-radius: 1rem;
}

.adaptive-card button {
  grid-column: 2;
  grid-row: 1 / span 2;
}

@media (max-width: 600px) {
  .adaptive-card {
    grid-template-columns: 1fr;
  }

  .adaptive-card button {
    grid-column: 1;
    grid-row: auto;
  }
}
```
:::

Docara registra la modalità scelta e il motivo in `build_<environment>.docara/examples.json`. Puoi consultarli con `inspect page`.

### Contenuti incorporati nella pagina

L’esempio incorporato funziona come sulla pagina reale: menu a discesa e suggerimenti possono sovrapporsi alla documentazione. Gli stili del testo della documentazione non si applicano all’esempio. I componenti Framework usati nel markup vengono caricati automaticamente.

Nell’HTML incorporato sono ammessi:

- attributi `data-*` tranne `data-docara-*`. Il valore non può iniziare con `javascript:`, `vbscript:` o `data:`;
- un `id` in kebab-case con almeno un trattino, che non inizi con `docara-`;
- un attributo `slot` con un valore semplice in kebab-case;
- un elemento `form` senza `action`, `method`, `target`, `enctype` o `name`. Docara annulla l’invio del modulo;
- per gli elementi Smart `sf-*`, gli attributi dichiarati per quel tag nella versione fissata del Framework.

Gli attributi `on*`, `href`, `src`, `srcdoc`, `style`, `action`, `formaction`, `form`, `autofocus` e `contenteditable` sono esclusi dall’incorporamento, così come gli elementi `script`, `style`, `link`, `iframe`, `a`, `img` e gli altri elementi non ammessi. Gli esempi che li usano restano in un riquadro.

Gli `id` degli esempi incorporati condividono lo spazio dei nomi della pagina. Un conflitto con un altro esempio o con l’interfaccia del sito causa `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE`. Rinomina l’`id` o specifica `preview=sandbox`.

### Cosa non è disponibile nel riquadro

Il riquadro dell’esempio è isolato dal sito: il suo documento non ha un indirizzo proprio (un’origine opaca). Per questo, nel riquadro:

- non ci sono `localStorage`, `sessionStorage`, cookie e IndexedDB: usarli non salva nulla o genera un errore;
- `history.replaceState()` e `history.pushState()` con un indirizzo, anche solo un `#ancora`, generano un errore: l’esempio non cambia l’indirizzo della pagina;
- i moduli generano l’evento `submit`, ma l’invio vero e proprio non va da nessuna parte: gestite l’evento nello script dell’esempio.

Tenete lo stato dell’esempio in memoria, per esempio nelle variabili dello script. Dopo il ricaricamento della pagina l’esempio ricomincia da capo.

## Stati

### Verifica a diverse larghezze

Il pulsante con i dispositivi apre l’esempio a schermo intero. Scegli desktop (1280 px o la larghezza dello schermo, se inferiore), tablet (768 px) o telefono (390 px). Viene modificata la larghezza effettiva del riquadro isolato, così le regole responsive funzionano come in una finestra separata. Per gli esempi incorporati il riquadro viene caricato all’apertura della prova e il risultato normale rimane visibile finché non è pronto. Usa il pulsante di uscita o Esc per tornare all’articolo.

### A capo nelle righe lunghe

Nella scheda del sorgente il pulsante di ritorno a capo manda a capo le righe lunghe senza modificare il testo o la copia. Il browser memorizza la scelta, condivisa da tutti gli esempi e blocchi di codice della pagina.

Puoi disattivare entrambi i pulsanti per un sito, una sezione o una pagina:

```json
{
  "examples": {
    "fullscreen": false,
    "wrap": false
  }
}
```

oppure per un solo blocco con `:::example {fullscreen=false wrap=false}`.

### Solo risultato

Nella pagina iniziale o in una pagina di presentazione puoi mostrare solo il risultato con `sources=false`. L’opzione nasconde le schede del sorgente e il pulsante di ritorno a capo. Il blocco conserva il codice necessario alla compilazione e il pulsante per provare larghezze diverse rimane disponibile.

:::example {label=Risultato sources=false}
```markdown
**Completato.** Sito compilato e verificato.
```
:::

Sorgente del blocco:

~~~markdown
:::example {label=Risultato sources=false}
```markdown
**Completato.** Sito compilato e verificato.
```
:::
~~~

Se l’esempio mostra una pagina intera con `sources=false`, puoi omettere l’elenco dei file. Scrivi `:::example {src="/it/start/" sources=false}` e chiudi il blocco con `:::` nella riga successiva.

### A tutta larghezza

In una pagina di presentazione (`"preset": "landing"`), `layout=wide` estende l’esempio da un bordo all’altro della finestra. Nelle pagine di documentazione rimane nella colonna del testo. Per una vetrina che mostri soltanto il risultato, usa `:::example {layout=wide sources=false}`.

### Esempio per desktop

Per mostrare un’intestazione, una barra di navigazione o un layout progettato per il desktop, usa `viewport=desktop`. L’esempio conserva i suoi 1280 px senza riduzione. Nelle colonne più larghe di 512 px il riquadro scorre lateralmente: un’ombra indica che il contenuto continua e una nota segnala «1280 · 100% · scorrimento». Sul telefono, con una colonna più stretta di 512 px, l’esempio si adatta alla colonna. Nella prova per dispositivo si adatta invece alla larghezza selezionata senza scorrimento.

:::example {viewport=desktop label="Barra di navigazione: sul desktop il menu è visibile per intero"}
```html
<div class="flex items-cross-center gap-2 p-1 bg-surface-container radius-1">
  <strong>Docara</strong>
  <div class="hidden md:flex gap-2">
    <span>Prodotti</span><span>Documentazione</span><span>Prezzi</span><span>Blog</span>
  </div>
  <span class="md:hidden">☰</span>
  <span class="m-inline-start-auto">Accedi</span>
</div>
<p class="m-top-1">Su uno schermo più stretto di 768 px il menu si riduce a un pulsante.</p>
```
:::

Questi esempi vengono sempre mostrati in un riquadro isolato. Indica esplicitamente quando l’esempio è progettato per il desktop.

### Esempio per tablet

`viewport=tablet` fa lo stesso per un tablet: l’esempio appare largo 768 px, come la scelta «Tablet» nell’anteprima per dispositivi. In una colonna più stretta di 768 px ma più larga di 512 px il riquadro scorre in orizzontale e sopra l’esempio compare «768 · 100% · scorrimento». In una colonna di 768 px o più l’esempio appare largo 768 px senza scorrimento. In una colonna più stretta di 512 px e nell’anteprima per dispositivi si comporta come un esempio desktop.

:::example {viewport=tablet label="Scheda: sul tablet la foto sta accanto al testo"}
```html
<div class="md:hidden p-1 bg-surface-container radius-1">
  Telefono: la foto sopra il testo.
</div>
<div class="hidden md:flex gap-2 p-1 bg-surface-container radius-1">
  <strong>Foto</strong>
  <span>Tablet: la foto accanto al testo, da 704 px.</span>
</div>
```
:::

Anche questo esempio riceve sempre un riquadro isolato.

### Scorrimento nel riquadro

Di solito il riquadro dell’esempio cresce con il contenuto. `scroll=true` insieme a `height` fa il contrario: il riquadro mantiene esattamente `height` pixel e la pagina dell’esempio scorre al suo interno, come su uno schermo di quell’altezza. Così si mostrano una pagina lunga, un’intestazione fissa o un pulsante «Torna su».

:::example {height=320 scroll=true label="Pagina lunga: l’intestazione resta in alto"}
```html
<header class="demo-head">Docara · Guida</header>
<main>
  <h2>Una pagina lunga</h2>
</main>
<button type="button" class="demo-top" hidden>Torna su</button>
```
```css
.demo-head {
  position: sticky;
  top: 0;
  padding: 0.75rem 1rem;
  background: var(--sf-surface-container);
  font-weight: 600;
}

main {
  padding: 0 1rem 1rem;
}

.demo-top {
  position: fixed;
  inset-inline-end: 1rem;
  bottom: 1rem;
}
```
```javascript
const main = document.querySelector('main');
for (let index = 1; index <= 12; index++) {
  const paragraph = document.createElement('p');
  paragraph.textContent = `Sezione ${index}. Scorrete la pagina nel riquadro: l’intestazione resta in alto.`;
  main.append(paragraph);
}
const button = document.querySelector('.demo-top');
addEventListener('scroll', () => {
  button.hidden = scrollY < 200;
});
button.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
```
:::

- `height` è obbligatorio: senza, la build si ferma con `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. L’altezza va da 32 a 4000 px, come senza scorrimento. L’altezza ricordata per il lettore non vale per questo esempio.
- La rotella del mouse fa scorrere la pagina dell’esempio finché può ancora scorrere; poi scorre la documentazione.
- L’esempio si apre sempre in un riquadro isolato, anche un esempio Markdown; `preview=inline` con `scroll=true` ferma la build con `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`.
- Nell’anteprima per dispositivi il riquadro occupa tutta l’altezza della finestra e la pagina dell’esempio continua a scorrere al suo interno. `viewport=tablet` e `viewport=desktop` fissano la larghezza e si combinano con `scroll=true`; `wrap` riguarda solo il codice sorgente.
- Un esempio di pagina intera (`src`) ha una scala propria e `scroll` non si combina con esso: la build si ferma con `MARKDOWN_EXAMPLE_SRC_CONFLICT`.

### Caricamento

Il riquadro isolato viene caricato quando si avvicina a meno di 600 px dall’area visibile. Nelle schede nascoste il caricamento attende l’apertura. Gli esempi più in basso non rallentano il caricamento iniziale. Il riquadro eredita tema, direzione di scrittura, caratteri e token di colore della pagina.

## Accessibilità

- Usa le frecce per cambiare scheda e Tab per raggiungere i pulsanti di copia, ritorno a capo e prova delle larghezze.
- Il riquadro e le schede prendono il nome da `label`. Assegna all’esempio una didascalia descrittiva.
- Il riquadro desktop scorrevole riceve il focus e un’etichetta che ne indica la larghezza di 1280 px e lo scorrimento orizzontale. Usa le frecce sinistra e destra per scorrere.
- La prova delle larghezze si apre in una finestra di dialogo. Il focus rimane al suo interno finché Esc non la chiude e lo riporta sul pulsante di apertura.
- Il registro è una regione con un nome accessibile. Le frecce cambiano scheda, i lettori di schermo annunciano le righe come voci di registro e il pulsante di apertura comunica lo stato espanso o chiuso.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `id` | stringa | — | Identificatore di un esempio condiviso nella cartella `examples/` del progetto. |
| `src` | stringa | — | Indirizzo di una pagina compilata del sito da mostrare per intero. I file della pagina sono elencati in schede all’interno del blocco. |
| `label` | stringa | `Example` | Didascalia sotto l’esempio. Se omessa, non appare alcuna didascalia e il riquadro prende il nome «Esempio». |
| `preview` | `auto`, `inline`, `sandbox` | `auto` | Visualizzazione del risultato: `auto` sceglie in base al contenuto, `inline` lo incorpora nella pagina, `sandbox` usa un riquadro isolato. |
| `fullscreen` | `true`, `false` | — | Pulsante per provare le larghezze di desktop, tablet e telefono. |
| `wrap` | `true`, `false` | — | Pulsante per mandare a capo le righe lunghe nel sorgente. |
| `sources` | `true`, `false` | `true` | Schede del sorgente. Con `false` si vede solo il risultato. |
| `layout` | `column`, `wide` | `column` | Larghezza dell’esempio: `column` segue la colonna di testo, `wide` usa l’intera finestra nelle pagine di presentazione. |
| `viewport` | `column`, `desktop` | `column` | Area prevista per l’esempio: `column` per la colonna del testo, `desktop` per 1280 px. In modalità desktop il riquadro scorre lateralmente, ma se la colonna è più stretta di 512 px si adatta alla sua larghezza. |
| `height` | intero | — | Altezza iniziale in pixel (da 32 a 4000) di un esempio in un riquadro separato. Riserva lo spazio durante il caricamento ed evita spostamenti della pagina. Quando il contenuto è pronto, il riquadro adotta l’altezza effettiva, che viene memorizzata per le visite successive. Riservate l'altezza qui e non con `min-height` su `html` o `body` dell'esempio: il riquadro li azzera, perché la sua altezza segue il contenuto. |
| `scroll` | `true`, `false` | `false` | Scorrimento nel riquadro: con `true` il riquadro mantiene l’altezza `height` e la pagina dell’esempio vi scorre dentro, come su uno schermo di quell’altezza. Senza `height` la build si ferma con `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. Nell’anteprima per dispositivi il riquadro occupa tutta l’altezza della finestra. |
| `log` | stringa | — | Nomi degli eventi da registrare alla radice dell’esempio, separati da spazi, ad esempio `"click sf-button-press"`. |
| `log_console` | `true`, `false` | `false` | Scheda «Console» con i messaggi `console.log`, `info`, `warn` ed `error` dell’esempio. Attiva il registro anche senza `log`. |
| `log_open` | `true`, `false` | `true` | Stato iniziale del registro. Con `false` è chiuso. |
| `theme_switch` | `true`, `false` | `false` | Tema indipendente dell’esempio. Con `true` il selettore di tema modifica solo il riquadro. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Codice](../../code-and-data/code/)
- [Codice da file](../../code-and-data/code-from-file/)
- [Sito, sezione e pagina](/it/settings/levels-and-inheritance/) per l’ereditarietà di `examples.fullscreen` ed `examples.wrap`
