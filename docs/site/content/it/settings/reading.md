---
description: Docara genera percorso di navigazione, indice e link tra le pagine dalla struttura del progetto e dai titoli dell'articolo.
tags: [percorso-di-navigazione, indice, ancore, navigazione]
---

# Contesto di lettura

Il contesto di lettura aiuta a capire dove si trova la pagina, quali argomenti contiene e come proseguire. Docara lo genera dalla struttura del progetto Markdown e dai titoli dell'articolo.

## Che cosa compare nella pagina

Il preset `docs` offre queste impostazioni:

| Campo | Valore predefinito | Funzione |
| --- | --- | --- |
| `reading.breadcrumbs` | `true` | Mostra il percorso dalla pagina iniziale alla pagina corrente |
| `reading.toc` | `true` | Mostra un indice basato sui titoli dell'articolo |
| `reading.mobile_toc` | `"auto"` | Controlla il pulsante dell'indice su schermi piccoli: `auto`, `always` o `never` |
| `reading.toc_depth` | `3` | Include i titoli da H2 al livello indicato, con valori ammessi da 2 a 6 |
| `reading.previous_next` | `true` | Mostra le pagine adiacenti nell'ordine dell'albero |

Il componente `sf-contents` di SIMAI Framework genera l'indice. Su schermi larghi compare in una colonna a destra ed evidenzia la sezione corrente. Sotto i 1152 px, la modalità `auto` mostra sopra l'articolo un pulsante con la sezione corrente, che apre l'indice solo se contiene almeno quattro voci o un titolo di livello H3–H6. Le pagine brevi con soli titoli di primo livello nell'indice conservano così lo spazio iniziale.

I link «Precedente» e «Successiva» sotto l'articolo sono due schede del componente `sf-pager` di SIMAI Framework.

Con `always` il pulsante per dispositivi mobili rimane visibile quando l'indice contiene almeno una voce. Con `never` rimane nascosto indipendentemente dalla lunghezza della pagina. Entrambi i valori lasciano visibile l'indice fisso nella versione desktop.

Quando il percorso ha più di tre livelli, Docara mantiene visibili la radice e la pagina corrente e raccoglie i livelli intermedi in un pulsante con i puntini di sospensione. Il pulsante espande l'intero percorso senza cambiare pagina. Prima del caricamento di JavaScript, o se è disabilitato, il percorso generato dal server rimane accessibile per intero e può scorrere all'interno della propria area sugli schermi stretti.

La compressione usa il componente di base `breadcrumbs` di SIMAI Framework. Il percorso condivide l'origine dei dati con l'albero delle sezioni e i link tra le pagine, senza duplicazioni o componenti aggiuntivi.

Il preset `landing` omette il percorso di navigazione, l'indice e i link tra pagine, elementi pensati per la lettura della documentazione.

## Impostazioni di sito e sezione

In genere basta abilitare il contesto una volta in `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Una sezione può modificare un singolo campo mantenendo gli altri valori:

```json
{
  "schema": "docara.section.v1",
  "reading": { "toc_depth": 4 }
}
```

## Impostazioni di una pagina

Per mantenere link stabili ai titoli e nascondere gli elementi di lettura ausiliari, aggiungi a `<page>.page.json`:

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "breadcrumbs": false,
    "toc": false,
    "previous_next": false
  }
}
```

Docara assegna comunque ai titoli valori `id` deterministici. Se testo e ordine dei titoli rimangono invariati, i link alle sezioni continuano a funzionare anche con l'indice nascosto. Rinominare un titolo cambia la relativa ancora automatica: verifica i link diretti che la usano.

## Come vengono generate le ancore

Tutti i titoli da H1 a H6 ricevono un'ancora Unicode deterministica. Le lettere diventano minuscole e gli spazi e i segni di punteggiatura diventano trattini:

```text
## Installazione e configurazione
→ #installazione-e-configurazione
```

Se un titolo si ripete, Docara aggiunge il suffisso `-1`, `-2` e così via. Un titolo privo di lettere e numeri riceve la base `section`. L'indice comprende solo i titoli H2–H6 entro il limite `toc_depth`. H1 rimane il titolo della pagina.

Nel Markdown puoi inserire un normale link locale alla sezione così generata:

```markdown
[Vai alla configurazione](#installazione-e-configurazione)
```

La verifica statica della build segnala i link a frammenti inesistenti e le pagine con `id` HTML duplicati.

## Ordine delle pagine

Il percorso di navigazione e i link alle pagine adiacenti seguono la stessa struttura canonica:

1. La gerarchia delle cartelle determina i livelli.
2. `navigation.order` ordina le pagine dello stesso livello.
3. A parità di valore prevale il percorso stabile del file sorgente.
4. Le pagine di altre lingue e quelle con preset `landing` sono escluse dalle pagine adiacenti.
5. Una pagina nascosta rimane parte del percorso, ma viene esclusa dalle destinazioni dei link tra pagine.

`navigation.hidden: true` nasconde la pagina soltanto nel menu globale. Se contiene discendenti visibili, il ramo rimane come gruppo senza un link fittizio. Il percorso delle pagine nascoste resta quindi corretto e i collegamenti tra pagine individuano le pagine visibili più vicine.

Nella pagina iniziale il percorso di navigazione con una sola voce viene omesso. In una pagina che contiene soltanto H1 l'indice rimane nascosto, mentre H1 conserva la sua ancora.

## Quando disattivare gli elementi

- Disattiva `toc` se la pagina è breve e contiene un solo titolo.
- Usa `mobile_toc: "never"` per nascondere la navigazione mobile anche su pagine lunghe, o `"always"` per tenerla sempre a portata di mano.
- Riduci `toc_depth` se i sottoparagrafi tecnici affollano la colonna di destra.
- Disattiva `previous_next` su una pagina di consultazione autonoma se l'ordine di lettura è irrilevante.
- Disattiva `breadcrumbs` soltanto se la pagina spiega già chiaramente la propria posizione. L'albero di sinistra resta comunque accessibile.

Modificare `reading` a livello di sito o sezione richiede una build completa. Per verificare i valori risultanti e la loro origine, consulta il [piano della pagina dopo la build](/it/reference/schemas/#piano-della-pagina-dopo-la-build).

## Vedi anche

- [Menu e sezioni](/it/authoring/navigation/) — ordine delle pagine nell'albero
- [Pannello del lettore](/it/settings/reader-preferences/) — pulsanti per la modalità di lettura e per nascondere l'indice
- [Campo reading](/it/reference/section-and-page/)
