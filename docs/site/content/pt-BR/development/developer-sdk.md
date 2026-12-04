---
title: "SDK para desenvolvedores e agentes de IA"
description: "Use os comandos do Docara para encontrar, criar, validar e visualizar componentes ou layouts do projeto, manualmente ou com um agente de IA."
tags: [development, sdk, smart, design, mcp, ai, safety]
---

# SDK para desenvolvedores e agentes de IA

O SDK reúne comandos para desenvolvedores e agentes de IA acrescentarem componentes ou layouts ao projeto preservando o Docara. As verificações e prévias usam os mesmos registros e o mesmo construtor de páginas da compilação normal. Assim, o que passa pela validação do SDK também pode ser compilado no site.

## Caminho rápido

Execute os comandos a partir da raiz do projeto:

```bash
docara capabilities --json
docara doctor
docara list smart
docara inspect smart ui.alert --json
docara schema smart --json

docara scaffold smart project.notice-card --dry-run
docara scaffold --apply=<plan_id>
docara validate smart project.notice-card
docara preview smart --page=/pt-br/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/pt-br/project-demos/ --json
```

`capabilities` é o primeiro comando que um agente de IA deve executar. Ele lista operações, parâmetros e esquemas da versão instalada do Docara. O agente deve consultar essa lista sem presumir que os recursos de outro projeto ou de uma versão mais recente estejam disponíveis.

Consulte o tutorial [“Primeiro componente do projeto”](/pt-br/start/first-component/) para criar o primeiro componente passo a passo.

## Passo a passo

A linha de comando, a saída `--json` e o MCP opcional recorrem aos mesmos serviços do Docara e seguem as mesmas regras de validação.

### 1. Descubra o que já existe

```bash
docara doctor --json
docara list smart --json
docara atlas --json
docara inspect smart project.install-builder --json
docara schema smart --json
```

Esses comandos apenas leem arquivos. A resposta inclui operação, objeto consultado, código do resultado, responsável, arquivo e posição de origem do valor, além de uma orientação.

### 2. Crie um plano e examine o resultado

```bash
docara scaffold smart project.notice-card --dry-run
docara preview smart --page=/pt-br/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/pt-br/project-demos/ --json
```

A execução de teste com `--dry-run` não grava arquivos. Ela mostra os caminhos e conteúdos propostos, os hashes dos arquivos atuais e o identificador de plano `plan_id`. A prévia usa o mesmo código da compilação para montar o fragmento da página em um diretório separado, fora do site.

Para obter o identificador do plano em um script, use `--json`:

```bash
PLAN_ID="$(docara scaffold smart project.notice-card --dry-run --json | php -r '$r=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); echo $r["data"]["plan_id"];')"
```

### 3. Aplique o plano

```bash
docara scaffold --apply="$PLAN_ID" --json
docara validate smart project.notice-card --json
```

Apenas o plano apresentado na execução de teste pode ser aplicado. Antes de gravar, o Docara confere novamente todos os hashes. O comando é interrompido sem alterar os arquivos quando:

- as configurações ou os arquivos mudaram desde a execução de teste;
- o arquivo já existe ou seu nome difere de um arquivo existente apenas em maiúsculas e minúsculas;
- o caminho sai do diretório do projeto por `..` ou por um link;
- a gravação afeta arquivos do Docara, o arquivo de lock, o resultado da compilação ou diretórios externos ao projeto.

### Quando uma operação é rejeitada

```text
SDK_WRITE_PATH_UNSAFE
source: .docara-preview
pointer: /operations/preview/output
suggestion: remove the unsafe symlink and repeat dry-run
```

Preserve o plano, o relatório e o comprovante de compilação. Corrija a causa nos arquivos do projeto, repita a busca e a execução de teste e obtenha um novo plano. Consulte os códigos e as correções em [“Erros das ferramentas de desenvolvimento”](/pt-br/reference/errors/developer/).

## O que explorar

`list`, `inspect` e `schema` trabalham com componentes (`smart`), layouts (`layout`), apresentações (`view`), seções (`section`), blocos (`block`), provedores (`provider`), dados de teste (`fixture`), estados (`state`) e esquemas (`schema`). A saída normal e `--json` são duas representações do resultado `docara.operation_result.v1`. Cada ocorrência tem código, nível, responsável, origem do valor, localização no arquivo e orientação estáveis.

`schema smart --json` retorna o esquema do arquivo `manifest.json` mantido pelo SIMAI Framework, sem alterações. O Docara aplica suas regras de admissão `docara.smart_admission.v1` sobre esse esquema e mantém o mesmo formato. Portanto, é possível validar diretamente o `manifest.json` do projeto inicial com o esquema.

`inspect smart` descreve da mesma maneira componentes do Framework, do Docara e do projeto. O formato é `sf.smart_artifact_abi` na versão `1.0.0`. Os campos `provider_adapter` e `template_abi` indicam como o provedor integrou o componente. O nome antigo `sf5.smart.artifact.v1` permanece disponível apenas como alias (`storage_compatibility_alias`).

## O que o SDK pode gravar

`scaffold` cria apenas arquivos novos em `smart/` ou `design/`. Ele preserva componentes existentes, `src/`, `resources/`, `content/`, `assets/`, o arquivo de lock, a saída da compilação e outros repositórios. Caminhos que saem do diretório por `..`, links simbólicos ou físicos, namespaces duplicados e planos desatualizados são rejeitados.

O esqueleto do componente segue o formato de componentes Smart do SIMAI Framework 5. O esqueleto de apresentação cria um layout, sua view, uma seção, sua view e um bloco, todos vinculados. Os arquivos criados passam pela validação e podem ser selecionados no JSON da página. Edite-os respeitando seus esquemas.

## Verificação visual

```bash
docara qa smart ui.dropdown --page=/pt-br/project-demos/ --dry-run --json
```

O comando gera uma prévia separada e um plano de capturas para telas largas e estreitas, tema claro e escuro e escrita da esquerda para a direita e da direita para a esquerda. O plano indica o objeto da captura: componente, região ou layout inteiro.

Siga estes três passos:

1. O executor de navegador, ferramenta opcional de desenvolvimento, captura um rascunho da referência visual.
2. `docara qa --finalize-reference=<número-do-rascunho>` verifica as capturas e aprova a referência. Seu identificador abrange página, cenários, caminhos das capturas e o hash de cada imagem.
3. O executor captura o estado atual, e `docara qa --verify=<número-do-plano>` o compara com a referência.

A verificação exige capturas de todos os cenários, sem falhas de acessibilidade, erros no console, rolagem horizontal nem diferenças em relação à referência. O Docara recalcula as diferenças com base nas imagens, em vez de aceitar apenas o parecer do relatório.

Para `test layout` e `qa layout`, a página em `--page` precisa usar o layout indicado. Caso contrário, o comando para com `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` ou `QA_LAYOUT_CONTEXT_MISMATCH` em vez de substituir a página por outra semelhante.

## MCP para agentes de IA

Inicie o servidor MCP local separadamente:

```bash
php vendor/simai/docara/tools/mcp-docara/server.php
```

Ele expõe ao agente as mesmas operações: `capabilities`, `doctor`, `list`, `inspect`, `schema`, plano, `validate`, `test` e `qa`, reutilizando a validação e a saída existentes. Por padrão, o servidor opera em modo de leitura. Para permitir que o agente aplique um plano, revise-o e reinicie o servidor com `--allow-writes`. Mesmo assim, a gravação fica limitada ao diretório do projeto e ao `plan_id` exato. O MCP é uma ferramenta do desenvolvedor. O site não depende dele.

## Quando é necessária a compilação completa

Valide alterações em uma página existente recompilando apenas essa página. Adicionar, renomear ou excluir páginas, alterar configurações comuns, `lang.json` ou registros exige recompilar o site inteiro para atualizar menu, busca e comprovantes em conjunto.
