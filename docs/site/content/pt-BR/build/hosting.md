---
description: "Como hospedar build_production em nginx, Apache, GitHub Pages, Netlify ou S3. PHP, Composer e Node.js só são necessários na máquina de compilação."
tags: [implantação, hospedagem, deploy]
---

# Hospedagem do site

`build production` produz arquivos estáticos. Você pode servir o diretório `build_production/` tal como foi gerado usando nginx, Apache, GitHub Pages, Netlify, armazenamento compatível com S3 com acesso web ou qualquer outra hospedagem estática. O servidor dispensa PHP, Composer e Node.js. Essas ferramentas só são necessárias onde o site é compilado.

## Antes do envio

Compile e verifique exatamente o diretório que será enviado:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` verifica o diretório estático sem executar o PHP do projeto. Confere as páginas do manifesto e os arquivos HTML existentes, os links locais e `#fragment`, a unicidade dos `id` de HTML, os recursos, o índice de busca, os planos finais das páginas, os redirecionamentos, o catálogo de componentes, os arquivos do SIMAI Framework e os registros de compilação. Se o código de saída for diferente de zero, interrompa o envio. Consulte [Verificação do resultado estático](/pt-br/build/verify/).

Envie todo o conteúdo de `build_production/` sem alterações. Os registros de compilação ficam ao lado, em `build_production.docara/`. O visitante não precisa deles, por isso ficam fora da hospedagem. Evite abrir as páginas via `file://`: rotas legíveis, `base_url`, busca e carregamento de recursos não funcionam dessa forma. Para visualização local, use `serve production --no-build`.

## Rotas

Cada página corresponde a um diretório que contém `index.html`: a rota `/guides/install/` corresponde ao arquivo `guides/install/index.html`. Para uma requisição ao diretório, a hospedagem deve servir `index.html`. A maioria das hospedagens estáticas faz isso por padrão.

nginx:

```nginx
server {
    root /var/www/docs/current;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }
}
```

Apache (`.htaccess` ou configuração do host virtual):

```apache
DirectoryIndex index.html
```

## Hospedagem em um subdiretório

Se o site for servido em um subdiretório, como `https://example.com/docs/`, defina `base_url` em `docara.json` antes de compilar:

```json
{
  "base_url": "/docs/"
}
```

O Docara aplica esse prefixo aos links, aos recursos e à busca, e `verify-static` verifica o diretório em relação a ele. A compilação também prefixa os links que o autor escreve a partir da raiz do site: `[Início rápido](/pt-br/start/quick-start/)` em Markdown, `href` dos itens de `header_navigation`, o endereço de uma visualização interna, a imagem `![Diagrama](/pt-br/guide/scheme.png)` e os campos `srcset` e `poster` de vídeos. O mesmo conteúdo funciona na raiz do domínio ou em um subdiretório. Envie o conteúdo de `build_production/` para o diretório servido em `/docs/`, sem editar os links após a compilação. Para um site de projeto no GitHub Pages, o endereço costuma ser `https://<owner>.github.io/<repository>/`, portanto `base_url` deve ser `"/<repository>/"`.

## Redirects

As entradas de `redirects.json` se tornam páginas HTML no endereço antigo: `old/route/index.html` contém o link canônico, `noindex`, meta refresh e um link visível para a nova página. Não é necessário configurar redirecionamentos no servidor. Se a hospedagem suportar HTTP 301, você pode adicionar essas regras em separado e manter as páginas de redirecionamento na compilação. Veja o formato em [Redirects](/pt-br/authoring/redirects/).

## Redirecionamento da raiz do site

O Docara gera a raiz do site (`/` sob `base_url`) como uma página que redireciona para o idioma principal, por exemplo `/pt-br/`. Ela tem endereço canônico absoluto e `noindex`, que os mecanismos de busca reconhecem. Com um redirecionamento HTTP 301 no servidor, o rastreador recebe imediatamente o novo endereço. Se a hospedagem permitir, adicione uma regra.

- **nginx:**

  ```nginx
  location = / {
      return 301 /pt-br/;
  }
  ```

- **Apache** (`.htaccess` na raiz do site):

  ```apache
  RedirectMatch 301 ^/$ /pt-br/
  ```

- **Netlify e Cloudflare Pages** (arquivo `_redirects` na raiz da compilação):

  ```text
  /  /pt-br/  301
  ```

A página de redirecionamento continua na compilação para funcionar em hospedagens sem regras de servidor e na visualização local.

## Cópias das páginas em texto

Quando `site_url` está definido, cada página tem uma cópia de texto para assistentes de IA: `index.md` ao lado de `index.html`. O servidor deve entregar esses arquivos como texto para leitura, sem forçar download. O nginx não define o tipo `.md` por padrão. Adicione-o:

```nginx
types {
    text/markdown md;
}
```

Consulte [SEO e GEO](/pt-br/settings/seo-and-geo/) para saber mais sobre as cópias e os arquivos para IA.

## Página 404

Na raiz do site (sob `base_url`), a compilação cria `404.html`: a página “Página não encontrada”, com o cabeçalho, a navegação, a busca e o tema habituais do site. Ela contém um título, uma breve explicação, um link para a página inicial e um link que abre a busca (sem JavaScript, leva à página inicial). Usa o idioma principal do site (`default_locale`). O Docara inclui textos em inglês e russo.

O servidor exibe essa página para qualquer endereço inexistente, como `/pt-br/a/b/c/`. Para funcionar em qualquer profundidade, todos os links, estilos, scripts e o índice de busca usam endereços a partir da raiz do site que levam `base_url` em conta, sem caminhos relativos.

A página fica fora dos mecanismos de busca e da estrutura do site. Ela tem `<meta name="robots" content="noindex">` e não aparece na navegação, busca, `sitemap.xml`, `llms.txt` ou `_docara/page-metadata.json`.

### Como ativar na hospedagem

Configure o servidor para exibir `404.html` em endereços inexistentes e manter o código de resposta HTTP 404.

- **nginx:**

  ```nginx
  server {
      root /var/www/docs/current;
      index index.html;
      error_page 404 /404.html;

      location / {
          try_files $uri $uri/ =404;
      }
  }
  ```

- **Apache** (`.htaccess` ou configuração do host virtual):

  ```apache
  ErrorDocument 404 /404.html
  ```

- **GitHub Pages** serve automaticamente `404.html` a partir da raiz do site. O Netlify também dispensa configuração.
- **Armazenamento compatível com S3:** Nas configurações do site estático, indique `404.html` como documento de erro.

Para um site em subdiretório, inclua `base_url` no caminho. No nginx e no Apache, por exemplo, use `/docs/404.html` em vez de `/404.html`.

### Texto personalizado

Os textos da página usam as chaves `error.not_found.*` do `lang.json` do idioma principal:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "error": {
    "not_found": {
      "title": "Página não encontrada",
      "message": "A página pode ter mudado de lugar. Use a página inicial ou a busca.",
      "home": "Ir para a página inicial",
      "search": "Buscar na documentação"
    }
  }
}
```

Para substituir todo o conteúdo, crie `404.md` na raiz do conteúdo do idioma principal, por exemplo `content/pt-BR/404.md`. Use Markdown com metadados iniciais e componentes. A compilação publica a página como `404.html` em vez de `/pt-br/404/`, inclui `noindex`, a exclui da navegação e da busca e desativa o caminho de navegação, o sumário e os links de página anterior e próxima. Acrescente os links para a página inicial e a busca. Um link com `#docara-search` abre a busca como na página integrada. Se o JavaScript ou a busca estiverem indisponíveis, leva à página inicial (consulte [Busca local](/pt-br/settings/search/#link-que-abre-a-busca)):

```markdown
# Esta página não existe

Confira o endereço, comece pela [página inicial](/pt-br/) ou
[abra a busca](#docara-search).
```

Escreva os links a partir da raiz do site (`/pt-br/start/`). A compilação acrescenta `base_url`. Links e imagens relativos também são convertidos em endereços a partir da raiz, assumindo que a página está em `/pt-br/404/`.

### Como desativar

```json
{
  "not_found": {
    "enabled": false
  }
}
```

Com a página desativada, a compilação se comporta como antes de `404.html`: o arquivo não é gerado e, se existir `404.md`, ele é publicado como página comum em `/pt-br/404/`.

### Vários idiomas e o portal

Há uma única página `404.html` no idioma principal, pois o servidor entrega o mesmo arquivo para todos os endereços inexistentes. O Docara não gera `/en/404.html` por idioma. O arquivo `content/en/404.md` continua sendo uma página comum em `/en/404/` e não entra em `sitemap.xml`.

A compilação de portal não cria `404.html` porque esse arquivo pertence ao portal. Definir `"not_found": {"enabled": true}` nesse modo interrompe a compilação com `PORTAL_NOT_FOUND_PAGE_FORBIDDEN`. Consulte [Compilação para um portal](/pt-br/build/portal/).

## Cache

Os recursos compartilhados são publicados uma única vez em `<base_url>_docara/`. Arquivos com SHA-256 ou revisão no caminho recebem um novo endereço quando mudam e podem permanecer em cache por bastante tempo:

- `_docara/docara-shell.<sha256>.css`: folhas de estilo do shell compartilhadas entre páginas, em média quatro a seis arquivos por página;
- `_docara/brand/<sha256>.*`;
- `_docara/vendor/simai-framework/runtime/<revision>/**`.

Para esses arquivos, use `Cache-Control: public, max-age=31536000, immutable`. Para páginas HTML e os demais arquivos de `_docara/` sem hash no caminho, como `_docara/search-index.json` e `_docara/search.js`, omita `immutable` e use `ETag` ou `Last-Modified` para revalidação. Alguns recursos são carregados com parâmetros de versão (`?docara_v=…`, `?sf_v=…`). Inclua a query string na chave de cache da CDN.

```nginx
location ~ ^/_docara/(docara-shell\.[0-9a-f]{64}\.css$|brand/[0-9a-f]{64}\.|vendor/simai-framework/runtime/) {
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

Em um site em subdiretório, acrescente o prefixo `base_url` ao início da expressão.

## Arquivos de exemplo

Um exemplo em janela isolada (`preview=sandbox`) usa um quadro isolado sem endereço próprio. O navegador o trata como outra origem. O quadro só consegue ler as fontes e a lista de nomes de ícones do SIMAI Framework quando o servidor permite acesso de qualquer origem com o cabeçalho `Access-Control-Allow-Origin: *`. Sem ele, os ícones e a fonte Inter não aparecem no exemplo e o seletor de ícones fica vazio.

```nginx
location ~ ^/_docara/vendor/simai-framework/runtime/.+\.(woff2|otf)$|^/_docara/vendor/simai-framework/runtime/.+/core/contracts/icon-names\.v1\.json$ {
    add_header Access-Control-Allow-Origin "*";
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

Apenas esses arquivos exigem o cabeçalho. As páginas e os demais recursos dispensam-no. O GitHub Pages já o envia para todos os arquivos.

## Particularidades das plataformas

- **GitHub Pages.** Ao publicar com GitHub Actions (`actions/upload-pages-artifact`), envie `build_production/` como artefato. Ao publicar a partir de um ramo, crie um arquivo vazio `.nojekyll` na raiz dele. Caso contrário, o Jekyll ignora o diretório `_docara/`, cujo nome começa com sublinhado.
- **Netlify e serviços semelhantes.** Use `build_production` como diretório de publicação. Para compilar no serviço, o ambiente dele precisa de PHP 8.2+, Composer e Node.js 20+. Uma alternativa mais simples é compilar e verificar o site na CI e enviar o diretório pronto.
- **Armazenamento compatível com S3.** Ative o modo de site estático com o documento de índice `index.html` para servir páginas em URLs de diretório. Se o armazenamento ficar atrás de uma CDN, verifique se ela também serve `index.html` em rotas aninhadas.

## Após o envio

Abra a raiz do site e uma página aninhada. Verifique os estilos, a busca, um link com `#fragment` e uma página de redirecionamento. Teste um endereço inexistente em vários níveis de profundidade: o servidor deve responder com código 404 e exibir `404.html` com estilos e busca. Para homologação, comparação de hashes e reversão, consulte [Publicação e reversão](/pt-br/build/publish/).
