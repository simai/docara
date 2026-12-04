---
description: "Incorpora video, mappe o altri contenuti esterni in un riquadro responsive che si carica su richiesta del lettore."
---

# Contenuto incorporato

Questo blocco presenta video, mappe e altri contenuti attendibili in un riquadro con proporzioni costanti. Il sito esterno riceve la prima richiesta solo quando il lettore attiva il caricamento.

## Esempio

:::example {label="Video incorporato"}
```markdown
:::embed {provider=video label="Demo esterna"}
[Apri il contenuto incorporato](https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ)
:::
```
:::

## Sintassi

```markdown
:::embed {provider=map ratio=4/3 label="Mappa interattiva"}
[Apri la mappa](https://www.openstreetmap.org/export/embed.html)
:::
```

- Il blocco contiene un solo link Markdown. L’indirizzo specifica la risorsa da incorporare e il testo diventa l’etichetta del pulsante di caricamento.
- La build verifica l’indirizzo e si interrompe con `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` se non è ammesso.

## Varianti

### Fornitore

`provider` stabilisce quali indirizzi sono ammessi:

| `provider` | Indirizzi ammessi |
| --- | --- |
| `generic` | Soltanto percorsi dello stesso sito a partire dalla radice, ad esempio `/demo/widget/` |
| `video` | Solo `https` su `youtube.com`, `www.youtube.com`, `youtube-nocookie.com`, `www.youtube-nocookie.com` e `player.vimeo.com` |
| `map` | Solo `https` su `openstreetmap.org` e `www.openstreetmap.org` |
| `external` | Qualsiasi indirizzo `https`, solo con `consent=required` |

:::example {label="Mappa e widget esterno"}
```markdown
:::embed {provider=map ratio=4/3 label="Mappa interattiva"}
[Apri la mappa](https://www.openstreetmap.org/export/embed.html)
:::

:::embed {provider=external ratio=1/1 label="Widget esterno"}
[Apri il widget esterno](https://example.com/)
:::
```
:::

### Proporzioni

`ratio` imposta le proporzioni del riquadro. Lo spazio viene riservato subito, così il contenuto circostante non si sposta durante il caricamento.

## Stati

### Prima del consenso

Con `consent=required` viene mostrato un pulsante al posto del contenuto. Quando il lettore lo attiva, il riquadro si carica nella stessa posizione.

### Caricamento immediato

`consent=none` carica il contenuto all’apertura della pagina. È consentito soltanto per indirizzi dello stesso sito. Video, mappe e widget esterni richiedono sempre un’azione del lettore.

## Accessibilità

- Prima del caricamento il contenuto è rappresentato da un pulsante con il testo del link. Lo si raggiunge con Tab.
- Il valore di `label` è il nome del riquadro per le tecnologie assistive. Impostalo sempre anche se non appare nella pagina.
- Il riquadro è isolato. Il sito incorporato non può accedere alla pagina della documentazione.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Significato |
| --- | --- | --- | --- |
| `provider` | `generic`, `video`, `map`, `external` | `generic` | Tipo di contenuto: `generic` per una pagina, `video` per un video, `map` per una mappa o `external` per un servizio esterno. |
| `id` | stringa | — | Ancora del blocco nella pagina, utilizzabile come `#id`. Sono ammessi lettere latine, cifre, punto, trattino e trattino basso. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | Proporzioni del riquadro incorporato. |
| `label` | stringa | `Embedded content` | Nome del contenuto incorporato per i lettori di schermo. Il vecchio nome `title` genera un avviso. |
| `consent` | `required`, `none` | `required` | `required` attende il consenso del lettore prima di caricare il contenuto. `none` lo carica subito. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [HTML isolato](../../code-and-data/html/)
- [Figura](../figure/)
- [Sicurezza](/it/reference/security-and-errors/)
