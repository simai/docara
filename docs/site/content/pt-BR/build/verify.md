---
description: "verify-static verifica o site compilado lendo os arquivos estáticos. Aponta violações do contrato sem executar o PHP do projeto nem modificar o resultado."
---

# Verificação da compilação

`verify-static` verifica a saída portátil já compilada. O comando lê os arquivos estáticos sem executar a configuração PHP do projeto nem corrigir os arquivos. Se não conseguir confirmar o contrato, a verificação falha.

## Diretório explícito

```bash
php vendor/bin/docara verify-static build_production
```

## Diretório padrão

```bash
php vendor/bin/docara verify-static
```

Sem argumentos, o comando verifica `build_production`.

## Registros de compilação

O verificador lê os registros de compilação no diretório adjacente `build_production.docara/`. Para uma compilação do Docara 3.0.0, ainda aceita o local antigo, `.docara/` dentro da saída. Se você já copiou o site para a hospedagem sem os registros, informe explicitamente o diretório deles:

```bash
php vendor/bin/docara verify-static /var/www/docs --receipts=build_production.docara
```

Se os registros estiverem fora da compilação e o diretório verificado ainda contiver `.docara/`, a verificação falhará com o marcador `@build-receipts-in-output`. Os arquivos internos de compilação devem ficar fora do diretório publicado.

## O que é verificado

- manifesto `resolved-page-plans.json` nos registros de compilação;
- correspondência entre páginas declaradas e arquivos gerados;
- rotas, links e fragmentos locais;
- IDs HTML duplicados e codificação dos fragmentos;
- recursos de conteúdo publicados;
- índice de busca e versão fixada do mecanismo de busca;
- registro de redirecionamentos, páginas estáticas de redirecionamento e respectivos destinos;
- catálogo efetivo de componentes e arquivos Markdown que definem suas páginas;
- correspondência exata dos recursos do SIMAI Framework e dos arquivos compartilhados `docara-shell.<sha256>.css`: cada arquivo deve conter os bytes exatos de seus CSS de origem. A página deve carregar os arquivos na ordem indicada pelo registro, incluir exatamente os CSS que utiliza e manter a ordem da cascata;
- ausência de elementos extras ou ausentes entre os abrangidos pelo manifesto.

O código de saída de sucesso confirma a consistência do diretório verificado. A implantação em produção e a publicação de uma versão exigem autorização própria.

## Ciclo recomendado

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Abra `http://127.0.0.1:8000`. Confira a raiz, uma página aninhada, a busca e um link com fragmento. Pressione `Ctrl+C`.

Com `--no-build`, a visualização serve exatamente o diretório que passou pela verificação. Evite `file://`.

## Se a verificação falhar

1. Não publique o diretório.
2. Localize o primeiro marcador de diagnóstico ou arquivo indicado na saída.
3. Corrija o Markdown ou JSON de origem ou a entrada de runtime responsável pelo resultado.
4. Não edite `build_production` manualmente.
5. Repita a compilação e a verificação nessa ordem.

Marcadores comuns para links e fragmentos:

- `@missing-fragment`;
- `@duplicate-html-id`;
- `@unsafe-fragment-encoding`.

A página [Verificação da compilação](/pt-br/reference/errors/verify-static/) descreve cada marcador de verificação, sua causa e a correção. Os códigos de erro de compilação estão em [referência de códigos de erro](/pt-br/reference/errors/). Se a causa continuar incerta, guarde o comando, o código de saída, a saída completa, a revisão exata das fontes e o caminho do diretório verificado para diagnóstico.

## Peso das páginas

`verify-static` não limita o tamanho das páginas. Para detectar imagens pesadas ou fontes desnecessárias antes de publicar, execute uma verificação separada no diretório gerado:

```bash
php vendor/simai/docara/scripts/verify-page-weight.php build_production --config=page-weight.json
```

Para cada página, o script soma o tamanho do HTML e dos arquivos que ela obriga o navegador a carregar: folhas de estilo com seus `@import`, scripts, pré-carregamentos, favicon, imagens (a maior variante de `srcset`), fontes e fundos do CSS. A fonte de `@font-face` e o `url()` de uma regra só entram na conta se a página tiver todas as classes do seletor. Uma fonte com `unicode-range` só conta se houver no texto um caractere desse intervalo. Para cada família, considera-se o peso mais próximo do normal (400). O navegador carrega os demais apenas se o texto ou um ícone os usar. Cada arquivo conta uma única vez por página. A análise estática não detecta arquivos carregados por scripts durante a execução. No site de documentação, eles representam cerca de 0,8 MB por página.

A verificação falha se:

- a página excede `max_page_bytes` (padrão: 3 MB);
- a imagem excede `max_image_bytes` (padrão: 1 MB);
- uma página sem variantes de ícones e sem ícones fora do subconjunto do shell carrega a fonte Material Symbols completa;
- em um `<img>` com atributo `width` ou `height`, a dimensão da imagem rasterizada excede em mais de `image_oversize_ratio` vezes o tamanho indicado (padrão: 2,5).

Defina os limites em um arquivo JSON e as exceções por página em `pages`:

```json
{
  "max_page_bytes": 4500000,
  "max_image_bytes": 1300000,
  "pages": {
    "/pt-br/components/code-and-data/diagram/": {"max_page_bytes": 6900000, "reason": "Mermaid"}
  }
}
```

As opções de linha de comando `--max-page-bytes`, `--max-image-bytes`, `--image-oversize-ratio` e `--base-url` prevalecem sobre o arquivo. `--json` produz um relatório legível por máquina. As páginas de redirecionamento ficam fora da verificação.

## Verificação da reprodutibilidade

Para um candidato a lançamento, compile duas vezes a mesma árvore de fontes imutável em dois diretórios vazios e compare o hash canônico das árvores geradas. Uma cópia de trabalho mutável ou um `build_*` antigo ignorado pelo Git não comprova a revisão exata.

[Por que a saída precisa ser determinística](/pt-br/build/php-only/#reprodutibilidade).
