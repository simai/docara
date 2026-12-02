---
description: "Presenta alternative equivalenti in schede selezionabili con il mouse o la tastiera."
---

# Schede

Le schede raggruppano alternative equivalenti, ad esempio comandi per sistemi diversi, metodi di installazione o codice in più linguaggi. Il lettore passa da una variante all’altra senza lasciare la pagina.

## Esempio

:::example {label="Schede"}
````markdown
:::tabs {sync=install default="Archivio"}
### Composer

```bash
composer create-project simai/docara my-docs
```

### Archivio

Scarica l’archivio ed estrailo in una cartella vuota.

### Risultato

Il sito sarà disponibile nella cartella di compilazione.
:::
````
:::

## Sintassi

```markdown
:::tabs
### Titolo della prima scheda

Contenuto della prima scheda.

### Titolo della seconda scheda

Contenuto della seconda scheda.
:::
```

- Apri ogni scheda con un titolo `###` che ne diventa l’etichetta. Usa una o due parole.
- Inserisci almeno due schede, ciascuna con del contenuto Markdown come testo, elenchi, link o codice.

Il blocco usa le schede Smart di SIMAI Framework (`sf-tabs`, con sottolineatura). I titoli diventano le etichette e il contenuto sotto ogni titolo diventa il pannello corrispondente.

## Scheda aperta

All’apertura è selezionata la prima scheda. Con `default` puoi indicarne un’altra tramite etichetta o nome: il nome deriva dall’etichetta in minuscolo, con spazi e segni sostituiti da trattini.

```markdown
:::tabs {default=linux}
### macOS

brew install docara

### Linux

apt install docara
:::
```

Se il nome indicato non corrisponde a una scheda, la compilazione si interrompe con `MARKDOWN_TABS_DEFAULT_NOT_FOUND` ed elenca i nomi disponibili.

## Schede sincronizzate

`sync` assegna un nome al gruppo. I blocchi con lo stesso nome si sincronizzano e ricordano la scelta nelle pagine successive. Ad esempio, chi seleziona Linux all’inizio della guida ritrova la stessa scheda più avanti.

```markdown
:::tabs {sync=os}
### macOS

brew install docara

### Linux

apt install docara
:::
```

- Usa fino a 32 caratteri fra lettere latine minuscole, cifre e trattini.
- Le schede vengono abbinate per nome. Anche blocchi che presentano schede diverse o in un altro ordine sincronizzano quelle con lo stesso nome.
- La scelta viene salvata nel browser (`localStorage`). Se manca una scelta salvata, si apre la scheda indicata nel markup.

## Varianti

Per impostazione predefinita le schede sono sottolineate (`variant=underline`). Per un selettore arrotondato di SIMAI Framework usa `variant=pills`, ad esempio per scegliere un esempio interattivo nella pagina iniziale o in una pagina di presentazione.

Una scheda può contenere esempi, codice, figure o avvisi. Apri il blocco con quattro due punti (`::::tabs`) e chiudilo con `::::` per lasciar usare `:::` ai blocchi annidati. Un esempio in una scheda nascosta viene caricato quando la scheda si apre.

::::tabs {variant=pills}
### Pulsante

:::example {label=Pulsante}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">Salva</span></button>
```
:::

### Testo

:::example {label=Testo}
```markdown
**Completato.** Sito compilato e verificato.
```
:::
::::

Sorgente del blocco:

~~~markdown
::::tabs {variant=pills}
### Pulsante

:::example {label=Pulsante}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">Salva</span></button>
```
:::

### Testo

:::example {label=Testo}
```markdown
**Completato.** Sito compilato e verificato.
```
:::
::::
~~~

## Stati

### Scheda selezionata

Inizialmente si apre la prima scheda, quella indicata da `default` o, per un gruppo sincronizzato, l’ultima scelta del lettore. Il contenuto selezionato è visibile prima del caricamento degli script: presenta per primo il contenuto importante.

## Accessibilità

- Le schede formano un elenco `tablist`. Tab porta il focus sulla scheda selezionata, le frecce sinistra e destra cambiano scheda, Home e Fine selezionano la prima e l’ultima.
- Ogni scheda è associata al proprio pannello. I lettori di schermo annunciano quale scheda è selezionata.
- Se JavaScript è disattivato, viene visualizzato il contenuto di tutte le schede in successione, ognuna con il proprio titolo.
- Per azioni in sequenza usa i [passaggi](../steps/). In un blocco di schede il lettore vedrebbe una sola fase per volta.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `sync` | stringa | — | Nome del gruppo: i blocchi con lo stesso nome si sincronizzano e ricordano la scelta per le pagine successive. |
| `default` | stringa | — | Scheda aperta al caricamento. Indica l’etichetta o il nome in minuscolo con i segni sostituiti da trattini. |
| `variant` | `underline`, `pills` | `underline` | Aspetto delle schede: sottolineate o con selettore arrotondato. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Passaggi](../steps/) per azioni in sequenza
- [Codice](../../code-and-data/code/) per inserire codice nelle schede
- [Esempio interattivo](../example/) per affiancare risultato e sorgente
