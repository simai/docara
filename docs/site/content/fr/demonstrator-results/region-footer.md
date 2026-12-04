---
noindex: true
---

# Codes d’erreur de l’API

En cas d’échec, l’API renvoie un code HTTP et un objet `error` qui contient un code exploitable par votre application et une explication.

| Code | HTTP | Marche à suivre |
|---|---|---|
| `invalid_amount` | 400 | Transmettez le montant sous forme de chaîne avec deux chiffres après le point décimal. |
| `invalid_key` | 401 | Vérifiez que la clé correspond au mode utilisé (test ou production). |
| `payment_not_found` | 404 | Vérifiez l’identifiant du paiement. |
| `rate_limited` | 429 | Renvoyez la requête après le délai indiqué dans l’en-tête `Retry-After`. |
