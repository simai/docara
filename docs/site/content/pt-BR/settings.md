---
description: "Configurações do Docara: níveis, endereços, SEO e GEO, identidade visual, tema, layout, busca e preferências de leitura. Por onde começar e como verificar o resultado."
tags: [configurações, configuração, docara-json]
---

# Configurações do site

O Docara valida arquivos JSON em três níveis: site (`docara.json`), seção (`section.json`) e página (`<page>.page.json`). Identifique o que deseja mudar, edite o arquivo correspondente e confira o plano final da página.

## Seções

- [Site, seção e página](/pt-br/settings/levels-and-inheritance/): o que é definido
  em cada nível, como herdar ou redefinir valores e como identificar sua origem.
- [Endereço do site e mecanismos de busca](/pt-br/settings/site-address/):
  `base_url`, `site_url`, `sitemap.xml`, `robots.txt` e `llms.txt`.
- [SEO e GEO](/pt-br/settings/seo-and-geo/): como mecanismos de busca e assistentes
  de IA encontram o site, o que configurar e o que verificar antes de publicar.
- [Identidade visual e tema](/pt-br/settings/branding-and-theme/): logotipo, nome,
  favicon, cores e temas claro e escuro.
- [Regiões do layout](/pt-br/settings/layout-and-regions/): apresentação, largura,
  barras de rolagem, cabeçalho, menu, sumário e rodapé.
- [Busca](/pt-br/settings/search/): índice, exclusão de páginas e sinônimos.
- [Navegação de leitura](/pt-br/settings/reading/): caminho de navegação, sumário
  da página e links para outras páginas.
- [Preferências de leitura](/pt-br/settings/reader-preferences/): tema, tamanho da fonte e
  largura do texto que cada leitor pode escolher.

Consulte [Site multilíngue](/pt-br/authoring/multilingual-site/) para idiomas e traduções e [Menu e seções](/pt-br/authoring/navigation/) para a navegação. A referência lista os campos, os tipos e os valores padrão em [docara.json](/pt-br/reference/docara-json/) e [section.json e page.json](/pt-br/reference/section-and-page/).

## Como alterar a configuração

1. Encontre o campo na referência e verifique em que nível ele é aceito.
2. Edite `docara.json`, o `section.json` mais próximo, o arquivo da página ou
   seus metadados Markdown de acordo com o esquema.
3. Execute `docara doctor`, compile a página com `build --page` e execute
   `verify-static`. Se mudar a estrutura compartilhada, compile todo o site.
4. Se o valor diferir do esperado, consulte sua origem no
   [plano da página](/pt-br/settings/levels-and-inheritance/#origem-do-valor).
