---
description: Scrivere pagine Docara in Markdown con metadati, titoli, testo evidenziato, elenchi, citazioni, link, immagini, tabelle, codice e note.
tags: [markdown, sintassi, front-matter, tabelle, link, note]
---

# Markdown

Una pagina Docara è un normale file Markdown. Inizia con un solo titolo H1, poi usa titoli da H2 a H6, paragrafi, elenchi, link, immagini, citazioni, codice, tabelle e note. Aggiungi un componente quando il solo Markdown non basta.

```markdown
# Installazione

Spiega brevemente quale risultato otterrà il lettore.

## Passaggi

1. Installa il pacchetto.
2. Inizializza il sito.

| Comando | Risultato |
| --- | --- |
| `docara build production` | Cartella statica pronta per la produzione |
```

## Metadati della pagina

Prima dell'H1 puoi aggiungere i metadati (front matter) tra due righe `---`:

```markdown
---
title: Installazione
description: Prepara il tuo primo sito Docara.
tags: [start, install]
draft: false
translation_key: guide.install
---

# Installazione
```

Il blocco ammette solo le chiavi seguenti. Qualsiasi altra chiave interrompe la build con [`FRONT_MATTER_KEY_UNKNOWN`](/it/reference/errors/content/#metadati-della-pagina-front-matter):

- `title` e `description`: titolo e descrizione della pagina;
- `tags`: elenco su una riga, ad esempio `tags: [deploy, pubblicazione]`. La [ricerca](/it/settings/search/#sinonimi-tramite-i-tag) può trovare la pagina tramite questi tag;
- `draft`: `true` o `false`. Una bozza viene esclusa dalla pubblicazione e non può essere compilata come pagina pubblica con `--page`;
- `noindex`: `true` o `false`. Con `true` la pagina viene pubblicata con `<meta name="robots" content="noindex">` ed esclusa da `sitemap.xml` e `llms.txt` (vedi [indirizzo del sito](/it/settings/site-address/)). Per la ricerca interna si usa un'impostazione distinta: `"search": {"indexed": false}` in `<route>.page.json`;
- `translation_key`: chiave stabile per collegare le traduzioni della stessa pagina;
- `profile`: [profilo di verifica](/it/authoring/page-profiles/) integrato, a scelta fra `landing`, `article`, `tutorial`, `how_to`, `reference` ed `explanation`;
- `template`: [modello della pagina](/it/authoring/page-templates/) definito in `docara.authoring.json`, che indica le sezioni e il loro ordine;
- `template_omit`: sezioni del modello omesse intenzionalmente in questa pagina, come elenco su una riga, ad esempio `template_omit: [classes]`;
- `composition_recipe`: percorso del descrittore JSON della Composition Recipe relativo al progetto. Vedi [Composition Recipe con intestazione estesa](/it/demonstrator-recipes/expanded/);
- `sources`: file di codice descritti dalla pagina, come elenco su una riga, ad esempio `sources: [ui-source:src/smart/settings/index.js]`; li usa la fonte `page_sources`, vedi [Attualità della documentazione](/it/authoring/documentation-tracking/#file-descritti-da-una-pagina).

Il front matter esclude layout, HTML e campi arbitrari. In caso di errore vengono indicati file sorgente, riga e colonna. Le altre impostazioni si configurano in `<page>.page.json`, accanto alla pagina. Consulta [Sito, sezione e pagina](/it/settings/levels-and-inheritance/).

## Titoli e testo

I titoli dividono l'articolo in sezioni. Per evidenziare parole importanti basta il Markdown ordinario.

:::example {label="Titoli e formattazione del testo"}
```markdown
## Configurazione del progetto

Specifica prima i **parametri obbligatori**, poi aggiungi le *spiegazioni
utili*. Puoi segnalare provvisoriamente una raccomandazione
~~superata~~ oppure ==evidenziare il testo==
che il lettore deve individuare a colpo d'occhio.
```
:::

| Sintassi | Uso |
| --- | --- |
| `#` | Titolo della pagina, una sola volta |
| `##` | Sezione principale |
| `###` | Sottosezione di una sezione principale |
| `####`–`######` | Ulteriori livelli di dettaglio, quando servono |

Usa il livello che corrisponde alla struttura del documento. L'aspetto e la dimensione dei titoli dipendono dal tema.

```markdown
**testo importante**
*enfasi*
~~formulazione superata~~
==testo da individuare a colpo d'occhio==
`nome_parametro`
```

Usa il grassetto per il risultato principale, il corsivo per una breve enfasi, il testo barrato per una formulazione esplicitamente superata e il codice in linea per comandi, file e valori. Una coppia di segni di uguale su ciascun lato evidenzia il testo come un pennarello, ad esempio per indicare una corrispondenza. Usa la sintassi Markdown senza inserire HTML arbitrario.

Per separare parti brevi su una riga, come una didascalia sotto un titolo, usa un pallino `•` con uno spazio su entrambi i lati. Il separatore appare leggermente più piccolo, più chiaro e centrato sulla riga. I lettori di schermo lo ignorano.

:::example {label="Separatore su una riga"}
```markdown
`appearance` • valore predefinito `default` • [riferimento](#titoli-e-testo)
```
:::

Un pallino senza spazi circostanti o all'interno del codice rimane un normale carattere.

I titoli ricevono ancore deterministiche alle quali puoi collegarti, come descritto in [Contesto di lettura](/it/settings/reading/#come-vengono-generate-le-ancore). Rinominare un titolo cambia l'indirizzo del frammento. Dopo la modifica esegui nuovamente `verify-static`.

## Elenchi e citazioni

Gli elenchi presentano elementi o passaggi. Una citazione distingue le parole riportate da quelle dell'autore.

:::example {label="Elenco e citazione"}
```markdown
1. Controlla la configurazione.
2. Compila la documentazione.
3. Apri la pagina generata.

> Una buona documentazione aiuta a portare a termine un compito.
```
:::

Usa un elenco puntato quando l'ordine non conta:

- scopo;
- parametri ammessi;
- limitazioni da conoscere.

Usa un elenco numerato per una sequenza:

1. Prepara il Markdown.
2. Avvia la build.
3. Verifica i link e l'aspetto della pagina.

Gli elenchi annidati separano i dettagli. Limita la profondità per mantenere la pagina leggibile.

Puoi attribuire una citazione alla fonte:

> Individua prima il compito del lettore, poi spiega come funziona il sistema. {author="Autore del testo" source="Titolo della fonte" href="https://example.com/source"}

```markdown
> Individua prima il compito del lettore, poi spiega come funziona il sistema.
{author="Autore del testo" source="Titolo della fonte" href="https://example.com/source"}
```

`author` indica l'autore, `source` la pubblicazione e `href` aggiunge un link sicuro. Se non conosci i dettagli, omettili: una citazione senza attribuzione è preferibile a una fonte inventata.

## Liste di controllo e definizioni

Una lista di controllo indica le attività già completate. Un elenco di definizioni spiega i termini della pagina distinguendo ogni termine dalla relativa spiegazione.

:::example {label="Lista di controllo e definizioni"}
```markdown
- [x] Descrivere il compito del lettore
- [ ] Verificare l'esempio nel browser

Ricetta
: Piano che Docara prepara per compilare una pagina.

Documento di composizione
: Pagina risultante con regioni, sezioni e blocchi.
```
:::

`[x]` indica una voce completata e `[ ]` una voce aperta. Nella pagina generata le caselle mostrano lo stato e non sono interattive. Puoi usarle nei passaggi prima della pubblicazione o in un piano di lavoro. Per cambiarne lo stato modifica la pagina.

Scrivi il termine su una riga e inizia la riga successiva con due punti e uno spazio. Puoi aggiungere più termini consecutivi o più definizioni per uno stesso termine.

Se il termine è un link, ottieni un elenco di collegamenti con il nome cliccabile su una riga e la descrizione in un colore attenuato sotto. L'indice della sezione [Per iniziare](/it/start/) usa questa forma.

```markdown
[Avvio rapido](/it/start/quick-start/)
: Quattro passaggi da una cartella vuota a un sito consultabile tramite HTTP.
```

## Link e immagini

I link accompagnano il lettore al passaggio successivo. Le immagini completano il testo con una spiegazione visiva e una descrizione accessibile.

:::example {label="Link e immagine"}
```markdown
[Apri il catalogo dei componenti](/it/components/)

![Marchio Docara](../../assets/docara-mark.svg)
```
:::

Usa un'etichetta che descriva la destinazione del link:

- [leggi la guida di avvio rapido](/it/start/quick-start/);
- [apri la pagina dei link in ingresso](/it/components/blocks/backlinks/);
- [consulta il repository di Docara](https://github.com/simai/docara).

Evita etichette generiche come «fai clic qui». Per le pagine usa percorsi dalla radice del sito; per le immagini usa percorsi relativi ai file del progetto. Il generatore aggiunge `base_url` dove previsto e rifiuta i protocolli non sicuri.

![Marchio Docara in un riquadro 16:9](../../assets/docara-icon.svg){ratio=16/9 fit=contain}

| Parametro | Valori | Scopo |
| --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | Proporzioni dell'area dell'immagine |
| `fit` | `cover`, `contain` | Ritaglia per riempire l'area oppure mostra l'intera immagine |

```markdown
![Pagina con illustrazione](../../assets/markdown-scene.webp){ratio=16/9 fit=contain}
```

Il testo alternativo deve spiegare la funzione dell'immagine. Evita di usare un'immagine decorativa al posto di un titolo o di un'istruzione. Per aggiungere una didascalia e controllare le proporzioni usa il componente [Figura](/it/components/images-and-files/figure/).

## Tabelle

Una tabella confronta in poco spazio più oggetti secondo gli stessi criteri. Su uno schermo stretto scorre nella propria area.

:::example {label="Tabella"}
```markdown
| File | Funzione |
| --- | --- |
| `docara.json` | Impostazioni del sito |
| `section.json` | Impostazioni della sezione |
| `.page.json` | Impostazioni della pagina |
```
:::

Le tabelle sono adatte a parametri, compatibilità e brevi confronti. Se le celle richiedono paragrafi lunghi o elenchi annidati, suddividi le informazioni in sezioni.

| Funzionalità | Build completa | Build singola | Risultato |
| --- | --- | --- | --- |
| Markdown | Tutte le pagine selezionate | Un solo percorso selezionato | HTML |
| Verifica dei link | Intero sito | Contesto completo salvato | Nessun link interrotto |
| Navigazione | Ordine globale | Stesso ordine | Stessi passaggi tra pagine |

La prima riga contiene le intestazioni, la seconda i separatori. È una normale tabella Markdown, adatta a informazioni statiche.

## Codice

Un blocco delimitato da tre accenti gravi resta leggibile come elemento statico `<pre><code>`. La versione bloccata di SIMAI Framework aggiunge l'intestazione con il linguaggio, un pulsante di copia accessibile, l'evidenziazione della sintassi e lo scorrimento per le righe lunghe. La copia contiene soltanto il codice. In assenza del dizionario del linguaggio il codice rimane testo leggibile e sicuro. Dopo il linguaggio puoi specificare tra parentesi graffe un nome di file, numeri ed evidenziazione delle righe, focus o aspetto del terminale: `` ```php {title="app.php" highlight="2-3" numbers} ``. Consulta [Codice](/it/components/code-and-data/code/) e [Codice da un file](/it/components/code-and-data/code-from-file/) per i parametri e l'inclusione di frammenti del progetto.

In un normale blocco di codice le direttive restano testo. Puoi così mostrare come si richiama un componente:

````markdown
```markdown
:::ui.<component>
{"<prop>":"<value>"}
:::
```
````

## Note e fonti

Una nota aggiunge una spiegazione verificabile o una fonte senza interrompere il testo. Il lettore può aprire la nota e tornare al richiamo.

:::example {label="Nota a piè di pagina"}
```markdown
Docara genera la documentazione dal Markdown.[^source]

[^source]: Guida del progetto, versione corrente e indirizzo di pubblicazione.
```
:::

La chiave tra `[^` e `]` deve essere breve e stabile, ad esempio `source`, `api` o un numero. Una chiave collega il richiamo nel testo a una definizione più in basso.

| Elemento | Funzione |
| --- | --- |
| `[^source]` | Richiamo nel testo principale |
| `[^source]: ...` | Testo della nota o descrizione della fonte |
| Indirizzo di pubblicazione | Permette di verificare l'affermazione |

Scrivi il testo principale in modo che sia comprensibile anche prima di leggere le note. Se un'affermazione dipende da una fonte esterna, indica autore, titolo, versione o data e un indirizzo consultabile.

## Quando usare un componente

L'HTML grezzo viene rimosso. Se il normale Markdown non basta:

1. Apri il [catalogo dei componenti](/it/components/).
2. Scegli una voce con stato `supported`.
3. Copia la chiamata esatta dalla pagina del componente.
4. Ricompila e verifica il sito.

Per una fascia con presentazione dedicata usa [Surface](/it/components/layout/surface/). Per la prima sezione a tutta larghezza usa [Hero](/it/components/layout/hero/). Hero, Showcase e Promo condividono già la cornice di Surface. Non annidarli in Surface e non aggiungere CSS, percorsi di template o sfondi separati.

Per i parametri usa il contratto del catalogo della build corrente e la spiegazione nella pagina del componente. Copiarli da vecchie pagine o altri progetti può introdurre valori incompatibili. Consulta il [modello dei componenti](/it/start/component-model/) per una panoramica.

## Verifica

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` rileva link verso pagine o ancore assenti, `id` HTML duplicati e frammenti con codifica errata.

## Vedi anche

- [Menu e sezioni](/it/authoring/navigation/) — come le pagine entrano nel menu
- [Catalogo dei componenti](/it/components/)
- [Codici di errore dei contenuti](/it/reference/errors/content/)
