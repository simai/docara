---
description: "Disponi testi e blocchi in colonne con proporzioni definite o limita un blocco a una parte della larghezza della pagina."
---

# Colonne e larghezza

Le colonne consentono di affiancare testo e codice, domande e risposte o una sintesi e i dettagli. Il contenitore `:::container` limita la larghezza di un elemento, ad esempio per centrare un invito all’azione.

Entrambi i blocchi si adattano allo spazio a loro disposizione. La stessa sintassi funziona nella colonna tra menu e indice della documentazione, su una pagina di presentazione a tutta larghezza e all’interno di un altro blocco.

## Esempio

:::example {label="Colonne 1:2"}
```markdown
:::columns {ratio=1/2 gap=4 align=start}
### Versione 1.10

Novità della versione.

---

- Nuova colonna «Stato»
- La voce si apre accanto all’elenco
- Più veloce con elenchi di grandi dimensioni
:::
```
:::

## Sintassi

```markdown
:::columns {ratio=2/1}
Prima colonna: qualsiasi Markdown.

---

Seconda colonna.
:::
```

- Separa le colonne con una riga `---`, preceduta e seguita da una riga vuota.
- Usa da due a quattro colonne. Puoi inserire Markdown, schede, avvisi, passaggi e blocchi espandibili. Il blocco esterno richiede un carattere di due punti in più di quello interno, ad esempio `::::columns` attorno a `:::details`.
- Quando lo spazio è insufficiente, le colonne si impilano nell’ordine originale.

## Varianti

### Proporzioni

`ratio` indica le proporzioni da sinistra a destra. Con `2/1` la colonna sinistra è larga il doppio della destra, con `1/1/1` le tre colonne sono uguali. Indica una parte per colonna. Se ometti il parametro, le colonne hanno la stessa larghezza.

:::example {label="Testo ed etichetta 3:1"}
```markdown
:::columns {ratio=3/1 align=center}
Larghezza predefinita del pannello della voce.

---

**52 caratteri**
:::
```
:::

### Blocchi nelle colonne

Una colonna può contenere [blocchi espandibili](/it/components/blocks/details/), una [scheda](/it/components/layout/card/), un [avviso](/it/components/blocks/alert/), una [figura](/it/components/images-and-files/figure/) o dei [passaggi](/it/components/blocks/steps/). In questi casi usa un carattere di due punti in più per il blocco esterno.

:::example {label="Domande e informazioni affiancate"}
```markdown
::::columns {ratio=2/1}
### Domande frequenti

:::details {layout=lines}
### Serve Node.js sul server?

No, solo per la compilazione. Il sito generato è statico.
:::

:::details {layout=lines}
### Si può creare una pagina di presentazione?

Sì, il preset `landing` rimuove il menu della documentazione.
:::

---

:::card
### In breve

Docara 3, licenza Apache 2.0.
:::
::::
```
:::

### Quando impilare le colonne

`fold` stabilisce quando impilare le colonne in base alla larghezza del blocco: `sm` sotto 32rem, `md` sotto 44rem, `lg` sotto 60rem, `none` mai. Per impostazione predefinita la soglia è `md` per due colonne e `lg` per tre o quattro.

:::example {label="Tre colonne, che rimangono affiancate"}
```markdown
:::columns {ratio=1/1/1 fold=none gap=1}
**Markdown**

---

**JSON**

---

**HTML**
:::
```
:::

### Distanza e allineamento

`gap` è la distanza tra le colonne sulla scala di spaziatura di SIMAI Framework, da `0` a `8` (predefinita: `2`). `align` regola l’allineamento verticale: `start` in alto, `center` al centro, `end` in basso, `stretch` per occupare l’intera altezza della riga.

## Larghezza del blocco

Con `:::container` un blocco può essere più stretto della colonna. `width` ne determina la frazione: `1/4`, `1/3`, `1/2`, `2/3`, `3/4` o `full`. `align` accetta `start`, `center` ed `end`. Si possono centrare le larghezze `1/3`, `1/2` e `2/3`. Sotto 44rem il blocco occupa l’intera colonna.

:::example {label="Metà larghezza, al centro"}
```markdown
:::container {width=1/2 align=center}
**Inizia con un solo comando.** Al resto pensa Docara.
:::
```
:::

:::example {label="Due terzi, allineati all’inizio"}
```markdown
:::container {width=2/3}
Didascalia o nota di sezione, che non deve occupare l’intera larghezza.
:::
```
:::

Le larghezze espresse in caratteri (`width=44`, `width=64`) saranno disponibili quando SIMAI Framework introdurrà la relativa scala.

## Accessibilità

- Colonne e larghezza riguardano soltanto la disposizione. I lettori di schermo seguono l’ordine originale delle colonne, da sinistra a destra.
- Mantieni un ordine di lettura sensato: quando lo spazio si restringe, i contenuti si impilano nello stesso ordine.
- I titoli nelle colonne fanno parte della gerarchia della pagina. Rispetta la sequenza dei livelli.

## Parametri

<!-- docara:component-parameters:start -->

### `:::columns`

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `ratio` | `1/1`, `2/1`, `1/2`, `3/1`, `1/3`, `3/2`, `2/3`, `1/1/1`, `2/1/1`, `1/2/1`, `1/1/2`, `1/1/1/1` | — | Proporzioni delle colonne da sinistra a destra quando lo spazio lo consente. Con `2/1` la colonna sinistra è larga il doppio della destra. Indica una parte per colonna. Se omesso, le colonne sono uguali. Sul telefono si impilano. |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | Distanza tra le colonne sulla scala di SIMAI Framework, da `0` a `8`. |
| `fold` | `sm`, `md`, `lg`, `none` | — | Soglia sotto la quale impilare le colonne, in base alla larghezza del blocco: `sm` sotto 32rem, `md` sotto 44rem, `lg` sotto 60rem, `none` mai. Predefinita: `md` per due colonne, `lg` per tre o quattro. |
| `align` | `start`, `center`, `end`, `stretch` | — | Allineamento verticale: `start` in alto, `center` al centro, `end` in basso, `stretch` per l’intera altezza della riga. |

### `:::container`

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `width` (obbligatorio) | `1/4`, `1/3`, `1/2`, `2/3`, `3/4`, `full` | — | Larghezza del blocco come frazione della colonna: `1/4`, `1/3`, `1/2`, `2/3`, `3/4` o `full` per l’intera larghezza. Sotto 44rem occupa l’intera colonna. |
| `align` | `start`, `center`, `end` | `start` | Allineamento del blocco: `start` all’inizio della riga, `center` al centro (per `1/3`, `1/2` e `2/3`), `end` alla fine. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Griglia](../grid/) per schede uguali affiancate
- [Layout](../../layout/) per la spaziatura `space` sotto un blocco
- [Blocchi per pagine di presentazione](../landing-blocks/)
