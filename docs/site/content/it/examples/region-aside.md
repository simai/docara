---
description: "Inserisci un avviso di SIMAI Framework sotto l’indice a destra, nella seconda sezione della regione outline."
---

# Una nota accanto all’indice

Sotto l’indice a destra compare un avviso che rimane visibile mentre si scorre la pagina. Puoi usarlo per ricordare una regola importante.

::::example {src="/it/demonstrator-results/region-aside/" label="Risultato"}
### page.json

:::code {src="../demonstrator-results/region-aside.page.json" lang=json highlight="11-32"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/region-aside.md" lang=markdown}
:::
::::

Apri il controllo del layout responsive sopra l’esempio e scegli il formato telefono. La colonna destra scompare insieme alla nota. Inserisci nel testo della pagina gli avvisi che tutti devono poter leggere.

## Come funziona

1. La regione `outline` occupa la colonna di destra. La sua prima sezione, `docara.outline`, crea l’indice a partire dai titoli della pagina.
2. La seconda contiene l’avviso `ui.alert` di SIMAI Framework. Docara ne verifica i parametri durante la build.
3. L’avviso segue il tema del sito e passa ai colori scuri quando si attiva il tema scuro.

:::code {src="../demonstrator-results/region-aside.page.json" lang=json lines="16-30" highlight="5-13" dedent=true}
:::

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `type` | Funzione dell’avviso: `info`, `success`, `warning`, `danger` o `clear` |
| `variant` | Aspetto: `default` con sfondo pieno, `flat` piatto, `outlined` con bordo |
| `title` | Titolo, fino a 160 caratteri |
| `supporting-text` | Testo, fino a 500 caratteri |
| `closable` | Consente di chiudere l’avviso |
| `aria-label` | Nome dell’avviso letto dal lettore di schermo |

## Vedi anche

- [Un suggerimento sotto il menu](../region-sidebar/)
- [Un avviso nel testo della pagina](../smart-alert/)
- [Componenti di SIMAI Framework](/it/components/simai-framework/smart-ui/)
