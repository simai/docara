---
noindex: true
---

# Comment la page d’accueil est construite

La page d’accueil présente Docara et sert de point d’entrée dans la documentation. Elle associe du Markdown, des composants typés de Docara et des classes utilitaires de SIMAI Framework.

:::cta
[Ouvrir la page d’accueil](/fr/)
:::

## Blocs utilisés

:::features
- :icon[web]{size=2 container=square variant=tonal scheme=primary} **Bandeau et actions.** Le texte centré en haut de la page indique à qui s’adresse Docara et invite à suivre le guide de démarrage rapide. Un effet visuel s’affiche en arrière-plan. Il suffit donc de traduire le texte, sans recréer d’image pour chaque langue.
- :icon[code]{size=2 container=square variant=tonal scheme=primary} **Commandes et fonctionnalités.** Quelques commandes montrent comment créer un premier site. Des cartes illustrées par des icônes Material Symbols présentent les particularités de Docara et les fonctionnalités disponibles dès l’installation.
- :icon[help]{size=2 container=square variant=tonal scheme=primary} **Questions et invitation à agir.** Le lecteur peut déplier les réponses aux questions les plus fréquentes. En fin de page, un bloc promotionnel propose une seule action.
:::

La page d’accueil ne contient aucune image avec du texte incrusté. Pour placer une icône au-dessus du titre d’une carte du bloc `features`, insérez le composant `:icon[...]` au début de l’élément de liste, comme dans cet exemple :
`- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **Titre.** Texte.`

Le Markdown de la page d’accueil française se trouve dans `content/fr/index.md`. Pour reproduire le bandeau, les questions dépliables ou l’animation d’arrière-plan, consultez les pages [Bandeau d’accueil](/fr/components/layout/hero/), [Bloc dépliable](/fr/components/blocks/details/) et [Effets d’arrière-plan](/fr/components/layout/effects/). La page [Blocs de page de présentation](/fr/components/layout/landing-blocks/) illustre les blocs `features`, `showcase`, `promo`, `columns` et `cta` par des exemples interactifs. Les autres composants figurent dans le [catalogue des composants](/fr/components/).
