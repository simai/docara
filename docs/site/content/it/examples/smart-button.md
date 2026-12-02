---
description: "Aggiungi al testo un pulsante di SIMAI Framework specificandone etichetta e aspetto con ui.button direttamente in Markdown."
---

# Un pulsante nel testo della pagina

Per inserire nel testo un pulsante di SIMAI Framework bastano tre righe di Markdown.

::::example {src="/it/demonstrator-results/smart-button/" label="Risultato"}
### Markdown della pagina

:::code {src="../demonstrator-results/smart-button.md" lang=markdown highlight="10-12"}
:::
::::

## Come funziona

1. `:::ui.button` richiama il pulsante di SIMAI Framework.
2. `text` ne definisce l’etichetta e `preset` seleziona lo stile predefinito da cui provengono gli altri parametri.
3. Per impostazione predefinita questo pulsante non apre alcuna destinazione. Per passare a un’altra pagina, usa il [link in forma di pulsante di Docara](/it/components/inline/button/).

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `text` | Etichetta del pulsante, fino a 120 caratteri |
| `preset` | Stile predefinito: `primary`, `secondary`, `outline`, `link` o le corrispondenti varianti `_on_surface` |
| `size` | Dimensione: `1/3`, `1/2`, `1`, `2` o `3` |
| `disabled` | Impedisce di attivare il pulsante |
| `aria-label` | Nome del pulsante letto dal lettore di schermo |

## Vedi anche

- [Un pulsante nell’intestazione](../region-header/)
- [Un avviso nel testo della pagina](../smart-alert/)
- [Componenti di SIMAI Framework](/it/components/simai-framework/smart-ui/)
