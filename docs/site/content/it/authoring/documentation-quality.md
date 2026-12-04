---
description: "Qualità della documentazione da 0 a 100: controlli di docara qa report, calcolo del punteggio, soglia minima in CI e revisione editoriale."
tags: [qualita, punteggio, verifica, rapporto, ci, ia]
profile: reference
---

# Qualità della documentazione

`docara qa report` esamina il sito generato e assegna alla documentazione un punteggio da 0 a 100. Il rapporto indica quali pagine richiedono attenzione e quali interventi hanno la precedenza. Per valutare se il testo è corretto, comprensibile e utile al lettore, `docara qa review-packet` prepara domande a cui può rispondere una persona o un assistente IA.

Entrambi i comandi funzionano offline, lasciano intatte le pagine e non effettuano chiamate all'IA. Lo stesso sito riceve sempre lo stesso punteggio.

## Eseguire il controllo

Compila il sito e genera il rapporto per la stessa build:

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
php vendor/bin/docara qa report --env=production --html --top=15
```

| Parametro | Funzione |
| --- | --- |
| `--env` | Seleziona la build in `build_<env>/`. Il valore predefinito è `local`, come per `docara build`. |
| `--top` | Numero di voci da mostrare tra gli interventi prioritari. Il valore predefinito è 10. |
| `--html` | Salva anche una versione HTML del rapporto. |
| `--min-score` | Attiva la modalità rigorosa: il comando termina con un errore se il punteggio è inferiore alla soglia. |
| `--json` | Stampa il risultato in JSON. |

Il rapporto si trova accanto alla build in `build_production.docara/quality-report.json`. Con `--html` viene creato anche `build_production.docara/quality-report.html`. Entrambi restano fuori dal sito pubblicato.

Esempio di output:

```text
Documentation quality: 93/100 — 102 page(s) scored, 48 need attention, 15 skipped.

  completeness   83
  freshness      n/a (documentation tracking off)
  findability    93
  readability    95
  accessibility  100
  links          100

Fix first:
  1. +0.07  /it/components/images-and-files/figure/  QUALITY_DESCRIPTION_MISSING
       No description in front matter or in the page file. Add description: one sentence about what the reader gets from the page.

Biggest gains by check (fixed on every page):
  +2.86  QUALITY_DESCRIPTION_MISSING on 42 page(s)

Report (json): build_production.docara/quality-report.json
```

Se il progetto contiene `docara.authoring.json`, al termine della build `docara build` stampa una riga con il punteggio:

```text
Documentation quality: 93/100, 48 page(s) need attention (docara qa report --env=production).
```

In assenza del file l'output rimane quello abituale. Il punteggio non interrompe la build.

## Che cosa viene verificato

I controlli sono divisi in sei gruppi. Ogni controllo ha un codice stabile, un livello e un suggerimento per la correzione. Un `warning` indica un probabile ostacolo per il lettore. Un rilievo `advice` invita a esaminare la pagina.

| Gruppo | Controlli |
| --- | --- |
| Completezza (completeness) | Elementi richiesti dal profilo, `description` da 40 a 160 caratteri, almeno 80 parole, assenza di segnaposto di `scaffold page` e di link a bozze. |
| Aggiornamento (freshness) | Verifica che le sorgenti monitorate non siano cambiate dall'ultimo controllo. Il gruppo si applica solo se il [monitoraggio della documentazione](/it/authoring/documentation-tracking/) è attivo. |
| Reperibilità (findability) | La pagina è nel menu e nella ricerca, riceve link da altre pagine e offre link in uscita o una sezione «Vedi anche». Ha tag oppure una parola del titolo compare nella descrizione o nel primo paragrafo. |
| Leggibilità (readability) | Frasi di 20 parole in media o meno, nessuna frase oltre 40 parole. Al massimo 2500 parole per pagina. Oltre 600 parole sono richieste sezioni `##`. Sono esclusi i titoli H5 e H6. Per lingue che usano altri alfabeti, al massimo il 25% delle parole è in caratteri latini. I termini inglesi sono spiegati nel glossario del sito. |
| Accessibilità (accessibility) | Testo alternativo delle immagini (`alt`), link con destinazione chiara invece di «qui», un titolo iniziale `#`, livelli dei titoli consecutivi, intestazioni delle tabelle e lingua della pagina. |
| Collegamenti (links) | I link puntano a pagine e file presenti nella build e le ancore `#…` esistono nelle pagine di destinazione. |

Tutti i codici con cause e rimedi si trovano in [Errori di qualità della documentazione](/it/reference/errors/quality/).

Il conteggio delle parole esclude blocchi di codice, esempi interattivi e pulsanti. La percentuale di parole in caratteri latini si applica soltanto alle lingue con altre scritture, come russo, ucraino e cinese. Il glossario è una pagina denominata `glossary.md`, `глоссарий.md` o `словарь.md`, oppure la pagina indicata da `quality.glossary`. Il controllo considera termini le parole in lettere latine con iniziale minuscola che compaiono almeno due volte. Esclude nomi come Docara, sigle come JSON e parole inglesi comuni come source, output o title. Singolare e plurale contano come un solo termine: se il glossario contiene asset, copre anche assets.

L'argomento si considera dichiarato se almeno una parola del titolo di quattro o più lettere compare, anche in forma flessa, nella descrizione o nel primo paragrafo. Ad esempio «Errori di aggiornamento» e «codici di errore» esprimono lo stesso concetto. Le parole con trattino vengono confrontate per parti. Se tutte le parole del titolo hanno al massimo tre lettere, ad esempio «API», questo controllo viene omesso.

Le pagine marcate `noindex` sono escluse dal punteggio perché il sito le esclude intenzionalmente dalla ricerca.

## Come si calcola il punteggio

Tutti i siti usano la stessa formula:

1. Ogni gruppo di ogni pagina parte da 100. Un controllo fallito con livello `warning` toglie 25 punti; con `advice`, 10. Ogni controllo sottrae punti una sola volta per pagina anche con più occorrenze. Il minimo di gruppo è zero.
2. Il punteggio della pagina è la media ponderata: completezza 25, aggiornamento 10, reperibilità 20, leggibilità 15, accessibilità 15 e collegamenti 15. Se un gruppo è inapplicabile, ad esempio aggiornamento senza monitoraggio, viene escluso e i pesi rimanenti conservano le proporzioni.
3. Il punteggio di ciascun gruppo per l'intero sito e quello complessivo del sito sono le medie aritmetiche dei valori delle pagine.

Esempio: manca la descrizione (completeness, warning) e l'argomento è poco chiaro (findability, advice). La completezza riceve 75, la reperibilità 90 e gli altri gruppi 100. Senza monitoraggio delle sorgenti i pesi sommano a 90 e la pagina ottiene (25 × 75 + 20 × 90 + 15 × 100 × 3) / 90 ≈ 91.

Una pagina richiede attenzione se presenta almeno un controllo con livello `warning`.

## Quali problemi correggere per primi

Per ogni rilievo il rapporto stima di quanto aumenterebbe il punteggio del sito correggendo solo quel problema. «Fix first» ordina i rilievi in base a questo valore. A parità di guadagno, dà precedenza ai `warning`, poi alle pagine che ricevono più link da altre pagine.

La sezione «Biggest gains by check» mostra invece quanti punti si guadagnerebbero risolvendo lo stesso controllo su tutte le pagine. È un buon punto di partenza per una revisione estesa.

## Modalità rigorosa in CI

Di norma il rapporto offre suggerimenti. Per far fallire il controllo in CI al di sotto di un certo punteggio, specifica la soglia:

```bash
php vendor/bin/docara qa report --env=production --min-score=80
```

Oppure configurala una volta sola in `docara.authoring.json`:

```json
{
  "schema": "docara.authoring.v1",
  "quality": {
    "min_score": 80,
    "glossary": "/it/reference/glossary/",
    "exclude": ["examples/**"]
  }
}
```

| Campo | Funzione |
| --- | --- |
| `quality.min_score` | Soglia da 0 a 100. Sotto questa soglia `qa report` termina con codice 1 e `QUALITY_SCORE_BELOW_MINIMUM`. L'opzione `--min-score` ha la precedenza. |
| `quality.glossary` | Percorso del glossario, se il suo nome è diverso da `glossary`, `глоссарий` o `словарь`. |
| `quality.exclude` | Pagine da escludere, ad esempio esempi di servizio. I percorsi sono relativi alla cartella della lingua, come in `rules`: `*` corrisponde a parte di un nome, `**` a un numero qualsiasi di cartelle. |

## Revisione editoriale

La correttezza delle affermazioni richiede una valutazione del contenuto. Con `docara qa review-packet` prepari le domande per una persona o un assistente IA:

```bash
php vendor/bin/docara qa review-packet /it/start/quick-start/ --env=production
php vendor/bin/docara qa review-packet --env=production
```

Con un indirizzo il pacchetto riguarda una sola pagina; senza indirizzo comprende l'intero sito. Viene scritto in `build_production.docara/review-packets/` come JSON per gli strumenti e Markdown per la lettura. Include:

- quattro domande per pagina: concorda con le fonti, è comprensibile, risolve il compito e ha esempi funzionanti?
- domande specifiche per il profilo, ad esempio «Tutti i prerequisiti sono indicati prima del primo passo?» per una procedura;
- testo della pagina, profilo, destinatari da `audiences` e sorgenti monitorate;
- problemi rilevati dall'ultimo `qa report`;
- formato della risposta: domanda, esito (`pass`, `fail` o `unsure`), citazione e correzione.

Il file `AGENTS.md` creato da `docara init` indica agli assistenti IA di eseguire `qa report` e `qa review-packet` per ogni pagina modificata. Le stesse operazioni sono disponibili via MCP con `docara_qa_report` e `docara_qa_review_packet`.

## Controlli esterni al rapporto

- Link esterni: la verifica funziona offline.
- Correttezza di fatti ed esempi: viene valutata con il pacchetto di revisione editoriale.
- Aspetto e impaginazione: usa i controlli nel browser `docara qa smart`, `region` e `layout`. Consulta i [comandi CLI](/it/reference/cli/#qa).

## Vedi anche

- [Profili delle pagine](/it/authoring/page-profiles/) — elementi richiesti dal tipo di pagina
- [Aggiornamento della documentazione](/it/authoring/documentation-tracking/) — fonti per il gruppo aggiornamento
- [Errori di qualità della documentazione](/it/reference/errors/quality/) — tutti i codici dei controlli
- [Comandi CLI](/it/reference/cli/#qa) — opzioni di `qa report` e `qa review-packet`
- [Verifica della build](/it/build/verify/)
