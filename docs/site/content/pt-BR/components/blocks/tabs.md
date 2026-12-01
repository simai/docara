---
description: Apresente alternativas equivalentes em abas que podem ser selecionadas com o mouse ou o teclado.
---

# Abas

Agrupe opções equivalentes, como comandos para diferentes sistemas, métodos de instalação ou código em diferentes linguagens. O leitor pode mudar de opção sem sair da página.

## Exemplo

:::example {label="Abas"}
````markdown
:::tabs {sync=install default="Arquivo"}
### Composer

```bash
composer create-project simai/docara my-docs
```

### Arquivo

Baixe o arquivo e descompacte-o em um diretório vazio.

### Resultado

O site gerado ficará no diretório de compilação.
:::
````
:::

## Sintaxe

```markdown
:::tabs
### Rótulo da primeira aba

Conteúdo da primeira aba.

### Rótulo da segunda aba

Conteúdo da segunda aba.
:::
```

- Cada aba começa com um título `###` que se torna seu rótulo. Use uma ou duas palavras.
- Inclua pelo menos duas abas, cada uma com conteúdo em Markdown, como texto, listas, links ou código.

O bloco usa as abas Smart do SIMAI Framework (`sf-tabs`, variante sublinhada). Os títulos viram abas e o conteúdo de cada título aparece em seu painel.

## Aba aberta inicialmente

A primeira aba abre por padrão. Para abrir outra, use `default` com o rótulo ou o nome correspondente (rótulo em minúsculas com espaços e sinais substituídos por hífens):

```markdown
:::tabs {default=linux}
### macOS

brew install docara

### Linux

apt install docara
:::
```

Se o nome não corresponder a nenhuma aba, a compilação para com
`MARKDOWN_TABS_DEFAULT_NOT_FOUND` e mostra os nomes disponíveis.

## Abas vinculadas

`sync` atribui um nome ao grupo. Blocos com o mesmo nome mudam de aba juntos e lembram a seleção entre páginas. Se o leitor escolher Linux no início do guia, por exemplo, continuará vendo Linux ao avançar.

```markdown
:::tabs {sync=os}
### macOS

brew install docara

### Linux

apt install docara
:::
```

- Use letras latinas minúsculas, números e hífens, até 32 caracteres.
- O vínculo usa o nome de cada aba, independentemente da posição. Os grupos podem ter opções diferentes. Apenas as opções em comum são sincronizadas.
- A seleção fica salva no navegador (`localStorage`). Se não houver uma seleção anterior, abre-se a aba indicada na marcação.

## Variantes

O estilo padrão é sublinhado (`variant=underline`). `variant=pills` usa um seletor arredondado do SIMAI Framework, útil para alternar entre demonstrações na página inicial ou em uma landing page.

Uma aba pode conter um exemplo, código, uma ilustração ou um aviso. Abra o bloco de abas com quatro sinais de dois-pontos (`::::tabs`) e feche-o com `::::`. Assim, o fechamento `:::` do bloco interno não fecha o externo. Os exemplos em uma aba oculta carregam quando ela é aberta.

::::tabs {variant=pills}
### Botão

:::example {label=Botão}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">Salvar</span></button>
```
:::

### Texto

:::example {label=Texto}
```markdown
**Pronto.** O site foi compilado e verificado.
```
:::
::::

Código-fonte deste bloco:

~~~markdown
::::tabs {variant=pills}
### Botão

:::example {label=Botão}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">Salvar</span></button>
```
:::

### Texto

:::example {label=Texto}
```markdown
**Pronto.** O site foi compilado e verificado.
```
:::
::::
~~~

## Estados

### Aba selecionada

Ao carregar a página, abre-se a primeira aba ou a indicada por `default`. Grupos vinculados recuperam a seleção salva. O conteúdo já aparece antes que os scripts carreguem. Coloque as informações principais na primeira aba.

## Acessibilidade

- O grupo é uma lista de abas (`tablist`). Tab leva o foco à aba selecionada, as setas esquerda e direita mudam de aba, e Home e End selecionam a primeira e a última.
- Cada aba está associada ao seu painel. O leitor de tela anuncia a aba selecionada.
- Se os scripts estiverem desativados, os painéis aparecem em sequência, cada um com seu rótulo.
- Evite dividir etapas de um procedimento entre abas, pois apenas uma ficaria visível por vez. Para sequências, use o bloco de [passos](../steps/).

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `sync` | String | — | Nome do grupo. Blocos com o mesmo nome mudam de aba juntos e lembram a escolha entre páginas. |
| `default` | String | — | Aba que abre ao carregar. Informe o rótulo ou o nome em minúsculas, substituindo sinais por hífens. |
| `variant` | `underline`, `pills` | `underline` | Aparência das abas. Podem ser sublinhadas ou usar um seletor arredondado. |

<!-- docara:component-parameters:end -->

## Veja também

- [Passos](../steps/) para procedimentos que seguem uma ordem
- [Código](../../code-and-data/code/) para inserir blocos de código nas abas
- [Exemplo interativo](../example/) para mostrar o resultado ao lado do código
