---
description: Conserver un diagramme Mermaid dans le texte d’une page et l’afficher dans le navigateur, de l’organigramme au graphique.
---

# Diagramme

Le bloc contient la source Mermaid dans la page et le navigateur la transforme en image. Le diagramme évolue ainsi avec la documentation et son code se relit comme le reste du texte.

## Exemple

:::example {label="Organigramme"}
```markdown
:::diagram {title="Publication d’une page de documentation" label="Le site est généré à partir du brouillon Markdown. Si les vérifications réussissent, la page est publiée. Sinon, les erreurs sont corrigées avant de relancer la génération."}
flowchart LR
  draft[Brouillon Markdown] --> build(Génération du site)
  build --> check{Vérifications réussies ?}
  check -->|oui| publish[Publication]
  check -->|non| fix[Correction des erreurs]
  fix --> build
:::
```
:::

## Syntaxe

```markdown
:::diagram {title="Titre explicite du diagramme"}
flowchart LR
  A[Première étape] --> B[Deuxième étape]
:::
```

- Écrivez le diagramme en syntaxe Mermaid. La première ligne indique son type, par exemple `flowchart`, `sequenceDiagram` ou `gantt`.
- Gardez les libellés courts pour limiter la largeur du diagramme.
- Docara accepte tous les types pris en charge par la version embarquée de Mermaid, la 11.16.

## Variantes

### Types de diagrammes

La [galerie de diagrammes](../diagram-gallery/) présente des exemples interactifs des 22 types vérifiés dans le navigateur.

| Usage | Types Mermaid |
| --- | --- |
| Processus et comportement | `flowchart` pour les étapes et décisions, `sequenceDiagram` pour les échanges, `stateDiagram-v2` pour les états d’un objet et `journey` pour un parcours utilisateur. |
| Structure et données | `classDiagram` pour les classes, `erDiagram` pour un modèle de données, `requirementDiagram` pour les exigences, `mindmap` pour une carte mentale, `treemap-beta` pour la répartition de sous-ensembles, `block-beta` pour une grille de blocs et `packet-beta` pour les champs d’un paquet. |
| Architecture | `C4Context` pour le contexte du système et `architecture-beta` pour les services et leurs groupes. |
| Planification et historique | `gantt` pour un calendrier de tâches, `timeline` pour une chronologie, `gitGraph` pour les branches Git et `kanban` pour un tableau de tâches. |
| Graphiques et comparaisons | `pie` pour les proportions, `xychart-beta` pour les barres et les courbes, `quadrantChart` pour quatre groupes selon deux axes, `sankey-beta` pour les flux et `radar-beta` pour comparer plusieurs scores. |

Mermaid considère les types dont le nom se termine par `-beta` comme expérimentaux. Leur syntaxe peut évoluer dans les prochaines versions.

:::example {label="Diagramme de séquence"}
```markdown
:::diagram {title="Requête à l’API"}
sequenceDiagram
  participant app as Application
  participant api as API
  participant db as Base de données
  app->>api: GET /v1/pages
  api->>db: Sélectionner les pages
  db-->>api: Liste des enregistrements
  api-->>app: 200 OK
:::
```
:::

:::example {label="Diagramme d’états"}
```markdown
:::diagram {title="Cycle de vie d’une page"}
stateDiagram-v2
  state "En révision" as review
  [*] --> Brouillon
  Brouillon --> review: soumission
  review --> Brouillon: corrections demandées
  review --> Publication: approbation
  Publication --> [*]
:::
```
:::

### Libellés localisés

- **Les libellés en cyrillique empêchent le rendu de `sankey-beta`**, même entre guillemets. Utilisez des caractères ASCII pour les libellés de flux.
- **Dans `architecture-beta` et `xychart-beta`, entourez les libellés localisés de guillemets doubles**, par exemple `service web(server)["Serveur web"]` ou `x-axis ["Accueil", "Icônes"]`.
- **Dans `erDiagram`, donnez un alias localisé à chaque entité** dans sa déclaration, puis utilisez son identifiant latin dans les relations.

:::example {label="Modèle de données"}
```markdown
:::diagram {title="Modèle de données du site"}
erDiagram
  SECTION["Section"] {
    string title "nom dans le menu"
  }
  PAGE["Page"] {
    string slug PK "adresse de la page"
    string title "titre"
  }
  SECTION ||--o{ PAGE : "contient"
:::
```
:::

## États

### Affichage du diagramme

La génération insère la source en texte dans la page et inclut la bibliothèque Mermaid fournie avec Docara, sans CDN externe. Seules les pages qui contiennent un diagramme chargent cette bibliothèque, et elle n’entre dans la distribution du site que si au moins une page l’utilise. Mermaid pèse environ 3,6 Mo et se charge une fois par page, quel que soit le nombre de diagrammes.

### Sans JavaScript ou en cas d’erreur

Si les scripts sont désactivés, la source du diagramme reste visible. Si Mermaid ne parvient pas à l’interpréter, Docara conserve la source et ajoute au bloc l’attribut `data-docara-render-error="diagram"`.

### Limites

- **Les liens et gestionnaires de clic sont désactivés dans les diagrammes.** Le mode de sécurité strict de Mermaid ignore `click` et `href`. Placez vos liens dans le texte à côté du diagramme.
- **ZenUML ne fait pas partie de la distribution.** Les diagrammes `zenuml` ne sont pas rendus.

## Accessibilité

- Le diagramme est une image. Son texte alternatif provient de `label` ou, à défaut, de `title`. Expliquez brièvement ce que montre le diagramme.

```markdown
:::diagram {title="Étapes de génération" label="La source devient une recette, puis un document de composition, qui est à son tour converti en HTML."}
graph LR
  Source --> Recette --> Document --> HTML
:::
```

- Sans `title`, Docara utilise un nom générique (« Diagramme » sur la page française). Un `label` vide interrompt la génération avec l’erreur `MARKDOWN_DIAGRAM_LABEL_EMPTY`.
- Écrivez directement la source dans le bloc, sans l’entourer d’une clôture ```` ```mermaid ````. Une telle clôture interrompt la génération avec `MARKDOWN_DIAGRAM_SOURCE_FENCED`.
- Résumez un diagramme complexe dans le texte adjacent en indiquant les étapes et la décision principale.
- Libellez les nœuds et les flèches afin que le sens reste accessible indépendamment des couleurs.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `engine` | `mermaid` | `mermaid` | Moteur de rendu. Mermaid est actuellement pris en charge. |
| `title` | chaîne | `Diagram` | Titre affiché au-dessus du diagramme et utilisé comme nom par les lecteurs d’écran. |
| `label` | chaîne | — | Texte alternatif décrivant ce que montre le diagramme. À défaut, les lecteurs d’écran annoncent `title`. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Galerie de diagrammes](../diagram-gallery/)
- [Exemple interactif](../../blocks/example/)
- [Formule mathématique](../math/)
- [Illustration](../../images-and-files/figure/)
