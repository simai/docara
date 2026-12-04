---
description: Modelos minimal, showcase e set do comando init, arquivos gerados, requisitos do ambiente de compilação e verificação da instalação.
tags: [init, modelo, projeto-inicial]
---

# Modelos e ambiente

O comando `init` do [início rápido](/pt-br/start/quick-start/) cria um projeto a partir de um modelo. Veja como escolher o modelo, conhecer os arquivos que ele gera e preparar o ambiente de compilação.

## Escolha um modelo

`init` aceita duas opções principais: `--template` (`-t`) seleciona o modelo e `--lang` (`-l`) o idioma do conteúdo. A opção padrão é `--template=minimal --lang=en`, um pequeno site funcional em inglês. Escolha o modelo na primeira execução de `init` ([passo 1 do início rápido](/pt-br/start/quick-start/#1-crie-um-projeto)). Se o projeto já existir, `init` será interrompido.

```bash
# Site pequeno em inglês (padrão)
php vendor/bin/docara init .

# O mesmo site em russo
php vendor/bin/docara init . --lang=ru

# Catálogo de componentes, landing page, guias aninhados e exemplos Smart
php vendor/bin/docara init . --template=showcase --lang=ru

# Site do conjunto de componentes do SIMAI Framework com o identificador "view"
php vendor/bin/docara init . --template=set --set=view --lang=ru
```

| Modelo | Conteúdo | Idiomas |
| --- | --- | --- |
| `minimal` | Página inicial, página de redação (Markdown, código, tabelas e `:::example`) e página de componentes (aviso, botão e componente JSON `:::ui.button`) | `en`, `ru` |
| `showcase` | Catálogo de componentes, landing page, guias aninhados e exemplos Smart do projeto | `ru` |
| `set` | Site de um conjunto de componentes do SIMAI Framework: visão geral, integração, componentes, demonstrações e alterações | `en`, `ru` |

O modelo `showcase` está disponível apenas em russo. Com `--template=showcase --lang=en`, o comando retorna um erro sem gravar arquivos.

## Site de um conjunto de componentes

O modelo `set` gera a documentação de um conjunto de componentes do SIMAI Framework. O menu inclui estas cinco seções na ordem indicada:

| Seção | Página | O que personalizar |
| --- | --- | --- |
| Visão geral | `index.md` | A tabela de componentes e a licença |
| Integração | `connection.md` | A tabela de versões. O trecho de integração já contém o identificador do conjunto |
| Componentes | `components/` | Uma página por componente no lugar do exemplo `first-component.md` |
| Demonstrações | `demos/` | As páginas com telas feitas a partir dos componentes |
| Alterações | `changes.md` | Uma seção por versão do conjunto |

`--set` é o identificador no arquivo `set.json` do conjunto, por exemplo, `view`. O modelo o insere em `data-sf-sets`, em `SF_BOOT_CONFIG` e nos títulos. Se você o omitir, o padrão será `my-set`. Se contiver maiúsculas ou espaços, `init` rejeitará o valor sem gravar arquivos. Em vez dos quatro diretórios habituais por tipo de página, `docara.authoring.json` atribui um tipo a cada seção: a visão geral é uma landing page, os componentes e as alterações são referências e a integração e as demonstrações são artigos.

Se o pacote do conjunto estiver fixado em `simai-framework.lock.json`, o bloco `shell.set-passport` da região `footer` adicionará os dados da versão ao rodapé de cada página. Consulte [Dados do conjunto de componentes no rodapé](/pt-br/settings/layout-and-regions/#dados-do-conjunto-de-componentes-no-rodapé).

## Ambiente de compilação

O Docara inclui uma distribuição fixada do SIMAI Framework e o ambiente de execução de Composition Recipe. Você não precisa de uma cópia separada do Framework nem de variáveis de ambiente para localizá-la.

O Node.js precisa estar disponível pelo comando `node`. Se estiver instalado em outro local, defina `export DOCARA_NODE_BINARY=/ruta/a/node` no ambiente de compilação, inclusive para verificações automáticas e atualizações do Docara.

Para verificar a instalação sem compilar, use dois comandos: `capabilities` mostra a versão e os recursos disponíveis, e `doctor` verifica o estado dos contratos do projeto.

```bash
php vendor/bin/docara capabilities --json
php vendor/bin/docara doctor --json
```

## Atualização

Atualize o Docara com `php vendor/bin/docara upgrade`. Para voltar à última versão verificada, execute `php vendor/bin/docara upgrade --rollback=latest`. Consulte o procedimento e as verificações em [Atualização do Docara](/pt-br/build/update/).

## Arquivos criados pelo modelo

O modelo `minimal` com `--lang=ru` cria estes arquivos:

```text
docara.json
docara.authoring.json
AGENTS.md
composer.json
composer.lock
vendor/
redirects.json
simai-framework.lock.json
assets/
contracts/
.docara/
  engine/
content/
  ru/
    section.json
    lang.json
    index.md
    index.page.json
    writing.md
    writing.page.json
    components.md
    components.page.json
    getting-started/
    how-to/
    reference/
    explanation/
```

Com `--lang=en`, o conteúdo fica em `content/en/`. O site tem um só idioma e as rotas não usam prefixo de idioma: `/`, `/writing/` e `/components/`.

Os quatro diretórios organizam a documentação por tipo de página: tutorial, guia prático, referência e explicação. Cada um contém um exemplo curto que você pode substituir pelo seu conteúdo. `docara.authoring.json` ativa a validação dos tipos de página. `AGENTS.md` descreve as mesmas convenções para agentes de IA. Consulte [Perfis de página](/pt-br/authoring/page-profiles/).

## Veja também

- [Arquivos do projeto](/pt-br/start/project-files/): função de cada arquivo e diretório
- [Comandos da CLI](/pt-br/reference/cli/): todas as opções de `init`, `capabilities` e `doctor`
