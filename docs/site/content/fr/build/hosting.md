---
description: Héberger build_production avec nginx, Apache, GitHub Pages, Netlify ou S3. Seule la machine de compilation a besoin de PHP, Composer et Node.js.
tags: [déploiement, hébergement, deploy]
---

# Héberger le site

La commande `build production` génère un ensemble de fichiers statiques. Tout hébergement statique peut servir le répertoire `build_production/` tel quel, que vous utilisiez nginx, Apache, GitHub Pages, Netlify ou un stockage compatible S3 accessible sur le Web. Seule la machine qui compile le site a besoin de PHP, de Composer et de Node.js.

## Avant le transfert

Compilez le site, puis vérifiez le répertoire que vous allez transférer.

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

La commande `verify-static` vérifie le répertoire statique sans exécuter le code PHP du projet. Elle contrôle les pages répertoriées dans le manifeste et les fichiers HTML sur disque, les liens locaux et leurs `#fragment`, l’unicité des attributs HTML `id`, les ressources, l’index de recherche, les plans de page résolus, les pages de redirection, le catalogue des composants, la projection de SIMAI Framework et les reçus de compilation. Si le code de sortie est différent de zéro, corrigez les erreurs avant de transférer le répertoire. Consultez [Vérifier le site statique](/fr/build/verify/).

Transférez tout le contenu de `build_production/`, sans le modifier. Les reçus de compilation se trouvent à côté, dans `build_production.docara/`. Conservez-les sur la machine de compilation, car les visiteurs n’en ont pas besoin. Pour consulter le site en local, utilisez `serve production --no-build`. Une ouverture via `file://` empêche les routes lisibles, `base_url`, la recherche et le chargement des ressources de fonctionner correctement.

## Routes

Chaque page correspond à un répertoire contenant un fichier `index.html`. Par exemple, la route `/guides/install/` correspond au fichier `guides/install/index.html`. Lorsqu’une requête vise un répertoire, l’hébergeur doit servir son fichier `index.html`. La plupart des hébergements statiques le font par défaut.

Configuration nginx

```nginx
server {
    root /var/www/docs/current;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }
}
```

Configuration Apache, dans `.htaccess` ou dans la configuration de l’hôte virtuel

```apache
DirectoryIndex index.html
```

## Héberger le site dans un sous-répertoire

Si le site doit être accessible à une adresse telle que `https://example.com/docs/`, définissez `base_url` dans `docara.json` avant la compilation.

```json
{
  "base_url": "/docs/"
}
```

Docara applique ce préfixe aux liens, aux ressources et à la recherche. La commande `verify-static` en tient compte lors de la vérification du répertoire. Le préfixe s’applique aussi aux adresses écrites depuis la racine du site, qu’il s’agisse d’un lien Markdown comme `[Démarrage rapide](/fr/start/quick-start/)`, du champ `href` d’une entrée de `header_navigation`, d’un aperçu interne, d’une image comme `![Schéma](/fr/guide/scheme.png)`, d’un attribut `srcset` ou du `poster` d’une vidéo. Le même contenu peut donc être compilé pour la racine d’un domaine ou pour un sous-répertoire.

Transférez le contenu de `build_production/` dans le répertoire que le serveur expose à l’adresse `/docs/`. Les liens sont déjà prêts après la compilation. Sur GitHub Pages, l’adresse d’un site de projet prend généralement la forme `https://<owner>.github.io/<repository>/`. Dans ce cas, utilisez `"/<repository>/"` pour `base_url`.

## Redirections

Pour chaque entrée de `redirects.json`, Docara génère une page HTML à l’ancienne adresse. Par exemple, `old/route/index.html` contient un lien canonique, une directive `noindex`, une redirection par balise meta refresh et un lien visible vers la nouvelle page. Ces pages fonctionnent sans règle de redirection sur le serveur. Si votre hébergeur prend en charge les redirections HTTP 301, vous pouvez également les configurer. Les pages statiques de redirection restent dans le répertoire. Consultez [Redirections](/fr/authoring/redirects/) pour le format du fichier.

## Rediriger la racine du site

À la racine du site (`/` sous `base_url`), Docara génère une page qui redirige vers la langue par défaut, par exemple `/fr/`. Cette page contient une URL canonique absolue et la directive `noindex`, que les moteurs de recherche peuvent interpréter. Une redirection HTTP 301 est plus fiable, car le robot reçoit immédiatement la nouvelle adresse. Si votre hébergeur le permet, ajoutez une règle pour la langue par défaut de votre site.

- **nginx**

  ```nginx
  location = / {
      return 301 /fr/;
  }
  ```

- **Apache** (fichier `.htaccess` à la racine du site)

  ```apache
  RedirectMatch 301 ^/$ /fr/
  ```

- **Netlify et Cloudflare Pages** (fichier `_redirects` à la racine du répertoire généré)

  ```text
  /  /fr/  301
  ```

La page de redirection reste disponible pour les hébergements sans règles serveur et pour la prévisualisation locale.

## Copies des pages au format texte

Lorsque `site_url` est défini, Docara crée une copie texte de chaque page pour les assistants IA. Le fichier `index.md` se trouve à côté du fichier `index.html`. Configurez le serveur pour qu’il serve ces fichiers comme du texte et que le navigateur puisse les afficher directement. nginx n’associe pas de type à l’extension `.md` par défaut. Ajoutez cette déclaration.

```nginx
types {
    text/markdown md;
}
```

Pour en savoir plus sur ces copies et sur les fichiers destinés aux assistants IA, consultez [SEO et GEO](/fr/settings/seo-and-geo/).

## Page 404

Docara écrit le fichier `404.html` à la racine du site, sous `base_url`. Cette page « Page introuvable » reprend l’en-tête, la navigation, la recherche et le thème du site. Elle présente un titre, une courte explication, un lien vers l’accueil et un lien qui ouvre la recherche. Sans JavaScript, ce dernier mène à l’accueil. Le texte utilise la langue par défaut du site (`default_locale`). Docara fournit les versions anglaise et russe.

Le serveur affiche cette page pour toute adresse inexistante, même à plusieurs niveaux de profondeur, par exemple `/fr/a/b/c/`. Les liens, les feuilles de style, les scripts et l’index de recherche de cette page utilisent des chemins qui partent de la racine du site et tiennent compte de `base_url`. La page fonctionne ainsi à n’importe quelle profondeur.

La balise `<meta name="robots" content="noindex">` indique aux moteurs de recherche de ne pas indexer cette page. Elle est également absente de la navigation, de la recherche, de `sitemap.xml`, de `llms.txt` et de `_docara/page-metadata.json`.

### Configurer l’hébergement

Pour une adresse inexistante, le serveur doit renvoyer le contenu de `404.html` tout en conservant le code de réponse HTTP 404.

- **nginx**

  ```nginx
  server {
      root /var/www/docs/current;
      index index.html;
      error_page 404 /404.html;

      location / {
          try_files $uri $uri/ =404;
      }
  }
  ```

- **Apache** (dans `.htaccess` ou dans la configuration de l’hôte virtuel)

  ```apache
  ErrorDocument 404 /404.html
  ```

- **GitHub Pages** sert automatiquement le fichier `404.html` placé à la racine du site. Netlify fonctionne de la même manière.
- **Stockage compatible S3**. Définissez `404.html` comme document d’erreur dans les paramètres du site statique.

Pour un site dans un sous-répertoire, ajoutez le préfixe `base_url` au chemin. Par exemple, indiquez `/docs/404.html` dans nginx ou Apache.

### Personnaliser le texte

Les libellés de la page correspondent aux clés `error.not_found.*` dans le fichier `lang.json` de la langue par défaut.

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "error": {
    "not_found": {
      "title": "Page introuvable",
      "message": "La page a peut-être été déplacée. Consultez l’accueil ou lancez une recherche.",
      "home": "Retour à l’accueil",
      "search": "Rechercher dans la documentation"
    }
  }
}
```

Pour remplacer tout le contenu, créez un fichier `404.md` à la racine du contenu de la langue par défaut, par exemple `content/fr/404.md` pour un site en français. Cette page Markdown peut contenir des métadonnées en tête de fichier et des composants. Docara la publie à l’adresse `404.html` au lieu de `/fr/404/`, lui attribue `noindex`, l’exclut de la navigation et de la recherche, puis désactive le fil d’Ariane, le sommaire et les liens « Précédent » et « Suivant ».

Ajoutez vous-même les liens vers l’accueil et la recherche. Comme sur la page intégrée, un lien vers `#docara-search` ouvre la recherche. Si JavaScript est désactivé ou si la recherche est absente du site, il mène à l’accueil. Consultez [Ouvrir la recherche avec un lien](/fr/settings/search/#ouvrir-la-recherche-avec-un-lien).

```markdown
# Page introuvable

Vérifiez l’adresse, consultez la [page d’accueil](/fr/) ou
[ouvrez la recherche](#docara-search).
```

Écrivez les liens depuis la racine du site (`/fr/start/`) pour que Docara y ajoute `base_url`. Lors de la compilation, Docara convertit également les liens et images relatifs en chemins depuis la racine en prenant `/fr/404/` comme adresse de la page.

### Désactiver la page 404

```json
{
  "not_found": {
    "enabled": false
  }
}
```

Dans cette configuration, la compilation fonctionne comme avant l’ajout de la page 404. Aucun fichier `404.html` n’est généré. Si le fichier `404.md` existe, il est publié comme une page ordinaire à l’adresse `/fr/404/`.

### Sites multilingues et portails

Un site possède une seule page `404.html`, rédigée dans sa langue par défaut, car le serveur renvoie le même fichier pour toutes les adresses inexistantes. Docara ne crée pas de page `/en/404.html` distincte pour une autre langue. Un fichier comme `content/en/404.md` reste une page ordinaire à l’adresse `/en/404/` et ne figure pas dans `sitemap.xml`.

La compilation pour un portail ne crée pas de fichier `404.html`, car ce fichier appartient au portail. Si vous définissez `"not_found": {"enabled": true}` pour ce type de compilation, Docara s’arrête avec l’erreur `PORTAL_NOT_FOUND_PAGE_FORBIDDEN`. Consultez [Compiler pour un portail](/fr/build/portal/).

## Mise en cache

Les ressources communes sont publiées une seule fois dans `<base_url>_docara/`. Si le chemin d’un fichier contient son empreinte SHA-256 ou sa révision, il change dès que le fichier est modifié. Vous pouvez donc conserver ces fichiers longtemps en cache.

- `_docara/docara-shell.<sha256>.css` pour les styles de la structure commune, en moyenne 4 à 6 fichiers par page
- `_docara/brand/<sha256>.*`
- `_docara/vendor/simai-framework/runtime/<revision>/**`

Pour ces fichiers, utilisez `Cache-Control: public, max-age=31536000, immutable`. Pour les pages HTML et les fichiers de `_docara/` dont le chemin ne contient pas d’empreinte, comme `_docara/search-index.json` et `_docara/search.js`, omettez `immutable` et utilisez `ETag` ou `Last-Modified` pour la revalidation. Les pages chargent certaines ressources avec un paramètre de version (`?docara_v=…`, `?sf_v=…`). Si vous utilisez un CDN, incluez la chaîne de requête dans sa clé de cache.

```nginx
location ~ ^/_docara/(docara-shell\.[0-9a-f]{64}\.css$|brand/[0-9a-f]{64}\.|vendor/simai-framework/runtime/) {
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

Pour un site hébergé dans un sous-répertoire, ajoutez le préfixe `base_url` au début de l’expression.

## Fichiers nécessaires aux exemples

Un exemple affiché avec `preview=sandbox` s’exécute dans un cadre isolé sans adresse propre. Le navigateur le traite comme un site d’une autre origine. Pour y charger les polices et la liste des noms d’icônes de SIMAI Framework, le serveur doit autoriser leur lecture depuis toute origine avec l’en-tête `Access-Control-Allow-Origin: *`. Sans cet en-tête, les icônes et la police Inter ne s’affichent pas dans l’exemple, et le sélecteur d’icônes reste vide.

```nginx
location ~ ^/_docara/vendor/simai-framework/runtime/.+\.(woff2|otf)$|^/_docara/vendor/simai-framework/runtime/.+/core/contracts/icon-names\.v1\.json$ {
    add_header Access-Control-Allow-Origin "*";
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

Seuls ces fichiers nécessitent cet en-tête. GitHub Pages l’ajoute automatiquement à tous les fichiers.

## Particularités des hébergeurs

- **GitHub Pages.** Pour publier avec GitHub Actions et `actions/upload-pages-artifact`, envoyez le répertoire `build_production/` comme artefact. Pour publier depuis une branche, ajoutez un fichier vide `.nojekyll` à sa racine. Sinon, Jekyll ignore le répertoire `_docara/`, car son nom commence par un trait de soulignement.
- **Netlify et services similaires.** Indiquez `build_production` comme répertoire de publication. Pour compiler sur le service lui-même, son environnement doit disposer de PHP 8.2 ou ultérieur, de Composer et de Node.js 20 ou ultérieur. Une solution plus simple consiste à compiler et à vérifier le site dans votre environnement d’intégration continue, puis à transférer le répertoire obtenu.
- **Stockage compatible S3.** Activez l’hébergement de site statique et définissez `index.html` comme document d’index pour que les adresses de répertoires ouvrent les pages correspondantes. Si un CDN sert le contenu du stockage, vérifiez qu’il renvoie aussi `index.html` pour les routes imbriquées.

## Après le transfert

Ouvrez la racine du site et une page imbriquée. Vérifiez les styles, la recherche, un lien avec un `#fragment` et une page de redirection. Testez aussi une adresse inexistante à plusieurs niveaux de profondeur. Le serveur doit répondre avec le code HTTP 404 et afficher la page `404.html` avec ses styles et sa recherche. La procédure utilisant un répertoire intermédiaire et une empreinte de contrôle, ainsi que le retour à la version précédente, sont décrits dans [Publication et retour en arrière](/fr/build/publish/).
