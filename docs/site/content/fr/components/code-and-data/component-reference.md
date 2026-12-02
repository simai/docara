---
description: Générer la référence d’un composant à partir de ses manifestes et traduire ses attributs, événements, méthodes, variables CSS et informations d’accessibilité à l’aide d’un dictionnaire.
---

# Référence d’un composant

La référence présente la balise, les attributs, les événements, les méthodes, les variables CSS et les informations d’accessibilité du composant. Docara lit ces données dans les manifestes à la génération pour que la page corresponde à la version distribuée. Insérez le bloc sur la page du composant, sous un titre comme « Paramètres » ou « Référence ».

## Exemple

:::example {label="Référence d’un composant"}
```markdown
:::component_reference {component=demo-counter}
:::
```
:::

## Syntaxe

```markdown
:::component_reference {component=sf-view-table}
:::
```

- Laissez le bloc vide. Docara en produit le contenu à la génération.
- `component` désigne la balise du composant. Docara recherche dans le projet `components/<dossier>/smart.manifest.json` ainsi que `components/<dossier>/component.json` s’il existe. Le dossier reprend le nom de la balise sans le préfixe `sf-`. Ainsi, `sf-view-table` correspond à `components/view-table/` et `demo-counter` à `components/demo-counter/`. Cette organisation est celle du dossier `smart/` livré avec SIMAI Framework ou avec un ensemble de composants. Vous pouvez donc en reprendre directement les dossiers.
- Le manifeste doit déclarer la même balise dans `custom_element`, sous peine d’interrompre la génération.

```text
docara.json
components/
  view-table/
    smart.manifest.json
    component.json
content/
  fr/
    lang.json
    component-reference.json
```

## Contenu de la référence

| Section | Source |
| --- | --- |
| `overview` | Balise, `summary`, `id`, `version` et `lifecycle` du manifeste. |
| `attributes` | `inputs.properties` fournit le type ou les valeurs admises, la valeur par défaut et la `description`. Les attributs obligatoires proviennent de `inputs.required`. |
| `events` | `events` fournit les données de `detail` à partir de `payload` ainsi que le résumé `summary`. Les anciens noms déclarés avec `alias_of` figurent sous le tableau. |
| `methods` | `methods` fournit les arguments, la valeur de retour `returns` et le résumé `summary`. |
| `css` | `css-variables` dans `component.json` fournit le nom et le type. |
| `accessibility` | `accessibility` décrit le rôle, le nom accessible, les touches et la gestion du focus. |

Les descriptions qui répètent simplement le nom, comme « Public runtime method reset. », sont omises. Si une section manque dans le manifeste, son titre reste visible, accompagné de la mention « Non déclaré dans le manifeste. »

## Variantes

### Afficher certaines sections

`sections` sélectionne les sections et leur ordre. Si vous en affichez plusieurs, chacune reçoit un titre de niveau trois, à l’exception de `overview`. Pour une seule section, le bloc laisse l’auteur de la page fournir le titre.

:::example {label="Événements uniquement"}
```markdown
:::component_reference {component=demo-counter sections=events}
:::
```
:::

## Traduction

Les manifestes sont rédigés en anglais. Pour afficher la référence dans la langue de la page, placez un dictionnaire `component-reference.json` dans le dossier de contenu de cette langue, à côté de `lang.json`.

```json
{
    "schema": "docara.component_reference.v1",
    "strings": {
        "The current value.": "La valeur actuelle.",
        "css:--demo-counter-gap": "Espacement entre le champ et les boutons."
    }
}
```

- La clé reprend exactement la chaîne du manifeste et la valeur contient sa traduction. Les accents graves dans la traduction délimitent du code.
- Les variables CSS de `component.json` n’ont pas de description destinée au lecteur. Renseignez-la avec la clé `css:<nom de variable>`. Sans dictionnaire, la colonne de description reste vide.
- Pour une langue sans dictionnaire, le bloc reprend les textes du manifeste.
- À chaque génération, Docara vérifie le dictionnaire. Si une chaîne affichée n’est pas traduite, la génération s’arrête avec `COMPONENT_REFERENCE_TRANSLATION_MISSING` et indique les premières chaînes concernées. Si une entrée ne sert plus à aucun bloc du site, la génération complète s’arrête avec `COMPONENT_REFERENCE_TRANSLATION_STALE`. Supprimez l’entrée ou adaptez-la au nouveau texte du manifeste. La génération d’une seule page ne recherche pas les entrées obsolètes à l’échelle du site.

Les libellés de la référence, dont « Attributs », « Valeur par défaut » et « Description », correspondent aux clés `reference.*` dans [lang.json](/fr/reference/lang-json/). Vous pouvez les personnaliser.

## Accessibilité

- Les attributs, événements, méthodes et variables CSS sont présentés dans des tableaux munis d’en-têtes de colonne.
- La balise, le contrat et l’accessibilité sont décrits dans des listes de définitions. Les lecteurs d’écran associent chaque terme à sa valeur.
- Les titres des sections apparaissent dans le sommaire de la page.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `component` (obligatoire) | chaîne | — | Balise du composant à décrire, par exemple `sf-view-table`. Les manifestes sont lus dans `components/<dossier>/`. |
| `sections` | chaîne | `overview,attributes,events,methods,css,accessibility` | Sections à afficher dans l’ordre souhaité, séparées par des virgules. Valeurs possibles : `overview`, `attributes`, `events`, `methods`, `css`, `accessibility`. Toutes sont affichées par défaut. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Erreurs des pages et du Markdown](/fr/reference/errors/content/)
- [Libellés de l’interface dans lang.json](/fr/reference/lang-json/)
