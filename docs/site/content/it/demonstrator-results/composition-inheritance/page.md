---
noindex: true
---

# Annullare un pagamento

Puoi annullare un pagamento in stato `pending` finché il cliente non lo ha effettuato. Se ha già pagato, richiedi un rimborso.

## Richiesta

```bash {title="Richiesta"}
curl -X POST https://api.acme-pay.example/v1/payments/pay_2Hk81/cancel \
  -u "$ACME_TEST_KEY:"
```

## Risposta

Il pagamento passa allo stato `canceled` e la pagina di pagamento non è più accessibile.

## Limiti

Puoi annullare un pagamento entro 24 ore dalla creazione. Trascorso questo periodo, viene annullato automaticamente.
