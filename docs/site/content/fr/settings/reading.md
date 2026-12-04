---
description: Docara génère le fil d’Ariane, le sommaire et les liens entre les pages à partir de l’arborescence du projet et des titres de chaque article.
tags: [fil-d-ariane, sommaire, ancres, navigation]
---

# Navigation dans la documentation

La navigation indique où se trouve la page, ce qu’elle contient et où poursuivre la lecture. Docara la construit à partir de l’arborescence du projet Markdown et des titres de l’article.

## Éléments de la page

Le préréglage `docs` accepte les options suivantes :

| Champ | Valeur par défaut | Fonction |
| --- | --- | --- |
| `reading.breadcrumbs` | `true` | Affiche le chemin de l’accueil à la page actuelle. |
| `reading.toc` | `true` | Affiche le sommaire construit à partir des titres de l’article. |
| `reading.mobile_toc` | `"auto"` | Contrôle le bouton du sommaire sur petit écran : `auto`, `always` ou `never`. |
| `reading.toc_depth` | `3` | Inclut les titres de H2 jusqu’au niveau indiqué, de 2 à 6. |
| `reading.previous_next` | `true` | Affiche les pages voisines dans l’ordre de l’arborescence. |

Le composant `sf-contents` de SIMAI Framework affiche le sommaire. Sur écran large, il occupe une colonne à droite et indique la section en cours de lecture. En dessous de 1152 px, le mode `auto` affiche un bouton au-dessus de l’article avec le titre de la section actuelle. Il apparaît si le sommaire compte au moins quatre entrées ou contient un titre imbriqué de niveau H3 à H6. Une page courte sans sous-section garde ainsi de la place pour son contenu.

Sous l’article, les liens Précédente et Suivante se présentent sous forme de deux cartes du composant `sf-pager` de SIMAI Framework.

`always` maintient le bouton mobile dès que le sommaire contient une entrée. `never` le masque quelle que soit la longueur de la page. Ces options ne modifient pas le sommaire fixe sur ordinateur.

Au-delà de trois niveaux, le fil d’Ariane affiche la racine et la page actuelle. Un bouton à points de suspension déplie les niveaux intermédiaires sans changer de page. Avant le chargement de JavaScript ou lorsqu’il est désactivé, le chemin complet généré côté serveur reste visible. Sur un écran étroit, il dispose de son propre défilement horizontal.

Le fil d’Ariane dépliable utilise le composant de base `breadcrumbs` de SIMAI Framework. Docara ne duplique pas le chemin et ne crée pas un composant à part : l’arbre des sections, les routes et les liens entre pages partagent la même source.

Le préréglage `landing` omet le fil d’Ariane, le sommaire et les liens précédent/suivant propres aux pages de documentation.

## Réglages du site et d’une section

Il suffit généralement d’activer la navigation dans `docara.json` :

```json
{
  "schema": "docara.site.v1",
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Une section peut remplacer un seul champ et hériter de tous les autres :

```json
{
  "schema": "docara.section.v1",
  "reading": { "toc_depth": 4 }
}
```

## Réglages d’une page

Pour garder des liens stables vers les titres tout en masquant les éléments de navigation, ajoutez ceci dans `<page>.page.json` :

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "breadcrumbs": false,
    "toc": false,
    "previous_next": false
  }
}
```

Docara continue d’attribuer un `id` déterministe aux titres. Tant que leur texte et leur ordre restent identiques, les liens vers les sections fonctionnent même avec un sommaire masqué. Si vous renommez un titre, son ancre automatique change : vérifiez les liens entrants.

## Création des ancres

Chaque titre de H1 à H6 reçoit une ancre Unicode déterministe. Le texte est mis en minuscules et les espaces et signes de ponctuation sont remplacés par des traits d’union :

```text
## Installation et configuration
→ #installation-et-configuration
```

Pour les titres identiques, Docara ajoute `-1`, `-2`, etc. Si un titre ne contient ni lettre ni chiffre, la base est `section`. Seuls les titres H2 à H6 dans la limite de `toc_depth` figurent dans le sommaire. H1 reste le titre de la page.

En Markdown, utilisez un lien local ordinaire pour viser la section générée :

```markdown
[Accéder à la configuration](#installation-et-configuration)
```

La vérification statique signale les fragments introuvables et les pages contenant plusieurs fois le même `id` HTML.

## Ordre des pages

Le fil d’Ariane et les liens entre pages utilisent la même arborescence de référence :

1. Les répertoires définissent la hiérarchie.
2. `navigation.order` fixe l’ordre des pages de même niveau.
3. En cas d’égalité, le chemin stable du fichier source départage les pages.
4. Les pages d’une autre langue ou utilisant `landing` sont exclues des liens entre pages voisines.
5. Une page masquée reste dans le fil d’Ariane, mais les liens précédent/suivant la sautent.

`navigation.hidden: true` masque uniquement la page dans le menu global. Si elle a des descendants visibles, la branche reste un groupe sans lien fictif. Grâce à l’arborescence commune, le fil d’Ariane de la page masquée reste correct et les liens mènent aux pages visibles les plus proches.

L’accueil n’affiche pas de fil d’Ariane à une seule entrée. Une page qui contient seulement H1 n’affiche pas de sommaire vide, mais H1 reçoit tout de même son ancre.

## Quand désactiver un élément ?

- Désactivez `toc` pour une page courte avec un seul titre.
- Choisissez `mobile_toc: "never"` si le sommaire mobile est inutile même sur une page longue, ou `"always"` pour toujours le proposer.
- Réduisez `toc_depth` si trop de détails techniques encombrent la colonne de droite.
- Désactivez `previous_next` pour une page de référence indépendante sans ordre de lecture particulier.
- Désactivez `breadcrumbs` seulement si la page indique déjà clairement sa position. L’arborescence latérale reste disponible.

Toute modification de `reading` au niveau du site ou d’une section impose une compilation complète. Consultez le [plan de page généré](/fr/reference/schemas/#plan-d-une-page-après-génération) pour voir les valeurs effectives et leur origine.

## Voir aussi

- [Menu et sections](/fr/authoring/navigation/) : ordre des pages dans l’arborescence.
- [Préférences de lecture](/fr/settings/reader-preferences/) : boutons Mode lecture et Masquer le sommaire.
- [Champ reading](/fr/reference/section-and-page/)
