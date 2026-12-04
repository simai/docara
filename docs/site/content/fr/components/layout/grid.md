---
description: Disposer des blocs dans une grille adaptative qui passe sur une seule colonne sur téléphone.
---

# Grille

Une grille organise en colonnes des blocs autonomes, généralement des [cartes](../card/). Le nombre de colonnes dépend de la largeur de la grille elle-même. En dessous de 44 rem, elle affiche une seule colonne. Jusqu’à 60 rem, elle en affiche deux, puis le nombre demandé au-delà. Les cartes restent ainsi lisibles entre le menu et le sommaire de la documentation.

## Exemple

:::example {label="Grille"}
```markdown
::::grid {columns=3 gap=2}
:::card
#### Markdown

Un format source facile à lire.
:::
:::card
#### JSON

Des paramètres vérifiables.
:::
:::card
#### HTML

Un site statique prêt à servir.
:::
::::
```
:::

## Syntaxe

```markdown
::::grid {columns=3}
:::card
#### Premier bloc

Contenu du bloc.
:::
:::card
#### Deuxième bloc

Contenu du bloc.
:::
::::
```

- Le bloc englobant prend un deux-points de plus que les blocs imbriqués. Écrivez `::::grid` autour des blocs `:::card`.
- Placez des blocs Docara dans la grille, par exemple des cartes. Quand une ligne est pleine, les blocs suivants passent à la ligne.

## Variantes

### Colonnes

`columns` indique le nombre de colonnes sur écran large, de un à quatre.

:::example {label="Deux colonnes"}
```markdown
::::grid {columns=2 gap=2}
:::card
#### Contenu

Un premier bloc autonome.
:::
:::card
#### Composition

Un second bloc autonome.
:::
::::
```
:::

### Espacement

`gap` règle l’espace entre les blocs sur l’échelle de SIMAI Framework, de `0` à
`8`. Gardez le même espacement dans tout le groupe pour obtenir une disposition régulière.

:::example {label="Espacement de 4"}
```markdown
::::grid {columns=2 gap=4}
:::card
#### Plus d’espace

Les cartes sont plus espacées.
:::
:::card
#### Une grille aérée

Cet espacement convient aux grands blocs.
:::
::::
```
:::

### Nombre de colonnes automatique

`min` fixe la largeur minimale d’une cellule en rem à `20`, `24` ou `32`. La grille place sur chaque ligne autant de cellules qu’elle peut en contenir et répartit entre elles l’espace restant.
Utilisez `min` à la place de `columns`.

:::example {label="Cellules d’au moins 20 rem"}
```markdown
::::grid {min=20 gap=2}
:::card
#### Tableau

Des lignes et des colonnes avec tri.
:::
:::card
#### Tableau de suivi

Une colonne par statut.
:::
:::card
#### Fil

Les entrées se suivent verticalement.
:::
::::
```
:::

## Accessibilité

- La grille détermine uniquement la disposition. Les lecteurs et les lecteurs d’écran parcourent les blocs dans l’ordre du document, de gauche à droite et de haut en bas.
- Conservez un ordre de lecture logique. Sur téléphone, les blocs se suivent dans cet ordre sur une seule colonne.
- Ce sont les blocs imbriqués qui donnent aux éléments leur titre et leur sens.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `columns` | `1`, `2`, `3`, `4` | `3` | Nombre de colonnes lorsque la grille est assez large. Elle se mesure elle-même : une colonne en dessous de 44 rem et deux jusqu’à 60 rem. |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | Espace entre les cellules sur l’échelle de SIMAI Framework, de `0` à `8`. |
| `min` | `20`, `24`, `32` | — | Largeur minimale d’une cellule en rem. La grille calcule combien de cellules tiennent sur une ligne. Utilisez ce paramètre à la place de `columns`. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Carte](../card/)
- [Colonnes et largeur](../columns/) pour répartir le contenu selon des proportions données
- [Blocs de page de présentation](../landing-blocks/) pour présenter des avantages dans une grille prête à l’emploi
- [Modèle des composants](/fr/start/component-model/) pour comprendre l’imbrication des blocs
