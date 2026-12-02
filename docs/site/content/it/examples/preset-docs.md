---
description: "Scopri come si presenta una pagina di documentazione Docara e come selezionare il layout con menu e indice in page.json."
---

# Pagina di documentazione

Il layout `docs` mostra l’intestazione, il menu a sinistra e l’indice a destra. È il layout predefinito delle pagine del sito.

::::example {src="/it/demonstrator-results/preset-docs/" label="Risultato"}
### page.json

:::code {src="../demonstrator-results/preset-docs.page.json" lang=json highlight="5"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/preset-docs.md" lang=markdown}
:::
::::

## Come funziona

1. `"preset": "docs"` seleziona il layout completo, che determina quali regioni mostrare e dove collocarle.
2. Puoi omettere la proprietà per usare il valore predefinito `docs`. Qui è esplicita per mostrare dove si sceglie il layout.
3. Il resto della pagina è normale Markdown.

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `preset` | Layout: `docs` per la documentazione, `landing` per una pagina di presentazione |

## Vedi anche

- [Pagina di presentazione di un prodotto](../preset-landing/)
- [Intestazione, menu e indice](../regions-composed/)
