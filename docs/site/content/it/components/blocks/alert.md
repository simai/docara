---
description: "Metti in risalto nel testo un suggerimento, un avvertimento o un errore che il lettore deve vedere."
---

# Avviso

Un avviso evidenzia un’informazione importante: un suggerimento, un risultato, un avvertimento o un errore.

## Esempio

:::example {label="Avviso"}
```markdown
:::alert {type=info}
#### Informazione utile

Continua a lavorare come di consueto.
:::
```
:::

## Sintassi

```markdown
:::alert {type=warning}
#### Breve titolo che descrive la situazione

Che cosa è successo e come procedere.
:::
```

- Nella prima riga puoi inserire un titolo da `##` a `#####` che descriva brevemente la situazione.
- Aggiungi una spiegazione o indica l’azione successiva. Un avviso senza contenuto interrompe la compilazione.
- Puoi omettere il titolo per un messaggio di una o due righe, ad esempio un annuncio che riguarda l’intera pagina.

L’avviso utilizza il componente `sf-alert` di SIMAI Framework.

## Varianti

### Tipo

`type` indica il significato del messaggio e ne determina il colore e l’icona.

:::example {label="Tipi di avviso"}
```markdown
:::alert {type=clear}
#### Per informazione

Questo messaggio non richiede alcuna azione.
:::

:::alert {type=info}
#### Informazione utile

Continua a lavorare come di consueto.
:::

:::alert {type=success}
#### Completato

Il sito ha superato i controlli di compilazione.
:::

:::alert {type=warning}
#### Attenzione

Controlla i parametri prima della pubblicazione.
:::

:::alert {type=danger}
#### Correzione necessaria

La configurazione non ha superato i controlli.
:::
```
:::

### Senza titolo

Per un breve annuncio che riguarda l’intera pagina, come una scadenza, la versione della documentazione o una modifica importante, ometti il titolo e inserisci l’avviso all’inizio.

:::example {label="Avviso senza titolo"}
```markdown
:::alert {type=warning variant=flat}
Questa versione non riceve più aggiornamenti di sicurezza.
:::
```
:::

In precedenza si usava il blocco `:::banner`. Funziona ancora, ma `docara validate page` suggerisce di sostituirlo con un avviso senza titolo (`MARKDOWN_PARAMETER_DEPRECATED`).

### Aspetto

`variant` modifica l’aspetto dell’avviso, lasciando invariato il significato.

:::example {label="Aspetto dell’avviso"}
```markdown
:::alert {type=info variant=default}
#### Con sfondo

Adatto alla maggior parte degli avvisi.
:::

:::alert {type=info variant=flat}
#### Senza ombra

Per un messaggio discreto.
:::

:::alert {type=info variant=outlined}
#### Con bordo

Per mettere in risalto il messaggio con un effetto più leggero.
:::
```
:::

## Accessibilità

- Un avviso con titolo è una regione `status` che prende il nome dal titolo. I lettori di schermo lo annunciano come blocco distinto. Un avviso `danger` senza titolo è una regione `alert` e viene annunciato immediatamente.
- Oltre al colore, l’icona e il titolo comunicano il tipo di avviso. Descrivi la situazione a parole, ad esempio «Attenzione» o «Correzione necessaria».
- Evita più avvisi consecutivi: il lettore potrebbe ignorarli.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `type` | `clear`, `info`, `success`, `warning`, `danger` | `info` | Significato del messaggio: `clear` neutro, `info` informazione, `success` riuscita, `warning` avvertimento, `danger` pericolo o errore. |
| `variant` | `default`, `flat`, `outlined` | `default` | Aspetto: `default` con sfondo, `flat` senza ombra, `outlined` con bordo. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Blocco espandibile](../details/) per le informazioni aggiuntive
- [Componenti ui.* di SIMAI Framework](../../simai-framework/smart-ui/) per l’avviso `ui.alert`
