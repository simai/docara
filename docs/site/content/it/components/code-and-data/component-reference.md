---
description: "Il riferimento di un componente viene generato dai manifest durante la compilazione. Comprende attributi, eventi, metodi, variabili CSS e accessibilità e si traduce con il dizionario della lingua."
---

# Riferimento del componente

Il riferimento presenta tag, attributi, eventi, metodi, variabili CSS e accessibilità del componente. Docara li legge dai manifest distribuiti con il componente, mantenendo la pagina allineata alla versione pubblicata. Inserisci il blocco nella pagina del componente sotto «Parametri» o «Riferimento».

## Esempio

:::example {label="Riferimento del componente"}
```markdown
:::component_reference {component=demo-counter}
:::
```
:::

## Sintassi

```markdown
:::component_reference {component=sf-view-table}
:::
```

- Lascia vuoto il blocco. Il contenuto viene generato durante la compilazione.
- `component` indica il tag. La compilazione cerca i manifest sotto `components/` nel progetto: `components/<cartella>/smart.manifest.json` e, se presente, `components/<cartella>/component.json`. Il nome della cartella è il tag senza il prefisso `sf-`: per `sf-view-table` è `components/view-table/`, per `demo-counter` è `components/demo-counter/`. È la struttura della cartella `smart/` di una distribuzione di SIMAI Framework o di un set, che puoi quindi copiare così com’è.
- Il manifest deve dichiarare lo stesso tag in `custom_element`. In caso contrario la compilazione si interrompe.

```text
docara.json
components/
  view-table/
    smart.manifest.json
    component.json
content/
  it/
    lang.json
    component-reference.json
```

## Contenuto del riferimento

| Sezione | Origine |
| --- | --- |
| `overview` | Tag, `summary`, `id`, `version` e `lifecycle` del manifest |
| `attributes` | `inputs.properties`: tipo o valori ammessi, valore predefinito e `description`. I campi obbligatori provengono da `inputs.required` |
| `events` | `events`: i dati di `detail` provengono da `payload` e `summary`. I nomi precedenti con `alias_of` sono elencati sotto la tabella |
| `methods` | `methods`: argomenti, `returns` e `summary` |
| `css` | `css-variables` in `component.json`: nome e tipo |
| `accessibility` | `accessibility`: ruolo, nome accessibile, tasti e focus |

Le descrizioni che si limitano a ripetere il nome, come «Public runtime method reset.», vengono omesse. Per una sezione assente dal manifest il riferimento conserva il titolo e indica che non è stata dichiarata.

## Varianti

### Visualizzare parte del riferimento

`sections` seleziona le sezioni e il loro ordine. Se ne indichi più di una, ciascuna tranne `overview` riceve un titolo di terzo livello. Una sezione singola viene mostrata senza titolo: puoi aggiungerlo nella pagina.

:::example {label="Solo eventi"}
```markdown
:::component_reference {component=demo-counter sections=events}
:::
```
:::

## Traduzione

I testi dei manifest sono in inglese. Per tradurre il riferimento, inserisci il dizionario `component-reference.json` nella cartella della lingua accanto a `lang.json`:

```json
{
    "schema": "docara.component_reference.v1",
    "strings": {
        "The current value.": "Valore corrente.",
        "css:--demo-counter-gap": "Distanza tra il campo e i pulsanti."
    }
}
```

- La chiave deve corrispondere esattamente al testo del manifest. Il valore è la traduzione. Gli accenti gravi delimitano il codice in linea.
- Le variabili CSS di `component.json` non hanno descrizioni per il lettore. Puoi aggiungerle con `css:<nome della variabile>`. Senza dizionario la colonna delle descrizioni rimane vuota.
- In assenza del dizionario di una lingua, viene mostrato il testo originale del manifest.
- A ogni compilazione Docara verifica il dizionario. Se manca la traduzione di una stringa mostrata dal blocco, la compilazione si interrompe con `COMPONENT_REFERENCE_TRANSLATION_MISSING` ed elenca le prime stringhe mancanti. Se rimangono voci che nessun blocco del sito utilizza, la compilazione completa restituisce `COMPONENT_REFERENCE_TRANSLATION_STALE`. Elimina le voci obsolete o aggiornale con il nuovo testo del manifest. La compilazione di una singola pagina non controlla le voci obsolete perché vede soltanto quella pagina.

Le intestazioni come «Attributi», «Predefinito» e «Descrizione» possono essere personalizzate tramite le chiavi `reference.*` di [`lang.json`](/it/reference/lang-json/).

## Accessibilità

- Attributi, eventi, metodi e variabili CSS sono presentati in tabelle con intestazioni di colonna.
- Tag, contratto e accessibilità sono elenchi di definizioni. I lettori di schermo leggono insieme nome e valore.
- I titoli delle sezioni compaiono nell’indice della pagina.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `component` (obbligatorio) | stringa | — | Tag del componente di cui mostrare il riferimento, ad esempio `sf-view-table`. I manifest provengono da `components/<cartella>/`. |
| `sections` | stringa | `overview,attributes,events,methods,css,accessibility` | Sezioni e ordine di visualizzazione, separati da virgole: `overview`, `attributes`, `events`, `methods`, `css`, `accessibility`. Se omesso, vengono mostrate tutte le sezioni. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Errori delle pagine e di Markdown](/it/reference/errors/content/)
- [Testi dell’interfaccia in lang.json](/it/reference/lang-json/)
