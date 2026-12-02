---
description: 为门户中的单个路径构建 Docara 站点，并生成发布归档、校验和与构建记录。
---

# 为门户构建站点

门户将多个产品汇集在同一站点，例如 `https://portal.example.com/`。每个产品使用独立路径（如 `/ru/acme/docs/`），门户负责首页、语言前缀和托管配置文件。`docara.json` 中的 `portal` 配置用于为该路径构建站点。`portal-artifact` 命令生成三个发布文件，门户下载并验证后，将内容放入相应路径。

## 配置

门户构建使用单独的站点配置：只启用一种语言，将门户路径填入 `base_url`，将完整地址填入 `site_url`，并添加 `portal` 配置。

```json
{
  "default_locale": "ru",
  "locales": {
    "ru": {
      "label": "俄语",
      "direction": "ltr",
      "content_root": "content/ru",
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
  "base_url": "/ru/acme/docs/",
  "site_url": "https://portal.example.com/ru/acme/docs/",
  "portal": {
    "product": "acme-docs",
    "home_url": "https://portal.example.com/ru/",
    "home_label": "portal.example.com"
  }
}
```

| 键 | 必填 | 含义 |
|---|---|---|
| `portal.product` | 是 | 门户注册表中的产品标识符。可包含小写拉丁字母、数字和连字符，且必须以字母开头。该值用于发布文件名。 |
| `portal.home_url` | 是 | 门户首页的绝对 `https` 地址。每个页面的页眉都链接到该地址。 |
| `portal.home_label` | 否 | 门户首页链接文本，最多 80 个字符。默认使用 `home_url` 的主机名。 |

遇到下列情况时，构建停止并报告相应错误：

- 未设置 `site_url`（`PORTAL_SITE_URL_REQUIRED`）；
- 配置了多种语言（`PORTAL_SINGLE_LOCALE_REQUIRED`）。每种语言都要为各自的门户路径单独构建；
- `locale_routing.strategy` 不是 `default_unprefixed`（`PORTAL_UNPREFIXED_ROUTING_REQUIRED`）。门户路径已包含语言前缀，站点内部的页面路径无需重复添加。

没有 `portal` 配置的站点仍按常规方式构建。

## 门户构建的变化

- 每页的 `canonical` 均为完整门户地址，即 `site_url` 加上页面路由。
- 页眉以指向 `portal.home_url` 的链接开头，并标记 `data-portal-shell="header"`。页脚标记 `data-portal-shell="footer"`。门户使用这些属性检查页面是否已接入公共界面。
- 构建保留 `llms.txt`，其中的页面和 `_docara/page-metadata.json` 链接使用门户地址。`sitemap.xml` 和 `robots.txt` 由门户生成。
- 如果内容或资源试图在输出根目录发布 `CNAME`、`.nojekyll`、`robots.txt`、`sitemap.xml` 或 `404.html`，构建会以 `PORTAL_FILE_COLLISION` 停止。
- 门户负责处理未找到的地址，因此构建不生成 [404 页面](/zh-hans/build/hosting/#404-页面) `404.html`。在门户构建中设置 `"not_found": {"enabled": true}` 会触发 `PORTAL_NOT_FOUND_PAGE_FORBIDDEN`。`404.md` 则作为普通页面 `404/` 发布。
- 为带语言前缀的独立站点编写的内容链接会指向无前缀的内部页面。例如，为 `/ru/acme/docs/` 构建时，`[快速入门](/ru/start/quick-start/)` 的目标变为 `/ru/acme/docs/start/quick-start/`。从站点根目录开始的链接（如 `/start/`）同样适用。
- 搜索索引、资源、媒体和示例框架文件都位于构建目录中，以 `base_url` 为地址前缀。

门户站点使用与其他站点相同的构建和验证步骤：

```bash
php vendor/bin/docara build portal
php vendor/bin/docara verify-static build_portal
```

在门户模式下，`verify-static` 检查 `llms.txt`，并确认构建中不包含门户负责的文件。相关错误带有 `reference: "@discovery-files"`。

## 打包发布文件

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

命令读取 `build_<environment>`（默认 `build_production`）和 `docara.json` 中的 `portal` 配置，将以下文件写入 `--output` 指定的目录（默认 `build_<environment>.portal/`）：

| 文件 | 内容 |
|---|---|
| `<product>-<version>-portal.tar.gz` | 构建归档，`index.html` 位于归档根目录。 |
| `<product>-<version>-portal.tar.gz.sha256` | `sha256sum` 格式的归档 SHA-256 校验和。 |
| `<product>-<version>-portal-receipt.json` | 版本 1 的 `simai.io.portal-artifact` 记录。 |

`<version>` 取自 `--product-version` 或 `--release`，省略开头的 `v`。

```bash
php vendor/bin/docara portal-artifact portal \
  --release=v1.2.0 \
  --repository=acme/docs \
  --commit="$(git rev-parse HEAD)" \
  --output=portal-out
```

记录示例：

```json
{
    "schema": "simai.io.portal-artifact",
    "version": 1,
    "product": "acme-docs",
    "release": "v1.2.0",
    "repository": "acme/docs",
    "commit": "<40 hex>",
    "locale": "ru",
    "base_path": "/ru/acme/docs/",
    "archive": "acme-docs-1.2.0-portal.tar.gz",
    "sha256": "<64 hex>",
    "files": 1706,
    "framework_pair": "ui-<12 hex>",
    "docara_version": "3.6.0"
}
```

`files` 是归档中的文件数，`framework_pair` 是页面加载的 SIMAI Framework 版本组合，`docara_version` 是打包所用的 Docara 版本。

写入前，命令会验证构建。出现以下情况时，会以 `PORTAL_PAGE_INVALID`、`PORTAL_FILE_COLLISION`、`PORTAL_INDEX_MISSING` 或 `PORTAL_BUILD_LINK` 停止：

- 构建中含有符号链接或由门户负责的文件；
- 根目录中缺少 `index.html`；
- 页面的 `<html lang>` 未标明构建语言，或缺少非空的 `<title>`、描述或门户首页链接；
- 页面的 `canonical` 指向 `site_url` 之外；
- 页面加载的 Framework 版本组合不一致。

未在 front matter 中指定 `description` 的页面使用第一段作为描述。如果没有正文段落，请在 front matter 中添加 `description`。重定向页面无需描述，其 `canonical` 指向 `base_url` 内的目标。

## 归档的可复现性

为确保相同的构建产生相同的字节，归档采用以下规则：

- tar 条目按路径排序，目录位于其内容之前；
- 每个条目的修改时间为 0，所有者为 `root`（0:0），文件权限为 `0644`，目录权限为 `0755`；
- gzip 头固定：不含文件名，时间为 0，操作系统标为未知。

压缩后的字节取决于 zlib 实现，因此请比较在同一平台生成的归档。请在固定环境（如项目的 CI）中生成权威归档。门户使用记录中的 SHA-256 锁定归档。

从 3.5.0 开始，Docara 自身的文档仅发布到 GitHub Pages。Docara 发布工作流不再构建门户归档或将其附加到发布版本。其他项目仍可使用 `portal` 配置和 `portal-artifact` 命令。

下载后验证：

```bash
sha256sum -c acme-docs-1.2.0-portal.tar.gz.sha256
jq -r .sha256 acme-docs-1.2.0-portal-receipt.json
```

两个值必须一致。
