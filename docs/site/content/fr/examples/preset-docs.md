---
description: Afficher une page de documentation Docara avec son menu et son sommaire grâce à une ligne dans page.json.
---

# Page de documentation

Le préréglage `docs` affiche un en-tête, un menu à gauche et un sommaire à droite. Il s’applique par défaut à toutes les pages du site.

::::example {src="/fr/demonstrator-results/preset-docs/" label="Résultat"}
### page.json

:::code {src="../demonstrator-results/preset-docs.page.json" lang=json highlight="5"}
:::

### Source Markdown de la page

:::code {src="../demonstrator-results/preset-docs.md" lang=markdown}
:::
::::

## Fonctionnement

1. `"preset": "docs"` détermine les régions présentes sur la page et leur disposition.
2. Vous pouvez omettre ce réglage puisque `docs` est la valeur par défaut. L’exemple le précise pour montrer où choisir le préréglage.
3. Le reste de la page s’écrit en Markdown ordinaire.

## Réglages

| Paramètre | Effet |
|---|---|
| `preset` | Type de page. Utilisez `docs` pour la documentation ou `landing` pour une page de présentation. |

## Voir aussi

- [Page de présentation d’un produit](../preset-landing/)
- [En-tête, menu et sommaire](../regions-composed/)
