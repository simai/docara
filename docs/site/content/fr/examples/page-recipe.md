---
description: Générez une page à partir d’un modèle SIMAI Framework et choisissez sa variante d’en-tête avant la génération du HTML.
---

# Choisir l’en-tête d’une page issue d’un modèle

Le modèle décrit les différentes parties de la page. Un réglage détermine l’en-tête à afficher, compact ou détaillé. Les deux pages ci-dessous utilisent les mêmes fichiers de modèle. Seule la valeur du réglage change.

Cette fonctionnalité avancée s’adresse aux équipes qui construisent leurs pages par programmation. Elle est facultative pour les pages de documentation ordinaires.

## En-tête compact

::::example {src="/fr/demonstrator-recipes/compact/" label="Résultat"}
### inputs-compact.fr.json

:::code {src="../../../composition/inputs-compact.fr.json" lang=json highlight="5-7"}
:::

### header-compact.fr.json

:::code {src="../../../composition/header-compact.fr.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## En-tête détaillé

::::example {src="/fr/demonstrator-recipes/expanded/" label="Résultat"}
### inputs-expanded.fr.json

:::code {src="../../../composition/inputs-expanded.fr.json" lang=json highlight="5-7"}
:::

### header-expanded.fr.json

:::code {src="../../../composition/header-expanded.fr.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## Fonctionnement

1. Le modèle `recipe.json` insère un fragment dans l’en-tête selon la valeur de `headerMode`. Le contenu principal provient de `body`.
2. Le fichier des valeurs attribue à `headerMode` la valeur `compact` ou `expanded`. Les deux pages partagent les autres réglages.
3. Chaque en-tête possède son propre fichier. L’en-tête compact affiche uniquement le titre. L’en-tête détaillé indique la section et la version de l’API au-dessus du titre. En dessous figurent la requête, le délai et l’événement reçu à l’issue de l’opération.
4. En tête du Markdown, le champ `composition_recipe` indique à Docara quels fichiers utiliser. SIMAI Framework compose la page pendant la génération du site. Le navigateur reçoit la page déjà assemblée.

:::code {src="../demonstrator-recipes/compact.md" lang=markdown highlight=4}
:::

## Réglages à modifier

| Paramètre | Effet |
|---|---|
| `headerMode` | Variante de l’en-tête, `compact` ou `expanded` |
| `composition_recipe` | Ensemble de fichiers de modèle utilisé pour composer la page |

## Voir aussi

- [En-tête, menu et sommaire](../regions-composed/)
- [Page de documentation](../preset-docs/)
