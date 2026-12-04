---
description: "Dai a un link importante l’aspetto di un pulsante e impostane stile, colore, dimensioni, icona e destinazione."
---

# Link in forma di pulsante

Questo componente mette in risalto un link al passaggio successivo, a una pagina o a un file. È un normale link con lo stile di un pulsante e funziona anche senza script.

## Esempio

:::example {label="Link in forma di pulsante"}
```markdown
:button[Esplora i componenti]{href=../../ variant=outline scheme=on-surface icon=arrow_forward}
```
:::

## Sintassi

```markdown
:button[Apri la guida]{href=/it/start/}
```

- Scrivi il testo del pulsante tra parentesi quadre e i parametri tra parentesi graffe. `href` è obbligatorio: senza destinazione la build si interrompe.
- La destinazione può essere un percorso del sito, un’ancora o un indirizzo `https://`. La build rifiuta gli indirizzi non sicuri.

Questo componente usa il pulsante di SIMAI Framework (`sf-button`).

## Varianti

### Aspetto

`variant` stabilisce l’enfasi visiva, dall’azione principale con sfondo pieno a un semplice link.

:::example {label="Stili del pulsante"}
```markdown
:button[Pieno]{href=../../../ variant=default}
:button[Sfondo tenue]{href=../../../ variant=tonal}
:button[Bordo]{href=../../ variant=outline}
:button[Come link]{href=../../../ variant=link}
```
:::

### Colore

`scheme` seleziona il colore primario, quello secondario o il colore del testo della pagina.

:::example {label="Colori del pulsante"}
```markdown
:button[Primario]{href=../../../ scheme=primary}
:button[Secondario]{href=../../../ scheme=secondary}
:button[Colore del testo]{href=../../../ variant=outline scheme=on-surface}
```
:::

### Dimensioni e icona

`size` seleziona il livello di dimensione e `icon` aggiunge un’icona Material Symbols in base al nome.

:::example {label="Dimensioni e icona"}
```markdown
:button[Compatto]{href=../../../ size=1/2}
:button[Normale]{href=../../../ size=1 icon=arrow_forward}
:button[Grande]{href=../../../ size=2}
```
:::

## Accessibilità

- Il pulsante è un link `<a>`. Il tasto Tab lo seleziona e Invio lo apre come qualsiasi altro collegamento.
- Il testo del pulsante è il nome letto dalle tecnologie assistive. Indica l’azione, ad esempio «Scarica l’archivio». L’icona è decorativa e viene ignorata dal lettore di schermo.
- Dai risalto a un solo pulsante per schermata. Usa lo sfondo pieno per l’azione principale e il bordo o l’aspetto di un link per le altre.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Significato |
| --- | --- | --- | --- |
| `href` (obbligatorio) | stringa | — | Destinazione del pulsante: percorso del sito, ancora o indirizzo `https://`. |
| `variant` | `default`, `tonal`, `outline`, `link` | `default` | Aspetto: `default` per lo sfondo pieno, `tonal` per lo sfondo tenue, `outline` per il bordo e `link` per lo stile di un collegamento. Il vecchio nome `type` genera un avviso. |
| `scheme` | `primary`, `secondary`, `on-surface` | `primary` | Colore primario, secondario o del testo della pagina. |
| `size` | `1/2`, `1`, `2` | `1` | Livello di dimensione del pulsante. |
| `icon` | stringa | — | Nome dell’icona Material Symbols da mostrare dopo il testo. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Badge](../badge/) per un’etichetta senza destinazione
- [Componenti ui.* di SIMAI Framework](../../simai-framework/smart-ui/) per il pulsante `ui.button`
- [Link e immagini](/it/authoring/markdown/#link-e-immagini)
