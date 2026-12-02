---
description: "Disponi i blocchi in una griglia responsive con più colonne che sul telefono diventano una sola."
---

# Griglia

Una griglia dispone in colonne blocchi indipendenti, spesso [schede](../card/). Conta la larghezza della griglia stessa: sotto 44rem usa una colonna, fino a 60rem due, oltre questa soglia il numero indicato. In questo modo le schede rimangono leggibili anche tra il menu e l’indice della documentazione.

## Esempio

:::example {label="Griglia"}
```markdown
::::grid {columns=3 gap=2}
:::card
#### Markdown

Sorgenti facili da leggere.
:::
:::card
#### JSON

Impostazioni verificabili.
:::
:::card
#### HTML

Sito statico pronto all’uso.
:::
::::
```
:::

## Sintassi

```markdown
::::grid {columns=3}
:::card
#### Primo blocco

Contenuto.
:::
:::card
#### Secondo blocco

Contenuto.
:::
::::
```

- Per il blocco esterno usa un carattere di due punti in più dei blocchi interni, ad esempio `::::grid` attorno a `:::card`.
- Inserisci blocchi Docara, di solito schede. Puoi inserire più blocchi che colonne: quelli in eccesso occupano la riga successiva.

## Varianti

### Colonne

`columns` imposta da una a quattro colonne quando lo spazio lo consente.

:::example {label="Due colonne"}
```markdown
::::grid {columns=2 gap=2}
:::card
#### Contenuto

Primo blocco indipendente.
:::
:::card
#### Composizione

Secondo blocco indipendente.
:::
::::
```
:::

### Spaziatura

`gap` regola lo spazio tra i blocchi sulla scala da `0` a `8` di SIMAI Framework. Usa lo stesso valore per tutto il gruppo.

:::example {label="Spaziatura 4"}
```markdown
::::grid {columns=2 gap=4}
:::card
#### Più spazio

Più spazio tra le schede.
:::
:::card
#### Ampio respiro

Adatto ai blocchi di grandi dimensioni.
:::
::::
```
:::

### Numero di colonne automatico

`min` specifica la larghezza minima di ogni riquadro in rem: `20`, `24` o `32`. Ogni riga accoglie il maggior numero di riquadri possibile e divide tra di essi lo spazio rimanente. Usa `min` in alternativa a `columns`.

:::example {label="Riquadri di larghezza minima 20rem"}
```markdown
::::grid {min=20 gap=2}
:::card
#### Tabella

Righe e colonne, ordinamento.
:::
:::card
#### Bacheca

Colonne per stato.
:::
:::card
#### Elenco cronologico

Voci disposte una sotto l’altra.
:::
::::
```
:::

## Accessibilità

- La griglia determina soltanto la disposizione. I blocchi vengono letti nell’ordine originale, da sinistra a destra e dall’alto in basso, anche dai lettori di schermo.
- Mantieni un ordine di lettura sensato: sul telefono i blocchi si impilano nello stesso ordine.
- Titoli e struttura semantica provengono dai singoli blocchi della griglia.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `columns` | `1`, `2`, `3`, `4` | `3` | Numero di colonne quando la griglia ha spazio sufficiente. Sotto 44rem usa una colonna e fino a 60rem due, indipendentemente dalla larghezza della finestra. |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | Distanza tra le celle sulla scala di spaziatura di SIMAI Framework, da `0` a `8`. |
| `min` | `20`, `24`, `32` | — | Larghezza minima del riquadro in rem. Ogni riga ospita quanti più riquadri possibile. È un’alternativa a `columns`: non specificare entrambi. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Scheda](../card/)
- [Colonne e larghezza](../columns/) per affiancare parti della pagina con proporzioni definite
- [Blocchi per pagine di presentazione](../landing-blocks/) per griglie di vantaggi già pronte
- [Modello dei componenti](/it/start/component-model/) per i blocchi annidati
