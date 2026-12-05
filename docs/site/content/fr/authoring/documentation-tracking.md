---
description: Vérifiez si les pages et les exemples reflètent toujours le contrat public du projet. Le suivi est facultatif.
title: Suivi de la documentation
profile: reference
---

# Suivi de la documentation

Docara peut indiquer quelles pages de référence et quels exemples correspondent à l’API publique actuelle du projet. Le suivi est facultatif. Sans `documentation_tracking`, le site conserve son fonctionnement habituel.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## Sources

Le fournisseur intégré `simai_framework` lit les éléments du Core, les utilitaires, les composants ordinaires et les composants Smart à partir du contrat exact lié par empreinte à la version verrouillée du Framework. Pour les anciennes distributions sans cette référence, il utilise un adaptateur compatible avec `rule.json` et signale que la précision est limitée. Pour les autres projets, utilisez `provider: "contract_json"` et un fichier conforme au schéma `docara.documentation_source.v1`. Le contrat consigne uniquement les clés stables et le comportement public. Une modification du format interne du code ne change pas l’empreinte.

## Fichiers décrits par une page

Le fournisseur `page_sources` convient à du code dans n’importe quel langage : une page énumère les fichiers qu’elle décrit, et Docara consigne le SHA-256 de leur contenu lors de l’acceptation de la page. Dès que l’un de ces fichiers change, la page prend l’état `changed` et le rapport indique quels fichiers ont changé.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: Paramètres
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots` : noms des dossiers de code, relatifs au dossier du site (`../ui-source`) ou absolus. Un chemin `root:path` part de ce dossier ; un chemin sans nom de racine part du dossier du site.
- `routes` : sections sans préfixe de langue. Une page de la langue source qui s’y trouve sans `sources` prend l’état `unbound`. Sans `routes`, toutes les pages de la langue source sont suivies.
- Seule la page de `source_locale` déclare `sources` ; les traductions la suivent grâce au [suivi des traductions](/fr/authoring/multilingual-site/).
- `*` et `?` ne sont admis que dans le dernier segment du chemin : `src/view/*.scss`. Un motif qui ne correspond à aucun fichier et un fichier absent donnent l’état `missing`.
- Les chemins sont uniquement relatifs : un chemin absolu, `..`, `\` et un lien symbolique menant hors de la racine arrêtent la vérification avec une erreur.
- Les octets du fichier sont hachés tels quels : un commentaire ou une mise en forme modifiés rendent aussi la page `changed`. Indiquez les fichiers les plus précis possible.

L’acceptation suit le même plan ; la clé de la page est son adresse :

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

Excluez une page sans code en indiquant un motif :
`--key=/ru/guide/overview/ --exclude-reason="Vue d’ensemble sans code" --dry-run`.

### Sections strictes

`strict_sections` énumère des sections sans préfixe de langue. Une page à l’état `changed` ou `missing` dans une telle section arrête la compilation avec `DOCUMENTATION_STRICT_SECTION_BLOCKED`, et `docara documentation status` se termine avec un code non nul. Les états `new`, `unverified` et `unbound`, ainsi que les pages hors des sections strictes, restent dans le rapport sans arrêter la compilation. Sans `strict_sections`, tout se limite au rapport.

## États

- `current` : la source, le Markdown et les exemples obligatoires ont été acceptés.
- `new` et `changed` : une entité est apparue ou son contrat public a changé.
- `missing` et `missing_example` : il manque une page ou un exemple obligatoire.
- `unverified` : une page Markdown ou un exemple déjà accepté a été modifié.
- `orphan` : l’entité source a disparu.
- `excluded` : le motif pour lequel cette entité n’a pas besoin de documentation a été consigné.
- `unbound` : une page d’une section `page_sources` ne déclare pas `sources`.

Pour `page_sources`, `changed` signifie qu’au moins un fichier déclaré a changé (liste dans `changed_sources`), et `missing` qu’un chemin ne correspond à aucun fichier (liste dans `missing_sources`).

Les conflits entre clés techniques et les références ambiguës sont signalés séparément. Ils restent visibles quel que soit l’état éditorial.

## Comparer avec une version du Framework

Le bloc facultatif `linkage` d’une source dans `documentation_tracking.sources` relie les pages à l’historique d’une version de SIMAI Framework selon la norme `simai.linkage`. Il contient `inventory`, `since`, `changes`, `journal`, `usage` et `brought_up_on`. `docara documentation linkage` indique les pages décrivant des composants modifiés depuis la version `since` et cite l’entrée de l’historique. La compilation écrit le résultat dans `build_<environment>.docara/framework-linkage.json` et se poursuit même en présence de changements. Les options figurent dans la [référence des commandes](/fr/reference/cli/).

## Procédure pour les agents

L’agent consulte `documentation status`, puis `inspect source` pour la source concernée. Il modifie ensuite le Markdown et les exemples partagés, exécute `validate project`, compile et vérifie le résultat avec `verify-static`. L’acceptation se prépare séparément avec `documentation accept --dry-run`. Toute modification des entrées invalide le plan. Docara ne fait pas appel à un service d’IA, n’accède pas au réseau et ne modifie pas lui-même les pages.

## Voir aussi

- [Profils de page](/fr/authoring/page-profiles/) : une autre vérification facultative.
- [Site multilingue](/fr/authoring/multilingual-site/) : vérifier que les traductions sont à jour.
- [Commandes de la CLI](/fr/reference/cli/) : commandes `documentation`.
