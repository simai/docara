---
description: "Blocchi di codice in Docara: linguaggio e nome del file, evidenziazione della sintassi, numerazione, modifiche, messa a fuoco, terminale, copia e ritorno a capo."
---

# Codice

Docara visualizza come blocco di codice qualsiasi frammento racchiuso tra tre accenti gravi: HTML, PHP, JSON, un comando, una configurazione o testo semplice. Il codice non viene eseguito. Il blocco conserva spazi e interruzioni di riga, evidenzia la sintassi e permette di copiare il contenuto.

## Esempio

:::example {label="Blocco di codice"}
````markdown
```php {title="config/app.php"}
return [
    'name' => 'Docara',
];
```
````
:::

## Sintassi

~~~markdown
```php {title="install.php" highlight=2 numbers}
<?php
echo 'Completato';
```
~~~

- Indica il linguaggio subito dopo gli accenti gravi di apertura. Il nome appare nell’intestazione e determina l’evidenziazione. Se ometti il linguaggio, compare l’etichetta generica `Code`.
- Inserisci i parametri tra parentesi graffe dopo il linguaggio, in qualsiasi ordine. Un parametro senza valore, ad esempio `numbers`, attiva l’opzione.
- Le righe del blocco sono numerate a partire da 1. Un numero superiore alla lunghezza del blocco o un intervallo invertito interrompe la compilazione con `MARKDOWN_CODE_RANGE_INVALID`.

La sintassi segue convenzioni diffuse. Come in MkDocs Material, i parametri seguono il linguaggio, qui racchiusi tra parentesi graffe. Come in VitePress, il commento `[!code ++]` contrassegna una modifica. La forma breve `` ```js{1,4-6} `` evidenzia le righe indicate.

Il blocco usa il componente di evidenziazione di SIMAI Framework (`sf-highlight`).

## Varianti

### Evidenziazione e numeri di riga

`highlight` evidenzia le righe, `numbers` le numera. Per riprendere la numerazione del file, indica ad esempio `numbers=42`.

:::example {label="Righe evidenziate e numerate"}
````markdown
```php {highlight="2-3" numbers}
$site = new Site('docs');
$site->theme('light');
$site->build();
echo 'Completato';
```
````
:::

### Modifiche al codice

Per indicare righe aggiunte o eliminate, inserisci un commento alla fine della riga con la sintassi del linguaggio, ad esempio `// [!code ++]`, `# [!code --]` o `<!-- [!code ++] -->`. Docara rimuove il marcatore dal codice visualizzato.

| Etichetta | Significato |
| --- | --- |
| `[!code ++]` | Riga aggiunta |
| `[!code --]` | Riga rimossa |
| `[!code focus]` | Riga in primo piano |
| `[!code highlight]` | Riga evidenziata |

:::example {label="Righe aggiunte e rimosse"}
````markdown
```js
const site = createSite();
site.build(); // [!code --]
await site.build(); // [!code ++]
```
````
:::

Per mostrare il marcatore come testo, raddoppia il punto esclamativo: `[!!code ++]` diventa `[!code ++]`. Nei blocchi `markdown` i marcatori restano invariati per poter mostrare esempi di sintassi.

### Messa a fuoco

`focus` mette in primo piano le righe specificate e attenua le altre. Porta il puntatore sul blocco o raggiungilo con la tastiera per vedere nuovamente tutte le righe.

:::example {label="Una sola riga in primo piano"}
````markdown
```js {focus=2}
const site = createSite();
site.theme('dark');
site.build();
```
````
:::

### Terminale

`layout=terminal` riproduce una finestra di terminale. Una riga che inizia con `$ ` è un comando: il prompt `$` appare separatamente e non viene copiato. Le altre righe sono l’output.

:::example {label="Comandi e output nel terminale"}
````markdown
```bash {layout=terminal}
$ composer require simai/docara
Using version ^3.9 for simai/docara
$ php vendor/bin/docara build
Built 12 page(s) into build_local.
```
````
:::

## Stati

### A capo nelle righe lunghe

Per impostazione predefinita le righe lunghe scorrono all’interno del blocco senza allargare la pagina. Il pulsante per andare a capo modifica soltanto la visualizzazione: testo, rientri e copia restano invariati. Il browser ricorda la scelta e la applica a tutti i blocchi di codice della pagina.

Puoi disattivare il pulsante per sito, sezione o pagina con `code.wrap`:

```json
{
  "code": {
    "wrap": false
  }
}
```

### Copia

Il pulsante «Copia» copia il codice riutilizzabile:

- senza numeri di riga, segni «+» e «−» o marcatori `[!code …]`;
- senza le righe eliminate: viene copiato il codice aggiornato;
- nel terminale, soltanto i comandi senza prompt `$` né output.

## Accessibilità

- I pulsanti per copiare e andare a capo si raggiungono con Tab e mostrano un contorno quando ricevono il focus da tastiera.
- Le righe aggiunte hanno un segno «+» e uno sfondo verde, quelle rimosse un segno «−» e uno sfondo rosso. I lettori di schermo annunciano «aggiunta» o «rimossa» prima della riga. Puoi personalizzare questi termini in `lang.json` con `code.added` e `code.removed`.
- Evita password, token e altri segreti negli esempi. Se il codice deve essere eseguito, descrivi l’ambiente richiesto e il risultato atteso.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `title` | stringa | — | Didascalia sopra il codice, ad esempio il nome del file. Se omessa, appare il linguaggio. |
| `highlight` | stringa | — | Numeri e intervalli delle righe da evidenziare, separati da virgole, ad esempio `1,4-6`. |
| `numbers` | stringa | `false` | Mostra i numeri di riga. Accetta `true` o il numero della prima riga. |
| `focus` | stringa | — | Righe in primo piano. La sintassi è la stessa di `highlight`; le altre righe vengono attenuate. |
| `layout` | `default`, `terminal` | `default` | `terminal` mostra una finestra di terminale con il prompt `$` prima dei comandi. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Codice da file](../code-from-file/) per inserire un frammento del progetto con gli stessi parametri
- [Codice in Markdown](/it/authoring/markdown/#codice)
- [Esempio interattivo](../../blocks/example/)
