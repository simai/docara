---
description: 将 build_production 部署到 nginx、Apache、GitHub Pages、Netlify 或 S3。只有构建机需要 PHP、Composer 和 Node.js。
tags: [部署, 托管, deploy]
---

# 部署到托管服务器

`build production` 生成普通静态文件。nginx、Apache、GitHub Pages、Netlify、支持通过 Web 访问的 S3 兼容存储等静态托管服务，都可以直接提供 `build_production/` 中的内容。PHP、Composer 和 Node.js 只需安装在构建机上。

## 上传前

构建并验证即将上传的目录：

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` 无需执行项目 PHP 代码即可检查静态目录。检查涵盖清单与实际 HTML 页面、本地链接及 `#fragment`、HTML `id` 的唯一性、资源、搜索索引、解析后的页面计划、重定向页、组件目录、SIMAI Framework 资源映射和构建记录。退出码非零时请勿上传。详见[检查静态输出](/zh-hans/build/verify/)。

完整上传 `build_production/` 的原始内容。相邻的 `build_production.docara/` 存放构建记录，访客不需要这些文件，因此无需上传。请勿通过 `file://` 打开页面，否则友好路径、`base_url`、搜索和资源加载都无法正常工作。本地预览请使用 `serve production --no-build`。

## 路由

每个页面都对应一个包含 `index.html` 的目录，例如路由 `/guides/install/` 对应 `guides/install/index.html`。托管服务收到目录请求时应提供 `index.html`。多数静态托管服务默认支持此行为。

nginx:

```nginx
server {
    root /var/www/docs/current;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }
}
```

Apache（`.htaccess` 或虚拟主机配置）：

```apache
DirectoryIndex index.html
```

## 部署到子目录

如果站点地址是 `https://example.com/docs/` 这样的子目录，请在构建前于 `docara.json` 中设置 `base_url`：

```json
{
  "base_url": "/docs/"
}
```

Docara 使用该前缀生成页面链接、资源地址和搜索地址，`verify-static` 也会按此前缀检查目录。作者从站点根目录编写的地址同样会加上前缀，包括 Markdown 链接 `[快速入门](/zh-hans/start/quick-start/)`、`header_navigation` 导航项的 `href`、内部预览地址、图片 `![示意图](/zh-hans/guide/scheme.png)`、`srcset` 和视频 `poster`。因此同一份内容既可部署到域名根目录，也可部署到子目录。将 `build_production/` 的内容上传到服务器提供 `/docs/` 的目录。不要在构建后手动更改链接。GitHub Pages 项目站点通常使用 `https://<owner>.github.io/<repository>/`，因此 `base_url` 为 `"/<repository>/"`。

## 重定向

`redirects.json` 中的每个条目都会在旧地址生成静态 HTML 页面。`old/route/index.html` 包含 canonical、`noindex`、meta refresh 以及可见的新页面链接。无须在服务器上配置重定向。支持 HTTP 301 的托管平台可以另外添加相应规则，同时保留输出目录中的静态重定向页。文件格式见[重定向](/zh-hans/authoring/redirects/)。

## 从站点根路径重定向

Docara 会在站点根路径（`base_url` 下的 `/`）生成一个页面，重定向到默认语言，如 `/ru/`。该页包含完整的规范地址和 `noindex`，便于搜索引擎理解。服务器返回 301 更可靠，爬虫可以立即获得新地址。如果托管服务支持，请添加以下规则。

- **nginx:**

  ```nginx
  location = / {
      return 301 /ru/;
  }
  ```

- **Apache**（站点根目录中的 `.htaccess`）：

  ```apache
  RedirectMatch 301 ^/$ /ru/
  ```

- **Netlify 和 Cloudflare Pages**（输出根目录中的 `_redirects` 文件）：

  ```text
  /  /ru/  301
  ```

构建仍保留静态重定向页，供不支持服务器规则的平台及本地预览使用。

## 页面的纯文本副本

设置 `site_url` 后，每个页面都附带一份供 AI 助手阅读的文本副本：`index.md` 与 `index.html` 位于同一目录。服务器应以文本形式返回这些文件，避免触发下载。nginx 默认没有为 `.md` 设置类型，请添加：

```nginx
types {
    text/markdown md;
}
```

关于文本副本和供 AI 使用的文件，详见 [SEO 与 GEO](/zh-hans/settings/seo-and-geo/)。

## 404 页面

构建会在站点根目录（`base_url` 下）生成 `404.html`。这个“找不到页面”页面沿用站点的页眉、导航、搜索和主题，包含标题、简短说明、首页链接和打开搜索的链接（禁用 JavaScript 时转到首页）。文案使用站点默认语言（`default_locale`），Docara 自带英语和俄语版本。

对于任意不存在的地址，例如 `/ru/a/b/c/`，服务器都可返回该页面。页面上的所有链接、样式、脚本和搜索索引地址均从站点根目录开始并包含 `base_url`，因此在任意路径深度都能正常工作。

该页包含 `<meta name="robots" content="noindex">`，不会出现在导航、搜索、`sitemap.xml`、`llms.txt` 或 `_docara/page-metadata.json` 中，也不会被搜索引擎收录。

### 在托管服务器上启用

服务器应在访问不存在的地址时返回 `404.html`，同时保留 HTTP 404 状态码。

- **nginx:**

  ```nginx
  server {
      root /var/www/docs/current;
      index index.html;
      error_page 404 /404.html;

      location / {
          try_files $uri $uri/ =404;
      }
  }
  ```

- **Apache**（`.htaccess` 或虚拟主机配置）：

  ```apache
  ErrorDocument 404 /404.html
  ```

- **GitHub Pages** 自动使用站点根目录的 `404.html`，无须额外配置。Netlify 也如此。
- **S3 兼容存储**：在静态站点配置中将错误文档设置为 `404.html`。

如果站点托管在子目录下，在路径前添加 `base_url`。例如，在 nginx 或 Apache 中使用 `/docs/404.html` 代替 `/404.html`。

### 自定义文案

页面文案由默认语言 `lang.json` 中的 `error.not_found.*` 键指定：

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "error": {
    "not_found": {
      "title": "找不到页面",
      "message": "页面可能已移动。请从首页开始，或使用搜索。",
      "home": "返回首页",
      "search": "搜索文档"
    }
  }
}
```

要完全替换内容，请在默认语言的内容根目录创建 `404.md`，例如 `content/ru/404.md`。它是普通 Markdown 页面，支持 front matter 和组件。构建会将其发布为 `404.html`，而非 `/ru/404/`，并添加 `noindex`，从导航和搜索中排除该页，关闭面包屑、目录及“上一页／下一页”链接。请自行添加首页和搜索链接。与内置页面一样，链接到 `#docara-search` 可打开搜索；禁用 JavaScript 或站点未启用搜索时，它会转到首页（参见[本地搜索](/zh-hans/settings/search/#通过链接打开搜索)）。

```markdown
# 找不到这个页面

请检查地址，返回[首页](/zh-hans/)，或
[打开搜索](#docara-search)。
```

从站点根目录编写链接（如 `/ru/start/`），构建会添加 `base_url`。相对链接和图片也会被转换为从根目录开始的地址，解析时假设该页位于 `/ru/404/`。

### 禁用 404 页面

```json
{
  "not_found": {
    "enabled": false
  }
}
```

禁用后，站点不会生成 `404.html`。如果存在 `404.md`，它仍作为普通页面 `/ru/404/` 发布，与引入 `404.html` 前的行为相同。

### 多语言与门户

每个站点只有一个使用默认语言的 `404.html`，因为服务器对所有不存在的地址返回同一文件。Docara 不为其他语言生成单独的 `/en/404.html`。`content/en/404.md` 仍是普通页面 `/en/404/`，但不会进入 `sitemap.xml`。

门户构建不生成 `404.html`，该文件由门户负责。配置 `"not_found": {"enabled": true}` 会触发 `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` 并停止构建。详见[为门户构建站点](/zh-hans/build/portal/)。

## 缓存

公共资源统一发布在 `<base_url>_docara/`。路径中包含 SHA-256 或版本号的文件每次修改都会获得新地址，因此可以长期缓存：

- `_docara/docara-shell.<sha256>.css`：各页共享的界面外壳样式，平均每页使用 4 至 6 个文件；
- `_docara/brand/<sha256>.*`;
- `_docara/vendor/simai-framework/runtime/<revision>/**`.

这些资源适合使用 `Cache-Control: public, max-age=31536000, immutable`。对于 HTML 页面以及路径中不含哈希的其他 `_docara/` 文件（如 `_docara/search-index.json` 和 `_docara/search.js`），请勿使用 `immutable`，而应通过 `ETag` 或 `Last-Modified` 重新验证。页面会为部分资源附加版本参数（`?docara_v=…`、`?sf_v=…`），因此 CDN 的缓存键必须包含查询字符串。

```nginx
location ~ ^/_docara/(docara-shell\.[0-9a-f]{64}\.css$|brand/[0-9a-f]{64}\.|vendor/simai-framework/runtime/) {
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

若站点位于子目录，请在表达式开头添加 `base_url` 前缀。

## 示例所需的文件

隔离预览（`preview=sandbox`）在没有独立地址的沙箱框架中运行，浏览器将其视为不同来源。服务器必须用 `Access-Control-Allow-Origin: *` 允许从任意来源读取 SIMAI Framework 字体和图标名称列表。缺少该响应头时，示例无法显示图标和 Inter 字体，图标选择器也会为空。

```nginx
location ~ ^/_docara/vendor/simai-framework/runtime/.+\.(woff2|otf)$|^/_docara/vendor/simai-framework/runtime/.+/core/contracts/icon-names\.v1\.json$ {
    add_header Access-Control-Allow-Origin "*";
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

只有这些文件需要该响应头，页面和其他资源无须设置。GitHub Pages 会自动为所有文件返回该响应头。

## 平台注意事项

- **GitHub Pages。** 通过 GitHub Actions（`actions/upload-pages-artifact`）发布时，将 `build_production/` 作为产物上传。如果从分支发布，请在分支根目录放置空的 `.nojekyll` 文件，避免 Jekyll 跳过以下划线开头的 `_docara/` 目录。
- **Netlify 及类似服务。** 将发布目录设为 `build_production`。若在平台上构建，该环境需要 PHP 8.2+、Composer 和 Node.js 20+。也可以在 CI 中构建和验证，然后上传已生成的目录。
- **S3 兼容存储。** 启用静态网站模式，将索引文档设为 `index.html`，便于通过目录地址访问页面。若通过 CDN 提供服务，请确认 CDN 也会为嵌套路由返回 `index.html`。

## 上传后

打开首页和一个嵌套页面，检查样式、搜索、带 `#fragment` 的链接和一个重定向页。访问一个多层嵌套且不存在的地址，确认服务器返回 404 状态码，并显示带样式和搜索功能的 `404.html`。使用预发布目录、计算摘要和恢复旧版本的流程见[发布与回滚](/zh-hans/build/publish/)。
