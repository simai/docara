---
description: "Avalie a documentação de 0 a 100. Veja o que o docara qa report verifica, como a nota é calculada e como usar o modo estrito na integração contínua e a revisão de conteúdo."
tags: [qualidade, pontuação, verificação, relatório, ci, ia]
profile: reference
---

# Qualidade da documentação

`docara qa report` avalia o site compilado e atribui à documentação uma nota de 0 a 100. O relatório indica quais páginas merecem atenção e o que corrigir primeiro. `docara qa review-packet` prepara perguntas que exigem julgamento: as informações estão corretas? O texto é claro? A página resolve o problema do leitor? Uma pessoa ou um assistente de IA responde a essas perguntas.

Os dois comandos funcionam sem internet e preservam as páginas. O próprio Docara não consulta serviços de IA. Um mesmo site sempre recebe a mesma nota.

## Como executar

Primeiro compile o site e depois execute o relatório sobre essa mesma compilação:

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
php vendor/bin/docara qa report --env=production --html --top=15
```

| Parâmetro | O que faz |
| --- | --- |
| `--env` | Compilação a avaliar: `build_<env>/`. O padrão é `local`, assim como em `docara build`. |
| `--top` | Número de itens a exibir na lista de correções prioritárias. O padrão é 10. |
| `--html` | Grava também uma versão do relatório em formato de página. |
| `--min-score` | Modo estrito. O comando retorna um erro se a nota ficar abaixo do valor indicado. |
| `--json` | Mostrar o resultado em JSON. |

O relatório fica ao lado do diretório da compilação: `build_production.docara/quality-report.json` e, com `--html`, também `build_production.docara/quality-report.html`. Esses arquivos ficam fora do site publicado.

Exemplo de saída:

```text
Documentation quality: 93/100 — 102 page(s) scored, 48 need attention, 15 skipped.

  completeness   83
  freshness      n/a (documentation tracking off)
  findability    93
  readability    95
  accessibility  100
  links          100

Fix first:
  1. +0.07  /pt-br/components/images-and-files/figure/  QUALITY_DESCRIPTION_MISSING
       No description in front matter or in the page file. Add description: one sentence about what the reader gets from the page.

Biggest gains by check (fixed on every page):
  +2.86  QUALITY_DESCRIPTION_MISSING on 42 page(s)

Report (json): build_production.docara/quality-report.json
```

Quando o projeto contém `docara.authoring.json`, `docara build` exibe uma linha com a nota depois da compilação:

```text
Documentation quality: 93/100, 48 page(s) need attention (docara qa report --env=production).
```

Sem esse arquivo, a saída da compilação permanece igual. A nota por si só nunca interrompe a compilação.

## O que é verificado

As verificações estão organizadas em seis grupos. Cada uma tem um código estável, um nível e uma orientação para corrigir o problema. O nível “warning” indica que o leitor provavelmente encontrará uma dificuldade. O nível “advice” indica que vale a pena revisar a página.

| Grupo | O que é verificado |
| --- | --- |
| Completude (completeness) | A página contém os elementos exigidos pelo perfil, uma descrição (`description`) entre 40 e 160 caracteres e ao menos 80 palavras. Ela não contém instruções provisórias do modelo `scaffold page` nem links para rascunhos. |
| Atualidade (freshness) | As fontes monitoradas da página permanecem inalteradas desde a última revisão. Este grupo só se aplica quando [acompanhamento da documentação](/pt-br/authoring/documentation-tracking/) está ativado. |
| Facilidade de localização (findability) | A página aparece no menu e na busca. Outras páginas têm links para ela. Ela também aponta para outras páginas ou tem uma seção “Veja também”. Contém tags, ou pelo menos uma palavra do título aparece na descrição ou no primeiro parágrafo. |
| Legibilidade (readability) | As frases têm em média até 20 palavras, e nenhuma ultrapassa 40. A página tem até 2.500 palavras. Páginas com mais de 600 palavras têm seções `##`. Os títulos não ultrapassam o quarto nível. Em idiomas que usam outro sistema de escrita, até 25% das palavras podem estar no alfabeto latino. O glossário do site explica os termos em inglês. |
| Acessibilidade (accessibility) | As imagens têm texto alternativo (`alt`). Os links indicam o destino, evitando expressões como “aqui”. A página começa com um único título `#`. Os títulos seguem níveis consecutivos, as tabelas têm uma linha de cabeçalho e o idioma da página está definido. |
| Links | Os links levam a páginas e arquivos presentes na compilação, e as âncoras `#…` existem nas páginas de destino. |

Consulte [Erros de qualidade da documentação](/pt-br/reference/errors/quality/) para ver todos os códigos, suas causas e as correções correspondentes.

A contagem inclui o texto da página e exclui blocos de código, exemplos interativos e botões. A porcentagem em alfabeto latino só se aplica a idiomas com outros sistemas de escrita, como russo, ucraniano e chinês. O glossário do site é a página chamada `glossary.md`, `glossário.md` ou `dicionário.md`, ou a página no endereço definido em `quality.glossary`. Uma palavra em alfabeto latino iniciada por minúscula é considerada um termo quando aparece ao menos duas vezes no texto. Nomes como Docara, siglas como JSON e palavras comuns em inglês, como source, output e title, ficam fora dessa regra. Singular e plural contam como um único termo: se o glossário explica asset, a definição também cobre assets.

A verificação reconhece o tema quando pelo menos uma palavra do título, com quatro letras ou mais, também aparece na descrição ou no primeiro parágrafo, mesmo que flexionada. Por exemplo, “Erros de atualização” e “código de erro” têm um termo em comum. Palavras com hífen são comparadas por partes. Se o título só tiver palavras de até três letras, como “API”, a verificação não se aplica.

Páginas com `noindex` ficam fora da avaliação, pois o próprio site as oculta da busca.

## Como a pontuação é calculada

A fórmula é simples e vale para todos os sites:

1. Cada grupo começa com 100 pontos por página. Uma verificação reprovada de nível “warning” desconta 25 pontos. Uma de nível “advice” desconta 10. Cada verificação desconta pontos apenas uma vez por página, independentemente do número de ocorrências. A nota mínima de um grupo é zero.
2. A nota da página é a média ponderada dos grupos. Os pesos são 25 para completude, 10 para atualização, 20 para facilidade de encontrar a página, 15 para legibilidade, 15 para acessibilidade e 15 para links. Quando um grupo não se aplica, como o de atualização em um site sem monitoramento, ele é excluído e os demais mantêm suas proporções.
3. A nota de um grupo no site e a nota geral do site são médias aritméticas das notas das páginas.

Suponha que uma página não tenha descrição (completeness, warning) e que o tema esteja pouco claro (findability, advice). Ela recebe 75 em completude, 90 em facilidade de localização e 100 nos demais grupos. Sem monitoramento da documentação, os pesos somam 90. A nota da página é (25 × 75 + 20 × 90 + 15 × 100 × 3) / 90 ≈ 91.

A página recebe a indicação de que “precisa de atenção” se apresentar ao menos uma ocorrência de nível “warning”.

## O que corrigir primeiro

Para cada problema encontrado, o relatório calcula quantos pontos o site ganharia se apenas ele fosse corrigido. A lista “Fix first” ordena os itens por esse ganho. Em caso de empate, a prioridade vai para os itens de nível “warning” e depois para as páginas que recebem links de mais páginas.

Mais abaixo, “Biggest gains by check” mostra o ganho em pontos que resultaria de corrigir uma mesma verificação em todas as páginas. Use essa lista para planejar revisões mais amplas.

## Modo estrito para CI

Por padrão, o relatório oferece orientações. Para que a verificação falhe na integração contínua, defina a nota mínima:

```bash
php vendor/bin/docara qa report --env=production --min-score=80
```

Ou, uma vez, em `docara.authoring.json`:

```json
{
  "schema": "docara.authoring.v1",
  "quality": {
    "min_score": 80,
    "glossary": "/pt-br/reference/glossary/",
    "exclude": ["examples/**"]
  }
}
```

| Campo | O que define |
| --- | --- |
| `quality.min_score` | Nota mínima, de 0 a 100. Quando a nota fica abaixo desse valor, `qa report` retorna o código de saída 1 e informa `QUALITY_SCORE_BELOW_MINIMUM`. O parâmetro `--min-score` tem precedência sobre esse campo. |
| `quality.glossary` | Endereço do glossário, caso a página tenha um nome diferente de `glossary`, `glossário` ou `dicionário`. |
| `quality.exclude` | Páginas excluídas da avaliação, como exemplos de uso interno. Os caminhos são relativos ao diretório do idioma, como em `rules`. `*` corresponde a parte do nome e `**`, a qualquer sequência de diretórios. |

## Revisão de conteúdo

A verificação automática não consegue determinar se o conteúdo está correto. Por isso, `docara qa review-packet` prepara perguntas para revisão por uma pessoa ou um assistente de IA:

```bash
php vendor/bin/docara qa review-packet /pt-br/start/quick-start/ --env=production
php vendor/bin/docara qa review-packet --env=production
```

Informe um endereço para gerar o pacote de uma única página. Sem endereço, o pacote abrange todo o site. O comando grava o pacote em `build_production.docara/review-packets/`, em JSON para processamento e Markdown para leitura. Ele contém:

- quatro perguntas para cada página: o conteúdo corresponde às fontes? Está claro para o leitor? A página resolve o problema? Os exemplos funcionam?
- perguntas específicas do perfil, como “Todos os pré-requisitos aparecem antes do primeiro passo?” para uma instrução;
- o texto da página, seu perfil, o público indicado em `audiences` e as fontes monitoradas;
- violações do último `qa report`;
- o formato da resposta: pergunta, parecer (`pass`, `fail` ou `unsure`), citação e correção.

O arquivo `AGENTS.md`, criado por `docara init`, orienta o assistente de IA a executar `qa report` e `qa review-packet` para cada página alterada. As mesmas operações estão disponíveis nas ferramentas MCP `docara_qa_report` e `docara_qa_review_packet`.

## O que o relatório não verifica

- Links externos. A verificação funciona sem acesso à internet.
- A exatidão dos fatos e dos exemplos. Essas questões fazem parte do pacote de revisão de conteúdo.
- A apresentação visual e o layout. Use as verificações no navegador `docara qa smart`, `region` e `layout` (consulte [comandos da CLI](/pt-br/reference/cli/#qa)).

## Veja também

- [Perfis de página](/pt-br/authoring/page-profiles/) — elementos exigidos pelo tipo de página
- [Atualidade da documentação](/pt-br/authoring/documentation-tracking/): fonte para o grupo de atualidade
- [Erros de qualidade da documentação](/pt-br/reference/errors/quality/): todos os códigos de verificação
- [Comandos da CLI](/pt-br/reference/cli/#qa): parâmetros `qa report` e `qa review-packet`
- [Verificação da compilação](/pt-br/build/verify/)
