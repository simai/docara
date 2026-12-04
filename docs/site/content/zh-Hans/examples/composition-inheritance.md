---
description: "了解网站、栏目和页面的设置如何共同作用，以及如何覆盖或重置继承的设置。"
---

# 三级设置

上层设置指定站点名称和主题。“付款”栏目在菜单下添加一个区块，并隐藏页内目录。其中一个页面重新启用目录，在目录下添加说明，并显示页脚。

::::example {src="/zh-hans/demonstrator-results/composition-inheritance/page/" label="效果"}
### 栏目的 `section.json`

:::code {src="../demonstrator-results/composition-inheritance/section.json" lang=json highlight="8-21"}
:::

### 页面的 `page.json`

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json highlight="7-9,22-23"}
:::

### 页面的 Markdown 源码

:::code {src="../demonstrator-results/composition-inheritance/page.md" lang=markdown}
:::
::::

## 工作原理

1. **上层设置。** 网站的 `docara.json` 指定主题。演示栏目的公共 `section.json` 指定站点名称“Acme Pay”和页头导航项，因此“付款”栏目和页面的配置文件都无需重复这些设置。
2. **栏目。** `section.json` 在菜单下添加一个区块，并通过 `"outline": {"enabled": false}` 隐藏该栏目所有页面的页内目录。
3. **页面。** 在 `outline` 区域设置 `"$reset": true` 可清除从栏目继承的设置。随后，页面重新定义右栏，加入页内目录和说明。只有该页面启用了页脚。

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json lines="5-21" highlight="3-5" dedent=true}
:::

如果省略 `$reset`，Docara 会合并页面和栏目的字段。重置后，整个区域都由 `page.json` 定义，无需追溯上层设置。

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `$reset` | 清除继承的设置并重新定义 |
| `enabled` | 是否显示该区域 |
| `sections` | 区域内从上到下排列的各部分 |

## 另请参阅

- [栏目默认设置与单页覆盖](../inheritance/)
- [页脚](../region-footer/)
- [网站、栏目和页面](/zh-hans/settings/levels-and-inheritance/)
