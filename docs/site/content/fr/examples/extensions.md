---
description: Ajoutez un composant interactif à votre site en plaçant sa description, son gabarit, son script et ses styles dans le dossier smart/.
---

# Créer un composant pour son projet

Pour compléter les blocs intégrés, vous pouvez ajouter vos propres composants dans le dossier `smart/` du site sans modifier Docara. Cet exemple en présente trois : un générateur de commande d’installation, un calculateur de tarif et des liens de pied de page.

::::example {src="/fr/project-demos/" label="Résultat"}
### Markdown de la page

:::code {src="../project-demos.md" lang=markdown highlight="13-15,21-23"}
:::

### manifest.json

:::code {src="../../../smart/project.install-builder/manifest.json" lang=json highlight="18-32"}
:::

### view/default.json

:::code {src="../../../smart/project.install-builder/view/default.json" lang=json}
:::

### template/default.php

:::code {src="../../../smart/project.install-builder/template/default.php" lang=php}
:::
::::

Dans l’aperçu, choisissez un autre système ou une autre version. La commande d’installation se met à jour immédiatement. Cliquez sur « Copier » pour la copier.

## Fonctionnement

1. Chaque composant occupe un dossier dans `smart/` dont le nom suit la forme `project.nom`.
2. Le fichier `manifest.json` décrit le composant, ses paramètres (`props`), les emplacements pour les éléments imbriqués (`slots`) et les fichiers de styles et de scripts.
3. Le fichier `view/default.json` assemble le composant à partir des éléments de SIMAI Framework, notamment les listes déroulantes `ui.dropdown`, les champs `ui.input` et les cases à cocher `ui.checkbox`. La version française se trouve dans `view/fr.json`. La page la sélectionne avec `"view":"fr"`.
4. Le fichier `template/default.php` définit le balisage produit par Docara pendant la génération. Le script du dossier `assets/` rend ensuite le composant interactif dans le navigateur.

Pour intégrer le composant dans une page, utilisez la même syntaxe que pour les composants de SIMAI Framework.

:::code {src="../project-demos.md" lang=markdown lines="13-15"}
:::

## Fichiers à modifier

| Fichier | Rôle |
|---|---|
| `manifest.json` | Paramètres du composant et types d’éléments imbriqués autorisés |
| `view/default.json` | Éléments qui composent la vue et leurs libellés |
| `template/default.php` | Balisage qui entoure les éléments |
| `assets/*.css`, `assets/*.js` | Présentation et comportement dans le navigateur |

Ces composants n’envoient aucune donnée sur le réseau. Le générateur prépare la commande et le calculateur détermine le total dans le navigateur.

## Voir aussi

- [Composants SIMAI Framework](/fr/components/simai-framework/smart-ui/)
- [Pied de page](../region-footer/)
