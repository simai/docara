---
description: Diagnostiquer les erreurs de docara upgrade lors du choix de la version, des vérifications, de l’application du plan et du retour à la version précédente.
---

# Erreurs de mise à jour

La commande `docara upgrade` renvoie les codes ci-dessous. Tant que les vérifications n’ont pas abouti, les fichiers du projet restent intacts. Si l’application du plan échoue, Docara restaure les versions précédentes de `composer.lock`, de `vendor/` et du site généré. Consultez la [procédure de mise à jour](/fr/build/update/).

## Choix de la version

| Code | Cause et correction |
| --- | --- |
| `UPGRADE_ACTION_CONFLICT` | Plusieurs actions sont indiquées. Choisissez une seule option parmi `--check`, `--dry-run`, `--apply` et `--rollback`. |
| `UPGRADE_TARGET_VERSION_INVALID` | `--to` désigne une branche, une plage de versions, `latest` ou une préversion. Indiquez une version stable exacte au format `X.Y.Z`, par exemple `--to=3.7.0`. |
| `UPGRADE_CURRENT_VERSION_INVALID` | La version de Docara installée indiquée dans `composer.lock` n’est pas reconnue. Exécutez `composer install` et réessayez. |
| `MAJOR_UPGRADE_REQUIRED` | La version majeure demandée diffère de celle du projet, par exemple 3.x pour un site en 2.x. Effectuez la [migration manuelle de 2.x vers 3.0](/fr/build/update/#passer-de-la-version-2-x-à-la-version-3-0). |
| `UPGRADE_DOWNGRADE_FORBIDDEN` | La version demandée est antérieure à la version installée. Pour revenir en arrière, utilisez `docara upgrade --rollback=latest`. |
| `UPGRADE_TARGET_RESOLUTION_MISMATCH` | Composer a sélectionné une autre version que celle demandée, généralement en raison d’une contrainte de `composer.json`. Vérifiez la contrainte `simai/docara` dans ce fichier. |
| `UPGRADE_ENGINE_ADOPTION_REQUIRED` | Le projet est antérieur au manifeste des fichiers gérés par le moteur (`.docara/engine`). Exécutez une fois `docara update --dry-run --adopt --json`, vérifiez le plan, puis lancez `docara update --apply --json` avant de reprendre `upgrade`. |

## Projet et Composer

| Code | Cause et correction |
| --- | --- |
| `UPGRADE_PROJECT_UNSAFE`, `UPGRADE_PROJECT_INVALID` | Le dossier du projet est absent, est un lien ou ne contient pas un fichier requis comme `docara.json`. Exécutez la commande depuis le dossier du site. |
| `PROJECT_LOCAL_RUNTIME_REQUIRED` | Docara n’est pas installée dans le projet, qui ne possède pas ses propres `composer.json`, `composer.lock` et `vendor/`. Lancez `composer require simai/docara:^3.0` dans le dossier du site et réessayez. L’ancien moteur reste intact. |
| `UPGRADE_PROJECT_PATH_UNSAFE` | Le dossier `.docara/upgrades` est un lien symbolique. Supprimez le lien. |
| `UPGRADE_COMPOSER_MISSING` | La commande `composer` est introuvable. Installez Composer ou ajoutez-le au `PATH`. |
| `UPGRADE_COMPOSER_INVALID`, `UPGRADE_COMPOSER_LOCK_INVALID` | `composer.json` ou `composer.lock` est endommagé. Restaurez le fichier et exécutez `composer install`. |
| `UPGRADE_COMPOSER_FAILED` | Composer n’a pas pu installer la nouvelle version, par exemple faute de réseau ou à cause d’un conflit de dépendances. Corrigez le problème indiqué dans sa sortie, puis réessayez. |

## Vérification de la version candidate

Avant le remplacement, Docara génère et vérifie le site sur une copie du projet.

| Code | Cause et correction |
| --- | --- |
| `UPGRADE_CANDIDATE_CHECK_FAILED` | Avec la nouvelle version, `doctor`, `validate`, la génération ou `verify-static` a échoué. Consultez les détails du message. Corrigez le problème dans le projet ou conservez la version actuelle. |
| `UPGRADE_CANDIDATE_INCOMPLETE`, `UPGRADE_CANDIDATE_INVALID` | La génération de la copie du projet avec la nouvelle version est incomplète. Relancez `docara upgrade`. |
| `UPGRADE_FAILED` | La mise à jour a échoué sans code plus précis. Consultez le message. Dans ce cas, Docara restaure les fichiers du projet. |

## Plan et application

| Code | Cause et correction |
| --- | --- |
| `UPGRADE_PLAN_ID_INVALID` | L’identifiant transmis à `--apply` diffère de celui de `--dry-run`. Copiez `plan_sha256` dans le résultat de `--dry-run`. |
| `UPGRADE_PLAN_NOT_FOUND`, `UPGRADE_PLAN_INVALID`, `UPGRADE_PLAN_HASH_MISMATCH` | Le plan est introuvable ou a été modifié. Relancez `--dry-run`. |
| `UPGRADE_PLAN_STALE` | Les fichiers du projet ont changé depuis `--dry-run`. Relancez `--dry-run` et appliquez le nouveau plan. |
| `UPGRADE_INCOMPLETE` | La mise à jour précédente a été interrompue. Exécutez `docara upgrade --rollback=latest` et réessayez. |
| `UPGRADE_PROMOTION_FAILED`, `UPGRADE_COMPENSATION_FAILED` | Les droits sont insuffisants ou le disque est plein, ce qui empêche de remplacer ou de restaurer `vendor/`. Vérifiez les droits sur le dossier du projet et l’espace libre, puis lancez `composer install`. |
| `UPGRADE_STATE_COLLISION`, `UPGRADE_STATE_COPY_FAILED`, `UPGRADE_STATE_WRITE_FAILED`, `UPGRADE_STATE_CLEANUP_FAILED`, `UPGRADE_JOURNAL_INVALID` | Les fichiers de travail de `.docara/upgrades/` ne peuvent pas être lus ou écrits. Vérifiez les droits sur `.docara/`. |

## Retour à la version précédente

| Code | Cause et correction |
| --- | --- |
| `UPGRADE_ROLLBACK_ID_INVALID` | L’identifiant de restauration est invalide. Indiquez `latest` ou le `rollback_id` renvoyé par `--apply`. |
| `UPGRADE_ROLLBACK_UNAVAILABLE` | Aucune mise à jour ne peut être annulée. Le projet utilise déjà la version précédente. |
| `UPGRADE_ROLLBACK_STALE` | `vendor/` a changé depuis la mise à jour. Une restauration écraserait ces changements. Rétablissez la version manuellement avec `composer require simai/docara:<version>`. |
