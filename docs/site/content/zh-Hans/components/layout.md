---
description: 用卡片、网格、首屏等布局块搭建文档页或落地页。
---

# 页面布局

用卡片、网格、首屏等布局块搭建文档页或落地页。

| 组件 | 用途 |
| --- | --- |
| [卡片](/zh-hans/components/layout/card/) | 展示带标题的独立内容片段 |
| [网格](/zh-hans/components/layout/grid/) | 将多张卡片排成一行，在手机上自动堆叠 |
| [分栏与宽度](/zh-hans/components/layout/columns/) | 按比例并排排列内容，或使内容块比正文更窄 |
| [全宽区块](/zh-hans/components/layout/surface/) | 用占满页面宽度的背景突出某一部分 |
| [首屏](/zh-hans/components/layout/hero/) | 在落地页开头展示标题、说明、操作和配图 |
| [背景动效](/zh-hans/components/layout/effects/) | 用动画替代图片，置于首屏文字下方 |
| [落地页区块](/zh-hans/components/layout/landing-blocks/) | 展示优势卡片、效果演示、分栏和行动号召 |

## 如何选择

落地页以首屏开头，包括标题、说明、操作以及配图或背景动效。接下来可以放置卡片网格、分栏和落地页区块。全宽区块可用背景突出某一部分。所有布局块在手机上都会自动改为单列，无需为窄屏单独排版。

## 块下方的间距

Docara 默认在每个块下方留出少量间距，在章节标题上方留出较大的间距。可以用 `space` 显式指定块下方的间距，取值为 SIMAI Framework 间距刻度中的 `0` 至 `8`，默认值为 `1`。首屏、网格、分栏、全宽区块、提示框等所有块都接受该参数。

显式指定 `space` 时，该值就是当前块与下一个块或标题之间的间距。紧随其后的标题不会再添加上边距。省略 `space` 时沿用默认间距。这样只需在上方的块中设置一次间距。

```markdown
:::hero {layout=split padding=2xl space=6}
# 用文件编写文档

自动构建站点。
:::

## 使用优势

::::grid {columns=3 space=6}
:::card
#### 快速

一条命令即可完成构建。
:::
::::
```

落地页的各章节可以使用统一的间距，例如 `space=6`。
