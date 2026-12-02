---
description: Montrer l’organisation des dossiers et des fichiers du projet dans une arborescence dont les dossiers peuvent être repliés.
---

# Arborescence de fichiers

Une arborescence montre comment les dossiers et les fichiers sont imbriqués. Elle permet au lecteur de situer un fichier et d’identifier les éléments qui l’entourent.

## Exemple

:::example {label="Arborescence de fichiers"}
```markdown
:::tree
- content
  - ru
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
:::

## Syntaxe

```markdown
:::tree
- dossier
  - fichier dans le dossier
- fichier
:::
```

- Le bloc contient une seule liste à puces Markdown. Indentez chaque niveau de deux espaces.
- Un élément qui contient une sous-liste devient un dossier. Les autres éléments deviennent des fichiers. Le libellé peut contenir du code, par exemple `` `index.md` ``.

Ce bloc utilise le composant d’arborescence de SIMAI Framework (`sf-tree`).

## Variantes

### Replier les dossiers

Par défaut, le lecteur peut replier les dossiers. Avec `interactive=false`, l’arborescence devient une liste imbriquée statique. Tous les dossiers restent ouverts et aucun clic n’est nécessaire. Une icône de fichier ou de dossier précède chaque nom. Le niveau suivant commence à l’aplomb du nom de son parent.

:::example {label="Arborescence statique"}
```markdown
:::tree {interactive=false}
- content
  - index.md
- docara.json
:::
```
:::

## États

### Dossiers ouverts

Au chargement de la page, tous les dossiers sont ouverts. Toute la structure est donc visible, même sans scripts. Lorsqu’un dossier est replié, son icône représente un dossier fermé.

## Accessibilité

- L’arborescence a le rôle `tree`. Appuyez sur Tab pour y placer le focus. Les flèches haut et bas parcourent les lignes. La flèche droite ouvre un dossier, la flèche gauche le replie. Début et Fin accèdent à la première et à la dernière ligne.
- Vous pouvez aussi replier un dossier en cliquant sur son icône.
- L’arborescence statique est une liste imbriquée. Elle ne reçoit pas le focus et les lecteurs d’écran annoncent ses niveaux de liste.
- Utilisez l’arborescence pour expliquer la structure du projet. Pour naviguer entre les pages, utilisez le menu latéral.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `interactive` | `true`, `false` | `true` | Permet de replier les dossiers à la souris et au clavier. Avec `false`, tous les dossiers restent ouverts. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Fichiers du projet](/fr/start/project-files/) pour l’arborescence d’un projet Docara
- [Listes et citations](/fr/authoring/markdown/#listes-et-citations)
- [Code](../../code-and-data/code/)
