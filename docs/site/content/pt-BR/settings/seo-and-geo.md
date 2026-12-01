---
description: "Como tornar o site Docara encontrável nos mecanismos de busca e nas respostas de assistentes de IA: o que a compilação gera, quais opções configurar e o que verificar antes da publicação."
tags: [seo, geo, busca, ia, llms, sitemap, robots, json-ld, cartão, share_image]
---

# SEO e GEO

SEO ajuda as pessoas a encontrar o site em mecanismos de busca. GEO (generative engine optimization) ajuda assistentes como ChatGPT, Claude, Perplexity e Alice, além de buscadores com respostas geradas por IA, a interpretar e citar a documentação. O Docara cuida da maior parte do trabalho quando o endereço público [`site_url`](/pt-br/settings/site-address/#endereço-público-site-url) está definido.

## O que o Docara faz automaticamente

Após compilar com `site_url`, o site contém:

- **Mapa do site** `sitemap.xml` com todas as páginas indexáveis, suas traduções e a data da última alteração (`lastmod`).
- **`robots.txt`** que permite o rastreamento e indica o endereço do mapa do site.
- **Endereço canônico** e links para as traduções (`hreflang`) em cada página.
- **Descrição** da página para os resultados de busca e os cartões nas redes sociais.
- **Cartão para redes sociais e aplicativos de mensagens**: Open Graph e Twitter Card com título, descrição e imagem.
- **Dados estruturados** do schema.org em JSON-LD para o site, o artigo com seu idioma e data de alteração e o caminho pelas seções (navegação estrutural).
- **Arquivos para IA:**
  - `llms.txt`: índice do site segundo a convenção [llmstxt.org](https://llmstxt.org/);
  - `llms-full.txt` reúne em um arquivo o texto de todas as páginas do idioma principal;
  - uma cópia em texto ao lado de cada página: `index.md` ao lado de `index.html`. Uma tag `<link rel="alternate" type="text/markdown">` na página aponta para essa cópia.
- **Redirecionamento da raiz do site** para o idioma principal, com a URL canônica completa e `noindex`.

Sem `site_url`, esses arquivos e metadados são omitidos e a compilação de visualização local mantém a saída habitual.

## O que configurar

1. **`site_url`** em `docara.json` define o endereço público do site. Você pode configurá-lo na etapa de publicação da integração contínua, como em [Endereço do site](/pt-br/settings/site-address/).
2. **Descrição de cada página** corresponde ao campo `description` no front matter. Escreva uma frase de até 160 caracteres que diga o que o leitor encontrará na página. Na ausência do campo, o Docara usa o primeiro parágrafo, mas uma descrição escrita para essa finalidade costuma ser mais adequada.
3. **Imagem para redes sociais** é definida por `branding.share_image`. Por padrão, o Docara gera uma imagem por idioma com o nome, a descrição e o endereço do site. Para fornecer uma imagem própria, use PNG ou JPEG de 1200 × 630. O Docara também aceita WebP, mas algumas redes sociais e aplicativos de mensagens não o exibem. `false` remove a imagem. Você pode substituir o valor por seção ou página em `section.json` ou `<page>.page.json`. Como cada idioma tem seu próprio diretório de conteúdo, é possível criar a imagem no idioma da página.
4. **Descrição do site para IA** corresponde a `discovery.description`. Descreva o produto em uma ou duas frases. Na ausência do campo, `llms.txt` usa a descrição da página inicial.
5. **Acesso de rastreadores de IA** — `discovery.ai_crawlers`:

   | Valor | O que faz |
   | --- | --- |
   | `allow` (padrão) | Os robôs de IA podem ler o site e os assistentes podem citá-lo. |
   | `deny` | `robots.txt` bloqueia GPTBot, ClaudeBot, Google-Extended, PerplexityBot, CCBot e outros robôs que coletam texto para IA. Os mecanismos de busca convencionais continuam com acesso. |

```json
{
  "site_url": "https://docs.example.com/",
  "discovery": {
    "description": "Documentação do produto Example: instalação, configuração e API.",
    "ai_crawlers": "allow"
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

## Como escrever páginas que a IA consiga interpretar

Um assistente de IA lê a página por partes e cita parágrafos isolados. Para facilitar essa leitura:

- **Um único título de primeiro nível** e subtítulos claros que ajudem a localizar a resposta.
- **A resposta está na primeira frase da seção**, seguido dos detalhes.
- **Os termos são consistentes em todas as páginas.** Explique cada termo novo na primeira ocorrência e inclua-o no glossário.
- **Código e comandos completos** com o idioma indicado no bloco de código, para permitir que o exemplo seja copiado sem ajustes.
- **Links para páginas vizinhas** com textos que indiquem o destino do link. Evite termos genéricos como “aqui”.

[relatório de qualidade](/pt-br/authoring/documentation-quality/) verifica a presença e o tamanho da descrição, os títulos, as frases longas e os termos usados.

## Raiz do site

O Docara gera o endereço principal do site (`https://docs.example.com/`) como uma página de redirecionamento para o idioma principal. Os buscadores conseguem interpretá-la, mas um redirecionamento no servidor com o código 301 é mais confiável. Se a hospedagem permitir, configure-o. Consulte exemplos para servidores populares em [Hospedagem do site](/pt-br/build/hosting/#redirecionamento-da-raiz-do-site).

## Datas de alteração

A data da página corresponde ao último commit Git que alterou seu arquivo-fonte. Ela aparece em `sitemap.xml` (`lastmod`), nos dados estruturados (`dateModified`) e em `_docara/page-metadata.json`.

A compilação na integração contínua precisa de acesso ao histórico do Git. No GitHub Actions, defina `fetch-depth: 0` na etapa `actions/checkout`. Caso contrário, todas as páginas terão a data do commit mais recente. Se os arquivos-fonte estiverem fora do Git, a compilação prosseguirá sem datas.

## Verificação antes da publicação

1. Compile o site com `site_url` e execute `verify-static` para verificar `sitemap.xml`, `robots.txt`, `llms.txt` e todos os links nesses arquivos.
2. Execute `docara qa report` e corrija as descrições que o relatório indicar como vazias ou longas demais.
3. Abra `llms.txt` e `llms-full.txt` no navegador. Leia os arquivos como faria um assistente de IA e confira se deixam clara a finalidade do site.
4. Teste o cartão do link em um aplicativo de mensagens ou em [validador de cartões](https://www.opengraph.xyz/) e confira os dados estruturados em [Rich Results Test](https://search.google.com/test/rich-results).
5. Envie `sitemap.xml` ao Yandex Webmaster e ao Google Search Console.

## Veja também

- [Endereço do site e mecanismos de busca](/pt-br/settings/site-address/): conteúdo exato de `sitemap.xml`, `robots.txt` e `llms.txt`
- [Identidade visual e tema](/pt-br/settings/branding-and-theme/): logotipo e imagem para redes sociais
- [Campos de docara.json](/pt-br/reference/docara-json/#endereço-e-publicação)
