---
description: "Il menu Impostazioni nell'intestazione: tema, dimensione del carattere, larghezza, densità, modalità lettura, visibilità dell'indice, configurazione in docara.json e salvataggio delle scelte."
tags: [pannello-del-lettore, preferenze-di-lettura, tema, carattere, modalita-lettura]
---

# Pannello del lettore

Il pulsante con l'ingranaggio a destra nell'intestazione apre il menu «Impostazioni». Il componente Smart `docara.preferences` usa il menu delle impostazioni di SIMAI Framework (`sf-settings`) e lo visualizza sopra la pagina, sotto il pulsante.

La configurazione di base mostra quattro voci: «Tema», «Dimensione del carattere», «Larghezza della pagina» e «Densità». Se il sito offre una scelta di colori, dopo «Tema» compare «Colore». Sotto ciascuna voce trovi il valore corrente. Selezionando la voce, nello stesso menu appaiono i valori disponibili, con quello attivo evidenziato e una freccia per tornare indietro. Quando scegli un valore, la modifica viene applicata subito e il menu torna all'elenco aggiornato.

Da tastiera, attiva il pulsante con l'ingranaggio. Il focus passa alla prima voce. Usa le frecce su e giù per spostarti e Invio o Spazio per aprire le opzioni. Escape torna dalle opzioni all'elenco principale. Dall'elenco principale chiude il menu e riporta il focus sul pulsante. Puoi chiudere il menu anche premendo di nuovo l'ingranaggio o facendo clic all'esterno.

## Presentazione delle impostazioni

`reader_preferences.view` seleziona la presentazione:

| Valore | Aspetto |
| --- | --- |
| `menu` | Menu delle impostazioni di SIMAI Framework (`sf-settings`) sotto il pulsante con l'ingranaggio. Ogni voce mostra il valore attivo e apre le alternative nello stesso menu. **Predefinito** |
| `side-panel` | Pannello «Impostazioni» a tutta altezza sul lato destro, con il resto della pagina oscurato |

Il pannello laterale è una variante dello stesso componente `sf-settings`. Ogni impostazione mostra nome e opzioni disposte in righe, con il valore scelto evidenziato da uno sfondo. In basso trovi «Ripristina le impostazioni». Usa le frecce per cambiare valore e `Tab` per passare all'impostazione successiva. `sf-modal` gestisce la finestra, il focus e la chiusura con `Escape`.

## Tema

Puoi scegliere tra tre opzioni:

- **Usa il tema di sistema** segue la preferenza del dispositivo;
- **Chiaro** mantiene il tema chiaro;
- **Scuro** mantiene il tema scuro.

## Colore

La voce compare quando l'autore elenca le opzioni in `theme.choices` (consulta [Colori a disposizione del lettore](/it/settings/branding-and-theme/#colori-a-disposizione-del-lettore)). **Colore del sito** indica il colore principale definito dall'autore; le altre voci sono le sue varianti. La scelta modifica pulsanti, link, sfondi e bordi nei temi chiaro e scuro.

## Dimensione del carattere

**Piccola**, **Normale** e **Grande** ridimensionano l'intera interfaccia: intestazione, menu laterale, indice, percorso di navigazione e testo. Per un corpo di base di 16 px le alternative sono 14 e 18 px. Anche menu, spaziature e controlli si ridimensionano.

Docara imposta il carattere radice all'87,5% o al 112,5%. Tipografia, spaziature, controlli e larghezze dei contenitori di SIMAI Framework usano i `rem`, così cambiano insieme come quando si modifica la dimensione del testo nel browser. Le percentuali rispettano la dimensione di base scelta dal lettore nel browser. Alla preparazione delle anteprime, i frame isolati ricevono la dimensione del carattere radice della pagina.

## Larghezza della pagina

**Normale** usa la larghezza della griglia configurata con `layout.container.max`. **Ampia** applica il contenitore più largo di SIMAI Framework, equivalente a `layout.container.max: 8` (`112rem`), all'intestazione, alla griglia della documentazione e al piè di pagina. Elimina inoltre il limite di lunghezza delle righe nei paragrafi e negli elenchi. Anche su uno schermo grande o riducendo lo zoom del browser, la larghezza si ferma a questo limite. Con `max: 8` già impostato, cambia soltanto la lunghezza delle righe.

## Densità

**Normale** usa le dimensioni standard di SIMAI Framework. **Compatta** riduce di una misura pulsanti, campi, menu, tabelle e relative spaziature. Questo permette di visualizzare più contenuti nelle pagine ricche di dati.

L'autore imposta il valore predefinito in `settings.density` (consulta [Marchio e tema](/it/settings/branding-and-theme/#schema-chiaro-e-scuro-densita-sfocatura-e-arrotondamento)).

## Indice e modalità lettura

A destra del percorso di navigazione si trovano prima «Modalità lettura» e poi il pulsante dell'indice, vicino alla colonna che controlla.

- **Nascondi l’indice della pagina** (icona `dock_to_left`) nasconde la colonna dell'indice e allarga il testo nello spazio liberato. Premi di nuovo il pulsante per ripristinare la colonna. Il controllo appare soltanto dove è visibile la colonna; sugli schermi stretti l'indice si apre da un pulsante separato sopra il testo.
- **Modalità lettura** lascia visibile solo il contenuto, nascondendo intestazione, menu di sinistra, indice e piè di pagina. Il focus passa al pulsante rotondo di uscita nell'angolo in alto a destra (`radius-rounded` del Framework). Puoi uscire anche con `Escape`: il focus torna al pulsante che ha attivato la modalità.

Il pulsante dell'indice compare solo nelle pagine con almeno una voce nell'indice. La pagina 404 omette anche «Modalità lettura», per lasciare sempre raggiungibile la ricerca nell'intestazione. Se il lettore arriva sulla 404 con la modalità già attiva, resta disponibile il pulsante di uscita.

Entrambi i pulsanti hanno un'etichetta stabile e lo stato `aria-pressed`. Lo stato vale per tutto il sito e si mantiene navigando tra le pagine, ricaricandole o passando a un'altra scheda.

## Valori predefiniti

L'autore seleziona il tema del sito con `settings.theme`, ereditabile e ridefinibile in `section.json` e `<page>.page.json` (consulta [Marchio e tema](/it/settings/branding-and-theme/#schema-chiaro-e-scuro-densita-sfocatura-e-arrotondamento)). La preferenza locale del lettore ha la precedenza. Nel pannello laterale «Ripristina le impostazioni» elimina tutte le personalizzazioni e riapplica i valori della pagina corrente. Per carattere e larghezza il valore iniziale è «Normale»; per la densità vale `settings.density`.

`modal_blur` e `ui_radius` sono impostazioni dell'autore. Vengono applicate prima della comparsa della pagina e non figurano nel pannello del lettore.

## Scegliere i campi da mostrare

Configura le preferenze disponibili soltanto a livello di sito in `docara.json`:

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.color", "appearance.font_size", "appearance.content_width", "appearance.density"]
      }
    ]
  }
}
```

In assenza del ramo `reader_preferences` viene usata la stessa configurazione. Tema, colore (se esiste `theme.choices`), dimensione del carattere, larghezza della pagina e densità sono campi integrati: compaiono anche con un elenco personalizzato. I campi elencati conservano il gruppo e l'ordine scelto dall'autore. I campi integrati omessi vengono aggiunti alla fine del rispettivo gruppo. Per nasconderne uno elencalo in `hidden_fields`:

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "hidden_fields": ["appearance.content_width"],
    "groups": [{"id": "appearance", "fields": ["appearance.theme"]}]
  }
}
```

Inserire lo stesso campo sia in un gruppo sia in `hidden_fields` interrompe la build.

`enabled: false` rimuove il pulsante, il componente Smart e le sue risorse. Un campo o un gruppo sconosciuto, una voce duplicata, una vista non supportata o il superamento dei limiti dello schema interrompe la build. I vecchi campi `appearance.modal_blur` e `appearance.ui_radius`, se ancora presenti, vengono ignorati. Il ramo è vietato nei file `section.json` e nei file di configurazione delle singole pagine: le impostazioni offerte al lettore sono comuni a tutto il sito.

Il pannello supporta la tastiera, mantiene il focus al suo interno e lo riporta al pulsante dopo la chiusura. Si chiude con `Escape` e rispetta la preferenza per il movimento ridotto.

Per aggiungere un'impostazione usa il registro delle definizioni. La definizione specifica identificatore, gruppo, valori ammessi, tipo di controllo, effetto sicuro, momento di applicazione e chiavi di traduzione. `docara.json` seleziona i campi registrati da visualizzare e non contiene codice eseguibile.

## Salvataggio e privacy

Docara salva un documento JSON versionato in `localStorage`:

```json
{
  "schema": 1,
  "values": {
    "appearance.theme": "dark",
    "appearance.font_size": "large",
    "appearance.content_width": "wide"
  }
}
```

La chiave, distinta per `base_url`, ha la forma `docara.preferences.<site-hash>.v1`. Contiene soltanto le differenze rispetto ai valori dell'autore. I campi che il sito non offre più vengono eliminati alla successiva apertura di una pagina. Lo stato dei pulsanti dell'indice e della modalità lettura usa la chiave `docara.reading.<site-hash>.v1`. Non vengono usati account, server, strumenti di analisi o cookie.

Uno script in `<head>` ripristina tema, dimensione del carattere, larghezza e stato dei pulsanti prima della prima visualizzazione, evitando cambi visibili di layout. Se la memorizzazione persistente non è disponibile, le scelte valgono fino al ricaricamento e il menu lo segnala. L'evento `storage` del browser sincronizza le altre schede.

La scelta del lettore rimane nel browser. I file sorgente, le ricevute di build e le impostazioni del progetto rimangono a disposizione dell'autore.

## Vedi anche

- [Marchio e tema](/it/settings/branding-and-theme/) — tema predefinito del sito
- [Contesto di lettura](/it/settings/reading/) — indice e percorso di navigazione
- [Campo reader_preferences](/it/reference/docara-json/#menu-lettura-e-ricerca)
