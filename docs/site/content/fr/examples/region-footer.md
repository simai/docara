---
description: "Ajouter un pied de page contenant du texte et un lien en configurant la région footer dans page.json, sans écrire de HTML."
---

# Un pied de page

Le pied de page contient une ligne de présentation de l’entreprise et un lien. Il est désactivé par défaut. Dans cet exemple, la page l’active pour son propre usage.

::::example {src="/fr/demonstrator-results/region-footer/" label="Résultat"}
### page.json

:::code {src="../demonstrator-results/region-footer.page.json" lang=json highlight="7-30"}
:::

### Source Markdown de la page

:::code {src="../demonstrator-results/region-footer.md" lang=markdown}
:::
::::

Faites défiler la page jusqu’en bas dans la fenêtre de l’exemple pour voir le pied de page.

## Fonctionnement

1. La région `footer` est désactivée par défaut sur toutes les pages. La propriété `"enabled": true` l’active.
2. Le pied de page comporte une section `docara.shell` avec deux éléments, un paragraphe et un lien.
3. Docara ajoute le trait au-dessus du pied de page et gère les espacements. Le texte s’aligne sur les entrées du menu, sans CSS supplémentaire.

:::code {src="../demonstrator-results/region-footer.page.json" lang=json lines="7-30" highlight="2,7" dedent=true}
:::

## Paramètres

| Paramètre | Effet |
|---|---|
| `enabled` | Affiche ou masque le pied de page |
| `tag` | Type d’élément (`p`, `a`, `span` ou `div`) |
| `text` | Texte de l’élément, limité à 500 caractères |
| `href` | Destination du lien, sous forme de chemin interne ou d’`#ancre` |
| `utilities` | Classes utilitaires de SIMAI Framework pour l’espacement, l’arrière-plan et la disposition |

Pour afficher le pied de page sur tout le site, déplacez `layout` dans `docara.json`.

## Voir aussi

- [Un conseil sous le menu](../region-sidebar/)
- [Configurer la mise en page à trois niveaux](../composition-inheritance/)
- [Régions de la mise en page](/fr/settings/layout-and-regions/)
