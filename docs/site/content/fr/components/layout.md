---
description: Cartes, grilles, bannières et autres blocs pour composer une page de documentation ou de présentation.
---

# Mise en page

Combinez cartes, grilles, bannières et autres blocs pour composer une page de documentation ou de présentation.

| Composant | Usage |
| --- | --- |
| [Carte](/fr/components/layout/card/) | Présenter un contenu court et autonome avec un titre |
| [Grille](/fr/components/layout/grid/) | Disposer plusieurs cartes sur une ligne ou en une seule colonne sur téléphone |
| [Colonnes et largeur](/fr/components/layout/columns/) | Répartir le contenu selon des proportions données ou limiter la largeur d’un bloc |
| [Bandeau](/fr/components/layout/surface/) | Appliquer un fond sur toute la largeur derrière une partie de la page |
| [Bannière d’accueil](/fr/components/layout/hero/) | Ouvrir une page de présentation par un titre, une description, des actions et une image |
| [Effets de fond](/fr/components/layout/effects/) | Animer l’arrière-plan de la bannière à la place d’une image |
| [Blocs de page de présentation](/fr/components/layout/landing-blocks/) | Présenter des avantages, montrer un résultat, former des colonnes ou proposer une action |

## Choisir un bloc

Commencez votre page de présentation par une bannière comprenant un titre, une description, des actions et une image ou un effet de fond. Disposez ensuite les cartes en grille et ajoutez des colonnes ou d’autres blocs de présentation. Un bandeau permet de distinguer une section avec un fond pleine largeur. Sur téléphone, les blocs passent automatiquement sur une colonne.

## Espacement sous un bloc

Docara laisse un petit espace sous chaque bloc et un espace plus grand au-dessus des titres de section. Utilisez `space` pour régler explicitement l’espace sous un bloc sur l’échelle de SIMAI Framework, de `0` à `8` (valeur par défaut : `1`). Tous les blocs acceptent ce paramètre, y compris les bannières, grilles, colonnes, bandeaux et alertes.

Lorsque vous indiquez `space`, sa valeur détermine exactement la distance jusqu’au bloc ou au titre suivant. Un titre placé juste après n’ajoute alors aucune marge supérieure. Si vous omettez le paramètre, les espacements habituels s’appliquent.

```markdown
:::hero {layout=split padding=2xl space=6}
# Une documentation à partir de fichiers

Le site est généré automatiquement.
:::

## Les avantages

::::grid {columns=3 space=6}
:::card
#### Rapidité

Une commande suffit pour générer le site.
:::
::::
```

Sur une page de présentation, utilisez le même espacement entre les sections, par exemple `space=6`.
