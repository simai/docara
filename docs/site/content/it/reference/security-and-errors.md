---
description: "Scopri quali percorsi, file e dati Docara rifiuta durante la build, perché si interrompe e dove trovare i codici di errore."
---

# Sicurezza

La build di Docara si interrompe quando non può validare l’input (principio del *fail closed*). Un JSON non valido, un parametro sconosciuto di un componente o un percorso non consentito producono un errore esplicito.

Se parti da un sintomo visibile, consulta [Risoluzione dei problemi](/it/troubleshooting/). Qui trovi i limiti applicati dal motore e i relativi codici.

## Limiti principali

- I percorsi dei file nella configurazione sono relativi e rimangono all’interno della radice del sito.
- La build rifiuta link simbolici al posto della radice, della directory dei testi, del file di blocco o della directory di destinazione.
- L’HTML grezzo viene rimosso e i link non sicuri vengono rifiutati.
- I nomi `_docara` e `.docara` sono riservati.
- La build controlla che due pagine non occupino lo stesso indirizzo prima di svuotare la directory della build precedente.
- I reindirizzamenti ammettono solo percorsi interni per origine e destinazione, senza parametri di query. Solo la destinazione può includere un frammento valido. Collisioni, rinvii allo stesso percorso, catene, cicli e destinazioni inesistenti vengono rifiutati prima di cancellare la build precedente.
- Ogni pagina appartiene al `content_root` di una sola lingua dichiarata e il suo codice lingua compare in `locales`.
- I valori semplici dei parametri dei componenti vengono sottoposti a escape nell’HTML.
- L’indice di ricerca viene validato rispetto allo schema prima di svuotare la destinazione. Nel browser la ricerca accetta solo indirizzi dello stesso sito entro `base_url` e visualizza i risultati come testo.
- `navigation.hidden` e `search.indexed: false` lasciano la pagina accessibile. Il file HTML e i JSON di ricerca restano pubblici. Tieni le informazioni riservate fuori dai sorgenti e dal sito generato.
- La verifica comprende sia i file sia i riferimenti alle ancore. Un `id` HTML duplicato, un frammento inesistente o una codifica percentuale non valida fanno fallire la verifica della build.

## Configurazioni e file rifiutati

Docara accetta dati e identificatori. I valori di configurazione non possono introdurre gestori eseguibili del progetto. La build si interrompe quando incontra:

- un percorso che esce dalla radice tramite `..`, un percorso assoluto o un file incluso dall’esterno delle directory consentite;
- un link simbolico o fisico che oltrepassa i limiti stabiliti, oppure nomi che differiscono solo per maiuscole e minuscole;
- il nome di una classe, una funzione di callback, un modello PHP o un percorso del filesystem nel Markdown o nelle impostazioni;
- HTML o CSS grezzo o un contenuto esterno incorporato senza un’origine esplicitamente autorizzata o un riquadro isolato;
- due proprietari dello stesso spazio dei nomi o file, oppure una sostituzione implicita di un componente del pacchetto;
- un tentativo dei comandi `scaffold`, `qa` o `preview` di scrivere nei file del pacchetto, nel file di blocco, nelle directory generate o all’esterno del progetto;
- un piano di modifica obsoleto o con hash diverso da quello atteso.

La gestione degli errori non modifica file al di fuori della radice verificata del progetto. I messaggi riportano il percorso relativo, il puntatore al campo e la posizione nel file, senza esporre segreti o percorsi assoluti della macchina.

## Ambito della documentazione

La documentazione descrive il processo locale verificato. Il supporto di tutti i componenti di SIMAI Framework, l’operatività completamente offline e la ricerca intelligente sono fuori da questo ambito.

## Codici di errore

Il [riferimento dei codici di errore](/it/reference/errors/) elenca cause e correzioni:

- [Pagine e Markdown](/it/reference/errors/content/) comprende metadati iniziali, blocchi, componenti, link e immagini.
- [Configurazione del sito](/it/reference/errors/site/) comprende reindirizzamenti, lingue, `lang.json`, ricerca, effetti e pagina 404.
- [Aggiornamento di Docara](/it/reference/errors/upgrade/)
- [Verifica della build](/it/reference/errors/verify-static/) spiega le annotazioni di `verify-static`, come `@missing-fragment` e `@duplicate-html-id`.

Usa il codice preciso per individuare la causa. Correggi il file sorgente, ripeti la build e [verifica il risultato](/it/build/verify/). Le modifiche manuali in `build_*` andrebbero perse alla build successiva.
