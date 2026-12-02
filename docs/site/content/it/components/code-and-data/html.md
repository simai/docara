---
description: "Mostra un frammento HTML attendibile in un riquadro isolato, senza eseguire script né accedere alla pagina di documentazione."
---

# HTML isolato

Il blocco visualizza HTML in un riquadro isolato. Il contenuto non accede alla pagina di documentazione e non esegue script. Usalo quando Markdown non è sufficiente.

## Esempio

:::example {label="Isolato HTML"}
````markdown
:::html
```html
<article>
  <h2>Frammento autonomo</h2>
  <p>Il markup viene visualizzato separatamente dall’interfaccia della documentazione.</p>
</article>
```
:::
````
:::

## Sintassi

~~~markdown
:::html
```html
<p>Frammento statico attendibile.</p>
```
:::
~~~

- Inserisci esattamente un blocco di codice con linguaggio `html`. Se manca o ne esiste più di uno, la compilazione si interrompe con `MARKDOWN_HTML_FENCE_REQUIRED`.
- Gli stili del sito non entrano nel riquadro: il frammento conserva la propria presentazione.

## Varianti

Il blocco non ha parametri di presentazione.

## Stati

### Isolamento

Docara inserisce il markup in un documento separato, dentro un `iframe` con attributo `sandbox` vuoto. Il browser applica tutte le restrizioni del sandbox:

- gli script non vengono eseguiti e i moduli non possono essere inviati;
- il frammento non accede alla pagina di documentazione, ai suoi stili o ai dati del lettore;
- il riquadro non può aprire finestre o passare a un’altra pagina.

Il riquadro viene caricato soltanto quando il lettore lo raggiunge.

## Accessibilità

- Il nome accessibile del riquadro è «Esempio HTML» nella versione italiana. Se il contenuto è importante per comprendere la pagina, descrivilo anche nel testo vicino.
- All’interno del riquadro si applicano le normali regole HTML. Inserisci titoli, testi alternativi delle immagini ed etichette dei campi nel frammento stesso.
- Per testo, link, immagini e componenti preferisci Markdown: i contenuti sono disponibili alla ricerca, all’indice e ai lettori di schermo.

## Parametri

<!-- docara:component-parameters:start -->

Nessun parametro.

<!-- docara:component-parameters:end -->

## Vedi anche

- [Contenuto incorporato](../../images-and-files/embed/)
- [Esempio interattivo](../../blocks/example/)
- [Sicurezza](/it/reference/security-and-errors/)
