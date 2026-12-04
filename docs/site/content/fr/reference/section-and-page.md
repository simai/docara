---
description: Champs de section.json et de page.json, valeurs par défaut, types et règles de validation, paramètres de présentation communs et métadonnées des pages.
tags: [section-json, page-json, front-matter, configuration, champs]
---

# section.json et page.json

`section.json` configure une section entière, y compris sa page de présentation adjacente et toutes les pages du répertoire. Le fichier `<page>.page.json` précise la configuration d’une seule page et permet aussi de définir sa description (`description`) et son segment d’URL (`slug`). Le guide [Site, section et page](/fr/settings/levels-and-inheritance/) explique comment hériter des réglages et comment les réinitialiser.

## Lire les tableaux de champs

Docara génère ces tableaux à partir des schémas JSON. Lorsqu’un champ est absent, sa valeur est héritée du fichier `section.json` parent le plus proche ou de `docara.json`. La mention « Par défaut » sous la description indique la valeur intégrée à Docara si aucun niveau ne définit le champ. Les informations techniques précisent le type, la règle de validation et l’emplacement dans le schéma.

## section.json

### Réglages généraux

:::schema_reference {schema=section scope=section fields=schema,version,title,locale,preset}
:::

### Apparence

:::schema_reference {schema=section scope=section fields=branding,settings,layout}
:::

### Navigation, lecture et recherche

:::schema_reference {schema=section scope=section fields=navigation,header_navigation,reading,search}
:::

### Exemples et code

:::schema_reference {schema=section scope=section fields=examples,code}
:::

## page.json

### Réglages généraux

:::schema_reference {schema=page scope=page fields=schema,version,title,description,slug,locale,preset}
:::

### Apparence

:::schema_reference {schema=page scope=page fields=branding,settings,layout}
:::

### Navigation, lecture et recherche

:::schema_reference {schema=page scope=page fields=navigation,header_navigation,reading,search}
:::

### Exemples et code

:::schema_reference {schema=page scope=page fields=examples,code}
:::

## Champs de présentation communs

Ces branches sont identiques aux trois niveaux de configuration. Le tableau est généré à partir de `presentation.schema.json`.

:::schema_reference {schema=presentation scope=shared}
:::

## Métadonnées Markdown

Le bloc de métadonnées (front matter) au début d’une page Markdown accepte uniquement les clés `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile` et `composition_recipe`. La rubrique [Métadonnées de la page](/fr/authoring/markdown/#métadonnées-de-la-page) décrit le rôle de chaque clé.
