---
description: Créer une page de présentation avec le préréglage landing, une bannière d’accueil, des cartes et un bouton d’action.
---

# Page de présentation d’un produit

La page d’accueil du produit s’ouvre sur une grande bannière, présente les avantages sous forme de cartes et propose un bouton d’action. Le menu et le sommaire de la documentation disparaissent. Docara génère cette page à partir du même format Markdown.

::::example {src="/fr/demonstrator-results/preset-landing/" label="Résultat"}
### page.json

:::code {src="../demonstrator-results/preset-landing.page.json" lang=json highlight="5"}
:::

### Source Markdown de la page

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown}
:::
::::

## Fonctionnement

1. `"preset": "landing"` masque le menu et le sommaire pour donner à la page toute la largeur disponible.
2. `:::hero` affiche la bannière d’accueil avec son titre, un texte court et le bouton principal.
3. `:::features` transforme les éléments d’une liste en cartes et `:::cta` présente un lien sous forme de bouton.
4. La recherche est désactivée sur cette page de présentation.

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown lines="5-12"}
:::

## Réglages

| Paramètre | Effet |
|---|---|
| `preset` | Type de page, `landing` ou `docs` |
| `layout.container.max` | Largeur du contenu, de 1 à 8 |
| `search.enabled` | Affichage de la recherche dans l’en-tête |
| `search.indexed` | Inclusion de la page dans les résultats de recherche |

## Voir aussi

- [Bannière d’accueil](/fr/components/layout/hero/)
- [Blocs de page de présentation](/fr/components/layout/landing-blocks/)
- [Page de documentation](../preset-docs/)
