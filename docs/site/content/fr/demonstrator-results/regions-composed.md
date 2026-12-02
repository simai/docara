---
noindex: true
---

# Rembourser un paiement

Vous pouvez rembourser tout ou partie d’un paiement dans les 180 jours qui suivent son règlement. Chaque remboursement fait l’objet d’une requête distincte et possède son propre statut.

## Remboursement intégral

Transmettez l’identifiant du paiement. Le montant remboursé sera égal au montant du paiement.

```bash {title="Requête"}
curl https://api.acme-pay.example/v1/refunds \
  -u "$ACME_TEST_KEY:" \
  -d payment_id=pay_2Hk81
```

## Remboursement partiel

Précisez le montant dans le champ `amount`. Le total des remboursements partiels ne peut pas dépasser le montant du paiement.

## Statuts du remboursement

| Statut | Signification |
|---|---|
| `pending` | La banque traite encore le remboursement. |
| `succeeded` | Les fonds ont été envoyés au client. |
| `canceled` | La banque a refusé le remboursement. |
