---
description: Interpréter les résultats de docara qa report sur le contenu, son actualité, la navigation, la lisibilité, l’accessibilité et les liens.
tags: [qualité, score, erreurs]
---

# Erreurs de qualité de la documentation

La commande [`docara qa report`](/fr/authoring/documentation-quality/) attribue un code à chaque problème. Ces codes figurent dans `quality-report.json` pour chaque page et dans la liste « Fix first ». La génération se poursuit. Le niveau `warning` indique une difficulté probable pour le lecteur, et `advice` signale un point à examiner. Chaque contrôle en échec retire 25 points (`warning`) ou 10 points (`advice`) au groupe concerné pour la page.

## Exhaustivité

| Code | Niveau | Cause et correction |
| --- | --- | --- |
| `QUALITY_PROFILE_PART_MISSING` | warning | Un élément requis par le profil de la page manque, par exemple des étapes numérotées. Le niveau est `advice` si le profil a été déduit. Ajoutez l’élément ou choisissez un profil approprié. `docara validate page <adresse>` donne les détails. |
| `QUALITY_TEMPLATE_MISMATCH` | warning | La page ne respecte pas son modèle dans `docara.authoring.json`. Une section manque, est superflue ou mal placée, un exemple interactif est absent ou une section générée a été modifiée à la main. Alignez les sections sur le modèle, indiquez dans `template_omit` celles que vous omettez volontairement ou relancez le programme qui les génère. Consultez `docara validate page <adresse>` et les [modèles de page](/fr/authoring/page-templates/). |
| `QUALITY_DESCRIPTION_MISSING` | warning | La propriété `description` manque dans les métadonnées en tête de page et dans `<page>.page.json`. Le premier paragraphe repris automatiquement ne compte pas. Rédigez une phrase qui indique au lecteur ce qu’il trouvera sur la page. |
| `QUALITY_DESCRIPTION_LENGTH` | advice | La description compte moins de 40 ou plus de 160 caractères. Reformulez-la en une phrase de longueur appropriée. |
| `QUALITY_PAGE_STUB` | warning | La page compte moins de 80 mots hors blocs de code. Complétez-la, fusionnez-la avec une page voisine ou marquez-la `draft: true`. |
| `QUALITY_PLACEHOLDER_LEFT` | warning | Des consignes du modèle de `docara scaffold page` figurent encore dans le texte. Le contenu des blocs de code est exclu. Remplacez les consignes par le texte destiné au lecteur. |
| `QUALITY_DRAFT_LINKED` | warning | La page contient un lien vers un brouillon marqué `draft: true` qui ne figure pas sur le site. Publiez le brouillon ou retirez le lien. |

## Actualité

| Code | Niveau | Cause et correction |
| --- | --- | --- |
| `QUALITY_SOURCE_CHANGED` | warning | La source suivie a changé depuis la dernière vérification. Ce contrôle nécessite le [suivi de la documentation](/fr/authoring/documentation-tracking/). Mettez la page à jour et confirmez la vérification avec `docara documentation plan` puis `apply`. |

## Facilité de recherche

| Code | Niveau | Cause et correction |
| --- | --- | --- |
| `QUALITY_NOT_IN_NAVIGATION` | advice | Aucun menu du site ne mène à la page. Ajoutez-la à la navigation ou créez un lien depuis la page de la rubrique. |
| `QUALITY_NOT_IN_SEARCH` | advice | La recherche est activée, mais la page ne figure pas dans l’index. Retirez `search.indexed: false` ou excluez du score une page technique avec `quality.exclude`. |
| `QUALITY_ORPHAN_PAGE` | warning | Aucune autre page ne pointe vers celle-ci depuis son texte. Les liens des menus sont exclus et la page d’accueil de chaque langue est dispensée du contrôle. Ajoutez des liens sur les pages que le lecteur consulte en amont. |
| `QUALITY_NO_RELATED_LINKS` | advice | Le texte ne contient ni lien vers une autre page du site ni rubrique « Voir aussi ». Ajoutez des liens au texte ou créez cette rubrique. |
| `QUALITY_TOPIC_UNCLEAR` | advice | La page n’a pas de mots-clés et ni sa description ni son premier paragraphe ne reprennent un mot d’au moins quatre lettres du titre, même sous une forme différente. Ajoutez des `tags` ou reprenez le sujet du titre dans la description. |

## Lisibilité

| Code | Niveau | Cause et correction |
| --- | --- | --- |
| `QUALITY_SENTENCES_LONG` | advice | Les phrases dépassent 20 mots en moyenne. Le code en ligne compte pour un mot. Les tableaux et paragraphes énumérant des noms en code, comme une liste d’icônes, sont exclus. Scindez les phrases longues pour traiter une idée par phrase. |
| `QUALITY_SENTENCE_TOO_LONG` | advice | Une phrase dépasse 40 mots. Comme pour la moyenne, les tableaux et listes de noms en code sont exclus. Répartissez la phrase en deux ou trois phrases. |
| `QUALITY_PAGE_TOO_LONG` | advice | La page dépasse 2 500 mots hors blocs de code. Répartissez les tâches ou les sujets sur plusieurs pages. |
| `QUALITY_NO_SUBHEADINGS` | advice | La page dépasse 600 mots sans section de niveau `##`. Ajoutez des sections pour faciliter la lecture rapide. |
| `QUALITY_HEADING_TOO_DEEP` | advice | La page comporte des titres de niveau 5 ou 6. Limitez la hiérarchie à quatre niveaux ou divisez la page. |
| `QUALITY_LATIN_HEAVY` | advice | Dans une langue utilisant un autre système d’écriture, plus de 25 % des mots hors code sont en caractères latins. Traduisez ou expliquez les termes et mettez en code les noms de fichiers, de champs et de commandes. |
| `QUALITY_TERM_NOT_IN_GLOSSARY` | advice | Au moins trois termes anglais apparaissent au moins deux fois chacun sans figurer dans le glossaire du site. Les mots anglais courants comme « source », « output » et « title » sont exclus. Le contrôle nécessite un glossaire. Définissez les termes ou remplacez-les par des mots usuels. |

## Accessibilité

| Code | Niveau | Cause et correction |
| --- | --- | --- |
| `QUALITY_IMAGE_ALT_MISSING` | warning | Une image n’a pas de texte alternatif. Décrivez-la, par exemple `![Schéma de génération](scheme.png)`. |
| `QUALITY_LINK_TEXT_GENERIC` | warning | Le lien n’a pas de libellé ou celui-ci n’indique pas la destination (« ici », « cliquez ici », « suite » ou leurs équivalents dans d’autres langues). Nommez la destination, par exemple `[Publier le site](/fr/build/publish/)`. |
| `QUALITY_HEADING_ORDER` | warning | Le premier titre n’est pas de niveau `#`, ou plusieurs titres ont ce niveau. Gardez un seul titre `#` en tête de page. |
| `QUALITY_HEADING_LEVEL_SKIPPED` | warning | Un titre saute un niveau, par exemple `####` après `##`. Descendez d’un niveau à la fois. |
| `QUALITY_TABLE_HEADER_MISSING` | warning | Un tableau n’a pas de ligne d’en-tête. Ajoutez les noms de colonnes sur la première ligne. |
| `QUALITY_LANG_MISSING` | warning | La page générée n’a pas d’attribut `lang` ou sa valeur ne correspond pas à la langue de la page. Vérifiez la langue dans `docara.json`, qui fournit cette valeur à la génération. |

## Liens

| Code | Niveau | Cause et correction |
| --- | --- | --- |
| `QUALITY_LINK_BROKEN` | warning | Un lien dans le texte pointe hors du site ou vers une page ou un fichier absent du site généré. Corrigez son adresse ou restaurez la page. |
| `QUALITY_ANCHOR_MISSING` | warning | L’ancre `#…` n’existe pas sur la page cible. Pointez vers un titre existant. Renommer un titre peut modifier son ancre. |

## Erreurs de la commande

| Code | Cause et correction |
| --- | --- |
| `QUALITY_BUILD_MISSING` | Aucune génération complète n’est disponible. `page-metadata.json` manque dans `build_<env>/_docara/`. Lancez `docara build <env>` sans `--page`, puis relancez le rapport avec le même `--env`. |
| `QUALITY_ENVIRONMENT_INVALID` | Le nom d’environnement passé à `--env` contient des caractères interdits. Utilisez des lettres, des chiffres, `_` ou `-`, comme pour `docara build`. |
| `QUALITY_MIN_SCORE_INVALID` | `--min-score` doit être un entier de 0 à 100. Indiquez par exemple `--min-score=80`. |
| `QUALITY_TOP_INVALID` | `--top` doit être un entier. Indiquez par exemple `--top=15`. |
| `QUALITY_OUTPUT_UNSAFE` | Le dossier `build_<env>.docara` ou le fichier du rapport est un lien symbolique, le chemin attendu comme dossier n’en est pas un ou l’écriture a échoué. Retirez le lien éventuel et relancez la génération. |
| `QUALITY_SCORE_BELOW_MINIMUM` | En mode strict, le score est inférieur à `--min-score` ou `quality.min_score` et la commande se termine avec le code 1. Corrigez les éléments de « Fix first » ou abaissez le seuil. |

## Voir aussi

- [Qualité de la documentation](/fr/authoring/documentation-quality/) pour le calcul du score
- [Profils de page](/fr/authoring/page-profiles/)
- [Codes d’erreur](/fr/reference/errors/)
