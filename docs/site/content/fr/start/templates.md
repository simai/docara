---
description: Choisissez un modèle pour init, découvrez les fichiers créés et préparez puis vérifiez votre environnement de compilation.
tags: [init, modèle, projet-initial]
---

# Modèles et environnement de développement

La commande `init` du [démarrage rapide](/fr/start/quick-start/) crée le projet à partir d’un modèle. Cette page explique lequel choisir, quels fichiers il crée et comment préparer la compilation.

## Choisir un modèle

`init` accepte deux options principales : `--template` (`-t`) sélectionne le modèle et `--lang` (`-l`) la langue de son contenu. Par défaut, `--template=minimal --lang=en` crée un petit site fonctionnel en anglais. Choisissez le modèle lors du premier appel à `init` ([étape 1 du démarrage rapide](/fr/start/quick-start/#1-créer-un-projet)). Si le projet existe déjà, `init` s’arrête.

```bash
# Petit site en anglais (par défaut)
php vendor/bin/docara init .

# Le même site en russe
php vendor/bin/docara init . --lang=ru

# Catalogue de composants, page de présentation, guides imbriqués et exemples Smart
php vendor/bin/docara init . --template=showcase --lang=ru

# Site du jeu de composants de SIMAI Framework identifié par « view »
php vendor/bin/docara init . --template=set --set=view --lang=ru
```

| Modèle | Contenu | Langues |
| --- | --- | --- |
| `minimal` | Accueil, page de rédaction (Markdown, code, tableaux et `:::example`) et page de composants (alerte, bouton et composant JSON `:::ui.button`) | `en`, `ru` |
| `showcase` | Catalogue de composants, page de présentation, guides imbriqués et exemples de composants Smart du projet | `ru` |
| `set` | Site d’un jeu de composants de SIMAI Framework : présentation, intégration, composants, démonstrations et historique | `en`, `ru` |

Le modèle `showcase` est disponible uniquement en russe. Avec `--template=showcase --lang=en`, la commande signale une erreur avant d’écrire le moindre fichier.

## Site d’un jeu de composants

Le modèle `set` génère la documentation d’un jeu de composants de SIMAI Framework. Le menu propose cinq sections dans cet ordre :

| Section | Page | Éléments à personnaliser |
| --- | --- | --- |
| Présentation | `index.md` | Le tableau des composants et la licence |
| Intégration | `connection.md` | La table des versions ; l’extrait d’intégration contient déjà l’identifiant du jeu |
| Composants | `components/` | Une page par composant à la place de l’exemple `first-component.md` |
| Démonstrations | `demos/` | Des pages présentant des écrans réalisés avec les composants |
| Historique | `changes.md` | Une section par version du jeu |

`--set` correspond à l’identifiant du fichier `set.json` du jeu, par exemple `view`. Le modèle l’insère dans `data-sf-sets`, `SF_BOOT_CONFIG` et les titres. Sans cette option, il utilise `my-set`. `init` rejette les identifiants contenant des majuscules ou des espaces avant toute écriture de fichier. Au lieu des quatre répertoires habituels organisés par type de page, `docara.authoring.json` associe un type à chaque section : page de présentation pour l’accueil, références pour les composants et l’historique, articles pour l’intégration et les démonstrations.

Si la version du paquet du jeu est verrouillée dans `simai-framework.lock.json`, le bloc `shell.set-passport` de la région `footer` ajoute les informations de version au pied de chaque page. Consultez les [informations du jeu de composants en pied de page](/fr/settings/layout-and-regions/#informations-du-jeu-de-composants-en-pied-de-page).

## Environnement de compilation

Docara inclut une distribution de SIMAI Framework à version fixe et l’environnement d’exécution de Composition Recipe. Aucune autre copie du Framework ni variable d’environnement pour la localiser n’est nécessaire.

Node.js doit être accessible par la commande `node`. Si le binaire se trouve ailleurs, définissez `export DOCARA_NODE_BINARY=/chemin/vers/node` dans l’environnement de compilation, y compris pour les vérifications automatiques et les mises à jour de Docara.

Pour vérifier l’installation sans compiler, exécutez les deux commandes suivantes. `capabilities` indique la version et les fonctions disponibles. `doctor` vérifie l’état des contrats du projet.

```bash
php vendor/bin/docara capabilities --json
php vendor/bin/docara doctor --json
```

## Mise à jour

Exécutez `php vendor/bin/docara upgrade` pour mettre Docara à jour. Pour revenir à la dernière version vérifiée, utilisez `php vendor/bin/docara upgrade --rollback=latest`. La procédure et les vérifications figurent dans [Mettre Docara à jour](/fr/build/update/).

## Fichiers créés par le modèle

Le modèle `minimal` avec `--lang=ru` crée les fichiers suivants :

```text
docara.json
docara.authoring.json
AGENTS.md
composer.json
composer.lock
vendor/
redirects.json
simai-framework.lock.json
assets/
contracts/
.docara/
  engine/
content/
  ru/
    section.json
    lang.json
    index.md
    index.page.json
    writing.md
    writing.page.json
    components.md
    components.page.json
    getting-started/
    how-to/
    reference/
    explanation/
```

Avec `--lang=en`, le contenu est placé dans `content/en/`. Le site est monolingue et ses routes n’ont pas de préfixe de langue : `/`, `/writing/` et `/components/`.

Les quatre répertoires classent la documentation par type de page : tutoriel, guide pratique, référence et explication. Chacun contient un court exemple que vous pouvez remplacer. `docara.authoring.json` active la validation des types de page. `AGENTS.md` décrit les mêmes conventions pour les agents d’IA. Consultez les [profils de page](/fr/authoring/page-profiles/).

## Voir aussi

- [Fichiers du projet](/fr/start/project-files/) : rôle de chaque fichier et répertoire.
- [Commandes de la CLI](/fr/reference/cli/) : toutes les options de `init`, `capabilities` et `doctor`.
