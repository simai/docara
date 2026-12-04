---
description: "Galeria dos 22 tipos de diagramas Mermaid aceitos pelo Docara, com resultados interativos, código-fonte e exemplos de documentação."
tags: [mermaid, esquemas, diagramas, flowchart, gantt]
---

# Galeria de diagramas

Esta galeria reúne os tipos de diagramas que o Mermaid 11.16 renderiza no Docara. Cada um tem uma breve explicação, o diagrama e o código-fonte na aba “Markdown”. Copie o código para a sua página e adapte os rótulos.

Consulte os parâmetros e as recomendações sobre rótulos em [Diagrama](/pt-br/components/code-and-data/diagram/).

## Processos e comportamento

### Fluxograma

`flowchart` mostra os passos e as ramificações de um processo, a ordem de execução e aonde
leva cada decisão.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Publicação de uma página de documentação"}
flowchart LR
  draft[Rascunho em Markdown] --> build(Compilação do site)
  build --> check{Passou na verificação?}
  check -->|sim| publish[Publicação]
  check -->|não| fix[Correção de erros]
  fix --> build
  publish --> reader([O leitor vê a página])
:::
```
:::

### Diagrama de sequência

`sequenceDiagram` mostra quem envia solicitações e respostas, a quem e em que ordem.
É útil para documentar uma API.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Obter uma lista de páginas pela API"}
sequenceDiagram
  autonumber
  participant app as Aplicação
  participant api as API
  participant db as Banco de dados
  app->>api: GET /v1/pages?section=components
  api->>api: Verificar token
  alt token válido
    api->>db: Selecionar páginas da seção
    db-->>api: 30 registros
    api-->>app: 200 OK e lista de páginas
  else token expirado
    api-->>app: 401 Unauthorized
  end
:::
```
:::

### Diagrama de estados

`stateDiagram-v2` mostra os possíveis estados de um objeto e o que faz
com que ele passe de um estado a outro.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Ciclo de vida de uma página"}
stateDiagram-v2
  state "Em revisão" as review
  state "Desatualizada" as outdated
  [*] --> Rascunho
  Rascunho --> review: envio para revisão
  review --> Rascunho: ajustes solicitados
  review --> Publicada: aprovada
  Publicada --> outdated: nova versão
  outdated --> Rascunho: atualização em andamento
  outdated --> [*]: página excluída
:::
```
:::

### Jornada do usuário

`journey` mostra as etapas pelas quais uma pessoa passa e sua experiência em cada uma,
avaliada de 1 a 5.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Como o leitor encontra uma resposta"}
journey
  title Como o leitor encontra uma resposta
  section Busca
    Pesquisa na internet: 3: Leitor
    Abre uma página: 4: Leitor
  section Leitura
    Encontra um exemplo: 5: Leitor
    Copia o código-fonte: 5: Leitor
  section Aplicação
    Insere o código no site: 4: Leitor, Autor
    Envia uma mensagem ao suporte: 2: Leitor, Suporte
:::
```
:::

## Estrutura e dados

### Diagrama de classes

`classDiagram` mostra classes de código, seus campos, métodos e relações.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Modelo de páginas e componentes"}
classDiagram
  class Section["Seção"] {
    +string title
    +pages() list~Page~
  }
  class Page["Página"] {
    +string slug
    +string title
    +render() string
  }
  class Component["Componente"] {
    <<interface>>
    +render(attributes) string
  }
  class Diagram["Diagrama"]
  class Example["Exemplo"]
  Section "1" o-- "*" Page : contém
  Page ..> Component : usa
  Component <|.. Diagram
  Component <|.. Example
:::
```
:::

### Modelo de dados

`erDiagram` mostra as entidades, seus campos e quantos registros de uma entidade
se relacionam com outra.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Modelo de dados de um site de documentação"}
erDiagram
  SITE["Site"] {
    string base_url "endereço do site"
    string locale "idioma padrão"
  }
  SECTION["Seção"] {
    string title "nome no menu"
  }
  PAGE["Página"] {
    string slug PK "caminho da página"
    string title "título"
    int order "posição no menu"
  }
  TAG["Etiqueta"]
  EXAMPLE["Exemplo"]
  SITE ||--|{ SECTION : "se divide em"
  SECTION ||--o{ PAGE : "contém"
  PAGE }o--o{ TAG : "tem"
  PAGE ||--o{ EXAMPLE : "mostra"
:::
```
:::

### Requisitos

`requirementDiagram` relaciona requisitos aos elementos que os atendem e
os verificam.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Requisitos de compilação"}
requirementDiagram
  requirement offline_build {
    id: R1
    text: "A compilação funciona offline"
    risk: medium
    verifymethod: test
  }
  performanceRequirement page_weight {
    id: R2
    text: "A página está dentro do limite de tamanho"
    risk: low
    verifymethod: analysis
  }
  element build_command {
    type: "comando"
    docref: "docara build"
  }
  element weight_check {
    type: "script"
    docref: "verify-page-weight.php"
  }
  build_command - satisfies -> offline_build
  weight_check - verifies -> page_weight
:::
```
:::

### Mapa mental

`mindmap` organiza um tema em ramificações a partir de um conceito central. Use-o para estruturar uma seção
ou planejar a documentação.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Estrutura da documentação"}
mindmap
  root((Documentação))
    Primeiros passos
      Instalação
      Primeiro site
    Autoria
      Markdown
      Componentes
      Diagramas
    Configuração
      docara.json
      Navegação
    Compilação
      Verificações
      Publicação
:::
```
:::

### Mapa de árvore

`treemap-beta` representa as proporções de uma hierarquia com retângulos. Cada
retângulo tem área proporcional ao valor representado.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Seções da documentação por número de páginas"}
treemap-beta
"Documentação"
    "Componentes": 31
    "Referência": 15
    "Guias"
        "Primeiros passos": 6
        "Autoria": 8
        "Compilação": 8
        "Configuração": 8
        "Desenvolvimento": 8
    "Exemplos": 17
    "Resultados das demonstrações": 14
:::
```
:::

### Blocos

`block-beta` posiciona os blocos em uma grade para mostrar onde ficam uns em
relação aos outros.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Layout de uma página de documentação"}
block-beta
  columns 3
  header["Cabeçalho e busca"]:3
  nav["Menu da seção"] article["Artigo"] toc["Sumário"]
  footer["Rodapé"]:3
:::
```
:::

### Pacote

`packet-beta` mostra os campos e bits que compõem um pacote ou registro
em formato binário.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Cabeçalho de um pacote TCP"}
packet-beta
  title Cabeçalho TCP
  0-15: "Porta de origem"
  16-31: "Porta de destino"
  32-63: "Número de sequência"
  64-95: "Número de confirmação"
  96-99: "Comprimento"
  100-103: "Reservado"
  104-111: "Sinalizadores"
  112-127: "Janela"
  128-143: "Soma de verificação"
  144-159: "Ponteiro de urgência"
:::
```
:::

## Arquitetura

### Contexto do sistema

`C4Context` mostra o sistema, seus usuários e os sistemas externos. Corresponde ao primeiro
nível do modelo C4.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Contexto de um sistema de documentação"}
C4Context
  title Contexto do sistema de documentação
  Person(author, "Autor", "Escreve páginas em Markdown")
  Person(reader, "Leitor", "Busca respostas no site")
  System(docara, "Docara", "Compila um site estático")
  System_Ext(git, "GitHub", "Armazena o código-fonte")
  System_Ext(hosting, "Hospedagem", "Serve as páginas compiladas")
  Rel(author, git, "Envia as alterações")
  Rel(git, docara, "Inicia a compilação")
  Rel(docara, hosting, "Publica o HTML")
  Rel(reader, hosting, "Abre as páginas")
  UpdateLayoutConfig($c4ShapeInRow="3", $c4BoundaryInRow="1")
:::
```
:::

### Arquitetura de serviços

`architecture-beta` representa serviços e grupos com ícones de nuvem, servidor,
disco e banco de dados. Use aspas duplas em rótulos com caracteres acentuados.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Arquitetura de um site de documentação"}
architecture-beta
  group site(cloud)["Site de documentação"]
  service cdn(internet)["CDN"] in site
  service web(server)["Servidor web"] in site
  service search(disk)["Índice de busca"] in site
  service builds(database)["Armazenamento de compilações"] in site
  cdn:R --> L:web
  web:B --> T:search
  web:R --> L:builds
:::
```
:::

## Planos e histórico

### Diagrama de Gantt

`gantt` mostra as tarefas em um calendário com prazos, dependências e
marcos.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Plano de publicação"}
gantt
  title Plano de publicação
  dateFormat YYYY-MM-DD
  axisFormat %d.%m
  section Preparação
    Auditoria das páginas :done, audit, 2026-10-19, 3d
    Galeria de diagramas :active, gallery, after audit, 4d
  section Verificação
    Testes e compilação :tests, after gallery, 2d
    Aceite :crit, accept, after tests, 1d
  section Lançamento
    Publicação :milestone, release, after accept, 0d
:::
```
:::

### Linha do tempo

`timeline` apresenta os acontecimentos em ordem, como o histórico de versões.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Versões do Docara 3"}
timeline
  title Versões do Docara 3
  section De 14 a 18 de outubro
    3.0 : Distribuição do Framework incluída
    3.2 : Sites mais leves
  section De 19 a 21 de outubro
    3.4 : Compilação para o portal
    3.5 : Efeitos de fundo
    3.6 : Verificação do tamanho das páginas
  section De 21 a 23 de outubro
    3.7 : Página 404
    3.8 : Referência de códigos de erro
:::
```
:::

### Branches do Git

`gitGraph` mostra branches, commits e mesclagens para ilustrar, por exemplo, o fluxo de trabalho
de uma alteração.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Desenvolvimento de uma alteração com Git"}
gitGraph
  commit id: "3.8.0" tag: "v3.8.0"
  branch feature/gallery
  checkout feature/gallery
  commit id: "Galeria de diagramas"
  commit id: "Verificação do Mermaid"
  checkout main
  commit id: "Correção da busca"
  merge feature/gallery id: "Mesclagem da branch"
  commit id: "3.9.0" tag: "v3.9.0"
:::
```
:::

### Kanban

`kanban` distribui as tarefas em colunas conforme seu estado.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Quadro de tarefas de documentação"}
kanban
  todo[Pendente]
    t1[Descrições das páginas de configuração]
    t2[Página inicial em inglês]
  doing[Em andamento]
    t3[Galeria de diagramas]@{ assigned: 'Autor', priority: 'High' }
  review[Em revisão]
    t4[Novo logotipo]
  done[Concluído]
    t5[Verificação do tamanho das páginas]
:::
```
:::

## Gráficos e comparações

### Gráfico de pizza

`pie` mostra as partes de um todo. É útil para comparar proporções quando há poucas categorias.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Páginas da documentação por tipo"}
pie showData
  title Páginas por tipo
  "Guia" : 38
  "Componente" : 31
  "Exemplo" : 31
  "Referência" : 15
:::
```
:::

### Gráfico de eixos

`xychart-beta` representa barras e linhas em eixos. Neste exemplo, compara o tamanho das páginas
do site com o limite total de 4,5 MB.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Tamanho das páginas e limite total"}
xychart-beta
  title "Tamanho das páginas em MB"
  x-axis ["Mediana do site", "Ícones", "Diagrama", "Galeria"]
  y-axis "Megabytes" 0 --> 8
  bar [2.75, 4.51, 6.35, 6.46]
  line [4.5, 4.5, 4.5, 4.5]
:::
```
:::

### Diagrama de quadrantes

`quadrantChart` distribui itens em quatro grupos com base em dois eixos. Use-o para
definir prioridades.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Prioridades das tarefas de documentação"}
quadrantChart
  title Prioridades das tarefas
  x-axis Pouco esforço --> Muito esforço
  y-axis Pouco benefício --> Muito benefício
  quadrant-1 Planejar
  quadrant-2 Fazer agora
  quadrant-3 Quando houver tempo
  quadrant-4 Descartar
  Descrições de páginas: [0.2, 0.8]
  Galeria de diagramas: [0.45, 0.7]
  Versão em inglês: [0.85, 0.9]
  Novos ícones: [0.3, 0.25]
  Mecanismo próprio de diagramas: [0.9, 0.15]
:::
```
:::

### Fluxo

`sankey-beta` mostra como uma quantidade se distribui entre etapas. A largura de cada faixa
é proporcional ao valor. Use letras sem acentos nos rótulos. O diagrama rejeita caracteres fora do conjunto ASCII, inclusive letras acentuadas e cirílicas.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Fluxo de arquivos durante a compilação"}
sankey-beta
Arquivos Markdown,Compilador,118
Ajustes da entrada,Compilador,118
Imagens,Compilador,40
Compilador,Arquivos HTML,118
Compilador,Busca,118
Compilador,Recursos,40
:::
```
:::

### Gráfico de radar

`radar-beta` compara várias opções segundo os mesmos critérios.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Qualidade das seções da documentação"}
radar-beta
  title Qualidade das seções
  axis complete["Cobertura"], accuracy["Precisão"], examples["Exemplos"], navigation["Navegação"], speed["Velocidade"]
  curve components["Componentes"]{5, 4, 5, 4, 3}
  curve settings["Configuração"]{3, 5, 2, 4, 5}
  max 5
  min 0
:::
```
:::

## Veja também

- [Diagrama](/pt-br/components/code-and-data/diagram/)
- [Exemplo interativo](/pt-br/components/blocks/example/)
- [Fórmula matemática](/pt-br/components/code-and-data/math/)
