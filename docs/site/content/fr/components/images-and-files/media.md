---
description: Disposez un court texte et une image côte à côte. Sur téléphone, ils s’affichent sur une seule colonne.
---

# Texte et image

Ce bloc associe une courte explication à une image. Sur grand écran, elles occupent deux colonnes. Sur téléphone, l’image passe sous le texte pour respecter l’ordre de lecture.

## Exemple

:::example {label="Texte et image"}
```markdown
:::media
## Texte à gauche

L’image complète l’explication. Sur un écran étroit, elle s’affiche sous le texte.

![Schéma montrant les fichiers sources, les composants et la page finale](../../../assets/media-flow.webp)
:::
```
:::

## Syntaxe

```markdown
:::media
## Un titre explicite

Expliquez brièvement le lien entre le texte et l’image.

![Description de l’image](../../../assets/scheme.webp)
:::
```

- Placez le texte dans le bloc et l’image dans un paragraphe distinct. Si le texte ou l’image manque, la génération s’arrête avec l’erreur `MARKDOWN_MEDIA_CONTENT_REQUIRED`.
- Si le bloc contient plusieurs images, seule la première occupe la colonne prévue à cet effet. Les autres restent dans le texte. Pour présenter plusieurs images, utilisez des [illustrations](../figure/).

## Variantes

### Position de l’image

`side` détermine le côté où s’affiche l’image sur grand écran. L’ordre des éléments dans le Markdown reste le même.

:::example {label="Image à gauche"}
```markdown
:::media {side=left}
## Image à gauche

Cette disposition inverse les colonnes tout en conservant l’ordre du Markdown source.

![Composants de la page disposés autour du logo Docara](../../../assets/media-components.webp)
:::
```
:::

### Proportions

`ratio` fixe les proportions de l’image pour éviter que la mise en page se décale pendant le chargement.

:::example {label="Image carrée"}
```markdown
:::media {ratio=1/1}
## Format carré

Ce format convient aux logos et aux portraits.

![Composants de la page disposés autour du logo Docara](../../../assets/media-components.webp)
:::
```
:::

## Accessibilité

- Quel que soit le côté choisi, l’ordre de lecture reste identique. Le texte précède l’image.
- Décrivez ce que montre l’image. Par exemple, « Page Docara sur écran large et sur écran étroit » renseigne davantage le lecteur que « Capture d’écran ».
- L’image se charge à mesure que le lecteur fait défiler la page, ce qui évite de retarder son ouverture.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Rôle |
| --- | --- | --- | --- |
| `side` | `left`, `right` | `right` | Côté où s’affiche l’image. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | Rapport entre la largeur et la hauteur de l’image. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Illustration](../figure/)
- [Blocs de page de destination](../../layout/landing-blocks/)
- [Bandeau d’accueil](../../layout/hero/)
