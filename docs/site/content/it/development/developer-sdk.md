---
title: SDK per sviluppatori e agenti IA
description: Come cercare, creare, verificare e visualizzare un componente o un layout del progetto con i comandi di Docara, di persona o tramite un agente IA.
tags: [development, sdk, smart, design, mcp, ai, safety]
---

# SDK per sviluppatori e agenti IA

L'SDK raccoglie i comandi con cui uno sviluppatore o un agente IA può aggiungere componenti e layout al progetto senza modificare Docara. Le verifiche e le anteprime usano gli stessi registri e lo stesso generatore di pagine della build ordinaria. Un componente che supera i controlli dell'SDK può quindi essere compilato anche nel sito.

## Avvio rapido

Esegui i comandi dalla radice del progetto:

```bash
docara capabilities --json
docara doctor
docara list smart
docara inspect smart ui.alert --json
docara schema smart --json

docara scaffold smart project.notice-card --dry-run
docara scaffold --apply=<plan_id>
docara validate smart project.notice-card
docara preview smart --page=/it/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/it/project-demos/ --json
```

Per un agente IA il primo comando è `capabilities`: elenca le operazioni, i parametri e gli schemi disponibili nella versione installata di Docara. L'agente deve basarsi su queste informazioni, anche se ha già lavorato con altri progetti o con una versione più recente.

Per un esempio completo, segui la lezione [Il primo componente del progetto](/it/start/first-component/).

## Procedura passo passo

L'interfaccia a riga di comando, l'output `--json` e il server MCP facoltativo utilizzano gli stessi servizi di Docara e applicano le stesse regole di verifica.

### 1. Scopri cosa è già disponibile

```bash
docara doctor --json
docara list smart --json
docara atlas --json
docara inspect smart project.install-builder --json
docara schema smart --json
```

Questi comandi operano in sola lettura. Per ogni risultato indicano l'operazione, l'oggetto, il codice di esito, il responsabile, il percorso e la posizione nel file da cui proviene il valore, oltre a un suggerimento.

### 2. Prepara il piano e visualizza il risultato

```bash
docara scaffold smart project.notice-card --dry-run
docara preview smart --page=/it/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/it/project-demos/ --json
```

L'esecuzione di prova con `--dry-run` mostra i percorsi e il contenuto dei file da creare, le impronte (hash) dei file attuali e l'identificatore del piano, `plan_id`. Non scrive alcun file. L'anteprima genera un frammento di pagina con lo stesso codice della build, in una cartella separata dal sito.

Per ottenere l'identificatore del piano in uno script, usa `--json`:

```bash
PLAN_ID="$(docara scaffold smart project.notice-card --dry-run --json | php -r '$r=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); echo $r["data"]["plan_id"];')"
```

### 3. Applica il piano

```bash
docara scaffold --apply="$PLAN_ID" --json
docara validate smart project.notice-card --json
```

Puoi applicare solo il piano mostrato dall'esecuzione di prova. Prima di scrivere, Docara controlla di nuovo tutte le impronte. Il comando si interrompe senza modificare nulla se:

- le impostazioni o i file sono cambiati dopo la prova;
- il file esiste già o il suo nome differisce da quello di un file esistente solo per le maiuscole;
- il percorso esce dalla cartella del progetto tramite `..` o un collegamento;
- la scrittura interessa i file di Docara, il file di lock, l'output della build o una cartella esterna al progetto.

### Se l'operazione viene rifiutata

```text
SDK_WRITE_PATH_UNSAFE
source: .docara-preview
pointer: /operations/preview/output
suggestion: remove the unsafe symlink and repeat dry-run
```

Correggi la causa nei file del progetto, ripeti la ricerca e l'esecuzione di prova e genera un nuovo piano. Lascia intatti il piano precedente, il rapporto e la ricevuta di build. Consulta i codici e i relativi rimedi in [Errori degli strumenti di sviluppo](/it/reference/errors/developer/).

## Cosa puoi consultare

I comandi `list`, `inspect` e `schema` gestiscono componenti (`smart`), layout (`layout`), viste (`view`), sezioni (`section`), blocchi (`block`), provider (`provider`), dati di prova (`fixture`), stati (`state`) e schemi (`schema`). L'output normale e `--json` rappresentano lo stesso risultato `docara.operation_result.v1`. Ogni segnalazione riporta un codice stabile, il livello, il responsabile, l'origine del valore, la posizione nel file e un suggerimento.

Con `schema smart --json` ottieni lo schema di `manifest.json` così come lo mantiene SIMAI Framework. Docara applica inoltre le proprie regole di ammissione `docara.smart_admission.v1`, mantenendo lo stesso formato. Puoi quindi convalidare direttamente il manifest generato usando questo schema.

`inspect smart` descrive allo stesso modo i componenti del Framework, di Docara e del progetto. Il formato è `sf.smart_artifact_abi`, versione `1.0.0`. I campi `provider_adapter` e `template_abi` indicano come il provider ha integrato il componente. Il vecchio nome `sf5.smart.artifact.v1` rimane disponibile come alias di compatibilità (`storage_compatibility_alias`).

## Dove può scrivere l'SDK

`scaffold` crea esclusivamente file nuovi in `smart/` o `design/`. Protegge i componenti esistenti, le cartelle `src/`, `resources/`, `content/` e `assets/`, il file di lock, l'output della build e gli altri repository. Rifiuta i percorsi che escono dalla cartella con `..`, i collegamenti simbolici e fisici, i namespace duplicati e i piani obsoleti.

Il modello iniziale di un componente segue il formato Smart di SIMAI Framework 5. Il modello di presentazione crea un layout con la sua vista, una sezione con la relativa vista e un blocco, già collegati fra loro. I file generati superano subito la convalida e puoi selezionare gli elementi nelle impostazioni JSON della pagina. Per personalizzarli, rispetta i rispettivi schemi.

## Verifica visiva

```bash
docara qa smart ui.dropdown --page=/it/project-demos/ --dry-run --json
```

Il comando genera un'anteprima separata e un piano di acquisizione per schermi larghi e stretti, tema chiaro e scuro e scrittura in entrambe le direzioni. Il piano specifica il soggetto di ogni immagine: il singolo componente, una regione o l'intero layout.

Procedi in tre passaggi:

1. Lo strumento facoltativo di automazione del browser acquisisce una bozza delle immagini di riferimento.
2. `docara qa --finalize-reference=<id-bozza>` controlla le immagini e approva il riferimento. Il suo identificatore comprende la pagina, gli scenari, i percorsi dei file e l'impronta di ogni immagine.
3. Lo strumento acquisisce lo stato corrente e `docara qa --verify=<id-piano>` lo confronta con il riferimento.

La verifica passa soltanto se tutti gli scenari dispongono di immagini e se non emergono problemi di accessibilità, errori nella console del browser, scorrimento orizzontale o differenze rispetto al riferimento. Docara calcola di nuovo le differenze a partire dalle immagini.

Con `test layout` e `qa layout`, la pagina passata in `--page` deve usare il layout richiesto. In caso contrario il comando si interrompe con il codice `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` o `QA_LAYOUT_CONTEXT_MISMATCH`.

## MCP per l'agente IA

Avvia separatamente il server MCP locale:

```bash
php vendor/simai/docara/tools/mcp-docara/server.php
```

L'agente dispone delle stesse operazioni: `capabilities`, `doctor`, `list`, `inspect`, `schema`, la pianificazione, `validate`, `test` e `qa`. Il server usa le funzioni di verifica e di generazione di Docara. Normalmente opera in sola lettura. Per permettere all'agente di applicare un piano, esaminalo di persona e riavvia il server con `--allow-writes`. La scrittura rimane circoscritta alla cartella del progetto e al preciso `plan_id` approvato. MCP serve soltanto nell'ambiente di sviluppo.

## Quando occorre una build completa

Per verificare una modifica a una pagina esistente basta compilare la singola pagina. Esegui una build completa quando aggiungi, rinomini o elimini una pagina, oppure modifichi le impostazioni condivise, `lang.json` o i registri. In questo modo si aggiornano insieme il menu, la ricerca e le ricevute.
