# Rédiger des pages

Les fichiers du projet sont la source de référence de Docara. Les pages sont structurées et rédigées en Markdown. Les fichiers JSON configurent le site, les sections et les pages. À la compilation, Docara en tire le HTML, l’index de recherche et les registres de vérification.

:::card
## Une règle simple

Commencez en Markdown standard. Ajoutez du JSON pour modifier la présentation ou la navigation. Si Markdown ne suffit pas, choisissez un composant et reprenez l’appel donné sur sa page de référence.

:::

## Étapes de rédaction

1. [Rédigez une page en Markdown](/fr/authoring/markdown/) : titres,
   listes, liens, tableaux, code et métadonnées.
2. [Organisez les pages dans le menu](/fr/authoring/navigation/) : sections, ordre,
   pages masquées et navigation supérieure.
3. Pour publier dans plusieurs langues, créez
   [un site multilingue](/fr/authoring/multilingual-site/).
4. Si l’adresse d’une page change,
   [déclarez une redirection](/fr/authoring/redirects/).
5. Si nécessaire, activez la vérification des
   [profils de page](/fr/authoring/page-profiles/) et le
   [suivi de la documentation](/fr/authoring/documentation-tracking/).
6. Si Markdown ne suffit pas, [choisissez un composant](/fr/components/).
7. Vérifiez que les pages sont [accessibles à tous les lecteurs](/fr/authoring/accessibility/).
8. Ajustez la présentation dans la [configuration du site](/fr/settings/), puis
   [compilez et vérifiez le résultat](/fr/build/verify/).

## Modifier les fichiers sources

Le répertoire `build_*`, les registres de `build_*.docara/` (`resolved-page-plans.json`,
`redirects.json` et autres) et `_docara/component-catalog.json` sont régénérés
à chaque compilation. Pour corriger le résultat, modifiez la source Markdown ou JSON, puis recompilez.

## Documentation et pages de présentation

Les pages de documentation (`docs`) et de présentation (`landing`) partagent le même format de contenu, la même version de SIMAI Framework et les mêmes règles de sécurité. Leur disposition diffère : la documentation offre un menu et un sommaire, tandis que la page de présentation donne toute la place au contenu. Consultez [Mise en page et régions](/fr/settings/layout-and-regions/).
