---
description: "Segurança da compilação: caminhos, arquivos e dados que o Docara rejeita, motivos para interromper a compilação e referências dos códigos de erro."
---

# Segurança

A compilação do Docara segue o princípio de falhar de forma fechada (fail closed). Se o JSON for inválido, um componente receber um parâmetro desconhecido ou um caminho apontar para um local inseguro, a compilação é interrompida.

Se você conhece apenas o sintoma, comece pela [Solução de problemas](/pt-br/troubleshooting/). Esta página detalha os limites e os códigos de erro.

## Limites básicos

- Todos os caminhos da configuração são relativos e permanecem dentro da raiz do site.
- O Docara rejeita links simbólicos no lugar da raiz, do diretório de conteúdo, do arquivo de bloqueio ou do diretório de saída.
- O Docara remove HTML bruto e proíbe links inseguros.
- Os nomes `_docara` e `.docara` são reservados.
- Antes de limpar a compilação anterior, o Docara verifica se duas páginas usam o mesmo endereço.
- Redirecionamentos só aceitam endereços internos em `source` e `target`, sem parâmetros de consulta nem fragmento. Colisões, redirecionamentos para a própria origem, cadeias, ciclos e destinos inexistentes são rejeitados antes de limpar a compilação anterior.
- Cada página pertence ao `content_root` de exatamente um idioma declarado, e a tag de idioma da página deve estar em `locales`.
- Os valores simples dos parâmetros de componentes são escapados na geração do HTML.
- O índice de busca é validado contra o esquema antes de limpar a saída. A busca no navegador aceita apenas endereços do mesmo site dentro de `base_url` e exibe os resultados como texto, sem interpretá-los como HTML.
- Mesmo com `navigation.hidden` ou `search.indexed: false`, o HTML da página e o JSON de busca continuam públicos. Mantenha dados sigilosos fora dos arquivos-fonte e do site compilado.
- Os links para âncoras são verificados junto com os arquivos. Um `id` HTML duplicado, uma âncora inexistente ou uma codificação percentual inválida fazem a verificação da compilação falhar.

## O que é proibido nas configurações e no projeto

O Docara aceita identificadores e dados, mas não executa manipuladores fornecidos pelo projeto. A compilação é interrompida se encontrar:

- um caminho que sai da raiz por `..`, um caminho absoluto ou a inclusão de um arquivo fora dos diretórios permitidos;
- um link simbólico ou físico que sai dos diretórios permitidos, ou nomes que diferem apenas por maiúsculas e minúsculas;
- nome de classe, função de retorno de chamada, modelo PHP ou caminho do sistema de arquivos no Markdown ou na configuração;
- HTML ou CSS bruto ou conteúdo externo incorporado fora da lista explícita de origens permitidas ou de um quadro isolado;
- dois proprietários para o mesmo namespace ou arquivo, ou a substituição implícita de um componente de pacote;
- gravações dos comandos `scaffold`, `qa` ou `preview` nos arquivos do pacote, no arquivo de bloqueio ou em diretórios externos ou gerados pela compilação;
- um plano de alterações desatualizado ou cujo hash não confere.

Em caso de erro, nenhum byte é alterado fora da raiz verificada do projeto. As mensagens mostram o caminho relativo, o ponteiro para o campo e a posição no arquivo. Elas omitem segredos e caminhos absolutos da máquina.

## Limites da documentação

A documentação descreve o processo local verificado. Não garante suporte a todos os componentes do SIMAI Framework, funcionamento integral sem rede ou busca inteligente.

## Códigos de erro

Consulte as causas e soluções na [referência de códigos de erro](/pt-br/reference/errors/):

- [páginas e Markdown](/pt-br/reference/errors/content/): front matter, blocos, componentes, links e imagens;
- [configurações do site](/pt-br/reference/errors/site/): redirecionamentos, idiomas, `lang.json`, busca, efeitos e página 404;
- [atualização do Docara](/pt-br/reference/errors/upgrade/);
- [verificação da compilação](/pt-br/reference/errors/verify-static/): indicadores de `verify-static` como `@missing-fragment` e `@duplicate-html-id`.

O código exato facilita identificar a causa. Corrija o arquivo-fonte, compile novamente e [verifique o resultado](/pt-br/build/verify/). Evite editar o diretório `build_*` à mão.
