---
description: "Recherche dans le navigateur : activation, pages à exclure, contenu de l’index, synonymes, lien d’ouverture et diagnostic."
tags: [recherche, search, index, synonymes, étiquettes]
---

# Recherche

Docara crée l’index de recherche à la compilation. Le navigateur effectue la recherche localement, sans envoyer les requêtes à un service externe ni utiliser de base de données sur le serveur.

## Activer la recherche

Ajoutez ces réglages dans `docara.json` :

```json
{
  "schema": "docara.site.v1",
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

- `enabled` affiche le bouton et la fenêtre de recherche sur les pages concernées.
- `indexed` inclut ces pages dans l’index.

`section.json` et le fichier de la page héritent des deux réglages. Comme `branding`, `layout`, `navigation` et `settings`, cette branche accepte `$reset`. Consultez l’[exemple](/fr/settings/levels-and-inheritance/#recherche). Recompilez le site entier si la configuration de la recherche change.

## Exclure des pages

Pour exclure une section des résultats, ajoutez ceci dans son fichier `section.json` :

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

`navigation.hidden` et `search.indexed` sont indépendants. Une page absente du menu peut rester accessible par lien direct et apparaître dans les résultats. Ces réglages ne contrôlent pas l’accès : le HTML et l’index JSON sont des fichiers statiques publics. Gardez les secrets et les données à accès restreint hors du site portable.

Si vous activez la recherche pour une langue tout en excluant toutes ses pages, la compilation s’arrête avec `SEARCH_INDEX_LOCALE_EMPTY` avant de supprimer les fichiers de la compilation précédente.

## Contenu de l’index

L’index contient :

- Le titre et la description de la page.
- Les étiquettes `tags` des métadonnées Markdown.
- Le chemin de la page dans l’arborescence des sections utilisée par le menu.
- Les titres Markdown.
- Le texte visible des paragraphes, listes, tableaux et blocs de code.
- Les attributs textuels des composants Smart : `title`, `text`, `supporting-text`, `label` et `description`.

Le texte est extrait de la page générée, sans liste spéciale de composants. Sont exclus `script`, `style`, `template`, les nœuds masqués (`hidden`, `aria-hidden="true"`) et les paramètres techniques. Le menu, le sommaire, le fil d’Ariane et les liens entre pages reposent sur le même arbre que les chemins de section dans l’index.

## Ajouter des synonymes avec des étiquettes

La recherche trouve les mots présents dans la page. Si vos lecteurs cherchent « déploiement » plutôt que « publication », ou « icônes » plutôt que « symboles », ajoutez ces mots dans `tags` au début de la page :

```markdown
---
tags: [déploiement, publication, deploy]
---

# Publier le site
```

Les étiquettes entrent dans l’index sans apparaître sur la page. Une correspondance dans le titre est prioritaire sur une correspondance dans les étiquettes. Celles-ci viennent à leur tour avant les correspondances trouvées uniquement dans le texte ou les intertitres.

Une étiquette contient un mot ou plusieurs mots reliés par `-`. Les lettres minuscules de tout alphabet, les chiffres et les signes `.`, `_` et `-` sont admis, par exemple `déploiement`, `i18n` ou `material-symbols`. Un espace ou une majuscule provoque `FRONT_MATTER_TAG_INVALID`. La recherche compare les préfixes : `publication` correspond à « publi », mais pas à « publier ». Ajoutez chaque forme nécessaire comme étiquette distincte.

## Fonctionnement dans le navigateur

La fenêtre utilise le composant `sf-search` de SIMAI Framework. Docara lui fournit les pages de la langue actuelle, classées selon le titre, les étiquettes, les intertitres et le texte. L’index est chargé à la première requête. Cliquez sur Rechercher, appuyez sur `Cmd/Ctrl + K` ou sur `/`, saisissez au moins deux caractères, puis choisissez un résultat avec les flèches et Entrée. Sur écran large, un extrait autour de la correspondance apparaît à droite. Le navigateur conserve les recherches récentes. Échap efface d’abord la requête. Si le champ est vide, Échap ferme la fenêtre et rend le focus au bouton.

### Ouvrir la recherche avec un lien

Utilisez `#docara-search` comme cible du lien Markdown :

```markdown
Vous ne trouvez pas la réponse ? [Ouvrez la recherche](#docara-search).
```

Le lien fonctionne dans un paragraphe, une liste, un bouton d’en-tête ou un appel à l’action. À la compilation, il pointe vers l’accueil de la langue et reçoit l’attribut `data-docara-search-open`. Le script `_docara/search.js` ouvre alors la même fenêtre que le bouton Rechercher. Sans JavaScript, ou lorsque `search.enabled: false` pour la page, le lien mène à l’accueil. La [page 404](/fr/build/hosting/#page-404) intégrée utilise ce mécanisme.

La recherche normalise la casse, Unicode et les deux variantes russes de la lettre e (U+0435 et U+0451). Elle classe les résultats selon le titre, les étiquettes `tags`, les intertitres, la description et le corps du texte. Cette recherche locale en texte intégral fonctionne par préfixe, sans correction orthographique, analyse morphologique ni recherche sémantique par IA.

## Si la recherche ne fonctionne pas

1. Vérifiez que `search.enabled: true` figure dans le plan résolu de la page.
2. Vérifiez la présence de `_docara/search-index.json` et `_docara/search.js`.
3. Exécutez `php vendor/bin/docara verify-static build_production`.
4. Corrigez la première erreur de recherche signalée, puis recompilez le site.

« Aucun résultat » indique une recherche valide sans correspondance. « La recherche est temporairement indisponible » signifie que l’index n’a pas pu être chargé ou ne respecte pas le contrat de la version verrouillée.

## Voir aussi

- [Métadonnées de la page](/fr/authoring/markdown/#métadonnées-de-la-page) : emplacement des étiquettes `tags`.
- [Codes d’erreur de recherche](/fr/reference/errors/site/#recherche)
- [Menu et sections](/fr/authoring/navigation/) : pages masquées et recherche.
