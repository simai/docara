---
description: "Aggiungi un piè di pagina con testo e link usando la regione footer in page.json, senza scrivere HTML."
---

# Il piè di pagina

In fondo alla pagina compaiono una breve nota sull’azienda e un link. Il piè di pagina è disattivato per impostazione predefinita e si può attivare per la singola pagina.

::::example {src="/it/demonstrator-results/region-footer/" label="Risultato"}
### page.json

:::code {src="../demonstrator-results/region-footer.page.json" lang=json highlight="7-30"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/region-footer.md" lang=markdown}
:::
::::

Scorri fino in fondo alla pagina nell’anteprima per vedere il piè di pagina.

## Come funziona

1. La regione `footer` è disattivata per tutte le pagine. Imposta `"enabled": true` per attivarla.
2. Il piè di pagina contiene una sezione `docara.shell` con due elementi: un paragrafo e un link.
3. Docara aggiunge il bordo superiore e la spaziatura, allineando il testo alle voci di menu. Non serve CSS aggiuntivo.

:::code {src="../demonstrator-results/region-footer.page.json" lang=json lines="7-30" highlight="2,7" dedent=true}
:::

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `enabled` | Mostra o nasconde il piè di pagina |
| `tag` | Tipo di elemento: `p`, `a`, `span` o `div` |
| `text` | Testo dell’elemento, fino a 500 caratteri |
| `href` | Destinazione del link: un percorso del sito o un’`#ancora` |
| `utilities` | Classi di SIMAI Framework per spaziatura, sfondo e posizionamento |

Per usare il piè di pagina in tutto il sito, sposta `layout` in `docara.json`.

## Vedi anche

- [Un suggerimento sotto il menu](../region-sidebar/)
- [Configurare il sito su tre livelli](../composition-inheritance/)
- [Regioni del layout](/it/settings/layout-and-regions/)
