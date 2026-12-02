---
description: "Scopri quali aspetti dell’accessibilità gestisce Docara, come scrivere testi alternativi, link, titoli e tabelle e come verificare la pagina."
tags: [accessibilità, accessibility, a11y, lettore-di-schermo, tastiera]
---

# Accessibilità

Un sito Docara deve poter essere letto anche da chi usa solo la tastiera, un lettore di schermo o caratteri ingranditi e da chi ha disattivato le animazioni. Docara fornisce la struttura e molti comportamenti. L’accessibilità dei contenuti dipende anche da come li scrivi.

## Cosa gestisce Docara

- **Struttura della pagina.** Intestazione, menu, testo principale, indice e piè di pagina usano gli elementi `header`, `nav`, `main`, `aside` e `footer`. Ogni menu ha un nome. Con un lettore di schermo puoi passare direttamente da una regione all’altra.
- **Salto al contenuto.** Il primo link della pagina permette di saltare al contenuto. Appare premendo Tab e porta il focus al testo, oltre l’intestazione e il menu.
- **Pagina corrente.** L’attributo `aria-current` identifica la voce corrente nel menu e nel percorso di navigazione per chi usa un lettore di schermo.
- **Lingua.** Gli attributi `lang` e `dir` indicano la lingua e la direzione di scrittura. Il lettore di schermo usa queste informazioni per pronunciare correttamente il testo.
- **Tastiera.** Puoi usare menu, schede, blocchi espandibili, preferenze del lettore e pulsanti di copia con la tastiera. Il focus è visibile. La sezione «Accessibilità» di ciascun componente descrive la sequenza dei tasti.
- **Movimento ridotto.** Se il sistema richiede di ridurre il movimento, Docara disattiva lo scorrimento fluido e le animazioni. L’effetto di sfondo della sezione iniziale mostra un fotogramma statico.
- **Dimensione dei caratteri e tema.** Le [preferenze del lettore](/it/settings/reader-preferences/) permettono di ingrandire i caratteri e scegliere il tema chiaro o scuro. Le dimensioni sono espresse in percentuale e rispettano quelle impostate nel browser.

## Cosa spetta all’autore

| Elemento | Come renderlo accessibile |
| --- | --- |
| Descrizione di un’immagine | Tra parentesi quadre descrivi cosa mostra e a cosa serve, ad esempio `![Fasi della build: Markdown, verifica e sito pronto](scheme.webp)`. Per un’immagine decorativa lascia vuoto il testo alternativo, `![](…)`. |
| Testo di un link | Indica la destinazione, ad esempio «Apri la guida rapida». Espressioni come «qui» o «altro» perdono significato fuori contesto. |
| Titoli | Usa un solo titolo `#` per pagina e segui l’ordine `##`, `###` senza saltare livelli. I lettori di schermo usano questi titoli per creare un indice. |
| Tabelle | Usa la prima riga per le intestazioni delle colonne. Per disporre testo su più colonne, scegli un layout anziché una tabella. |
| Colore | Aggiungi una parola o un’icona che comunichi lo stesso significato del colore. «Il pulsante rosso» può essere difficile da individuare. |
| Video e audio | Fornisci sottotitoli o una trascrizione testuale accanto al contenuto. |
| Etichette dei componenti | Compila `label` per gli esempi e i contenuti incorporati e `title` per i diagrammi. Il lettore di schermo li usa per annunciare il riquadro. |

## Come verificare una pagina

**Rapporto sulla qualità.** `docara qa report` cerca automaticamente immagini senza descrizione, link con testi come «qui», titoli fuori sequenza, tabelle senza intestazioni e problemi con la lingua dichiarata. Trovi i codici nella sezione [Accessibilità](/it/reference/errors/quality/#accessibilità) del riferimento degli errori.

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
```

**Verifica manuale.** Apri la pagina e naviga solo da tastiera. Prova Tab, Maiusc+Tab, Invio, barra spaziatrice e le frecce nelle schede e nei menu. Assicurati che il focus sia sempre visibile e che ogni parte sia raggiungibile. Ascolta l’inizio della pagina con VoiceOver su macOS o iOS, NVDA su Windows oppure TalkBack su Android. Prova entrambi i temi e aumenta la dimensione dei caratteri.

La verifica manuale serve anche a valutare se il testo alternativo è comprensibile e se l’ordine di lettura ha senso, aspetti che il controllo automatico non può giudicare.

## Vedi anche

- [Qualità della documentazione](/it/authoring/documentation-quality/)
- [Preferenze del lettore](/it/settings/reader-preferences/)
- [Figura](/it/components/images-and-files/figure/) per il testo alternativo e la didascalia
- [Codici del rapporto sulla qualità](/it/reference/errors/quality/)
