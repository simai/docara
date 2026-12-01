---
description: "Defina opções comuns a uma seção em section.json e substitua uma delas em uma página específica."
---

# Configurações comuns da seção e exceção para uma página

A seção “Referência da API” usa uma coluna estreita, sem sumário. Uma de suas páginas contém uma tabela larga e precisa de mais espaço. A página altera apenas a largura e herda as demais opções da seção.

::::example {src="/pt-br/demonstrator-results/inheritance/page/" label="Resultado"}
### section.json da seção

:::code {src="../demonstrator-results/inheritance/section.json" lang=json highlight="4-10"}
:::

### page.json da página

:::code {src="../demonstrator-results/inheritance/page.page.json" lang=json highlight="5-7"}
:::

### Markdown da página

:::code {src="../demonstrator-results/inheritance/page.md" lang=markdown}
:::
::::

## Como funciona

1. `section.json` fica no diretório da seção. As opções se aplicam às páginas nesse diretório e em todos os seus subdiretórios.
2. A seção define uma coluna estreita (`container.max: 4`) e desativa o sumário e os links de navegação “Anterior” e “Próxima”.
3. O arquivo `page.json` com o nome da página muda apenas a largura. O sumário e os links continuam desativados, porque a página preservou esses valores herdados.

A ordem é `docara.json` do site, depois os `section.json` das seções, da mais externa à mais interna, e por último `page.json` da página. Cada arquivo sobrescreve apenas os campos que define.

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `layout.container.max` | Largura da coluna de texto, de 1 a 8 |
| `reading.toc` | Sumário da página |
| `reading.previous_next` | Links para páginas vizinhas no fim da página |
| `reading.breadcrumbs` | Trilha de localização acima do título |

## Veja também

- [Configurações em três níveis](../composition-inheritance/)
- [Site, seção e página](/pt-br/settings/levels-and-inheritance/)
