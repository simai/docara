---
description: "Modelli di pagina in docara.authoring.json: sezioni e ordine per pagine dello stesso tipo, convalida, creazione di una pagina e sezioni generate."
---

# Modelli delle pagine

Un modello assegna una struttura comune alle pagine dello stesso tipo. Stabilisce quali sezioni `##` includere, in quale ordine e quali sono obbligatorie. Il lettore trova le informazioni nello stesso punto in ogni pagina di riferimento e gli autori, compresi gli assistenti IA, seguono le stesse regole.

Il [profilo](/it/authoring/page-profiles/) identifica la tipologia di pagina, ad esempio un riferimento, e controlla caratteristiche generali come la presenza di un elenco o una tabella. Il modello indica i nomi esatti delle sezioni. Può includere un profilo, che si applicherà alle pagine associate al modello.

I modelli sono facoltativi. I controlli aggiuntivi iniziano solo quando assegni un modello a una pagina.

## Esempio

Un modello per le pagine dei componenti e una regola che lo assegna alle pagine della cartella `components/`:

```json
{
  "schema": "docara.authoring.v1",
  "templates": {
    "component": {
      "description": "Pagina di riferimento di un componente.",
      "profile": "reference",
      "sections": [
        {"id": "example", "heading": "Esempio", "required": true, "example": true},
        {"id": "markup", "heading": "Markup", "required": true,
         "hint": "Markup minimo valido ed elementi obbligatori."},
        {"id": "variants", "heading": "Varianti", "example_per_subsection": true},
        {"id": "accessibility", "heading": "Accessibilità", "required": true},
        {"id": "classes", "heading": "Classi", "required": true, "generated": true},
        {"id": "see-also", "heading": "Vedi anche"}
      ]
    }
  },
  "rules": [
    {"match": "components/**", "template": "component"}
  ]
}
```

Una pagina che usa questo modello inizia con un titolo `#` e una breve introduzione. Seguono `## Esempio`, `## Markup` e le altre sezioni nell'ordine indicato. «Varianti» e «Vedi anche» sono facoltative; le altre sezioni sono obbligatorie.

## Campi del modello

| Campo | Funzione |
| --- | --- |
| `templates` | Modelli del progetto. La chiave è un ID composto da lettere latine minuscole, cifre, `_` e `-`. |
| `description` | Scopo del modello. Aiuta l'assistente IA a scegliere quello adatto. |
| `profile` | Profilo delle pagine del modello. Un profilo esplicito nel front matter o in una regola `profile` ha la precedenza. |
| `other_sections` | `true` ammette sezioni `##` estranee al modello. Il valore predefinito `false` segnala ogni sezione in più. |
| `sections` | Sezioni nell'ordine previsto. |
| `sections[].id` | ID stabile della sezione usato da `template_omit`. |
| `sections[].heading` | Titolo `##`: una stringa per tutte le lingue o un oggetto per lingua, ad esempio `{"it": "Esempio", "en": "Example"}`. |
| `sections[].required` | Con `true`, la sezione è obbligatoria. |
| `sections[].example` | Con `true`, la sezione deve contenere un esempio interattivo `:::example`. |
| `sections[].example_per_subsection` | Con `true`, ogni sottosezione `###` deve contenere un esempio interattivo, ad esempio uno per variante o stato. |
| `sections[].generated` | Con `true`, la sezione viene scritta da un programma del progetto. Consulta [Sezioni generate](#sezioni-generate). |
| `sections[].hint` | Indicazioni per scrivere la sezione. Vengono incluse come commento nella nuova pagina. |

## Come viene assegnato il modello

Docara applica la prima corrispondenza:

1. Campo `template` nel front matter della pagina.
2. Regola in `rules` con campo `template` e percorso corrispondente alla pagina.

Se più regole assegnano modelli diversi alla stessa pagina, la verifica si interrompe con `AUTHORING_RULE_CONFLICT`. Una regola può indicare sia `profile` sia `template`.

```markdown
---
template: component
---

# Pulsante
```

Se ometti intenzionalmente una sezione, ad esempio perché un componente non ha classi proprie, indica il suo ID in `template_omit`:

```markdown
---
template_omit: [classes]
---
```

## Controlli di docara validate page

`docara validate page` confronta le sezioni `##` con il modello e assegna un codice a ogni differenza. Ignora i titoli nei blocchi di codice e ammette un'ancora `{#id}` alla fine del titolo.

| Codice | Problema |
| --- | --- |
| `PAGE_TEMPLATE_SECTION_MISSING` | Manca una sezione obbligatoria. |
| `PAGE_TEMPLATE_SECTION_UNKNOWN` | La sezione non compare nel modello e `other_sections` non è attivo. |
| `PAGE_TEMPLATE_SECTION_ORDER` | Le sezioni sono nell'ordine sbagliato. |
| `PAGE_TEMPLATE_EXAMPLE_MISSING` | Una sezione con `example` è priva di esempio interattivo. |
| `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | In una sezione con `example_per_subsection` manca un esempio interattivo sotto un titolo `###`. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | Una sezione generata contiene testo esterno all'area generata. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | Il modello non definisce titoli per la lingua della pagina. È un avviso: le pagine di tale lingua vengono escluse dal controllo. |

Queste segnalazioni, come quelle del profilo, lasciano proseguire la build. `docara qa report` le raccoglie nella voce `QUALITY_TEMPLATE_MISMATCH`, che riduce il punteggio di completezza della pagina.

```bash
php vendor/bin/docara validate page /it/components/inline/button/ --json
```

## Creare una pagina da un modello

`docara scaffold page --template` crea una pagina con tutte le sezioni previste nell'ordine del modello:

```bash
php vendor/bin/docara scaffold page components/inline/badge --template=component --title="Badge"
```

La pagina generata include:

- `template`, il profilo del modello e `draft: true` nel front matter;
- testo segnaposto nell'introduzione e in ogni sezione;
- le istruzioni di `hint` come commento HTML invisibile sul sito;
- un'area generata vuota in ogni sezione generata;
- un promemoria per aggiungere gli esempi interattivi richiesti.

Sostituisci i segnaposto, completa gli esempi e rimuovi `draft: true`. `docara qa report` rileva i segnaposto rimasti. Per creare una pagina scegli un modello oppure una [sorgente della documentazione](/it/authoring/documentation-tracking/). Le due modalità si escludono.

## Sezioni generate

Un programma del progetto scrive la sezione generata, ad esempio una tabella delle classi ricavata dai CSS o un riferimento API ottenuto dal manifest. Per aggiornarla, modifica il codice sorgente o il generatore che la produce.

Il programma scrive la sezione tra due marcatori, ciascuno su una riga distinta:

```markdown
## Classi

<!-- docara:generated -->
| Classe | CSS |
| --- | --- |
| `sf-button` | `display: inline-flex` |
<!-- /docara:generated -->
```

Puoi includere il titolo tra i marcatori se il programma genera l'intera sezione. I marcatori funzionano su qualsiasi pagina, anche fuori da un modello. Le aree generate sono escluse dal controllo di aggiornamento delle traduzioni: il programma le rigenera per ciascuna lingua. Un marcatore senza il proprio corrispondente interrompe la verifica con `PAGE_TEMPLATE_GENERATED_REGION_INVALID`.

## Errori del file

| Codice | Causa e rimedio |
| --- | --- |
| `AUTHORING_TEMPLATE_UNKNOWN` | Una regola, il front matter o `--template` indica un modello assente da `templates`. Correggi l'ID o aggiungi il modello. |
| `AUTHORING_TEMPLATE_INVALID` | Due sezioni condividono ID o titolo, oppure una sezione generata richiede un esempio interattivo. Assegna titoli e ID distinti. Gli esempi di una sezione generata vengono scritti dal programma. |
| `AUTHORING_RULE_INVALID` | La regola non contiene né `profile` né `template`. Aggiungi uno dei campi o elimina la regola. |
| `AUTHORING_TEMPLATE_OMIT_INVALID` | Un ID in `template_omit` non esiste nel modello della pagina. Usa gli ID delle sezioni del modello. |

## Vedi anche

- [Profili delle pagine](/it/authoring/page-profiles/) — tipi di pagina e `docara.authoring.json`
- [Metadati della pagina](/it/authoring/markdown/#metadati-della-pagina) — chiavi `template` e `template_omit`
- [Qualità della documentazione](/it/authoring/documentation-quality/) — punteggio da 0 a 100
