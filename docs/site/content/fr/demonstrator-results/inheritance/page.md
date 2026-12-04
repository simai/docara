---
noindex: true
---

# L’objet Payment

Un paiement conserve le montant, la devise, le statut et l’historique des modifications. La réponse à la demande de création du paiement et les notifications contiennent tous ses champs.

| Champ | Type | Exemple | Description |
|---|---|---|---|
| `id` | chaîne | `pay_2Hk81` | Identifiant du paiement |
| `amount` | chaîne | `1500.00` | Montant avec deux chiffres après le point décimal |
| `currency` | chaîne | `RUB` | Code de devise ISO 4217 |
| `status` | chaîne | `succeeded` | `pending`, `succeeded` ou `canceled` |
| `created_at` | date et heure | `2026-11-02T10:15:00Z` | Date et heure de création en UTC |
| `confirmation_url` | chaîne | `https://pay.acme-pay.example/c/2Hk81` | Page de paiement destinée au client |
