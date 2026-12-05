---
description: "Referência dos comandos do Docara para compilação, verificação, prévia, atualização e uso do SDK. Execute php vendor/bin/docara a partir do diretório do site."
---

# Comandos da CLI

Execute `php vendor/bin/docara` a partir do diretório do site que contém `docara.json` e `simai-framework.lock.json`. Tanto `docara` sem argumentos quanto `docara list` sem tipo mostram a lista de comandos. Use `docara --version` para consultar a versão instalada. Esta página omite as opções comuns do Symfony Console, como `--help`, `--quiet` e `--verbose`.

Nos comandos do SDK para desenvolvedores e agentes de IA, a opção `--json` retorna o resultado da operação em formato estável e legível por máquina, junto com um código de saída.

## `init`

```bash
php vendor/bin/docara init [path] [--template=minimal|showcase|set] [--lang=en|ru] [--set=<id>]
```

Cria um projeto em um diretório vazio ou que contenha apenas os arquivos locais verificados `composer.json`, `composer.lock` e `vendor/` com `simai/docara`. O caminho pode ser absoluto ou relativo. O padrão é usar o diretório atual.

- `--template` (`-t`): seleciona `minimal` (padrão, com página inicial e páginas sobre criação de conteúdo e componentes), `showcase` (catálogo de componentes, página de apresentação, guias aninhados e exemplos Smart do projeto) ou `set` (site de um conjunto de componentes do SIMAI Framework, com visão geral, instalação, componentes, demonstrações e alterações).
- `--lang` (`-l`): idioma do conteúdo inicial, `en` (padrão) ou `ru`. O modelo `showcase` só está disponível com `--lang=ru`. A combinação com `--lang=en` falha sem gravar arquivos.
- `--set`: com `--template=set`, informa o identificador do conjunto conforme o arquivo `set.json`, por exemplo, `view`. O padrão é `my-set`. O modelo inclui o identificador na linha de instalação e nos títulos. O primeiro caractere deve ser uma letra; os permitidos são letras latinas minúsculas, dígitos e hífens. Um identificador inválido causa um erro e nenhum arquivo é gravado.
- `--update` (`-u`): opção de proteção. O comando termina com erro, sem criar arquivos, e informa a sequência explícita de atualização: `update --verify`, depois `--dry-run` e, por fim, `--apply`.

## `build`

```text
php vendor/bin/docara build [environment] [--page=/public/url/]
```

O ambiente padrão é `local`. O diretório de saída é `build_<environment>`. Use `build production` para gerar a versão destinada à publicação. A compilação é atômica: em caso de erro, o resultado anterior é preservado.

Após a primeira compilação completa, use `--page` para atualizar rapidamente uma página existente:

```bash
php vendor/bin/docara build production --page=/pt-br/components/inline/badge/
```

O Docara verifica os registros aceitos da compilação completa, seleciona a rota antes de compilar as demais páginas e gera o HTML com o mesmo PageBuilder. A navegação e a busca são mantidas da compilação completa. Se adicionar, remover ou renomear páginas, alterar o menu, o `docara.json` ou o arquivo de bloqueio do SIMAI Framework, execute uma compilação completa sem `--page`.

Se `docara.json` definir `site_url`, a compilação também gera `sitemap.xml`, `robots.txt` e `llms.txt`, endereços absolutos de `canonical` e `hreflang` e tags Open Graph. Consulte [Endereço do site e mecanismos de busca](/pt-br/settings/site-address/).

## `verify-static`

```text
php vendor/bin/docara verify-static [directory] [--receipts=DIR]
```

Sem argumento, verifica `build_production`. Os registros da compilação são lidos do diretório vizinho `<directory>.docara/`. Use `--receipts` para indicar outro diretório, por exemplo, para verificar uma cópia já hospedada. A verificação lê o diretório estático, os registros e o manifesto sem executar o PHP do projeto. O resultado em JSON inclui `html_pages`, `local_references_checked` e a lista `broken`. Consulte [Verificação do resultado estático](/pt-br/build/verify/).

Nos sites com `site_url`, a verificação também lê `sitemap.xml`, `robots.txt` e `llms.txt`. Confere a validade dos arquivos, se todos os endereços ficam sob `site_url`, se cada URL do sitemap aponta para uma página compilada e indexável e se todas essas páginas aparecem no sitemap. Os erros são identificados por `reference: "@discovery-files"`.

## `portal-artifact`

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

Empacota a compilação de portal (seção `portal` em `docara.json`) de `build_<environment>` no arquivo `<product>-<version>-portal.tar.gz`, junto com seu `.sha256` e o registro `simai.io.portal-artifact`. Sem argumento, lê `build_production`. Sem `--output`, grava em `build_<environment>.portal/`. Antes de gravar, verifica em cada página o idioma, o título, a descrição, a URL `canonical` sob `site_url`, o link para o início do portal e o uso de um único par de versões do SIMAI Framework. Consulte [Compilação para um portal](/pt-br/build/portal/).

## `serve`

```text
php vendor/bin/docara serve [environment] [--host=localhost] [--port=8000] [--no-build]
```

Compila o ambiente escolhido e inicia o servidor integrado do PHP. A opção `--host` define o endereço (padrão `localhost`) e `--port` (`-p`) define a porta (padrão `8000`). Com `--no-build`, o servidor abre o diretório já compilado e verificado sem recompilar. Para encerrar, pressione `Ctrl+C`.

## `capabilities`

```bash
php vendor/bin/docara capabilities [--json]
```

Retorna a versão e a revisão exatas do Docara instalado, a versão de `docara.ai_contract`, os comandos e parâmetros disponíveis, os esquemas, os tipos do SDK, os registros, o acompanhamento e as opções de atualização e reversão. Os dados vêm da aplicação e do registro de esquemas ativos. Não há uma lista à parte para IA. Use `--json` para obter JSON.

## `doctor`

```bash
php vendor/bin/docara doctor [--json]
```

Verifica os contratos ativos do projeto: configuração, registros de componentes Smart, artefatos de design e vinculações, e catálogo de esquemas. Mostra a impressão digital de cada contrato. Use `--json` para obter JSON.

## `upgrade`

```bash
php vendor/bin/docara upgrade [path]
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.0.1 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
php vendor/bin/docara upgrade --rollback=<id|latest> --json
```

Quando você executa `upgrade` explicitamente, o comando seleciona e verifica uma versão patch ou minor estável compatível com a versão major atual e com a restrição do Composer. Antes de aplicar a mudança, executa o diagnóstico, a validação, a sincronização do motor, a compilação de produção e `verify-static`. Em caso de erro, restaura os arquivos de bloqueio, as dependências, o motor e a compilação verificada anteriores.

- `--check`: verifica se há uma atualização compatível.
- `--to`: define a versão estável exata de destino no formato `X.Y.Z`.
- `--dry-run`: prepara e salva um plano imutável e verificado.
- `--apply`: aplica o plano identificado pelo SHA-256 se as entradas continuarem iguais.
- `--rollback`: reverte a atualização aplicada pelo identificador ou por `latest`, sem precisar de rede.
- `--json`: apresenta o resultado em JSON.

O comando rejeita mudanças de versão major, referências móveis e planos desatualizados. Solicitar outra versão major retorna `MAJOR_UPGRADE_REQUIRED`. Consulte [Migração da versão 2.x para a 3.0](/pt-br/build/update/#migração-da-versão-2-x-para-a-3-0).

## `update`

```bash
php vendor/bin/docara update [path] --verify
php vendor/bin/docara update [path] --dry-run
php vendor/bin/docara update [path] --apply
php vendor/bin/docara update [path] --rollback=<id|latest>
```

Sincroniza o diretório `.docara/engine`, que pertence ao pacote, com a versão instalada. Se nenhuma ação for indicada, executa `--verify`. Só é possível especificar uma ação por vez.

- `--verify` verifica a propriedade dos arquivos e informa se houve alterações.
- `--dry-run` cria um plano vinculado ao hash e mostra as operações exatas. `--diff` é um alias.
- `--apply` aplica apenas um plano inalterado. Substitui de forma atômica o estado gerenciado pelo motor e salva os dados de reversão.
- `--rollback` verifica o manifesto e os hashes antes de restaurar o estado anterior do motor.
- `--adopt` só pode ser usado em uma simulação para adotar explicitamente um projeto sem manifesto de propriedade.
- `--json` fornece uma resposta estável e legível por máquina, além do código de saída.

A atualização nunca sobrescreve `content/**`, `assets/**`, `docara.json`, `section.json`, `.page.json`, os arquivos de idioma ou o `composer.lock` que pertence ao projeto consumidor.

## `list`

```bash
php vendor/bin/docara list [kind] [--json]
```

Sem tipo, lista os comandos. Com um tipo, enumera os objetos registrados no SDK: `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `fixture`, `state` ou `schema`. O tipo `page` lista os arquivos Markdown das páginas. Use `--json` para obter JSON.

```bash
php vendor/bin/docara list page --json
```

## `inspect`

```bash
php vendor/bin/docara inspect <kind> <id> [--json]
```

Mostra um objeto registrado, seu proprietário e sua procedência. Tipos: `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `schema`, `fixture` ou `state`. Use `--json` para obter JSON.

```bash
php vendor/bin/docara inspect page /pt-br/start/ --json
php vendor/bin/docara inspect source simai-framework:component.buttons --json
```

## `schema`

```bash
php vendor/bin/docara schema <kind> [--json]
```

Mostra o JSON Schema efetivo de uma parte do SDK: `smart`, `layout`, `view`, `section`, `block`, `binding`, `authoring`, `documentation-source`, `documentation-tracking`, `capabilities`, `upgrade-plan`, `upgrade-result`, `upgrade-journal` ou um nome de arquivo `*.schema.json`. Use `--json` para obter JSON.

## `validate`

```bash
php vendor/bin/docara validate <kind> [id] [--json]
```

Valida um projeto, página, fonte de documentação, componente Smart ou artefato de design com os mesmos serviços usados na compilação de produção. Tipos: `project`, `page`, `source`, `smart`, `layout`, `view`, `section` ou `block`. Use `--json` para obter JSON.

```bash
php vendor/bin/docara validate project --json
php vendor/bin/docara validate page /pt-br/start/ --json
```

O arquivo opcional `docara.authoring.json` atribui às páginas um dos perfis integrados: `landing`, `article`, `tutorial`, `how_to`, `reference` ou `explanation`. Sem o arquivo, a validação de perfil não se aplica. A verificação aponta lacunas estruturais mensuráveis e deixa as questões de conteúdo com o estado `review_required`. Ela não consulta IA nem altera o Markdown. Consulte [Perfis de página](/pt-br/authoring/page-profiles/).

## `scaffold`

```bash
php vendor/bin/docara scaffold page [<route>] --type=how_to --title="..." [--locale=pt-BR] [--json]
php vendor/bin/docara scaffold <kind> <id> [--locale=pt-BR] [--title="..."] \
  [--profile=how_to] [--source=<id>] [--entity=<key>] --dry-run [--json]
php vendor/bin/docara scaffold --apply=<plan-sha256> [--json]
```

Gera um plano de criação vinculado ao hash, que pode ser aplicado de forma explícita. Tipos: `smart`, `design` ou `page`. O `id` identifica o artefato ou a rota da página relativa ao idioma. Para páginas, sem `--dry-run`, o comando cria o Markdown imediatamente usando o modelo do tipo informado. Sem `<route>`, a rota é derivada do tipo e do título, por exemplo, `how-to/rotate-the-keys`. Consulte [Perfis de página](/pt-br/authoring/page-profiles/#nova-página-por-tipo).

- `--locale`: idioma configurado da página. O padrão é o idioma principal do site.
- `--title`: título da página.
- `--type`: tipo da página, equivalente a `--profile`.
- `--profile`: perfil integrado da página.
- `--template`: modelo de `docara.authoring.json`. A página recebe as seções na ordem do modelo. Consulte [Modelos de página](/pt-br/authoring/page-templates/).
- `--source`: identificador de uma fonte de documentação configurada.
- `--entity`: chave estável da entidade na fonte.
- `--dry-run`: gera um plano determinístico para revisão.
- `--apply`: verifica novamente as entradas e aplica o plano exato identificado pelo SHA-256.
- `--json`: apresenta o resultado em JSON.

```bash
php vendor/bin/docara scaffold page guides/new-page \
  --locale=pt-BR --title="Nova página" --profile=how_to --dry-run --json
php vendor/bin/docara scaffold --apply=<plan-sha256> --json
```

O gerador só cria arquivos Markdown que ainda não existem. Edite as páginas existentes diretamente e depois execute `validate`, a compilação e `verify-static`. Quando há uma fonte, o gerador extrai do contrato o título e a estrutura verificável, sem inventar APIs nem exemplos:

```bash
php vendor/bin/docara scaffold page /pt-br/components/new-component/ \
  --source=simai-framework --entity=component.new-component \
  --locale=pt-BR --profile=reference --dry-run --json
```

## `documentation`

```bash
php vendor/bin/docara documentation status [--source=<id>] [--kind=<kind>] [--status=<status>] [--json]
php vendor/bin/docara documentation accept --source=<id> --key=<key> \
  --route=<route> --example=<case>=<example-id> \
  --review=ai_verified|human_reviewed --dry-run [--json]
php vendor/bin/docara documentation accept --apply=<plan-sha256> [--json]
php vendor/bin/docara documentation linkage [--source=<id>] [--today=<yyyy-mm-dd>] [--json]
```

Ações: `status`, `accept` ou `linkage`. A configuração opcional `documentation_tracking` relaciona o Markdown e os exemplos compartilhados ao contrato público do projeto de origem.

- `--source`: identificador de uma fonte de documentação configurada.
- `--kind`: filtra pelo tipo de entidade.
- `--status`: filtra o relatório por estado.
- `--key`: chave estável da entidade na fonte.
- `--route`: rota pública da página no idioma original; não é necessário para uma fonte `page_sources`, cuja chave já é o endereço da página.
- `--example`: relaciona um caso obrigatório a um exemplo no formato `case=example/id`. A opção pode ser repetida.
- `--review`: `ai_verified` (padrão) ou `human_reviewed`.
- `--exclude-reason`: exclui uma entidade intencionalmente, com uma justificativa.
- `--dry-run`: cria um plano de aceitação vinculado ao hash.
- `--apply`: aplica o plano exato pelo SHA-256.
- `--today`: data de referência usada por `linkage` para verificar o prazo de uso dos nomes antigos.
- `--json`: apresenta o resultado em JSON.

Se a fonte definir `linkage`, a ação `linkage` compara as páginas com a versão do SIMAI Framework segundo o padrão `simai.linkage`. Identifica as páginas que descrevem componentes alterados desde `since` e cita o histórico de alterações. A compilação grava os mesmos dados em `build_<environment>.docara/framework-linkage.json` e prossegue mesmo quando encontra mudanças.

`status`, `validate` e a compilação apenas leem as entradas. A compilação gera o registro `build_<environment>.docara/documentation-status.json` e prossegue independentemente dos estados editoriais. A exceção é `documentation_tracking.strict_sections`: uma página `changed` ou `missing` em uma seção estrita interrompe a compilação, e `status` termina com código 1. Para alterar `documentation.lock.json`, é necessário aplicar um plano vinculado ao hash que continue inalterado.

```bash
php vendor/bin/docara documentation status --source=simai-framework --kind=component --json
php vendor/bin/docara documentation accept \
  --source=simai-framework --key=component.buttons \
  --route=/pt-br/components/buttons/ \
  --example=default=components/buttons/basic \
  --review=ai_verified --dry-run --json
```

## `translations`

```text
php vendor/bin/docara translations status [--locale=en] [--status=stale] [--kind=page|lang] [--check] [--json]
php vendor/bin/docara translations accept --locale=en --key=<key> --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --locale=en [--key=<key> ...] [--prefix=<prefix>] [--status=<status>] [--kind=page|lang] --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

Ações: `status` ou `accept`.

- `--locale`: idioma de destino.
- `--status`: filtra o relatório por estado. Para `accept`, aceita tudo o que aparece no relatório filtrado.
- `--kind`: `page` para páginas ou `lang` para chaves de `lang.json`. Sem `--kind`, `status` mostra os dois tipos e `accept` trabalha com páginas (`page`).
- `--key`: chave de tradução. Repita a opção para aceitar um conjunto de chaves.
- `--prefix`: aceita todas as chaves `unverified` e `stale` que começam com o prefixo, por exemplo, a seção `guide/`.
- `--review`: `ai_verified` (padrão) ou `human_reviewed`.
- `--exclude-reason`: exclui um par idioma/chave de forma intencional. É preciso informar uma justificativa.
- `--dry-run`: cria um plano de aceitação para revisão.
- `--apply`: aplica de forma atômica o plano exato identificado pelo SHA-256.
- `--check`: para `status`, termina com erro quando há um problema que impede o lançamento (chave duplicada, página sem origem, texto da interface sem tradução para o inglês). Para CI.
- `--json`: apresenta o resultado em JSON.

Um único `--key`, sem `--prefix` nem `--status`, cria o plano tradicional de uma chave, compatível com `--exclude-reason`. Várias chaves, um prefixo ou um estado geram um plano de conjunto. A lista `accepted` contém os itens `unverified` e `stale` que serão aceitos; `skipped` contém os itens selecionados em outros estados, que não serão alterados. Uma seleção vazia retorna `TRANSLATION_ACCEPT_SELECTION_EMPTY`.

Com `translation_tracking.mode: "publish-current"`, a compilação publica apenas as traduções atuais e lista as páginas e os textos pendentes. Consulte [Site multilíngue](/pt-br/authoring/multilingual-site/).

`status` apenas lê os arquivos-fonte e o arquivo de bloqueio. Com `translation_tracking` ativo, a compilação normal também gera `build_<environment>.docara/translation-status.json`. Os problemas encontrados são avisos e não fazem a compilação falhar. `--apply` modifica apenas o arquivo de bloqueio indicado e somente quando todos os hashes de entrada correspondem ao plano.

## `locale`

```text
php vendor/bin/docara locale add <código> [--default] [--label=<rótulo>] [--direction=ltr|rtl] [--dry-run] [--json]
```

Ação: `add`. Informe uma tag BCP 47 com um código de idioma de duas ou três letras, como `en`, `de` ou `fr-CA`.

- `--default`: define o idioma como principal (`default_locale`). É preciso já ter publicado `content/<código>/index.md` nesse idioma.
- `--label`: rótulo no seletor de idiomas. O padrão é o nome do idioma escrito no próprio idioma.
- `--direction`: `ltr` ou `rtl`. O padrão é a direção de escrita usual do idioma.
- `--dry-run`: mostra todas as alterações sem gravar arquivos.
- `--json`: apresenta o resultado em JSON.

O comando acrescenta o idioma a `docara.json`, cria `content/<código>/lang.json` e um rascunho da página inicial caso ainda não haja páginas, e ativa `translation_tracking`. Com `--default`, passa a usar endereços com prefixo e grava em `redirects.json` os redirecionamentos dos endereços antigos do idioma principal anterior. Todos os arquivos são gravados em uma única operação. Consulte [Site multilíngue](/pt-br/authoring/multilingual-site/).

## `atlas`

```bash
php vendor/bin/docara atlas [--json]
```

Mostra o Design Atlas determinístico gerado a partir dos registros admitidos: artefatos de design, componentes Smart com suas predefinições e vinculações com suas visualizações. Use `--json` para obter JSON.

## `preview`

```bash
php vendor/bin/docara preview <target> [--page=/route/] [--selector=<id>] [--json]
php vendor/bin/docara preview <target> --watch [--interval=250] [--max-cycles=0]
```

Renderiza uma prévia restrita com o mesmo fluxo de produção. Valores de `target`: `smart`, `region`, `layout` ou `page`.

- `--page`: rota pública que define o contexto de produção.
- `--selector`: identificador do componente Smart ou nome da região para restringir o alvo.
- `--json`: apresenta o resultado em JSON.
- `--watch`: acompanha as dependências do alvo usando apenas PHP.
- `--interval`: intervalo de verificação em milissegundos (padrão `250`).
- `--max-cycles`: número máximo de ciclos de observação. Com `0`, continua até ser interrompido.

## `test`

```bash
php vendor/bin/docara test <kind> <id> [--page=/route/] [--json]
```

Verifica e renderiza pelo PreviewKernel um exemplo de referência declarado de um componente Smart ou layout. Valores de `kind`: `smart` ou `layout`. Use `--page` para fornecer a rota pública que define o contexto de produção e `--json` para obter JSON.

## `qa`

```bash
php vendor/bin/docara qa report [--env=local] [--top=10] [--html] [--min-score=N] [--json]
php vendor/bin/docara qa review-packet [route] [--env=local] [--json]
php vendor/bin/docara qa <smart|region|layout> <id> --page=/route/ --dry-run [--json]
php vendor/bin/docara qa --finalize-reference=<draft> [--json]
php vendor/bin/docara qa --verify=<plan-sha256> [--json]
```

`qa report` verifica o site compilado em `build_<env>/` e atribui à documentação uma pontuação de 0 a 100. Mostra a pontuação total, as pontuações dos grupos e a lista de correções prioritárias, e grava `build_<env>.docara/quality-report.json`. Compile o site antes com o mesmo ambiente usando `build <env>`.

- `--env`: ambiente da compilação a verificar. O padrão é `local`.
- `--top`: quantidade de itens na lista «Fix first». O padrão é 10.
- `--html`: grava também `build_<env>.docara/quality-report.html`. Esse arquivo não é publicado.
- `--min-score`: ativa o modo estrito. Se a pontuação ficar abaixo do limite, o código de saída é 1 com `QUALITY_SCORE_BELOW_MINIMUM`. Sem a opção, vale `quality.min_score` de `docara.authoring.json`.

`qa review-packet` grava em `build_<env>.docara/review-packets/` perguntas para revisar o conteúdo de uma página (com endereço) ou de todo o site (sem endereço). Inclui o texto das páginas, o perfil e as fontes. Quem responde é uma pessoa ou um assistente de IA. Consulte [Qualidade da documentação](/pt-br/authoring/documentation-quality/).

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/bin/docara qa review-packet /pt-br/start/quick-start/ --env=production
```

Os tipos `smart`, `region` e `layout` permitem planejar ou verificar testes opcionais de navegador, acessibilidade (a11y) e apresentação visual, em uma prévia isolada que usa o mesmo fluxo de produção.

- `--page`: rota pública da página a verificar. É obrigatória com `--dry-run`.
- `--dry-run`: gera a prévia e cria um plano determinístico de cenários. Sem uma simulação com `--dry-run` e um `--page` preenchido, e sem `--verify` nem `--finalize-reference`, o comando retorna `QA_DRY_RUN_REQUIRED`.
- `--finalize-reference`: valida o rascunho salvo da referência e vincula o manifesto a um novo plano imutável.
- `--verify`: valida um relatório de QA externo com base no SHA-256 do plano.
- `--json`: apresenta o resultado em JSON.

## Primeira execução verificável

```bash
mkdir /path/to/site
cd /path/to/site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=ru
php vendor/bin/docara capabilities --json
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```
