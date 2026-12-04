---
description: "Profili in docara.authoring.json: tipi di pagina, verifica con docara validate page, inferenza del profilo, creazione di pagine e istruzioni in AGENTS.md."
---

# Profili delle pagine

Il profilo indica il tipo di pagina, ad esempio procedura, riferimento o landing page. In base al profilo, `docara validate page` verifica che siano presenti gli elementi previsti, come i passaggi numerati di una procedura, e genera domande per il revisore. La verifica lascia intatto il Markdown, opera senza chiamate all'IA e non impedisce la build.

I profili sono facoltativi. In assenza di `docara.authoring.json` e del campo `profile` nel front matter, le pagine non vengono sottoposte a questi controlli e la build mantiene l'output abituale. Un nuovo progetto creato con `docara init` include il file di configurazione, una struttura per tipo di pagina e `AGENTS.md` per gli assistenti IA.

## Il file docara.authoring.json

Il file risiede alla radice del progetto, accanto a `docara.json`:

```json
{
  "schema": "docara.authoring.v1",
  "default_profile": "article",
  "rules": [
    {"match": "index.md", "profile": "landing"},
    {"match": "start.md", "profile": "tutorial"},
    {"match": "reference/**", "profile": "reference"},
    {"match": "development/architecture.md", "profile": "explanation"}
  ]
}
```

| Campo | Funzione |
| --- | --- |
| `schema` | Tipo del file. È sempre `docara.authoring.v1`. |
| `default_profile` | Profilo delle pagine non associate a una regola. Se omesso, il profilo può essere dedotto. Consulta [Quando manca un profilo](#quando-manca-un-profilo). |
| `infer_profiles` | `false` disattiva l'inferenza. Il valore predefinito è `true`. |
| `rules` | Regole che associano i percorsi ai profili. |
| `rules[].match` | Percorso del sorgente relativo alla cartella della lingua, ad esempio `reference/cli.md`. `*` corrisponde a una parte del nome nella stessa cartella, `**` a qualsiasi numero di cartelle e `?` a un carattere. |
| `rules[].profile` | Profilo assegnato alle pagine corrispondenti. |
| `rules[].template` | Modello assegnato alle pagine corrispondenti. Vedi [Modelli delle pagine](/it/authoring/page-templates/). Ogni regola deve contenere `profile`, `template` o entrambi. |
| `templates` | Modelli che indicano quali sezioni includere e in quale ordine. Vedi [Modelli delle pagine](/it/authoring/page-templates/). |
| `audiences` | Elenco dei destinatari del sito, ad esempio `["reader", "author"]`. Al momento viene verificato soltanto il formato. |

Se due regole assegnano profili diversi alla stessa pagina, la verifica si interrompe con `AUTHORING_RULE_CONFLICT`. Rendi i percorsi più specifici affinché ogni pagina abbia un solo profilo.

## Profilo nel front matter

Puoi specificare direttamente il profilo di una singola pagina. Il front matter ha la precedenza sulle regole di `docara.authoring.json`:

```markdown
---
profile: how_to
---

# Come pubblicare il sito
```

## Profili e controlli

| Profilo | Scopo | Elementi previsti |
| --- | --- | --- |
| `landing` | Presentare una sezione e invitare all'azione | Un titolo `#`, un'introduzione, almeno due sezioni `##`, un link o un blocco |
| `article` | Trattare un argomento in modo organico | Un titolo `#`, un'introduzione, almeno una sezione `##` |
| `tutorial` | Accompagnare il lettore dall'inizio al risultato con un esempio | Un titolo `#` e un elenco numerato di almeno due passaggi |
| `how_to` | Risolvere un compito pratico specifico | Un titolo `#` e un elenco numerato di almeno due passaggi |
| `reference` | Fornire dati precisi da consultare | Un titolo `#`, un'introduzione e almeno una tabella, un elenco, del codice o un blocco |
| `explanation` | Spiegare ragioni, funzionamento e limiti | Un titolo `#`, un'introduzione, almeno una sezione `##` |

Se manca un elemento, `docara validate page` segnala `PAGE_PROFILE_<ELEMENTO>_MISSING`, ad esempio `PAGE_PROFILE_ORDERED_STEPS_MISSING`. Per ogni pagina verificata genera anche `PAGE_EDITORIAL_REVIEW_REQUIRED`: domande sul contenuto che richiedono il giudizio di un revisore.

```bash
php vendor/bin/docara validate page /it/start/ --json
```

`docara build` stampa una riga con il punteggio di qualità e il numero di pagine da rivedere, poi completa la build. Per il rapporto dettagliato usa `docara qa report`. Consulta [Qualità della documentazione](/it/authoring/documentation-quality/).

## Quando manca un profilo

Se mancano un profilo nel front matter, una regola applicabile e `default_profile`, Docara deduce il profilo dal percorso e dal testo. Applica la prima delle seguenti condizioni che risulta vera:

| Condizione | Profilo |
| --- | --- |
| File `index.md` in una cartella qualsiasi | `landing` |
| Nome del file o della cartella: `tutorial`, `getting-started`, `quickstart`, `learn` | `tutorial` |
| Nome del file o della cartella: `how-to`, `howto` | `how_to` |
| Nome del file o della cartella: `reference`, `api`, `glossary` | `reference` |
| Nome del file o della cartella: `explanation`, `concepts`, `architecture` | `explanation` |
| Almeno tre passaggi numerati | `how_to` |
| Tabelle, elenchi e definizioni occupano almeno il 60% delle righe di testo | `reference` |
| Altri casi | `article` |

Il profilo dedotto è un suggerimento. `docara validate page` lo segnala con `PAGE_PROFILE_INFERRED` spiegandone il motivo e classifica le eventuali parti mancanti come `advisory`. La build non le conteggia e prosegue. Se il tipo è appropriato, dichiaralo con `profile:` nel front matter. Per disattivare l'inferenza aggiungi `"infer_profiles": false` a `docara.authoring.json`.

L'inferenza opera solo nei progetti che contengono `docara.authoring.json`. I siti precedenti privi di questo file conservano il comportamento abituale.

## Creare una pagina per tipo

`docara scaffold page` crea la pagina del tipo richiesto con il front matter, uno spazio per `description` e le sezioni previste.

```bash
php vendor/bin/docara scaffold page --type=how_to --title="Come sostituire le chiavi"
php vendor/bin/docara scaffold page guides/install --type=tutorial --title="Installazione"
```

Se ometti il percorso, la pagina viene creata nella cartella del tipo, se esiste (`getting-started/`, `how-to/`, `reference/` o `explanation/`). Il nome del file deriva dal titolo. Le istruzioni del modello sono in russo o in inglese secondo la lingua principale; per altre lingue, compreso l'italiano, sono in inglese. La pagina nasce con `draft: true`: sostituisci i segnaposto e rimuovi questa riga per pubblicarla. Con `--dry-run` il comando prepara soltanto il piano, come per i componenti Smart.

## Istruzioni per gli assistenti IA

`docara init` crea `AGENTS.md` alla radice. Molti assistenti di programmazione leggono questo file. Descrive il progetto, i tipi di pagina con gli elementi richiesti, le regole editoriali, il comando per creare una pagina e i controlli da eseguire prima di terminare. Puoi modificarlo.

Se `AGENTS.md` esiste già, `init` lo conserva e salva le istruzioni in `docs/AGENTS.docara.md`. Aggiungi un riferimento nel tuo `AGENTS.md`.

Lo stesso standard viene esposto da `docara capabilities --json` nel campo `documentation_standard` e dallo strumento MCP `docara_authoring_standard`.

## Errori del file

| Codice | Causa e rimedio |
| --- | --- |
| `AUTHORING_JSON_INVALID` | Il JSON non è valido. Correggi la sintassi. |
| `AUTHORING_SCHEMA_INVALID` | Il file non contiene un oggetto. Inizia con `{"schema": "docara.authoring.v1", ...}`. |
| `SCHEMA_VALIDATION_FAILED` | Campo sconosciuto, profilo non valido o percorso in `match` con `/` iniziale o `..`. Confronta il file con la tabella dei campi. |
| `AUTHORING_FILE_UNSAFE` | Il file è un collegamento simbolico o fisico. Sostituiscilo con un file normale. |
| `AUTHORING_RULE_CONFLICT` | Più regole assegnano profili diversi alla stessa pagina. Specifica meglio i percorsi in `match`. |
| `AUTHORING_PROFILE_UNKNOWN` | Profilo sconosciuto. Usa uno dei sei profili supportati. |

## Vedi anche

- [Modelli delle pagine](/it/authoring/page-templates/) — sezioni e ordine per pagine dello stesso tipo
- [Metadati della pagina](/it/authoring/markdown/#metadati-della-pagina) — chiave `profile`
- [Modelli e ambiente](/it/start/templates/) — struttura per tipi di pagina e `AGENTS.md`
- [Comandi CLI](/it/reference/cli/) — `scaffold page` e `validate page`
- [Qualità della documentazione](/it/authoring/documentation-quality/) — punteggio da 0 a 100 e materiali per la revisione editoriale
- [Aggiornamento della documentazione](/it/authoring/documentation-tracking/)
- [Schemi JSON](/it/reference/schemas/) — schema `docara.authoring.v1`
- [Codici di errore](/it/reference/errors/)
