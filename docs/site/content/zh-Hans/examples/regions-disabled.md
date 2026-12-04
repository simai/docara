---
description: "隐藏长文页面的菜单和目录，让正文充分利用页面宽度。"
---

# 无侧栏的页面

条款、政策或合同等长文通常不需要侧栏。此示例关闭菜单和页内目录，让正文占用整个内容区域。

::::example {src="/zh-hans/demonstrator-results/regions-disabled/" label="效果"}
### page.json

:::code {src="../demonstrator-results/regions-disabled.page.json" lang=json highlight="6-9"}
:::

### 页面的 Markdown 源码

:::code {src="../demonstrator-results/regions-disabled.md" lang=markdown}
:::
::::

## 工作原理

1. `"enabled": false` 关闭相应区域。Docara 同时收回该区域占用的空间。
2. `container.max` 使用 SIMAI Framework 的 1 至 8 级刻度设置正文栏宽度。本例取值 7，使用宽栏。
3. 页头保留站点名称、搜索和设置。

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `sidebar.enabled` | 左侧菜单 |
| `outline.enabled` | 右侧页内目录 |
| `container.max` | 正文栏宽度：1 为窄栏，8 为全屏 |

## 另请参阅

- [页头、菜单与目录](../regions-composed/)
- [栏目默认设置与单页覆盖](../inheritance/)
- [布局区域](/zh-hans/settings/layout-and-regions/)
