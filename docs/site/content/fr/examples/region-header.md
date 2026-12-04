---
description: "Ajouter le bouton d’action principal à côté du logo avec une section dans page.json, sans écrire de HTML."
---

# Un bouton d’action dans l’en-tête

Placez l’action principale du site à côté du logo, par exemple « Obtenir une clé », « Commencer » ou « Télécharger ». Une seule section dans `page.json` suffit, sans écrire de HTML.

::::example {src="/fr/demonstrator-results/region-header/" label="Résultat"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="12-29"}
:::

### Source Markdown de la page

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::

Cliquez sur « Tester la mise en page adaptative » au-dessus de l’exemple et changez la largeur. Sur un grand écran, le bouton apparaît à droite, juste avant la recherche. Sur un téléphone, l’en-tête se replie et le bouton rejoint les rubriques dans le menu latéral.

## Fonctionnement

1. L’en-tête est composé de sections. La première, `docara.header`, fournit l’en-tête standard de Docara avec le nom du site, ses rubriques, la recherche et les réglages.
2. La deuxième ajoute un bouton `ui.button` de SIMAI Framework. Docara place les éléments que vous ajoutez à l’en-tête à droite, avant la recherche.
3. Docara vérifie les paramètres du bouton à la compilation. Une faute dans le nom d’un paramètre interrompt la compilation avec un message d’erreur explicite.

:::code {src="../demonstrator-results/region-header.page.json" lang=json lines="10-31" highlight="3-20" dedent=true}
:::

Le nom « Acme Pay » et les rubriques de l’en-tête proviennent du fichier `section.json` commun aux démonstrations. Il est donc inutile de les répéter dans `page.json`. Sur un site en production, ces éléments sont généralement définis une seule fois dans `docara.json`.

## Paramètres

| Paramètre | Effet |
|---|---|
| `text` | Texte du bouton |
| `preset` | Style du bouton (`primary` pour l’action principale, `secondary` pour une action secondaire) |
| `aria-label` | Nom du bouton annoncé par les lecteurs d’écran lorsque le libellé visible ne suffit pas |
| Ordre des sections | Ordre des éléments de l’en-tête |

Pour afficher le bouton sur toutes les pages d’une section, déplacez `layout` de `page.json` vers le fichier `section.json` de cette section.

## Voir aussi

- [Régions de la mise en page](/fr/settings/layout-and-regions/)
- [Composants SIMAI Framework](/fr/components/simai-framework/smart-ui/)
