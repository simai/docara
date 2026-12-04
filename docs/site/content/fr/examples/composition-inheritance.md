---
description: Découvrez quels réglages une page hérite du site et de sa section, comment les modifier et comment les réinitialiser.
---

# Combiner les réglages du site, de la section et de la page

Les niveaux supérieurs définissent le nom et le thème du site. La section « Paiements » ajoute un bloc sous le menu et masque le sommaire. Une page de cette section rétablit le sommaire, y ajoute une note et affiche le pied de page.

::::example {src="/fr/demonstrator-results/composition-inheritance/page/" label="Résultat"}
### Fichier section.json de la section

:::code {src="../demonstrator-results/composition-inheritance/section.json" lang=json highlight="8-21"}
:::

### Fichier page.json de la page

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json highlight="7-9,22-23"}
:::

### Markdown de la page

:::code {src="../demonstrator-results/composition-inheritance/page.md" lang=markdown}
:::
::::

## Fonctionnement

1. **Niveaux supérieurs.** Le fichier `docara.json` du site définit le thème. Le fichier `section.json` commun aux démonstrations définit le nom « Acme Pay » et les sections de l’en-tête. La section « Paiements » et la page héritent de ces réglages.
2. **Section.** Son fichier `section.json` ajoute un bloc sous le menu et masque le sommaire (`"outline": {"enabled": false}`) pour toutes les pages de la section.
3. **Page.** Dans la région `outline`, `"$reset": true` efface la configuration héritée de la section. La page peut alors redéfinir la colonne de droite en y plaçant le sommaire et sa propre note. Elle active aussi son pied de page, pour elle seule.

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json lines="5-21" highlight="3-5" dedent=true}
:::

Sans `$reset`, Docara fusionnerait les champs de la page avec ceux de la section. Avec la réinitialisation, il suffit de lire `page.json` pour connaître toute la configuration de cette région.

## Réglages à modifier

| Paramètre | Effet |
|---|---|
| `$reset` | Efface la configuration héritée pour permettre de la redéfinir |
| `enabled` | Affiche ou masque la région |
| `sections` | Définit les éléments de la région, dans l’ordre de haut en bas |

## Voir aussi

- [Définir les réglages d’une section avec une exception pour une page](../inheritance/)
- [Pied de page](../region-footer/)
- [Site, section et page](/fr/settings/levels-and-inheritance/)
