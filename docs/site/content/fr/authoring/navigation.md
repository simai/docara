---
description: Organisez le menu Docara à partir des fichiers Markdown. Classez et masquez des pages, regroupez les sections et adaptez la navigation aux petits écrans.
tags: [menu, navigation, sections, ordre, visibilité]
---

# Menu et sections

Docara construit le menu gauche à partir des fichiers Markdown. Ajoutez une page et elle apparaît dans le menu. Déplacez son fichier et sa position change dans l’arborescence. Vous n’avez pas de liste distincte à maintenir.

## Construction de l’arborescence

Les répertoires et fichiers Markdown déterminent la hiérarchie indépendamment du `slug` public. Une page de section et un répertoire de même nom forment une entrée unique : son lien ouvre la présentation et un bouton distinct déplie les pages de la section.

```text
content/
  guides.md
  guides/
    install.md
    configuration.md
    configuration/
      theme.md
      advanced/
        overrides.md
```

Vous pouvez utiliser `guides/index.md` à la place de `guides.md`, mais les deux ne peuvent pas coexister. Les répertoires sans page d’introduction forment des groupes sans lien.

Le menu accepte jusqu’à quatre niveaux. Au-delà, `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` arrête la compilation. Remontez la page d’un niveau ou regroupez des sections.

## Ordre et visibilité

Réglez l’ordre et la visibilité dans le fichier voisin `<page>.page.json`. Pour une section, utilisez celui de sa page d’introduction, par exemple `guides.page.json` :

```json
{
  "schema": "docara.page.v1",
  "navigation": { "order": 20 }
}
```

- `navigation.order` est un entier positif ou nul. Les valeurs les plus faibles apparaissent en premier parmi les pages de même niveau.
- Les pages sans `order` viennent après celles qui ont un ordre explicite.
- En cas d’égalité, le chemin stable du fichier source départage les pages.
- `navigation.hidden: true` masque la page dans le menu.

Définissez `order` pour toutes les pages d’une section. Sinon, l’ordre dépend des noms de fichiers, qui reflètent rarement le parcours de lecture.

Une page masquée reste un fichier HTML public accessible par lien direct. Pour l’exclure aussi de la recherche, définissez `search.indexed: false`. Si elle a des descendants visibles, le menu conserve la branche comme groupe sans lien. Ni `hidden` ni `indexed` ne limitent l’accès.

## Menu supérieur du site

Configurez les liens principaux de l’en-tête dans `content/<locale>/section.json` à la racine de la langue. Chaque langue a ses propres libellés et peut proposer d’autres entrées ou un autre ordre :

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {
        "id": "guide",
        "label": "Guide",
        "href": "/fr/start/",
        "sections": ["/fr/start/", "/fr/authoring/", "/fr/settings/", "/fr/build/"]
      },
      {"id": "components", "label": "Composants", "href": "/fr/components/"}
    ]
  }
}
```

`id` est un identifiant technique stable, `label` le libellé traduit et `href` une route interne, une ancre ou une adresse HTTPS sûre. Le menu accepte jusqu’à huit entrées sur un seul niveau.

Pour afficher l’icône du dépôt à droite de l’en-tête après la recherche, les langues et les préférences, ajoutez une adresse `https://…` dans le champ `repository` de `header_navigation` :

```json
{
  "header_navigation": {
    "enabled": true,
    "repository": "https://github.com/simai/docara",
    "items": [{"id": "home", "label": "Accueil", "href": "/fr/"}]
  }
}
```

Docara affiche le logo GitHub pour les adresses de github.com et une icône de code générique pour les autres. Le nom accessible vient de `navigation.repository` dans `lang.json`. L’icône apparaît seulement si `repository` est renseigné. Supprimez le champ pour la masquer sur tout le site. Une section imbriquée hérite du réglage. Pour la masquer uniquement dans cette section, déclarez `header_navigation` avec `"$reset": true` et reprenez les autres champs sans `repository`.

Le champ facultatif `sections` regroupe plusieurs sections de premier niveau sous une même entrée sans en modifier les adresses. Sur toutes leurs pages, cette entrée est active et la barre latérale réunit les sections en conservant un groupe par section. L’en-tête peut ainsi rester limité à deux ou trois entrées. Pour désactiver le menu dans une section imbriquée, utilisez `"header_navigation": {"enabled": false}`. Pour remplacer la liste héritée, fournissez un nouveau tableau `items` : les listes sont héritées en entier.

Une entrée du menu supérieur est active sur sa page principale et sur les pages de sa section. À la compilation, Docara choisit une seule entrée : celle qui apparaît le plus haut dans la chaîne des sections de la page actuelle ou, à défaut, celle dont le préfixe d’adresse correspond le plus précisément. Le lien d’accueil n’est actif que sur l’accueil. La page actuelle reçoit `aria-current="page"` et la section actuelle `aria-current="true"`. Les deux reprennent le style de sélection du menu gauche.

Le composant `sf-header-site` de SIMAI Framework assure l’en-tête commun aux sites SIMAI. Sur grand écran, le menu supérieur se place entre la marque et les boutons de recherche, langue, préférences et dépôt. Sous 1152 px (seuil `xl`), un bouton précède la marque et les liens passent dans le panneau de navigation : le groupe principal précède alors l’arbre de documentation. Sans menu supérieur, le bouton apparaît sous 960 px (`lg`), lorsque le menu gauche disparaît. Sur une page de présentation sans arborescence, le panneau contient seulement les liens principaux. Utilisez son bouton, Échap, un clic à l’extérieur ou un lien pour le fermer. La position de défilement est conservée.

## Arborescence complète ou section actuelle

`navigation.scope=section` limite le panneau aux pages de la section supérieure en cours de lecture. `navigation.scope=site` affiche tout l’arbre.

Si le site possède un menu supérieur, `section` est la valeur par défaut : le lecteur choisit une section en haut et trouve ses pages à gauche. Incluez donc les principales sections dans ce menu. Sans menu supérieur, la valeur par défaut est `site`. Un `navigation.scope` explicite est prioritaire.

Les pages d’une section masquée dans le menu du site (`navigation.hidden: true` dans son `section.json`), par exemple une section de démonstrations, affichent l’arbre complet. Pour les limiter à leurs propres pages, ajoutez `"scope": "section"` dans le même fichier :

```json
{
  "schema": "docara.section.v1",
  "navigation": {"hidden": true, "scope": "section"}
}
```

Le panneau latéral classe alors les pages selon `order`, et la section reste masquée dans le menu du site.

Le menu supérieur, le fil d’Ariane, la recherche et les liens entre pages continuent d’utiliser l’arbre complet.

## Page actuelle et petits écrans

Le lien actif reçoit `aria-current="page"` et ses ancêtres sont dépliés. Sur grand écran, l’arbre reste à gauche. Sur petit écran, le panneau s’ouvre au-dessus de l’article sans déplacer son contenu. Échap, le bouton de fermeture ou un clic sur le fond assombri le ferment. Le focus revient au bouton d’ouverture.

Le fil d’Ariane, le sommaire et les liens Précédente et Suivante reposent sur le même arbre et en conservent l’ordre. Consultez [Navigation dans la documentation](/fr/settings/reading/). Les pages de présentation (`preset: landing`) omettent ces éléments.

Le même composant Smart `docara.navigation` affiche le menu dans trois vues : `header` (en haut), `tree` (arbre gauche) et `compact` (panneau mobile). Les réglages du site ne choisissent ni modèle, ni classe, ni méthode de rendu pour le menu. Pour modifier ou étendre la navigation dans une région, consultez [Mise en page et régions](/fr/settings/layout-and-regions/).

## Après les modifications

Recompilez tout le site après l’ajout, le renommage ou la suppression d’une page, ou la modification de `order`, de `hidden` ou du menu supérieur. Le menu, la recherche, le fil d’Ariane et les liens entre pages dépendent de données communes au site. Si vous renommez une page, créez une [redirection](/fr/authoring/redirects/) depuis l’ancienne adresse.

## Voir aussi

- [Navigation dans la documentation](/fr/settings/reading/) : fil d’Ariane et liens entre pages.
- [Redirections](/fr/authoring/redirects/)
- [Champs navigation et header_navigation](/fr/reference/section-and-page/)
