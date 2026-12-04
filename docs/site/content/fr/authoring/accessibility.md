---
description: Découvrez les fonctions d’accessibilité de Docara et vérifiez les images, les liens, les titres et les tableaux de vos pages.
tags: [accessibilité, a11y, lecteur-d-écran, clavier]
---

# Accessibilité

Le site doit rester utilisable au clavier, avec un lecteur d’écran, en gros caractères ou sans animations. Docara prend en charge une partie de ces besoins. Le reste dépend de la rédaction du contenu.

## Fonctions intégrées à Docara

- **Structure.** L’en-tête, la navigation, le contenu principal, le sommaire latéral et le pied de page utilisent `header`, `nav`, `main`, `aside` et `footer`. Chaque menu porte un nom distinct. Un lecteur d’écran peut passer directement d’une région à une autre.
- **Accès direct au contenu.** Au premier appui sur Tab, un lien apparaît pour placer le focus sur le texte, après l’en-tête et le menu.
- **Page actuelle.** Le menu et le fil d’Ariane identifient la page actuelle avec `aria-current`.
- **Langue.** Les attributs `lang` et `dir` indiquent la langue et le sens d’écriture de la page. Le lecteur d’écran peut ainsi choisir la prononciation appropriée.
- **Clavier.** Les menus, onglets, volets dépliables, préférences de lecture et boutons de copie sont utilisables au clavier et affichent le focus. Consultez la rubrique Accessibilité de chaque composant.
- **Réduction des animations.** Si le système du lecteur demande moins de mouvement, Docara désactive les animations et le défilement fluide. L’effet de fond de la page d’accueil affiche une image fixe.
- **Taille du texte et thème.** Les [préférences de lecture](/fr/settings/reader-preferences/) permettent d’agrandir les caractères et de choisir un thème clair ou sombre. Les tailles en pourcentage respectent les réglages du navigateur.

## Responsabilités de l’auteur

| Élément | Recommandation |
| --- | --- |
| Texte de remplacement des images | Décrivez entre crochets le contenu et la fonction de l’image : `![Étapes de compilation : Markdown, validation et site généré](scheme.webp)`. Pour une image décorative, laissez les crochets vides : `![](…)`. |
| Texte des liens | Nommez la destination, par exemple « Ouvrir le démarrage rapide ». Évitez « ici » ou « en savoir plus ». |
| Titres | Utilisez un seul `#` par page puis `##` et `###`, sans sauter de niveau. Les lecteurs d’écran s’en servent pour construire un sommaire. |
| Tableaux | Donnez le nom des colonnes sur la première ligne. Évitez les tableaux pour mettre du texte en colonnes. |
| Couleur | Associez un texte ou une icône à la couleur. « Le bouton rouge » ne suffit pas si le lecteur ne distingue pas les couleurs. |
| Audio et vidéo | Fournissez des sous-titres ou une transcription à proximité. |
| Libellés des composants | Renseignez `label` pour les exemples et les contenus intégrés, et `title` pour les diagrammes. Le cadre a ainsi un nom pour les lecteurs d’écran. |

## Vérifier l’accessibilité

**Rapport de qualité.** `docara qa report` repère les images sans description, les liens vagues comme « ici », les ruptures dans la hiérarchie des titres, les tableaux sans en-tête et l’absence de langue déclarée. Les codes sont expliqués dans les [erreurs de qualité de la documentation](/fr/reference/errors/quality/#accessibilité).

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
```

**Essai manuel.** Parcourez la page au clavier avec Tab, Maj+Tab, Entrée, Espace et les flèches dans les menus et les onglets. Vérifiez que le focus est visible et que toutes les zones sont accessibles. Activez un lecteur d’écran (VoiceOver sous macOS ou iOS, NVDA sous Windows ou TalkBack sous Android) et écoutez le début de la page. Essayez les deux thèmes et une grande taille de caractères.

Cette relecture permet d’évaluer des aspects que les contrôles automatiques ne peuvent pas juger, comme la clarté d’un texte de remplacement ou la cohérence de l’ordre de lecture.

## Voir aussi

- [Qualité de la documentation](/fr/authoring/documentation-quality/)
- [Préférences de lecture](/fr/settings/reader-preferences/)
- [Figure](/fr/components/images-and-files/figure/) : description et légende d’une image.
- [Codes du rapport de qualité](/fr/reference/errors/quality/)
