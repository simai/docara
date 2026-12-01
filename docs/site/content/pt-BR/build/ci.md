---
description: "Como compilar e verificar um site Docara a cada alteração, com comandos para qualquer CI e um fluxo pronto do GitHub Actions para GitHub Pages."
tags: [ci, github-actions, github-pages, compilação-automática, verificação]
---

# Compilação em CI

A compilação automática detecta erros antes que cheguem ao site. Cada alteração passa por uma compilação do zero e pelas verificações antes de ser publicada. O Docara retorna um código de saída diferente de zero em caso de erro, permitindo que a CI marque a verificação como falha.

## Requisitos do servidor de compilação

- PHP 8.2 ou posterior com as extensões `ctype`, `dom`, `intl`, `json`, `libxml` e `mbstring`;
- Composer;
- Node.js 20 ou posterior.

O site gerado contém apenas arquivos estáticos. A hospedagem dispensa PHP e Node.js.

## Comandos para qualquer CI

Os passos funcionam no GitHub Actions, GitLab CI, Jenkins ou em um script no seu servidor. Execute-os na raiz do projeto, onde ficam `docara.json` e `composer.json`.

```bash
composer install --no-interaction --prefer-dist
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/simai/docara/scripts/verify-page-weight.php build_production
```

| Etapa | O que verifica |
| --- | --- |
| `composer install` | Instala a versão exata do Docara registrada em `composer.lock` |
| `build production` | Compila o site e para se houver erro nas páginas ou configurações |
| `verify-static` | Verifica os links, os arquivos, a busca e os dados internos do diretório gerado |
| `qa report --min-score=80` | Interrompe a verificação se a pontuação de qualidade ficar abaixo de 80 em 100 |
| `verify-page-weight.php` | Interrompe a verificação se uma página ou imagem exceder o limite de tamanho |

Os dois últimos passos são opcionais. Para manter o limite de qualidade no projeto, defina `quality.min_score` em `docara.authoring.json`, como explica [Qualidade da documentação](/pt-br/authoring/documentation-quality/). Para os limites de tamanho, use o arquivo `--config=page-weight.json`. Consulte [Peso das páginas](/pt-br/build/verify/#peso-das-páginas).

Publique apenas o diretório `build_production` depois de concluir todos os passos com sucesso.

## GitHub Actions e GitHub Pages

Este fluxo compila o site a cada alteração no ramo `main` e o publica no GitHub Pages. O site de documentação do próprio Docara segue o mesmo processo.

Antes da primeira execução, ative a publicação em **Settings → Pages → Source: GitHub Actions**. Depois, salve o arquivo `.github/workflows/docs.yml`:

```yaml {title=".github/workflows/docs.yml"}
name: Documentation

on:
  push:
    branches: [main]
  pull_request:
  workflow_dispatch:

permissions:
  contents: read

concurrency:
  group: pages
  cancel-in-progress: false

jobs:
  build:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@11d5960a326750d5838078e36cf38b85af677262
      - id: pages
        uses: actions/configure-pages@45bfe0192ca1faeb007ade9deae92b16b8254a0d # v6.0.0
      - uses: shivammathur/setup-php@f3e473d116dcccaddc5834248c87452386958240
        with:
          php-version: "8.3"
          coverage: none
          tools: composer
      - run: composer install --no-interaction --prefer-dist
      - uses: actions/setup-node@49933ea5288caeca8642d1e84afbd3f7d6820020 # v4.4.0
        with:
          node-version: "24"
      - name: Set the site address
        env:
          BASE_PATH: ${{ steps.pages.outputs.base_path }}
          SITE_URL: ${{ steps.pages.outputs.base_url }}
        run: |
          jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
            '.base_url = $base | .site_url = $site' docara.json > docara.json.ci
          mv docara.json.ci docara.json
      - run: php vendor/bin/docara build production
      - run: php vendor/bin/docara verify-static build_production
      - uses: actions/upload-pages-artifact@fc324d3547104276b827a68afc52ff2a11cc49c9 # v5.0.0
        with:
          path: build_production

  deploy:
    if: github.event_name != 'pull_request'
    needs: build
    runs-on: ubuntu-latest
    permissions:
      pages: write
      id-token: write
    environment:
      name: github-pages
      url: ${{ steps.deployment.outputs.page_url }}
    steps:
      - id: deployment
        uses: actions/deploy-pages@368f82528645a54fb793d4d04e342629a3f51346 # v5.0.1
```

Pontos importantes:

- **Endereço do site.** Os sites de projeto do GitHub Pages usam um subdiretório em `https://<proprietário>.github.io/<repositório>/`. O passo “Set the site address” obtém o endereço do GitHub e o grava em `base_url` e `site_url`. O arquivo `docara.json` no repositório pode manter `"base_url": "/"` para uso local. Com domínio próprio, o GitHub retorna um caminho vazio e a compilação usa a raiz. Consulte [Endereço do site](/pt-br/settings/site-address/).
- **Verificação dos pull requests.** Em um evento `pull_request`, o site é compilado e verificado, mas a condição `if` em `deploy` impede a publicação.
- **Versões fixas das ações.** Cada ação aponta para um commit exato. Assim o fluxo não muda quando uma tag é movida ou sai uma nova versão da ação. Atualize essas revisões de forma explícita.

## Se a verificação falhar

O Docara mostra o código do erro entre colchetes. Procure-o na [referência de códigos de erro](/pt-br/reference/errors/) para encontrar a causa e a solução. Para reproduzir o erro localmente, execute os mesmos comandos a partir de `composer install`.

Causas comuns em CI:

| Sintoma | Causa e solução |
| --- | --- |
| A compilação falha na CI, mas funciona localmente | O ambiente local usa outra versão do Docara. **O que fazer:** Guarde `composer.lock` no repositório e execute `composer install` em vez de `composer update`. |
| As verificações passam, mas o site publicado perde os estilos e os links apontam para endereços incorretos | `base_url` não corresponde ao endereço público do site. `verify-static` verifica a compilação em relação a seu próprio `base_url`. **O que fazer:** Confira o passo que define o endereço do site. |
| `QUALITY_SCORE_BELOW_MINIMUM` | A pontuação de qualidade está abaixo do limite. **O que fazer:** Execute `qa report` localmente e corrija primeiro as páginas que o relatório indica como prioritárias. |

## Veja também

- [Verificação da compilação](/pt-br/build/verify/)
- [Hospedagem do site](/pt-br/build/hosting/)
- [Publicação e reversão](/pt-br/build/publish/)
- [Endereço do site](/pt-br/settings/site-address/)
