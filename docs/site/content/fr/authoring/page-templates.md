---
description: Définissez les sections et leur ordre dans docara.authoring.json, vérifiez leur conformité et créez des pages à partir de modèles comportant des sections générées.
---

# Modèles de page

Un modèle définit les sections `##` des pages d’une même famille, leur ordre et celles qui sont obligatoires. Le lecteur retrouve ainsi la même information au même endroit sur chaque fiche de référence. Les rédacteurs et les assistants IA disposent d’une structure commune.

Un [profil](/fr/authoring/page-profiles/) identifie le type de page, par exemple une fiche de référence, et vérifie des caractéristiques générales comme la présence de listes ou de tableaux. Le modèle identifie chaque section par son titre. Il peut être associé à un profil, dont héritent les pages créées à partir du modèle.

Les modèles sont facultatifs. Si aucune page n’en utilise, Docara n’ajoute aucune vérification.

## Exemple

Ce modèle définit les fiches de composants. Une règle l’applique à toutes les pages de `components/` :

```json
{
  "schema": "docara.authoring.v1",
  "templates": {
    "component": {
      "description": "Fiche de référence d’un composant.",
      "profile": "reference",
      "sections": [
        {"id": "example", "heading": "Exemple", "required": true, "example": true},
        {"id": "markup", "heading": "Balisage", "required": true,
         "hint": "Balisage minimal valide et éléments obligatoires."},
        {"id": "variants", "heading": "Variantes", "example_per_subsection": true},
        {"id": "accessibility", "heading": "Accessibilité", "required": true},
        {"id": "classes", "heading": "Classes", "required": true, "generated": true},
        {"id": "see-also", "heading": "Voir aussi"}
      ]
    }
  },
  "rules": [
    {"match": "components/**", "template": "component"}
  ]
}
```

La page commence par un titre `#` et une brève introduction, puis viennent `## Exemple`, `## Balisage` et les autres sections. « Variantes » et « Voir aussi » sont facultatives. Les autres sections sont obligatoires.

## Champs d’un modèle

| Champ | Fonction |
| --- | --- |
| `templates` | Modèles du projet. La clé est l’identifiant du modèle, composé de lettres latines minuscules, de chiffres, de `_` et de `-`. |
| `description` | Usage du modèle. Cette description aide un assistant IA à le choisir. |
| `profile` | Profil des pages créées à partir du modèle. Un profil indiqué dans les métadonnées ou par une règle avec `profile` est prioritaire. |
| `other_sections` | Avec `true`, la page peut contenir des sections `##` absentes du modèle. Avec la valeur par défaut `false`, une section supplémentaire déclenche un avertissement. |
| `sections` | Sections dans l’ordre attendu. |
| `sections[].id` | Identifiant stable de la section, utilisé dans `template_omit`. |
| `sections[].heading` | Texte du titre `##` : une chaîne commune à toutes les langues ou un objet par langue, par exemple `{"fr": "Exemple", "en": "Example"}`. |
| `sections[].required` | Avec `true`, la section est obligatoire. |
| `sections[].example` | Avec `true`, la section doit contenir un exemple interactif `:::example`. |
| `sections[].example_per_subsection` | Avec `true`, chaque sous-section `###` doit contenir un exemple interactif de la variante ou de l’état présenté. |
| `sections[].generated` | Avec `true`, un programme du projet rédige la section. Voir [Sections générées](#sections-générées). |
| `sections[].hint` | Consigne de rédaction insérée en commentaire à la création de la page. |

## Attribution d’un modèle

La première correspondance dans l’ordre suivant l’emporte :

1. Le champ `template` des métadonnées de la page.
2. Une règle de `rules` contenant `template` et dont le chemin correspond à la page.

Si plusieurs règles attribuent des modèles différents à une même page, la vérification s’arrête avec `AUTHORING_RULE_CONFLICT`. Une règle peut définir à la fois `profile` et `template`.

```markdown
---
template: component
---

# Bouton
```

Pour omettre délibérément une section, par exemple lorsqu’un composant n’a pas de classes propres, indiquez son identifiant dans `template_omit` :

```markdown
---
template_omit: [classes]
---
```

## Vérifications de docara validate page

La commande `docara validate page` compare les sections `##` au modèle et signale chaque écart avec un code distinct. Elle ignore les titres à l’intérieur des blocs de code et accepte une ancre `{#id}` à la fin d’un titre.

| Code | Problème |
| --- | --- |
| `PAGE_TEMPLATE_SECTION_MISSING` | Il manque une section obligatoire. |
| `PAGE_TEMPLATE_SECTION_UNKNOWN` | La section est absente du modèle et `other_sections` est désactivé. |
| `PAGE_TEMPLATE_SECTION_ORDER` | Les sections sont dans le mauvais ordre. |
| `PAGE_TEMPLATE_EXAMPLE_MISSING` | Une section marquée `example` ne contient aucun exemple interactif. |
| `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | Une sous-section `###` marquée par `example_per_subsection` ne contient aucun exemple interactif. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | Une section générée contient du texte en dehors de la région générée. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | Aucun titre n’est prévu dans la langue de la page. Ce message est informatif : la vérification est omise pour cette langue. |

Comme les avertissements de profil, ces messages n’interrompent pas la compilation. Dans `docara qa report`, ils sont regroupés sous `QUALITY_TEMPLATE_MISMATCH` et font baisser la note d’exhaustivité.

```bash
php vendor/bin/docara validate page /fr/components/inline/button/ --json
```

## Créer une page à partir d’un modèle

La commande `docara scaffold page --template` crée une page avec toutes les sections du modèle dans le bon ordre :

```bash
php vendor/bin/docara scaffold page components/inline/badge --template=component --title="Badge"
```

La nouvelle page contient :

- `template`, le profil du modèle et `draft: true` dans les métadonnées.
- Des consignes dans l’introduction et dans chaque section.
- Le contenu de `hint` sous forme de commentaire HTML invisible sur le site.
- Une région générée vide dans chaque section générée.
- Une invitation à ajouter un exemple interactif partout où il est obligatoire.

Remplacez les consignes, ajoutez les exemples, puis retirez `draft: true`. La commande `docara qa report` signale les consignes oubliées. Lors de la création, choisissez un modèle ou une [source de documentation](/fr/authoring/documentation-tracking/). Ces deux options sont incompatibles.

## Sections générées

Un programme du projet rédige ces sections, par exemple en extrayant un tableau de classes du CSS ou une référence d’API d’un manifeste. Pour les modifier, adaptez la source ou le programme qui les génère.

Le programme écrit le contenu entre deux marqueurs, chacun sur sa propre ligne :

```markdown
## Classes

<!-- docara:generated -->
| Classe | CSS |
| --- | --- |
| `sf-button` | `display: inline-flex` |
<!-- /docara:generated -->
```

Si le programme écrit toute la section, le titre peut également figurer entre les marqueurs. Ces marqueurs fonctionnent sur toutes les pages, avec ou sans modèle. Une région générée n’influe pas sur l’actualité de la traduction : le programme doit la régénérer dans chaque langue. Un marqueur sans son correspondant interrompt la vérification avec `PAGE_TEMPLATE_GENERATED_REGION_INVALID`.

## Erreurs du fichier

| Code | Cause et correction |
| --- | --- |
| `AUTHORING_TEMPLATE_UNKNOWN` | Une règle, les métadonnées ou `--template` désignent un modèle absent de `templates`. Corrigez l’identifiant ou ajoutez le modèle. |
| `AUTHORING_TEMPLATE_INVALID` | Deux sections ont le même identifiant ou titre, ou une section générée exige un exemple interactif. Utilisez des titres et des identifiants distincts. C’est au programme de produire les exemples des sections générées. |
| `AUTHORING_RULE_INVALID` | La règle ne contient ni `profile` ni `template`. Ajoutez l’un des deux ou supprimez la règle. |
| `AUTHORING_TEMPLATE_OMIT_INVALID` | Un identifiant de `template_omit` ne figure pas dans le modèle attribué. Utilisez les identifiants des sections de ce modèle. |

## Voir aussi

- [Profils de page](/fr/authoring/page-profiles/) : types de pages et configuration de `docara.authoring.json`
- [Métadonnées de la page](/fr/authoring/markdown/#métadonnées-de-la-page) : `template` et `template_omit`
- [Qualité de la documentation](/fr/authoring/documentation-quality/) : note sur 100
