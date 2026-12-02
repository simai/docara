# Sviluppare Docara

Il [percorso per sviluppatori e agenti IA](/it/development/developer-sdk/#procedura-passo-passo) spiega come individuare una funzionalità, preparare il piano, vedere il risultato, simulare la modifica senza scrivere (`dry-run`), applicarla tramite l’hash del piano e verificarla. Ogni passaggio usa gli stessi servizi interni di Docara.

Questa sezione si rivolge a chi sviluppa il motore. Per creare un sito non occorre modificare il tema: bastano PHP, Composer e Node.js 20 o successivo, come descritto nella [guida rapida](/it/start/quick-start/).

## Guide

- [Primi passi nello sviluppo](/it/development/getting-started/)
- [Architettura](/it/development/architecture/)
- [Composizione dell’interfaccia](/it/development/composition/), inclusi i layout e i blocchi personalizzati del progetto
- [Componenti Smart](/it/development/smart-components/)
- [SDK per sviluppatori e agenti IA](/it/development/developer-sdk/)
- [Test](/it/development/testing/)
- [Esempi per sviluppatori](/it/development/examples/)

## Estendere le funzionalità

Parti dal livello più semplice che risolve il problema: Markdown standard, un componente tipizzato di Docara oppure un componente Smart della versione fissata di SIMAI Framework. Se manca un contratto eseguibile, registra il requisito e indica un’alternativa sicura. Per ogni modifica rispetta lo schema, il manifest del componente e la revisione fissata. Includi test negativi e una verifica nel browser.

Prima di aggiungere un componente Smart disponibile nel Framework, verifica se un elemento più semplice soddisfa già il requisito.

### 1. Valutare il Markdown standard

Usa Markdown quando bastano un titolo, del testo, un link, un elenco, una citazione, un blocco di codice, un’immagine o una piccola tabella.

Per estendere il Markdown standard occorrono test del parser e dell’output, documentazione e un esempio di riferimento per i test. Evita di consentire HTML grezzo per aggirare una funzionalità mancante.

### 2. Aggiungere un componente tipizzato di Docara

Un componente tipizzato è adatto a un blocco semantico riutilizzabile che PHP genera sempre nello stesso modo, come `card`, `steps`, `cta`, `features` o `columns`.

1. Aggiungi una descrizione in `resources/component-catalog/typed/`.
2. Assegna al renderer un nuovo identificatore con numero di versione.
3. Documenta la sintassi ammessa per l’autore e i relativi limiti.
4. Aggiungi un esempio di riferimento e test che verifichino sia un uso valido sia il rifiuto di uno non valido.
5. Aggiungi una pagina Markdown per il componente e verificala con lo stesso PageBuilder.

Il renderer usa soltanto le utilità e i componenti verificati di SIMAI Framework, mantenendo il sistema visivo condiviso.

### 3. Ammettere un componente Smart

Questa procedura serve quando è necessario uno specifico componente di SIMAI Framework con il suo comportamento nel browser.

1. Ottieni dal responsabile del componente il manifest con parametri, stati e revisione immutabile.
2. Registra nel file di blocco del Framework le revisioni del fornitore e del repository sorgente, le risorse e i relativi hash SHA-256.
3. Aggiungi solo metadati Docara che restringano il contratto.
4. Verifica parametri, vincoli, dipendenze, temi, funzionamento da tastiera, adattamento alle dimensioni dello schermo e accessibilità.
5. Aggiungi una pagina Markdown e un esempio di riferimento. Conserva il testo rivolto al pubblico nella documentazione, fuori dal manifest, dalle impostazioni e da `lang.json`.

I metadati Docara non possono ampliare il contratto del manifest né attestare da soli che un componente sia pronto. Consulta le [condizioni per introdurre un componente di SIMAI Framework](/it/development/smart-components/#nuovo-componente-di-simai-framework).

### 4. Registrare un requisito

Se il renderer, il manifest, le risorse o la verifica di accettazione sono ancora in preparazione, crea una voce non eseguibile in `resources/component-catalog/requirements/`.

Indica:

- il responsabile;
- il motivo per cui la funzionalità è indisponibile;
- un’alternativa sicura;
- una condizione di ammissione verificabile;
- lo stato effettivo fra `admission_pending`, `framework_gap` e `deferred`.

La voce rende visibile la funzionalità richiesta. Non abilita l’esecuzione del componente.

### Dichiarare una funzionalità pronta

Per passare a `supported` occorre sostituire la voce del requisito.

1. Rimuovi la voce relativa al requisito.
2. Aggiungi una voce eseguibile nella sede responsabile: tra le funzionalità Markdown, nelle descrizioni dei componenti tipizzati o nei metadati del componente Smart ammesso per la revisione fissata.
3. Aggiungi renderer, test, documentazione ed esempio di riferimento.
4. Controlla la pagina Markdown, il catalogo leggibile dalle applicazioni, la verifica della build e il comportamento nei browser.
5. Attribuisci lo stato soltanto alla funzionalità verificata.

La disponibilità di una funzionalità lascia aperte valutazioni distinte per gli altri componenti e per il rilascio di Docara.
