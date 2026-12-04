---
description: Insérer une illustration avec un texte alternatif, une légende et un cadre aux proportions fixes.
---

# Illustration

Une illustration présente une image dans un cadre dont vous pouvez fixer les proportions. Utilisez-la quand une image explique le texte et nécessite une légende ou un cadrage précis.

## Exemple

:::example {label="Illustration"}
```markdown
:::figure {ratio=16/9 fit=cover}
![Tableau de bord du projet avec un graphique et une carte](../../../assets/figure-scene.webp)

L’illustration occupe tout le cadre au format 16:9.
:::
```
:::

## Syntaxe

```markdown
:::figure {ratio=4/3}
![Description de l’image](../../../assets/scheme.webp)

Légende sous l’image.
:::
```

- Placez une image Markdown sur la première ligne. Sans image, la génération s’arrête.
- La ligne qui suit l’image devient sa légende. Elle est facultative.
- Utilisez une seule image par bloc.

## Variantes

### Proportions

`ratio` fixe le rapport largeur/hauteur du cadre sans déformer l’image. Par défaut, l’image conserve ses proportions d’origine.

:::example {label="Carré et panorama"}
```markdown
:::figure {ratio=1/1 fit=contain}
![Logo de Docara](../../../assets/docara-mark.svg)

Un cadre carré.
:::

:::figure {ratio=21/9 fit=cover}
![Tableau de bord du projet avec un graphique et une carte](../../../assets/figure-scene.webp)

Un panorama au format 21:9.
:::
```
:::

### Cadrage

`fit=cover` remplit le cadre en rognant les bords de l’image. Ce réglage convient aux photos et aux scènes illustrées. Avec `fit=contain`, l’image reste visible en entier, ce qui convient aux logos et aux schémas.

:::example {label="Recadrer ou afficher en entier"}
```markdown
:::figure {ratio=16/9 fit=cover}
![Téléphone affichant une page de documentation](../../../assets/figure-tall.webp)

Avec `cover`, le haut et le bas de cette capture verticale sont rognés.
:::

:::figure {ratio=16/9 fit=contain}
![Téléphone affichant une page de documentation](../../../assets/figure-tall.webp)

Avec `contain`, la même capture est visible en entier.
:::
```
:::

## Accessibilité

- Le texte entre crochets fournit le texte alternatif (`alt`) aux lecteurs d’écran. Décrivez l’information que transmet l’image, par exemple « Étapes de génération de la page, du Markdown au HTML ».
- Un texte alternatif vide `![](…)` indique une image décorative que les lecteurs d’écran ignorent. Réservez-le aux images qui n’ajoutent aucune information au texte.
- La légende est visible par tous. Renseignez aussi le texte alternatif.
- L’image se charge à mesure que le lecteur s’en approche, ce qui évite de ralentir l’ouverture de la page.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `auto` | Rapport largeur/hauteur du cadre. |
| `fit` | `cover`, `contain` | `cover` | Avec `cover`, l’image remplit le cadre et ses bords sont rognés. Avec `contain`, elle reste visible en entier. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Texte et image](../media/) pour placer une image à côté du texte
- [Liens et images](/fr/authoring/markdown/#liens-et-images) pour insérer une image dans le texte
- [Bannière d’accueil](../../layout/hero/)
