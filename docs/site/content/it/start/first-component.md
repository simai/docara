---
description: Crea un componente di progetto con scaffold, applica le classi di SIMAI Framework e inseriscilo in una pagina in venti minuti.
tags: [tutorial, componente-di-progetto, smart, scaffold]
profile: tutorial
---

# Tutorial: il tuo primo componente di progetto

Quando i blocchi disponibili non bastano, puoi creare un componente specifico per il tuo progetto. In circa venti minuti creerai una scheda informativa con titolo e testo, la impaginerai con le classi di SIMAI Framework e la aggiungerai alla pagina iniziale.

Il tutorial comprende sei passaggi:

1. Dichiarare il namespace dei componenti del progetto.
2. Generare il piano di creazione del componente.
3. Applicare il piano.
4. Definire lo stile del template.
5. Inserire il componente nella pagina.
6. Compilare il sito e verificare il risultato.

Parti dal progetto della [guida rapida](/it/start/quick-start/). Puoi crearlo con `php vendor/bin/docara init . --lang=en`.

## 1. Dichiarare il namespace

I componenti del progetto condividono un prefisso che li distingue dai componenti integrati. Aggiungi il campo `smart` a `docara.json`:

```json {title="docara.json"}
{
  "smart": { "namespace": "project" }
}
```

Conserva gli altri campi del file. I nomi `ui` e `docara` sono riservati ai componenti integrati.

## 2. Generare il piano

```bash
php vendor/bin/docara scaffold smart project.notice-card --dry-run
```

Il comando elenca i file che intende creare, senza scriverli. Il campo `plan_id` contiene l’identificativo del piano:

```text
"plan_id": "3fe97af5…"
```

## 3. Applicare il piano

Passa l’identificativo completo:

```bash
php vendor/bin/docara scaffold --apply=<plan_id>
```

Il comando crea tre file:

```text
smart/project.notice-card/
  manifest.json          descrizione, parametri, funzione e accessibilità
  view/default.json      vista predefinita
  template/default.php   template che produce l’HTML
```

Il file `manifest.json` dichiara già due parametri obbligatori, `title` e `text`. Verifica il componente generato:

```bash
php vendor/bin/docara validate smart project.notice-card
```

Tutti i controlli devono restituire `PASS`.

## 4. Definire lo stile del template

Il template riceve i parametri in `$props` e genera l’HTML. Sostituisci il contenuto di `smart/project.notice-card/template/default.php` con:

```php {title="smart/project.notice-card/template/default.php"}
<?php

declare(strict_types=1);

$title = htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$text = htmlspecialchars((string) ($props['text'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo '<aside data-docara-smart="project.notice-card" class="flex flex-col gap-1/2 p-2 radius-surface border bg-surface-page m-bottom-1">'
    . '<strong>' . $title . '</strong>'
    . '<p class="m-0">' . $text . '</p>'
    . '</aside>';
```

- `htmlspecialchars` esegue l’escape del testo per impedire l’inserimento di markup attraverso i parametri. Mantieni questa chiamata.
- Le classi `flex`, `p-2`, `radius-surface`, `border` e `bg-surface-page` sono utilità di SIMAI Framework. Docara carica gli stili e adatta i colori al tema chiaro o scuro.

## 5. Inserire il componente nella pagina

Aggiungi queste righe alla fine di `content/en/index.md`:

```markdown
:::project.notice-card
{"title":"Nuova versione","text":"L’aggiornamento del servizio rende la ricerca più veloce."}
:::
```

Scrivi i parametri in JSON tra le righe `:::`.

## 6. Compilare e verificare

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Apri `http://127.0.0.1:8000/` e scorri fino in fondo alla pagina iniziale. Vedrai una scheda con un bordo, il titolo «Nuova versione» e il testo subito sotto. Arresta l’anteprima con `Ctrl+C`.

Ora prova la validazione dei parametri. Rimuovi `"text"` dalla chiamata al componente e ricompila. La compilazione si interrompe:

```text
[PORTABLE_SMART_PROPS_INVALID] Portable Smart [project.notice-card] has invalid [props.text.required]. Source [content/en/index.md:38:1].
```

Il messaggio indica il parametro e il numero di riga. Ripristina `"text"`.

## Risoluzione dei problemi

| Messaggio | Soluzione |
| --- | --- |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | Il nome del componente deve iniziare con il namespace definito in `docara.json`. Riprendi il passaggio 1 e usa `project.<nome>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | L’identificativo passato a `--apply` è incompleto. Copia l’intero valore di `plan_id`. |
| `SCAFFOLD_TARGET_EXISTS` | Il componente esiste già. Scegli un altro nome. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | Controlla il nome nella pagina. Il componente indicato non è stato trovato in `smart/`. |

Trovi gli altri codici negli [errori degli strumenti di sviluppo](/it/reference/errors/developer/) e negli [errori di stili ed estensioni](/it/reference/errors/extend/#componenti-del-progetto).

## Passi successivi

- [Componenti Smart](/it/development/smart-components/) spiega come organizzare stili e script in `assets/`, viste e preimpostazioni di un componente di progetto.
- L’[SDK per sviluppatori e agenti IA](/it/development/developer-sdk/) illustra il flusso completo, dalla creazione del piano alla verifica del risultato.
- Puoi inserire il componente in una [fascia di contenuto con uno stile proprio](/it/components/layout/surface/) dichiarando che supporta questo annidamento.
