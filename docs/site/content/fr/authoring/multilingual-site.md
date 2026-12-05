---
description: "Configurez un site multilingue avec des étiquettes BCP 47, des adresses par langue, le sens d’écriture, le suivi des traductions et les textes d’interface."
tags: [i18n, l10n, traduction, traductions, localisation, multilingue, langue, langues]
---

# Site multilingue

Docara accepte un nombre quelconque de variantes linguistiques identifiées par des étiquettes BCP 47, comme `ar`, `zh-Hans`, `fr-CA` ou `sr-Latn-RS`. Chaque variante dispose de sa propre arborescence Markdown, d’un préfixe d’URL, d’un sens d’écriture et d’une liste explicite de langues de repli pour les textes d’interface. Une seule commande compile toutes les variantes déclarées.

Dans cet exemple, la langue principale du site est l’anglais, publié sous `/en/`. Les textes sont rédigés en russe (`/ru/`), puis traduits en anglais et en arabe (`/ar/`). La racine `/` redirige toujours vers la langue principale.

## 1. Reproduire la structure du contenu

```text
content/
  en/
    index.md
    guide/
      install.md
  ru/
    index.md
    guide/
      install.md
  ar/
    index.md
    guide/
      install.md
```

Page minimale en anglais dans `content/en/index.md` :

```markdown
# Documentation

Start with the installation guide.
```

Créez les pages des autres langues avec les mêmes chemins relatifs. Les chemins communs, comme `index.md` et `guide/install.md`, associent les pages pour `hreflang` et le sélecteur de langue. Docara ne crée pas de traduction pour une page manquante.

Chaque langue a besoin de son propre fichier `content/<language>/lang.json` pour les textes d’interface, par exemple « Rechercher », « Aller au contenu » ou « Copier ». Sans lui, la compilation s’arrête avec `MESSAGE_NOT_FOUND`. Pour l’anglais et le russe, copiez les fichiers fournis avec le paquet :

```bash
cp vendor/simai/docara/stubs/minimal/en/content/en/lang.json content/en/lang.json
cp vendor/simai/docara/stubs/minimal/ru/content/ru/lang.json content/ru/lang.json
```

Pour une autre langue, traduisez l’un de ces fichiers. Si vous déclarez une langue de repli, le fichier peut rester incomplet. Docara y cherche les chaînes obligatoires manquantes et utilise ses textes intégrés pour les autres (voir l’étape 2).

## 2. Déclarer les langues

Remplacez le contenu de `docara.json` par ce registre complet :

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "content_root": "content/en",
  "default_locale": "en",
  "documentation_version": "current",
  "base_url": "/",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russe",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "translations.lock.json"
  },
  "branding": {
    "title": "Acme",
    "label": "Docs",
    "mode": "text",
    "size": "medium"
  },
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Chaque langue de `fallbacks` doit figurer dans le même registre. Le fichier arabe `content/ar/lang.json` peut rester incomplet : les libellés obligatoires absents seront lus dans le fichier anglais `content/en/lang.json`. Ce mécanisme ne traduit pas le contenu Markdown. Pour une écriture de droite à gauche, indiquez explicitement `"direction": "rtl"`.

Chaque langue peut avoir son propre menu supérieur. Par exemple, `content/ar/section.json` contient les libellés en arabe :

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "start", "label": "البدء السريع", "href": "/ar/start/quick-start/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Le fichier `content/en/section.json` propose d’autres entrées :

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "docs", "label": "Documentation", "href": "/en/"},
      {"id": "components", "label": "Components", "href": "/en/components/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Docara permet aux deux menus de comporter un nombre différent d’entrées. Les libellés se traduisent séparément.

## 3. Tenir les traductions à jour

Le suivi `translation_tracking` conserve les adresses, les langues de repli et la politique `missing_page_policy`. Il compare les fichiers Markdown et `lang.json` à ceux de la langue source (`source_locale`, ici le russe) et produit un rapport sans interrompre la compilation :

```bash
php vendor/bin/docara translations status
php vendor/bin/docara translations status --locale=en
php vendor/bin/docara translations status --status=stale --json
```

Les pages de même chemin relatif sont associées automatiquement. Si les chemins diffèrent, donnez aux deux pages la même `translation_key`. Docara ne rapproche pas les pages d’après leur titre. Les exclusions délibérées sont enregistrées dans `translations.lock.json` et doivent être motivées.

La traduction doit conserver les niveaux de titre, les blocs `:::` et leurs paramètres, les liens, les tableaux, les listes et les blocs de code. Un écart de structure donne l’état `structure_mismatch`. La traduction peut modifier :

- Le texte des titres, libellés, paragraphes et liens.
- La langue et le fragment d’un lien interne. Les liens `/fr/start/quick-start/#modifier-une-page` et `/en/start/quick-start/#change-a-page` sont considérés identiques, tout comme `#modifier-une-page` et `#change-a-page`.
- Le chemin d’un lien externe sur le même site. Les adresses `https://semver.org/lang/ru/` et `https://semver.org/` comptent comme un seul lien : vous pouvez renvoyer vers la version du site dans la langue du lecteur.
- Dans les paramètres d’un bloc `:::`, les textes destinés au lecteur (`label`, `title`, `alt`, `caption`, `text`), la taille du fichier (`file_size`), l’onglet sélectionné (`default`) et la langue des chemins dans `src` et `href`. Ainsi, `/ru/demo/` et `/en/demo/` sont équivalents, tout comme `inputs.json` et `inputs.en.json`.
- Le contenu des blocs de code, y compris les commentaires et les textes d’exemple. Seuls le nombre et le langage des blocs sont comparés.

Après relecture, créez un plan identifié par son empreinte, puis appliquez-le en indiquant exactement cette empreinte :

```bash
php vendor/bin/docara translations accept \
  --locale=en --key=guide/install.md --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

Un même plan peut valider plusieurs traductions relues. Répétez `--key`, sélectionnez une section par le préfixe de ses clés ou reprenez la sélection d’un rapport filtré :

```bash
# Deux clés
php vendor/bin/docara translations accept --locale=en \
  --key=guide/install.md --key=guide/update.md --review=human_reviewed --dry-run --json
# Toute la section guide/
php vendor/bin/docara translations accept --locale=en --prefix=guide/ --dry-run --json
# Tous les éléments de translations status --locale=en --status=unverified
php vendor/bin/docara translations accept --locale=en --status=unverified --dry-run --json
# Chaînes de lang.json
php vendor/bin/docara translations accept --locale=en --kind=lang --status=stale --dry-run --json
```

Le plan de traitement par lots place dans `accepted` uniquement les éléments sélectionnés à l’état `unverified` ou `stale`. Les autres (`orphan`, `missing`, `structure_mismatch`, etc.) gardent leur état et figurent dans `skipped`. Le plan est lié aux empreintes de tous les fichiers lus et s’applique avec la même commande `--apply=<plan-sha256>`. Une exclusion par `--exclude-reason` porte sur une seule clé.

Si un fichier Markdown, `lang.json`, la configuration ou le fichier de verrouillage change entre les deux commandes, l’application du plan s’arrête. La mention `ai_verified` indique qu’une IA a vérifié à la fois la structure technique et le sens de la traduction. La mention `human_reviewed` suit une relecture éditoriale indépendante. Le générateur ne fait appel à aucune IA, n’accède pas au réseau et laisse les originaux intacts.

### Parties générées automatiquement

Votre script peut produire des parties d’une page, par exemple le numéro de version ou une référence au code. À chaque version, ces passages changent même si le texte reste identique. Pour éviter de marquer la traduction comme périmée, encadrez le passage généré de ces deux marqueurs, chacun sur sa propre ligne :

```markdown
<!-- docara:generated -->
Version actuelle : 2.4.1
<!-- /docara:generated -->
```

Le contenu entre les marqueurs est ignoré lors de la vérification de l’actualité et de la structure de la traduction. Votre script doit le générer dans chaque langue. Docara ne le crée ni ne le traduit. Les marqueurs restent invisibles sur le site.

## Mode strict publish-current

En mode `report`, la compilation publie les traductions telles quelles. Pour éviter qu’un lecteur consulte une traduction périmée ou en attente de vérification, activez le mode strict :

```json
{
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "publish-current",
    "lock_file": "translations.lock.json"
  }
}
```

Les règles suivantes s’appliquent à chaque page de la langue cible :

| État de la traduction | Contenu publié à cette adresse |
|---|---|
| `current`, `excluded` | La traduction telle quelle |
| `stale`, `unverified`, `structure_mismatch` | La page originale et un avis dans la langue cible |
| `orphan` | Aucun contenu : la page n’a pas d’original |
| `missing` | La règle `locales.missing_page_policy` s’applique comme auparavant |
| `duplicate_key` | La compilation s’arrête, car elle ne peut pas déterminer quelle page publier |

L’URL d’une traduction peut déjà figurer dans des liens, des favoris et le sélecteur de langue. Afficher l’original conserve cette adresse et fournit une information plus fiable qu’une traduction périmée. Une page absente (`missing`) reste soumise à `missing_page_policy`.

Lorsque le texte original est affiché, la page :

- Utilise le menu, le thème et l’interface de la langue cible (`lang="en"` dans l’exemple) et reprend le contenu et le titre de l’original.
- Indique la langue source du texte. L’élément `<article>` et les entrées du sommaire portent l’attribut `lang` de l’original, ainsi que `dir` si le sens d’écriture diffère. Un lecteur d’écran prononce ainsi le contenu dans sa langue et conserve la langue cible pour l’avis et l’interface.
- Commence par un avis comportant un lien vers l’original (voir le texte ci-dessous).
- Contient `<meta name="robots" content="noindex">` et un lien `canonical` vers l’original. Elle est exclue de `hreflang` côté traduction comme côté original, de la recherche du site et de `sitemap.xml`.

En anglais, l’avis par défaut est « This page is being translated; the original is shown ({source}). ». Le russe dispose de son propre avis. Vous pouvez personnaliser le texte dans `content/<locale>/lang.json` avec la clé `language.fallback_notice`. Docara remplace `{source}` par un lien vers la page originale :

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "language": {
    "fallback_notice": "Cette page est en cours de traduction. Vous consultez l’original en russe ({source})."
  }
}
```

Si une chaîne d’interface de `lang.json` a l’état `stale`, `unverified` ou `structure_mismatch`, la chaîne de la langue source est affichée. Les règles de la langue continuent de s’appliquer aux chaînes absentes.

La compilation indique les éléments retenus :

```text
Translations held back (mode publish-current): 2 page(s) show the source text, 1 page(s) withheld, 1 string(s) show the source text.
- source_fallback  stale        guide/install.md [en] content/en/guide/install.md
- source_fallback  unverified   components.md [en] content/en/components.md
- withheld         orphan       legacy.md [en] content/en/legacy.md
- source_string    lang:search.placeholder [en]
```

La même liste est conservée dans `build_<environment>.docara/translation-publication.json`. Le mode `report` continue de fonctionner comme auparavant.

## 4. Compiler et vérifier toutes les langues

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Vérifiez la redirection depuis `/`, puis les adresses `/ru/`, `/en/` et `/ar/`. Sur les pages associées, vérifiez le sélecteur de langue (bouton avec une icône), le menu de la langue et `hreflang`. L’élément HTML racine de la page arabe doit porter `lang="ar"` et `dir="rtl"`. La recherche conserve la langue de chaque entrée et distingue les chemins identiques dans différentes langues.

## Traduction manquante

Avec `missing_page_policy: "skip"`, si `content/ar/guide/install.md` est absent, la page d’installation en arabe n’est pas générée et le sélecteur ne propose pas d’adresse inexistante. Pour exiger la même structure dans toutes les langues, choisissez `"error"`. La compilation s’arrête alors en indiquant le chemin attendu. Évitez de copier le Markdown russe pour remplacer discrètement une page absente : si l’adresse doit exister avant la traduction, choisissez `"redirect"` ou `"source"` (voir ci-dessous). Lorsqu’un libellé d’interface provient de `fallbacks`, le rapport précise la langue de repli et compte toujours la traduction locale comme manquante.

## Langue de rédaction, état de la langue et redirection

Ces paramètres suivent la norme de localisation commune de SIMAI : les pages sont rédigées dans une seule langue et traduites d’abord en anglais, et un lecteur ne voit jamais de texte dans une autre langue à l’adresse de sa propre langue.

```json
{
  "default_locale": "ru",
  "authoring_locale": "ru",
  "locales": {
    "missing_page_policy": "redirect",
    "ru": {"label": "Русский", "direction": "ltr", "content_root": "content/ru", "public_prefix": "ru"},
    "en": {"label": "English", "direction": "ltr", "content_root": "content/en", "public_prefix": "en"},
    "it": {"label": "Italiano", "direction": "ltr", "content_root": "content/it", "public_prefix": "it"},
    "de": {"label": "Deutsch", "direction": "ltr", "content_root": "content/de", "public_prefix": "de", "state": "in_progress"}
  }
}
```

- `authoring_locale` est la langue dans laquelle les pages sont rédigées. Elle peut différer de `default_locale` : la langue principale pourra plus tard passer à l’anglais sans toucher à la source. Lorsqu’une langue n’a pas sa propre liste `fallbacks`, Docara construit la chaîne lui-même : d’abord l’anglais, puis la langue de rédaction. Dans l’exemple, l’italien a la chaîne `it → en → ru` et l’anglais `en → ru`. Si `translation_tracking` est activé, son `source_locale` doit correspondre à `authoring_locale`.
- `state` d’une langue : `published` (par défaut) signifie que la langue est visible par tous ; avec `in_progress`, ses pages ne sont générées que dans l’aperçu (`docara preview`) et sont absentes d’une compilation ordinaire ; avec `planned`, la langue n’est pas générée du tout. Une langue non publiée n’apparaît ni dans le sélecteur de langue, ni dans `hreflang`, ni dans le plan du site. La langue principale doit toujours être publiée.
- `missing_page_policy: "redirect"` : si une page manque dans une langue publiée, son adresse mène à la même page dans la première langue de la chaîne qui la possède. Dans l’exemple, `/it/guide/install/` mène à `/en/guide/install/` et, en l’absence de page anglaise, à `/ru/guide/install/`. Si la page n’existe dans aucune langue, l’adresse n’existe pas et le serveur répond avec la page 404.
- `missing_page_policy: "source"` : l’adresse d’une page manquante ne redirige pas ; elle affiche sur place la même page provenant de la première langue de la chaîne qui la possède (même choix qu’avec `"redirect"`). Le menu, l’en-tête et l’interface restent dans la langue de l’adresse (`<html lang="it">`), le texte de l’article est marqué avec la langue de l’original (`<article lang="en">`) et un avis dans la langue de l’adresse, avec un lien vers l’original, s’affiche en premier : la chaîne `language.fallback_notice` de `lang.json`, la même qu’en [mode publish-current](#mode-strict-publish-current). La page reçoit `<meta name="robots" content="noindex">` et `<link rel="canonical">` vers l’original, et elle est exclue de `sitemap.xml`, de `hreflang` et de la recherche du site. Les fichiers et images de la langue source sont publiés sous le préfixe de la langue de l’adresse afin que les liens relatifs de l’article fonctionnent. Dans le reçu de compilation `resolved-page-plans.json`, une telle page porte `translation_fallback` avec l’état `missing`, la langue source et le chemin du fichier source.
- Les adresses d’une langue pas encore publiée mènent à la langue principale : dans l’exemple, `/de/guide/install/` mène à `/ru/guide/install/`.

Docara génère un site statique : une redirection est donc une petite page HTML avec `<meta http-equiv="refresh">`, `noindex` et un lien canonique vers la page cible. Son texte est rédigé dans la langue de l’adresse. Cela fonctionne sur n’importe quel hébergement statique ; une réponse 302 n’est possible que si le serveur lui-même est configuré pour cela. Les redirections n’apparaissent ni dans le plan du site ni dans `hreflang`, et la compilation enregistre la liste de toutes les redirections dans `locale-routes.json`, à côté de ses autres rapports. La racine du site `/` mène de la même manière à la langue principale lorsque `locale_routing.root: "redirect"` est défini.

## Fonctionnement des langues

### Répartition des données

- `docara.json`, `section.json`, les fichiers `*.page.json` et le catalogue de composants contiennent la structure, les identifiants, les paramètres et les liens.
- Les fichiers Markdown contiennent le contenu à traduire pour chaque langue.
- `content/<locale>/lang.json` contient uniquement les textes récurrents de l’interface. Le texte des pages et les paramètres des composants restent dans leurs fichiers respectifs.
- PHP, JavaScript et les modèles utilisent des identifiants de messages sémantiques, sans tester de valeurs particulières comme `ru` ou `en`.

Vous pouvez ainsi ajouter une langue sans introduire de branche conditionnelle dans le générateur ni dupliquer du code PHP.

### Registre des langues et adresses

```json
{
  "default_locale": "en",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russe",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    },
    "fr-CA": {
      "label": "Français (Canada)",
      "direction": "ltr",
      "content_root": "content/fr-CA",
      "public_prefix": "fr-ca",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  }
}
```

La clé de chaque langue est une étiquette BCP 47 canonique. `public_prefix` définit uniquement le préfixe de l’URL et peut différer de l’étiquette. Les chemins `content_root` des différentes langues ne doivent pas se chevaucher. Le registre `locales`, `default_locale` et `locale_routing` se configurent exclusivement dans `docara.json`.

L’option `locale_routing.strategy: "prefixed"` active des adresses symétriques. Toutes les langues, y compris la principale, exigent un préfixe : l’anglais est publié sous `/en/` et le russe sous `/ru/`. Avec `root: "redirect"`, Docara génère à la racine `/` une page statique qui redirige vers `default_locale`. La détection de la langue du navigateur est désactivée pour qu’une même adresse corresponde toujours à la même langue. Avec `legacy_unprefixed_redirects: true`, la compilation génère une redirection pour chaque ancienne adresse sans préfixe et les consigne dans `build_<environment>.docara/locale-routes.json`. Les redirections propres au projet se configurent séparément dans [`redirects.json`](/fr/authoring/redirects/).

Les projets existants peuvent conserver leurs adresses. Le mode `strategy: "default_unprefixed"` garde vide le préfixe de la langue principale et la publie à la racine, comme les versions précédentes de Docara. Le modèle initial `minimal` l’utilise également. Les deux modes sont soumis à la même vérification, mais leurs règles ne peuvent pas coexister dans une configuration.

Avec `locales.missing_page_policy: "skip"`, seules les pages présentes sont publiées. La valeur `"error"` exige les mêmes adresses pour toutes les langues. S’il en manque une, la compilation s’arrête avec `LOCALE_PAGE_MISSING` et le chemin attendu. La valeur `"redirect"` envoie l’adresse d’une page manquante vers une langue de repli, et `"source"` affiche à cette adresse la page de la langue de repli avec un avis, `noindex` et un lien canonique vers l’original (voir [plus haut](#langue-de-rédaction-état-de-la-langue-et-redirection)). Les autres modes ne reprennent aucun texte de page d’une autre langue.

### Textes d’interface et langues de repli

Les textes communs de l’interface sont enregistrés pour chaque langue dans `content/<locale>/lang.json`. Docara fournit des libellés par défaut pour copier du code ou en ajuster les lignes, choisir un format d’aperçu adaptatif, régler la taille du texte ou la largeur de page, afficher le titre « Paramètres » et le bouton « Réinitialiser les paramètres », activer le mode lecture, masquer le sommaire ou mettre en pause l’animation de fond de l’en-tête (`effects.pause`, `effects.play`). Les valeurs intégrées existent en anglais et en russe. Elles sont choisies d’après le premier sous-code de langue : `ru` et `ru-RU` reçoivent les textes russes. Les langues sans jeu intégré reçoivent les textes anglais.

Les clés de `lang.json` priment sur les valeurs intégrées. Le projet peut personnaliser tous les libellés. Les textes principaux de l’en-tête, de la recherche, de la navigation et du panneau de paramètres sont obligatoires. Si le fichier de la langue est absent, la compilation s’arrête. Il peut cependant être incomplet : Docara cherche les chaînes obligatoires manquantes dans la liste explicite de `fallbacks` et utilise le texte intégré si la chaîne en possède un. Docara ne déduit pas la langue de repli de son nom et ne remplace pas les pages Markdown par ce mécanisme. La [référence des textes d’interface de lang.json](/fr/reference/lang-json/) répertorie les clés.

### Résultat de la compilation

Chaque langue dispose de sa propre arborescence d’adresses, des attributs `lang` et `dir`, de sa navigation et d’un catalogue de composants localisé. Les pages associées comportent `hreflang` et un sélecteur de langue. Chaque page de contenu déclare sa propre URL canonique. Le lien `hreflang="x-default"` pointe vers la redirection stable à la racine. Pour une écriture de droite à gauche, indiquez explicitement `"direction": "rtl"`. Docara ajoute `dir="rtl"` à l’élément HTML racine sans déduire le sens d’écriture d’une liste de langues connues.

Si une page n’a pas d’équivalent dans une autre arborescence, le sélecteur ne crée pas de traduction. Seules les pages partageant le même chemin relatif ou la même `translation_key` sont associées.

### États de traduction

Le suivi `translation_tracking` produit un rapport distinct et conserve les règles de repli, les adresses et `missing_page_policy`. Les états sont `current`, `stale`, `missing`, `unverified`, `orphan`, `duplicate_key`, `structure_mismatch` et `excluded`. Le mode par défaut `report` se limite à les signaler. Le mode `publish-current` est décrit [plus haut](#mode-strict-publish-current).

Pour chaque traduction, le rapport indique aussi les marques de la norme SIMAI : `translation_status` vaut `machine` (aucune personne n’a relu la traduction), `reviewed` (relue et acceptée avec `--review=human_reviewed`) ou `outdated` (la source a changé après l’acceptation), et `translated_at` est le jour où le texte de la traduction a été accepté sous sa forme actuelle. L’empreinte de la source est conservée dans `source_sha256`.

Le rapport texte commence par une ligne par langue :

```text
ru       source 100%
en       100%  outdated 3
it        42%  missing 12  (in_progress)
```

`translations status --check` convient à l’intégration continue : la commande se termine en erreur s’il existe une clé en double, une page sans source ou une chaîne d’interface sans traduction anglaise. Les traductions manquantes, obsolètes et superflues figurent dans le rapport, mais n’arrêtent pas une publication.

## Ajouter une langue

Une seule commande suffit pour ajouter une langue :

```bash
php vendor/bin/docara locale add en --dry-run
php vendor/bin/docara locale add en
```

L’option `--dry-run` affiche les changements sans écrire de fichiers. Sans cette option, la commande :

1. Enregistre la langue dans `locales` de `docara.json`. Le libellé est le nom dans la langue elle-même (`English`, `Deutsch`), le sens d’écriture est celui habituel (`rtl` pour l’arabe, l’hébreu et le persan) et le préfixe est le code en minuscules (`fr-ca` pour `fr-CA`). Vous pouvez préciser le libellé et le sens d’écriture : `--label="Français (Canada)" --direction=ltr`.
2. Crée le dossier `content/<code>/` à côté de celui de la langue par défaut et y ajoute `lang.json`. Pour l’anglais et le russe, elle utilise le fichier fourni avec Docara. Pour les autres langues, elle crée un fichier vide et ajoute la langue source à `fallbacks`. Pendant la traduction des libellés, l’interface utilise ceux de cette langue.
3. Si le dossier ne contient encore aucune page, y copie la page d’accueil de la langue source avec `draft: true`. La compilation exige au moins une page par langue. Le brouillon reste hors publication tant que vous n’avez pas traduit la page et retiré `draft: true`.
4. Active `translation_tracking` et crée `translations.lock.json`. Si le suivi n’était pas configuré, l’ancienne langue par défaut devient la langue source. Le rapport `translations status --locale=<code>` indique aussitôt quelles pages restent à traduire.

La commande ne copie pas les autres pages. Créez leurs traductions aux mêmes chemins relatifs. Tant qu’elles manquent, `missing_page_policy` s’applique. Si le dossier contient déjà des traductions, la commande les conserve et se limite à enregistrer la langue.

### Choisir la nouvelle langue par défaut

L’option `--default` définit aussi cette langue comme langue par défaut (`default_locale`) :

```bash
php vendor/bin/docara locale add en --default
```

La langue par défaut doit avoir une page d’accueil publiée. Traduisez d’abord au moins `content/en/index.md`, sinon la commande s’arrête avec `LOCALE_DEFAULT_HOME_MISSING`. Ensuite, la commande :

- Attribue un préfixe à chaque langue (`strategy: "prefixed"`, `root: "redirect"`). La racine `/` redirige vers `/en/` et l’ancienne langue par défaut est publiée sous son préfixe, par exemple `/ru/`.
- Inscrit dans `redirects.json` une redirection pour chaque page publiée de l’ancienne langue par défaut qui avait une adresse sans préfixe : `guide/install` → `ru/guide/install`. Les anciens liens et favoris continuent de mener à la même page dans la même langue. Si `legacy_unprefixed_redirects` générait ces redirections, la commande les enregistre dans le fichier et désactive l’option pour éviter qu’elles ne pointent vers une autre langue après le changement.
- Met à jour les redirections qui pointaient vers des pages sans préfixe de l’ancienne langue par défaut pour mener directement à leurs nouvelles adresses, sans redirection intermédiaire.
- Conserve la langue source des traductions : les textes sont toujours rédigés dans cette langue. Seule change la langue que voit le lecteur en premier.

Si le site utilisait déjà les préfixes et que `legacy_unprefixed_redirects` était désactivé, les adresses des pages et `redirects.json` restent inchangés.

La commande n’écrit rien si le code n’est pas une étiquette BCP 47 avec un sous-code de langue de deux ou trois lettres, si la langue figure déjà dans `locales`, si `docara.json` échoue à la validation ou si le site est compilé pour un portail. Les fichiers sont écrits ensemble. En cas d’échec d’écriture, les fichiers modifiés sont restaurés. Voir les [erreurs de configuration du site](/fr/reference/errors/site/).

Pour ajouter une langue manuellement :

1. Ajoutez la langue à `locales`.
2. Créez son `content_root` et son arborescence Markdown avec les mêmes chemins relatifs.
3. Créez `content/<locale>/lang.json` avec les textes communs de l’interface.
4. Indiquez les `fallbacks` explicitement si le fichier est incomplet.
5. Exécutez `build` et `verify-static`.

## Voir aussi

- [Textes d’interface de lang.json](/fr/reference/lang-json/) : toutes les clés du fichier.
- [Redirections](/fr/authoring/redirects/)
- [Menus et sections](/fr/authoring/navigation/) : le menu supérieur de chaque langue.
