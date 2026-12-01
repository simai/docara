---
description: "Indicadores de verify-static para links e âncoras quebrados, identificadores duplicados, busca, idiomas, redirecionamentos e arquivos da compilação. Causas e soluções."
---

# Indicadores da verificação da compilação

O comando `docara verify-static` verifica a compilação pronta e exibe um relatório JSON. Cada problema ocupa uma entrada na lista `broken`:

```json
{"page": "ru/start/index.html", "reference": "../guide/#setup", "target": "@missing-fragment:setup"}
```

- `page`: página com erro ou `@build` quando o erro afeta a compilação inteira;
- `reference`: link na página ou indicador de verificação iniciado por `@`;
- `target`: destino do link, indicador ou explicação.

Uma entrada sem indicador `@` representa um link quebrado comum: o arquivo do endereço `target` não existe na compilação. Corrija o link no Markdown original e compile novamente. Consulte [Verificação do resultado](/pt-br/build/verify/).

Muitos indicadores aparecem quando o diretório de saída foi alterado depois de `docara build` ou foi compilado com outra versão do Docara. Nesse caso, compile de novo com a mesma versão e evite editar os arquivos de `build_*`.

## Links e âncoras

Esses erros geralmente são corrigidos no Markdown.

| Indicador | Causa e como corrigir |
| --- | --- |
| `@missing-fragment` | O link aponta para uma âncora `#...` que não existe na página. O nome aparece depois dos dois-pontos. **Como corrigir:** Encontre o `id` real do título na página compilada e ajuste o link. Alterar o título muda a âncora. |
| `@duplicate-html-id` | Dois elementos da página têm o mesmo `id`, geralmente por haver dois títulos iguais. **Como corrigir:** Renomeie um dos títulos. |
| `@unsafe-fragment-encoding` | A âncora usa uma codificação inválida: sequências `%XX` incorretas ou texto que não está em UTF-8. **Como corrigir:** Escreva a âncora em texto normal ou corrija a codificação. |
| `@unsafe-percent-encoding` | O caminho do link contém sequências `%XX` inválidas. **Como corrigir:** Corrija o caminho. |
| `@unsafe-decoded-path-segment` | Depois da decodificação, o caminho contém `/`, `\` ou `..`. **Como corrigir:** Use um caminho comum sem separadores codificados. |
| `@outside-root` | O link relativo sai da raiz do site por meio de `../`. **Como corrigir:** Informe um caminho a partir da raiz, como `/secao/pagina/`. |
| `@outside-deployment-base` | O link que começa em `/...` aponta para fora de `base_url`. **Como corrigir:** Confira `base_url` ou indique um caminho dentro do site. |
| `@html-fragment-inventory` | Não foi possível analisar a página para coletar seus `id`. **Como corrigir:** Compile novamente. Se o erro se repetir, informe o problema. |
| `@unreadable` | Um arquivo HTML da compilação não pode ser lido. **Como corrigir:** Verifique as permissões dos arquivos e compile novamente. |

## Conteúdo da compilação

| Indicador | Causa e como corrigir |
| --- | --- |
| `@unsafe-artifact-entry` | A compilação contém um link simbólico, link físico ou arquivo especial. **Como corrigir:** Remova essas entradas de `assets/` e do conteúdo e compile novamente. |
| `@build-receipts-in-output` | O diretório publicado contém o diretório auxiliar `.docara/`. Ele deve ficar ao lado da compilação. **Como corrigir:** Compile de novo e não copie `.docara/` para o diretório publicado. |
| `@html-base-element` | A página contém a tag `<base>`. **Como corrigir:** Remova-a. O Docara gera links sem `<base>`. |
| `@page-build-identity` | Os metadados de idioma ou versão da documentação não correspondem ao plano da compilação. **Como corrigir:** Execute uma compilação completa. |
| `@resolved-page-plans` | O plano das páginas compiladas está ausente ou danificado. **Como corrigir:** Execute uma compilação completa. |
| `@standalone-examples` | Os arquivos dos exemplos isolados não correspondem à descrição da compilação. **Como corrigir:** Execute uma compilação completa. |
| `@discovery-files` | O conteúdo de `sitemap.xml`, `robots.txt` ou `llms.txt` difere do esperado, ou um link de `llms.txt` aponta para um arquivo inexistente. **Como corrigir:** Compile novamente. Se outro script gerar arquivos indicados em `discovery.llms_links`, execute-o antes da verificação. |

## Busca, idiomas e redirecionamentos

| Indicador | Causa e como corrigir |
| --- | --- |
| `@search-artifacts-missing` | A busca está ativa, mas os arquivos de busca não estão em `_docara/`. **Como corrigir:** Compile novamente. |
| `@search-artifacts-unexpected` | A busca está desativada, mas ainda há arquivos de busca ou links para eles. **Como corrigir:** Compile de novo em um diretório limpo. |
| `@search-index-contract` | O índice de busca não corresponde às páginas da compilação. **Como corrigir:** Execute uma compilação completa. |
| `@locale-route-contract` | Os redirecionamentos entre idiomas não correspondem a `locale_routing`. **Como corrigir:** Execute uma compilação completa. |
| `@redirect-contract` | As páginas de redirecionamento não correspondem a `redirects.json`. **Como corrigir:** Execute uma compilação completa. |

## SIMAI Framework e catálogo de componentes

| Indicador | Causa e como corrigir |
| --- | --- |
| `@framework-asset-projection`, `@framework-shell-asset`, `@vendor-asset-selection` | Os arquivos do SIMAI Framework em `_docara/` não correspondem aos fixados em `simai-framework.lock.json`. **Como corrigir:** Compile novamente sem editar manualmente os arquivos de `_docara/`. |
| `@framework-shell-stylesheet`, `@site-theme-stylesheet` | Os estilos de apresentação ou de tema do site foram alterados após a compilação. **Como corrigir:** Compile novamente. |
| `@framework-preload-order`, `@framework-preload-contract` | A ordem de pré-carregamento dos arquivos do SIMAI Framework na página difere da esperada. **Como corrigir:** Compile novamente. |
| `@component-catalog-contract`, `@component-index-contract`, `@public-registry-schema-projections` | O catálogo de componentes ou a referência dos esquemas não corresponde ao pacote do Docara. **Como corrigir:** Compile com a mesma versão do Docara instalada no projeto. |

## Código de erro em vez de indicador

| Código | Causa e como corrigir |
| --- | --- |
| `PREVIEW_BUILD_PURPOSE_FORBIDDEN` | O diretório escolhido é uma prévia, e não a compilação para publicação. **Como corrigir:** Compile o site com `docara build production` e verifique `build_production`. |
