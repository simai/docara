---
description: "Como definir o caminho base_url e o endereço público site_url para gerar o mapa do site, robots.txt, llms.txt, URLs canônicas, cartões para redes sociais e o título da guia do navegador."
tags: [site_url, base_url, sitemap, robots, llms, seo, endereço]
---

# Endereço do site e mecanismos de busca

## Caminho base: base_url

`base_url` é o caminho em que o site fica hospedado no servidor. Use `"/"` para a raiz do domínio ou, por exemplo, `"/docs/"` para um subdiretório. Defina o valor antes da compilação de produção. O gerador acrescenta esse prefixo a todos os links internos e endereços de arquivos, e `verify-static` verifica se os links permanecem dentro desse caminho.

## Endereço público: site_url

`site_url` é o endereço público absoluto do site, composto pela origem e por `base_url`. O caminho em `site_url` deve coincidir com `base_url`. Caso contrário, a compilação será interrompida com `SITE_URL_BASE_MISMATCH`.

```json
{
  "base_url": "/docara/",
  "site_url": "https://simai.github.io/docara/",
  "discovery": {
    "description": "Documentação do Docara.",
    "llms_links": [
      {"title": "Manifesto de IA", "path": "ai.json", "description": "índice da documentação legível por máquina"}
    ]
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

Quando `site_url` está definido, a compilação também:

- grava `sitemap.xml`, `robots.txt`, `llms.txt` e `llms-full.txt` na raiz do site, sob `base_url`;
- grava uma cópia em texto, `index.md`, ao lado de cada página indexável;
- usa endereços absolutos em `canonical` e `hreflang` de cada página e na URL canônica das páginas de redirecionamento;
- acrescenta dados estruturados do schema.org (JSON-LD): `WebSite`, `TechArticle` (`WebPage` na página inicial de cada idioma) com `inLanguage`, `dateModified` e uma imagem, além de `BreadcrumbList` nas páginas com navegação estrutural;
- acrescenta os metadados Open Graph e Twitter Card: `og:title`, `og:description`, `og:url`, `og:type` (`website` na página inicial de cada localidade e `article` nas demais), `og:locale` e `og:locale:alternate` para as traduções, `og:site_name`, `twitter:card`, `og:image` e `twitter:image`.

**`sitemap.xml`** lista cada página indexável publicada com a URL absoluta e a data da última alteração em `lastmod`. A data vem do último commit Git que alterou o arquivo-fonte. Sem Git, ela é omitida. Cada página traduzida inclui `xhtml:link hreflang` para todas as traduções. O mapa exclui rascunhos (`draft: true`), páginas com `noindex: true` no front matter, redirecionamentos, a página `404.html`, outras páginas de erro cujo último segmento da rota é um código 4xx ou 5xx, como `404/`, e páginas que exibem o texto original no lugar da tradução no modo `publish-current`.

**`robots.txt`** permite rastrear todo o site e informa o endereço de `sitemap.xml`. Com `discovery.ai_crawlers: "deny"`, bloqueia também os robôs que coletam texto para IA, como GPTBot, ClaudeBot, Google-Extended, PerplexityBot e CCBot. Os mecanismos de busca convencionais continuam com acesso. Os robôs consultam `robots.txt` apenas na raiz do domínio. Para um site em um subdiretório, como uma página de projeto no GitHub Pages, o arquivo é útil quando a raiz do domínio serve o mesmo arquivo ou indica o mapa do site.

**`llms.txt`** segue a convenção [llmstxt.org](https://llmstxt.org/). Primeiro vêm o nome do site como título e a descrição (`discovery.description` ou, na ausência desse valor, a descrição da página inicial da localidade principal). Em seguida vêm as seções do primeiro nível do menu dessa localidade, com links e descrições, as páginas iniciais dos outros idiomas e os arquivos legíveis por máquina indicados em `discovery.llms_links`, `sitemap.xml` e `_docara/page-metadata.json`. O caminho em `llms_links` é relativo a `base_url`. O arquivo pode ser criado após a compilação, como `ai.json`, gerado por um script à parte, mas precisa existir quando `verify-static` for executado.

**`llms-full.txt`** reúne em um único arquivo o texto de todas as páginas indexáveis do idioma principal. Cada página começa com título, descrição e URL. Os links para páginas do site são absolutos. Ao lado de cada página, **`index.md`** contém a cópia em texto daquela página. A tag `<link rel="alternate" type="text/markdown">` aponta para essa cópia. Apenas páginas em Markdown têm cópias, que excluem o front matter e os blocos `:::preserved`. Consulte [SEO e GEO](/pt-br/settings/seo-and-geo/) para entender a finalidade desses arquivos e como escrever páginas para IA.

`branding.share_image` define a imagem compartilhada nas redes sociais. Pode ser um PNG ou JPEG do projeto (algumas redes não exibem WebP), `"auto"` ou `false`. Por padrão (`"auto"`), o Docara gera uma imagem de 1200 × 630 por idioma com o nome do site, a descrição da página inicial nesse idioma (`discovery.description` no idioma principal) e o endereço do site. A geração requer PHP com GD e FreeType. Sem esse suporte, nenhuma imagem é gerada. A imagem aceita textos nos alfabetos latino, cirílico e grego. Outros sistemas de escrita são omitidos. `false` remove a imagem. É possível substituir o valor por seção ou página em `section.json` e `*.page.json`. A publicação da imagem depende de `site_url`.

Sem `site_url`, a compilação mantém a saída anterior e omite esses arquivos e tags. Se o conteúdo já publicar `robots.txt`, `sitemap.xml`, `llms.txt` ou `llms-full.txt` na raiz, uma compilação com `site_url` será interrompida com `DISCOVERY_FILE_COLLISION`.

Quando `site_url` está definido, `verify-static` verifica se os três arquivos existem e têm o conteúdo esperado. `sitemap.xml` deve conter um urlset válido, com cada endereço sob `site_url` apontando para uma página indexável compilada. Todas essas páginas devem constar do mapa. `hreflang` deve apontar para páginas da localidade correspondente. `robots.txt` deve coincidir com o valor esperado. Cada link em `llms.txt` deve ficar sob `site_url` e apontar para um arquivo da compilação.

Se o site ocupar um caminho específico do portal, defina a seção `portal` junto de `site_url`. Nesse caso, a compilação grava apenas `llms.txt` e deixa `sitemap.xml` e `robots.txt` a cargo do portal. Consulte [Compilação para um portal](/pt-br/build/portal/).

Na integração contínua, você pode definir `site_url` na mesma etapa que `base_url`. No GitHub Pages, `actions/configure-pages` fornece ambos os valores:

```bash
jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
  '.base_url = $base | .site_url = $site' docara.json > docara.json.pages
mv docara.json.pages docara.json
```

onde `BASE_PATH` é `steps.pages.outputs.base_path` e `SITE_URL` é `steps.pages.outputs.base_url`. É assim que se compila <https://simai.github.io/docara/>.

## Título da aba

O `<title>` da página segue o formato “Título da página — Nome do site”. Se os dois coincidirem, como costuma ocorrer na página inicial, o nome só aparece uma vez: `<title>Docara</title>`, em vez de “Docara — Docara”.

## Veja também

- [Hospedagem do site](/pt-br/build/hosting/): `base_url` em diferentes serviços de hospedagem
- [Compilação para um portal](/pt-br/build/portal/)
- [Campos de endereço e publicação em docara.json](/pt-br/reference/docara-json/#endereço-e-publicação)
