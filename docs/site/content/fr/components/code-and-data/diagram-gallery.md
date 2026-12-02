---
description: "Les 22 types de diagrammes Mermaid pris en charge par Docara, avec exemples de documentation, rendu et source."
tags: [mermaid, diagrammes, graphiques, flowchart, gantt]
---

# Galerie de diagrammes

Cette galerie présente les types de diagrammes pris en charge par Mermaid 11.16, inclus dans Docara. Chaque exemple explique quand utiliser le diagramme et en montre le rendu. Copiez le code de l’onglet « Markdown » dans votre page, puis adaptez les libellés.

La page [Diagramme](/fr/components/code-and-data/diagram/) explique comment insérer un diagramme, choisir ses paramètres et écrire des libellés compatibles.

## Processus et comportement

### Organigramme

`flowchart` présente les étapes d’un processus, leur enchaînement et les chemins possibles à chaque décision.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Publication d’une page de documentation"}
flowchart LR
  draft[Brouillon Markdown] --> build(Génération du site)
  build --> check{Vérifications réussies ?}
  check -->|oui| publish[Publication]
  check -->|non| fix[Correction des erreurs]
  fix --> build
  publish --> reader([La page est visible])
:::
```
:::

### Diagramme de séquence

`sequenceDiagram` identifie les acteurs et retrace leurs requêtes et réponses dans l’ordre. Il convient notamment à la documentation d’une API.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Obtenir une liste de pages via l’API"}
sequenceDiagram
  autonumber
  participant app as Application
  participant api as API
  participant db as Base de données
  app->>api: GET /v1/pages?section=components
  api->>api: Vérifier le jeton
  alt jeton valide
    api->>db: Sélectionner les pages de la section
    db-->>api: 30 enregistrements
    api-->>app: 200 OK et liste des pages
  else jeton expiré
    api-->>app: 401 Unauthorized
  end
:::
```
:::

### Diagramme d’états

`stateDiagram-v2` décrit les états possibles d’un objet et les événements qui déclenchent les transitions.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Cycle de vie d’une page"}
stateDiagram-v2
  state "En révision" as review
  state "Obsolète" as outdated
  [*] --> Brouillon
  Brouillon --> review: soumission
  review --> Brouillon: corrections demandées
  review --> Publication: approbation
  Publication --> outdated: nouvelle version
  outdated --> Brouillon: mise à jour
  outdated --> [*]: suppression
:::
```
:::

### Parcours utilisateur

`journey` représente les étapes d’un parcours et leur attribue une note de satisfaction de 1 à 5.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Comment le lecteur trouve une réponse"}
journey
  title Comment le lecteur trouve une réponse
  section Recherche
    Lance une recherche: 3: Lecteur
    Ouvre la page: 4: Lecteur
  section Lecture
    Trouve un exemple: 5: Lecteur
    Copie la source: 5: Lecteur
  section Application
    Intègre le code dans son site: 4: Lecteur, Auteur
    Contacte l’assistance: 2: Lecteur, Assistance
:::
```
:::

## Structure et données

### Diagramme de classes

`classDiagram` décrit les classes du code, leurs champs, leurs méthodes et leurs relations.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Modèle des pages et des composants"}
classDiagram
  class Section["Section"] {
    +string title
    +pages() list~Page~
  }
  class Page["Page"] {
    +string slug
    +string title
    +render() string
  }
  class Component["Composant"] {
    <<interface>>
    +render(attributes) string
  }
  class Diagram["Diagramme"]
  class Example["Exemple"]
  Section "1" o-- "*" Page : contient
  Page ..> Component : utilise
  Component <|.. Diagram
  Component <|.. Example
:::
```
:::

### Modèle de données

`erDiagram` représente les entités, leurs champs et les cardinalités des relations.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Modèle de données du site de documentation"}
erDiagram
  SITE["Site"] {
    string base_url "adresse du site"
    string locale "langue par défaut"
  }
  SECTION["Section"] {
    string title "nom dans le menu"
  }
  PAGE["Page"] {
    string slug PK "adresse de la page"
    string title "titre"
    int order "position dans le menu"
  }
  TAG["Étiquette"]
  EXAMPLE["Exemple"]
  SITE ||--|{ SECTION : "regroupe"
  SECTION ||--o{ PAGE : "contient"
  PAGE }o--o{ TAG : "porte"
  PAGE ||--o{ EXAMPLE : "présente"
:::
```
:::

### Exigences

`requirementDiagram` relie chaque exigence aux éléments qui la satisfont ou qui en vérifient le respect.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Exigences de génération"}
requirementDiagram
  requirement offline_build {
    id: R1
    text: "La génération fonctionne hors ligne"
    risk: medium
    verifymethod: test
  }
  performanceRequirement page_weight {
    id: R2
    text: "Le poids de la page respecte le budget"
    risk: low
    verifymethod: analysis
  }
  element build_command {
    type: "commande"
    docref: "docara build"
  }
  element weight_check {
    type: "script"
    docref: "verify-page-weight.php"
  }
  build_command - satisfies -> offline_build
  weight_check - verifies -> page_weight
:::
```
:::

### Carte mentale

`mindmap` organise un thème en branches autour d’une idée centrale. Elle convient à la structure d’une rubrique ou au plan d’une documentation.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Structure de la documentation"}
mindmap
  root((Documentation))
    Premiers pas
      Installation
      Premier site
    Rédaction
      Markdown
      Composants
      Diagrammes
    Paramètres
      docara.json
      Navigation
    Génération
      Vérifications
      Publication
:::
```
:::

### Carte proportionnelle

`treemap-beta` représente des sous-ensembles par des rectangles imbriqués dont l’aire est proportionnelle à leur taille.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Nombre de pages par rubrique"}
treemap-beta
"Documentation"
    "Composants": 31
    "Référence": 15
    "Guides"
        "Premiers pas": 6
        "Rédaction": 8
        "Génération": 8
        "Paramètres": 8
        "Développement": 8
    "Exemples": 17
    "Résultats des démonstrations": 14
:::
```
:::

### Blocs

`block-beta` dispose des blocs sur une grille pour montrer leurs positions relatives.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Disposition d’une page de documentation"}
block-beta
  columns 3
  header["En-tête et recherche"]:3
  nav["Menu de la rubrique"] article["Article"] toc["Sommaire"]
  footer["Pied de page"]:3
:::
```
:::

### Paquet

`packet-beta` décrit la répartition des champs et des bits dans un paquet ou un enregistrement binaire.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="En-tête d’un paquet TCP"}
packet-beta
  title En-tête TCP
  0-15: "Port source"
  16-31: "Port de destination"
  32-63: "Numéro de séquence"
  64-95: "Numéro d’acquittement"
  96-99: "Longueur"
  100-103: "Réservé"
  104-111: "Drapeaux"
  112-127: "Fenêtre"
  128-143: "Somme de contrôle"
  144-159: "Pointeur urgent"
:::
```
:::

## Architecture

### Contexte du système

`C4Context` représente le système, ses utilisateurs et les systèmes externes. Il correspond au premier niveau du modèle C4.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Contexte du système de documentation"}
C4Context
  title Contexte du système de documentation
  Person(author, "Auteur", "Rédige les pages en Markdown")
  Person(reader, "Lecteur", "Cherche une réponse sur le site")
  System(docara, "Docara", "Génère le site statique")
  System_Ext(git, "GitHub", "Conserve les sources")
  System_Ext(hosting, "Hébergement", "Sert les pages générées")
  Rel(author, git, "Envoie les modifications")
  Rel(git, docara, "Lance la génération")
  Rel(docara, hosting, "Publie le HTML")
  Rel(reader, hosting, "Consulte les pages")
  UpdateLayoutConfig($c4ShapeInRow="3", $c4BoundaryInRow="1")
:::
```
:::

### Architecture des services

`architecture-beta` représente les services et leurs groupes à l’aide d’icônes de nuage, de serveur, de disque et de base de données. Placez les libellés localisés entre guillemets doubles.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Architecture du site de documentation"}
architecture-beta
  group site(cloud)["Site de documentation"]
  service cdn(internet)["CDN"] in site
  service web(server)["Serveur web"] in site
  service search(disk)["Index de recherche"] in site
  service builds(database)["Archives des versions"] in site
  cdn:R --> L:web
  web:B --> T:search
  web:R --> L:builds
:::
```
:::

## Planification et historique

### Diagramme de Gantt

`gantt` place les tâches sur un calendrier avec leurs durées, leurs dépendances et leurs jalons.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Calendrier de publication"}
gantt
  title Calendrier de publication
  dateFormat YYYY-MM-DD
  axisFormat %d.%m
  section Préparation
    Audit des pages       :done, audit, 2026-10-19, 3d
    Galerie de diagrammes :active, gallery, after audit, 4d
  section Vérification
    Tests et génération   :tests, after gallery, 2d
    Validation            :crit, accept, after tests, 1d
  section Diffusion
    Publication           :milestone, release, after accept, 0d
:::
```
:::

### Chronologie

`timeline` énumère les événements dans l’ordre et convient à un historique de versions.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Versions de Docara 3"}
timeline
  title Versions de Docara 3
  section Du 14 au 18 octobre
    3.0 : Framework inclus
    3.2 : Sites plus légers
  section Du 19 au 21 octobre
    3.4 : Génération pour le portail
    3.5 : Effets d’arrière-plan
    3.6 : Vérification du poids des pages
  section Du 21 au 23 octobre
    3.7 : Page 404
    3.8 : Catalogue des codes d’erreur
:::
```
:::

### Branches Git

`gitGraph` représente les branches, les commits et les fusions. Il permet par exemple de retracer une modification.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Développement d’une modification dans Git"}
gitGraph
  commit id: "3.8.0" tag: "v3.8.0"
  branch feature/gallery
  checkout feature/gallery
  commit id: "Galerie de diagrammes"
  commit id: "Vérification de Mermaid"
  checkout main
  commit id: "Correction de la recherche"
  merge feature/gallery id: "Fusion de la branche"
  commit id: "3.9.0" tag: "v3.9.0"
:::
```
:::

### Kanban

`kanban` répartit les tâches entre les colonnes qui représentent leur état.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Tableau des tâches de documentation"}
kanban
  todo[À faire]
    t1[Descriptions des pages de paramètres]
    t2[Accueil en anglais]
  doing[En cours]
    t3[Galerie de diagrammes]@{ assigned: 'Auteur', priority: 'High' }
  review[En révision]
    t4[Nouveau logo]
  done[Terminé]
    t5[Vérification du poids des pages]
:::
```
:::

## Graphiques et comparaisons

### Diagramme circulaire

`pie` représente les parts d’un total. Il convient à un petit nombre de catégories dont on souhaite comparer les proportions.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Pages de documentation par type"}
pie showData
  title Répartition des pages
  "Guide" : 38
  "Composant" : 31
  "Exemple" : 31
  "Référence" : 15
:::
```
:::

### Graphique cartésien

`xychart-beta` trace des barres et des courbes sur deux axes. L’exemple compare le poids des pages de ce site au budget global de 4,5 Mo.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Poids des pages et budget global"}
xychart-beta
  title "Poids des pages en Mo"
  x-axis ["Médiane du site", "Icônes", "Diagramme", "Galerie"]
  y-axis "Mégaoctets" 0 --> 8
  bar [2.75, 4.51, 6.35, 6.46]
  line [4.5, 4.5, 4.5, 4.5]
:::
```
:::

### Diagramme à quadrants

`quadrantChart` répartit les éléments en quatre groupes selon deux axes, par exemple pour établir des priorités.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Priorité des tâches de documentation"}
quadrantChart
  title Priorité des tâches
  x-axis Effort faible --> Effort élevé
  y-axis Faible valeur --> Forte valeur
  quadrant-1 Planifier
  quadrant-2 Traiter en priorité
  quadrant-3 En tâche de fond
  quadrant-4 Écarter
  Descriptions de pages: [0.2, 0.8]
  Galerie de diagrammes: [0.45, 0.7]
  Version anglaise: [0.85, 0.9]
  Nouvelles icônes: [0.3, 0.25]
  Moteur de diagrammes dédié: [0.9, 0.15]
:::
```
:::

### Flux

`sankey-beta` représente le passage d’un volume d’une étape à une autre. La largeur de chaque bande correspond à la quantité transférée. Utilisez des libellés ASCII, car les caractères cyrilliques empêchent le rendu.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Flux de fichiers pendant la génération"}
sankey-beta
Pages Markdown,Assemblage,118
Configuration des pages,Assemblage,118
Images,Assemblage,40
Assemblage,Pages HTML,118
Assemblage,Index de recherche,118
Assemblage,Ressources,40
:::
```
:::

### Diagramme radar

`radar-beta` compare plusieurs séries selon les mêmes critères.

:::example {label="Diagramme"}
```markdown
:::diagram {engine=mermaid title="Qualité des rubriques de documentation"}
radar-beta
  title Qualité des rubriques
  axis complete["Exhaustivité"], accuracy["Exactitude"], examples["Exemples"], navigation["Navigation"], speed["Rapidité"]
  curve components["Composants"]{5, 4, 5, 4, 3}
  curve settings["Paramètres"]{3, 5, 2, 4, 5}
  max 5
  min 0
:::
```
:::

## Voir aussi

- [Diagramme](/fr/components/code-and-data/diagram/)
- [Exemple interactif](/fr/components/blocks/example/)
- [Formule mathématique](/fr/components/code-and-data/math/)
