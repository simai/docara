---
description: "Apresente um procedimento em uma lista numerada ou linha do tempo com indicação do passo atual."
---

# Passos

Este bloco mostra uma sequência curta de ações. A linha do tempo distingue os passos concluídos, o atual e os próximos. Para instruções sem indicação de estado, use uma lista simples.

Use passos para processos que seguem uma ordem. Para listar páginas ou tarefas em qualquer ordem, use uma lista comum ou uma [lista de definições](/pt-br/authoring/markdown/#listas-de-tarefas-e-definições) com o link no termo e a descrição abaixo.

## Exemplo

:::example {label="Passos"}
```markdown
:::steps {current=2}
1. Crie um projeto.
2. Adicione páginas.
3. Publique o site.
:::
```
:::

## Sintaxe

```markdown
:::steps
1. Primeira ação.
2. Próxima ação.
3. Última ação.
:::
```

- Inclua exatamente uma lista numerada. A compilação para se não houver lista ou se ela for de outro tipo.
- Escreva passos curtos em estruturas semelhantes, como “Crie…” e “Adicione…”. Use **negrito** para o título de um passo, sem acrescentar um título `###`.
- Você pode colocar os passos em uma [faixa](../../layout/surface/) para separá-los do texto principal.

## Variantes

### Aparência

`layout=timeline` exibe os passos em uma linha vertical com indicadores de estado.
`layout=list` mostra uma lista numerada compacta sem indicadores.

:::example {label="Lista sem indicadores"}
```markdown
:::steps {layout=list}
1. Prepare o Markdown.
2. Verifique o JSON.
3. Compile o site estático.
:::
```
:::

## Estados

### Passo atual

`current` indica o número do passo atual, a partir de `1`. Os passos anteriores aparecem
com uma marca de conclusão e os seguintes como pendentes. Use essa opção apenas se o leitor estiver acompanhando um processo. Sem `current`, todos os passos mostram seu número e nenhum fica em destaque.

:::example {label="Terceiro passo ativo"}
```markdown
:::steps {current=3}
1. A estrutura está pronta.
2. As páginas foram adicionadas.
3. Confira o resultado.
:::
```
:::

## Acessibilidade

- Os passos formam uma lista ordenada. Os leitores de tela anunciam o número e o texto de cada passo.
- Com `current`, o passo atual recebe `aria-current="step"` para que o leitor de tela anuncie sua posição no processo. A marca de conclusão é visual. Se o estado for importante, descreva-o no texto do passo.
- O marcador e o texto ocupam colunas separadas e não se sobrepõem quando o leitor aumenta o texto.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `layout` | `timeline`, `list` | `timeline` | `timeline` exibe uma linha com indicadores de estado e `list`, uma lista numerada. O nome antigo `view` continua aceito com um aviso. |
| `current` | número inteiro | — | Número do passo atual. Os passos anteriores são marcados como concluídos. Se omitido, nenhum passo recebe destaque. |

<!-- docara:component-parameters:end -->

## Veja também

- [Abas](../tabs/) para apresentar alternativas equivalentes
- [Listas e citações](/pt-br/authoring/markdown/#listas-e-citações)
- [Bloco expansível](../details/)
