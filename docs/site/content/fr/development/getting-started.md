---
description: "Préparer une copie de travail du moteur Docara, choisir les vérifications à exécuter et construire la documentation."
---

# Commencer à développer Docara

Ce guide s’adresse aux personnes qui modifient le moteur Docara. Pour créer un site de documentation, suivez le [démarrage rapide](/fr/start/quick-start/).

## Préparer une copie de travail

1. Récupérez le dépôt et placez-vous à sa racine.
2. Vérifiez que vous utilisez PHP 8.2 ou une version ultérieure.
3. Installez les versions exactes des dépendances consignées dans le fichier de verrouillage.

```bash
composer install
composer validate --strict --no-check-publish
```

Les vérifications de compilation nécessitent Node.js 20 ou ultérieur. La copie de travail contient la distribution de SIMAI Framework à la révision requise. Si Node.js ne figure pas dans `PATH`, définissez `DOCARA_NODE_BINARY`. La variable facultative `DOCARA_SIMAI_UI_ROOT` permet d’utiliser une autre distribution conforme à la même spécification Recipe. Le site ne nécessite pas d’installation séparée de dépendances npm.

## Exécuter les vérifications ciblées

Choisissez d’abord les tests du module responsable du contrat que vous modifiez. Pour le Markdown portable, les composants et la sortie statique, lancez :

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/PortableSiteBuilderTest.php
```

Exécutez ensuite la suite complète, de manière séquentielle :

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
git diff --check
```

## Construire la documentation

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../docara serve production --host=localhost --port=8000 --no-build
```

Ouvrez le site en HTTP et testez le parcours modifié au clavier, à des largeurs de 1440, 768 et 390 px, dans les thèmes clair et sombre. Arrêtez la prévisualisation avec `Ctrl+C`.

## Préparer la modification pour validation

- Séparez le correctif d’une livraison, d’une publication ou d’une modification dans le dépôt responsable de SIMAI Framework.
- Ajoutez des tests positifs et négatifs avant de relever le statut de prise en charge.
- Gardez le JSON canonique comme référence, sans l’adapter au HTML généré.
- Comparez deux compilations propres pour vérifier qu’elles produisent le même résultat.
- Fournissez le SHA exact du commit et précisez le périmètre validé.

Un test réussi ne suffit pas à valider la mise en production, la publication ou l’ensemble des composants.
