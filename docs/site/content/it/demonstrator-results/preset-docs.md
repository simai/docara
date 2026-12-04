---
noindex: true
---

# Guida rapida

In dieci minuti puoi ricevere il primo pagamento di prova: ottieni una chiave, crea il pagamento e verifica la notifica.

## 1. Ottieni una chiave di prova

Nella tua area personale apri «Chiavi» e seleziona «Crea chiave di prova». La chiave inizia con `test_`.

## 2. Crea un pagamento

```bash {title="Richiesta"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=100.00 \
  -d currency=RUB
```

## 3. Paga con una carta di prova

Apri l’indirizzo `confirmation_url` restituito nella risposta. Inserisci il numero di carta `4111 1111 1111 1111` e una data di scadenza futura.
