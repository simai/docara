---
description: Règles de sécurité de la génération, chemins et données refusés, causes d’arrêt et codes de diagnostic.
---

# Sécurité

Docara interrompt la génération dès qu’il ne peut pas valider une entrée. C’est le cas si le JSON est invalide, si un paramètre de composant est inconnu ou si un chemin désigne un emplacement interdit.

Si vous partez d’un symptôme visible sur le site, consultez le [guide de dépannage](/fr/troubleshooting/). Cette page précise les limites appliquées et les codes d’erreur correspondants.

## Principales règles

- Tous les chemins de la configuration sont relatifs et restent à l’intérieur de la racine du site.
- La racine, le répertoire de contenu, le fichier de verrouillage et le répertoire de sortie ne peuvent pas être des liens symboliques.
- Le HTML brut est retiré et les liens dangereux sont interdits.
- Les noms `_docara` et `.docara` sont réservés.
- Docara détecte les pages qui partagent la même adresse avant d’effacer la génération précédente.
- Les champs `source` et `target` des redirections acceptent uniquement des adresses internes sans paramètres de requête ni fragment. Docara rejette les collisions, les redirections vers elles-mêmes, les chaînes, les cycles et les destinations inexistantes avant d’effacer la génération précédente.
- Chaque page appartient au `content_root` d’une seule langue déclarée. Son code de langue doit figurer dans `locales`.
- Les valeurs simples des paramètres des composants sont échappées lors du rendu HTML.
- Docara valide l’index de recherche au regard du schéma avant de nettoyer le répertoire de sortie. Dans le navigateur, la recherche accepte uniquement les adresses du même site comprises dans `base_url` et affiche les résultats sous forme de texte.
- `navigation.hidden` et `search.indexed: false` ne restreignent pas l’accès à une page. Son HTML et les fichiers JSON de recherche restent publics. N’incluez aucune donnée secrète dans les sources ni dans le site généré.
- Les liens vers des ancres sont vérifiés avec les fichiers. Un identifiant HTML en double, une ancre manquante ou un encodage pour cent invalide font échouer la vérification.

## Éléments interdits dans la configuration et le projet

Docara accepte des identifiants et des données. Les gestionnaires exécutables fournis par le projet sont exclus. La génération s’arrête dans les cas suivants.

- Un chemin remonte au-delà de la racine via `..`, est absolu ou inclut un fichier situé hors des répertoires autorisés.
- Un lien symbolique ou physique sort du périmètre autorisé, ou deux noms diffèrent uniquement par la casse.
- Du Markdown ou des paramètres contiennent un nom de classe, une fonction de rappel, un gabarit PHP ou un chemin du système de fichiers.
- Le projet contient du HTML ou du CSS brut, ou intègre du contenu externe en dehors des sources explicitement autorisées ou d’un cadre isolé.
- Deux éléments revendiquent le même espace de noms ou fichier, ou le projet remplace implicitement un composant du paquet.
- Une commande `scaffold`, `qa` ou `preview` tente d’écrire dans les fichiers du paquet, le fichier de verrouillage, les répertoires générés ou un répertoire externe.
- Un plan de modification est périmé ou son empreinte ne correspond plus.

En cas d’erreur, aucun octet n’est modifié hors de la racine vérifiée du projet. Les diagnostics indiquent le chemin relatif, le champ et sa position dans le fichier. Les secrets et les chemins absolus de la machine sont exclus des messages.

## Portée de la documentation

La documentation décrit le fonctionnement vérifié en local. Elle ne garantit pas la prise en charge de chaque composant SIMAI Framework, le fonctionnement entièrement hors ligne ou une recherche intelligente.

## Codes d’erreur

Le [catalogue des codes d’erreur](/fr/reference/errors/) indique la cause et la correction pour chaque code.

- [Pages et Markdown](/fr/reference/errors/content/) couvre les métadonnées, blocs, composants, liens et images.
- [Configuration du site](/fr/reference/errors/site/) couvre les redirections, les langues, `lang.json`, la recherche, les effets et la page 404.
- [Mise à jour de Docara](/fr/reference/errors/upgrade/).
- [Vérification du site généré](/fr/reference/errors/verify-static/) explique les marqueurs de `verify-static`, notamment `@missing-fragment` et `@duplicate-html-id`.

Repérez d’abord le code exact de l’erreur. Corrigez le fichier source, puis relancez la génération et la [vérification du résultat](/fr/build/verify/). Évitez toute correction manuelle du répertoire `build_*`.
