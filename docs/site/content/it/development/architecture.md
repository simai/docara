---
description: "Architettura di Docara: parti del pacchetto, passaggi della build e file che costituiscono le fonti dei dati."
---

# Architettura

Il pacchetto `simai/docara` comprende interfaccia a riga di comando, schemi JSON, ereditarietà della configurazione, conversione da Markdown a HTML, integrazione con SIMAI Framework, modello per nuovi progetti e generazione statica.

Una directory è un progetto Docara se contiene un file `docara.json` con lo schema `docara.site.v1`.

## Passaggi della build

:::steps
1. Caricare e verificare le impostazioni di sito, sezione e pagina e il file di blocco del Framework.
2. Risolvere le impostazioni ereditate e l’origine dei valori di ogni pagina.
3. Compilare una sola volta il Markdown e le chiamate Smart in un `DocumentIr` tipizzato in memoria.
4. Preparare pagina, regioni, sezioni e blocchi dalle impostazioni verificate. Convertire la struttura in una Recipe e passarla al generatore standard di SIMAI Framework per ottenere il Composition Document. Ricavare da questo documento verificato l’input per il renderer PHP.
5. Costruire i percorsi e la topologia canonica.
6. Derivare dalla stessa topologia menu visibile, percorso di navigazione e link alla pagina precedente e successiva.
7. Generare il contenuto con un unico registro di componenti e un punto d’ingresso condiviso per quelli Smart. Per le regioni usare i modelli registrati e dati di presentazione immutabili.
8. Dai risultati del PageBuilder generare indice delle pagine, menu, percorso di navigazione, indice dei titoli, pagine adiacenti, ricerca e catalogo dei componenti leggibile dai programmi.
9. Generare il documento candidato completo con il modello di pubblicazione registrato e passarlo all’Asset Planner condiviso del Framework.
10. Usare il registro esistente del loader per determinare CSS, JavaScript e dipendenze del primo rendering. Rigenerare il documento con quel piano e verificare che il piano sia stabile rispetto all’HTML finale.
11. Scrivere HTML, CSS con l’hash del contenuto nel nome, riscontri del Framework per ogni pagina, indice di ricerca e altri piani.
12. Sostituire la directory `build_*` attiva in modo transazionale soltanto al completamento di tutti i passaggi.

:::

## Menu e indice

La struttura canonica del sito comprende tutte le pagine, anche quelle nascoste. Il menu esclude le pagine nascoste ma conserva i rami figli visibili. Il percorso di navigazione e le pagine adiacenti derivano dalla stessa struttura, così l’ordine delle pagine resta coerente.

L’indice viene costruito dall’HTML sicuro prodotto dal Markdown prima di inserire i componenti Smart. Ogni titolo H1–H6 riceve un `id` univoco. Il componente `docara.toc` mostra i titoli da H2 a H6 fino al limite `reading.toc_depth`. Nelle impostazioni la regione destra si chiama `outline`: è il nome stabile della regione del layout, distinto dall’identificatore del componente.

## Fonti e risultati derivati

- Le directory `resources/component-catalog/native`, `typed`, `smart` e `requirements` contengono le voci con cui i responsabili descrivono le funzionalità dei componenti.
- La revisione esatta nel file di blocco del Framework e i manifest dei componenti determinano quali componenti Smart sono ammessi.
- `EffectiveComponentCatalogBuilder` genera un unico catalogo verificabile.
- Le pagine dei componenti sono scritte in Markdown. Il loro elenco deriva dai metadati dei risultati del PageBuilder, senza un generatore di pagine separato.
- `_docara/component-catalog.json`, l’HTML e i riscontri diagnostici sono prodotti derivati dalla build.

La voce tecnica di un componente conserva identificatore stabile, contratto e stato. Per ciascuna pagina italiana il testo si trova in un solo file Markdown, mentre le etichette d’interfaccia ricorrenti risiedono in `content/it/lang.json`. Gli esempi di riferimento del pacchetto e i dati di altre lingue non determinano il contenuto della pagina italiana.

## Documento della pagina

Tutte le pagine passano da un unico PageBuilder e dal generatore Composition Recipe condiviso di SIMAI Framework. Il Markdown viene compilato in una rappresentazione tipizzata `DocumentIr`. Il Composition Document descrive invece la pagina composta con regioni, sezioni e blocchi. Il generatore del layout accetta solo il risultato tipizzato del PageBuilder. Non è possibile aggirarlo passando HTML grezzo o una pagina generata separatamente.

I dati risiedono nei file. Docara non include un database, la modifica dal browser, ruoli o flussi di approvazione.

`resources/publisher/templates/page.php` è il modello esterno del documento HTML. I modelli registrati in `resources/publisher/components` definiscono gli elementi dell’interfaccia della pagina. Modelli, descrizioni e CSS/JS dei componenti Smart di Docara si trovano in `resources/smart`. `resources/portable` conserva la griglia condivisa dell’interfaccia e i comportamenti dell’intero documento. Il generatore non contiene HTML, CSS o codice per il browser.

## Requisiti della build

Servono PHP 8.2 o successivo e Node.js 20 o successivo. Il pacchetto Docara include una distribuzione fissata di SIMAI Framework con il runtime Composition Recipe. Node.js avvia il resolver Recipe condiviso una volta per l’intera build. L’autore non deve creare un progetto frontend separato. Il sito statico generato può essere ospitato senza PHP o Node.js.

Se `node` non si trova nel `PATH`, indica l’eseguibile:

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

La variabile facoltativa `DOCARA_SIMAI_UI_ROOT` (o `SIMAI_UI_ROOT`) indica una distribuzione alternativa del Framework che implementa la stessa specifica Recipe. La build ordinaria non la richiede.

Il rapporto della build registra per ogni pagina le impronte della Recipe e del Document generato. Se la verifica fallisce, la creazione del candidato si interrompe e la build precedente resta disponibile. Le [due varianti della pagina](/it/development/examples/) mostrano una Recipe esplicita che seleziona l’intestazione in base a un’impostazione. Per le pagine ordinarie la Recipe viene creata automaticamente.
