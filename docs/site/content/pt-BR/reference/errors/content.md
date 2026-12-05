---
description: "Códigos de erro de páginas Markdown: front matter, blocos, componentes e seus parâmetros, imagens, links e sumário, com causas e correções."
---

# Erros de páginas e Markdown

Esses erros referem-se a uma mesma página. No comentário após o código, geralmente há o caminho para o arquivo e o número da linha. A forma como são escritos os blocos é mostrada nas páginas [Markdown](/pt-br/authoring/markdown/) e [componentes](/pt-br/components/).

## Cabeçalho da página (front matter)

Front matter — bloco entre duas linhas `---` no início da página. O Docara aceita apenas as chaves `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile`, `template`, `template_omit`, `composition_recipe` e `sources`, uma por linha.

| Código | Causa e como corrigir |
| --- | --- |
| `FRONT_MATTER_UNTERMINATED` | Bloco começa com a linha `---`, mas não está fechado. **Como corrigir:** Adicione a linha de fechamento `---`. |
| `FRONT_MATTER_SYNTAX_INVALID` | A linha não segue o formato `chave: valor`, por exemplo, por conter maiúsculas ou um valor com várias linhas. **Como corrigir:** Escreva um par `chave: valor` por linha. |
| `FRONT_MATTER_KEY_UNKNOWN` | Chave não está na lista de suporte. **Como corrigir:** Remova a chave ou mova a configuração para `<page>.page.json`. |
| `FRONT_MATTER_KEY_DUPLICATE` | Chave indicada duas vezes. **Como corrigir:** Deixe apenas uma. |
| `FRONT_MATTER_VALUE_EMPTY` | Falta um valor ou a string entre aspas está vazia. **Como corrigir:** Preencha o valor ou remova a chave. |
| `FRONT_MATTER_STRING_INVALID` | O texto entre aspas duplas não é uma string JSON válida ou o texto sem aspas contém `[`, `]`, `{` ou `}`. **Como corrigir:** Use aspas duplas, como em `title: "Campo [beta]"`. |
| `FRONT_MATTER_DRAFT_INVALID` | `draft` tem valor diferente de `true` ou `false`. **Como corrigir:** Indique `draft: true` ou `draft: false`. |
| `FRONT_MATTER_NOINDEX_INVALID` | `noindex` tem valor diferente de `true` ou `false`. **Como corrigir:** Indique `noindex: true` ou `noindex: false`. |
| `FRONT_MATTER_TAGS_INVALID` | `tags` não registrado como uma lista entre colchetes. **Como corrigir:** Escreva `tags: [ui, status]`. |
| `FRONT_MATTER_TAG_INVALID` | A tag contém maiúsculas, espaços ou outros caracteres inválidos. **Como corrigir:** Use letras minúsculas de qualquer alfabeto, dígitos, `.`, `_` e `-`, por exemplo, `tags: [publicação, i18n]`. |
| `FRONT_MATTER_TAG_DUPLICATE` | Marca repetida. **Como corrigir:** Remova a repetição. |
| `FRONT_MATTER_TRANSLATION_KEY_INVALID` | `translation_key` não é um identificador em minúsculas. **Como corrigir:** Use letras latinas minúsculas, dígitos, `.`, `_` e `-`, por exemplo, `start.install`. |
| `FRONT_MATTER_PROFILE_INVALID` | Perfil de página desconhecido. **Como corrigir:** Indique um dos perfis: `landing`, `article`, `tutorial`, `how_to`, `reference`, `explanation`. |
| `FRONT_MATTER_TEMPLATE_INVALID` | `template` não é o ID do modelo. **Como corrigir:** Indique o ID do modelo no `docara.authoring.json`: letras latinas minúsculas, dígitos, `_` e `-`. |
| `FRONT_MATTER_TEMPLATE_OMIT_INVALID` | `template_omit` registrado não como uma lista entre colchetes ou contém id incorreto. **Como corrigir:** Escreva `template_omit: [classes]`, listando os ids das seções do modelo. |
| `FRONT_MATTER_SOURCES_INVALID` | `sources` não está escrito como uma lista entre colchetes ou contém mais de 200 caminhos. **Como corrigir:** Escreva `sources: [ui-source:src/smart/settings/index.js]`. |
| `FRONT_MATTER_SOURCE_PATH_INVALID` | Um caminho em `sources` é absoluto, contém `.`, `..`, `\` ou um segmento vazio, tem um padrão `*`/`?` fora do último segmento ou está repetido. **Como corrigir:** Escreva o caminho a partir da sua raiz, como `ui-source:src/smart/settings/*.scss`, ou `docs/config.json` a partir da pasta do site. |
| `FRONT_MATTER_COMPOSITION_RECIPE_INVALID` | O caminho em `composition_recipe` não é um caminho relativo seguro para `.json`. **Como corrigir:** Indique o caminho a partir da raiz do projeto sem `..` e `//`. |

## Regras gerais de blocos

Blocos de Markdown começam com a linha `:::nome` e terminam com a linha `:::`.

| Código | Causa e como corrigir |
| --- | --- |
| `MARKDOWN_BLOCK_UNCLOSED` | O bloco não possui linha de fechamento `:::`. **Como corrigir:** Adicione `:::` após o conteúdo do bloco. O número da linha de início está na mensagem. |
| `MARKDOWN_BLOCK_EMPTY` | Bloco aberto e imediatamente fechado. **Como corrigir:** Adicione conteúdo ou remova o bloco. |
| `MARKDOWN_BLOCK_NESTING_UNSUPPORTED` | Há outro bloco Docara ou Smart dentro do bloco. **Como corrigir:** Mova o bloco interno para fora. Use Markdown comum dentro do bloco. As exceções são `grid` com `card` e `columns`. |
| `MARKDOWN_BLOCK_INDENTATION_UNSUPPORTED` | Bloco começa com recuo, por exemplo, dentro de uma lista ou citação. **Como corrigir:** Inicie a linha `:::nome` sem recuo, no nível superior da página. |
| `MARKDOWN_BLOCK_LIMIT_EXCEEDED`, `FRAMEWORK_DIRECTIVE_LIMIT_EXCEEDED` | Mais de 64 linhas de abertura de blocos e componentes na página. **Como corrigir:** Divida a página em várias seções. |
| `MARKDOWN_BLOCK_INPUT_INVALID`, `MARKDOWN_INLINE_INPUT_INVALID` | Arquivo não na codificação UTF-8. **Como corrigir:** Salve a página em UTF-8. |
| `MARKDOWN_COMPONENT_ATTRIBUTES_INVALID` | Os atributos em `{...}` após o nome do bloco estão registrados com erro. **Como corrigir:** Escreva `{nome=valor}`; use aspas duplas para o valor com espaços. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_DUPLICATE` | Atributo especificado duas vezes, incluindo os nomes antigos e novos, por exemplo `type` e `variant` no badge. **Como corrigir:** Mantenha apenas um, com o novo nome. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_UNKNOWN` | O bloco não suporta esse atributo. **Como corrigir:** Verifique a lista de atributos na página do bloco no [catálogo de componentes](/pt-br/components/). |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | O valor do atributo não está entre os permitidos. **Como corrigir:** Escolha um valor na descrição do bloco. |
| `MARKDOWN_PARAMETER_DEPRECATED` | Aviso: a página usa um nome de parâmetro ou valor antigo, como `view` em vez de `layout` ou `ratio=16x9` em vez de `ratio=16/9`. A aparência da página permanece igual e a compilação prossegue com uma linha de resumo. **Como corrigir:** Execute `docara validate page <caminho>` para ver a linha e o nome atual. Substitua o nome ou valor. Consulte [Nomes de parâmetros obsoletos](/pt-br/start/component-model/#nomes-de-parâmetros-obsoletos). |
| `PRESERVED_NOT_SHOWN` | Aviso: o texto de um bloco `:::preserved` permanece no Markdown de origem e é omitido da página compilada, do título e da descrição. A compilação prossegue com uma linha de resumo. **Como corrigir:** Se a omissão for intencional, nenhuma ação é necessária. Para exibir o texto, mova-o para fora do bloco ou remova as linhas `:::preserved` e `:::`. O comando `docara validate page <caminho>` mostra a linha de cada bloco. Se houver blocos aninhados, use um delimitador mais longo, como `::::preserved` e `::::`. |
| `MARKDOWN_RAW_HTML_FORBIDDEN` | No Markdown existem tags HTML. O Docara não permite HTML na página. **Como corrigir:** Reescreva o fragmento em Markdown ou coloque o código em um bloco [html](/pt-br/components/code-and-data/html/) ou [example](/pt-br/components/blocks/example/), que exibe-o em uma caixa isolada. |
| `MARKDOWN_BLOCK_PLACEHOLDER_CARDINALITY_INVALID`, `MARKDOWN_INLINE_PLACEHOLDER_CARDINALITY_INVALID`, `FRAMEWORK_PLACEHOLDER_CARDINALITY_INVALID` | O texto da página coincidiu acidentalmente com a etiqueta de uso interno, que o Docara atribui a um bloco. **Como corrigir:** Altere o texto ao lado do bloco. Se o erro persistir, informe no repositório do Docara. |

## Links e imagens

| Código | Causa e como corrigir |
| --- | --- |
| `MARKDOWN_LINK_URL_UNSAFE`, `MARKDOWN_IMAGE_URL_UNSAFE` | Link ou imagem utiliza um esquema de URL perigoso, por exemplo `javascript:` ou `data:`. **Como corrigir:** Use `https://`, `mailto:` ou um caminho dentro do site. |
| `MARKDOWN_LOCAL_IMAGE_UNSAFE` | Imagem com caminho `/assets/...` não encontrada, está fora do diretório `assets/` do site, passa por link ou possui formato não suportado. **Como corrigir:** Coloque o arquivo em `assets/` ao lado de `docara.json`. Formatos aceitos: AVIF, GIF, JPEG, PNG, SVG e WebP. |
| `MARKDOWN_LOCAL_IMAGE_CASE_MISMATCH` | As maiúsculas e minúsculas do caminho divergem do nome do arquivo, como em `Logo.png` e `logo.png`. **Como corrigir:** Confira o caminho. Em servidores Linux, a diferença impede a abertura do arquivo. |
| `MARKDOWN_LOCAL_IMAGE_CONTEXT_INVALID`, `MARKDOWN_LOCAL_IMAGE_RECEIPT_INVALID` | Um arquivo fora do diretório de conteúdo do idioma usa uma imagem de `/assets/`. **Como corrigir:** Use essas imagens apenas nas páginas em `content/<idioma>/`. |

## Blocos da página

| Código | Causa e como corrigir |
| --- | --- |
| `MARKDOWN_ALERT_CONTENT_REQUIRED` | No alerta não há texto. **Como corrigir:** Adicione um texto explicativo. |
| `MARKDOWN_BANNER_CONTENT_REQUIRED` | Bloco obsoleto `:::banner` vazio. **Como corrigir:** Substitua-o por [alert](/pt-br/components/blocks/alert/) sem título e adicione o texto. |
| `MARKDOWN_DETAILS_HEADING_REQUIRED` | O bloco [details](/pt-br/components/blocks/details/) não começa com um título de nível 2 a 4. **Como corrigir:** Coloque um título na primeira linha. Ele serve de rótulo para a seção expansível. |
| `MARKDOWN_DETAILS_CONTENT_REQUIRED` | No bloco details não há texto após o título. **Como corrigir:** Adicione o conteúdo. |
| `MARKDOWN_STEPS_ORDERED_LIST_REQUIRED` | O bloco [steps](/pt-br/components/blocks/steps/) não contém exatamente uma lista numerada. **Como corrigir:** Mantenha no bloco uma única lista com `1.`, `2.`, `3.`. |
| `MARKDOWN_TABS_ITEMS_REQUIRED` | Em [tabs](/pt-br/components/blocks/tabs/) menos de duas abas. A aba é um cabeçalho de nível 3 com texto abaixo. **Como corrigir:** Adicione pelo menos dois cabeçalhos `###` com conteúdo. |
| `MARKDOWN_TABS_ITEM_INVALID` | Uma aba está sem rótulo ou conteúdo. **Como corrigir:** Dê um título a cada aba com `###` e escreva o conteúdo abaixo. |
| `MARKDOWN_TABS_DEFAULT_NOT_FOUND` | Em [tabs](/pt-br/components/blocks/tabs/), `default` aponta para uma aba ausente do bloco. A mensagem lista as abas existentes. **Como corrigir:** Use o rótulo de uma aba ou o nome derivado do rótulo, em minúsculas e com os caracteres especiais substituídos por hífens. |
| `MARKDOWN_TREE_LIST_REQUIRED` | O bloco [tree](/pt-br/components/blocks/tree/) não contém uma única lista de marcadores com subitens. **Como corrigir:** Mantenha uma lista `-` com itens aninhados. |
| `MARKDOWN_FIGURE_IMAGE_REQUIRED` | O bloco [figure](/pt-br/components/images-and-files/figure/) não contém exatamente uma imagem ou contém texto extra. **Como corrigir:** Mantenha uma imagem e, opcionalmente, um único parágrafo de legenda. |
| `MARKDOWN_MEDIA_CONTENT_REQUIRED` | No [media](/pt-br/components/images-and-files/media/) não há imagem ou texto. **Como corrigir:** Adicione uma imagem e texto ao lado dela. |
| `MARKDOWN_GRID_CARD_REQUIRED` | No [grid](/pt-br/components/layout/grid/) há algo além dos blocos `card`. **Como corrigir:** Coloque o conteúdo dentro dos blocos [card](/pt-br/components/layout/card/). |
| `MARKDOWN_GRID_COLUMNS_MIN_CONFLICT` | O bloco [grid](/pt-br/components/layout/grid/) define `columns` e `min`. **Como corrigir:** Escolha um deles. Use `columns` para fixar o número de colunas ou `min` para ajustar a quantidade de cartões ao espaço disponível. |
| `MARKDOWN_DOWNLOAD_LINK_REQUIRED` | O bloco [download](/pt-br/components/images-and-files/download/) não contém exatamente um link. **Como corrigir:** Mantenha um único link para o arquivo. |
| `MARKDOWN_QUOTE_ATTRIBUTION_REQUIRED` | Sem autor ou fonte na citação. **Como corrigir:** Indique o autor ou fonte. |
| `MARKDOWN_MATH_SOURCE_REQUIRED` | [Math](/pt-br/components/code-and-data/math/) vazio. **Como corrigir:** Adicione a fórmula em notação TeX. |
| `MARKDOWN_DIAGRAM_SOURCE_REQUIRED` | [Diagrama](/pt-br/components/code-and-data/diagram/) vazio. **Como corrigir:** Adicione uma descrição ao diagrama. |
| `MARKDOWN_DIAGRAM_LABEL_EMPTY` | O `label` do [diagrama](/pt-br/components/code-and-data/diagram/) está vazio. Ele fornece o texto alternativo aos leitores de tela. **Como corrigir:** Descreva o diagrama em `label` ou remova o parâmetro para usar o texto de `title`. |
| `MARKDOWN_DIAGRAM_SOURCE_FENCED` | Dentro da [estrutura](/pt-br/components/code-and-data/diagram/) o código está envolvido em ```` ```mermaid ````. O bloco define a estrutura, portanto, a envoltória acabaria chegando ao navegador como texto, e em vez de um desenho apareceria um erro Mermaid. **Como corrigir:** Remova as linhas com ```` ``` ```` e mantenha dentro do bloco apenas a definição da estrutura. |
| `MARKDOWN_HTML_FENCE_REQUIRED` | O bloco [html](/pt-br/components/code-and-data/html/) não contém exatamente um bloco de código HTML. **Como corrigir:** Mantenha um bloco de código identificado com a linguagem `html`. |
| `MARKDOWN_BACKLINKS_LIMIT_INVALID` | O valor de `limit` em [backlinks](/pt-br/components/blocks/backlinks/) está fora de 1–50. **Como corrigir:** Use um número de 1 a 50. |
| `MARKDOWN_SCHEMA_REFERENCE_FIELDS_INVALID` | O valor de `fields` em `schema_reference` inclui espaços ou um campo ausente do schema. **Como corrigir:** Separe os campos de primeiro nível por vírgulas sem espaços: `fields=reading,search`. |
| `MARKDOWN_INLINE_COMPONENT_LABEL_REQUIRED` | Componente integrado no texto, por exemplo, `:badge[...]` ou `:kbd[...]`, vazio. **Como corrigir:** Escreva o texto dentro dos colchetes: `:kbd[Esc]`. |
| `MARKDOWN_ATLAS_FILTER_INVALID` | O filtro do atlas contém símbolos inválidos. **Como corrigir:** Liste os identificadores separados por vírgula: letras latinas minúsculas, dígitos, `.`, `_`, `-`. |

## Código do arquivo

| Código | Causa e como corrigir |
| --- | --- |
| `MARKDOWN_CODE_SOURCE_REQUIRED` | No bloco [código do arquivo](/pt-br/components/code-and-data/code-from-file/) não há `src`. **Como corrigir:** Indique o caminho do arquivo em `src`. |
| `MARKDOWN_CODE_SOURCE_UNSAFE` | O valor de `src` é absoluto, sai do projeto, aponta para um link simbólico ou indica um arquivo inexistente. **Como corrigir:** Use o caminho de um arquivo existente relativo à página. |
| `MARKDOWN_CODE_SOURCE_INVALID` | O arquivo excede 1 MiB ou não está em UTF-8. **Como corrigir:** Use um arquivo menor ou selecione o trecho desejado com `lines`. |
| `MARKDOWN_CODE_LINES_INVALID` | `lines` registrado não como `N` ou `N-M`. **Como corrigir:** Escreva `lines=5` ou `lines=5-12`. |
| `MARKDOWN_CODE_LANGUAGE_INVALID` | O idioma da sintaxe contém símbolos inválidos. **Como corrigir:** Indique o idioma com letras minúsculas, por exemplo `php` ou `json`. |
| `MARKDOWN_CODE_RANGE_INVALID` | Em `highlight` ou `focus`, no [bloco de código](/pt-br/components/code-and-data/code/), o número da linha é maior do que o número de linhas no bloco, o intervalo está invertido ou não contém apenas números; ou `start_after` e `end_before` não deixaram nenhuma linha. **Como corrigir:** Escreva os números separados por vírgula, contando a partir da primeira linha do bloco: `highlight="1,4-6"`. |
| `MARKDOWN_CODE_REGION_UNKNOWN` | No arquivo não há região com `region`, a região não está fechada `#endregion`, ou nenhuma linha contém texto `start_after` ou `end_before`. **Como corrigir:** Marque a região no arquivo com comentário `// #region nome` e `// #endregion nome` ou corrija o nome e o texto das etiquetas. |
| `MARKDOWN_CODE_OPTIONS_CONFLICT` | Fragmento do arquivo selecionado por dois métodos ao mesmo tempo: `lines` juntamente com `region` ou com `start_after` e `end_before`. **Como corrigir:** Deixe apenas um método. |

## Referência de componentes

| Código | Causa e como corrigir |
| --- | --- |
| `MARKDOWN_COMPONENT_REFERENCE_COMPONENT_INVALID` | O parâmetro `component` da [referência de componentes](/pt-br/components/code-and-data/component-reference/) está vazio ou não é uma tag válida. A tag deve usar letras latinas minúsculas, dígitos e pelo menos um hífen. **Como corrigir:** Informe uma tag como `component=sf-view-table`. |
| `MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID` | `sections` refere-se a uma parte desconhecida, repete uma parte ou está registrado com espaços. **Como corrigir:** Liste as partes através de vírgula, sem espaços, provenientes de `overview`, `attributes`, `events`, `methods`, `css`, `accessibility`. |
| `COMPONENT_REFERENCE_MANIFEST_MISSING` | Falta `components/<diretório>/smart.manifest.json` para a tag em `component`. O nome do diretório é a tag sem o prefixo `sf-`. **Como corrigir:** Copie o manifesto para esse diretório ou corrija a tag. |
| `COMPONENT_REFERENCE_MANIFEST_INVALID` | O arquivo `smart.manifest.json` ou `component.json` não é um objeto JSON, excede 4 MB, é um link simbólico, descreve outra tag (`custom_element`) ou contém campos `inputs`, `events`, `methods`, `accessibility` ou `css-variables` que não são objetos. **Como corrigir:** Use o manifesto original da versão do componente e confira se `custom_element` coincide com `component`. |
| `COMPONENT_REFERENCE_DICTIONARY_INVALID` | O dicionário `component-reference.json` no diretório do idioma contém JSON inválido, não inclui `"schema": "docara.component_reference.v1"` e `strings`, contém outras chaves ou tem uma tradução vazia. **Como corrigir:** Mantenha `schema`, `strings` e, se necessário, `$comment`. Preencha a tradução de cada string. |
| `COMPONENT_REFERENCE_TRANSLATION_MISSING` | Falta no dicionário do idioma a tradução de um texto do manifesto exibido pelo bloco, geralmente após uma atualização do manifesto. A mensagem indica o dicionário e os primeiros textos ausentes. **Como corrigir:** Adicione a `strings` os textos exatamente como aparecem no manifesto, com suas traduções. Para uma variável CSS, a chave é `css:<nome>`. |
| `COMPONENT_REFERENCE_TRANSLATION_STALE` | No dicionário de linguagem há uma string que nenhum bloco `:::component_reference` do site exibe: o texto do manifesto foi alterado ou o componente foi removido da página. Verifica-se apenas durante a compilação completa. **Como corrigir:** Remova a string ou substitua a chave por um novo texto do manifesto. |

## Integração e pré-visualização

| Código | Causa e como corrigir |
| --- | --- |
| `MARKDOWN_EMBED_LINK_REQUIRED` | O bloco [embed](/pt-br/components/images-and-files/embed/) não contém exatamente um link. **Como corrigir:** Mantenha um único link para o conteúdo a incorporar. |
| `MARKDOWN_EMBED_LABEL_REQUIRED` | O texto do link no embed está vazio. **Como corrigir:** Escreva o texto do link: ele será visto antes do carregamento. |
| `MARKDOWN_EMBED_URL_UNSAFE` | O link no embed utiliza um esquema perigoso. **Como corrigir:** Use o endereço `https://`. |
| `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` | O endereço não corresponde ao provedor ou ao modo de consentimento selecionado. **Como corrigir:** Use o endereço do serviço indicado em `provider`. A lista de endereços está na página [embed](/pt-br/components/images-and-files/embed/). |
| `MARKDOWN_EMBED_ID_INVALID` | `id` no embed contém símbolos inválidos. **Como corrigir:** Use letras latinas minúsculas, dígitos e hífen. |
| `MARKDOWN_INTERNAL_PREVIEW_LINK_REQUIRED` | A prévia de uma página do site não contém exatamente um link. **Como corrigir:** Mantenha um único link. |
| `MARKDOWN_INTERNAL_PREVIEW_TITLE_REQUIRED` | Falta o título do quadro de prévia. **Como corrigir:** Adicione um título para os leitores de tela. |
| `MARKDOWN_INTERNAL_PREVIEW_URL_UNSAFE` | O link direciona para um site diferente ou está registrado não a partir da raiz. **Como corrigir:** Indique o caminho deste mesmo site, iniciando com `/`. |

## Exemplos de código

| Código | Causa e como corrigir |
| --- | --- |
| `MARKDOWN_EXAMPLE_FENCED_SOURCE_REQUIRED` | No [exemplo](/pt-br/components/blocks/example/) não há bloco de código. **Como corrigir:** Adicione um bloco de código Markdown ou HTML, CSS e JavaScript. |
| `MARKDOWN_EXAMPLE_SOURCE_ONLY` | No exemplo há texto fora dos blocos de código. **Como corrigir:** Remova o comentário fora dos blocos de código. |
| `MARKDOWN_EXAMPLE_HTML_REQUIRED` | Há CSS ou JavaScript, mas não há HTML. **Como corrigir:** Adicione o bloco de código `html`. |
| `MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID` | O exemplo mistura Markdown com HTML, CSS ou JavaScript. **Como corrigir:** Crie dois exemplos separados. |
| `MARKDOWN_EXAMPLE_SOURCE_DUPLICATE` | Há dois blocos de código na mesma linguagem. **Como corrigir:** Una os dois blocos. |
| `MARKDOWN_EXAMPLE_LABEL_INVALID` | A legenda do exemplo está vazia. **Como corrigir:** Escreva uma legenda ou remova o atributo. |
| `MARKDOWN_EXAMPLE_PREVIEW_INVALID` | `preview` não é igual a `auto`, `inline` ou `sandbox`. **Como corrigir:** Indique um dos três valores. |
| `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` | O exemplo define `preview=inline`, mas usa scripts ou estilos, altera o tema (`theme_switch=true`) ou usa a visualização de desktop (`viewport=desktop`). Esses recursos exigem um quadro isolado. **Como corrigir:** Remova `preview=inline` ou use `preview=sandbox`. |
| `MARKDOWN_EXAMPLE_ID_INVALID` | `id` exemplo do catálogo `examples/` está incorreto. **Como corrigir:** Indique o caminho em letras minúsculas através de `/` dentro de `examples/`. |
| `MARKDOWN_EXAMPLE_ID_BODY_CONFLICT` | No exemplo, há `id` e o código dentro do bloco. **Como corrigir:** Deixe apenas um. |
| `MARKDOWN_EXAMPLE_SRC_UNSAFE` | O endereço em `src` está malformado ou aponta para outro site. **Como corrigir:** Informe um caminho a partir da raiz deste site, como `/pt-br/demo/`. |
| `MARKDOWN_EXAMPLE_SRC_CONFLICT` | O exemplo de página inteira combina `src` com `id`, `preview`, opções de registro (`log`, `log_console`, `log_open`), `theme_switch` ou `viewport`. **Como corrigir:** Mantenha apenas `src`. |
| `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` | O exemplo tem `scroll=true`, mas não tem `height`: o quadro não tem uma altura em que a página do exemplo possa rolar. **Como corrigir:** Informe `height` em pixels, por exemplo `height=480`, ou remova `scroll=true`. |
| `MARKDOWN_EXAMPLE_LOG_REQUIRED` | O exemplo usa `log_open` ou `log_console=false` sem ativar o registro. **Como corrigir:** Liste os eventos em `log`, ative `log_console=true` ou remova o parâmetro. |
| `MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID` | Na página de exemplo, não há guias, a guia está vazia ou se repete, ou há texto antes do primeiro `###`. **Como corrigir:** Comece o bloco com `### Nome do arquivo` e coloque um bloco `:::code` abaixo de cada título. |
| `MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED` | Um exemplo referenciado por `id` é usado fora da compilação do projeto. **Como corrigir:** Compile a página com `docara build` no diretório do site. |
| `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` | Dois exemplos na página receberam um mesmo identificador. **Como corrigir:** Forneça aos exemplos identificadores ou assinaturas diferentes `id`. |
| `MARKDOWN_EXAMPLE_INLINE_ID_CHECK_FAILED` | Não foi possível interpretar a página para verificar os exemplos. **Como corrigir:** Corrija o erro de marcação ao lado do exemplo, informado pela compilação. |

## Blocos do landing page

### Hero

| Código | Causa e como corrigir |
| --- | --- |
| `MARKDOWN_HERO_H1_REQUIRED` | [Hero](/pt-br/components/layout/hero/) não começa com o título de nível um. **Como corrigir:** Como primeira linha, coloque `# Título`. |
| `MARKDOWN_HERO_DESCRIPTION_REQUIRED` | Não contém um ou dois parágrafos de descrição. **Como corrigir:** Adicione um a dois parágrafos após o título. |
| `MARKDOWN_HERO_STRUCTURE_INVALID` | No hero há algo além do título, parágrafos, links-botões e imagem. **Como corrigir:** Remova listas, tabelas e outros blocos. |
| `MARKDOWN_HERO_LINK_REQUIRED` | O botão não possui texto. **Como corrigir:** Escreva o texto da ligação. |
| `MARKDOWN_HERO_LINK_UNSAFE`, `MARKDOWN_HERO_IMAGE_UNSAFE` | Link ou imagem utiliza um esquema de URL perigoso. **Como corrigir:** Use `https://` ou o caminho do site. |
| `MARKDOWN_HERO_MEDIA_IMAGE_COUNT_INVALID` | Mais de uma imagem. **Como corrigir:** Deixe apenas uma. |
| `MARKDOWN_HERO_MEDIA_IMAGE_REQUIRED` | `media=side` ou `media=background` sem imagem. **Como corrigir:** Adicione uma imagem. |
| `MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN` | `media=none`, mas há uma imagem no hero. **Como corrigir:** Remova a imagem ou especifique `media=side`. |
| `MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE` | `media=side` sem `layout=split`. **Como corrigir:** Adicione `layout=split`. |
| `MARKDOWN_HERO_SIDE_ALT_REQUIRED` | Falta texto alternativo na imagem lateral. **Como corrigir:** Descreva a imagem em `![descrição](...)`. |
| `MARKDOWN_HERO_BACKGROUND_ALT_FORBIDDEN` | A imagem de fundo tem texto alternativo. O fundo é decorativo e deve ser ignorado pelos leitores de tela. **Como corrigir:** Deixe o texto alternativo vazio: `![](...)`. |
| `MARKDOWN_HERO_BACKGROUND_MODE_REQUIRED` | As configurações de fundo estão indicadas sem `media=background`. **Como corrigir:** Adicione `media=background` ou remova as configurações de fundo. |
| `MARKDOWN_HERO_SIDE_IMAGE_UNSAFE`, `MARKDOWN_HERO_BACKGROUND_UNSAFE` | Imagem não encontrada no site `assets/` ou possui formato não suportado. **Como corrigir:** Coloque o arquivo em `assets/` e indique o caminho `/assets/...`. |
| `MARKDOWN_HERO_SIDE_IMAGE_CASE_MISMATCH`, `MARKDOWN_HERO_BACKGROUND_CASE_MISMATCH` | O uso de maiúsculas e minúsculas no caminho não coincide com o nome do arquivo. **Como corrigir:** Verifique o caminho. |
| `MARKDOWN_HERO_SIDE_IMAGE_CONTEXT_INVALID`, `MARKDOWN_HERO_BACKGROUND_CONTEXT_INVALID` | Imagem do `/assets/` usa um arquivo fora do `content/<idioma>/`. **Como corrigir:** Use hero nas páginas da seção de idioma. |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` — não é o nome do efeito no catálogo e não é o endereço `https://.../effect.json`. **Como corrigir:** Indique o nome do efeito, por exemplo, `aurora-curtain`. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect_theme`, `effect_settings` ou `effect_data` indicados sem `effect`. **Como corrigir:** Adicione `effect` ou remova esses atributos. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` não é um objeto JSON. **Como corrigir:** Registre as configurações como `{"speed": 0.5}`. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | O arquivo `effect_data` não está na pasta do site. **Como corrigir:** Verifique o caminho: ele é contado a partir da pasta com `docara.json`. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | Arquivo do `effect_data` não é lido como JSON ou excede 1 MiB. **Como corrigir:** Corrija o JSON ou reduza o arquivo. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | O valor de `effect_data` é um caminho absoluto, inclui `..`, é um link ou aponta para um arquivo que não é `.json`. O nome do efeito derivado do endereço também pode ser inválido como `id`. **Como corrigir:** Coloque o arquivo `.json` no diretório do site e indique o caminho relativo a ele. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | Efeito e imagem de fundo ao mesmo tempo. **Como corrigir:** Deixe apenas um. |

Códigos de efeito de fundo dependendo de `docara.json` são descritos na seção [Efeitos de fundo](/pt-br/reference/errors/site/#efeitos-de-fundo).

### Features, logos, CTA, showcase, promo, columns, surface

| Código | Causa e como corrigir |
| --- | --- |
| `MARKDOWN_FEATURES_UNORDERED_LIST_REQUIRED` | O bloco features não contém uma lista simples de marcadores. **Como corrigir:** Use uma lista `-` sem itens aninhados. |
| `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` | A lista tem menos de dois ou mais de seis itens. **Como corrigir:** Mantenha de dois a seis itens. |
| `MARKDOWN_FEATURES_ITEM_CONTENT_INVALID` | Um item contém mais de um parágrafo ou um elemento incompatível. **Como corrigir:** Use um único parágrafo de texto no item. |
| `MARKDOWN_FEATURES_ITEM_TEXT_REQUIRED` | Ponto sem texto visível. **Como corrigir:** Adicione o texto. |
| `MARKDOWN_FEATURES_IMAGE_UNSAFE` | Imagem no ponto usa um esquema de URL perigoso. **Como corrigir:** Use `https://` ou o caminho do site. |
| `MARKDOWN_LOGOS_UNORDERED_LIST_REQUIRED` | O bloco [logos](/pt-br/components/images-and-files/logos/) deve conter exatamente uma lista simples. **Como corrigir:** Mantenha uma única lista `-`. |
| `MARKDOWN_LOGOS_ITEM_COUNT_INVALID` | Menos de dois ou mais de doze logotipos. **Como corrigir:** Deixe entre dois e doze. |
| `MARKDOWN_LOGOS_ITEM_CONTENT_INVALID` | O item não contém exatamente um parágrafo. **Como corrigir:** Mantenha apenas uma imagem ou um link com uma imagem no item. |
| `MARKDOWN_CTA_LINK_REQUIRED` | O CTA não contém exatamente um link com texto. **Como corrigir:** Mantenha apenas um link que funcione como botão. |
| `MARKDOWN_CTA_LINK_UNSAFE` | O link utiliza um esquema perigoso. **Como corrigir:** Use `https://` ou o caminho do site. |
| `MARKDOWN_SHOWCASE_HEADING_REQUIRED`, `MARKDOWN_PROMO_HEADING_REQUIRED` | O bloco não começa com o nível apropriado de título. **Como corrigir:** A primeira linha deve conter o título correto. |
| `MARKDOWN_SHOWCASE_STRUCTURE_INVALID`, `MARKDOWN_PROMO_STRUCTURE_INVALID` | No bloco há algo além de parágrafos, links e uma imagem no final. **Como corrigir:** Remova o excesso; coloque a imagem no final. |
| `MARKDOWN_SHOWCASE_DESCRIPTION_REQUIRED`, `MARKDOWN_PROMO_DESCRIPTION_REQUIRED` | Sem parágrafo de descrição. **Como corrigir:** Adicione um parágrafo após o título. |
| `MARKDOWN_SHOWCASE_IMAGE_REQUIRED`, `MARKDOWN_PROMO_IMAGE_REQUIRED` | Sem imagem. **Como corrigir:** Adicione a imagem no final da seção. |
| `MARKDOWN_SHOWCASE_IMAGE_ALT_REQUIRED` | Alt vazio na imagem. **Como corrigir:** Descreva a imagem. |
| `MARKDOWN_SHOWCASE_IMAGE_UNSAFE`, `MARKDOWN_PROMO_IMAGE_UNSAFE`, `MARKDOWN_SHOWCASE_LINK_UNSAFE`, `MARKDOWN_PROMO_LINK_UNSAFE` | Imagem ou link usa um esquema de URL perigoso. **Como corrigir:** Use `https://` ou o caminho do site. |
| `MARKDOWN_SHOWCASE_LINK_REQUIRED`, `MARKDOWN_PROMO_LINK_REQUIRED` | O link não possui texto. **Como corrigir:** Escreva o texto do link. |
| `MARKDOWN_COLUMNS_REGION_COUNT_INVALID` | Em columns com menos de duas ou mais de quatro colunas. **Como corrigir:** Divida o conteúdo em 2–4 partes. |
| `MARKDOWN_COLUMNS_SEPARATOR_INVALID` | As colunas estão separadas por `---` sem linhas em branco antes e depois. **Como corrigir:** Insira entre as colunas uma linha `---`, delimitada por linhas em branco. |
| `MARKDOWN_COLUMNS_REGION_EMPTY` | Uma das colunas está vazia. **Como corrigir:** Adicione texto nela ou reduza o número de colunas. |
| `MARKDOWN_COLUMNS_RATIO_MISMATCH` | A quantidade de proporções em `ratio` difere do número de colunas, por exemplo, `ratio=2/1/1` para duas colunas. **Como corrigir:** Use uma proporção por coluna, como `ratio=2/1`, ou remova o parâmetro. |
| `MARKDOWN_CONTAINER_WIDTH_REQUIRED` | Falta `width` no bloco [container](/pt-br/components/layout/columns/#largura-do-bloco). **Como corrigir:** Informe uma fração da largura da coluna, como `width=1/2`, ou use `width=full`. |
| `MARKDOWN_CONTAINER_ALIGN_INVALID` | Bloco `container` com largura `1/4` ou `3/4` não pode ser colocado no centro: ele não divide as doze colunas igualmente. **Como corrigir:** Use `1/3`, `1/2` ou `2/3` ou coloque o bloco no início ou no fim da linha (`align=start`, `align=end`). |
| `MARKDOWN_CONTAINER_CONTENT_REQUIRED` | No bloco `container` não há conteúdo visível. **Como corrigir:** Escreva texto ou conteúdo dentro do bloco ou remova o bloco vazio. |
| `MARKDOWN_SURFACE_CONTENT_REQUIRED` | [Superfície](/pt-br/components/layout/surface/) vazia. **Como corrigir:** Adicione conteúdo. |
| `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` | A posição do fundo foi definida sem `background_image`. **Como corrigir:** Adicione `background_image` ou remova as configurações de posição. |
| `MARKDOWN_SURFACE_OVERLAY_REQUIRED` | `overlay_strength` indicado em `overlay=none`. **Como corrigir:** Indique `overlay=light` ou `overlay=dark`. |
| `MARKDOWN_SURFACE_BACKGROUND_UNSAFE`, `MARKDOWN_SURFACE_BACKGROUND_CASE_MISMATCH`, `MARKDOWN_SURFACE_BACKGROUND_CONTEXT_INVALID` | O fundo não foi encontrado em `assets/`, o caminho difere em maiúsculas/minúsculas ou a página está fora de `content/<idioma>/`. **Como corrigir:** Coloque o arquivo em `assets/` e especifique o caminho exato `/assets/...`. |

## Componentes em linha: ícone, etiqueta, botão e tecla

Use componentes dentro de um parágrafo: `:icon[nome]{...}`, `:badge[texto]{...}`, `:button[texto]{...}` e `:kbd[tecla]`. Consulte os parâmetros nas páginas de [ícone](/pt-br/components/inline/icon/), [etiqueta](/pt-br/components/inline/badge/), [botão com link](/pt-br/components/inline/button/) e [tecla](/pt-br/components/inline/kbd/).

| Código | Causa e como corrigir |
| --- | --- |
| `CONTENT_COMPONENT_ICON_UNKNOWN` | O ícone com esse nome não está no conjunto Material Symbols, que é fornecido com o Docara. Normalmente é um erro de digitação: `:icon[setings]` em vez de `:icon[settings]`. **Como corrigir:** Procure o nome na [lista de todos os ícones](/pt-br/components/inline/icon/#todos-os-nomes-de-ícones) e corrija. |
| `CONTENT_COMPONENT_SLOT_INVALID` | O nome do ícone contém letras maiúsculas, espaços ou outros símbolos, por exemplo `:icon[Search]`. **Como corrigir:** Escreva o nome usando letras latinas minúsculas, dígitos e `_`, por exemplo `check_circle`. |
| `CONTENT_COMPONENT_PROP_UNKNOWN` | O componente não possui esse parâmetro, por exemplo `:kbd[Esc]{size=1}`. **Como corrigir:** Remova o parâmetro ou corrija o nome dele conforme a página do componente. |
| `CONTENT_COMPONENT_PROP_INVALID` | O valor do parâmetro não está na lista permitida, por exemplo `:icon[search]{weight=bold}`, ou o botão não possui um `href` seguro. **Como corrigir:** Verifique o valor na página do componente. |
| `CONTENT_COMPONENT_PROP_COMBINATION_INVALID` | Os parâmetros individualmente estão corretos, mas não funcionam juntos, por exemplo, `:icon[search]{variant=main}` sem contêiner. **Como corrigir:** Adicione `container=square` ou `container=circle` ou remova `variant`. |
| `CONTENT_COMPONENT_ICON_CATALOG_INVALID` | Os arquivos do conjunto de ícones do Docara instalada estão danificados ou inconsistentes. **Como corrigir:** Reinstale o Docara via Composer. Se o erro persistir, informe sobre ele no repositório do Docara. |

## Componentes e seus parâmetros

Os componentes do SIMAI Framework são invocados por um bloco com parâmetros no formato JSON. A lista de parâmetros de cada componente está disponível na sua página no [catálogo de componentes](/pt-br/components/).

| Código | Causa e como corrigir |
| --- | --- |
| `FRAMEWORK_COMPONENT_UNSUPPORTED` | O componente não está no catálogo desta versão do Docara. **Como corrigir:** Obtenha o componente do catálogo. Não o substitua por um elemento HTML semelhante. |
| `FRAMEWORK_COMPONENT_ID_INVALID` | O nome do componente está incorreto. **Como corrigir:** Copie o nome que aparece na página do componente. |
| `FRAMEWORK_DIRECTIVE_UNCLOSED` | Bloco do componente não fechado. **Como corrigir:** Adicione a linha de fechamento. |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | Os parâmetros do componente não são JSON válido. **Como corrigir:** Verifique as aspas e vírgulas. |
| `FRAMEWORK_DIRECTIVE_PROPS_INVALID` | Os parâmetros não estão no objeto `{...}`. **Como corrigir:** Coloque os parâmetros entre chaves. |
| `FRAMEWORK_DIRECTIVE_NESTING_UNSUPPORTED` | Componente aninhado em outro componente ou bloco. **Como corrigir:** Remova-o e coloque no nível superior da página. |
| `FRAMEWORK_DIRECTIVE_INDENTATION_UNSUPPORTED` | Bloco do componente começa com recuo. **Como corrigir:** Remova o recuo. |
| `FRAMEWORK_DIRECTIVE_MARKDOWN_INVALID` | Página não está na codificação UTF-8. **Como corrigir:** Salve o arquivo em UTF-8. |
| `FRAMEWORK_PROP_UNKNOWN` | O componente não possui esse parâmetro. No aviso está indicado `componente:parâmetro`. **Como corrigir:** Remova o parâmetro ou corrija o nome dele. |
| `FRAMEWORK_PROP_REQUIRED` | Parâmetro obrigatório não definido. **Como corrigir:** Adicione-o. |
| `FRAMEWORK_PROP_MANAGED` | O Docara define esse parâmetro, como ocorre com o identificador. **Como corrigir:** Remova-o da chamada ao componente. |
| `FRAMEWORK_PROP_TYPE_INVALID` | Valor do tipo incorreto, por exemplo, uma string em vez de um número. **Como corrigir:** Corrija o tipo. No aviso está o tipo esperado. |
| `FRAMEWORK_PROP_ENUM_INVALID` | O valor não está na lista permitida. **Como corrigir:** Obtenha o valor da página do componente. |
| `FRAMEWORK_PROP_MINIMUM_INVALID`, `FRAMEWORK_PROP_MAXIMUM_INVALID` | Número menor que o mínimo ou maior que o máximo. **Como corrigir:** Indique o número no intervalo permitido. |
| `FRAMEWORK_PROP_MIN_LENGTH_INVALID`, `FRAMEWORK_PROP_MAX_LENGTH_INVALID` | String mais curta ou mais longa do que permitido. **Como corrigir:** Reduza ou amplie o texto. |
| `FRAMEWORK_PROP_PATTERN_INVALID` | A linha não corresponde ao formato do parâmetro. **Como corrigir:** Verifique o formato na página do componente. |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | O valor do parâmetro é proibido no `simai-framework.lock.json` site: o site estático não o suporta, por exemplo, `"closable": true` ou `"type": "success"` no `ui.alert`. Na mensagem está indicado `componente:parâmetro`. **Como corrigir:** Escolha outro valor; a lista de proibições está na página [Smart-components ui.*](/pt-br/components/simai-framework/smart-ui/). |
| `SMART_PROPS_INVALID` | Os parâmetros do componente Smart não passaram pela verificação. O aviso contém o caminho para o campo. **Como corrigir:** Verifique os parâmetros com a descrição do componente Smart. |
| `TYPED_COMPONENT_UNSUPPORTED` | Não há esse bloco Docara. **Como corrigir:** Verifique o nome do bloco no [catálogo de componentes](/pt-br/components/). |

## Estrutura da página

Antes de gerar a página, o Docara a divide em blocos e verifica se cada um está fechado e em uma posição permitida.

| Código | Causa e como corrigir |
| --- | --- |
| `DOCUMENT_TYPED_DIRECTIVE_UNCLOSED`, `DOCUMENT_COMPONENT_BLOCK_UNCLOSED`, `DOCUMENT_SMART_UNCLOSED` | O bloco não possui linha de fechamento. **Como corrigir:** Adicione a linha `:::` — tantos dois pontos quanto há na linha de abertura. |
| `DOCUMENT_TYPED_DIRECTIVE_NESTED_FORBIDDEN`, `DOCUMENT_COMPONENT_BLOCK_NESTED_FORBIDDEN`, `DOCUMENT_SMART_NESTED_FORBIDDEN` | Há um bloco aninhado em outro que não aceita essa estrutura. **Como corrigir:** Mova o bloco interno para fora. Apenas [surface](/pt-br/components/layout/surface/), [grid](/pt-br/components/layout/grid/) e [card](/pt-br/components/layout/card/) aceitam outros blocos. Consulte a página de cada bloco para identificar os tipos permitidos. |
| `DOCUMENT_COMPONENT_ALIAS_UNKNOWN` | Após `:::` vem um nome que não está entre os blocos Docara e os componentes do projeto. **Como corrigir:** Verifique o nome no [catálogo de componentes](/pt-br/components/). |
| `DOCUMENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `DOCUMENT_COMPONENT_SLOT_REQUIRED` | Bloco vazio, embora ele precise de conteúdo visível. **Como corrigir:** Adicione texto dentro do bloco ou remova o bloco. |
| `DOCUMENT_COMPONENT_BLOCK_CHILD_INVALID`, `DOCUMENT_IR_EXAMPLE_COMPONENT_BOUNDARY_INVALID` | Um bloco de código começa dentro de outro bloco e termina fora dele ou vice-versa. **Como corrigir:** Feche o bloco de código antes da linha `:::`. Se o próprio código contiver `:::`, envolva-o com um delimitador mais longo: quatro crases ou `~~~`. |
| `DOCUMENT_IR_CODE_BLOCK_UNCLOSED` | O bloco de código não possui fechamento. **Como corrigir:** Adicione a linha com as mesmas aspas que no início. |
| `DOCUMENT_IR_CODE_BLOCK_OPENING_INVALID` | A primeira linha do bloco de código está malformada: o delimitador tem menos de três caracteres ou mistura `` ` `` e `~`. **Como corrigir:** Comece o bloco com três crases ou três tis e indique a linguagem em seguida. |
| `DOCUMENT_IR_EXAMPLE_UNCLOSED` | No [exemplo](/pt-br/components/blocks/example/) não há linha de fechamento `:::`. **Como corrigir:** Adicione após o último bloco de código do exemplo. |
| `DOCUMENT_HTML_COMMENT_UNCLOSED` | Comentário `<!--` não foi fechado. **Como corrigir:** Adicione `-->`. |
| `DOCUMENT_DIRECTIVE_LIMIT_EXCEEDED` | Mais de 128 blocos na página. **Como corrigir:** Divida a página em vários segmentos. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MIN` | A faixa ou a grade está vazia. **Como corrigir:** Adicione conteúdo ou remova o bloco. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MAX` | No bloco há mais elementos aninhados do que ele pode conter, por exemplo, mais de 64 cartões em uma faixa. **Como corrigir:** Divida o conteúdo em vários blocos. |
| `DOCUMENT_CONTAINER_CHILD_FORBIDDEN`, `DOCUMENT_CONTAINER_SMART_CHILD_FORBIDDEN` | O que está dentro do bloco não é aceito: por exemplo, uma linha dentro de outra linha ou um componente do projeto que não declarou ser incorporável. **Como corrigir:** Remova o bloco aninhado para fora. O que pode ser incorporado está descrito na página do bloco. |
| `DOCUMENT_CONTAINER_DEPTH_EXCEEDED` | Blocos estão aninhados demais. **Como corrigir:** Reduza a profundidade: "faixa → grade → cartão" é a cadeia mais profunda permitida. |
| `DOCUMENT_SMART_PROPS_JSON_INVALID` | Parâmetros do componente do projeto — JSON inválido. **Como corrigir:** Verifique as aspas e vírgulas. |
| `DOCUMENT_SMART_PROPS_INVALID` | Os parâmetros do componente não estão definidos como objeto `{…}`. **Como corrigir:** Envolva os parâmetros em chaves. |
| `DOCUMENT_IR_INPUT_INVALID` | A página não foi lida como texto UTF-8. **Como corrigir:** Salve o arquivo no formato UTF-8. |

## Componentes do projeto

Os componentes do projeto ficam em `smart/`. Use o bloco `:::project.nome` com parâmetros JSON para chamá-los. Consulte [Componentes Smart](/pt-br/development/smart-components/).

| Código | Causa e como corrigir |
| --- | --- |
| `PROJECT_SMART_ROOT_UNSAFE` | No `docara.json` declarou-se o espaço de nomes `smart`, mas a pasta `smart/` não existe ou é um link. **Como corrigir:** Crie uma pasta `smart/` no diretório raiz do projeto. |
| `PROJECT_SMART_TREE_UNSAFE` | Há um link simbólico ou uma entrada que não é um arquivo em `smart/`. **Como corrigir:** Substitua os links por arquivos reais. |
| `PROJECT_SMART_CONFIGURATION_INVALID` | Seção `smart` no `docara.json` está incorreta. **Como corrigir:** Insira `{"smart": {"namespace": "project"}}`. |
| `PORTABLE_SMART_PROPS_INVALID`, `PORTABLE_SMART_PROP_POLICY_FORBIDDEN` | O parâmetro do componente não passou pela verificação ou não pode ser definido no Markdown. No aviso está o nome do componente e do parâmetro. **Como corrigir:** Verifique os parâmetros com `docara inspect smart <nome> --json`. |
| `PORTABLE_SMART_VIEW_UNKNOWN`, `PORTABLE_SMART_PRESET_UNKNOWN` | O componente não possui esse modelo (`view`) ou predefinição (`preset`). **Como corrigir:** Use o nome do `docara inspect smart <nome> --json` ou remova o parâmetro. |
| `PORTABLE_SMART_REQUIRED_SLOT_MISSING` | O slot obrigatório não está preenchido, por exemplo, as opções para a lista suspensa. **Como corrigir:** Adicione elementos filhos nesse slot. |
| `PORTABLE_SMART_CHILD_SLOT_FORBIDDEN`, `PORTABLE_SMART_CHILD_COUNT_INVALID`, `PORTABLE_SMART_CHILD_INVALID`, `PORTABLE_SMART_CHILDREN_INVALID`, `PORTABLE_SMART_CHILDREN_COLLISION`, `PORTABLE_SMART_SLOTS_INVALID` | Os elementos filhos estão no slot errado, excedem o limite, têm um tipo incompatível ou foram definidos duas vezes, na chamada e na visualização. **Como corrigir:** Confira os slots e elementos filhos em `docara inspect smart <nome> --json`. |
| `PORTABLE_SMART_PARENT_FORBIDDEN` | O componente está dentro de um componente que não o aceita. **Como corrigir:** Remova-o para fora ou escolha um pai permitido. |
| `PORTABLE_SMART_COMPOSITION_DEPTH_EXCEEDED` | Os componentes estão aninhados demais. **Como corrigir:** Reduza a profundidade do aninhamento. |
| `PORTABLE_SMART_ARTIFACT_INVALID`, `PORTABLE_SMART_ARTIFACT_UNSAFE`, `PORTABLE_SMART_CONTRACT_INVALID`, `PORTABLE_SMART_PROVIDER_MISMATCH`, `PORTABLE_SMART_LEGACY_ADAPTER_INVALID` | Arquivos do componente em `smart/<nome>/` estão danificados, não coincidem com a descrição em `manifest.json` ou estão em local incorreto. **Como corrigir:** Execute `docara validate smart <nome>` e corrija o arquivo mencionado. Para um novo componente, comece com `docara scaffold smart <nome> --dry-run`. |

## Exemplos compartilhados do diretório examples

Exemplo geral armazenado em `examples/<caminho>/` e chamado por `:::example {id="<caminho>"}`. Mais detalhes — na página [«Exemplo interativo»](/pt-br/components/blocks/example/#exemplo-compartilhado-do-projeto).

| Código | Causa e como corrigir |
| --- | --- |
| `PROJECT_EXAMPLES_ROOT_MISSING` | No projeto não há a pasta `examples/`. **Como corrigir:** Crie-a ao lado de `docara.json`. |
| `PROJECT_EXAMPLE_NOT_FOUND` | Pasta de exemplo com esse `id` não existe. **Como corrigir:** Verifique o caminho: `id="utilities/animation-duration"` procura `examples/utilities/animation-duration/`. |
| `PROJECT_EXAMPLE_CASE_COLLISION` | O uso de maiúsculas e minúsculas em `id` difere do nome do diretório ou dois arquivos do diretório diferem apenas nesse aspecto. **Como corrigir:** Escreva o caminho em minúsculas e renomeie os arquivos duplicados. |
| `PROJECT_EXAMPLE_PATH_ESCAPE`, `PROJECT_EXAMPLE_PATH_INVALID` | O caminho do exemplo sai do `examples/` ou a pasta não pode ser lida. **Como corrigir:** Coloque o exemplo dentro de `examples/` como uma pasta comum, sem links. |
| `PROJECT_EXAMPLE_FILE_FORBIDDEN` | Além dos arquivos base, só são permitidas a pasta `assets/` e as variantes de idioma dos arquivos HTML, CSS e JS. Use no nome um código declarado em `locales` no `docara.json` e mova os demais arquivos para `assets/`. |
| `PROJECT_EXAMPLE_BASE_SOURCE_MISSING` | Existe uma variante como `index.pt-BR.html`, mas falta o arquivo base. Adicione `index.html` para os idiomas sem variante HTML. |
| `PROJECT_EXAMPLE_SOURCE_INVALID` | O arquivo `index.html`, `index.css` ou `index.js` excede 1 MiB, não está em UTF-8 ou é um link simbólico ou físico. **Como corrigir:** Salve o arquivo em UTF-8 e reduza seu tamanho. |
| `PROJECT_EXAMPLE_ASSET_ROOT_INVALID` | A entrada `assets` no diretório do exemplo não é um diretório comum. **Como corrigir:** Substitua-a por um diretório. |
| `PROJECT_EXAMPLE_ASSET_INVALID` | Arquivo em `assets/` — link, maior que 10 MiB ou arquivo de texto não em UTF-8. **Como corrigir:** Substitua o arquivo por um normal e reduza seu tamanho. |
| `PROJECT_EXAMPLE_ASSET_TYPE_FORBIDDEN` | Tipo de arquivo no `assets/` não é suportado. **Como corrigir:** Use AVIF, CSS, GIF, ICO, JPEG, JS, JSON, MP3, MP4, OTF, PDF, PNG, SVG, TTF, TXT, WAV, WebM, webmanifest, WebP, WOFF ou WOFF2. |
| `PROJECT_EXAMPLE_ASSET_TOTAL_LIMIT` | Arquivos `assets/` de um exemplo juntos ultrapassam 50 MiB. **Como corrigir:** Reduza ou remova arquivos grandes. |

## Validação da página

Os comandos `docara validate page <caminho>` e `docara inspect page` emitem estes diagnósticos antes da compilação.

| Código | Causa e como corrigir |
| --- | --- |
| `PAGE_LINK_TARGET_MISSING` | O link direciona para uma página do site, que não existe. **Como corrigir:** Corrija o endereço do link. |
| `PAGE_ASSET_MISSING` | A imagem referencia a um arquivo que não existe. **Como corrigir:** Coloque o arquivo em `assets/` ou corrija o caminho. |

## Sumário e busca por página

| Código | Causa e como corrigir |
| --- | --- |
| `DOCUMENT_OUTLINE_DEPTH_INVALID` | `reading.toc_depth` fora do intervalo 2–6. **Como corrigir:** Indique um número entre 2 e 6. |
| `DOCUMENT_OUTLINE_HEADING_TEXT_REQUIRED` | Título sem texto, por exemplo, a partir de uma imagem sem alt. **Como corrigir:** Adicione texto ou o atributo alt da imagem. |
| `DOCUMENT_OUTLINE_INVALID_UTF8`, `SEARCH_TEXT_INVALID_UTF8` | A página contém bytes não no UTF-8. **Como corrigir:** Salve o arquivo no UTF-8. |
