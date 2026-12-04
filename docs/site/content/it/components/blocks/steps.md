---
description: "Presenta le istruzioni come elenco numerato o come sequenza temporale che indica lo stato del processo."
---

# Passaggi

I passaggi mostrano una breve sequenza di azioni da eseguire nell’ordine indicato. La sequenza temporale distingue i passaggi completati, quello corrente e quelli successivi. Per una procedura senza stato è sufficiente un elenco numerato.

Usa i passaggi per processi reali. Per le pagine di una sezione o le attività eseguibili in qualsiasi ordine, scegli un elenco semplice o un [elenco di definizioni](/it/authoring/markdown/#liste-di-controllo-e-definizioni) con il link nella riga del termine e la descrizione sotto.

## Esempio

:::example {label="Passaggi"}
```markdown
:::steps {current=2}
1. Crea il progetto.
2. Aggiungi le pagine.
3. Pubblica il sito.
:::
```
:::

## Sintassi

```markdown
:::steps
1. Prima azione.
2. Azione successiva.
3. Ultima azione.
:::
```

- Inserisci un unico elenco numerato. Un elenco di altro tipo o l’assenza dell’elenco interrompe la compilazione.
- Scrivi azioni brevi con la stessa forma verbale, ad esempio «Crea…», «Aggiungi…». Per un titolo all’interno del passaggio usa il **grassetto** invece di un titolo `###`.
- Puoi inserire i passaggi in una [fascia](../../layout/surface/) per distinguerli dal testo principale.

## Varianti

### Aspetto

`layout=timeline` mostra i passaggi su una linea verticale con indicatori di stato. `layout=list` crea un elenco numerato compatto senza indicatori.

:::example {label="Elenco senza indicatori"}
```markdown
:::steps {layout=list}
1. Prepara Markdown.
2. Verifica JSON.
3. Compila il sito statico.
:::
```
:::

## Stati

### Passaggio corrente

`current` indica il numero del passaggio corrente a partire da `1`. Una spunta contrassegna i passaggi precedenti come completati e quelli successivi appaiono ancora da eseguire. Impostalo solo se il lettore si trova davvero in una fase del processo. Se lo ometti, ogni passaggio mostra il proprio numero e nessuno viene evidenziato.

:::example {label="Il terzo passaggio è quello corrente"}
```markdown
:::steps {current=3}
1. La struttura è pronta.
2. Le pagine sono state aggiunte.
3. Verifica il risultato.
:::
```
:::

## Accessibilità

- Il blocco è un elenco numerato. I lettori di schermo leggono il numero e il testo di ogni passaggio.
- Con `current`, l’attributo `aria-current="step"` segnala ai lettori di schermo il passaggio attuale. La spunta dei passaggi completati è solo visiva: quando l’informazione è importante, ripetila nel testo.
- Il numero e il testo occupano colonne separate e rimangono distinti anche aumentando la dimensione del carattere.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `layout` | `timeline`, `list` | `timeline` | `timeline` dispone i passaggi lungo una linea con indicatori di stato, `list` genera un semplice elenco numerato. Il vecchio nome `view` viene accettato con un avviso. |
| `current` | intero | — | Numero del passaggio corrente. Quelli precedenti risultano completati. Se omesso, nessun passaggio è evidenziato. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Schede](../tabs/) per presentare alternative equivalenti
- [Elenchi e citazioni](/it/authoring/markdown/#elenchi-e-citazioni)
- [Blocco espandibile](../details/)
