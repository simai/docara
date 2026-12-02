---
description: "Scopri come combinare le impostazioni di sito, sezione e pagina e come sostituire una configurazione ereditata."
---

# Configurare il sito su tre livelli

I livelli superiori definiscono il nome del sito e il tema. La sezione «Pagamenti» aggiunge un blocco sotto il menu e nasconde l’indice. Una sua pagina riattiva l’indice, vi affianca una nota e mostra il piè di pagina.

::::example {src="/it/demonstrator-results/composition-inheritance/page/" label="Risultato"}
### Il file section.json della sezione

:::code {src="../demonstrator-results/composition-inheritance/section.json" lang=json highlight="8-21"}
:::

### Il file page.json della pagina

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json highlight="7-9,22-23"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/composition-inheritance/page.md" lang=markdown}
:::
::::

## Come funziona

1. **Livelli superiori.** Il file `docara.json` del sito definisce il tema. Il file `section.json` comune alle demo imposta il nome «Acme Pay» e le sezioni dell’intestazione. La sezione «Pagamenti» e la pagina ereditano questi valori senza doverli ripetere.
2. **Sezione.** Il file `section.json` aggiunge un blocco sotto il menu e disattiva l’indice (`"outline": {"enabled": false}`) per tutte le pagine della sezione.
3. **Pagina.** Con `"$reset": true` nella regione `outline`, la pagina scarta la configurazione ereditata e ridefinisce la colonna destra con un indice e una nota. Attiva il piè di pagina soltanto per sé.

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json lines="5-21" highlight="3-5" dedent=true}
:::

Senza `$reset`, i campi della pagina si combinerebbero con quelli della sezione. Con l’azzeramento, puoi leggere l’intera configurazione della regione in `page.json`.

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `$reset` | Scarta l’impostazione ereditata e consente di ridefinirla |
| `enabled` | Mostra o nasconde la regione |
| `sections` | Contenuto della regione in ordine dall’alto verso il basso |

## Vedi anche

- [Impostazioni comuni alla sezione ed eccezioni per pagina](../inheritance/)
- [Il piè di pagina](../region-footer/)
- [Sito, sezione e pagina](/it/settings/levels-and-inheritance/)
