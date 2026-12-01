---
tags: [instalação, instalar, install, primeiros-passos]
---

# Início rápido

Em quatro passos você transforma um diretório vazio em um site acessível por HTTP. Para compilar, use PHP 8.2 ou posterior com as extensões `ctype`, `dom`, `intl`, `json`, `libxml` e `mbstring`, além de Composer e Node.js 20 ou posterior. O site gerado é estático. Essas ferramentas são necessárias apenas no computador ou servidor de compilação.

## 1. Crie um projeto

Instale o pacote estável do Docara no diretório do novo projeto. O Composer o obtém no Packagist.

```bash
mkdir /path/to/my-docara
cd /path/to/my-docara
composer require simai/docara:^3.0
php vendor/bin/docara init .
```

O Composer registra a versão exata em `composer.lock`. O executável `vendor/bin/docara` pertence a esse projeto. `init` aceita um diretório vazio ou que contenha apenas os elementos verificados da instalação de `simai/docara`: `composer.json`, `composer.lock` e `vendor/`. Você também pode manter `.git/`, `.gitignore`, `.gitattributes`, `.DS_Store` e seu arquivo `AGENTS.md`. `init` os preserva.

O caminho pode ser absoluto ou relativo ao diretório atual. Se você omitir o caminho, `init` usará o diretório atual. Consulte as demais opções em [Modelos e ambiente](/pt-br/start/templates/).

## 2. Compile o diretório de produção

```bash
php vendor/bin/docara build production
```

O resultado estará em `build_production`.

## 3. Verifique o site estático

```bash
php vendor/bin/docara verify-static build_production
```

Prossiga quando o comando terminar com sucesso. O verificador examina as páginas, os links internos e seus fragmentos, os recursos, a busca, os planos resolvidos, o catálogo de componentes e a projeção do Framework.

## 4. Abra o site por HTTP

```bash
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Quando aparecer a linha:

```text
Server started on http://127.0.0.1:8000
```

Abra `http://127.0.0.1:8000` no navegador. Verifique se a página inicial do Docara carrega e se os links e os estilos funcionam. O servidor ocupa o terminal atual. Pressione `Ctrl+C` quando terminar.

Abra o site por HTTP. Ao abrir `build_production/index.html` usando `file://`, você não conseguirá verificar as rotas legíveis, `base_url`, a busca ou o carregamento de recursos.

## Edite uma página

1. Abra `content/en/index.md` (ou `content/ru/index.md` se tiver escolhido o modelo em russo).
2. Altere o título ou o texto.
3. Após a primeira compilação completa, execute `php vendor/bin/docara build production --page=/`.
4. Execute `verify-static` novamente.
5. Reinicie a visualização HTTP ou execute `serve production` sem `--no-build` para recompilar antes de servir o site.

Uma página Markdown comum dispensa arquivo JSON. A configuração do site fica em `docara.json`. Adicione um `section.json` para configurações herdáveis no diretório e um arquivo adjacente `<page>.page.json` para configurar uma única página. O modelo inclui esses arquivos como exemplos funcionais, mas eles são opcionais.

Use `--page` ao editar uma página Markdown existente cuja rota já esteja definida. Se adicionar, renomear ou excluir arquivos `.md` ou alterar rotas, menus, configurações globais ou o arquivo de bloqueio do Framework, faça uma compilação completa com `php vendor/bin/docara build production`.

O modelo define `default_locale`, um registro explícito de `locales`, `locale_routing` sem prefixo de idioma e um arquivo declarativo `redirects_file`. Para adicionar outro idioma, consulte [Site multilíngue](/pt-br/authoring/multilingual-site/). Para publicar outra versão da documentação, crie uma variante do site e um diretório de saída separados.

## O que guardar no Git

Guarde no repositório tudo o que `init` criar, inclusive `.docara/engine/`. Os comandos `docara update` e `docara upgrade` usam esses arquivos para verificar o projeto. Exclua dependências e resultados de compilação com um `.gitignore` como este:

```text
/vendor/
/build_*
/.docara-preview/
/.docara-qa/
/.docara/upgrades/
```

O diretório `build_production.docara/`, ao lado do site compilado, contém os relatórios necessários a `verify-static`. A regra `/build_*` exclui esse diretório e os arquivos de bloqueio `build_*.docara-lock`.

## Próximas leituras

- [Modelos e ambiente](/pt-br/start/templates/): quais arquivos `init` cria e como verificar a instalação
- [Arquivos do projeto](/pt-br/start/project-files/)
- [Como os componentes funcionam](/pt-br/start/component-model/)
- [Tutorial: sua primeira landing page](/pt-br/start/first-landing/)
- [Redação de páginas](/pt-br/authoring/)
- [Configurações do site](/pt-br/settings/)
- [Verificação da compilação](/pt-br/build/verify/)
- [Publicação e reversão](/pt-br/build/publish/)
- [Hospedagem do site](/pt-br/build/hosting/)
- [Compilação em CI](/pt-br/build/ci/)
