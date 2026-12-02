---
description: "Pubblica build_production con nginx, Apache, GitHub Pages, Netlify o S3. PHP, Composer e Node.js servono soltanto sulla macchina di build."
tags: [hosting, distribuzione, pubblicazione, deploy]
---

# Configurare l’hosting

Il comando `build production` genera file statici. Puoi servire direttamente la directory `build_production/` con nginx, Apache, GitHub Pages, Netlify, uno spazio di archiviazione compatibile con S3 con accesso web o un altro hosting statico. PHP, Composer e Node.js servono solo sulla macchina che genera il sito.

## Prima del caricamento

Genera e verifica la directory esatta che intendi caricare:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` legge la directory statica senza eseguire il PHP del progetto. Verifica le pagine del manifest e i file HTML effettivi, i link locali e i `#fragment`, l’unicità degli `id` HTML, le risorse, l’indice di ricerca, i piani risolti delle pagine, i reindirizzamenti, il catalogo dei componenti, le risorse di SIMAI Framework e i riscontri della build. Carica la directory solo se il comando termina con codice zero. Consulta [Verificare la build](/it/build/verify/).

Carica l’intero contenuto di `build_production/` senza modificarlo. I riscontri della build rimangono nella directory adiacente `build_production.docara/`. Non occorre renderli pubblici. Per l’anteprima locale usa `serve production --no-build`. Aprendo i file con `file://` non funzionano correttamente i percorsi leggibili, `base_url`, la ricerca e il caricamento delle risorse.

## Percorsi

Ogni pagina corrisponde a una directory con un file `index.html`. Ad esempio, il percorso `/guides/install/` corrisponde al file `guides/install/index.html`. Il server deve restituire `index.html` per le richieste alla directory. Molti servizi di hosting statico lo fanno per impostazione predefinita.

nginx:

```nginx
server {
    root /var/www/docs/current;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }
}
```

Apache (nel file `.htaccess` o nella configurazione dell’host virtuale):

```apache
DirectoryIndex index.html
```

## Pubblicare in una sottodirectory

Se il sito è servito in una sottodirectory, ad esempio a `https://example.com/docs/`, prima della build imposta `base_url` in `docara.json`:

```json
{
  "base_url": "/docs/"
}
```

Docara applica il prefisso a link, risorse e ricerca. `verify-static` verifica la directory rispetto allo stesso prefisso. Anche gli indirizzi che l’autore scrive a partire dalla radice vengono adattati, tra cui `[Guida rapida](/it/start/quick-start/)`, gli `href` delle voci in `header_navigation`, gli URL delle anteprime interne, le immagini come `![Schema](/it/guide/scheme.png)`, gli attributi `srcset` e i `poster` dei video. Così gli stessi contenuti funzionano sia alla radice sia in una sottodirectory. Carica il contenuto di `build_production/` nella directory servita da `/docs/`, senza ritoccare i link a mano. Per un sito di progetto su GitHub Pages all’indirizzo `https://<owner>.github.io/<repository>/` imposta `base_url` su `"/<repository>/"`.

## Reindirizzamenti

Le voci di `redirects.json` generano una pagina HTML al vecchio indirizzo. Il file `old/route/index.html` contiene un link canonico, `noindex`, un meta refresh e un link visibile alla nuova pagina. Non occorrono regole sul server. Se l’hosting supporta HTTP 301, puoi configurarlo in aggiunta, mantenendo le pagine statiche di reindirizzamento. Il formato è descritto in [Reindirizzamenti](/it/authoring/redirects/).

## Reindirizzare dalla radice del sito

Alla radice (`/` sotto `base_url`) Docara genera una pagina che reindirizza alla lingua principale, ad esempio `/it/`. Include un indirizzo canonico completo e `noindex` per i motori di ricerca. Con una risposta HTTP 301 il crawler riceve subito il nuovo indirizzo. Se l’hosting lo consente, aggiungi una regola:

- **nginx:**

  ```nginx
  location = / {
      return 301 /it/;
  }
  ```

- **Apache** (nel file `.htaccess` della radice del sito):

  ```apache
  RedirectMatch 301 ^/$ /it/
  ```

- **Netlify e Cloudflare Pages** (nel file `_redirects` alla radice della build):

  ```text
  /  /it/  301
  ```

La pagina statica di reindirizzamento rimane nella build per i servizi privi di regole lato server e per l’anteprima locale.

## Copie testuali delle pagine

Se imposti `site_url`, ogni pagina ha una copia testuale per gli assistenti IA: `index.md` accanto a `index.html`. Il server deve restituire questi file come testo leggibile. Con nginx, per impostazione predefinita, l’estensione `.md` non ha un tipo associato. Aggiungilo così:

```nginx
types {
    text/markdown md;
}
```

Per le copie testuali e gli altri file destinati agli assistenti IA consulta [SEO e GEO](/it/settings/seo-and-geo/).

## Pagina 404

La build crea `404.html` nella radice pubblica sotto `base_url`. La pagina «Pagina non trovata» usa intestazione, navigazione, ricerca e tema del sito. Include un titolo, un breve messaggio, un link alla pagina iniziale e un link che apre la ricerca (senza JavaScript apre la pagina iniziale). I testi seguono la lingua principale del sito (`default_locale`). Docara include le versioni inglese e russa.

Il server restituisce questa pagina per qualsiasi indirizzo inesistente, ad esempio `/it/a/b/c/`. Link, stili, script e indice di ricerca usano percorsi dalla radice del sito, tenendo conto di `base_url`. Funzionano così a qualsiasi profondità.

La pagina contiene `<meta name="robots" content="noindex">` e rimane esclusa da navigazione, ricerca, `sitemap.xml`, `llms.txt` e `_docara/page-metadata.json`.

### Attivarla sull’hosting

Configura il server affinché restituisca il file `404.html` per gli indirizzi inesistenti mantenendo il codice di stato HTTP 404.

- **nginx:**

  ```nginx
  server {
      root /var/www/docs/current;
      index index.html;
      error_page 404 /404.html;

      location / {
          try_files $uri $uri/ =404;
      }
  }
  ```

- **Apache** (nel file `.htaccess` o nella configurazione dell’host virtuale):

  ```apache
  ErrorDocument 404 /404.html
  ```

- **GitHub Pages** restituisce automaticamente il file `404.html` dalla radice del sito. Anche Netlify applica questo comportamento.
- **Archiviazione compatibile con S3.** Nelle impostazioni del sito statico seleziona `404.html` come documento di errore.

Se il sito si trova in una sottodirectory, aggiungi `base_url` al percorso. Ad esempio, in nginx o Apache usa `/docs/404.html` invece di `/404.html`.

### Personalizzare il testo

Puoi impostare le etichette con le chiavi `error.not_found.*` in `lang.json` della lingua principale:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "error": {
    "not_found": {
      "title": "Pagina non trovata",
      "message": "La pagina potrebbe essere stata spostata. Apri la pagina iniziale o prova la ricerca.",
      "home": "Vai alla pagina iniziale",
      "search": "Cerca nella documentazione"
    }
  }
}
```

Per sostituire l’intero contenuto, aggiungi un file `404.md` alla radice del contenuto nella lingua principale, ad esempio `content/it/404.md`. È una normale pagina Markdown con metadati iniziali e componenti. La build la pubblica come `404.html` invece di `/it/404/`, aggiunge `noindex`, la esclude da menu e ricerca e disattiva percorso di navigazione, indice e link alla pagina precedente o successiva. Inserisci tu i link alla pagina iniziale e alla ricerca. Il link `#docara-search` apre la ricerca come sulla pagina integrata. Senza JavaScript o sui siti senza ricerca, porta alla pagina iniziale. Consulta [Ricerca locale](/it/settings/search/#link-per-aprire-la-ricerca):

```markdown
# Questa pagina non esiste

Controlla l’indirizzo, vai alla [pagina iniziale](/it/) oppure
[apri la ricerca](#docara-search).
```

Usa link dalla radice del sito come `/it/start/`. La build aggiunge `base_url`. Anche link e immagini relativi vengono convertiti in indirizzi dalla radice, partendo dall’indirizzo logico della pagina `/it/404/`.

### Disattivarla

```json
{
  "not_found": {
    "enabled": false
  }
}
```

Se la disattivi, il sito viene generato senza `404.html`. Se esiste un file `404.md`, viene pubblicato come normale pagina `/it/404/`.

### Più lingue e portali

Il sito pubblica un solo file `404.html` nella lingua principale perché il server usa lo stesso file per tutti gli indirizzi inesistenti. Docara non crea un file `/en/404.html` distinto per le altre lingue. Il file `content/en/404.md` rimane una normale pagina `/en/404/` ed è escluso da `sitemap.xml`.

La build per un portale non genera `404.html`, che è di competenza del portale. Se imposti `"not_found": {"enabled": true}`, la build si interrompe con `PORTAL_NOT_FOUND_PAGE_FORBIDDEN`. Consulta [Generare un sito per il portale](/it/build/portal/).

## Cache

Le risorse condivise vengono pubblicate una volta sola in `<base_url>_docara/`. Puoi conservare a lungo nella cache i file che contengono un hash SHA-256 o una revisione nel percorso perché ogni modifica produce un indirizzo diverso:

- `_docara/docara-shell.<sha256>.css` contiene gli stili della struttura condivisa, con una media di 4–6 file per pagina;
- `_docara/brand/<sha256>.*`;
- `_docara/vendor/simai-framework/runtime/<revision>/**`.

Per questi file usa `Cache-Control: public, max-age=31536000, immutable`. Per le pagine HTML e i file in `_docara/` senza hash nel percorso, come `_docara/search-index.json` e `_docara/search.js`, ometti `immutable` e configura la convalida con `ETag` o `Last-Modified`. Alcune risorse includono un parametro di versione (`?docara_v=…`, `?sf_v=…`): la CDN deve includere la query string nella chiave di cache.

```nginx
location ~ ^/_docara/(docara-shell\.[0-9a-f]{64}\.css$|brand/[0-9a-f]{64}\.|vendor/simai-framework/runtime/) {
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

Per un sito in una sottodirectory, aggiungi il prefisso `base_url` all’inizio dell’espressione.

## Risorse per gli esempi

Un esempio con `preview=sandbox` viene eseguito in un riquadro isolato privo di un proprio indirizzo. Il browser lo tratta come un’origine separata. Per caricare i caratteri e l’elenco dei nomi delle icone di SIMAI Framework, il server deve consentire la lettura da qualsiasi origine con `Access-Control-Allow-Origin: *`. In sua assenza, nell’esempio mancano le icone e Inter e il selettore delle icone rimane vuoto.

```nginx
location ~ ^/_docara/vendor/simai-framework/runtime/.+\.(woff2|otf)$|^/_docara/vendor/simai-framework/runtime/.+/core/contracts/icon-names\.v1\.json$ {
    add_header Access-Control-Allow-Origin "*";
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

L’intestazione serve solo per questi file. Non è richiesta per le pagine e le altre risorse. GitHub Pages la aggiunge automaticamente a tutti i file.

## Indicazioni per piattaforma

- **GitHub Pages.** Per pubblicare da GitHub Actions (`actions/upload-pages-artifact`), carica `build_production/` come artefatto. Se pubblichi da un ramo, inserisci un file vuoto `.nojekyll` nella radice. Altrimenti Jekyll ignorerà la directory `_docara/` perché il nome inizia con un trattino basso.
- **Netlify e servizi simili.** Seleziona `build_production` come directory da pubblicare. Per generare il sito sul servizio servono PHP 8.2 o successivo, Composer e Node.js 20 o successivo. Puoi anche generare e verificare il sito in CI e caricare la directory pronta.
- **Archiviazione compatibile con S3.** Abilita la modalità sito statico con `index.html` come documento indice per le richieste alle directory. Se usi una CDN davanti allo spazio di archiviazione, verifica che serva `index.html` anche per i percorsi annidati.

## Dopo il caricamento

Apri la radice del sito e una pagina annidata. Prova stili, ricerca, un link con `#fragment` e una pagina di reindirizzamento. Richiedi indirizzi inesistenti a diverse profondità: il server deve rispondere con HTTP 404 e mostrare la pagina `404.html` con stili e ricerca funzionanti. Per la procedura con staging, impronta dei file e ripristino consulta [Pubblicazione e ripristino](/it/build/publish/).
