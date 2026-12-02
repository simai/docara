---
noindex: true
---

# Encaisser son premier paiement

Créez un paiement, dirigez le client vers la page de paiement et attendez la notification du résultat. Une clé de test suffit pour cet essai. Aucun montant ne sera débité.

## 1. Créer un paiement

```bash {title="Requête"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=1500.00 \
  -d currency=RUB \
  -d return_url=https://shop.example/thanks
```

La réponse contient l’adresse de la page de paiement dans le champ `confirmation_url`. Communiquez cette adresse au client.

## 2. Attendre le résultat

| Statut | Signification |
|---|---|
| `pending` | Le client n’a pas encore payé. |
| `succeeded` | Le paiement a été encaissé. |
| `canceled` | Le client a annulé le paiement ou le délai a expiré. |

:::alert {type=info}
#### Inutile d’interroger l’API

Acme Pay envoie le statut à votre adresse de notification.
:::
