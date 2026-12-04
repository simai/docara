---
description: "Générer un site Docara pour un chemin précis sur un portail et préparer une archive de distribution avec sa somme de contrôle et son bordereau."
---

# Générer un site pour un portail

Un portail regroupe plusieurs produits sous un même domaine, par exemple `https://portal.example.com/`. Chaque produit occupe un chemin dédié, comme `/fr/acme/docs/`. Le portail gère la page d’accueil, le préfixe de langue et les fichiers propres à l’hébergement. La section `portal` de `docara.json` permet de générer le site pour ce chemin. La commande `portal-artifact` produit les trois fichiers que le portail télécharge et vérifie avant d’installer le site à son emplacement.

## Configuration

Prévoyez une configuration de site distincte pour le portail. Déclarez une seule langue, indiquez le chemin du produit dans `base_url`, son adresse complète dans `site_url` et ajoutez la section `portal`.

```json
{
  "default_locale": "fr",
  "locales": {
    "fr": {
      "label": "Français",
      "direction": "ltr",
      "content_root": "content/fr",
      "public_prefix": "",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "default_unprefixed",
    "root": "default_locale",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": false
  },
  "base_url": "/fr/acme/docs/",
  "site_url": "https://portal.example.com/fr/acme/docs/",
  "portal": {
    "product": "acme-docs",
    "home_url": "https://portal.example.com/fr/",
    "home_label": "portal.example.com"
  }
}
```

| Clé | Obligatoire | Valeur |
|---|---|---|
| `portal.product` | Oui | Identifiant du produit dans le registre du portail. Il commence par une lettre et accepte les lettres latines minuscules, les chiffres et le trait d’union. Il figure dans le nom des fichiers distribués. |
| `portal.home_url` | Oui | Adresse `https` absolue de la page d’accueil du portail. L’en-tête de chaque page renvoie à cette adresse. |
| `portal.home_label` | Non | Libellé du lien vers l’accueil du portail, limité à 80 caractères. Par défaut, Docara utilise le nom d’hôte de `home_url`. |

La génération s’interrompt dans les cas suivants :

- `site_url` est absent (`PORTAL_SITE_URL_REQUIRED`).
- Plusieurs langues sont déclarées (`PORTAL_SINGLE_LOCALE_REQUIRED`). Générez chaque langue séparément pour son propre chemin sur le portail.
- `locale_routing.strategy` a une valeur différente de `default_unprefixed` (`PORTAL_UNPREFIXED_ROUTING_REQUIRED`). Le chemin du portail inclut déjà la langue, les routes internes n’ont donc pas de préfixe de langue.

Les sites dépourvus de section `portal` se génèrent comme d’habitude.

## Particularités du site généré

- Le lien `canonical` de chaque page associe `site_url` au chemin de la page pour former son adresse complète sur le portail.
- L’en-tête commence par un lien vers `portal.home_url` et porte l’attribut `data-portal-shell="header"`. Le pied de page porte l’attribut `data-portal-shell="footer"`. Le portail utilise ces attributs pour vérifier l’intégration de son habillage commun.
- Le fichier `llms.txt` contient les adresses sur le portail des pages et de `_docara/page-metadata.json`. Le portail produit lui-même `sitemap.xml` et `robots.txt`.
- Si les contenus ou les ressources ajoutent `CNAME`, `.nojekyll`, `robots.txt`, `sitemap.xml` ou `404.html` à la racine du site généré, la génération échoue avec `PORTAL_FILE_COLLISION`.
- La génération omet la [page 404](/fr/build/hosting/#page-404) `404.html`, car le portail répond aux requêtes vers une adresse inconnue. Le réglage `"not_found": {"enabled": true}` provoque l’erreur `PORTAL_NOT_FOUND_PAGE_FORBIDDEN`. Un fichier `404.md` est publié comme une page ordinaire à l’adresse `404/`.
- Les liens initialement rédigés avec un préfixe de langue sont résolus dans le chemin du produit. Par exemple, le lien Markdown `[Démarrage rapide](/fr/start/quick-start/)` devient `/fr/acme/docs/start/quick-start/` sur le portail. Un lien partant de la racine du site (`/start/`) fonctionne de la même manière.
- L’index de recherche, les ressources, les médias et les cadres des exemples sont inclus dans le site généré. Leurs adresses commencent par `base_url`.

Utilisez les commandes habituelles pour générer et vérifier le site :

```bash
php vendor/bin/docara build portal
php vendor/bin/docara verify-static build_portal
```

Pour un portail, `verify-static` contrôle `llms.txt` et l’absence des fichiers réservés au portail. Les erreurs portent la référence `reference: "@discovery-files"`.

## Préparer les fichiers de distribution

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

La commande lit le répertoire `build_<environment>` (par défaut `build_production`) et la section `portal` de `docara.json`. Elle écrit les fichiers suivants dans le répertoire indiqué par `--output`, qui vaut par défaut `build_<environment>.portal/` :

| Fichier | Contenu |
|---|---|
| `<product>-<version>-portal.tar.gz` | Site généré, avec `index.html` à la racine de l’archive. |
| `<product>-<version>-portal.tar.gz.sha256` | Empreinte SHA-256 de l’archive au format `sha256sum`. |
| `<product>-<version>-portal-receipt.json` | Bordereau au format `simai.io.portal-artifact`, version 1. |

Le numéro `<version>` correspond à `--product-version` ou, à défaut, à `--release` sans le `v` initial.

```bash
php vendor/bin/docara portal-artifact portal \
  --release=v1.2.0 \
  --repository=acme/docs \
  --commit="$(git rev-parse HEAD)" \
  --output=portal-out
```

Exemple de bordereau :

```json
{
    "schema": "simai.io.portal-artifact",
    "version": 1,
    "product": "acme-docs",
    "release": "v1.2.0",
    "repository": "acme/docs",
    "commit": "<40 hex>",
    "locale": "fr",
    "base_path": "/fr/acme/docs/",
    "archive": "acme-docs-1.2.0-portal.tar.gz",
    "sha256": "<64 hex>",
    "files": 1706,
    "framework_pair": "ui-<12 hex>",
    "docara_version": "3.6.0"
}
```

Le champ `files` indique le nombre de fichiers dans l’archive, `framework_pair` identifie la paire de composants de SIMAI Framework chargée par les pages et `docara_version` indique la version de Docara qui a créé l’archive.

Avant d’écrire les fichiers, la commande vérifie le site. Elle s’arrête avec l’erreur `PORTAL_PAGE_INVALID`, `PORTAL_FILE_COLLISION`, `PORTAL_INDEX_MISSING` ou `PORTAL_BUILD_LINK` dans les cas suivants :

- Le répertoire contient un lien symbolique ou un fichier réservé au portail.
- La racine ne contient pas de fichier `index.html`.
- Une page ne déclare pas la langue du site dans `<html lang>`, ou il lui manque un `<title>` non vide, une description ou un lien vers l’accueil du portail.
- L’URL `canonical` d’une page se trouve en dehors de `site_url`.
- Les pages chargent des paires de composants différentes de SIMAI Framework.

Si le front matter omet `description`, Docara reprend le premier paragraphe. Si la page n’a pas de paragraphe, ajoutez `description` dans le front matter. Les pages de redirection peuvent se passer de description : leur lien `canonical` pointe vers la cible sous `base_url`.

## Reproductibilité de l’archive

À contenu identique, l’archivage doit produire les mêmes octets :

- Les entrées tar sont triées par chemin. Chaque répertoire précède son contenu.
- Chaque entrée a une date de modification égale à zéro et appartient à `root` (0:0). Les permissions sont `0644` pour les fichiers et `0755` pour les répertoires.
- L’en-tête gzip est fixe : aucun nom de fichier, date égale à zéro et système d’exploitation non spécifié.

Les octets compressés dépendent de l’implémentation de zlib. Comparez donc des archives produites sur la même plateforme. Créez l’archive de référence à un seul endroit, par exemple dans la CI du projet. Le portail conserve l’empreinte SHA-256 inscrite dans le bordereau.

Depuis la version 3.5.0, la documentation de Docara est publiée uniquement sur GitHub Pages. Le workflow de publication de Docara a cessé de produire son archive pour portail et de la joindre aux versions. La section `portal` et la commande `portal-artifact` restent disponibles pour les projets.

Après le téléchargement, vérifiez l’archive :

```bash
sha256sum -c acme-docs-1.2.0-portal.tar.gz.sha256
jq -r .sha256 acme-docs-1.2.0-portal-receipt.json
```

L’empreinte vérifiée doit correspondre à celle du bordereau.
