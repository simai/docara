---
description: "Configure o logotipo, nome, legenda, favicon e crédito “Feito com Docara”. Defina as cores a partir de uma cor principal e ajuste o esquema claro ou escuro, o desfoque e os cantos."
tags: [logotipo, logotipo, logo, favicon, marca, tema, cor, cores]
---

# Identidade visual e tema

A identidade da marca reúne o logotipo, o nome visível, uma legenda opcional e o favicon. Esses arquivos pertencem ao projeto e são preservados ao atualizar o Docara. O componente Smart `docara.brand` monta o cabeçalho, dispensando HTML, caminhos de modelo e classes CSS nas configurações. O tema define as cores do site e o esquema claro ou escuro.

## Arquivos da marca

Coloque as imagens no diretório raiz `assets`:

```text
assets/
  logo.svg
  favicon.ico
```

Use caminhos relativos sem `..`, barras invertidas ou `/` inicial. O arquivo precisa ser regular, sem link simbólico. Em SVG, defina `viewBox` para que a imagem se ajuste a telas estreitas.

São aceitos arquivos SVG, PNG, JPG, WebP e ICO de até 2 MiB. Links simbólicos, caminhos para diretórios reservados ou de saída e logotipos escuros sem um logotipo principal são rejeitados antes de limpar a compilação anterior. O favicon pode ser SVG, PNG ou ICO.

## Configuração em docara.json

Exemplo de arquivo mínimo completo de configuração do site com a marca:

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "content_root": "content/ru",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "ru",
  "base_url": "/",
  "branding": {
    "title": "Acme",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  }
}
```

`branding.title` é o nome do produto e o nome acessível do link para a página inicial. Ele é obrigatório mesmo quando só o logotipo aparece. O mesmo `branding.logo` é usado nos temas claro e escuro. Acrescente `logo_dark` apenas quando houver um arquivo diferente para fundos escuros.

`branding.mode` controla apenas o layout:

| Valor | O que aparece | Quando usar |
| --- | --- | --- |
| `compact` | logotipo e nome na mesma linha | opção recomendada para a documentação |
| `full` | Logotipo, nome e legenda opcional | quando a legenda transmite informação importante |
| `logo` | apenas o logotipo | Para um símbolo reconhecível. `title` continua acessível aos leitores de tela |
| `text` | Nome e legenda opcional, sem logotipo | quando não há símbolo gráfico |

No modo `logo`, o cabeçalho exibe somente o logotipo. `title` permanece como nome acessível do link para a página inicial. O logotipo usa `<img>`, por isso é possível indicar um arquivo separado em `logo_dark` para o tema escuro.

Um logotipo largo com texto pode não caber no cabeçalho de um celular ao lado da busca, do seletor de idioma e das configurações. No modo `logo`, indique em `branding.logo_icon` um ícone sem texto, como um símbolo quadrado da marca. Em telas com menos de 456 px, o cabeçalho o usa no lugar do logotipo em ambos os temas. Sem `logo_icon`, o logotipo encolhe para não encobrir os botões. Abaixo de 360 px, o link do repositório sai do cabeçalho para dar espaço aos demais botões.

`branding.label` é uma segunda linha curta, como “Documentação” ou “API”. Aparece apenas em `full` e `text`. Use-a quando acrescentar informação. `branding.size` aceita `small`, `medium` ou `large` e dimensiona o conjunto seguindo a escala do SIMAI Framework. As alturas do logotipo são 24, 32 e 40 px. A largura acompanha as proporções da imagem. Um nome longo permanece em uma única linha e recebe reticências para preservar o espaço dos botões do cabeçalho.

Por exemplo, a variante com apenas o logotipo:

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "mode": "logo",
    "size": "medium"
  }
}
```

`header` é uma região do layout. Por padrão, contém a seção de sistema `docara.header`, que chama o componente Smart `docara.brand`. O componente recebe o objeto `branding` já validado. O JSON do autor dispensa tanto o HTML do logotipo quanto o caminho do modelo.

## Botão de seleção de idioma

Em sites multilíngues, o seletor de idioma aparece no cabeçalho ou, no celular, no painel lateral. O campo `header.language.trigger` de `docara.json` controla sua aparência:

| Valor | Texto do botão |
| --- | --- |
| `code` | ícone de idioma, código do idioma atual e seta (padrão) |
| `icon` | somente o ícone de idioma, em um botão quadrado como o botão de configurações ao lado |
| `name` | ícone e nome do idioma atual nesse idioma, como “Português” ou “English”, em formato de link |

```json
{
  "schema": "docara.site.v1",
  "header": {
    "language": {"trigger": "icon"}
  }
}
```

Os botões `code` e `icon` têm largura fixa para preservar a posição do cabeçalho durante o carregamento. `name` assume a largura do nome do idioma. Quando falta espaço, apenas `code` abrevia o nome para o código. `icon` e `name` preservam seu conteúdo.

## Identidade visual da seção

Em `content/api/section.json`, você pode substituir a legenda para o diretório e seus descendentes:

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "label": "API Reference",
    "mode": "full"
  }
}
```

Os outros campos são herdados de `docara.json`. Para substituir o conjunto inteiro, comece o objeto com `"$reset": true` e defina explicitamente todos os campos necessários (consulte [herança e redefinição](/pt-br/settings/levels-and-inheritance/#exemplos-de-herança-e-redefinição)).

## Crédito “Feito com Docara”

Na parte inferior do menu esquerdo, o Docara exibe uma linha com o logotipo de 14 px de altura. O texto acompanha o idioma da página, por exemplo “Made with” em inglês e “Сделано на” em russo. A linha inteira é um link para <https://docara.io/>, aberto na mesma aba. Leitores de tela anunciam a frase completa, como “Feito com Docara” em português ou “Made with Docara” em inglês. A dica de contexto também exibe a frase completa.

O logotipo é um SVG incorporado à página, com um quadrado cinza contendo um anel claro e letras na cor do texto da linha (`on-surface-variant`). Assim, a imagem se adapta aos temas claro e escuro. Ao passar o ponteiro, as letras ganham contraste e o quadrado fica vermelho.

O crédito fica fixo na base do painel, separado do menu por uma linha fina. O menu rola acima dele, deixando o crédito visível independentemente do número de itens. Em telas estreitas, ele aparece por último no painel “Navegação”, abaixo da árvore da documentação. Páginas sem menu esquerdo, como landing pages, omitem o crédito.

Para remover o crédito de todo o site, configure em `docara.json`:

```json
{
  "branding": {"credit": false}
}
```

O crédito e a linha divisória desaparecem juntos. Por padrão, `credit` vale `true`. A opção se aplica ao site inteiro. Usá-la em `section.json` ou `*.page.json` interrompe a compilação com `BRANDING_CREDIT_SITE_ONLY`. O painel de preferências do leitor não oferece essa opção.

## Esquema claro e escuro, densidade, desfoque e cantos

O grupo `settings` é herdado e pode ser substituído em `section.json` e `<page>.page.json`. Seus campos aceitam apenas os valores listados:

```json
{
  "settings": {"theme": "system", "density": "normal", "modal_blur": "none", "ui_radius": "default"}
}
```

- `settings.theme` aceita `system`, `light` ou `dark` e define o esquema na primeira visita. O leitor pode escolher outro em [preferências de leitura](/pt-br/settings/reader-preferences/), e a escolha dele tem precedência.
- `settings.density` aceita `normal` ou `compact` e define a densidade da interface. O padrão é `normal`. No modo `compact`, botões, campos, menus, tabelas e seus espaçamentos usam um tamanho abaixo na escala do SIMAI Framework. O modo é útil para páginas com muitos dados. O Docara aplica o atributo `data-sf-density="compact"` do Framework à raiz da página, por isso a densidade funciona mesmo sem scripts. O leitor pode alterá-la em [preferências de leitura](/pt-br/settings/reader-preferences/).
- `settings.modal_blur` aceita `none`, `small`, `medium` ou `large` e define o desfoque da página atrás das janelas de busca e configurações. O padrão, `none`, mantém apenas o escurecimento normal do fundo.
- `settings.ui_radius` aceita `default`, `medium` ou `large` e controla o token compartilhado `--sf-radius--ui` do Framework. `default` mantém o valor do Framework (`--sf-radius-1/3`). `medium` define `--sf-radius-1/2`, e `large` define `--sf-radius-1`. Apenas um token muda. Cada componente usa suas próprias variáveis, que recorrem a esse valor quando necessário.

O autor controla o desfoque e os cantos. Esses campos ficam fora do painel do leitor. O Framework gera os estilos, e as configurações não aceitam CSS arbitrário.

## Cores do site a partir de uma única cor

A chave `theme` em `docara.json` define a cor principal do site. O Docara deriva as demais cores a partir dela:

```json
{
  "theme": {"color": "#0a7d4f"}
}
```

Na compilação, o Docara envia a cor ao gerador de temas do SIMAI Framework (`SF.ThemePalette`, com o mesmo cálculo do componente `sf-theme-generator`). O gerador cria quatro paletas tonais: primária, secundária, complementar e neutra. São 16 tons em cada paleta, 64 variáveis `--sf-<paleta>-<tom>` e 80 variações semitransparentes `--sf-<paleta>-<tom>--alfa-<n>`, totalizando 144 variáveis. As cores de erro, aviso, sucesso e informação permanecem fixas no Framework. As paletas fornecem as cores semânticas (`--sf-primary`, `--sf-surface`, `--sf-outline` e outras), por isso botões, links, fundos e bordas mudam juntos nos esquemas claro e escuro. Os exemplos em frames recebem as mesmas cores com os demais tokens da página.

- `color` aceita `#rgb` ou `#rrggbb`, sem distinção entre maiúsculas e minúsculas. É obrigatório na ausência de `choices`.
- `hue` (0–360) e `chroma` (0–150) são opcionais e controlam o matiz e a saturação do gerador, assim como os campos de ajuste fino em `sf-theme-generator`. Quando definidos, têm precedência sobre os valores extraídos da cor. Se o site armazena uma escolha feita em `sf-theme-generator`, transfira os três valores para `theme`: `value` como `color`, além de `hue` e `chroma`.
- Sem a chave `theme`, o site usa as cores do próprio Framework e a saída é idêntica, byte a byte, à da compilação sem essa configuração.

O tom principal da paleta pode diferir da cor escolhida. O gerador extrai o matiz e a saturação e aplica suas regras para montar a paleta. Com `#0a7d4f`, a cor principal do esquema claro (`--sf-primary-40`) fica em `#006d44`.

Os tons semitransparentes definem o preenchimento dos contêineres, botões tonais e fundos de seleção ou passagem do ponteiro. Eles também acompanham a cor escolhida.

O tema vale para todo o site e deve ser definido apenas em `docara.json`. `section.json` e arquivos de página não aceitam esse campo. `settings.theme` escolhe o esquema claro ou escuro, e `theme` define as cores em si.

A compilação publica o tema em um único arquivo `_docara/docara-theme.<sha256>.css`. Cada página o carrega depois dos estilos necessários à primeira exibição. A compilação registra o link e os dados de verificação em `resolved-page-plans.json`, na seção `build.theme`. `docara verify-static` verifica se o arquivo corresponde ao registro, contém apenas as variáveis previstas (tons e variações semitransparentes) e está vinculado a cada página.

### Cores disponíveis para o leitor

`theme.choices` acrescenta a opção “Cor” a [preferências de leitura](/pt-br/settings/reader-preferences/#cor). O leitor pode escolher “Cor do site” ou uma das opções listadas. A escolha fica salva como as demais preferências:

```json
{
  "theme": {
    "color": "#005bbe",
    "choices": [
      {"id": "forest", "color": "#2e7d32", "title": {"pt-BR": "Floresta", "en": "Forest"}},
      {"id": "brick", "color": "#c62828", "title": {"pt-BR": "Tijolo", "en": "Brick"}}
    ]
  }
}
```

- `id` começa com uma letra e aceita letras latinas minúsculas, números e hífen. A palavra `site` está reservada para a opção “Cor do site”.
- `color`, `hue` e `chroma`: iguais aos da cor principal.
- `title` é o nome exibido no menu, com até 40 caracteres. Aceita uma string ou um objeto com um nome para cada idioma do site. Se faltar o nome no idioma da página, será usado o primeiro disponível.
- De 1 a 8 variantes.

`color` é opcional sem `choices`. Nesse caso, “Cor do site” usa as cores originais do Framework. A compilação gera cada variante com o mesmo gerador e a grava no arquivo de tema sob `:root[data-docara-color="<id>"]`. A escolha do leitor aplica esse atributo à raiz da página antes da primeira renderização. Sem `choices`, a opção “Cor” é omitida do menu.

Erros:

- `THEME_COLOR_INVALID` — `color` não segue `#rgb` nem `#rrggbb`, por exemplo `"green"` ou `"#0a7d4"`;
- `THEME_CHOICES_INVALID` — `choices` está vazio ou tem mais de oito itens, uma opção não contém `id`, `color` ou `title`, ou `id` se repete, vale `site` ou tem formato inválido;
- `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID`: número fora do intervalo;
- `THEME_FRAMEWORK_UNSUPPORTED` — a versão do Framework fixada em `simai-framework.lock.json` não inclui o gerador de temas. Substitua o lock por `vendor/simai/docara/stubs/portable/simai-framework.lock.json`;
- `PORTABLE_INCREMENTAL_THEME_CHANGED` — houve uma tentativa de recompilar só uma página (`build --page`) após alterar a cor. Recompile o site inteiro, pois as demais páginas ainda apontam para o tema anterior.

## Verificação

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Confira o cabeçalho, o favicon e os temas claro e escuro. Encerre a visualização com `Ctrl+C`. Se um recurso estiver ausente ou seu caminho sair do projeto, a compilação deverá parar antes de substituir a saída anterior.

## Veja também

- [Regiões do layout](/pt-br/settings/layout-and-regions/): cabeçalho como região do layout
- [Preferências de leitura](/pt-br/settings/reader-preferences/): como o leitor escolhe o tema
- [Campos branding, settings e theme](/pt-br/reference/docara-json/#aparência)
