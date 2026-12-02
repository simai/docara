---
title: "Componenti ui.* di SIMAI Framework"
description: "I componenti Smart ui.* di SIMAI Framework comprendono pulsanti, avvisi, badge, tag, suggerimenti, avatar, barre di avanzamento, schede con link e pulsanti di copia. Scopri come abilitarli nel file di lock e richiamarli in Markdown."
tags: [smart, ui, framework, sf-button, sf-alert, sf-badge, sf-tag, sf-tooltip, sf-avatar, sf-progress-bar, sf-reference-link, sf-button-copy]
---

# Componenti ui.* di SIMAI Framework

I componenti Smart `ui.*` sono elementi di interfaccia pronti all’uso di SIMAI Framework, come pulsanti, avvisi e campi di immissione. In Markdown si richiamano con un blocco `:::ui.nome` e parametri JSON. Docara convalida i parametri in fase di compilazione. Nel browser i componenti si comportano come negli altri prodotti basati su SIMAI Framework.

Quando scegliere un componente Smart o un componente standard di Docara:

- un componente standard, come l’[avviso](/it/components/blocks/alert/) `:::alert`, si scrive in Markdown ed è adatto alla maggior parte delle pagine;
- un componente Smart accetta i parametri definiti dal Framework. Usalo quando serve un elemento effettivo del Framework, ad esempio un pulsante con stato di caricamento o un avviso con titolo e testo esplicativo.

## Come il sito risolve i componenti

Il sito può richiamare soltanto i componenti Smart elencati nella sezione `manifests` del file `simai-framework.lock.json`, accanto a `docara.json`. Per ciascun componente il file specifica il fornitore, la revisione esatta, il checksum della descrizione e le restrizioni applicabili a un sito statico:

```json
{
  "manifests": {
    "ui.button": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "235e049d…"
    },
    "ui.alert": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "056329bb…",
      "consumer_policy": {
        "blocked": [
          {"prop": "closable", "value": true, "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"},
          {"prop": "type", "value": "success", "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"}
        ]
      }
    }
  }
}
```

Il comando `docara init` crea il file, che viene conservato durante gli aggiornamenti. In fase di compilazione Docara confronta i checksum con le descrizioni distribuite nel pacchetto. Se manca un componente nel file di lock o la descrizione non corrisponde, la compilazione si interrompe. Questo sito abilita gli stessi componenti di un progetto appena creato: `ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`, `ui.progress-bar`, `ui.reference-link` e `ui.button-copy`. Per i campi del file vedi il [riferimento del lock di Framework](/it/reference/framework-lock/).

## Pulsante ui.button

```markdown
:::ui.button
{"preset":"primary","text":"Continua","aria-label":"Continua la configurazione"}
:::
```

Risultato:

:::ui.button
{"preset":"primary","text":"Continua","aria-label":"Continua la configurazione"}
:::

Con `preset` scegli uno stile predefinito: `primary`, `secondary`, `tonal_on_surface`, `outline`, `outline_on_surface`, `link`, `link_on_surface` o `on_surface`. Gli altri parametri sono:

| Parametro | Valore |
| --- | --- |
| `text` | Testo del pulsante, fino a 120 caratteri |
| `aria-label` | Etichetta per i lettori di schermo, fino a 120 caratteri |
| `size` | `1/3`, `1/2`, `1`, `2` o `3` |
| `loading` | Con `true` il pulsante indica un caricamento in corso |
| `disabled` | Con `true` il pulsante è disabilitato |
| `native-type` | `button`, `submit` o `reset` |

:::ui.button
{"preset":"outline","text":"Salvataggio","loading":true,"disabled":true,"native-type":"button","aria-label":"Salvataggio in corso"}
:::

`ui.button` esegue un’azione nell’interfaccia. Per aprire un’altra pagina, usa il [pulsante con link](/it/components/inline/button/) `:button[...]` o il blocco [cta](/it/components/layout/landing-blocks/#cta-pulsante-di-azione).

## Avviso ui.alert

```markdown
:::ui.alert
{"type":"info","variant":"default","title":"La compilazione verifica i parametri","supporting-text":"Un parametro o un valore sconosciuto interrompe la compilazione prima della pubblicazione.","closable":false,"aria-label":"La compilazione verifica i parametri"}
:::
```

Risultato:

:::ui.alert
{"type":"info","variant":"default","title":"La compilazione verifica i parametri","supporting-text":"Un parametro o un valore sconosciuto interrompe la compilazione prima della pubblicazione.","closable":false,"aria-label":"La compilazione verifica i parametri"}
:::

| Parametro | Valore |
| --- | --- |
| `type` | `clear`, `info`, `warning` o `danger` |
| `variant` | `default`, `flat` o `outlined` |
| `title` | Titolo, fino a 160 caratteri |
| `supporting-text` | Testo esplicativo, fino a 500 caratteri |
| `closable` | Accetta soltanto `false`: gli avvisi di un sito statico non si possono chiudere |
| `aria-label` | Etichetta per i lettori di schermo |

:::ui.alert
{"type":"warning","variant":"outlined","title":"Verifica l’indirizzo del catalogo","supporting-text":"Usa indirizzi esterni fissati a un commit specifico.","closable":false,"aria-label":"Verifica l’indirizzo del catalogo"}
:::

Il file di lock di questo sito esclude `type=success` e `closable=true`, che il runtime statico non supporta. Con questi valori la compilazione si interrompe con `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME`. Docara assegna automaticamente l’identificatore `id`.

## Badge ui.badge

Una breve etichetta per uno stato, un tipo o un numero.

```markdown
:::ui.badge
{"text":"Pagato","status":"success"}
:::
```

Risultato:

:::ui.badge
{"text":"Pagato","status":"success"}
:::

| Parametro | Valore |
| --- | --- |
| `text` | Testo dell’etichetta, fino a 80 caratteri |
| `status` | Stato indicato dal badge: `info`, `success`, `warning` o `error` |
| `appearance` | `tonal` (predefinito), `outline` o `main`. Usa `main` solo per un contatore con stato `error` |
| `scheme` | `neutral`, `primary`, `secondary`, `tertiary` o `on-surface` |
| `size` | `1/3` (predefinito), `1/2` o `1` |
| `line` | `1/2`, `1`, `2` o `text`: imposta l’altezza di riga in modo che il badge non modifichi l’altezza del testo o della riga di una tabella |
| `activity` | Stato dell’attività: `running`, `waiting`, `done`, `stopped`, `failed`, `paused` o `queued`. Il badge seleziona automaticamente l’icona e il termine nella lingua della pagina |
| `icon`, `icon-position` | Nome e posizione dell’icona: `start` o `end` |
| `icon-only` | Con `true` viene visualizzata solo l’icona. Il testo resta disponibile ai lettori di schermo |
| `tight` | Con `true` la spaziatura si riduce per adattarsi agli spazi stretti |
| `aria-label` | Etichetta per i lettori di schermo, fino a 120 caratteri |

:::ui.badge
{"text":"PHP 8.4","appearance":"outline","scheme":"on-surface","size":"1/2"}
:::

:::ui.badge
{"activity":"running"}
:::

Per inserire un badge in una riga di testo, usa il [badge in linea di Docara](/it/components/inline/badge/) `:badge[...]`.

## Tag ui.tag

Il tag contrassegna il contenuto con una parola. La variante `checkbox` funziona come un filtro che si attiva o disattiva con un clic.

```markdown
:::ui.tag
{"text":"Componenti","kind":"checkbox","count":"12"}
:::
```

Risultato:

:::ui.tag
{"text":"Componenti","kind":"checkbox","count":"12"}
:::

| Parametro | Valore |
| --- | --- |
| `text` | Testo dell’etichetta, fino a 80 caratteri |
| `kind` | `default` (predefinito) mostra un’etichetta semplice, `checkbox` un selettore |
| `status` | `info`, `success`, `warning` o `error` |
| `appearance` | `default`, `outline` o `ghost` |
| `size` | `1/3`, `1/2` (predefinito), `1`, `2` o `3` |
| `height` | `low`, `default`, `high` o `highest` |
| `inline` | Con `true` il tag appare nella stessa riga di un altro elemento |
| `count` | Numero che segue l’etichetta, ad esempio `12` o `99+` |
| `disabled` | Con `true` il tag è disabilitato |
| `aria-label` | Etichetta per i lettori di schermo |

:::ui.tag
{"text":"PHP 8.4","appearance":"outline"}
:::

Docara esclude i tag che si rimuovono con una crocetta o che aprono un menu. Sul sito statico manca il gestore per queste azioni.

## Descrizione comando ui.tooltip

Il suggerimento del Framework contiene un testo breve, una seconda riga e una scorciatoia da tastiera. Qui viene mostrato da solo, senza l’elemento sopra il quale appare normalmente.

```markdown
:::ui.tooltip
{"text":"Copia l’indirizzo","shortcut":"mod+c","arrow":"top-center"}
:::
```

Risultato:

:::ui.tooltip
{"text":"Copia l’indirizzo","shortcut":"mod+c","arrow":"top-center"}
:::

| Parametro | Valore |
| --- | --- |
| `text` | Testo principale, fino a 160 caratteri |
| `supporting-text` | Seconda riga, fino a 300 caratteri |
| `shortcut` | Scorciatoia da tastiera, ad esempio `mod+c` o `shift+/` |
| `appearance` | `dark` (predefinito) o `light` |
| `arrow` | Posizione della freccia: `none` (predefinito), `top-center`, `bottom-center`, `inline-start`, `inline-end`, `bottom-inline-start` o `bottom-inline-end` |

I suggerimenti di SIMAI Framework hanno una dimensione fissa. Aggiungendo `size` la compilazione si interrompe con `FRAMEWORK_PROP_UNKNOWN`.

:::ui.tooltip
{"text":"Bozza","supporting-text":"Questa pagina è visibile solo a te.","appearance":"light","arrow":"inline-start"}
:::

## Avatar ui.avatar

L’avatar rappresenta una persona o un’organizzazione con iniziali o un’icona e un indicatore nell’angolo.

```markdown
:::ui.avatar
{"heading":"Anna Smirnova","hue":"auto","status":"online"}
:::
```

Risultato:

:::ui.avatar
{"heading":"Anna Smirnova","hue":"auto","status":"online"}
:::

| Parametro | Valore |
| --- | --- |
| `heading` | Nome usato per ricavare le iniziali e l’etichetta per i lettori di schermo |
| `text` | Iniziali personalizzate, fino a 8 caratteri |
| `icon` | Icona da mostrare al posto delle iniziali, ad esempio per un bot o un servizio |
| `size` | `1/4`, `1/3`, `1/2`, `1` (predefinito), `2` o `3` |
| `shape` | `circle` (predefinito) per le persone, `square` per organizzazioni, progetti o gruppi |
| `hue` | Colore delle iniziali: `auto` lo ricava dal nome. In alternativa, specifica un colore come `red`, `teal` o `indigo` |
| `status` | Indicatore nell’angolo: `online`, `away`, `offline`, `company`, `verified` o `none` |
| `badge-count`, `badge-dot` | Contatore o punto sull’avatar |
| `line` | `1/2`, `1` o `2`: altezza di riga quando l’avatar è affiancato al testo |
| `aria-label` | Etichetta per i lettori di schermo |

:::ui.avatar
{"heading":"Team della documentazione","shape":"square","hue":"indigo","status":"verified"}
:::

## Barra di avanzamento ui.progress-bar

La barra di avanzamento indica la percentuale di lavoro completato o di capacità utilizzata, ad esempio su un disco.

```markdown
:::ui.progress-bar
{"value":40,"label":"Caricamento","text-position":"top"}
:::
```

Risultato:

:::ui.progress-bar
{"value":40,"label":"Caricamento","text-position":"top"}
:::

| Parametro | Valore |
| --- | --- |
| `value` | Percentuale completata, da 0 a 100 |
| `label` | Etichetta che descrive l’attività in corso |
| `value-text` | Valore testuale personalizzato per i lettori di schermo, ad esempio «3 file su 8» |
| `text-position` | Posizione della percentuale: `none` (predefinito), `top` sopra la barra, `inline-end` a fine riga |
| `status` | Colore: se omesso si usa il colore principale del tema. Altri valori sono `neutral`, `info`, `success`, `warning` ed `error` |
| `warning-at`, `error-at` | Soglie percentuali oltre le quali la barra indica un avviso o un errore |
| `indeterminate` | Mostra un segmento in movimento quando la quantità di lavoro rimanente è sconosciuta |
| `paused` | Indica che l’attività è sospesa |
| `meter` | Mostra la capacità utilizzata, ad esempio di una quota o di un disco |
| `inline` | Barra corta a fine riga, ad esempio in una cella di tabella. Usare insieme a `meter` |
| `size` | `1/3`, `1/2`, `1` (predefinito), `2` o `3` |
| `aria-label` | Etichetta per i lettori di schermo |

:::ui.progress-bar
{"value":83,"label":"Disco","meter":true,"warning-at":80,"error-at":95,"text-position":"top"}
:::

:::ui.progress-bar
{"label":"Preparazione","indeterminate":true}
:::

## Scheda con link ui.reference-link

La scheda con link evidenzia il rimando a un’altra pagina con un titolo, una breve nota e un’icona che ne indica il tipo.

```markdown
:::ui.reference-link
{"label":"Modello dei componenti","href":"/it/start/component-model/","text":"Inizio"}
:::
```

Risultato:

:::ui.reference-link
{"label":"Modello dei componenti","href":"/it/start/component-model/","text":"Inizio"}
:::

| Parametro | Valore |
| --- | --- |
| `label` | Titolo del link |
| `href` | Destinazione del link: indirizzo interno (`/…`, `./…`, `#…`) o esterno (`https://…`) |
| `text` | Breve nota accanto al titolo, ad esempio sezione, fonte o numero |
| `appearance` | `card` (predefinito) mostra una scheda, `inline` un link nel testo, `plain` un link su una riga separata |
| `icon` | Icona prima del titolo. Se omessa, la scheda mostra una freccia |
| `target` | `_self` (predefinito) o `_blank` per aprire in una nuova scheda |
| `state` | Segnala una pagina non raggiungibile: `missing` se è stata rimossa, `forbidden` se l’accesso è negato. Il link è inattivo |
| `disabled` | Disabilita il link |
| `size`, `line` | `1/2`, `1` o `2`: dimensione del campo o altezza della riga, ad esempio in una cella di tabella |
| `aria-label` | Etichetta per i lettori di schermo |

:::ui.reference-link
{"label":"Pagina precedente","state":"missing"}
:::

## Pulsante di copia ui.button-copy

Il pulsante copia un valore o il testo di un elemento, mostra per un istante un segno di spunta e comunica l’esito ai lettori di schermo.

```markdown
:::ui.button-copy
{"value":"composer require simai/docara","label":"Copia il comando"}
:::
```

Risultato:

:::ui.button-copy
{"value":"composer require simai/docara","label":"Copia il comando"}
:::

| Parametro | Valore |
| --- | --- |
| `value` | Testo da copiare |
| `target` | Alternativa a `value`: `#id` dell’elemento da cui leggere il testo o il valore di un campo. Ometti `value` quando specifichi questo parametro |
| `text` | Testo visibile. Se omesso, il pulsante mostra soltanto un’icona |
| `label` | Descrizione per i lettori di schermo, ad esempio «Copia il comando». Il valore predefinito è «Copia» |
| `size` | `1/3`, `1/2`, `1` (predefinito), `2` o `3` |
| `appearance` | `ghost` (predefinito), `outline`, `tonal` o `plain` per la sola icona senza sfondo |
| `icon`, `success-icon` | Icona prima del clic (`content_copy`) e dopo la copia (`check`) |
| `success-text`, `error-text` | Messaggi personalizzati di conferma e di errore |
| `duration` | Durata dell’indicazione dell’esito in millisecondi, 2000 per impostazione predefinita |

:::ui.button-copy
{"value":"https://docara.io/","text":"Copia il link","icon":"link","appearance":"tonal"}
:::

## Altri componenti

- Docara include anche `ui.input`, `ui.checkbox`, `ui.dropdown` e `ui.list-item` (solo testo, all’interno di `ui.dropdown`). Li usano i componenti personalizzati del sito, ad esempio il generatore del comando di installazione negli [esempi di estensioni](/it/examples/extensions/). Si possono richiamare direttamente in Markdown solo se il file di lock del sito lo consente.
- Le [schede di Docara](/it/components/blocks/tabs/) inseriscono nella pagina il componente Framework `sf-tabs`. La chiamata diretta a `ui.tabs` non è supportata. Anche `ui.dataview` non è ancora disponibile: usa una [tabella Markdown](/it/authoring/markdown/#tabelle).

Esegui `php vendor/bin/docara atlas --json` per elencare i componenti disponibili per il sito. Per i dettagli di un componente esegui `php vendor/bin/docara inspect smart ui.button --json`. Per la struttura interna e lo sviluppo di componenti personalizzati, vedi [Componenti Smart di Docara](/it/development/smart-components/).

## Errori

Una chiamata non valida interrompe la compilazione. Gli errori più frequenti sono:

| Codice | Causa |
| --- | --- |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | I parametri non sono in formato JSON valido |
| `FRAMEWORK_PROP_UNKNOWN` | Il componente non riconosce il parametro |
| `FRAMEWORK_PROP_ENUM_INVALID` | Il valore non rientra tra quelli ammessi |
| `FRAMEWORK_PROP_MANAGED` | Il parametro viene assegnato da Docara, ad esempio `id` |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | Il file di lock vieta questo valore per il sito statico |

Per le cause e le correzioni di tutti i codici vedi il [riferimento degli errori di pagina](/it/reference/errors/content/#componenti-e-parametri).
