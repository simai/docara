---
description: "Nascondi le informazioni supplementari in un blocco espandibile per mantenere brevi le istruzioni principali."
---

# Blocco espandibile

Un blocco espandibile nasconde una spiegazione finché il lettore non la apre. Usalo per approfondimenti e risposte a domande frequenti. Le istruzioni principali rimangono visibili.

## Esempio

:::example {label="Blocco espandibile"}
```markdown
:::details
## Che cosa succede dopo la compilazione??

Docara creerà un sito statico, che potrai aprire senza un runtime sul server.
:::
```
:::

## Sintassi

```markdown
:::details
## Domanda breve

Risposta o chiarimento: paragrafi, elenchi, codice.
:::
```

- La prima riga del blocco è un titolo `##`, `###` o `####`. Diventa l’etichetta del pulsante e viene escluso dall’indice della pagina.
- Inserisci del contenuto dopo il titolo. La compilazione si interrompe se il titolo o il contenuto mancano.

Il blocco utilizza il componente a fisarmonica di SIMAI Framework (`sf-accordion`).

## Varianti

### Aspetto

`layout` determina l’aspetto del blocco senza modificarne la funzione.

:::example {label="Aspetto del blocco"}
```markdown
:::details
## Con bordo sottile

Aspetto predefinito: adatto alla maggior parte dei casi.
:::

:::details {layout=surface}
## Con sfondo

Per un blocco, isolato che deve risaltare.
:::

:::details {layout=lines}
## Tra due linee

Per più domande consecutive.
:::

:::details {layout=lines}
## Un’altra domanda

Le linee separano i blocchi adiacenti.
:::
```
:::

## Stati

### Aperto inizialmente

Il blocco è inizialmente chiuso. Con `open=true` viene aperto al caricamento. Usa questa opzione quando una spiegazione è supplementare ma merita di essere vista subito.

:::example {label="Blocco aperto"}
```markdown
:::details {open=true}
## Già aperto

Il contenuto è subito visibile, e il lettore può richiuderlo.
:::
```
:::

## Accessibilità

- L’etichetta del blocco è un pulsante. Raggiungilo con Tab e usa Invio o Spazio per aprirlo o chiuderlo.
- Il pulsante è associato al contenuto e indica ai lettori di schermo se il blocco è aperto o chiuso (`aria-expanded`).
- La ricerca nella pagina del browser trova il testo anche a blocco chiuso e lo apre automaticamente.
- Mantieni visibili le azioni obbligatorie, gli errori e gli avvertimenti: devono raggiungere tutti i lettori.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `open` | `true`, `false` | `false` | Apre il blocco al caricamento della pagina. |
| `layout` | `outline`, `surface`, `lines` | `outline` | Aspetto: `outline` applica un bordo sottile, `surface` aggiunge uno sfondo, `lines` separa i blocchi con linee. Il vecchio nome `view` è accettato con un avviso. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Link in entrata](../backlinks/) per elencare le pagine che rimandano a quella corrente
- [Avviso](../alert/) per le informazioni che devono rimanere visibili
- [Schede](../tabs/) per presentare alternative equivalenti
