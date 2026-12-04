---
description: "Aggiungi sotto il menu laterale un suggerimento con un link usando una seconda sezione nella regione sidebar di page.json."
---

# Un suggerimento sotto il menu

Sotto il menu di sinistra compare un breve suggerimento con un link alla pagina pertinente. Aiuta a orientarsi anche chi arriva da una ricerca.

::::example {src="/it/demonstrator-results/region-sidebar/" label="Risultato"}
### page.json

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json highlight="11-29"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/region-sidebar.md" lang=markdown}
:::
::::

Apri il controllo del layout responsive sopra l’esempio e scegli il formato telefono. Per vedere il menu e il suggerimento, apri il pulsante nell’intestazione.

## Come funziona

1. La regione `sidebar` contiene due sezioni. La prima, `docara.navigation`, è il menu del sito.
2. La seconda, `docara.shell`, accoglie i blocchi personalizzati. Qui contiene un paragrafo `p` e un link `a`.
3. Si configurano i campi di ciascun elemento. Docara genera il markup e impedisce di inserire script o indirizzi esterni.

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json lines="11-29" highlight="10,16" dedent=true}
:::

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `tag` | Tipo di elemento: `p` per un paragrafo, `a` per un link, oppure `span` o `div` |
| `text` | Testo dell’elemento, fino a 500 caratteri |
| `href` | Destinazione del link: un percorso del sito o un’`#ancora` |
| `aria_label` | Nome del link letto dal lettore di schermo |
| `utilities` | Fino a 16 classi di SIMAI Framework per spaziatura e sfondo |

Per mostrare il suggerimento in tutte le pagine della sezione, sposta `layout` nel relativo `section.json`.

## Vedi anche

- [Intestazione, menu e indice](../regions-composed/)
- [Una nota accanto all’indice](../region-aside/)
- [Regioni del layout](/it/settings/layout-and-regions/)
