---
description: "Mettre Docara à jour avec upgrade, vérifier la version candidate, revenir en arrière hors ligne ou migrer manuellement de la version 2.x à la version 3.0."
tags: [upgrade, update, rollback, migration-3]
---

# Mettre Docara à jour

Lancez la mise à jour depuis le répertoire du projet. Docara ne se met pas à jour en arrière-plan. Les commandes de génération et de prévisualisation fonctionnent sans connexion réseau.

## Mise à jour courante

```bash
git status --short
php vendor/bin/docara upgrade
```

Docara effectue les opérations suivantes :

1. Il vérifie l’environnement Composer du projet, PHP, la liste des fichiers gérés par le paquet, le verrouillage de SIMAI Framework et les transactions en suspens.
2. Il sélectionne la version stable la plus récente autorisée par `composer.json` parmi les versions mineures et correctives de la branche majeure actuelle.
3. Il prépare une installation candidate dans `.docara/upgrades/<id>/`.
4. Sur une copie isolée du projet, il exécute avec cette installation `doctor` et `validate project`, synchronise le moteur, génère le site de production et lance `verify-static`.
5. Il vérifie une seconde fois les empreintes de toutes les entrées.
6. Une fois les vérifications réussies, il remplace les dépendances, le moteur et la version générée du site.

Si une étape échoue, Docara restaure localement le fichier `composer.lock`, le répertoire `vendor/`, le moteur et la dernière version vérifiée du site. L’opération préserve le Markdown, les exemples, les ressources, les réglages, les traductions, les sources des composants Smart et du design ainsi que le verrouillage du framework.

## Vérifier et appliquer un plan précis

```bash
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.6.0 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
```

L’option `--to` attend un numéro de version stable exact au format `X.Y.Z`. Les branches, `dev`, `latest`, les plages de versions et les préversions sont refusés. La cible doit appartenir à la même version majeure et respecter la contrainte Composer du projet. Le plan devient caduc si vous modifiez `composer.json`, `composer.lock`, le moteur, les contenus, les exemples, les ressources, les réglages, le verrouillage du framework ou la précédente version vérifiée du site.

## Revenir en arrière hors ligne

```bash
php vendor/bin/docara upgrade --rollback=latest
# ou indiquez le rollback_id renvoyé par apply
php vendor/bin/docara upgrade --rollback=<id>
```

Avant d’appliquer le plan, Docara conserve localement les deux jeux de dépendances. La restauration fonctionne donc sans accès à Packagist ni à un autre service externe. Si l’environnement d’exécution a changé depuis l’application du plan, Docara interrompt la restauration automatique pour préserver les modifications ultérieures.

## Changer de version majeure

La commande `upgrade` reste dans la version majeure actuelle. Si vous demandez par exemple `upgrade --to=3.0.0` dans un projet sous Docara 2.x, elle renvoie `MAJOR_UPGRADE_REQUIRED`. Suivez la procédure pour [passer de la version 2.x à la version 3.0](#passer-de-la-version-2-x-à-la-version-3-0).

## Ancien projet sans manifeste des fichiers gérés

Docara conserve l’ancien moteur à son emplacement. Si le projet contient déjà de la documentation mais n’a pas encore de répertoire `.docara/engine`, installez l’environnement d’exécution dans le projet, puis autorisez explicitement le paquet à gérer le moteur. Cette opération ne se fait qu’une fois :

```bash
composer require simai/docara:^3.0
php vendor/bin/docara capabilities --json
php vendor/bin/docara update --dry-run --adopt --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --verify --json
php vendor/bin/docara upgrade --check --json
```

Consultez les opérations prévues avant de lancer `--apply`. L’adoption crée uniquement le répertoire `.docara/engine` géré par le paquet et préserve le Markdown, les réglages, les exemples et les ressources. Si vous lancez d’abord `upgrade`, Docara renvoie `UPGRADE_ENGINE_ADOPTION_REQUIRED` et indique cette procédure. Une fois le moteur adopté, utilisez `upgrade` pour les mises à jour compatibles.

## Synchronisation du moteur avec `update`

La commande `update` synchronise le répertoire `.docara/engine` avec la version exacte du paquet déjà installée. Elle s’appuie sur le manifeste vérifiable des fichiers gérés par le paquet.

```bash
php vendor/bin/docara update --verify --json
php vendor/bin/docara update --dry-run --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --rollback=latest
```

Sans option d’action, `update` exécute `--verify`. Elle ne lance pas Composer et conserve le verrouillage des dépendances. Évitez toute modification manuelle de `.docara`, de `vendor/` ou de `build_production`. Une empreinte lie `--dry-run` et `--apply` au même plan immuable.

La commande désactivée `init --update` renvoie une erreur et rappelle les trois étapes à suivre : `update --verify`, puis `--dry-run` et enfin `--apply` explicite.

## Passer de la version 2.x à la version 3.0

Docara 3.0 inaugure une nouvelle version majeure. Pour mettre à jour un projet 2.x, suivez les étapes ci-dessous. Elles préservent le Markdown, les réglages, les traductions et les ressources du projet.

### Principaux changements

#### SIMAI Framework est inclus dans le paquet

Docara 3.0 embarque une révision précise de SIMAI Framework issue du dépôt public `simai/ui`, avec l’environnement d’exécution Composition Recipe. Core provient de `distr/` et Smart de `distr/smart/` dans le même commit. Les révisions livrées sont les suivantes.

`ui-82fc0ba882ba` pour Docara 3.0.0 à 3.0.5, `ui-25beeb814ae8` pour Docara 3.1.0 à 3.5.0, `ui-32c7a64e4575` pour Docara 3.6.0 à 3.9.1, `ui-7153f7a9c092` pour Docara 3.10.0 à 3.11.1.

`ui-c3015f76bcc2` pour Docara 3.12.0 à 3.12.2, `ui-2a671352d67b` pour Docara 3.13.0 à 3.13.1, `ui-b4a77681f0a7` pour Docara 3.14.0 à 3.14.2, `ui-7fb26d395af2` pour Docara 3.14.3.

`ui-141822273efe` pour Docara 3.15.0 à 3.17.0, `ui-dc9fc39aeb26` pour Docara 3.18.0 à 3.19.0, `ui-73df5d1b4d4c` pour Docara 3.20.0, `ui-da57c86bfa12` pour Docara 3.21.0 à 3.22.0, `ui-23a7f858ed53` pour les versions ultérieures.

Vous pouvez retirer `DOCARA_SIMAI_UI_ROOT` et `SIMAI_UI_ROOT` de l’environnement de génération et de la CI. Une copie externe du framework est désormais facultative. Ces variables servent à sélectionner une autre distribution qui implémente la même spécification Recipe.

Node.js 20 ou ultérieur reste nécessaire sur la machine de génération pour exécuter les recettes. Si `node` ne figure pas dans `PATH`, indiquez son emplacement avec `DOCARA_NODE_BINARY`. Le site généré reste statique.

#### Verrouillage du framework dans le projet

- Le fichier `simai-framework.lock.json` livré avec Docara 2.18 est directement compatible avec la distribution incluse dans le paquet.
- Si le verrou indique une révision Smart plus ancienne, Docara utilise l’ancienne copie portable de Smart. Pour utiliser la distribution du paquet, remplacez le fichier du projet par `vendor/simai/docara/stubs/portable/simai-framework.lock.json`.

#### Composants `sf-admin-menu` et `sf-table`

Les composants `sf-admin-menu` et `sf-table` sont passés de la distribution libre de SIMAI Framework au paquet commercial de composants SIMAI. Adaptez les pages qui les utilisent. Par exemple, vous pouvez remplacer `sf-table` par un [tableau Markdown](/fr/authoring/markdown/#tableaux).

#### Création de projet et ligne de commande

- `docara init` accepte `--template=minimal|showcase` et `--lang=en|ru`. Par défaut, le modèle `minimal` en anglais crée une page d’accueil, une page sur la rédaction et une page sur les composants. Le site comporte une seule langue et ses chemins n’ont pas de préfixe. Pour créer le catalogue de composants, utilisez `init . --template=showcase --lang=ru`. Voir le [démarrage rapide](/fr/start/quick-start/).
- `docara` sans argument et `docara list` sans type affichent la liste des commandes. `docara --version` affiche la version. Consultez la [référence de la CLI](/fr/reference/cli/) pour la liste complète.

#### Fichiers générés

- Les ressources communes sont publiées une seule fois dans `<base_url>_docara/`. Elles ne sont plus dupliquées sous chaque préfixe de langue, par exemple `/ru/_docara/`.
- Les textes intégrés par Docara suivent la langue de la page : en-têtes des tableaux de la référence des schémas, texte de l’index Atlas, titre par défaut de `internal_preview` et légende de l’exemple du modèle de projet. L’anglais sert de langue de repli.
- Dans `_docara/component-catalog.json`, le champ `metadata` de chaque entrée contient `release` (version de Docara) ainsi que les liens `source_url` et `history_url` vers le tag de la version. Adaptez les outils externes qui lisaient les anciens champs `revision`, `author` ou `changed_at`.

#### Prérequis

Le fichier `composer.json` du paquet exige PHP 8.2 ou ultérieur et les extensions `ctype`, `dom`, `intl`, `json`, `libxml` et `mbstring`. Composer refuse d’installer Docara 3.0 si l’une de ces extensions manque.

### Procédure de migration

Exécutez ces étapes depuis le répertoire du projet.

#### 1. Sauvegarder l’état actuel

```bash
git status --short
```

Validez ou mettez de côté les modifications en cours. Conservez le dernier `build_production` vérifié pour pouvoir le restaurer.

#### 2. Installer Docara 3.0

```bash
composer require simai/docara:^3.0 -W
```

L’option `-W` autorise Composer à mettre à jour les dépendances de Docara en même temps que le paquet.

#### 3. Synchroniser le moteur du projet

```bash
php vendor/bin/docara update --verify
php vendor/bin/docara update --dry-run
php vendor/bin/docara update --apply
```

`--verify` contrôle les fichiers gérés par le paquet, `--dry-run` détaille les opérations prévues et `--apply` applique le plan de manière atomique à `.docara/engine`. Les contenus, `docara.json` et les réglages des sections et des pages sont conservés. Si le projet ne dispose pas encore du manifeste, ajoutez `--adopt` à la simulation. Voir [Ancien projet sans manifeste des fichiers gérés](#ancien-projet-sans-manifeste-des-fichiers-gérés).

#### 4. Vérifier le verrouillage du framework

Lisez la valeur de `runtime.pair_id` dans `simai-framework.lock.json` :

```bash
php -r 'echo json_decode(file_get_contents("simai-framework.lock.json"), true)["runtime"]["pair_id"], PHP_EOL;'
```

Valeurs reconnues : `ui-23a7f858ed53` (version actuelle), `ui-da57c86bfa12` (Docara 3.21.0 à 3.22.0), `ui-73df5d1b4d4c` (Docara 3.20.0), `ui-dc9fc39aeb26` (Docara 3.18.0 à 3.19.0), `ui-141822273efe` (Docara 3.15.0 à 3.17.0), `ui-7fb26d395af2` (Docara 3.14.3), `ui-b4a77681f0a7` (Docara 3.14.0 à 3.14.2), `ui-2a671352d67b` (Docara 3.13.0 à 3.13.1), `ui-c3015f76bcc2` (Docara 3.12.0 à 3.12.2), `ui-7153f7a9c092` (Docara 3.10.0 à 3.11.1), `ui-32c7a64e4575` (Docara 3.6.0 à 3.9.1), `ui-25beeb814ae8` (Docara 3.1.0 à 3.5.0), `ui-82fc0ba882ba` (Docara 3.0.0 à 3.0.5) et `ui-4f5e5067afeb-smart-7d932ed51408` (verrou de Docara 2.18).

Ces valeurs permettent la génération avec la distribution du paquet. Pour toute autre valeur, remplacez le fichier de verrouillage :

```bash
cp vendor/simai/docara/stubs/portable/simai-framework.lock.json simai-framework.lock.json
```

#### 5. Repérer les composants retirés

```bash
grep -rn "sf-admin-menu\|sf-table" content
```

Adaptez les pages trouvées.

#### 6. Retirer les variables du framework

Si `DOCARA_SIMAI_UI_ROOT` et `SIMAI_UI_ROOT` servaient uniquement à désigner une copie du framework pour la génération, retirez-les de cet environnement et de la CI.

#### 7. Générer et vérifier le site

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Ouvrez `http://127.0.0.1:8000`. Vérifiez la page d’accueil, une page imbriquée, la recherche, le changement de thème et les pages contenant des composants. Publiez ensuite le répertoire en suivant les guides [Hébergement](/fr/build/hosting/) et [Publication et retour en arrière](/fr/build/publish/).

Pour les mises à jour compatibles suivantes de la branche 3.x, utilisez `php vendor/bin/docara upgrade`.

## Voir aussi

- [Publication et retour en arrière](/fr/build/publish/)
- [Codes d’erreur de mise à jour](/fr/reference/errors/upgrade/)
- [Commande upgrade](/fr/reference/cli/)
