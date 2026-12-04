# Solução de problemas

Identifique o sintoma, corrija o Markdown ou o JSON de origem e compile novamente. Os arquivos em `build_local` e `build_production` são substituídos na próxima compilação.

Se a compilação ou outro comando exibir um código entre colchetes, como
`[FRONT_MATTER_KEY_UNKNOWN]`, procure-o na
[referência de códigos de erro](/pt-br/reference/errors/) para identificar a causa e a solução.

## O Composer não encontra a versão 3.x

A mensagem `Root composer.json requires simai/docara ^3.0, found simai/docara[... v2.18.2] but it does not match the constraint` indica que o Composer encontra apenas a série 2.x. O Docara 3.x está no Packagist. Em geral, isso ocorre quando o cache de metadados do Composer está desatualizado ou quando `repositories` em `composer.json` aponta para o repositório antigo. Remova essa entrada, limpe o cache e repita a instalação:

```bash
composer clear-cache
composer require simai/docara:^3.0
```

## O Composer solicita uma extensão do PHP

Uma mensagem como `simai/docara requires ext-intl * -> it is missing from your system` indica que falta uma extensão do PHP. O Docara usa `ctype`,
`dom`, `intl`, `json`, `libxml` e `mbstring`. Instale a extensão para a
versão indicada por `php -v` e verifique se aparece em `php -m`.

## `init` não permite criar o projeto

`Initialization requires an empty target directory` indica que o diretório
já contém arquivos. `init` aceita um diretório vazio ou que contenha apenas
`composer.json`, `composer.lock` e `vendor/` após a execução de `composer require`. Também aceita
`.git/`, `.gitignore`, `.gitattributes` e `.DS_Store`. Crie o projeto em outro diretório ou mova os arquivos não relacionados.

`Detected an existing Docara project` indica que o projeto já existe. Para
atualizar os arquivos internos, use `docara update`. Para mudar de versão, use `docara upgrade`. Consulte [Atualização do Docara](/pt-br/build/update/).

## A compilação não encontra o Node.js

O código `COMPOSITION_RECIPE_RUNTIME_REQUIRED` indica que `node` não foi encontrado. A compilação executa o código de composição de páginas do SIMAI Framework com Node.js 20 ou posterior. Instale o Node.js ou indique o caminho:

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

Só a máquina de compilação precisa do Node.js. O site publicado serve arquivos estáticos.

## A validação do JSON interrompe a compilação

Localize na mensagem o nome do arquivo, o ponteiro JSON e o código
`SCHEMA_VALIDATION_FAILED`.

1. Verifique as vírgulas, as aspas e o tipo do valor.
2. Procure o campo na [referência de esquemas](/pt-br/reference/schemas/).
3. Remova os campos desconhecidos em vez de guardá-los para depois.
4. Execute `php vendor/bin/docara build local` novamente.

Se alterou uma seção, verifique o `section.json` mais próximo. Para configurações de uma página, verifique o arquivo `<page>.page.json` correspondente.

O código `SECTION_DESCRIPTOR_LEGACY_NAME` indica que foi encontrado o nome antigo
`_section.json`. Renomeie o arquivo indicado no erro para `section.json`.
Mantenha apenas `section.json`, o único nome aceito. Consulte os demais [códigos gerais](/pt-br/reference/errors/#códigos-gerais) de validação de arquivos.

## A página abre sem estilos

Abra a visualização por HTTP em vez de carregar o HTML com `file://`:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Na aba Rede do navegador, verifique se os arquivos CSS e JS do Core da revisão fixada e os arquivos locais de `_docara/framework` são carregados. Se configurar a raiz de documentos no ServBay ou em outro servidor, aponte para `build_local` ou `build_production` em vez do diretório de origem do projeto.

## A versão anterior continua aparecendo após uma alteração

`--no-build` mostra deliberadamente um resultado já compilado. Interrompa a visualização
com `Ctrl+C` e execute `serve` sem essa opção:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Se o Docara pedir confirmação para limpar o diretório de destino e você recusar, a visualização não será iniciada. Isso evita exibir uma compilação anterior sem aviso.

## Uma rota aninhada ou um componente retorna erro 404

Use `docara serve` para a visualização local. Seu roteador de leitura aceita endereços legíveis e identificadores com pontos, como
`/components/blocks/alert/`.

Em um servidor externo, configure a resolução habitual de diretórios para `index.html`. Evite reescrever URLs para PHP ou direcionar requisições aos arquivos Markdown de origem.

## Um componente foi rejeitado

Procure o identificador exato na [referência de componentes](/pt-br/components/):

- Um componente `supported` inclui uma chamada funcional e um exemplo interativo.
- Um registro indisponível informa a causa, uma alternativa segura e a condição de admissão.
- Remova as propriedades desconhecidas.
- `FRAMEWORK_PROP_MANAGED` indica que o Docara calcula o campo.
- Evite tentar contornar `FRAMEWORK_COMPONENT_UNSUPPORTED` usando um elemento personalizado com nome semelhante.

Consulte [Componentes e parâmetros](/pt-br/reference/errors/content/#componentes-e-seus-parâmetros) para ver todos os códigos relacionados a componentes e seus parâmetros.

A sintaxe exata de cada componente disponível está na página gerada para ele. As antigas rotas mantidas manualmente podem estar desatualizadas.

## A busca não encontra uma página

Confira os valores efetivos após a aplicação da herança:

```json
{
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Compile o site novamente após alterar os arquivos. `search.enabled` habilita a busca compartilhada, enquanto `search.indexed: false` exclui uma página específica do índice.

## `verify-static` encontra um link quebrado

Corrija o link no Markdown de origem e compile novamente para produção:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

No conteúdo, use a rota final `/section/page/` em vez do arquivo
`page.md`. Para um link com `#fragment`, verifique o `id` real do título após
a compilação. A página [Verificação da compilação](/pt-br/reference/errors/verify-static/) explica cada marcador `@...` do relatório.

## A página mistura estilos de temas diferentes

Evite adicionar as classes `theme-light` ou `theme-dark` ao Markdown. Escolha o tema nas preferências de leitura, redefina a seleção e teste o modo `system`. A interface deve usar os tokens do SIMAI Framework no lugar de cores fixas.

## A porta de visualização está ocupada

Interrompa o processo anterior com `Ctrl+C` ou escolha outra porta:

```bash
php vendor/bin/docara serve local --host=localhost --port=8010
```

Para transferir um site existente, siga o [procedimento de migração](/pt-br/migration/).
