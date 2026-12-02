---
description: "Nascondi menu e indice in un documento lungo per dare al testo tutta la larghezza disponibile."
---

# Una pagina senza colonne laterali

Per documenti lunghi come condizioni d’uso, informative o contratti, puoi nascondere le colonne laterali. In questo esempio la pagina disattiva menu e indice per lasciare più spazio al testo.

::::example {src="/it/demonstrator-results/regions-disabled/" label="Risultato"}
### page.json

:::code {src="../demonstrator-results/regions-disabled.page.json" lang=json highlight="6-9"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/regions-disabled.md" lang=markdown}
:::
::::

## Come funziona

1. Con `"enabled": false` la regione scompare. Docara recupera lo spazio che occupava.
2. `container.max` stabilisce la larghezza del testo su una scala di SIMAI Framework da 1 a 8. Qui il valore 7 produce una colonna ampia.
3. L’intestazione rimane visibile con il nome del sito, la ricerca e le impostazioni.

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `sidebar.enabled` | Menu di sinistra |
| `outline.enabled` | Indice di destra |
| `container.max` | Larghezza del testo, da 1 (colonna stretta) a 8 (tutta la larghezza dello schermo) |

## Vedi anche

- [Intestazione, menu e indice](../regions-composed/)
- [Impostazioni comuni alla sezione ed eccezioni per pagina](../inheritance/)
- [Regioni del layout](/it/settings/layout-and-regions/)
