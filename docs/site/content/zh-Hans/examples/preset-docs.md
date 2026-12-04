---
description: "使用 page.json 中的一项设置，为标准 Docara 文档页面显示菜单和页内目录。"
---

# 文档页面

`docs` 是标准文档布局，包含页头、左侧菜单和右侧页内目录。除非另有设置，网站的所有页面都使用这种布局。

::::example {src="/zh-hans/demonstrator-results/preset-docs/" label="效果"}
### page.json

:::code {src="../demonstrator-results/preset-docs.page.json" lang=json highlight="5"}
:::

### 页面的 Markdown 源码

:::code {src="../demonstrator-results/preset-docs.md" lang=markdown}
:::
::::

## 工作原理

1. `"preset": "docs"` 选择整个页面的布局，决定显示哪些区域以及如何排列。
2. `docs` 是默认布局，可以省略。此处显式指定，以说明选择布局的位置。
3. 其余页面内容使用普通 Markdown 编写。

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `preset` | 页面布局：`docs` 表示文档，`landing` 表示着陆页 |

## 另请参阅

- [产品着陆页](../preset-landing/)
- [页头、菜单与目录](../regions-composed/)
