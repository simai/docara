---
description: "Códigos de qualidade do docara qa report para cobertura, atualidade, facilidade de localização, legibilidade, acessibilidade e links. Consulte as causas e soluções."
tags: [qualidade, pontuação, erros]
---

# Erros de qualidade da documentação

Estes códigos são emitidos por [`docara qa report`](/pt-br/authoring/documentation-quality/). Aparecem no relatório `quality-report.json` de cada página e na lista «Fix first». Os problemas não interrompem a compilação. Um «warning» indica um obstáculo provável para o leitor; um «advice» sugere revisar a página. Cada verificação reprovada desconta do grupo da página 25 pontos por aviso ou 10 pontos por sugestão.

## Cobertura

| Código | Nível | Causa e como corrigir |
| --- | --- | --- |
| `QUALITY_PROFILE_PART_MISSING` | warning | Falta uma parte exigida pelo perfil da página, como passos numerados. Se o perfil foi inferido, o nível é «advice». **Como corrigir:** Adicione a parte que falta ou escolha o perfil adequado. Consulte os detalhes com `docara validate page <caminho>`. |
| `QUALITY_TEMPLATE_MISMATCH` | warning | A página não segue seu modelo de `docara.authoring.json`: falta uma seção obrigatória, há uma seção extra, a ordem está incorreta, falta um exemplo interativo ou uma seção gerada foi editada à mão. **Como corrigir:** Ajuste as seções ao modelo, liste a seção omitida intencionalmente em `template_omit` ou execute novamente o gerador da seção. Consulte os detalhes com `docara validate page <caminho>` e em [Modelos de página](/pt-br/authoring/page-templates/). |
| `QUALITY_DESCRIPTION_MISSING` | warning | Não há `description` no front matter nem em `<page>.page.json`. A descrição derivada do primeiro parágrafo não conta. **Como corrigir:** Escreva uma frase sobre o que o leitor encontrará na página. |
| `QUALITY_DESCRIPTION_LENGTH` | advice | A descrição tem menos de 40 ou mais de 160 caracteres. **Como corrigir:** Escreva uma frase dentro desse intervalo. |
| `QUALITY_PAGE_STUB` | warning | A página tem menos de 80 palavras fora dos blocos de código. **Como corrigir:** Complete a página, combine-a com outra ou marque-a com `draft: true`. |
| `QUALITY_PLACEHOLDER_LEFT` | warning | A página contém instruções do modelo criado por `docara scaffold page`. O texto dentro dos blocos de código é desconsiderado. **Como corrigir:** Substitua as instruções por conteúdo real. |
| `QUALITY_DRAFT_LINKED` | warning | A página aponta para um rascunho com `draft: true` que não foi publicado. **Como corrigir:** Publique o rascunho ou remova o link. |

## Atualidade

| Código | Nível | Causa e como corrigir |
| --- | --- | --- |
| `QUALITY_SOURCE_CHANGED` | warning | A fonte acompanhada desta página mudou desde a última revisão. A verificação requer o [acompanhamento da documentação](/pt-br/authoring/documentation-tracking/). **Como corrigir:** Atualize a página e confirme a revisão com `docara documentation plan` e `apply`. |

## Facilidade de localização

| Código | Nível | Causa e como corrigir |
| --- | --- | --- |
| `QUALITY_NOT_IN_NAVIGATION` | advice | Nenhum menu do site leva à página. **Como corrigir:** Inclua a página em um menu ou crie um link a partir da página da seção. |
| `QUALITY_NOT_IN_SEARCH` | advice | A busca está ativa, mas a página não aparece no índice. **Como corrigir:** Remova `search.indexed: false` ou, se for uma página auxiliar, exclua-a da avaliação com `quality.exclude`. |
| `QUALITY_ORPHAN_PAGE` | warning | Nenhuma outra página aponta para esta a partir do texto. Links de menu não contam e as páginas iniciais de cada idioma não são verificadas. **Como corrigir:** Adicione links em páginas que o leitor costuma abrir antes. |
| `QUALITY_NO_RELATED_LINKS` | advice | O texto não contém links para outras páginas do site nem uma seção «Veja também». **Como corrigir:** Inclua links no texto ou acrescente uma seção «Veja também». |
| `QUALITY_TOPIC_UNCLEAR` | advice | A página não tem tags e nem a descrição nem o primeiro parágrafo contêm palavras de quatro letras ou mais do título, mesmo flexionadas. **Como corrigir:** Adicione `tags` ou mencione o assunto do título na descrição. |

## Legibilidade

| Código | Nível | Causa e como corrigir |
| --- | --- | --- |
| `QUALITY_SENTENCES_LONG` | advice | A média supera 20 palavras por frase. O código em linha conta como uma palavra. São desconsiderados o texto em tabelas e os parágrafos que enumeram nomes em código, como listas de ícones. **Como corrigir:** Divida frases longas e apresente uma ideia por frase. |
| `QUALITY_SENTENCE_TOO_LONG` | advice | Há uma frase com mais de 40 palavras. Assim como no cálculo da média, tabelas e listas de nomes em código são desconsideradas. **Como corrigir:** Divida a frase em duas ou três. |
| `QUALITY_PAGE_TOO_LONG` | advice | A página tem mais de 2500 palavras fora dos blocos de código. **Como corrigir:** Divida o conteúdo por tarefas ou assuntos. |
| `QUALITY_NO_SUBHEADINGS` | advice | Há mais de 600 palavras sem nenhuma seção `##`. **Como corrigir:** Acrescente seções para facilitar a leitura rápida. |
| `QUALITY_HEADING_TOO_DEEP` | advice | Há títulos de nível 5 ou 6. **Como corrigir:** Limite a hierarquia a quatro níveis ou divida a página. |
| `QUALITY_LATIN_HEAVY` | advice | Em um idioma com escrita não latina, mais de 25% das palavras fora do código estão em caracteres latinos. **Como corrigir:** Traduza ou explique os termos e formate nomes de arquivos, campos e comandos como código. |
| `QUALITY_TERM_NOT_IN_GLOSSARY` | advice | Três ou mais termos em inglês aparecem pelo menos duas vezes no texto e não estão no glossário do site. Palavras comuns, como source, output e title, não contam. A verificação só ocorre se houver um glossário. **Como corrigir:** Explique os termos no glossário ou use palavras mais claras. |

## Acessibilidade

| Código | Nível | Causa e como corrigir |
| --- | --- | --- |
| `QUALITY_IMAGE_ALT_MISSING` | warning | Uma imagem não tem texto alternativo. **Como corrigir:** Descreva o conteúdo da imagem, por exemplo, `![Diagrama de compilação](scheme.png)`. |
| `QUALITY_LINK_TEXT_GENERIC` | warning | O texto de um link está vazio ou não identifica o destino, por exemplo, «aqui», «saiba mais» ou «click here». **Como corrigir:** Dê um nome ao destino: `[Publicar o site](/pt-br/build/publish/)`. |
| `QUALITY_HEADING_ORDER` | warning | A página não começa com um único título `#` ou contém vários títulos desse nível. **Como corrigir:** Mantenha um único `#` no início. |
| `QUALITY_HEADING_LEVEL_SKIPPED` | warning | A hierarquia de títulos pula um nível, por exemplo, de `##` para `####`. **Como corrigir:** Desça apenas um nível de cada vez. |
| `QUALITY_TABLE_HEADER_MISSING` | warning | Uma tabela não tem linha de cabeçalho. **Como corrigir:** Adicione uma primeira linha com os nomes das colunas. |
| `QUALITY_LANG_MISSING` | warning | A página compilada não possui o atributo `lang` ou o valor diverge do idioma da página. **Como corrigir:** Confira o idioma em `docara.json`. A compilação usa esse valor em `lang`. |

## Links

| Código | Nível | Causa e como corrigir |
| --- | --- | --- |
| `QUALITY_LINK_BROKEN` | warning | Um link no texto aponta para uma página ou arquivo ausente da compilação ou fora do site. **Como corrigir:** Corrija o endereço ou restaure a página. |
| `QUALITY_ANCHOR_MISSING` | warning | O link aponta para uma âncora `#…` inexistente na página de destino. **Como corrigir:** Aponte para um título existente. Renomear um título altera a âncora. |

## Erros do próprio comando

| Código | Causa e como corrigir |
| --- | --- |
| `QUALITY_BUILD_MISSING` | Não há compilação completa para verificar: falta `page-metadata.json` em `build_<env>/_docara/`. **Como corrigir:** Execute `docara build <env>` sem `--page` e gere o relatório novamente com o mesmo `--env`. |
| `QUALITY_ENVIRONMENT_INVALID` | O nome do ambiente em `--env` contém caracteres não permitidos. **Como corrigir:** Use letras, dígitos, `_` e `-`, como em `docara build`. |
| `QUALITY_MIN_SCORE_INVALID` | O valor de `--min-score` não é um inteiro entre 0 e 100. **Como corrigir:** Indique um inteiro, por exemplo, `--min-score=80`. |
| `QUALITY_TOP_INVALID` | O valor de `--top` não é inteiro. **Como corrigir:** Indique um inteiro, por exemplo, `--top=15`. |
| `QUALITY_OUTPUT_UNSAFE` | Há um link simbólico ou uma entrada de tipo incorreto no caminho do diretório `build_<env>.docara` ou do relatório, ou a gravação falhou. **Como corrigir:** Remova o link e compile novamente. |
| `QUALITY_SCORE_BELOW_MINIMUM` | No modo estrito, a pontuação ficou abaixo de `--min-score` ou `quality.min_score`. O código de saída é 1. **Como corrigir:** Corrija os itens de «Fix first» ou reduza o limite. |

## Veja também

- [Qualidade da documentação](/pt-br/authoring/documentation-quality/): como a pontuação é calculada.
- [Perfis de página](/pt-br/authoring/page-profiles/)
- [Códigos de erro](/pt-br/reference/errors/)
