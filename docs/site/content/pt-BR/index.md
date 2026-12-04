:::hero {space=6 layout=centered padding=2xl effect=text-flow}
# Sites de documentação a partir de Markdown

O Docara transforma arquivos Markdown em um site estático com menus, busca, vários idiomas e verificação de links antes da publicação. Funciona no GitHub Pages e em qualquer serviço de hospedagem.

[Começar](/pt-br/start/quick-start/)

[Documentação](/pt-br/start/)
:::

::::grid {space=7 columns=3 gap=4}
:::card
### Documentação como código

```markdown
# Início rápido
Instale o pacote e crie o site.

1. composer require simai/docara
2. docara init .
```

O texto fica em arquivos Markdown junto ao projeto. Edite um arquivo para atualizar a página. O histórico fica no GitHub, e as alterações passam por pull requests.
:::

:::card
### Site estático pronto para publicar

:icon[check_circle]{scheme=success} Compilação do site\
:icon[check_circle]{scheme=success} Verificação dos links e da busca\
:icon[check_circle]{scheme=success} Publicação no GitHub Pages

Você pode compilar o site diretamente no GitHub e publicá-lo no GitHub Pages ou em outra hospedagem. Como são apenas arquivos, as páginas carregam rápido e dispensam servidor de aplicação e banco de dados. No GitHub Pages, a hospedagem também é gratuita.
:::

:::card
### Blocos prontos para usar

:badge[Passos]{size=1} :badge[Cartões]{size=1} :badge[Abas]{size=1} :badge[Diagramas]{size=1} :badge[Tabelas]{size=1}
:badge[Avisos]{size=1} :badge[Destaque]{size=1} :badge[Colunas]{size=1} :badge[Exemplos]{size=1}

Combine os blocos para criar referências, tutoriais e landing pages.
:::
::::

## Como funciona

::::grid {columns=3 gap=4}
:::card
### 1. Escreva em Markdown

```markdown
## Instalação
Execute no terminal:
`composer require simai/docara`
```

Cada página é um arquivo na pasta `docs/`. Os blocos também usam Markdown: `:::steps`, `:::tabs`, `:::card`.
:::

:::card
### 2. Envie para o GitHub

```bash
git commit -m "Adiciona a página de instalação"
git push
```

Use `git push` ou abra um pull request, como faria com o código.
:::

:::card
### 3. O site é atualizado automaticamente

```text
✓ Compilação   ✓ Verificação   ✓ GitHub Pages
```

O GitHub Actions compila e verifica o site antes de publicá-lo no GitHub Pages. Se a verificação falhar, a versão anterior continua disponível.
:::
::::

:::container {width=full space=7}
O arquivo de fluxo de trabalho pronto para o GitHub Actions está na seção
[Compilação em CI](/pt-br/build/ci/).
:::

## Blocos para montar uma página

Os exemplos abaixo são interativos. Alterne entre as abas para ver o Markdown que gera cada um.

:::::tabs
### Passos

::::example
```markdown
:::steps {current=2}
1. Crie o projeto.
2. Adicione as páginas.
3. Publique o site.
:::
```
::::

### Cartões

::::example
```markdown
::::grid {columns=3}
:::card
#### Markdown

As páginas são arquivos de texto com títulos e listas.
:::

:::card
#### JSON

Configuração do site, das seções e das páginas.
:::

:::card
#### PHP

Um só pacote do Composer compila e verifica o site.
:::
::::
```
::::

### Abas

::::example
````markdown
:::tabs
### Composer
```bash
composer require simai/docara:^3.0
```
### Arquivo compactado
Baixe o arquivo e extraia o conteúdo em um diretório vazio.
### Resultado
O site estará pronto no diretório de compilação.
:::
````
::::

### Código

::::example
`````markdown
````php {title="config/site.php" highlight=3 numbers}
return [
    'name' => 'Docara',
    'locale' => 'pt-BR',
];
````
`````
::::

### Terminal

::::example
`````markdown
````bash {layout=terminal}
composer require simai/docara:^3.0
php vendor/bin/docara init .
php vendor/bin/docara build production
````
`````
::::

### Árvore de arquivos

::::example
```markdown
:::tree
- content
  - pt-BR
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
::::

### Diagrama

::::example
```markdown
:::diagram {title="Publicação de uma página de documentação" label="O rascunho em Markdown segue para a compilação. Se passar nas verificações, a página é publicada. Caso contrário, os erros são corrigidos e o site é compilado novamente."}
flowchart LR
  draft[Rascunho em Markdown] --> build(Compilar o site)
  build --> check{Passou nas verificações?}
  check -->|sim| publish[Publicar]
  check -->|não| fix[Corrigir os erros]
  fix --> build
:::
```
::::

### Bloco expansível

::::example
```markdown
:::details
#### O que fazer se a compilação parar?

O Docara informa o código do erro, o arquivo e o que precisa ser corrigido. Edite o arquivo e execute a compilação novamente.
:::
```
::::

### Aviso

::::example
```markdown
:::alert {type=info}
#### Informação útil

Continue o trabalho normalmente.
:::
```
::::
:::::

## Para equipes e projetos de grande porte

::::grid {space=7 columns=3 gap=2}
:::card
:icon[translate]{size=2 container=square variant=tonal scheme=primary}

#### [Vários idiomas](/pt-br/authoring/multilingual-site/)

Cada idioma tem sua pasta. O Docara identifica traduções desatualizadas e permite publicar apenas as páginas em dia com o original.
:::

:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [Busca sem servidor](/pt-br/settings/search/)

O índice é gerado junto com o site. A busca funciona no navegador do leitor sem enviar as consultas a um servidor.
:::

:::card
:icon[dark_mode]{size=2 container=square variant=tonal scheme=primary}

#### [Preferências de leitura](/pt-br/settings/reader-preferences/)

O leitor escolhe o tema claro ou escuro, o tamanho da fonte e a largura do texto.
:::

:::card
:icon[fact_check]{size=2 container=square variant=tonal scheme=primary}

#### [Verificação antes da publicação](/pt-br/build/verify/)

Antes de publicar, o Docara verifica os links, os arquivos e a busca. Se algo falhar, a publicação é interrompida.
:::

:::card
:icon[package_2]{size=2 container=square variant=tonal scheme=primary}

#### [Instalação pelo Composer](/pt-br/build/update/)

O pacote PHP `simai/docara` tem sua versão fixada em `composer.lock`. Basta um comando para atualizar. Em caso de erro, a versão anterior é restaurada automaticamente.
:::

:::card
:icon[menu_book]{size=2 container=square variant=tonal scheme=primary}

#### [Documentação detalhada](/pt-br/start/)

Veja exemplos interativos de cada bloco, as opções de configuração e como compilar e publicar o site.
:::
::::

## Trabalhe com agentes de IA

O Docara funciona sem IA. Se você usa Claude Code ou Codex, instale a habilidade do Docara para que o agente conheça os blocos e as regras do site e possa verificar o resultado com uma compilação.

::::grid {columns=3 gap=2}
:::card
:icon[language]{size=2 container=square variant=tonal scheme=primary}

#### Tradução de páginas

O agente traduz o texto. O Docara verifica se a tradução preserva a estrutura da página e acompanha o original.
:::

:::card
:icon[drive_file_move]{size=2 container=square variant=tonal scheme=primary}

#### Migração de conteúdo

O agente transforma o README, a pasta `docs/` e suas anotações em páginas do Docara com menu e busca.
:::

:::card
:icon[edit_note]{size=2 container=square variant=tonal scheme=primary}

#### Criação de páginas a partir de uma descrição

Peça “Crie uma página de instalação com uma aba para cada sistema” e o agente montará a página com os blocos disponíveis.
:::
::::

:::container {width=full space=7}
[Como instalar a habilidade](/pt-br/start/ai-agent/). O agente compila e verifica o site.
Você decide quando publicar.
:::

## Perguntas frequentes

:::details {layout=lines}
### Preciso de um servidor e de um banco de dados?

Não. O site pronto contém arquivos estáticos HTML, CSS e JavaScript. PHP 8.2+, Composer e Node.js 20+ só são necessários onde o site é compilado, seja no seu computador ou no GitHub Actions.
:::

:::details {layout=lines}
### Posso criar outros tipos de página além de documentação?

Sim. Use os mesmos blocos para montar uma landing page, uma página de produto ou uma seção de exemplos. Para a página inicial, há o modelo pronto `landing`.
:::

:::details {layout=lines}
### Como atualizo o Docara?

Execute `php vendor/bin/docara upgrade`. O Docara primeiro compila e verifica o site com a nova versão em uma pasta separada. Só então substitui a versão anterior. Se houver erro, a instalação permanece como estava.
:::

:::details {layout=lines}
### É obrigatório usar IA?

Não. Você pode fazer tudo com os comandos habituais e um editor de arquivos. A habilidade para agentes de IA é opcional.
:::

:::details {space=7 layout=lines}
### Qual é a diferença entre Docara, VitePress e Docusaurus?

O Docara é instalado pelo Composer como um pacote PHP, em vez de usar o npm. Inclui busca, verificação de links antes da publicação e acompanhamento das traduções.
:::

:::surface {width=full tone=muted padding=xl space=0}
## Comece com uma frase ou três comandos

Peça ao agente para criar o site ou instale o Docara por conta própria. Você pode compilá-lo no seu computador ou no GitHub Actions.

:button[Pedir ao agente]{href=/pt-br/start/ai-agent/} :button[Início rápido]{href=/pt-br/start/quick-start/ variant=outline scheme=on-surface}
:::
