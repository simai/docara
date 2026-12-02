---
description: Vérifier un site statique avec verify-static. La commande lit les fichiers générés et signale les incohérences sans exécuter le PHP du projet ni modifier le résultat.
---

# Vérifier le site généré

`verify-static` contrôle le site portable après sa génération. La commande lit les fichiers statiques, sans exécuter la configuration PHP du projet. Si un fichier enfreint le contrat attendu, elle signale l’erreur, renvoie un code d’échec et laisse les fichiers en l’état.

## Indiquer le répertoire

```bash
php vendor/bin/docara verify-static build_production
```

## Utiliser le répertoire par défaut

```bash
php vendor/bin/docara verify-static
```

Sans argument, la commande vérifie `build_production`.

## Rapports de génération

Le vérificateur lit les rapports de génération dans le répertoire voisin `build_production.docara/`. Pour les sites générés avec Docara 3.0.0, il utilise leur ancien emplacement, le sous-répertoire `.docara/` du site. Si vous avez déjà copié le site sur un serveur sans ses rapports, indiquez leur emplacement explicitement.

```bash
php vendor/bin/docara verify-static /var/www/docs --receipts=build_production.docara
```

Si les rapports se trouvent à l’extérieur mais que le répertoire vérifié contient encore un sous-répertoire `.docara/`, la commande échoue avec le marqueur `@build-receipts-in-output`. Les fichiers internes de génération doivent rester en dehors du répertoire publié.

## Éléments vérifiés

- Le manifeste `resolved-page-plans.json` fourni avec les rapports.
- La correspondance entre les pages déclarées et les fichiers générés.
- Les chemins locaux, les liens et leurs fragments.
- L’unicité des identifiants HTML et l’encodage des fragments.
- Les ressources publiées avec le contenu.
- L’index de recherche et la version du moteur de recherche utilisée par le site.
- Le rapport des redirections, les pages statiques de redirection et leurs destinations.
- Le catalogue des composants effectivement disponibles et l’existence du fichier Markdown source de chaque page de composant.
- Les ressources de SIMAI Framework copiées pour chaque page et les feuilles communes `docara-shell.<sha256>.css`. Pour chacune, le vérificateur compare les octets au contenu des CSS sources. Il vérifie aussi que la page charge les fichiers dans l’ordre du rapport, que les CSS sources correspondent exactement à ceux de la page et que l’ordre de la cascade est conservé.
- Tout élément manquant ou superflu dans le périmètre du manifeste.

Un code de sortie nul confirme la cohérence du répertoire vérifié. Le déploiement en production et la publication d’une version nécessitent leur propre autorisation.

## Procédure conseillée

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Ouvrez `http://127.0.0.1:8000`. Testez la page d’accueil, une page imbriquée, la recherche et un lien vers une ancre. Arrêtez le serveur avec `Ctrl+C`.

L’option `--no-build` sert exactement le répertoire qui vient de passer la vérification. Ouvrez l’aperçu en HTTP. Évitez `file://`.

## En cas d’échec

1. Suspendez la publication du répertoire.
2. Repérez le premier marqueur de diagnostic ou le premier fichier signalé.
3. Corrigez le Markdown, le JSON source ou la ressource d’exécution à l’origine de l’erreur.
4. Laissez le contenu de `build_production` tel quel.
5. Relancez la génération, puis la vérification dans le même ordre.

Les marqueurs suivants concernent fréquemment les liens et leurs fragments.

- `@missing-fragment`
- `@duplicate-html-id`
- `@unsafe-fragment-encoding`

La [référence de verify-static](/fr/reference/errors/verify-static/) décrit chaque marqueur, sa cause et la correction à apporter. Le [catalogue des erreurs](/fr/reference/errors/) répertorie les codes de génération. Si la cause reste inconnue, conservez la commande, son code de sortie, sa sortie complète, la révision exacte des sources et le chemin du répertoire vérifié.

## Poids des pages

`verify-static` n’impose aucune limite de taille. Pour détecter une image volumineuse ou une police superflue avant publication, lancez un contrôle distinct sur le répertoire généré.

```bash
php vendor/simai/docara/scripts/verify-page-weight.php build_production --config=page-weight.json
```

Pour chaque page, le script additionne le poids du HTML et des ressources que la page fait charger. Il inclut les feuilles de style et leurs `@import`, les scripts, les ressources préchargées, le favicon, les images (la plus grande variante de chaque `srcset`), les polices et les arrière-plans CSS. Il compte la police déclarée par `@font-face` ou la ressource référencée par `url()` si la page contient toutes les classes du sélecteur. Pour une police avec `unicode-range`, le texte doit aussi contenir un caractère de la plage. Parmi les graisses d’une famille, le script retient celle qui est la plus proche de la normale (400). Le navigateur charge les autres seulement lorsqu’un texte ou une icône les utilise. Chaque fichier compte une seule fois par page. Les fichiers chargés ensuite par les scripts échappent à cette analyse statique. Sur le site de documentation, ils représentent environ 0,8 Mo par page.

Le contrôle échoue dans les cas suivants.

- Le poids de la page dépasse `max_page_bytes` (3 Mo par défaut).
- Une image dépasse `max_image_bytes` (1 Mo par défaut).
- Une page charge la police Material Symbols complète alors que toutes ses icônes appartiennent au sous-ensemble de l’interface et qu’aucune n’utilise de variante.
- Pour une balise `<img>` avec un attribut `width` ou `height`, la dimension de l’image matricielle dépasse la dimension déclarée d’un facteur supérieur à `image_oversize_ratio` (2,5 par défaut).

Définissez les seuils dans un fichier JSON. La propriété `pages` permet d’adapter le budget d’une page précise.

```json
{
  "max_page_bytes": 4500000,
  "max_image_bytes": 1300000,
  "pages": {
    "/fr/components/code-and-data/diagram/": {"max_page_bytes": 6900000, "reason": "Mermaid"}
  }
}
```

Les options `--max-page-bytes`, `--max-image-bytes`, `--image-oversize-ratio` et `--base-url` ont priorité sur le fichier. Utilisez `--json` pour obtenir un rapport exploitable par un programme. Les pages de redirection sont exclues de ce contrôle.

## Vérifier la reproductibilité

Pour une version candidate, générez deux fois le site depuis les mêmes sources figées, chaque fois dans un répertoire vide. Comparez les empreintes canoniques des deux arborescences. Un répertoire de travail modifiable ou un ancien `build_*` ignoré par Git ne permet pas d’établir cette preuve.

[Pourquoi la génération doit être déterministe](/fr/build/php-only/#reproductibilité).
