---
description: Numérotation des versions de Docara, changements majeurs et mineurs, correctifs, journal des modifications, avertissements et mises à jour.
tags: [versions, changelog, mise-à-jour, obsolescence]
---

# Versions et changements

Docara suit la [gestion sémantique de version](https://semver.org/lang/fr/). Un numéro se compose de trois parties, `major.minor.patch`, par exemple `3.10.0`.

| Partie du numéro | Changements | Faut-il adapter le projet ? |
| --- | --- | --- |
| Correctif, de `3.10.0` à `3.10.1` | Corrections de bogues | Non |
| Version mineure, de `3.9` à `3.10` | Nouveaux composants, paramètres et commandes. Les anciens noms restent utilisables avec un avertissement. | Non. Traitez les avertissements avant la prochaine version mineure. |
| Version majeure, de `2.x` à `3.0` | Changements incompatibles avec les anciens projets | Oui. Suivez le guide de migration. |

Les codes d’erreur restent stables d’une version à l’autre. Vous pouvez donc retrouver une solution par son code après une mise à jour.

## Journal des modifications

Le fichier [CHANGELOG.md](https://github.com/simai/docara/blob/main/CHANGELOG.md) du dépôt Docara détaille les changements de chaque version en anglais. Les rubriques « Added », « Changed », « Fixed » et « Deprecated » correspondent respectivement aux ajouts, aux modifications, aux corrections et aux éléments dépréciés. La page [Releases](https://github.com/simai/docara/releases) reprend le même texte pour chaque version publiée. La rubrique « Unreleased », en tête du journal, regroupe les changements prévus pour la prochaine version.

Consultez `composer.lock` ou exécutez la commande suivante pour connaître la version installée dans votre projet.

```bash
composer show simai/docara
```

## Anciens noms de paramètres

Lorsqu’un nom de paramètre ou une valeur est remplacé, l’ancien reste utilisable jusqu’à la prochaine version mineure. La génération se poursuit et une ligne récapitule le nombre d’anciens noms encore présents. La commande `docara validate page <adresse>` indique chaque emplacement et le remplacement à effectuer (code `MARKDOWN_PARAMETER_DEPRECATED`). Consultez la liste des [anciens noms de paramètres](/fr/start/component-model/#anciens-noms-de-paramètres).

Avant de passer à la version mineure suivante, lancez la génération et vérifiez qu’aucun avertissement ne subsiste.

```bash
php vendor/bin/docara build production
```

## Mettre Docara à jour

Au sein d’une même version majeure, `docara upgrade` sélectionne une nouvelle version, génère et vérifie le site sur une copie du projet, puis modifie les fichiers si la vérification réussit. Le passage à une nouvelle version majeure se fait manuellement. Le guide [Mettre Docara à jour](/fr/build/update/) décrit les deux procédures.

## Voir aussi

- [Mettre Docara à jour](/fr/build/update/)
- [Codes d’erreur](/fr/reference/errors/)
- [Commandes](/fr/reference/cli/)
