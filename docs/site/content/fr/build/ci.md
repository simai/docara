---
description: "Générer et vérifier un site Docara à chaque modification avec les commandes de CI et un workflow GitHub Actions pour GitHub Pages."
tags: [ci, github-actions, github-pages, verification]
---

# Générer le site en intégration continue

À chaque modification, la chaîne d’intégration continue génère le site à partir d’une copie propre et le vérifie avant publication. Si Docara rencontre une erreur, la commande renvoie un code de sortie différent de zéro et la CI signale l’échec.

## Prérequis sur le serveur de génération

- PHP 8.2 ou ultérieur avec les extensions `ctype`, `dom`, `intl`, `json`, `libxml` et `mbstring` ;
- Composer ;
- Node.js 20 ou ultérieur.

Le site généré est entièrement statique. L’hébergement peut donc se passer de PHP et de Node.js.

## Commandes pour tout système de CI

Vous pouvez utiliser ces commandes avec GitHub Actions, GitLab CI, Jenkins ou dans un script sur votre propre serveur. Exécutez-les à la racine du projet, là où se trouvent `docara.json` et `composer.json`.

```bash
composer install --no-interaction --prefer-dist
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/simai/docara/scripts/verify-page-weight.php build_production
```

| Étape | Effet |
| --- | --- |
| `composer install` | Installe la version de Docara enregistrée dans `composer.lock`. |
| `build production` | Génère le site et signale toute erreur dans les pages ou les réglages. |
| `verify-static` | Vérifie les liens, les fichiers, l’index de recherche et les données internes du site généré. |
| `qa report --min-score=80` | Fait échouer le contrôle si la documentation obtient moins de 80 points sur 100. |
| `verify-page-weight.php` | Fait échouer le contrôle si une page ou une image dépasse la taille autorisée. |

Les deux dernières étapes sont facultatives. Vous pouvez enregistrer le seuil de qualité dans le champ `quality.min_score` de `docara.authoring.json`. Voir [Qualité de la documentation](/fr/authoring/documentation-quality/). Pour définir les limites de taille dans un fichier, passez `--config=page-weight.json`, comme indiqué dans la section [Poids des pages](/fr/build/verify/#poids-des-pages).

Une fois toutes les étapes réussies, publiez uniquement le répertoire `build_production`.

## GitHub Actions et GitHub Pages

Ce workflow génère le site à chaque modification de la branche `main` et le publie sur GitHub Pages. La documentation de Docara utilise le même principe.

Avant la première exécution, ouvrez **Settings → Pages** dans le dépôt GitHub et sélectionnez **GitHub Actions** comme source de publication. Enregistrez ensuite le fichier `.github/workflows/docs.yml` :

```yaml {title=".github/workflows/docs.yml"}
name: Documentation

on:
  push:
    branches: [main]
  pull_request:
  workflow_dispatch:

permissions:
  contents: read

concurrency:
  group: pages
  cancel-in-progress: false

jobs:
  build:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@11d5960a326750d5838078e36cf38b85af677262
      - id: pages
        uses: actions/configure-pages@45bfe0192ca1faeb007ade9deae92b16b8254a0d # v6.0.0
      - uses: shivammathur/setup-php@f3e473d116dcccaddc5834248c87452386958240
        with:
          php-version: "8.3"
          coverage: none
          tools: composer
      - run: composer install --no-interaction --prefer-dist
      - uses: actions/setup-node@49933ea5288caeca8642d1e84afbd3f7d6820020 # v4.4.0
        with:
          node-version: "24"
      - name: Configurer l’adresse du site
        env:
          BASE_PATH: ${{ steps.pages.outputs.base_path }}
          SITE_URL: ${{ steps.pages.outputs.base_url }}
        run: |
          jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
            '.base_url = $base | .site_url = $site' docara.json > docara.json.ci
          mv docara.json.ci docara.json
      - run: php vendor/bin/docara build production
      - run: php vendor/bin/docara verify-static build_production
      - uses: actions/upload-pages-artifact@fc324d3547104276b827a68afc52ff2a11cc49c9 # v5.0.0
        with:
          path: build_production

  deploy:
    if: github.event_name != 'pull_request'
    needs: build
    runs-on: ubuntu-latest
    permissions:
      pages: write
      id-token: write
    environment:
      name: github-pages
      url: ${{ steps.deployment.outputs.page_url }}
    steps:
      - id: deployment
        uses: actions/deploy-pages@368f82528645a54fb793d4d04e342629a3f51346 # v5.0.1
```

Trois points méritent une attention particulière :

- **Adresse du site.** Un site de projet GitHub Pages est généralement servi dans un sous-répertoire à l’adresse `https://<propriétaire>.github.io/<dépôt>/`. L’étape « Configurer l’adresse du site » récupère cette adresse auprès de GitHub et renseigne `base_url` et `site_url` pour la génération en CI. Le fichier `docara.json` du dépôt conserve `"base_url": "/"` pour le travail local. Avec un domaine personnalisé, GitHub renvoie un chemin vide et le site est généré pour la racine du domaine. Voir [Adresse du site](/fr/settings/site-address/).
- **Demandes de fusion.** Lors d’un événement `pull_request`, la génération et la vérification ont lieu. La condition `if` du job `deploy` empêche la publication.
- **Versions des actions.** Chaque action est référencée par un commit précis. Une nouvelle version de l’action ne modifie donc pas le workflow existant. Mettez ces références à jour lorsque vous décidez d’adopter une nouvelle version.

## En cas d’échec

Docara affiche un code d’erreur entre crochets. Cherchez-le dans la [référence des codes d’erreur](/fr/reference/errors/) pour trouver la cause et la correction. Pour reproduire le problème sur votre machine, exécutez les mêmes commandes en commençant par `composer install`.

| Symptôme | Cause et solution |
| --- | --- |
| La génération échoue en CI mais réussit en local. | Les versions de Docara diffèrent. Ajoutez `composer.lock` au dépôt et installez les dépendances avec `composer install`. La commande `composer update` peut sélectionner d’autres versions. |
| Les vérifications réussissent, mais le site publié n’a pas de styles et ses liens mènent aux mauvaises adresses. | `verify-static` vérifie le site relativement à son propre `base_url`. Contrôlez l’étape de configuration de l’adresse et assurez-vous que `base_url` correspond au chemin de publication réel. |
| `QUALITY_SCORE_BELOW_MINIMUM` | Le score de qualité est inférieur au seuil. Lancez `qa report` en local et corrigez les pages que le rapport classe en priorité. |

## Voir aussi

- [Vérifier le site généré](/fr/build/verify/)
- [Hébergement](/fr/build/hosting/)
- [Publication et retour en arrière](/fr/build/publish/)
- [Adresse du site](/fr/settings/site-address/)
