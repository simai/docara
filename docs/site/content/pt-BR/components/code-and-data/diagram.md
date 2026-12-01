---
description: Inclua um diagrama Mermaid no texto e renderize-o no navegador com a versão incluída no Docara. Use fluxogramas, gráficos e outros tipos de diagrama do Mermaid.
---

# Diagrama

Este bloco guarda a definição Mermaid no artigo e a renderiza como imagem no navegador. O código-fonte fica na mesma página e pode ser revisado junto com a documentação.

## Exemplo

:::example {label="Fluxograma"}
```markdown
:::diagram {title="Publicação de uma página de documentação" label="O rascunho em Markdown segue para a compilação. Se passar nas verificações, a página é publicada. Se houver erros, corrija-os e compile novamente."}
flowchart LR
  draft[Rascunho em Markdown] --> build(Compilação do site)
  build --> check{Passou na verificação?}
  check -->|sim| publish[Publicação]
  check -->|não| fix[Correção de erros]
  fix --> build
:::
```
:::

## Sintaxe

```markdown
:::diagram {title="Título descritivo do diagrama"}
flowchart LR
  A[Primeiro passo] --> B[Segundo passo]
:::
```

- Escreva o diagrama na sintaxe Mermaid. A primeira linha indica o tipo, como `flowchart`, `sequenceDiagram` ou `gantt`.
- Use rótulos curtos para evitar que o diagrama fique largo demais.
- O Docara aceita os tipos de diagrama do Mermaid 11.16, a versão incluída na distribuição.

## Variantes

### Tipo de diagrama

Verificamos 22 tipos no navegador. A [galeria de diagramas](../diagram-gallery/) traz exemplos interativos de todos eles.

| Objetivo | Tipos do Mermaid |
| --- | --- |
| Processos e comportamento | `flowchart` para passos e decisões, `sequenceDiagram` para solicitações e respostas, `stateDiagram-v2` para estados e `journey` para jornadas de usuário. |
| Estrutura e dados | `classDiagram` para classes, `erDiagram` para modelos de dados, `requirementDiagram` para requisitos, `mindmap` para mapas mentais, `treemap-beta` para proporções hierárquicas, `block-beta` para blocos em grade e `packet-beta` para campos de pacotes. |
| Arquitetura | `C4Context` para o contexto do sistema e `architecture-beta` para serviços e grupos. |
| Planos e histórico | `gantt` para tarefas no calendário, `timeline` para linhas do tempo, `gitGraph` para branches do Git e `kanban` para quadros de tarefas. |
| Gráficos e comparações | `pie` para proporções, `xychart-beta` para barras e linhas, `quadrantChart` para quadrantes, `sankey-beta` para fluxos e `radar-beta` para avaliações comparativas. |

O Mermaid considera experimentais os tipos terminados em `-beta`. A sintaxe pode mudar em versões futuras.

:::example {label="Diagrama de sequência"}
```markdown
:::diagram {title="Consulta à API"}
sequenceDiagram
  participant app as Aplicação
  participant api as API
  participant db as Banco de dados
  app->>api: GET /v1/pages
  api->>db: Selecionar páginas
  db-->>api: Lista de registros
  api-->>app: 200 OK
:::
```
:::

:::example {label="Diagrama de estados"}
```markdown
:::diagram {title="Ciclo de vida de uma página"}
stateDiagram-v2
  state "Em revisão" as review
  [*] --> Rascunho
  Rascunho --> review: envio para revisão
  review --> Rascunho: ajustes solicitados
  review --> Publicada: aprovada
  Publicada --> [*]
:::
```
:::

### Rótulos em cirílico

- **`sankey-beta` não aceita rótulos em cirílico**, nem entre aspas. Use caracteres latinos nos rótulos dos fluxos.
- **`architecture-beta` e `xychart-beta` exigem aspas duplas para rótulos em cirílico.** A mesma sintaxe funciona para rótulos em português: `service web(server)["Servidor web"]`, `x-axis ["Início", "Ícones"]`.
- **Em `erDiagram`, use um alias para o nome visível da entidade** e um identificador com caracteres latinos nas relações:

:::example {label="Modelo de dados"}
```markdown
:::diagram {title="Modelo de dados do site"}
erDiagram
  SECTION["Seção"] {
    string title "nome no menu"
  }
  PAGE["Página"] {
    string slug PK "caminho da página"
    string title "título"
  }
  SECTION ||--o{ PAGE : "contém"
:::
```
:::

## Estados

### Como o diagrama é renderizado

O Docara inclui o código-fonte do diagrama como texto na página e carrega o Mermaid da distribuição local, sem CDN externa. Páginas sem diagramas não carregam esse arquivo. O site compilado só o inclui se alguma página precisar dele. O Mermaid ocupa cerca de 3,6 MB e carrega uma só vez por página, independentemente da quantidade de diagramas.

### Sem JavaScript ou com erro de sintaxe

Com os scripts desativados, a página exibe o código-fonte. Se o Mermaid não conseguir interpretar o diagrama, o código permanece visível e o bloco recebe o atributo
`data-docara-render-error="diagram"`.

### Limitações

- **Os links e os manipuladores de clique do diagrama ficam desativados.** O Mermaid roda em modo de segurança estrito e ignora `click` e `href`. Inclua os links no texto que acompanha o diagrama.
- **O ZenUML não está incluído.** Diagramas `zenuml` não são renderizados.

## Acessibilidade

- O diagrama é uma imagem. O leitor de tela anuncia `label` ou, na ausência desse valor, o título de `title`. Use `label` para explicar brevemente o que o diagrama mostra.

```markdown
:::diagram {title="Etapas de compilação" label="O código-fonte se transforma em uma receita, a receita em um documento de composição e o documento em HTML."}
graph LR
  Origem --> Receita --> Documento --> HTML
:::
```

- Sem `title`, o título é genérico. Ele equivale a “Esquema” em russo e a “Diagram” nos demais idiomas. Um `label` vazio interrompe a compilação com `MARKDOWN_DIAGRAM_LABEL_EMPTY`.
- Escreva o diagrama diretamente no bloco. Colocá-lo entre ```` ```mermaid ```` interrompe a compilação com `MARKDOWN_DIAGRAM_SOURCE_FENCED`.
- Explique no texto as etapas e a decisão principal de um diagrama complexo. A imagem complementa a explicação.
- Rotule os nós e as setas para que seja possível entender o diagrama sem distinguir as cores.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `engine` | `mermaid` | `mermaid` | Mecanismo que renderiza o diagrama. Atualmente, o Docara aceita Mermaid. |
| `title` | String | `Diagram` | Título que aparece acima do diagrama e fornece seu nome acessível. |
| `label` | String | — | Texto alternativo que explica o diagrama aos leitores de tela. Sem ele, o leitor anuncia o título de `title`. |

<!-- docara:component-parameters:end -->

## Veja também

- [Galeria de diagramas](../diagram-gallery/)
- [Exemplo interativo](../../blocks/example/)
- [Fórmula matemática](../math/)
- [Ilustração](../../images-and-files/figure/)
