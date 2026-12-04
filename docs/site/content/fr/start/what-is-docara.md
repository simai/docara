---
description: Découvrez les usages et les limites de Docara, les prérequis de compilation et ses différences avec VitePress, Docusaurus et MkDocs.
tags: [docara, introduction, comparaison, vitepress, docusaurus, mkdocs, prérequis]
---

# Qu’est-ce que Docara ?

Docara est un générateur de sites statiques de documentation. Vous rédigez les pages en Markdown et définissez les réglages dans quelques fichiers JSON. Docara produit les menus, la recherche, les sommaires, les liens vers les pages précédente et suivante et les exemples interactifs. L’interface utilise les composants de [SIMAI Framework](https://github.com/simai/ui). Vous obtenez des fichiers HTML, CSS et JavaScript que vous pouvez publier chez n’importe quel hébergeur web.

Docara est distribué sous la forme du paquet Composer open source `simai/docara`, sous licence Apache 2.0. Les mêmes sources peuvent servir à créer des pages de présentation. Deux mises en page sont fournies : documentation (`docs`) et présentation (`landing`).

## Quand choisir Docara ?

- Votre équipe utilise PHP et Composer et souhaite éviter de maintenir une chaîne de compilation front-end distincte ou un thème personnalisé.
- Vous voulez produire l’intégralité du site à partir des fichiers du dépôt, puis publier un répertoire statique sans base de données ni code côté serveur.
- Vous avez besoin d’une validation stricte. Un champ de configuration inconnu ou un paramètre de composant incorrect arrête la compilation. Avant la publication, [`verify-static`](/fr/build/verify/) repère les liens cassés, les ancres introuvables et les fichiers manquants dans le répertoire produit.
- Votre site propose plusieurs langues, y compris des langues qui s’écrivent de droite à gauche. Chacune a ses propres pages, libellés d’interface et URL.
- Vous souhaitez garder une interface cohérente avec les autres produits qui utilisent SIMAI Framework.

## Limites

- **Site statique.** Le serveur n’exécute pas le code PHP du projet. Docara ne fournit ni traitement de formulaires, ni authentification, ni autres services côté serveur.
- **HTML et scripts dans les pages.** Le Markdown ne permet pas d’insérer librement du HTML ou des scripts dans les pages. Les extensions passent par des composants validés dont les paramètres sont définis à l’avance.
- **Une version de documentation par compilation.** Compilez chaque version du produit dans son propre répertoire. Il n’y a pas de sélecteur de version intégré.
- **Recherche simple.** Le navigateur recherche les mots par préfixe. Il ne corrige pas les fautes de frappe et n’analyse pas les variantes grammaticales. Les étiquettes de page permettent de définir des synonymes.
- **Catalogue de composants délimité.** Utilisez les composants du [catalogue](/fr/components/). Pour en ajouter un nouveau, un développeur doit suivre la [procédure de validation](/fr/development/smart-components/).
- **Langues des modèles.** Le modèle `showcase` existe uniquement en russe. Le modèle `minimal` crée un site en anglais ou en russe.

## Prérequis

Sur l’ordinateur ou le serveur de compilation, installez :

- PHP 8.2 ou ultérieur avec les extensions `ctype`, `dom`, `intl`, `json`, `libxml` et `mbstring`.
- Composer.
- Node.js 20 ou ultérieur, accessible via la commande `node`. Les commandes qui ne compilent pas le site peuvent s’exécuter sans Node.js.

Le paquet Docara inclut une version précise de SIMAI Framework. Il n’est pas nécessaire de l’installer séparément. Une fois le site compilé, un serveur de fichiers statiques suffit. L’hébergement n’a besoin ni de PHP, ni de Composer, ni de Node.js.

Pour consulter la documentation, utilisez un navigateur moderne. Docara et SIMAI Framework exploitent les fonctionnalités prises en charge par Chromium, Gecko et WebKit. Les fonctions propres à un seul moteur sont des améliorations facultatives.

## Comparaison avec d’autres générateurs

Les quatre outils produisent des sites statiques à partir de Markdown. Leurs principales différences concernent l’environnement de compilation et les mécanismes d’extension.

| | Docara | VitePress | Docusaurus | MkDocs |
| --- | --- | --- | --- | --- |
| Environnement de compilation | PHP, Composer et Node.js | Node.js | Node.js | Python |
| Format des pages | Markdown et configuration JSON | Markdown avec composants Vue | Markdown et MDX avec composants React | Markdown et configuration YAML |
| Interface | SIMAI Framework | Thème Vue par défaut | Thème React par défaut | Thèmes tels que Material for MkDocs |
| Extensions | Composants aux paramètres validés | Composants Vue et extensions Vite | Extensions et composants React | Extensions Python |
| Versions de la documentation | Une compilation par version | Gestion manuelle | Prise en charge intégrée | Extensions tierces |
| Recherche | Intégrée au navigateur | Intégrée ou via un service externe | Service externe ou extensions | Intégrée au navigateur |

Docara convient aux projets qui utilisent déjà PHP et SIMAI Framework ou qui privilégient la validation à la compilation plutôt que l’écriture de JavaScript dans les pages. Si votre équipe travaille en Vue ou en React et souhaite intégrer ses propres composants interactifs, VitePress ou Docusaurus pourront mieux convenir. Une équipe qui utilise principalement Python pourra préférer MkDocs.

## Voir aussi

- [Premiers pas](/fr/start/) : de la découverte à la première compilation.
- [Démarrage rapide](/fr/start/quick-start/) : créez votre premier site en quatre étapes.
- [Fichiers du projet](/fr/start/project-files/) : découvrez l’arborescence du projet.
- [Comprendre les composants](/fr/start/component-model/) : associez Markdown et composants.
