---
description: "Escreva páginas do Docara em Markdown com metadados, títulos, destaques, listas, citações, links, imagens, tabelas, código e notas de rodapé."
tags: [markdown, marcação, front-matter, tabela, links, notas-de-rodapé]
---

# Markdown

Uma página do Docara é um arquivo Markdown comum. Comece com um único H1 e use H2 a H6, parágrafos, listas, links, imagens, citações, código, tabelas e notas de rodapé. Recorra a um componente quando precisar de recursos além do Markdown.

```markdown
# Instalação

Explique brevemente o que o leitor terá ao concluir esta página.

## Passos

1. Instale o pacote.
2. Inicialize o site.

| Comando | Resultado |
| --- | --- |
| `docara build production` | Diretório estático de produção |
```

## Metadados da página

Antes do H1, você pode inserir um bloco de metadados (front matter) entre linhas com `---`:

```markdown
---
title: Instalação
description: Prepare seu primeiro site Docara.
tags: [start, install]
draft: false
translation_key: guide.install
---

# Instalação
```

O bloco aceita apenas as chaves abaixo. Qualquer outra interrompe a compilação com [`FRONT_MATTER_KEY_UNKNOWN`](/pt-br/reference/errors/content/#cabeçalho-da-página-front-matter):

- `title` e `description` definem o título e a descrição da página;
- `tags` contém uma lista em uma única linha, por exemplo `tags: [implantação, publicação]`. [busca](/pt-br/settings/search/#sinônimos-por-meio-de-tags) encontra a página pelas tags;
- `draft` aceita `true` ou `false`. Um rascunho é excluído da publicação e não pode ser compilado como `--page` público;
- `noindex` aceita `true` ou `false`. `true` publica a página, acrescenta `<meta name="robots" content="noindex">` e a remove de `sitemap.xml` e `llms.txt` (consulte [endereço do site](/pt-br/settings/site-address/)). A busca interna tem uma configuração separada: `"search": {"indexed": false}` em `<route>.page.json`;
- `translation_key` é a chave estável que vincula as traduções de uma página;
- `profile` define um [perfil de verificação](/pt-br/authoring/page-profiles/) integrado: `landing`, `article`, `tutorial`, `how_to`, `reference` ou `explanation`;
- `template` define o [modelo de página](/pt-br/authoring/page-templates/) de `docara.authoring.json` que especifica as seções e sua ordem;
- `template_omit` lista em uma única linha as seções do modelo omitidas de propósito nesta página, por exemplo `template_omit: [classes]`;
- `composition_recipe` é o caminho do descritor JSON de uma Composition Recipe, relativo ao projeto. Veja a página [Composition Recipe: cabeçalho ampliado](/pt-br/demonstrator-recipes/expanded/);
- `sources` são os arquivos de código que a página descreve, como uma lista em uma linha, por exemplo `sources: [ui-source:src/smart/settings/index.js]`; usado pela fonte `page_sources`, veja [Atualidade da documentação](/pt-br/authoring/documentation-tracking/#arquivos-que-a-página-descreve).

Os metadados não aceitam layout, HTML nem campos arbitrários. Em caso de erro no bloco, a mensagem informa o arquivo-fonte, a linha e a coluna. Defina as demais opções da página no arquivo `<page>.page.json` ao lado dela. Consulte [Site, seção e página](/pt-br/settings/levels-and-inheritance/).

## Títulos e texto

Os títulos dividem o artigo em seções, e o Markdown permite destacar palavras importantes sem escrever HTML.

:::example {label="Títulos e ênfase"}
```markdown
## Configuração do projeto

Primeiro, indique os **parâmetros obrigatórios**. Em seguida, acrescente *explicações
úteis*. Você pode marcar temporariamente uma recomendação antiga como
~~desatualizada~~ e um trecho que o leitor precisa localizar como
==destacado==.
```
:::

| Registro | Finalidade |
| --- | --- |
| `#` | Nome da página, usado uma vez |
| `##` | Seção principal |
| `###` | Subseção dentro da seção principal |
| `####`–`######` | Detalhamento adicional pouco frequente |

Mantenha os níveis de título em sequência. O tema determina o tamanho da fonte e o nível indica a posição do título na estrutura do documento.

```markdown
**texto importante**
*ênfase*
~~redação desatualizada~~
==o que o leitor procura==
`nome_do_parâmetro`
```

Use negrito para o resultado principal, itálico para uma ênfase breve, tachado para indicar que uma expressão ficou obsoleta e código em linha para comandos, arquivos e valores. Pares de sinais de igual destacam uma palavra como um marca-texto. Use-os para chamar a atenção do leitor, por exemplo, para uma ocorrência em um exemplo. Prefira a sintaxe Markdown ao HTML arbitrário.

Em uma linha com vários trechos curtos, como a legenda sob o título de uma seção, separe os trechos com um ponto `•` entre espaços. O ponto se torna um separador centralizado, um pouco menor e mais claro que o texto, ignorado pelos leitores de tela.

:::example {label="Separador em linha"}
```markdown
`appearance` • padrão `default` • [referência](#títulos-e-texto)
```
:::

O ponto sem espaços em ambos os lados ou dentro de um trecho de código continua sendo um caractere comum.

Os títulos recebem âncoras geradas de forma determinística para que você possa criar links para eles. [Navegação de leitura](/pt-br/settings/reading/#como-as-âncoras-são-geradas) explica como a âncora é formada. Renomear um título altera o endereço do fragmento. Execute `verify-static` após a edição.

## Listas e citações

Listas apresentam itens ou ações em sequência. Citações distinguem as palavras de uma fonte externa das do autor da página.

:::example {label="Lista e citação"}
```markdown
1. Confira a configuração.
2. Compile a documentação.
3. Abra a página gerada.

> Uma boa documentação ajuda a concluir a tarefa.
```
:::

Use uma lista com marcadores quando a ordem for indiferente:

- breve descrição da finalidade;
- parâmetros aceitos;
- limites relevantes.

Para indicar uma sequência, use uma lista numerada:

1. Prepare o Markdown.
2. Execute a compilação.
3. Confira os links e a aparência.

Use itens aninhados para detalhar um ponto e mantenha poucos níveis para facilitar a leitura.

Você pode indicar a fonte da citação:

> Primeiro identifique a tarefa do leitor. Depois explique como o sistema funciona. {author="Autor do material" source="Título da fonte" href="https://example.com/source"}

```markdown
> Primeiro identifique a tarefa do leitor e depois explique como o sistema funciona.
{author="Autor do material" source="Título da fonte" href="https://example.com/source"}
```

`author` identifica o autor, `source` nomeia a publicação e `href` acrescenta um link seguro. Se desconhecer os dados da fonte, use uma citação sem assinatura em vez de inventar uma referência.

## Listas de tarefas e definições

A lista de tarefas mostra o que já foi feito. A lista de definições apresenta os termos da página e destaca visualmente cada definição.

:::example {label="Lista de tarefas e definições"}
```markdown
- [x] Descrever a tarefa do leitor
- [ ] Testar o exemplo no navegador

Recipe
: Plano de compilação de uma página, elaborado pelo Docara.

Composition Document
: Página final com suas regiões, seções e blocos.
```
:::

Um item com `[x]` aparece marcado e um item com `[ ]` aparece desmarcado. As caixas são estáticas na página compilada e mostram o estado registrado pelo autor. Use esse formato para instruções antes de uma publicação ou para um plano de trabalho. Edite a página para marcar os itens.

Escreva o termo em uma linha separada. Inicie a linha seguinte com dois-pontos e um espaço. É possível listar vários termos em sequência e associar mais de uma definição ao mesmo termo.

Se o termo for um link, o resultado será uma lista de links: o nome aparece como link em uma linha, com a descrição em um tom mais discreto abaixo. O sumário de [Primeiros passos](/pt-br/start/) usa esse formato.

```markdown
[Início rápido](/pt-br/start/quick-start/)
: Quatro passos de um diretório vazio até um site acessível por HTTP.
```

## Links e imagens

Os links orientam o leitor até a próxima etapa. As imagens complementam o texto com uma explicação visual e uma descrição acessível.

:::example {label="Link e imagem"}
```markdown
[Abrir o catálogo de componentes](/pt-br/components/)

![Símbolo do Docara](../../assets/docara-mark.svg)
```
:::

Use um texto de link que indique o destino:

- [ler o início rápido](/pt-br/start/quick-start/);
- [abrir a página de links de entrada](/pt-br/components/blocks/backlinks/);
- [ver o repositório do Docara](https://github.com/simai/docara).

Evite expressões genéricas como “clique aqui”. Use caminhos relativos à raiz do site para as páginas e caminhos relativos aos arquivos do projeto para as imagens. O gerador acrescenta `base_url` onde for apropriado. Protocolos inseguros são rejeitados.

![Símbolo do Docara em um quadro 16:9](../../assets/docara-icon.svg){ratio=16/9 fit=contain}

| Parâmetro | Valores | Finalidade |
| --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | Formato da área da imagem |
| `fit` | `cover`, `contain` | Recortar para preencher ou mostrar a imagem inteira |

```markdown
![Página com ilustração](../../assets/markdown-scene.webp){ratio=16/9 fit=contain}
```

O texto alternativo deve explicar a função da imagem. Imagens decorativas não substituem títulos ou instruções. Use o componente [Ilustração](/pt-br/components/images-and-files/figure/) para incluir uma imagem com legenda e proporções definidas.

## Tabelas

Uma tabela permite comparar vários itens pelos mesmos critérios. Em telas estreitas, a rolagem fica restrita à área da tabela.

:::example {label="Tabela"}
```markdown
| Arquivo | Função |
| --- | --- |
| `docara.json` | Configurações do site |
| `section.json` | Configurações da seção |
| `.page.json` | Configurações da página |
```
:::

Use tabelas para parâmetros, compatibilidade e comparações breves. Se as células precisarem de parágrafos longos ou listas aninhadas, divida o conteúdo em seções.

| Recurso | Compilação completa | Compilação única | Resultado |
| --- | --- | --- | --- |
| Markdown | Todas as páginas selecionadas | Uma rota selecionada | HTML |
| Verificação de links | Site inteiro | Contexto completo salvo | 0 broken |
| Navegação | Procedimento geral | A mesma ordem | Navegação consistente |

A primeira linha define os títulos das colunas e a segunda contém os separadores. Essa sintaxe cria uma tabela Markdown simples. Visualizações interativas complexas exigem um recurso específico.

## Código

Um bloco delimitado por três acentos graves gera `<pre><code>` estático e legível. A versão fixada do SIMAI Framework acrescenta um cabeçalho com o idioma, um botão acessível para copiar, realce de sintaxe e rolagem para linhas longas. O botão copia apenas o código. Se o dicionário do idioma estiver indisponível, o código continua visível como texto seguro. Depois do idioma, use chaves para indicar nome de arquivo, números e destaque de linhas, foco ou aparência de terminal: `` ```php {title="app.php" highlight="2-3" numbers} ``. Consulte [Código](/pt-br/components/code-and-data/code/) e [Código de um arquivo](/pt-br/components/code-and-data/code-from-file/) para ver todos os parâmetros e aprender a inserir um trecho de arquivo do projeto.

Em um bloco de código comum, as diretivas aparecem como texto e podem ser exibidas com segurança. Use esse recurso para mostrar como chamar um componente:

````markdown
```markdown
:::ui.<component>
{"<prop>":"<value>"}
:::
```
````

## Notas de rodapé e fontes

Uma nota de rodapé inclui uma explicação verificável ou uma fonte sem interromper a leitura. O leitor pode seguir o link até a nota e retornar ao trecho correspondente.

:::example {label="Nota de rodapé"}
```markdown
O Docara compila a documentação a partir de Markdown.[^source]

[^source]: Guia do projeto, versão atual e endereço de publicação.
```
:::

Use uma identificação curta e estável entre `[^` e `]`, como `source`, `api` ou um número. Cada identificação liga uma referência no texto a uma definição abaixo.

| Parte | Finalidade |
| --- | --- |
| `[^source]` | Link no texto principal |
| `[^source]: ...` | Texto da nota ou descrição da fonte |
| Endereço de publicação | Permite que o leitor confira uma afirmação |

Escreva o texto principal de modo que ele possa ser entendido por si só. Quando a afirmação depender de uma fonte externa, informe o autor, o título, a versão ou a data e um endereço acessível.

## Quando usar um componente

O HTML bruto é removido. Quando o Markdown for insuficiente:

1. abra [catálogo de componentes](/pt-br/components/);
2. selecione um registro com o estado `supported`;
3. copie a chamada exata da página do componente;
4. recompile e verifique o site.

Para uma faixa com estilo próprio, use [Surface](/pt-br/components/layout/surface/). Para a área inicial da página, use [Hero](/pt-br/components/layout/hero/). Hero, Showcase e Promo já usam o estilo compartilhado de Surface. Evite envolvê-los em Surface ou adicionar CSS, um caminho de modelo ou um plano de fundo separado.

Use os parâmetros documentados na versão atual. O catálogo de componentes da compilação define o contrato exato, e a página de cada componente explica seu uso. Páginas antigas ou de outros projetos podem usar parâmetros diferentes. Consulte [Como os componentes funcionam](/pt-br/start/component-model/) para conhecer o modelo geral.

## Verificação

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` detecta links para páginas ou âncoras inexistentes, valores HTML `id` duplicados e codificações incorretas de fragmentos.

## Veja também

- [Menu e seções](/pt-br/authoring/navigation/): como a página entra no menu
- [Catálogo de componentes](/pt-br/components/)
- [Códigos de erro das páginas](/pt-br/reference/errors/content/)
