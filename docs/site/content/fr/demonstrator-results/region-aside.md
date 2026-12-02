---
noindex: true
---

# Notifications de paiement

Acme Pay envoie une notification à l’adresse que vous avez indiquée chaque fois qu’un paiement ou un remboursement change de statut. Votre boutique est ainsi informée du paiement sans avoir à interroger l’API.

## Configuration

Indiquez l’URL de réception des notifications dans votre espace client. Elle doit être accessible en HTTPS et renvoyer le code `200` dans un délai de cinq secondes.

## Format des notifications

```json {title="Corps de la requête"}
{
  "event": "payment.succeeded",
  "payment_id": "pay_2Hk81",
  "amount": "1500.00"
}
```

## Nouvelles tentatives

Si votre serveur ne répond pas, Acme Pay renvoie la notification après 1, 5 et 30 minutes, puis toutes les heures pendant 24 heures.
