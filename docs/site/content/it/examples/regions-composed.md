---
description: "Componi una pagina di documentazione con intestazione, menu a sinistra e indice a destra usando tre regioni in page.json e il testo in Markdown."
---

# Intestazione, menu e indice

Una pagina di documentazione tipica comprende intestazione, menu a sinistra, testo e indice a destra. Scrivi il testo in Markdown e richiama gli altri elementi per nome in `page.json`.

::::example {src="/it/demonstrator-results/regions-composed/" label="Risultato"}
### page.json

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json highlight="7-18"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/regions-composed.md" lang=markdown}
:::
::::

Apri il controllo del layout responsive sopra l’esempio e scegli il formato telefono. Il pulsante a sinistra nell’intestazione permette di aprire il menu e le sezioni del sito. La colonna destra con l’indice scompare.

## Come funziona

1. La pagina è divisa in regioni. `header` contiene l’intestazione, `sidebar` il menu a sinistra e `outline` la colonna di destra. Il testo Markdown va sempre nella regione principale.
2. Ogni regione ospita una sezione di Docara. `docara.header` mostra nome del sito, ricerca e impostazioni, `docara.navigation` il menu del sito e `docara.outline` l’indice della pagina.
3. Docara genera l’indice dai titoli `##` e `###` della pagina e il menu dalla struttura delle directory del sito.

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json lines="5-20" highlight="3,7,11" dedent=true}
:::

Docara attiva automaticamente queste tre regioni anche se ometti la configurazione mostrata. Dichiarale esplicitamente per modificarne il contenuto, come nell’esempio [Un suggerimento sotto il menu](../region-sidebar/).

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `enabled` | Mostra (`true`) o nasconde (`false`) la regione |
| `sections` | Fino a otto sezioni, nell’ordine in cui compaiono dall’alto verso il basso |
| `id` | Nome in caratteri latini che distingue una sezione dalle altre nella stessa regione |
| `section` | Sezione Docara da usare: `docara.header`, `docara.navigation`, `docara.outline` oppure `docara.shell` per i blocchi personalizzati |

## Vedi anche

- [Regioni del layout](/it/settings/layout-and-regions/)
- [Un menu con un suggerimento](../region-sidebar/)
- [Una pagina senza colonne laterali](../regions-disabled/)
