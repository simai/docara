---
noindex: true
---

# Démarrage rapide

En dix minutes, vous pouvez encaisser un premier paiement de test. Vous allez obtenir une clé, créer un paiement et vérifier la notification.

## 1. Obtenir une clé de test

Dans votre espace client, ouvrez la rubrique « Clés » et cliquez sur « Créer une clé de test ». La clé commence par `test_`.

## 2. Créer un paiement

```bash {title="Requête"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=100.00 \
  -d currency=RUB
```

## 3. Payer avec une carte de test

Ouvrez l’adresse `confirmation_url` renvoyée dans la réponse. Saisissez le numéro de carte `4111 1111 1111 1111` et une date d’expiration future de votre choix.
