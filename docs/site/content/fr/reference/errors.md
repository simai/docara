---
description: "Retrouver un code d’erreur Docara, lire son diagnostic et corriger les fichiers du projet. Comprend les erreurs courantes et les répertoires par domaine."
tags: [erreur, erreurs, code-erreur, diagnostic]
---

# Codes d’erreur

Lorsqu’une commande ou une compilation s’arrête, Docara affiche un code entre crochets suivi d’une explication en anglais.

```text
[FRONT_MATTER_KEY_UNKNOWN] Supported keys: title, description, ... Source [content/ru/start.md], line [3], column [1].
```

Le code reste stable d’une version et d’une langue à l’autre. Utilisez-le pour rechercher une erreur. Le texte qui suit précise le fichier, la ligne ou le champ à corriger. Avec `--json`, le même code figure dans le champ `code` de la liste des diagnostics.

Corrigez les sources (Markdown, `docara.json`, `section.json`, `<page>.page.json`, `lang.json`, `redirects.json`) et relancez la compilation. Les fichiers de `build_local` et de `build_production` sont remplacés à chaque compilation.

## Lire un diagnostic

Un diagnostic indique le code stable, le niveau de gravité, le chemin du fichier, le pointeur JSON du champ, la ligne et la colonne pour les données lues dans un fichier, le responsable, la provenance de la valeur et la correction proposée. La sortie texte, la sortie `--json` et l’adaptateur MCP facultatif présentent le même `OperationResult`.

```bash
docara doctor --json
docara atlas --json
docara inspect smart ui.dropdown --json
docara inspect page /fr/start/component-model/ --json
docara schema smart --json
```

Le reçu de compilation associe l’adresse de la page aux sources et aux paramètres utilisés, aux versions du moteur et de SIMAI Framework, aux empreintes des descriptions de composants, des modèles, des ressources et du document analysé, ainsi qu’à la provenance des valeurs. Les chemins absolus privés y sont masqués. Dans la référence, les tableaux indiquent l’emplacement de chaque champ dans son schéma sous la forme `resources/schemas/<file>#<pointer>`.

Si le diagnostic désigne un fichier, corrigez le chemin, le champ ou la ligne indiqués. Relancez `doctor` ou `validate`, puis l’aperçu et la compilation. Une correction de provenance doit se faire dans la source et non dans le reçu de compilation.

## Codes par domaine

| Domaine | Contenu |
| --- | --- |
| [Pages et Markdown](/fr/reference/errors/content/) | Métadonnées en tête de page, blocs Markdown, composants, paramètres et sommaire |
| [Configuration du site](/fr/reference/errors/site/) | Redirections, langues et traductions, recherche, effets de fond, page 404, adresse du site, thème, identité visuelle et portail |
| [Compilation](/fr/reference/errors/build/) | Racine et chemins du projet, niveaux de configuration, compilation d’une page, fichiers de sortie et remplacement du répertoire généré |
| [Outils de développement](/fr/reference/errors/developer/) | Commandes `scaffold`, `preview`, `qa`, `documentation` et MCP local |
| [Distribution de SIMAI Framework](/fr/reference/errors/framework/) | Verrou `simai-framework.lock.json`, préréglages, avertissements de chargement et vérification des fichiers du Framework |
| [Présentation et extensions](/fr/reference/errors/extend/) | Menus, régions, composition de l’interface, liaisons de données, composants du projet, mises en page, sections et recettes de composition |
| [Mise à jour](/fr/reference/errors/upgrade/) | Commande `upgrade` et retour à la version précédente |
| [Vérification de la compilation](/fr/reference/errors/verify-static/) | Marqueurs de `verify-static` commençant par `@` |
| [Qualité de la documentation](/fr/reference/errors/quality/) | Résultats de `docara qa report` sur la couverture, l’actualité, la facilité de recherche, la lisibilité, l’accessibilité et les liens |
| [Erreurs internes](/fr/reference/errors/internal/) | Vérifications internes de Docara, conduite à tenir en cas d’échec et marqueurs de réussite |

## Codes courants

Ces codes concernent les fichiers de configuration et l’arborescence de tout projet.

| Code | Cause et correction |
| --- | --- |
| `JSON_INVALID` | Le JSON contient une erreur de syntaxe, par exemple une virgule en trop ou manquante, des guillemets simples ou un commentaire. Ouvrez le fichier indiqué dans un éditeur qui valide le JSON et corrigez la position signalée. |
| `JSON_OBJECT_REQUIRED` | Le fichier contient un tableau, une chaîne ou un nombre au lieu d’un objet `{...}`. Placez les paramètres entre accolades. |
| `SCHEMA_VALIDATION_FAILED` | Champ inconnu, type incorrect ou valeur hors liste. Le message indique le pointeur JSON, par exemple `/settings/theme`. Consultez la référence du [site](/fr/reference/docara-json/), de la [section](/fr/reference/section-and-page/) ou de la [page](/fr/reference/section-and-page/) et supprimez les champs inconnus. |
| `FILE_NOT_FOUND` | Un fichier obligatoire manque, par exemple `docara.json` ou le fichier `simai-framework.lock.json` qu’il référence. Lancez la commande depuis le répertoire du site ou restaurez le fichier. Le chemin `framework_lock` est relatif à ce répertoire. |
| `SYMLINK_FORBIDDEN`, `ROOT_SYMLINK_FORBIDDEN` | Le chemin du contenu ou la racine du site passe par un lien symbolique. Remplacez le lien par le fichier ou le répertoire réel. Docara évite de suivre ces liens pour empêcher la lecture de fichiers hors du projet. |
| `PATH_ESCAPE_FORBIDDEN` | Un chemin de configuration sort du projet, par exemple avec `../`. Indiquez un chemin interne. |
| `CONTENT_ROOT_INVALID`, `CONTENT_ROOT_NOT_FOUND` | La valeur de `content_root` est vide, dangereuse ou désigne un répertoire absent. Indiquez le chemin relatif d’un répertoire Markdown existant, par exemple `content`. |
| `PAGE_EXTENSION_INVALID` | La page ne porte ni l’extension `.md` ni l’extension `.markdown`. Renommez le fichier. |
| `PAGE_OUTSIDE_CONTENT_ROOT` | La page se trouve hors de `content_root`. Déplacez-la dans le répertoire de contenu ou corrigez `content_root`. |
| `PORTABLE_OUTPUT_COLLISION`, `PAGE_SOURCE_ROUTE_AMBIGUOUS` | Deux pages produisent la même adresse, par exemple `guide.md` et `guide/index.md`. Gardez-en une ou renommez l’autre. |
| `FILE_INVALID` | Un chemin de configuration désigne un répertoire ou un autre type d’entrée au lieu d’un fichier ordinaire. Indiquez un fichier. |
| `PAGE_SOURCE_EXTENSION_INVALID` | Un fichier de page dans le répertoire de contenu porte une autre extension que `.md`. Renommez-le avec l’extension `.md`. |
| `PAGE_SOURCE_PATH_INVALID`, `PAGE_SOURCE_OUTSIDE_LOCALE_ROOT` | Le chemin de la page contient `..` ou sort du répertoire de sa langue. Placez la page dans ce répertoire. |
| `PAGE_SOURCE_LOCALE_ROOT_MISSING` | Le répertoire de langue déclaré dans `locales` est absent. Créez-le ou corrigez le champ `content_root` de la langue. |
| `PAGE_SOURCE_SYMLINK_FORBIDDEN` | Le répertoire de contenu contient un lien symbolique. Remplacez-le par un fichier ou un répertoire ordinaire. |
| `PAGE_SLUG_INVALID` | Le `slug` contient des caractères interdits ou `..`. Utilisez uniquement des lettres latines minuscules, des chiffres, `-` et `/`. |
| `PAGE_SLUG_RESERVED` | Le `slug` occupe une adresse réservée comme `_docara`. Choisissez une autre adresse. |
| `PAGE_DRAFT_NOT_PUBLISHED` | L’option `--page` désigne un brouillon avec `draft: true`. Désactivez `draft` ou compilez une autre page. |
| `PAGE_ROUTE_UNKNOWN` | Aucune page ne correspond à l’adresse fournie. Vérifiez qu’elle commence et se termine par `/`, par exemple `/fr/start/`. |
| `SECTION_DESCRIPTOR_LEGACY_NAME` | Le descripteur de section porte l’ancien nom `_section.json`. Renommez-le en `section.json` et conservez un seul fichier. |
| `COMPOSITION_RECIPE_RUNTIME_REQUIRED` | La commande `node` ou le code de composition de SIMAI Framework est introuvable. La compilation requiert Node.js 20 ou ultérieur, même si le site généré s’en passe. Installez Node.js ou indiquez son chemin dans `DOCARA_NODE_BINARY`. |
| `PORTABLE_PAGE_TRANSFORM_FAILED` | Une commande de `page_transforms` a échoué. Le message fournit sa sortie et son code de retour. Corrigez la commande ou ses entrées. Son dernier argument est le répertoire du site compilé. |
| `PORTABLE_INCREMENTAL_BASE_MISSING` | La compilation d’une seule page (`--page`) nécessite une compilation complète existante. Exécutez d’abord la commande sans `--page`. |
| `AUTHORING_JSON_INVALID`, `AUTHORING_SCHEMA_INVALID`, `AUTHORING_FILE_UNSAFE`, `AUTHORING_RULE_CONFLICT`, `AUTHORING_PROFILE_UNKNOWN` | Le fichier `docara.authoring.json` contient du JSON incorrect, correspond à un lien, affecte deux profils distincts à une même page ou désigne un profil inconnu. Consultez les [erreurs du fichier de profils](/fr/authoring/page-profiles/#erreurs-du-fichier). |
| `AUTHORING_TEMPLATE_UNKNOWN`, `AUTHORING_TEMPLATE_INVALID`, `AUTHORING_RULE_INVALID`, `AUTHORING_TEMPLATE_OMIT_INVALID`, `PAGE_TEMPLATE_GENERATED_REGION_INVALID` | Le modèle est inconnu, un identifiant ou titre de section est répété, une règle n’a ni profil ni modèle, `template_omit` est incorrect ou un marqueur de région générée n’a pas de correspondant. Consultez les [erreurs du fichier de modèles](/fr/authoring/page-templates/#erreurs-du-fichier). |
| `PAGE_PROFILE_ONE_H1_MISSING`, `PAGE_PROFILE_INTRODUCTION_MISSING`, `PAGE_PROFILE_MULTIPLE_SECTIONS_MISSING`, `PAGE_PROFILE_MAIN_MATERIAL_MISSING`, `PAGE_PROFILE_ORDERED_STEPS_MISSING`, `PAGE_PROFILE_STRUCTURED_REFERENCE_MISSING`, `PAGE_PROFILE_ACTION_MISSING` | `docara validate page` signale qu’une partie exigée par le profil est absente. La compilation continue. Ajoutez cette partie ou changez le profil. Consultez [Profils et vérifications](/fr/authoring/page-profiles/#profils-et-vérifications). |
| `PAGE_PROFILE_INFERRED` | `docara validate page` signale que Docara a déduit le profil du chemin et du texte. La compilation continue. Si le profil convient, ajoutez `profile:` aux métadonnées de la page. Consultez [En l’absence de profil explicite](/fr/authoring/page-profiles/#en-l-absence-de-profil-explicite). |
| `PAGE_EDITORIAL_REVIEW_REQUIRED` | `docara validate page` rappelle que les questions éditoriales du profil nécessitent une relecture humaine. Parcourez les questions du rapport. Il s’agit d’un rappel. |
| `PAGE_TEMPLATE_SECTION_MISSING`, `PAGE_TEMPLATE_SECTION_UNKNOWN`, `PAGE_TEMPLATE_SECTION_ORDER` | `docara validate page` relève une différence entre les titres `##` et le modèle (section obligatoire absente, section supplémentaire ou ordre incorrect). La compilation continue. Alignez les sections sur le modèle ou déclarez toute omission volontaire dans `template_omit`. Consultez les [vérifications de docara validate page](/fr/authoring/page-templates/#vérifications-de-docara-validate-page). |
| `PAGE_TEMPLATE_EXAMPLE_MISSING`, `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | `docara validate page` signale un exemple interactif manquant dans une section ou sous son titre `###`. Ajoutez le bloc `:::example` demandé par le modèle. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | `docara validate page` a trouvé du texte hors des marqueurs `<!-- docara:generated -->` dans une section générée. Reportez la modification dans la source ou le générateur, puis relancez celui-ci. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | `docara validate page` indique que le modèle ne définit pas de titres pour la langue de la page. La page est ignorée lors de la vérification. Ajoutez les titres dans le champ `heading` des sections du modèle. |
| `QA_DRY_RUN_REQUIRED` | La commande `docara qa` ne précise ni `report` ni `review-packet`, ni `--dry-run` avec une adresse `--page` exacte. Utilisez `docara qa report` pour évaluer la documentation ou `docara qa <type> <id> --dry-run --page=<adresse>` pour la vérification dans un navigateur. |

## Si un code manque dans la référence

Cette référence couvre d’abord les erreurs que rencontrent le plus souvent les auteurs et les responsables du site. Certaines vérifications internes de compilation, des composants Smart ou du verrou du Framework ne sont encore expliquées que dans le diagnostic. Le dépôt de Docara tient à jour la liste des codes sans documentation dans `docs/diagnostic-code-coverage.json`.

Lisez l’explication après le code. Elle précise généralement le fichier et le champ concernés. Si elle ne suffit pas, consultez le [dépannage](/fr/troubleshooting/) ou posez votre question dans le [dépôt de Docara](https://github.com/simai/docara/issues) avec le message d’erreur complet.
