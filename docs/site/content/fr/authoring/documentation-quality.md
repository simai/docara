---
description: Découvrez comment docara qa report attribue une note sur 100, quels critères il vérifie et comment utiliser le mode strict en CI et préparer la relecture.
tags: [quality, score, check, report, ci, ai]
profile: reference
---

# Qualité de la documentation

`docara qa report` examine le site compilé et attribue à sa documentation une note sur 100. Il indique quelles pages demandent une intervention et quelles corrections traiter en premier. La commande `docara qa review-packet` prépare les questions à soumettre à un rédacteur ou à un assistant IA pour déterminer si la page est exacte, compréhensible et permet au lecteur d’accomplir sa tâche.

Les deux commandes fonctionnent hors ligne et laissent les pages intactes. Docara ne fait appel à aucun service d’IA. Un même site reçoit toujours la même note.

## Exécuter la commande

Compilez le site, puis générez le rapport pour cette compilation :

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
php vendor/bin/docara qa report --env=production --html --top=15
```

| Option | Fonction |
| --- | --- |
| `--env` | Choisit la compilation à examiner dans `build_<env>/`. La valeur par défaut est `local`, comme pour `docara build`. |
| `--top` | Nombre de résultats dans la liste des corrections prioritaires (10 par défaut). |
| `--html` | Enregistre également le rapport sous forme de page HTML. |
| `--min-score` | Active le mode strict. La commande échoue si la note est inférieure au seuil indiqué. |
| `--json` | Affiche les résultats au format JSON. |

Les rapports sont enregistrés à côté de la compilation, dans `build_production.docara/quality-report.json` et, avec `--html`, dans `build_production.docara/quality-report.html`. Ils ne figurent pas sur le site publié.

Exemple de sortie :

```text
Documentation quality: 93/100 — 102 page(s) scored, 48 need attention, 15 skipped.

  completeness   83
  freshness      n/a (documentation tracking off)
  findability    93
  readability    95
  accessibility  100
  links          100

Fix first:
  1. +0.07  /fr/components/images-and-files/figure/  QUALITY_DESCRIPTION_MISSING
       No description in front matter or in the page file. Add description: one sentence about what the reader gets from the page.

Biggest gains by check (fixed on every page):
  +2.86  QUALITY_DESCRIPTION_MISSING on 42 page(s)

Report (json): build_production.docara/quality-report.json
```

Si le projet contient un fichier `docara.authoring.json`, la commande `docara build` affiche la note en fin de compilation :

```text
Documentation quality: 93/100, 48 page(s) need attention (docara qa report --env=production).
```

Sans ce fichier, la sortie reste inchangée. La note ne bloque jamais la compilation elle-même.

## Critères vérifiés

Les vérifications se répartissent en six groupes. Chacune possède un code stable, un niveau et une recommandation. Un avertissement (`warning`) indique un obstacle probable pour le lecteur. Un conseil (`advice`) signale un point à examiner.

| Groupe | Vérifications |
| --- | --- |
| Exhaustivité | La page contient les éléments exigés par son profil. Sa `description` compte entre 40 et 160 caractères. Le texte comporte au moins 80 mots. Il ne reste ni consignes de `scaffold page` ni liens vers des brouillons. |
| Actualité | Les sources suivies n’ont pas changé depuis la dernière révision. Ce critère s’applique uniquement si le [suivi de la documentation](/fr/authoring/documentation-tracking/) est activé. |
| Facilité de recherche | La page figure dans le menu et dans les résultats de recherche. D’autres pages pointent vers elle. Elle contient des liens vers d’autres pages ou propose des lectures complémentaires. Elle possède des étiquettes ou reprend un mot du titre dans la description ou le premier paragraphe. |
| Lisibilité | Les phrases comptent en moyenne 20 mots au plus et aucune ne dépasse 40 mots. La page compte au maximum 2 500 mots et contient des sections `##` au-delà de 600 mots. Aucun titre n’est de niveau 5 ou 6. Dans une langue utilisant une autre écriture, au plus 25 % des mots sont en caractères latins. Le glossaire explique les termes anglais. |
| Accessibilité | Les images ont un texte de remplacement (`alt`). Les liens précisent leur destination au lieu de dire « ici ». La page commence par un seul titre `#`. Les titres respectent la hiérarchie, les tableaux ont un en-tête et la langue de la page est déclarée. |
| Liens | Les liens pointent vers des pages et fichiers présents dans la compilation. Les ancres `#…` indiquées existent dans les pages cibles. |

La page [Erreurs de qualité de la documentation](/fr/reference/errors/quality/) détaille les codes, leurs causes et les corrections.

Le décompte des mots exclut les blocs de code, les exemples interactifs et les boutons. La proportion de mots en caractères latins est calculée uniquement pour les autres écritures, par exemple en russe, en ukrainien ou en chinois. Docara reconnaît `glossary.md` et deux noms russes signifiant « glossaire » et « dictionnaire ». Pour utiliser un autre nom, indiquez son adresse dans `quality.glossary`. Un terme est un mot en lettres latines minuscules qui apparaît au moins deux fois. Les noms propres comme Docara, les sigles comme JSON et les mots anglais courants comme source, output et title sont exclus. Le singulier et le pluriel comptent pour un seul terme : asset couvre aussi assets.

Docara considère que la page annonce son sujet si la description ou le premier paragraphe reprend, même sous une forme fléchie, au moins un mot de quatre lettres ou plus du titre. Ainsi, « Update errors » correspond à « error codes ». Les éléments d’un mot composé avec des traits d’union sont comparés séparément. Si aucun mot du titre ne dépasse trois lettres, comme dans « API », la vérification est omise.

Les pages portant `noindex` sont exclues de la note puisque le site demande expressément aux moteurs de recherche de les ignorer.

## Calcul de la note

La même formule s’applique à tous les sites :

1. Chaque groupe commence à 100 points par page. Un avertissement retire 25 points et un conseil 10 points. Chaque vérification déduit des points une seule fois, même si le problème se répète sur la page. Le minimum par groupe est de 0.
2. La note de la page est une moyenne pondérée : exhaustivité 25, actualité 10, facilité de recherche 20, lisibilité 15, accessibilité 15 et liens 15. Lorsqu’un groupe ne s’applique pas, par exemple l’actualité si le suivi est désactivé, il est écarté et les autres conservent leurs poids relatifs.
3. La note d’un groupe pour l’ensemble du site et la note globale du site sont les moyennes arithmétiques des notes des pages.

Par exemple, une description manquante (avertissement d’exhaustivité) et un sujet ambigu (conseil de facilité de recherche) ramènent ces deux groupes à 75 et à 90. Les autres restent à 100. Sans suivi, les poids totalisent 90. La note vaut donc (25 × 75 + 20 × 90 + 15 × 100 × 3) / 90 ≈ 91.

Une page demande une intervention si elle échoue à au moins une vérification de niveau `warning`.

## Corrections prioritaires

Pour chaque problème, le rapport calcule combien de points le site gagnerait si l’on corrigeait ce seul problème. La liste « Fix first » est triée selon ce gain. À gain égal, les avertissements passent en premier, puis les pages qui reçoivent le plus de liens.

La rubrique « Biggest gains by check » indique le gain attendu si l’on corrige le même problème sur toutes les pages concernées. Elle aide à organiser une révision d’ensemble.

## Mode strict en intégration continue

Par défaut, le rapport sert uniquement de conseil. Pour qu’une note insuffisante fasse échouer la vérification en CI, définissez un seuil :

```bash
php vendor/bin/docara qa report --env=production --min-score=80
```

Vous pouvez aussi définir le seuil une fois pour toutes dans `docara.authoring.json` :

```json
{
  "schema": "docara.authoring.v1",
  "quality": {
    "min_score": 80,
    "glossary": "/fr/reference/glossary/",
    "exclude": ["examples/**"]
  }
}
```

| Champ | Fonction |
| --- | --- |
| `quality.min_score` | Seuil de 0 à 100. En dessous, `qa report` renvoie le code de sortie 1 et `QUALITY_SCORE_BELOW_MINIMUM`. L’option `--min-score` est prioritaire. |
| `quality.glossary` | Adresse du glossaire. Indiquez-la si son nom de fichier diffère des noms reconnus par défaut. |
| `quality.exclude` | Pages exclues de la note, par exemple les exemples internes. Les chemins sont relatifs au dossier de la langue. Comme dans `rules`, `*` correspond à une partie d’un nom et `**` à un nombre quelconque de dossiers. |

## Relecture du contenu

L’exactitude d’une page demande un jugement éditorial. La commande `docara qa review-packet` prépare une série de questions pour un rédacteur ou un assistant IA :

```bash
php vendor/bin/docara qa review-packet /fr/start/quick-start/ --env=production
php vendor/bin/docara qa review-packet --env=production
```

Indiquez une adresse pour examiner une page, ou omettez-la pour traiter tout le site. Les fichiers sont enregistrés dans `build_production.docara/review-packets/`, en JSON pour les outils et en Markdown pour la lecture. Le dossier contient :

- Quatre questions par page : les faits correspondent-ils aux sources, le texte est-il compréhensible, permet-il d’accomplir la tâche et les exemples fonctionnent-ils ?
- Des questions propres au profil. Pour un guide pratique, par exemple : tous les prérequis sont-ils expliqués avant la première étape ?
- Le texte, le profil, le public indiqué dans `audiences` et les sources suivies de chaque page.
- Les problèmes relevés par le dernier `qa report`.
- Le format de réponse : question, verdict (`pass`, `fail` ou `unsure`), citation et correction.

Le fichier `AGENTS.md` créé par `docara init` invite les assistants IA à exécuter `qa report` et `qa review-packet` pour chaque page modifiée. Les outils MCP `docara_qa_report` et `docara_qa_review_packet` offrent les mêmes opérations.

## Points hors du rapport

- Liens externes : la vérification s’effectue hors ligne.
- Exactitude des faits et des exemples : elle s’évalue pendant la relecture.
- Style et mise en page : vérifiez-les dans le navigateur avec `docara qa smart`, `region` et `layout`. Consultez les [commandes de la CLI](/fr/reference/cli/#qa).

## Voir aussi

- [Profils de page](/fr/authoring/page-profiles/) : éléments obligatoires pour chaque type
- [Suivi de la documentation](/fr/authoring/documentation-tracking/) : sources du groupe « Actualité »
- [Erreurs de qualité de la documentation](/fr/reference/errors/quality/) : liste des codes
- [Commandes de la CLI](/fr/reference/cli/#qa) : options de `qa report` et `qa review-packet`
- [Vérifier la compilation](/fr/build/verify/)
