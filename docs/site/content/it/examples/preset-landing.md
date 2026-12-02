---
description: "Crea una pagina di presentazione con il layout landing, una sezione iniziale, schede e un invito all’azione."
---

# Pagina di presentazione di un prodotto

La pagina di presentazione lascia spazio a un’ampia sezione iniziale, alle schede dei vantaggi e a un invito all’azione. Qui il menu della documentazione e l’indice sono nascosti. Docara genera anche questa pagina a partire da Markdown.

::::example {src="/it/demonstrator-results/preset-landing/" label="Risultato"}
### page.json

:::code {src="../demonstrator-results/preset-landing.page.json" lang=json highlight="5"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown}
:::
::::

## Come funziona

1. `"preset": "landing"` nasconde il menu e l’indice e lascia alla pagina tutta la larghezza disponibile.
2. `:::hero` crea la sezione iniziale con titolo, breve descrizione e pulsante principale.
3. `:::features` trasforma un elenco in schede e `:::cta` presenta un link come pulsante.
4. In questo esempio la ricerca è disattivata perché non serve alla pagina di presentazione.

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown lines="5-12"}
:::

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `preset` | Layout della pagina: `landing` o `docs` |
| `layout.container.max` | Larghezza del contenuto, da 1 a 8 |
| `search.enabled` | Ricerca nell’intestazione |
| `search.indexed` | Inclusione della pagina nei risultati di ricerca |

## Vedi anche

- [La sezione iniziale](/it/components/layout/hero/)
- [Blocchi per le landing page](/it/components/layout/landing-blocks/)
- [Pagina di documentazione](../preset-docs/)
