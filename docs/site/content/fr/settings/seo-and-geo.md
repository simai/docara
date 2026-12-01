---
description: Facilitez la découverte de votre site Docara par les moteurs de recherche et les assistants d’IA. Réglez ses métadonnées et vérifiez-les avant publication.
tags: [seo, geo, recherche, ia, llms, sitemap, robots, json-ld, partage, share_image]
---

# SEO et GEO

Le référencement naturel (SEO) permet aux lecteurs de trouver le site dans un moteur de recherche. L’optimisation pour les moteurs génératifs (GEO) aide ChatGPT, Claude, Perplexity, Alisa et d’autres assistants ou moteurs utilisant l’IA à comprendre et à citer la documentation. Il suffit de définir l’adresse publique [`site_url`](/fr/settings/site-address/#adresse-publique-site-url) pour que Docara produise la plupart de ces éléments.

## Ce que génère Docara

Lorsque `site_url` est défini, la compilation fournit :

- Un **plan du site**, `sitemap.xml`, avec toutes les pages indexables, leurs traductions et leurs dates de modification (`lastmod`).
- Un **`robots.txt`** qui autorise l’exploration et indique où trouver le plan du site.
- Une **adresse canonique** et des liens vers les traductions (`hreflang`) pour chaque page.
- Une **description** pour les résultats de recherche et les aperçus de liens.
- Une **carte de partage pour les réseaux sociaux et les messageries**, avec titre, description et image au format Open Graph et Twitter Card.
- Des **données structurées** schema.org en JSON-LD qui décrivent le site, l’article avec sa langue et sa date de modification, et le fil d’Ariane.
- Des **fichiers pour les assistants d’IA** :
  - `llms.txt`, index du site suivant la convention de [llmstxt.org](https://llmstxt.org/).
  - `llms-full.txt`, qui réunit le texte de toutes les pages de la langue principale.
  - Une copie texte de chaque page : `index.md` à côté de `index.html`, signalée dans le HTML par `<link rel="alternate" type="text/markdown">`.
- Une **redirection de la racine** vers la langue principale, avec adresse canonique absolue et `noindex`.

Une compilation locale ordinaire sans `site_url` ne produit pas ces fichiers ni ces balises.

## Réglages à prévoir

1. **`site_url`** dans `docara.json` : l’adresse publique. Vous pouvez la fournir lors de la publication en intégration continue, comme indiqué dans [Adresse du site](/fr/settings/site-address/).
2. **Description de chaque page** : renseignez `description` dans les métadonnées Markdown. Résumez en une phrase de 160 caractères au plus ce que le lecteur y trouvera. Sans ce champ, Docara reprend le premier paragraphe. Une description rédigée pour les résultats de recherche sera souvent plus précise.
3. **Image de partage** : `branding.share_image` est facultatif. Par défaut, Docara crée une image par langue avec le nom du site, sa description et son adresse. Pour utiliser votre image, fournissez un PNG ou un JPEG de 1200 × 630. WebP est aussi accepté, mais certaines messageries et plateformes ne l’affichent pas. `false` supprime l’image. Vous pouvez la redéfinir par section ou par page dans `section.json` ou `<page>.page.json`. Chaque langue disposant de son propre répertoire, les images peuvent être localisées.
4. **Description du site pour les assistants d’IA** : `discovery.description`. Présentez le produit en une ou deux phrases. Sans ce champ, `llms.txt` reprend la description de la page d’accueil.
5. **Accès des robots de collecte pour l’IA** : `discovery.ai_crawlers`.

   | Valeur | Effet |
   |---|---|
   | `allow` (par défaut) | Les robots peuvent explorer le site et les assistants peuvent le citer. |
   | `deny` | `robots.txt` interdit l’exploration à GPTBot, ClaudeBot, Google-Extended, PerplexityBot, CCBot et d’autres collecteurs de texte pour l’IA. Les moteurs de recherche classiques conservent leur accès. |

```json
{
  "site_url": "https://docs.example.com/",
  "discovery": {
    "description": "Documentation du produit Example : installation, configuration et API.",
    "ai_crawlers": "allow"
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

## Rédiger des pages que les assistants peuvent exploiter

Un assistant lit la page par fragments et cite des paragraphes précis. Pour faciliter cette lecture :

- Utilisez **un seul titre de premier niveau** et des intertitres explicites qui permettent de repérer une réponse.
- **Donnez la réponse dès la première phrase de la section**, puis développez les détails.
- **Gardez les mêmes termes dans tout le site.** Définissez chaque nouveau terme à sa première occurrence et ajoutez-le au glossaire.
- Donnez des **commandes et des exemples de code complets** avec le langage du bloc pour qu’ils puissent être copiés tels quels.
- Utilisez des **liens descriptifs vers les pages connexes**. Annoncez la destination dans le texte du lien plutôt que d’écrire « ici ».

Le [rapport de qualité](/fr/authoring/documentation-quality/) contrôle les descriptions et leur longueur, les titres, les phrases longues et la terminologie.

## Racine du site

Docara produit à la racine (`https://docs.example.com/`) une page qui redirige vers la langue principale. Les moteurs savent la lire, mais une redirection HTTP 301 est plus fiable. Configurez-la si votre hébergeur le permet. Des exemples figurent dans [Héberger le site](/fr/build/hosting/#redirection-depuis-la-racine-du-site).

## Dates de modification

Chaque page prend la date du dernier commit Git ayant modifié son fichier source. Cette date figure dans `sitemap.xml` (`lastmod`), les données structurées (`dateModified`) et `_docara/page-metadata.json`.

L’environnement de CI doit avoir accès à l’historique Git. Dans GitHub Actions, indiquez `fetch-depth: 0` à l’étape `actions/checkout`. Sinon, toutes les pages auront la date du dernier commit. Si les sources ne sont pas dans Git, la compilation aboutit sans dates.

## Vérifications avant publication

1. Compilez avec `site_url` et exécutez `verify-static`. Vérifiez `sitemap.xml`, `robots.txt`, `llms.txt` et les liens qu’ils contiennent.
2. Exécutez `docara qa report` et corrigez les descriptions signalées comme vides ou trop longues.
3. Ouvrez `llms.txt` et `llms-full.txt` dans un navigateur. Leur contenu permet-il de comprendre le sujet du site sans autre contexte ?
4. Testez l’aperçu du lien dans une messagerie ou dans le [validateur de cartes](https://www.opengraph.xyz/). Vérifiez les données structurées avec le [test des résultats enrichis](https://search.google.com/test/rich-results).
5. Envoyez `sitemap.xml` à Yandex Webmaster et Google Search Console.

## Voir aussi

- [Adresse du site et moteurs de recherche](/fr/settings/site-address/) : contenu de `sitemap.xml`, `robots.txt` et `llms.txt`.
- [Identité visuelle et thème](/fr/settings/branding-and-theme/) : logo et image de partage.
- [Champs de docara.json](/fr/reference/docara-json/#adresse-et-publication)
