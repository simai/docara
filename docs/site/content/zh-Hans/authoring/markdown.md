---
description: 用 Markdown 编写 Docara 页面，包括页面元数据、标题、强调、列表、引用、链接、图片、表格、代码和脚注。
tags: [markdown, markup, front-matter, table, links, footnotes]
---

# Markdown

Docara 页面是普通的 Markdown 文件。以一个 H1 标题开头，再按需使用 H2–H6、段落、列表、链接、图片、引用、代码、表格和脚注。只有 Markdown 无法满足需求时才需要使用组件。

```markdown
# 安装

简要说明读者能从本页获得什么。

## 步骤

1. 安装软件包。
2. 初始化网站。

| 命令 | 结果 |
| --- | --- |
| `docara build production` | 生成用于生产环境的静态目录 |
```

## 页面元数据

可在 H1 前添加以两行 `---` 分隔的元数据块（front matter）：

```markdown
---
title: 安装
description: 创建你的第一个 Docara 网站。
tags: [start, install]
draft: false
translation_key: guide.install
---

# 安装
```

仅允许以下键。其他键会导致构建以 [`FRONT_MATTER_KEY_UNKNOWN`](/zh-hans/reference/errors/content/#页面前置元数据-front-matter) 中止：

- `title`、`description`：页面标题和描述。
- `tags`：单行列表，例如 `tags: [deploy, publishing]`。[搜索](/zh-hans/settings/search/#用页面标签添加同义词)可以通过标签找到页面。
- `draft`：取值为 `true` 或 `false`。草稿不会发布，也不能通过 `--page` 构建为公开页面。
- `noindex`：取值为 `true` 或 `false`。设为 `true` 时仍发布页面，但会添加 `<meta name="robots" content="noindex">`，并从 `sitemap.xml` 和 `llms.txt` 排除（见[网站地址](/zh-hans/settings/site-address/)）。站内搜索需另行配置，在 `<route>.page.json` 中设置 `"search": {"indexed": false}`。
- `translation_key`：将同一页面的不同译本关联起来的稳定键。
- `profile`：内置[检查类型](/zh-hans/authoring/page-profiles/)，可用 `landing`、`article`、`tutorial`、`how_to`、`reference`、`explanation`。
- `template`：`docara.authoring.json` 中的[页面模板](/zh-hans/authoring/page-templates/)，规定章节及其顺序。
- `template_omit`：本页有意省略的模板章节，以单行列表指定，如 `template_omit: [classes]`。
- `composition_recipe`：Composition Recipe 的 JSON 描述文件相对于项目的路径，见[组合配方：展开的页眉](/zh-hans/demonstrator-recipes/expanded/)。
- `sources`：页面所描述的代码文件，写作单行列表，例如 `sources: [ui-source:src/smart/settings/index.js]`；供 `page_sources` 源使用，见[文档时效性](/zh-hans/authoring/documentation-tracking/#页面描述的文件)。

元数据不允许布局、HTML 或任意自定义字段。元数据错误会指出源文件、行号和列号。其他页面设置应放在相邻的 `<page>.page.json` 文件中，见[网站、章节和页面](/zh-hans/settings/levels-and-inheritance/)。

## 标题与文字

用标题划分文章章节，用标准 Markdown 突出重要文字，无需手写 HTML。

:::example {label="标题与强调"}
```markdown
## 项目设置

先设置**必需参数**，再添加*补充说明*。可以暂时用~~删除线标明已过时的建议~~，用==高亮==标出读者正在寻找的文字。
```
:::

| 语法 | 用途 |
| --- | --- |
| `#` | 页面标题，每页只用一次 |
| `##` | 主章节 |
| `###` | 主章节中的小节 |
| `####`–`######` | 必须进一步细分时使用 |

请勿为改变字号而跳过标题级别。主题控制外观，标题级别表示文档结构。

```markdown
**重要文字**
*语义强调*
~~过时的表述~~
==查找目标==
`parameter_name`
```

粗体适合突出关键结果，斜体可短暂强调语义，删除线表示明确过时的表述，行内代码用于命令、文件和值。两个等号可像荧光笔一样标出某个词，例如示例中与查询匹配的文字。请使用 Markdown 表达这些含义。

在同一行中列出几段简短的信息（如标题下方的说明）时，可用两侧各有一个空格的圆点 `•` 分隔。它会以略小、略淡的样式垂直居中显示，屏幕阅读器会跳过它。

:::example {label="行内分隔符"}
```markdown
`appearance` • 默认值 `default` • [参考](#标题与文字)
```
:::

两侧没有空格的圆点以及代码中的圆点仍按普通字符处理。

标题会生成可预测的锚点供链接引用，生成规则见[阅读导航](/zh-hans/settings/reading/#锚点的生成方式)。重命名标题会改变片段地址，编辑后请重新运行 `verify-static`。

## 列表与引用

用列表展示一组项目或一系列操作，用引用将他人的原话与作者的叙述区分开来。

:::example {label="列表与引用"}
```markdown
1. 检查配置。
2. 构建文档。
3. 打开生成的页面。

> 好的文档能帮助读者完成任务。
```
:::

项目没有先后顺序时使用无序列表：

- 简要用途；
- 允许使用的参数；
- 重要限制。

有先后顺序时使用编号列表：

1. 准备 Markdown。
2. 运行构建。
3. 检查链接和页面外观。

嵌套列表有助于区分细节，但不宜层层嵌套而让整页变成复杂的树。

引用可以注明来源：

> 先明确读者要完成的任务，再解释系统如何工作。
{author="文章作者" source="出版物标题" href="https://example.com/source"}

```markdown
> 先明确读者要完成的任务，再解释系统如何工作。
{author="文章作者" source="出版物标题" href="https://example.com/source"}
```

`author` 标明作者，`source` 标明出版物，`href` 提供安全链接。缺少信息时可只保留引文，不要编造来源或用占位符填满字段。

## 任务清单与定义

任务清单列出工作进度；定义列表逐项解释术语，让读者能快速找到所需的定义。

:::example {label="任务清单和定义"}
```markdown
- [x] 说明读者的任务
- [ ] 在浏览器中检查示例

组合配方
: Docara 自动编写的单个页面的构建计划。

组合文档
: 包含各个区域、章节和内容块的最终页面。
```
:::

`[x]` 表示已勾选，`[ ]` 表示未勾选。生成页面中的复选框不可点击；它们只展示状态，并不收集读者的选择。这种清单适用于发布说明或工作计划，需要修改状态时直接编辑页面。

编写定义时，让术语独占一行，下一行以冒号加空格开头。可以连续定义多个术语，同一术语也可以有多个定义。

如果术语本身是链接，就得到一个链接列表：链接标题独占一行，说明以较淡颜色显示在下方。[入门](/zh-hans/start/)章节的索引采用了这种形式。

```markdown
[快速入门](/zh-hans/start/quick-start/)
: 从空目录开始，分四步创建可通过 HTTP 打开的网站。
```

## 链接与图片

链接引导读者进入下一步，图片则配合清晰的替代文本直观说明正文。

:::example {label="链接与图片"}
```markdown
[打开组件目录](/zh-hans/components/)

![Docara 标志](../../assets/docara-mark.svg)
```
:::

链接文字应说明目的地：

- [阅读快速入门](/zh-hans/start/quick-start/)；
- [打开反向链接页面](/zh-hans/components/blocks/backlinks/)；
- [查看 Docara 代码仓库](https://github.com/simai/docara)。

避免只写“点击这里”。站内页面使用相对于网站根目录的路径，图片使用相对于项目文件的路径。生成器会在适用时自动添加 `base_url`，并拒绝不安全的协议。

![16:9 画框中的 Docara 标志](../../assets/docara-icon.svg){ratio=16/9 fit=contain}

| 参数 | 取值 | 用途 |
| --- | --- | --- |
| `ratio` | `auto`、`1/1`、`4/3`、`3/2`、`16/9`、`21/9` | 图片区域的比例 |
| `fit` | `cover`、`contain` | 裁切以填满区域，或完整显示图片 |

```markdown
![带插图的页面](../../assets/markdown-scene.webp){ratio=16/9 fit=contain}
```

替代文本应说明图片的用途。避免以装饰图取代标题或说明。需要图注和固定比例时，请使用[插图](/zh-hans/components/images-and-files/figure/)组件。

## 表格

表格适合按相同维度简明比较多个对象，窄屏上可以在表格自身的区域内滚动。

:::example {label="表格"}
```markdown
| 文件 | 用途 |
| --- | --- |
| `docara.json` | 网站设置 |
| `section.json` | 章节设置 |
| `.page.json` | 单页设置 |
```
:::

表格适合列出参数、兼容性或简短的对照。单元格内如需容纳长段落或嵌套列表，使用普通章节通常更清楚。

| 功能 | 完整构建 | 单页构建 | 结果 |
| --- | --- | --- | --- |
| Markdown | 所有选定的页面 | 一个选定的路由 | HTML |
| 链接检查 | 整个网站 | 已保存的完整上下文 | 0 个失效链接 |
| 导航 | 全站统一顺序 | 相同顺序 | 相同链接 |

第一行定义表头，第二行填写分隔符。这是普通 Markdown 表格，适用于静态内容；复杂交互式数据视图有自己的组件契约。

## 代码

三反引号围住的代码块会以可阅读的静态 `<pre><code>` 输出。固定版本的 SIMAI Framework 添加语言标题、支持无障碍访问的复制按钮、语法高亮和长行滚动。复制时只复制代码。如果缺少对应语言的高亮词典，代码仍以安全的纯文本呈现。语言名之后可用大括号指定文件名、行号、高亮行、焦点行或终端外框，例如 `` ```php {title="app.php" highlight="2-3" numbers} ``。完整选项以及引用项目文件片段的方法见[代码](/zh-hans/components/code-and-data/code/)和[从文件引用代码](/zh-hans/components/code-and-data/code-from-file/)。

普通代码块内的指令行会安全显示为文字，可用来演示如何调用组件：

````markdown
```markdown
:::ui.<component>
{"<prop>":"<value>"}
:::
```
````

## 脚注与来源

脚注能在不打断叙述的情况下补充可核实的解释或来源。读者可跳转到注释，再返回原先的位置。

:::example {label="脚注"}
```markdown
Docara 根据 Markdown 构建文档。[^source]

[^source]: 项目指南、当前版本和发布地址。
```
:::

`[^` 与 `]` 之间的标记应简短稳定，如 `source`、`api` 或数字。一个标记连接正文中的一个引用与下方的一条定义。

| 部分 | 用途 |
| --- | --- |
| `[^source]` | 正文中的引用 |
| `[^source]: ...` | 注释文字或来源说明 |
| 发布地址 | 供读者核实陈述 |

正文应当可以独立理解。引用外部资料时，请给出作者、标题、版本或日期，以及可访问的地址。

## 何时使用组件

原始 HTML 会被移除。如果普通 Markdown 不足以表达内容：

1. 打开[组件目录](/zh-hans/components/)；
2. 选择标记为 `supported` 的条目；
3. 从组件页复制准确的调用方式；
4. 重新构建并检查网站。

要创建带样式的内容区，请使用 [Surface](/zh-hans/components/layout/surface/)；创建首屏请使用 [Hero](/zh-hans/components/layout/hero/)。Hero、Showcase 和 Promo 已使用共享的 Surface 样式，请勿再嵌套 Surface，或添加 CSS、模板路径或独立背景。

请从当前构建的组件目录获取准确契约，并查阅相应组件页的说明，避免复制旧页面或其他项目的参数。总体模型见[组件的工作原理](/zh-hans/start/component-model/)。

## 检查

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` 可发现失效的页面链接或锚点、重复的 HTML `id` 以及编码错误的地址片段。

## 另请参阅

- [菜单与章节](/zh-hans/authoring/navigation/)：页面如何进入菜单
- [组件目录](/zh-hans/components/)
- [页面错误代码](/zh-hans/reference/errors/content/)
