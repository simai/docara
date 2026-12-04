---
description: "Genera il sito sul tuo computer, aprilo con il comando serve e verifica il risultato nel browser."
---

# Anteprima locale

Il comando `serve` genera il sito per l’ambiente scelto e avvia il server integrato di PHP.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Per aprire una build già pronta aggiungi `--no-build`:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000 --no-build
```

Se usi ServBay o un altro server web locale, imposta la radice del sito sulla directory `build_local` o `build_production`. La directory dei sorgenti Markdown e JSON deve rimanere fuori dalla radice pubblica.

Dopo l’avvio, apri la pagina iniziale e una pagina annidata, prova il tema chiaro e quello scuro e controlla le schede Rete e Console degli strumenti per sviluppatori.

Su una pagina con più titoli H2 e H3 verifica anche questi comportamenti:

- Su desktop l’indice rimane fisso a destra. Il percorso di navigazione e i link alla pagina precedente e successiva portano alle destinazioni previste.
- Fino a 1152 px di larghezza, l’indice si apre con il controllo nativo `details` sopra l’articolo.
- Fino a 704 px, i link alla pagina precedente e successiva si dispongono in colonna senza causare scorrimento orizzontale.
- Con Tab l’indicatore di messa a fuoco è ben visibile. Invio apre i link. Un link a `#fragment` porta il titolo corrispondente nell’area visibile.
- Sia nel tema chiaro sia in quello scuro il contrasto rimane adeguato nell’indice, nel percorso di navigazione e nei link alla pagina precedente e successiva.

## Vedi anche

- [Verificare la build](/it/build/verify/)
- [Generare il sito](/it/build/php-only/)
- [Il comando serve](/it/reference/cli/)
