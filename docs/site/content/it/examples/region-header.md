---
description: "Aggiungi il pulsante principale accanto al logo con una sezione in page.json, senza scrivere HTML."
---

# Un pulsante nell’intestazione

Accanto al logo compare il pulsante per l’azione principale del sito, ad esempio «Ottieni una chiave», «Inizia» o «Scarica». Basta aggiungere una sezione a `page.json`.

::::example {src="/it/demonstrator-results/region-header/" label="Risultato"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="12-29"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::

Apri il controllo per verificare il layout responsive sopra l’esempio e cambia la larghezza. Su uno schermo ampio il pulsante si trova a destra, prima della ricerca. Sul telefono compare nel menu a scomparsa, insieme alle sezioni del sito.

## Come funziona

1. L’intestazione è divisa in sezioni. La prima, `docara.header`, contiene gli elementi standard di Docara: nome del sito, sezioni, ricerca e impostazioni.
2. La seconda aggiunge il pulsante `ui.button` di SIMAI Framework. Docara colloca gli elementi aggiunti all’intestazione sul lato destro, prima della ricerca.
3. Durante la build Docara controlla i parametri del pulsante. Se il nome di un parametro contiene un refuso, la build si ferma e segnala l’errore.

:::code {src="../demonstrator-results/region-header.page.json" lang=json lines="10-31" highlight="3-20" dedent=true}
:::

Il nome «Acme Pay» e le sezioni dell’intestazione provengono dal file `section.json` comune agli esempi. Per questo non compaiono in `page.json`. In un sito di norma si configurano una sola volta in `docara.json`.

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `text` | Testo del pulsante |
| `preset` | Stile del pulsante: `primary` per l’azione principale, `secondary` per quella secondaria |
| `aria-label` | Nome letto dal lettore di schermo quando il testo del pulsante da solo non basta |
| Ordine delle sezioni | Ordine degli elementi nell’intestazione |

Per mostrare il pulsante in tutte le pagine di una sezione, sposta `layout` da `page.json` al file `section.json` di quella sezione.

## Vedi anche

- [Regioni del layout](/it/settings/layout-and-regions/)
- [Componenti di SIMAI Framework](/it/components/simai-framework/smart-ui/)
