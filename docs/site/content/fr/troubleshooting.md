# Dépannage

Repérez le symptôme, corrigez le fichier Markdown ou JSON concerné, puis relancez la compilation. Toute modification apportée directement dans `build_local` ou `build_production` sera écrasée lors de la compilation suivante.

Si une commande affiche un code entre crochets, comme `[FRONT_MATTER_KEY_UNKNOWN]`, recherchez-le dans le [répertoire des codes d’erreur (en anglais)](/en/reference/errors/). Vous y trouverez sa cause et la correction à apporter.

## Composer ne trouve pas la version 3.x

Le message `Root composer.json requires simai/docara ^3.0, found simai/docara[... v2.18.2] but it does not match the constraint` indique que Composer ne trouve que la branche 2.x. Docara 3.x est disponible sur Packagist. En général, le cache de métadonnées de Composer est périmé ou une entrée `repositories` de `composer.json` pointe encore vers l’ancien dépôt. Supprimez cette entrée si elle existe, videz le cache et relancez l’installation.

```bash
composer clear-cache
composer require simai/docara:^3.0
```

## Composer demande une extension PHP

Un message tel que `simai/docara requires ext-intl * -> it is missing from your system` signale une extension manquante. Docara utilise `ctype`, `dom`, `intl`, `json`, `libxml` et `mbstring`. Installez l’extension pour la version de PHP indiquée par `php -v`, puis vérifiez sa présence avec `php -m`.

## `init` refuse de créer le projet

`Initialization requires an empty target directory` indique que le répertoire contient déjà des fichiers. La commande `init` accepte un répertoire vide ou un répertoire qui contient uniquement `composer.json`, `composer.lock` et `vendor/` après un `composer require`. Les éléments `.git/`, `.gitignore`, `.gitattributes` et `.DS_Store` sont également autorisés. Créez le projet dans un nouveau répertoire ou déplacez les autres fichiers.

`Detected an existing Docara project` indique que le projet existe déjà. Utilisez `docara update` pour mettre à jour les fichiers gérés par Docara et `docara upgrade` pour changer de version. Voir [Mettre à jour Docara](/fr/build/update/).

## La compilation ne trouve pas Node.js

Le code `COMPOSITION_RECIPE_RUNTIME_REQUIRED` indique que la commande `node` est introuvable. Pour composer les pages avec SIMAI Framework, la compilation utilise Node.js 20 ou ultérieur. Installez Node.js ou indiquez le chemin de son exécutable.

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

Node.js est requis sur la machine de compilation. Le site généré fonctionne sans lui.

## La compilation s’arrête à la validation du JSON

Relevez le nom du fichier, le pointeur JSON et le code `SCHEMA_VALIDATION_FAILED` dans le message d’erreur.

1. Vérifiez les virgules, les guillemets et le type de la valeur.
2. Consultez la définition du champ dans la [référence des schémas (en anglais)](/en/reference/schemas/).
3. Supprimez les champs inconnus, même si vous prévoyez de les utiliser plus tard.
4. Relancez `php vendor/bin/docara build local`.

Pour un réglage de section, vérifiez le fichier `section.json` le plus proche. Pour un réglage propre à une page, vérifiez le fichier `<page>.page.json` à côté du Markdown.

Le code `SECTION_DESCRIPTOR_LEGACY_NAME` signale un fichier portant l’ancien nom `_section.json`. Renommez le fichier indiqué en `section.json` et conservez une seule version. Les autres erreurs de validation de fichiers figurent dans les [codes généraux (en anglais)](/en/reference/errors/#common-codes).

## La page s’affiche sans mise en forme

Ouvrez la page en HTTP. Une ouverture depuis le système de fichiers avec `file://` ne convient pas.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Dans l’onglet Réseau du navigateur, vérifiez que les fichiers CSS et JavaScript du cœur correspondent au commit fixé et se chargent correctement, tout comme les fichiers locaux de `_docara/framework`. Dans ServBay ou sur un autre serveur, définissez `build_local` ou `build_production` comme racine du site. Le répertoire des sources doit rester en dehors de cette racine.

## L’aperçu affiche encore une ancienne version

Avec `--no-build`, l’aperçu sert la dernière compilation disponible. Arrêtez-le avec `Ctrl+C`, puis relancez `serve` sans cette option.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Si Docara demande de confirmer le nettoyage du répertoire de destination et que vous refusez, l’aperçu ne démarre pas. Cela évite d’afficher une ancienne compilation à votre insu.

## Une route imbriquée ou une page de composant renvoie une erreur 404

En local, utilisez `docara serve`. Son routeur en lecture seule gère les URL lisibles, comme `/components/blocks/alert/`, ainsi que les identifiants contenant un point.

Sur un serveur externe, configurez la résolution habituelle des répertoires vers leur fichier `index.html`. Désactivez les règles de réécriture vers PHP ou vers les sources Markdown.

## Docara refuse un composant

Recherchez son identifiant exact dans la [référence des composants (en anglais)](/en/components/).

- Une entrée `supported` fournit un appel fonctionnel et un exemple interactif.
- Pour une entrée indisponible, la référence indique la cause, une solution de remplacement sûre et la condition à remplir pour utiliser le composant.
- Supprimez toute propriété inconnue.
- Le code `FRAMEWORK_PROP_MANAGED` signifie que Docara calcule la valeur du champ.
- Si vous obtenez `FRAMEWORK_COMPONENT_UNSUPPORTED`, ne contournez pas le contrôle avec un élément personnalisé similaire.

Les erreurs relatives aux composants et à leurs propriétés sont regroupées dans la section [Composants et paramètres (en anglais)](/en/reference/errors/content/#components-and-their-parameters).

Consultez la page générée du composant pour connaître sa syntaxe exacte. Les anciennes pages rédigées à la main peuvent être périmées.

## Une page est absente des résultats de recherche

Vérifiez les valeurs effectives après héritage des réglages.

```json
{
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Recompilez le site après toute modification. `search.enabled` active la recherche sur le site. Le réglage `search.indexed: false` exclut une page précise de l’index.

## `verify-static` signale un lien brisé

Corrigez le lien dans le fichier Markdown source, puis relancez la compilation de production.

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Dans une page, utilisez la route finale `/section/page/` plutôt qu’un chemin de fichier comme `page.md`. Pour un lien avec un `#fragment`, vérifiez l’`id` du titre dans la page générée. La page [Vérifier la compilation (en anglais)](/en/reference/errors/verify-static/) explique les annotations `@...` du rapport.

## La page mélange les thèmes clair et sombre

Évitez d’ajouter vos propres classes `theme-light` ou `theme-dark` dans le Markdown. Choisissez un thème dans les préférences de lecture, réinitialisez le choix de l’utilisateur puis vérifiez le mode `system`. Utilisez les jetons de SIMAI Framework pour les couleurs de l’interface.

## Le port de l’aperçu est déjà utilisé

Arrêtez le processus précédent avec `Ctrl+C` ou choisissez un autre port.

```bash
php vendor/bin/docara serve local --host=localhost --port=8010
```

Pour transférer un site existant, suivez la [procédure de migration](/fr/migration/).
