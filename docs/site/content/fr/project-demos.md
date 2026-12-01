---
noindex: true
---

# Exemples de composants propres au projet

Ces exemples se trouvent dans le répertoire `smart/` du site. Vous pouvez les intégrer sans modifier le moteur de Docara. Cette page est accessible depuis l’exemple [Créer un composant pour son projet](/fr/examples/extensions/). Elle est masquée dans le menu.

## Préparer une commande d’installation

Choisissez le système d’exploitation, le mode d’installation, le paquet, sa version et les options. Le composant prépare une commande que vous pouvez copier. Il ne télécharge rien et n’exécute pas la commande.

:::project.install-builder
{"view":"fr","title":"Préparer la commande d’installation","package":"simai/docara","version":"^3.0"}
:::

## Configurer un produit

Choisissez une formule dans la liste, puis cochez les options souhaitées. Le navigateur recalcule le total à chaque changement. Cette démonstration ne transmet aucune donnée et ne passe aucune commande.

:::project.product-configurator
{"view":"fr","title":"Configurer le produit de démonstration","base_price":2500,"team_price":4500,"business_price":8000,"currency":"€"}
:::
