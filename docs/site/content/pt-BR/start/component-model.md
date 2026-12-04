# Como os componentes funcionam

Uma página de documentação começa com Markdown. Use um componente quando um trecho tiver função própria, parâmetros, estado ou regras de composição. Todos os casos seguem o mesmo fluxo: Markdown e configuração → Recipe → Composition Document final → HTML. O Docara cria a Recipe automaticamente, e o compilador compartilhado do SIMAI Framework valida a estrutura da página.

O Docara usa um `DocumentIr` tipado para ler o Markdown. O Composition Document descreve a página final com suas regiões, seções e blocos. Consulte as etapas de compilação em [Arquitetura](/pt-br/development/architecture/).

## Como escolher

| Necessidade | O que usar | Referência |
| --- | --- | --- |
| Título, parágrafo, link, imagem, lista, citação, código ou tabela | Markdown | [Markdown](/pt-br/authoring/markdown/) |
| Rótulo curto, link com aparência de botão, ícone ou tecla dentro de uma linha | Componente em linha do Docara | [Catálogo de componentes](/pt-br/components/) |
| Trecho com significado próprio | Componente de bloco do Docara | [Catálogo de componentes](/pt-br/components/) |
| Vários blocos aninhados com restrições | Contêiner do Docara | [Surface](/pt-br/components/layout/surface/) e [grade](/pt-br/components/layout/grid/) |
| Elemento de interface já validado do SIMAI Framework | Componente Smart do SIMAI Framework | [Componentes do SIMAI Framework](/pt-br/development/smart-components/#novo-componente-do-simai-framework) |
| Componente específico do projeto | Componente Smart do projeto ou extensão do layout do site | [SDK para desenvolvedores](/pt-br/development/developer-sdk/) |

## Markdown

Markdown é o formato recomendado. Ele aceita títulos, texto, links, imagens, listas, citações, código em linha e em bloco, tabelas e notas de rodapé. HTML bruto interrompe a compilação com o erro `MARKDOWN_RAW_HTML_FORBIDDEN`. O [catálogo de componentes](/pt-br/components/) lista os recursos disponíveis e o [guia de Markdown](/pt-br/authoring/markdown/) explica cada um.

## Componente em linha do Docara

Um componente em linha faz parte de um parágrafo:

```markdown
Compilação :badge[pronta]{variant=main scheme=success size=1/2}. Pressione :kbd[⌘ K] ou :button[abra o catálogo]{href=/pt-br/components/ variant=link}.
```

São aceitos `badge`, `button`, `icon` e `kbd`. O Docara rejeita nomes e parâmetros desconhecidos e valores inseguros antes de gerar HTML.

## Componente de bloco do Docara

Um componente de bloco ocupa seu próprio espaço na página:

```markdown
:::alert {type=warning variant=outlined}
#### Atenção

Confira os parâmetros antes de publicar.
:::
```

O Docara procura o nome que vem após `:::` no registro de componentes tipados. A página de cada componente descreve os parâmetros e erros correspondentes.

## Contêineres e composição

Um contêiner aceita apenas blocos filhos e slots declarados na definição. Ele verifica `min_children`, `max_children`, a ordem e a profundidade do aninhamento. A quantidade de dois-pontos em `::::` ajuda a indicar o nível de aninhamento. O tipo de bloco e a validação seguem as mesmas regras.

```markdown
::::grid {columns=2 gap=2}
:::card
### Primeiro passo

Confira a configuração.
:::
:::card
### Segundo passo

Compile a página.
:::
::::
```

Use [Surface](/pt-br/components/layout/surface/) para criar uma faixa de conteúdo. Hero, Showcase e Promo já têm o estilo de Surface e dispensam outro contêiner.

## SIMAI Framework

O Docara aceita componentes Smart de uma versão exata fixada depois que o responsável os aprova e eles passam pela validação em vários ambientes hospedeiros. Antes de gerar o HTML, são conferidos a descrição do componente, as visualizações, as predefinições, os slots, os modelos, os recursos e a ativação no navegador (hidratação). O estado `supported` se aplica a cada componente aprovado explicitamente.

Nessa composição, o filho `ui.list-item` ocupa o slot `options` de `ui.dropdown`. Ela só compila em um site cujo `simai-framework.lock.json` aceite ambos os componentes. O arquivo deste site inclui `ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`, `ui.progress-bar`, `ui.reference-link` e `ui.button-copy`, por isso o exemplo é exibido como código.

```markdown
::::ui.dropdown {label="Plano"}
:::ui.list-item {slot=options type=text value=team label="Equipe"}
:::
::::
```

## Componentes do projeto

O projeto pode manter seus componentes Smart e extensões de layout nos diretórios permitidos. A configuração escolhe identificadores aceitos e rejeita callbacks, classes PHP e caminhos arbitrários para modelos ou arquivos. A simulação (`dry-run`) registra as mudanças previstas e os hashes dos arquivos de entrada. O plano só pode ser aplicado enquanto ele e os arquivos permanecerem intactos.

Fluxo de trabalho: [inspect → scaffold → validate → preview → test](/pt-br/development/developer-sdk/).

## Um nome para cada conceito

Parâmetros que exercem a mesma função têm o mesmo nome em todos os componentes:

| Parâmetro | Função |
| --- | --- |
| `type` | Significado: informação, sucesso, aviso ou perigo |
| `variant` | Estilo visual: preenchido, com contorno ou sem borda |
| `scheme` | Cor da paleta do SIMAI Framework |
| `layout` | Disposição das partes do bloco |
| `size` | Tamanho na escala comum do SIMAI Framework |
| `ratio` | Proporção expressa como `ancho/alto`, por exemplo, `16/9` |
| `label` | Nome acessível para leitores de tela; pode ficar oculto visualmente |
| `title` | Título visível |
| `caption` | Rótulo |
| `href`, `src` | Endereço do link e endereço do arquivo |
| `open` | Se o bloco aparece aberto inicialmente |
| `sync` | Grupo de blocos que mudam de estado juntos |
| `tone` | Tom do fundo |

Os nomes `caption` e `sync` estão reservados para novos componentes.

## Nomes de parâmetros obsoletos

Os parâmetros agora seguem um vocabulário comum. Os nomes e valores antigos continuam funcionando e preservam a aparência da página. A compilação prossegue e informa quantos nomes obsoletos restam. `docara validate page <dirección>` lista cada ocorrência com a linha, o nome antigo e seu substituto (código `MARKDOWN_PARAMETER_DEPRECATED`). Os nomes anteriores serão mantidos pelo menos até a próxima versão secundária.

| Componente | Anterior | Atual |
| --- | --- | --- |
| [Distintivo](/pt-br/components/inline/badge/) e [link com aparência de botão](/pt-br/components/inline/button/) | `type` | `variant` |
| [Bloco expansível](/pt-br/components/blocks/details/) e [passos](/pt-br/components/blocks/steps/) | `view` | `layout` |
| [Hero](/pt-br/components/layout/hero/) | `variant` | `layout` |
| [Download de arquivos](/pt-br/components/images-and-files/download/) | `name`, `size` | `title`, `file_size` |
| [Conteúdo incorporado](/pt-br/components/images-and-files/embed/) | `title` | `label` |
| [Citação com atribuição](/pt-br/authoring/markdown/) | `url` | `href` |
| Imagem, [figura](/pt-br/components/images-and-files/figure/), [mídia](/pt-br/components/images-and-files/media/) e conteúdo incorporado | `ratio=16x9` | `ratio=16/9` |
| [Logotipos](/pt-br/components/images-and-files/logos/) | `tone=normal` | `tone=default` |

Figuras, mídia e conteúdo incorporado aceitam as mesmas proporções: `1/1`, `4/3`, `3/2`, `16/9` e `21/9`.

## Quando a compilação é interrompida

A compilação para ao encontrar componentes ou parâmetros desconhecidos, blocos ou slots não permitidos, quantidade, ordem ou profundidade inválida, delimitador `:::` sem fechamento, conflitos de namespace ou divergência de hash. Também para se um caminho sair do diretório do projeto por `..` ou por link simbólico, ou se for indicado um caminho executável ou proibido. As verificações ocorrem antes da execução dos modelos e também se aplicam à visualização.
