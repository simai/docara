---
description: "Publier le répertoire validé par verify-static, vérifier le paquet de distribution et restaurer une version déjà acceptée sans la régénérer."
tags: [publication, deploiement, deploy]
---

# Publication et retour en arrière

Publiez uniquement un répertoire ayant passé la vérification `verify-static`. Cette procédure convient à différents hébergeurs. Utilisez les commandes de copie et de bascule propres à votre infrastructure.

## Préparer un paquet vérifiable

Depuis une copie de travail propre, placée à la révision exacte à distribuer, créez le ZIP avec `scripts/build-release-package.php`. Vérifiez ensuite le fichier `release-manifest.json` associé avec `scripts/verify-release-package.php`. Deux copies de travail indépendantes, avec la même révision, la même version et le même tag prévu, doivent produire un ZIP, un manifeste et une somme de contrôle identiques octet pour octet.

Le manifeste consigne la révision des sources, l’empreinte SHA-256 de l’archive et de chaque fichier, la version verrouillée de SIMAI Framework, la liste des fichiers gérés par le paquet et la nomenclature des composants logiciels (SBOM). L’archive exclut les fichiers de Git et de CI, les tests, les rapports de travail, le cache local et les données d’authentification. Conservez `published=false` jusqu’à la décision de publication.

Avant la mise à jour, sauvegardez le projet et son fichier `composer.lock`. Installez le ZIP vérifié, puis exécutez `update --verify` et `update --dry-run`. Examinez les opérations prévues avant de lancer `update --apply`. Les textes, les ressources, `docara.json`, les réglages des sections et des pages ainsi que les fichiers `lang.json` de chaque langue restent sous le contrôle du projet. En cas d’échec, lancez `update --rollback=<id>`, puis vérifiez les empreintes des fichiers restaurés du moteur et le fichier de verrouillage.

Interrompez la publication dans les cas suivants :

- La révision ou une empreinte ne correspond pas.
- L’attribution des fichiers au projet ou au paquet est incorrecte ou inconnue.
- Le plan est périmé ou le paquet de restauration est endommagé.
- Une dépendance ne pointe pas vers une version exacte.
- Un lien du site généré est rompu.
- Une vérification de sécurité ou un contrôle dans les navigateurs a échoué.
- Une seconde copie de travail propre ne reproduit pas le ZIP à l’identique.

## 1. Définir l’adresse du site

Avant la génération, renseignez `base_url` dans `docara.json` :

```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "base_url": "/docs/"
}
```

Utilisez `"/"` pour la racine du domaine ou `"/docs/"` pour ce sous-répertoire. Évitez de retoucher les liens à la main après la génération.

## 2. Générer et vérifier le site

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Interrompez la publication si une commande renvoie un code de sortie différent de zéro.

## 3. Calculer l’empreinte du répertoire

Dressez la liste des fichiers du répertoire vérifié avec leurs empreintes. Dans un environnement équipé de `shasum`, utilisez par exemple :

```bash
(
  cd build_production
  find . -type f -exec shasum -a 256 {} \; | LC_ALL=C sort
) > build_production.manifest.sha256
shasum -a 256 build_production.manifest.sha256
```

Conservez cette liste dans les archives de déploiement, à l’extérieur du répertoire publié. Employez la même commande pour le répertoire source et pour la copie à vérifier.

## 4. Copier le site dans un nouveau répertoire de préproduction

Préservez le répertoire en service. Créez un répertoire dont le nom identifie la version, par exemple :

```text
releases/2026-07-19T120000Z/
```

Copiez-y uniquement le contenu de `build_production`. Transmettez les identifiants par les mécanismes d’accès de votre infrastructure. Gardez-les hors des sources de Docara, de l’historique des commandes, du Markdown et du site généré.

Après la copie, calculez la même liste d’empreintes dans le répertoire de préproduction et comparez-la à l’original. Renoncez à la bascule en cas de différence.

## 5. Vérifier les fonctions essentielles

Utilisez l’adresse de préproduction ou une résolution de nom locale pour effectuer ces contrôles avant la bascule :

1. La page d’accueil renvoie un code HTTP de succès.
2. Une page imbriquée s’ouvre directement à son adresse.
3. Les feuilles de style, les ressources du framework, le logo et l’icône du site se chargent sans erreur 404.
4. La recherche retrouve une page connue.
5. Un lien vers un titre (`#…`) fait défiler la page jusqu’à ce titre.
6. Le texte reste lisible avec les thèmes clair, sombre et système.
7. Les redirections restent dans le périmètre de `base_url`.

Testez bien les fichiers du répertoire de préproduction dont vous venez de confirmer l’empreinte.

## 6. Basculer en une seule opération

Si votre hébergeur gère des répertoires de versions, faites pointer le lien actif vers le nouveau répertoire. Sinon, utilisez son mécanisme de déploiement atomique. Conservez la dernière version fonctionnelle jusqu’à la fin des contrôles qui suivent la bascule.

Répétez aussitôt les contrôles essentiels depuis l’adresse publique.

## 7. Revenir à la version précédente

En cas d’erreur 404, de ressource manquante, de panne de la recherche, de préfixe d’URL incorrect ou de tout autre dysfonctionnement :

1. Suspendez les changements.
2. Faites à nouveau pointer le lien vers la version précédente déjà vérifiée.
3. Vérifiez la page d’accueil, une page imbriquée, les ressources et la recherche.
4. Consignez l’empreinte de la version défectueuse et le symptôme observé.
5. Corrigez les sources, générez et vérifiez le site, puis repassez par la préproduction.

Le retour en arrière remet en service le répertoire accepté, conservé en l’état. Aucune nouvelle génération n’est nécessaire.

## Limites de la procédure

Après la génération locale, la vérification et le passage en préproduction, il reste à satisfaire aux exigences du site en matière de sécurité, d’accessibilité, de licences, de droits d’accès et de créneaux d’intervention. Le fonctionnement de l’ancienne chaîne Node et Yarn ne garantit pas non plus que la distribution portable soit prête à être déployée.

## Voir aussi

- [Vérifier le site généré](/fr/build/verify/)
- [Hébergement](/fr/build/hosting/)
- [Mettre Docara à jour](/fr/build/update/)
- [SEO et GEO](/fr/settings/seo-and-geo/) explique comment les moteurs de recherche et les assistants IA trouvent le site publié.
