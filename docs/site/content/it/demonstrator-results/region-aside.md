---
noindex: true
---

# Notifiche di pagamento

Acme Pay invia una notifica al tuo indirizzo ogni volta che cambia lo stato di un pagamento o di un rimborso. Il negozio riceve così la conferma senza interrogare l’API.

## Configurazione

Inserisci l’indirizzo per le notifiche nella tua area personale. Deve essere raggiungibile tramite HTTPS e rispondere con il codice `200` entro cinque secondi.

## Formato della notifica

```json {title="Corpo della richiesta"}
{
  "event": "payment.succeeded",
  "payment_id": "pay_2Hk81",
  "amount": "1500.00"
}
```

## Nuovi tentativi di invio

Se il server non risponde, Acme Pay ritenta dopo 1, 5 e 30 minuti, poi ogni ora per 24 ore.
