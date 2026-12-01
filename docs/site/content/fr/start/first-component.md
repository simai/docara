---
description: Créez un composant de projet avec scaffold, appliquez les classes de SIMAI Framework et insérez-le dans une page en vingt minutes.
tags: [tutoriel, composant-de-projet, smart, scaffold]
profile: tutorial
---

# Tutoriel : votre premier composant de projet

Si les blocs existants ne suffisent pas, créez un composant propre à votre projet. En une vingtaine de minutes, vous allez créer une carte d’information avec un titre et du texte, la mettre en forme avec les classes de SIMAI Framework et l’ajouter à l’accueil.

Le tutoriel se déroule en six étapes :

1. Déclarer l’espace de noms des composants du projet.
2. Générer le plan de création du composant.
3. Appliquer le plan.
4. Mettre en forme le modèle.
5. Insérer le composant dans la page.
6. Compiler le site et vérifier le résultat.

Partez du projet du [démarrage rapide](/fr/start/quick-start/). Vous pouvez le créer avec `php vendor/bin/docara init . --lang=en`.

## 1. Déclarer l’espace de noms

Les composants du projet partagent un préfixe qui les distingue des composants intégrés. Ajoutez le champ `smart` à `docara.json` :

```json {title="docara.json"}
{
  "smart": { "namespace": "project" }
}
```

Conservez les autres champs du fichier. Les noms `ui` et `docara` sont réservés aux composants intégrés.

## 2. Générer le plan

```bash
php vendor/bin/docara scaffold smart project.notice-card --dry-run
```

La commande indique les fichiers qu’elle prévoit de créer, sans les écrire. Le champ `plan_id` contient l’identifiant du plan :

```text
"plan_id": "3fe97af5…"
```

## 3. Appliquer le plan

Transmettez l’identifiant complet :

```bash
php vendor/bin/docara scaffold --apply=<plan_id>
```

La commande crée trois fichiers :

```text
smart/project.notice-card/
  manifest.json          description, paramètres, fonction et accessibilité
  view/default.json      vue par défaut
  template/default.php   modèle qui produit le HTML
```

Le manifeste `manifest.json` déclare déjà deux paramètres obligatoires, `title` et `text`. Vérifiez le composant généré :

```bash
php vendor/bin/docara validate smart project.notice-card
```

Tous les contrôles doivent afficher `PASS`.

## 4. Mettre en forme le modèle

Le modèle reçoit ses paramètres dans `$props` et génère le HTML. Remplacez le contenu de `smart/project.notice-card/template/default.php` par :

```php {title="smart/project.notice-card/template/default.php"}
<?php

declare(strict_types=1);

$title = htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$text = htmlspecialchars((string) ($props['text'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo '<aside data-docara-smart="project.notice-card" class="flex flex-col gap-1/2 p-2 radius-surface border bg-surface-page m-bottom-1">'
    . '<strong>' . $title . '</strong>'
    . '<p class="m-0">' . $text . '</p>'
    . '</aside>';
```

- `htmlspecialchars` échappe le texte pour empêcher l’insertion de balisage par les paramètres. Conservez cet appel.
- Les classes `flex`, `p-2`, `radius-surface`, `border` et `bg-surface-page` sont des utilitaires de SIMAI Framework. Docara charge leurs styles et adapte leurs couleurs au thème clair ou sombre.

## 5. Insérer le composant dans la page

Ajoutez ces lignes à la fin de `content/en/index.md` :

```markdown
:::project.notice-card
{"title":"Nouvelle version","text":"La mise à jour du service accélère la recherche."}
:::
```

Écrivez les paramètres en JSON entre les lignes `:::`.

## 6. Compiler et vérifier

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Ouvrez `http://127.0.0.1:8000/` et allez en bas de la page d’accueil. Vous devez voir une carte bordée, avec le titre « Nouvelle version » et le texte en dessous. Arrêtez l’aperçu avec `Ctrl+C`.

Testez maintenant la validation des paramètres. Retirez `"text"` de l’appel au composant et recompilez. La compilation s’arrête :

```text
[PORTABLE_SMART_PROPS_INVALID] Portable Smart [project.notice-card] has invalid [props.text.required]. Source [content/en/index.md:38:1].
```

Le message indique le paramètre et le numéro de ligne. Rétablissez `"text"`.

## Dépannage

| Message | Solution |
| --- | --- |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | Le nom du composant doit commencer par l’espace de noms défini dans `docara.json`. Reprenez l’étape 1 et utilisez `project.<nom>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | L’identifiant transmis à `--apply` est incomplet. Copiez `plan_id` en entier. |
| `SCAFFOLD_TARGET_EXISTS` | Ce composant existe déjà. Choisissez un autre nom. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | Vérifiez l’orthographe du nom dans la page. Le composant indiqué est introuvable dans `smart/`. |

Consultez les autres codes dans les [erreurs des outils de développement](/fr/reference/errors/developer/) et les [erreurs de styles et d’extensions](/fr/reference/errors/extend/#composants-du-projet).

## Pour aller plus loin

- [Composants Smart](/fr/development/smart-components/) décrit l’organisation des styles et des scripts dans `assets/`, des vues et des préréglages d’un composant de projet.
- Le [SDK pour les développeurs et les agents d’IA](/fr/development/developer-sdk/) présente la procédure complète, de la création du plan à la vérification du résultat.
- Vous pouvez insérer le composant dans une [bande de contenu mise en forme](/fr/components/layout/surface/) si vous déclarez qu’il accepte cette imbrication.
