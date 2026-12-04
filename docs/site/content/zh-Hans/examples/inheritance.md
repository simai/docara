---
description: "在 section.json 中设置整个栏目的默认值，并在单个页面上覆盖其中一项。"
---

# 栏目默认设置与单页覆盖

“API 参考”栏目采用窄栏排版，并隐藏页内目录。其中一个页面有一张宽表格，需要更宽的正文栏。该页面仅调整宽度，其他设置均继承自栏目。

::::example {src="/zh-hans/demonstrator-results/inheritance/page/" label="效果"}
### 栏目的 `section.json`

:::code {src="../demonstrator-results/inheritance/section.json" lang=json highlight="4-10"}
:::

### 页面的 `page.json`

:::code {src="../demonstrator-results/inheritance/page.page.json" lang=json highlight="5-7"}
:::

### 页面的 Markdown 源码

:::code {src="../demonstrator-results/inheritance/page.md" lang=markdown}
:::
::::

## 工作原理

1. `section.json` 位于栏目目录中，其设置适用于该目录及其子目录中的所有页面。
2. 栏目将正文栏设为窄栏（`container.max: 4`），并关闭页内目录和“上一页／下一页”导航。
3. 与页面同名的 `page.json` 文件只覆盖宽度。页面仍然继承栏目设置，隐藏目录和翻页导航。

Docara 先读取网站的 `docara.json`，再由外向内读取各级栏目的 `section.json`，最后读取页面的 `page.json`。每一级只覆盖自身声明的设置。

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `layout.container.max` | 正文栏宽度，取值为 1 至 8 |
| `reading.toc` | 页内目录 |
| `reading.previous_next` | 页底的相邻页面导航 |
| `reading.breadcrumbs` | 标题上方显示当前位置的面包屑导航 |

## 另请参阅

- [三级设置](../composition-inheritance/)
- [网站、栏目和页面](/zh-hans/settings/levels-and-inheritance/)
