---
description: Diagnostiquer les erreurs des commandes scaffold, preview, qa et documentation ainsi que celles du serveur MCP local.
tags: [erreur, scaffold, preview, qa, documentation, mcp, sdk]
---

# Erreurs des outils de développement

Ces erreurs sont renvoyées par les commandes de création et de vérification du projet (`scaffold`, `preview`, `qa` et `documentation`) ainsi que par les opérations équivalentes du serveur MCP local. Leur fonctionnement est décrit dans le [SDK pour les développeurs et les agents IA](/fr/development/developer-sdk/).

La plupart des commandes s’exécutent en deux temps. L’option `--dry-run` prépare un plan et renvoie son empreinte `plan_id`. L’option `--apply=<plan_id>` applique précisément ce plan. Si le projet a changé entre-temps, Docara refuse de l’appliquer.

## Projet

| Code | Cause et correction |
| --- | --- |
| `SDK_PROJECT_ROOT_INVALID` | Le dossier du projet est un lien symbolique ou n’existe pas. Exécutez la commande depuis le répertoire réel du projet. |
| `SDK_PROJECT_CONFIG_MISSING` | Le dossier ne contient aucun fichier ordinaire `docara.json`. Placez-vous dans le répertoire du site ou créez un projet avec `docara init`. |
| `SDK_PROJECT_CONFIG_INVALID` | `docara.json` contient du JSON invalide. Corrigez la syntaxe. |
| `SDK_PROJECT_NAMESPACE_INVALID` | `smart.namespace` dans `docara.json` contient des caractères interdits. Commencez le nom par une lettre latine minuscule et utilisez uniquement des lettres minuscules, des chiffres, `_` ou `-`, par exemple `project`. |
| `SDK_PROJECT_OWNED_ROOT_UNSAFE` | Le dossier de destination `smart/` ou `design/` est un lien symbolique. Remplacez-le par un dossier ordinaire. |
| `SDK_WRITE_PATH_UNSAFE`, `SDK_WRITE_COLLISION` | L’écriture serait dangereuse car le chemin sort du projet, traverse un lien ou désigne un fichier existant. Retirez le lien ou le fichier existant indiqué dans le message, puis relancez `--dry-run`. |
| `SDK_DISCOVERY_KIND_UNKNOWN`, `SDK_SCHEMA_KIND_UNKNOWN` | Le type demandé à `list`, `inspect` ou `schema` est inconnu. Consultez `docara list` ou l’aide de la commande avec `--help`. |
| `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` | La page passée à `docara test layout` utilise une autre mise en page. Indiquez avec `--page` une page qui utilise effectivement la mise en page à tester. |
| `SDK_ARGUMENT_REQUIRED` | Un argument obligatoire manque. Son nom suit les deux-points dans le message. Ajoutez-le, par exemple `id` pour `validate smart <id>`. |
| `SDK_DISCOVERY_SUBJECT_UNKNOWN` | `inspect` ne trouve aucun objet ayant cet `id`. Reprenez un identifiant de `docara list <type>`. |
| `SDK_VALIDATION_KIND_UNKNOWN`, `SDK_TEST_KIND_UNKNOWN` | Le type passé à `validate` ou `test` est inconnu. Pour `validate`, indiquez `project`, `page`, `source`, `smart`, `layout`, `view`, `section` ou `block`. Pour `test`, indiquez `smart` ou `layout`. |
| `SDK_TEST_PAGE_REQUIRED` | `docara test` a été lancé sans page. Ajoutez `--page=/fr/adresse/`. |
| `SDK_OPERATION_UNKNOWN` | L’opération appelée via MCP ou le SDK est inconnue. Utilisez les opérations indiquées par `docara capabilities --json`. |
| `SDK_INPUT_INVALID` | Un argument de commande est mal formé. Consultez `docara <commande> --help`. |
| `SDK_OPERATION_FAILED` | L’opération s’est arrêtée pour une raison sans code spécifique. Lisez le message, puis consultez les [erreurs internes](/fr/reference/errors/internal/) si nécessaire. |

## Création de fichiers avec scaffold

| Code | Cause et correction |
| --- | --- |
| `SCAFFOLD_KIND_INVALID` | Le type de fichier ou de composant à créer est inconnu. Indiquez `smart`, `design` ou `page`. |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | Le nom du composant ne commence pas par l’espace de noms du projet. Écrivez par exemple `project.nom` si `docara.json` indique `"namespace": "project"`. |
| `SCAFFOLD_TARGET_EXISTS` | Le fichier ou le dossier à créer existe déjà. Choisissez un autre nom ou supprimez l’ancienne ébauche. |
| `SCAFFOLD_PAGE_ARGUMENT_REQUIRED` | La langue ou le titre de la page manque. Ajoutez `--locale=fr --title="…"`. |
| `SCAFFOLD_PAGE_ROUTE_INVALID` | L’adresse de la page est mal formée. Utilisez des lettres latines minuscules, des chiffres et des tirets dans le chemin relatif à la langue, par exemple `guides/nouvelle-page`. |
| `SCAFFOLD_PAGE_PROFILE_INVALID` | Le type demandé dans `--type` est inconnu, ou le modèle de `--template` n’a pas de profil et aucun `--type` n’est fourni. Indiquez `landing`, `article`, `tutorial`, `how_to`, `reference` ou `explanation`, ou ajoutez `profile` au modèle. |
| `SCAFFOLD_PAGE_SOURCE_ARGUMENT_INVALID` | Une seule des options `--source` et `--entity` est présente. Indiquez les deux ou omettez-les toutes les deux. |
| `SCAFFOLD_PAGE_VALIDATION_FAILED` | La page a été créée, mais la génération ne la trouve pas, par exemple en raison d’un paramètre de navigation. Vérifiez le fichier `section.json` de la rubrique et lancez `docara validate page <adresse>`. |
| `SCAFFOLD_DRY_RUN_REQUIRED` | L’application du plan a été demandée sans aperçu préalable. Lancez la commande avec `--dry-run`, puis avec `--apply=<plan_id>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | L’empreinte passée à `--apply` est incorrecte. Copiez la valeur intégrale de `plan_id` renvoyée par `--dry-run`. |
| `SCAFFOLD_PLAN_INVALID`, `SCAFFOLD_PLAN_HASH_MISMATCH` | Le fichier de plan dans `.docara/sdk-plans/` est endommagé ou a été modifié à la main. Recréez le plan avec `--dry-run`. |
| `SCAFFOLD_PLAN_STALE`, `SCAFFOLD_CONTENT_HASH_MISMATCH` | `docara.json` ou un fichier que le plan prévoyait d’écrire a changé depuis `--dry-run`. Relancez `--dry-run` et appliquez le nouveau plan. |
| `SCAFFOLD_PLAN_COLLISION` | Un plan ayant cette empreinte existe déjà. Appliquez-le avec `--apply=<plan_id>` ou supprimez le fichier du plan dans `.docara/sdk-plans/`. |
| `SCAFFOLD_SOURCE_TEMPLATE_INVALID` | Le modèle d’exemple provenant de la source documentaire est endommagé. Mettez la source à jour et relancez `--dry-run`. |

## Aperçu avec preview

`docara preview` affiche un composant, une région ou une mise en page à partir d’une page déjà générée.

| Code | Cause et correction |
| --- | --- |
| `PREVIEW_PAGE_INVALID`, `PREVIEW_PAGE_UNKNOWN` | La valeur de `--page` n’est pas une adresse publique valide ou la page n’existe pas. Indiquez une adresse qui commence et se termine par `/`, par exemple `/fr/project-demos/`. |
| `PREVIEW_PAGE_MISSING`, `PREVIEW_PAGE_OUTPUT_INVALID`, `PREVIEW_RECEIPT_INVALID` | La page n’a pas encore été générée ou le résultat est périmé. Lancez une génération complète et réessayez. |
| `PREVIEW_SELECTOR_INVALID`, `PREVIEW_SELECTOR_FORBIDDEN` | `--selector` est présent pour `page` ou `layout`, ou absent ou incorrect pour un autre type. Omettez-le pour `page` et `layout`. Dans les autres cas, indiquez le nom en minuscules, par exemple `--selector=ui.dropdown`. |
| `PREVIEW_TARGET_NOT_FOUND` | La page ne contient pas le composant ou la région demandés. Vérifiez le nom ou choisissez une page qui les utilise. |
| `PREVIEW_WATCH_OPTIONS_INVALID` | `--interval` ou `--max-cycles` est hors limites. Indiquez un intervalle de 50 à 5 000 millisecondes et un nombre de cycles supérieur ou égal à 0. |
| `PREVIEW_DEPENDENCY_PATH_INVALID` | Un fichier surveillé avec `--watch` se trouve hors du projet ou est devenu un lien. Retirez le lien et relancez l’aperçu. |
| `PREVIEW_OUTPUT_COLLISION`, `PREVIEW_PUBLIC_ROOT_INVALID`, `PREVIEW_PUBLIC_ROOT_PURPOSE_INVALID`, `PREVIEW_PUBLIC_FILE_INVALID`, `PREVIEW_HTML_INVALID`, `PREVIEW_ASSET_PROVENANCE_INVALID` | Le dossier de l’aperçu est occupé, endommagé ou n’a pas été créé pour un aperçu. Supprimez le dossier d’aperçu indiqué dans le message et relancez la commande. |

## Vérification visuelle avec qa

`docara qa` prend des captures d’un composant, d’une région ou d’une mise en page en thèmes clair et sombre, sur écrans larges et étroits. Il les compare aux captures de référence.

| Code | Cause et correction |
| --- | --- |
| `QA_KIND_INVALID` | Le type de contrôle est inconnu. Indiquez `smart`, `region` ou `layout`. |
| `QA_LAYOUT_CONTEXT_MISMATCH` | La page passée à `--page` utilise une autre mise en page. Indiquez une page qui utilise celle à vérifier. |
| `QA_TARGET_LOCATOR_MISSING`, `QA_TARGET_BINDING_INVALID` | L’élément à vérifier est absent de la page ou le plan concerne un autre élément. Vérifiez le nom et la page, puis recréez le plan avec `--dry-run`. |
| `QA_PLAN_ID_INVALID`, `QA_PLAN_ID_MISMATCH`, `QA_ARTIFACT_INVALID`, `QA_PREVIEW_BINDING_INVALID`, `QA_PLAN_COLLISION` | Le plan dans `.docara-qa/plans/` ne correspond pas à son empreinte, est endommagé ou existe déjà. Transmettez le `plan_id` exact de `--dry-run` ou recréez le plan. |
| `QA_REFERENCE_DRAFT_INVALID`, `QA_REFERENCE_DRAFT_BINDING_INVALID`, `QA_REFERENCE_DRAFT_SCENARIOS_INVALID`, `QA_REFERENCE_COLLISION` | La référence provisoire est incomplète, correspond à un autre plan ou a déjà été approuvée. Refaites les captures pour le plan actuel et relancez `--finalize-reference`. |
| `QA_REFERENCE_INVALID`, `QA_REFERENCE_BINDING_INVALID`, `QA_REFERENCE_ID_MISMATCH`, `QA_REFERENCE_MANIFEST_MISMATCH` | Une référence approuvée a été modifiée. Conservez les captures intactes et approuvez une nouvelle référence. |
| `QA_SCREENSHOT_INVALID`, `QA_REPORT_BINDING_INVALID`, `QA_REPORT_SCENARIOS_INCOMPLETE` | Il manque des captures par rapport au plan ou le rapport correspond à un autre plan. Relancez la comparaison avec le plan approuvé. |
| `QA_VISUAL_DIFF_MISMATCH` | Une capture diffère de la référence. Examinez la différence. Si elle est voulue, approuvez une nouvelle référence. |
| `QA_ACCEPTANCE_FAILED` | Le rapport signale des problèmes d’accessibilité, des erreurs dans la console du navigateur ou un défilement horizontal. Corrigez les problèmes indiqués et relancez le contrôle. |

## Suivi de la documentation

Le suivi compare les pages à leurs sources, par exemple à la description des composants de SIMAI Framework. Consultez la rubrique [Suivi de la documentation](/fr/authoring/documentation-tracking/) pour le configurer.

| Code | Cause et correction |
| --- | --- |
| `DOCUMENTATION_TRACKING_DISABLED` | Le suivi est désactivé. Activez `documentation_tracking` dans `docara.json`. |
| `DOCUMENTATION_PROVIDER_UNKNOWN` | Le fournisseur de la source est inconnu. Indiquez `simai_framework`, `contract_json` ou `page_sources`. |
| `DOCUMENTATION_SOURCE_UNKNOWN`, `DOCUMENTATION_SOURCE_DUPLICATE`, `DOCUMENTATION_SOURCE_ID_MISMATCH` | La source n’est pas configurée, apparaît plusieurs fois ou présente un `id` différent dans la configuration et dans le fichier source. Conservez une seule source avec le même `id` aux deux endroits. |
| `DOCUMENTATION_SOURCE_CONTRACT_INVALID`, `DOCUMENTATION_SOURCE_HASH_MISMATCH` | Le fichier source est endommagé ou ne correspond pas à la version verrouillée. Restaurez le fichier de la version indiquée dans `simai-framework.lock.json`. |
| `DOCUMENTATION_FRAMEWORK_LOCK_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_MISSING` | La version verrouillée de SIMAI Framework est incompatible avec cette version de Docara. Mettez Docara à jour ou restaurez le fichier de verrouillage qu’elle fournit. |
| `DOCUMENTATION_ENTITY_UNKNOWN`, `DOCUMENTATION_ENTITY_DUPLICATE` | La source ne contient aucune entité ayant cette clé, ou la clé est dupliquée. Reprenez la clé dans `docara documentation status --json`. |
| `DOCUMENTATION_ROUTE_INVALID`, `DOCUMENTATION_ROUTE_LOCALE_INVALID` | L’entité est associée à plusieurs pages, à aucune page ou à une page dans une autre langue que celle de la source. Associez-la à une seule page dans la langue indiquée par `source_locale`. |
| `DOCUMENTATION_EXAMPLE_CASES_MISSING` | Des exemples exigés par la source manquent sur la page. Ajoutez ceux que le message indique. |
| `DOCUMENTATION_EXCLUSION_REASON_REQUIRED` | Une entité a été exclue sans justification. Précisez le motif de son exclusion. |
| `DOCUMENTATION_REVIEW_INVALID` | La valeur de `--review` est inconnue. Indiquez `ai_verified` ou `human_reviewed`. |
| `DOCUMENTATION_STATUS_FILTER_INVALID` | L’état passé à `--status` est inconnu. Consultez la [liste des états](/fr/authoring/documentation-tracking/#états). |
| `DOCUMENTATION_LOCK_INVALID`, `DOCUMENTATION_LOCK_DUPLICATE`, `DOCUMENTATION_LOCK_SOURCE_LOCALE_MISMATCH` | `documentation.lock.json` est endommagé, contient deux fois une entité ou indique une langue différente de la configuration. Restaurez le fichier depuis l’historique, puis acceptez les changements avec `docara documentation accept`. |
| `DOCUMENTATION_LINKAGE_NOT_CONFIGURED` | `docara documentation linkage` a été lancé mais aucune source ne définit `linkage`. Ajoutez ce champ à une source dans `documentation_tracking.sources`. |
| `DOCUMENTATION_LINKAGE_INVENTORY_INVALID`, `DOCUMENTATION_LINKAGE_CHANGES_INVALID`, `DOCUMENTATION_LINKAGE_JOURNAL_INVALID` | Un inventaire d’unités, un rapport de modifications ou un journal des changements de SIMAI Framework est endommagé, a un format incorrect ou se trouve hors du projet. Copiez le fichier de la version sans le modifier : `simai.framework.unit-inventory`, `simai.framework.unit-change-report` ou `simai.change-journal`. |
| `DOCUMENTATION_LINKAGE_USAGE_INVALID` | L’entrée de `linkage.usage` ne respecte pas le schéma `simai.framework.unit-usage` version 1. Corrigez les champs indiqués dans le message. |
| `DOCUMENTATION_LINKAGE_BASELINE_REQUIRED` | La dernière version prise en compte dans la documentation est inconnue. Indiquez son inventaire d’unités dans `linkage.since` ou renseignez `linkage.usage`. |
| `DOCUMENTATION_PAGE_SOURCES_DUPLICATE` | Le fournisseur `page_sources` figure plusieurs fois dans `documentation_tracking.sources`. Gardez une seule source `page_sources` et définissez ses sections avec son champ `routes`. |
| `DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN` | Un chemin de `sources` d’une page commence par un nom de racine absent des `roots` de la source `page_sources`. Corrigez le nom de racine sur la page ou ajoutez la racine à `roots`. |
| `DOCUMENTATION_PAGE_SOURCE_UNSAFE` | Un fichier de `sources` mène hors de sa racine par un lien symbolique, ou le lien est rompu. Indiquez un fichier réel situé dans la racine. |
| `DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE` | Un chemin de `sources` désigne un dossier. Énumérez les fichiers ou utilisez un motif comme `folder/*.js`. |
| `DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING` | Avertissement : un dossier racine de `roots` n’existe pas, si bien que chaque fichier qu’il contient prend l’état `missing`. Placez les sources à côté du site (par exemple en clonant le dépôt) ou corrigez le chemin de la racine. |
| `DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED` | Avertissement : `sources` est défini sur une page traduite. Seule la page de la langue source déclare des sources ; les traductions la suivent grâce au suivi des traductions. Déplacez `sources` vers la page de `source_locale`. |
| `DOCUMENTATION_PAGE_SOURCES_UNBOUND` | Une page sans `sources` est en cours d’acceptation. Ajoutez `sources` au front matter ou excluez la page : `--exclude-reason "…"`. |
| `DOCUMENTATION_PAGE_SOURCES_MISSING` | Une page est en cours d’acceptation alors qu’un chemin de ses `sources` ne correspond à aucun fichier. Corrigez le chemin ou restaurez le fichier, puis relancez `accept --dry-run`. |
| `DOCUMENTATION_STRICT_SECTION_BLOCKED` | Une section de `documentation_tracking.strict_sections` contient une page à l’état `changed` ou `missing` ; la compilation et `docara documentation status` s’arrêtent. Mettez à jour les pages indiquées et acceptez-les avec `docara documentation accept`, ou retirez la section de `strict_sections`. |
| `DOCUMENTATION_LINKAGE_RELEASE_MISMATCH` | Avertissement : l’inventaire de `linkage.inventory` ne correspond pas à la version verrouillée dans `simai-framework.lock.json`. Utilisez l’inventaire de cette version. |
| `DOCUMENTATION_PLAN_ID_INVALID`, `DOCUMENTATION_PLAN_INVALID`, `DOCUMENTATION_PLAN_HASH_MISMATCH`, `DOCUMENTATION_PLAN_COLLISION` | Le plan dans `.docara/documentation-plans/` ne correspond pas à son empreinte, est endommagé ou existe déjà. Fournissez le `plan_id` exact de `--dry-run` ou recréez le plan. |
| `DOCUMENTATION_PLAN_STALE` | Une page ou la source a changé depuis `--dry-run`. Relancez `--dry-run` et appliquez le nouveau plan. |
| `DOCUMENTATION_PAGE_INVALID`, `DOCUMENTATION_INPUT_UNSAFE` | Une page ou un fichier source est un lien ou se trouve hors du projet. Remplacez le lien par un fichier ordinaire à l’intérieur du projet. |
| `DOCUMENTATION_WRITE_FAILED`, `DOCUMENTATION_WRITE_PATH_UNSAFE`, `DOCUMENTATION_WRITE_CASE_COLLISION` | L’écriture a échoué faute de droits ou parce que le chemin traverse un lien ou ne diffère d’un chemin existant que par la casse. Corrigez le chemin ou les droits et réessayez. |
| `DOCUMENTATION_SOURCE_COMPATIBILITY_ADAPTER` | Avertissement : la version verrouillée de SIMAI Framework ne fournit pas de description pour le suivi. Docara en produit une à partir des règles du Framework qu’elle fournit. L’avertissement disparaîtra lorsque la version verrouillée fournira sa propre description. |

## Serveur MCP local

| Code | Cause et correction |
| --- | --- |
| `MCP_METHOD_NOT_FOUND`, `MCP_TOOL_UNKNOWN` | Le client a appelé une méthode ou un outil que Docara ne fournit pas. Récupérez la liste avec `tools/list` et appelez un outil de cette liste. |
| `MCP_WRITE_CAPABILITY_REQUIRED` | L’application du plan est interdite car le serveur MCP a démarré en lecture seule. Examinez le plan et redémarrez le serveur MCP local avec `--allow-writes`. |

## Voir aussi

- [SDK pour les développeurs et les agents IA](/fr/development/developer-sdk/)
- [Commandes](/fr/reference/cli/)
- [Suivi de la documentation](/fr/authoring/documentation-tracking/)
- [Codes d’erreur](/fr/reference/errors/)
