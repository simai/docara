---
description: Définitions des termes utilisés dans la documentation et les diagnostics de Docara, dont lock, manifest, preset, composant Smart et rapport de génération.
tags: [glossaire, terminologie, définitions, lock, manifest, preset]
---

# Glossaire

Les fichiers de configuration et les messages d’erreur de Docara emploient certains termes en anglais. Ce glossaire donne leur équivalent en français et renvoie aux guides qui les expliquent en contexte. Les autres pages de référence figurent dans le [répertoire de référence](/fr/reference/).

## Projet et configuration

- **Modèle de projet (template)**. Ensemble de fichiers à partir duquel `docara init` crée un projet, par exemple `minimal` ou `showcase`. Voir [Modèles et environnement de développement](/fr/start/templates/).

- **Métadonnées de la page (front matter)**. Bloc délimité par deux lignes `---` au début d’un fichier Markdown. Il peut contenir le titre, la description, les étiquettes et quelques autres clés. Voir [Métadonnées de la page](/fr/authoring/markdown/#métadonnées-de-la-page).

- **Fichier de configuration de page (sidecar, `<page>.page.json`)**. Fichier JSON facultatif placé à côté d’une page Markdown. Ses réglages s’appliquent exclusivement à cette page. Voir [Site, section et page](/fr/settings/levels-and-inheritance/).

- **Préréglage de page (preset)**. Le préréglage `docs` présente la documentation avec un menu et un sommaire. Le préréglage `landing` crée une page de présentation sans ces deux éléments. Voir [Deux présentations](/fr/settings/layout-and-regions/#deux-présentations).

- **Réinitialisation (`$reset`)**. Clé qui efface les valeurs héritées dans une branche de la configuration. Voir [Exemples d’héritage et de réinitialisation](/fr/settings/levels-and-inheritance/#exemples-d-héritage-et-de-réinitialisation).

- **Schéma (schema)**. Schéma JSON auquel doit se conformer un fichier de configuration. Chaque fichier indique son schéma dans le champ `schema`. Voir [Schémas JSON](/fr/reference/schemas/).

- **Route et slug**. La route est le chemin d’accès à une page du site. Elle reprend par défaut le chemin du fichier Markdown. Le champ `slug` dans le fichier de configuration de la page permet de choisir un autre chemin. Voir [Navigation](/fr/authoring/navigation/).

- **base_url et site_url**. Le premier paramètre est le chemin sous lequel le serveur héberge le site. Le second est son adresse publique complète. Voir [Adresse du site et moteurs de recherche](/fr/settings/site-address/).

- **Locale et langue de repli (fallback)**. Une locale identifie la langue du site par une étiquette BCP 47 telle que `ru`, `en` ou `fr-CA`. La langue de repli fournit les libellés d’interface manquants. Voir [Site multilingue](/fr/authoring/multilingual-site/).

- **Appartenance des fichiers (ownership)**. Le fichier `.docara/engine/ownership.json` indique les fichiers gérés par le paquet Docara (**package-owned**) et ceux gérés par le projet (**project-owned**). Une mise à jour de Docara modifie uniquement les fichiers du paquet. Voir [Mettre à jour Docara](/fr/build/update/).

- **Redirection (redirect)**. Page accessible à une ancienne adresse qui conduit le lecteur à la nouvelle. Voir [Redirections](/fr/authoring/redirects/).

## Composants et interface

- **SIMAI Framework**. Bibliothèque de composants d’interface utilisée par Docara pour générer le site. Le paquet Docara inclut une version précise de la bibliothèque.

- **Fichier de verrouillage du Framework (Framework lock, `simai-framework.lock.json`)**. Il consigne la version exacte de SIMAI Framework, les descriptions de ses composants et les empreintes des fichiers utilisés par le site. Voir [Fichier de verrouillage du Framework](/fr/reference/framework-lock/).

- **Manifeste (manifest)**. Description structurée d’un composant Smart, qui en précise les paramètres, les états, les gabarits, les ressources et la version. Docara s’en sert pour vérifier les appels au composant pendant la génération. Voir [Composants Smart](/fr/development/smart-components/).

- **Composant Smart**. Élément d’interface autonome doté d’un manifeste, par exemple `ui.button` ou `docara.navigation`. Voir [Composants Smart ui.*](/fr/components/simai-framework/smart-ui/).

- **Composant Docara typé (typed)**. Bloc Docara doté d’une syntaxe définie et de paramètres vérifiés, par exemple `:::card` ou `:::steps`. Un **composant en ligne (inline)** s’insère directement dans le texte, comme `:badge[...]`. Voir [Modèle de composants](/fr/start/component-model/).

- **Propriétés et emplacements (props et slots)**. Les propriétés fournissent des valeurs nommées au composant, par exemple `type=info`. Les emplacements accueillent du contenu imbriqué, comme le texte d’un bouton. Docara vérifie les deux à partir de la description du composant.

- **Espace de noms et fournisseur (namespace et provider)**. L’espace de noms préfixe le nom d’un composant, par exemple `ui.`, `docara.` ou le nom du projet. Le fournisseur est responsable de tous les composants portant ce préfixe. Voir [Composants Smart](/fr/development/smart-components/).

- **Moteur de rendu (renderer)**. Partie du générateur qui transforme du Markdown ou un appel de composant en HTML.

- **Markdown natif (Native Markdown)**. Syntaxe Markdown ordinaire pour écrire des titres, listes, liens, tableaux, blocs de code et notes de bas de page sans utiliser de composants.

- **État du composant (lifecycle)**. L’état `supported` désigne un composant disponible. Les composants encore en attente d’admission ont l’état `admission_pending`, `framework_gap` ou `deferred`. Voir [Catalogue des composants](/fr/components/).

- **Admission d’un composant (admission)**. Vérification qui autorise l’utilisation d’un composant SIMAI Framework dans Docara. Sa description, ses paramètres, ses gabarits et ses exemples sont comparés à la version verrouillée du Framework. Avant son admission, le composant porte l’état `admission_pending`.

- **Mise en page (layout)**. Organisation des régions et de leur contenu. Les cinq **régions (regions)** sont `header`, `sidebar`, `main`, `outline` et `footer`. Une région contient des **sections (sections)**, qui contiennent à leur tour des **blocs (blocks)**. Voir [Mise en page et régions](/fr/settings/layout-and-regions/).

- **View Tree**. Arborescence de balisage d’une mise en page ou d’une section. Docara peut la valider, car elle utilise uniquement des balises, des attributs et des utilitaires SIMAI Framework autorisés. Voir [Composition de l’interface](/fr/development/composition/).

- **Vue (view)**. Variante de rendu enregistrée pour un composant ou une section. Elle peut prendre la forme d’un gabarit ou d’une arborescence de balisage. Par exemple, `docara.navigation` possède les vues `header`, `tree` et `compact`. Voir [Composition de l’interface](/fr/development/composition/).

- **Interface commune du site (shell)**. Éléments qui entourent le texte de la page, notamment l’en-tête, le menu, le sommaire, la recherche et le pied de page. Le projet peut les remplacer au moyen de liaisons. Voir [Éléments de l’interface commune](/fr/development/composition/#éléments-de-l-interface-commune).

- **Liaison de données (binding)**. Source de données destinée à un composant Smart de l’interface commune, par exemple l’arborescence du menu transmise à `docara.navigation`.

- **Atlas**. Inventaire des mises en page, sections, blocs, vues et liaisons accessibles dans le projet. La commande `docara atlas` en affiche le contenu. Voir [Composition de l’interface](/fr/development/composition/).

- **Hero et Surface**. Le premier composant présente la bannière d’accueil d’une page de présentation. Le second crée un bandeau autour d’une partie de la page. Une **surcouche (overlay)** assombrit l’image d’arrière-plan pour que le texte reste lisible. Voir [Bannière d’accueil](/fr/components/layout/hero/) et [Bandeau](/fr/components/layout/surface/).

## Génération et vérification

- **Environnement de génération (environment)**. Nom qui suit la commande `build`, par exemple `local` ou `production`. Docara écrit le résultat dans `build_<environnement>`. La production est le site public en service. La préproduction (staging) est sa copie de vérification avant déploiement. Voir [Générer le site](/fr/build/php-only/).

- **Ressource (asset)**. Fichier chargé par une page en plus du HTML, comme une feuille de style, un script, une police ou une image. Docara copie les ressources utilisées dans le site généré et enregistre leurs empreintes.

- **Environnement d’exécution (runtime)**. Feuilles CSS et scripts JavaScript de SIMAI Framework et de ses composants utilisés dans le navigateur du lecteur. Le fichier de verrouillage du Framework en fixe la version exacte.

- **Révision (revision)**. Version précise du code source identifiée par l’empreinte d’un commit Git. Le fichier de verrouillage du Framework fixe les révisions de SIMAI Framework.

- **Artefact (artifact)**. Résultat d’une étape de livraison ou de génération. Il peut s’agir des fichiers d’un composant distribué avec le Framework, du plan d’une page ou du document qui la représente.

- **Adresse canonique (canonical)**. Adresse de référence d’une page pour les moteurs de recherche. Docara l’inscrit dans chaque page et produit une adresse absolue lorsque `site_url` est défini. Voir [Adresse du site et moteurs de recherche](/fr/settings/site-address/).

- **Rapport de génération (receipt)**. Fichier interne qui indique ce que Docara a généré et à partir de quelles sources. Il se trouve à côté du site généré, dans `build_<environnement>.docara/`. Les commandes `verify-static`, `build --page` et `inspect` consultent ces rapports.

- **Plan résolu d’une page (resolved page plan)**. Configuration effective de la page après application de l’héritage, accompagnée de l’origine de chaque réglage. Voir [Plan d’une page après génération](/fr/reference/schemas/#plan-d-une-page-après-génération).

- **Origine d’une valeur (provenance)**. Indication du fichier qui a défini un réglage donné. Voir [Retrouver l’origine d’une valeur](/fr/settings/levels-and-inheritance/#retrouver-l-origine-d-une-valeur).

- **Composition Recipe et Composition Document**. Le premier décrit la page à construire pour le générateur de SIMAI Framework. Le second contient l’arborescence de page que ce générateur renvoie. Voir [Architecture](/fr/development/architecture/).

- **verify-static**. Commande qui vérifie le répertoire généré, notamment les pages, les liens, les ancres, les ressources, la recherche et les rapports de génération. Voir [Vérifier le site généré](/fr/build/verify/).

- **Arrêt en cas d’erreur (fail closed)**. Si les données sont incorrectes, la génération s’arrête au lieu d’interpréter l’intention de l’auteur. Voir [Sécurité](/fr/reference/security-and-errors/).

- **Empreinte (SHA-256)**. Valeur calculée à partir du contenu d’un fichier. Docara l’utilise pour détecter les modifications.

## Développement

- **Simulation et application par empreinte (dry-run et hash-bound apply)**. La commande présente d’abord un plan de modification et son identifiant, puis applique ce plan précis. Si les fichiers d’entrée ont changé, elle refuse de l’appliquer. Voir [SDK pour les développeurs et les agents IA](/fr/development/developer-sdk/).

- **Aperçu (preview)**. Génération d’une page, d’une région ou d’un composant à des fins de vérification dans le répertoire `.docara-preview/`. Cet aperçu ne fait pas partie du site publié. La commande `verify-static` le rejette. Voir [Prévisualisation](/fr/development/composition/#prévisualisation).

- **Exemple de référence (fixture)**. Exemple vérifiable d’appel à un composant que les tests utilisent pour comparer le résultat obtenu au résultat attendu.

- **SDK et MCP**. Le SDK fournit aux développeurs et aux agents IA les commandes `inspect`, `schema`, `scaffold`, `validate`, `preview`, `test` et `qa`. L’adaptateur facultatif expose ces mêmes commandes via le protocole MCP. Voir [SDK pour les développeurs et les agents IA](/fr/development/developer-sdk/).
