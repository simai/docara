---
description: "Masquer le menu et le sommaire d’une longue page pour que le texte occupe toute la largeur disponible."
---

# Une page sans colonnes latérales

Pour un document long, comme des conditions d’utilisation, une politique ou un contrat, les colonnes latérales peuvent gêner la lecture. Cette page désactive le menu et le sommaire pour laisser toute la largeur au texte.

::::example {src="/fr/demonstrator-results/regions-disabled/" label="Résultat"}
### page.json

:::code {src="../demonstrator-results/regions-disabled.page.json" lang=json highlight="6-9"}
:::

### Source Markdown de la page

:::code {src="../demonstrator-results/regions-disabled.md" lang=markdown}
:::
::::

## Fonctionnement

1. La propriété `"enabled": false` désactive une région. Docara libère aussi l’espace qu’elle occupait.
2. La propriété `container.max` définit la largeur de la colonne de texte sur l’échelle de SIMAI Framework, de 1 à 8. Ici, la valeur 7 correspond à une colonne large.
3. L’en-tête reste visible avec le nom du site, la recherche et les réglages.

## Paramètres

| Paramètre | Effet |
|---|---|
| `sidebar.enabled` | Affichage du menu de gauche |
| `outline.enabled` | Affichage du sommaire de droite |
| `container.max` | Largeur de la colonne de texte, de 1 (étroite) à 8 (pleine largeur) |

## Voir aussi

- [En-tête, menu et sommaire](../regions-composed/)
- [Paramètres communs à la section et exception pour une page](../inheritance/)
- [Régions de la mise en page](/fr/settings/layout-and-regions/)
