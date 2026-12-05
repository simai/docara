---
description: "Commandes de Docara pour générer, vérifier, consulter et mettre à jour un site et utiliser le SDK. Exécutez php vendor/bin/docara depuis le répertoire du site."
---

# Commandes CLI

Lancez `php vendor/bin/docara` depuis le répertoire du site qui contient `docara.json` et `simai-framework.lock.json`. Vous utiliserez ainsi la version installée dans le projet. `docara` sans argument et `docara list` sans type affichent les commandes disponibles. `docara --version` indique la version installée. Les options communes de Symfony Console (`--help`, `--quiet`, `--verbose`, etc.) sont omises ici.

Avec `--json`, les commandes du SDK pour les développeurs et les assistants d’IA renvoient un résultat structuré au format stable, accompagné d’un code de sortie.

## `init`

```bash
php vendor/bin/docara init [path] [--template=minimal|showcase|set] [--lang=en|ru] [--set=<id>]
```

Crée un projet dans un répertoire vide ou dans un répertoire contenant uniquement les fichiers locaux `composer.json`, `composer.lock` et le répertoire `vendor/` vérifiés avec `simai/docara`. Indiquez un chemin absolu ou relatif. Par défaut, la commande utilise le répertoire courant.

- `--template` (`-t`) sélectionne le modèle. `minimal` (par défaut) fournit un accueil, une page sur la rédaction et une page sur les composants. `showcase` ajoute un catalogue, une page de présentation, des guides imbriqués et des exemples de composants Smart propres au projet. `set` crée le site d’un jeu de composants SIMAI Framework avec présentation, intégration, composants, démonstrations et changements.
- `--lang` (`-l`) choisit la langue du contenu initial : `en` (par défaut) ou `ru`. Le modèle `showcase` exige `--lang=ru`. Avec `--lang=en`, la commande renvoie une erreur avant toute écriture.
- `--set`, avec `--template=set`, reprend l’identifiant de `set.json`, par exemple `view` (par défaut `my-set`). Il apparaît dans la ligne d’intégration et les titres. Utilisez des lettres latines minuscules, des chiffres et des traits d’union, en commençant par une lettre. Un identifiant invalide interrompt la commande avant toute écriture.
- `--update` (`-u`) est une protection. La commande renvoie une erreur, ne crée aucun fichier et indique la procédure : `update --verify`, puis `--dry-run`, puis `--apply`.

## `build`

```text
php vendor/bin/docara build [environment] [--page=/public/url/]
```

L’environnement par défaut est `local`. Les fichiers générés se trouvent dans `build_<environment>`. Pour préparer une publication, lancez `build production`. La génération est atomique : une erreur laisse en place le résultat précédent.

Après une première génération complète, utilisez `--page` pour actualiser rapidement une page existante :

```bash
php vendor/bin/docara build production --page=/fr/components/inline/badge/
```

Docara vérifie les justificatifs de la génération complète validée, sélectionne la route avant de compiler les autres pages et génère son HTML avec le même PageBuilder. La navigation et la recherche restent celles de la génération complète. Après l’ajout, la suppression ou le déplacement d’une page, ou après modification du menu, de `docara.json` ou du fichier de verrouillage du framework, relancez une génération complète sans `--page`.

Si `docara.json` définit `site_url`, la génération produit aussi `sitemap.xml`, `robots.txt`, `llms.txt`, les URL absolues `canonical` et `hreflang` et les balises Open Graph. Voir [Adresse du site et moteurs de recherche](/fr/settings/site-address/).

## `verify-static`

```text
php vendor/bin/docara verify-static [directory] [--receipts=DIR]
```

Sans argument, vérifie `build_production`. La commande lit les justificatifs dans le répertoire voisin `<directory>.docara/`. Utilisez `--receipts` pour indiquer un autre répertoire, par exemple pour vérifier une copie déjà hébergée. Elle lit les fichiers statiques, les justificatifs et le manifeste sans exécuter le PHP du projet. Le résultat JSON contient `html_pages`, `local_references_checked` et la liste `broken`. Voir [Vérifier le site statique](/fr/build/verify/).

Avec `site_url`, la commande vérifie aussi la validité de `sitemap.xml`, `robots.txt` et `llms.txt`. Chaque adresse doit se trouver sous `site_url`. Chaque URL du sitemap doit correspondre à une page générée et indexable, et chacune de ces pages doit figurer dans le sitemap. Les erreurs portent la mention `reference: "@discovery-files"`.

## `portal-artifact`

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

Pour un projet dont `docara.json` contient une section `portal`, crée à partir de `build_<environment>` une archive `<product>-<version>-portal.tar.gz`, son fichier `.sha256` et le justificatif `simai.io.portal-artifact`. Par défaut, la source est `build_production` et la destination `build_<environment>.portal/` (modifiable avec `--output`). Avant d’écrire, la commande vérifie sur chaque page la langue, le titre, la description, l’URL `canonical` sous `site_url`, le lien vers l’accueil du portail et l’utilisation d’une seule paire de versions du framework. Voir [Génération pour le portail](/fr/build/portal/).

## `serve`

```text
php vendor/bin/docara serve [environment] [--host=localhost] [--port=8000] [--no-build]
```

Génère l’environnement choisi et démarre le serveur PHP intégré. `--host` fixe son adresse (`localhost` par défaut) et `--port` (`-p`) son port (`8000` par défaut). Avec `--no-build`, le serveur utilise le répertoire déjà généré et vérifié. Arrêtez-le avec `Ctrl+C`.

## `capabilities`

```bash
php vendor/bin/docara capabilities [--json]
```

Affiche la version et la révision exactes de Docara, la version de `docara.ai_contract`, les commandes et options disponibles, les schémas, les types du SDK, les justificatifs, le suivi des modifications et les possibilités de mise à jour et de restauration. Les données proviennent de l’application et du registre de schémas utilisés par cette installation. Le SDK destiné aux assistants utilise ce même inventaire. `--json` affiche le résultat en JSON.

## `doctor`

```bash
php vendor/bin/docara doctor [--json]
```

Vérifie les contrats actifs du projet et en indique les empreintes : configuration, registres des composants Smart, des artefacts de conception et des liaisons, et catalogue des schémas. `--json` affiche le résultat en JSON.

## `upgrade`

```bash
php vendor/bin/docara upgrade [path]
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.0.1 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
php vendor/bin/docara upgrade --rollback=<id|latest> --json
```

Un appel explicite à `upgrade` sélectionne et vérifie une version corrective ou mineure stable compatible avec la version majeure actuelle et la contrainte Composer. Avant application, la version candidate passe par `doctor`, la validation, la synchronisation du moteur, la génération de production et `verify-static`. En cas d’échec, Docara restaure les fichiers de verrouillage, les dépendances, le moteur et la génération vérifiée d’origine.

- `--check` recherche une mise à jour compatible.
- `--to` indique une version cible stable exacte `X.Y.Z`.
- `--dry-run` prépare, vérifie et enregistre un plan immuable.
- `--apply` applique le plan désigné par son SHA-256 si les entrées sont inchangées.
- `--rollback` annule hors ligne une mise à jour appliquée. Indiquez son identifiant ou `latest`.
- `--json` affiche le résultat en JSON.

Une autre version majeure, une référence mobile ou un plan périmé sont refusés. Une demande de changement de version majeure renvoie `MAJOR_UPGRADE_REQUIRED`. Voir [Passer de la version 2.x à la version 3.0](/fr/build/update/#passer-de-la-version-2-x-à-la-version-3-0).

## `update`

```bash
php vendor/bin/docara update [path] --verify
php vendor/bin/docara update [path] --dry-run
php vendor/bin/docara update [path] --apply
php vendor/bin/docara update [path] --rollback=<id|latest>
```

Synchronise `.docara/engine`, géré par le paquet, avec la version installée. Choisissez une seule action. Sans option d’action, la commande exécute `--verify`.

- `--verify` vérifie quels fichiers le paquet gère et signale les différences.
- `--dry-run` crée un plan lié aux empreintes des fichiers et détaille les opérations prévues. `--diff` en est un alias.
- `--apply` applique un plan toujours valide en remplaçant atomiquement les fichiers gérés par le moteur et conserve de quoi revenir en arrière.
- `--rollback` vérifie le manifeste et les empreintes, puis restaure l’état précédent du moteur.
- `--adopt` s’utilise uniquement avec `--dry-run` pour adopter explicitement un projet sans manifeste des fichiers gérés.
- `--json` fournit une réponse structurée au format stable et un code de sortie.

`update` préserve `content/**`, `assets/**`, `docara.json`, `section.json`, `.page.json`, les fichiers de langue et le `composer.lock` géré par le projet utilisateur.

## `list`

```bash
php vendor/bin/docara list [kind] [--json]
```

Sans type, affiche les commandes. Avec un type, énumère les objets enregistrés dans le SDK : `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `fixture`, `state` ou `schema`. Le type `page` liste les pages Markdown présentes sur disque. `--json` affiche le résultat en JSON.

```bash
php vendor/bin/docara list page --json
```

## `inspect`

```bash
php vendor/bin/docara inspect <kind> <id> [--json]
```

Affiche un objet enregistré, son propriétaire et sa provenance. Types acceptés : `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `schema`, `fixture` et `state`. `--json` affiche le résultat en JSON.

```bash
php vendor/bin/docara inspect page /fr/start/ --json
php vendor/bin/docara inspect source simai-framework:component.buttons --json
```

## `schema`

```bash
php vendor/bin/docara schema <kind> [--json]
```

Affiche le schéma JSON actif d’un élément du SDK : `smart`, `layout`, `view`, `section`, `block`, `binding`, `authoring`, `documentation-source`, `documentation-tracking`, `capabilities`, `upgrade-plan`, `upgrade-result`, `upgrade-journal`, ou un nom de fichier `*.schema.json`. `--json` affiche le résultat en JSON.

## `validate`

```bash
php vendor/bin/docara validate <kind> [id] [--json]
```

Vérifie un projet, une page, une source documentaire, un composant Smart ou un artefact de conception avec les mêmes services que la génération de production. Types acceptés : `project`, `page`, `source`, `smart`, `layout`, `view`, `section` et `block`. `--json` affiche le résultat en JSON.

```bash
php vendor/bin/docara validate project --json
php vendor/bin/docara validate page /fr/start/ --json
```

Le fichier facultatif `docara.authoring.json` attribue aux pages un profil prédéfini : `landing`, `article`, `tutorial`, `how_to`, `reference` ou `explanation`. Sans ce fichier, la vérification du profil est désactivée. Elle signale les lacunes structurelles mesurables et laisse les points de relecture du contenu à l’état `review_required`. Elle ne sollicite aucune IA et ne modifie pas le Markdown. Voir [Profils de page](/fr/authoring/page-profiles/).

## `scaffold`

```bash
php vendor/bin/docara scaffold page [<route>] --type=how_to --title="..." [--locale=fr] [--json]
php vendor/bin/docara scaffold <kind> <id> [--locale=fr] [--title="..."] \
  [--profile=how_to] [--source=<id>] [--entity=<key>] --dry-run [--json]
php vendor/bin/docara scaffold --apply=<plan-sha256> [--json]
```

Prépare un plan de création lié aux empreintes des entrées, à appliquer explicitement. Choisissez le type `smart`, `design` ou `page`. `id` désigne l’artefact ou la route de la page relative à la langue. Pour `page`, sans `--dry-run`, la commande crée directement la page selon son type. En l’absence de `<route>`, elle construit l’adresse à partir du type et du titre, par exemple `how-to/rotate-the-keys`. Voir [Créer une page d’un type donné](/fr/authoring/page-profiles/#créer-une-page-d-un-type-donné).

- `--locale` sélectionne une langue configurée pour la page (par défaut, la langue principale du site).
- `--title` fixe le titre.
- `--type` précise le type de page, comme `--profile`.
- `--profile` sélectionne un profil de page intégré.
- `--template` sélectionne un modèle de `docara.authoring.json` et en reprend les sections dans l’ordre. Voir [Modèles de page](/fr/authoring/page-templates/).
- `--source` indique l’identifiant d’une source documentaire configurée.
- `--entity` indique la clé stable de l’entité dans cette source.
- `--dry-run` prépare un plan déterministe à examiner.
- `--apply` applique le plan identifié par son SHA-256 après une nouvelle vérification des entrées.
- `--json` affiche le résultat en JSON.

```bash
php vendor/bin/docara scaffold page guides/new-page \
  --locale=fr --title="Nouvelle page" --profile=how_to --dry-run --json
php vendor/bin/docara scaffold --apply=<plan-sha256> --json
```

`scaffold` crée uniquement des fichiers Markdown qui n’existent pas encore. Pour une page existante, modifiez directement le fichier puis exécutez `validate`, `build` et `verify-static`. Si vous indiquez une source, la commande reprend le titre et la structure mesurable du contrat. Elle ne génère pas de description d’API ni d’exemple sans information dans le contrat :

```bash
php vendor/bin/docara scaffold page /fr/components/new-component/ \
  --source=simai-framework --entity=component.new-component \
  --locale=fr --profile=reference --dry-run --json
```

## `documentation`

```bash
php vendor/bin/docara documentation status [--source=<id>] [--kind=<kind>] [--status=<status>] [--json]
php vendor/bin/docara documentation accept --source=<id> --key=<key> \
  --route=<route> --example=<case>=<example-id> \
  --review=ai_verified|human_reviewed --dry-run [--json]
php vendor/bin/docara documentation accept --apply=<plan-sha256> [--json]
php vendor/bin/docara documentation linkage [--source=<id>] [--today=<yyyy-mm-dd>] [--json]
```

Actions disponibles : `status`, `accept` et `linkage`. Le réglage facultatif `documentation_tracking` relie les pages Markdown et les exemples partagés au contrat public du projet source.

- `--source` indique l’identifiant d’une source documentaire configurée.
- `--kind` filtre par type d’entité.
- `--status` filtre les résultats par état.
- `--key` désigne la clé stable de l’entité dans la source.
- `--route` indique la route publique de la page dans la langue source. Inutile pour une source `page_sources`, dont la clé est déjà l’adresse de la page.
- `--example` associe un cas obligatoire à un exemple (`case=example/id`). Répétez l’option pour plusieurs cas.
- `--review` prend la valeur `ai_verified` (par défaut) ou `human_reviewed`.
- `--exclude-reason` exclut délibérément une entité, avec un motif explicite.
- `--dry-run` crée un plan de validation lié aux empreintes des entrées.
- `--apply` applique le plan désigné par son SHA-256.
- `--today`, pour `linkage`, fixe la date de comparaison avec l’échéance des anciens noms.
- `--json` affiche le résultat en JSON.

Si la source définit `linkage`, l’action `linkage` compare les pages à la version de SIMAI Framework selon la norme `simai.linkage`. Elle indique les pages qui décrivent des composants modifiés depuis la version `since` et cite le journal des modifications. La génération écrit les mêmes informations dans `build_<environment>.docara/framework-linkage.json` et se poursuit si des changements sont signalés.

`status`, `validate` et la génération laissent les entrées intactes. La génération écrit `build_<environment>.docara/documentation-status.json` et se poursuit quel que soit l’état éditorial. Exception : avec `documentation_tracking.strict_sections`, une page `changed` ou `missing` dans une section stricte arrête la génération, et `status` se termine avec le code 1. Seul un plan dont les empreintes restent valides peut modifier `documentation.lock.json`.

```bash
php vendor/bin/docara documentation status --source=simai-framework --kind=component --json
php vendor/bin/docara documentation accept \
  --source=simai-framework --key=component.buttons \
  --route=/ru/components/buttons/ \
  --example=default=components/buttons/basic \
  --review=ai_verified --dry-run --json
```

## `translations`

```text
php vendor/bin/docara translations status [--locale=en] [--status=stale] [--kind=page|lang] [--check] [--json]
php vendor/bin/docara translations accept --locale=en --key=<key> --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --locale=en [--key=<key> ...] [--prefix=<prefix>] [--status=<status>] [--kind=page|lang] --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

Actions disponibles : `status` et `accept`.

- `--locale` sélectionne la langue cible.
- `--status` filtre le rapport par état. Avec `accept`, il sélectionne les résultats de ce rapport filtré.
- `--kind` choisit `page` ou `lang` (clés de `lang.json`). Sans cette option, `status` affiche les deux types et `accept` traite les pages (`page`).
- `--key` désigne une clé de traduction. Répétez l’option pour en valider plusieurs.
- `--prefix` sélectionne les clés `unverified` et `stale` commençant par ce préfixe, par exemple toute la section `guide/`.
- `--review` prend la valeur `ai_verified` (par défaut) ou `human_reviewed`.
- `--exclude-reason` exclut délibérément une paire langue/clé et exige un motif explicite.
- `--dry-run` prépare un plan de validation à examiner.
- `--apply` applique atomiquement le plan identifié par son SHA-256.
- `--check` : pour `status`, se termine en erreur lorsqu’un problème bloque une publication (clé en double, page sans source, chaîne d’interface sans traduction anglaise) ; destiné à l’intégration continue.
- `--json` affiche le résultat en JSON.

Une seule option `--key`, sans `--prefix` ni `--status`, conserve le format de plan pour une clé et permet `--exclude-reason`. Plusieurs clés, un préfixe ou un état produisent un plan par lots. `accepted` contient les éléments `unverified` et `stale` à valider. `skipped` recense les éléments sélectionnés qui restent dans leur état actuel. Une sélection vide renvoie `TRANSLATION_ACCEPT_SELECTION_EMPTY`.

Avec `translation_tracking.mode: "publish-current"`, la génération publie uniquement les traductions à jour et énumère les pages et chaînes en attente. Voir [Site multilingue](/fr/authoring/multilingual-site/).

`status` lit les sources et le fichier de verrouillage. Quand `translation_tracking` est activé, une génération ordinaire produit également `build_<environment>.docara/translation-status.json`. Les problèmes détectés donnent lieu à un avertissement sans interrompre la génération. `--apply` modifie uniquement le fichier de verrouillage indiqué, si toutes les empreintes des entrées correspondent au plan.

## `locale`

```text
php vendor/bin/docara locale add <code> [--default] [--label=<libellé>] [--direction=ltr|rtl] [--dry-run] [--json]
```

L’action `add` accepte une étiquette BCP 47 dont le code de langue comporte deux ou trois lettres, par exemple `en`, `de` ou `fr-CA`.

- `--default` définit la langue principale (`default_locale`). Cette langue doit déjà posséder une page `content/<code>/index.md` publiée.
- `--label` fixe le libellé du sélecteur de langue. Par défaut, il s’agit du nom de la langue dans cette langue.
- `--direction` définit le sens d’écriture, `ltr` ou `rtl`. Par défaut, Docara utilise le sens habituel de la langue.
- `--dry-run` montre les modifications sans les écrire.
- `--json` affiche le résultat en JSON.

La commande ajoute la langue à `docara.json`, crée `content/<code>/lang.json` et, si aucune page n’existe encore, un brouillon de page d’accueil. Elle active également `translation_tracking`. Avec `--default`, elle ajoute les préfixes de langue aux adresses et inscrit dans `redirects.json` les redirections depuis les anciennes URL de la langue principale précédente. Toutes ces écritures sont atomiques. Voir [Site multilingue](/fr/authoring/multilingual-site/).

## `atlas`

```bash
php vendor/bin/docara atlas [--json]
```

Affiche le Design Atlas construit de façon déterministe à partir des registres admis : artefacts de conception, composants Smart avec leurs préréglages et liaisons avec leurs vues. `--json` affiche le résultat en JSON.

## `preview`

```bash
php vendor/bin/docara preview <target> [--page=/route/] [--selector=<id>] [--json]
php vendor/bin/docara preview <target> --watch [--interval=250] [--max-cycles=0]
```

Génère un aperçu ciblé en suivant le circuit de rendu de production. `target` accepte `smart`, `region`, `layout` ou `page`.

- `--page` indique la route publique qui fournit le contexte de production.
- `--selector` choisit l’identifiant du composant Smart ou le nom de la région pour un aperçu ciblé.
- `--json` affiche le résultat en JSON.
- `--watch` surveille les dépendances de la cible en PHP.
- `--interval` fixe l’intervalle de vérification en millisecondes (`250` par défaut).
- `--max-cycles` limite le nombre de cycles de surveillance. Avec `0`, la surveillance continue jusqu’à interruption.

## `test`

```bash
php vendor/bin/docara test <kind> <id> [--page=/route/] [--json]
```

Vérifie et affiche un jeu de données de test déclaré pour un composant Smart ou un modèle de mise en page via PreviewKernel. `kind` accepte `smart` ou `layout`. `--page` fournit la route publique du contexte de production. `--json` affiche le résultat en JSON.

## `qa`

```bash
php vendor/bin/docara qa report [--env=local] [--top=10] [--html] [--min-score=N] [--json]
php vendor/bin/docara qa review-packet [route] [--env=local] [--json]
php vendor/bin/docara qa <smart|region|layout> <id> --page=/route/ --dry-run [--json]
php vendor/bin/docara qa --finalize-reference=<draft> [--json]
php vendor/bin/docara qa --verify=<plan-sha256> [--json]
```

`qa report` analyse le site généré dans `build_<env>/` et attribue à la documentation une note de 0 à 100. Il affiche la note globale, les notes par groupe et les points à corriger en priorité, puis écrit `build_<env>.docara/quality-report.json`. Générez d’abord le site avec `build <env>` pour le même environnement.

- `--env` choisit la génération à examiner (`local` par défaut).
- `--top` limite le nombre de points affichés sous « Fix first » (10 par défaut).
- `--html` produit aussi `build_<env>.docara/quality-report.html`. Ce rapport reste hors du site publié.
- `--min-score` fixe un seuil strict. En dessous de ce seuil, la commande renvoie le code de sortie 1 et `QUALITY_SCORE_BELOW_MINIMUM`. Sans cette option, le seuil provient de `quality.min_score` dans `docara.authoring.json`.

`qa review-packet` écrit dans `build_<env>.docara/review-packets/` les questions de relecture d’une page (avec une route) ou du site entier (sans route), accompagnées du texte, du profil et des sources. Un relecteur ou un assistant d’IA répond à ces questions. Voir [Qualité de la documentation](/fr/authoring/documentation-quality/).

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/bin/docara qa review-packet /fr/start/quick-start/ --env=production
```

Les types `smart`, `region` et `layout` permettent de planifier ou de vérifier des tests facultatifs dans un navigateur, notamment d’accessibilité et de rendu visuel, sur un aperçu isolé utilisant le circuit de production.

- `--page` indique la route publique de la page à examiner. Elle est obligatoire avec `--dry-run`.
- `--dry-run` publie l’aperçu et prépare un plan de scénarios déterministe. Sans `--dry-run` et une valeur non vide de `--page`, en l’absence de `--verify` ou de `--finalize-reference`, la commande renvoie `QA_DRY_RUN_REQUIRED`.
- `--finalize-reference` vérifie le brouillon de référence enregistré et associe son manifeste à un nouveau plan immuable.
- `--verify` vérifie le rapport de test externe à partir du SHA-256 du plan.
- `--json` affiche le résultat en JSON.

## Première génération vérifiée

Cet exemple utilise le modèle russe. Pour commencer avec des pages en anglais, remplacez `--lang=ru` par `--lang=en`.

```bash
mkdir /path/to/site
cd /path/to/site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=ru
php vendor/bin/docara capabilities --json
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```
