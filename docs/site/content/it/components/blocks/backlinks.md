---
description: "Mostra le pagine della stessa compilazione che rimandano al contenuto corrente. L’elenco viene generato automaticamente dai link interni."
---

# Link in entrata

Il blocco elenca le pagine della stessa compilazione che rimandano a quella corrente. Docara lo genera dai link interni senza manutenzione manuale. Inseriscilo alla fine dell’articolo, dopo il testo principale.

## Esempio

:::example {label="Link in entrata"}
```markdown
:::backlinks
:::
```
:::

## Sintassi

```markdown
:::backlinks {limit=10}
:::
```

- Lascia vuoto il blocco. Il contenuto viene generato durante la compilazione.
- Sono considerati solo i link interni delle pagine della stessa compilazione. Sono esclusi i link esterni e quelli del menu.

## Varianti

### Lunghezza dell’elenco

`limit` limita il numero di link a un valore da `1` a `50`. Se ce ne sono di più, Docara mostra i primi in un ordine stabile tra le compilazioni.

:::example {label="Al massimo due link"}
```markdown
:::backlinks {limit=2}
:::
```
:::

## Stati

### Nessun link

Se nessuna pagina rimanda ancora al contenuto, il blocco mostra un breve messaggio.

## Accessibilità

- Il blocco è una sezione con un proprio titolo che introduce l’elenco dei link in entrata. Chi usa un lettore di schermo può raggiungerla tramite il titolo.
- Ogni link mostra il titolo della pagina di destinazione.
- Il blocco completa la navigazione dell’articolo. Inserisci i collegamenti importanti anche nel testo o in «Vedi anche».

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `limit` | intero | `5` | Numero massimo di link in entrata da mostrare. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Link e immagini](/it/authoring/markdown/#link-e-immagini)
- [Menu e sezioni](/it/authoring/navigation/)
