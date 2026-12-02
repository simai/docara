---
description: Définissez les réglages communs à une section dans section.json et modifiez un seul réglage pour une page.
---

# Définir les réglages d’une section avec une exception pour une page

La section « Référence de l’API » utilise une colonne étroite et masque le sommaire. Une page qui contient un grand tableau a besoin de plus d’espace. Elle élargit sa colonne et conserve les autres réglages de la section.

::::example {src="/fr/demonstrator-results/inheritance/page/" label="Résultat"}
### Fichier section.json de la section

:::code {src="../demonstrator-results/inheritance/section.json" lang=json highlight="4-10"}
:::

### Fichier page.json de la page

:::code {src="../demonstrator-results/inheritance/page.page.json" lang=json highlight="5-7"}
:::

### Markdown de la page

:::code {src="../demonstrator-results/inheritance/page.md" lang=markdown}
:::
::::

## Fonctionnement

1. Le fichier `section.json` se trouve dans le dossier de la section. Ses réglages s’appliquent à toutes les pages de ce dossier et de ses sous-dossiers.
2. La section fixe une largeur de colonne réduite (`container.max: 4`) et masque le sommaire ainsi que les liens vers les pages précédente et suivante.
3. Le fichier `page.json` qui porte le nom de la page modifie uniquement la largeur. Le sommaire et les liens de navigation restent masqués.

Docara lit d’abord le fichier `docara.json` du site, puis les fichiers `section.json` en descendant dans l’arborescence, et enfin le fichier `page.json` de la page. Chaque fichier modifie uniquement les réglages qu’il contient.

## Réglages à modifier

| Paramètre | Effet |
|---|---|
| `layout.container.max` | Largeur de la colonne de texte, de 1 à 8 |
| `reading.toc` | Affichage du sommaire de la page |
| `reading.previous_next` | Liens vers les pages précédente et suivante en bas de page |
| `reading.breadcrumbs` | Fil d’Ariane au-dessus du titre |

## Voir aussi

- [Combiner les réglages du site, de la section et de la page](../composition-inheritance/)
- [Site, section et page](/fr/settings/levels-and-inheritance/)
