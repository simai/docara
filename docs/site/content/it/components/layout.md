---
description: "Schede, griglie, sezioni iniziali e altri blocchi per comporre pagine e landing page."
---

# Layout

Schede, griglie, sezioni iniziali e altri blocchi per comporre pagine e landing page.

| Componente | A cosa serve |
| --- | --- |
| [Scheda di contenuto](/it/components/layout/card/) | Breve blocco autonomo con un titolo |
| [Griglia](/it/components/layout/grid/) | Schede affiancate che sul telefono si dispongono in colonna |
| [Colonne e larghezze](/it/components/layout/columns/) | Sezioni affiancate in proporzioni definite e blocchi più stretti della colonna della pagina |
| [Fascia di sfondo](/it/components/layout/surface/) | Fascia a tutta larghezza attorno a una parte della pagina |
| [Hero](/it/components/layout/hero/) | Introduzione alla landing page con titolo, descrizione, azioni e immagine |
| [Effetti di sfondo](/it/components/layout/effects/) | Animazione dietro il testo della sezione iniziale, in alternativa all’immagine |
| [Blocchi per le landing page](/it/components/layout/landing-blocks/) | Schede dei vantaggi, presentazioni dei risultati, colonne e inviti all’azione |

## Come scegliere

Per iniziare una landing page usa un hero con titolo, descrizione, azioni e un’immagine o un effetto di sfondo. Prosegui con schede in una griglia, colonne e blocchi di presentazione. Una fascia di sfondo a tutta larghezza mette in risalto una sezione. Sul telefono i blocchi si dispongono automaticamente in una sola colonna.

## Spazio sotto un blocco

Docara lascia un piccolo spazio sotto ogni blocco e uno spazio maggiore sopra il titolo di una sezione. Il parametro `space` specifica lo spazio sotto un blocco sulla scala di SIMAI Framework da `0` a `8`. Il valore predefinito è `1`. Puoi impostarlo su qualsiasi blocco, compresi hero, griglie, colonne, fasce e avvisi.

Se imposti `space`, la distanza dal blocco o dal titolo successivo corrisponde a quel valore. Il titolo successivo non aggiunge spazio sopra di sé. Se lo ometti, si applica la spaziatura normale.

```markdown
:::hero {layout=split padding=2xl space=6}
# Documentazione a partire dai file

Il sito si genera automaticamente.
:::

## Vantaggi

::::grid {columns=3 space=6}
:::card
#### Veloce

Genera il sito con un solo comando.
:::
::::
```

Per una landing page, puoi mantenere la stessa distanza tra tutte le sezioni, ad esempio con `space=6`.
