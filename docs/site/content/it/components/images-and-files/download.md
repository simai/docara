---
description: "Mostra nome, formato, dimensione e somma di controllo di un file prima che il lettore lo scarichi."
---

# Download

Questo blocco presenta un file da scaricare con un’azione riconoscibile e indica in anticipo nome, formato, dimensione e, se serve, somma di controllo.

## Esempio

:::example {label="Download"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 kB"}
[Scarica il simbolo di Docara](../../../assets/docara-mark.svg)
:::
```
:::

## Sintassi

```markdown
:::download {title="archive.zip" format="ZIP" file_size="4,8 MB"}
[Scarica l’archivio](../../../files/archive.zip)
:::
```

- Inserisci esattamente un link Markdown al file. In sua assenza la build si interrompe.
- Il testo del link diventa l’etichetta del pulsante. Indica sia l’azione sia il file.
- Tutti i parametri sono facoltativi. Senza parametri rimane solo il pulsante di download.

## Varianti

### Dettagli del file

`title`, `format`, `file_size` e `checksum` compaiono accanto al pulsante. Includi solo valori verificati.

:::example {label="Con somma di controllo"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 kB" checksum="SHA-256: 061e…fa90"}
[Scarica e verifica](../../../assets/docara-mark.svg)
:::
```
:::

### Azione

`action=download` propone di salvare il file. `action=open` lo apre nel browser, per esempio per visualizzare un PDF o un’immagine.

:::example {label="Apri nel browser"}
```markdown
:::download {title="docara-mark.svg" format="SVG" action=open}
[Apri il simbolo di Docara](../../../assets/docara-mark.svg)
:::
```
:::

## Accessibilità

- Il pulsante è un link: si raggiunge con Tab e si attiva con Invio.
- Il testo del link è anche il nome accessibile. «Scarica l’archivio della documentazione» è più informativo di «Scarica».
- Formato e dimensione appaiono come testo accanto al pulsante, così il lettore sa cosa sta per scaricare.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Significato |
| --- | --- | --- | --- |
| `title` | stringa | — | Nome del file mostrato al lettore. Il vecchio nome `name` genera un avviso. |
| `format` | stringa | — | Formato del file, ad esempio `PDF` o `ZIP`. |
| `file_size` | stringa | — | Dimensione del file, ad esempio `2 MB`. Il vecchio nome `size` genera un avviso. |
| `checksum` | stringa | — | Somma di controllo per verificare il file. |
| `action` | `download`, `open` | `download` | `download` scarica il file, `open` lo apre nel browser. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Link in forma di pulsante](../../inline/button/) per un collegamento senza dettagli sul file
- [Figura](../figure/)
- [Link e immagini](/it/authoring/markdown/#link-e-immagini)
