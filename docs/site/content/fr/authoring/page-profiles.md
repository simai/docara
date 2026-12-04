---
description: Définissez les profils dans docara.authoring.json, validez ou déduisez le type de page, créez une page par type et fournissez des consignes dans AGENTS.md.
---

# Profils de page

Un profil indique le type de page : guide pratique, référence, présentation, etc. `docara validate page` vérifie les éléments attendus, comme des étapes numérotées dans un guide, et propose des questions de relecture éditoriale. Ce contrôle ne modifie pas le Markdown, n’appelle aucun service d’IA et ne bloque pas la compilation.

Les profils sont facultatifs. Sans `docara.authoring.json` ni `profile` dans les métadonnées des pages, le contrôle ne s’exécute pas et n’ajoute rien à la sortie. Les projets créés par `docara init` incluent ce fichier, une arborescence initiale par type de page et `AGENTS.md` pour les assistants d’IA.

## Fichier docara.authoring.json

Placez-le à la racine du projet, à côté de `docara.json` :

```json
{
  "schema": "docara.authoring.v1",
  "default_profile": "article",
  "rules": [
    {"match": "index.md", "profile": "landing"},
    {"match": "start.md", "profile": "tutorial"},
    {"match": "reference/**", "profile": "reference"},
    {"match": "development/architecture.md", "profile": "explanation"}
  ]
}
```

| Champ | Fonction |
| --- | --- |
| `schema` | Type du fichier : toujours `docara.authoring.v1`. |
| `default_profile` | Profil des pages qui ne correspondent à aucune règle. En son absence, Docara peut [déduire le profil](#en-l-absence-de-profil-explicite). |
| `infer_profiles` | `false` désactive la déduction. La valeur par défaut est `true`. |
| `rules` | Règles attribuant les profils selon le chemin. |
| `rules[].match` | Chemin relatif au dossier de langue, par exemple `reference/cli.md`. `*` représente une partie du nom dans un dossier, `**` un nombre quelconque de dossiers et `?` un caractère. |
| `rules[].profile` | Profil attribué aux pages correspondantes. |
| `rules[].template` | Modèle attribué aux pages correspondantes ; voir [Modèles de page](/fr/authoring/page-templates/). La règle doit fournir `profile`, `template` ou les deux. |
| `templates` | Modèles définissant les sections et leur ordre ; voir [Modèles de page](/fr/authoring/page-templates/). |
| `audiences` | Groupes de lecteurs, par exemple `["reader", "author"]`. Seul le format est actuellement vérifié, sans incidence sur le résultat. |

Si deux règles donnent des profils différents à la même page, le contrôle s’arrête avec `AUTHORING_RULE_CONFLICT`. Précisez leurs chemins pour n’attribuer qu’un profil par page.

## Profil dans les métadonnées d’une page

Le profil donné dans les métadonnées d’une page est prioritaire sur les règles de `docara.authoring.json` :

```markdown
---
profile: how_to
---

# Publier le site
```

## Profils et vérifications

| Profil | Fonction | Contenu obligatoire |
| --- | --- | --- |
| `landing` | Présenter une section et proposer une action | Un titre `#`, une introduction, au moins deux sections `##` et un lien ou un bloc |
| `article` | Développer un sujet en continu | Un titre `#`, une introduction et au moins une section `##` |
| `tutorial` | Apprendre à travers un exemple complet | Un titre `#` et au moins deux étapes numérotées |
| `how_to` | Mener une tâche précise à son terme | Un titre `#` et au moins deux étapes numérotées |
| `reference` | Fournir des données précises à consulter | Un titre `#`, une introduction et un tableau, une liste, un extrait de code ou un bloc |
| `explanation` | Expliquer les raisons, les choix de conception et les limites | Un titre `#`, une introduction et au moins une section `##` |

Lorsqu’un élément manque, `docara validate page` renvoie `PAGE_PROFILE_<PART>_MISSING`, par exemple `PAGE_PROFILE_ORDERED_STEPS_MISSING`. Chaque page vérifiée reçoit aussi `PAGE_EDITORIAL_REVIEW_REQUIRED`, qui présente les questions de fond à traiter en relecture.

```bash
php vendor/bin/docara validate page /fr/start/ --json
```

Après `docara build`, une ligne indique la note de qualité et le nombre de pages à revoir. Le site est généré dans tous les cas. La commande `docara qa report` fournit le rapport détaillé décrit dans [Qualité de la documentation](/fr/authoring/documentation-quality/).

## En l’absence de profil explicite

Si les métadonnées, les règles et `default_profile` ne donnent pas de profil, Docara le déduit du chemin et du texte. La première correspondance dans cet ordre l’emporte :

| Indice | Profil |
| --- | --- |
| Fichier `index.md` dans un répertoire quelconque | `landing` |
| Dossier ou fichier nommé `tutorial`, `getting-started`, `quickstart` ou `learn` | `tutorial` |
| Dossier ou fichier nommé `how-to` ou `howto` | `how_to` |
| Dossier ou fichier nommé `reference`, `api` ou `glossary` | `reference` |
| Dossier ou fichier nommé `explanation`, `concepts` ou `architecture` | `explanation` |
| Au moins trois étapes numérotées | `how_to` |
| Tableaux, listes et définitions occupent au moins 60 % des lignes de texte | `reference` |
| Autre cas | `article` |

Le profil déduit est une suggestion. `docara validate page` en donne la raison avec `PAGE_PROFILE_INFERRED` et signale les éléments manquants comme `advisory`. La compilation ne les compte pas et continue. Si le profil convient, ajoutez `profile:` dans les métadonnées. Pour désactiver la déduction, ajoutez `"infer_profiles": false` dans `docara.authoring.json`.

La déduction s’applique uniquement aux projets possédant `docara.authoring.json`. Les anciens sites sans ce fichier se compilent comme auparavant.

## Créer une page d’un type donné

`docara scaffold page` crée une page du type demandé avec ses métadonnées, un emplacement pour `description` et les sections correspondantes.

```bash
php vendor/bin/docara scaffold page --type=how_to --title="Renouveler les clés"
php vendor/bin/docara scaffold page guides/install --type=tutorial --title="Installation"
```

Sans adresse explicite, le fichier est placé dans le dossier du type si celui-ci existe (`getting-started/`, `how-to/`, `reference/` ou `explanation/`), avec un nom dérivé du titre. Le contenu initial est en anglais ou en russe si l’une de ces langues est la langue principale ; pour les autres langues, il est en anglais. La page porte `draft: true`. Remplacez les textes indicatifs et retirez cette ligne pour la publier. Comme pour les composants Smart, `--dry-run` prépare uniquement un plan.

## Consignes pour les assistants d’IA

`docara init` crée `AGENTS.md` à la racine du projet. De nombreux assistants de programmation lisent ce fichier. Il décrit le projet, les types de page, leurs éléments obligatoires, les conventions de rédaction, la commande de création et les vérifications avant livraison. Vous pouvez le modifier.

Si `AGENTS.md` existe déjà, `init` le préserve et écrit ses consignes dans `docs/AGENTS.docara.md`. Ajoutez un lien vers ce fichier dans votre propre `AGENTS.md`.

La norme est aussi accessible dans le champ `documentation_standard` de `docara capabilities --json` et via l’outil MCP `docara_authoring_standard`.

## Erreurs du fichier

| Code | Cause et solution |
| --- | --- |
| `AUTHORING_JSON_INVALID` | JSON invalide. Corrigez la syntaxe. |
| `AUTHORING_SCHEMA_INVALID` | Le contenu n’est pas un objet. Commencez par `{"schema": "docara.authoring.v1", ...}`. |
| `SCHEMA_VALIDATION_FAILED` | Champ inconnu, profil incorrect ou chemin `match` commençant par `/` ou contenant `..`. Vérifiez le fichier avec le tableau ci-dessus. |
| `AUTHORING_FILE_UNSAFE` | Le fichier est un lien physique ou symbolique. Remplacez-le par un fichier ordinaire. |
| `AUTHORING_RULE_CONFLICT` | Des règles attribuent des profils différents. Précisez les chemins `match`. |
| `AUTHORING_PROFILE_UNKNOWN` | Profil inconnu. Utilisez l’un des six profils admis. |

## Voir aussi

- [Modèles de page](/fr/authoring/page-templates/) : sections attendues pour des pages de même type.
- [Métadonnées de la page](/fr/authoring/markdown/#métadonnées-de-la-page) : champ `profile`.
- [Modèles et environnement de développement](/fr/start/templates/) : structure par type et `AGENTS.md`.
- [Commandes de la CLI](/fr/reference/cli/) : `scaffold page` et `validate page`.
- [Qualité de la documentation](/fr/authoring/documentation-quality/) : note de 0 à 100 et dossier de relecture éditoriale.
- [Suivi de la documentation](/fr/authoring/documentation-tracking/)
- [Schémas JSON](/fr/reference/schemas/) : schéma `docara.authoring.v1`.
- [Codes d’erreur](/fr/reference/errors/)
