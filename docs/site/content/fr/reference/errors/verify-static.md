---
description: "Interpréter les marqueurs de verify-static pour corriger les liens, les ancres, les identifiants, la recherche, les langues, les redirections et les fichiers générés."
---

# Marqueurs de vérification du site statique

La commande `docara verify-static` vérifie le site compilé et produit un rapport JSON. Chaque problème correspond à une entrée de la liste `broken`.

```json
{"page": "fr/start/index.html", "reference": "../guide/#setup", "target": "@missing-fragment:setup"}
```

- `page` désigne la page concernée, ou `@build` si le problème touche toute la compilation.
- `reference` contient le lien trouvé dans la page ou un marqueur de vérification commençant par `@`.
- `target` indique la destination du lien, le marqueur ou une explication.

Une entrée sans marqueur `@` signale un lien rompu. Aucun fichier n’existe à l’adresse `target`. Corrigez le lien dans la source Markdown et recompilez. Consultez [Vérifier le site statique](/fr/build/verify/).

La plupart des marqueurs ci-dessous signalent que le répertoire de sortie a été modifié après `docara build` ou produit avec une autre version de Docara. Recompilez alors le site avec la même version et conservez les fichiers de `build_*` tels que Docara les génère.

## Liens et ancres

Ces erreurs se corrigent généralement dans le Markdown.

| Marqueur | Cause et correction |
| --- | --- |
| `@missing-fragment` | Le lien contient une ancre `#...` absente de la page. Son nom suit les deux-points du marqueur. Relevez l’attribut `id` du titre dans le HTML généré et corrigez le lien. Modifier le texte du titre peut changer l’ancre. |
| `@duplicate-html-id` | Deux éléments portent le même `id`, souvent parce que deux titres sont identiques. Renommez l’un des titres. |
| `@unsafe-fragment-encoding` | L’ancre contient une séquence `%XX` incorrecte ou n’est pas en UTF-8. Écrivez-la en texte clair ou corrigez son encodage. |
| `@unsafe-percent-encoding` | Le chemin du lien contient une séquence `%XX` incorrecte. Corrigez le chemin. |
| `@unsafe-decoded-path-segment` | Une fois décodé, un segment du chemin contient `/`, `\` ou `..`. Utilisez un chemin ordinaire sans séparateurs encodés. |
| `@outside-root` | Un lien relatif remonte au-dessus de la racine avec `../`. Indiquez un chemin depuis la racine, par exemple `/section/page/`. |
| `@outside-deployment-base` | Un lien commençant par `/` sort de `base_url`. Vérifiez `base_url` ou choisissez un chemin dans le site. |
| `@html-fragment-inventory` | Docara n’a pas pu analyser le HTML pour inventorier les `id`. Recompilez le site et signalez l’erreur si elle persiste. |
| `@unreadable` | Un fichier HTML de la compilation est illisible. Vérifiez ses droits de lecture et recompilez. |

## Contenu du répertoire généré

| Marqueur | Cause et correction |
| --- | --- |
| `@unsafe-artifact-entry` | La compilation contient un lien symbolique, un lien physique ou un fichier spécial. Retirez ces entrées des ressources de `assets/` et du contenu, puis recompilez. |
| `@build-receipts-in-output` | Le répertoire publié contient le répertoire interne `.docara/`, qui doit se trouver à côté de la compilation. Recompilez et laissez `.docara/` hors du répertoire publié. |
| `@html-base-element` | La page contient une balise `<base>`. Supprimez-la. Docara construit ses liens sans cette balise. |
| `@page-build-identity` | Les informations de la page, par exemple sa langue ou sa version de documentation, diffèrent du plan de compilation. Recompilez tout le site. |
| `@resolved-page-plans` | Le plan des pages compilées est absent ou endommagé. Recompilez tout le site. |
| `@standalone-examples` | Les fichiers des exemples isolés diffèrent de la description de la compilation. Recompilez tout le site. |
| `@discovery-files` | Le contenu de `sitemap.xml`, `robots.txt` ou `llms.txt` diffère du résultat attendu, ou un lien de `llms.txt` pointe vers un fichier absent. Recompilez le site. Si un script génère les fichiers référencés par `discovery.llms_links`, exécutez-le avant la vérification. |

## Recherche, langues et redirections

| Marqueur | Cause et correction |
| --- | --- |
| `@search-artifacts-missing` | La recherche est activée, mais ses fichiers sont absents de `_docara/`. Recompilez le site. |
| `@search-artifacts-unexpected` | La recherche est désactivée, mais ses fichiers ou les liens qui y mènent sont encore présents. Recompilez dans un répertoire vide. |
| `@search-index-contract` | L’index de recherche ne correspond pas aux pages générées. Recompilez tout le site. |
| `@locale-route-contract` | Les redirections entre langues ne correspondent pas à `locale_routing`. Recompilez tout le site. |
| `@redirect-contract` | Les pages de redirection ne correspondent pas à `redirects.json`. Recompilez tout le site. |

## SIMAI Framework et catalogue des composants

| Marqueur | Cause et correction |
| --- | --- |
| `@framework-asset-projection`, `@framework-shell-asset`, `@vendor-asset-selection` | Les fichiers de SIMAI Framework sous `_docara/` diffèrent de ceux fixés dans `simai-framework.lock.json`. Recompilez le site. Conservez les fichiers générés de `_docara/` sans modification. |
| `@framework-shell-stylesheet`, `@site-theme-stylesheet` | Les styles de la structure ou du thème ont été modifiés après compilation. Recompilez le site. |
| `@framework-preload-order`, `@framework-preload-contract` | L’ordre de préchargement des fichiers de SIMAI Framework diffère de celui attendu pour la page. Recompilez le site. |
| `@component-catalog-contract`, `@component-index-contract`, `@public-registry-schema-projections` | Le catalogue des composants ou la référence des schémas ne correspond pas au paquet Docara. Recompilez avec la version de Docara installée dans le projet. |

## Code d’erreur à la place d’un marqueur

| Code | Cause et correction |
| --- | --- |
| `PREVIEW_BUILD_PURPOSE_FORBIDDEN` | La vérification a reçu un répertoire d’aperçu. Exécutez `docara build production` et vérifiez `build_production`. |
