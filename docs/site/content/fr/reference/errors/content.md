---
description: Causes et solutions des erreurs de métadonnées, de blocs Markdown, de composants, de paramètres, d’images, de liens et de sommaire.
---

# Erreurs des pages et du Markdown

Ces erreurs concernent une page précise. Après le code, le message indique généralement le chemin du fichier et le numéro de ligne. Consultez la [syntaxe Markdown](/fr/authoring/markdown/) et le [catalogue des composants](/fr/components/) pour voir comment écrire les blocs.

## En-tête de page (front matter)

Le front matter est le bloc délimité par deux lignes `---` en début de page. Docara y accepte les clés `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile`, `template`, `template_omit`, `composition_recipe` et `sources`, à raison d’une clé par ligne.

| Code | Cause et solution |
| --- | --- |
| `FRONT_MATTER_UNTERMINATED` | Le bloc commence par `---` mais reste ouvert. Ajoutez une ligne `---` à la fin du bloc. |
| `FRONT_MATTER_SYNTAX_INVALID` | Une ligne ne respecte pas la forme `clé: valeur`, par exemple parce que la clé contient des majuscules ou que la valeur occupe plusieurs lignes. Écrivez une seule paire `clé: valeur` par ligne. |
| `FRONT_MATTER_KEY_UNKNOWN` | La clé ne figure pas parmi les clés prises en charge. Supprimez-la ou déplacez le réglage dans `<page>.page.json`. |
| `FRONT_MATTER_KEY_DUPLICATE` | La clé est définie deux fois. Gardez une seule occurrence. |
| `FRONT_MATTER_VALUE_EMPTY` | La clé n’a pas de valeur ou la chaîne entre guillemets est vide. Renseignez la valeur ou supprimez la clé. |
| `FRONT_MATTER_STRING_INVALID` | Le texte entre guillemets doubles n’est pas une chaîne JSON valide, ou le texte sans guillemets contient `[`, `]`, `{` ou `}`. Utilisez une chaîne JSON entre guillemets doubles, par exemple `title: "Champ [beta]"`. |
| `FRONT_MATTER_DRAFT_INVALID` | `draft` attend un booléen. Utilisez `draft: true` ou `draft: false`. |
| `FRONT_MATTER_NOINDEX_INVALID` | `noindex` attend un booléen. Utilisez `noindex: true` ou `noindex: false`. |
| `FRONT_MATTER_TAGS_INVALID` | `tags` doit être une liste entre crochets. Écrivez par exemple `tags: [ui, status]`. |
| `FRONT_MATTER_TAG_INVALID` | Une étiquette comporte des majuscules, des espaces ou des caractères interdits. Utilisez des lettres minuscules de tout alphabet, des chiffres, le point, le tiret bas ou le trait d’union, par exemple `tags: [déploiement, i18n]`. |
| `FRONT_MATTER_TAG_DUPLICATE` | Une étiquette apparaît plusieurs fois. Supprimez le doublon. |
| `FRONT_MATTER_TRANSLATION_KEY_INVALID` | `translation_key` n’est pas un identifiant valide. Utilisez des lettres latines minuscules, des chiffres et les caractères `.`, `_` ou `-`, par exemple `start.install`. |
| `FRONT_MATTER_PROFILE_INVALID` | Le profil de page est inconnu. Choisissez `landing`, `article`, `tutorial`, `how_to`, `reference` ou `explanation`. |
| `FRONT_MATTER_TEMPLATE_INVALID` | `template` ne contient pas un identifiant de modèle valide. Reprenez un identifiant de `docara.authoring.json` composé de lettres latines minuscules, de chiffres, de `_` ou de `-`. |
| `FRONT_MATTER_TEMPLATE_OMIT_INVALID` | `template_omit` doit être une liste entre crochets dont chaque élément identifie une section du modèle. Écrivez par exemple `template_omit: [classes]`. |
| `FRONT_MATTER_SOURCES_INVALID` | `sources` n’est pas écrit comme une liste entre crochets ou contient plus de 200 chemins. Écrivez par exemple `sources: [ui-source:src/smart/settings/index.js]`. |
| `FRONT_MATTER_SOURCE_PATH_INVALID` | Un chemin de `sources` est absolu, contient `.`, `..`, `\` ou un segment vide, comporte un motif `*`/`?` hors du dernier segment ou est répété. Écrivez un chemin depuis sa racine, par exemple `ui-source:src/smart/settings/*.scss`, ou `docs/config.json` depuis le dossier du site. |
| `FRONT_MATTER_COMPOSITION_RECIPE_INVALID` | `composition_recipe` doit désigner un fichier `.json` par un chemin relatif sûr. Partez de la racine du projet et évitez `..` et `//`. |

## Règles communes aux blocs

Un bloc Markdown s’ouvre par une ligne `:::nom` et se termine par une ligne `:::`.

| Code | Cause et solution |
| --- | --- |
| `MARKDOWN_BLOCK_UNCLOSED` | La ligne de fermeture `:::` manque. Ajoutez-la après le contenu du bloc. Le message indique le numéro de la ligne d’ouverture. |
| `MARKDOWN_BLOCK_EMPTY` | Le bloc est fermé immédiatement après son ouverture. Ajoutez du contenu ou supprimez le bloc. |
| `MARKDOWN_BLOCK_NESTING_UNSUPPORTED` | Un bloc Docara ou Smart est imbriqué dans un autre bloc. Déplacez le bloc intérieur à l’extérieur. Le Markdown ordinaire est autorisé à l’intérieur. Les exceptions à l’interdiction d’imbrication sont `grid` avec `card` et `columns`. |
| `MARKDOWN_BLOCK_INDENTATION_UNSUPPORTED` | Le bloc est indenté, par exemple dans une liste ou une citation. Placez la ligne `:::nom` en début de ligne au niveau supérieur de la page. |
| `MARKDOWN_BLOCK_LIMIT_EXCEEDED`, `FRAMEWORK_DIRECTIVE_LIMIT_EXCEEDED` | La page dépasse 64 lignes d’ouverture de blocs et de composants. Répartissez le contenu sur plusieurs pages. |
| `MARKDOWN_BLOCK_INPUT_INVALID`, `MARKDOWN_INLINE_INPUT_INVALID` | Le fichier n’est pas en UTF-8. Enregistrez la page en UTF-8. |
| `MARKDOWN_COMPONENT_ATTRIBUTES_INVALID` | Les attributs entre `{...}` qui suivent le nom du bloc sont mal formés. Écrivez `{nom=valeur}` et entourez de guillemets doubles les valeurs contenant des espaces. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_DUPLICATE` | Le même attribut est défini deux fois, éventuellement sous son ancien et son nouveau nom, comme `type` et `variant` pour un badge. Conservez uniquement le nouveau nom. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_UNKNOWN` | Le bloc ne reconnaît pas cet attribut. Vérifiez les attributs sur sa page dans le [catalogue des composants](/fr/components/). |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | L’attribut contient une valeur non admise. Choisissez-en une dans la description du bloc. |
| `MARKDOWN_PARAMETER_DEPRECATED` | Cet avertissement signale un ancien nom ou une ancienne valeur, comme `view` pour `layout` ou `ratio=16x9` pour `ratio=16/9`. L’affichage reste identique et la génération se termine avec un résumé d’une ligne. Exécutez `docara validate page <adresse>` pour obtenir la ligne et le remplacement, puis mettez à jour le paramètre. Voir les [anciens noms de paramètres](/fr/start/component-model/#anciens-noms-de-paramètres). |
| `PRESERVED_NOT_SHOWN` | Cet avertissement signale un bloc `:::preserved`. Son texte reste dans le Markdown source et est exclu de la page générée, de son titre et de sa description. La génération se termine avec un résumé d’une ligne. Si vous souhaitez conserver le texte en réserve, laissez le bloc tel quel. Pour le publier, déplacez le texte ou retirez les lignes `:::preserved` et `:::`. La commande `docara validate page <adresse>` indique la ligne de chaque bloc. Si le bloc en contient d’autres, utilisez des délimiteurs plus longs, par exemple `::::preserved` et `::::`. |
| `MARKDOWN_RAW_HTML_FORBIDDEN` | Le Markdown contient des balises HTML. Docara exclut le HTML brut de la page. Réécrivez le passage en Markdown ou placez le code dans un bloc [html](/fr/components/code-and-data/html/) ou [example](/fr/components/blocks/example/) pour l’afficher dans un cadre isolé. |
| `MARKDOWN_BLOCK_PLACEHOLDER_CARDINALITY_INVALID`, `MARKDOWN_INLINE_PLACEHOLDER_CARDINALITY_INVALID`, `FRAMEWORK_PLACEHOLDER_CARDINALITY_INVALID` | Le texte de la page coïncide avec un marqueur interne utilisé pour repérer un bloc. Modifiez le texte près du bloc. Si l’erreur persiste, signalez-la dans le dépôt Docara. |

## Liens et images

| Code | Cause et solution |
| --- | --- |
| `MARKDOWN_LINK_URL_UNSAFE`, `MARKDOWN_IMAGE_URL_UNSAFE` | Un lien ou une image utilise un schéma dangereux tel que `javascript:` ou `data:`. Utilisez `https://`, `mailto:` ou un chemin interne au site. |
| `MARKDOWN_LOCAL_IMAGE_UNSAFE` | L’image référencée par `/assets/...` est introuvable, en dehors du répertoire `assets/`, accessible par un lien symbolique ou dans un format non reconnu. Placez le fichier dans le dossier `assets/` situé à côté de `docara.json`. Formats admis : AVIF, GIF, JPEG, PNG, SVG et WebP. |
| `MARKDOWN_LOCAL_IMAGE_CASE_MISMATCH` | La casse du chemin ne correspond pas au nom du fichier, par exemple `Logo.png` et `logo.png`. Corrigez le chemin pour que le serveur Linux puisse afficher l’image. |
| `MARKDOWN_LOCAL_IMAGE_CONTEXT_INVALID`, `MARKDOWN_LOCAL_IMAGE_RECEIPT_INVALID` | Un fichier extérieur au répertoire de contenu d’une langue utilise une image de `/assets/`. Réservez ces images aux pages de `content/<langue>/`. |

## Blocs de page

| Code | Cause et solution |
| --- | --- |
| `MARKDOWN_ALERT_CONTENT_REQUIRED` | L’alerte est vide. Ajoutez un texte explicatif. |
| `MARKDOWN_BANNER_CONTENT_REQUIRED` | L’ancien bloc `:::banner` est vide. Remplacez-le par un bloc [alert](/fr/components/blocks/alert/) sans titre et ajoutez du texte. |
| `MARKDOWN_DETAILS_HEADING_REQUIRED` | Le bloc [details](/fr/components/blocks/details/) doit commencer par un titre de niveau 2 à 4. Placez ce titre sur la première ligne. Il servira de libellé au volet dépliable. |
| `MARKDOWN_DETAILS_CONTENT_REQUIRED` | Le titre de details n’est suivi d’aucun texte. Ajoutez le contenu à déplier. |
| `MARKDOWN_STEPS_ORDERED_LIST_REQUIRED` | Le bloc [steps](/fr/components/blocks/steps/) doit contenir exactement une liste ordonnée. Gardez une seule liste avec `1.`, `2.` et `3.`. |
| `MARKDOWN_TABS_ITEMS_REQUIRED` | Le bloc [tabs](/fr/components/blocks/tabs/) contient moins de deux onglets. Créez au moins deux titres `###`, chacun suivi du contenu de l’onglet. |
| `MARKDOWN_TABS_ITEM_INVALID` | Un onglet n’a pas de libellé ou de contenu. Donnez un titre à chaque onglet et écrivez du texte sous chaque titre `###`. |
| `MARKDOWN_TABS_DEFAULT_NOT_FOUND` | Dans [tabs](/fr/components/blocks/tabs/), `default` désigne un onglet absent. Le message énumère les onglets du bloc. Indiquez le libellé de l’un d’eux ou son identifiant, formé du libellé en minuscules avec les signes remplacés par des traits d’union. |
| `MARKDOWN_TREE_LIST_REQUIRED` | Le bloc [tree](/fr/components/blocks/tree/) doit contenir exactement une liste à puces imbriquée. Gardez une liste avec des marqueurs `-` et des sous-éléments. |
| `MARKDOWN_FIGURE_IMAGE_REQUIRED` | Le bloc [figure](/fr/components/images-and-files/figure/) contient un nombre incorrect d’images ou du texte en trop. Gardez une seule image, éventuellement suivie d’un paragraphe de légende. |
| `MARKDOWN_MEDIA_CONTENT_REQUIRED` | Il manque du texte ou une image dans [media](/fr/components/images-and-files/media/). Ajoutez une image et le texte qui l’accompagne. |
| `MARKDOWN_GRID_CARD_REQUIRED` | Le bloc [grid](/fr/components/layout/grid/) contient autre chose que des blocs `card`. Placez le contenu dans des [cartes](/fr/components/layout/card/). |
| `MARKDOWN_GRID_COLUMNS_MIN_CONFLICT` | Le bloc [grid](/fr/components/layout/grid/) utilise à la fois `columns` et `min`. Gardez `columns` pour fixer le nombre de colonnes ou `min` pour laisser la largeur disponible déterminer le nombre de cartes par ligne. |
| `MARKDOWN_DOWNLOAD_LINK_REQUIRED` | Le bloc [download](/fr/components/images-and-files/download/) doit contenir exactement un lien. Gardez un seul lien vers le fichier. |
| `MARKDOWN_QUOTE_ATTRIBUTION_REQUIRED` | La citation avec attribution n’indique ni auteur ni source. Ajoutez l’un des deux. |
| `MARKDOWN_MATH_SOURCE_REQUIRED` | Le bloc [math](/fr/components/code-and-data/math/) est vide. Ajoutez une formule en TeX. |
| `MARKDOWN_DIAGRAM_SOURCE_REQUIRED` | Le bloc [diagram](/fr/components/code-and-data/diagram/) est vide. Ajoutez la définition du diagramme. |
| `MARKDOWN_DIAGRAM_LABEL_EMPTY` | Le paramètre `label` du [diagramme](/fr/components/code-and-data/diagram/) est vide. Il fournit une alternative textuelle aux lecteurs d’écran. Décrivez le diagramme ou retirez le paramètre pour que le lecteur d’écran utilise `title`. |
| `MARKDOWN_DIAGRAM_SOURCE_FENCED` | Dans le [diagramme](/fr/components/code-and-data/diagram/), le code est entouré de ```` ```mermaid ````. Le bloc définit déjà le diagramme : ces délimiteurs seraient transmis comme du texte et provoqueraient une erreur Mermaid. Supprimez les lignes ```` ``` ```` et gardez uniquement la définition du diagramme. |
| `MARKDOWN_HTML_FENCE_REQUIRED` | Le bloc [html](/fr/components/code-and-data/html/) doit contenir exactement un bloc de code HTML. Gardez un seul bloc de code marqué `html`. |
| `MARKDOWN_BACKLINKS_LIMIT_INVALID` | Le paramètre `limit` de [backlinks](/fr/components/blocks/backlinks/) est hors limites. Indiquez une valeur de 1 à 50. |
| `MARKDOWN_SCHEMA_REFERENCE_FIELDS_INVALID` | Le paramètre `fields` de `schema_reference` désigne un champ inconnu ou contient des espaces. Séparez les champs de premier niveau par des virgules sans espaces, par exemple `fields=reading,search`. |
| `MARKDOWN_INLINE_COMPONENT_LABEL_REQUIRED` | Un composant en ligne, tel que `:badge[...]` ou `:kbd[...]`, est vide. Placez du texte entre les crochets, par exemple `:kbd[Esc]`. |
| `MARKDOWN_ATLAS_FILTER_INVALID` | Le filtre de l’atlas contient des caractères interdits. Séparez les identifiants par des virgules et limitez-les aux lettres latines minuscules, aux chiffres et aux caractères `.`, `_` et `-`. |

## Code extrait d’un fichier

| Code | Cause et solution |
| --- | --- |
| `MARKDOWN_CODE_SOURCE_REQUIRED` | Le bloc de [code extrait d’un fichier](/fr/components/code-and-data/code-from-file/) n’a pas de `src`. Indiquez-y le chemin du fichier. |
| `MARKDOWN_CODE_SOURCE_UNSAFE` | Le chemin de `src` est absolu, sort du projet, passe par un lien symbolique ou désigne un fichier absent. Indiquez un fichier existant par un chemin relatif à la page. |
| `MARKDOWN_CODE_SOURCE_INVALID` | Le fichier dépasse 1 Mio ou n’est pas encodé en UTF-8. Choisissez un fichier plus petit ou sélectionnez l’extrait voulu avec `lines`. |
| `MARKDOWN_CODE_LINES_INVALID` | `lines` doit avoir la forme `N` ou `N-M`. Écrivez `lines=5` ou `lines=5-12`. |
| `MARKDOWN_CODE_LANGUAGE_INVALID` | Le nom du langage de coloration contient des caractères interdits. Écrivez-le en minuscules, par exemple `php` ou `json`. |
| `MARKDOWN_CODE_RANGE_INVALID` | Dans le [bloc de code](/fr/components/code-and-data/code/), `highlight` ou `focus` dépasse le nombre de lignes, contient une plage inversée ou une valeur non numérique. Il se peut aussi que `start_after` et `end_before` aient éliminé toutes les lignes. Comptez à partir de la première ligne du bloc et séparez les sélections par des virgules, par exemple `highlight="1,4-6"`. |
| `MARKDOWN_CODE_REGION_UNKNOWN` | La région nommée par `region` est absente ou ne se termine pas par `#endregion`, ou aucune ligne ne contient le texte de `start_after` ou de `end_before`. Délimitez la région avec `// #region nom` et `// #endregion nom`, ou corrigez le nom et le texte des marqueurs. |
| `MARKDOWN_CODE_OPTIONS_CONFLICT` | Plusieurs méthodes de sélection sont utilisées ensemble : `lines` avec `region` ou avec `start_after` et `end_before`. Gardez une seule méthode. |

## Référence d’un composant

| Code | Cause et solution |
| --- | --- |
| `MARKDOWN_COMPONENT_REFERENCE_COMPONENT_INVALID` | Dans la [référence du composant](/fr/components/code-and-data/component-reference/), la valeur de `component` est vide ou ne forme pas un nom de balise valide. Utilisez des lettres latines minuscules, des chiffres et au moins un trait d’union, par exemple `component=sf-view-table`. |
| `MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID` | `sections` contient une section inconnue, un doublon ou des espaces. Séparez par des virgules sans espaces les valeurs choisies parmi `overview`, `attributes`, `events`, `methods`, `css` et `accessibility`. |
| `COMPONENT_REFERENCE_MANIFEST_MISSING` | Le fichier `components/<dossier>/smart.manifest.json` est introuvable pour la balise `component`. Le nom du dossier est celui de la balise sans le préfixe `sf-`. Copiez-y le manifeste ou corrigez la balise. |
| `COMPONENT_REFERENCE_MANIFEST_INVALID` | `smart.manifest.json` ou `component.json` n’est pas un objet JSON, dépasse 4 Mo, est un lien symbolique, décrit une autre balise (`custom_element`) ou définit `inputs`, `events`, `methods`, `accessibility` ou `css-variables` sous une forme autre qu’un objet. Reprenez le manifeste original de la version du composant et vérifiez que `custom_element` correspond à `component`. |
| `COMPONENT_REFERENCE_DICTIONARY_INVALID` | Dans le dossier de langue, `component-reference.json` contient du JSON invalide, omet `"schema": "docara.component_reference.v1"` ou `strings`, utilise une clé inconnue ou laisse une traduction vide. Gardez `schema`, `strings` et au besoin `$comment`. Donnez une traduction non vide à chaque chaîne. |
| `COMPONENT_REFERENCE_TRANSLATION_MISSING` | Une chaîne du manifeste affichée par le bloc manque dans le dictionnaire de langue, souvent après une mise à jour. Le message indique le dictionnaire et les premières chaînes concernées. Ajoutez-les à `strings` avec le texte exact du manifeste comme clé et leur traduction comme valeur. Pour une variable CSS, la clé est `css:<nom>`. |
| `COMPONENT_REFERENCE_TRANSLATION_STALE` | Le dictionnaire contient une chaîne qu’aucun bloc `:::component_reference` du site n’affiche : le texte du manifeste a changé ou le composant a été retiré des pages. La vérification a lieu lors d’une génération complète. Retirez la chaîne ou remplacez la clé par le nouveau texte du manifeste. |

## Intégration et aperçu

| Code | Cause et solution |
| --- | --- |
| `MARKDOWN_EMBED_LINK_REQUIRED` | Le bloc [embed](/fr/components/images-and-files/embed/) doit contenir exactement un lien. Gardez un seul lien vers le contenu à intégrer. |
| `MARKDOWN_EMBED_LABEL_REQUIRED` | Le lien du bloc embed est vide. Ajoutez le libellé que le lecteur verra avant le chargement. |
| `MARKDOWN_EMBED_URL_UNSAFE` | Le lien du bloc embed utilise un schéma dangereux. Utilisez une adresse `https://`. |
| `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` | L’adresse est incompatible avec le fournisseur ou le mode de consentement. Utilisez une adresse du service indiqué dans `provider`. Les adresses admises sont précisées dans [embed](/fr/components/images-and-files/embed/). |
| `MARKDOWN_EMBED_ID_INVALID` | L’`id` du bloc embed contient des caractères interdits. Utilisez des lettres latines minuscules, des chiffres et le trait d’union. |
| `MARKDOWN_INTERNAL_PREVIEW_LINK_REQUIRED` | L’aperçu d’une page du site doit contenir exactement un lien. Gardez-en un seul. |
| `MARKDOWN_INTERNAL_PREVIEW_TITLE_REQUIRED` | Le cadre de l’aperçu n’a pas de titre. Ajoutez un titre que les lecteurs d’écran pourront annoncer. |
| `MARKDOWN_INTERNAL_PREVIEW_URL_UNSAFE` | Le lien pointe hors du site ou ne part pas de sa racine. Indiquez un chemin du même site commençant par `/`. |

## Exemples de code

| Code | Cause et solution |
| --- | --- |
| `MARKDOWN_EXAMPLE_FENCED_SOURCE_REQUIRED` | Le bloc [example](/fr/components/blocks/example/) ne contient aucun bloc de code. Ajoutez un exemple Markdown ou des blocs HTML, CSS et JavaScript. |
| `MARKDOWN_EXAMPLE_SOURCE_ONLY` | L’exemple contient du texte en dehors des blocs de code. Déplacez l’explication hors du bloc. |
| `MARKDOWN_EXAMPLE_HTML_REQUIRED` | L’exemple contient du CSS ou du JavaScript mais pas de HTML. Ajoutez un bloc de code `html`. |
| `MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID` | L’exemple mélange Markdown et HTML, CSS ou JavaScript. Séparez-les en deux exemples. |
| `MARKDOWN_EXAMPLE_SOURCE_DUPLICATE` | Deux blocs de code utilisent le même langage. Réunissez-les. |
| `MARKDOWN_EXAMPLE_LABEL_INVALID` | Le libellé de l’exemple est vide. Renseignez-le ou retirez l’attribut. |
| `MARKDOWN_EXAMPLE_PREVIEW_INVALID` | La valeur de `preview` est inconnue. Choisissez `auto`, `inline` ou `sandbox`. |
| `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` | L’exemple demande `preview=inline` mais utilise un script ou des styles, permet de changer de thème (`theme_switch=true`) ou cible le bureau (`viewport=desktop`). Ces fonctionnalités exigent un cadre isolé. Retirez `preview=inline` ou indiquez `preview=sandbox`. |
| `MARKDOWN_EXAMPLE_ID_INVALID` | L’`id` de l’exemple du répertoire `examples/` est incorrect. Indiquez un chemin en minuscules à l’intérieur de `examples/`, en séparant les segments par `/`. |
| `MARKDOWN_EXAMPLE_ID_BODY_CONFLICT` | L’exemple utilise à la fois `id` et du code dans le bloc. Gardez une seule des deux sources. |
| `MARKDOWN_EXAMPLE_SRC_UNSAFE` | L’adresse `src` de l’exemple est incorrecte ou pointe hors du site. Utilisez un chemin partant de la racine de ce site, par exemple `/fr/demo/`. |
| `MARKDOWN_EXAMPLE_SRC_CONFLICT` | L’exemple de page entière combine `src` avec `id`, `preview`, le journal (`log`, `log_console`, `log_open`), `theme_switch` ou `viewport`. Gardez uniquement `src`. |
| `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` | L’exemple a `scroll=true` mais pas de `height` : le cadre n’a pas de hauteur dans laquelle faire défiler la page de l’exemple. Indiquez `height` en pixels, par exemple `height=480`, ou retirez `scroll=true`. |
| `MARKDOWN_EXAMPLE_LOG_REQUIRED` | L’exemple définit `log_open` ou `log_console=false` sans activer le journal. Indiquez les événements dans `log` ou activez `log_console=true`. Sinon, supprimez le paramètre. |
| `MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID` | L’exemple de page entière n’a pas d’onglets, un onglet est vide ou en double, ou du texte précède le premier `###`. Commencez le bloc par `### Nom du fichier` et placez un bloc `:::code` sous chaque titre. |
| `MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED` | Un exemple référencé par `id` est utilisé en dehors de la génération du projet. Générez la page avec `docara build` dans le répertoire du site. |
| `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` | Deux exemples de la page ont le même identifiant. Donnez-leur des `id` ou des libellés distincts. |
| `MARKDOWN_EXAMPLE_INLINE_ID_CHECK_FAILED` | La page n’a pas pu être analysée pour vérifier les exemples. Corrigez l’erreur de balisage signalée près de l’exemple. |

## Blocs de page de destination

### Hero

| Code | Cause et solution |
| --- | --- |
| `MARKDOWN_HERO_H1_REQUIRED` | Le bloc [hero](/fr/components/layout/hero/) doit commencer par un titre de niveau 1. Placez `# Titre` en première ligne. |
| `MARKDOWN_HERO_DESCRIPTION_REQUIRED` | La description doit comporter un ou deux paragraphes. Placez-les après le titre. |
| `MARKDOWN_HERO_STRUCTURE_INVALID` | Le bloc hero contient des éléments autres qu’un titre, des paragraphes, des liens présentés comme boutons et une image. Retirez les listes, tableaux et autres blocs. |
| `MARKDOWN_HERO_LINK_REQUIRED` | Le bouton n’a pas de libellé. Ajoutez du texte au lien. |
| `MARKDOWN_HERO_LINK_UNSAFE`, `MARKDOWN_HERO_IMAGE_UNSAFE` | Le lien ou l’image utilise un schéma dangereux. Utilisez `https://` ou un chemin du site. |
| `MARKDOWN_HERO_MEDIA_IMAGE_COUNT_INVALID` | Plusieurs images sont présentes. Gardez-en une seule. |
| `MARKDOWN_HERO_MEDIA_IMAGE_REQUIRED` | Le mode `media=side` ou `media=background` nécessite une image. Ajoutez-en une. |
| `MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN` | Le bloc contient une image malgré `media=none`. Retirez l’image ou indiquez `media=side`. |
| `MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE` | Le réglage `media=side` nécessite `layout=split`. Ajoutez cet attribut. |
| `MARKDOWN_HERO_SIDE_ALT_REQUIRED` | Le texte alternatif de l’image latérale est vide. Décrivez l’image dans `![description](...)`. |
| `MARKDOWN_HERO_BACKGROUND_ALT_FORBIDDEN` | L’image de fond contient un texte alternatif. Ce fond décoratif doit être ignoré par les lecteurs d’écran. Laissez le texte alternatif vide : `![](...)`. |
| `MARKDOWN_HERO_BACKGROUND_MODE_REQUIRED` | Des options de fond sont définies sans `media=background`. Ajoutez cet attribut ou retirez les options de fond. |
| `MARKDOWN_HERO_SIDE_IMAGE_UNSAFE`, `MARKDOWN_HERO_BACKGROUND_UNSAFE` | L’image est absente du répertoire `assets/` du site ou dans un format non pris en charge. Placez le fichier dans `assets/` et indiquez son chemin sous la forme `/assets/...`. |
| `MARKDOWN_HERO_SIDE_IMAGE_CASE_MISMATCH`, `MARKDOWN_HERO_BACKGROUND_CASE_MISMATCH` | La casse du chemin diffère du nom du fichier. Corrigez le chemin. |
| `MARKDOWN_HERO_SIDE_IMAGE_CONTEXT_INVALID`, `MARKDOWN_HERO_BACKGROUND_CONTEXT_INVALID` | Un fichier hors de `content/<langue>/` utilise une image de `/assets/`. Employez le bloc hero sur une page du répertoire de langue. |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` doit désigner un effet du catalogue ou une adresse de la forme `https://.../effect.json`. Indiquez par exemple `aurora-curtain`. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect_theme`, `effect_settings` ou `effect_data` est défini sans `effect`. Ajoutez `effect` ou retirez ces attributs. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` doit être un objet JSON, par exemple `{"speed": 0.5}`. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | Le fichier désigné par `effect_data` est absent du site. Vérifiez son chemin depuis le dossier qui contient `docara.json`. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | Le fichier désigné par `effect_data` contient du JSON illisible ou dépasse 1 Mio. Corrigez le JSON ou réduisez le fichier. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` utilise un chemin absolu, un chemin contenant `..`, un lien ou un fichier autre que `.json`. Autre cause possible : le nom de l’effet dérivé de l’adresse ne convient pas comme `id`. Placez un fichier `.json` dans le dossier du site et indiquez son chemin relatif. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | Le bloc associe un effet de fond et une image de fond. Gardez l’un des deux. |

Pour les erreurs d’effet de fond liées à `docara.json`, consultez la rubrique [Effets de fond](/fr/reference/errors/site/#effets-de-fond).

### Features, logos, CTA, showcase, promo, columns, surface

| Code | Cause et solution |
| --- | --- |
| `MARKDOWN_FEATURES_UNORDERED_LIST_REQUIRED` | Le bloc features doit contenir une seule liste à puces sans sous-éléments. Conservez une liste avec des marqueurs `-`. |
| `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` | La liste doit compter de deux à six éléments. Ajustez leur nombre. |
| `MARKDOWN_FEATURES_ITEM_CONTENT_INVALID` | Un élément comporte plusieurs paragraphes ou un type de contenu non pris en charge. Gardez un seul paragraphe de texte par élément. |
| `MARKDOWN_FEATURES_ITEM_TEXT_REQUIRED` | Un élément ne contient aucun texte visible. Ajoutez du texte. |
| `MARKDOWN_FEATURES_IMAGE_UNSAFE` | L’image d’un élément utilise un schéma dangereux. Utilisez `https://` ou un chemin du site. |
| `MARKDOWN_LOGOS_UNORDERED_LIST_REQUIRED` | Le bloc [logos](/fr/components/images-and-files/logos/) doit contenir une seule liste sans sous-éléments. Gardez une liste avec des marqueurs `-`. |
| `MARKDOWN_LOGOS_ITEM_COUNT_INVALID` | La liste de logos doit compter de deux à douze éléments. Ajustez leur nombre. |
| `MARKDOWN_LOGOS_ITEM_CONTENT_INVALID` | Un élément doit tenir en un paragraphe. Gardez une image seule ou un lien contenant une image. |
| `MARKDOWN_CTA_LINK_REQUIRED` | Le bloc cta doit contenir exactement un lien avec un libellé. Gardez un seul lien présenté comme bouton. |
| `MARKDOWN_CTA_LINK_UNSAFE` | Le lien utilise un schéma dangereux. Utilisez `https://` ou un chemin du site. |
| `MARKDOWN_SHOWCASE_HEADING_REQUIRED`, `MARKDOWN_PROMO_HEADING_REQUIRED` | Le bloc ne commence pas par un titre du niveau requis. Placez ce titre en première ligne. |
| `MARKDOWN_SHOWCASE_STRUCTURE_INVALID`, `MARKDOWN_PROMO_STRUCTURE_INVALID` | Le bloc contient autre chose que des paragraphes, des liens et une seule image finale. Retirez les éléments en trop et placez l’image à la fin. |
| `MARKDOWN_SHOWCASE_DESCRIPTION_REQUIRED`, `MARKDOWN_PROMO_DESCRIPTION_REQUIRED` | La description manque. Ajoutez un paragraphe après le titre. |
| `MARKDOWN_SHOWCASE_IMAGE_REQUIRED`, `MARKDOWN_PROMO_IMAGE_REQUIRED` | L’image manque. Ajoutez-la sur la dernière ligne du bloc. |
| `MARKDOWN_SHOWCASE_IMAGE_ALT_REQUIRED` | L’image a un texte alternatif vide. Décrivez ce qu’elle montre. |
| `MARKDOWN_SHOWCASE_IMAGE_UNSAFE`, `MARKDOWN_PROMO_IMAGE_UNSAFE`, `MARKDOWN_SHOWCASE_LINK_UNSAFE`, `MARKDOWN_PROMO_LINK_UNSAFE` | L’image ou le lien utilise un schéma dangereux. Utilisez `https://` ou un chemin du site. |
| `MARKDOWN_SHOWCASE_LINK_REQUIRED`, `MARKDOWN_PROMO_LINK_REQUIRED` | Le lien n’a pas de libellé. Ajoutez du texte au lien. |
| `MARKDOWN_COLUMNS_REGION_COUNT_INVALID` | Le bloc columns doit comprendre de deux à quatre colonnes. Répartissez son contenu en deux à quatre parties. |
| `MARKDOWN_COLUMNS_SEPARATOR_INVALID` | Le séparateur de colonnes est incorrect. Placez une ligne `---` entre les colonnes, précédée et suivie d’une ligne vide. |
| `MARKDOWN_COLUMNS_REGION_EMPTY` | Une colonne est vide. Ajoutez du texte ou réduisez le nombre de colonnes. |
| `MARKDOWN_COLUMNS_RATIO_MISMATCH` | Le nombre de proportions dans `ratio` diffère du nombre de colonnes, par exemple `ratio=2/1/1` pour deux colonnes. Indiquez une part par colonne, par exemple `ratio=2/1`, ou retirez le paramètre. |
| `MARKDOWN_CONTAINER_WIDTH_REQUIRED` | Le bloc [container](/fr/components/layout/columns/#largeur-d-un-bloc) n’a pas de `width`. Indiquez une fraction de la largeur, par exemple `width=1/2`, ou `width=full`. |
| `MARKDOWN_CONTAINER_ALIGN_INVALID` | Un bloc `container` de largeur `1/4` ou `3/4` ne peut pas être centré dans une grille de douze colonnes : l’espace restant ne se divise pas en deux parts égales. Utilisez `1/3`, `1/2` ou `2/3`, ou placez-le au début ou à la fin de la ligne avec `align=start` ou `align=end`. |
| `MARKDOWN_CONTAINER_CONTENT_REQUIRED` | Le bloc `container` ne contient rien de visible. Ajoutez du texte ou un bloc, ou retirez le conteneur vide. |
| `MARKDOWN_SURFACE_CONTENT_REQUIRED` | Le bloc [surface](/fr/components/layout/surface/) est vide. Ajoutez du contenu. |
| `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` | Une position de fond est définie sans `background_image`. Ajoutez l’image ou retirez les réglages de position. |
| `MARKDOWN_SURFACE_OVERLAY_REQUIRED` | `overlay_strength` est défini avec `overlay=none`. Indiquez `overlay=light` ou `overlay=dark`. |
| `MARKDOWN_SURFACE_BACKGROUND_UNSAFE`, `MARKDOWN_SURFACE_BACKGROUND_CASE_MISMATCH`, `MARKDOWN_SURFACE_BACKGROUND_CONTEXT_INVALID` | L’image de fond est absente de `assets/`, la casse du chemin est incorrecte ou la page se trouve hors de `content/<langue>/`. Placez le fichier dans `assets/` et indiquez le chemin exact `/assets/...`. |

## Composants en ligne : icône, badge, bouton et touche

Les composants en ligne s’insèrent dans un paragraphe : `:icon[nom]{...}`, `:badge[texte]{...}`, `:button[texte]{...}` ou `:kbd[touche]`. Consultez les paramètres sur les pages [Icône](/fr/components/inline/icon/), [Badge](/fr/components/inline/badge/), [Bouton-lien](/fr/components/inline/button/) et [Touche](/fr/components/inline/kbd/).

| Code | Cause et solution |
| --- | --- |
| `CONTENT_COMPONENT_ICON_UNKNOWN` | Ce nom d’icône est absent du jeu Material Symbols distribué avec Docara. Il s’agit souvent d’une faute de frappe comme `:icon[setings]` au lieu de `:icon[settings]`. Retrouvez le nom dans la [liste des noms d’icônes](/fr/components/inline/icon/#liste-des-icônes) et corrigez-le. |
| `CONTENT_COMPONENT_SLOT_INVALID` | Le nom de l’icône contient des majuscules, des espaces ou d’autres caractères interdits, par exemple `:icon[Search]`. Utilisez des lettres latines minuscules, des chiffres et `_`, comme dans `check_circle`. |
| `CONTENT_COMPONENT_PROP_UNKNOWN` | Ce paramètre n’existe pas pour le composant, par exemple `:kbd[Esc]{size=1}`. Supprimez-le ou corrigez son nom d’après la page du composant. |
| `CONTENT_COMPONENT_PROP_INVALID` | La valeur du paramètre n’est pas admise, comme dans `:icon[search]{weight=bold}`, ou le bouton ne possède pas de `href` sûr. Consultez les valeurs autorisées sur la page du composant. |
| `CONTENT_COMPONENT_PROP_COMBINATION_INVALID` | Les paramètres sont valides séparément mais incompatibles ensemble, par exemple `:icon[search]{variant=main}` sans conteneur. Ajoutez `container=square` ou `container=circle`, ou retirez `variant`. |
| `CONTENT_COMPONENT_ICON_CATALOG_INVALID` | Les fichiers d’icônes de l’installation Docara sont corrompus ou incohérents. Réinstallez Docara avec Composer. Si le problème persiste, signalez-le dans le dépôt Docara. |

## Composants et paramètres

Un composant de SIMAI Framework s’utilise dans un bloc avec des paramètres JSON. Retrouvez les paramètres de chaque composant sur sa page dans le [catalogue des composants](/fr/components/).

| Code | Cause et solution |
| --- | --- |
| `FRAMEWORK_COMPONENT_UNSUPPORTED` | Le composant est absent du catalogue de cette version de Docara. Choisissez un composant du catalogue et évitez de le remplacer par un élément HTML similaire. |
| `FRAMEWORK_COMPONENT_ID_INVALID` | Le nom du composant est incorrect. Copiez celui qui figure sur sa page. |
| `FRAMEWORK_DIRECTIVE_UNCLOSED` | Le bloc du composant reste ouvert. Ajoutez sa ligne de fermeture. |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | Les paramètres du composant ne forment pas un JSON valide. Vérifiez les guillemets et les virgules. |
| `FRAMEWORK_DIRECTIVE_PROPS_INVALID` | Les paramètres doivent former un objet `{...}`. Entourez-les d’accolades. |
| `FRAMEWORK_DIRECTIVE_NESTING_UNSUPPORTED` | Le composant est imbriqué dans un autre composant ou bloc. Déplacez-le au niveau supérieur de la page. |
| `FRAMEWORK_DIRECTIVE_INDENTATION_UNSUPPORTED` | Le bloc de composant commence avec un retrait. Supprimez le retrait. |
| `FRAMEWORK_DIRECTIVE_MARKDOWN_INVALID` | La page n’est pas en UTF-8. Enregistrez le fichier en UTF-8. |
| `FRAMEWORK_PROP_UNKNOWN` | Le paramètre est inconnu. Le message identifie le couple `composant:paramètre`. Retirez le paramètre ou corrigez son nom. |
| `FRAMEWORK_PROP_REQUIRED` | Un paramètre obligatoire manque. Ajoutez-le. |
| `FRAMEWORK_PROP_MANAGED` | Docara définit elle-même ce paramètre, par exemple un identifiant. Retirez-le de l’appel. |
| `FRAMEWORK_PROP_TYPE_INVALID` | La valeur n’a pas le type attendu, par exemple une chaîne au lieu d’un nombre. Utilisez le type indiqué dans le message. |
| `FRAMEWORK_PROP_ENUM_INVALID` | La valeur ne figure pas parmi celles autorisées. Choisissez une valeur indiquée sur la page du composant. |
| `FRAMEWORK_PROP_MINIMUM_INVALID`, `FRAMEWORK_PROP_MAXIMUM_INVALID` | Le nombre est inférieur au minimum ou supérieur au maximum. Choisissez une valeur dans l’intervalle autorisé. |
| `FRAMEWORK_PROP_MIN_LENGTH_INVALID`, `FRAMEWORK_PROP_MAX_LENGTH_INVALID` | La chaîne est trop courte ou trop longue. Complétez ou raccourcissez le texte. |
| `FRAMEWORK_PROP_PATTERN_INVALID` | La chaîne ne respecte pas le format du paramètre. Consultez ce format sur la page du composant. |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | Le verrouillage `simai-framework.lock.json` interdit cette valeur sur un site statique, par exemple `"closable": true` ou `"type": "success"` pour `ui.alert`. Le message indique `composant:paramètre`. Choisissez une autre valeur dans les limites précisées sur la page [Composants Smart ui.*](/fr/components/simai-framework/smart-ui/). |
| `SMART_PROPS_INVALID` | Les paramètres du composant Smart ont échoué à la validation. Le message indique le chemin du champ. Comparez les valeurs à la description du composant. |
| `TYPED_COMPONENT_UNSUPPORTED` | Ce bloc Docara n’existe pas. Vérifiez son nom dans le [catalogue des composants](/fr/components/). |

## Structure de la page

Avant le rendu, Docara analyse les blocs et vérifie que chacun est fermé et se trouve à un emplacement autorisé.

| Code | Cause et solution |
| --- | --- |
| `DOCUMENT_TYPED_DIRECTIVE_UNCLOSED`, `DOCUMENT_COMPONENT_BLOCK_UNCLOSED`, `DOCUMENT_SMART_UNCLOSED` | Il manque la ligne de fermeture du bloc. Ajoutez `:::` en utilisant autant de deux-points que sur la ligne d’ouverture. |
| `DOCUMENT_TYPED_DIRECTIVE_NESTED_FORBIDDEN`, `DOCUMENT_COMPONENT_BLOCK_NESTED_FORBIDDEN`, `DOCUMENT_SMART_NESTED_FORBIDDEN` | Un bloc est imbriqué dans un parent qui ne l’accepte pas. Déplacez-le à l’extérieur. Seuls les blocs [surface](/fr/components/layout/surface/), [grid](/fr/components/layout/grid/) et [card](/fr/components/layout/card/) acceptent d’autres blocs. Leurs pages précisent lesquels. |
| `DOCUMENT_COMPONENT_ALIAS_UNKNOWN` | Le nom après `:::` ne correspond à aucun bloc Docara ni composant du projet. Vérifiez-le dans le [catalogue des composants](/fr/components/). |
| `DOCUMENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `DOCUMENT_COMPONENT_SLOT_REQUIRED` | Le bloc est vide alors qu’il nécessite un contenu visible. Ajoutez du texte ou retirez le bloc. |
| `DOCUMENT_COMPONENT_BLOCK_CHILD_INVALID`, `DOCUMENT_IR_EXAMPLE_COMPONENT_BOUNDARY_INVALID` | Un bloc de code commence dans un bloc et se termine en dehors de celui-ci, ou inversement. Fermez le bloc de code avant la ligne `:::`. Si le code contient lui-même `:::`, utilisez un délimiteur plus long, par exemple quatre accents graves ou `~~~`. |
| `DOCUMENT_IR_CODE_BLOCK_UNCLOSED` | Le bloc de code n’a pas de délimiteur de fermeture. Ajoutez une ligne qui reprend les délimiteurs de l’ouverture. |
| `DOCUMENT_IR_CODE_BLOCK_OPENING_INVALID` | Le délimiteur d’ouverture du bloc de code compte moins de trois caractères ou mélange `` ` `` et `~`. Commencez par trois accents graves ou trois tildes, suivis du nom du langage. |
| `DOCUMENT_IR_EXAMPLE_UNCLOSED` | Il manque la ligne `:::` qui ferme l’[exemple](/fr/components/blocks/example/). Ajoutez-la après le dernier bloc de code de l’exemple. |
| `DOCUMENT_HTML_COMMENT_UNCLOSED` | Le commentaire ouvert par `<!--` n’est pas fermé. Ajoutez `-->`. |
| `DOCUMENT_DIRECTIVE_LIMIT_EXCEEDED` | La page dépasse 128 blocs. Répartissez son contenu sur plusieurs pages. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MIN` | La bande ou la grille est vide. Ajoutez du contenu ou retirez le bloc. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MAX` | Le bloc contient trop d’éléments imbriqués, par exemple plus de 64 cartes dans une bande. Répartissez le contenu entre plusieurs blocs. |
| `DOCUMENT_CONTAINER_CHILD_FORBIDDEN`, `DOCUMENT_CONTAINER_SMART_CHILD_FORBIDDEN` | Le parent n’accepte pas ce type d’enfant, par exemple une bande dans une autre bande ou un composant de projet qui ne déclare pas la prise en charge de l’imbrication. Déplacez l’élément à l’extérieur et consultez les enfants autorisés sur la page du bloc. |
| `DOCUMENT_CONTAINER_DEPTH_EXCEEDED` | Les blocs sont imbriqués trop profondément. Réduisez les niveaux. La chaîne la plus profonde autorisée est « bande → grille → carte ». |
| `DOCUMENT_SMART_PROPS_JSON_INVALID` | Le JSON des paramètres du composant de projet est invalide. Vérifiez les guillemets et les virgules. |
| `DOCUMENT_SMART_PROPS_INVALID` | Les paramètres doivent former un objet `{…}`. Entourez-les d’accolades. |
| `DOCUMENT_IR_INPUT_INVALID` | La page ne peut pas être lue comme du texte UTF-8. Enregistrez le fichier en UTF-8. |

## Composants du projet

Les composants du projet résident dans `smart/` et s’utilisent avec un bloc `:::project.nom` et des paramètres JSON. Consultez [Composants Smart](/fr/development/smart-components/) pour apprendre à les créer.

| Code | Cause et solution |
| --- | --- |
| `PROJECT_SMART_ROOT_UNSAFE` | `docara.json` déclare un espace de noms `smart`, mais `smart/` est absent ou est un lien symbolique. Créez un répertoire ordinaire nommé `smart/` à la racine du projet. |
| `PROJECT_SMART_TREE_UNSAFE` | Le dossier `smart/` comporte un lien symbolique ou une entrée qui n’est pas un fichier ordinaire. Remplacez les liens par les fichiers réels. |
| `PROJECT_SMART_CONFIGURATION_INVALID` | La section `smart` de `docara.json` est incorrecte. Utilisez `{"smart": {"namespace": "project"}}`. |
| `PORTABLE_SMART_PROPS_INVALID`, `PORTABLE_SMART_PROP_POLICY_FORBIDDEN` | Un paramètre est invalide ou sa définition depuis Markdown est interdite. Le message indique le composant et le paramètre. Vérifiez les paramètres avec `docara inspect smart <nom> --json`. |
| `PORTABLE_SMART_VIEW_UNKNOWN`, `PORTABLE_SMART_PRESET_UNKNOWN` | Le composant ne possède pas cette vue (`view`) ou ce préréglage (`preset`). Reprenez un nom indiqué par `docara inspect smart <nom> --json` ou supprimez le paramètre. |
| `PORTABLE_SMART_REQUIRED_SLOT_MISSING` | Un emplacement obligatoire est vide, par exemple celui des options d’une liste déroulante. Ajoutez des éléments enfants dans cet emplacement. |
| `PORTABLE_SMART_CHILD_SLOT_FORBIDDEN`, `PORTABLE_SMART_CHILD_COUNT_INVALID`, `PORTABLE_SMART_CHILD_INVALID`, `PORTABLE_SMART_CHILDREN_INVALID`, `PORTABLE_SMART_CHILDREN_COLLISION`, `PORTABLE_SMART_SLOTS_INVALID` | Les enfants sont placés dans le mauvais emplacement, trop nombreux, d’un type non autorisé ou définis deux fois, dans l’appel et dans la vue. Comparez les emplacements et les enfants à la sortie de `docara inspect smart <nom> --json`. |
| `PORTABLE_SMART_PARENT_FORBIDDEN` | Le composant est imbriqué dans un parent qui ne l’accepte pas. Déplacez-le à l’extérieur ou choisissez un parent autorisé. |
| `PORTABLE_SMART_COMPOSITION_DEPTH_EXCEEDED` | L’imbrication des composants est trop profonde. Réduisez le nombre de niveaux. |
| `PORTABLE_SMART_ARTIFACT_INVALID`, `PORTABLE_SMART_ARTIFACT_UNSAFE`, `PORTABLE_SMART_CONTRACT_INVALID`, `PORTABLE_SMART_PROVIDER_MISMATCH`, `PORTABLE_SMART_LEGACY_ADAPTER_INVALID` | Les fichiers du composant dans `smart/<nom>/` sont endommagés, diffèrent de la description de `manifest.json` ou sont mal placés. Exécutez `docara validate smart <nom>` et corrigez le fichier signalé. Pour un nouveau composant, commencez par `docara scaffold smart <nom> --dry-run`. |

## Exemples partagés du dossier examples

Un exemple partagé réside dans `examples/<chemin>/` et s’insère avec `:::example {id="<chemin>"}`. Voir [Exemple partagé du projet](/fr/components/blocks/example/#exemple-partagé-du-projet).

| Code | Cause et solution |
| --- | --- |
| `PROJECT_EXAMPLES_ROOT_MISSING` | Le dossier `examples/` manque à la racine du projet. Créez-le à côté de `docara.json`. |
| `PROJECT_EXAMPLE_NOT_FOUND` | Aucun dossier d’exemple ne correspond à cet `id`. Vérifiez le chemin : `id="utilities/animation-duration"` désigne `examples/utilities/animation-duration/`. |
| `PROJECT_EXAMPLE_CASE_COLLISION` | La casse de l’`id` diffère du nom de dossier, ou deux fichiers ne se distinguent que par la casse. Utilisez des chemins en minuscules et renommez les doublons. |
| `PROJECT_EXAMPLE_PATH_ESCAPE`, `PROJECT_EXAMPLE_PATH_INVALID` | Le chemin sort de `examples/` ou le dossier est illisible. Placez l’exemple dans un sous-répertoire ordinaire de `examples/`, sans lien symbolique. |
| `PROJECT_EXAMPLE_FILE_FORBIDDEN` | En plus des fichiers de base, seuls le dossier `assets/` et les variantes linguistiques HTML, CSS et JS sont autorisés. Utilisez dans leur nom un code déclaré dans `locales` de `docara.json`. Déplacez les autres fichiers dans `assets/`. |
| `PROJECT_EXAMPLE_BASE_SOURCE_MISSING` | Une variante telle que `index.fr.html` est présente sans fichier de base. Ajoutez `index.html` pour les langues sans variante HTML. |
| `PROJECT_EXAMPLE_SOURCE_INVALID` | `index.html`, `index.css` ou `index.js` dépasse 1 Mio, n’est pas encodé en UTF-8 ou est un lien symbolique ou physique. Utilisez un fichier ordinaire en UTF-8 et réduisez sa taille. |
| `PROJECT_EXAMPLE_ASSET_ROOT_INVALID` | L’entrée `assets` de l’exemple n’est pas un répertoire ordinaire. Remplacez-la par un répertoire. |
| `PROJECT_EXAMPLE_ASSET_INVALID` | Une ressource de `assets/` est un lien, dépasse 10 Mio ou, pour un fichier texte, n’est pas en UTF-8. Remplacez-la par un fichier ordinaire de taille et d’encodage conformes. |
| `PROJECT_EXAMPLE_ASSET_TYPE_FORBIDDEN` | Le type de fichier n’est pas pris en charge dans `assets/`. Utilisez AVIF, CSS, GIF, ICO, JPEG, JS, JSON, MP3, MP4, OTF, PDF, PNG, SVG, TTF, TXT, WAV, WebM, webmanifest, WebP, WOFF ou WOFF2. |
| `PROJECT_EXAMPLE_ASSET_TOTAL_LIMIT` | Les fichiers de `assets/` d’un même exemple dépassent 50 Mio au total. Réduisez ou retirez les plus volumineux. |

## Validation d’une page

Les commandes `docara validate page <adresse>` et `docara inspect page` signalent ces problèmes avant la génération.

| Code | Cause et solution |
| --- | --- |
| `PAGE_LINK_TARGET_MISSING` | Le lien désigne une page inexistante sur ce site. Corrigez son adresse. |
| `PAGE_ASSET_MISSING` | L’image désigne un fichier absent. Placez le fichier dans `assets/` ou corrigez le chemin. |

## Sommaire et recherche dans la page

| Code | Cause et solution |
| --- | --- |
| `DOCUMENT_OUTLINE_DEPTH_INVALID` | `reading.toc_depth` est hors limites. Indiquez un nombre de 2 à 6. |
| `DOCUMENT_OUTLINE_HEADING_TEXT_REQUIRED` | Un titre ne contient aucun texte, par exemple s’il est composé uniquement d’une image sans texte alternatif. Ajoutez du texte au titre ou un texte alternatif à l’image. |
| `DOCUMENT_OUTLINE_INVALID_UTF8`, `SEARCH_TEXT_INVALID_UTF8` | La page contient des octets qui ne forment pas du texte UTF-8. Enregistrez le fichier en UTF-8. |
