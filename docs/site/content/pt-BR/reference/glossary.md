---
description: "Glossário do Docara: lock, manifest, preset, componente Smart, registro de compilação e outros termos encontrados na documentação e nas mensagens de erro."
tags: [vocabulário, termos, glossário, lock, manifest, preset]
---

# Glossário

O Docara mantém alguns termos em inglês para que você possa reconhecê-los nos arquivos, nas opções de configuração e nos erros. Aqui você encontra seu significado e links para os tópicos correspondentes. Os demais documentos de consulta estão em [Referência](/pt-br/reference/).

## Projeto e configuração

- **Modelo inicial (template).** Conjunto de arquivos, `minimal` ou `showcase`, a partir do qual `docara init` cria o projeto. Consulte [Modelos e ambiente](/pt-br/start/templates/).

- **Metadados da página (front matter).** Bloco delimitado por linhas `---` no início do arquivo Markdown. Contém título, descrição, tags e algumas outras chaves. Consulte [Markdown](/pt-br/authoring/markdown/#metadados-da-página).

- **Arquivo auxiliar da página (sidecar, `<page>.page.json`).** Arquivo JSON opcional junto ao Markdown, com configurações específicas daquela página. Consulte [Site, seção e página](/pt-br/settings/levels-and-inheritance/).

- **Tipo de página (preset).** Use `docs` para documentação com menu e sumário ou `landing` para uma página de apresentação sem esses elementos. Consulte [Regiões do layout](/pt-br/settings/layout-and-regions/#dois-tipos-de-página).

- **Redefinição (`$reset`).** Chave que limpa os valores herdados de um grupo de configurações. Consulte os [exemplos de herança e redefinição](/pt-br/settings/levels-and-inheritance/#exemplos-de-herança-e-redefinição).

- **Esquema (schema).** JSON Schema que define o formato de um arquivo de configuração. O campo `schema` identifica esse esquema. Consulte [Esquemas JSON](/pt-br/reference/schemas/).

- **Rota (route) e slug.** A rota é o caminho da página no site. Por padrão, segue o caminho do Markdown. O campo `slug` no arquivo auxiliar permite escolher outro caminho. Consulte [Menu e seções](/pt-br/authoring/navigation/).

- **base_url e site_url.** Respectivamente, o caminho de publicação no servidor e o endereço público completo do site. Consulte [Endereço do site e mecanismos de busca](/pt-br/settings/site-address/).

- **Idioma ou localidade (locale).** Identificado por uma tag BCP 47, como `ru`, `en` ou `fr-CA`. Um **idioma alternativo (fallback)** fornece textos de interface ausentes. Consulte [Site multilíngue](/pt-br/authoring/multilingual-site/).

- **Propriedade dos arquivos (ownership).** A lista em `.docara/engine/ownership.json` indica os arquivos pertencentes ao pacote do Docara (**package-owned**) e ao projeto (**project-owned**). Uma atualização do Docara altera apenas os arquivos do pacote. Consulte [Atualização do Docara](/pt-br/build/update/).

- **Redirecionamento (redirect).** Página no endereço antigo que encaminha o leitor ao endereço novo. Consulte [Redirecionamentos](/pt-br/authoring/redirects/).

## Componentes e interface

- **SIMAI Framework.** Biblioteca de interface cujos componentes o Docara utiliza para montar o site. O pacote do Docara inclui uma versão exata.

- **Arquivo de bloqueio do SIMAI Framework (`simai-framework.lock.json`).** Fixa a versão exata do SIMAI Framework, as descrições de componentes e os hashes dos arquivos usados pelo site. Consulte [Arquivo de bloqueio do SIMAI Framework](/pt-br/reference/framework-lock/).

- **Manifesto (manifest).** Descrição legível por máquina de um componente Smart: parâmetros, estados, modelos, recursos e versão. A compilação a utiliza para validar as chamadas ao componente. Consulte [Componentes Smart](/pt-br/development/smart-components/).

- **Componente Smart.** Elemento de interface independente, com manifesto próprio, como `ui.button` ou `docara.navigation`. Consulte [Componentes Smart ui.*](/pt-br/components/simai-framework/smart-ui/).

- **Componente tipado do Docara (typed).** Bloco do Docara com sintaxe fixa e validação de parâmetros, como `:::card` ou `:::steps`. Um **componente em linha (inline)** aparece dentro do texto, como `:badge[...]`. Consulte [Modelo de componentes](/pt-br/start/component-model/).

- **Propriedades e espaços (props, slots).** As propriedades são valores nomeados passados na chamada do componente, como `type=info`. Os espaços recebem conteúdo aninhado, como o texto de um botão. A compilação valida os dois de acordo com a descrição do componente.

- **Namespace e provedor (provider).** O namespace é o prefixo do nome de um componente, como `ui.`, `docara.` ou o nome do projeto. O provedor é responsável por todos os componentes com esse prefixo. Consulte [Componentes Smart](/pt-br/development/smart-components/).

- **Renderizador (renderer).** Parte da compilação que transforma Markdown ou uma chamada de componente em HTML.

- **Markdown nativo (native Markdown).** Marcação Markdown comum, sem componentes: títulos, listas, links, tabelas, código e notas de rodapé.

- **Estado do componente (lifecycle).** `supported` identifica um componente disponível. Componentes ainda não admitidos usam `admission_pending`, `framework_gap` ou `deferred`. Consulte o [catálogo de componentes](/pt-br/components/).

- **Admissão de componente (admission).** Verificação que permite usar um componente do SIMAI Framework no Docara. A descrição, os parâmetros, os modelos e os exemplos são comparados com a versão fixada do Framework. Enquanto aguarda admissão, o componente tem o estado `admission_pending`.

- **Layout.** Define quais regiões a página contém e como elas são preenchidas. As cinco **regiões** são `header`, `sidebar`, `main`, `outline` e `footer`. Uma **seção** preenche uma região e um **bloco** preenche uma seção. Consulte [Regiões do layout](/pt-br/settings/layout-and-regions/).

- **View Tree.** Árvore verificável de marcação de um layout ou seção. Usa tags e atributos permitidos e utilitários do SIMAI Framework no lugar de HTML arbitrário. Consulte [Composição da interface](/pt-br/development/composition/).

- **Visualização (view).** Variante registrada de exibição de um componente ou seção, definida por um modelo ou uma árvore de marcação. Por exemplo, `docara.navigation` tem as visualizações `header`, `tree` e `compact`. Consulte [Composição da interface](/pt-br/development/composition/).

- **Estrutura compartilhada do site (shell).** Elementos que envolvem o texto da página: cabeçalho, menu, sumário, busca e rodapé. O projeto pode substituí-los por meio de vinculações. Consulte [Composição da interface](/pt-br/development/composition/#partes-da-estrutura-da-página).

- **Vinculação de dados (binding).** Fonte de dados de um componente Smart da estrutura do site, como a árvore do menu fornecida a `docara.navigation`.

- **Atlas.** Lista de layouts, seções, blocos, visualizações e vinculações disponíveis no projeto. Consulte-a com `docara atlas`. Veja [Composição da interface](/pt-br/development/composition/).

- **Hero e Surface.** O hero é a primeira área de uma página de apresentação. A surface é uma faixa estilizada que envolve parte da página. Uma **sobreposição (overlay)** escurece a imagem de fundo para manter o texto legível. Consulte [Hero](/pt-br/components/layout/hero/) e [Surface](/pt-br/components/layout/surface/).

## Compilação e verificação

- **Ambiente de compilação (environment).** Nome que vem após `build`, como `local` ou `production`. A saída é gravada em `build_<ambiente>`. Produção é o site público em uso. Staging é uma cópia de verificação anterior à publicação. Consulte [Compilação do site](/pt-br/build/php-only/).

- **Recurso (asset).** Arquivo de que a página precisa além do HTML, como estilos, scripts, fontes ou imagens. A compilação copia os recursos utilizados para a saída e registra os hashes.

- **Ambiente de execução (runtime).** CSS e JavaScript do SIMAI Framework e dos componentes executados no navegador do leitor. O arquivo de bloqueio fixa a versão exata.

- **Revisão (revision).** Versão exata do código-fonte no Git, identificada pelo hash do commit. O arquivo de bloqueio fixa as revisões do SIMAI Framework.

- **Artefato (artifact).** Resultado de uma etapa de distribuição ou compilação: por exemplo, os arquivos de um componente distribuído pelo SIMAI Framework, um plano ou um documento de página.

- **Endereço canônico (canonical).** Endereço principal da página para os mecanismos de busca. O Docara o grava em cada página e usa `site_url` para torná-lo absoluto. Consulte [Endereço do site e mecanismos de busca](/pt-br/settings/site-address/).

- **Registro de compilação (receipt).** Arquivo auxiliar no diretório `build_<ambiente>.docara/`, ao lado da saída. Registra o que foi compilado e a partir de quais entradas. Os comandos `verify-static`, `build --page` e `inspect` consultam esses registros.

- **Plano de página resolvido (resolved page plan).** Configurações finais da página após a herança, com a origem de cada valor. Consulte [Esquemas JSON](/pt-br/reference/schemas/#plano-final-da-página).

- **Procedência do valor (provenance).** Registro do arquivo que definiu cada valor de configuração. Consulte [Origem de um valor](/pt-br/settings/levels-and-inheritance/#origem-do-valor).

- **Composition Recipe e Composition Document.** A receita descreve a página que o Docara envia ao gerador do SIMAI Framework. O documento contém a árvore de página que o gerador devolve. Consulte [Arquitetura](/pt-br/development/architecture/).

- **verify-static.** Comando para verificar o diretório compilado: páginas, links e âncoras, recursos, busca e registros de compilação. Consulte [Verificação da compilação](/pt-br/build/verify/).

- **Fail closed.** Regra que interrompe a compilação quando os dados são inválidos, sem tentar deduzir a intenção do autor. Consulte [Segurança](/pt-br/reference/security-and-errors/).

- **Hash (SHA-256).** Impressão digital do conteúdo de um arquivo. Permite detectar alterações.

## Desenvolvimento

- **Simulação e aplicação por hash (dry-run, hash-bound apply).** Primeiro o comando apresenta o plano de alterações e seu identificador; em seguida, aplica exatamente esse plano. Se as entradas mudarem, a aplicação é rejeitada. Consulte [SDK para desenvolvedores e agentes de IA](/pt-br/development/developer-sdk/).

- **Prévia (preview).** Compilação de uma página, região ou componente em `.docara-preview/` para revisão. Esse resultado não entra no site publicado: `verify-static` o rejeita. Consulte [Composição da interface](/pt-br/development/composition/#prévia).

- **Exemplo de referência (fixture).** Exemplo verificável de uma chamada de componente, usado nos testes para comparar o resultado com o esperado.

- **SDK e MCP.** Comandos para desenvolvedores e agentes de IA (`inspect`, `schema`, `scaffold`, `validate`, `preview`, `test` e `qa`) e um adaptador opcional que disponibiliza os mesmos comandos pelo protocolo MCP. Consulte [SDK para desenvolvedores e agentes de IA](/pt-br/development/developer-sdk/).
