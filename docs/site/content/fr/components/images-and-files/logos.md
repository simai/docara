---
description: Présenter des produits, des partenaires ou des participants dans une grille de textes, de liens et de logos.
---

# Logos et participants

Ce bloc réunit des produits, des partenaires ou des participants sur une rangée compacte. Chaque élément peut être du texte, un lien ou une image.

## Exemple

:::example {label="Logos"}
```markdown
:::logos
- [![SIMAI](../../../assets/simai.svg)](https://simai.io/)
- ![Docara](../../../assets/docara-mark.svg)
- SIMAI Effects
:::
```
:::

## Syntaxe

```markdown
:::logos
- Premier participant
- [Deuxième participant](https://example.com/)
- ![Troisième participant](../../../assets/logo.svg)
:::
```

- Le bloc contient uniquement une liste à puces sur un seul niveau.
- Prévoyez de deux à douze éléments. Chacun tient dans un court paragraphe et contient du texte, un lien ou une image.
- Les erreurs propres à ce bloc figurent dans la rubrique [Blocs de page d’accueil](/fr/reference/errors/content/) du catalogue des erreurs.

## Variantes

### Tonalité

Avec `tone=muted`, les logos sont plus discrets et laissent ressortir le contenu principal. Les libellés restent visibles.

:::example {label="Logos atténués"}
```markdown
:::logos {tone=muted}
- [SIMAI](https://simai.io/)
- [GitHub](https://github.com/)
- [Documentation](../../)
:::
```
:::

### Colonnes

La grille adapte automatiquement le nombre de colonnes à l’écran. Elle en affiche deux sur un téléphone, trois sur une tablette et six sur un écran large.

## Accessibilité

- Le bloc forme une liste dont les lecteurs d’écran annoncent le nombre d’éléments.
- Indiquez le nom du produit ou du participant dans le texte alternatif, par exemple `![SIMAI](…)`. Sans ce texte, un lecteur d’écran ne peut pas identifier le logo.
- Utilisez un seul logo par élément. Placez les descriptions longues dans le texte à côté du bloc.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `tone` | `default`, `muted` | `default` | Avec `muted`, les logos sont plus discrets et laissent ressortir le contenu principal. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Blocs de page d’accueil](../../layout/landing-blocks/)
- [Bannière d’accueil](../../layout/hero/)
- [Illustration](../figure/)
