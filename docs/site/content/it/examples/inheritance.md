---
description: "Definisci in section.json le impostazioni comuni a una sezione e modifica una singola impostazione per una pagina."
---

# Impostazioni comuni alla sezione ed eccezioni per pagina

La sezione «Riferimento API» usa una colonna stretta senza indice. Una pagina contiene una tabella larga e richiede più spazio. Basta aumentare la larghezza della colonna per quella pagina, che eredita tutte le altre impostazioni dalla sezione.

::::example {src="/it/demonstrator-results/inheritance/page/" label="Risultato"}
### Il file section.json della sezione

:::code {src="../demonstrator-results/inheritance/section.json" lang=json highlight="4-10"}
:::

### Il file page.json della pagina

:::code {src="../demonstrator-results/inheritance/page.page.json" lang=json highlight="5-7"}
:::

### Markdown della pagina

:::code {src="../demonstrator-results/inheritance/page.md" lang=markdown}
:::
::::

## Come funziona

1. Il file `section.json` si trova nella directory della sezione. Le sue impostazioni si applicano alle pagine di quella directory e delle sottodirectory.
2. La sezione restringe la colonna (`container.max: 4`) e nasconde l’indice e i link «Precedente» e «Successiva».
3. Il file `page.json` associato al nome della pagina modifica soltanto la larghezza. L’indice e i link di navigazione rimangono nascosti per effetto delle impostazioni ereditate.

Docara legge prima il file `docara.json` del sito, poi i file `section.json` dalla sezione più esterna a quella più interna e infine il file `page.json` della pagina. Ogni livello sovrascrive soltanto i campi che contiene.

## Cosa puoi modificare

| Parametro | Effetto |
|---|---|
| `layout.container.max` | Larghezza della colonna di testo, da 1 a 8 |
| `reading.toc` | Indice della pagina |
| `reading.previous_next` | Link alle pagine adiacenti in fondo alla pagina |
| `reading.breadcrumbs` | Percorso di navigazione sopra il titolo |

## Vedi anche

- [Configurare il sito su tre livelli](../composition-inheritance/)
- [Sito, sezione e pagina](/it/settings/levels-and-inheritance/)
