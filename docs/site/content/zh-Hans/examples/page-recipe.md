---
description: "使用 SIMAI Framework 模板生成页面，在生成 HTML 之前由一个设置决定页头样式。"
---

# 使用模板选择页头

页面模板描述各组成部分。只需更改一个设置，即可选择简洁或扩展页头。下面两个页面使用同一组模板文件，只有设置值不同。

这项高级功能适用于通过程序生成页面的场景。普通文档页面无需使用。

## 简洁页头

::::example {src="/zh-hans/demonstrator-recipes/compact/" label="效果"}
### inputs-compact.zh-hans.json

:::code {src="../../../composition/inputs-compact.zh-hans.json" lang=json highlight="5-7"}
:::

### header-compact.zh-hans.json

:::code {src="../../../composition/header-compact.zh-hans.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## 扩展页头

::::example {src="/zh-hans/demonstrator-recipes/expanded/" label="效果"}
### inputs-expanded.zh-hans.json

:::code {src="../../../composition/inputs-expanded.zh-hans.json" lang=json highlight="5-7"}
:::

### header-expanded.zh-hans.json

:::code {src="../../../composition/header-expanded.zh-hans.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## 工作原理

1. `recipe.json` 定义模板：页头根据 `headerMode` 的值选取片段，正文显示 `body` 的内容。
2. 输入文件将 `headerMode` 设为 `compact` 或 `expanded`。两个页面的其余设置相同。
3. 两种页头各自使用独立文件。简洁页头只显示标题。扩展页头在标题上方显示栏目和 API 版本，在下方概述请求、时限和最终触发的事件。
4. Docara 页面在 Markdown 开头通过 `composition_recipe` 指定要使用的文件组。SIMAI Framework 在构建网站时组装页面，浏览器无需再计算。

:::code {src="../demonstrator-recipes/compact.md" lang=markdown highlight=4}
:::

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `headerMode` | 页头样式：`compact` 或 `expanded` |
| `composition_recipe` | 生成该页面的模板文件组 |

## 另请参阅

- [页头、菜单与目录](../regions-composed/)
- [文档页面](../preset-docs/)
