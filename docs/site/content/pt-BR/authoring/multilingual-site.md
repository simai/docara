---
description: "Configure um site multilíngue com quantas localidades BCP 47 precisar. Defina endereços, direção da escrita e textos da interface e acompanhe a atualização das traduções."
tags: [i18n, l10n, tradução, traduções, localização, multilinguismo, idioma, idiomas]
---

# Site multilíngue

Um projeto Docara pode declarar qualquer quantidade de localidades com tags BCP 47, como `ar`, `zh-Hans`, `fr-CA` ou `sr-Latn-RS`. Cada localidade tem sua própria árvore Markdown, um prefixo de URL público, a direção da escrita e uma cadeia explícita de idiomas alternativos para os textos comuns da interface. Um só comando compila todas as localidades declaradas.

Neste exemplo, o inglês é o idioma principal do site, publicado em `/en/`. Os autores escrevem em russo (`/ru/`), e o conteúdo é traduzido para inglês e árabe (`/ar/`). O endereço `/` sempre redireciona para a localidade principal.

## 1. Crie a mesma estrutura de conteúdo para cada idioma

```text
content/
  en/
    index.md
    guide/
      install.md
  ru/
    index.md
    guide/
      install.md
  ar/
    index.md
    guide/
      install.md
```

Uma página mínima em inglês, `content/en/index.md`:

```markdown
# Documentation

Start with the installation guide.
```

Crie as páginas dos outros idiomas nos mesmos caminhos relativos. A correspondência entre `index.md` e `guide/install.md` vincula as páginas para `hreflang` e para o seletor de idioma. O Docara só oferece traduções existentes.

Cada idioma precisa de seu próprio arquivo `content/<idioma>/lang.json` com textos da interface, como “Buscar”, “Ir para o conteúdo” e “Copiar”. Sem ele, a compilação é interrompida com o código `MESSAGE_NOT_FOUND`. Para inglês e russo, copie os arquivos incluídos no pacote:

```bash
cp vendor/simai/docara/stubs/minimal/en/content/en/lang.json content/en/lang.json
cp vendor/simai/docara/stubs/minimal/ru/content/ru/lang.json content/ru/lang.json
```

Para outro idioma, traduza um desses arquivos. O arquivo pode estar incompleto se a localidade declarar um idioma alternativo. Nesse caso, os textos obrigatórios que faltam vêm desse idioma, e os demais usam os textos integrados do Docara (consulte o passo 2).

## 2. Declare os idiomas

Substitua `docara.json` por este registro completo:

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "content_root": "content/en",
  "default_locale": "en",
  "documentation_version": "current",
  "base_url": "/",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russo",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "translations.lock.json"
  },
  "branding": {
    "title": "Acme",
    "label": "Docs",
    "mode": "text",
    "size": "medium"
  },
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Todas as localidades listadas em `fallbacks` também precisam constar do registro. O arquivo árabe `content/ar/lang.json` pode ser parcial: os textos obrigatórios que faltam vêm do arquivo inglês `content/en/lang.json`. Esse mecanismo se aplica apenas à interface. O conteúdo Markdown requer tradução própria. Para uma escrita da direita para a esquerda, defina `"direction": "rtl"` explicitamente.

Cada localidade também pode ter seu próprio menu superior. Por exemplo, `content/ar/section.json` define os rótulos em árabe:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "start", "label": "البدء السريع", "href": "/ar/start/quick-start/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Já `content/en/section.json` define uma composição independente:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "docs", "label": "Documentation", "href": "/en/"},
      {"id": "components", "label": "Components", "href": "/en/components/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Cada idioma pode ter um número diferente de itens. Traduza os rótulos de cada menu explicitamente.

## 3. Mantenha as traduções atualizadas

`translation_tracking` preserva as rotas, os idiomas alternativos e `missing_page_policy`. Ele compara o Markdown e o `lang.json` de cada tradução com o idioma de origem (`source_locale`, russo neste exemplo) e gera um relatório sem interromper a compilação:

```bash
php vendor/bin/docara translations status
php vendor/bin/docara translations status --locale=en
php vendor/bin/docara translations status --status=stale --json
```

Páginas com o mesmo caminho relativo são vinculadas automaticamente. Se os caminhos forem diferentes, atribua o mesmo `translation_key` às duas páginas. Títulos semelhantes por si só não criam o vínculo. Registre as exclusões intencionais em `translations.lock.json` com a justificativa obrigatória.

Preserve na tradução os níveis de título, os blocos `:::` e seus parâmetros, os links, as tabelas, as listas e os blocos de código. Divergências de estrutura geram o status `structure_mismatch`. Você pode adaptar:

- os títulos, rótulos, parágrafos e textos de links;
- a parte do link interno que identifica o idioma e a âncora: `/fr/start/quick-start/#modifier-une-page` e `/en/start/quick-start/#change-a-page` são equivalentes, assim como `#modifier-une-page` e `#change-a-page`;
- o caminho de um link externo no mesmo site: `https://semver.org/lang/ru/` e `https://semver.org/` contam como o mesmo link, permitindo direcionar o leitor à versão da página externa no idioma dele;
- nos parâmetros dos blocos `:::`, o texto para o leitor (`label`, `title`, `alt`, `caption`, `text`), o tamanho do arquivo (`file_size`), a aba selecionada (`default`) e a parte que identifica o idioma nos endereços em `src` e `href`. `/ru/demo/` e `/en/demo/` são equivalentes, assim como `inputs.json` e `inputs.en.json`;
- o conteúdo dos blocos de código, como comentários e textos de exemplo. A comparação considera apenas a quantidade de blocos e o idioma declarado em cada um.

Após revisar a tradução, gere um plano vinculado aos hashes dos arquivos. Aplique-o pelo identificador retornado:

```bash
php vendor/bin/docara translations accept \
  --locale=en --key=guide/install.md --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

Você pode aceitar várias traduções revisadas em um só plano. Repita `--key`, selecione uma seção pelo prefixo da chave ou aceite o resultado de um relatório filtrado:

```bash
# Duas chaves
php vendor/bin/docara translations accept --locale=en \
  --key=guide/install.md --key=guide/update.md --review=human_reviewed --dry-run --json
# Toda a seção guide/
php vendor/bin/docara translations accept --locale=en --prefix=guide/ --dry-run --json
# Tudo o que translations status --locale=en --status=unverified exibe
php vendor/bin/docara translations accept --locale=en --status=unverified --dry-run --json
# Strings de lang.json
php vendor/bin/docara translations accept --locale=en --kind=lang --status=stale --dry-run --json
```

O plano inclui somente os itens selecionados com status `unverified` ou `stale`, discriminados em `accepted`. Os itens com outros status (`orphan`, `missing`, `structure_mismatch` etc.) são preservados e aparecem em `skipped`. O plano registra os hashes de todos os arquivos lidos e é aplicado pelo mesmo comando `--apply=<plan-sha256>`. Uma exceção (`--exclude-reason`) continua sendo definida para uma única chave.

Se o Markdown, `lang.json`, a configuração ou o arquivo de lock mudar entre os comandos, a aplicação será interrompida. `ai_verified` indica que um assistente de IA verificou a tradução quanto ao conteúdo e aos aspectos técnicos. `human_reviewed` exige uma revisão editorial separada. O compilador opera sem chamar IA, acessar a rede ou alterar as fontes.

### Partes geradas automaticamente

Algumas partes da página podem vir de um script do projeto, como a linha com o número da versão ou uma referência gerada a partir do código. Elas mudam a cada lançamento, mesmo quando o texto continua atual. Para preservar a validade da tradução, delimite esse trecho com marcadores, cada um em sua própria linha:

```markdown
<!-- docara:generated -->
Versão atual: 2.4.1
<!-- /docara:generated -->
```

O conteúdo entre os marcadores é desconsiderado na avaliação da atualização e na comparação da estrutura. Seu script deve gerar essa parte em cada idioma. O Docara não a cria nem a traduz, e os marcadores ficam ocultos no site.

## Modo estrito publish-current

No modo `report`, a compilação publica todas as traduções no estado em que estão. Para evitar que os leitores vejam traduções desatualizadas ou sem revisão, ative o modo estrito:

```json
{
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "publish-current",
    "lock_file": "translations.lock.json"
  }
}
```

Regra aplicada a cada página da localidade de destino:

| Estado da tradução | O que é publicado no endereço da tradução |
| --- | --- |
| `current`, `excluded` | a tradução como está |
| `stale`, `unverified`, `structure_mismatch` | página de origem com aviso no idioma de destino |
| `orphan` | nada: a página não tem original |
| `missing` | como antes, conforme `locales.missing_page_policy` |
| `duplicate_key` | a compilação é interrompida porque a página a publicar é ambígua |

Exibir a página de origem preserva o endereço da tradução, que pode já estar em links, favoritos e no seletor de idioma. O original também é mais fiel que uma tradução desatualizada. Se a página estiver ausente (`missing`), ela continuará ausente, conforme a regra `missing_page_policy`.

Uma página com o texto original:

- usa menu, tema e interface da localidade de destino (`lang="en"`), com título e conteúdo da página de origem;
- identifica o texto com o idioma original: `<article>` e os itens do sumário recebem `lang` da localidade de origem, além de `dir` quando a direção da escrita muda. Assim, leitores de tela usam a voz adequada ao conteúdo. O aviso e o restante da interface continuam no idioma de destino;
- começa com um aviso e um link para o original (veja o texto abaixo);
- recebe `<meta name="robots" content="noindex">` e `canonical` apontando para a página de origem. A página fica fora de `hreflang`, tanto da própria página quanto da original, da busca interna e de `sitemap.xml`.

O aviso padrão em inglês é “This page is being translated; the original is shown ({source}).”, com um texto equivalente em russo. Você pode definir sua versão em `content/<locale>/lang.json` pela chave `language.fallback_notice`. `{source}` é substituído por um link para a página de origem:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "language": {
    "fallback_notice": "This page is being translated; showing the Russian original ({source})."
  }
}
```

Os textos de interface em `lang.json` com status `stale`, `unverified` ou `structure_mismatch` são substituídos pelos da localidade de origem. Para um texto ausente, continuam valendo as regras de idioma alternativo da localidade.

A compilação informa os itens retidos:

```text
Translations held back (mode publish-current): 2 page(s) show the source text, 1 page(s) withheld, 1 string(s) show the source text.
- source_fallback  stale        guide/install.md [en] content/en/guide/install.md
- source_fallback  unverified   components.md [en] content/en/components.md
- withheld         orphan       legacy.md [en] content/en/legacy.md
- source_string    lang:search.placeholder [en]
```

A mesma lista fica registrada no comprovante `build_<environment>.docara/translation-publication.json`. O modo `report` mantém o comportamento anterior.

## 4. Compile e verifique todos os idiomas

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Verifique o redirecionamento de `/` e depois `/ru/`, `/en/` e `/ar/`. Nas páginas vinculadas, teste o botão com ícone do seletor de idioma, o menu de localidades e `hreflang`. Na página em árabe, o elemento HTML raiz deve conter `lang="ar"` e `dir="rtl"`. O índice de busca guarda a localidade de cada registro e mantém separadas as rotas iguais em idiomas diferentes.

## Quando falta uma tradução

Com `missing_page_policy: "skip"`, se `content/ar/guide/install.md` estiver ausente, a página de instalação em árabe será omitida e o seletor de idioma não apontará para uma URL inexistente. Para exigir simetria, escolha `"error"`. A compilação indicará o caminho exato do arquivo que falta. Evite copiar Markdown em russo como substituto oculto da tradução: quando o endereço for necessário antes da tradução, escolha `"redirect"` ou `"source"` (veja abaixo). Quando um texto da interface vier de `fallbacks`, o relatório indicará a localidade usada como alternativa e continuará a marcar como ausente a tradução própria.

## Idioma de autoria, estado do idioma e redirecionamentos

Essas configurações seguem o padrão comum de localização da SIMAI: as páginas são escritas em um único idioma e traduzidas primeiro para o inglês, e o leitor nunca vê texto em outro idioma no endereço do seu próprio idioma.

```json
{
  "default_locale": "ru",
  "authoring_locale": "ru",
  "locales": {
    "missing_page_policy": "redirect",
    "ru": {"label": "Русский", "direction": "ltr", "content_root": "content/ru", "public_prefix": "ru"},
    "en": {"label": "English", "direction": "ltr", "content_root": "content/en", "public_prefix": "en"},
    "it": {"label": "Italiano", "direction": "ltr", "content_root": "content/it", "public_prefix": "it"},
    "de": {"label": "Deutsch", "direction": "ltr", "content_root": "content/de", "public_prefix": "de", "state": "in_progress"}
  }
}
```

- `authoring_locale` é o idioma em que as páginas são escritas. Ele pode ser diferente de `default_locale`: mais tarde, o idioma principal pode passar a ser o inglês sem alterar a origem. Quando um idioma não tem a própria lista `fallbacks`, o Docara monta a cadeia sozinho: primeiro o inglês, depois o idioma de autoria. No exemplo, o italiano tem a cadeia `it → en → ru`, e o inglês, `en → ru`. Com `translation_tracking` ativo, o seu `source_locale` deve coincidir com `authoring_locale`.
- `state` do idioma: `published` (padrão) significa que todos veem o idioma; `in_progress` significa que as páginas do idioma são compiladas apenas na pré-visualização (`docara preview`) e ficam fora da compilação normal; `planned` significa que o idioma não é compilado. Um idioma não publicado não aparece no seletor de idioma, em `hreflang` nem no mapa do site. O idioma principal deve estar sempre publicado.
- `missing_page_policy: "redirect"`: quando falta uma página em um idioma publicado, o endereço dela leva à mesma página no primeiro idioma da cadeia que a tenha. No exemplo, `/it/guide/install/` leva a `/en/guide/install/` e, se também não houver a página em inglês, a `/ru/guide/install/`. Se a página não existir em nenhum idioma, o endereço não existe e o servidor responde com a página 404.
- `missing_page_policy: "source"`: o endereço de uma página ausente não redireciona; ele mostra, no mesmo lugar, a mesma página do primeiro idioma da cadeia que a tenha (a mesma escolha de `"redirect"`). O menu, o cabeçalho e a interface permanecem no idioma do endereço (`<html lang="it">`), o texto do artigo é marcado com o idioma do original (`<article lang="en">`), e antes dele aparece um aviso no idioma do endereço com um link para o original: o texto `language.fallback_notice` de `lang.json`, o mesmo do [modo publish-current](#modo-estrito-publish-current). A página recebe `<meta name="robots" content="noindex">` e `<link rel="canonical">` para o original e fica fora de `sitemap.xml`, de `hreflang` e da busca do site. Os arquivos e as imagens do idioma de origem são publicados sob o prefixo do idioma do endereço para que os links relativos do artigo funcionem. No recibo da compilação `resolved-page-plans.json`, essa página tem `translation_fallback` com o status `missing`, a localidade de origem e o caminho do arquivo de origem.
- Os endereços de um idioma ainda não publicado levam ao idioma principal: no exemplo, `/de/guide/install/` leva a `/ru/guide/install/`.

O Docara gera um site estático, por isso o redirecionamento é uma pequena página HTML com `<meta http-equiv="refresh">`, `noindex` e um link canônico para a página de destino. O texto dela fica no idioma do endereço. Isso funciona em qualquer hospedagem estática; uma resposta 302 só é possível quando o próprio servidor é configurado para isso. Os redirecionamentos não entram no mapa do site nem em `hreflang`, e a compilação grava a lista de todos eles em `locale-routes.json`, ao lado dos outros relatórios da compilação. A raiz do site `/` leva ao idioma principal da mesma forma quando `locale_routing.root: "redirect"` está definido.

## Como os idiomas funcionam

### Separação dos dados

- `docara.json`, `section.json`, `*.page.json` e o catálogo de componentes armazenam estrutura, identificadores, parâmetros e relações;
- o Markdown contém o conteúdo traduzível de cada localidade;
- `content/<locale>/lang.json` armazena apenas os textos recorrentes da interface. O texto das páginas e os parâmetros dos componentes permanecem em suas fontes;
- PHP, JavaScript e os modelos usam identificadores semânticos de mensagens, sem testar valores específicos como `ru` ou `en`.

Assim, a inclusão de um idioma dispensa ramificações novas no gerador ou cópias de código PHP.

### Registro de idiomas e endereços

```json
{
  "default_locale": "en",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russo",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    },
    "fr-CA": {
      "label": "Français (Canada)",
      "direction": "ltr",
      "content_root": "content/fr-CA",
      "public_prefix": "fr-ca",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  }
}
```

A chave da localidade é uma tag BCP 47 canônica. `public_prefix` controla apenas o endereço e pode ser diferente da tag. Os valores de `content_root` de localidades distintas não podem se sobrepor. O registro `locales`, `default_locale` e `locale_routing` são definidos exclusivamente em `docara.json`.

`locale_routing.strategy: "prefixed"` ativa endereços simétricos: cada localidade, inclusive a principal, exige um prefixo. O inglês é publicado em `/en/` e o russo em `/ru/`. `root: "redirect"` cria uma página estática `/` que leva a `default_locale`. A seleção automática pelo idioma do navegador fica desativada para associar cada endereço a um idioma estável. Com `legacy_unprefixed_redirects: true`, a compilação redireciona cada endereço antigo sem prefixo e grava os redirecionamentos em `build_<environment>.docara/locale-routes.json`. Os redirecionamentos específicos do projeto são definidos em [`redirects.json`](/pt-br/authoring/redirects/).

Projetos existentes podem adotar os prefixos mais tarde. O modo `strategy: "default_unprefixed"` mantém vazio o prefixo da localidade principal e a publica na raiz, como nas versões anteriores do Docara. Esse também é o modo do projeto inicial `minimal`. Ambos os modos passam pela mesma validação, mas suas regras são mutuamente exclusivas na configuração.

`locales.missing_page_policy: "skip"` publica apenas páginas existentes. `"error"` exige o mesmo conjunto de endereços em todas as localidades e interrompe a compilação com `LOCALE_PAGE_MISSING` e o caminho esperado do arquivo ausente. O valor `"redirect"` leva o endereço de uma página ausente a um idioma de respaldo, e `"source"` mostra nesse endereço a página do idioma de respaldo com um aviso, `noindex` e um link canônico para o original (veja [acima](#idioma-de-autoria-estado-do-idioma-e-redirecionamentos)). Os demais modos não usam texto de páginas de outra localidade.

### Textos de interface e idioma de respaldo

Os textos comuns da interface ficam no `content/<locale>/lang.json` de cada localidade. O Docara oferece valores padrão para os botões de copiar e quebrar linhas de código, os controles de visualização responsiva dos exemplos, o tamanho da fonte e a largura da página, o título “Configurações” e o botão “Redefinir configurações” do painel, os botões “Modo de leitura” e “Ocultar sumário” e o botão que pausa a animação de fundo do Hero (`effects.pause`, `effects.play`). Há valores integrados em inglês e russo. A seleção usa o subtag principal do idioma: `ru` e `ru-RU` recebem os textos russos, enquanto localidades sem conjunto próprio recebem os ingleses.

Uma chave definida em `lang.json` sempre prevalece sobre o valor integrado, permitindo personalizar qualquer texto. Os textos principais do cabeçalho, da busca, da navegação e das configurações são obrigatórios. Cada localidade precisa de um arquivo próprio ou a compilação falhará. Esse arquivo pode ser parcial: o Docara procura os textos obrigatórios ausentes na cadeia explícita `fallbacks` e usa os valores integrados para os itens que os oferecem. O nome de um idioma por si só não define uma alternativa, e esse mecanismo não substitui páginas Markdown. Consulte todas as chaves em [Textos de interface de lang.json](/pt-br/reference/lang-json/).

### Resultado da compilação

Cada localidade ganha sua própria árvore de endereços, `lang`, `dir`, navegação e catálogo de componentes traduzido. Páginas correspondentes recebem `hreflang` e um seletor de idioma. Cada página de conteúdo tem uma URL canônica que aponta para ela mesma. `hreflang="x-default"` aponta para o redirecionamento estável da raiz. Para idiomas escritos da direita para a esquerda, defina `"direction": "rtl"` explicitamente. O Docara acrescenta `dir="rtl"` ao elemento HTML raiz e usa a direção definida no projeto.

Se uma página equivalente estiver ausente na árvore de outro idioma, o seletor não cria um destino. Ele vincula apenas páginas com caminhos relativos iguais ou com o mesmo `translation_key`.

### Estados das traduções

`translation_tracking` gera relatórios de forma independente. Ele preserva os mecanismos de idioma alternativo, os endereços e `missing_page_policy` e informa os status `current`, `stale`, `missing`, `unverified`, `orphan`, `duplicate_key`, `structure_mismatch` e `excluded`. O modo `report` (padrão) apenas informa os status. O modo `publish-current` é descrito [acima](#modo-estrito-publish-current).

Para cada tradução, o relatório também mostra as marcas do padrão SIMAI: `translation_status` é `machine` (nenhuma pessoa revisou a tradução), `reviewed` (revisada e aceita com `--review=human_reviewed`) ou `outdated` (a origem mudou depois da aceitação), e `translated_at` é o dia em que o texto da tradução foi aceito na forma atual. A impressão digital da origem fica em `source_sha256`.

O relatório em texto começa com uma linha por idioma:

```text
ru       source 100%
en       100%  outdated 3
it        42%  missing 12  (in_progress)
```

`translations status --check` serve para CI: o comando termina com erro quando há uma chave duplicada, uma página sem origem ou um texto da interface sem tradução para o inglês. Traduções ausentes, desatualizadas e excedentes entram no relatório, mas não interrompem o lançamento.

## Como adicionar outro idioma

Um único comando adiciona o idioma:

```bash
php vendor/bin/docara locale add en --dry-run
php vendor/bin/docara locale add en
```

`--dry-run` mostra todas as alterações previstas sem gravar arquivos. Sem essa opção, o comando:

1. Adiciona a localidade a `locales` no arquivo `docara.json`. Usa como rótulo o nome do idioma nesse próprio idioma (`English`, `Deutsch`), a direção de escrita habitual (`rtl` para árabe, hebraico e persa) e o código em minúsculas como prefixo de URL (`fr-ca` para `fr-CA`). Para definir o rótulo e a direção explicitamente, use `--label="Français (Canada)" --direction=ltr`.
2. Cria o diretório `content/<código>/` ao lado do diretório do idioma principal e grava `lang.json`. Para inglês e russo, copia o arquivo fornecido pelo Docara. Para outros idiomas, cria um arquivo vazio e registra o idioma de origem em `fallbacks`. Os textos da interface vêm dessa origem até que você os traduza.
3. Se o diretório ainda não tiver páginas, copia a página inicial do idioma de origem e a marca com `draft: true`. A compilação requer pelo menos uma página por idioma, mas omite rascunhos da publicação. Assim, o texto pendente de tradução permanece fora do site. Traduza a página e remova `draft: true`.
4. Ativa `translation_tracking` com o antigo idioma principal como origem, caso o monitoramento ainda não esteja configurado, e cria `translations.lock.json`. O relatório `translations status --locale=<código>` passa a mostrar de imediato as páginas pendentes de tradução.

O comando não copia as demais páginas. Crie as traduções nos mesmos caminhos relativos. Enquanto uma tradução estiver ausente, a página correspondente será omitida conforme `missing_page_policy`. Se o diretório do idioma já contiver traduções, o comando as preservará e apenas registrará a localidade.

### Como tornar o novo idioma o padrão

A opção `--default` também torna o idioma principal (`default_locale`):

```bash
php vendor/bin/docara locale add en --default
```

O idioma principal precisa de uma página inicial publicada. Traduza pelo menos `content/en/index.md` antes de prosseguir. Sem ela, o comando será interrompido com `LOCALE_DEFAULT_HOME_MISSING`. Em seguida, o comando:

- passa a usar prefixos para todos os idiomas (`strategy: "prefixed"`, `root: "redirect"`). `/` leva a `/en/`, e o idioma principal anterior passa para seu próprio prefixo, como `/ru/`;
- grava em `redirects.json` um redirecionamento para cada página publicada do antigo idioma principal que tinha um endereço sem prefixo: `guide/install` → `ru/guide/install`. Links antigos e favoritos continuam apontando para a mesma página no mesmo idioma. Se `legacy_unprefixed_redirects` gerava esses redirecionamentos, o comando os grava no arquivo e desativa a opção para evitar que passem a apontar para outro idioma depois da mudança;
- atualiza os redirecionamentos que levavam a páginas sem prefixo do antigo idioma principal para usar os novos endereços, eliminando cadeias de redirecionamentos;
- mantém o idioma de origem das traduções. Os autores continuam escrevendo nele. A mudança afeta apenas o idioma que o leitor vê primeiro.

Se o site já usava prefixos sem `legacy_unprefixed_redirects`, os endereços das páginas e `redirects.json` são preservados.

O comando não grava arquivos se o código não for uma tag BCP 47 com idioma de duas ou três letras, se o idioma já constar de `locales`, se `docara.json` falhar na validação ou se o site for compilado para um portal. Os arquivos são gravados em conjunto. Em caso de falha, os arquivos já gravados voltam ao estado anterior. Consulte os códigos de erro em [Erros de configuração do site](/pt-br/reference/errors/site/).

Para adicionar um idioma manualmente:

1. Adicione o idioma a `locales`.
2. Crie seu `content_root` e a árvore Markdown com os mesmos caminhos relativos.
3. Crie `content/<locale>/lang.json` com os textos comuns da interface.
4. Defina `fallbacks` explicitamente se o arquivo estiver incompleto.
5. Execute `build` e `verify-static`.

## Veja também

- [Textos de interface de lang.json](/pt-br/reference/lang-json/): todas as chaves do arquivo
- [Redirecionamentos](/pt-br/authoring/redirects/)
- [Menu e seções](/pt-br/authoring/navigation/): menu superior de cada idioma
