---
description: "Architecture de Docara : organisation du paquet, étapes de la compilation et distinction entre les fichiers sources et les résultats générés."
---

# Architecture

Docara tient dans un seul paquet, `simai/docara`. Il regroupe la ligne de commande, les schémas JSON, l’héritage des paramètres, la conversion du Markdown en HTML, l’intégration de SIMAI Framework, les modèles de nouveaux projets et la compilation statique.

Docara reconnaît un projet à la présence d’un fichier `docara.json` conforme au schéma `docara.site.v1`.

## Étapes de la compilation

:::steps
1. Docara charge et vérifie les paramètres du site, des sections et des pages ainsi que le fichier de verrouillage du Framework.
2. Il résout l’héritage et établit la provenance des valeurs pour chaque page.
3. Il compile une seule fois le Markdown et les appels Smart en un document typé en mémoire, le `DocumentIr`.
4. Il prépare la page, les régions, les sections et les blocs à partir des paramètres vérifiés. Il transforme cette structure en recette (Recipe), puis la transmet au constructeur standard de SIMAI Framework qui produit un Composition Document. Ce document vérifié fournit les données d’entrée du moteur de rendu PHP.
5. Il construit les routes et l’arborescence canonique.
6. De cette même arborescence, il déduit le menu visible, le fil d’Ariane et les liens vers les pages précédente et suivante.
7. Il rend le contenu à l’aide du registre commun des composants et du point d’entrée des composants Smart. Pour les régions de la page, il utilise des modèles enregistrés et des modèles de vue immuables.
8. À partir des résultats du PageBuilder, il construit l’index, le menu, les fils d’Ariane, les sommaires, les liens entre pages, la recherche et le catalogue des composants lisible par machine.
9. Il assemble une première version du document complet avec le modèle de publication enregistré, puis la transmet au Framework Asset Planner commun.
10. Le registre du Loader permet de déterminer précisément les dépendances CSS et JavaScript, y compris celles nécessaires au premier affichage. Docara réassemble le document avec ce plan et vérifie sa stabilité par rapport au HTML final.
11. Il écrit le HTML, les fichiers CSS nommés d’après l’empreinte de leur contenu, les rapports du Framework par page, l’index de recherche et les autres plans.
12. Une fois toutes les étapes réussies, il remplace le répertoire `build_*` courant en une seule transaction.

:::

## Menu et sommaire

L’arborescence canonique comprend toutes les pages, même masquées. Pour construire le menu, Docara écarte les pages masquées mais conserve leurs branches enfants visibles. Le fil d’Ariane et les pages voisines proviennent du même arbre : menu, chemin et ordre de lecture restent cohérents.

Le sommaire provient du HTML sûr produit à partir du Markdown, avant insertion des composants Smart. Chaque titre H1 à H6 reçoit un `id` unique. Le composant `docara.toc` affiche les titres H2 à H6 jusqu’à la profondeur `reading.toc_depth`. Dans les paramètres, `outline` est le nom stable de la région de droite.

## Sources et résultats dérivés

- `resources/component-catalog/native`, `typed`, `smart` et `requirements` contiennent les fiches des responsables décrivant les fonctionnalités des composants.
- La version exacte inscrite dans le fichier de verrouillage du Framework et les manifestes déterminent les composants Smart admis.
- `EffectiveComponentCatalogBuilder` produit un catalogue unique et vérifiable.
- Les pages des composants sont rédigées en Markdown. Leur liste est construite à partir des métadonnées produites par le PageBuilder, sans générateur de pages supplémentaire.
- `_docara/component-catalog.json`, le HTML et le rapport de diagnostic sont des résultats dérivés.

La fiche technique d’un composant contient un identifiant permanent, un contrat et un statut. Pour chaque langue, le texte d’une page réside dans un fichier Markdown. Les libellés d’interface récurrents se trouvent dans le `lang.json` de la langue, par exemple `content/fr/lang.json`. Ni les jeux de test du paquet ni les données des autres langues ne servent de source au texte d’une page.

## Le document de page

Toutes les pages passent par un seul PageBuilder et par le constructeur Composition Recipe de SIMAI Framework. Le `DocumentIr` typé représente le Markdown lu. Le Composition Document décrit la page assemblée avec ses régions, sections et blocs. Le constructeur de mise en page n’accepte que le résultat typé du PageBuilder. Il est impossible de contourner cette étape en lui passant du HTML brut ou une page générée ailleurs.

Les fichiers constituent la source des données. Docara ne gère ni base de données, ni édition dans le navigateur, ni rôles ou circuit d’approbation.

`resources/publisher/templates/page.php` fournit l’enveloppe du document HTML. Les éléments de l’interface commune sont des modèles enregistrés sous `resources/publisher/components`. Les modèles, descriptions, styles et scripts des composants Smart de Docara résident sous `resources/smart`. Le répertoire `resources/portable` contient la grille commune et le comportement du document entier. Le constructeur lui-même ne contient ni HTML, ni CSS, ni code pour le navigateur.

## Prérequis pour la compilation

La compilation nécessite PHP 8.2 ou ultérieur et Node.js 20 ou ultérieur. Le paquet Docara contient la distribution fixée de SIMAI Framework, y compris le moteur Composition Recipe. Node.js exécute le résolveur Recipe une fois pour l’ensemble de la compilation. L’auteur n’a pas à créer de projet frontend distinct. Le site produit est statique : l’hébergement ne nécessite ni PHP ni Node.js.

Si `node` est absent de `PATH`, indiquez son chemin :

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

La variable facultative `DOCARA_SIMAI_UI_ROOT` (ou `SIMAI_UI_ROOT`) sélectionne une autre distribution du Framework conforme à la même spécification Recipe. Elle est inutile pour une compilation ordinaire.

Pour chaque page, le rapport de compilation consigne les empreintes de la recette et du document final. Une erreur de vérification interrompt la nouvelle compilation et préserve le résultat précédent. [Deux variantes de page](/fr/development/examples/) illustrent une recette explicite qui choisit l’en-tête selon un paramètre. Pour les pages ordinaires, la recette est générée automatiquement.
