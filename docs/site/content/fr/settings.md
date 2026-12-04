---
description: "Configuration de Docara : héritage, adresses, référencement, identité visuelle, thèmes, disposition, recherche et préférences de lecture."
tags: [réglages, configuration, docara-json]
---

# Configuration du site

Docara valide la configuration JSON à trois niveaux : le site (`docara.json`), la section (`section.json`) et la page (`<page>.page.json`). Repérez le réglage à modifier, éditez le fichier correspondant et vérifiez le plan effectif de la page.

## Rubriques

- [Site, section et page](/fr/settings/levels-and-inheritance/) : réglages propres à chaque niveau,
  héritage, réinitialisation et origine des valeurs.
- [Adresse du site et moteurs de recherche](/fr/settings/site-address/) :
  `base_url`, `site_url`, `sitemap.xml`, `robots.txt` et `llms.txt`.
- [SEO et GEO](/fr/settings/seo-and-geo/) : comment les moteurs de recherche et les assistants d’IA
  découvrent le site, quels champs renseigner et quoi vérifier avant publication.
- [Identité visuelle et thème](/fr/settings/branding-and-theme/) : logo, nom,
  icône du site, couleurs et thèmes clair et sombre.
- [Mise en page et régions](/fr/settings/layout-and-regions/) : disposition, largeur,
  défilement, en-tête, menu, sommaire et pied de page.
- [Recherche](/fr/settings/search/) : index, exclusion de pages et synonymes.
- [Navigation dans la documentation](/fr/settings/reading/) : fil d’Ariane, sommaire
  de la page et liens entre les pages.
- [Préférences de lecture](/fr/settings/reader-preferences/) : choix du thème, de la taille des caractères
  et de la largeur du texte par le lecteur.

Consultez [Site multilingue](/fr/authoring/multilingual-site/) pour les langues et les traductions, et [Menu et sections](/fr/authoring/navigation/) pour la navigation. Les références de [docara.json](/fr/reference/docara-json/) et de [section.json et page.json](/fr/reference/section-and-page/) détaillent les champs, leurs types et leurs valeurs par défaut.

## Modifier un réglage

1. Recherchez le champ dans la référence et vérifiez à quel niveau il est autorisé.
2. Modifiez `docara.json`, le `section.json` le plus proche, le fichier de la page ou
   ses métadonnées Markdown, selon le schéma.
3. Exécutez `docara doctor`, compilez la page avec `build --page`, puis lancez
   `verify-static`. Si la structure commune change, recompilez tout le site.
4. Si la valeur obtenue vous surprend, vérifiez sa provenance dans le
   [plan de la page](/fr/settings/levels-and-inheritance/#retrouver-l-origine-d-une-valeur).
