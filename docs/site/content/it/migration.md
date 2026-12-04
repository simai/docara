# Migrare un sito esistente

Per migrare un sito creato con un altro generatore, crea una directory per il nuovo progetto Docara e trasferisci i contenuti supportati. Confronta i due siti prima di sostituire quello pubblicato.

Se usi già Docara 2.x, puoi mantenere la directory del progetto. Segui la procedura [Aggiornare da 2.x a 3.0](/it/build/update/#aggiornare-da-2-x-a-3-0).

## Procedura di migrazione

1. Annota la revisione di partenza, conserva una build funzionante ed elenca gli URL pubblici.
2. Esegui `docara init` in una directory vuota per creare il progetto.
3. Trasferisci i file Markdown e le risorse del progetto. Riporta le impostazioni in `docara.json`, `section.json` e `<page>.page.json`.
4. Inserisci i vecchi URL pubblici in `redirects.json`.
5. Esegui `build production` e poi `verify-static build_production`.
6. Apri entrambi i siti via HTTP e confronta contenuti, percorsi, ricerca, temi e comportamento alle diverse larghezze dello schermo.
7. Crea una copia di sicurezza della directory pubblicata e prova la procedura di ripristino.

I componenti registrati e SIMAI Framework generano l’interfaccia del nuovo sito. Puoi quindi lasciare nel vecchio progetto il codice, i modelli e la procedura di build del frontend.

:::ui.alert
{"type":"info","variant":"default","title":"La migrazione richiede un trasferimento esplicito","supporting-text":"Il comando init crea un progetto. I contenuti della directory esistente vanno trasferiti a parte.","closable":false,"aria-label":"La migrazione si svolge in una nuova directory"}

:::
