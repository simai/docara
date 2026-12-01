---
description: Blocos de código no Docara com linguagem e nome de arquivo, realce de sintaxe, números de linha, alterações, foco, terminal, cópia e quebra de linhas.
---

# Código

O Docara trata como código o conteúdo entre três crases, seja HTML, PHP, JSON, um comando, uma configuração ou texto simples. O bloco preserva espaços e quebras de linha, realça a sintaxe e permite copiar o conteúdo sem executá-lo.

## Exemplo

:::example {label="Bloco de código"}
````markdown
```php {title="config/app.php"}
return [
    'name' => 'Docara',
];
```
````
:::

## Sintaxe

~~~markdown
```php {title="install.php" highlight=2 numbers}
<?php
echo 'Pronto';
```
~~~

- Indique a linguagem logo após as crases de abertura para selecionar o realce e exibir a linguagem no cabeçalho. Se a omitir, o rótulo será `Code`.
- Escreva os parâmetros entre chaves após a linguagem, em qualquer ordem. Um parâmetro sem valor, como `numbers`, ativa a opção.
- A numeração começa em 1. Um número maior que a quantidade de linhas ou um intervalo invertido interrompe a compilação com `MARKDOWN_CODE_RANGE_INVALID`.

A sintaxe se parece com a de outras ferramentas. Como no MkDocs Material, os parâmetros vêm depois da linguagem, mas ficam entre chaves. Como no VitePress, comentários `[!code ++]` marcam alterações e a forma abreviada `` ```js{1,4-6} `` realça linhas.

O bloco usa o realce de código do SIMAI Framework (`sf-highlight`).

## Variantes

### Realce e números de linha

`highlight` realça linhas e `numbers` as numera. Você pode começar a contagem em qualquer
número, por exemplo, o da linha original no arquivo: `numbers=42`.

:::example {label="Linhas numeradas e realçadas"}
````markdown
```php {highlight="2-3" numbers}
$site = new Site('docs');
$site->theme('light');
$site->build();
echo 'Pronto';
```
````
:::

### Alterações no código

Para mostrar linhas adicionadas e removidas, coloque uma marca de comentário válida na linguagem no fim da linha: `// [!code ++]`,
`# [!code --]` ou `<!-- [!code ++] -->`. O Docara remove a marca do
código exibido.

| Marca | Significado |
| --- | --- |
| `[!code ++]` | Linha adicionada |
| `[!code --]` | Linha removida |
| `[!code focus]` | Linha em foco |
| `[!code highlight]` | Linha realçada |

:::example {label="Uma linha adicionada e outra removida"}
````markdown
```js
const site = createSite();
site.build(); // [!code --]
await site.build(); // [!code ++]
```
````
:::

Para exibir a própria marca como texto, escreva dois pontos de exclamação:
`[!!code ++]` aparece como `[!code ++]`. Nos blocos `markdown`, as marcas são
preservadas para mostrar o exemplo de marcação literalmente.

### Foco

`focus` destaca as linhas indicadas e atenua as demais. Ao passar
o ponteiro sobre o bloco ou focá-lo com o teclado, todas as linhas voltam à intensidade normal.

:::example {label="Uma linha em foco"}
````markdown
```js {focus=2}
const site = createSite();
site.theme('dark');
site.build();
```
````
:::

### Terminal

`layout=terminal` dá ao bloco a aparência de um terminal. Uma linha iniciada por
`$ ` representa um comando. O sinal `$` aparece separado e não é copiado. As demais linhas representam a saída.

:::example {label="Comandos e saída do terminal"}
````markdown
```bash {layout=terminal}
$ composer require simai/docara
Using version ^3.9 for simai/docara
$ php vendor/bin/docara build
Built 12 page(s) into build_local.
```
````
:::

## Estados

### Quebra de linhas longas

Por padrão, linhas longas permitem rolagem dentro do bloco sem alargar a página. O botão de quebra de linha altera apenas a exibição. O texto, o recuo e o conteúdo copiado permanecem iguais. O navegador lembra a escolha para todos os blocos de código da página.

Para desativar o botão no site, na seção ou na página, use `code.wrap`:

```json
{
  "code": {
    "wrap": false
  }
}
```

### Copiar código

O botão “Copiar” copia apenas o código necessário:

- Omite os números de linha, os sinais “+” e “−” e as marcas `[!code …]`.
- Omite linhas removidas para copiar o código resultante da alteração.
- No terminal, copia apenas os comandos, sem o sinal `$` nem a saída.

## Acessibilidade

- Use Tab para focar os botões de cópia e de quebra de linha. O foco do teclado fica visível.
- Linhas adicionadas mostram um “+” e um fundo verde. As removidas mostram um “−” e um fundo vermelho. O leitor de tela anuncia “adicionado” ou “removido” antes da linha. Você pode alterar esses textos em `lang.json` com as chaves `code.added` e `code.removed`.
- Evite incluir senhas, tokens ou outros segredos nos exemplos. Se o leitor precisar executar o código, explique separadamente o ambiente e o resultado esperado.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `title` | String | — | Rótulo acima do código, por exemplo, o nome do arquivo. Se omitido, mostra a linguagem. |
| `highlight` | String | — | Linhas a realçar. Use números e intervalos separados por vírgulas, por exemplo `1,4-6`. |
| `numbers` | String | `false` | Mostra os números de linha. Use `true` ou o número da primeira linha. |
| `focus` | String | — | Linhas em foco. As demais ficam atenuadas. Use a mesma sintaxe de `highlight`. |
| `layout` | `default`, `terminal` | `default` | `terminal` mostra um terminal com o indicador `$` antes dos comandos. |

<!-- docara:component-parameters:end -->

## Veja também

- [Código de um arquivo](../code-from-file/) para inserir trechos de arquivos com os mesmos parâmetros
- [Código em Markdown](/pt-br/authoring/markdown/#código)
- [Exemplo interativo](../../blocks/example/)
