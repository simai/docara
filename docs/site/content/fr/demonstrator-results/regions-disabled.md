---
noindex: true
---

# Conditions d’utilisation de l’API

Ces conditions s’appliquent à toutes les boutiques qui acceptent des paiements via Acme Pay. Veuillez les lire dans leur intégralité. Le texte occupe toute la largeur de la page, sans menu ni sommaire.

## 1. Clés d’accès

La boutique conserve ses clés d’accès en lieu sûr et ne les transmet jamais au navigateur du client. Si une clé a pu être divulguée, révoquez-la le jour même dans votre espace client.

## 2. Données des clients

Les clients saisissent leur numéro de carte sur la page de paiement d’Acme Pay. Ce numéro ne transite pas par le serveur de la boutique. Celle-ci reçoit uniquement les quatre derniers chiffres et la date d’expiration.

## 3. Limites

Chaque clé permet d’envoyer jusqu’à 100 requêtes par seconde. Au-delà, l’API renvoie le code `429`.
