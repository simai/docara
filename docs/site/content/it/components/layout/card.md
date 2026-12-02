---
description: "Crea una scheda con titolo e testo per brevi spiegazioni, opzioni tra cui scegliere o piccoli gruppi di link."
---

# Scheda

Una scheda riunisce un titolo e il relativo testo su una superficie distinta. Usala per brevi spiegazioni, alternative o piccoli gruppi di link. Per affiancare più schede, inseriscile in una [griglia](../grid/).

## Esempio

:::example {label="Scheda"}
```markdown
:::card
### Progetto portabile

Markdown e JSON possono essere archiviati accanto al codice e verificati con Git.
:::
```
:::

## Sintassi

```markdown
:::card
### Titolo chiaro

Breve contenuto su un unico argomento.
:::
```

- Inizia con un titolo che descriva il contenuto della scheda.
- Inserisci normale Markdown. Le schede non ammettono altri blocchi Docara (`:::`) al loro interno.

## Varianti

### Aspetto

Con `variant=plain` scompaiono bordo, sfondo e spaziatura interna. Usa questa variante per inserire una scheda in una fascia o in una griglia con uno sfondo condiviso.

:::example {label="Aspetto della scheda"}
```markdown
:::card
### Con stile

Sfondo, bordo e margini interni.
:::

:::card {variant=plain}
### Senza stile

Solo contenuto, senza uno sfondo proprio.
:::
```
:::

### Scheda con link

Se il titolo della scheda è costituito da un solo link, l’intera scheda è cliccabile. Il titolo conserva il colore del testo ed è privo di sottolineatura. Al passaggio del puntatore, il bordo si evidenzia e il titolo viene sottolineato. Puoi inserire un’icona nella riga sopra il titolo.

:::example
```markdown
:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [Ricerca senza server](/it/settings/search/)

L’indice viene creato insieme al sito e funziona nel browser del lettore.
:::
```
:::

## Accessibilità

- La scheda è una regione semantica (`section`) con un titolo proprio. I lettori di schermo possono raggiungerla come una sezione della pagina.
- Scegli il livello del titolo in base alla posizione della scheda, ad esempio `###` per una scheda all’interno di una sezione `##`.
- Una scheda cliccabile ha un solo link, il titolo. Il lettore di schermo annuncia il nome del link senza leggere l’intera scheda.
- Evita di racchiudere un lungo articolo in una scheda solo per aggiungere un bordo: il testo lungo è più leggibile nella pagina.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Descrizione |
| --- | --- | --- | --- |
| `variant` | `default`, `plain` | `default` | Aspetto: `default` con bordo e sfondo, `plain` senza bordo né sfondo. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Griglia](../grid/) per più schede affiancate
- [Fascia](../surface/) per lo sfondo di un gruppo di blocchi
- [Blocchi per pagine di presentazione](../landing-blocks/) per le schede dei vantaggi
