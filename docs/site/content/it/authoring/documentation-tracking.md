---
description: "Verifica facoltativa della corrispondenza tra le pagine, gli esempi e il contratto pubblico del progetto."
title: "Attualità della documentazione"
profile: reference
---

# Attualità della documentazione

Docara può indicare quali pagine di riferimento e quali esempi corrispondono all’API pubblica corrente del progetto. Il controllo è facoltativo. Se ometti `documentation_tracking`, il sito continua a funzionare normalmente.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## Fonti

Il provider integrato `simai_framework` ricava il Core, le utilità, i componenti ordinari e i componenti Smart dal contratto con hash della versione fissata del runtime del Framework. Per le versioni precedenti prive del riferimento al contratto, usa un adattatore compatibile con `rule.json` e segnala che la precisione è limitata. Per un altro progetto, usa `provider: "contract_json"` e un file conforme allo schema `docara.documentation_source.v1`. Il contratto comprende solo chiavi stabili e comportamenti pubblici. La formattazione interna dei sorgenti non modifica l’impronta.

## File descritti da una pagina

Il provider `page_sources` è adatto a codice in qualsiasi linguaggio: una pagina elenca i file che descrive e Docara registra lo SHA-256 del loro contenuto quando la pagina viene accettata. Quando uno di questi file cambia, la pagina riceve lo stato `changed` e il report indica quali file sono cambiati.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: Settings
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots`: nomi delle cartelle di codice, relativi alla cartella del sito (`../ui-source`) o assoluti. Un percorso `root:path` parte da una di queste cartelle; un percorso senza nome di radice parte dalla cartella del sito.
- `routes`: sezioni senza prefisso di lingua. Una pagina della lingua sorgente in queste sezioni senza `sources` riceve lo stato `unbound`. Senza `routes` vengono monitorate tutte le pagine della lingua sorgente.
- Solo la pagina della `source_locale` dichiara `sources`; le traduzioni la seguono tramite il [monitoraggio delle traduzioni](/it/authoring/multilingual-site/).
- `*` e `?` sono ammessi solo nell’ultimo segmento del percorso: `src/view/*.scss`. Un modello che non corrisponde a nessun file e un file mancante danno lo stato `missing`.
- I percorsi sono solo relativi: un percorso assoluto, `..`, `\` e un collegamento simbolico che porta fuori dalla radice interrompono la verifica con un errore.
- I byte del file vengono sottoposti a hash così come sono: anche un commento o una formattazione modificati rendono la pagina `changed`. Elenca i file più specifici possibile.

L’accettazione segue lo stesso piano; la chiave della pagina è il suo indirizzo:

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

Escludi una pagina senza codice indicando il motivo:
`--key=/ru/guide/overview/ --exclude-reason="Panoramica senza codice" --dry-run`.

### Sezioni rigorose

`strict_sections` elenca sezioni senza prefisso di lingua. Una pagina con stato `changed` o `missing` in una di queste sezioni interrompe la build con `DOCUMENTATION_STRICT_SECTION_BLOCKED` e `docara documentation status` termina con un codice diverso da zero. Gli stati `new`, `unverified` e `unbound` e le pagine fuori dalle sezioni rigorose restano nel report e non interrompono la build. Senza `strict_sections` tutto resta un semplice report.

## Stati

- `current`: il sorgente, il Markdown e gli esempi obbligatori sono stati accettati.
- `new` e `changed`: l’entità è nuova oppure il suo contratto pubblico è cambiato.
- `missing` e `missing_example`: manca una pagina o un esempio obbligatorio.
- `unverified`: il Markdown o l’esempio è stato modificato dopo l’accettazione.
- `orphan`: l’entità sorgente non esiste più.
- `excluded`: la documentazione è esclusa intenzionalmente ed è indicato il motivo.
- `unbound`: una pagina in una sezione `page_sources` non dichiara `sources`.

Per `page_sources`, `changed` significa che almeno uno dei file dichiarati è cambiato (elencato in `changed_sources`) e `missing` che un percorso non corrisponde a nessun file (elencato in `missing_sources`).

I conflitti tra chiavi e le associazioni ambigue compaiono tra le segnalazioni diagnostiche, a prescindere dallo stato editoriale.

## Confronto con un rilascio del Framework

Il blocco facoltativo `linkage` di una fonte in `documentation_tracking.sources` collega le pagine al registro delle modifiche di SIMAI Framework secondo lo standard `simai.linkage`. I campi sono `inventory`, `since`, `changes`, `journal`, `usage` e `brought_up_on`. Il comando `docara documentation linkage` elenca le pagine che descrivono componenti modificati a partire dal rilascio `since`, citando la voce del registro. La build scrive gli stessi risultati in `build_<environment>.docara/framework-linkage.json` e prosegue anche in presenza di modifiche. Per i parametri consulta il [riferimento dei comandi](/it/reference/cli/).

## Procedura per un agente

L’agente consulta prima `documentation status` e il risultato specifico di `inspect source`. Poi aggiorna il Markdown e gli esempi condivisi, esegue `validate project`, genera il sito e lancia `verify-static`. Per preparare l’accettazione esegue separatamente `documentation accept --dry-run`. Qualsiasi modifica agli input invalida il piano preparato. Docara svolge queste operazioni localmente senza chiamare servizi IA, accedere alla rete o modificare autonomamente la documentazione.

## Vedi anche

- [Profili di pagina](/it/authoring/page-profiles/) per un’altra verifica facoltativa
- [Sito multilingue](/it/authoring/multilingual-site/) per verificare le traduzioni
- [Comandi CLI](/it/reference/cli/) per i comandi `documentation`
