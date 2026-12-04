---
description: 了解 Docara 的适用场景、限制和构建要求，以及它与 VitePress、Docusaurus 和 MkDocs 的区别。
tags: [docara, 概览, 比较, vitepress, docusaurus, mkdocs, 环境要求]
---

# Docara 是什么

Docara 是一个静态文档站点生成器。你用 Markdown 编写页面，用几个小型 JSON 文件保存设置，Docara 会据此生成网站，提供菜单、搜索、页内目录、前后篇导航、交互示例，以及由 [SIMAI Framework](https://github.com/simai/ui) 组件构成的统一界面。构建产物是普通的 HTML、CSS 和 JavaScript 文件，可以部署到任何静态托管服务。

Docara 以 Composer 软件包 `simai/docara` 的形式分发，源代码采用 Apache 2.0 许可证。同一套源文件也可以生成着陆页。页面有两种内置布局：文档（`docs`）和着陆页（`landing`）。

## 何时选择 Docara

- 团队使用 PHP 和 Composer，希望省去单独维护前端构建流程或自定义主题的工作。
- 网站需要完全由仓库中的文件构建，并作为静态目录发布，无需数据库或服务端代码。
- 需要严格验证。未知配置字段或无效的组件参数会中止构建；发布前运行 [`verify-static`](/zh-hans/build/verify/) 可在输出目录中发现失效链接、缺失锚点和缺少的文件。
- 网站需要支持多种语言，包括从右向左书写的语言。每种语言有自己的页面树、界面文字和地址。
- 网站界面需要与其他使用 SIMAI Framework 的产品保持一致。

## 限制

- **只生成静态站点。** 项目不会在托管服务器上运行 PHP 代码。Docara 不提供表单处理、身份认证等服务端功能。
- **页面中不能插入任意 HTML 和脚本。** Markdown 中的原始 HTML 不会出现在输出中。扩展需作为声明了参数并经过验证的组件接入。
- **每次构建只包含一个文档版本。** 如需发布另一产品版本，请将独立的站点变体构建到另一个目录。Docara 没有内置版本切换器。
- **基础搜索。** 搜索在浏览器中按词的前缀匹配，不支持拼写纠正或词形分析。可以通过页面标签设置同义词。
- **组件范围有限。** 可用组件列在[组件目录](/zh-hans/components/)中。开发者可按[组件验证流程](/zh-hans/development/smart-components/)添加新组件。
- **`showcase` 模板目前仅提供俄语版本。** `minimal` 模板可创建英语或俄语站点。

## 运行要求

执行构建的计算机或服务器需要安装：

- PHP 8.2 或更高版本，并启用 `ctype`、`dom`、`intl`、`json`、`libxml` 和 `mbstring` 扩展；
- Composer；
- Node.js 20 或更高版本，可以通过 `node` 命令运行。无需构建站点的命令不依赖 Node.js。

Docara 软件包内含锁定版本的 SIMAI Framework，无需单独安装。托管生成的网站只需一个能提供静态文件的 Web 服务器，无需 PHP、Composer 或 Node.js。

读者需要使用现代浏览器。Docara 和 SIMAI Framework 主要使用 Chromium、Gecko 和 WebKit 等主流浏览器引擎共同支持的 Web 平台功能。单一引擎独有的功能只用于渐进增强，缺少这些功能时网站仍可正常使用。

## 与其他生成器的比较

这四种工具都能从 Markdown 构建静态文档站点，主要区别在于构建环境和扩展方式。

| | Docara | VitePress | Docusaurus | MkDocs |
| --- | --- | --- | --- | --- |
| 构建环境 | PHP、Composer 和 Node.js | Node.js | Node.js | Python |
| 页面格式 | Markdown 和 JSON 配置 | 支持 Vue 组件的 Markdown | 支持 React 组件的 Markdown 和 MDX | Markdown 和 YAML 配置 |
| 界面 | SIMAI Framework | 默认 Vue 主题 | 默认 React 主题 | 可选主题，如 Material for MkDocs |
| 扩展 | 按参数声明验证的组件 | Vue 组件和 Vite 插件 | 插件和 React 组件 | Python 插件 |
| 文档版本 | 每个版本单独构建 | 手动管理 | 内置支持 | 第三方插件 |
| 搜索 | 浏览器内置站内搜索 | 内置搜索或外部服务 | 外部服务或插件 | 浏览器内置站内搜索 |

如果项目已经使用 PHP 和 SIMAI Framework，或者团队更重视严格的构建检查，而很少需要在页面中编写自定义 JavaScript，可以选择 Docara。希望直接在页面中使用自定义 Vue 或 React 交互组件的团队，可以考虑 VitePress 或 Docusaurus。以 Python 为主要语言的团队可能更适合使用 MkDocs。

## 另请参阅

- [入门](/zh-hans/start/) — 从了解 Docara 到完成第一次构建。
- [快速入门](/zh-hans/start/quick-start/) — 四步创建第一个站点。
- [项目文件](/zh-hans/start/project-files/) — 项目的组成。
- [组件的工作原理](/zh-hans/start/component-model/) — Markdown 与组件的关系。
