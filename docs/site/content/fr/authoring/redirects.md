---
description: Conservez les anciennes adresses après un changement de route. Déclarez les redirections dans redirects.json, sans page Markdown intermédiaire ni code PHP.
---

# Redirections

Lorsqu’une page publiée change d’adresse, une redirection permet aux anciens liens de continuer à mener au même contenu. Dans un projet Docara portable, c’est une entrée déclarative de la compilation. Il n’est pas nécessaire d’ajouter des pages Markdown intermédiaires ni du code PHP.

## Activation

Indiquez le nom du fichier dans la configuration du site :

```json
{
  "schema": "docara.site.v1",
  "redirects_file": "redirects.json"
}
```

Créez `redirects.json` :

```json
{
  "schema": "docara.redirects.v1",
  "version": 1,
  "redirects": [
    {
      "from": "guide/old-install",
      "to": "start"
    }
  ]
}
```

`from` et `to` sont des routes sans `/` au début ni à la fin. Un `to` vide renvoie à l’accueil sous la `base_url` actuelle. Un `from` vide est réservé à la redirection de langue du système et ne peut être utilisé dans votre fichier. Le compilateur applique `base_url` automatiquement.

### Viser une section précise

Si une ancienne page est devenue une section d’une autre page, ajoutez son ancre à `to` après `#`, exactement comme dans l’adresse :

```json
{ "from": "components/tree-item", "to": "components/blocks/tree#élément" }
```

Le lecteur arrive directement au titre « Élément ». Les ancres peuvent utiliser toute écriture. La compilation encode l’URL publiée (`%C3%A9l%C3%A9ment`) et le navigateur cherche l’identifiant d’origine. Si la page ne contient aucun élément portant cet `id`, `verify-static` échoue.

Avec des routes symétriques par langue, une étape de publication distincte crée `/` → `/<default_locale>/`. Si `legacy_unprefixed_redirects` est activé, elle génère aussi les redirections des anciennes pages sans préfixe. Elles figurent dans `build_<environment>.docara/locale-routes.json`. Ne les dupliquez pas dans `redirects.json`.

## Résultat de la compilation

Dans le répertoire de l’ancienne route, Docara écrit un fichier statique `index.html` contenant :

- Un lien `canonical` vers la destination sans son fragment.
- La directive `robots: noindex`.
- Une redirection par balise meta refresh.
- Un lien ordinaire visible vers la même destination.

`build_<environment>.docara/redirects.json` consigne aussi l’empreinte SHA-256 de la source normalisée sous forme canonique, la langue, `documentation_version`, `base_url`, le fichier de sortie et les URL finales. Ce registre sert à vérifier et publier le résultat. La mise en forme du JSON et l’ordre des entrées ne changent pas l’empreinte.

Le fichier statique ne garantit pas un statut HTTP `301` ou `308` : celui-ci dépend de l’hébergement. Si votre migration publique exige ce statut pour le référencement, générez la règle serveur à partir de la même liste validée et faites-la approuver séparément.

## Erreurs qui arrêtent la compilation

Docara s’arrête avant de nettoyer la sortie précédente dans les cas suivants :

- La destination ne correspond à aucune page générée.
- La source entre en conflit avec une page, un répertoire, un fichier ou une route de service.
- La source et la destination sont identiques.
- La destination est elle-même source d’une redirection et forme une chaîne ou une boucle.
- Une URL externe, une chaîne de requête, une sortie du répertoire ou un encodage dangereux est présent.
- L’ancre est vide ou contient un espace ou un deuxième `#`.
- Le chemin du fichier traverse un lien symbolique ou physique, ou le fichier ne respecte pas le schéma.

L’ordre des éléments du tableau d’entrée n’influe pas sur le résultat : le registre et les fichiers de sortie sont triés de manière canonique.

## Langues

Une redirection ne prouve pas l’équivalence de deux contenus. Évitez d’envoyer le lecteur vers une autre langue uniquement pour contourner une 404. Conservez l’ancienne référence ou préparez une page dans la même langue dans une variante distincte du site.

Après chaque modification, exécutez :

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Testez par HTTP l’URL source et une page de destination ordinaire de la même compilation.

## Voir aussi

- [Menu et sections](/fr/authoring/navigation/) : changer l’adresse d’une page.
- [Site multilingue](/fr/authoring/multilingual-site/) : rediriger les anciennes routes sans préfixe.
- [Codes d’erreur des redirections](/fr/reference/errors/site/#redirections)
