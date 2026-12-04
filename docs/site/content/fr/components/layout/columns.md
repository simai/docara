---
description: Répartir le texte et les blocs sur plusieurs colonnes de largeurs proportionnelles ou réduire la largeur d’un bloc.
---

# Colonnes et largeur

Les colonnes permettent de placer côte à côte du texte et du code, des questions et une note, ou encore un résumé et des détails. Le bloc `:::container` limite la largeur d’un élément dans la colonne de la page, par exemple pour centrer un appel à l’action.

Ces deux blocs s’adaptent à leur propre largeur. La même syntaxe fonctionne donc dans la colonne de documentation entre le menu et le sommaire, sur une page de présentation pleine largeur ou à l’intérieur d’un autre bloc.

## Exemple

:::example {label="Colonnes en proportion 1:2"}
```markdown
:::columns {ratio=1/2 gap=4 align=start}
### Version 1.10

Les nouveautés de cette version.

---

- Nouvelle colonne « Statut »
- Ouverture de la fiche à côté de la liste
- Affichage plus rapide des longues listes
:::
```
:::

## Syntaxe

```markdown
:::columns {ratio=2/1}
Première colonne. Tout contenu Markdown est accepté.

---

Deuxième colonne.
:::
```

- Séparez les colonnes par une ligne `---`, précédée et suivie d’une ligne vide.
- Un bloc contient de deux à quatre colonnes. Chacune accepte du Markdown, des cartes, des alertes, des étapes et des blocs dépliables. Ajoutez un deux-points au délimiteur du bloc extérieur, par exemple `::::columns` autour de `:::details`.
- Lorsque la largeur disponible devient insuffisante, les colonnes s’empilent dans l’ordre du document.

## Variantes

### Proportions

`ratio` fixe les proportions de gauche à droite. Avec `2/1`, la colonne de gauche est deux fois plus large que celle de droite.
Avec `1/1/1`, les trois colonnes ont la même largeur. Indiquez une part par colonne. Par défaut, toutes les parts sont égales.

:::example {label="Texte et valeur en proportion 3:1"}
```markdown
:::columns {ratio=3/1 align=center}
Largeur par défaut du panneau de la fiche.

---

**52 caractères**
:::
```
:::

### Imbriquer des blocs

Une colonne peut contenir des [blocs dépliables](/fr/components/blocks/details/),
une [carte](/fr/components/layout/card/), une [alerte](/fr/components/blocks/alert/),
une [illustration](/fr/components/images-and-files/figure/) ou des [étapes](/fr/components/blocks/steps/). Ajoutez alors un deux-points au délimiteur du bloc extérieur.

:::example {label="Questions et fiche pratique côte à côte"}
```markdown
::::columns {ratio=2/1}
### Questions fréquentes

:::details {layout=lines}
### Faut-il installer Node.js sur le serveur ?

Non. Node.js sert uniquement à générer le site, qui est ensuite statique.
:::

:::details {layout=lines}
### Peut-on créer une page de présentation ?

Oui. Le préréglage `landing` masque le menu de la documentation.
:::

---

:::card
### En bref

Docara 3, sous licence Apache 2.0.
:::
::::
```
:::

### Seuil d’empilement

`fold` détermine à partir de quelle largeur du bloc les colonnes s’empilent. Le seuil est de 32 rem pour `sm`, 44 rem pour `md` et 60 rem pour `lg`. Avec `none`, elles restent côte à côte. Par défaut, deux colonnes s’empilent sous le seuil `md`, trois ou quatre sous le seuil `lg`.

:::example {label="Trois colonnes toujours côte à côte"}
```markdown
:::columns {ratio=1/1/1 fold=none gap=1}
**Markdown**

---

**JSON**

---

**HTML**
:::
```
:::

### Espacement et alignement

`gap` règle l’espace entre les colonnes sur l’échelle de SIMAI Framework, de `0` à `8`, avec `2` par défaut. `align` définit leur alignement vertical. Utilisez `start` pour le haut, `center` pour le milieu, `end` pour le bas ou `stretch` pour occuper toute la hauteur de la ligne.

## Largeur d’un bloc

`:::container` permet de réduire la largeur d’un bloc. Avec `width`, indiquez la part de la colonne qu’il doit occuper :
`1/4`, `1/3`, `1/2`, `2/3`, `3/4` ou `full`. Choisissez sa position avec `align` :
`start`, `center` ou `end`. Le centrage s’applique aux largeurs `1/3`, `1/2` et `2/3`. En dessous de 44 rem, le bloc occupe toute la colonne.

:::example {label="Demi-largeur centrée"}
```markdown
:::container {width=1/2 align=center}
**Commencez par une seule commande.** Docara s’occupe du reste.
:::
```
:::

:::example {label="Deux tiers alignés au début"}
```markdown
:::container {width=2/3}
Une légende de section ou une note qui gagne à rester sur une ligne plus courte.
:::
```
:::

Les largeurs en caractères (`width=44`, `width=64`) seront disponibles lorsque SIMAI Framework proposera des paliers de largeur pour le texte.

## Accessibilité

- Les colonnes et les largeurs ne modifient que la disposition. Les lecteurs et les lecteurs d’écran parcourent les colonnes dans l’ordre du document, de gauche à droite.
- Conservez un ordre de lecture logique. Sur écran étroit, les colonnes s’empilent dans cet ordre.
- Le titre d’une colonne est un titre ordinaire de la page. Respectez la hiérarchie des titres.

## Paramètres

<!-- docara:component-parameters:start -->

### `:::columns`

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `ratio` | `1/1`, `2/1`, `1/2`, `3/1`, `1/3`, `3/2`, `2/3`, `1/1/1`, `2/1/1`, `1/2/1`, `1/1/2`, `1/1/1/1` | — | Largeurs relatives de gauche à droite sur écran large. Avec `2/1`, la première colonne est deux fois plus large que la seconde. Indiquez une part par colonne. Par défaut les colonnes sont égales et s’empilent sur téléphone. |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | Espace entre les colonnes sur l’échelle de SIMAI Framework, de `0` à `8`. |
| `fold` | `sm`, `md`, `lg`, `none` | — | Seuil d’empilement selon la largeur du bloc : en dessous de 32 rem pour `sm`, 44 rem pour `md`, 60 rem pour `lg`, jamais pour `none`. Par défaut, `md` pour deux colonnes et `lg` pour trois ou quatre. |
| `align` | `start`, `center`, `end`, `stretch` | — | Alignement vertical des colonnes en haut (`start`), au milieu (`center`), en bas (`end`) ou sur toute la hauteur de la ligne (`stretch`). |

### `:::container`

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `width` (obligatoire) | `1/4`, `1/3`, `1/2`, `2/3`, `3/4`, `full` | — | Fraction de la colonne occupée par le bloc. Avec `full` ou sous le seuil de 44 rem, le bloc occupe toute la largeur. |
| `align` | `start`, `center`, `end` | `start` | Position du bloc en début de ligne (`start`), au centre (`center`, pour `1/3`, `1/2` et `2/3`) ou en fin de ligne (`end`). |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Grille](../grid/) pour disposer des cartes identiques sur une ligne
- [Mise en page](../../layout/) pour régler l’espace sous un bloc avec `space`
- [Blocs de page de présentation](../landing-blocks/)
