---
description: "如何构建静态站点，包括输出目录的内容、样式和脚本的加载方式、页面后处理以及构建的可复现性。"
tags: [构建, build, 静态网站, 可复现性, 缓存]
---

# 构建站点

构建需要 PHP 8.2+、Composer 和 Node.js 20+。PHP 读取 Markdown 和配置，Node.js 执行 Composition Recipe 运行时，Docara 写入最终的 HTML 页面。Docara 软件包内置固定版本的 SIMAI Framework，无须单独安装。

```bash
php vendor/bin/docara build local
php vendor/bin/docara build production
```

如果 `node` 不在 `PATH` 中，请设置 `DOCARA_NODE_BINARY=/path/to/node`。无须为站点安装 npm 依赖项。

第一个参数是环境名称，默认值为 `local`。输出写入站点根目录的直接子目录 `build_<environment>`。

构建器只允许清理安全的 `build` 或 `build_*` 目录。如果目录是符号链接、位于站点根目录之外或与输入文件重叠，构建会在删除现有输出前停止。

托管站点时，Web 服务器直接提供 HTML、CSS 和 JavaScript，无需 PHP、Composer 或 Node.js。普通站点也不需要项目专用的 PHP 代码。

## 处理已生成的页面

`page_transforms` 用于配置在 Docara 测量输出前处理已生成站点的命令，例如在构建时为代码着色。每条命令都在项目根目录下运行，以站点输出目录作为最后一个参数，并就地修改页面：

```json
{
  "page_transforms": [
    {"command": ["node", "scripts/highlight-code.mjs"]}
  ]
}
```

这些命令按配置顺序执行，时间在写入页面之后、生成性能报告和构建记录之前。因此 `verify-static` 验证的正是要发布的页面。命令以非零状态码退出时，构建会以 `PORTABLE_PAGE_TRANSFORM_FAILED` 停止。构建结束后再手动修改的页面仍无法通过验证。

## 输出目录的内容

构建目录包含各页的 HTML、内容资源副本和 Framework 所需的资源。Docara 在相邻目录保存说明站点构建过程的记录，这些记录不随站点发布：

```text
build_production/                       整个目录均可发布
  index.html
  404.html                              地址不存在时显示的页面
  section/page/index.html
  _docara/search-index.json
  _docara/search.js
  _docara/docara-shell.<sha256>.css      首次渲染的公共样式，每页使用多个文件
  _docara/framework/
  _docara/vendor/simai-framework/runtime/<revision>/
  old/route/index.html
build_production.docara/                构建记录，不随站点发布
  resolved-page-plans.json
  redirects.json
  locale-routes.json
  performance.json
  examples.json
  …
```

可以直接将 `build_production/` 复制到托管服务器。内部构建记录位于 `build_production.docara/`，供 `verify-static`、单页重建命令 `build --page`、`preview` 和 `inspect` 读取。Docara 3.0.0 将记录存放在输出目录内的 `.docara/`。这些旧目录仍可验证，重新构建时记录将移至输出目录之外。

`_docara/vendor/` 仅包含生成页面所需的资源。至少一页含有图表时发布 Mermaid；含有公式时发布 KaTeX 及其字体；页面标记、示例脚本或自定义样式请求 Rounded 或 Sharp 图标时发布对应字形；页面引用 Framework 的完整 `utility.full.css` 时才发布该样式表。库与其许可证一起发布。图标子集、Outlined 目录和完整 Outlined 字体始终发布，因为 Smart 组件可能在浏览器中选择子集以外的图标。`verify-static` 会根据最终页面重新计算所需资源。必要文件缺失或与软件包内的文件不一致时，会报告 `@vendor-asset-selection`。

`_docara/vendor/docara/icon-catalog/` 包含所有 Material Symbols 图标的静态版本，覆盖各家族（`outlined`、`rounded`、`sharp`）、字重（`light`、`regular`、`medium`）和填充状态。每份约 0.3 MB，浏览器只下载当前页面所用的组合。普通页面仅需 Outlined 子集。使用 Rounded、Sharp、其他字重或填充图标的页面会按组合分别下载相应文件，而非 3.5–5.3 MB 的完整字体。仅当图标使用其他字重（如 `bold`）、`grade` 或光学尺寸时，才下载家族的完整字体。

普通静态 Web 服务器即可提供 HTML。`base_url` 必须与部署前缀一致：部署到域名根目录时使用 `/`，部署到子目录时使用 `/project/docs/` 等安全路径。

仅当至少一页设置 `search.enabled: true` 时才生成搜索文件。清空目标目录前会先创建索引并通过 JSON Schema 验证。索引只包含已发布页面的 URL、语言、标题、描述、导航路径和可见文本。浏览器按需加载索引。索引与搜索运行时分别通过基于 SHA-256 的查询参数标识版本。

验证器从 `resolved-page-plans.json` 读取 `base_url`。在构建目录中查找文件前，它会移除完全匹配的部署前缀，并拒绝仅仅相似或指向其他位置的绝对路径。

验证器要求清单准确匹配规定的模式，页面列表非空，清单中的 `output` 和重定向记录与输出中的所有 HTML 文件一一对应。缺失、重复、多余的输出以及符号链接或硬链接均无法通过。页面不得使用 HTML `<base>`，以确保验证器与浏览器对带引号的相对 `href`/`src` 使用相同的解析规则。

`404.html` 是使用站点外壳的“找不到页面”页面。它在 `resolved-page-plans.json` 中标记为 `"not_found": true`，其中所有地址均从站点根目录开始。该页不出现在搜索索引、`sitemap.xml`、`llms.txt` 或 `_docara/page-metadata.json` 中。配置与服务器接入方式见[部署到托管服务器](/zh-hans/build/hosting/#404-页面)。

如果 `redirects_file` 非空，`redirects.json` 记录会为各重定向保存源文件的 SHA-256、语言、文档版本、`base_url`、源／目标 URL 和输出路径。重定向 HTML 中的 canonical、`noindex`、meta refresh 和可见链接共同描述到同一站内地址的跳转。

验证器会将本地链接的 `#fragment` 与实际 HTML `id` 进行核对，支持原始 Unicode 和百分号编码。主要诊断标记如下：

| 标记 | 原因 |
| --- | --- |
| `@duplicate-html-id` | 同一页面中多次出现相同的 `id`。 |
| `@missing-fragment` | 本地链接指向不存在的锚点。 |
| `@unsafe-fragment-encoding` | 片段包含错误的百分号编码或无效 UTF-8。 |

出现任一标记时，构建产物验证失败。

根据当前锁文件，Docara 所需的 SIMAI Framework 文件均发布在本地，包括 Core、用到的实用工具、Docara 所需的 webpack 和语言分块、Inter、Material Symbols 以及允许使用的 Smart 资源。页面在运行时无须从 CDN 加载这些文件。

首次渲染前，SIMAI Framework 的公共生产资源规划器使用与动态 Loader 相同的 `distr/rule/rule.json` 规则分析最终 HTML，展开依赖项，按层叠顺序引入该页所需的全部 CSS 和 Docara 布局样式。

这些 CSS 发布为若干共享的 `docara-shell.<sha256>.css` 文件，文件名由内容决定。所有页面生成后，Docara 根据各页的 CSS 需求分组：站点通用的主体样式保存在同一个文件，常见组件组合各有共享文件，少用的组合则使用较小的独立文件。每页只加载需要的 CSS，平均由约五十个文件减少到四至六个，浏览器可跨页缓存。总大小不超过站点所有不重复 CSS 源文件大小之和的两倍。

页面的层叠效果保持不变。每个文件都是其 CSS 源文件按顺序逐字节拼接的结果。只有交换顺序不会影响任何声明时，两个 CSS 源文件才能互换位置：同一层叠层中不得包含相同属性（简写、逻辑属性与对应物理属性、带前缀的别名视为同一属性），也不得包含同名的 `@keyframes`、`@property`、`@font-face` 等规则。Framework 先加载的 `core.css` 定义层顺序。无法分析的内容保持原位。需要的 JavaScript 模块按依赖顺序在 Core 之前加载，`window.SF_PRELOADED` 仅列出实际发布的资源。首次渲染后，Loader 不会再次加载这些资源，只处理后来出现的内容。

Docara 是第一个使用这一公共构建期机制的项目，无须维护单独的 Framework 组件列表。未启用生产资源规划的项目仍可通过 `sfPath`、`sfSmartPath`、`core.css` 和 `core.js` 动态加载。对于从最终 HTML 中无法识别的首屏资源，可通过可选的 `data-sf-require` 显式声明。

首批资源还包括使用的 Inter 和 Material Symbols 子集。普通围栏代码块在服务端就会生成语言标题，其布局尺寸与最终的交互式复制工具栏相同。页面内容立即可用，组件稍后注册也不会改变外壳或代码块的尺寸，无须全局骨架屏。

Inter 加载期间，Framework 使用字体度量兼容的本地备用字体。文本与控件保持自然尺寸，切换字体时不会引起页眉、菜单或分栏的重新布局。无须固定页眉高度、隐藏页面或实现项目专用缓存。

`resolved-page-plans.json` 为每个 HTML 输出保存独立的 Framework 资源记录，包括输入文件及其 SHA-256、JavaScript 顺序、预加载模块列表、HTML 内容哈希，以及按加载顺序排列的生成 CSS 的公开文件名。`verify-static` 基于最终 HTML 重新计算每个计划，并拒绝错误的预加载声明、修改过的 CSS、缺失的资源、过期记录或不同的加载顺序。在精确的生产模式下不会发布 `utility.full.css`。

建议在静态托管服务器上分别设置缓存：

- 文件名包含 SHA-256 的资源使用 `Cache-Control: public, max-age=31536000, immutable`；
- HTML 不使用 `immutable`，通过 `ETag` 或 `Last-Modified` 常规检查新鲜度。

这些机制不会自动为任意上游组件提供支持。允许使用的组件仍由清单、提供方策略和精确锁文件决定。

只有在对具体产物和分发条件分别完成验收后，才能声明已具备公开生产部署或发布条件。

### 构建记录包含哪些信息

系统会说明实际生成了哪些内容。`build_production.docara/resolved-page-plans.json` 保存各页的有效配置及每个值的来源，`_docara/component-catalog.json` 记录本次构建提供的组件集合。

## 可复现性

在 Markdown、JSON、Framework 锁文件和生成器版本相同的情况下，重复构建必须生成逐字节相同的结果。

Docara 不会将当前日期或本地绝对路径写入可移植输出。若能获取确切源码版本的 Git 历史，`_docara/page-metadata.json` 会使用这些信息；通过 Composer 分发且不含 `.git` 时，`updated_at`、`revision` 和 `author` 为 `null`。解压时间和文件修改时间不会出现在公开输出中。`build_production.docara/resolved-page-plans.json` 为每页保存以下信息：

- 最终配置；
- 按顺序记录的输入文件及其 SHA-256；
- 每个值的来源；
- 计划的规范化哈希；
- 规范化的组件调用；
- 精确的资源计划；
- 输出路径和公开 URL。

要验证可复现性，请向两个干净目录分别构建一次，并比较目录树哈希。输入或锁文件的变化应当可以解释对应计划的差异。

启用搜索时，`_docara/search-index.json` 的 `content_sha256` 根据规范化文档计算，而 `_docara/search.js` 的查询版本号根据运行时的确切字节计算。因此，内容变更和搜索代码变更可各自使对应缓存失效，同时保持可复现性。

永久界面外壳的 CSS 由锁定的 Framework 资源和 `declarative-shell.css` 构建，发布为共享的 `docara-shell.<sha256>.css` 文件。文件名取决于文件的确切字节。分组只取决于所有页面各自的 CSS 集合，相同的构建会生成相同文件。外壳资源记录为每页列出源 CSS、实际加载的文件和顺序、预加载模块以及每个文件的哈希。内容发生变化即生成新文件名。单页重建 `build --page` 复用已发布的文件，仅为有变动的组合添加文件，不触碰其他页面；完整构建会为整个站点重新分组。

配置重定向后，`redirects.json` 记录同样会保存规范化条目、规范化源数据的 SHA-256、语言、文档版本及 `base_url`。输入 JSON 的格式或条目顺序不会改变构建结果。

## 另请参阅

- [检查构建](/zh-hans/build/verify/)：了解 `verify-static` 检查的内容。
- [部署到托管服务器](/zh-hans/build/hosting/)
- [本地预览](/zh-hans/build/local-preview/)
