---
noindex: true
---

# Ricevere il primo pagamento

Crea un pagamento, indirizza il cliente alla pagina di pagamento e attendi la notifica dell’esito. Per la prova basta una chiave di test: non verrà addebitato alcun importo.

## 1. Crea un pagamento

```bash {title="Richiesta"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=1500.00 \
  -d currency=RUB \
  -d return_url=https://shop.example/thanks
```

La risposta contiene l’indirizzo della pagina di pagamento nel campo `confirmation_url`. Invia l’indirizzo al cliente.

## 2. Attendi l’esito

| Stato | Significato |
|---|---|
| `pending` | Il cliente non ha ancora pagato. |
| `succeeded` | Il pagamento è stato ricevuto. |
| `canceled` | Il cliente ha annullato l’operazione o il tempo è scaduto. |

:::alert {type=info}
#### Non occorre interrogare l’API

Lo stato viene inviato al tuo indirizzo per le notifiche.
:::
