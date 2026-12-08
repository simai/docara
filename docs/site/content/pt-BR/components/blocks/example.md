---
description: "Mostre um exemplo interativo junto com o código-fonte, teste seu comportamento em diferentes tamanhos de tela e copie a chamada."
---

# Exemplo interativo

O bloco reúne o resultado e o código-fonte. O leitor pode alternar entre as abas, testar diferentes larguras de tela e copiar a chamada exata.

## Exemplo

:::example
```markdown
:badge[Pronto]{variant=main scheme=success size=1/2}
```
:::

## Sintaxe

~~~markdown
:::example {label="Título do resultado"}
```markdown
:badge[Pronto]{variant=main scheme=success}
```
:::
~~~

- Inclua o código-fonte em um bloco `markdown` ou em um bloco `html` com `css` e `javascript` opcionais.
- `label` acrescenta uma legenda abaixo do exemplo, como em uma imagem. O texto é pequeno, usa uma cor discreta e pode ocupar várias linhas. A primeira aba sempre se chama “Exemplo” (chave `examples.example` de `lang.json`), de modo que as abas de código ficam visíveis. Sem `label`, não há legenda.
- Para reutilizar um exemplo compartilhado do projeto, indique `id="…"` em vez de incluir o código. Escolha apenas uma das formas.
- Para mostrar uma página inteira do site com os arquivos usados na compilação, indique o endereço em `src`. Consulte “Exemplo de página inteira”.

## Variantes

### HTML, CSS e JavaScript

Para uma interface pequena e independente, combine HTML com CSS e JavaScript opcionais. O exemplo roda em um quadro isolado, sem acesso à página de documentação.

:::example {label="Exemplo interativo"}
```html
<button class="example-button" type="button">Clique aqui</button>
<output class="example-result">Pronto</output>
```
```css
:root { color-scheme: light dark; }
body { color: CanvasText; background: Canvas; }
.example-button { padding: .5rem 1rem; }
.example-result { margin-inline-start: 1rem; }
```
```javascript
document.querySelector('.example-button').addEventListener('click', () => {
  document.querySelector('.example-result').textContent = 'Concluído';
});
```
:::

### Registro do exemplo

Você pode exibir os eventos e o console abaixo do exemplo. Assim, ao clicar em um botão, o leitor vê as mensagens sem abrir as ferramentas de desenvolvimento. O registro pertence ao quadro e fica desativado por padrão.

:::example {label="Links" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/pt-br/start/"><span class="sf-button-text-container">Guia</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#parâmetros"><span class="sf-button-text-container">Referência</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">Escrever</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">Não é um link</span></button>
</div>
```
```css
.links { display: flex; flex-wrap: wrap; gap: .75rem; }
```
```javascript
document.querySelector('.links').addEventListener('click', (event) => {
  const button = event.target.closest('[data-href]');
  if (!button) return;
  const href = button.dataset.href;
  docara.example.log('navigate', { href, text: button.textContent.trim() });
  if (href.startsWith('ftp:')) {
    console.warn('O navegador não abre o esquema ftp:');
  } else {
    console.log('Navegação cancelada:', href);
  }
});
```
:::

Ative o registro com os seguintes parâmetros:

~~~markdown
:::example {label="Links" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('Navegação cancelada:', href);
```
:::
~~~

- `log` contém os nomes dos eventos separados por espaços, por exemplo `log="click sf-button-press"`. O Docara escuta os eventos na raiz do exemplo antes dos próprios manipuladores e registra até eventos cuja propagação seja interrompida. Cada entrada mostra o horário, o nome e até quatro campos de `event.detail`. Valores longos são abreviados com reticências. Se o evento não tiver dados próprios, como `click`, aparecem o elemento e seu texto.
- `log_console=true` adiciona a aba “Console”, com as chamadas `console.log`, `console.info`, `console.warn` e `console.error` do exemplo e seus erros não tratados. Avisos e erros aparecem em cores diferentes. O parâmetro ativa o registro mesmo sem `log`.
- `log_open=false` mantém o registro recolhido inicialmente.
- Use `docara.example.log('submit', { plan: 'pro' })` para adicionar uma entrada pelo código. Informe o nome e, opcionalmente, os dados. A chamada funciona em qualquer exemplo com registro.

As entradas mais recentes aparecem primeiro. O contador da aba indica a quantidade de entradas. São mantidas as últimas 200. O botão de lixeira limpa a aba aberta e a seta recolhe o registro. O registro funciona em quadros isolados, exemplos integrados e visualizações responsivas.

Um exemplo integrado também pode ter um registro, inclusive recolhido ao abrir:

:::example {label="Exemplo integrado" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">Clique aqui</span></button>
```
:::

Exemplos integrados não executam scripts próprios. Incluir um script transfere o exemplo para um quadro isolado. A aba “Console” do exemplo integrado mostra o console da página inteira. Na visualização responsiva, o exemplo abre em um quadro e o registro recebe apenas o console do exemplo.

Um nome de evento inválido ou repetido, ou mais de 16 nomes, interrompe a compilação com `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`. Usar `log_open` sem
`log` nem `log_console=true` resulta em `MARKDOWN_EXAMPLE_LOG_REQUIRED`.
Os rótulos do registro vêm de `lang.json` (chaves `examples.log_*`).

### Tema próprio do exemplo

Por padrão, o exemplo segue o tema escolhido para o site e seus controles de tema ficam desabilitados. Para demonstrar o seletor de tema, adicione `theme_switch=true`. A alteração ficará restrita ao quadro do exemplo:

:::example {label="Seletor de tema" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">O tema muda apenas neste quadro.</p>
</div>
```
:::

- O exemplo sempre abre em um quadro isolado e começa com o tema da página. Ele acompanha as alterações na página até o leitor escolher um tema dentro do próprio exemplo.
- Os controles do Framework (`sf-button-group theme-switch` e os botões `sf-theme-button` e `SF.Loader.setTheme()`) funcionam dentro do quadro. A página mantém o tema e a preferência do site. A escolha feita no exemplo é temporária. Ao recarregar a página, o exemplo volta a usar o tema do site.
- Combinar `preview=inline` com `theme_switch=true` interrompe a compilação com `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`, pois o seletor mudaria o tema do site inteiro. Um valor inválido gera `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`.

### Exemplo compartilhado do projeto

Para reutilizar um exemplo em várias páginas ou idiomas, salve-o uma única vez no diretório `examples/` na raiz do projeto:

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

`index.html` é obrigatório. Os demais arquivos são opcionais. O caminho do diretório se torna
o identificador:

```markdown
:::example {id="utilities/animation-duration" label="Resultado"}
:::
```

O Docara mostra abas para os arquivos existentes e publica os arquivos necessários conforme `base_url`. Após alterar um exemplo compartilhado, compile o site inteiro. A compilação parcial é interrompida para evitar que outras páginas mantenham a versão anterior.

Salve a tradução ao lado do arquivo base, por exemplo em `index.pt-BR.html`. Se necessário, acrescente `index.pt-BR.css` e `index.pt-BR.js`. Use o código do idioma declarado em `locales` no `docara.json`. Tanto na prévia quanto nas abas de código, o Docara escolhe cada arquivo de acordo com o idioma da página. Se faltar uma variante, usa o arquivo base correspondente. Todos os idiomas compartilham o mesmo `id` e a pasta `assets/`. O arquivo base `index.html` continua obrigatório. Um código de idioma desconhecido interrompe a compilação com o erro `PROJECT_EXAMPLE_FILE_FORBIDDEN`.

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.pt-BR.html
      index.css
```

Use um caminho relativo para arquivos em `assets/`, por exemplo `assets/photo.svg`. Dentro do quadro, o caminho aponta para o diretório publicado do exemplo. Em um exemplo integrado, o Docara atualiza as referências nos atributos, inclusive em valores JSON de atributos Smart. Assim,
as imagens dispensam `preview=sandbox`. O Docara preserva o texto e os caminhos de arquivos que não estão
no diretório `assets/` do exemplo.

### Imagens nos exemplos

A documentação da SIMAI segue a regra D22. Outros sites podem adotá-la, embora o Docara não aplique a regra nem gere as imagens. A SIMAI usa gráficos SVG planos gerados por um único script a partir da paleta estática da versão fixada do SIMAI Framework (`--sf-<matiz>-<tom>` de `distr/core/css/core.css`). Não usa fotos, bancos de imagens, serviços externos nem cores escolhidas manualmente. O mesmo arquivo serve para os dois temas.

- **Coleções.** Há cinco coleções com oito imagens cada: lugares, produtos, pessoas sem traços faciais, documentos e telas, e capas. Há também um estudo de cores para demonstrar filtros, desfoque e efeitos de vidro.
- **Proporções.** As proporções são 1:1, 4:3, 3:4, 3:2, 2:3 e 16:9. O motivo principal ocupa o terço central e o lado maior mede 1200 px.
- **Nomes.** Use `<coleção>-<nn>-<proporção>.svg`, por exemplo `place-03-16x9.svg`. Reserve a variante com número e proporção em um canto (`place-03-16x9-label.svg`) para demonstrar ordenação, proporções ou recortes em galerias, carrosséis ou campos de imagem.
- **Texto alternativo.** `alt` contém uma frase breve do manifesto no idioma da página. Capas decorativas têm `alt` vazio. Para avatares, use o nome da pessoa.

Na documentação da SIMAI, o script, as imagens e `manifest.json` ficam no diretório
`assets/illustrations/` do site. Como o Docara publica apenas o diretório de cada exemplo,
`node assets/illustrations/generate.mjs sync` copia as imagens necessárias para o diretório
`assets/` de cada exemplo. A verificação do site inclui `sync --check`:
ela falha se uma cópia for diferente do original, não estiver mais em uso ou o exemplo contiver uma imagem rasterizada. Depois de atualizar as versões fixadas do Framework, gere novamente as imagens com `generate.mjs` sem argumentos.

### Exemplo de página inteira

Para demonstrar o cabeçalho, o menu, as regiões e as configurações de uma seção, mostre a página inteira. Compile-a separadamente, indique o endereço em `src` e liste seus arquivos de origem no bloco. Cada título `###` cria uma aba com um bloco de [código de um arquivo](../../code-and-data/code-from-file/):

~~~markdown
::::example {src="/pt-br/demonstrator-results/region-header/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="20-37"}
:::

### Markdown da página

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::
~~~

- Abra o bloco externo com quatro sinais de dois-pontos. Assim, os blocos internos de código podem ser fechados com três.
- `src` é um caminho a partir da raiz do site, sem domínio. Endereços externos não são aceitos.
- O bloco aceita apenas títulos `###` e blocos `:::code`. O código mostrado vem dos arquivos usados para gerar a página.
- No artigo, a visualização para desktop de 1280 px é reduzida para caber na coluna. O botão de visualização responsiva abre a página em tela cheia com as dimensões reais de desktop, tablet ou celular.
- A página exibida funciona de forma independente. `src` é incompatível com `id`, `preview`, o registro (`log`, `log_console`, `log_open`) e `theme_switch`.

Consulte o exemplo [Cabeçalho com botão de ação](/pt-br/examples/region-header/).

### Modo de exibição

`preview` determina onde o resultado aparece:

- `auto` deixa o Docara decidir durante a compilação. Markdown e HTML seguro sem estilos ou scripts próprios são integrados à página. Os demais exemplos abrem em um quadro isolado.
- `inline` integra o resultado à página. Se o exemplo precisar de isolamento, a compilação para e indica o motivo.
- `sandbox` usa um quadro isolado para exemplos com estilos, scripts ou um ambiente independente.

Com `auto`, exemplos com utilitários responsivos (`sm:`, `md:`, `lg:`, `cq-md:`…) abrem em um quadro. Esses utilitários dependem da largura da janela. Se fossem integrados, veriam apenas a largura da página.

:::example {label="Cartão responsivo" preview=sandbox}
```html
<article class="adaptive-card">
  <strong>Cartão de produto</strong>
  <span>O preço e o botão mudam de posição no celular.</span>
  <button type="button">Adicionar ao carrinho</button>
</article>
```
```css
.adaptive-card {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border: 1px solid currentColor;
  border-radius: 1rem;
}

.adaptive-card button {
  grid-column: 2;
  grid-row: 1 / span 2;
}

@media (max-width: 600px) {
  .adaptive-card {
    grid-template-columns: 1fr;
  }

  .adaptive-card button {
    grid-column: 1;
    grid-row: auto;
  }
}
```
:::

O modo escolhido e o motivo são registrados em
`build_<environment>.docara/examples.json` e podem ser consultados com `inspect page`.

### O que pode ser integrado à página

Um exemplo integrado se comporta como em uma página real. Seus menus suspensos e dicas aparecem sobre a documentação. Ele não herda os estilos tipográficos da documentação. Os componentes necessários do Framework são carregados automaticamente.

Os seguintes elementos e atributos são permitidos no HTML integrado:

- Atributos `data-*`, exceto `data-docara-*`. O valor não pode começar pelos esquemas `javascript:`, `vbscript:` ou `data:`.
- `id` em kebab-case, com pelo menos um hífen e sem o prefixo `docara-`.
- O atributo `slot` com um valor simples em kebab-case.
- O elemento `form` sem `action`, `method`, `target`, `enctype` ou `name`. O Docara cancela o envio desse formulário.
- Nos elementos Smart `sf-*`, os atributos declarados para a tag pela versão fixada do Framework.

O HTML integrado não aceita os atributos `on*`, `href`, `src`, `srcdoc`, `style`,
`action`, `formaction`, `form`, `autofocus` e `contenteditable`, nem
os elementos `script`, `style`, `link`, `iframe`, `a`, `img` ou outros que não constem na lista. Esses exemplos aparecem em um quadro.

O `id` de um exemplo integrado compartilha o espaço de nomes da página. Se coincidir com
outro exemplo ou um elemento da estrutura do site, a compilação para com
`MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE`. Renomeie `id` ou defina
`preview=sandbox`.

### O que não está disponível no quadro

O quadro do exemplo é isolado do site: o documento dele não tem endereço próprio (uma origem opaca). Por isso, dentro do quadro:

- não há `localStorage`, `sessionStorage`, cookies nem IndexedDB: usá-los não salva nada ou gera um erro;
- `history.replaceState()` e `history.pushState()` com um endereço, mesmo que seja só uma `#âncora`, geram um erro: o exemplo não muda o endereço da página;
- os formulários disparam o evento `submit`, mas o envio em si não vai a lugar nenhum: trate o evento no script do exemplo.

Guarde o estado do exemplo na memória, por exemplo em variáveis do script. Depois que a página é recarregada, o exemplo começa de novo.

## Estados

### Visualização responsiva

O botão de dispositivos no cabeçalho abre a visualização em tela cheia. O desktop usa 1280 px ou a largura disponível, se for menor. O tablet usa 768 px e o celular, 390 px. A largura real do quadro muda, e as mesmas regras de uma janela independente passam a valer. Em exemplos integrados, o quadro carrega ao abrir essa visualização e o resultado anterior continua visível até o quadro ficar pronto. Use o botão de saída ou Escape para voltar ao artigo.

### Quebra de linhas longas

Nas abas de código, você pode ativar a quebra visual de linhas longas. O código original e o texto copiado são preservados. A preferência se aplica aos exemplos e blocos de código da página e fica salva no navegador.

Você pode desativar os dois botões para o site, a seção ou a página:

```json
{
  "examples": {
    "fullscreen": false,
    "wrap": false
  }
}
```

ou para um bloco específico com `:::example {fullscreen=false wrap=false}`.

### Somente o resultado

A página inicial e as landing pages costumam mostrar apenas o resultado.
`sources=false` oculta as abas de código e o botão de quebra de linha.
O leitor vê o resultado, que continua sendo gerado a partir do código do bloco. O botão da visualização responsiva continua disponível.

:::example {label=Resultado sources=false}
```markdown
**Pronto.** O site foi compilado e verificado.
```
:::

Código-fonte deste bloco:

~~~markdown
:::example {label=Resultado sources=false}
```markdown
**Pronto.** O site foi compilado e verificado.
```
:::
~~~

Em um exemplo de página inteira com `sources=false`, você pode omitir a lista de arquivos. Escreva `:::example {src="/pt-br/start/" sources=false}` e adicione `:::` na linha seguinte.

### Em toda a largura da página

Em uma landing page (`"preset": "landing"`), `layout=wide` estende o exemplo de uma borda à outra da janela, como uma faixa de fundo. Na documentação, ele mantém a largura da coluna. Use essa opção para uma demonstração na página inicial. Com `sources=false`, aparece apenas o resultado:
`:::example {layout=wide sources=false}`.

### Exemplo para desktop

Cabeçalhos, barras de menu e layouts de página costumam ser projetados para telas grandes.
`viewport=desktop` mostra o exemplo na largura prevista de 1280 px, sem
reduzi-lo. Em colunas com mais de 512 px, é possível rolar o quadro na horizontal. Uma sombra indica que há conteúdo além da borda e o texto “1280 · 100% · rolagem” aparece acima. Em colunas mais estreitas, o exemplo se ajusta à largura disponível. Na visualização por dispositivo, ele se ajusta ao dispositivo escolhido sem rolagem.

:::example {viewport=desktop label="Barra do site com menu completo no desktop"}
```html
<div class="flex items-cross-center gap-2 p-1 bg-surface-container radius-1">
  <strong>Docara</strong>
  <div class="hidden md:flex gap-2">
    <span>Produtos</span><span>Documentação</span><span>Preços</span><span>Blog</span>
  </div>
  <span class="md:hidden">☰</span>
  <span class="m-inline-start-auto">Entrar</span>
</div>
<p class="m-top-1">Em telas com menos de 768 px, o menu se recolhe em um botão.</p>
```
:::

Esses exemplos sempre usam um quadro isolado. Ative a opção explicitamente. O Docara não detecta layouts largos de forma automática.

### Exemplo para tablet

`viewport=tablet` faz o mesmo para um tablet: o exemplo aparece com 768 px de largura, como a opção “Tablet” da visualização por dispositivo. Em uma coluna com menos de 768 px, mas com mais de 512 px, o quadro rola na horizontal e acima do exemplo aparece “768 · 100% · rolagem”. Em uma coluna com 768 px ou mais, o exemplo aparece com 768 px de largura, sem rolagem. Em uma coluna com menos de 512 px e na visualização por dispositivo, ele se comporta como um exemplo de desktop.

:::example {viewport=tablet label="Cartão: no tablet a foto fica ao lado do texto"}
```html
<div class="md:hidden p-1 bg-surface-container radius-1">
  Celular: a foto acima do texto.
</div>
<div class="hidden md:flex gap-2 p-1 bg-surface-container radius-1">
  <strong>Foto</strong>
  <span>Tablet: a foto ao lado do texto, a partir de 704 px.</span>
</div>
```
:::

Esse exemplo também sempre recebe um quadro isolado.

### Rolagem dentro do quadro

Normalmente o quadro do exemplo cresce com o conteúdo. `scroll=true` junto com `height` faz o contrário: o quadro mantém exatamente `height` pixels e a página do exemplo rola dentro dele, como em uma tela dessa altura. Assim você mostra uma página longa, um cabeçalho fixo ou um botão “Voltar ao topo”.

:::example {height=320 scroll=true label="Página longa: o cabeçalho fica no topo"}
```html
<header class="demo-head">Docara · Guia</header>
<main>
  <h2>Uma página longa</h2>
</main>
<button type="button" class="demo-top" hidden>Voltar ao topo</button>
```
```css
.demo-head {
  position: sticky;
  top: 0;
  padding: 0.75rem 1rem;
  background: var(--sf-surface-container);
  font-weight: 600;
}

main {
  padding: 0 1rem 1rem;
}

.demo-top {
  position: fixed;
  inset-inline-end: 1rem;
  bottom: 1rem;
}
```
```javascript
const main = document.querySelector('main');
for (let index = 1; index <= 12; index++) {
  const paragraph = document.createElement('p');
  paragraph.textContent = `Seção ${index}. Role a página dentro do quadro: o cabeçalho fica no topo.`;
  main.append(paragraph);
}
const button = document.querySelector('.demo-top');
addEventListener('scroll', () => {
  button.hidden = scrollY < 200;
});
button.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
```
:::

- `height` é obrigatório: sem ele, o build para com `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. A altura vai de 32 a 4000 px, como sem rolagem. A altura lembrada para o leitor não vale para esse exemplo.
- A roda do mouse rola a página do exemplo enquanto ela ainda pode rolar; depois disso, rola a documentação.
- O exemplo sempre abre em um quadro isolado, inclusive um exemplo em Markdown; `preview=inline` com `scroll=true` para o build com `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`.
- Na visualização por dispositivo, o quadro ocupa toda a altura da janela e a página do exemplo continua rolando dentro dele. `viewport=tablet` e `viewport=desktop` definem a largura e combinam com `scroll=true`; `wrap` só afeta o código-fonte.
- Um exemplo de página inteira (`src`) tem escala própria, e `scroll` não combina com ele: o build para com `MARKDOWN_EXAMPLE_SRC_CONFLICT`.

### Carregamento

O quadro isolado carrega quando chega a 600 px da área visível. Se estiver em uma aba oculta, ele carrega ao abrir a aba. Exemplos mais abaixo não atrasam a abertura da página. O quadro recebe o tema, a direção da escrita, as fontes e os tokens de cor da página para manter a aparência da documentação.

## Acessibilidade

- Use as setas para alternar as abas. Use Tab para chegar aos botões de cópia, quebra de linha e visualização responsiva.
- O quadro e as abas recebem o nome de `label`. Escreva um rótulo descritivo.
- O quadro de desktop com rolagem pode receber foco e tem um nome que indica a largura de 1280 px e a rolagem horizontal. Use as setas esquerda e direita para rolar.
- A visualização responsiva é uma caixa de diálogo. O foco permanece nela até ser fechada. Escape fecha a caixa e devolve o foco ao botão.
- O registro é uma região chamada “Registro do exemplo”. As setas mudam de aba, os leitores de tela anunciam as entradas como um registro e o botão informa se o painel está expandido.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `id` | String | — | Identificador de um exemplo compartilhado do diretório `examples/` do projeto. |
| `src` | String | — | Endereço de uma página compilada deste site para exibição por inteiro. Os arquivos da página são listados como abas dentro do bloco. |
| `label` | String | `Example` | Legenda do exemplo. Se omitida, não há legenda e o quadro recebe o nome “Exemplo”. |
| `preview` | `auto`, `inline`, `sandbox` | `auto` | Modo de exibição. `auto` escolhe conforme o conteúdo, `inline` integra o resultado à página e `sandbox` o isola em um quadro. |
| `fullscreen` | `true`, `false` | — | Botão para testar as larguras de desktop, tablet e celular. |
| `wrap` | `true`, `false` | — | Botão de quebra de linhas longas no código-fonte. |
| `sources` | `true`, `false` | `true` | Abas de código-fonte. `false` mostra apenas o resultado. |
| `layout` | `column`, `wide` | `column` | Largura do exemplo. `column` usa a largura da coluna e `wide` ocupa toda a largura da janela em uma landing page. |
| `viewport` | `column`, `desktop` | `column` | Tela prevista. `column` usa a coluna de texto e `desktop` simula um desktop de 1280 px com rolagem horizontal. Em colunas de menos de 512 px, ele se ajusta à largura disponível. |
| `height` | número inteiro | — | Altura inicial do quadro isolado em pixels, de 32 a 4000. Evita mudanças bruscas na primeira carga. Quando o resultado aparece, o quadro assume a altura real e o navegador a guarda para as próximas visitas. Reserve a altura aqui, e não com `min-height` no `html` ou no `body` do exemplo: o quadro os redefine, porque sua altura acompanha o conteúdo. |
| `scroll` | `true`, `false` | `false` | Rolagem dentro do quadro: com `true`, o quadro mantém a altura `height` e a página do exemplo rola dentro dele, como em uma tela dessa altura. Sem `height`, o build para com `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. Na visualização por dispositivo, o quadro ocupa toda a altura da janela. |
| `log` | String | — | Registro do exemplo. Lista de nomes de eventos separados por espaços, capturados na raiz do exemplo, como `"click sf-button-press"`. |
| `log_console` | `true`, `false` | `false` | Aba “Console” do registro para as chamadas `console.log`, `info`, `warn` e `error` do exemplo. Ativa o registro mesmo sem `log`. |
| `log_open` | `true`, `false` | `true` | Define se o registro fica aberto ao carregar. Com `false`, ele começa recolhido. |
| `theme_switch` | `true`, `false` | `false` | Tema independente. Com `true`, o seletor muda apenas o tema do quadro do exemplo. |

<!-- docara:component-parameters:end -->

## Veja também

- [Código](../../code-and-data/code/)
- [Código de um arquivo](../../code-and-data/code-from-file/)
- [Site, seção e página](/pt-br/settings/levels-and-inheritance/) para a herança de `examples.fullscreen` e `examples.wrap`
