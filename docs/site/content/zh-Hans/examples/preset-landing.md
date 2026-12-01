---
description: "创建不带文档菜单的产品着陆页，使用 landing 布局展示首屏、特色卡片和行动按钮。"
---

# 产品着陆页

产品首页省略菜单和页内目录，使用醒目的首屏、特色卡片和行动按钮。它与文档页面一样，由 Docara 从 Markdown 生成。

::::example {src="/zh-hans/demonstrator-results/preset-landing/" label="效果"}
### page.json

:::code {src="../demonstrator-results/preset-landing.page.json" lang=json highlight="5"}
:::

### 页面的 Markdown 源码

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown}
:::
::::

## 工作原理

1. `"preset": "landing"` 隐藏菜单和页内目录，让页面占用全部可用宽度。
2. `:::hero` 定义首屏，其中包含标题、简介和主按钮。
3. `:::features` 将列表显示为卡片，`:::cta` 将链接显示为按钮。
4. 此页面关闭了搜索，产品着陆页不需要此功能。

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown lines="5-12"}
:::

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `preset` | 页面布局：`landing` 或 `docs` |
| `layout.container.max` | 内容宽度，取值为 1 至 8 |
| `search.enabled` | 页头搜索 |
| `search.indexed` | 是否将此页面纳入搜索结果 |

## 另请参阅

- [首屏](/zh-hans/components/layout/hero/)
- [着陆页区块](/zh-hans/components/layout/landing-blocks/)
- [文档页面](../preset-docs/)
