# Génération et publication

Pour générer le site, installez PHP et Node.js 20 ou ultérieur. La commande lit le Markdown et le JSON, vérifie le verrouillage du framework et crée un répertoire prêt à être servi. Node.js exécute le code de composition des pages de SIMAI Framework. Vous n’avez besoin ni de Vite, ni de paquets npm, ni d’autres outils de compilation front-end.

## Procédure de publication

:::steps
1. Générez le site pour l’environnement `production`.
2. Vérifiez le résultat avec `verify-static`.
3. Ouvrez cette même version en HTTP avec `serve --no-build`.
4. Copiez le répertoire vérifié en préproduction.
5. Comparez les empreintes et testez les fonctions essentielles avant de diriger le trafic vers la nouvelle version.
6. En cas de problème, remettez en service le répertoire précédent.

:::

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

La prévisualisation occupe le terminal jusqu’à ce que vous appuyiez sur `Ctrl+C`. Ouvrez le site en HTTP plutôt que via `file://`.

## Guides

- [Générer le site](/fr/build/php-only/) décrit les commandes, le répertoire produit et la reproductibilité.
- [Prévisualisation locale](/fr/build/local-preview/)
- [Vérifier le site généré](/fr/build/verify/)
- [Intégration continue](/fr/build/ci/) présente les commandes utilisables en CI et un workflow GitHub Actions pour GitHub Pages.
- [Hébergement](/fr/build/hosting/)
- [Publication et retour en arrière](/fr/build/publish/)
- [Générer un site pour un portail](/fr/build/portal/)
- [Mettre Docara à jour](/fr/build/update/) couvre aussi le passage de la version 2.x à la version 3.0.

La publication d’une version et le déploiement en production nécessitent une décision distincte après la vérification locale.
