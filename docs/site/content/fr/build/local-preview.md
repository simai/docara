---
description: "Générer le site sur son ordinateur avec la commande serve, ouvrir la prévisualisation et vérifier le résultat dans le navigateur."
---

# Prévisualisation locale

La commande `serve` génère d’abord le site pour l’environnement choisi, puis démarre le serveur intégré de PHP.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Si vous avez déjà généré le site, ajoutez `--no-build` :

```bash
php vendor/bin/docara serve local --host=localhost --port=8000 --no-build
```

Avec ServBay ou un autre serveur web local, choisissez `build_local` ou `build_production` comme racine du site. Les fichiers Markdown et JSON du projet se trouvent en dehors du répertoire à servir.

Ouvrez la page d’accueil et une page imbriquée, essayez les thèmes clair et sombre et consultez les onglets Réseau et Console des outils de développement du navigateur.

Sur une page comportant plusieurs titres de niveau 2 ou 3, vérifiez également les points suivants :

- Sur ordinateur, le sommaire reste visible à droite. Le fil d’Ariane et les liens vers les pages précédente et suivante mènent aux pages prévues.
- Jusqu’à 1 152 px de large, le sommaire s’ouvre au-dessus de l’article grâce à l’élément HTML natif `details`.
- Jusqu’à 704 px, les liens vers les pages précédente et suivante se placent l’un sous l’autre sans débordement horizontal.
- La touche Tab déplace le focus de manière visible. Entrée ouvre le lien sélectionné. Un lien vers `#fragment` amène le titre correspondant dans la zone visible.
- Le fil d’Ariane, le sommaire et les liens de navigation restent lisibles dans les deux thèmes.

## Voir aussi

- [Vérifier le site généré](/fr/build/verify/)
- [Générer le site](/fr/build/php-only/)
- [Commande serve](/fr/reference/cli/)
