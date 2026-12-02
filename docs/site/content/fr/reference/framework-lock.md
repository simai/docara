---
description: Référence du fichier simai-framework.lock.json qui fixe les révisions de Core et de Smart, les manifestes, les règles d’utilisation, les empreintes et les ressources à copier.
---

# Fichier de verrouillage du framework

`simai-framework.lock.json` associe les révisions exactes de Core et de Smart à un registre, à des manifestes, aux règles applicables au site consommateur, à des empreintes et aux ressources à copier. Il fixe les artefacts Smart, les ressources typographiques et le paquet Core exécuté localement. Ce dernier comprend le JavaScript d’amorçage, les fragments webpack et linguistiques nécessaires, Material Symbols, les ressources des composants autorisés et les utilitaires que Docara emploie.

## Pourquoi un fichier distinct ?

Le JSON de présentation règle l’apparence d’une page. L’autorisation d’utiliser un nouveau composant Smart relève d’un fichier distinct et immuable. Il est ainsi possible de vérifier les éléments exécutables et de les comparer entre deux générations.

Les références mobiles telles que `main`, `master` et `latest` sont interdites. Avant publication, les octets copiés localement sont vérifiés par SHA-256. Le manifeste du paquet d’exécution recense chaque chemin relatif à la distribution et réunit ces entrées dans un inventaire trié par chemin. Chaque chemin reste relatif à `distr` car Core résout les utilitaires et les fragments chargés à la demande à partir de `window.sfPath`.

## Points à vérifier

1. Le schéma du fichier est `docara.framework_lock.v1`.
2. Chaque révision est immuable.
3. Le manifeste fourni et la révision du fournisseur correspondent au fichier de verrouillage.
4. Le plan des ressources contient uniquement les dépendances autorisées et les règles prévues pour les omissions.
5. La génération et `verify-static` réussissent sur les mêmes données d’entrée.

Docara publie Inter, Material Symbols, Core, les utilitaires et les ressources Smart autorisées dans `_docara/vendor` et `_docara/framework`. La génération ne dépend donc ni de jsDelivr, ni de Google Fonts, ni d’un autre hébergeur de ressources. Les liens du contenu vers des sites externes restent de simples liens.

La présence du nom d’un composant ou d’un fichier exécutable ne suffit pas pour l’autoriser. Il faut aussi un contrat de rédaction complet, un manifeste, les dépendances, un moteur de rendu côté hôte, la prise en charge de l’accessibilité, des tests et des règles d’utilisation.

Pour connaître les versions et composants exacts du site, consultez `simai-framework.lock.json`, `build_<environment>.docara/resolved-page-plans.json` et `_docara/component-catalog.json`. Ces fichiers générés correspondent à une compilation précise. Évitez de recopier les commits, les identifiants de paires ou le catalogue des composants dans une référence tenue à la main.

SIMAI Framework fournit aussi les composants de comportement de Core. Par exemple, `sf-scrollbar` propose les modes `overlay`, `persistent`, `standard` et `hidden`. Docara choisit le mode avec `layout.scrollbar.preset` et utilise l’implémentation de la barre de défilement fournie par Core.

## Champs du fichier

La commande `docara init` crée ce fichier avec le projet. Les modifications manuelles sont rarement nécessaires, puisque la génération vérifie les empreintes des fichiers verrouillés. Les tableaux suivants détaillent ce qui est fixé.

### Version et distribution de SIMAI Framework

:::schema_reference {schema=framework-lock scope=lock fields=schema,version,runtime,nonclaims}
:::

### Fichiers et ressources

:::schema_reference {schema=framework-lock scope=lock fields=runtime_projection,asset_projection,dynamic_asset_projection,package_projections}
:::

### Icônes et polices

:::schema_reference {schema=framework-lock scope=lock fields=icon_projection,typography_projection}
:::

### Descriptions des composants

:::schema_reference {schema=framework-lock scope=lock fields=manifests}
:::

## Vérifier les composants Smart

Consultez la prise en charge effective avec `docara atlas --json` et `docara inspect smart <id> --json`. L’identifiant neutre est `sf.smart_artifact_abi / 1.0.0 / sf-smart-artifact-abi-v1`. L’alias de compatibilité du stockage, l’adaptateur du fournisseur et l’ABI du gabarit sont indiqués séparément.

Les contrôles de formulaire admis sont `ui.input`, `ui.dropdown` et `ui.checkbox`. Lorsqu’une liste déroulante contient des éléments, elle utilise une révision précise de `ui.list-item` limitée au texte. Les icônes, avatars et étiquettes associés restent hors du périmètre validé.

Avant publication, Docara vérifie pour chaque composant Smart le schéma, le responsable de la distribution, l’espace de noms, le gabarit, les ressources, l’hydratation et les empreintes.

## Stockage de secours dans le navigateur

Si la version verrouillée de Core utilise le stockage du navigateur, la couche d’intégration peut fournir un stockage de secours limité à la mémoire de la page en cours. Les données ne sont pas persistantes et ce mécanisme ne crée aucune implémentation distincte de SIMAI Framework.

## Portée du verrouillage

Le fichier atteste le contrat d’utilisation d’une compilation précise. La présence d’un composant brut dans le paquet local n’en autorise pas l’usage. Cette vérification ne vaut ni validation de tout l’écosystème pour la production ou une publication publique, ni droit de redistribuer d’autres fichiers du fournisseur.

## Voir aussi

- [Schémas JSON](/fr/reference/schemas/)
- [Mettre Docara à jour](/fr/build/update/) pour changer de version verrouillée
- [Composants Smart](/fr/development/smart-components/) pour autoriser un composant via le fichier de verrouillage
