---
description: Installez la compétence Docara pour confier à un agent d’IA la création d’un site, la migration de pages et les vérifications avant publication.
tags: [ia, ai, agent, compétence, skill, claude, codex]
---

# Travailler avec un agent d’IA

La compétence Docara apprend à un agent d’IA à créer un projet de documentation, rédiger des pages, intégrer des composants et vérifier le site compilé. L’agent travaille dans le dossier de votre projet à partir de consignes en langage courant. Cette compétence open source est distribuée sous licence Apache 2.0 et nécessite uniquement Docara.

## Installation

La compétence est fournie avec le paquet Docara : après `composer require simai/docara`, elle se trouve dans le dossier `vendor/simai/docara/skills/docara` de votre projet. Créez un lien vers elle depuis la racine du projet : la compétence sera mise à jour avec Docara à chaque `composer update` :

```bash
# Claude Code, pour tous les projets
mkdir -p ~/.claude/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.claude/skills/docara
# Claude Code, pour ce projet uniquement
mkdir -p .claude/skills
ln -s ../../vendor/simai/docara/skills/docara .claude/skills/docara
# Codex
mkdir -p ~/.codex/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.codex/skills/docara
```

Vous pouvez également l’utiliser avec d’autres agents compatibles avec le format [Agent Skills](https://agentskills.io/specification). Consultez leur documentation pour repérer le répertoire des compétences. La compilation nécessite les mêmes outils qu’en l’absence d’agent : [PHP, Composer et Node.js](/fr/start/templates/).

## Quelles tâches confier à l’agent ?

L’agent sélectionne la compétence si le projet contient `docara.json` ou si vous mentionnez Docara. Voici quelques exemples de consignes :

- « Crée un site de documentation pour ma bibliothèque en français et en anglais. »
- « Migre la documentation du dossier `docs/` vers Docara et configure le menu. »
- « Ajoute une page d’installation avec un onglet par système d’exploitation. »
- « Mets Docara à jour et vérifie que le site se compile. »
- « La compilation échoue. Trouve la cause et corrige-la. »

L’agent consulte `docara capabilities --json` pour connaître les commandes disponibles dans la version du projet. Il indique ensuite les modifications apportées et les vérifications effectuées.

## Publication

L’agent compile le site, exécute `verify-static` et vous montre le résultat à une adresse locale. Le dossier `build_production/` contient le site prêt pour [un hébergement statique](/fr/build/publish/). Vous gardez la maîtrise des identifiants, de la sauvegarde et de l’autorisation de publier sur le serveur de production.

## Le fichier AGENTS.md

Lors de la création du projet, `init` ajoute `AGENTS.md`, qui décrit les conventions de rédaction et les commandes de vérification. Un agent peut le consulter même sans compétence Docara. La compétence apporte des instructions complémentaires sur les réglages, les composants, les mises à jour et le diagnostic des erreurs.

## Voir aussi

- [Démarrage rapide](/fr/start/quick-start/) : suivez les mêmes étapes sans agent.
- [SDK pour les développeurs](/fr/development/developer-sdk/) : commandes avec sorties JSON et serveur MCP pour l’agent.
- [Qualité de la documentation](/fr/authoring/documentation-quality/) : relisez le contenu rédigé par l’agent.
