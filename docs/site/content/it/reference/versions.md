---
description: "Scopri come Docara numera le versioni, cosa cambia in un rilascio major, minor o patch, dove leggere il registro delle modifiche e come aggiornare i nomi obsoleti."
tags: [versioni, registro-delle-modifiche, changelog, aggiornamento, deprecazione]
---

# Versioni e modifiche

Docara segue il [versionamento semantico](https://semver.org/lang/it/). I numeri usano il formato `major.minor.patch`, ad esempio `3.10.0`.

| Parte del numero | Cosa cambia | Occorre modificare il progetto? |
| --- | --- | --- |
| Patch, da `3.10.0` a `3.10.1` | Correzioni di errori | No |
| Minor, da `3.9` a `3.10` | Nuovi componenti, parametri e comandi. I vecchi nomi continuano a funzionare con un avviso | No. Correggi gli avvisi prima del rilascio minor successivo |
| Major, da `2.x` a `3.0` | Modifiche incompatibili con progetti precedenti | Sì. Segui le istruzioni di migrazione |

I codici di errore restano stabili tra le versioni. Dopo un aggiornamento puoi ritrovare la procedura di correzione usando lo stesso codice.

## Registro delle modifiche

Nel repository di Docara trovi il [CHANGELOG.md](https://github.com/simai/docara/blob/main/CHANGELOG.md) in inglese. Ogni versione distingue aggiunte (Added), modifiche (Changed), correzioni (Fixed) e funzionalità deprecate (Deprecated). Lo stesso testo accompagna il rilascio nella pagina [Releases](https://github.com/simai/docara/releases). La sezione Unreleased in cima al registro elenca le modifiche previste per la prossima versione.

Per conoscere la versione installata, consulta `composer.lock` oppure esegui:

```bash
composer show simai/docara
```

## Nomi deprecati

Quando cambia il nome di un parametro o un valore, il nome precedente continua a funzionare fino alla versione minor successiva. La build prosegue e riepiloga in una riga quanti nomi obsoleti rimangono. Il comando `docara validate page <percorso>` mostra ogni occorrenza e il valore sostitutivo con il codice `MARKDOWN_PARAMETER_DEPRECATED`. L’elenco delle sostituzioni è in [Nomi precedenti dei parametri](/it/start/component-model/#nomi-precedenti-dei-parametri).

Prima di passare alla versione minor successiva, verifica che la build non segnali più avvisi:

```bash
php vendor/bin/docara build production
```

## Come aggiornare

Il comando `docara upgrade` gestisce gli aggiornamenti all’interno della stessa versione major. Sceglie la nuova versione, genera e verifica il sito su una copia del progetto e sostituisce i file solo a verifica riuscita. Per cambiare versione major, segui la procedura manuale. Entrambi i percorsi sono descritti in [Aggiornare Docara](/it/build/update/).

## Vedi anche

- [Aggiornare Docara](/it/build/update/)
- [Codici di errore](/it/reference/errors/)
- [Comandi](/it/reference/cli/)
