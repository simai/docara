---
description: "Erreurs de compilation liées aux chemins du projet, aux niveaux de configuration, à la compilation d’une seule page et au remplacement du répertoire de sortie."
tags: [erreur, compilation, page, chemin, répertoire]
---

# Erreurs de compilation

Ces erreurs surviennent lorsque Docara lit le projet ou écrit les fichiers de sortie avec `build`, `serve` ou la compilation d’une seule page (`build --page`). Pour les erreurs dans le texte d’une page, consultez [Pages et Markdown](/fr/reference/errors/content/).

## Racine du projet et chemins

La racine du projet est le répertoire qui contient `docara.json`. Les chemins dans la configuration sont relatifs à cette racine.

| Code | Cause et correction |
| --- | --- |
| `ROOT_NOT_FOUND`, `PORTABLE_ROOT_INVALID` | Le répertoire du projet est absent ou illisible. Lancez la commande depuis le répertoire qui contient `docara.json` ou indiquez le chemin de ce répertoire. |
| `ROOT_PATH_INVALID` | Le chemin du projet est vide ou contient `..`. Indiquez le chemin du répertoire sans remonter d’un niveau. |
| `ABSOLUTE_PATH_FORBIDDEN` | La configuration contient un chemin absolu comme `/Users/…/content`. Utilisez un chemin relatif à la racine, par exemple `content/fr`. |
| `RELATIVE_PATH_INVALID` | Un chemin est vide ou contient une barre oblique inverse `\`. Utilisez des barres obliques, par exemple `content/fr`. |
| `PORTABLE_FILE_READ_FAILED` | Docara ne peut pas lire un fichier de page. Vérifiez sa présence et ses droits de lecture. |

## Niveaux de configuration

Docara combine les paramètres de `docara.json`, de `section.json` et de `<page>.page.json`. L’[ordre d’héritage](/fr/settings/levels-and-inheritance/#ordre-d-héritage) précise comment réinitialiser une partie de cette configuration.

| Code | Cause et correction |
| --- | --- |
| `CONFIGURATION_ROOT_INVALID` | Le fichier de configuration contient un tableau ou une chaîne au lieu d’un objet JSON. L’objet doit commencer par `{` et finir par `}`. |
| `RESET_DIRECTIVE_INVALID` | La valeur de `$reset` diffère de `true`, ou d’autres clés accompagnent `$value`. Utilisez `{"$reset": true}` ou `{"$reset": true, "$value": {…}}` sans ajouter de clé. |

## Recompiler une seule page

La commande `docara build --page /fr/section/page/` actualise une page dans une compilation complète existante. Si celle-ci est périmée ou si une modification concerne plusieurs pages, la commande s’arrête pour préserver la cohérence du site.

| Code | Cause et correction |
| --- | --- |
| `PORTABLE_PAGE_SELECTOR_INVALID` | L’adresse ne respecte pas le format d’une route publique. Utilisez une barre oblique au début et à la fin, par exemple `/fr/components/inline/badge/`. |
| `PORTABLE_PAGE_NOT_FOUND` | La dernière compilation complète ne contient aucune page à cette adresse. Cela peut arriver après un ajout ou un changement de nom. Recompilez tout le site. |
| `PORTABLE_INCREMENTAL_BUILD_PURPOSE_CHANGED` | La compilation existante correspond à un autre environnement. Effectuez une compilation complète pour l’environnement voulu avant de recompiler une page. |
| `PORTABLE_INCREMENTAL_ENGINE_CHANGED` | Docara ou ses dépendances ont été mis à jour depuis la compilation complète. Recompilez tout le site. |
| `PORTABLE_INCREMENTAL_THEME_CHANGED` | Le thème a changé depuis la compilation complète. Recompilez tout le site. |
| `PORTABLE_INCREMENTAL_EXAMPLE_CHANGED` | Un exemple partagé du répertoire `examples/` a changé. Plusieurs pages peuvent l’utiliser. Recompilez tout le site. |
| `PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE`, `PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID` | La compilation existante contient des informations incomplètes sur les pages, ou une page a changé d’adresse depuis. Recompilez tout le site. |
| `PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID`, `PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID`, `PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID`, `PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID`, `PORTABLE_INCREMENTAL_FRAMEWORK_ASSET_BASE_INVALID`, `PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID`, `PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID` | Des données partagées sont absentes ou endommagées (catalogue des composants, liens entrants, recherche ou exemples). La compilation est souvent ancienne ou a été interrompue. Recompilez tout le site. |
| `PORTABLE_INCREMENTAL_BASE_COPY_FAILED` | La copie de la compilation existante vers un répertoire temporaire a échoué. Vérifiez l’espace disque et les droits sur le répertoire de compilation, puis réessayez. |

## Fichiers et adresses de sortie

| Code | Cause et correction |
| --- | --- |
| `PORTABLE_ASSET_OUTPUT_COLLISION` | Un fichier du contenu occupe la même adresse qu’un fichier interne de Docara, par exemple sous `_docara/` ou à la place d’une page. Renommez-le ou déplacez-le dans `assets/`. |
| `PORTABLE_ASSET_SOURCE_COLLISION` | Un fichier du répertoire racine `assets/` référencé par une page et un fichier du répertoire de langue ont la même adresse, mais des contenus différents. Renommez l’un des fichiers. |
| `PORTABLE_LOCAL_ASSET_RECEIPT_UNSAFE` | Un fichier de `/assets/` référencé par une page est absent ou correspond à un lien symbolique ou physique. Placez un fichier ordinaire dans `assets/` et recompilez. |
| `PORTABLE_BUILD_LOCALE_MISMATCH` | La page se trouve dans le répertoire d’une autre langue que celle de la compilation. Vérifiez le champ `content_root` des langues dans `docara.json` et placez la page dans le bon répertoire. |

## Écriture et remplacement du répertoire de compilation

Docara prépare le site dans un répertoire temporaire et remplace la compilation précédente une fois la nouvelle prête. En cas d’échec du remplacement, Docara tente de restaurer la précédente.

| Code | Cause et correction |
| --- | --- |
| `DESTINATION_OUTSIDE_SITE_FORBIDDEN` | Le répertoire de sortie se trouve hors du projet ou son nom ne correspond ni à `build` ni à `build_*`. Compilez dans un répertoire `build_<environnement>` du projet. |
| `DESTINATION_SYMLINK_FORBIDDEN` | Le répertoire de sortie est un lien symbolique. Remplacez-le par un répertoire ordinaire. Pour publier ailleurs, copiez la compilation terminée. |
| `DESTINATION_INPUT_OVERLAP_FORBIDDEN` | Le répertoire de sortie coïncide avec un répertoire source ou se trouve à l’intérieur de celui-ci, par exemple dans `content/`. Choisissez un répertoire `build_<environnement>` distinct. |
| `DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN` | Le répertoire de compilation ou celui des reçus est un lien symbolique. Remplacez-le par un répertoire ordinaire. Pour publier ailleurs, copiez la compilation terminée. |
| `DESTINATION_ROLLBACK_PREPARE_FAILED`, `DESTINATION_PROMOTION_FAILED` | Le remplacement a échoué et Docara a restauré la compilation précédente. Vérifiez les droits du répertoire et fermez les programmes qui maintiennent ses fichiers ouverts avant de réessayer. |
| `DESTINATION_PROMOTION_AND_RESTORE_FAILED` | Le remplacement et la restauration de la compilation précédente ont tous deux échoué. Lancez une compilation complète avant toute publication. |
| `DESTINATION_ROLLBACK_CLEANUP_FAILED` | La compilation est prête, mais Docara n’a pas pu supprimer la copie temporaire de la précédente. Supprimez manuellement le répertoire voisin `<répertoire de compilation>.docara-rollback` ou `<répertoire de compilation>.docara.rollback`. |
| `DESTINATION_CANDIDATE_INVALID` | Le répertoire temporaire de la nouvelle compilation a disparu ou ne contient aucun reçu. Relancez la compilation et évitez de lancer deux compilations du même projet simultanément. |
| `PORTABLE_BUILD_IN_PROGRESS` | Une autre compilation utilise déjà ce répertoire, par exemple si `serve` et `build` ont démarré ensemble. La seconde s’arrête sans rien modifier. Attendez la fin de la première, puis relancez la seconde. Laissez en place le fichier voisin `<répertoire de compilation>.docara-lock`. |
| `PORTABLE_BUILD_LOCK_FAILED` | Impossible d’ouvrir le fichier `<répertoire de compilation>.docara-lock` qui signale une compilation en cours. Vérifiez les droits d’écriture dans le répertoire du projet et réessayez. |
| `BUILD_PURPOSE_UNSUPPORTED` | La compilation soumise à `verify-static` n’est pas destinée à la publication, par exemple si elle a été créée par `serve`. Lancez `docara build production` et vérifiez le résultat de cette commande. |
| `PORTABLE_DIAGNOSTIC_WRITE_FAILED`, `PORTABLE_PERFORMANCE_RECEIPT_WRITE_FAILED` | Un rapport interne de compilation n’a pas pu être écrit. Vérifiez l’espace disque et les droits d’écriture, puis réessayez. |
| `PORTABLE_PERFORMANCE_HTML_INVALID`, `PORTABLE_PERFORMANCE_PAGE_INVALID`, `PORTABLE_PERFORMANCE_PAGE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_OUTSIDE_BASE`, `PORTABLE_PERFORMANCE_RESOURCE_TRAVERSAL`, `PORTABLE_PERFORMANCE_RESOURCE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_URL_INVALID`, `PORTABLE_VENDOR_SELECTION_INPUT_INVALID` | Le rapport sur le poids des pages ne peut pas analyser une page générée ou l’un de ses fichiers. Un fichier a disparu, sort de `base_url` ou a été remplacé par un lien. Vérifiez `base_url` dans `docara.json` et les liens dans les modèles du projet, puis recompilez tout le site. |

## Voir aussi

- [Codes d’erreur](/fr/reference/errors/)
- [Commandes](/fr/reference/cli/)
- [Site, section et page](/fr/settings/levels-and-inheritance/)
