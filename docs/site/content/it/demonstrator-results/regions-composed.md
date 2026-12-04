---
noindex: true
---

# Rimborsare un pagamento

Puoi rimborsare un pagamento, in tutto o in parte, entro 180 giorni dall’incasso. Ogni rimborso richiede una richiesta distinta e ha un proprio stato.

## Rimborso totale

Invia l’identificativo del pagamento. L’importo rimborsato corrisponderà all’intero pagamento.

```bash {title="Richiesta"}
curl https://api.acme-pay.example/v1/refunds \
  -u "$ACME_TEST_KEY:" \
  -d payment_id=pay_2Hk81
```

## Rimborso parziale

Specifica l’importo nel campo `amount`. La somma dei rimborsi parziali non può superare l’importo del pagamento.

## Stati del rimborso

| Stato | Significato |
|---|---|
| `pending` | La banca sta elaborando il rimborso. |
| `succeeded` | Il denaro è stato inviato al cliente. |
| `canceled` | La banca ha rifiutato il rimborso. |
