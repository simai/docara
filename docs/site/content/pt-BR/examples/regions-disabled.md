---
description: "Remova o menu e o sumário de um documento longo para que o texto ocupe toda a largura."
---

# Página sem colunas laterais

Em documentos longos, como termos, políticas e contratos, as colunas laterais podem atrapalhar a leitura. Desative o menu e o sumário para o texto ocupar toda a largura.

::::example {src="/pt-br/demonstrator-results/regions-disabled/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/regions-disabled.page.json" lang=json highlight="6-9"}
:::

### Markdown da página

:::code {src="../demonstrator-results/regions-disabled.md" lang=markdown}
:::
::::

## Como funciona

1. `"enabled": false` desativa a região. O Docara libera o espaço correspondente.
2. `container.max` define a largura da coluna de texto na escala de 1 a 8 do SIMAI Framework. O exemplo usa 7 para uma coluna larga.
3. O cabeçalho continua visível, com nome, busca e configurações.

## O que você pode alterar

| Parâmetro | O que muda |
| --- | --- |
| `sidebar.enabled` | Menu à esquerda |
| `outline.enabled` | Sumário à direita |
| `container.max` | Largura da coluna de texto, de 1 (estreita) a 8 (tela inteira) |

## Veja também

- [Cabeçalho, menu e sumário](../regions-composed/)
- [Configurações comuns da seção e exceção para uma página](../inheritance/)
- [Regiões do layout](/pt-br/settings/layout-and-regions/)
