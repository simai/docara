---
description: "Menu de configurações do cabeçalho: tema, tamanho da fonte, largura da página, densidade, modo de leitura e visibilidade do sumário. Veja como configurar o menu em docara.json e como o navegador guarda as escolhas."
tags: [preferências-de-leitura, preferências-de-leitura, tema, fonte, modo-de-leitura]
---

# Preferências de leitura

O botão de engrenagem à direita do cabeçalho abre o menu “Configurações”. O componente Smart `docara.preferences` usa o menu de configurações do SIMAI Framework (`sf-settings`), que abre abaixo do botão, sobre a página.

A configuração inicial oferece quatro itens: Tema, Tamanho da fonte, Largura da página e Densidade. Se o site oferecer uma escolha de cores, Cor aparecerá logo após Tema. Cada item mostra o valor atual abaixo do nome. Selecione o item para ver as opções no próprio menu. Uma seta permite voltar, e a opção atual aparece em destaque. A escolha é aplicada imediatamente, sem etapa de confirmação, e o menu volta à lista com o valor atualizado.

Pelo teclado, acione o botão de engrenagem para abrir o menu. O foco vai para o primeiro item. As setas para cima e para baixo percorrem a lista. Enter ou a barra de espaço abre as opções. Nas opções, Escape volta à lista e, na lista, fecha o menu e devolve o foco ao botão. Acionar a engrenagem novamente ou clicar fora do menu também o fecha.

## Apresentação das configurações

`reader_preferences.view` seleciona a apresentação:

| Valor | Aparência |
| --- | --- |
| `menu` | Menu de configurações do SIMAI Framework (`sf-settings`) sob o botão de engrenagem: cada item exibe seu valor atual e abre as opções no próprio menu · **Padrão** |
| `side-panel` | Painel lateral de configurações à direita, ocupando toda a altura, com a página escurecida ao fundo |

O painel lateral usa o mesmo controle de configurações do SIMAI Framework (`sf-settings`) em formato de painel. Cada configuração mostra o nome e todas as opções em linhas. Um fundo colorido destaca a opção selecionada, e o botão “Redefinir” fica na parte inferior. Use as setas para selecionar uma opção dentro da configuração e `Tab` para avançar à próxima. `sf-modal` controla a janela, o foco e o fechamento com `Escape`.

## Tema

O tema aceita três valores:

- **Usar o tema do sistema**: o tema acompanha o dispositivo;
- **Claro**: usa sempre o tema claro;
- **Escuro**: usa sempre o tema escuro.

## Cor

O item aparece somente se o autor listar as opções em `theme.choices` (consulte [Cores disponíveis para o leitor](/pt-br/settings/branding-and-theme/#cores-disponíveis-para-o-leitor)). **Cor do site** é a cor principal definida pelo autor e os demais itens são variantes. A seleção altera botões, links, fundos e bordas nos esquemas claro e escuro.

## Tamanho da fonte

**Pequeno**, **Normal** e **Grande** alteram a escala de toda a interface, incluindo o cabeçalho, o menu esquerdo, o sumário, a navegação estrutural e o texto. O texto principal de 16 px passa a 14 px ou 18 px. Menus, espaçamentos e controles acompanham a mudança.

O Docara ajusta o tamanho da fonte raiz para 87,5% ou 112,5%. A tipografia, os espaçamentos, os controles e as larguras de contêiner do SIMAI Framework usam `rem`. Assim, a interface muda de escala de modo uniforme, como quando se altera o tamanho do texto no navegador. Os percentuais respeitam o tamanho base configurado pelo leitor no navegador. Durante a preparação, os exemplos em frames isolados recebem o tamanho de fonte raiz da página.

## Largura da página

**Normal** usa a largura de grade definida pelo autor em `layout.container.max`. **Ampla** usa a maior largura de contêiner do SIMAI Framework, equivalente a `layout.container.max: 8` (`112rem`), no cabeçalho, na grade da documentação e no rodapé. Também remove o limite de comprimento das linhas em parágrafos e listas. Em telas grandes ou com o zoom reduzido, a largura se limita a esse último tamanho. Se o site já usar `max: 8`, o formato largo altera apenas o comprimento das linhas.

## Densidade

**Normal** usa os tamanhos padrão do SIMAI Framework. **Compacta** reduz em um nível o tamanho dos componentes, incluindo botões, campos, menus, tabelas e espaçamentos internos. Mais conteúdo cabe na tela, o que ajuda em páginas com muitos dados.

O autor define o padrão no campo `settings.density` (consulte [Identidade visual e tema](/pt-br/settings/branding-and-theme/#esquema-claro-e-escuro-densidade-desfoque-e-cantos)).

## Sumário e modo de leitura

À direita da navegação estrutural há dois botões. O primeiro ativa o modo de leitura. O segundo controla o sumário e fica mais próximo da coluna correspondente.

- **Ocultar o sumário da página** (ícone `dock_to_left`) oculta a coluna de sumário à direita e libera o espaço para o texto. Acione-o novamente para restaurar a coluna. O botão aparece somente onde a coluna é exibida. Em telas estreitas, um botão separado acima do texto abre o sumário.
- **Modo de leitura** deixa apenas o texto visível, ocultando o cabeçalho, o menu esquerdo, o sumário e o rodapé. Um botão redondo para sair (`radius-rounded` do Framework) aparece no canto superior direito da janela e recebe o foco. Também é possível sair com `Escape`. O foco retorna ao botão do modo de leitura.

O botão do sumário só aparece em páginas com itens no sumário. Páginas sem títulos não o exibem. A página 404 também omite o botão do modo de leitura para manter o acesso à busca no cabeçalho. Quando o leitor chega a ela com esse modo ativo, o botão para sair continua disponível.

Ambos os botões têm um rótulo fixo e o estado `aria-pressed`. O estado se aplica a todo o site e se mantém ao navegar entre páginas, recarregar ou abrir outras abas.

## Valor padrão

O autor define o tema do site em `settings.theme`. Esse valor é herdado e pode ser substituído em `section.json` e `<page>.page.json` (consulte [Identidade visual e tema](/pt-br/settings/branding-and-theme/#esquema-claro-e-escuro-densidade-desfoque-e-cantos)). A escolha local do leitor tem precedência. No painel lateral, o botão “Redefinir” remove todas as preferências pessoais e restaura os valores da página atual. Os padrões do site são “Normal” para o tamanho da fonte e a largura e o valor de `settings.density` para a densidade.

`modal_blur` e `ui_radius` são configurações do autor. São aplicadas antes da primeira exibição da página e não aparecem nas preferências do leitor.

## Quais campos mostrar

Defina os itens do menu apenas no nível do site, em `docara.json`:

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.color", "appearance.font_size", "appearance.content_width", "appearance.density"]
      }
    ]
  }
}
```

Sem o grupo `reader_preferences`, o site usa a mesma composição inicial. Tema, cor (quando existe `theme.choices`), tamanho da fonte, largura e densidade são opções integradas e aparecem mesmo que o site defina uma lista própria de campos. Os campos explícitos seguem os grupos e a ordem do autor. Uma opção integrada que falte na lista é acrescentada ao fim do seu grupo. Para ocultá-la, inclua-a em `hidden_fields`:

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "hidden_fields": ["appearance.content_width"],
    "groups": [{"id": "appearance", "fields": ["appearance.theme"]}]
  }
}
```

Se um campo constar ao mesmo tempo de um grupo e de `hidden_fields`, a compilação será interrompida.

`enabled: false` remove o botão, o componente Smart e seus recursos. Campos ou grupos desconhecidos, entradas repetidas, modos de apresentação incompatíveis e valores acima dos limites do esquema interrompem a compilação. Os campos obsoletos `appearance.modal_blur` e `appearance.ui_radius` são uma exceção: o Docara os ignora em configurações antigas. Esse grupo é proibido em `section.json` e no arquivo auxiliar de página. O conjunto de preferências do leitor deve ser consistente em todo o site.

O painel aceita navegação por teclado, mantém o foco dentro dele, devolve o foco ao botão quando fecha, aceita `Escape` para fechar e respeita a preferência por movimento reduzido.

As novas configurações são adicionadas ao registro de definições. Cada definição declara o identificador, o grupo, os valores permitidos, o tipo de controle, o efeito permitido, o momento de aplicação e as chaves de textos localizados. `docara.json` seleciona os campos registrados a exibir e não contém código executável.

## Armazenamento e privacidade

O Docara salva um único documento JSON versionado em `localStorage`:

```json
{
  "schema": 1,
  "values": {
    "appearance.theme": "dark",
    "appearance.font_size": "large",
    "appearance.content_width": "wide"
  }
}
```

A chave é isolada pelo `base_url` do site e segue o formato `docara.preferences.<site-hash>.v1`. O documento guarda apenas os valores diferentes das definições do autor. Se o site deixar de oferecer um campo, seu valor será removido na próxima abertura de uma página. A chave `docara.reading.<site-hash>.v1` armazena os estados do sumário e do modo de leitura. O armazenamento dispensa conta, servidor, análise de uso e cookies.

Um script em `<head>` restaura tema, tamanho da fonte, largura e estado dos botões antes de exibir a página, evitando a exibição momentânea de um layout incorreto. Se o armazenamento persistente estiver indisponível, a escolha vale até a próxima recarga, e o menu informa essa limitação. Alterações feitas em outra aba são sincronizadas pelo evento `storage` do navegador.

As escolhas do leitor ficam apenas no navegador. Elas preservam os arquivos-fonte e os comprovantes de compilação e não são usadas como fonte de configuração do projeto.

## Veja também

- [Identidade visual e tema](/pt-br/settings/branding-and-theme/): tema padrão do site
- [Navegação de leitura](/pt-br/settings/reading/) — sumário da página e navegação estrutural
- [Campo reader_preferences](/pt-br/reference/docara-json/#menu-leitura-e-busca)
