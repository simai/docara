---
noindex: true
---

# Componenti del progetto

Questi esempi si trovano nella directory `smart/` del sito. Per usarli non serve modificare il motore di Docara. La pagina è accessibile dall’esempio [Creare un componente per il proprio progetto](/it/examples/extensions/) ed è nascosta nel menu.

## Preparare il comando di installazione

Scegli il sistema operativo, il metodo di installazione, il pacchetto, la versione e le opzioni. Il componente genera un comando da copiare. Non scarica file e non esegue il comando.

:::project.install-builder
{"view":"it","title":"Prepara il comando di installazione","package":"simai/docara","version":"^3.0"}
:::

## Configurare un prodotto

Scegli un piano dall’elenco e seleziona le funzionalità da aggiungere. Il browser aggiorna il totale a ogni modifica. La demo non invia dati e non crea ordini.

:::project.product-configurator
{"view":"it","title":"Configura il prodotto di esempio","base_price":2500,"team_price":4500,"business_price":8000,"currency":"€"}
:::
