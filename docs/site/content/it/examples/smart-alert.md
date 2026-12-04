---
description: "Inserisci un avviso di SIMAI Framework nel testo chiamando ui.alert con i suoi parametri direttamente in Markdown."
---

# Un avviso nel testo della pagina

L’avviso mette in evidenza un messaggio nel testo. In questo esempio informa il lettore che in modalità di prova non viene addebitato denaro. Puoi configurarlo direttamente in Markdown.

::::example {src="/it/demonstrator-results/smart-alert/" label="Risultato"}
### Markdown della pagina

:::code {src="../demonstrator-results/smart-alert.md" lang=markdown highlight="10-12"}
:::
::::

## Come funziona

1. `:::ui.alert` richiama il componente avviso di SIMAI Framework.
2. La riga successiva contiene i parametri in JSON. Docara li verifica durante la build e la interrompe se trova un parametro sconosciuto o un valore non valido.
3. L’avviso usa il tema del sito.

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `type` | Funzione dell’avviso: `info`, `success`, `warning`, `danger` o `clear` |
| `variant` | Aspetto: `default`, `flat` o `outlined` |
| `title` | Titolo, fino a 160 caratteri |
| `supporting-text` | Testo, fino a 500 caratteri |
| `closable` | Consente di chiudere l’avviso |
| `aria-label` | Nome dell’avviso letto dal lettore di schermo |

Per una semplice nota senza SIMAI Framework, usa il [blocco avviso](/it/components/blocks/alert/).

## Vedi anche

- [Una nota accanto all’indice](../region-aside/)
- [Un pulsante nel testo della pagina](../smart-button/)
- [Componenti di SIMAI Framework](/it/components/simai-framework/smart-ui/)
