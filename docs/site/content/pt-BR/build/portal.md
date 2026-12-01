---
description: "Como compilar um site Docara para uma rota de um portal e gerar um arquivo de distribuição com soma de verificação e registro da versão."
---

# Compilação para um portal

Um portal reúne vários produtos em um único site, por exemplo `https://portal.example.com/`. Cada produto ocupa uma rota (`/pt-br/acme/docs/`). A página inicial, o prefixo de idioma e os arquivos da hospedagem pertencem ao portal. A seção `portal` de `docara.json` permite compilar um site para essa rota. O comando `portal-artifact` empacota o resultado em três arquivos que o portal baixa, verifica e distribui nas rotas correspondentes.

## Configuração

Use uma configuração separada para compilar o site de um portal: um único idioma, a rota no portal em `base_url`, a URL completa em `site_url` e a seção `portal`.

```json
{
  "default_locale": "pt-BR",
  "locales": {
    "pt-BR": {
      "label": "Português (Brasil)",
      "direction": "ltr",
      "content_root": "content/pt-BR",
      "public_prefix": "",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "default_unprefixed",
    "root": "default_locale",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": false
  },
  "base_url": "/pt-br/acme/docs/",
  "site_url": "https://portal.example.com/pt-br/acme/docs/",
  "portal": {
    "product": "acme-docs",
    "home_url": "https://portal.example.com/pt-br/",
    "home_label": "portal.example.com"
  }
}
```

| Chave | Obrigatório | Valor |
| --- | --- | --- |
| `portal.product` | sim | Identificador do produto no registro do portal. Aceita letras latinas minúsculas, dígitos e hífens e deve começar com uma letra. Faz parte dos nomes dos arquivos da versão. |
| `portal.home_url` | sim | URL `https` absoluta da página inicial do portal. O cabeçalho de cada página contém um link para ela. |
| `portal.home_label` | não | Texto do link para a página inicial do portal, com até 80 caracteres. O padrão é o nome do host de `home_url`. |

A compilação para com uma mensagem de erro se:

- `site_url` não foi definido (`PORTAL_SITE_URL_REQUIRED`);
- houver mais de um idioma (`PORTAL_SINGLE_LOCALE_REQUIRED`): compile cada idioma separadamente para sua rota no portal;
- `locale_routing.strategy` for diferente de `default_unprefixed` (`PORTAL_UNPREFIXED_ROUTING_REQUIRED`). A rota no portal já inclui o prefixo de idioma, portanto as páginas internas não o repetem.

Um site sem a seção `portal` compila normalmente.

## O que muda na compilação

- O `canonical` de cada página contém seu endereço completo no portal: `site_url` mais a rota da página.
- O cabeçalho começa com um link para `portal.home_url` e tem o atributo `data-portal-shell="header"`. O rodapé tem `data-portal-shell="footer"`. O portal usa esses atributos para verificar se a página utiliza a interface compartilhada.
- `llms.txt` permanece na compilação e aponta para as páginas e para `_docara/page-metadata.json` com endereços do portal. Os arquivos `sitemap.xml` e `robots.txt` são gerados pelo próprio portal.
- Se o conteúdo ou os recursos tentarem publicar `CNAME`, `.nojekyll`, `robots.txt`, `sitemap.xml` ou `404.html` na raiz da compilação, ela será interrompida com `PORTAL_FILE_COLLISION`.
- A página `404.html` ([Página 404](/pt-br/build/hosting/#página-404)) não é gerada porque o portal responde a endereços inexistentes. Definir `"not_found": {"enabled": true}` na compilação de portal provoca `PORTAL_NOT_FOUND_PAGE_FORBIDDEN`. O arquivo `404.md` é publicado como uma página comum em `404/`.
- Links escritos para um site com prefixos de idioma apontam para páginas internas sem esse prefixo. Por exemplo, `[Iniciar](/pt-br/start/quick-start/)` em uma compilação para `/pt-br/acme/docs/` se torna `/pt-br/acme/docs/start/quick-start/`. Links a partir da raiz do site (`/start/`) funcionam da mesma maneira.
- O índice de busca, os recursos, as mídias e os quadros dos exemplos permanecem dentro da compilação. Seus endereços partem de `base_url`.

Compile e verifique o site do portal da mesma forma que qualquer outro:

```bash
php vendor/bin/docara build portal
php vendor/bin/docara verify-static build_portal
```

Em uma compilação de portal, `verify-static` verifica `llms.txt` e a ausência de arquivos reservados ao portal. Os erros incluem `reference: "@discovery-files"`.

## Empacotamento da versão

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

O comando lê `build_<environment>` (padrão: `build_production`) e a seção `portal` de `docara.json` e grava em `--output` (padrão: `build_<environment>.portal/`):

| Arquivo | Conteúdo |
| --- | --- |
| `<product>-<version>-portal.tar.gz` | Site compilado com `index.html` na raiz do arquivo. |
| `<product>-<version>-portal.tar.gz.sha256` | SHA-256 do arquivo compactado no formato `sha256sum`. |
| `<product>-<version>-portal-receipt.json` | Registro `simai.io.portal-artifact`, versão 1. |

`<version>` é o valor de `--product-version` ou `--release` sem o `v` inicial.

```bash
php vendor/bin/docara portal-artifact portal \
  --release=v1.2.0 \
  --repository=acme/docs \
  --commit="$(git rev-parse HEAD)" \
  --output=portal-out
```

Registro:

```json
{
    "schema": "simai.io.portal-artifact",
    "version": 1,
    "product": "acme-docs",
    "release": "v1.2.0",
    "repository": "acme/docs",
    "commit": "<40 hex>",
    "locale": "pt-BR",
    "base_path": "/pt-br/acme/docs/",
    "archive": "acme-docs-1.2.0-portal.tar.gz",
    "sha256": "<64 hex>",
    "files": 1706,
    "framework_pair": "ui-<12 hex>",
    "docara_version": "3.6.0"
}
```

`files` informa o número de arquivos do pacote, `framework_pair` identifica o par do SIMAI Framework carregado pelas páginas e `docara_version` é a versão do Docara que empacotou a compilação.

Antes de gravar, o comando valida a compilação e retorna `PORTAL_PAGE_INVALID`, `PORTAL_FILE_COLLISION`, `PORTAL_INDEX_MISSING` ou `PORTAL_BUILD_LINK` se:

- a compilação contiver um link simbólico ou arquivo reservado ao portal;
- falta `index.html` na raiz;
- faltar a alguma página `<html lang>` com o idioma da compilação, um `<title>` não vazio, uma descrição ou um link para a página inicial do portal;
- o `canonical` de uma página está fora de `site_url`;
- as páginas carregarem pares diferentes do Framework.

Se os metadados iniciais de uma página não incluírem `description`, o primeiro parágrafo será usado como descrição. Se não houver parágrafo, adicione `description` aos metadados. As páginas de redirecionamento dispensam descrição: seu `canonical` aponta para o destino dentro de `base_url`.

## Reprodutibilidade do arquivo

Para que compilações idênticas produzam arquivos compactados idênticos byte a byte:

- as entradas tar são ordenadas pelo caminho e os diretórios precedem seu conteúdo;
- cada entrada tem data de modificação zero e proprietário `root` (0:0), com permissões `0644` para arquivos e `0755` para diretórios;
- o cabeçalho gzip é fixo, sem nome de arquivo, com data zero e sistema operacional indefinido.

Os bytes compactados dependem da implementação de zlib. Compare arquivos gerados na mesma plataforma. Gere o arquivo canônico em um único ambiente, como a CI do projeto. O portal fixa o SHA-256 indicado no registro.

Desde a versão 3.5.0, a documentação do Docara é publicada exclusivamente no GitHub Pages. O fluxo de lançamento do Docara deixou de compilar e anexar o próprio pacote de portal. Os projetos continuam podendo usar a seção `portal` e o comando `portal-artifact`.

Verificação após o download:

```bash
sha256sum -c acme-docs-1.2.0-portal.tar.gz.sha256
jq -r .sha256 acme-docs-1.2.0-portal-receipt.json
```

Os dois valores devem coincidir.
