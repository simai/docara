---
description: Em 15 minutos, transforme um projeto vazio em uma landing page com destaque, benefícios e chamada para ação.
tags: [tutorial, landing-page, destaque, landing]
profile: tutorial
---

# Tutorial: sua primeira landing page

Neste tutorial você vai criar uma landing page para um serviço fictício de anotações. A página terá uma área de destaque com título e botão, três benefícios e uma chamada para ação. Reserve cerca de 15 minutos.

O tutorial tem seis passos:

1. Crie um projeto.
2. Configure a landing page.
3. Adicione uma área de destaque.
4. Apresente os benefícios.
5. Termine com uma chamada para ação.
6. Compile o site e abra-o no navegador.

Você precisa de PHP 8.2 ou posterior, Composer e Node.js 20 ou posterior, como no [início rápido](/pt-br/start/quick-start/).

## 1. Crie um projeto

```bash
mkdir notes-site
cd notes-site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=en
```

Será criado um site pequeno com o modelo em inglês e a página inicial em `content/en/index.md`.

## 2. Configure a landing page

A landing page usa outro layout: dispensa o menu lateral e exibe blocos que ocupam a largura da janela. Crie o arquivo de configuração `content/en/product.page.json`:

```json {title="content/en/product.page.json"}
{
  "schema": "docara.page.v1",
  "title": "Serviço de anotações",
  "description": "Conheça o serviço de anotações e saiba como começar.",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true }
}
```

- `"preset": "landing"` seleciona o layout de landing page.
- `"navigation": { "hidden": true }` oculta a página no menu lateral da documentação. Em geral, o acesso é feito por links.

## 3. Adicione a área de destaque

Crie `content/en/product.md` com esta seção:

```markdown {title="content/en/product.md"}
:::hero {layout=centered padding=2xl}
# Suas anotações sempre à mão

O serviço reúne anotações de e-mails, conversas e documentos e as exibe onde você trabalha.

[Comece grátis](/getting-started/first-page/)
:::
```

A [área de destaque](/pt-br/components/layout/hero/) inclui um único título `#`, uma descrição e um link que se transforma em botão. `layout=centered` centraliza o conteúdo e `padding=2xl` aumenta a altura da seção.

## 4. Apresente os benefícios

Acrescente o seguinte ao mesmo arquivo:

```markdown
## O que o serviço oferece

:::features
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **Busca semântica.** Encontre uma anotação mesmo sem lembrar as palavras exatas.
- :icon[sync]{size=2 container=square variant=tonal scheme=primary} **Sincronização.** Acesse as mesmas anotações no celular e no computador.
- :icon[lock]{size=2 container=square variant=tonal scheme=primary} **Privacidade.** As anotações são armazenadas com criptografia.
:::
```

Cada item da lista no bloco `features` se torna um cartão com ícone, título em negrito e texto. Consulte os nomes dos ícones em [Ícone](/pt-br/components/inline/icon/).

## 5. Termine com uma chamada para ação

Acrescente ao final do arquivo:

```markdown
## Experimente hoje

Os primeiros 30 dias são grátis. Não é preciso cartão.

:::cta
[Criar uma conta](/getting-started/first-page/)
:::
```

O bloco `cta` contém exatamente um link. Escreva o título e a explicação como texto comum antes do bloco.

## 6. Compile e abra a página

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Abra `http://127.0.0.1:8000/product/`. Você verá a área de destaque com o título “Suas anotações sempre à mão” e um botão. Abaixo, aparecem os três cartões de benefícios e o botão “Criar uma conta”. Altere o tema pelo menu da engrenagem à direita do cabeçalho e confira a página nos temas claro e escuro.

Pressione `Ctrl+C` para encerrar a visualização.

## Solução de problemas

| Mensagem | O que fazer |
| --- | --- |
| `MARKDOWN_CTA_LINK_REQUIRED` | O bloco `cta` deve conter exatamente um link. Coloque o título e o texto antes do bloco. |
| `MARKDOWN_BLOCK_UNCLOSED` | Falta uma linha `:::` ao final de um bloco. Revise o fechamento de cada um. |
| `MARKDOWN_HERO_H1_REQUIRED`, `MARKDOWN_HERO_STRUCTURE_INVALID` | Respeite a ordem da área de destaque: primeiro um único título `#`, depois o texto, os links e a imagem. |

Consulte os demais códigos na [referência de erros](/pt-br/reference/errors/content/).

## Próximos passos

- Adicione uma imagem à área de destaque. Consulte a variante `layout=split` em [Área de destaque](/pt-br/components/layout/hero/).
- Explore outros [blocos para landing pages](/pt-br/components/layout/landing-blocks/).
- Use a landing page como página inicial, como no [início desta documentação](/pt-br/landing/).
