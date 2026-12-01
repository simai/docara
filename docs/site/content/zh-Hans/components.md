# 组件

本目录收录 Docara 的组件及其支持的 Markdown 语法。要先了解 Markdown、行内元素、容器、Framework 组件和项目扩展之间的区别，请阅读[组件模型](/zh-hans/start/component-model/)。

## 文本与 Markdown

以下内容只需普通 Markdown，无需调用组件。语法详见 [Markdown](/zh-hans/authoring/markdown/)。

| 语法 | 用途 |
| --- | --- |
| [标题和正文](/zh-hans/authoring/markdown/#标题和正文) | 使用 Markdown 编写标题、段落和强调文本 |
| [链接和图片](/zh-hans/authoring/markdown/#链接和图片) | 链接到页面或网站，插入图片并添加无障碍说明 |
| [列表和引用](/zh-hans/authoring/markdown/#列表和引用) | 无序列表、有序列表和引用块 |
| [任务清单和定义](/zh-hans/authoring/markdown/#任务清单和定义) | 带复选框的任务，以及术语和定义 |
| [脚注和来源](/zh-hans/authoring/markdown/#脚注和来源) | 编号脚注和页末的来源列表 |
| [表格](/zh-hans/authoring/markdown/#表格) | Markdown 表格，在窄屏上可在表格内横向滚动 |

## 内容区块

导航入口：[内容区块](/zh-hans/components/blocks/)。

| 组件 | 用途 |
| --- | --- |
| [提示](/zh-hans/components/blocks/alert/) | 在正文旁添加注释、建议或警告 |
| [折叠区块](/zh-hans/components/blocks/details/) | 供读者自行展开的补充说明 |
| [交互示例](/zh-hans/components/blocks/example/) | 将运行结果与源码并列显示 |
| [步骤](/zh-hans/components/blocks/steps/) | 由多个编号步骤组成的操作说明 |
| [选项卡](/zh-hans/components/blocks/tabs/) | 展示多个并列方案，例如不同操作系统的说明 |
| [文件树](/zh-hans/components/blocks/tree/) | 显示项目的目录和文件结构 |
| [反向链接](/zh-hans/components/blocks/backlinks/) | 列出本站中链接到当前页面的页面 |

## 代码与数据

导航入口：[代码与数据](/zh-hans/components/code-and-data/)。

| 组件 | 用途 |
| --- | --- |
| [代码](/zh-hans/components/code-and-data/code/) | 支持语法高亮、复制和自动换行的代码块 |
| [引用文件中的代码](/zh-hans/components/code-and-data/code-from-file/) | 嵌入项目文件的片段，随源文件同步更新 |
| [图表](/zh-hans/components/code-and-data/diagram/) | 与正文一起维护的 Mermaid 图表 |
| [图表示例集](/zh-hans/components/code-and-data/diagram-gallery/) | 展示 22 种 Mermaid 图表的渲染结果和源码 |
| [数学公式](/zh-hans/components/code-and-data/math/) | 以 TeX 语法编写公式 |
| [隔离的 HTML](/zh-hans/components/code-and-data/html/) | 在独立框架中展示经过验证的 HTML |
| [组件参考](/zh-hans/components/code-and-data/component-reference/) | 从组件清单获取属性、事件、方法和 CSS 变量 |

## 布局

导航入口：[布局](/zh-hans/components/layout/)。

| 组件 | 用途 |
| --- | --- |
| [卡片](/zh-hans/components/layout/card/) | 带标题、内容独立的简短区块 |
| [网格](/zh-hans/components/layout/grid/) | 将卡片排成一行，在手机上自动改为单列 |
| [分栏与宽度](/zh-hans/components/layout/columns/) | 按指定比例并排放置内容，或创建比正文栏更窄的区块 |
| [通栏区块](/zh-hans/components/layout/surface/) | 为页面的一部分添加横跨整个宽度的背景与样式 |
| [首屏](/zh-hans/components/layout/hero/) | 着陆页开头的标题、说明、操作和图片 |
| [背景效果](/zh-hans/components/layout/effects/) | 在首屏文字后使用动画代替图片 |
| [着陆页区块](/zh-hans/components/layout/landing-blocks/) | 优势卡片、成果展示、分栏和行动按钮 |

## 媒体

导航入口：[媒体](/zh-hans/components/images-and-files/)。

| 组件 | 用途 |
| --- | --- |
| [插图](/zh-hans/components/images-and-files/figure/) | 带图注并指定宽高比的图片 |
| [图文](/zh-hans/components/images-and-files/media/) | 在图片旁放置简短说明 |
| [嵌入内容](/zh-hans/components/images-and-files/embed/) | 经读者同意后加载视频、地图或外部页面 |
| [文件下载](/zh-hans/components/images-and-files/download/) | 显示可下载文件的格式、大小和校验和 |
| [标志与参与者](/zh-hans/components/images-and-files/logos/) | 并排展示合作伙伴、产品或参与者的标志 |

## 行内元素与操作

导航入口：[行内元素与操作](/zh-hans/components/inline/)。

| 组件 | 用途 |
| --- | --- |
| [徽标](/zh-hans/components/inline/badge/) | 在正文中标记状态或版本 |
| [按钮链接](/zh-hans/components/inline/button/) | 以按钮外观展示链接 |
| [图标](/zh-hans/components/inline/icon/) | 在正文中插入 Material Symbols 图标，并查看全部 3926 个图标 |
| [键盘输入](/zh-hans/components/inline/kbd/) | 标示按键或组合键 |

## SIMAI Framework

导航入口：[SIMAI Framework](/zh-hans/components/simai-framework/)。

| 组件 | 用途 |
| --- | --- |
| [SIMAI Framework ui.* 组件](/zh-hans/components/simai-framework/smart-ui/) | `ui.button` 按钮、`ui.alert` 提示等支持参数校验的 Framework 元素 |

每个组件链接都指向独立页面，展示渲染结果、语法、参数、无障碍特性和限制。目录仅列出已有组件页面和受支持的 Markdown 语法。
