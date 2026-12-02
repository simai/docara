---
description: Définissez le chemin de base avec base_url et l’adresse publique avec site_url pour générer le plan du site, les URL canoniques et les cartes de partage.
tags: [site_url, base_url, sitemap, robots, llms, seo, adresse]
---

# Adresse du site et moteurs de recherche

## Chemin de base : base_url

`base_url` est le chemin sous lequel le serveur publie le site. Indiquez `"/"` à la racine du domaine, ou par exemple `"/docs/"` pour un sous-répertoire. Définissez ce chemin avant de compiler pour la production. Docara l’ajoute aux liens internes et aux adresses des ressources. `verify-static` vérifie que les liens restent sous ce chemin.

## Adresse publique : site_url

`site_url` est l’adresse publique absolue, formée de l’origine et de `base_url`. Si son chemin diffère de `base_url`, la compilation s’arrête avec `SITE_URL_BASE_MISMATCH`.

```json
{
  "base_url": "/docara/",
  "site_url": "https://simai.github.io/docara/",
  "discovery": {
    "description": "Documentation de Docara.",
    "llms_links": [
      {"title": "Manifeste pour l’IA", "path": "ai.json", "description": "Index de documentation lisible par machine"}
    ]
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

Lorsque `site_url` est défini, Docara effectue également les opérations suivantes :

- Il génère `sitemap.xml`, `robots.txt`, `llms.txt` et `llms-full.txt` à la racine du site, sous `base_url`.
- Il crée une copie texte `index.md` à côté de chaque page indexable.
- Il rend absolus les liens `canonical` et `hreflang` des pages ainsi que l’adresse canonique des redirections.
- Il ajoute les données structurées schema.org en JSON-LD : `WebSite`, `TechArticle` (ou `WebPage` pour l’accueil de chaque langue) avec `inLanguage`, `dateModified` et l’image, ainsi que `BreadcrumbList` sur les pages dotées d’un fil d’Ariane.
- Il renseigne les champs Open Graph et Twitter Card : `og:title`, `og:description`, `og:url`, `og:type` (`website` pour l’accueil d’une langue, `article` ailleurs), `og:locale`, `og:locale:alternate` pour les traductions, `og:site_name`, `twitter:card`, `og:image` et `twitter:image`.

**`sitemap.xml`** répertorie chaque page publiée et indexable avec son adresse absolue et `lastmod`, la date du dernier commit Git ayant modifié sa source. Sans Git, cette date est omise. Les liens `xhtml:link hreflang` indiquent toutes les traductions disponibles. Sont exclus les brouillons (`draft: true`), les pages marquées `noindex: true`, les redirections, `404.html`, les autres pages d’erreur dont la route se termine par un code 4xx ou 5xx (comme `404/`) et, en mode `publish-current`, les pages qui affichent l’original à la place de la traduction.

**`robots.txt`** autorise l’exploration et indique l’emplacement de `sitemap.xml`. Avec `discovery.ai_crawlers: "deny"`, il bloque aussi les robots de collecte pour l’IA tels que GPTBot, ClaudeBot, Google-Extended, PerplexityBot et CCBot. Les moteurs de recherche classiques conservent leur accès. Les robots consultent `robots.txt` à la racine du domaine. Pour un site publié sous un préfixe, comme un projet GitHub Pages, la racine doit donc servir le même fichier ou indiquer l’adresse du plan du site.

**`llms.txt`** suit la convention de [llmstxt.org](https://llmstxt.org/). Il commence par le nom du site et sa description (`discovery.description` ou, à défaut, celle de l’accueil dans la langue principale). Il répertorie ensuite les sections de premier niveau du menu dans cette langue avec leurs liens et descriptions, les accueils des autres langues et les fichiers lisibles par machine : liens de `discovery.llms_links`, `sitemap.xml` et `_docara/page-metadata.json`. Les chemins de `llms_links` partent de `base_url`. Un fichier tel que `ai.json` peut être produit par un autre script après la compilation, mais il doit exister lors de `verify-static`.

**`llms-full.txt`** rassemble le texte de toutes les pages indexables de la langue principale. Chaque page y commence par son titre, sa description et son adresse. Les liens internes sont absolus. Le fichier **`index.md`** voisin de chaque page contient sa copie individuelle, signalée dans le HTML par `<link rel="alternate" type="text/markdown">`. Seules les pages rédigées en Markdown sont copiées, sans leurs métadonnées initiales ni leurs blocs `:::preserved`. Consultez [SEO et GEO](/fr/settings/seo-and-geo/) pour comprendre l’usage de ces copies et rédiger des pages exploitables par les assistants.

`branding.share_image` définit l’image de partage : un PNG ou JPEG du projet (certaines plateformes ne prennent pas en charge WebP), `"auto"` ou `false`. Avec `"auto"`, la valeur par défaut, Docara génère une image de 1200 × 630 par langue avec le nom du site, la description de l’accueil (`discovery.description` pour la langue principale) et l’adresse. Cette génération nécessite GD et FreeType pour PHP. Les alphabets latin, cyrillique et grec sont pris en charge ; les autres écritures ne figurent pas sur l’image. Utilisez `false` pour omettre l’image. Chaque section ou page peut remplacer ce réglage dans `section.json` ou `*.page.json`. Sans `site_url`, aucune image de partage n’est publiée.

Sans `site_url`, Docara ne génère ni ces fichiers ni ces balises. Si le contenu publie déjà `robots.txt`, `sitemap.xml`, `llms.txt` ou `llms-full.txt` à la racine, l’ajout de `site_url` provoque `DISCOVERY_FILE_COLLISION`.

Avec `site_url`, `verify-static` contrôle la présence et la validité de trois fichiers. `sitemap.xml` doit être un `urlset` valide contenant exactement les pages générées et indexables sous `site_url`. Les liens `hreflang` doivent mener à des pages dans la langue indiquée. `robots.txt` doit correspondre au résultat attendu et tous les liens de `llms.txt` doivent aboutir à des fichiers de la compilation sous `site_url`.

Pour publier un site sous une route de portail, ajoutez `portal` à côté de `site_url`. Docara génère alors uniquement `llms.txt` et laisse au portail la gestion de `sitemap.xml` et de `robots.txt`. Consultez [Compiler pour un portail](/fr/build/portal/).

En intégration continue, vous pouvez définir `site_url` à la même étape que `base_url`. Sur GitHub Pages, `actions/configure-pages` fournit ces deux valeurs :

```bash
jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
  '.base_url = $base | .site_url = $site' docara.json > docara.json.pages
mv docara.json.pages docara.json
```

Ici, `BASE_PATH` correspond à `steps.pages.outputs.base_path` et `SITE_URL` à `steps.pages.outputs.base_url`. C’est ainsi qu’est compilé <https://simai.github.io/docara/>.

## Titre de l’onglet

Le `<title>` suit le format « Titre de la page — Nom du site ». Si les deux coïncident, généralement à l’accueil, le nom apparaît une seule fois : `<title>Docara</title>`.

## Voir aussi

- [Héberger le site](/fr/build/hosting/) : `base_url` selon la plateforme.
- [Compiler pour un portail](/fr/build/portal/)
- [Champs d’adresse et de publication de docara.json](/fr/reference/docara-json/#adresses-et-publication)
