---
description: "Inserisci un frammento di un file del progetto selezionando righe, una sezione con nome o due marcatori. La pagina mostra il codice del file originale."
---

# Codice da file

Questo blocco inserisce una parte di un file del progetto senza copiarne il codice in Markdown. Docara legge il file durante la compilazione: il codice pubblicato corrisponde così al sorgente.

## Esempio

:::example {label="Codice da file"}
```markdown
:::code {src="../../../../snippets/install.it.php" lines="1-8"}
:::
```
:::

## Sintassi

```markdown
:::code {src="../../../../snippets/install.it.php" lines="1-8"}
:::
```

- Lascia vuoto il blocco. Il codice proviene dal file indicato in `src`. Il percorso è relativo alla cartella della pagina e deve rimanere all’interno del progetto.
- La lingua e la didascalia derivano dal nome del file. Puoi specificarle con `lang` e `title`.
- Seleziona il frammento in un solo modo: con `lines`, con `region` o con la coppia `start_after` e `end_before`. Combinando più metodi ottieni l’errore `MARKDOWN_CODE_OPTIONS_CONFLICT`.
- `highlight`, `numbers`, `focus` e `layout` funzionano come in un [normale blocco di codice](../code/).

## Varianti

### Righe del file

Con `lines` puoi indicare una riga, ad esempio `4`, o un intervallo come `4-12`. La numerazione parte da 1. Se l’ultima riga specificata supera la lunghezza del file, il frammento arriva fino alla fine del file.

### Sezione del file

Delimita la sezione con commenti nella lingua del file, ad esempio `// #region build` e `// #endregion build`. Sono validi anche `# region build` e `<!-- #region build -->`. Le righe dei marcatori non compaiono nella pagina.

:::example {label="Sezione build con i numeri di riga del file"}
```markdown
:::code {src="../../../../snippets/site-builder.php" region=build dedent=true numbers highlight=3}
:::
```
:::

Con `numbers` il frammento mantiene i numeri di riga del file. Con `highlight` la numerazione parte invece dall’inizio del frammento. `dedent=true` elimina il rientro comune alle righe mostrate.

### Tra due marcatori di riga

Se il file non contiene sezioni con nome, individua il frammento con il testo delle righe adiacenti. Le righe che contengono `start_after` e `end_before` vengono escluse.

:::example {label="Tra due righe-di marcatura"}
```markdown
:::code {src="../../../../snippets/site-builder.php" start_after="#region read" end_before="#endregion read"}
:::
```
:::

## Stati

### Verifica durante la compilazione

La compilazione controlla il file e si interrompe se:

- il percorso è assoluto o esce dalla cartella radice del progetto;
- il file non esiste oppure è una cartella o un collegamento simbolico;
- il file supera 1 MiB o non è codificato in UTF-8;
- l’intervallo `lines` non è valido, l’ultima riga precede la prima o l’inizio supera l’ultima riga del file;
- la sezione `region` o i marcatori `start_after` ed `end_before` non si trovano nel file.

Per i codici di errore e le relative correzioni vedi [Codice da file](/it/reference/errors/content/#codice-da-un-file) nel riferimento degli errori.

## Accessibilità

- Il blocco si presenta come un normale blocco di codice e offre gli stessi pulsanti di copia e ritorno a capo e gli stessi indicatori di modifica.
- Per impostazione predefinita, la didascalia è il nome del file. Se mostri solo un frammento, puoi chiarirlo nel titolo, ad esempio `title="install.php, installazione"`.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `src` (obbligatorio) | stringa | — | Percorso del file del progetto da cui leggere il codice. |
| `lang` | stringa | `text` | Linguaggio per l’evidenziazione della sintassi. |
| `lines` | stringa | — | Intervallo di righe del file, ad esempio `10-24`. |
| `title` | stringa | — | Didascalia sopra il codice. Se omessa, viene mostrato il nome del file. |
| `highlight` | stringa | — | Righe da evidenziare: numeri e intervalli separati da virgole. |
| `numbers` | stringa | `false` | Mostra i numeri di riga. Accetta `true` o il numero della prima riga. |
| `focus` | stringa | — | Righe da mettere a fuoco. Le altre vengono attenuate. |
| `layout` | `default`, `terminal` | `default` | `terminal` presenta il blocco come una finestra di terminale. |
| `region` | stringa | — | Nome della sezione delimitata dai commenti `#region` e `#endregion` nel file. |
| `start_after` | stringa | — | Marcatore iniziale. Il codice comincia dalla riga successiva. |
| `end_before` | stringa | — | Marcatore finale. Il codice termina alla riga precedente. |
| `dedent` | `true`, `false` | `false` | Elimina il rientro comune alle righe del frammento. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Codice](../code/)
- [Esempio interattivo](../../blocks/example/) con un esempio condiviso nel progetto
- [File del progetto](/it/start/project-files/)
