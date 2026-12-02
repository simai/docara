---
description: "Pubblica la directory verificata con verify-static, controlla il pacchetto di rilascio e ripristina una versione già accettata senza rigenerarla."
tags: [distribuzione, pubblicazione, rilascio, ripristino, deploy]
---

# Pubblicazione e ripristino

Pubblica soltanto una directory che ha superato `verify-static`. La procedura è indipendente dal servizio di hosting. Usa i meccanismi di copia e di attivazione previsti dalla tua infrastruttura.

## Preparare un pacchetto verificabile

Un pacchetto pronto per il rilascio rimane in attesa della pubblicazione. Da una copia di lavoro pulita alla revisione stabilita, crea lo ZIP con `scripts/build-release-package.php` e verifica il relativo `release-manifest.json` con `scripts/verify-release-package.php`. Due copie di lavoro indipendenti con la stessa revisione, versione e tag previsto devono produrre ZIP, manifest e somma di controllo identici byte per byte.

Il manifest registra la revisione dei sorgenti, gli SHA-256 dell’archivio e dei singoli file, la versione fissata di SIMAI Framework, la titolarità dei file e l’inventario dei componenti software (SBOM). L’archivio esclude Git, CI, test, rapporti di lavoro, cache locali e credenziali. Mantieni `published=false` fino alla decisione esplicita di rilascio.

Prima di aggiornare, salva il progetto e il relativo `composer.lock`. Installa lo ZIP della revisione prevista, esegui `update --verify` e `update --dry-run`, verifica le operazioni proposte e infine lancia `update --apply`. I testi, le risorse, `docara.json`, le impostazioni di sezioni e pagine e i file `lang.json` delle lingue appartengono al progetto. L’aggiornamento li conserva. In caso di errore esegui `update --rollback=<id>` e controlla gli hash ripristinati dei file del motore e il file di blocco.

Interrompi il rilascio se:

- la revisione o un hash non corrisponde;
- la titolarità dei file è sconosciuta o non viene rispettata;
- il piano è obsoleto o il pacchetto di ripristino è danneggiato;
- una dipendenza non punta a una versione esatta;
- la build contiene link interrotti;
- le verifiche nei browser o di sicurezza non sono state superate;
- una seconda copia di lavoro pulita produce uno ZIP diverso.

## 1. Impostare l’indirizzo del sito

Prima della build configura `base_url` in `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "base_url": "/docs/"
}
```

Usa `"/"` per la radice del dominio e `"/docs/"` per una sottodirectory. Configura l’indirizzo prima di generare il sito, così i link non richiedono correzioni manuali dopo la build.

## 2. Generare e verificare il sito

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Se uno dei comandi restituisce un codice di uscita diverso da zero, interrompi la pubblicazione.

## 3. Registrare l’impronta della directory

Crea un elenco dei file della directory verificata con i rispettivi hash. In un ambiente con `shasum` puoi usare:

```bash
(
  cd build_production
  find . -type f -exec shasum -a 256 {} \; | LC_ALL=C sort
) > build_production.manifest.sha256
shasum -a 256 build_production.manifest.sha256
```

Conserva l’elenco insieme al registro della distribuzione, fuori dalla directory pubblica. Usa lo stesso comando per calcolare gli hash del sorgente e della copia in staging.

## 4. Copiare in una nuova directory di staging

Crea una directory per il nuovo rilascio, ad esempio:

```text
releases/2026-07-19T120000Z/
```

Copia al suo interno soltanto il contenuto di `build_production`. Gestisci le credenziali con gli strumenti di accesso dell’infrastruttura. Evita di includerle nei sorgenti Docara, nella cronologia dei comandi, nel Markdown o nel sito generato.

Dopo la copia crea lo stesso elenco di file nella directory di staging e confrontalo con quello originale. Se gli hash non coincidono, ferma l’attivazione del rilascio.

## 5. Provare le funzioni essenziali

Prima di attivare la nuova versione, usa un indirizzo di staging o una risoluzione locale del dominio per verificare che:

1. la pagina iniziale risponda con uno stato HTTP di successo;
2. una pagina annidata si apra al proprio indirizzo;
3. CSS, risorse del Framework, logo e favicon si carichino senza 404;
4. la ricerca trovi una pagina nota;
5. un link a un titolo con `#…` scorra fino al punto previsto;
6. il testo sia leggibile con i temi chiaro, scuro e di sistema;
7. i reindirizzamenti rimangano entro `base_url`.

Esegui le prove sui file di staging di cui hai verificato l’impronta.

## 6. Attivare il rilascio in una sola operazione

Se l’hosting supporta directory di rilascio, aggiorna un unico collegamento verso la nuova directory. Altrimenti usa la procedura di distribuzione atomica dell’hosting. Conserva l’ultima versione funzionante fino alla fine dei controlli successivi all’attivazione.

Ripeti subito i controlli essenziali dall’indirizzo pubblico.

## 7. Ripristinare la versione precedente

Se trovi un 404, risorse o ricerca mancanti, un prefisso errato o un altro guasto:

1. Interrompi le ulteriori modifiche.
2. Fai puntare il collegamento al rilascio precedente già verificato.
3. Verifica nuovamente la pagina iniziale, una pagina annidata, le risorse e la ricerca.
4. Annota l’impronta del rilascio difettoso e il sintomo.
5. Correggi i sorgenti e ripeti build, verifica e passaggio in staging.

Il ripristino riattiva la directory immutata che ha già superato l’accettazione, senza rigenerarla.

## Limiti della procedura

La build locale, le verifiche e lo staging coprono solo una parte delle condizioni per la messa in produzione. Il singolo sito ha requisiti specifici di sicurezza, accessibilità, licenze, autorizzazioni e finestre di modifica. Anche una precedente procedura basata su Node e Yarn non dimostra che la distribuzione portabile sia pronta.

## Vedi anche

- [Verificare la build](/it/build/verify/)
- [Configurare l’hosting](/it/build/hosting/)
- [Aggiornare Docara](/it/build/update/)
- [SEO e GEO](/it/settings/seo-and-geo/) per capire come i motori di ricerca e gli assistenti IA trovano il sito pubblicato
