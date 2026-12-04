---
description: "Componi una pagina con un modello di SIMAI Framework e scegli l’intestazione con un parametro prima di generare l’HTML."
---

# Scegliere l’intestazione di una pagina da un modello

Il modello definisce le parti della pagina. Un parametro permette di scegliere l’intestazione compatta o estesa. Le due pagine seguenti usano gli stessi file di modello e differiscono solo nel valore del parametro.

Questa funzionalità avanzata è pensata per chi genera pagine via codice. Le comuni pagine di documentazione possono farne a meno.

## Intestazione compatta

::::example {src="/it/demonstrator-recipes/compact/" label="Risultato"}
### inputs-compact.it.json

:::code {src="../../../composition/inputs-compact.it.json" lang=json highlight="5-7"}
:::

### header-compact.it.json

:::code {src="../../../composition/header-compact.it.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## Intestazione estesa

::::example {src="/it/demonstrator-recipes/expanded/" label="Risultato"}
### inputs-expanded.it.json

:::code {src="../../../composition/inputs-expanded.it.json" lang=json highlight="5-7"}
:::

### header-expanded.it.json

:::code {src="../../../composition/header-expanded.it.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## Come funziona

1. Il file `recipe.json` definisce il modello. Il valore di `headerMode` seleziona il frammento dell’intestazione e `body` fornisce il testo della parte principale.
2. Il file dei valori imposta `headerMode` su `compact` oppure `expanded`. Le due pagine condividono le altre impostazioni.
3. Le intestazioni sono file separati. Quella compatta contiene solo il titolo. Quella estesa mostra la sezione e la versione dell’API sopra il titolo e, sotto, riepiloga la richiesta, la scadenza e l’evento atteso.
4. Il campo `composition_recipe` all’inizio del Markdown indica a Docara i file da usare. SIMAI Framework compone la pagina durante la build del sito. Il browser riceve la pagina già pronta.

:::code {src="../demonstrator-recipes/compact.md" lang=markdown highlight=4}
:::

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `headerMode` | Variante dell’intestazione: `compact` o `expanded` |
| `composition_recipe` | Insieme di file del modello usati per comporre la pagina |

## Vedi anche

- [Intestazione, menu e indice](../regions-composed/)
- [Pagina di documentazione](../preset-docs/)
