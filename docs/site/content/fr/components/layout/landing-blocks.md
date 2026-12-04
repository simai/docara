---
description: Composer une page de présentation avec features, showcase, promo, columns et cta. Exemples interactifs de cartes, de colonnes et d’appels à l’action.
tags: [présentation, landing, features, showcase, promo, columns, cta]
---

# Blocs de page de présentation

Ces blocs forment la base d’une page produit. La [page d’accueil](/fr/) de ce site les associe à une bannière et à des questions dépliables. Écrivez du Markdown entre `:::nom` et `:::`. Le contenu détermine la présentation, tandis que SIMAI Framework gère la largeur, les espacements et le thème.

| Bloc | Usage |
| --- | --- |
| [`features`](#features-cartes-d-avantages) | Présenter de deux à six avantages, chacun avec une icône ou une image, un titre et un texte court |
| [`showcase`](#showcase-présenter-un-résultat) | Présenter un titre, une explication, une action et une grande image du résultat |
| [`promo`](#promo-conclure-la-page) | Terminer la page en proposant une seule action |
| [`columns`](../columns/) | Répartir le contenu sur deux à quatre colonnes de proportions définies |
| [`cta`](#cta-bouton-d-action) | Mettre en avant un lien sous forme de bouton |

## Exemple

:::example {label="Cartes d’avantages"}
```markdown
:::features
- :icon[description]{size=2 container=square variant=tonal scheme=primary} **Markdown.** Rédigez vos pages en texte brut.
- :icon[tune]{size=2 container=square variant=tonal scheme=primary} **JSON.** Des schémas vérifient les paramètres.
- :icon[public]{size=2 container=square variant=tonal scheme=primary} **HTML.** Ouvrez le site généré sans serveur.
:::
```
:::

## Syntaxe

- Commencez le bloc par une ligne `:::nom` sans retrait et fermez-le avec une ligne `:::`.
- Placez ces blocs au premier niveau, sans les imbriquer les uns dans les autres ni dans d’autres blocs Docara. Vous pouvez écrire du Markdown ordinaire dans `columns`.
- Pour les liens et les images, utilisez des adresses `https://` ou des chemins internes au site.
- La génération s’arrête en cas d’erreur et affiche un code comme `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` ou `MARKDOWN_CTA_LINK_REQUIRED`. Le [catalogue des erreurs de contenu](/fr/reference/errors/content/#features-logos-cta-showcase-promo-columns-surface) indique la cause de chaque erreur et sa correction.

Consultez les pages [Bannière d’accueil](../hero/) et [Bloc dépliable](../../blocks/details/) pour découvrir ces composants. La page [Composition de la page d’accueil](/fr/landing/) explique comment ils s’articulent sur ce site.

### Features : cartes d’avantages

Ce bloc transforme une liste à puces de deux à six éléments en grille de cartes. Chaque élément contient un seul paragraphe et peut commencer par une icône
`:icon[...]` ou une image, placée au-dessus du texte. Le texte en gras au début de l’élément devient le titre de la carte.

:::example {label="Cartes avec icônes"}
```markdown
:::features
- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **Rapidité.** La génération produit les fichiers HTML, CSS et JavaScript prêts à servir.
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **Recherche.** Le navigateur du lecteur interroge l’index sans serveur.
- :icon[translate]{size=2 container=square variant=tonal scheme=primary} **Langues.** Chaque langue possède son propre répertoire de fichiers Markdown.
:::
```
:::

Une icône placée plus loin reste dans le texte. Vous pouvez utiliser une image à la place de l’icône : `- ![](../../../assets/feature-layout.webp) **JSON.** Texte.` L’image est décorative et son texte alternatif peut rester vide.

:::example {label="Cartes avec images"}
```markdown
:::features
- ![](../../../assets/feature-content.webp) **Markdown.** Le contenu reste lisible dans les fichiers sources.
- ![](../../../assets/feature-layout.webp) **JSON.** Les paramètres sont hérités et validés par des schémas.
- ![](../../../assets/feature-build.webp) **PHP.** La génération se fait sans Node.js.
:::
```
:::

### Showcase : présenter un résultat

Ce bloc met le résultat en avant avec un titre de niveau deux, un ou deux paragraphes, un lien d’action facultatif et une image sur la dernière ligne. L’image transmet une information et doit avoir un texte alternatif. Sur écran large, le texte s’affiche à côté de l’image. Sur écran étroit, il passe au-dessus.

:::example {label="Présentation du résultat"}
```markdown
:::showcase
## Découvrez le résultat avant de publier

Docara génère l’interface de documentation à partir de Markdown, de JSON et de composants validés.

[Ouvrir le guide de démarrage rapide](/fr/start/quick-start/)

![Page de documentation en thème clair et en thème sombre](../../../assets/showcase.webp)
:::
```
:::

### Promo : conclure la page

Ce bloc sur fond discret clôt la page. Il comprend un titre de niveau deux, un ou deux paragraphes et exactement un lien d’action. Vous pouvez ajouter une image en dernière ligne. Sur la page d’accueil de ce site, le bloc promo mène au guide de démarrage rapide.

:::example {label="Appel à l’action final"}
```markdown
:::promo
## Générez votre premier site

Le guide de démarrage rapide vous accompagne du répertoire vide à la première page dans votre navigateur.

[Suivre le guide de démarrage rapide](/fr/start/quick-start/)
:::
```
:::

:::example {label="Appel à l’action avec image"}
```markdown
:::promo
## Une seule source pour le site et sa documentation

Les fichiers Markdown et JSON deviennent un site statique vérifié.

[Découvrir le fonctionnement](/fr/start/component-model/)

![](../../../assets/promo.webp)
:::
```
:::

### Columns : colonnes

Ce bloc place côte à côte deux à quatre parties de la page selon les proportions indiquées. Consultez [Colonnes et largeur](../columns/).

### CTA : bouton d’action

Ce bloc présente un lien sous forme de bouton bien visible. Il doit contenir exactement un lien avec un libellé.

:::example {label="Bouton d’action"}
```markdown
:::cta
[Ouvrir le catalogue des composants](/fr/components/)
:::
```
:::

Pour proposer plusieurs actions, utilisez des [liens en forme de boutons](/fr/components/inline/button/) dans un paragraphe ou un bloc showcase avec des liens.

## Accessibilité

- Les cartes de `features` et les colonnes de `columns` suivent l’ordre du document. Sur téléphone, elles s’empilent dans cet ordre.
- L’image de `showcase` transmet une information et doit avoir un texte alternatif. Les images de `features` et `promo` sont décoratives et peuvent conserver un texte alternatif vide `![](…)`.
- Les liens d’action de `showcase`, `promo` et `cta` s’utilisent avec Tab et Entrée. Donnez-leur un libellé explicite comme « Suivre le guide de démarrage rapide ».
- Les titres des blocs (`##` dans `showcase` et `promo`, `###` dans `columns`) font partie du plan de la page. Respectez leur hiérarchie.

## Paramètres

<!-- docara:component-parameters:start -->

### `:::cta`

Ces blocs n’ont pas de paramètres.

### `:::features`

Ces blocs n’ont pas de paramètres.

### `:::promo`

Ces blocs n’ont pas de paramètres.

### `:::showcase`

Ces blocs n’ont pas de paramètres.

<!-- docara:component-parameters:end -->

## Voir aussi

- [Bannière d’accueil](../hero/)
- [Grille](../grid/) et [carte](../card/) pour composer vos propres grilles de cartes
- [Lien en forme de bouton](../../inline/button/)
- [Composition de la page d’accueil](/fr/landing/)
