# Développer Docara

Le [parcours pour les développeurs et les agents IA](/fr/development/developer-sdk/#pas-à-pas) montre comment trouver une fonctionnalité, préparer un plan, prévisualiser le résultat, simuler la modification sans écrire (`dry-run`), appliquer le plan à partir de son empreinte et vérifier le résultat. Toutes les étapes utilisent les mêmes services internes de Docara.

Cette section s’adresse aux personnes qui développent le moteur. Pour un site ordinaire, vous n’avez pas à modifier le thème : les outils du [démarrage rapide](/fr/start/quick-start/) suffisent, à savoir PHP, Composer et Node.js 20 ou ultérieur.

## Guides

- [Commencer à développer Docara](/fr/development/getting-started/)
- [Architecture](/fr/development/architecture/)
- [Composition de l’interface](/fr/development/composition/) – y compris les mises en page et les blocs propres au projet
- [Composants Smart](/fr/development/smart-components/)
- [SDK pour les développeurs et les agents IA](/fr/development/developer-sdk/)
- [Tests](/fr/development/testing/)
- [Exemples pour les développeurs](/fr/development/examples/)

## Étendre les fonctionnalités

Examinez d’abord le Markdown standard, puis les composants typés de Docara et enfin les composants Smart de la version de SIMAI Framework fixée dans le projet. S’il n’existe pas encore de contrat exécutable, consignez le besoin avec une solution de repli sûre. Chaque changement doit respecter le schéma, la description du composant (son manifeste), la révision exacte, les tests négatifs et la vérification dans le navigateur.

Choisissez la solution la plus simple qui réponde au besoin. La présence d’un composant Smart dans le Framework ne justifie pas à elle seule son adoption.

### 1. Examiner les possibilités de Markdown

Utilisez le Markdown standard si un titre, du texte, un lien, une liste, une citation, un bloc de code, une image ou un petit tableau suffit.

Toute extension du Markdown standard doit s’accompagner de tests d’analyse et de rendu, d’une documentation et d’un exemple de test. N’autorisez pas le HTML brut pour contourner une fonctionnalité manquante.

### 2. Ajouter un composant typé de Docara

Un composant typé convient à un bloc récurrent qui a un sens propre et dont PHP produit toujours le même rendu : `card`, `steps`, `cta`, `features` ou `columns`, par exemple.

1. Ajoutez une description dans `resources/component-catalog/typed/`.
2. Associez le nouvel identifiant du moteur de rendu à un numéro de version.
3. Décrivez précisément la syntaxe autorisée et ses contraintes.
4. Ajoutez un exemple de test et des tests de rendu couvrant un appel valide et le rejet d’un appel incorrect.
5. Créez une page Markdown pour le composant et vérifiez-la avec le même PageBuilder.

Le moteur de rendu utilise uniquement les utilitaires et les composants vérifiés de SIMAI Framework, sans créer de système graphique distinct.

### 3. Admettre un composant Smart

L’admission est nécessaire lorsqu’il faut un composant précis de SIMAI Framework avec son comportement dans le navigateur.

1. Obtenez du responsable du composant un manifeste indiquant ses paramètres, ses états et une révision immuable.
2. Fixez dans le fichier de verrouillage du Framework les révisions du fournisseur et du dépôt source, les ressources et leurs empreintes SHA-256.
3. Ajoutez uniquement des métadonnées Docara qui restreignent le contrat.
4. Vérifiez paramètres, contraintes, présence de toutes les dépendances, thèmes, utilisation au clavier, adaptation aux écrans et accessibilité.
5. Ajoutez une page Markdown et un exemple de test distincts. Le texte public reste dans la documentation, hors du manifeste, des paramètres et de `lang.json`.

Les métadonnées Docara ne peuvent ni élargir le manifeste ni relever à elles seules le statut du composant. Les conditions détaillées figurent sous [Intégrer un composant de SIMAI Framework](/fr/development/smart-components/#intégrer-un-composant-de-simai-framework).

### 4. Consigner le besoin

Si le moteur de rendu, le manifeste, les ressources ou la validation manquent encore, ajoutez une fiche non exécutable dans `resources/component-catalog/requirements/`.

Indiquez :

- le responsable ;
- la raison de l’indisponibilité ;
- une solution de repli sûre ;
- un critère d’admission vérifiable ;
- le statut réel : `admission_pending`, `framework_gap` ou `deferred`.

La fiche rend visible la fonctionnalité manquante sans permettre son appel.

### Déclarer une fonctionnalité prête

Une fiche de besoin ne peut pas être simplement passée à `supported`.

1. Supprimez la fiche de besoin.
2. Ajoutez l’entrée exécutable à sa source : capacités du Markdown standard, descriptions des composants typés ou métadonnées Smart avec admission pour la version fixée.
3. Ajoutez un moteur de rendu, des tests, une page de documentation et un exemple de test.
4. Vérifiez la page Markdown, le catalogue lisible par machine, le contrôle de compilation et le comportement dans les navigateurs.
5. Déclarez uniquement le statut de cette fonctionnalité.

La validation d’une seule entrée ne vaut pas validation d’une livraison de Docara ou des autres composants.
