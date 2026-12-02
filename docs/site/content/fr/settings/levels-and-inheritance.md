---
description: Comment Docara combine les réglages du site, des sections et des pages. Comprendre l’héritage, réinitialiser une branche et retrouver l’origine d’une valeur.
tags: [réglages, configuration, héritage, reset, docara-json, section-json, page-json]
---

# Site, section et page

Docara lit la configuration dans des fichiers JSON à trois niveaux :

| Niveau | Fichier | Portée |
| --- | --- | --- |
| Site | `docara.json` | Toutes les pages |
| Section | `section.json` | Le répertoire et toutes ses pages descendantes |
| Page | `<page>.page.json` | Une seule page Markdown |

Chaque fichier indique son `schema`. Le champ facultatif `version` vaut `1` lorsqu’il est présent. Il identifie le format du fichier et non la version de la documentation. Un champ inconnu, un type incorrect, une branche de présentation vide ou un chemin dangereux arrêtent la compilation. Les références de [docara.json](/fr/reference/docara-json/) et de [section.json et page.json](/fr/reference/section-and-page/) décrivent les champs autorisés.

## Champs disponibles par niveau

| Champ | Site | Section | Page |
| --- | :---: | :---: | :---: |
| `preset`, `title`, `locale` | ✓ | ✓ | ✓ |
| `branding`, `layout`, `settings`, `examples`, `code` | ✓ | ✓ | ✓ |
| `navigation`, `header_navigation`, `search`, `reading` | ✓ | ✓ | ✓ |
| `reader_preferences` | ✓ | — | — |
| `framework_lock`, `content_root`, `base_url`, `site_url`, `default_locale`, `locales`, `locale_routing`, `translation_tracking`, `documentation_tracking` | ✓ | — | — |
| `documentation_version`, `redirects_file`, `page_transforms`, `not_found`, `discovery`, `portal`, `theme`, `effects`, `smart` | ✓ | — | — |
| `description`, `slug` | — | — | ✓ |

`section.json` s’applique à la page de présentation voisine du répertoire et à toutes ses pages descendantes. Il ne peut définir ni le fichier de verrouillage du Framework, ni la racine du contenu, l’adresse de base, le registre des langues, la version de la documentation, les redirections ou l’espace de noms du projet. Omettez ce fichier si la branche n’a pas de réglage particulier.

Le fichier de page est également facultatif. Sans `install.page.json`, `install.md` hérite des réglages du site et des sections parentes. Le texte reste dans `<route>.md`. Les [métadonnées Markdown](/fr/authoring/markdown/#métadonnées-de-la-page) acceptent `title`, `description`, `tags`, `draft` et `translation_key`. Utilisez le fichier de page pour `slug`, la présentation, le menu et la disposition. Si vous renommez une page, recompilez tout le site et créez une [redirection](/fr/authoring/redirects/) depuis l’ancienne adresse.

## Valeurs intégrées et modèle de départ

Docara commence par les valeurs intégrées suivantes :

| Champ | Valeur intégrée |
| --- | --- |
| `content_root` | `"content"` |
| `layout.key` | `"docara.docs"` |
| `layout.container.max` | `7` |
| `layout.content.gap` | `0` |
| `layout.scrollbar.preset` | `"overlay"` |
| `layout.regions.header.enabled` | `true` |
| `layout.regions.sidebar.enabled` | `true` |
| `layout.regions.main.enabled` | `true` |
| `layout.regions.outline.enabled` | `true` |
| `layout.regions.footer.enabled` | `false` |
| `search.enabled` | `false` |
| `search.indexed` | `true` |
| `reading.breadcrumbs` | `true` |
| `reading.toc` | `true` |
| `reading.mobile_toc` | `"auto"` |
| `reading.toc_depth` | `3` |
| `reading.previous_next` | `true` |
| `examples.fullscreen` | `true` |
| `examples.wrap` | `true` |
| `code.wrap` | `true` |

Le modèle de `init` ajoute ensuite ses valeurs dans `docara.json` : présentation `docs`, langue, `base_url` à la racine, identité visuelle, largeur de conteneur `7`, thème du système, version de la documentation, fichier de redirections, recherche active et préférences de lecture avec le champ du thème. Vous pouvez consulter et modifier ces valeurs directement dans le projet.

## Exemple de docara.json

```json
{
  "schema": "docara.site.v1",
  "title": "Mon projet",
  "preset": "docs",
  "content_root": "content/fr",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "fr",
  "locales": {
    "missing_page_policy": "skip",
    "fr": {
      "label": "Français",
      "direction": "ltr",
      "content_root": "content/fr",
      "public_prefix": "fr",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "documentation_version": "current",
  "redirects_file": "redirects.json",
  "base_url": "/",
  "branding": {
    "title": "Mon projet",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  },
  "layout": {
    "key": "docara.docs",
    "container": { "max": 7 },
    "content": { "gap": 0 },
    "scrollbar": { "preset": "overlay" }
  },
  "settings": {
    "theme": "system",
    "modal_blur": "none",
    "ui_radius": "default"
  },
  "examples": {
    "fullscreen": true,
    "wrap": true
  },
  "code": {
    "wrap": true
  },
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.font_size", "appearance.content_width"]
      }
    ]
  },
  "search": { "enabled": true, "indexed": true },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Pour une section, par exemple dans `content/fr/guides/section.json` :

```json
{
  "schema": "docara.section.v1",
  "title": "Guides",
  "branding": { "label": "Guide d’utilisation" },
  "layout": { "container": { "max": 6 } },
  "search": { "indexed": true },
  "reading": { "toc_depth": 4 }
}
```

Pour une page, par exemple dans `content/fr/guides/install.page.json` :

```json
{
  "schema": "docara.page.v1",
  "title": "Installation",
  "description": "Installer le projet.",
  "slug": "guides/install",
  "navigation": { "order": 20 },
  "reading": { "previous_next": false }
}
```

## Ordre d’héritage

Pour `content/guides/install.md`, les couches s’appliquent dans cet ordre :

:::steps
1. Valeurs intégrées de Docara.
2. `docara.json`.
3. `section.json` facultatif à la racine.
4. `content/section.json`.
5. `content/guides/section.json`.
6. `content/guides/install.page.json`.
7. Contenu Markdown.

:::

Chaque couche remplace uniquement les valeurs qu’elle définit explicitement. Un niveau plus proche de la page ne peut remplacer que les champs qu’il accepte. La fusion des objets n’autorise pas de clés inconnues.

| Entrée | Résultat |
| --- | --- |
| Champ absent | Conserve la valeur héritée. |
| Objet avec une partie des clés | Fusionne les objets de manière récursive. |
| Tableau | Remplace entièrement le tableau précédent. |
| Scalaire | Remplace la valeur précédente. |
| `{}` ou `[]` dans une branche de présentation | Erreur de schéma. |
| `{"$reset": true}` | Vide la branche et laisse un objet vide. |
| Réinitialisation avec d’autres clés | Vide la branche, puis la remplit avec les nouvelles clés. |

Pour retrouver la valeur d’un niveau supérieur, supprimez le champ du niveau le plus proche. Recopier tout l’objet effectif dans un niveau inférieur masque l’origine des valeurs et empêche de bénéficier des futures améliorations des valeurs par défaut.

La partie structurelle de `layout` fait exception. Après une réinitialisation, Docara restaure le `layout.key` enregistré et la liste complète de `layout.regions` pour que la structure reste vérifiable. `layout.container` reprend la valeur intégrée `{"max": 7}` si la nouvelle configuration ne fournit pas d’autre valeur. Les anciens réglages de mise en page de l’auteur sont supprimés.

La même hiérarchie s’applique à `examples.fullscreen`, `examples.wrap` et `code.wrap`. `fullscreen` active l’aperçu adaptatif d’un exemple isolé. Le nom est conservé pour compatibilité. Les paramètres `fullscreen` et `wrap` d’un `:::example` particulier s’appliquent après la configuration effective et concernent uniquement ce bloc.

## Exemples d’héritage et de réinitialisation

### Remplacer une partie d’un objet

L’identité visuelle à la racine peut définir `title`, `label` et `logo`. Cette section remplace uniquement `label` :

```json
{
  "schema": "docara.section.v1",
  "branding": { "label": "API" }
}
```

`title` et `logo` restent hérités.

### Réinitialiser puis définir de nouvelles valeurs

Pour retirer les images héritées et ne garder qu’un nom en texte :

```json
{
  "schema": "docara.page.v1",
  "branding": {
    "$reset": true,
    "title": "Version imprimable"
  }
}
```

La page n’hérite plus de `logo`, `logo_dark`, `favicon` ni de `label`.

### Réinitialiser sans fournir de valeur

```json
{
  "schema": "docara.page.v1",
  "navigation": { "$reset": true }
}
```

Dans le plan effectif, `navigation` devient un objet JSON vide. L’origine de la branche indique le fichier de la page. Les anciennes valeurs disparaissent : la page redevient visible et n’a plus d’ordre explicite. Si vous omettez complètement la branche dans le fichier de page, les anciennes valeurs sont héritées.

### Recherche

La section suivante exclut ses pages de l’index :

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

Une page peut vider la branche et définir intégralement le résultat :

```json
{
  "schema": "docara.page.v1",
  "search": {
    "$reset": true,
    "enabled": true,
    "indexed": true
  }
}
```

Avec seulement `{"indexed": true}`, sans réinitialisation, la page hérite toujours de `enabled`.

### Navigation dans la documentation

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "$reset": true,
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 2,
    "previous_next": false
  }
}
```

La réinitialisation concerne uniquement `reading`. L’identité visuelle, la disposition, la recherche et la navigation sont héritées séparément.

### Régions de la page

Une section peut désactiver le sommaire de droite pour toutes ses pages descendantes :

```json
{
  "schema": "docara.section.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": false }
    }
  }
}
```

Une page peut le réactiver :

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": true }
    }
  }
}
```

La liste `sections` est héritée. Si vous fournissez explicitement un tableau `sections`, il remplace toute la composition précédente. Consultez [Mise en page et régions](/fr/settings/layout-and-regions/).

L’[exemple de composition entre site, section et page](/fr/examples/composition-inheritance/) présente une identité visuelle héritée, le remplacement de la barre latérale, une zone latérale désactivée pour la section puis rétablie pour une page, et un pied de page activé sur une seule page.

## Retrouver l’origine d’une valeur

Après compilation, ouvrez le registre situé à côté du résultat :

```text
build_<environment>.docara/resolved-page-plans.json
```

Cherchez la page par `output` ou `url`, puis procédez comme suit :

1. Consultez `resolved_page_plan.configuration` pour voir le résultat.
2. Relevez le pointeur JSON du champ, par exemple `/layout/container/max`.
3. Recherchez ce pointeur dans `provenance`.
4. Vérifiez la source indiquée et son empreinte SHA-256 dans `trace`.

`@defaults` désigne une valeur intégrée. `docara.json`, `section.json` ou le fichier de la page indiquent le fichier exact qui définit la valeur. Si le pointeur n’existe plus après une réinitialisation, la valeur a été supprimée. Le pointeur de la branche vidée reste présent et désigne le fichier qui l’a réinitialisée. Les champs du registre sont décrits dans [Schémas JSON](/fr/reference/schemas/#plan-d-une-page-après-génération).

Pour une seule page, ces commandes donnent accès aux mêmes informations :

```bash
docara inspect page /fr/components/blocks/alert/ --json
docara build production --page=/fr/components/blocks/alert/
```

## Quand recompiler tout le site ?

Les modifications apportées aux langues, adresses, menus, textes partagés de `lang.json`, schémas ou fichiers `section.json` nécessitent une compilation complète. Elles touchent le menu, la recherche, les liens entre pages et plusieurs pages descendantes. Pour le texte ou les réglages d’une seule page, `build --page` suffit si vous avez gardé le registre de la dernière compilation complète.

## Voir aussi

- [docara.json](/fr/reference/docara-json/) : tous les champs du site.
- [section.json et page.json](/fr/reference/section-and-page/) : champs des sections et des pages.
- [Identité visuelle et thème](/fr/settings/branding-and-theme/)
