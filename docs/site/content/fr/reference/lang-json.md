---
description: "Libellés de recherche, sommaire, copie, navigation et accessibilité dans content/<locale>/lang.json. Liste des clés et des valeurs par défaut."
tags: [lang-json, libellés, traduction, interface, i18n]
---

# Libellés de l’interface dans lang.json

Pour chaque langue, `content/<locale>/lang.json` regroupe les libellés réutilisés dans l’interface : recherche, sommaire, copie, navigation et indications destinées aux lecteurs d’écran. Le texte des pages et la description des composants se rédigent en Markdown.

## Créer `lang.json`

Exemple de fichier `content/fr-CA/lang.json` :

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "search": {
    "placeholder": "Rechercher dans la documentation"
  },
  "code": {
    "copy": "Copier",
    "copied": "Copié"
  }
}
```

Le schéma `resources/schemas/lang.schema.json` réserve les groupes de premier niveau au vocabulaire partagé de l’interface : `accessibility`, `atlas`, `blocks`, `code`, `common`, `copy`, `effects`, `error`, `examples`, `language`, `navigation`, `reader`, `redirect`, `reference`, `search`, `set`, `shell`, `toc` et `transitions`. Le groupe `examples` contient les commandes des exemples, comme le bouton d’aperçu adaptatif. `blocks` et `atlas` contiennent les libellés des blocs et du Design Atlas inscrits lors de la génération. `reference` contient ceux de la [fiche d’un composant](/fr/components/code-and-data/component-reference/). Les groupes `pages`, `components` et `catalog` sont interdits. Utilisez les pages Markdown pour leur texte et les descriptions des composants.

## Déclarer la langue

Dans `docara.json`, indiquez le répertoire de contenu, le préfixe des URL, le sens d’écriture et les langues de repli explicites (`fallbacks`) :

```json
{
  "label": "Français (Canada)",
  "direction": "ltr",
  "content_root": "content/fr-CA",
  "public_prefix": "fr-ca",
  "fallbacks": ["en"]
}
```

Ce fragment constitue l’entrée `locales.fr-CA` de `docara.json`. Si un libellé manque en français canadien, Docara peut le lire dans `content/en/lang.json`, car cette langue de repli est déclarée. Ce mécanisme ne remplace aucune page Markdown.

## Vérifier le site

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

La génération vérifie le schéma de `lang.json`, les étiquettes BCP 47, les chaînes de repli et la présence des libellés effectivement utilisés. Parmi les erreurs fréquentes :

- `LOCALE_FALLBACK_NOT_CONFIGURED` : une langue de repli manque dans `locales`.
- `LOCALE_FALLBACK_CYCLE` : les langues de repli forment une boucle.
- `MESSAGE_NOT_FOUND` : le libellé manque à la fois dans la langue choisie et dans ses langues de repli.

Docara n’utilise ni paquet de langue séparé, ni champ `language_pack`, ni répertoire `languages/`.

## Tous les libellés de l’interface

Les tableaux répertorient les clés connues de Docara. Dans `lang.json`, écrivez chaque clé sous forme d’objets imbriqués : `search.placeholder` devient `{"search": {"placeholder": "..."}}`. Docara remplace les variables entre accolades comme `{count}` par leur valeur. Conservez ces variables à l’identique dans vos traductions.

La commande `php scripts/capture-lang-reference.php` extrait la liste de référence du code de Docara afin d’y inclure les nouvelles clés. Les tableaux ci-dessous donnent le texte anglais et un exemple en français.

<!-- docara:lang-reference:start -->

### Libellés obligatoires

Définissez ces libellés dans le `lang.json` de chaque langue ou dans une langue déclarée sous `fallbacks`. S’ils manquent, la génération s’arrête avec `MESSAGE_NOT_FOUND`. Ils n’ont pas de valeur intégrée. `docara init` fournit le texte initial anglais ou russe selon la langue du modèle.

| Clé et utilisation | Anglais | Exemple en français |
| --- | --- | --- |
| `shell.skip_to_content` — Lien de début de page pour aller au contenu au clavier | Skip to content | Aller au contenu |
| `navigation.open` — Bouton d’ouverture du menu sur téléphone | Open navigation | Ouvrir la navigation |
| `navigation.mobile_title` — Titre du menu sur téléphone | Navigation | Navigation |
| `navigation.primary` — Nom du menu principal pour les lecteurs d’écran | Primary | Navigation principale |
| `navigation.sections` — Nom du menu latéral des sections | Documentation | Documentation |
| `navigation.title` — Titre de la liste des sections | Sections | Sections |
| `navigation.close` — Bouton de fermeture du menu sur téléphone | Close navigation | Fermer la navigation |
| `navigation.breadcrumbs` — Nom accessible du fil d’Ariane | Breadcrumbs | Fil d’Ariane |
| `navigation.breadcrumbs_expand` — Bouton qui révèle les niveaux masqués du fil d’Ariane | Show hidden breadcrumb levels | Afficher les niveaux masqués du fil d’Ariane |
| `navigation.outline` — Titre du sommaire de la page | Contents | Sommaire |
| `navigation.outline_close` — Bouton de fermeture du sommaire sur téléphone | Close page outline | Fermer le sommaire de la page |
| `navigation.previous_next` — Nom du bloc de navigation entre pages | Page navigation | Navigation entre les pages |
| `navigation.previous` — Lien vers la page précédente | Previous | Précédente |
| `navigation.next` — Lien vers la page suivante | Next | Suivante |
| `navigation.expand` — Début du libellé du bouton qui développe une section | «Expand: » | «Développer : » |
| `navigation.collapse` — Début du libellé du bouton qui réduit une section | «Collapse: » | «Réduire : » |
| `navigation.contains_current` — Texte ajouté au nom de la section qui contient la page actuelle | , contains the current page | , contient la page actuelle |
| `language.label` — Nom du sélecteur de langue | Language | Langue |
| `search.open` — Bouton d’ouverture de la recherche | Open documentation search | Ouvrir la recherche dans la documentation |
| `search.label` — Libellé du bouton de recherche | Search | Rechercher |
| `search.title` — Titre de la fenêtre de recherche | Search documentation | Rechercher dans la documentation |
| `search.close` — Bouton de fermeture de la recherche | Close search | Fermer la recherche |
| `search.query` — Libellé du champ de recherche | Query | Requête |
| `search.placeholder` — Indication dans le champ de recherche vide | For example, inheritance | Par exemple : héritage |
| `search.idle` — Consigne avant la saisie d’une requête | Enter at least 2 characters | Saisissez au moins 2 caractères |
| `search.loading` — Message pendant le chargement de l’index | Loading search… | Chargement de la recherche… |
| `search.found` — Nombre de résultats, représenté par `{count}` | Found: {count} | Résultats : {count} |
| `search.empty` — Message en l’absence de résultats | No results found | Aucun résultat |
| `search.error` — Message en cas d’échec du chargement de la recherche | Search is temporarily unavailable. Reload the page and try again. | La recherche est temporairement indisponible. Rechargez la page et réessayez. |
| `search.navigate` — Aide clavier pour parcourir les résultats | navigate | parcourir |
| `search.open_result` — Aide clavier pour ouvrir un résultat | open | ouvrir |
| `search.dismiss` — Aide clavier pour fermer la recherche | close | fermer |
| `reader.open` — Bouton d’ouverture des préférences de lecture | Open reading settings | Ouvrir les préférences de lecture |
| `reader.close` — Bouton de fermeture des préférences | Close reading settings | Fermer les préférences de lecture |
| `reader.theme_title` — Nom du réglage du thème | Theme | Thème |
| `reader.theme_description` — Explication du choix du thème | Choose a light or dark appearance. | Choisissez un thème clair ou sombre. |
| `reader.theme_system` — Option qui reprend le thème du système | Use system setting | Suivre le système |
| `reader.theme_light` — Option du thème clair | Light | Clair |
| `reader.theme_dark` — Option du thème sombre | Dark | Sombre |
| `reader.saved` — Confirmation de l’enregistrement du paramètre `{setting}` avec la valeur `{value}` | Saved: {setting} — {value}. | Préférence enregistrée : {setting} — {value}. |
| `reader.applied_not_saved` — Message lorsque le navigateur empêche l’enregistrement du réglage | The setting was applied. The browser did not allow the choice to be saved. | La préférence a été appliquée, mais le navigateur a empêché son enregistrement. |
| `reader.restored` — Confirmation de la réinitialisation des réglages | The site settings have been restored. | Les préférences du site ont été rétablies. |
| `redirect.title` — Titre de la page de redirection | Page moved | Page déplacée |
| `redirect.message` — Texte de la page de redirection | The page address has changed. | L’adresse de cette page a changé. |
| `redirect.link` — Lien vers la nouvelle adresse | Open the current page | Accéder à la nouvelle page |

### Libellés facultatifs

Lorsqu’une chaîne manque dans `lang.json`, Docara utilise son texte intégré en russe pour le russe et en anglais pour les autres langues.

| Clé et utilisation | Anglais | Exemple en français |
| --- | --- | --- |
| `code.copy` — Bouton de copie du code | Copy | Copier |
| `code.copied` — Confirmation après la copie | Copied | Copié |
| `code.plain` — Libellé d’un bloc de code sans langage indiqué | Code | Code |
| `code.wrap` — Bouton qui active le retour à la ligne dans le code | Wrap source lines | Activer le retour à la ligne |
| `code.unwrap` — Bouton qui rétablit les lignes d’origine | Keep original source lines | Désactiver le retour à la ligne |
| `code.added` — Mot annoncé avant une ligne de code ajoutée | added | Ajouté |
| `code.removed` — Mot annoncé avant une ligne de code supprimée | removed | Supprimé |
| `navigation.repository` — Nom de l’icône du dépôt dans l’en-tête | Source repository | Dépôt du code source |
| `effects.pause` — Bouton de pause de l’animation de fond de la bannière | Pause background animation | Suspendre l’animation de fond |
| `effects.play` — Bouton de lecture de l’animation de fond de la bannière | Play background animation | Reprendre l’animation de fond |
| `effects.skip` — Lien permettant de passer la scène au clavier lorsque la bannière utilise `layout=stage` | Skip the scene | Passer la scène |
| `examples.example` — Libellé de l’exemple interactif | Example | Exemple |
| `examples.viewer` — Bouton pour vérifier l’exemple à plusieurs largeurs | Check responsive preview | Tester la mise en page adaptative |
| `examples.viewer_exit` — Bouton de sortie de l’aperçu adaptatif | Exit responsive preview | Quitter l’aperçu |
| `examples.viewer_dialog` — Nom de la fenêtre de l’aperçu adaptatif | Responsive example preview | Aperçu adaptatif de l’exemple |
| `examples.desktop_scroll` — Indication au-dessus de l’aperçu pour ordinateur à défilement horizontal | 1280 · 100 % · scroll | 1280 · 100 % · défilement |
| `examples.desktop_scroll_label` — Nom de la zone de défilement de cet aperçu | Example 1280 px wide, scrolls sideways | Exemple de 1280 pixels de large avec défilement horizontal |
| `examples.tablet_scroll` — Indication au-dessus de l’aperçu pour tablette à défilement horizontal | 768 · 100 % · scroll | 768 · 100 % · défilement |
| `examples.tablet_scroll_label` — Nom de la zone de défilement de cet aperçu pour tablette | Example 768 px wide, scrolls sideways | Exemple de 768 pixels de large avec défilement horizontal |
| `examples.viewport_group` — Nom du sélecteur de largeur | Preview width | Largeur de l’exemple |
| `examples.viewport_desktop` — Largeur pour ordinateur | Desktop | Ordinateur |
| `examples.viewport_tablet` — Largeur pour tablette | Tablet | Tablette |
| `examples.viewport_mobile` — Largeur pour téléphone | Mobile | Téléphone |
| `examples.log_title` — Nom du journal sous l’exemple | Example log | Journal de l’exemple |
| `examples.log_events` — Onglet des événements du journal | Events | Événements |
| `examples.log_console` — Onglet de la console | Console | Console |
| `examples.log_clear` — Bouton qui efface le journal | Clear the log | Effacer le journal |
| `examples.log_collapse` — Bouton qui réduit le journal | Collapse the log | Réduire le journal |
| `examples.log_expand` — Bouton qui développe le journal | Expand the log | Développer le journal |
| `examples.log_events_empty` — Message de l’onglet des événements vide | The example's events appear here | Les événements de l’exemple apparaîtront ici |
| `examples.log_console_empty` — Message de la console vide | The console is empty | La console est vide |
| `reader.font_size_title` — Nom du réglage de taille des caractères | Font size | Taille des caractères |
| `reader.font_size_description` — Explication du réglage de taille | Changes the size of the whole documentation interface. | Modifie la taille des caractères dans toute l’interface de documentation. |
| `reader.font_size_small` — Option des petits caractères | Small | Petite |
| `reader.font_size_normal` — Option de taille normale | Normal | Normale |
| `reader.font_size_large` — Option des grands caractères | Large | Grande |
| `reader.content_width_title` — Nom du réglage de largeur de page | Page width | Largeur de page |
| `reader.content_width_description` — Explication du réglage de largeur | Wide uses the full window and does not limit line length. | Le mode large utilise toute la fenêtre sans limiter la longueur des lignes. |
| `reader.content_width_normal` — Option de largeur normale | Normal | Normale |
| `reader.content_width_wide` — Option de page large | Wide | Large |
| `reader.density_title` — Nom du réglage de densité | Density | Densité |
| `reader.density_description` — Explication du réglage de densité | Compact makes every element one size smaller, so more fits on the screen. | Le mode compact réduit les éléments d’un cran pour afficher davantage de contenu. |
| `reader.density_normal` — Option de densité normale | Normal | Normale |
| `reader.density_compact` — Option d’interface compacte | Compact | Compacte |
| `reader.color_title` — Nom du réglage de couleur du site | Colour | Couleur |
| `reader.color_description` — Explication du réglage de couleur | The main colour of the site design. | Couleur principale du site. |
| `reader.color_site` — Option de couleur propre au site | Site colour | Couleur du site |
| `reader.outline_hide` — Bouton qui masque le sommaire | Hide page contents | Masquer le sommaire de la page |
| `reader.outline_show` — Bouton qui réaffiche le sommaire | Show page contents | Afficher le sommaire de la page |
| `reader.focus_mode` — Bouton d’activation du mode lecture | Reading mode | Mode lecture |
| `reader.focus_mode_exit` — Bouton de sortie du mode lecture | Exit reading mode (Esc) | Quitter le mode lecture (Échap) |
| `reader.reset_all` — Bouton de réinitialisation des préférences | Reset settings | Réinitialiser les préférences |
| `reader.panel_title` — Titre du panneau des préférences | Settings | Préférences |
| `navigation.backlinks_heading` — Titre du bloc de liens entrants `:::backlinks` | Referenced by | Pages qui renvoient ici |
| `navigation.backlinks_empty` — Message du bloc quand aucun lien ne pointe vers la page | No backlinks yet. | Aucun lien entrant pour le moment. |

### Libellés inscrits lors de la génération

Vous pouvez personnaliser ces chaînes dans les groupes `error`, `language`, `blocks`, `atlas`, `examples`, `set` et `reference` de `lang.json`. À défaut, la génération utilise les valeurs intégrées en russe pour le russe et en anglais pour les autres langues.

| Clé et utilisation | Anglais | Exemple en français |
| --- | --- | --- |
| `error.not_found.title` — Titre de la page 404 | Page not found | Page introuvable |
| `error.not_found.message` — Message de la page 404 | There is no page at this address. It may have moved, or the address has a typo. | Aucune page ne se trouve à cette adresse. Elle a peut-être été déplacée ou l’adresse contient une faute. |
| `error.not_found.home` — Lien vers l’accueil sur la page 404 | Go to the home page | Aller à l’accueil |
| `error.not_found.search` — Bouton de recherche sur la page 404 | Search the documentation | Rechercher dans la documentation |
| `language.fallback_notice` — Avis quand la traduction est en cours. `{source}` est le lien vers l’original | This page is being translated; the original is shown ({source}). | Cette page est en cours de traduction. La version originale est affichée ({source}). |
| `examples.preview_title` — Titre du cadre qui affiche le résultat de l’exemple | Example result | Résultat de l’exemple |
| `blocks.diagram` — Libellé d’un diagramme sans `title` | Diagram | Diagramme |
| `blocks.math` — Nom accessible d’une formule sans `label` | Mathematical formula | Formule mathématique |
| `blocks.html` — Nom du cadre de l’exemple HTML | HTML example | Exemple HTML |
| `atlas.empty` — Message pour une liste vide dans le Design Atlas | The accepted Atlas has no entries for this filter. | L’Atlas validé ne contient aucune entrée correspondant à ce filtre. |
| `atlas.owner` — Libellé du propriétaire dans le Design Atlas | Owner | Responsable |
| `atlas.namespace` — Libellé de l’espace de noms dans le Design Atlas | namespace | Espace de noms |
| `atlas.origin` — Libellé de l’origine dans le Design Atlas | origin | Origine |
| `atlas.provider` — Libellé du fournisseur dans le Design Atlas | provider | Fournisseur |
| `atlas.authoring` — Libellé du mode d’intégration dans le Design Atlas | authoring | Mode de rédaction |
| `atlas.capabilities` — Libellé des fonctionnalités dans le Design Atlas | Capabilities | Fonctionnalités |
| `atlas.container` — Libellé des règles d’imbrication du conteneur dans le Design Atlas | Container | Conteneur |
| `set.version` — Nom et version du jeu de composants dans le pied de page (`shell.set-passport`) | {title} {version} | {title} {version} |
| `set.build` — Nom du jeu et identifiant court de la génération avant l’attribution d’une version | {title}, build {revision} | {title}, révision {revision} |
| `set.framework_from` — Version minimale de SIMAI Framework requise par le jeu | For SIMAI Framework {version} and later | Pour SIMAI Framework {version} et versions ultérieures |
| `set.framework` — Autre plage de versions de SIMAI Framework requise par le jeu | For SIMAI Framework {range} | Pour SIMAI Framework {range} |
| `set.licence` — Licence du jeu dans le pied de page | Licence: {licence} | Licence : {licence} |
| `set.source` — Lien vers le code source du jeu dans le pied de page | Source code | Code source |
| `set.history` — Lien vers l’historique des versions dans le pied de page | Version history | Historique des versions |
| `reference.tag` — Nom de la balise dans la fiche `:::component_reference` | Tag | Balise |
| `reference.summary` — Libellé de la fonction du composant dans la fiche | Purpose | Fonction |
| `reference.contract` — Libellé du contrat indiquant l’identifiant et la version du manifeste | Contract | Contrat |
| `reference.contract_version` — Identifiant du contrat et version du manifeste | {id}, version {version} | {id}, version {version} |
| `reference.lifecycle` — Libellé du cycle de vie du composant | Lifecycle | Cycle de vie |
| `reference.lifecycle_experimental` — Description du stade `experimental` | experimental: the API may change between releases | Expérimental : l’API peut changer d’une version à l’autre |
| `reference.lifecycle_stable` — Libellé du stade `stable` | stable | Stable |
| `reference.section_attributes` — Titre de la section des attributs | Attributes | Attributs |
| `reference.section_events` — Titre de la section des événements | Events | Événements |
| `reference.section_methods` — Titre de la section des méthodes | Methods | Méthodes |
| `reference.section_css` — Titre de la section des variables CSS | CSS variables | Variables CSS |
| `reference.section_accessibility` — Titre de la section consacrée à l’accessibilité | Accessibility | Accessibilité |
| `reference.attribute` — En-tête de la colonne des attributs | Attribute | Attribut |
| `reference.values` — En-tête de la colonne des valeurs possibles | Values | Valeurs |
| `reference.default` — En-tête de la colonne des valeurs par défaut | Default | Valeur par défaut |
| `reference.description` — En-tête de la colonne des descriptions | Description | Description |
| `reference.required` — Indication d’un attribut obligatoire | required | Obligatoire |
| `reference.empty` — Valeur représentant une chaîne vide | empty | Vide |
| `reference.event` — En-tête de la colonne des événements | Event | Événement |
| `reference.detail` — En-tête de la colonne des données de l’événement | Data in detail | Données dans detail |
| `reference.former_events` — Texte précédant les anciens noms des événements | Former names, still sent after the current event with the same detail: | Anciens noms encore émis après l’événement actuel, avec la même valeur de detail : |
| `reference.method` — En-tête de la colonne des méthodes | Method | Méthode |
| `reference.returns` — En-tête de la colonne des valeurs de retour | Returns | Valeur de retour |
| `reference.variable` — En-tête de la colonne des variables CSS | Variable | Variable |
| `reference.type` — En-tête de la colonne des types de variables CSS | Type | Type |
| `reference.role` — Libellé du rôle du composant | Role | Rôle |
| `reference.accessible_name` — Libellé du nom accessible | Accessible name | Nom accessible |
| `reference.name_required` — Indication que le nom accessible est obligatoire | required | Obligatoire |
| `reference.name_optional` — Indication que le nom accessible est facultatif | optional | Facultatif |
| `reference.keyboard` — Libellé des commandes clavier | Keyboard | Clavier |
| `reference.focus` — Libellé du comportement du focus | Focus | Focus |
| `reference.none` — Message pour une partie de la fiche absente du manifeste | Not declared in the manifest. | Non déclaré dans le manifeste. |

### Libellés intégrés non modifiables

Docara écrit ces chaînes lors de la génération en anglais ou en russe. Elles ne sont pas modifiables dans `lang.json` : la clé `schema` identifie le schéma du fichier lui-même et la mention de Docara relève de la vérification de la marque. La colonne française explique le sens des libellés.

| Clé et utilisation | Anglais | Exemple en français |
| --- | --- | --- |
| `examples.result_label` — Libellé du résultat d’un exemple créé avec `docara scaffold` | Result | Résultat |
| `schema.field` — En-tête de la colonne des champs dans la référence de configuration | Field | Champ |
| `schema.description` — En-tête de la colonne des descriptions | What it does | Description |
| `schema.default` — Libellé de la valeur par défaut sous la description du champ | Default | Valeur par défaut |
| `schema.required` — Indication d’un champ obligatoire | required | obligatoire |
| `schema.details` — Libellé des détails techniques à déplier | Technical details | Détails techniques |
| `schema.type` — Libellé du type de champ | Type | Type |
| `schema.scope` — Libellé du niveau de configuration | Level | Niveau |
| `schema.validation` — Libellé de la règle de validation | Validation | Validation |
| `schema.provenance` — Libellé de l’emplacement dans le schéma | Schema | Schéma |
| `schema.description_missing` — Message lorsqu’un champ n’a pas de description | No description yet. | Aucune description pour le moment. |
| `schema.inherited` — Indication d’une valeur héritée | inherited | hérité |
| `schema.default_inherited` — Valeur héritée ou, à défaut, valeur intégrée `{value}` | inherited; otherwise {value} | valeur héritée ou, à défaut, {value} |
| `schema.path` — Libellé du chemin exact du champ | Path | Chemin |
| `schema.key_region` — Nom de région dans le chemin du champ | region | région |
| `schema.key_locale` — Code de langue dans le chemin du champ | locale | langue |
| `schema.key_any` — Clé libre dans le chemin du champ | key | clé |
| `branding.credit` — Mention de Docara où `{docara}` représente le lien | Made with {docara} | Créé avec {docara} |

### Clés inutilisées

Les modèles de `docara init` écrivent encore `reader.appearance`, `reader.appearance_description` et `reader.help`. L’interface de Docara 3.x n’affiche pas ces chaînes.

<!-- docara:lang-reference:end -->

## Voir aussi

- [Site multilingue](/fr/authoring/multilingual-site/) pour configurer les langues et leurs replis
- [Codes d’erreur de lang.json](/fr/reference/errors/site/#libellés-de-l-interface-dans-lang-json)
- [Effets d’arrière-plan](/fr/components/layout/effects/) pour les libellés de la commande de pause
