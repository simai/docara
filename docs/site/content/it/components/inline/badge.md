---
description: "Aggiungi nel testo un’etichetta di stato, versione o categoria e scegli lo stile, il colore e la dimensione del badge."
---

# Badge

Un badge è una breve etichetta in linea. Usalo per uno stato, una versione o una categoria di una o due parole che il lettore deve poter individuare subito.

## Esempio

:::example {label="Badge"}
```markdown
Il componente è pronto :badge[Novità]{variant=tonal scheme=primary size=1}
```
:::

## Sintassi

```markdown
:badge[Testo dell’etichetta]{scheme=success}
```

- Scrivi l’etichetta tra parentesi quadre e i parametri tra parentesi graffe. Tutti i parametri sono facoltativi.
- Puoi inserire un badge in un paragrafo, una voce di elenco, una cella di tabella o un titolo.
- Un paragrafo composto soltanto da badge genera una fila di etichette con spaziatura uniforme. I badge vanno a capo senza toccarsi.

Il badge usa il componente `sf-badge` di SIMAI Framework.

## Varianti

### Aspetto

`variant` stabilisce quanto risalto dare al badge.

:::example {label="Stili del badge"}
```markdown
:badge[Pieno]{variant=main size=1}
:badge[Sfondo tenue]{variant=tonal size=1}
:badge[Bordo]{variant=outline size=1}
```
:::

### Colore

`scheme` sceglie un colore dalla tavolozza di SIMAI Framework: primario, secondario, terziario, neutro o di stato.

:::example {label="Colori del badge"}
```markdown
:badge[Primario]{scheme=primary size=1}
:badge[Secondario]{scheme=secondary size=1}
:badge[Terziario]{scheme=tertiary size=1}
:badge[Neutro]{scheme=neutral size=1}
:badge[Informazioni]{scheme=info size=1}
:badge[Successo]{scheme=success size=1}
:badge[Avviso]{scheme=warning size=1}
:badge[Errore]{scheme=danger size=1}
:badge[Sulla superficie]{variant=main scheme=on-surface size=1}
```
:::

### Dimensioni

`size` seleziona una dimensione della scala di SIMAI Framework. La dimensione predefinita è piccola per mantenere il badge allineato al testo.

:::example {label="Dimensioni del badge"}
```markdown
:badge[1/3]{size=1/3}
:badge[1/2]{size=1/2}
:badge[1]{size=1}
```
:::

### Nome e valore

Con `value` affianchi un secondo testo all’etichetta, ad esempio il nome di un pacchetto e la sua versione. Una linea verticale sottile, alta quanto il testo, separa il nome dal valore. La coppia rimane sulla stessa riga. I nomi lunghi vengono troncati con i puntini di sospensione, mentre il valore rimane intero. Senza `value` il badge mantiene l’aspetto ordinario.

:::example {label="Badge con nome e valore"}
```markdown
:badge[@simai-studio/view]{value=1.19.1 variant=outline scheme=neutral size=1}
:badge[docara]{value=3.20.0 variant=outline scheme=primary size=1}
:badge[Stato della build]{value=Pronta scheme=success size=1}
```
:::

Racchiudi tra virgolette i valori con spazi, ad esempio `value="1.19.1 beta"`. Un valore vuoto genera un errore di build. Il badge è statico e un clic non copia il suo valore.

## Accessibilità

- I lettori di schermo leggono il badge insieme al testo della riga. Scrivi un’etichetta comprensibile anche senza il colore.
- Per uno stato di errore aggiungi la parola «Errore» sullo sfondo rosso. Un punto rosso da solo non comunica la stessa informazione a tutti.
- Il badge non è interattivo. Per aprire una destinazione usa un [link in forma di pulsante](../button/).

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Significato |
| --- | --- | --- | --- |
| `variant` | `main`, `tonal`, `outline` | `tonal` | Aspetto: `main` per il colore pieno, `tonal` per lo sfondo tenue, `outline` per il solo bordo. Il vecchio nome `type` genera un avviso. |
| `scheme` | `primary`, `secondary`, `tertiary`, `neutral`, `info`, `success`, `warning`, `danger`, `on-surface` | `primary` | Colore della tavolozza di SIMAI Framework: primario, secondario, terziario, neutro o di stato. |
| `size` | `1/3`, `1/2`, `1` | `1/3` | Livello di dimensione del badge. |
| `value` | stringa | — | Valore dopo il nome, separato da una linea sottile, ad esempio la versione di un pacchetto. Un valore vuoto provoca un errore. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Link in forma di pulsante](../button/)
- [Icona](../icon/)
- [Tasti e scorciatoie](../kbd/)
