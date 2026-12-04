---
description: "Como compilar um site estático: arquivos gerados, carregamento de estilos e scripts, pós-processamento das páginas e reprodutibilidade."
tags: [compilação, build, site-estático, reprodutibilidade, cache]
---

# Compilação do site

A compilação requer PHP 8.2+, Composer e Node.js 20+. O PHP lê o Markdown e as configurações, o Node.js executa o runtime de Composition Recipe e o Docara grava as páginas HTML. O pacote Docara inclui a distribuição fixada do SIMAI Framework, dispensando uma cópia separada.

```bash
php vendor/bin/docara build local
php vendor/bin/docara build production
```

Se `node` não estiver no `PATH`, defina `DOCARA_NODE_BINARY=/path/to/node`. Não é necessário instalar dependências npm do site.

O primeiro argumento é o nome do ambiente. O padrão é `local`, e a saída fica em `build_<environment>`, um subdiretório direto da raiz do site.

O compilador só permite limpar um diretório `build` ou `build_*` seguro. Um link simbólico, um caminho fora da raiz ou a sobreposição com arquivos de entrada interrompe a compilação antes que o resultado anterior seja removido.

A hospedagem dispensa PHP, Composer e Node.js. O servidor web entrega HTML, CSS e JavaScript. Um site comum não exige código PHP próprio do projeto.

## Processamento das páginas geradas

`page_transforms` define comandos que recebem o site gerado antes que o Docara o meça. Por exemplo, podem aplicar realce de sintaxe durante a compilação. Cada comando é executado na raiz do projeto, recebe o diretório do site como último argumento e modifica as páginas no próprio diretório:

```json
{
  "page_transforms": [
    {"command": ["node", "scripts/highlight-code.mjs"]}
  ]
}
```

Os comandos são executados em ordem após a gravação das páginas e antes do relatório de desempenho e do registro da compilação. Assim `verify-static` verifica os mesmos arquivos que serão publicados. Um código de saída diferente de zero interrompe a compilação com `PORTABLE_PAGE_TRANSFORM_FAILED`. Páginas alteradas manualmente após a compilação continuam reprovando na verificação.

## Conteúdo do diretório gerado

O diretório gerado contém o HTML das páginas, cópias dos recursos de conteúdo e arquivos internos do Framework. Ao lado dele, o Docara grava os registros que descrevem como o site foi compilado. Esses registros ficam fora da publicação:

```text
build_production/                  publicado por inteiro
  index.html
  404.html                         página para endereços inexistentes
  section/page/index.html
  _docara/search-index.json
  _docara/search.js
  _docara/docara-shell.<sha256>.css   estilos compartilhados da primeira renderização, vários por página
  _docara/framework/
  _docara/vendor/simai-framework/runtime/<revision>/
  old/route/index.html
build_production.docara/           registros de compilação, fora do site publicado
  resolved-page-plans.json
  redirects.json
  locale-routes.json
  performance.json
  examples.json
  …
```

Você pode copiar `build_production/` diretamente para a hospedagem, pois os arquivos internos de compilação ficam fora dele. Os registros em `build_production.docara/` são usados por `verify-static`, pela recompilação de uma página com `build --page`, por `preview` e por `inspect`. No Docara 3.0.0 eles ficavam dentro da saída, em `.docara/`. Esses diretórios antigos ainda podem ser verificados. Ao recompilar, os registros passam para fora.

`_docara/vendor/` contém apenas os recursos usados pelas páginas compiladas. Mermaid é publicado se houver um diagrama, e KaTeX com suas fontes se houver uma fórmula. Os ícones Rounded e Sharp são incluídos quando a marcação, um script de exemplo ou os estilos do site solicitam a família. O `utility.full.css` completo do Framework é incluído quando uma página faz referência a ele. A licença acompanha a biblioteca. O subconjunto de ícones, o catálogo Outlined e a fonte Outlined completa são sempre publicados: os componentes Smart podem escolher no navegador ícones de fora do subconjunto. `verify-static` recalcula a seleção a partir das páginas e informa `@vendor-asset-selection` se um arquivo necessário estiver ausente ou diferir da cópia do pacote.

O catálogo de ícones em `_docara/vendor/docara/icon-catalog/` contém cópias estáticas dos Material Symbols por família (`outlined`, `rounded`, `sharp`), peso (`light`, `regular`, `medium`) e preenchimento. Cada cópia tem cerca de 0,3 MB. O navegador baixa apenas as combinações usadas na página. Em uma página comum basta o subconjunto Outlined. Ícones Rounded ou Sharp ou com outro peso ou preenchimento usam uma cópia por combinação, em vez de carregar a fonte completa de 3,5 a 5,3 MB. A fonte completa só é carregada para um ícone com outro peso (por exemplo, `bold`), `grade` ou tamanho óptico.

Um servidor web estático pode servir o HTML. `base_url` deve corresponder ao prefixo da publicação: `/` para a raiz do domínio ou um caminho seguro como `/project/docs/` para um subdiretório.

Os arquivos da busca só aparecem se `search.enabled: true` em pelo menos uma página. O índice é criado antes da limpeza do destino, validado pelo JSON Schema e contém somente URLs de páginas publicadas, idioma, títulos, descrições, caminho de navegação e texto visível. O navegador o carrega sob demanda. O índice e o runtime possuem parâmetros de revisão independentes baseados em SHA-256.

A verificação do artefato lê `base_url` de `resolved-page-plans.json`. Se o prefixo de publicação coincidir, ele é removido antes da busca do arquivo no diretório compilado. Caminhos absolutos semelhantes ou alheios são rejeitados.

O verificador exige o esquema exato do manifesto, uma lista de páginas não vazia e correspondência exata entre `output`, o registro de redirecionamentos e todos os arquivos HTML gerados. Rejeita arquivos ausentes, duplicados, extras ou representados por links físicos ou simbólicos. O elemento HTML `<base>` é proibido para que o verificador e o navegador resolvam da mesma maneira atributos relativos `href` e `src` entre aspas.

`404.html` é a página “Página não encontrada”, com a interface do site. Ela consta em `resolved-page-plans.json` com `"not_found": true` e usa endereços a partir da raiz. Fica fora do índice de busca, de `sitemap.xml`, `llms.txt` e `_docara/page-metadata.json`. Consulte a configuração e a integração com o servidor em [Hospedagem do site](/pt-br/build/hosting/#página-404).

Se `redirects_file` não estiver vazio, o registro `redirects.json` contém o SHA-256 da origem, o idioma, a versão da documentação, `base_url`, as URLs de origem e destino e a saída de cada redirecionamento. O HTML inclui o link canônico, `noindex`, meta refresh e um link visível comum, todos apontando para o mesmo destino interno.

Links locais com `#fragment` são comparados com os `id` reais do HTML, tanto em Unicode quanto na forma codificada com percentuais. Os principais marcadores são:

| Marcador | Causa |
| --- | --- |
| `@duplicate-html-id` | Um mesmo `id` aparece mais de uma vez na página |
| `@missing-fragment` | O link local aponta para uma âncora inexistente |
| `@unsafe-fragment-encoding` | O fragmento contém codificação percentual incorreta ou UTF-8 inválido |

Qualquer um desses marcadores reprova a verificação do artefato.

O arquivo de bloqueio atual publica localmente os arquivos do SIMAI Framework necessários ao Docara: Core, utilitários usados, partes de webpack e idiomas necessárias ao Docara, Inter, Material Symbols e recursos Smart admitidos. A página não depende de download de uma CDN em tempo de execução.

Antes da primeira renderização, o Asset Planner de produção do SIMAI Framework analisa o HTML final da página segundo as mesmas regras `distr/rule/rule.json` do Loader dinâmico. Resolve as dependências e inclui os CSS exatos da página e os estilos que definem a geometria do Docara na ordem da cascata.

Esses CSS são publicados em vários arquivos compartilhados `docara-shell.<sha256>.css`, nomeados pelo conteúdo. Depois de compilar as páginas, o Docara agrupa as fontes CSS conforme seu uso. A base comum fica em um arquivo para o site inteiro, combinações frequentes de componentes ganham arquivos próprios e combinações raras ficam em arquivos menores. Cada página carrega apenas o CSS necessário, em média quatro a seis arquivos em vez de cerca de cinquenta. O navegador os reutiliza entre páginas. O volume total não ultrapassa o dobro da soma dos CSS de origem distintos do site.

A cascata da página é preservada. Cada arquivo concatena os bytes exatos de seus CSS de origem. Dois CSS só trocam de ordem se isso não afetar nenhuma declaração: não podem ter propriedades comuns na mesma camada (abreviações, propriedades lógicas e físicas correspondentes e aliases com prefixo contam como uma só propriedade), nem regras `@keyframes`, `@property`, `@font-face` ou semelhantes com o mesmo nome. A ordem das camadas é definida pelo `core.css` do Framework, carregado antes. O que a análise não reconhece permanece na posição original. Os módulos JavaScript necessários são carregados antes do Core, em ordem de dependência. `window.SF_PRELOADED` enumera apenas recursos efetivamente publicados. Assim o Loader não os carrega de novo após a primeira renderização e trata apenas do conteúdo acrescentado depois.

O Docara é o primeiro consumidor desse mecanismo de compilação compartilhado. Não mantém uma lista própria e independente de componentes do Framework. Projetos sem planejamento de produção continuam no modo dinâmico anterior, com `sfPath`, `sfSmartPath`, `core.css` e `core.js`. Para um recurso raro necessário à primeira renderização que não possa ser identificado no HTML final, use a opção `data-sf-require`.

Esses recursos iniciais incluem os subconjuntos utilizados de Inter e Material Symbols. Um bloco de código delimitado já recebe do servidor um cabeçalho de linguagem com as mesmas dimensões da barra interativa de cópia. O conteúdo fica disponível de imediato, e o registro posterior dos componentes não altera as dimensões da interface ou dos blocos de código.

Enquanto a fonte Inter carrega, o Framework usa uma fonte local de métricas compatíveis. Ela mantém as dimensões naturais do texto e dos controles, evitando que a substituição da fonte reorganize o cabeçalho, o menu ou as colunas. Isso dispensa altura fixa no cabeçalho, ocultação da página e cache próprio do projeto.

`resolved-page-plans.json` contém um registro de recursos do Framework para cada saída HTML: arquivos de entrada e SHA-256, ordem de JavaScript, módulos pré-carregados, hash do HTML e nomes públicos dos CSS gerados na ordem de carregamento. `verify-static` recalcula cada plano a partir do HTML final e rejeita pré-carregamento indevido, CSS alterado, recurso ausente, registro desatualizado ou ordem diferente. No modo de produção exato, `utility.full.css` não é publicado.

Em uma hospedagem estática, separe as políticas de cache:

- arquivos com SHA-256 no nome: `Cache-Control: public, max-age=31536000, immutable`;
- HTML: sem `immutable` e com revalidação normal por `ETag` ou `Last-Modified`.

Isso não torna qualquer componente do projeto de origem compatível. A admissão continua dependendo do manifesto, da política do provedor e da revisão exata no arquivo de bloqueio.

Só declare que o artefato está pronto para produção ou lançamento público após um aceite específico desse artefato e das condições de distribuição.

### O que a compilação informa sobre si mesma

O sistema registra o que foi compilado. `build_production.docara/resolved-page-plans.json` guarda a configuração efetiva de cada página e a origem dos valores. `_docara/component-catalog.json` registra os componentes disponíveis nessa compilação.

## Reprodutibilidade

Com os mesmos Markdown, JSON, arquivo de bloqueio do Framework e versão do gerador, a recompilação deve produzir um resultado idêntico byte a byte.

O Docara não inclui a data atual nem caminhos locais absolutos na saída portátil. `_docara/page-metadata.json` usa o histórico Git da revisão exata quando disponível. Em uma distribuição Composer sem `.git`, os campos `updated_at`, `revision` e `author` têm o valor `null`. As datas de extração e modificação dos arquivos não aparecem no resultado público. Para cada página, o registro `build_production.docara/resolved-page-plans.json` contém:

- a configuração final;
- sequência ordenada de arquivos de entrada com SHA-256;
- origem de cada valor;
- hash canônico do plano;
- chamadas normalizadas dos componentes;
- plano exato dos recursos;
- caminho de saída e URL pública.

Para verificar, compile duas vezes em diretórios limpos e compare os hashes das árvores. Uma mudança de entrada ou no arquivo de bloqueio deve produzir uma alteração explicável no plano correspondente.

Com a busca ativa, `content_sha256` em `_docara/search-index.json` é calculado a partir dos documentos canônicos e a revisão de consulta `_docara/search.js` depende dos bytes exatos do runtime. Mudanças no conteúdo e no código da busca invalidam os respectivos caches de forma independente, preservando a reprodutibilidade.

O CSS da estrutura permanente da interface é compilado com os recursos fixados do Framework e `declarative-shell.css` e publicado nos arquivos compartilhados `docara-shell.<sha256>.css`. Os nomes dependem dos bytes exatos de cada arquivo. O agrupamento depende apenas dos conjuntos CSS das páginas. Uma compilação idêntica produz os mesmos arquivos. Para cada página, o registro do shell do Framework guarda os CSS de origem, os arquivos carregados e sua ordem, os módulos pré-carregados e o hash de cada arquivo. Uma mudança de conteúdo gera um novo nome. A recompilação de uma página com `build --page` reutiliza os arquivos publicados e adiciona apenas os necessários ao conjunto alterado. A compilação completa reagrupa os CSS do site inteiro.

Se houver redirecionamentos, `redirects.json` também registra as entradas canônicas, o SHA-256 da origem normalizada, o idioma, a versão da documentação e `base_url`. A formatação do JSON de entrada e a ordem das entradas não alteram o resultado.

## Veja também

- [Verificação da compilação](/pt-br/build/verify/): o que `verify-static` verifica
- [Hospedagem do site](/pt-br/build/hosting/)
- [Visualização local](/pt-br/build/local-preview/)
