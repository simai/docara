---
description: "Aggiungi un componente interattivo al sito con una directory smart/ che contiene la descrizione, il modello, lo script e gli stili."
---

# Creare un componente per il proprio progetto

Il sito può aggiungere componenti alle funzionalità integrate. Qui trovi un generatore di comandi di installazione, un configuratore di piani e i link nel piè di pagina. I componenti risiedono nella directory `smart/` del sito e si possono usare senza modificare Docara.

::::example {src="/it/project-demos/" label="Risultato"}
### Markdown della pagina

:::code {src="../project-demos.md" lang=markdown highlight="13-15,21-23"}
:::

### manifest.json

:::code {src="../../../smart/project.install-builder/manifest.json" lang=json highlight="18-32"}
:::

### view/default.json

:::code {src="../../../smart/project.install-builder/view/default.json" lang=json}
:::

### template/default.php

:::code {src="../../../smart/project.install-builder/template/default.php" lang=php}
:::
::::

Nell’anteprima cambia sistema operativo o versione. Il comando di installazione si aggiorna subito. Seleziona «Copia» per copiarlo.

## Come funziona

1. Ogni componente ha una directory in `smart/` con un nome nel formato `project.nome`.
2. Il file `manifest.json` descrive i parametri (`props`), gli spazi per gli elementi annidati (`slots`) e i file di stile e script del componente.
3. Il file `view/default.json` compone l’interfaccia con elementi di SIMAI Framework: elenchi a discesa `ui.dropdown`, campi `ui.input` e caselle di controllo `ui.checkbox`. Le etichette italiane si trovano in `view/it.json`, selezionato dalla pagina con il parametro `"view":"it"`.
4. Il file `template/default.php` contiene il markup che Docara genera durante la build. Lo script in `assets/` gestisce le interazioni nel browser.

Nella pagina puoi richiamare il componente come gli altri componenti di SIMAI Framework:

:::code {src="../project-demos.md" lang=markdown lines="13-15"}
:::

## Cosa puoi modificare

| File | Cosa puoi modificare |
|---|---|
| `manifest.json` | Parametri del componente ed elementi annidati consentiti |
| `view/default.json` | Elementi interni ed etichette |
| `template/default.php` | Markup attorno agli elementi |
| `assets/*.css`, `assets/*.js` | Aspetto e comportamento nel browser |

I componenti dell’esempio non trasmettono dati in rete. Il primo prepara il comando e il configuratore calcola il totale nel browser.

## Vedi anche

- [Componenti di SIMAI Framework](/it/components/simai-framework/smart-ui/)
- [Il piè di pagina](../region-footer/)
