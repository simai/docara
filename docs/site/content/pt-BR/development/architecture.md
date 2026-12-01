---
description: "Arquitetura do Docara: componentes do pacote, etapas da compilação e arquivos que servem de fonte de dados."
---

# Arquitetura

A arquitetura do Docara está concentrada em um pacote, `simai/docara`. Ele fornece a linha de comando, os esquemas JSON, a herança das configurações, a conversão de Markdown em HTML, a integração com o SIMAI Framework, o modelo de projeto inicial e a compilação estática.

Um diretório é reconhecido como projeto Docara quando contém `docara.json` com o esquema `docara.site.v1`.

## Etapas da compilação

:::steps
1. Carregar e validar os arquivos do site, da seção, da página e o lock do Framework.
2. Resolver a herança e identificar a origem de cada valor na página.
3. Compilar o Markdown e as chamadas Smart uma única vez em um `DocumentIr` tipado na memória.
4. Preparar a página, as regiões, seções e blocos com base nas configurações validadas. Converter a estrutura em Recipe, enviá-la ao compilador padrão do SIMAI Framework e obter o Composition Document. Reconstruir a entrada do renderizador PHP a partir do documento validado.
5. Construir as rotas e a topologia canônica.
6. Derivar da mesma topologia o menu visível, a navegação estrutural e os links para as páginas anterior e seguinte.
7. Renderizar o conteúdo pelo registro unificado e pelo ponto de entrada comum dos componentes Smart. Renderizar as regiões do layout com modelos registrados e modelos de apresentação imutáveis.
8. Gerar o índice, o menu, a navegação estrutural, o sumário, as páginas vizinhas, a busca e o catálogo de componentes legível por máquina a partir dos resultados do PageBuilder.
9. Montar o documento completo candidato com o modelo de publicação registrado e enviá-lo ao Framework Asset Planner compartilhado.
10. Consultar o registro existente do Loader para determinar os arquivos CSS e JS exatos e as dependências da primeira renderização. Montar novamente o documento com esse plano e verificar sua estabilidade com base no HTML final.
11. Gravar o HTML, o CSS com hash do conteúdo no nome do arquivo, os comprovantes do Framework por página, o índice de busca e os demais planos.
12. Substituir o `build_*` ativo em uma transação somente após o sucesso de todas as etapas.

:::

## Menu e sumário

A estrutura canônica inclui todas as páginas, inclusive as ocultas. Ao gerar o menu, o Docara omite páginas ocultas, mas preserva os ramos descendentes visíveis. A navegação estrutural e as páginas vizinhas usam a mesma estrutura, mantendo o menu, o caminho e a ordem de leitura consistentes.

O sumário é gerado a partir do HTML seguro do Markdown antes de inserir os componentes Smart. Cada título de H1 a H6 recebe um `id` exclusivo. `docara.toc` exibe os títulos de H2 a H6 até a profundidade `reading.toc_depth`. Nas configurações, `outline` é o nome estável da região direita do layout e independe do nome do componente.

## Fontes e resultados derivados

- `resources/component-catalog/native`, `typed`, `smart` e `requirements` armazenam os registros mantidos pelos responsáveis sobre os recursos de cada componente;
- a versão exata no lock do Framework e os manifestos dos componentes determinam quais componentes Smart são permitidos;
- `EffectiveComponentCatalogBuilder` cria um único diretório verificável;
- as páginas dos componentes são escritas em Markdown. A lista é derivada dos metadados dos resultados do PageBuilder, dispensando um gerador separado de páginas;
- `_docara/component-catalog.json`, o HTML e o comprovante de diagnóstico são resultados derivados. As fontes permanecem nos arquivos do projeto.

O registro técnico do componente mantém seu identificador estável, contrato e status. O texto de cada página em russo reside em um único arquivo Markdown, e os rótulos recorrentes ficam em `content/ru/lang.json`. Os exemplos de referência do pacote e os dados de outros idiomas são mantidos separadamente do conteúdo da página em russo.

## Documento da página

Todas as páginas passam pelo mesmo PageBuilder e pelo compilador de Composition Recipe do SIMAI Framework. O Markdown recebe primeiro uma representação tipada `DocumentIr` que descreve seu conteúdo. Depois, o Composition Document descreve a página inteira compilada, com regiões, seções e blocos. O compilador de layout aceita apenas o resultado tipado do PageBuilder. Nem HTML bruto nem páginas geradas podem contornar essa etapa.

Os arquivos são a fonte dos dados. O Docara não fornece banco de dados, edição no navegador, perfis de acesso nem fluxos de aprovação.

`resources/publisher/templates/page.php` é o modelo externo do documento HTML. Os elementos da estrutura da página ficam nos modelos registrados em `resources/publisher/components`. Os modelos, manifestos e arquivos CSS/JS dos componentes Smart do Docara ficam em `resources/smart`. `resources/portable` contém a grade comum da página e o comportamento do documento inteiro. O compilador em si não contém HTML, CSS nem código para o navegador.

## Requisitos de compilação

A compilação exige PHP 8.2 ou superior e Node.js 20 ou superior. A distribuição fixada do SIMAI Framework, incluindo o ambiente de execução de Composition Recipe, faz parte do pacote Docara. O Node.js executa o resolvedor comum de Recipe uma única vez por compilação. O autor dispensa um projeto frontend separado. O site gerado é estático e pode ser publicado sem PHP ou Node.js.

Se `node` estiver ausente em `PATH`, indique o caminho para o Node.js:

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

A variável opcional `DOCARA_SIMAI_UI_ROOT` (ou `SIMAI_UI_ROOT`) seleciona outra distribuição do Framework que implemente a mesma especificação Recipe. Em compilações comuns, ela pode ser omitida.

O relatório de compilação inclui as impressões digitais da Recipe e do Document final de cada página. Um erro de validação interrompe a criação do candidato e preserva o resultado anterior. [Duas variantes de página](/pt-br/development/examples/) mostram uma Recipe explícita que escolhe o cabeçalho por configuração. Nas páginas comuns, a Recipe é criada automaticamente.
