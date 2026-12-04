---
description: "Efeitos de fundo da área de destaque. Configure o catálogo em docara.json, escolha o efeito e o tema e consulte as regras de pausa, movimento reduzido, Content-Security-Policy e erros."
tags: [animação, animações, efeito, efeitos, effects, fundo]
---

# Efeitos de fundo

Um efeito de fundo é uma animação atrás do texto da [área de destaque](/pt-br/components/layout/hero/), como um céu estrelado, uma grade ou ondas. O efeito substitui a imagem de fundo e pode ser usado em todos os idiomas do site sem redesenho. O texto permanece selecionável e pode ser traduzido ou encontrado pela busca.

O SIMAI Framework desenha os efeitos do catálogo da SIMAI. O Docara indica qual efeito deve aparecer na área de destaque e verifica a configuração durante a compilação.

## Como adicionar um efeito

### 1. Conecte o catálogo

Configure o catálogo uma vez para todo o site em `docara.json`:

```json
{
  "effects": {
    "catalogue": "https://cdn.jsdelivr.net/gh/simai/ui-effects@264cb2efc182fd7af6bc273bdcc3006f1588af18/"
  }
}
```

`catalogue` é o endereço do catálogo. Fixe o endereço em um commit específico. Se usar uma branch
(`@main`), os efeitos do site podem mudar sem aviso. Este site usa o endereço do exemplo acima.

Há mais dois campos opcionais:

| Campo | Função |
| --- | --- |
| `index` | Caminho da lista de efeitos no catálogo. O padrão é `catalogue/index.json`. |
| `index_sha256` | Soma de verificação SHA-256 da lista. Se informada, o navegador só executará os efeitos se a lista corresponder à soma. |

### 2. Escolha um efeito

Em [effects.simai.io](https://effects.simai.io/), você pode ver todos os efeitos do catálogo, experimentar as opções e copiar a configuração. O Docara não baixa o catálogo ao compilar. A lista completa e atualizada fica nesse site.

Anote o identificador do efeito. Ele usa letras latinas minúsculas, números e hífens, como `constellation-net` ou `aurora-curtain`.

### 3. Indique o efeito na área de destaque

:::example {label="Constelações"}
```markdown
:::hero {layout=centered effect=constellation-net}
# Documentação fácil de ler

O efeito aparece atrás do texto sem dificultar a leitura.
:::
```
:::

A [página inicial](/pt-br/) deste site abre com o efeito “Figuras de Chladni” (`chladni`) e uma área de destaque com espaçamento amplo (`padding=2xl`). Você pode usar efeitos com qualquer variante da área de destaque. Escolha entre `effect` e a imagem de fundo
`media=background`.

## Parâmetros

| Parâmetro | Valor |
| --- | --- |
| `effect` | Identificador do efeito no catálogo, com 2 a 41 caracteres, ou endereço `https` do arquivo `effect.json` dentro do catálogo. |
| `effect_theme` | Versão clara ou escura do efeito. `auto` acompanha o tema da página por padrão. Você também pode escolher `dark` ou `light`. |
| `effect_settings` | Opções do efeito como objeto JSON entre aspas simples, por exemplo `'{"speed": 80}'`. Consulte as opções disponíveis para cada efeito em effects.simai.io. |
| `effect_data` | Caminho a partir da pasta do site até o arquivo `.json` que contém os dados lidos pelo efeito, por exemplo `data/registry-graph.json`. |

```markdown
:::hero {layout=centered effect=aurora-curtain effect_theme=dark effect_settings='{"speed": 80}'}
# Área de destaque escura

O efeito sempre aparece na versão escura e o texto fica claro.
:::
```

### Tema do efeito

Com `effect_theme=auto`, o efeito acompanha a troca de tema da página. Com `dark` ou `light`, o efeito mantém o mesmo tema e o texto se adapta. Enquanto o efeito carrega, a área de destaque já usa o fundo e a cor de texto do tema para permitir a leitura imediata.

Se o efeito não tiver a versão correspondente, por exemplo, se só tiver a versão escura em uma página clara, a área de destaque aparecerá sem o efeito.

### Dados do efeito

Alguns efeitos representam dados do site, como um grafo das partes do SIMAI Framework. Eles leem os dados da página em um elemento
`<script type="application/json">` cujo `id` coincide com o nome
do efeito. Salve o arquivo JSON na pasta do site e informe o caminho em
`effect_data`:

```markdown
:::hero {layout=stage effect=registry-graph effect_theme=dark effect_data="data/registry-graph.json"}
# Partes do Framework e suas relações

Cada ponto representa um componente, e as linhas indicam onde ele é usado.
:::
```

O Docara verifica se o arquivo está na pasta do site e contém JSON e o insere após os botões da área de destaque como
`<script type="application/json" id="registry-graph">`. O formato dos dados é definido
pelo efeito, sem interpretação pelo Docara. Quando o efeito é indicado por um endereço
`effect.json`, o nome vem da pasta do efeito. O arquivo pode ter até 1 MiB e é lido a cada
compilação.

## Outros efeitos

Estes três efeitos do catálogo têm versões claras e escuras. Mude o tema do site para vê-las. Cada efeito só se anima enquanto está visível na tela. O desenho é interrompido em abas ocultas.

:::example {label="Guias de luz"}
```markdown
:::hero {layout=compact effect=hex-conduits}
# Guias de luz

Pulsos luminosos percorrem uma grade hexagonal.
:::
```
:::

:::example {label="Maré de símbolos"}
```markdown
:::hero {layout=compact effect=glyph-tide effect_settings='{"charset": "binary"}'}
# Maré de símbolos

Uma onda de símbolos. A opção `charset` usa dígitos binários em vez de
hexadecimais.
:::
```
:::

:::example {label="Curvas de nível"}
```markdown
:::hero {layout=compact effect=contour-map}
# Curvas de nível

Linhas de altitude como as de um mapa topográfico.
:::
```
:::

Veja todos os efeitos do catálogo e suas opções em [effects.simai.io](https://effects.simai.io/).

## Cena em toda a área de destaque

`layout=stage` transforma a área de destaque em uma cena animada com cerca de quatro quintos da altura da janela:
82% da altura, com no mínimo 576 e no máximo 832 px. O texto fica sobre a cena. Como a cena exige um efeito, a compilação para sem `effect`. Essa variante não aceita imagens.

:::example {label="Cena em toda a área de destaque"}
```markdown
:::hero {layout=stage effect=constellation-net effect_theme=dark}
# Documentação fácil de ler
Peças prontas para uso, de tokens a componentes Smart. Carregue pela CDN, sem npm nem compilação.

[Comece em 5 minutos](/pt-br/start/quick-start/)
:::
```
:::

A cena tem algumas características próprias:

- **A cena responde ao leitor.** O efeito recebe movimentos do ponteiro, cliques, pressionamentos longos, rolagem com Ctrl e toques. O texto deixa esses eventos passarem. Apenas os links e botões são clicáveis.
- **O texto fica legível em qualquer cena.** Um degradê da cor da superfície cobre o lado do texto. Em telas largas, ele aparece à esquerda, ou à direita em idiomas escritos da direita para a esquerda. No celular, aparece na parte de cima.
- **A cena continua visível no celular.** O texto aparece na parte superior, sobre o degradê.
- **O título é maior.** A escala de títulos de destaque do SIMAI Framework usa o tamanho 11 em telas largas e 9 no celular.
- **É possível pular a cena pelo teclado.** Ao pressionar Tab pela primeira vez, aparece o link “Pular a cena”, que leva ao bloco seguinte. O rótulo vem da chave `effects.skip` do arquivo `lang.json`.

`effect_theme` define o tema da cena. Por exemplo, `dark` mantém a aparência noturna nos dois temas da página. A cena herda o idioma e a direção da escrita da página. A pausa, o quadro estático para movimento reduzido e a interrupção fora da tela funcionam como nos outros efeitos.

## Pausa e movimento reduzido

Enquanto o efeito está animado, o botão “Pausar a animação de fundo” aparece no canto inferior direito da área de destaque, ou no esquerdo em idiomas escritos da direita para a esquerda. Ele deixa o texto e a imagem visíveis mesmo no celular. Clique novamente para retomar. O navegador lembra a escolha para todo o site.

O botão cabe no espaço inferior da área de destaque. Com `padding=2xl`, a altura da seção permanece igual. Com `lg` e `xl`, o espaço inferior de uma seção com efeito aumenta para 52 px em telas estreitas e para 56 px a partir de 960 px.

Se o leitor tiver ativado a redução de movimento no sistema, o efeito mostra um quadro estático e o botão não aparece.

Os rótulos do botão vêm das chaves `effects.pause` e `effects.play` do arquivo
`lang.json`. Russo e inglês já incluem esses rótulos. Para outros idiomas,
defina-os conforme a referência de [rótulos de interface de lang.json](/pt-br/reference/lang-json/).

## Telas estreitas

Em telas com menos de 704 px, a área de destaque usa uma coluna e o texto ocupa toda a largura. Para evitar que o efeito fique atrás do título, do texto e dos botões, a animação é pausada e ocultada junto com o botão de pausa. A seção mantém o fundo inicial. Acima de 704 px, o efeito volta a aparecer.

## Quando o efeito não aparece

O site continua estático. O navegador do leitor carrega o efeito do catálogo. A área de destaque aparece sem o efeito nos seguintes casos:

- O navegador não consegue baixar os arquivos do catálogo, por exemplo, se o leitor estiver offline.
- A soma de verificação do arquivo de efeito não corresponde à lista do catálogo.
- O efeito não tem versão para o tema selecionado.
- O site foi compilado com uma versão do SIMAI Framework anterior a `ui-08c07b3e938a`, sem suporte a efeitos. O Docara inclui uma versão compatível.

Para descobrir o motivo, use as ferramentas de desenvolvimento do navegador. Na seção de destaque, o atributo `data-sf-effect-state` tem o valor `refused` ou `failed`, e `data-sf-effect-reason` indica a causa, por exemplo `fetch-failed` ou
`integrity`.

## Content-Security-Policy

O Docara não define o cabeçalho Content-Security-Policy. Se a hospedagem o adicionar, permita os recursos necessários para o efeito:

| Diretiva | O que permitir | Motivo |
| --- | --- | --- |
| `connect-src` | O endereço do catálogo, por exemplo `https://cdn.jsdelivr.net` | O Framework baixa a lista e os arquivos do efeito e confere as somas de verificação |
| `script-src` | `blob:` | O arquivo verificado é executado na memória do navegador, sem um segundo download |
| `script-src` | Os scripts incorporados à página (`'unsafe-inline'` ou seus hashes) | O script curto `<script data-docara-effects>` informa ao Framework o endereço do catálogo |

Sem essas permissões, o navegador bloqueia o efeito e a seção aparece sem ele.

## Erros de compilação

Uma configuração incorreta do efeito interrompe a compilação. Consulte as causas e soluções em [erros de páginas](/pt-br/reference/errors/content/) e [erros de configuração do site](/pt-br/reference/errors/site/).

| Código | Quando ocorre |
| --- | --- |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` não é um identificador de efeito nem um endereço `effect.json`. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect_theme`, `effect_settings` ou `effect_data` foi indicado sem `effect`. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` não é um objeto JSON. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | O arquivo indicado por `effect_data` não existe na pasta do site. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | O arquivo indicado por `effect_data` não contém JSON válido ou ultrapassa 1 MiB. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` deve ser um caminho até um arquivo `.json` na pasta do site. Links e caminhos que saem da pasta com `..` são rejeitados. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | A área de destaque contém um efeito e uma imagem de fundo ao mesmo tempo. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | O valor de `effect_theme` precisa ser `auto`, `dark` ou `light`. |
| `EFFECTS_CATALOGUE_REQUIRED` | A página usa um efeito, mas falta `effects.catalogue` em `docara.json`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | O endereço do efeito está fora do catálogo configurado. O Docara só compila efeitos desse catálogo. |
| `EFFECTS_CATALOGUE_INVALID` | O endereço do catálogo não usa `https://`, não termina em `/` ou contém caracteres inválidos. |
| `EFFECTS_INDEX_INVALID`, `EFFECTS_INDEX_SHA256_INVALID` | `index` deve ser um caminho até `.json`, e `index_sha256` deve ter 64 caracteres hexadecimais. |
