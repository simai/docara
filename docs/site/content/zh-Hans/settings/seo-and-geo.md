---
description: "了解 Docara 如何帮助搜索引擎和 AI 助手找到文档，以及发布前需要配置和验证的事项。"
tags: [seo, geo, 搜索, ai, llms, sitemap, robots, json-ld, 卡片, share_image]
---

# SEO 与 GEO

SEO 帮助读者通过搜索引擎找到网站。GEO（生成式引擎优化）帮助 ChatGPT、Claude、Perplexity、Alice 等 AI 助手和提供 AI 回答的搜索引擎准确理解并引用文档。只需设置网站的公开地址 [`site_url`](/zh-hans/settings/site-address/#公开地址-site-url)，Docara 就能完成大部分工作。

## Docara 自动完成的工作

设置 `site_url` 后，构建产物包含：

- **站点地图** `sitemap.xml`，列出所有可索引页面、译文和最后修改日期（`lastmod`）。
- **`robots.txt`**，允许爬虫访问并指明站点地图。
- 每页的**规范网址**及译文链接（`hreflang`）。
- 用于搜索结果和社交分享卡片的**页面描述**。
- 用于社交平台和即时通信应用的**分享卡片**，以 Open Graph 和 Twitter 卡片提供标题、描述和图片。
- JSON-LD 格式的 **schema.org 结构化数据**，包括网站、带语言和修改日期的文章，以及章节路径（面包屑导航）。
- **供 AI 使用的文件：**
  - `llms.txt`：遵循 [llmstxt.org](https://llmstxt.org/) 约定的网站目录；
  - `llms-full.txt`：合并默认语言所有页面正文的单一文件；
  - 各页的文本副本：`index.md` 与 `index.html` 并列，页面通过 `<link rel="alternate" type="text/markdown">` 链接到副本。
- **从网站根目录重定向**到默认语言，包含完整的规范网址和 `noindex`。

未配置 `site_url` 时不会生成以上内容，本地预览构建保持原样。

## 需要配置的内容

1. **公开地址 `site_url`**：在 `docara.json` 中指定。可以在 CI 的发布步骤设置，详见[网站地址](/zh-hans/settings/site-address/)。
2. **页面描述**：在文件头元数据的 `description` 中用一句话概括读者在本页能获得什么，长度不超过 160 个字符。省略时 Docara 使用第一段，单独编写的描述通常更合适。
3. **社交分享图片**：通过 `branding.share_image` 设置。默认按语言生成带网站名称、描述和地址的图片。如果使用自定义图片，建议用 1200×630 的 PNG 或 JPEG。Docara 也接受 WebP，但部分社交平台和即时通信应用无法显示。设为 `false` 可禁用图片。在 `section.json` 或 `<page>.page.json` 中可以为章节或页面覆盖此设置。每种语言有独立的内容目录，方便使用与页面语言一致的图片。
4. **面向 AI 的网站描述**：在 `discovery.description` 中用一两句话介绍产品。省略时，`llms.txt` 使用首页描述。
5. **AI 爬虫访问权限**：设置 `discovery.ai_crawlers`：

   | 值 | 作用 |
   |---|---|
   | `allow`（默认） | 允许 AI 爬虫读取网站，AI 助手可引用其内容。 |
   | `deny` | `robots.txt` 禁止 GPTBot、ClaudeBot、Google-Extended、PerplexityBot、CCBot 等 AI 文本抓取器访问。普通搜索引擎仍可访问。 |

```json
{
  "site_url": "https://docs.example.com/",
  "discovery": {
    "description": "Example 产品文档，涵盖安装、配置和 API。",
    "ai_crawlers": "allow"
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

## 编写便于 AI 理解的页面

AI 助手会分段阅读页面并引用其中的段落。编写时注意以下几点：

- 每页使用**一个一级标题**，并用清晰的小标题帮助读者找到答案。
- **在章节首句给出答案**，随后补充细节。
- **在不同页面使用一致的术语。** 首次使用时给出解释，并收入术语表。
- **提供完整代码和命令**，在代码块上标明语言，以便直接复制。
- **链接到相关页面**时，使用能说明目的地的文字，避免只写“这里”。

[质量报告](/zh-hans/authoring/documentation-quality/)会检查描述是否存在及其长度、标题、过长的句子和术语。

## 网站根目录

Docara 在网站主地址（`https://docs.example.com/`）生成一个重定向到默认语言的页面。搜索引擎可以识别该页面，但服务器端 301 重定向更可靠。托管平台支持时请添加 301 重定向，常用服务器示例见[部署到托管平台](/zh-hans/build/hosting/#从站点根路径重定向)。

## 修改日期

页面日期来自最后一次修改其源文件的 Git 提交。构建将它写入 `sitemap.xml`（`lastmod`）、结构化数据（`dateModified`）和 `_docara/page-metadata.json`。

CI 构建需要访问 Git 历史。在 GitHub Actions 的 `actions/checkout` 步骤设置 `fetch-depth: 0`，否则所有页面都会使用最后一次提交的日期。对于 Git 之外的源文件，构建将省略日期。

## 发布前检查

1. 使用 `site_url` 构建并运行 `verify-static`，检查 `sitemap.xml`、`robots.txt`、`llms.txt` 及其中的链接。
2. 运行 `docara qa report`，修复报告中缺失或过长的描述。
3. 在浏览器中打开 `llms.txt` 和 `llms-full.txt`，看看仅凭这些文本能否理解网站的用途。
4. 在即时通信应用或[分享卡片验证工具](https://www.opengraph.xyz/)中查看链接预览，并用 [Rich Results Test](https://search.google.com/test/rich-results) 检查结构化数据。
5. 将 `sitemap.xml` 提交到 Yandex Webmaster 和 Google Search Console。

## 另请参阅

- [网站地址与搜索引擎](/zh-hans/settings/site-address/)：`sitemap.xml`、`robots.txt` 和 `llms.txt` 的具体内容
- [品牌与主题](/zh-hans/settings/branding-and-theme/)：标志和社交分享图片
- [docara.json 字段](/zh-hans/reference/docara-json/#站点地址与发布)
