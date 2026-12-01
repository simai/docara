---
description: "Mostre um trecho de HTML confiável em um quadro isolado, sem acesso à página de documentação e com os scripts desativados."
---

# HTML isolado

O bloco mostra HTML em um quadro isolado, sem acesso à página de documentação nem execução de scripts. Use-o quando o Markdown não for suficiente para expressar o conteúdo.

## Exemplo

:::example {label="HTML isolado"}
````markdown
:::html
```html
<article>
  <h2>Trecho independente</h2>
  <p>Esta marcação aparece separada da interface de documentação.</p>
</article>
```
:::
````
:::

## Sintaxe

~~~markdown
:::html
```html
<p>Trecho estático de origem confiável.</p>
```
:::
~~~

- O bloco exige exatamente um bloco de código com a linguagem `html`. Se faltar ou houver mais de um, a compilação para com `MARKDOWN_HTML_FENCE_REQUIRED`.
- Os estilos do site não se aplicam dentro do quadro. O trecho mantém seus próprios estilos.

## Variantes

O bloco não aceita parâmetros de estilo.

## Estados

### Isolamento

O Docara coloca a marcação em um documento independente dentro de um quadro `iframe` com o atributo `sandbox` vazio. O navegador aplica as seguintes restrições:

- Scripts não são executados e formulários não são enviados.
- O trecho não tem acesso à página de documentação, aos estilos nem aos dados do leitor.
- O quadro não pode abrir janelas nem navegar para outra página.

O quadro só carrega quando se aproxima da área visível.

## Acessibilidade

- Se você não definir um título, o quadro usa o nome acessível da chave `blocks.html` no idioma da página. Em português do Brasil, esse nome é “Exemplo de HTML”. Se o trecho for necessário para entender o assunto, descreva-o no texto.
- Dentro do quadro, valem as regras comuns do HTML. Inclua títulos, textos alternativos de imagens e rótulos dos campos no próprio trecho.
- Use Markdown para texto, links, imagens e componentes, para que estejam disponíveis na busca, no sumário e nos leitores de tela.

## Parâmetros

<!-- docara:component-parameters:start -->

Não aceita parâmetros.

<!-- docara:component-parameters:end -->

## Veja também

- [Conteúdo incorporado](../../images-and-files/embed/)
- [Exemplo interativo](../../blocks/example/)
- [Segurança](/pt-br/reference/security-and-errors/)
