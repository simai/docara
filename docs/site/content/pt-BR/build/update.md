---
description: "Como atualizar o Docara com upgrade, verificar a versão candidata e reverter sem rede. Inclui o comando update de baixo nível e a migração manual da versão 2.x para a 3.0."
tags: [atualização, upgrade, update, reversão, rollback, migração-3]
---

# Atualização do Docara

Para uma atualização normal, execute explicitamente um único comando no projeto. O Docara não se atualiza em segundo plano nem acessa a rede durante build ou serve.

## Atualização normal

```bash
git status --short
php vendor/bin/docara upgrade
```

O Docara automaticamente:

1. verifica o ambiente local do Composer, o PHP, a propriedade dos arquivos, o arquivo de bloqueio do Framework e transações pendentes;
2. escolhe a versão estável secundária ou de correção mais recente dentro da versão principal atual e das restrições de `composer.json`;
3. compila um candidato separado em `.docara/upgrades/<id>/`;
4. usa a versão candidata para executar `doctor`, `validate project`, a sincronização do motor, a compilação de produção e `verify-static` em uma cópia isolada do projeto;
5. confere novamente os hashes de todas as entradas;
6. substitui as dependências, o motor e a compilação verificada apenas após a aprovação nas verificações.

Se qualquer passo falhar, o Docara restaura localmente `composer.lock` e `vendor/` originais, o motor e a última compilação verificada. O Markdown, os exemplos, os recursos, as configurações, as traduções, as fontes de Smart e design e o arquivo de bloqueio do Framework são preservados.

## Verificação e plano exato

```bash
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.6.0 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
```

`--to` aceita apenas uma versão estável exata de `X.Y.Z`. Ramos, `dev`, `latest`, intervalos e versões de pré-lançamento são rejeitados. A versão precisa pertencer à série principal atual e atender à restrição do Composer do projeto. Alterar `composer.json`, `composer.lock`, o motor, o conteúdo, os exemplos, os recursos, a configuração, o arquivo de bloqueio do Framework ou a compilação verificada anterior invalida o plano.

## Reversão sem acesso à rede

```bash
php vendor/bin/docara upgrade --rollback=latest
# Ou o rollback_id exato retornado por apply
php vendor/bin/docara upgrade --rollback=<id>
```

Antes da aplicação, as duas versões das dependências são salvas localmente. A reversão dispensa Packagist e outros serviços externos. Se o runtime tiver mudado após a aplicação, a reversão automática para para preservar o trabalho posterior.

## Nova versão principal

Uma nova versão principal exige migração manual. `upgrade` só atualiza dentro da mesma série principal. Solicitar outra, como `upgrade --to=3.0.0` em um projeto no Docara 2.x, retorna `MAJOR_UPGRADE_REQUIRED`. Consulte o procedimento em [Migração da versão 2.x para a 3.0](#migração-da-versão-2-x-para-a-3-0).

## Projeto antigo sem manifesto de propriedade

O motor anterior não é removido nem movido automaticamente. Se o projeto já tiver documentação, mas ainda não possuir `.docara/engine`, crie uma vez o runtime local do projeto e aceite explicitamente o motor administrado pelo pacote:

```bash
composer require simai/docara:^3.0
php vendor/bin/docara capabilities --json
php vendor/bin/docara update --dry-run --adopt --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --verify --json
php vendor/bin/docara upgrade --check --json
```

Antes de `--apply`, revise as operações da simulação. O aceite cria somente `.docara/engine` sob controle do pacote. O Markdown, as configurações, os exemplos e os recursos são preservados. Se `upgrade` for executado antes do aceite, o Docara retornará `UPGRADE_ENGINE_ADOPTION_REQUIRED` e indicará o mesmo procedimento. Depois do aceite, use `upgrade` para as próximas atualizações compatíveis.

## `update` de baixo nível

`update` permite sincronizar apenas o `.docara/engine` administrado pelo pacote, a partir da versão exata já escolhida e de um manifesto de propriedade verificável:

```bash
php vendor/bin/docara update --verify --json
php vendor/bin/docara update --dry-run --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --rollback=latest
```

Sem uma opção de ação, `update` executa `--verify`. Não chama o Composer nem modifica o arquivo de bloqueio de dependências. Evite editar `.docara`, `vendor/` ou `build_production` manualmente. `--dry-run` e `--apply` estão vinculados a um plano imutável identificado por hash.

`init --update` não abrevia o processo: o comando está desativado e termina com um erro que indica a sequência `update --verify`, depois `--dry-run` e, por fim, um `--apply` explícito.

## Migração da versão 2.x para a 3.0

O Docara 3.0 inicia uma nova série principal. Migre projetos 2.x manualmente com os passos abaixo. O procedimento preserva Markdown, configurações, traduções e recursos do projeto.

### O que mudou

#### O pacote inclui o Framework

O Docara 3.0 inclui uma versão fixada do SIMAI Framework do repositório público `simai/ui` (Core em `distr/` e Smart em `distr/smart/`, no mesmo commit), com o runtime de Composition Recipe. As revisões são `ui-82fc0ba882ba` nas versões 3.0.0–3.0.5, `ui-25beeb814ae8` em 3.1.0–3.5.0, `ui-32c7a64e4575` em 3.6.0–3.9.1, `ui-7153f7a9c092` em 3.10.0–3.11.1, `ui-c3015f76bcc2` em 3.12.0–3.12.2, `ui-2a671352d67b` em 3.13.0–3.13.1, `ui-b4a77681f0a7` em 3.14.0–3.14.2, `ui-7fb26d395af2` em 3.14.3, `ui-141822273efe` em 3.15.0–3.17.0, `ui-dc9fc39aeb26` em 3.18.0–3.19.0, `ui-73df5d1b4d4c` em 3.20.0, `ui-da57c86bfa12` em 3.21.0–3.22.0 e `ui-23a7f858ed53` nas versões posteriores. A compilação dispensa uma cópia separada do Framework e variáveis de ambiente: você pode retirar `DOCARA_SIMAI_UI_ROOT` e `SIMAI_UI_ROOT` do ambiente de compilação e da CI. Essas variáveis continuam opcionais para usar outra distribuição compatível com a mesma especificação Recipe.

O computador de compilação ainda precisa do Node.js 20+ para executar o runtime de Recipe. Se `node` não estiver no `PATH`, defina `DOCARA_NODE_BINARY`. O site gerado continua estático.

#### Arquivo de bloqueio do Framework no projeto

- O arquivo de bloqueio `simai-framework.lock.json` fornecido com o Docara 2.18 funciona sem alterações com a versão incluída no pacote.
- Um arquivo de bloqueio que indique uma revisão anterior de Smart faz a compilação usar a cópia portátil antiga de Smart. Para usar a versão incluída no pacote, substitua o arquivo de bloqueio do projeto pelo fornecido no pacote: `vendor/simai/docara/stubs/portable/simai-framework.lock.json`.

#### Componentes `sf-admin-menu` e `sf-table`

A distribuição livre do SIMAI Framework deixou de incluir `sf-admin-menu` e `sf-table`, que passaram para o pacote comercial de componentes SIMAI. Atualize as páginas que os utilizam. Por exemplo, substitua `sf-table` por uma tabela Markdown comum (consulte [Tabela Markdown](/pt-br/authoring/markdown/#tabelas)).

#### Novo projeto e linha de comando

- `docara init` aceita `--template=minimal|showcase` e `--lang=en|ru`. O modelo padrão é `minimal` em inglês: página inicial, página de redação e página de componentes, em um único idioma e com rotas sem prefixo. Use `init . --template=showcase --lang=ru` para criar o catálogo de componentes. Consulte [Início rápido](/pt-br/start/quick-start/).
- `docara` sem argumentos e `docara list` sem um tipo mostram a lista de comandos. `docara --version` mostra a versão. A lista completa está em [referência da CLI](/pt-br/reference/cli/).

#### Resultado da compilação

- Os recursos compartilhados são publicados uma única vez em `<base_url>_docara/`, sem duplicação em cada prefixo de idioma como `/ru/_docara/`.
- As strings integradas que o Docara escreve nas páginas seguem o idioma da página: títulos das tabelas da referência de esquemas, texto do índice Atlas, título padrão de `internal_preview` e legenda do exemplo no modelo. Os idiomas sem textos integrados próprios usam os valores em inglês.
- Os metadados do catálogo de componentes (`_docara/component-catalog.json`, campo `metadata` dos registros) contêm `release`, a versão do Docara, e os links `source_url` e `history_url` para a tag de lançamento. Os campos `revision`, `author` e `changed_at` foram removidos. Atualize ferramentas externas que ainda os leiam.

#### Requisitos

O `composer.json` do pacote exige PHP 8.2+ e as extensões `ctype`, `dom`, `intl`, `json`, `libxml` e `mbstring`. O Composer recusa a instalação do Docara 3.0 se faltar alguma extensão.

### Etapas da migração

Execute os passos no diretório do projeto.

#### 1. Salve o estado atual

```bash
git status --short
```

Faça commit ou guarde as alterações em andamento e preserve o último `build_production` verificado para poder restaurá-lo.

#### 2. Instale o Docara 3.0

```bash
composer require simai/docara:^3.0 -W
```

`-W` permite que o Composer atualize as dependências do Docara junto com o pacote.

#### 3. Sincronize o motor do projeto

```bash
php vendor/bin/docara update --verify
php vendor/bin/docara update --dry-run
php vendor/bin/docara update --apply
```

`--verify` verifica a propriedade dos arquivos, `--dry-run` mostra as operações exatas e `--apply` atualiza atomicamente o `.docara/engine` administrado pelo pacote de acordo com o plano. O conteúdo, `docara.json` e as configurações de seções e páginas são preservados. Se ainda não houver manifesto de propriedade, execute a simulação com `--adopt` (consulte [Projeto antigo sem manifesto de propriedade](#projeto-antigo-sem-manifesto-de-propriedade)).

#### 4. Verifique o arquivo de bloqueio do Framework

Verifique o valor de `runtime.pair_id` em `simai-framework.lock.json`:

```bash
php -r 'echo json_decode(file_get_contents("simai-framework.lock.json"), true)["runtime"]["pair_id"], PHP_EOL;'
```

Os valores `ui-23a7f858ed53` (versão atual), `ui-da57c86bfa12` (Docara 3.21.0–3.22.0), `ui-73df5d1b4d4c` (Docara 3.20.0), `ui-dc9fc39aeb26` (Docara 3.18.0–3.19.0), `ui-141822273efe` (Docara 3.15.0–3.17.0), `ui-7fb26d395af2` (Docara 3.14.3), `ui-b4a77681f0a7` (Docara 3.14.0–3.14.2), `ui-2a671352d67b` (Docara 3.13.0–3.13.1), `ui-c3015f76bcc2` (Docara 3.12.0–3.12.2), `ui-7153f7a9c092` (Docara 3.10.0–3.11.1), `ui-32c7a64e4575` (Docara 3.6.0–3.9.1), `ui-25beeb814ae8` (Docara 3.1.0–3.5.0), `ui-82fc0ba882ba` (Docara 3.0.0–3.0.5) e `ui-4f5e5067afeb-smart-7d932ed51408` (arquivo de bloqueio do Docara 2.18) compilam com a distribuição incluída no pacote. Para outros valores, substitua o arquivo de bloqueio:

```bash
cp vendor/simai/docara/stubs/portable/simai-framework.lock.json simai-framework.lock.json
```

#### 5. Localize os componentes removidos

```bash
grep -rn "sf-admin-menu\|sf-table" content
```

Altere as páginas identificadas.

#### 6. Remova as variáveis do Framework

Remova `DOCARA_SIMAI_UI_ROOT` e `SIMAI_UI_ROOT` do ambiente de compilação e da CI se apontavam para uma cópia do Framework usada apenas para compilar.

#### 7. Compile e verifique

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Abra `http://127.0.0.1:8000` e confira a página inicial, uma página aninhada, a busca, a troca de tema e as páginas com componentes. Depois, publique o diretório conforme [Hospedagem do site](/pt-br/build/hosting/) e [Publicação e reversão](/pt-br/build/publish/).

Para as próximas atualizações compatíveis da série 3.x, execute `php vendor/bin/docara upgrade`.

## Veja também

- [Publicação e reversão](/pt-br/build/publish/)
- [Códigos de erro de atualização](/pt-br/reference/errors/upgrade/)
- [Comando upgrade](/pt-br/reference/cli/)
