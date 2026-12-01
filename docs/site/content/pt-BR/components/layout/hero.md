---
description: A área de destaque ocupa toda a largura da janela no início da landing page e reúne título, descrição, ações e imagem ou efeito de fundo.
---

# Área de destaque

A área de destaque apresenta em poucas palavras o valor da página ou do produto e sugere o próximo passo. Ela abre a landing page e aparece uma única vez. O bloco ocupa toda a largura da janela e define o próprio fundo, dispensando uma [faixa](../surface/) ao redor.

## Exemplo

:::example {label="Área de destaque"}
```markdown
:::hero
# Documentação fácil de criar e ler

O Docara transforma Markdown e configurações JSON validadas em um site estático rápido.

[Abrir o guia de início rápido](../../../start/)

![Página de documentação e seus componentes](../../../assets/hero-split.webp)
:::
```
:::

## Sintaxe

```markdown
:::hero
# Título curto

Uma ou duas frases sobre o que a página oferece.

[Ação principal](/pt-br/start/)

![Descrição da imagem](/assets/hero.webp)
:::
```

- Comece com um único título `#`, seguido de um ou dois parágrafos.
- Em seguida, inclua até dois links de ação e uma imagem, nessa ordem.
- Outros blocos do Docara e componentes Smart não podem ser aninhados na área de destaque. A compilação rejeita uma faixa ao redor dela, pois a área já controla a largura e o fundo.

Sem imagem nem efeito de fundo, a área de destaque mostra um fundo suave com detalhes semitransparentes. Ele acompanha automaticamente os temas claro e escuro.

## Variantes

### Disposição

`layout=split` coloca texto e imagem em duas colunas em telas largas,
`centered` centraliza o conteúdo e `compact` mostra uma introdução breve sem
imagem.

:::example {label="Versões centralizada e compacta"}
```markdown
:::hero {layout=centered}
# Comece com um diretório vazio

Um comando cria uma estrutura de site que você pode verificar.

[Abrir o guia de início rápido](../../../start/)
:::

:::hero {layout=compact}
# Introdução breve

A variante compacta é adequada para uma página interna sem imagem.
:::
```
:::

### Lado da imagem

`side=left` coloca a imagem ou o efeito à esquerda do texto em telas largas. Por
padrão, eles ficam à direita. A opção só funciona com `layout=split`. Na marcação, o texto vem sempre primeiro. Assim, ele é lido primeiro pelos leitores de tela e a imagem aparece abaixo dele no celular.

### Altura

`padding` define o espaço superior e inferior. Por padrão, `compact` usa `lg` e as
demais variantes usam `xl`.

| Valor | Espaço superior e inferior |
| --- | --- |
| `lg` | Nível 3 do SIMAI Framework. 16 px em telas estreitas e 24 px a partir de 960 px |
| `xl` | Nível 4 do SIMAI Framework. 24 px em telas estreitas e 32 px a partir de 960 px |
| `2xl` | Aumenta com a largura da janela, de 48 px em telas de até 400 px a 112 px em telas a partir de 1470 px |

`2xl` dá mais altura à área de destaque sem exigir CSS próprio. O botão de pausa do
efeito cabe no espaço inferior de `2xl`, por isso o bloco mantém a altura quando o efeito é adicionado.

:::example {label="Área de destaque alta"}
```markdown
:::hero {layout=centered padding=2xl}
# Documentação fácil de ler

O espaçamento da área de destaque aumenta com a largura da janela.

[Abrir o guia de início rápido](../../../start/)
:::
```
:::

### Imagem

`media` indica a função da imagem:

| Valor | Significado |
| --- | --- |
| `auto` | Imagem opcional. Se houver, aparece ao lado do texto |
| `side` | Uma imagem informativa ao lado do texto, com descrição. Somente para `layout=split` |
| `background` | Uma imagem decorativa de fundo com texto alternativo vazio `![](…)` |
| `none` | Sem imagem |

A imagem de fundo vem da imagem Markdown no fim do bloco. O arquivo precisa estar em `assets/` no projeto. A compilação rejeita endereços externos e caminhos fora do projeto. Para ajustar a posição e o preenchimento do fundo, a sobreposição e sua intensidade, use
`background_fit`, `background_x`, `background_y`, `overlay` e
`overlay_strength`. Essas opções só se aplicam com `media=background`.

:::example {label="Imagem ao lado do texto"}
```markdown
:::hero {layout=split media=side}
# Documentação que se compila com um comando

Texto à esquerda e imagem informativa à direita. A imagem tem uma descrição porque
transmite informação.

[Início rápido](/pt-br/start/quick-start/)

![Página de documentação com menu lateral e sumário](/assets/hero-side.webp)
:::
```
:::

:::example {label="Imagem de fundo"}
```markdown
:::hero {media=background background_x=right overlay=dark overlay_strength=strong}
# Documentação sem complicação

O texto continua legível sobre a camada escura.

![](/assets/hero-backdrop.webp)
:::
```
:::

### Efeito de fundo

A área de destaque pode mostrar uma animação do catálogo de efeitos da SIMAI em vez de uma imagem de fundo. Configure o catálogo uma vez em `docara.json` e escolha o efeito com `effect`. Os efeitos são incompatíveis com `media=background`.

```markdown
:::hero {layout=centered padding=2xl effect=constellation-net}
# Documentação fácil de ler

O efeito aparece atrás do texto sem dificultar a leitura.
:::
```

Com `layout=split` e sem imagem, o efeito ocupa a segunda metade da área de destaque, como uma imagem. O texto mantém o fundo normal do bloco e, em telas estreitas, o efeito passa para baixo dele. Isso só ocorre se `layout=split` for indicado explicitamente. Uma área sem `layout` e com `media=none` continua mostrando o efeito atrás do bloco inteiro.

```markdown
:::hero {layout=split padding=2xl effect=chladni}
# Documentação a partir de arquivos

O site é compilado automaticamente a partir de Markdown e configurações verificáveis.

[Começar](/pt-br/start/)
:::
```

Consulte [Efeitos de fundo](../effects/) para conectar o catálogo, escolher um efeito e configurar a política Content-Security-Policy na hospedagem.

## Estados

### Pausa e movimento reduzido

Enquanto o efeito está animado, o espaço inferior contém um botão de pausa. Se o sistema usar movimento reduzido, o efeito mostra um quadro estático.

## Acessibilidade

- O título da área de destaque é o título principal `<h1>`. Use apenas um por página.
- Links de ação são links comuns. Use Tab para focá-los e Enter para abri-los. Descreva a ação no texto, como “Abrir o guia de início rápido”.
- Imagens informativas (`side`) precisam de uma descrição. Sem ela, a compilação para. A imagem de fundo é decorativa e usa texto alternativo vazio.
- A sobreposição (`overlay`) mantém o contraste do texto sobre o fundo. Verifique a legibilidade nos temas claro e escuro.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `layout` | `split`, `centered`, `compact`, `stage` | `split` | Disposição. `split` coloca texto e imagem lado a lado, `centered` centraliza tudo e `compact` cria um bloco baixo. O nome antigo `variant` continua aceito com um aviso. |
| `padding` | `lg`, `xl`, `2xl` | — | Espaçamento interno superior e inferior. |
| `media` | `auto`, `side`, `background`, `none` | `auto` | Posição da imagem. `auto` segue a disposição, `side` coloca a imagem ao lado do texto, `background` a usa como fundo e `none` omite a imagem. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | Como a imagem de fundo preenche o bloco. |
| `background_x` | `left`, `center`, `right` | `center` | Posição horizontal da imagem de fundo. |
| `background_y` | `top`, `center`, `bottom` | `center` | Posição vertical da imagem de fundo. |
| `overlay` | `light`, `dark` | `dark` | Camada clara ou escura sobre o fundo para facilitar a leitura. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | Intensidade da camada clara ou escura. |
| `effect` | String | — | Nome do efeito de fundo do SIMAI Framework. |
| `effect_theme` | `auto`, `dark`, `light` | `auto` | Tema do efeito. Pode acompanhar a página ou usar sempre a versão clara ou escura. |
| `effect_settings` | String | — | Opções do efeito em JSON. |
| `effect_data` | String | — | Caminho a partir da pasta do site até o arquivo JSON com os dados do efeito. |
| `side` | `left`, `right` | `right` | Lado da imagem ou da cena do efeito com `layout=split` em telas largas. Na marcação, o texto vem sempre primeiro. No celular, a imagem fica abaixo dele. |

<!-- docara:component-parameters:end -->

## Veja também

- [Efeitos de fundo](../effects/)
- [Blocos de landing page](../landing-blocks/)
- [Faixa](../surface/)
- [Aviso](../../blocks/alert/) para mostrar um comunicado em um artigo
