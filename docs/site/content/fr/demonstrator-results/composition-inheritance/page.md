---
noindex: true
---

# Annuler un paiement

Vous pouvez annuler un paiement au statut `pending` tant que le client ne l’a pas réglé. Si le paiement a déjà été effectué, créez un remboursement.

## Requête

```bash {title="Requête"}
curl -X POST https://api.acme-pay.example/v1/payments/pay_2Hk81/cancel \
  -u "$ACME_TEST_KEY:"
```

## Réponse

Le paiement passe au statut `canceled` et la page de paiement devient inaccessible.

## Délai d’annulation

Vous disposez de 24 heures après la création du paiement pour l’annuler. Passé ce délai, l’annulation est automatique.
