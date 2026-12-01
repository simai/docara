# Fichiers du projet

Un nouveau projet contient trois fichiers JSON à la racine, un répertoire de pages et un fichier interne où Docara répertorie les fichiers dont il assure la gestion.

## Arborescence du projet

```text
docara.json
redirects.json
simai-framework.lock.json
assets/
  logo.svg
  logo-dark.svg
  favicon.svg
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
content/
  fr/
    lang.json
    section.json
    index.md
    guides.md
    guides/
      section.json
      install.md
      install.page.json  # composition facultative de la page
translations.lock.json  # état validé des traductions (facultatif)
.docara/
  engine/
    ownership.json
```

## Configuration du site, des sections et des pages

`docara.json` définit les réglages globaux et désigne le fichier `redirects_file`. `redirects.json` associe les anciennes adresses internes à leurs destinations. Vous pouvez omettre le champ et le fichier si vous n’avez pas d’anciennes adresses à conserver. Chaque `section.json` s’applique à son répertoire et à ses sous-répertoires. Ajoutez-le lorsque cette branche requiert des réglages particuliers.

Le fichier facultatif `<page>.page.json` configure une seule page. `install.md` se compile sans `install.page.json` et hérite alors des réglages du site et des sections parentes. Utilisez JSON pour modifier la route, la présentation, la navigation, la disposition ou un autre comportement propre à la page. Définissez `title`, `description`, `tags`, `draft` et `translation_key` dans l’en-tête de métadonnées du Markdown.

Privilégiez une structure à plat : `content/fr/guides.md` correspond à la route `/fr/guides/` et le répertoire voisin `content/fr/guides/` contient les pages enfants et `section.json`. Docara accepte aussi `content/fr/guides/index.md`. Si les deux variantes existent, la compilation s’arrête avec `PAGE_SOURCE_ROUTE_AMBIGUOUS`.

À tous les niveaux, utilisez le nom `section.json`, sans trait de soulignement initial. Si un ancien projet contient `_section.json`, renommez-le : la compilation s’arrête avec `SECTION_DESCRIPTOR_LEGACY_NAME` pour éviter de perdre les réglages.

## Fichiers générés par Docara

Les répertoires `build_local` et `build_production` contiennent les résultats de compilation. Le répertoire interne `_docara` est lui aussi créé à la compilation.

`.docara/engine` contient les fichiers gérés par le paquet Docara. `ownership.json` en dresse la liste. Lors d’une mise à jour, Docara conserve temporairement le plan et les paquets vérifiés pour permettre un retour en arrière. Laissez Docara gérer ces fichiers.

## Fichiers gérés par le projet

`content`, `assets`, les fichiers JSON à la racine et `composer.lock` appartiennent au projet. Les mises à jour de Docara les préservent.

- `examples/` contient les sources des exemples interactifs. Plusieurs pages et plusieurs langues peuvent partager un même répertoire d’exemple.
- Seule la commande protégée `translations accept` modifie `translations.lock.json`. La consultation de l’état des traductions et la compilation du site préservent son contenu.
- Le répertoire racine `assets/` convient aux logos et à l’icône du site. Les images des pages peuvent rester auprès des fichiers Markdown. Indiquez les chemins des éléments d’identité visuelle dans `docara.json`. Docara les vérifie avant d’effacer le résultat de la compilation précédente.

Poursuivez avec [Configuration et héritage entre site, sections et pages](/fr/settings/levels-and-inheritance/).
