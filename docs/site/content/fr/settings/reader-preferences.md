---
description: "Préférences de lecture : thème, caractères, largeur, densité, sommaire et mode lecture. Configuration dans docara.json et stockage des choix du lecteur."
tags: [préférences, lecture, thème, caractères, mode-lecture]
---

# Préférences de lecture

La roue dentée à droite de l’en-tête ouvre les préférences. Le composant Smart `docara.preferences` utilise `sf-settings` de SIMAI Framework pour afficher le menu sous le bouton, par-dessus la page.

Le menu propose par défaut quatre réglages : Thème, Taille des caractères, Largeur de page et Densité. Si le site offre plusieurs couleurs, Couleur apparaît après Thème. Chaque ligne indique la valeur actuelle sous le nom du réglage. Sélectionnez-la pour voir les options dans le même menu, avec la valeur choisie en surbrillance et une flèche de retour. Dès que vous choisissez une option, elle s’applique et le menu revient à la liste actualisée. Aucune validation supplémentaire n’est nécessaire.

À l’ouverture du menu au clavier, le focus passe à la première ligne. Les flèches haut et bas parcourent la liste. Entrée ou Espace ouvre les options du réglage. Depuis les options, Échap revient à la liste. Depuis la liste, Échap ferme le menu et rend le focus à la roue dentée. Vous pouvez aussi fermer le menu en cliquant à nouveau sur la roue ou en dehors du menu.

## Présentation des préférences

Choisissez le type de présentation avec `reader_preferences.view` :

| Valeur | Présentation |
| --- | --- |
| `menu` | Menu SIMAI Framework (`sf-settings`) sous la roue dentée. Chaque ligne indique la valeur actuelle et ouvre ses options dans le menu. **Valeur par défaut.** |
| `side-panel` | Panneau à droite sur toute la hauteur, avec assombrissement de la page en arrière-plan. |

Le panneau latéral utilise le même `sf-settings` en mode panneau. Chaque réglage affiche son nom et toutes ses options, avec la valeur choisie en surbrillance. Le bouton Réinitialiser les préférences se trouve en bas. Les flèches sélectionnent la valeur d’un réglage, tandis que `Tab` passe au suivant. `sf-modal` gère la boîte de dialogue, le focus et la fermeture avec `Échap`.

## Thème

Trois options sont proposées :

- **Suivre le système** reprend la préférence de l’appareil.
- **Clair** conserve le thème clair.
- **Sombre** conserve le thème sombre.

## Couleur

Cette ligne apparaît si l’auteur définit des options dans `theme.choices`. Consultez [Couleurs proposées au lecteur](/fr/settings/branding-and-theme/#couleurs-proposées-au-lecteur). **Couleur du site** correspond à la couleur principale de l’auteur. Les autres choix s’appliquent aux boutons, liens, fonds et bordures, dans les deux thèmes.

## Taille des caractères

**Petite**, **Normale** et **Grande** redimensionnent toute l’interface : en-tête, barre latérale, sommaire, fil d’Ariane et texte. Un corps de 16 px passe à 14 ou 18 px, avec des menus, des espacements et des contrôles à la même échelle.

Docara règle la taille des caractères à la racine à 87,5 % ou 112,5 %. SIMAI Framework exprime en `rem` la typographie, les espacements, les contrôles et les largeurs de conteneurs. L’ensemble change donc de taille de façon cohérente, comme avec le réglage de caractères du navigateur. Les pourcentages respectent la taille de base choisie par le lecteur. Les exemples dans des cadres isolés reçoivent la taille racine de la page au moment de leur initialisation.

## Largeur de page

**Normale** reprend la largeur de grille définie dans `layout.container.max`. **Large** applique à l’en-tête, à la grille et au pied de page la plus grande taille de conteneur de SIMAI Framework, équivalente à `layout.container.max: 8` (`112rem`). Elle supprime aussi la limite de longueur de ligne des paragraphes et des listes. Même sur grand écran ou avec un zoom réduit, le conteneur ne dépasse pas cette taille. Si le site utilise déjà `max: 8`, seule la longueur de ligne change.

## Densité

**Normale** conserve les tailles standard de SIMAI Framework. **Compacte** réduit tous les composants d’un cran : boutons, champs, menus, tableaux et espacements internes. Ce réglage laisse davantage de place au contenu, notamment dans les pages riches en données.

L’auteur définit la valeur initiale dans `settings.density`. Consultez [Identité visuelle et thème](/fr/settings/branding-and-theme/#thème-densité-flou-et-arrondis).

## Sommaire et mode lecture

À droite du fil d’Ariane figurent le bouton Mode lecture, puis le bouton du sommaire, près de la colonne qu’il contrôle.

- **Masquer le sommaire de la page** (icône `dock_to_left`) retire la colonne droite pour agrandir la zone du texte. Une seconde pression la rétablit. Le bouton apparaît uniquement si la colonne est visible. Sur petit écran, un bouton distinct au-dessus du texte ouvre le sommaire.
- **Mode lecture** masque l’en-tête, le menu gauche, le sommaire et le pied de page pour laisser le texte seul. Un bouton de sortie rond (`radius-rounded` du Framework) reçoit le focus dans l’angle supérieur droit. Vous pouvez aussi quitter ce mode avec `Échap`. Le focus revient alors au bouton Mode lecture.

Le bouton du sommaire apparaît uniquement sur les pages pour lesquelles le sommaire contient des entrées. Une page sans intertitres ne le propose pas. La page 404 ne propose pas non plus d’activer le mode lecture, qui masquerait l’en-tête et sa recherche, particulièrement utile ici. Si le mode lecture était déjà actif, le bouton de sortie reste disponible.

Les deux boutons conservent leur libellé et indiquent leur état avec `aria-pressed`. L’état vaut pour tout le site et persiste lors d’un changement de page, d’un rechargement ou de l’ouverture d’un autre onglet.

## Valeurs par défaut

L’auteur définit le thème dans `settings.theme`. Cette valeur est héritée et peut être remplacée dans `section.json` ou `<page>.page.json`. Consultez [Identité visuelle et thème](/fr/settings/branding-and-theme/#thème-densité-flou-et-arrondis). Le choix local du lecteur est prioritaire. Réinitialiser les préférences, dans le panneau latéral, efface les choix personnels et rétablit les valeurs de la page actuelle. La taille et la largeur sont normales par défaut. La densité provient de `settings.density`.

`modal_blur` et `ui_radius` relèvent de l’auteur. Ils s’appliquent avant le premier affichage et ne figurent pas dans les préférences du lecteur.

## Choisir les champs visibles

Les préférences proposées se configurent uniquement au niveau du site, dans `docara.json` :

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.color", "appearance.font_size", "appearance.content_width", "appearance.density"]
      }
    ]
  }
}
```

En l’absence de `reader_preferences`, cette configuration s’applique. Le thème, la couleur (avec `theme.choices`), la taille des caractères, la largeur et la densité sont intégrés. Ils apparaissent même si le site fournit sa propre liste de champs. Les champs déclarés gardent leur groupe et l’ordre choisi par l’auteur. Les champs intégrés omis sont ajoutés à la fin de leur groupe. Pour en masquer un, ajoutez-le dans `hidden_fields` :

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "hidden_fields": ["appearance.content_width"],
    "groups": [{"id": "appearance", "fields": ["appearance.theme"]}]
  }
}
```

Déclarer le même champ dans un groupe et dans `hidden_fields` provoque une erreur de compilation.

`enabled: false` supprime le bouton, le composant Smart et ses ressources. La compilation rejette les champs ou groupes inconnus, doublons, vues incompatibles et valeurs hors des limites du schéma. Les anciens champs `appearance.modal_blur` et `appearance.ui_radius` font exception : ils sont ignorés s’ils subsistent dans une ancienne configuration. Cette branche n’est acceptée ni dans `section.json` ni dans un fichier de page. Les réglages proposés sont les mêmes partout sur le site.

Le panneau s’utilise au clavier, garde le focus à l’intérieur, le rend au bouton à la fermeture, se ferme avec `Échap` et respecte la préférence de réduction des animations.

L’ajout d’un réglage passe par le registre des définitions. Chaque définition indique son identifiant, son groupe, les valeurs admises, le type de contrôle, l’effet autorisé, le moment de son application et les clés de traduction. `docara.json` choisit parmi les champs enregistrés, sans contenir de code exécutable.

## Stockage et confidentialité

Docara enregistre un seul document JSON versionné dans `localStorage` :

```json
{
  "schema": 1,
  "values": {
    "appearance.theme": "dark",
    "appearance.font_size": "large",
    "appearance.content_width": "wide"
  }
}
```

La clé dépend du `base_url` du site et suit le format `docara.preferences.<site-hash>.v1`. Seules les valeurs qui diffèrent de celles de l’auteur sont enregistrées. À la prochaine ouverture de page, les champs que le site ne propose plus sont supprimés. L’état du sommaire et du mode lecture est conservé séparément dans `docara.reading.<site-hash>.v1`. Ce mécanisme n’utilise ni compte, ni serveur, ni outil de mesure d’audience, ni cookie.

Un script dans `<head>` rétablit le thème, la taille, la largeur et l’état des boutons avant le premier affichage pour éviter un bref changement de mise en page. Si le stockage persistant est bloqué, les choix s’appliquent jusqu’au rechargement et le menu le signale. Les changements sont synchronisés entre onglets au moyen de l’événement `storage` du navigateur.

Les préférences restent dans le navigateur du lecteur. Elles ne modifient ni les fichiers sources ni les registres de compilation et ne constituent pas une source de configuration pour le projet.

## Voir aussi

- [Identité visuelle et thème](/fr/settings/branding-and-theme/) : thème par défaut du site.
- [Navigation dans la documentation](/fr/settings/reading/) : sommaire et fil d’Ariane.
- [Champ reader_preferences](/fr/reference/docara-json/#navigation-lecture-et-recherche)
