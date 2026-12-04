---
description: Champs de docara.json, valeurs par défaut, types et règles de validation. Docara génère ces tableaux à partir des schémas JSON.
tags: [docara-json, configuration, champs, schéma]
---

# docara.json

Le fichier `docara.json` configure l’ensemble du site. C’est ici que vous définissez le répertoire de contenu, l’adresse de base et l’adresse publique, les langues et les règles de routage, la version de la documentation, le fichier de redirections, le panneau de préférences du lecteur, le fichier de verrouillage du framework et l’espace de noms des composants Smart du projet. Les réglages de présentation, de navigation et de lecture définis ici s’appliquent par défaut à toutes les pages.

## Lire les tableaux de champs

Docara génère ces tableaux à partir des schémas JSON et de son propre code. Ils couvrent ainsi tous les champs de `docara.json`. Sous chaque description, la mention « Par défaut » indique la valeur utilisée lorsque le champ est absent. En l’absence de valeur par défaut, le champ est obligatoire ou son omission désactive la fonctionnalité. Les informations techniques précisent le type, la règle de validation et l’emplacement du champ dans le schéma.

Vous pouvez aussi définir les réglages de présentation, de navigation et de lecture dans [section.json et page.json](/fr/reference/section-and-page/). Le guide [Site, section et page](/fr/settings/levels-and-inheritance/) explique comment ces niveaux s’articulent.

## Réglages généraux

:::schema_reference {schema=site scope=site fields=schema,version,title,preset,framework_lock,content_root,documentation_version}
:::

## Adresses et publication

Voir [Adresse du site et moteurs de recherche](/fr/settings/site-address/).

:::schema_reference {schema=site scope=site fields=base_url,site_url,discovery,redirects_file,not_found,page_transforms,portal}
:::

## Langues et traductions

Voir [Langues et routage](/fr/authoring/multilingual-site/).

:::schema_reference {schema=site scope=site fields=locale,default_locale,authoring_locale,locales,locale_routing,translation_tracking}
:::

## Apparence

Voir [Identité visuelle et thème](/fr/settings/branding-and-theme/) et [Mise en page et régions](/fr/settings/layout-and-regions/).

:::schema_reference {schema=site scope=site fields=theme,branding,settings,layout,effects}
:::

## Navigation, lecture et recherche

Voir [Navigation et sections](/fr/authoring/navigation/), [Options de lecture](/fr/settings/reading/), [Recherche](/fr/settings/search/) et [Préférences du lecteur](/fr/settings/reader-preferences/).

:::schema_reference {schema=site scope=site fields=navigation,header_navigation,header,reading,search,reader_preferences}
:::

## Exemples, code et extensions

:::schema_reference {schema=site scope=site fields=examples,code,documentation_tracking,smart}
:::
