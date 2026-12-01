---
description: "了解 Docara 的网站、章节和页面设置，以及地址、SEO 与 GEO、品牌与主题、布局、搜索、阅读导航和读者面板的配置与验证方法。"
tags: [设置, 网站设置, 配置, docara-json]
---

# 网站设置

Docara 使用经过验证的 JSON 文件管理三个层级的设置：网站（`docara.json`）、章节（`section.json`）和页面（`<page>.page.json`）。根据任务修改对应的项目文件，然后检查最终的页面计划。

## 主题

- [网站、章节和页面](/zh-hans/settings/levels-and-inheritance/)：各层级的设置、继承与重置，以及如何查明设置值的来源。
- [网站地址与搜索引擎](/zh-hans/settings/site-address/)：`base_url`、`site_url`、`sitemap.xml`、`robots.txt` 和 `llms.txt`。
- [SEO 与 GEO](/zh-hans/settings/seo-and-geo/)：搜索引擎和 AI 助手如何找到网站，以及发布前需要配置和检查的项目。
- [品牌与主题](/zh-hans/settings/branding-and-theme/)：标志、名称、网站图标、颜色以及浅色和深色外观。
- [布局区域](/zh-hans/settings/layout-and-regions/)：页面外观、宽度、滚动条、页眉、菜单、目录和页脚。
- [搜索](/zh-hans/settings/search/)：索引、排除页面和同义词。
- [阅读导航](/zh-hans/settings/reading/)：面包屑导航、页面目录和页面间跳转。
- [读者面板](/zh-hans/settings/reader-preferences/)：读者可以选择的主题、字号和正文宽度。

语言与翻译见[多语言网站](/zh-hans/authoring/multilingual-site/)，菜单设置见[菜单与章节](/zh-hans/authoring/navigation/)。完整字段、类型和默认值见 [docara.json](/zh-hans/reference/docara-json/) 和 [section.json 与 page.json](/zh-hans/reference/section-and-page/)。

## 安全修改设置

1. 在参考文档中查找字段，确认可以在哪个层级设置它。
2. 按模式允许的方式修改 `docara.json`、最近一级的 `section.json`、页面配置文件或 Markdown 元数据。
3. 运行 `docara doctor`，用 `build --page` 构建单个页面，然后运行 `verify-static`。如果修改了整体结构，请执行完整构建。
4. 如果设置值与预期不符，请在[页面计划](/zh-hans/settings/levels-and-inheritance/#查明设置值的来源)中查明其来源。
