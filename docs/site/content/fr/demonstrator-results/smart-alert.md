---
noindex: true
---

# Mode test

En mode test, l’API fonctionne comme en production.
Aucun montant n’est débité et les notifications sont envoyées uniquement à l’adresse de test.

:::ui.alert
{"type":"warning","variant":"outlined","title":"Aucun montant ne sera débité","supporting-text":"Les paiements effectués avec une clé de test ne sont jamais transmis à la banque. Avant la mise en service, remplacez cette clé par une clé de production.","closable":false,"aria-label":"Mode test : aucun montant ne sera débité"}
:::

## Passer en production

Créez une clé de production dans votre espace client et remplacez la clé de test par cette nouvelle clé dans les paramètres de votre boutique.
