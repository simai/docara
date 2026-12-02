---
noindex: true
---

# Condizioni di utilizzo dell’API

Queste condizioni si applicano a tutti i negozi che accettano pagamenti tramite Acme Pay. Leggile per intero. Il testo occupa tutta la larghezza della pagina, senza menu né indice.

## 1. Chiavi di accesso

Il negozio deve custodire le chiavi e non trasmetterle al browser del cliente. Se sospetti che una chiave sia stata divulgata, revocala nell’area personale il giorno stesso.

## 2. Dati dei clienti

Il cliente inserisce il numero della carta nella pagina di pagamento di Acme Pay. Il numero non transita sul server del negozio, che riceve solo le ultime quattro cifre e la data di scadenza.

## 3. Limiti

Ogni chiave consente al massimo 100 richieste al secondo. Se superi il limite, l’API risponde con il codice `429`.
