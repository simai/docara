# Arquivos do projeto

Um projeto novo contém três arquivos JSON no diretório raiz, um diretório de páginas e um arquivo interno que lista os arquivos administrados pelo Docara.

## Estrutura do projeto

```text
docara.json
redirects.json
simai-framework.lock.json
assets/
  logo.svg
  logo-dark.svg
  favicon.svg
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
content/
  pt-BR/
    lang.json
    section.json
    index.md
    guides.md
    guides/
      section.json
      install.md
      install.page.json  # composição opcional desta página
translations.lock.json  # estado aceito das traduções (opcional)
.docara/
  engine/
    ownership.json
```

## Configuração do site, das seções e das páginas

`docara.json` define a configuração geral e indica o arquivo `redirects_file`. `redirects.json` associa endereços internos antigos a seus destinos. Você pode omitir o campo e o arquivo se não precisar preservar os endereços anteriores. Cada `section.json` se aplica ao diretório em que se encontra e a seus subdiretórios. Crie-o apenas quando esse ramo exigir configurações próprias.

O arquivo opcional `<page>.page.json` configura uma única página. `install.md` compila sem `install.page.json` e herda as configurações do site e das seções superiores. Use JSON apenas para alterar a rota, o layout, a navegação, a composição ou outro comportamento da página. Defina `title`, `description`, `tags`, `draft` e `translation_key` nos metadados iniciais do Markdown.

Prefira uma estrutura plana: `content/pt-br/guides.md` corresponde à rota `/pt-br/guides/`, e o diretório adjacente `content/pt-br/guides/` contém as páginas filhas e o arquivo `section.json`. O Docara também aceita `content/pt-br/guides/index.md`. Se criar as duas variantes, a compilação será interrompida com `PAGE_SOURCE_ROUTE_AMBIGUOUS`.

Use o mesmo nome, `section.json`, em todos os níveis, sem sublinhado inicial. Se um projeto antigo ainda contiver `_section.json`, renomeie-o: a compilação para com `SECTION_DESCRIPTOR_LEGACY_NAME` para evitar a perda de configurações.

## O que o Docara gera

`build_local` e `build_production` contêm os resultados das compilações. O diretório interno `_docara` também é gerado durante a compilação.

`.docara/engine` contém os arquivos administrados pelo pacote Docara. `ownership.json` lista esses arquivos. Durante uma atualização, o Docara guarda temporariamente o plano e os pacotes verificados para permitir a reversão. Deixe esses arquivos sob o controle do Docara.

## Arquivos sob seu controle

`content`, `assets`, os arquivos JSON do diretório raiz e `composer.lock` pertencem ao projeto e são preservados nas atualizações do Docara.

- `examples/` contém o código-fonte dos exemplos interativos. Um diretório de exemplo pode ser compartilhado entre várias páginas e idiomas.
- Só o comando protegido `translations accept` modifica `translations.lock.json`. Consultar o estado das traduções ou compilar o site preserva seu conteúdo.
- O diretório raiz `assets/` é adequado para logotipos e o favicon. As imagens das páginas podem ficar junto ao Markdown. Configure os caminhos dos recursos de marca em `docara.json`. O Docara os verifica antes de limpar a compilação anterior.

Continue em [Configuração e herança do site, das seções e das páginas](/pt-br/settings/levels-and-inheritance/).
