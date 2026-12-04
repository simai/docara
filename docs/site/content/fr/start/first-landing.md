---
description: Créez en quinze minutes une page de présentation avec un bandeau d’accueil, trois avantages et un appel à l’action à partir d’un projet vide.
tags: [tutoriel, présentation, accueil, landing]
profile: tutorial
---

# Tutoriel : votre première page de présentation

Vous allez créer une page de présentation pour un service fictif de prise de notes. Elle comprendra un bandeau d’accueil avec un titre et un bouton, trois avantages et un appel à l’action. Prévoyez environ quinze minutes.

Le tutoriel se déroule en six étapes :

1. Créer un projet.
2. Configurer la page de présentation.
3. Ajouter le bandeau d’accueil.
4. Présenter les avantages.
5. Terminer par un appel à l’action.
6. Compiler le site et l’ouvrir dans un navigateur.

Installez PHP 8.2 ou ultérieur, Composer et Node.js 20 ou ultérieur, comme pour le [démarrage rapide](/fr/start/quick-start/).

## 1. Créer un projet

```bash
mkdir notes-site
cd notes-site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=en
```

La commande crée un petit site à partir du modèle anglais. Sa page d’accueil se trouve dans `content/en/index.md`.

## 2. Configurer la page de présentation

Une page de présentation utilise une mise en page sans menu latéral et peut afficher des blocs sur toute la largeur de la fenêtre. Créez le fichier de configuration `content/en/product.page.json` :

```json {title="content/en/product.page.json"}
{
  "schema": "docara.page.v1",
  "title": "Service de prise de notes",
  "description": "Découvrez le service de prise de notes et apprenez à l’utiliser.",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true }
}
```

- `"preset": "landing"` sélectionne la mise en page de présentation.
- `"navigation": { "hidden": true }` masque la page dans le menu latéral de la documentation. Les lecteurs y accèdent généralement par un lien.

## 3. Ajouter le bandeau d’accueil

Créez `content/en/product.md` avec ce bandeau :

```markdown {title="content/en/product.md"}
:::hero {layout=centered padding=2xl}
# Retrouvez vos notes sans les chercher

Le service rassemble les notes de vos e-mails, discussions et documents
et les affiche là où vous travaillez.

[Commencer gratuitement](/getting-started/first-page/)
:::
```

Le [bandeau d’accueil](/fr/components/layout/hero/) contient un seul titre `#`, une description et un lien qui devient un bouton. `layout=centered` centre le contenu et `padding=2xl` donne de la hauteur au bandeau.

## 4. Présenter les avantages

Ajoutez les lignes suivantes au même fichier :

```markdown
## Ce que propose le service

:::features
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **Recherche sémantique.** Retrouvez une note même si vous avez oublié les mots exacts.
- :icon[sync]{size=2 container=square variant=tonal scheme=primary} **Synchronisation.** Consultez les mêmes notes sur votre téléphone et votre ordinateur.
- :icon[lock]{size=2 container=square variant=tonal scheme=primary} **Confidentialité.** Vos notes sont chiffrées pendant leur stockage.
:::
```

Chaque élément de la liste du bloc `features` devient une carte avec une icône, un titre en gras et du texte. Vous trouverez les noms d’icônes dans [Icône](/fr/components/inline/icon/).

## 5. Terminer par un appel à l’action

Ajoutez ces lignes à la fin du fichier :

```markdown
## Essayez le service dès aujourd’hui

Les trente premiers jours sont gratuits, sans carte bancaire.

:::cta
[Créer un compte](/getting-started/first-page/)
:::
```

Le bloc `cta` contient exactement un lien. Placez le titre et le texte explicatif avant le bloc, en Markdown ordinaire.

## 6. Compiler et ouvrir la page

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Ouvrez `http://127.0.0.1:8000/product/`. Le bandeau affiche le titre « Retrouvez vos notes sans les chercher » et un bouton. Plus bas se trouvent les trois cartes et le bouton « Créer un compte ». À droite de l’en-tête, ouvrez les réglages avec la roue dentée et vérifiez la page dans les thèmes clair et sombre.

Arrêtez l’aperçu avec `Ctrl+C`.

## Dépannage

| Message | Solution |
| --- | --- |
| `MARKDOWN_CTA_LINK_REQUIRED` | Le bloc `cta` doit contenir exactement un lien. Placez le titre et le texte avant le bloc. |
| `MARKDOWN_BLOCK_UNCLOSED` | Il manque une ligne `:::` à la fin d’un bloc. Vérifiez la fermeture de chaque bloc. |
| `MARKDOWN_HERO_H1_REQUIRED`, `MARKDOWN_HERO_STRUCTURE_INVALID` | Respectez l’ordre du bandeau : un seul titre `#`, puis le texte, les liens et l’image. |

Les autres codes figurent dans la [référence des erreurs](/fr/reference/errors/content/).

## Pour aller plus loin

- Ajoutez une image au bandeau. Consultez la variante `layout=split` dans [Bandeau d’accueil](/fr/components/layout/hero/).
- Découvrez les autres [blocs pour pages de présentation](/fr/components/layout/landing-blocks/).
- Utilisez la page de présentation comme page d’accueil, comme sur [le site de cette documentation](/fr/landing/).
