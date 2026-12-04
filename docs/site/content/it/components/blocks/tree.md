---
description: "Visualizza la struttura delle cartelle e dei file del progetto con livelli annidati e cartelle richiudibili."
---

# Albero dei file

L’albero mostra file e cartelle con i relativi livelli di annidamento. Usalo per indicare dove si trova un file e quali elementi gli sono accanto.

## Esempio

:::example {label="Albero dei file"}
```markdown
:::tree
- content
  - it
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
:::

## Sintassi

```markdown
:::tree
- cartella
  - file annidato
- file
:::
```

- Inserisci un solo elenco Markdown non numerato. Usa due spazi di rientro per ogni livello.
- Una voce con un sottoelenco diventa una cartella. Una voce senza figli diventa un file. Puoi usare il codice in linea per un nome, ad esempio `` `index.md` ``.

Il blocco utilizza il componente albero di SIMAI Framework (`sf-tree`).

## Varianti

### Chiusura delle cartelle

Per impostazione predefinita le cartelle si possono chiudere. `interactive=false` produce un elenco annidato statico con tutte le cartelle aperte. Un’icona distingue cartelle e file e ogni livello inizia sotto il nome dell’elemento padre.

:::example {label="Albero statico"}
```markdown
:::tree {interactive=false}
- content
  - index.md
- docara.json
:::
```
:::

## Stati

### Cartelle aperte

Al caricamento sono aperte tutte le cartelle, così l’intera struttura rimane visibile anche senza script. Una cartella chiusa mostra l’icona corrispondente.

## Accessibilità

- Nell’albero con ruolo `tree`, Tab sposta il focus sul componente. Le frecce su e giù passano tra le righe, destra apre una cartella e sinistra la chiude. Home e Fine raggiungono la prima e l’ultima riga.
- Puoi chiudere una cartella anche facendo clic sulla sua icona.
- L’albero statico è un elenco annidato: non riceve il focus e i lettori di schermo annunciano i livelli dell’elenco.
- Usa l’albero per spiegare una struttura. Per navigare tra le pagine del sito usa il menu laterale.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `interactive` | `true`, `false` | `true` | Consente di aprire e chiudere le cartelle con il mouse o la tastiera. Con `false` l’albero rimane aperto. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [File del progetto](/it/start/project-files/) per la struttura di un progetto Docara
- [Elenchi e citazioni](/it/authoring/markdown/#elenchi-e-citazioni)
- [Codice](../../code-and-data/code/)
