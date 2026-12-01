---
description: Inclua um trecho de um arquivo do projeto por número de linha, região ou delimitadores. O código publicado acompanha as alterações no original.
---

# Código de um arquivo

Insira um trecho de um arquivo do projeto sem copiá-lo para o Markdown. O Docara lê o arquivo durante a compilação, de modo que o exemplo reflete o código disponível na publicação.

## Exemplo

:::example {label="Código de um arquivo"}
```markdown
:::code {src="../../../../snippets/pt-br/install.php" lines="1-8"}
:::
```
:::

## Sintaxe

```markdown
:::code {src="../../../../snippets/pt-br/install.php" lines="1-8"}
:::
```

- Deixe o bloco vazio. O Docara lê o código do arquivo `src`. O caminho é relativo ao diretório da página e deve permanecer dentro do projeto.
- O Docara deduz a linguagem e o rótulo pelo nome do arquivo. Você pode defini-los com `lang` e `title`.
- Escolha um único método para selecionar o trecho: `lines`, `region` ou o par `start_after` e `end_before`. Combinar dois métodos interrompe a compilação com `MARKDOWN_CODE_OPTIONS_CONFLICT`.
- `highlight`, `numbers`, `focus` e `layout` funcionam como em um [bloco de código comum](../code/).

## Variantes

### Linhas do arquivo

`lines` indica uma linha (`4`) ou um intervalo (`4-12`). A numeração começa em 1. Se o fim
do intervalo ultrapassar o tamanho do arquivo, o trecho termina na última linha do arquivo.

### Região do arquivo

Delimite a região no próprio arquivo com comentários na linguagem usada:
`// #region build` e `// #endregion build`. Você também pode usar `# region build`
e `<!-- #region build -->`. As linhas que delimitam a região ficam fora do trecho.

:::example {label="Região build com números de linha do arquivo"}
```markdown
:::code {src="../../../../snippets/site-builder.php" region=build dedent=true numbers highlight=3}
:::
```
:::

Com `numbers`, o bloco mostra os números de linha originais do arquivo. `highlight` conta a partir da primeira linha do trecho. `dedent=true` remove o recuo comum.

### Entre linhas delimitadoras

Se o arquivo não tiver regiões, selecione um trecho pelo texto das linhas ao redor dele. As linhas que contêm `start_after` e `end_before` ficam fora do resultado.

:::example {label="Entre linhas delimitadoras"}
```markdown
:::code {src="../../../../snippets/site-builder.php" start_after="#region read" end_before="#endregion read"}
:::
```
:::

## Estados

### Validação durante a compilação

O Docara verifica o arquivo antes de compilar. A compilação é interrompida nos seguintes casos:

- O caminho é absoluto ou sai do diretório raiz do projeto.
- O arquivo não existe, é um diretório ou é um link simbólico.
- O arquivo excede 1 MiB ou não usa UTF-8.
- O intervalo `lines` é inválido, termina antes de começar ou começa após a última linha.
- O arquivo não contém a região `region` ou os delimitadores `start_after` e `end_before`.

Consulte os códigos e as soluções na [referência de erros das páginas](/pt-br/reference/errors/content/), na seção sobre código de um arquivo.

## Acessibilidade

- O trecho mantém a aparência e os controles de um bloco de código comum, incluindo cópia, quebra de linha e indicadores de alteração.
- Por padrão, o rótulo é o nome do arquivo. Se mostrar apenas um trecho, você pode indicar isso no rótulo, por exemplo `title="install.php, instalação"`.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `src` (obrigatório) | String | — | Caminho do arquivo do projeto que contém o código. |
| `lang` | String | `text` | Linguagem para realce de sintaxe. |
| `lines` | String | — | Intervalo de linhas do arquivo, por exemplo `10-24`. |
| `title` | String | — | Rótulo acima do código. Se omitido, usa o nome do arquivo. |
| `highlight` | String | — | Linhas a realçar. Separe números e intervalos por vírgulas. |
| `numbers` | String | `false` | Mostra os números de linha. Use `true` ou o número da primeira linha. |
| `focus` | String | — | Linhas a destacar, atenuando as demais. |
| `layout` | `default`, `terminal` | `default` | `terminal` dá ao bloco a aparência de um terminal. |
| `region` | String | — | Nome da região delimitada pelos comentários `#region` e `#endregion`. |
| `start_after` | String | — | Texto da linha anterior ao início do trecho. |
| `end_before` | String | — | Texto da linha posterior ao fim do trecho. |
| `dedent` | `true`, `false` | `false` | Remove o recuo comum das linhas do trecho. |

<!-- docara:component-parameters:end -->

## Veja também

- [Código](../code/)
- [Exemplo interativo](../../blocks/example/) para reutilizar um exemplo compartilhado do projeto
- [Arquivos do projeto](/pt-br/start/project-files/)
