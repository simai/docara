---
description: "Comprendre les composants Smart : responsables des espaces ui.*, docara.* et des composants du projet, déclaration, vérification et intégration."
---

# Composants Smart

Un composant Smart est un élément d’interface portable. Sa description (`manifest.json`), ses vues, son modèle, ses styles et ses scripts sont vérifiés à la compilation. Tous les composants suivent le même parcours :

```text
Markdown -> typed Document IR -> renderer registry
-> SmartComponentGateway -> DeclarativePageRenderer -> PageBuilder
```

Docara ne déduit pas le mode de rendu du nom du composant. Le registre des fournisseurs identifie le responsable de l’espace de noms. Le point d’entrée commun, `SmartComponentGateway`, vérifie ensuite la description, la vue, le préréglage, les paramètres, le modèle et les fichiers. Toute valeur inconnue ou dangereuse interrompt la compilation.

## Responsables des composants

| Espace de noms | Fournisseur | Rôle |
| --- | --- | --- |
| `ui.*` | version de SIMAI Framework fixée dans `simai-framework.lock.json` | composants Smart de SIMAI Framework |
| `docara.*` | paquet Docara (`docara.package`) | interface commune et navigation de Docara |
| espace de noms du projet | `project.<namespace>` | composants propres à un site |

`ui.alert`, `ui.button`, `docara.brand`, `docara.navigation`, `docara.toc` et `docara.preferences` passent par le même point d’entrée. Les anciens noms `docara.header` et `docara.outline` sont déclarés comme alias dans la description du composant.

## Composant du projet

Déclarez un espace de noms dans `docara.json` :

```json
{"smart":{"namespace":"project"}}
```

Les composants du projet résident exclusivement dans `smart/`. Les paramètres et le Markdown ne peuvent désigner ni classe PHP, ni fonction, ni chemin de modèle.

```text
smart/project.notice/
├── manifest.json
├── view/default.json
├── template/default.php
└── assets/notice.css
```

`manifest.json` suit le format des composants Smart de SIMAI Framework. Le modèle `docara init --template=showcase --lang=ru` contient des exemples prêts à l’emploi, dont `project.notice`. Le modèle minimal n’a pas de dossier `smart/`. Le tutoriel [Votre premier composant de projet](/fr/start/first-component/) détaille la création. En Markdown, l’appel se présente ainsi :

```markdown
:::project.notice
{"title":"Composant du projet","text":"Généré par la chaîne de compilation commune."}
:::
```

Un nouveau composant `project.*` ne nécessite aucune modification du code de Docara. La compilation s’arrête en cas de nom dupliqué, d’espace de noms réservé à un autre fournisseur, de lien symbolique dans le dossier ou de chemin qui en sort via `..`. Une vue, un préréglage, un paramètre, un modèle ou un fichier inconnu provoque également un arrêt.

### Exemples du modèle de projet

Après `docara init --template=showcase --lang=ru`, la page `/ru/project-demos/` présente deux composants du projet. Le modèle de démonstration est fourni en russe :

- `project.install-builder` compose une commande Composer à partir de champs `ui.input` et `ui.checkbox` et permet de la copier ;
- `project.product-configurator` calcule un prix de démonstration dans le navigateur. Les options de la liste `ui.dropdown` sont des enfants `ui.list-item` avec `type=text` dans le slot `options`.

La vue `default` des deux composants est en anglais. `view/ru.json` contient les textes russes. La page du modèle sélectionne cette vue avec `"view":"ru"`.

Ces exemples ne contactent aucun serveur, ne passent pas de commande, ne prélèvent aucun paiement et n’exécutent aucun programme. Les alias `project.install_builder` et `project.product_configurator` sont admis, mais les noms principaux utilisent un trait d’union. Les quatre composants du Framework passent par le registre et le point d’entrée communs. Avant de produire le HTML, Docara vérifie leur description, leur modèle, leurs fichiers et leur comportement dans le navigateur par rapport à la révision fixée.

Dans ce contexte, `ui.list-item` est autorisé uniquement comme option textuelle d’un `ui.dropdown`. Les icônes, avatars, badges et éléments `ui.list-item` autonomes ne sont pas pris en charge. Un tableau `items`, du balisage personnalisé ou une copie du composant ne peuvent pas remplacer les options.

### Choix de la vue

La règle est la même pour tous les fournisseurs. Une vue `view` explicite est prioritaire. À défaut, le préréglage `preset` choisit la vue. Si les deux manquent, Docara utilise `default`. Ces choix sont des données du composant : ajouter un composant ou une variante ne nécessite aucune condition supplémentaire dans le moteur.

## Modèle et fichiers du composant

Un modèle est un fichier PHP ordinaire. Docara lui transmet les variables du format Smart de SIMAI Framework 5 sans introduire un autre langage de modèles.

| Variable | Contenu |
| --- | --- |
| `$id` | identifiant du nœud, sous forme de chaîne |
| `$smart` | nom complet du composant |
| `$manifest` | description vérifiée, sous forme de tableau |
| `$view` | vue sélectionnée, sous forme de tableau |
| `$preset` | préréglage choisi ou tableau vide |
| `$props` | paramètres vérifiés de l’appel, sous forme de tableau |
| `$childrenHtml` | HTML final des composants enfants, sous forme de chaîne |
| `$slot` | nom du slot ou chaîne vide |

Échappez les paramètres avant affichage, par exemple avec `<?= htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>`. L’ancien objet `$view` et `SmartTemplateContext` sont réservés aux anciens modèles internes du paquet Docara.

Un modèle du projet est du code de confiance fourni par un développeur. Son chemin résulte exclusivement du dossier du composant et des déclarations du manifeste et de la vue. Déclarez aussi les styles et scripts dans `manifest.json`. Docara vérifie leur présence puis les joint aux pages avec les autres ressources de compilation.

Les libellés d’interface proviennent de `content/<language>/lang.json`, le texte des pages du Markdown. La description du composant et les paramètres du projet ne servent pas de source à la documentation.

### Format du composant

Le format se nomme `sf.smart_artifact_abi`, version `1.0.0`, avec l’identifiant de compatibilité `sf-smart-artifact-abi-v1`. Il relève de SIMAI Framework. L’ancien nom `sf5.smart.artifact.v1` désigne seulement l’ancienne disposition des fichiers. La révision fixée `b3cdff87563ff78e7eddf044048a4b298fc69036` suit les mêmes règles pour les vues, préréglages, slots et l’hydratation dans SIMAI Framework 5 et Docara.

`docara schema smart --json` renvoie tel quel le schéma `smart.manifest.schema.json` de SIMAI Framework. Vous pouvez l’utiliser directement pour contrôler le `manifest.json` généré. Les exigences supplémentaires de Docara sont vérifiées par les règles `docara.smart_admission.v1`. `inspect smart ... --json` décrit le format de la même manière pour `ui.*`, `docara.*` et les composants du projet. Les champs `provider_adapter` et `template_abi` indiquent comment le fournisseur a intégré le composant.

## Vérification

```bash
docara doctor
docara inspect smart project.notice --json
docara validate smart project.notice
docara build production
docara verify-static build_production
```

Commencez par préparer un plan avec `docara scaffold smart project.name --dry-run`, puis appliquez-le avec `docara scaffold --apply=<plan_id>`. Voir le [SDK pour les développeurs et les agents IA](/fr/development/developer-sdk/).

Une compilation complète et une compilation de page (`--page`) utilisent le même constructeur. Après un changement d’adresse de page, reconstruisez tout le site. Le seul texte d’une page existante peut être recompilé séparément.

## Intégrer un composant de SIMAI Framework

Cette procédure concerne le développement du moteur. Une modification du parseur Markdown, d’un schéma ou du catalogue ne suffit pas à rendre disponible un nouvel appel `:::ui.*`. L’admission dépend du fichier de verrouillage exact `simai-framework.lock.json`.

Vérifiez d’abord si le Markdown ordinaire ou un bloc Docara existant suffit (voir [Étendre les fonctionnalités](/fr/development/#étendre-les-fonctionnalités)). Ensuite :

1. Ajoutez la description du composant conformément au schéma public `sf.smart_artifact_abi` / `smart.manifest.schema.json`, avec les paramètres, la méthode de rendu et la révision immuable des sources.
2. Inscrivez la description dans le verrou de SIMAI Framework avec la révision du fournisseur et le SHA-256.
3. Listez tous les fichiers nécessaires, y compris les dépendances transitives.
4. Ajoutez les indications spécifiques à Docara sous `resources/component-catalog/smart/`. Elles peuvent restreindre la description du composant, sans l’élargir.
5. Ajoutez des tests positifs et négatifs couvrant paramètres, contraintes, dépendances et verrouillage de version.
6. Vérifiez dans le navigateur le comportement, le clavier, les thèmes, les différentes largeurs d’écran et l’accessibilité.
7. Rédigez une page de documentation en Markdown et un exemple de test distinct. Le texte de la page ne va ni dans la description du composant ni dans `lang.json`.

Chaque fichier requis par la description doit figurer au plan de chargement ou être exclu par une règle Docara pour une raison précise. `verify-static` compare chaque fichier du Framework publié au verrou : chemin, type, SHA-256 et exhaustivité de l’ensemble. Avant le nettoyage de l’ancienne compilation, Docara vérifie le contenu des fichiers fixés et la couverture de toutes les dépendances des composants admis.

Le noyau et les utilitaires du Framework sont publiés séparément avec les chemins du dossier source `distr`, afin que le noyau retrouve ses éléments sans requête réseau. La présence d’un fichier dans ce dossier ne vaut pas admission : il faut une description acceptée et des règles Docara. Les gestionnaires serveur, les liaisons de données et l’exécution d’actions des paquets commerciaux SIMAI sont exclus de Docara. Le catalogue lisible par machine indique cette restriction.

### Lire le catalogue des composants

`authoring.parameters` décrit les paramètres écrits par l’auteur, avant leur résolution pour le modèle. `required: false` signifie seulement que le paramètre est facultatif. Un `default` apparaît si `atlas.example_props` prévoit une valeur précise. Sinon le paramètre reste absent tant qu’il n’est pas fourni ou défini par un préréglage. `preset` est un paramètre facultatif distinct. `validation` contient les règles pour les chaînes et les nombres. `mirrors` indique quelle propriété associée est remplie automatiquement, par exemple le nom accessible. `authoring.constraints` reprend intégralement `allowed_combinations` et `requires` pour permettre au développeur ou à l’agent IA de détecter les combinaisons incompatibles.

La compilation exige une correspondance exacte entre les fiches du catalogue et les descriptions admises par le verrou. Un fichier supplémentaire, une description absente, une empreinte différente ou une révision flottante interrompt la compilation. Le schéma `docara.component_call.v1` vérifie uniquement la forme d’un appel `ui.*`. Il ne décide pas de son admission.

Les fiches Docara ne peuvent pas relever le statut d’un composant ni élargir son nom, sa catégorie ou ses états. Un composant pris en charge doit être marqué `safe_to_suggest` et `safe_to_render`. Ses états reprennent ceux de la description dans le même ordre, sauf les exclusions déclarées dans `consumer_policy.excluded_states`. Chaque exclusion correspond à une paire propriété-valeur interdite, elle-même contrôlée par le schéma. La description du comportement provient des règles de Docara.

Les appels, paramètres et exemples pris en charge figurent dans la [référence des composants](/fr/components/).

### Consigner un besoin en attente

Si le rendu ou les éléments requis pour l’admission ne sont pas prêts, ajoutez sous `resources/component-catalog/requirements/` une fiche non exécutable portant le statut `admission_pending`, `framework_gap` ou `deferred`. Indiquez le responsable, la raison, une solution provisoire et une condition d’admission. La fiche rend le besoin visible sans autoriser l’appel.

Une fiche de besoin ne devient jamais `supported` sur place. Quand la fonctionnalité est prête, supprimez la fiche. La fonctionnalité provient alors de sa propre source : profil Markdown, description d’un bloc Docara ou fiche Smart avec admission exacte dans le verrou. Elle doit disposer d’un mode de rendu, de tests, d’une documentation et d’un exemple de test. Le fichier généré `_docara/component-catalog.json` ne remplace pas le registre principal de SIMAI Framework et ne confirme pas la possibilité de publier. L’ancien schéma de description v1 reste dans les fichiers internes à titre de compatibilité uniquement.
