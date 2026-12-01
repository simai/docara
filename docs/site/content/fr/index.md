:::hero {space=6 layout=centered padding=2xl effect=text-flow}
# Un site de documentation à partir de Markdown

Docara transforme vos fichiers Markdown en site statique avec navigation, recherche et prise en charge de plusieurs langues. Il vérifie les liens avant la publication. Hébergez le résultat sur GitHub Pages ou chez l’hébergeur statique de votre choix.

[Démarrer](/fr/start/quick-start/)

[Documentation](/fr/start/)
:::

::::grid {space=7 columns=3 gap=4}
:::card
### La documentation dans le dépôt du projet

```markdown
# Démarrage rapide
Installez le paquet et créez un site.

1. composer require simai/docara
2. docara init .
```

Les pages sont des fichiers Markdown conservés avec le code du projet. Pour modifier une page, modifiez son fichier. GitHub conserve l’historique et permet de relire les changements dans une pull request.
:::

:::card
### Un site statique prêt à publier

:icon[check_circle]{scheme=success} Compiler le site\
:icon[check_circle]{scheme=success} Vérifier les liens et la recherche\
:icon[check_circle]{scheme=success} Publier sur GitHub Pages

Vous pouvez compiler le site sur GitHub, puis le publier sur GitHub Pages ou chez un autre hébergeur. Il suffit de servir des fichiers, sans serveur d’applications ni base de données. Les pages se chargent rapidement et peuvent profiter de l’hébergement gratuit de GitHub Pages.
:::

:::card
### Des blocs prêts à l’emploi

:badge[Étapes]{size=1} :badge[Cartes]{size=1} :badge[Onglets]{size=1} :badge[Diagrammes]{size=1} :badge[Tableaux]{size=1}
:badge[Alertes]{size=1} :badge[En-têtes]{size=1} :badge[Colonnes]{size=1} :badge[Exemples]{size=1}

Assemblez ces blocs pour créer un manuel de référence, un guide ou une page de présentation.
:::
::::

## Comment ça marche

::::grid {columns=3 gap=4}
:::card
### 1. Rédigez en Markdown

```markdown
## Installation
Dans le terminal, exécutez la commande suivante :
`composer require simai/docara`
```

Chaque page correspond à un fichier dans le dossier `docs/`. Les blocs s’écrivent eux aussi en Markdown : `:::steps`,
`:::tabs`, `:::card`.
:::

:::card
### 2. Envoyez les modifications sur GitHub

```bash
git commit -m "Documenter l’installation"
git push
```

Utilisez `git push` ou ouvrez une pull request, comme pour le code.
:::

:::card
### 3. Le site se met à jour automatiquement

```text
✓ Compilation   ✓ Vérification   ✓ GitHub Pages
```

GitHub Actions compile le site, le vérifie et le publie sur GitHub Pages. Si une vérification échoue, les lecteurs continuent de voir la version précédente.
:::
::::

:::container {width=full space=7}
La page [Compiler en intégration continue](/fr/build/ci/) propose un workflow GitHub Actions prêt à l’emploi.
:::

## Des blocs pour composer une page

Ces exemples sont interactifs. Parcourez les onglets pour découvrir chaque bloc et le Markdown qui le produit.

:::::tabs
### Étapes

::::example
```markdown
:::steps {current=2}
1. Créez le projet.
2. Ajoutez des pages.
3. Publiez le site.
:::
```
::::

### Cartes

::::example
```markdown
::::grid {columns=3}
:::card
#### Markdown

Les pages sont des fichiers texte avec des titres et des listes.
:::

:::card
#### JSON

Configuration du site, des sections et des pages.
:::

:::card
#### PHP

Un paquet Composer assure la compilation et la vérification.
:::
::::
```
::::

### Onglets

::::example
````markdown
:::tabs
### Composer
```bash
composer require simai/docara:^3.0
```
### Archive
Téléchargez l’archive et décompressez-la dans un répertoire vide.
### Résultat
Le site se trouve dans le répertoire de sortie de la compilation.
:::
````
::::

### Code

::::example
`````markdown
````php {title="config/site.php" highlight=3 numbers}
return [
    'name' => 'Docara',
    'locale' => 'fr',
];
````
`````
::::

### Terminal

::::example
`````markdown
````bash {layout=terminal}
composer require simai/docara:^3.0
php vendor/bin/docara init .
php vendor/bin/docara build production
````
`````
::::

### Arborescence

::::example
```markdown
:::tree
- content
  - fr
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
::::

### Diagramme

::::example
```markdown
:::diagram {title="Publication d’une page de documentation" label="Le brouillon Markdown est compilé. Si les vérifications réussissent, la page est publiée. Sinon, corrigez les erreurs et relancez la compilation."}
flowchart LR
  draft[Brouillon Markdown] --> build(Compiler le site)
  build --> check{Vérifications réussies ?}
  check -->|oui| publish[Publier]
  check -->|non| fix[Corriger les erreurs]
  fix --> build
:::
```
::::

### Volet dépliable

::::example
```markdown
:::details
#### Que faire si la compilation s’arrête ?

Docara indique le code d’erreur, le fichier concerné et la correction à apporter. Modifiez le fichier et relancez la compilation.
:::
```
::::

### Alerte

::::example
```markdown
:::alert {type=info}
#### Bon à savoir

Poursuivez la procédure habituelle.
:::
```
::::
:::::

## Pour les équipes et les grands projets

::::grid {space=7 columns=3 gap=2}
:::card
:icon[translate]{size=2 container=square variant=tonal scheme=primary}

#### [Plusieurs langues](/fr/authoring/multilingual-site/)

Chaque langue a son propre dossier. Docara détecte les traductions devenues obsolètes et peut réserver la publication aux pages à jour.
:::

:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [Recherche sans serveur](/fr/settings/search/)

Docara construit l’index à la compilation. La recherche s’effectue dans le navigateur du lecteur, sans transmettre la requête à un serveur.
:::

:::card
:icon[dark_mode]{size=2 container=square variant=tonal scheme=primary}

#### [Préférences de lecture](/fr/settings/reader-preferences/)

Chaque lecteur peut choisir un thème clair ou sombre, la taille des caractères et la largeur du texte.
:::

:::card
:icon[fact_check]{size=2 container=square variant=tonal scheme=primary}

#### [Vérification avant publication](/fr/build/verify/)

Docara vérifie les liens, les fichiers et la recherche avant la publication. En cas d’erreur, le déploiement s’arrête.
:::

:::card
:icon[package_2]{size=2 container=square variant=tonal scheme=primary}

#### [Installation avec Composer](/fr/build/update/)

Docara est un paquet PHP, `simai/docara`, dont la version est enregistrée dans `composer.lock`. Une commande suffit pour le mettre à jour. En cas d’échec, la version précédente est restaurée.
:::

:::card
:icon[menu_book]{size=2 container=square variant=tonal scheme=primary}

#### [Documentation détaillée](/fr/start/)

Découvrez chaque bloc à travers un exemple interactif et apprenez à configurer, compiler et publier votre site.
:::
::::

## Travailler avec un agent d’IA

Vous pouvez utiliser Docara sans IA. Si vous rédigez avec Claude Code ou Codex, installez la compétence Docara : elle indique à l’agent les blocs disponibles, les règles du site et les commandes à exécuter pour vérifier son travail.

::::grid {columns=3 gap=2}
:::card
:icon[language]{size=2 container=square variant=tonal scheme=primary}

#### Traduire des pages

L’agent traduit les pages. Docara vérifie que leur structure est conservée et signale les traductions à actualiser lorsque l’original change.
:::

:::card
:icon[drive_file_move]{size=2 container=square variant=tonal scheme=primary}

#### Migrer du contenu

L’agent transforme un README, un dossier `docs/` ou des notes en pages Docara avec navigation et recherche.
:::

:::card
:icon[edit_note]{size=2 container=square variant=tonal scheme=primary}

#### Créer une page à partir d’une consigne

Demandez par exemple : « Ajoute une page d’installation avec un onglet par système d’exploitation. » L’agent composera la page avec les blocs disponibles.
:::
::::

:::container {width=full space=7}
[Installer la compétence Docara](/fr/start/ai-agent/). L’agent compile et vérifie le site. Vous choisissez quand le publier.
:::

## Questions fréquentes

:::details {layout=lines}
### Faut-il un serveur et une base de données ?

Non. Le site généré se compose de fichiers statiques HTML, CSS et JavaScript. PHP 8.2 ou ultérieur, Composer et Node.js 20 ou ultérieur servent uniquement à la compilation, sur votre ordinateur ou dans GitHub Actions.
:::

:::details {layout=lines}
### Puis-je créer autre chose que de la documentation ?

Oui. Les mêmes blocs permettent de créer une page de présentation, une fiche produit ou une galerie d’exemples. Le modèle `landing` est prévu pour les pages d’accueil.
:::

:::details {layout=lines}
### Comment mettre Docara à jour ?

Exécutez `php vendor/bin/docara upgrade`. Docara compile et vérifie votre site avec la nouvelle version dans un répertoire distinct avant de remplacer l’ancienne. Si la vérification échoue, la version en place est conservée.
:::

:::details {layout=lines}
### L’IA est-elle obligatoire ?

Non. Vous pouvez réaliser toutes les opérations en modifiant les fichiers et en exécutant les commandes habituelles. La compétence pour agents d’IA est facultative.
:::

:::details {space=7 layout=lines}
### Qu’est-ce qui distingue Docara de VitePress et Docusaurus ?

Docara s’installe avec Composer en tant que paquet PHP. Il intègre la recherche dans le navigateur, la vérification des liens avant publication et le suivi des traductions.
:::

:::surface {width=full tone=muted padding=xl space=0}
## Démarrez avec une phrase ou trois commandes

Demandez à l’agent de créer le site ou installez vous-même Docara. La compilation peut se faire sur votre ordinateur ou dans GitHub Actions.

:button[Confier le site à un agent]{href=/fr/start/ai-agent/} :button[Démarrage rapide]{href=/fr/start/quick-start/ variant=outline scheme=on-surface}
:::
