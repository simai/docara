---
description: "Mostra loghi di prodotti, partner o partecipanti come testo, link e immagini in una sola griglia."
---

# Loghi e partecipanti

Il blocco presenta una fila compatta di prodotti, partner o partecipanti. Ogni voce può essere un testo, un link o un’immagine.

## Esempio

:::example {label="Loghi"}
```markdown
:::logos
- [![SIMAI](../../../assets/simai.svg)](https://simai.io/)
- ![Docara](../../../assets/docara-mark.svg)
- SIMAI Effects
:::
```
:::

## Sintassi

```markdown
:::logos
- Primo partecipante
- [Secondo partecipante](https://example.com/)
- ![Terzo partecipante](../../../assets/logo.svg)
:::
```

- Inserisci un solo elenco puntato, senza sottoelenchi o testo aggiuntivo.
- Usa da due a dodici voci. Ogni voce è un breve paragrafo che contiene un testo, un link o un’immagine.
- Per gli errori del blocco consulta [Blocchi per le landing page](/it/reference/errors/content/#blocchi-delle-pagine-di-destinazione) nel riferimento degli errori.

## Varianti

### Tono

`tone=muted` attenua i loghi per dare precedenza al contenuto principale. Le etichette rimangono visibili.

:::example {label="Loghi attenuati"}
```markdown
:::logos {tone=muted}
- [SIMAI](https://simai.io/)
- [GitHub](https://github.com/)
- [Documentazione](../../)
:::
```
:::

### Colonne

Il numero delle colonne si adatta automaticamente: due sul telefono, tre sul tablet e sei sugli schermi ampi.

## Accessibilità

- I loghi formano un elenco. I lettori di schermo ne annunciano il numero di voci.
- Fornisci come testo alternativo il nome del prodotto o del partecipante, ad esempio `![SIMAI](…)`. Un logo senza descrizione non identifica il partecipante per chi usa un lettore di schermo.
- Inserisci un solo logo per voce. Per descrizioni più lunghe usa testo separato.

## Parametri

<!-- docara:component-parameters:start -->

| Parametro | Valori | Predefinito | Significato |
| --- | --- | --- | --- |
| `tone` | `default`, `muted` | `default` | `muted` attenua i loghi per dare risalto al contenuto principale. |

<!-- docara:component-parameters:end -->

## Vedi anche

- [Blocchi per le landing page](../../layout/landing-blocks/)
- [Hero](../../layout/hero/)
- [Figura](../figure/)
