# Migrer un site existant

Pour migrer un site créé avec un autre générateur, créez un répertoire, puis transférez les contenus pris en charge par Docara. Comparez les deux sites avant de publier le nouveau. La conversion du site d’origine n’est pas automatique.

Si le projet utilise déjà Docara 2.x, vous pouvez conserver son répertoire. Suivez les instructions pour [passer de la version 2.x à la version 3.0](/fr/build/update/#passer-de-la-version-2-x-à-la-version-3-0).

## Étapes de migration

1. Notez la révision de départ, conservez une version fonctionnelle du site généré et dressez la liste des URL publiques.
2. Dans un répertoire vide, créez un projet avec `docara init`.
3. Transférez les fichiers Markdown et les ressources du projet. Reportez les réglages dans `docara.json`, `section.json` et `<page>.page.json`.
4. Enregistrez les anciennes URL publiques dans `redirects.json`.
5. Exécutez `build production`, puis `verify-static build_production`.
6. Ouvrez les deux sites en HTTP. Comparez les contenus, les chemins d’accès, les résultats de recherche, les thèmes et le rendu à différentes largeurs d’écran.
7. Sauvegardez le répertoire publié et testez la procédure de retour à la version précédente.

Les composants enregistrés et SIMAI Framework produisent l’interface du nouveau site. Vous pouvez laisser dans l’ancien projet son code, ses gabarits et sa chaîne de compilation front-end.

:::ui.alert
{"type":"info","variant":"default","title":"Les contenus se transfèrent explicitement","supporting-text":"La commande init crée un projet. Vous choisissez ensuite les fichiers à transférer depuis l’ancien répertoire.","closable":false,"aria-label":"Migration dans un nouveau répertoire"}

:::
