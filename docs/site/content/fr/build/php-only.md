---
description: Découvrez comment générer un site statique, traiter les pages, charger les styles et les scripts et reproduire le résultat.
tags: [génération, build, site-statique, reproductibilité, cache]
---

# Générer le site

La génération nécessite PHP 8.2 ou ultérieur, Composer et Node.js 20 ou ultérieur. PHP lit les fichiers Markdown et la configuration, Node.js exécute le moteur Composition Recipe et Docara écrit les pages HTML. Le paquet Docara contient déjà la version de SIMAI Framework fixée par le verrouillage.

```bash
php vendor/bin/docara build local
php vendor/bin/docara build production
```

Si `node` est absent du `PATH`, indiquez son emplacement avec `DOCARA_NODE_BINARY=/path/to/node`. Vous pouvez générer le site sans installer ses dépendances npm.

Le premier argument désigne l’environnement. Sa valeur par défaut est `local`. Docara écrit le résultat dans le répertoire `build_<environment>`, directement sous la racine du site.

L’outil de génération ne peut vider qu’un répertoire sûr nommé `build` ou `build_*`. S’il rencontre un lien symbolique, un chemin qui sort de la racine ou un chevauchement avec les fichiers d’entrée, il s’arrête avant d’effacer le résultat précédent.

Pour héberger le site, un serveur web capable de servir du HTML, du CSS et du JavaScript suffit. PHP, Composer et Node.js ne sont nécessaires que pour la génération. Un site ordinaire ne nécessite aucun code PHP propre au projet.

## Traiter les pages générées

Le champ `page_transforms` énumère les commandes à exécuter sur le site généré avant que Docara en mesure les performances. Vous pouvez par exemple appliquer la coloration syntaxique pendant la génération. Chaque commande s’exécute depuis la racine du projet, reçoit le répertoire du site en dernier argument et modifie les pages sur place.

```json
{
  "page_transforms": [
    {"command": ["node", "scripts/highlight-code.mjs"]}
  ]
}
```

Docara exécute les commandes dans l’ordre, après avoir écrit les pages et avant de produire le rapport de performances et le relevé de génération. Ainsi, `verify-static` vérifie les pages dans l’état où elles seront publiées. Si une commande renvoie un code de sortie non nul, la génération s’arrête avec `PORTABLE_PAGE_TRANSFORM_FAILED`. Si vous modifiez ensuite une page à la main, elle échouera toujours à la vérification.

## Contenu du répertoire généré

Le répertoire généré contient les pages HTML, les ressources du contenu et les fichiers nécessaires au fonctionnement de SIMAI Framework. À côté de ce répertoire, Docara enregistre les relevés qui décrivent la génération. Ces relevés restent hors du site publié.

```text
build_production/                  à publier en entier
  index.html
  404.html                         page servie pour les adresses introuvables
  section/page/index.html
  _docara/search-index.json
  _docara/search.js
  _docara/docara-shell.<sha256>.css   styles partagés du premier affichage, plusieurs fichiers par page
  _docara/framework/
  _docara/vendor/simai-framework/runtime/<revision>/
  old/route/index.html
build_production.docara/           relevés de génération, à conserver hors publication
  resolved-page-plans.json
  redirects.json
  locale-routes.json
  performance.json
  examples.json
  …
```

Vous pouvez copier `build_production/` tel quel sur votre hébergement. Il ne contient aucun fichier de suivi de la génération. Les commandes `verify-static`, `build --page` (régénération d’une page), `preview` et `inspect` lisent les relevés dans `build_production.docara/`. Docara 3.0.0 les plaçait dans un sous-répertoire `.docara/` du site généré. La vérification accepte toujours cet emplacement pour les anciennes versions. Une nouvelle génération place les relevés à côté du site.

Le répertoire `_docara/vendor/` contient les ressources utilisées par les pages. Docara y place Mermaid si une page contient un diagramme et KaTeX avec ses polices si une page contient une formule. Les variantes d’icônes Rounded et Sharp sont publiées quand le balisage, le script d’un exemple ou les styles du site utilisent la famille correspondante. La feuille complète `utility.full.css` de SIMAI Framework est publiée si une page y fait référence. La licence de chaque bibliothèque accompagne ses fichiers. Le sous-ensemble d’icônes, le catalogue Outlined et la police Outlined complète sont toujours publiés, car les composants Smart peuvent choisir dans le navigateur une icône absente du sous-ensemble. La commande `verify-static` recalcule la sélection à partir des pages et signale `@vendor-asset-selection` si un fichier requis manque ou diffère de celui du paquet.

Le catalogue `_docara/vendor/docara/icon-catalog/` contient des copies statiques de tous les pictogrammes Material Symbols pour chaque combinaison de famille (`outlined`, `rounded`, `sharp`), de graisse (`light`, `regular`, `medium`) et de remplissage. Chaque copie pèse environ 0,3 Mo. Le navigateur télécharge uniquement celles dont la page a besoin. Le sous-ensemble Outlined suffit pour une page ordinaire. Si une page utilise Rounded, Sharp, une autre graisse ou un autre remplissage, elle reçoit une copie par combinaison au lieu de charger la police complète de 3,5 à 5,3 Mo. La police complète de la famille se charge seulement si une icône utilise une autre graisse (par exemple `bold`), une autre valeur de `grade` ou une autre taille optique.

Un serveur web statique ordinaire peut servir le HTML. Faites correspondre `base_url` au préfixe d’hébergement. Utilisez `/` pour la racine du domaine ou un chemin sûr tel que `/project/docs/` pour un sous-répertoire.

Les fichiers de recherche sont générés si au moins une page a le réglage `search.enabled: true`. L’index est construit avant le nettoyage du répertoire de destination et validé avec JSON Schema. Il contient uniquement les URL des pages publiées, leur langue, leur titre, leur description, leur chemin de navigation et le texte visible. Le navigateur charge l’index à la demande. L’index et le script de recherche utilisent des empreintes SHA-256 indépendantes dans les paramètres de leurs URL.

La vérification lit `base_url` dans `resolved-page-plans.json`. Si le préfixe de déploiement correspond, elle le retire avant de rechercher le fichier dans le répertoire généré. Elle rejette les chemins absolus étrangers au site, y compris ceux dont le préfixe ressemble à celui du déploiement sans lui correspondre exactement.

Le vérificateur exige un manifeste strictement conforme au schéma et une liste de pages non vide. L’ensemble des chemins `output` du manifeste et des sorties déclarées dans le relevé des redirections doit correspondre exactement à tous les fichiers HTML générés. Une sortie manquante, en double, en trop, sous forme de lien symbolique ou de lien physique fait échouer le contrôle. L’élément HTML `<base>` est interdit pour que le vérificateur et le navigateur résolvent de la même manière les adresses relatives des attributs `href` et `src` entre guillemets.

Le fichier `404.html` présente le message « Page introuvable » dans l’interface du site. Son entrée dans `resolved-page-plans.json` porte la mention `"not_found": true`. Toutes ses adresses partent de la racine du site. Elle est exclue de l’index de recherche, de `sitemap.xml`, de `llms.txt` et de `_docara/page-metadata.json`. La rubrique [Hébergement du site](/fr/build/hosting/#page-404) explique comment configurer la page et demander au serveur de l’utiliser.

Si `redirects_file` est renseigné, le relevé `redirects.json` enregistre l’empreinte SHA-256 de la source, la langue, la version de la documentation, `base_url` ainsi que les URL source et cible et le fichier produit pour chaque redirection. La page HTML d’une redirection comporte une URL canonique, la directive `noindex`, une redirection par balise meta refresh et un lien visible. L’URL canonique, la redirection et le lien désignent la même cible interne.

Pour chaque lien local contenant un `#fragment`, le vérificateur cherche l’attribut HTML `id` correspondant. Il accepte les fragments en Unicode et les fragments encodés en pourcentage. Les principaux diagnostics sont les suivants.

| Marqueur | Cause |
| --- | --- |
| `@duplicate-html-id` | Un même `id` apparaît plusieurs fois dans la page |
| `@missing-fragment` | Le lien local pointe vers une ancre inexistante |
| `@unsafe-fragment-encoding` | Le fragment contient un encodage en pourcentage incorrect ou une séquence UTF-8 invalide |

Chacun de ces diagnostics fait échouer la vérification du site généré.

La version verrouillée actuelle fournit localement les ressources de SIMAI Framework nécessaires à Docara : Core, les utilitaires utilisés, les fragments webpack et les fichiers de langue requis par Docara, Inter, Material Symbols et les ressources Smart autorisées. La page peut ainsi fonctionner sans charger de ressources depuis un CDN à l’exécution.

Avant le premier affichage, l’Asset Planner de production de SIMAI Framework analyse le HTML final de la page à l’aide des règles de `distr/rule/rule.json`, également utilisées par le Loader dynamique. Il résout les dépendances et inclut, dans l’ordre de la cascade, les feuilles de style requises par la page et celles qui définissent la mise en page de Docara.

Les feuilles de style sont publiées sous forme de fichiers partagés `docara-shell.<sha256>.css`. Le nom de chaque fichier dépend de son contenu. Une fois toutes les pages générées, Docara regroupe leurs CSS sources selon leur fréquence d’utilisation. Un grand fichier contient la partie commune à tout le site. Les combinaisons de composants fréquentes ont leurs propres fichiers et les combinaisons plus rares utilisent de petits fichiers distincts. Une page charge uniquement les feuilles de style qu’elle utilise, soit en moyenne quatre à six fichiers au lieu d’une cinquantaine. Le navigateur peut les réutiliser d’une page à l’autre grâce au cache. Le volume total des fichiers reste inférieur ou égal au double du volume des feuilles de style sources distinctes du site.

La cascade de chaque page est préservée. Chaque fichier contient les octets exacts de ses feuilles de style sources, mis bout à bout. Deux feuilles ne changent d’ordre que si ce changement ne peut modifier l’effet d’aucune déclaration. Elles ne doivent partager aucune propriété dans une même couche de cascade, ni aucune règle de même nom telle que `@keyframes`, `@property` ou `@font-face`. Le calcul tient compte des propriétés raccourcies, des équivalences entre propriétés logiques et physiques et des alias préfixés. Le fichier `core.css` de SIMAI Framework, chargé en premier, fixe l’ordre des couches. Les règles que l’analyse ne sait pas interpréter conservent leur position.
Les modules JavaScript nécessaires sont chargés dans l’ordre de leurs dépendances avant Core. La liste `window.SF_PRELOADED` contient uniquement les ressources effectivement publiées. Après le premier affichage, le Loader évite de les charger de nouveau et s’occupe du contenu ajouté par la suite.

Docara est le premier projet à utiliser ce mécanisme commun lors de la génération. Il n’entretient pas de liste distincte des composants de SIMAI Framework. Les projets qui n’utilisent pas la planification de production continuent de charger leurs ressources dynamiquement avec `sfPath`, `sfSmartPath`, `core.css` et `core.js`. Si une ressource indispensable au premier affichage est indétectable dans le HTML final, vous pouvez la déclarer explicitement dans l’attribut facultatif `data-sf-require`.

Les ressources chargées dès le début comprennent également les sous-ensembles utilisés d’Inter et de Material Symbols. Pour un bloc de code Markdown délimité, le serveur produit d’emblée une barre indiquant le langage. Ses dimensions correspondent à celles de la barre interactive qui permettra de copier le code. Le contenu de la page est immédiatement accessible. L’enregistrement ultérieur des composants ne modifie pas les dimensions de la structure de la page ni celles des blocs de code.

En attendant le chargement d’Inter, SIMAI Framework utilise une police locale de substitution aux métriques compatibles. Le texte et les contrôles conservent leurs dimensions naturelles. Le changement de police ne décale donc ni l’en-tête, ni le menu, ni les colonnes. Il est inutile de fixer la hauteur de l’en-tête, de cacher la page ou de gérer un cache distinct dans le projet.

Le fichier `resolved-page-plans.json` comprend un relevé des ressources de SIMAI Framework pour chaque sortie HTML. Il indique les fichiers d’entrée et leurs empreintes SHA-256, l’ordre des scripts JavaScript, les modules préchargés, l’empreinte du HTML et les noms publics des fichiers CSS générés dans leur ordre de chargement. La commande `verify-static` recalcule chaque plan à partir du HTML final. Elle rejette toute déclaration de préchargement injustifiée, tout CSS modifié, toute ressource manquante, tout relevé obsolète et tout écart dans l’ordre de chargement. En mode de production avec sélection exacte, le fichier `utility.full.css` n’est pas publié.

Sur un hébergement statique, adaptez la mise en cache au type de fichier.

- Pour les fichiers dont le nom contient une empreinte SHA-256, utilisez `Cache-Control: public, max-age=31536000, immutable`.
- Pour le HTML, omettez `immutable` et demandez une revalidation classique avec `ETag` ou `Last-Modified`.

Le manifeste, la politique du fournisseur et la version exacte verrouillée déterminent toujours quels composants du projet amont sont pris en charge.

Avant d’annoncer publiquement qu’une version est prête pour la production ou la distribution, faites valider séparément l’artefact concerné et ses conditions de distribution.

### Informations fournies par la génération

Le relevé `build_production.docara/resolved-page-plans.json` indique les réglages effectifs de chaque page et la provenance de chaque valeur. Le fichier `_docara/component-catalog.json` répertorie les composants disponibles dans cette génération précise.

## Reproductibilité

Avec les mêmes fichiers Markdown et JSON, le même verrouillage du framework et la même version du générateur, deux générations doivent produire des fichiers identiques octet pour octet.

Docara exclut la date courante et les chemins locaux absolus du résultat portable. Si l’historique Git du fichier source exact est disponible, `_docara/page-metadata.json` l’utilise. Dans une distribution Composer sans répertoire `.git`, les champs `updated_at`, `revision` et `author` valent `null`. La date de décompression ou de modification du fichier n’apparaît pas dans le résultat public. Pour chaque page, le relevé `build_production.docara/resolved-page-plans.json` contient les éléments suivants.

- La configuration finale.
- La liste ordonnée des fichiers d’entrée et leurs empreintes SHA-256.
- La provenance de chaque valeur.
- L’empreinte canonique du plan.
- Les appels de composants normalisés.
- Le plan exact des ressources.
- Le chemin de sortie et l’URL publique.

Pour vérifier la reproductibilité, générez le site deux fois dans des répertoires vides et comparez les empreintes des deux arborescences. Si vous modifiez une entrée ou le verrouillage, la différence dans le plan correspondant doit pouvoir s’expliquer par cette modification.

Si la recherche est activée, `content_sha256` dans `_docara/search-index.json` est calculé à partir de la forme canonique des documents. La révision transmise dans l’URL de `_docara/search.js` est calculée à partir des octets exacts du script. Un changement de contenu et une modification du script de recherche invalident donc leurs caches respectifs indépendamment, tout en donnant des résultats reproductibles.

Le CSS de la structure permanente des pages provient des ressources verrouillées du framework et de `declarative-shell.css`. Il est publié dans des fichiers partagés `docara-shell.<sha256>.css` dont le nom dépend des octets exacts. Le regroupement dépend uniquement des combinaisons de feuilles de style utilisées par les pages. Deux générations identiques produisent donc les mêmes fichiers. Pour chaque page, le relevé de l’interface du framework consigne les feuilles de style sources, les fichiers inclus et leur ordre, les modules préchargés et l’empreinte de chaque fichier. Toute modification du contenu d’un fichier lui donne un nouveau nom. La commande `build --page` régénère une seule page, réutilise les fichiers déjà publiés et ajoute des fichiers uniquement pour la combinaison modifiée. Une génération complète regroupe de nouveau les feuilles de style de tout le site.

Si le site comporte des redirections, le relevé `redirects.json` enregistre de la même manière les entrées canoniques, l’empreinte SHA-256 de la source normalisée sous forme canonique, la langue, la version de la documentation et `base_url`. La mise en forme du JSON d’entrée et l’ordre de ses entrées ne modifient pas le résultat de la génération.

## Voir aussi

- [Vérifier le site généré](/fr/build/verify/) — contrôles effectués par `verify-static`
- [Hébergement du site](/fr/build/hosting/)
- [Aperçu local](/fr/build/local-preview/)
