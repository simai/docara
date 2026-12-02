---
description: "Scrivi una formula in TeX in linea o in un blocco separato e assegnale un’etichetta per i lettori di schermo."
---

# Formula matematica

Il blocco visualizza una formula scritta in TeX. Usalo per espressioni brevi e formule autonome. Dividi le derivazioni lunghe in più blocchi, alternandoli con spiegazioni.

## Esempio

:::example {label="Formula"}
```markdown
:::math {label="Teorema di Pitagora"}
a^2 + b^2 = c^2
:::
```
:::

## Sintassi

```markdown
:::math {label="Area del cerchio"}
S = \pi r^2
:::
```

- Inserisci soltanto la formula TeX, senza delimitatori `$`.
- Un blocco vuoto interrompe la compilazione con `MARKDOWN_MATH_SOURCE_REQUIRED`.

La compilazione conserva il sorgente TeX nella pagina. Il browser visualizza la formula con KaTeX, distribuito con Docara e caricato solo nelle pagine con formule. Non è necessario un collegamento di rete.

## Varianti

### Visualizzazione

`display=block` mostra la formula su una riga separata. `display=inline` la presenta in formato compatto nel testo.

:::example {label="Formule in linea e in blocco"}
```markdown
:::math {display=inline label="Teorema di Pitagora"}
a^2 + b^2 = c^2
:::

:::math {display=block label="Integrale da zero a infinito"}
\int_0^\infty e^{-x}\,dx = 1
:::
```
:::

## Stati

### Senza JavaScript

Se JavaScript è disattivato, il lettore vede il sorgente TeX in carattere monospaziato.

## Accessibilità

- La formula ha il ruolo `math`. I lettori di schermo leggono la descrizione fornita da `label`.
- Descrivi il significato dell’espressione, ad esempio «Teorema di Pitagora», senza limitarti a leggere simboli ed esponenti.
- Senza `label` viene usata la descrizione generica della lingua, «Formula matematica» in italiano. Assegna a ogni formula un’etichetta specifica.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `display` | `inline`, `block` | `block` | `block` visualizza la formula su una riga separata, `inline` nel testo. |
| `label` | stringa | `Mathematical formula` | Descrizione della formula per i lettori di schermo. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Diagramma](../diagram/)
- [Codice](../code/)
