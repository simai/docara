---
description: "Corriger les erreurs de configuration des redirections, des langues, de la recherche, des effets, de la page 404, des adresses, du thème, de l’identité visuelle et du portail."
---

# Erreurs de configuration du site

Ces erreurs concernent `docara.json`, `redirects.json`, `lang.json` et les réglages applicables au site entier. La [référence de docara.json](/fr/reference/docara-json/) décrit leurs champs.

## Redirections

Déclarez les redirections dans le fichier désigné par `redirects_file`, généralement `redirects.json`. Chaque entrée prend la forme `{"from": "ancienne/adresse", "to": "nouvelle/adresse"}`, sans barre oblique initiale. Consultez [Redirections](/fr/authoring/redirects/).

| Code | Cause et correction |
| --- | --- |
| `PORTABLE_REDIRECT_SOURCE_INVALID` | Le chemin dans `redirects_file` est absolu ou contient `..`. Indiquez un fichier du projet, par exemple `redirects.json`. |
| `PORTABLE_REDIRECT_SOURCE_UNSAFE`, `PORTABLE_REDIRECT_SOURCE_READ_FAILED` | Fichier absent ou illisible. Vérifiez son nom et ses droits de lecture. |
| `PORTABLE_REDIRECT_SOURCE_SYMLINK_FORBIDDEN` | Le chemin passe par un lien symbolique. Remplacez-le par le fichier réel. |
| `PORTABLE_REDIRECT_JSON_INVALID` | Le fichier contient du JSON incorrect. Corrigez sa syntaxe. |
| `PORTABLE_REDIRECT_DOCUMENT_INVALID` | Le document n’est pas un objet JSON. Utilisez la structure `{"schema": "docara.redirects.v1", "version": 1, "redirects": [...]}`. |
| `PORTABLE_REDIRECT_RECORD_INVALID` | Une entrée de `redirects` n’est pas un objet. Écrivez chaque entrée sous la forme `{"from": "...", "to": "..."}`. |
| `PORTABLE_REDIRECT_SOURCE_DUPLICATED` | Une ancienne adresse apparaît deux fois. Gardez une seule entrée. |
| `PORTABLE_REDIRECT_CHAIN_FORBIDDEN` | La redirection pointe vers elle-même ou vers une autre redirection. Faites pointer chaque entrée directement vers la page finale. |
| `PORTABLE_REDIRECT_TARGET_NOT_FOUND` | La nouvelle adresse ne correspond à aucune page. Indiquez une route existante, par exemple `fr/start/quick-start`. Si la langue utilise un préfixe, incluez-le. |
| `PORTABLE_REDIRECT_TARGET_IDENTITY_INVALID` | L’adresse ressemble à celle d’une page sans lui correspondre exactement. Copiez l’adresse publique du site compilé, sans les barres obliques initiale et finale. |
| `PORTABLE_REDIRECT_PAGE_COLLISION` | Une page existe encore à l’ancienne adresse. Renommez ou supprimez cette page, ou retirez la redirection. |
| `PORTABLE_REDIRECT_ASSET_COLLISION` | L’ancienne adresse est occupée par un fichier de `assets/` ou du contenu. Choisissez une autre adresse ou déplacez le fichier. |
| `PORTABLE_REDIRECT_PUBLICATION_FAILED`, `PORTABLE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | Docara ne peut pas écrire la page de redirection. Vérifiez l’espace disque et les droits du répertoire de compilation, puis recompilez. |
| `PORTABLE_REDIRECT_PAGE_IDENTITY_INVALID` | Erreur interne lors de la génération des redirections. Les adresses exactes des pages manquent. Recompilez tout le site et signalez l’erreur dans le dépôt de Docara si elle persiste. |

## Langues

Déclarez les langues dans `locales` et leurs routes dans `locale_routing`. Consultez [Site multilingue](/fr/authoring/multilingual-site/).

| Code | Cause et correction |
| --- | --- |
| `LOCALE_TAG_INVALID` | Le code de langue est mal formé. Utilisez une balise BCP 47 comme `ru`, `en` ou `fr-CA`. |
| `LOCALE_REGISTRY_EMPTY` | `locales` est vide. Déclarez au moins une langue. |
| `LOCALE_DEFINITION_INVALID` | La description d’une langue n’est pas un objet. Fournissez un objet avec `label`, `direction` et `content_root`. |
| `LOCALE_NOT_CONFIGURED` | Une commande ou une page utilise une langue absente de `locales`. Ajoutez la langue ou corrigez son code. |
| `LOCALE_DUPLICATE` | Deux clés, par exemple `en-us` et `en-US`, désignent la même langue. Gardez une seule clé. |
| `LOCALE_DIRECTION_INVALID` | La valeur de `direction` est inconnue. Utilisez `ltr` ou `rtl`. |
| `LOCALE_CONTENT_ROOT_INVALID` | Le champ `content_root` de la langue est vide. Indiquez un répertoire, par exemple `content/fr`. |
| `LOCALE_CONTENT_ROOT_OVERLAP` | Deux répertoires de langue sont imbriqués. Donnez à chaque langue son propre répertoire, par exemple `content/en` et `content/fr`. |
| `LOCALE_PUBLIC_PREFIX_INVALID` | Le préfixe d’URL contient des caractères interdits. Utilisez des lettres latines minuscules, des chiffres et des traits d’union. |
| `LOCALE_PUBLIC_PREFIX_DUPLICATE` | Deux langues ont le même préfixe. Attribuez-leur des préfixes distincts. |
| `LOCALE_FALLBACK_INVALID` | Une langue de repli n’est pas exprimée sous forme de chaîne. Écrivez les codes comme des chaînes, par exemple `["en"]`. |
| `LOCALE_FALLBACK_DUPLICATE` | Une langue de repli est déclarée deux fois. Retirez le doublon. |
| `LOCALE_FALLBACK_NOT_CONFIGURED` | La langue de repli manque dans `locales`. Ajoutez-la ou retirez-la de `fallbacks`. |
| `LOCALE_FALLBACK_CYCLE` | Les langues de repli forment un cycle, par exemple `en` → `ru` → `en`. Interrompez le cycle en donnant à l’une d’elles une liste `fallbacks` vide. |
| `DEFAULT_LOCALE_NOT_CONFIGURED` | `default_locale` désigne une langue absente de `locales`. Ajoutez-la ou corrigez `default_locale`. |
| `DEFAULT_LOCALE_NOT_PUBLISHED` | La langue principale a un `state` autre que `published`. Publiez la langue principale ou choisissez une langue publiée comme langue principale. |
| `AUTHORING_LOCALE_NOT_CONFIGURED` | `authoring_locale` désigne une langue absente de `locales`. Ajoutez-la ou corrigez `authoring_locale`. |
| `LOCALE_STATE_INVALID` | Le `state` d’une langue n’est ni `planned`, ni `in_progress`, ni `published`. Utilisez l’une de ces valeurs. |
| `DEFAULT_LOCALE_MUST_BE_UNPREFIXED` | Avec `strategy: default_unprefixed`, la langue par défaut possède un préfixe. Sans valeur explicite, `public_prefix` reprend le code de langue. Définissez `"public_prefix": ""` pour cette langue. |
| `DEFAULT_LOCALE_ROOT_COLLISION` | Avec `root: default_locale`, la langue par défaut n’est pas accessible à la racine. Définissez `"public_prefix": ""` pour cette langue ou utilisez `root: redirect`. |
| `LOCALE_PREFIX_REQUIRED` | La stratégie `prefixed` exige un préfixe pour chaque langue. Définissez le champ `public_prefix` manquant. |
| `LOCALE_ROOT_REDIRECT_REQUIRED` | La stratégie `prefixed` requiert une redirection depuis la racine. Définissez `"root": "redirect"`. |
| `LOCALE_ROOT_REDIRECT_TARGET_INVALID` | Avec `root: redirect`, la langue par défaut a un préfixe vide. Attribuez-lui un préfixe. |
| `LOCALE_ROUTING_INVALID`, `LOCALE_ROUTING_STRATEGY_INVALID`, `LOCALE_ROOT_ROUTE_INVALID` | `locale_routing` n’est pas un objet ou contient une valeur inconnue. Consultez [Langues et traductions](/fr/reference/docara-json/#langues-et-traductions). |
| `LEGACY_LOCALE_REDIRECT_COLLISION` | Une page occupe une ancienne adresse sans préfixe qui devrait rediriger. Renommez-la ou désactivez `legacy_unprefixed_redirects`. |
| `LEGACY_UNPREFIXED_REDIRECTS_REQUIRE_PREFIXED_ROUTING` | `legacy_unprefixed_redirects: true` est défini sans `strategy: prefixed`. N’activez ces redirections qu’avec `prefixed`, ou retirez le champ. |
| `LOCALE_MISSING_PAGE_POLICY_INVALID` | La valeur de `locales.missing_page_policy` n’est ni `skip`, ni `error`, ni `redirect`, ni `source`. Utilisez l’une de ces valeurs. |
| `LOCALE_PAGE_MISSING` | Une langue n’a pas la page attendue et `missing_page_policy` vaut `error`. Créez la page au chemin indiqué dans le message ou utilisez `missing_page_policy: skip`. |
| `PAGE_OUTSIDE_LOCALE_CONTENT_ROOTS` | La page se trouve hors de tous les répertoires de langue. Déplacez-la dans le répertoire correspondant. |
| `PAGE_LOCALE_CONTENT_ROOT_MISMATCH` | La valeur de `locale` dans la configuration de la page ou de la section diffère de la langue du répertoire. Corrigez-la ou retirez-la. |
| `PORTABLE_LOCALE_CONTENT_EMPTY` | Le répertoire de langue ne contient aucune page Markdown. Ajoutez des pages ou retirez la langue de `locales`. |
| `LOCALE_CANONICAL_URL_MISMATCH` | L’adresse de la page ne correspond pas à sa langue, souvent à cause d’un autre réglage linguistique erroné. Vérifiez `public_prefix` et `content_root` pour chaque langue. |
| `LOCALE_REDIRECT_OUTPUT_DUPLICATE`, `LOCALE_REDIRECT_PUBLICATION_FAILED`, `LOCALE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | Échec de l’écriture des redirections entre langues, soit parce que deux redirections occupent la même destination sur disque, soit à cause d’une erreur d’écriture. Vérifiez que les routes des langues n’empiètent pas sur les pages, puis recompilez. |

## Libellés de l’interface dans lang.json

La [référence des libellés de lang.json](/fr/reference/lang-json/#tous-les-libellés-de-l-interface) énumère les chaînes et leurs valeurs par défaut.

| Code | Cause et correction |
| --- | --- |
| `MESSAGE_NOT_FOUND` | Une chaîne obligatoire manque dans le `lang.json` de la langue et de ses langues de repli. Son nom figure dans le message, par exemple `search.placeholder`. Ajoutez-la dans `lang.json` ou déclarez dans `fallbacks` une langue qui la fournit. |
| `MESSAGE_ID_INVALID`, `MESSAGE_PARAMETER_INVALID` | La demande interne d’une chaîne est incorrecte. Signalez l’erreur dans le dépôt de Docara. |
| `CONTENT_LANGUAGE_INVALID` | Le fichier `lang.json` contient du JSON incorrect ou ne contient pas d’objet. Corrigez sa syntaxe. |
| `CONTENT_LANGUAGE_SOURCE_INVALID` | Le fichier `lang.json` est un lien symbolique ou se trouve hors du répertoire de langue. Placez un fichier ordinaire à l’emplacement `content/<langue>/lang.json`. |
| `TARGET_LANG_NAMESPACE_FORBIDDEN` | Un groupe de `lang.json`, par exemple `pages`, est inconnu. Gardez uniquement les groupes répertoriés dans la [référence de lang.json](/fr/reference/lang-json/). |
| `TARGET_LANG_VALUE_INVALID` | Une chaîne est vide, dépasse 280 caractères, occupe plusieurs lignes ou contient du HTML. Fournissez un texte non vide sur une ligne, raccourcissez-le au besoin et retirez les balises. |
| `READER_PREFERENCES_COPY_MISSING` | Un réglage du panneau de lecture n’a pas de libellé. Ajoutez les chaînes du groupe `reader` à `lang.json` ou à une langue de repli. |

## Traductions

Ces codes proviennent des commandes `docara translations` ou de la compilation lorsque `translation_tracking` est activé.

| Code | Cause et correction |
| --- | --- |
| `TRANSLATION_TRACKING_DISABLED` | Le suivi des traductions est désactivé. Activez `translation_tracking.enabled` dans `docara.json`. |
| `TRANSLATION_CONFIG_INVALID` | Docara ne peut pas lire `docara.json` comme du JSON. Corrigez sa syntaxe. |
| `TRANSLATION_PROJECT_ROOT_INVALID` | La commande a été lancée hors du répertoire du projet ou ce répertoire est un lien. Lancez-la depuis le répertoire réel du site. |
| `TRANSLATION_KIND_INVALID` | La valeur de `--kind` est inconnue. Indiquez `--kind=page` ou `--kind=lang`. |
| `TRANSLATION_STATUS_FILTER_INVALID` | Le filtre contient un état inconnu. Utilisez un état affiché par `docara translations status`. |
| `TRANSLATION_TARGET_LOCALE_INVALID` | La langue cible est identique à la langue source. Indiquez une autre langue cible. |
| `TRANSLATION_SOURCE_LOCALE_CONFLICT` | `translation_tracking.source_locale` et `authoring_locale` désignent des langues différentes. Indiquez dans les deux champs la langue de rédaction des pages. |
| `TRANSLATION_REVIEW_INVALID` | Le niveau de relecture est inconnu. Utilisez `ai_verified` ou `human_reviewed`. |
| `TRANSLATION_ACCEPT_SELECTION_REQUIRED` | La commande ne précise aucune traduction à accepter. Indiquez des clés, un préfixe de clé ou un état. |
| `TRANSLATION_ACCEPT_SELECTION_EMPTY` | La sélection ne contient aucune traduction à vérifier ou à actualiser. Vérifiez la sélection, car les traductions sont peut-être déjà acceptées. |
| `TRANSLATION_ACCEPT_TARGET_INVALID` | La clé ne correspond à aucune traduction ou est ambiguë. Vérifiez-la dans le rapport de `docara translations status`. |
| `TRANSLATION_EXCLUSION_REASON_REQUIRED` | Une traduction est exclue sans justification. Indiquez la raison. |
| `TRANSLATION_LOCK_PATH_INVALID` | `translation_tracking.lock_file` ne désigne pas un nom de fichier à la racine du projet. Indiquez un nom comme `translations.lock.json`. |
| `TRANSLATION_LOCK_INVALID` | Le fichier des traductions acceptées est endommagé. Restaurez-le depuis le gestionnaire de versions. |
| `TRANSLATION_LOCK_SOURCE_LOCALE_MISMATCH` | La langue source des traductions acceptées diffère de celle de `docara.json`. Rétablissez la valeur précédente de `source_locale` ou acceptez de nouveau les traductions. |
| `TRANSLATION_LANG_INVALID`, `TRANSLATION_PAGE_SOURCE_INVALID` | Un fichier `lang.json` ou une page est illisible en UTF-8 ou se trouve hors du projet. Enregistrez le fichier en UTF-8 dans le répertoire de la langue. |
| `TRANSLATION_GENERATED_REGION_INVALID` | Les marqueurs d’une région générée sont imbriqués ou ne vont pas par paires. Placez chaque marqueur `<!-- docara:generated -->` et son correspondant `<!-- /docara:generated -->` sur une ligne distincte. |
| `TRANSLATION_PLAN_ID_INVALID`, `TRANSLATION_PLAN_INVALID`, `TRANSLATION_PLAN_HASH_MISMATCH` | L’identifiant du plan ne correspond pas à celui de `--dry-run` ou le plan a été modifié. Relancez `--dry-run` et appliquez l’identifiant obtenu. |
| `TRANSLATION_PLAN_STALE` | Les fichiers ont changé depuis `--dry-run`. Relancez `--dry-run`. |
| `TRANSLATION_PLAN_PATH_UNSAFE`, `TRANSLATION_PLAN_WRITE_FAILED`, `TRANSLATION_WRITE_FAILED` | Impossible d’écrire un fichier. Le répertoire est un lien ou les droits sont insuffisants. Vérifiez les droits du répertoire du projet et de `.docara/`. |
| `TRANSLATION_WRITE_COLLISION` | Le fichier de traduction existe déjà. Renommez-le ou supprimez-le. |
| `TRANSLATION_GATE_REPORT_INVALID` | Le mode `publish-current` est actif sans rapport de traduction. Activez `translation_tracking.enabled`. |
| `TRANSLATION_DUPLICATE_KEY_BLOCKS_PUBLICATION` | Plusieurs pages de la même langue partagent une `translation_key`. Donnez à chaque page sa propre clé. |

## Ajouter une langue avec locale add

Ces codes proviennent de `docara locale add`. En cas d’erreur, la commande laisse les fichiers dans leur état initial. Consultez [Site multilingue](/fr/authoring/multilingual-site/).

| Code | Cause et correction |
| --- | --- |
| `LOCALE_ACTION_INVALID` | Action inconnue. Utilisez `docara locale add <code>`. |
| `LOCALE_ADD_CODE_INVALID` | Le code fourni, par exemple `english` ou `en_US`, n’est pas une balise BCP 47 dont le code de langue comporte deux ou trois lettres. Utilisez par exemple `en`, `de`, `pt-BR` ou `zh-Hans`. |
| `LOCALE_ADD_EXISTS` | La langue existe déjà dans `locales`, éventuellement sous une autre casse (`EN` et `en`). Traduisez ses pages. Pour en faire la langue par défaut, modifiez `default_locale` manuellement. |
| `LOCALE_ADD_SITE_INVALID` | Le fichier `docara.json` échoue à la validation. Le message contient le code initial. Corrigez le fichier jusqu’à ce que `docara validate project` réussisse, puis relancez la commande. |
| `LOCALE_ADD_PORTAL_SINGLE_LOCALE` | Le site utilise le mode `portal`, qui publie une seule langue. Préparez un site distinct pour l’autre langue. |
| `LOCALE_ADD_CONTENT_LAYOUT_UNSUPPORTED` | Les pages de la langue par défaut se trouvent directement dans `content/`, sans répertoire de langue voisin duquel en créer un autre. Déplacez-les dans `content/<langue>/`, par exemple `content/fr/`, réglez `content_root` en conséquence et réessayez. |
| `LOCALE_ADD_CONTENT_ROOT_UNSAFE` | Un fichier ou un lien symbolique occupe l’emplacement du répertoire de langue ou de son `lang.json`. Retirez cette entrée ou remplacez-la par un répertoire ordinaire à l’emplacement prévu pour le répertoire, puis réessayez. |
| `LOCALE_ADD_DIRECTION_INVALID` | La valeur de `--direction` est inconnue. Utilisez `--direction=ltr` ou `--direction=rtl`. |
| `LOCALE_ADD_ROUTE_COLLISION` | Une page de la langue par défaut sans préfixe occupe une route commençant par le préfixe de la nouvelle langue, par exemple `/en/`. Renommez-la ou déplacez-la, puis réessayez. |
| `LOCALE_DEFAULT_HOME_MISSING` | Avec `--default`, la nouvelle langue doit avoir une page d’accueil publiée. Le fichier `content/<code>/index.md` est absent ou à l’état de brouillon. Traduisez d’abord l’accueil ou ajoutez la langue sans `--default`. |
| `LOCALE_DEFAULT_REDIRECTS_INVALID` | Le fichier de redirections ne contient pas une liste `docara.redirects.v1` lisible ou n’est pas un fichier ordinaire. Corrigez-le et réessayez. |
| `LOCALE_DEFAULT_REDIRECT_CONFLICT` | L’ancienne adresse redirige déjà vers une autre page. Retirez ou corrigez la redirection indiquée et réessayez. |
| `LOCALE_ADD_CHANGED_DURING_WRITE` | Un autre programme a modifié un fichier pendant l’écriture. Les modifications de la commande ont été annulées. Relancez-la. |
| `LOCALE_ADD_WRITE_FAILED` | Impossible d’écrire un fichier ou un répertoire, par exemple en raison des droits ou de l’absence du répertoire parent du fichier de redirections. Après l’annulation des modifications, vérifiez les droits et le chemin indiqué, puis réessayez. |
| `LOCALE_ADD_TRACKING_DISABLED` | Le suivi `translation_tracking` est désactivé. Cet avertissement indique que la nouvelle langue sera absente du rapport. Activez `translation_tracking.enabled`. |
| `LOCALE_ADD_PAGES_MISSING` | Avec `missing_page_policy: "error"`, il manquera des pages dans la nouvelle langue et la compilation s’arrêtera. Traduisez-les ou utilisez `"skip"` pendant la traduction. |

## Recherche

| Code | Cause et correction |
| --- | --- |
| `SEARCH_INDEX_LOCALE_EMPTY` | La recherche est activée, mais toutes les pages de cette langue sont exclues de l’index. Activez `search.indexed` sur au moins une page ou désactivez la recherche pour cette langue. |
| `SEARCH_DOCUMENT_OUTSIDE_BASE` | L’adresse de la page sort de `base_url`. Vérifiez `base_url` et le `slug` de la page. |
| `SEARCH_TEXT_INVALID_UTF8`, `SEARCH_TEXT_PARSE_FAILED` | Le texte ne peut pas être analysé pour la recherche. Enregistrez la page en UTF-8 et corrigez le balisage près de l’emplacement indiqué. |
| `SEARCH_RUNTIME_MISSING`, `SEARCH_RUNTIME_INVALID_UTF8` | Le fichier de recherche du paquet Docara est absent ou endommagé. Réinstallez les dépendances avec `composer install`. |
| `SEARCH_COMPONENT_CALL_INVALID` | Les données internes des composants utilisées par la recherche sont endommagées. Signalez l’erreur dans le dépôt de Docara. |

## Effets de fond

Déclarez le catalogue dans le champ `effects` de `docara.json` et choisissez l’effet avec le paramètre `effect` du bloc [hero](/fr/components/layout/hero/).

| Code | Cause et correction |
| --- | --- |
| `EFFECTS_INVALID` | `effects` n’est pas un objet. Utilisez `"effects": {"catalogue": "https://.../"}`. |
| `EFFECTS_CATALOGUE_INVALID` | L’adresse du catalogue n’utilise pas `https://`, ne se termine pas par `/` ou ne fixe pas un commit. Utilisez une adresse telle que `https://cdn.jsdelivr.net/gh/simai/ui-effects@<commit>/`. |
| `EFFECTS_CATALOGUE_REQUIRED` | Une page utilise un effet sans que `effects.catalogue` soit défini. Ajoutez ce champ à `docara.json`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | L’adresse de l’effet se trouve hors du catalogue déclaré dans `effects.catalogue`. Choisissez un effet dans ce catalogue. |
| `EFFECTS_INDEX_INVALID` | `effects.index` n’est pas un chemin relatif vers un fichier `.json`. Indiquez par exemple `catalogue/index.json`. |
| `EFFECTS_INDEX_SHA256_INVALID` | `effects.index_sha256` ne contient pas exactement 64 caractères hexadécimaux minuscules. Copiez l’intégralité de la somme SHA-256 du fichier. |
| `EFFECTS_BOOT_INVALID` | Le script de démarrage des effets a été modifié après compilation. Recompilez le site et conservez les fichiers générés tels quels. |

Les [erreurs du bloc hero](/fr/reference/errors/content/#hero) concernent les paramètres de l’effet dans le bloc lui-même.

## Page 404

Docara génère `404.html` à la racine du site sauf si `not_found.enabled` vaut `false`. Le texte provient soit du fichier `404.md` de la langue par défaut, soit des chaînes `error.not_found.*` de `lang.json`.

| Code | Cause et correction |
| --- | --- |
| `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` | Le profil de portail définit `not_found.enabled: true`, alors que le portail gère sa propre page 404. Retirez `not_found` de `docara.json`. |
| `PORTAL_FILE_COLLISION` | Le site publie un fichier réservé au portail (`404.html`, `robots.txt`, `sitemap.xml`, `CNAME` ou `.nojekyll`). Retirez-le du contenu du site. |

## Adresse du site et llms.txt

| Code | Cause et correction |
| --- | --- |
| `SITE_URL_INVALID` | `site_url` ne contient pas une adresse `http(s)://` complète, ou contient `?`, `#`, des identifiants de connexion ou `..`. Indiquez une adresse telle que `https://example.com/docs/`. |
| `SITE_URL_BASE_MISMATCH` | Le chemin de `site_url` diffère de `base_url`. Déduisez les deux valeurs de la même adresse de publication. |
| `DISCOVERY_FILE_COLLISION` | Le contenu publie déjà `sitemap.xml`, `robots.txt` ou `llms.txt`. Retirez le fichier en conflit ou supprimez `site_url`. |
| `DISCOVERY_AI_CRAWLERS_INVALID` | `discovery.ai_crawlers` doit valoir `allow` ou `deny`. Utilisez `allow` pour autoriser les robots à collecter des textes pour l’IA, ou `deny` pour leur refuser l’accès. |
| `DISCOVERY_LINK_INVALID` | Un chemin de `discovery.llms_links` est dangereux. Utilisez un chemin relatif à `base_url` sans `..`. |
| `DISCOVERY_URL_OUTSIDE_BASE` | Une adresse de `llms.txt` sort de `base_url`. Vérifiez `base_url`, `site_url` et les chemins des liens. |

## Thème et identité visuelle

| Code | Cause et correction |
| --- | --- |
| `THEME_INVALID` | `theme` n’est pas un objet contenant `color`. Utilisez par exemple `"theme": {"color": "#0a7d4f"}`. |
| `THEME_COLOR_INVALID` | La couleur doit être au format `#rgb` ou `#rrggbb`. Utilisez une valeur hexadécimale. Les noms de couleurs ne sont pas acceptés. |
| `THEME_CHOICES_INVALID` | `theme.choices` est vide, dépasse huit entrées ou contient un choix sans `id`, `color` ou `title`. L’`id` doit être unique, différent de `site`, et ne contenir que des lettres latines minuscules, des chiffres ou des traits d’union. Corrigez le choix, par exemple `{"id": "forest", "color": "#2e7d32", "title": "Forêt"}`. |
| `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` | `hue` sort de l’intervalle 0–360 ou `chroma` de 0–150. Indiquez un entier dans l’intervalle ou retirez le champ. |
| `THEME_FRAMEWORK_UNSUPPORTED` | La version fixée de SIMAI Framework ne sait pas générer de palette. Mettez à jour `simai-framework.lock.json` vers une version avec générateur de thème ou retirez `theme`. |
| `THEME_PALETTE_FAILED`, `THEME_PALETTE_RESULT_INVALID`, `THEME_PALETTE_RUNTIME_UNAVAILABLE` | Le générateur de palette n’a pas démarré ou a renvoyé un résultat inattendu. Vérifiez que Node.js est disponible pour la compilation et relancez-la. |
| `BRANDING_CREDIT_SITE_ONLY` | `branding.credit` figure dans `section.json` ou `<page>.page.json`. Déplacez-le dans `docara.json`. |
| `BRAND_ASSET_NOT_FOUND` | Le fichier du logo, de l’icône ou de l’image de partage est absent. Vérifiez le chemin depuis la racine du projet. |
| `BRAND_ASSET_PATH_INVALID`, `BRAND_ASSET_SYMLINK_FORBIDDEN` | Le chemin est dangereux ou passe par un lien. Placez le fichier dans le projet et fournissez un chemin relatif. |
| `BRAND_ASSET_TYPE_FORBIDDEN` | Le format de fichier n’est pas pris en charge. Utilisez SVG, PNG, JPEG, WebP ou ICO. |
| `BRAND_SHARE_IMAGE_TYPE_FORBIDDEN` | L’image de partage doit être au format PNG, JPEG ou WebP. Enregistrez-la dans l’un de ces formats. |
| `BRAND_ASSET_TOO_LARGE` | Le fichier dépasse 2 Mo. Réduisez sa taille. |
| `BRAND_DARK_LOGO_REQUIRES_LOGO` | `logo_dark` est défini sans `logo`. Ajoutez le logo principal dans `logo`. |
| `BRAND_ASSET_READ_FAILED`, `BRAND_ASSET_PUBLICATION_FAILED` | La lecture ou la copie du fichier vers le répertoire de compilation a échoué. Vérifiez les droits du fichier et l’espace disque. |

## Menu d’en-tête et panneau de lecture

| Code | Cause et correction |
| --- | --- |
| `DECLARATIVE_HEADER_NAVIGATION_ITEMS_REQUIRED` | `header_navigation.enabled: true` est défini sans `items`. Ajoutez les liens à `items` ou désactivez le menu. |
| `DECLARATIVE_HEADER_NAVIGATION_LIMIT_EXCEEDED` | Le menu contient plus de huit liens. Gardez-en huit au maximum. |
| `DECLARATIVE_HEADER_NAVIGATION_INVALID` | Un lien est mal formé ou un `id` se répète. Vérifiez `id`, `label` et `href` pour chaque lien. |
| `READER_PREFERENCES_FIELD_UNKNOWN`, `READER_PREFERENCES_FIELD_INVALID` | Une préférence de lecture est inconnue. Utilisez `appearance.theme`, `appearance.font_size` ou `appearance.content_width`. |
| `READER_PREFERENCES_FIELD_DUPLICATE`, `READER_PREFERENCES_GROUP_DUPLICATE` | Une préférence ou un groupe est déclaré deux fois. Supprimez le doublon. |
| `READER_PREFERENCES_FIELD_GROUP_MISMATCH` | La préférence se trouve dans le mauvais groupe. Déplacez-la dans le groupe `appearance`. |
| `READER_PREFERENCES_FIELD_HIDDEN_CONFLICT` | Une préférence figure à la fois dans un groupe et dans `hidden_fields`. Gardez-la à un seul endroit. |
| `READER_PREFERENCES_GROUP_INVALID`, `READER_PREFERENCES_HIDDEN_FIELDS_INVALID`, `READER_PREFERENCES_VIEW_INVALID` | Un groupe, la liste des préférences masquées ou `view` est mal formé. Comparez `reader_preferences` à la [référence de navigation, lecture et recherche](/fr/reference/docara-json/#navigation-lecture-et-recherche). |
| `READER_PREFERENCES_AUTHORED_VALUE_INVALID` | La valeur par défaut d’une préférence ne figure pas parmi ses valeurs admises. Choisissez une valeur acceptée pour cette préférence. |

## Compilation pour un portail

Consultez [Compiler pour un portail](/fr/build/portal/).

| Code | Cause et correction |
| --- | --- |
| `PORTAL_INVALID` | `portal` n’est pas un objet. Fournissez un objet contenant `product` et `home_url`. |
| `PORTAL_PRODUCT_INVALID` | `portal.product` est mal formé. Commencez par une lettre et utilisez uniquement des lettres latines minuscules, des chiffres et des traits d’union. |
| `PORTAL_HOME_URL_INVALID`, `PORTAL_HOME_INVALID` | `home_url` ne commence pas par `https://` ou comporte des paramètres (`?`) ou un fragment (`#`). Indiquez une adresse telle que `https://simai.io/en/`. |
| `PORTAL_HOME_LABEL_INVALID` | `home_label` est vide ou dépasse 80 caractères. Fournissez un libellé de 1 à 80 caractères. |
| `PORTAL_SITE_URL_REQUIRED` | `site_url` est absent. Indiquez l’adresse complète du site sur le portail. |
| `PORTAL_SINGLE_LOCALE_REQUIRED` | Plusieurs langues sont configurées pour une compilation de portail. Compilez chaque langue séparément. |
| `PORTAL_UNPREFIXED_ROUTING_REQUIRED` | `locale_routing.strategy` doit valoir `default_unprefixed`, car le chemin du portail inclut déjà la langue. Corrigez cette valeur. |
| `PORTAL_PROFILE_MISSING`, `PORTAL_SITE_MISSING` | La commande `docara portal-artifact` s’exécute sans `portal` ou sans `docara.json`. Lancez-la dans le répertoire du site configuré avec `portal`. |
| `PORTAL_BUILD_MISSING`, `PORTAL_INDEX_MISSING` | Le répertoire généré est absent ou ne contient pas de fichier `index.html`. Exécutez d’abord `docara build`. |
| `PORTAL_BUILD_LINK`, `PORTAL_BUILD_UNREADABLE`, `PORTAL_PATH_TOO_LONG` | La compilation contient un lien, un fichier illisible ou un chemin trop long. Raccourcissez les chemins concernés et recompilez. |
| `PORTAL_PAGE_INVALID`, `PORTAL_FRAMEWORK_PAIR_MISSING` | Une page générée ne correspond pas au résultat attendu pour ce portail. Recompilez et conservez les fichiers générés sans modification. |
| `PORTAL_OUTPUT_INVALID`, `PORTAL_RELEASE_INVALID`, `PORTAL_DOCARA_VERSION_MISSING` | La création de l’archive a échoué ou l’installation de Docara est endommagée. Vérifiez le répertoire de destination de l’archive et réinstallez Docara. |
