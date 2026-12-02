---
description: "Indica tasti e scorciatoie da tastiera nelle istruzioni in modo che si distinguano dal testo e dal codice."
---

# Tasti e scorciatoie

Il componente distingue i tasti da premere dal testo di un’istruzione e dai frammenti di codice.

## Esempio

:::example {label="Tasto"}
```markdown
Premi :kbd[Esc] per chiudere la finestra.
```
:::

## Sintassi

```markdown
:kbd[Ctrl]
```

- Tra parentesi quadre scrivi l’etichetta che compare sulla tastiera. È testo semplice. Il componente mostra i caratteri `<` e `>` così come sono, senza interpretare l’HTML.
- Una chiamata senza etichetta, `:kbd[]`, interrompe la build con l’errore `CONTENT_COMPONENT_SLOT_REQUIRED`.

## Varianti

### Combinazioni di tasti

Indica ogni tasto separatamente e inserisci il segno `+` come testo tra i tasti. SIMAI Framework riconosce la combinazione e mostra i tasti affiancati senza il segno. Se li separi con parole come «poi» o «quindi», rimangono distinti e il lettore li preme in successione.

:::example {label="Scorciatoia da tastiera"}
```markdown
Apri la ricerca con :kbd[⌘] + :kbd[K], poi premi :kbd[Invio].
```
:::

## Accessibilità

- Il componente di SIMAI Framework genera un elemento `<kbd class="sf-kbd">`. I tasti di un solo carattere, come `⌘` e `K`, sono quadrati. Una combinazione viene racchiusa in `<kbd class="sf-kbd--group">` con i singoli tasti all’interno. Il segno `+` rimane nel markup nell’elemento `.sf-kbd-join`. I lettori di schermo riconoscono l’input da tastiera.
- Usa il nome o il simbolo del tasto, ad esempio `Esc`, `Invio` o `⌘`.
- Per un comando di menu, un nome di file o del codice usa testo normale o racchiuso tra accenti gravi.

## Parametri

<!-- docara:component-parameters:start -->

Non sono previsti parametri.

<!-- docara:component-parameters:end -->

Una chiamata con parametri, come `:kbd[Esc]{size=1}`, interrompe la build con l’errore `CONTENT_COMPONENT_PROP_UNKNOWN`.

## Vedi anche

- [Badge](../badge/)
- [Codice](../../code-and-data/code/)
