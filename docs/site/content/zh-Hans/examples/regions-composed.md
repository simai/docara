---
description: "使用 page.json 中的三个区域配置页头、左侧菜单和右侧目录，并用 Markdown 编写正文。"
---

# 页头、菜单与目录

标准文档页面包括四部分：页头、左侧菜单、正文和右侧页内目录。正文用 Markdown 编写，其余部分在 `page.json` 中按名称引用。

::::example {src="/zh-hans/demonstrator-results/regions-composed/" label="效果"}
### page.json

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json highlight="7-18"}
:::

### 页面的 Markdown 源码

:::code {src="../demonstrator-results/regions-composed.md" lang=markdown}
:::
::::

点击示例上方的“检查响应式布局”并选择手机。左侧菜单及页头导航项会收进页头左侧的菜单按钮，右侧目录栏会隐藏。

## 工作原理

1. 页面划分为多个区域：`header` 是页头，`sidebar` 是左侧菜单，`outline` 是右栏。Markdown 正文始终放在主内容区域。
2. 各区域可以使用 Docara 的内置部分：`docara.header` 提供带有名称、搜索和设置的页头，`docara.navigation` 提供网站菜单，`docara.outline` 提供页内目录。
3. Docara 根据页面的二级和三级标题（`##` 和 `###`）生成页内目录，并根据网站的目录结构生成菜单。

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json lines="5-20" highlight="3,7,11" dedent=true}
:::

即使不写这些设置，Docara 默认也会在文档页面中启用这三个区域。只有在更改区域内容时才需要显式配置，详见[菜单下方的提示](../region-sidebar/)。

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `enabled` | 是否显示该区域：`true` 或 `false` |
| `sections` | 区域内从上到下排列的各部分，最多八个 |
| `id` | 部分在此区域中的名称，用拉丁字母书写，用于区分各部分 |
| `section` | Docara 的内置部分：`docara.header`、`docara.navigation`、`docara.outline`，自定义区块使用 `docara.shell` |

## 另请参阅

- [布局区域](/zh-hans/settings/layout-and-regions/)
- [带提示的菜单](../region-sidebar/)
- [无侧栏的页面](../regions-disabled/)
