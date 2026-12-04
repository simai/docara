---
description: Afficher un fragment HTML de confiance dans un cadre isolé, sans scripts ni accès à la page de documentation.
---

# HTML isolé

Ce bloc affiche un fragment HTML dans un cadre isolé, sans accès à la page de documentation ni exécution de scripts. Réservez-le aux exemples que Markdown ne permet pas d’exprimer.

## Exemple

:::example {label="HTML isolé"}
````markdown
:::html
```html
<article>
  <h2>Fragment autonome</h2>
  <p>Le contenu s’affiche séparément de l’interface de documentation.</p>
</article>
```
:::
````
:::

## Syntaxe

~~~markdown
:::html
```html
<p>Fragment statique de confiance.</p>
```
:::
~~~

- Le bloc doit contenir exactement un bloc de code dont le langage est `html`. Sinon, la génération s’arrête avec l’erreur `MARKDOWN_HTML_FENCE_REQUIRED`.
- Les styles du site ne s’appliquent pas au fragment. Seule sa propre mise en forme intervient.

## Variantes

Ce bloc ne possède aucun paramètre de présentation.

## États

### Isolation

Docara place le fragment dans un document distinct, à l’intérieur d’un `iframe` doté d’un attribut `sandbox` vide. Le navigateur applique toutes les restrictions du bac à sable.

- Les scripts et l’envoi de formulaires sont désactivés.
- Le fragment ne peut accéder ni à la page de documentation, ni à ses styles, ni aux données du lecteur.
- Le cadre ne peut ouvrir de fenêtre ni naviguer vers une autre page.

Le cadre se charge lorsque le lecteur s’en approche.

## Accessibilité

- Sur ce site, le cadre porte le nom « Exemple HTML » en français. Si le fragment est essentiel à la compréhension, décrivez-le dans le texte adjacent.
- Les règles d’accessibilité HTML s’appliquent dans le cadre. Ajoutez dans le fragment les titres, les textes alternatifs des images et les libellés des champs.
- Privilégiez Markdown pour le texte, les liens, les images et les composants afin que la recherche, le sommaire et les lecteurs d’écran puissent les exploiter.

## Paramètres

<!-- docara:component-parameters:start -->

Aucun paramètre.

<!-- docara:component-parameters:end -->

## Voir aussi

- [Contenu intégré](../../images-and-files/embed/)
- [Exemple interactif](../../blocks/example/)
- [Sécurité](/fr/reference/security-and-errors/)
