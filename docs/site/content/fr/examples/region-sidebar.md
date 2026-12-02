---
description: "Ajouter un conseil et un lien sous le menu de gauche avec une deuxième section dans la région sidebar de page.json, sans écrire de HTML."
---

# Un conseil sous le menu

Un conseil accompagné d’un lien s’affiche sous le menu de gauche. Il indique au lecteur quelle page consulter ensuite, même s’il arrive directement depuis un moteur de recherche.

::::example {src="/fr/demonstrator-results/region-sidebar/" label="Résultat"}
### page.json

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json highlight="11-29"}
:::

### Source Markdown de la page

:::code {src="../demonstrator-results/region-sidebar.md" lang=markdown}
:::
::::

Cliquez sur « Tester la mise en page adaptative » au-dessus de l’exemple et choisissez un téléphone. Le menu et le conseil sont alors accessibles par le bouton de l’en-tête.

## Fonctionnement

1. La région `sidebar` contient deux sections. La première, `docara.navigation`, affiche le menu habituel du site.
2. La deuxième, `docara.shell`, accueille vos propres blocs. Ici, elle contient un paragraphe `p` et un lien `a`.
3. Vous configurez ces éléments en renseignant leurs champs. Docara génère le HTML et empêche l’insertion d’un script ou d’un lien externe.

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json lines="11-29" highlight="10,16" dedent=true}
:::

## Paramètres

| Paramètre | Effet |
|---|---|
| `tag` | Type d’élément (`p` pour un paragraphe, `a` pour un lien, ou encore `span` ou `div`) |
| `text` | Texte de l’élément, limité à 500 caractères |
| `href` | Destination du lien, sous forme de chemin interne ou d’`#ancre` |
| `aria_label` | Nom du lien annoncé par les lecteurs d’écran |
| `utilities` | Jusqu’à 16 classes utilitaires de SIMAI Framework pour l’espacement et l’arrière-plan |

Pour afficher ce conseil sur toutes les pages d’une section, déplacez `layout` dans le fichier `section.json` de cette section.

## Voir aussi

- [En-tête, menu et sommaire](../regions-composed/)
- [Une note à côté du sommaire](../region-aside/)
- [Régions de la mise en page](/fr/settings/layout-and-regions/)
