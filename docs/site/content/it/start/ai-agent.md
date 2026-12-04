---
description: Installa la skill Docara per affidare a un agente IA la creazione del sito, la migrazione delle pagine e le verifiche prima della pubblicazione.
tags: [ia, ai, agente, skill, claude, codex]
---

# Lavorare con un agente IA

La skill Docara insegna a un agente IA a creare un progetto di documentazione, scrivere pagine, integrare componenti e verificare il sito compilato. L’agente lavora nella cartella del progetto seguendo istruzioni in linguaggio naturale. La skill è open source, è distribuita con licenza Apache 2.0 e richiede soltanto Docara.

## Installazione

La skill si trova nella cartella `skills/docara` del repository [simai/ai-skill-docara](https://github.com/simai/ai-skill-docara). Copiala nella cartella delle skill del tuo agente:

```bash
git clone https://github.com/simai/ai-skill-docara.git
# Claude Code
cp -R ai-skill-docara/skills/docara ~/.claude/skills/docara
# Codex
cp -R ai-skill-docara/skills/docara ~/.codex/skills/docara
```

Puoi usarla anche con altri agenti compatibili con il formato [Agent Skills](https://agentskills.io/specification). Consulta la loro documentazione per individuare la cartella delle skill. Per compilare servono gli stessi strumenti utilizzati senza agente: [PHP, Composer e Node.js](/it/start/templates/).

## Quali attività affidare all’agente?

L’agente seleziona la skill se nel progetto trova `docara.json` o se menzioni Docara nella richiesta. Puoi chiedergli, ad esempio:

- «Crea un sito di documentazione per la mia libreria in italiano e in inglese.»
- «Migra la documentazione dalla cartella `docs/` a Docara e configura il menu.»
- «Aggiungi una pagina di installazione con una scheda per ogni sistema operativo.»
- «Aggiorna Docara e verifica che la compilazione del sito riesca.»
- «La compilazione fallisce. Trova la causa e correggila.»

L’agente consulta `docara capabilities --json` per conoscere i comandi disponibili nella versione installata e indica le modifiche e le verifiche effettuate.

## Pubblicazione

L’agente compila il sito, esegue `verify-static` e mostra il risultato a un indirizzo locale. La cartella `build_production/` contiene il sito pronto per un [hosting statico](/it/build/publish/). Le credenziali, il backup e l’autorizzazione a pubblicare sul server di produzione restano sotto il tuo controllo.

## Il file AGENTS.md

Alla creazione del progetto, `init` aggiunge `AGENTS.md`, che descrive le convenzioni di scrittura e i comandi di verifica. Un agente può consultarlo anche senza la skill Docara. La skill aggiunge istruzioni su configurazione, componenti, aggiornamenti e diagnosi degli errori.

## Vedi anche

- [Guida rapida](/it/start/quick-start/): segui gli stessi passaggi senza un agente.
- [SDK per sviluppatori](/it/development/developer-sdk/): comandi con output JSON e server MCP per l’agente.
- [Qualità della documentazione](/it/authoring/documentation-quality/): verifica i contenuti scritti dall’agente.
