---
description: Présenter le résultat d’un exemple avec son code source, tester son comportement sur ordinateur, tablette et téléphone et copier son appel exact.
---

# Exemple interactif

Le bloc présente le résultat et son code source. Le lecteur peut passer d’un onglet à l’autre, essayer plusieurs largeurs d’écran et copier l’appel exact.

## Exemple

:::example
```markdown
:badge[Prêt]{variant=main scheme=success size=1/2}
```
:::

## Syntaxe

~~~markdown
:::example {label="Titre du résultat"}
```markdown
:badge[Prêt]{variant=main scheme=success}
```
:::
~~~

- Placez le code source de l’exemple dans un bloc `markdown` ou dans un bloc `html` accompagné, si nécessaire, de blocs `css` et `javascript`.
- Le paramètre `label` ajoute sous l’exemple une légende discrète qui revient à la ligne si nécessaire. Le premier onglet s’appelle toujours « Exemple » (clé `examples.example` dans `lang.json`), ce qui laisse les onglets de code bien visibles. Sans `label`, aucune légende n’apparaît.
- Pour réutiliser un exemple du projet, indiquez `id="…"` et laissez le bloc vide. Choisissez une seule des deux méthodes.
- Pour afficher une page entière avec les fichiers qui la composent, indiquez son adresse dans `src`. Voir « Exemple de page entière ».

## Variantes

### HTML, CSS et JavaScript

Pour une petite interface autonome, combinez du HTML avec du CSS et du JavaScript si nécessaire. L’exemple s’exécute dans un cadre isolé qui n’a pas accès à la page de documentation.

:::example {label="Exemple interactif"}
```html
<button class="example-button" type="button">Cliquez ici</button>
<output class="example-result">Prêt</output>
```
```css
:root { color-scheme: light dark; }
body { color: CanvasText; background: Canvas; }
.example-button { padding: .5rem 1rem; }
.example-result { margin-inline-start: 1rem; }
```
```javascript
document.querySelector('.example-button').addEventListener('click', () => {
  document.querySelector('.example-result').textContent = 'Terminé';
});
```
:::

### Journal de l’exemple

Un journal peut afficher les événements et les messages de console sous l’exemple. Le lecteur voit ainsi ce qui se passe lorsqu’il clique sur un bouton, sans ouvrir les outils de développement. Le journal appartient au cadre qui entoure l’exemple et est désactivé par défaut.

:::example {label="Liens" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/fr/start/"><span class="sf-button-text-container">Guide</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#paramètres"><span class="sf-button-text-container">Référence</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">Écrire</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">Lien non pris en charge</span></button>
</div>
```
```css
.links { display: flex; flex-wrap: wrap; gap: .75rem; }
```
```javascript
document.querySelector('.links').addEventListener('click', (event) => {
  const button = event.target.closest('[data-href]');
  if (!button) return;
  const href = button.dataset.href;
  docara.example.log('navigate', { href, text: button.textContent.trim() });
  if (href.startsWith('ftp:')) {
    console.warn('Le navigateur ne prend pas en charge le protocole FTP');
  } else {
    console.log('Navigation annulée :', href);
  }
});
```
:::

Activez le journal dans les paramètres de l’exemple.

~~~markdown
:::example {label="Liens" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('Navigation annulée :', href);
```
:::
~~~

- `log` accepte les noms d’événements séparés par des espaces, par exemple `log="click sf-button-press"`. Docara les écoute à la racine de l’exemple avant ses propres gestionnaires et enregistre même les événements dont il arrête la propagation. Chaque ligne affiche l’heure, le nom de l’événement et jusqu’à quatre champs de `event.detail`. Les valeurs longues sont tronquées avec des points de suspension. Pour les événements sans données propres, comme `click`, le journal affiche l’élément et son texte.
- `log_console=true` ajoute un onglet « Console » qui affiche les appels à `console.log`, `console.info`, `console.warn` et `console.error`, ainsi que les erreurs non interceptées. Les avertissements et les erreurs sont mis en couleur. Ce paramètre active le journal même sans `log`.
- Avec `log_open=false`, le journal est replié au chargement.
- Pour ajouter une entrée depuis le code de l’exemple, appelez `docara.example.log('submit', { plan: 'pro' })` en indiquant un nom et, si nécessaire, des données. Cette méthode est disponible dans tout exemple doté d’un journal.

Les nouvelles entrées s’affichent en haut. Un compteur sur l’onglet indique leur nombre. Seules les 200 dernières sont conservées. La corbeille vide l’onglet actif et la flèche replie le journal. Celui-ci est disponible dans les exemples isolés et intégrés ainsi que dans l’aperçu par appareil.

Un exemple intégré peut également avoir un journal, replié au départ dans cet exemple.

:::example {label="Exemple intégré" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">Cliquez ici</span></button>
```
:::

Un exemple comportant son propre script s’exécute dans un cadre isolé. Dans un exemple intégré, l’onglet « Console » affiche donc la console de la page entière. En mode aperçu par appareil, l’exemple intégré s’ouvre dans un cadre et le journal affiche uniquement la console de ce cadre.

Un nom d’événement invalide ou répété, ou plus de 16 noms, provoque l’erreur de génération `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`. Utiliser `log_open` sans avoir activé le journal par `log` ou `log_console=true` provoque l’erreur `MARKDOWN_EXAMPLE_LOG_REQUIRED`. Les libellés du journal proviennent des clés `examples.log_*` de `lang.json`.

### Thème propre à l’exemple

En règle générale, l’exemple utilise le thème choisi par le lecteur pour l’ensemble du site. Ses propres sélecteurs de thème sont alors inactifs. Pour montrer comment fonctionne un sélecteur, ajoutez `theme_switch=true`. Le changement de thème sera limité au cadre de l’exemple.

:::example {label="Sélecteur de thème" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">Le thème change uniquement dans ce cadre.</p>
</div>
```
:::

- L’exemple s’ouvre toujours dans un cadre isolé qui reprend le thème de la page. Il suit les changements de thème de la page tant que le lecteur n’en choisit pas un dans l’exemple.
- Les commandes du Framework (`sf-button-group theme-switch`, les boutons `sf-theme-button` et `SF.Loader.setTheme()`) fonctionnent dans le cadre. Le thème de la page et les préférences du site restent inchangés. Le choix dans l’exemple n’est pas enregistré. Au rechargement, le cadre reprend le thème de la page.
- La combinaison de `preview=inline` et `theme_switch=true` interrompt la génération avec `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`, car un sélecteur intégré modifierait le thème du site entier. Une valeur invalide provoque l’erreur
  `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`.

### Exemple partagé du projet

Pour utiliser un exemple sur plusieurs pages ou dans toutes les langues, placez-le dans le répertoire `examples/` à la racine du projet.

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

Seul `index.html` est obligatoire. Le chemin du répertoire sert d’identifiant.

```markdown
:::example {id="utilities/animation-duration" label="Résultat"}
:::
```

Docara affiche uniquement les onglets correspondant à des fichiers existants et publie les fichiers nécessaires en tenant compte de `base_url`. Après avoir modifié un exemple partagé, générez à nouveau tout le site. Une génération ciblée s’interromprait pour éviter que les autres pages conservent une version obsolète.

Placez la traduction à côté du fichier de base, par exemple `index.fr.html`. Ajoutez `index.fr.css` et `index.fr.js` si nécessaire. Reprenez le code de langue déclaré dans `locales` de `docara.json`. Pour l’aperçu comme pour les onglets de code, Docara choisit chaque fichier selon la langue de la page et utilise le fichier de base correspondant si la variante manque. Toutes les langues partagent le même `id` et le dossier `assets/`. Le fichier de base `index.html` reste obligatoire. Un code de langue inconnu interrompt la compilation avec l’erreur `PROJECT_EXAMPLE_FILE_FORBIDDEN`.

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.fr.html
      index.css
```

Pour les fichiers de `assets/`, utilisez un chemin relatif, par exemple `assets/photo.svg`. Dans le cadre, ce chemin pointe vers le répertoire publié de l’exemple. Dans un exemple intégré, Docara réécrit les chemins vers les fichiers dans les attributs, y compris dans la valeur JSON d’un attribut Smart. Les images ne nécessitent donc pas `preview=sandbox`. Le texte et les chemins vers des fichiers absents du répertoire `assets/` de l’exemple restent tels quels.

### Images des exemples

La règle D22 concerne la documentation SIMAI. Docara ne l’impose pas et ne dessine pas les images. D’autres sites peuvent s’en inspirer. Les exemples et les pages de documentation de SIMAI utilisent des illustrations SVG en aplats, produites par un même script à partir de la palette statique de la paire de versions épinglées de SIMAI Framework (variables `--sf-<teinte>-<ton>` dans `distr/core/css/core.css`). Cette règle exclut les photographies, les banques d’images, les services d’images externes et les couleurs choisies à la main. Un seul fichier convient aux thèmes clair et sombre.

- **Séries.** Cinq séries de huit images représentent des lieux, des produits, des personnes aux visages sans traits, des documents et écrans, et des couvertures. Une étude de couleurs distincte sert aux exemples de filtres, de flou et d’effet de verre.
- **Formats.** Les rapports disponibles sont 1:1, 4:3, 3:4, 3:2, 2:3 et 16:9. Le sujet principal se trouve dans le tiers central du cadre et le grand côté mesure 1 200 px.
- **Noms.** Utilisez `<série>-<nn>-<format>.svg`, par exemple `place-03-16x9.svg`. La variante qui affiche le numéro et le format dans un coin (`place-03-16x9-label.svg`) est réservée aux exemples illustrant l’ordre, le format ou le recadrage, comme une galerie, un carrousel ou un champ image.
- **Textes alternatifs.** Reprenez dans `alt` la courte phrase du manifeste dans la langue de la page. Pour une couverture décorative, laissez `alt` vide. Pour un avatar, indiquez le nom de la personne.

Sur les sites de documentation SIMAI, le script, les images et `manifest.json` se trouvent dans `assets/illustrations/`. Docara ne publie que le répertoire de chaque exemple. La commande `node assets/illustrations/generate.mjs sync` copie donc les images nécessaires dans le sous-répertoire `assets/` de chacun. La vérification `sync --check` échoue si une copie diffère de l’original, est inutilisée ou si l’exemple contient une image matricielle. Après chaque mise à jour de la paire de versions du Framework, exécutez `generate.mjs` sans argument pour régénérer les images.

### Exemple de page entière

L’en-tête, le menu, les régions et les réglages de section ne se voient ensemble que sur une page entière. Créez cette page séparément et indiquez son adresse dans `src`. Dans le bloc, énumérez les fichiers de la page. Chaque titre `###` crée un onglet suivi d’un bloc de [code extrait d’un fichier](../../code-and-data/code-from-file/) qui lit le fichier réel.

~~~markdown
::::example {src="/fr/demonstrator-results/region-header/" label="Résultat"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="20-37"}
:::

### Source Markdown de la page

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::
~~~

- Ouvrez le bloc extérieur avec quatre deux-points pour que les trois deux-points des blocs de code intérieurs ne le ferment pas.
- `src` est un chemin relatif à la racine du site, sans domaine. Les adresses externes sont refusées.
- À l’intérieur, utilisez uniquement des titres `###` et des blocs `:::code`. Le code affiché correspond ainsi aux fichiers réellement utilisés pour générer la page.
- Dans l’article, la page est rendue à une largeur de 1 280 px et réduite à la largeur de la colonne. Le bouton d’aperçu par appareil l’ouvre en plein écran à la largeur réelle d’un ordinateur, d’une tablette ou d’un téléphone.
- `src` est incompatible avec `id`, `preview`, le journal (`log`, `log_console`, `log_open`) et `theme_switch`, car la page affichée fonctionne de manière autonome.

Consultez l’exemple complet [En-tête avec bouton d’action](/fr/examples/region-header/).

### Mode d’affichage

Le paramètre `preview` détermine où le résultat s’affiche.

- `auto` laisse Docara choisir lors de la génération. Le Markdown et le HTML autorisé sans styles ni scripts propres s’affichent directement dans la page. Les autres exemples s’ouvrent dans un cadre isolé.
- `inline` affiche le résultat dans la page. Si l’exemple exige une isolation, la génération s’arrête avec un message d’erreur.
- `sandbox` affiche le résultat dans un cadre isolé pour les exemples qui nécessitent leurs propres styles, des scripts ou un environnement indépendant.

Avec `auto`, le balisage utilisant des utilitaires adaptatifs (`sm:`, `md:`, `lg:`, `cq-md:`, etc.) s’ouvre dans un cadre. Ces utilitaires dépendent de la largeur de la fenêtre alors qu’un exemple intégré ne verrait que celle de la page.

:::example {label="Fiche produit adaptative" preview=sandbox}
```html
<article class="adaptive-card">
  <strong>Fiche produit</strong>
  <span>Sur téléphone, le prix et le bouton changent de place.</span>
  <button type="button">Ajouter au panier</button>
</article>
```
```css
.adaptive-card {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border: 1px solid currentColor;
  border-radius: 1rem;
}

.adaptive-card button {
  grid-column: 2;
  grid-row: 1 / span 2;
}

@media (max-width: 600px) {
  .adaptive-card {
    grid-template-columns: 1fr;
  }

  .adaptive-card button {
    grid-column: 1;
    grid-row: auto;
  }
}
```
:::

Le mode retenu et la raison du choix figurent dans `build_<environment>.docara/examples.json`. Vous pouvez aussi les consulter avec `inspect page`.

### Contenu intégrable dans la page

Un exemple intégré se comporte comme sur une vraie page. Ses menus déroulants et ses infobulles s’ouvrent au-dessus de la documentation. Les styles typographiques de la documentation ne s’appliquent pas à son contenu. Docara charge automatiquement les composants du Framework utilisés dans son balisage.

Le HTML intégré accepte les éléments suivants.

- Les attributs `data-*`, sauf `data-docara-*`. Leur valeur ne peut pas commencer par `javascript:`, `vbscript:` ou `data:`.
- Un `id` en kebab-case qui contient au moins un trait d’union et ne commence pas par `docara-`.
- L’attribut `slot` avec une valeur simple en kebab-case.
- Un élément `form` dépourvu des attributs `action`, `method`, `target`, `enctype` et `name`. Docara annule l’envoi de ce formulaire.
- Sur les éléments Smart `sf-*`, les attributs déclarés pour la balise dans la version épinglée du Framework.

Les attributs `on*`, `href`, `src`, `srcdoc`, `style`, `action`, `formaction`, `form`, `autofocus` et `contenteditable` sont exclus du mode intégré, tout comme les éléments `script`, `style`, `link`, `iframe`, `a`, `img` et les autres éléments hors liste. Ces exemples restent dans un cadre isolé.

L’`id` d’un exemple intégré doit être unique sur toute la page. Un doublon avec un autre exemple ou un élément de l’interface interrompt la génération avec `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE`. Renommez l’`id` ou utilisez
`preview=sandbox`.

### Ce qui n’est pas disponible dans le cadre

Le cadre de l’exemple est isolé du site : son document n’a pas d’adresse propre (une origine opaque). Dans le cadre :

- il n’y a ni `localStorage`, ni `sessionStorage`, ni cookies, ni IndexedDB : y accéder n’enregistre rien ou provoque une erreur ;
- `history.replaceState()` et `history.pushState()` avec une adresse, même une simple `#ancre`, provoquent une erreur : l’exemple ne change pas l’adresse de la page ;
- les formulaires déclenchent l’événement `submit`, mais l’envoi lui-même ne va nulle part : traitez l’événement dans le script de l’exemple.

Gardez l’état de l’exemple en mémoire, par exemple dans des variables du script. Après le rechargement de la page, l’exemple repart de zéro.

## États

### Tester plusieurs largeurs d’écran

Le bouton représentant des appareils, dans l’en-tête de l’exemple, ouvre un aperçu plein écran. Choisissez l’ordinateur (1 280 px, ou la largeur de l’écran si elle est inférieure), la tablette (768 px) ou le téléphone (390 px). La largeur du cadre isolé change réellement. Les règles adaptatives se comportent donc comme dans une fenêtre indépendante. Pour un exemple intégré, le cadre ne se charge qu’à l’ouverture de cet aperçu. Le résultat habituel reste visible jusqu’à ce que le cadre soit prêt. Le bouton de fermeture et la touche Échap ramènent l’exemple à sa place.

### Retour à la ligne dans le code

Dans l’onglet du code source, un bouton permet d’afficher les lignes longues sur plusieurs lignes. Le texte source et le contenu copié restent identiques. Ce réglage s’applique à tous les exemples et blocs de code de la page et est mémorisé dans le navigateur.

Vous pouvez désactiver ces deux boutons pour le site, une section ou une page.

```json
{
  "examples": {
    "fullscreen": false,
    "wrap": false
  }
}
```

Pour un bloc précis, utilisez `:::example {fullscreen=false wrap=false}`.

### Afficher uniquement le résultat

Sur les pages d’accueil et de présentation, il est souvent inutile de montrer le code. Avec `sources=false`, les onglets de code et le bouton de retour à la ligne disparaissent. Le lecteur voit uniquement le résultat. Le code dans le bloc sert toujours à produire ce résultat, et le bouton d’aperçu par appareil reste disponible.

:::example {label=Résultat sources=false}
```markdown
**Terminé.** Le site a été généré et vérifié.
```
:::

Voici le code source de ce bloc.

~~~markdown
:::example {label=Résultat sources=false}
```markdown
**Terminé.** Le site a été généré et vérifié.
```
:::
~~~

Pour un exemple de page entière avec `sources=false`, vous pouvez omettre la liste des fichiers. Écrivez `:::example {src="/fr/start/" sources=false}`, puis `:::` à la ligne suivante.

### Occuper toute la largeur de la page

Sur une page de présentation (`"preset": "landing"`), `layout=wide` étend l’exemple d’un bord de la fenêtre à l’autre, comme un bandeau. Sur une page de documentation, l’exemple reste dans la colonne de texte. Pour mettre une démonstration en pleine largeur sur une page d’accueil ou de présentation, affichez uniquement le résultat avec
`:::example {layout=wide sources=false}`.

### Exemple pour ordinateur

Les en-têtes, les barres de menus et les mises en page sont souvent conçus pour un écran large. Avec `viewport=desktop`, l’exemple conserve sa largeur de 1 280 px sans réduction. Si la colonne dépasse 512 px, le cadre se parcourt horizontalement. Une ombre au bord indique que le contenu continue, et la mention « 1280 · 100 % · défilement » apparaît au-dessus. Dans une colonne de moins de 512 px, par exemple sur téléphone, l’exemple adopte la largeur de la colonne. Dans l’aperçu par appareil, il utilise la largeur de l’appareil choisi sans défilement horizontal.

:::example {viewport=desktop label="Barre de navigation avec menu complet sur ordinateur"}
```html
<div class="flex items-cross-center gap-2 p-1 bg-surface-container radius-1">
  <strong>Docara</strong>
  <div class="hidden md:flex gap-2">
    <span>Produits</span><span>Documentation</span><span>Tarifs</span><span>Blog</span>
  </div>
  <span class="md:hidden">☰</span>
  <span class="m-inline-start-auto">Se connecter</span>
</div>
<p class="m-top-1">En dessous de 768 px de large, le menu se réduit à un bouton.</p>
```
:::

Ce mode utilise toujours un cadre isolé. Docara ne détecte pas automatiquement les exemples prévus pour les grands écrans. Indiquez-les vous-même.

### Exemple pour tablette

`viewport=tablet` fait de même pour une tablette : l’exemple s’affiche sur 768 px de large, comme le choix « Tablette » de l’aperçu par appareil. Dans une colonne de moins de 768 px mais de plus de 512 px, le cadre défile horizontalement et la mention « 768 · 100 % · défilement » s’affiche au-dessus de l’exemple. Dans une colonne de 768 px ou plus, l’exemple s’affiche sur 768 px sans défilement. Dans une colonne de moins de 512 px et dans l’aperçu par appareil, il se comporte comme un exemple pour ordinateur.

:::example {viewport=tablet label="Carte : sur tablette, la photo est à côté du texte"}
```html
<div class="md:hidden p-1 bg-surface-container radius-1">
  Téléphone : la photo au-dessus du texte.
</div>
<div class="hidden md:flex gap-2 p-1 bg-surface-container radius-1">
  <strong>Photo</strong>
  <span>Tablette : la photo à côté du texte, dès 704 px.</span>
</div>
```
:::

Cet exemple reçoit lui aussi toujours un cadre isolé.

### Défilement dans le cadre

D’ordinaire, le cadre d’un exemple grandit avec son contenu. `scroll=true` avec `height` fait l’inverse : le cadre garde exactement `height` pixels et la page de l’exemple défile à l’intérieur, comme sur un écran de cette hauteur. On montre ainsi une longue page, un en-tête fixe ou un bouton « Haut de page ».

:::example {height=320 scroll=true label="Longue page : l’en-tête reste en haut"}
```html
<header class="demo-head">Docara · Guide</header>
<main>
  <h2>Une longue page</h2>
</main>
<button type="button" class="demo-top" hidden>Haut de page</button>
```
```css
.demo-head {
  position: sticky;
  top: 0;
  padding: 0.75rem 1rem;
  background: var(--sf-surface-container);
  font-weight: 600;
}

main {
  padding: 0 1rem 1rem;
}

.demo-top {
  position: fixed;
  inset-inline-end: 1rem;
  bottom: 1rem;
}
```
```javascript
const main = document.querySelector('main');
for (let index = 1; index <= 12; index++) {
  const paragraph = document.createElement('p');
  paragraph.textContent = `Section ${index}. Faites défiler la page dans le cadre : l’en-tête reste en haut.`;
  main.append(paragraph);
}
const button = document.querySelector('.demo-top');
addEventListener('scroll', () => {
  button.hidden = scrollY < 200;
});
button.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
```
:::

- `height` est obligatoire : sans lui, la compilation s’arrête avec `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. La hauteur va de 32 à 4000 px, comme sans défilement. Une hauteur mémorisée pour le lecteur ne s’applique pas à cet exemple.
- La molette fait défiler la page de l’exemple tant qu’elle peut encore défiler ; ensuite, c’est la documentation qui défile.
- L’exemple s’ouvre toujours dans un cadre isolé, un exemple Markdown aussi ; `preview=inline` avec `scroll=true` arrête la compilation avec `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`.
- Dans l’aperçu par appareil, le cadre prend toute la hauteur de la fenêtre et la page de l’exemple défile toujours à l’intérieur. `viewport=tablet` et `viewport=desktop` fixent la largeur et se combinent avec `scroll=true` ; `wrap` ne concerne que le code source.
- Un exemple de page entière (`src`) a sa propre échelle et `scroll` ne se combine pas avec lui : la compilation s’arrête avec `MARKDOWN_EXAMPLE_SRC_CONFLICT`.

### Chargement

Un cadre isolé commence à se charger à 600 px de la zone visible. Dans un onglet masqué, il attend l’ouverture de l’onglet. Les exemples situés plus bas ne ralentissent donc pas le chargement initial. Le cadre reprend le thème, le sens d’écriture, les polices et les jetons de couleur de la page pour s’intégrer visuellement à la documentation.

## Accessibilité

- Les flèches permettent de parcourir les onglets de l’exemple. Tab place le focus sur les boutons de copie, de retour à la ligne et d’aperçu par appareil.
- Le paramètre `label` nomme le cadre de l’exemple et ses onglets. Choisissez une légende explicite.
- Le cadre à défilement horizontal d’un exemple pour ordinateur peut recevoir le focus. Il porte le libellé « Exemple de 1280 pixels de large avec défilement horizontal ». Les flèches gauche et droite font défiler le contenu.
- L’aperçu par appareil s’ouvre dans une boîte de dialogue qui conserve le focus. Échap la ferme et rend le focus au bouton d’ouverture.
- Le journal est une région nommée « Journal de l’exemple ». Les flèches permettent de parcourir ses onglets. Les lecteurs d’écran annoncent les entrées comme celles d’un journal et le bouton de repli indique si la région est ouverte.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `id` | Chaîne | — | Identifiant d’un exemple partagé dans le répertoire `examples/` du projet. |
| `src` | Chaîne | — | Adresse d’une page générée du site à afficher en entier. Les onglets du bloc énumèrent ses fichiers sources. |
| `label` | Chaîne | `Example` | Légende sous l’exemple. Si elle est omise, le cadre s’appelle « Exemple » et aucune légende n’est affichée. |
| `preview` | `auto`, `inline`, `sandbox` | `auto` | Mode d’affichage choisi selon le contenu (`auto`), intégré dans la page (`inline`) ou isolé dans un cadre (`sandbox`). |
| `fullscreen` | `true`, `false` | — | Affiche le bouton d’aperçu aux largeurs d’ordinateur, de tablette et de téléphone. |
| `wrap` | `true`, `false` | — | Affiche le bouton de retour à la ligne dans le code source. |
| `sources` | `true`, `false` | `true` | Affiche les onglets du code source. Avec `false`, seul le résultat apparaît. |
| `layout` | `column`, `wide` | `column` | Étend l’exemple à la colonne de texte (`column`) ou à toute la fenêtre sur une page de présentation (`wide`). |
| `viewport` | `column`, `desktop` | `column` | Largeur de référence. Avec `column`, l’exemple épouse la colonne de texte. Avec `desktop`, il conserve sa largeur de 1 280 px et défile horizontalement, sauf dans une colonne de moins de 512 px où il épouse la colonne. |
| `height` | Nombre entier | — | Hauteur initiale du cadre en pixels (de 32 à 4 000). Elle évite un déplacement du contenu au premier chargement. Après le rendu, le cadre prend sa hauteur réelle, que le site mémorise pour les visites suivantes. Ce réglage concerne les exemples en cadre isolé. Réservez la hauteur ici, et non avec `min-height` sur le `html` ou le `body` de l'exemple : le cadre les réinitialise, car sa hauteur suit son contenu. |
| `scroll` | `true`, `false` | `false` | Défilement dans le cadre : avec `true`, le cadre garde la hauteur `height` et la page de l’exemple y défile, comme sur un écran de cette hauteur. Sans `height`, la compilation s’arrête avec `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. Dans l’aperçu par appareil, le cadre prend toute la hauteur de la fenêtre. |
| `log` | Chaîne | — | Événements enregistrés à la racine de l’exemple. Séparez les noms par des espaces, par exemple `"click sf-button-press"`. |
| `log_console` | `true`, `false` | `false` | Ajoute au journal l’onglet « Console » avec les appels `console.log`, `info`, `warn` et `error` de l’exemple. Active le journal même sans `log`. |
| `log_open` | `true`, `false` | `true` | Ouvre le journal au chargement. Avec `false`, il s’affiche replié. |
| `theme_switch` | `true`, `false` | `false` | Avec `true`, le sélecteur de thème de l’exemple agit uniquement dans son cadre. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Code](../../code-and-data/code/)
- [Code extrait d’un fichier](../../code-and-data/code-from-file/)
- [Site, section et page](/fr/settings/levels-and-inheritance/) pour l’héritage de `examples.fullscreen` et de `examples.wrap`
