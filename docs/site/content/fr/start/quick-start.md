---
tags: [installation, installer, install, premiers-pas]
---

# Démarrage rapide

Ces quatre étapes permettent de passer d’un répertoire vide à un site consultable par HTTP. Pour compiler le site, installez PHP 8.2 ou ultérieur avec les extensions `ctype`, `dom`, `intl`, `json`, `libxml` et `mbstring`, Composer et Node.js 20 ou ultérieur. Le site produit est statique. Ces outils sont nécessaires uniquement sur la machine de compilation.

## 1. Créer un projet

Installez la version stable de Docara dans le répertoire du nouveau projet. Composer télécharge le paquet depuis Packagist.

```bash
mkdir /path/to/my-docara
cd /path/to/my-docara
composer require simai/docara:^3.0
php vendor/bin/docara init .
```

Composer consigne la version exacte dans `composer.lock`. L’exécutable `vendor/bin/docara` est propre au projet. `init` accepte un répertoire vide ou un répertoire qui contient uniquement les fichiers vérifiés de l’installation de `simai/docara` : `composer.json`, `composer.lock` et `vendor/`. Vous pouvez également y conserver `.git/`, `.gitignore`, `.gitattributes`, `.DS_Store` et votre fichier `AGENTS.md`. `init` les préserve.

Le chemin peut être absolu ou relatif au répertoire courant. Sans chemin, `init` utilise le répertoire courant. Les autres options figurent dans [Modèles et environnement de développement](/fr/start/templates/).

## 2. Compiler le site pour la production

```bash
php vendor/bin/docara build production
```

Vous trouverez le résultat dans `build_production`.

## 3. Vérifier le site statique

```bash
php vendor/bin/docara verify-static build_production
```

Attendez que la commande se termine avec succès. Elle vérifie les pages, les liens internes et leurs fragments, les ressources, la recherche, les plans résolus, le catalogue de composants et les fichiers du Framework intégrés au site.

## 4. Ouvrir le site par HTTP

```bash
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Lorsque le terminal affiche cette ligne :

```text
Server started on http://127.0.0.1:8000
```

Ouvrez `http://127.0.0.1:8000` dans votre navigateur. Vérifiez que la page d’accueil de Docara s’affiche avec ses styles et que les liens fonctionnent. Le serveur occupe le terminal courant. Appuyez sur `Ctrl+C` pour l’arrêter.

Utilisez HTTP pour consulter le site. Ouvrir `build_production/index.html` avec `file://` ne permet pas de vérifier les URL lisibles, `base_url`, la recherche ni le chargement des ressources.

## Modifier une page

1. Ouvrez `content/en/index.md` (ou `content/ru/index.md` si vous avez choisi le modèle russe).
2. Modifiez le titre ou le texte.
3. Après une première compilation complète, exécutez `php vendor/bin/docara build production --page=/`.
4. Exécutez à nouveau `verify-static`.
5. Redémarrez le serveur d’aperçu HTTP ou lancez `serve production` sans `--no-build` pour recompiler le site avant de le servir.

Une page Markdown ordinaire peut se passer de fichier JSON. `docara.json` contient les réglages du site. Ajoutez `section.json` pour définir des réglages hérités dans un répertoire et un fichier voisin `<page>.page.json` pour configurer une seule page. Le modèle fournit des exemples fonctionnels de ces fichiers facultatifs.

Utilisez `--page` pour modifier une page Markdown existante dont la route est déjà connue. Si vous ajoutez, renommez ou supprimez des fichiers `.md`, ou si vous modifiez les routes, les menus, les réglages globaux ou le fichier de verrouillage du Framework, lancez une compilation complète avec `php vendor/bin/docara build production`.

Le modèle définit `default_locale`, un registre explicite des `locales`, `locale_routing` sans préfixe de langue et un fichier déclaratif `redirects_file`. Pour ajouter une langue, consultez [Site multilingue](/fr/authoring/multilingual-site/). Pour publier une autre version de la documentation, créez une variante du site avec son propre répertoire de sortie.

## Quels fichiers conserver dans Git ?

Conservez tout ce que crée `init`, y compris `.docara/engine/`. Les commandes `docara update` et `docara upgrade` s’appuient sur ces fichiers pour vérifier le projet. Excluez les dépendances et les résultats de compilation avec un `.gitignore` comme celui-ci :

```text
/vendor/
/build_*
/.docara-preview/
/.docara-qa/
/.docara/upgrades/
```

À côté du site compilé, `build_production.docara/` contient les rapports utilisés par `verify-static`. La règle `/build_*` exclut ce répertoire ainsi que les fichiers de verrouillage `build_*.docara-lock`.

## Pour aller plus loin

- [Modèles et environnement de développement](/fr/start/templates/) : fichiers créés par `init` et vérification de l’installation.
- [Fichiers du projet](/fr/start/project-files/)
- [Comprendre les composants](/fr/start/component-model/)
- [Tutoriel : votre première page de présentation](/fr/start/first-landing/)
- [Rédiger des pages](/fr/authoring/)
- [Configurer le site](/fr/settings/)
- [Vérifier la compilation](/fr/build/verify/)
- [Publier et revenir à une version précédente](/fr/build/publish/)
- [Héberger le site](/fr/build/hosting/)
- [Compiler en intégration continue](/fr/build/ci/)
