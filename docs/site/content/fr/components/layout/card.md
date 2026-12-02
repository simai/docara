---
description: Créer une carte avec un titre et du texte pour présenter une explication courte, un choix ou quelques liens.
---

# Carte

Une carte réunit un titre et son texte sur une surface distincte. Utilisez-la pour donner une courte explication, présenter une option ou regrouper quelques liens. Pour disposer plusieurs cartes côte à côte, placez-les dans une [grille](../grid/).

## Exemple

:::example {label="Carte"}
```markdown
:::card
### Un projet portable

Conservez les fichiers Markdown et JSON avec votre code et suivez les modifications dans Git.
:::
```
:::

## Syntaxe

```markdown
:::card
### Un titre explicite

Un court texte en rapport avec le titre.
:::
```

- Commencez par un titre qui annonce le contenu de la carte.
- Écrivez le contenu en Markdown ordinaire. La carte ne prend pas en charge l’imbrication de blocs Docara (`:::`).

## Variantes

### Apparence

Avec `variant=plain`, la carte perd son cadre, son fond et ses marges intérieures. Elle se fond ainsi dans un bandeau ou une grille dont les éléments partagent le même fond.

:::example {label="Apparence de la carte"}
```markdown
:::card
### Carte standard

Un fond, un cadre et des marges intérieures.
:::

:::card {variant=plain}
### Carte simple

Le contenu seul, sur le fond du bloc parent.
:::
```
:::

### Carte cliquable

Si le titre se compose d’un seul lien, toute la carte devient cliquable. Au repos, le titre reprend la couleur du texte, sans soulignement. Au survol, le cadre ressort et le titre est souligné. Vous pouvez placer une icône sur la ligne qui précède le titre.

:::example
```markdown
:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [Recherche sans serveur](/fr/settings/search/)

L’index est généré avec le site. La recherche s’effectue dans le navigateur du lecteur.
:::
```
:::

## Accessibilité

- Une carte est une section sémantique (`section`) dotée d’un titre. Les lecteurs d’écran permettent d’y accéder comme à une section de la page.
- Choisissez le niveau du titre en fonction de sa place dans la page. Utilisez par exemple `###` pour une carte à l’intérieur d’une section de niveau `##`.
- Dans une carte cliquable, seul le titre porte le lien. Le lecteur d’écran annonce ainsi son libellé sans lire tout le contenu de la carte.
- Réservez les cartes aux contenus courts. Un article long se lit plus facilement sans cadre.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `variant` | `default`, `plain` | `default` | Apparence de la carte. Avec `default`, elle possède un cadre et un fond. Avec `plain`, ces éléments disparaissent. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Grille](../grid/) pour disposer plusieurs cartes sur une ligne
- [Bandeau](../surface/) pour donner un fond commun à plusieurs blocs
- [Blocs de page de présentation](../landing-blocks/) pour présenter des avantages sous forme de cartes
