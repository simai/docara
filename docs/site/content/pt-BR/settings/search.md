---
description: "Como ativar a busca no navegador, excluir páginas, escolher o que entra no índice, adicionar sinônimos com tags, criar um link de busca e resolver problemas."
tags: [busca, search, índice, sinônimos, tags]
---

# Busca

O Docara gera o índice de busca junto com o site estático. A busca funciona no navegador, dispensa um banco de dados no servidor e mantém as consultas no dispositivo do leitor.

## Ativação

Adicione as configurações a `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

- `enabled` mostra o botão e a janela de busca nas páginas do escopo atual;
- `indexed` adiciona as páginas da região ao índice.

As duas configurações são herdadas por meio de `section.json` e do arquivo da página. A seção de busca aceita `$reset`, assim como branding, layout, navigation e settings (consulte [exemplo](/pt-br/settings/levels-and-inheritance/#busca)). Qualquer alteração nas opções de busca exige uma compilação completa.

## Exclusão de páginas

Para excluir uma seção dos resultados, defina em seu `section.json`:

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

`navigation.hidden` controla a presença no menu e `search.indexed` atende a outra finalidade. Uma página pode ficar fora do menu e continuar acessível por link direto ou pela busca. Nenhuma dessas configurações controla o acesso. Tanto o HTML gerado quanto o índice JSON são arquivos estáticos públicos. Mantenha dados confidenciais ou restritos fora do site portátil.

Se a busca estiver ativada para uma localidade, mas todas as páginas dela forem excluídas, a compilação será interrompida com `SEARCH_INDEX_LOCALE_EMPTY` antes de limpar a saída anterior.

## O que é indexado

O índice contém:

- título e descrição da página;
- tags `tags` no início da página;
- o caminho das seções na mesma árvore usada pelo menu;
- títulos Markdown;
- o texto visível de parágrafos, listas, tabelas e blocos de código;
- os atributos de texto dos componentes Smart: `title`, `text`, `supporting-text`, `label` e `description`.

O texto é extraído da página gerada, por isso você pode dispensar uma lista separada de componentes para a busca. O índice exclui `script`, `style`, `template`, nós ocultos (`hidden`, `aria-hidden="true"`) e parâmetros técnicos. O menu, o sumário da página, a navegação estrutural e os links de navegação usam a mesma árvore de páginas que fornece o caminho das seções no índice.

## Sinônimos por meio de tags

A busca encontra páginas pelas palavras que elas contêm. Para incluir termos que os leitores usam, como “deploy” para “publicação” ou “ícone” para “símbolo”, adicione-os às tags `tags` no início da página:

```markdown
---
tags: [implantação, publicação, deploy]
---

# Publicação do site
```

As tags entram no índice de busca. Quando uma tag corresponde à consulta, a página aparece acima das que contêm o termo apenas no texto ou nos subtítulos e abaixo das que o contêm no título. As tags ficam ocultas na página.

Uma tag pode ter uma palavra ou várias ligadas por `-`. São aceitas letras minúsculas de qualquer alfabeto, números, `.`, `_` e `-`. Exemplos: `implantação`, `i18n` e `material-symbols`. Letras maiúsculas e espaços interrompem a compilação com `FRONT_MATTER_TAG_INVALID`. A busca compara prefixos: uma tag `ícones` também corresponde a uma consulta pelo início da palavra, mas pode não corresponder a outra flexão. Acrescente as formas necessárias como tags separadas.

## Uso no navegador

A janela de busca usa o componente `sf-search` do SIMAI Framework. O Docara fornece os resultados do idioma atual, classificados pelo título, tags, subtítulos e texto. O índice é carregado somente na primeira consulta. Clique em “Buscar” ou pressione `Cmd/Ctrl + K` ou `/`, digite ao menos dois caracteres e use as setas e Enter para abrir um resultado. Em telas largas, a lista exibe à direita um trecho em torno da palavra encontrada. A janela guarda as consultas recentes no navegador. Escape limpa a consulta. Se o campo já estiver vazio, Escape fecha a janela e devolve o foco ao botão.

### Link que abre a busca

Para abrir a janela de busca por um link no texto, use `#docara-search` no lugar do endereço no Markdown:

```markdown
Não encontrou a resposta? [Abra a busca](#docara-search).
```

Use esse destino em um parágrafo, uma lista ou um botão de Hero ou CTA. A compilação gera um link para a página inicial do idioma com o atributo `data-docara-search-open`. `_docara/search.js` reconhece o atributo e abre a janela, como o botão “Buscar”. Sem JavaScript, o link leva à página inicial. Se a busca estiver desativada na página (`search.enabled: false`), o link também leva à página inicial. A página integrada [página 404](/pt-br/build/hosting/#página-404) usa o mesmo link.

A busca normaliza maiúsculas, minúsculas e Unicode e trata as letras russas *ye* (U+0435) e *yo* (U+0451) como equivalentes. Os resultados são classificados pelo título, pelas tags `tags`, pelos subtítulos, pela descrição e pelo texto principal. A busca local percorre o texto completo e compara prefixos. Ela ainda não oferece correção de digitação, análise morfológica nem busca semântica com IA.

## Se a busca não funcionar

1. Confirme se `search.enabled: true` consta no plano de página resolvido.
2. Verifique se `_docara/search-index.json` e `_docara/search.js` existem.
3. Execute `php vendor/bin/docara verify-static build_production`.
4. Corrija o primeiro erro indicado pelo código de busca e recompile o site.

“Nenhum resultado encontrado” significa que a consulta foi concluída sem correspondências. “Busca temporariamente indisponível” significa que o índice não carregou ou que seu formato diverge do contrato esperado.

## Veja também

- [Metadados da página](/pt-br/authoring/markdown/#metadados-da-página): onde definir as tags `tags`
- [Códigos de erro da busca](/pt-br/reference/errors/site/#busca)
- [Menu e seções](/pt-br/authoring/navigation/): páginas ocultas e busca
