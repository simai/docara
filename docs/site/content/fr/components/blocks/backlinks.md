---
description: Lister automatiquement les pages du site qui renvoient au document actuel à partir de leurs liens internes.
---

# Liens entrants

Les liens entrants indiquent quelles pages de la même version du site renvoient à la page actuelle. Docara construit cette liste à partir des liens internes, sans intervention de l’auteur. Placez le bloc à la fin de l’article, après le texte principal.

## Exemple

:::example {label="Liens entrants"}
```markdown
:::backlinks
:::
```
:::

## Syntaxe

```markdown
:::backlinks {limit=10}
:::
```

- Laissez le bloc vide. Docara le remplit lors de la génération.
- Seuls les liens internes des pages de la même génération sont pris en compte. Les liens externes et ceux des menus sont exclus.

## Variantes

### Longueur de la liste

Le paramètre `limit` fixe le nombre maximal de liens, entre `1` et `50`. Si la page reçoit plus de liens, Docara affiche les premiers dans un ordre stable d’une génération à l’autre.

:::example {label="Deux liens au maximum"}
```markdown
:::backlinks {limit=2}
:::
```
:::

## États

### Aucun lien

Si aucune page ne renvoie encore à ce document, le bloc affiche un court message pour le signaler.

## Accessibilité

- Le bloc forme une section avec son propre titre et une liste de liens. Le lecteur peut y accéder par le titre « Pages qui renvoient ici » avec un lecteur d’écran.
- Chaque lien porte le titre de sa page de destination.
- Le bloc complète la navigation de l’article. Placez les liens importants dans le texte ou dans la rubrique « Voir aussi ».

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `limit` | Nombre entier | `5` | Nombre maximal de liens entrants à afficher. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Liens et images](/fr/authoring/markdown/#liens-et-images)
- [Menus et sections](/fr/authoring/navigation/)
