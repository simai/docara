---
description: "Assembler un en-tête, un menu à gauche et un sommaire à droite avec trois régions dans page.json et du contenu en Markdown."
---

# En-tête, menu et sommaire

Une page de documentation classique comprend un en-tête, un menu à gauche, le texte de la page et un sommaire à droite. Rédigez le texte en Markdown et déclarez les trois autres éléments par leur nom dans `page.json`.

::::example {src="/fr/demonstrator-results/regions-composed/" label="Résultat"}
### page.json

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json highlight="7-18"}
:::

### Source Markdown de la page

:::code {src="../demonstrator-results/regions-composed.md" lang=markdown}
:::
::::

Cliquez sur « Tester la mise en page adaptative » au-dessus de l’exemple et choisissez un téléphone. Le menu et les rubriques du site deviennent accessibles par le bouton situé à gauche dans l’en-tête. La colonne de droite et son sommaire disparaissent.

## Fonctionnement

1. La page comporte plusieurs régions. `header` correspond à l’en-tête, `sidebar` au menu de gauche et `outline` à la colonne de droite. Le texte Markdown occupe toujours la région principale.
2. Chaque région accueille une section fournie par Docara. `docara.header` affiche le nom du site, la recherche et les réglages, `docara.navigation` le menu du site et `docara.outline` le sommaire.
3. Docara génère le sommaire à partir des titres `##` et `###` de la page. Le menu suit l’arborescence des dossiers du site.

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json lines="5-20" highlight="3,7,11" dedent=true}
:::

Ces trois régions sont activées par défaut sur les pages de documentation. Déclarez-les explicitement lorsque vous modifiez leur contenu, comme dans [l’exemple du conseil sous le menu](../region-sidebar/).

## Paramètres

| Paramètre | Effet |
|---|---|
| `enabled` | Affiche la région (`true`) ou la masque (`false`) |
| `sections` | Sections affichées de haut en bas dans la région, jusqu’à huit |
| `id` | Identifiant en caractères latins qui distingue une section des autres dans la même région |
| `section` | Section Docara à utiliser (`docara.header`, `docara.navigation`, `docara.outline` ou `docara.shell` pour vos propres blocs) |

## Voir aussi

- [Régions de la mise en page](/fr/settings/layout-and-regions/)
- [Un conseil sous le menu](../region-sidebar/)
- [Une page sans colonnes latérales](../regions-disabled/)
