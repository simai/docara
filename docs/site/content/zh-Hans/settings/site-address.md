---
description: "配置 base_url 和 site_url，了解站点地图、robots.txt、llms.txt、规范网址、社交分享卡片和浏览器标签页标题。"
tags: [site_url, base_url, sitemap, robots, llms, seo, 地址]
---

# 网站地址与搜索引擎

## 基础路径 base_url

`base_url` 是网站在服务器上的路径。域名根目录使用 `"/"`，子目录可以使用 `"/docs/"`。请在生产构建前设置它。生成器会将其添加到所有内部链接和文件地址，`verify-static` 会检查这些链接是否仍在该路径下。

## 公开地址 site_url

`site_url` 是包含源站和 `base_url` 的完整公开地址。其路径必须与 `base_url` 一致，否则构建会报 `SITE_URL_BASE_MISMATCH` 并停止。

```json
{
  "base_url": "/docara/",
  "site_url": "https://simai.github.io/docara/",
  "discovery": {
    "description": "Docara 文档。",
    "llms_links": [
      {"title": "AI 清单", "path": "ai.json", "description": "机器可读的文档索引"}
    ]
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

设置 `site_url` 后，构建还会：

- 在网站根目录（`base_url` 下）生成 `sitemap.xml`、`robots.txt`、`llms.txt` 和 `llms-full.txt`；
- 在每个可索引页面旁生成文本副本 `index.md`；
- 为每个页面生成绝对的 `canonical` 和 `hreflang` 地址，为重定向页面生成绝对的规范网址；
- 添加 schema.org 结构化数据（JSON-LD），包括 `WebSite`、带有 `inLanguage`、`dateModified` 和图片的 `TechArticle`（语言首页为 `WebPage`），以及页面有面包屑导航时的 `BreadcrumbList`；
- 添加 Open Graph 和 Twitter 卡片字段：`og:title`、`og:description`、`og:url`、`og:type`（语言首页为 `website`，其他页面为 `article`）、`og:locale`、译文的 `og:locale:alternate`、`og:site_name`、`twitter:card`、`og:image` 和 `twitter:image`。

**`sitemap.xml`** 列出所有已发布且可索引页面的绝对地址。`lastmod` 使用页面源文件最后一次 Git 提交的时间，没有 Git 历史时省略日期。有译文的页面还通过 `xhtml:link hreflang` 指向各语言版本。站点地图排除草稿（`draft: true`）、元数据中标有 `noindex: true` 的页面、重定向页、`404.html`、其他错误页（路由末段为 4xx 或 5xx 状态码，例如 `404/`），以及在 `publish-current` 模式下以原文代替译文的页面。

**`robots.txt`** 允许抓取整个网站，并指明 `sitemap.xml` 的位置。将 `discovery.ai_crawlers` 设为 `"deny"`，会额外禁止 GPTBot、ClaudeBot、Google-Extended、PerplexityBot、CCBot 等 AI 抓取器访问，普通搜索引擎仍可访问。爬虫只读取域名根目录的 `robots.txt`。对于 GitHub Pages 项目站等子目录网站，需要域名根目录提供同样的文件或指向站点地图。

**`llms.txt`** 遵循 [llmstxt.org](https://llmstxt.org/) 约定。标题采用网站名称，接着是网站描述（优先使用 `discovery.description`，否则使用默认语言首页描述）、默认语言顶级菜单章节的链接与描述、其他语言首页及机器可读文件，包括 `discovery.llms_links` 中的链接、`sitemap.xml` 和 `_docara/page-metadata.json`。`llms_links` 中的路径相对于 `base_url`。目标文件可以在构建后生成（例如由单独脚本生成的 `ai.json`），但运行 `verify-static` 时必须已存在。

**`llms-full.txt`** 将默认语言的所有可索引页面合并为一个文本文件。每页开头包含标题、描述和地址，站内链接使用绝对地址。每页旁边的 **`index.md`** 是相应页面的文本副本，HTML 页面通过 `<link rel="alternate" type="text/markdown">` 指向它。仅为 Markdown 页面生成副本，略去文件头元数据和 `:::preserved` 区块。相关用途和写作方法见 [SEO 与 GEO](/zh-hans/settings/seo-and-geo/)。

`branding.share_image` 控制社交分享图片，可指定项目中的 PNG 或 JPEG（部分社交平台不支持 WebP），也可设为 `"auto"` 或 `false`。默认值 `"auto"` 为每种语言生成一张 1200×630 的图片，包含网站名称、该语言首页描述（默认语言使用 `discovery.description`）和网站地址。生成图片需要 PHP GD 扩展和 FreeType；缺少时不生成图片。图片支持拉丁、西里尔和希腊字母，其他文字不会绘制。设为 `false` 可禁用图片。可在 `section.json` 或 `*.page.json` 中覆盖章节或页面的值。未设置 `site_url` 时不会发布图片。

未设置 `site_url` 时，构建不生成这些额外文件或标签。如果内容已在根目录发布 `robots.txt`、`sitemap.xml`、`llms.txt` 或 `llms-full.txt`，启用 `site_url` 的构建会报 `DISCOVERY_FILE_COLLISION` 并停止。

设置 `site_url` 后，`verify-static` 会检查三个文件是否存在且内容正确：`sitemap.xml` 必须是有效的 urlset，其中每个地址位于 `site_url` 下并指向已构建的可索引页面，所有此类页面均已列出，`hreflang` 指向对应语言；`robots.txt` 与预期一致；`llms.txt` 中的每个链接位于 `site_url` 下并指向构建产物。

为门户中的某条路径构建网站时，请同时配置 `site_url` 和 `portal`。此时构建只写入 `llms.txt`，由门户负责 `sitemap.xml` 和 `robots.txt`。见[为门户构建网站](/zh-hans/build/portal/)。

在 CI 中可以同时设置 `site_url` 和 `base_url`。在 GitHub Pages 中，这两个值由 `actions/configure-pages` 提供：

```bash
jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
  '.base_url = $base | .site_url = $site' docara.json > docara.json.pages
mv docara.json.pages docara.json
```

其中 `BASE_PATH` 来自 `steps.pages.outputs.base_path`，`SITE_URL` 来自 `steps.pages.outputs.base_url`。<https://simai.github.io/docara/> 就是这样构建的。

## 浏览器标签页标题

页面的 `<title>` 格式为“页面标题 — 网站名称”。如果二者相同（通常是首页），只显示一次，例如 `<title>Docara</title>`。

## 另请参阅

- [部署到托管平台](/zh-hans/build/hosting/)：不同托管平台的 `base_url`
- [为门户构建网站](/zh-hans/build/portal/)
- [docara.json 中的地址与发布字段](/zh-hans/reference/docara-json/#站点地址与发布)
